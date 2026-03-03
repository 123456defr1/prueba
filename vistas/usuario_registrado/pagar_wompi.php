<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include necessary files
include_once(__DIR__ . "/../../config/wompi_config.php");
include_once(__DIR__ . "/../../controladores/controlador_inscripcion.php");
include_once(__DIR__ . "/../../controladores/controlador_campamento.php");
include_once(__DIR__ . "/../../MODELO/modelo_inscripcion.php");

// Initialize controllers
$controladorInscripcion = new ControladorInscripcion();
$controladorCampamento = new controlador_campamento();

$idinscripcion = $_GET['inscripcion'] ?? $_GET['id'] ?? 0;
$tipo_pago = $_GET['tipo'] ?? 'inicial'; // 'inicial' o 'saldo'
$monto_custom = isset($_GET['monto']) ? floatval($_GET['monto']) : null;

if (!$idinscripcion) {
    header("Location: mis_inscripciones.php");
    exit();
}

// Obtener informaci&oacute;n completa de la inscripci&oacute;n
$inscripcion_data = $controladorInscripcion->obtenerInscripcionPorId($idinscripcion);

if (!$inscripcion_data) {
    header("Location: mis_inscripciones.php");
    exit();
}

// Verificar estado seg&uacute;n tipo de pago
if ($tipo_pago == 'inicial' && $inscripcion_data['estado_pago'] != 'pendiente') {
    header("Location: mis_inscripciones.php?msg=ya_pagado");
    exit();
}

if ($tipo_pago == 'saldo' && $inscripcion_data['estado_pago'] != 'validado') {
    header("Location: mis_inscripciones.php?msg=estado_invalido");
    exit();
}

// Obtener campamento
$campamento = $controladorCampamento->obtenercampamento($inscripcion_data['idactividad']);

// Determinar monto a pagar
if ($tipo_pago == 'saldo' && $monto_custom) {
    $saldo_pendiente = $inscripcion_data['costo'] - ($inscripcion_data['monto_pagado'] ?? 0);
    if ($monto_custom > $saldo_pendiente) {
        $monto_a_pagar = $saldo_pendiente;
    } else {
        $monto_a_pagar = $monto_custom;
    }
} else {
    $monto_a_pagar = $inscripcion_data['monto_pagado'];
}

// Generar referencia &uacute;nica
$tipo_ref = ($tipo_pago == 'saldo') ? 'SALDO' : 'INS';
$referencia = $tipo_ref . "-" . $idinscripcion . "-" . time();

// Descripci&oacute;n del pago
$descripcion_tipo = ($tipo_pago == 'saldo') ? "Pago de Saldo" : "Inscripci&oacute;n";
$descripcion = $descripcion_tipo . " " . $campamento['nombre'] . " - " . $inscripcion_data['nombre_persona'];

// Email del cliente (si existe)
$email_cliente = $inscripcion_data['email'] ?? WOMPI_NEGOCIO_EMAIL;

// Guardar monto en sesi&oacute;n para modo simulaci&oacute;n
$_SESSION['wompi_monto_' . $referencia] = $monto_a_pagar;

// Crear enlace de pago en Wompi
$enlace_pago = wompi_crear_enlace_pago($referencia, $monto_a_pagar, $descripcion, $email_cliente);

// Verificar si el API funcion&oacute; o necesita configuraci&oacute;n manual
$api_error = false;
if (!$enlace_pago || (isset($enlace_pago['error']) && $enlace_pago['error'] == 'API_ERROR')) {
    $api_error = true;
    $error_mensaje = "Las credenciales de Wompi necesitan configuraci&oacute;n adicional. Por favor contacta a soporte t&eacute;cnico o usa el m&eacute;todo alternativo de pago.";
}

include 'header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
                <li class="breadcrumb-item"><a href="mis_inscripciones.php">Mis Inscripciones</a></li>
                <li class="breadcrumb-item active">Pagar con Wompi</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <?php if (isset($error_mensaje)): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <?= $error_mensaje ?>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0">
                    <i class="bi bi-credit-card me-2"></i>
                    Pago en L&iacute;nea - Wompi
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">Informaci&oacute;n del Campamento</h6>
                        <p class="mb-2">
                            <strong>Campamento:</strong><br>
                            <?= htmlspecialchars($inscripcion_data['nombre_campamento']) ?>
                        </p>
                        <p class="mb-2">
                            <strong>Participante:</strong><br>
                            <?= htmlspecialchars($inscripcion_data['nombre_persona']) ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">Detalles del Pago</h6>
                        <p class="mb-2">
                            <strong>Referencia:</strong><br>
                            <code><?= $referencia ?></code>
                        </p>
                        <p class="mb-2">
                            <strong>Estado:</strong><br>
                            <span class="badge bg-warning">Pendiente de Pago</span>
                        </p>
                    </div>
                </div>

                <hr>

                <div class="text-center py-4">
                    <?php if ($tipo_pago == 'saldo'): ?>
                        <div class="mb-3">
                            <small class="text-muted d-block">Costo Total:
                                <?= wompi_formatear_monto($inscripcion_data['costo']) ?></small>
                            <small class="text-muted d-block">Ya Pagado:
                                <?= wompi_formatear_monto($inscripcion_data['monto_pagado'] ?? 0) ?></small>
                        </div>
                        <h2 class="text-success mb-3">
                            Saldo a Pagar: <?= wompi_formatear_monto($monto_a_pagar) ?>
                        </h2>
                    <?php else: ?>
                        <h2 class="text-success mb-3">
                            Total a Pagar: <?= wompi_formatear_monto($monto_a_pagar) ?>
                        </h2>
                    <?php endif; ?>

                    <div class="alert alert-info mb-4">
                        <i class="bi bi-shield-check me-2"></i>
                        <strong>Pago Seguro:</strong> El pago ser&aacute; procesado de forma segura a trav&eacute;s de Wompi.
                        <br>
                        <?php if ($tipo_pago == 'saldo'): ?>
                            Una vez completado, tu saldo ser&aacute; actualizado.
                        <?php else: ?>
                            Una vez completado, tu inscripci&oacute;n ser&aacute; validada autom&aacute;ticamente.
                        <?php endif; ?>
                    </div>

                    <?php if ($enlace_pago && isset($enlace_pago['url'])): ?>
                        <!-- Bot&oacute;n para ir a pagar -->
                        <a href="<?= htmlspecialchars($enlace_pago['url']) ?>"
                            class="btn btn-success btn-lg px-5 py-3 mb-3">
                            <i class="bi bi-credit-card me-2"></i>
                            Proceder al Pago
                        </a>

                        <p class="text-muted small">
                            Ser&aacute;s redirigido a la plataforma segura de Wompi
                        </p>
                    <?php else: ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            No se pudo generar el enlace de pago. Por favor contacta al administrador.
                        </div>
                    <?php endif; ?>

                    <div class="mt-4">
                        <a href="mis_inscripciones.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Cancelar y Volver
                        </a>
                    </div>
                </div>

                <hr>

                <div class="row mt-4">
                    <div class="col-md-12">
                        <h6 class="mb-3"><i class="bi bi-credit-card me-2"></i>M&eacute;todos de Pago Aceptados</h6>
                        <div class="d-flex gap-3 flex-wrap">
                            <span class="badge bg-light text-dark border p-2">
                                <i class="bi bi-credit-card me-1"></i>Tarjetas de Cr&eacute;dito/D&eacute;bito
                            </span>
                            <span class="badge bg-light text-dark border p-2">
                                <i class="bi bi-wallet2 me-1"></i>Billeteras Digitales
                            </span>
                            <span class="badge bg-light text-dark border p-2">
                                <i class="bi bi-bank me-1"></i>Transferencias
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informaci&oacute;n adicional -->
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body">
                <h6 class="mb-3"><i class="bi bi-info-circle me-2"></i>Informaci&oacute;n Importante</h6>
                <ul class="small mb-0">
                    <li class="mb-2">El pago se procesa de forma inmediata y segura</li>
                    <li class="mb-2">Recibir&aacute;s una confirmaci&oacute;n por correo electr&oacute;nico</li>
                    <li class="mb-2">Una vez validado el pago, ser&aacute;s asignado autom&aacute;ticamente a un grupo</li>
                    <li class="mb-2">Si tienes problemas con el pago, contacta al administrador</li>
                    <li class="mb-0">Guarda tu referencia de pago: <code><?= $referencia ?></code></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<li class="mb-2">Si tienes problemas con el pago, contacta al administrador</li>
<li class="mb-0">Guarda tu referencia de pago: <code><?= $referencia ?></code></li>
</ul>
</div>
</div>
</div>
</div>

<script>
    // Opcional: Tracking del proceso de pago
    document.addEventListener('DOMContentLoaded', function () {
        console.log('Iniciando proceso de pago Wompi');
        console.log('Referencia:', '<?= $referencia ?>');
        console.log('Monto:', <?= $inscripcion['monto_pagado'] ?>);
    });
</script>

<?php include 'footer.php'; ?>