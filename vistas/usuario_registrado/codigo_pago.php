<?php
include_once(__DIR__ . "/../../controladores/controlador_inscripcion.php");
include_once(__DIR__ . "/../../controladores/controlador_campamento.php");

$controladorInscripcion = new ControladorInscripcion();
$controladorCampamento = new controlador_campamento();

$id_inscripcion = $_GET['inscripcion'] ?? 0;

if (!$id_inscripcion) {
    header("Location: mis_inscripciones.php");
    exit();
}

// Obtener datos de la inscripci&oacute;n
$inscripcion = $controladorInscripcion->obtenerInscripcionPorId($id_inscripcion);

if (!$inscripcion) {
    header("Location: mis_inscripciones.php");
    exit();
}

// Obtener datos del campamento
$campamento = $controladorCampamento->obtenercampamento($inscripcion['idactividad']);

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-lg">
            <div class="card-body text-center p-5">
                
                <!-- Icono de &eacute;xito -->
                <div class="mb-4">
                    <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center" 
                         style="width: 100px; height: 100px;">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                    </div>
                </div>

                <h2 class="mb-3 fw-bold">&iexcl;Inscripci&oacute;n Registrada!</h2>
                <p class="text-muted mb-4">Tu inscripci&oacute;n ha sido creada exitosamente</p>

                <!-- Informaci&oacute;n del campamento -->
                <div class="card bg-light mb-4">
                    <div class="card-body">
                        <h5 class="mb-3"><?= htmlspecialchars($campamento['nombre']) ?></h5>
                        <div class="row text-start">
                            <div class="col-md-6 mb-2">
                                <small class="text-muted">
                                    <i class="bi bi-calendar3 me-2"></i>
                                    <?= date('d/m/Y', strtotime($campamento['fecha_inicio'])) ?> - 
                                    <?= date('d/m/Y', strtotime($campamento['fecha_fin'])) ?>
                                </small>
                            </div>
                            <div class="col-md-6 mb-2 text-md-end">
                                <small class="text-muted">
                                    <i class="bi bi-cash me-2"></i>
                                    <strong>Monto: $<?= number_format($inscripcion['monto_pagado'], 2) ?></strong>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- C&oacute;digo de pago -->
                <div class="alert alert-warning border-warning">
                    <h4 class="mb-3"><i class="bi bi-ticket-detailed me-2"></i>C&oacute;digo de Pago</h4>
                    <div class="bg-white rounded p-3 mb-3">
                        <h1 class="mb-0 fw-bold text-primary" style="font-size: 2.5rem; letter-spacing: 3px;">
                            <?= htmlspecialchars($inscripcion['codigo_confirmacion']) ?>
                        </h1>
                    </div>
                    <p class="mb-0 small">
                        <strong>Presenta este c&oacute;digo al tesorero de tu distrito para realizar el pago en efectivo.</strong>
                    </p>
                </div>

                <!-- Instrucciones -->
                <div class="card border-info mb-4">
                    <div class="card-body text-start">
                        <h6 class="mb-3"><i class="bi bi-info-circle me-2"></i>Instrucciones de Pago</h6>
                        <ol class="mb-0 small">
                            <li class="mb-2">Acude a tu distrito con este c&oacute;digo de pago</li>
                            <li class="mb-2">Entrega el monto de <strong>$<?= number_format($inscripcion['monto_pagado'], 2) ?></strong> al tesorero</li>
                            <li class="mb-2">El tesorero validar&aacute; tu pago con el c&oacute;digo: <strong><?= htmlspecialchars($inscripcion['codigo_confirmacion']) ?></strong></li>
                            <li class="mb-0">Una vez validado, ser&aacute;s asignado autom&aacute;ticamente a un grupo</li>
                        </ol>
                    </div>
                </div>

                <!-- Estado de la inscripci&oacute;n -->
                <div class="mb-4">
                    <p class="mb-2">
                        <strong>Estado del pago:</strong> 
                        <span class="badge bg-warning">Pendiente</span>
                    </p>
                    <p class="mb-0 small text-muted">
                        Tu inscripci&oacute;n est&aacute; registrada pero el pago a&uacute;n no ha sido validado
                    </p>
                </div>

                <!-- Botones de acci&oacute;n -->
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    <a href="mis_inscripciones.php" class="btn btn-primary">
                        <i class="bi bi-list-check me-2"></i>Ver Mis Inscripciones
                    </a>
                    <a href="campamentos.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Volver a Campamentos
                    </a>
                    <button onclick="window.print()" class="btn btn-outline-info">
                        <i class="bi bi-printer me-2"></i>Imprimir C&oacute;digo
                    </button>
                </div>

            </div>
        </div>

        <!-- Nota adicional -->
        <div class="text-center mt-3">
            <small class="text-muted">
                <i class="bi bi-shield-check me-1"></i>
                Guarda este c&oacute;digo hasta que tu pago sea validado
            </small>
        </div>
    </div>
</div>

<style>
@media print {
    .navbar, footer, .btn, .breadcrumb {
        display: none !important;
    }
    .card {
        border: 2px solid #000 !important;
        box-shadow: none !important;
    }
}
</style>

<?php include 'footer.php'; ?>
