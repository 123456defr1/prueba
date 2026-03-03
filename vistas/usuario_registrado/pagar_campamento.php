<?php
include_once(__DIR__ . "/../../controladores/controlador_inscripcion.php");
include_once(__DIR__ . "/../../controladores/controlador_campamento.php");

$controladorInscripcion = new ControladorInscripcion();
$controladorCampamento = new controlador_campamento();

// Obtener inscripciones pendientes del usuario
$resultado = $controladorInscripcion->misInscripciones();
$todas_inscripciones = $resultado['data'] ?? [];

// Filtrar inscripciones con pagos pendientes
// Incluye: 1) Estado "pendiente" y 2) Estado "validado" con saldo > 0
$inscripciones_pendientes = array_filter($todas_inscripciones, function ($insc) {
    // Calcular saldo pendiente
    $saldo = ($insc['costo'] ?? 0) - ($insc['monto_pagado'] ?? 0);

    // Incluir si est&aacute; pendiente O si est&aacute; validado con saldo
    return $insc['estado_pago'] === 'pendiente' ||
        ($insc['estado_pago'] === 'validado' && $saldo > 0);
});

$mensaje = '';
$tipo_mensaje = '';

if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'seleccione':
            $mensaje = 'Por favor, selecciona una inscripci&oacute;n para pagar';
            $tipo_mensaje = 'warning';
            break;
    }
}

include 'header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
                <li class="breadcrumb-item active">Realizar Pago</li>
            </ol>
        </nav>
        <h2 class="mb-1 fw-bold">
            <i class="bi bi-credit-card me-2"></i>
            Realizar Pago de Campamento
        </h2>
        <p class="text-muted">Selecciona la inscripci&oacute;n que deseas pagar</p>
    </div>
</div>

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show">
        <?= $mensaje ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <?php if (empty($inscripciones_pendientes)): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
                    <h4 class="mt-3">No tienes pagos pendientes</h4>
                    <p class="text-muted">Todas tus inscripciones est&aacute;n al d&iacute;a o no tienes inscripciones activas.</p>
                    <div class="mt-4">
                        <a href="campamentos.php" class="btn btn-primary">
                            <i class="bi bi-search me-2"></i>Ver Campamentos Disponibles
                        </a>
                        <a href="mis_inscripciones.php" class="btn btn-outline-secondary">
                            <i class="bi bi-list me-2"></i>Mis Inscripciones
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Inscripciones Pendientes de Pago (<?= count($inscripciones_pendientes) ?>)
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <?php foreach ($inscripciones_pendientes as $inscripcion): ?>
                            <div class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col-md-7">
                                        <h6 class="mb-2 fw-bold">
                                            <?= htmlspecialchars($inscripcion['nombre_campamento'] ?? 'Campamento') ?>
                                        </h6>
                                        <div class="small text-muted">
                                            <div class="mb-1">
                                                <i class="bi bi-person me-1"></i>
                                                <strong>Participante:</strong>
                                                <?= htmlspecialchars($inscripcion['nombre_persona'] ?? 'N/A') ?>
                                            </div>
                                            <div class="mb-1">
                                                <i class="bi bi-calendar3 me-1"></i>
                                                <strong>Inscrito:</strong>
                                                <?= date('d/m/Y', strtotime($inscripcion['fecha_inscripcion'])) ?>
                                            </div>
                                            <div class="mb-1">
                                                <i class="bi bi-hash me-1"></i>
                                                <strong>C&oacute;digo:</strong>
                                                <code><?= htmlspecialchars($inscripcion['codigo_confirmacion']) ?></code>
                                            </div>
                                            <?php if (isset($inscripcion['departamento_nombre'])): ?>
                                                <div class="mb-1">
                                                    <i class="bi bi-building me-1"></i>
                                                    <strong>Departamento:</strong>
                                                    <span class="badge bg-info">
                                                        <?= ucfirst($inscripcion['departamento_nombre']) ?>
                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-5 text-md-end mt-3 mt-md-0">
                                        <div class="mb-2">
                                            <h4 class="text-success mb-0">
                                                $<?= number_format($inscripcion['monto_pagado'], 2) ?>
                                            </h4>
                                            <small class="text-muted">Monto a pagar</small>
                                        </div>
                                        <div class="d-flex flex-column gap-2">
                                            <a href="pagar_wompi.php?inscripcion=<?= $inscripcion['idinscripcion'] ?>"
                                                class="btn btn-success">
                                                <i class="bi bi-credit-card me-2"></i>Pagar en L&iacute;nea
                                            </a>
                                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#infoModal<?= $inscripcion['idinscripcion'] ?>">
                                                <i class="bi bi-info-circle me-1"></i>Pago en Efectivo
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal de informaci&oacute;n de pago en efectivo -->
                            <div class="modal fade" id="infoModal<?= $inscripcion['idinscripcion'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-light">
                                            <h5 class="modal-title">
                                                <i class="bi bi-cash-stack me-2"></i>
                                                Pago en Efectivo
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="alert alert-info">
                                                <strong>C&oacute;digo de confirmaci&oacute;n:</strong><br>
                                                <h4 class="mb-0">
                                                    <code><?= htmlspecialchars($inscripcion['codigo_confirmacion']) ?></code>
                                                </h4>
                                            </div>
                                            <p><strong>Instrucciones para pago en efectivo:</strong></p>
                                            <ol>
                                                <li>Dir&iacute;gete a tu distrito o iglesia local</li>
                                                <li>Solicita pagar tu inscripci&oacute;n al campamento</li>
                                                <li>Proporciona tu c&oacute;digo de confirmaci&oacute;n</li>
                                                <li>El tesorero validar&aacute; tu pago en el sistema</li>
                                                <li>Recibir&aacute;s confirmaci&oacute;n por correo electr&oacute;nico</li>
                                            </ol>
                                            <div class="alert alert-warning">
                                                <i class="bi bi-exclamation-triangle me-2"></i>
                                                <strong>Importante:</strong> El pago debe realizarse antes de la fecha l&iacute;mite de
                                                inscripci&oacute;n.
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                Cerrar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Informaci&oacute;n adicional -->
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h6 class="mb-3">
                                <i class="bi bi-credit-card text-primary me-2"></i>
                                Pago en L&iacute;nea
                            </h6>
                            <ul class="small mb-0">
                                <li class="mb-2">Pago seguro a trav&eacute;s de Wompi</li>
                                <li class="mb-2">Procesamiento inmediato</li>
                                <li class="mb-2">Asignaci&oacute;n autom&aacute;tica de grupo</li>
                                <li class="mb-0">Confirmaci&oacute;n por email</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h6 class="mb-3">
                                <i class="bi bi-cash-stack text-success me-2"></i>
                                Pago en Efectivo
                            </h6>
                            <ul class="small mb-0">
                                <li class="mb-2">Paga en tu distrito o iglesia</li>
                                <li class="mb-2">Usa tu c&oacute;digo de confirmaci&oacute;n</li>
                                <li class="mb-2">El tesorero validar&aacute; el pago</li>
                                <li class="mb-0">Asignaci&oacute;n de grupo posterior</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>