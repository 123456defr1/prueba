<?php
/**
 * Configuración de Wompi - Iglesia de Dios
 * 
 * Sistema para recibir pagos de inscripciones a campamentos
 */

// Modo de operación: 'test' o 'production'
// CAMBIAR A 'production' CUANDO TENGAS LAS CREDENCIALES REALES
define('WOMPI_MODE', 'test');

// Modo de simulación (para pruebas sin conexión a Wompi)
// ⚠️ CAMBIAR A false PARA ACTIVAR PAGOS REALES
// Solo se usa para desarrollo sin credenciales de Wompi
define('WOMPI_SIMULATION_MODE', true);  // ✅ ACTIVADO PARA PRUEBAS LOCALES

// ========================================
// CONFIGURACIÓN DE WOMPI
// ========================================



// Llaves de prueba (Test) - Para desarrollo
define('WOMPI_TEST_APP_ID', '709763e5-fbb3-4228-8ed4-1e12a46e0eb4');
define('WOMPI_TEST_API_SECRET', 'f862b2b3-997d-4adc-b8a1-1b5024d2b884');

// Llaves de producción (PRODUCCIÓN) - ⚠️ ACTUALIZAR CON TUS CREDENCIALES REALES
// Obtén estas credenciales desde tu panel de Wompi en modo producción
define('WOMPI_PROD_APP_ID', '709763e5-fbb3-4228-8ed4-1e12a46e0eb4');
define('WOMPI_PROD_API_SECRET', 'f862b2b3-997d-4adc-b8a1-1b5024d2b884');

// Información del negocio
define('WOMPI_NEGOCIO_NOMBRE', 'Iglesia de Dios');
define('WOMPI_NEGOCIO_EMAIL', 'ronni14diaz2@gmail.com');

// URLs de la API
define('WOMPI_API_URL', 'https://api.wompi.sv');

// Moneda
define('WOMPI_CURRENCY', 'USD');

// URLs de retorno (se configurarán dinámicamente)
// Detecta si estamos en localhost o en producción
$is_localhost = (isset($_SERVER['HTTP_HOST']) && (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false));

if ($is_localhost) {
    // En desarrollo (localhost)
    $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $base_path = '/iglesia/vistas/usuario_registrado';
} else {
    // En producción
    $protocol = 'https';
    $host = 'www.iglesiadedios7.org';
    $base_path = '/vistas/usuario_registrado';
}

define('WOMPI_RETURN_URL', $protocol . '://' . $host . $base_path . '/verificar_pago_wompi.php');
define('WOMPI_CANCEL_URL', $protocol . '://' . $host . $base_path . '/mis_inscripciones.php');

/**
 * Obtener App ID según el modo
 */
function wompi_app_id()
{
    return WOMPI_MODE === 'production' ? WOMPI_PROD_APP_ID : WOMPI_TEST_APP_ID;
}

/**
 * Obtener API Secret según el modo
 */
function wompi_api_secret()
{
    return WOMPI_MODE === 'production' ? WOMPI_PROD_API_SECRET : WOMPI_TEST_API_SECRET;
}

/**
 * Crear enlace de pago en Wompi
 */
function wompi_crear_enlace_pago($referencia, $monto, $descripcion, $email_cliente = null)
{
    // Modo de simulación para pruebas
    if (defined('WOMPI_SIMULATION_MODE') && WOMPI_SIMULATION_MODE === true) {
        error_log("Wompi - Modo simulación activado");
        return [
            'url' => WOMPI_RETURN_URL . '?ref=' . $referencia . '&simulacion=1',
            'identificador' => $referencia,
            'monto' => $monto,
            'estado' => 'simulado'
        ];
    }

    $url = WOMPI_API_URL . '/EnlacePago';

    $data = [
        'appId' => wompi_app_id(),
        'nombreProducto' => $descripcion,
        'monto' => number_format($monto, 2, '.', ''),
        'emailClient' => $email_cliente ?? WOMPI_NEGOCIO_EMAIL,
        'urlRetorno' => WOMPI_RETURN_URL . '?ref=' . $referencia,
        'esMontoEditable' => false,
        'moneda' => WOMPI_CURRENCY,
        'identificador' => $referencia
    ];

    error_log("Wompi - Creando enlace de pago:");
    error_log("URL: " . $url);
    error_log("Data: " . json_encode($data));
    error_log("App ID: " . wompi_app_id());
    error_log("API Secret: " . substr(wompi_api_secret(), 0, 10) . "...");

    // Wompi usa autenticación Basic (App ID:API Secret en base64)
    $auth = base64_encode(wompi_app_id() . ':' . wompi_api_secret());
    error_log("Authorization Basic: " . substr($auth, 0, 20) . "...");

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            'Authorization: Basic ' . $auth,
            'Content-Type: application/json'
        ],
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    error_log("Wompi - Respuesta HTTP: " . $http_code);
    error_log("Wompi - Response: " . $response);

    if ($error) {
        error_log("Error cURL Wompi: " . $error);
        // Si falla el API, crear URL manual de pago
        return wompi_crear_url_manual($referencia, $monto, $descripcion, $email_cliente);
    }

    if ($http_code == 200 || $http_code == 201) {
        $result = json_decode($response, true);
        error_log("Wompi - Enlace creado exitosamente");
        return $result;
    }

    error_log("Error Wompi HTTP $http_code: " . $response);
    // Si el API falla (401, 403, etc), crear URL manual de pago
    return wompi_crear_url_manual($referencia, $monto, $descripcion, $email_cliente);
}

/**
 * Crear URL manual de pago cuando el API falla
 */
function wompi_crear_url_manual($referencia, $monto, $descripcion, $email_cliente = null)
{
    error_log("Wompi - Creando URL manual de pago (fallback)");

    // URL base del dashboard de Wompi para crear pago manual
    // El usuario deberá crear el enlace desde su panel
    $dashboard_url = 'https://app.wompi.sv/enlaces-de-pago';

    // Guardar información en sesión para mostrar al usuario
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION['wompi_manual_payment'] = [
        'referencia' => $referencia,
        'monto' => $monto,
        'descripcion' => $descripcion,
        'email' => $email_cliente ?? WOMPI_NEGOCIO_EMAIL
    ];

    return [
        'url' => null, // No hay URL directa
        'identificador' => $referencia,
        'monto' => $monto,
        'estado' => 'manual',
        'error' => 'API_ERROR',
        'dashboard_url' => $dashboard_url
    ];
}

/**
 * Verificar estado de pago en Wompi
 */
function wompi_verificar_pago($identificador)
{
    // Modo de simulación para pruebas
    if (defined('WOMPI_SIMULATION_MODE') && WOMPI_SIMULATION_MODE === true) {
        error_log("Wompi - Verificación en modo simulación");

        // Intentar recuperar el monto de la sesión
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $monto = $_SESSION['wompi_monto_' . $identificador] ?? 0;

        return [
            'estado' => 'Completada',
            'referencia' => $identificador,
            'monto' => $monto,
            'fechaTransaccion' => date('Y-m-d H:i:s'),
            'nombreProducto' => 'Pago simulado',
            'simulado' => true
        ];
    }

    $url = WOMPI_API_URL . '/TransaccionCompra?identificador=' . urlencode($identificador);

    // Wompi El Salvador usa autenticación básica
    $auth = base64_encode(wompi_app_id() . ':' . wompi_api_secret());

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Basic ' . $auth,
            'Content-Type: application/json'
        ],
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        error_log("Error cURL Wompi verificación: " . $error);
        return null;
    }

    if ($http_code == 200) {
        return json_decode($response, true);
    }

    error_log("Error Wompi verificación HTTP $http_code: " . $response);
    return null;
}

/**
 * Obtener nombre legible del estado de pago
 */
function wompi_texto_estado($estado)
{
    $estados = [
        'Completada' => 'Aprobado',
        'Cancelada' => 'Cancelado',
        'Pendiente' => 'Pendiente',
        'Rechazada' => 'Rechazado',
        'Reversada' => 'Reversado'
    ];

    return $estados[$estado] ?? $estado;
}

/**
 * Obtener clase CSS del badge según el estado
 */
function wompi_clase_estado($estado)
{
    $clases = [
        'Completada' => 'bg-success',
        'Cancelada' => 'bg-secondary',
        'Pendiente' => 'bg-warning',
        'Rechazada' => 'bg-danger',
        'Reversada' => 'bg-danger'
    ];

    return $clases[$estado] ?? 'bg-info';
}

/**
 * Formatear monto para mostrar
 */
function wompi_formatear_monto($monto)
{
    return '$' . number_format($monto, 2);
}
?>