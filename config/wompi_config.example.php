<?php
/**
 * Configuración de Wompi - EJEMPLO (Múltiples Cuentas por Departamento)
 * 
 * INSTRUCCIONES:
 * 1. Copia este archivo y renómbralo a: wompi_config.php
 * 2. Cada departamento (Juvenil, Infantil, Femenil) debe tener su propia cuenta Wompi
 * 3. Cada tesorero de departamento debe registrarse en https://wompi.com
 * 4. Obtén las llaves de cada cuenta y actualiza los valores 'xxxxxxxx'
 * 5. Actualiza los datos de contacto de cada tesorero
 * 
 * IMPORTANTE:
 * - NUNCA subas el archivo wompi_config.php a repositorios públicos
 * - Agrega wompi_config.php a tu .gitignore
 * - Cada tesorero debe tener acceso solo a su cuenta de Wompi
 * - Los pagos se recibirán directamente en la cuenta del departamento correspondiente
 */

// Modo de operación: 'test' o 'production'
define('WOMPI_MODE', 'test');

// ========================================
// CONFIGURACIÓN POR DEPARTAMENTO
// ========================================

/**
 * Cada departamento tiene su propia cuenta de Wompi
 * El dinero se recibe directamente en la cuenta del tesorero de ese departamento
 */
$WOMPI_CUENTAS = [
    // DEPARTAMENTO JUVENIL
    'juvenil' => [
        'test' => [
            'public_key' => 'pub_test_JUVENIL_xxxxxxxxxxxxxxxx',    // Llave pública de prueba
            'private_key' => 'prv_test_JUVENIL_xxxxxxxxxxxxxxxx',   // Llave privada de prueba
            'tesorero_nombre' => 'Nombre del Tesorero Juvenil',
            'tesorero_email' => 'tesorero.juvenil@iglesia.com'
        ],
        'production' => [
            'public_key' => 'pub_prod_JUVENIL_xxxxxxxxxxxxxxxx',    // Llave pública de producción
            'private_key' => 'prv_prod_JUVENIL_xxxxxxxxxxxxxxxx',   // Llave privada de producción
            'tesorero_nombre' => 'Nombre del Tesorero Juvenil',
            'tesorero_email' => 'tesorero.juvenil@iglesia.com'
        ]
    ],
    
    // DEPARTAMENTO INFANTIL
    'infantil' => [
        'test' => [
            'public_key' => 'pub_test_INFANTIL_xxxxxxxxxxxxxxxx',
            'private_key' => 'prv_test_INFANTIL_xxxxxxxxxxxxxxxx',
            'tesorero_nombre' => 'Nombre del Tesorero Infantil',
            'tesorero_email' => 'tesorero.infantil@iglesia.com'
        ],
        'production' => [
            'public_key' => 'pub_prod_INFANTIL_xxxxxxxxxxxxxxxx',
            'private_key' => 'prv_prod_INFANTIL_xxxxxxxxxxxxxxxx',
            'tesorero_nombre' => 'Nombre del Tesorero Infantil',
            'tesorero_email' => 'tesorero.infantil@iglesia.com'
        ]
    ],
    
    // DEPARTAMENTO FEMENIL
    'femenil' => [
        'test' => [
            'public_key' => 'pub_test_FEMENIL_xxxxxxxxxxxxxxxx',
            'private_key' => 'prv_test_FEMENIL_xxxxxxxxxxxxxxxx',
            'tesorero_nombre' => 'Nombre del Tesorero Femenil',
            'tesorero_email' => 'tesorero.femenil@iglesia.com'
        ],
        'production' => [
            'public_key' => 'pub_prod_FEMENIL_xxxxxxxxxxxxxxxx',
            'private_key' => 'prv_prod_FEMENIL_xxxxxxxxxxxxxxxx',
            'tesorero_nombre' => 'Nombre del Tesorero Femenil',
            'tesorero_email' => 'tesorero.femenil@iglesia.com'
        ]
    ]
];

// URLs de la API (No modificar)
define('WOMPI_API_URL', WOMPI_MODE === 'production' 
    ? 'https://production.wompi.co/v1' 
    : 'https://sandbox.wompi.co/v1'
);

// Moneda (COP para Colombia, USD para dólares)
define('WOMPI_CURRENCY', 'COP');

// URLs de retorno (Se configuran automáticamente)
$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") 
    . "://" . $_SERVER['HTTP_HOST'] 
    . dirname($_SERVER['SCRIPT_NAME']);

define('WOMPI_RETURN_URL', $base_url . '/verificar_pago_wompi.php');
define('WOMPI_CANCEL_URL', $base_url . '/mis_inscripciones.php');

// ========================================
// FUNCIONES (No modificar)
// ========================================

function wompi_obtener_llaves($departamento) {
    global $WOMPI_CUENTAS;
    $departamento = strtolower($departamento);
    if (!isset($WOMPI_CUENTAS[$departamento])) {
        $departamento = 'juvenil';
    }
    $modo = WOMPI_MODE;
    return $WOMPI_CUENTAS[$departamento][$modo];
}

function wompi_public_key($departamento) {
    $llaves = wompi_obtener_llaves($departamento);
    return $llaves['public_key'];
}

function wompi_private_key($departamento) {
    $llaves = wompi_obtener_llaves($departamento);
    return $llaves['private_key'];
}

function wompi_info_tesorero($departamento) {
    $llaves = wompi_obtener_llaves($departamento);
    return [
        'nombre' => $llaves['tesorero_nombre'],
        'email' => $llaves['tesorero_email']
    ];
}

function wompi_generar_firma($referencia, $monto_centavos, $moneda, $departamento) {
    $private_key = wompi_private_key($departamento);
    $integridad = $referencia . $monto_centavos . $moneda . $private_key;
    return hash('sha256', $integridad);
}

function wompi_verificar_transaccion($transaction_id, $departamento) {
    $private_key = wompi_private_key($departamento);
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, WOMPI_API_URL . "/transactions/" . $transaction_id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $private_key,
        'Content-Type: application/json'
    ]);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($http_code == 200) {
        return json_decode($response, true);
    }
    return null;
}

function wompi_nombre_metodo_pago($tipo) {
    $metodos = [
        'CARD' => 'Tarjeta de Crédito/Débito',
        'NEQUI' => 'Nequi',
        'PSE' => 'PSE',
        'BANCOLOMBIA_TRANSFER' => 'Transferencia Bancolombia',
        'BANCOLOMBIA_COLLECT' => 'Corresponsal Bancolombia'
    ];
    return $metodos[$tipo] ?? $tipo;
}

function wompi_clase_estado($estado) {
    $clases = [
        'APPROVED' => 'bg-success',
        'DECLINED' => 'bg-danger',
        'PENDING' => 'bg-warning',
        'VOIDED' => 'bg-secondary',
        'ERROR' => 'bg-danger'
    ];
    return $clases[$estado] ?? 'bg-info';
}

function wompi_texto_estado($estado) {
    $textos = [
        'APPROVED' => 'Aprobado',
        'DECLINED' => 'Rechazado',
        'PENDING' => 'Pendiente',
        'VOIDED' => 'Anulado',
        'ERROR' => 'Error'
    ];
    return $textos[$estado] ?? $estado;
}
?>
