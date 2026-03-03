<?php
// Iniciar sesi&oacute;n
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticaci&oacute;n
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 3) {
    header("Location: ../../index.php");
    exit();
}

require_once(__DIR__ . '/../../controladores/controlador_campamento.php');
require_once(__DIR__ . '/../../controladores/controlador_inscripcion.php');

$usuario = $_SESSION['usuario'];
$controladorCampamento = new controlador_campamento();
$controladorInscripcion = new ControladorInscripcion();

$idCampamento = $_GET['id'] ?? null;

if (!$idCampamento) {
    header('Location: campamentos.php');
    exit();
}

$campamento = $controladorCampamento->obtenercampamento($idCampamento);
$miInscripcion = $controladorInscripcion->verificarInscripcion($idCampamento, $usuario['persona_id'] ?? null);

if (!$campamento) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Campamento no encontrado'];
    header('Location: campamentos.php');
    exit();
}

include 'header.php';
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="campamentos.php">Campamentos</a></li>
                    <li class="breadcrumb-item active"><?= htmlspecialchars($campamento['nombre_campamento']) ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Header del Campamento -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="fw-bold mb-2"><?= htmlspecialchars($campamento['nombre_campamento']) ?></h1>
                            <p class="mb-3 fs-5">
                                <i class="bi bi-calendar-event me-2"></i>
                                <?= date('d/m/Y', strtotime($campamento['fecha_inicio'])) ?> -
                                <?= date('d/m/Y', strtotime($campamento['fecha_fin'])) ?>
                            </p>
                            <p class="mb-0">
                                <i
                                    class="bi bi-geo-alt me-2"></i><?= htmlspecialchars($campamento['ubicacion'] ?? 'Por definir') ?>
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <?php if ($miInscripcion): ?>
                                <span class="badge bg-success fs-6 px-4 py-2">
                                    <i class="bi bi-check-circle me-2"></i>Ya inscrito
                                </span>
                            <?php else: ?>
                                <a href="inscribirse.php?campamento=<?= $idCampamento ?>" class="btn btn-light btn-lg">
                                    <i class="bi bi-pencil-square me-2"></i>Inscribirme Ahora
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Informaci&oacute;n Principal -->
        <div class="col-lg-8">
            <!-- Descripci&oacute;n -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Descripci&oacute;n</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($campamento['descripcion'])): ?>
                        <p class="mb-0"><?= nl2br(htmlspecialchars($campamento['descripcion'])) ?></p>
                    <?php else: ?>
                        <p class="text-muted mb-0">No hay descripci&oacute;n disponible</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Informaci&oacute;n del Campamento -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Informaci&oacute;n del Evento</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-calendar-check text-primary fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted">Fecha de Inicio</small>
                                    <p class="mb-0 fw-bold"><?= date('d/m/Y', strtotime($campamento['fecha_inicio'])) ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <div class="bg-danger bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-calendar-x text-danger fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted">Fecha de Fin</small>
                                    <p class="mb-0 fw-bold"><?= date('d/m/Y', strtotime($campamento['fecha_fin'])) ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <div class="bg-success bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-geo-alt text-success fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted">Ubicaci&oacute;n</small>
                                    <p class="mb-0 fw-bold">
                                        <?= htmlspecialchars($campamento['ubicacion'] ?? 'Por definir') ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start">
                                <div class="bg-warning bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-people text-warning fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted">Capacidad</small>
                                    <p class="mb-0 fw-bold"><?= $campamento['capacidad'] ?? 'Ilimitada' ?> personas</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enlaces R&aacute;pidos -->
            <?php if ($miInscripcion): ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0"><i class="bi bi-link-45deg me-2"></i>Accesos R&aacute;pidos</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="mi_agenda.php?campamento=<?= $idCampamento ?>" class="btn btn-outline-primary">
                                <i class="bi bi-calendar-week me-2"></i>Ver Mi Agenda
                            </a>
                            <a href="ubicacion_dormitorio.php?campamento=<?= $idCampamento ?>"
                                class="btn btn-outline-success">
                                <i class="bi bi-house me-2"></i>Mi Dormitorio
                            </a>
                            <a href="galeria_campamento.php?campamento=<?= $idCampamento ?>" class="btn btn-outline-info">
                                <i class="bi bi-images me-2"></i>Galer&iacute;a de Fotos
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Costos -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-cash-coin me-2"></i>Costos</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <h2 class="fw-bold text-success mb-0">
                            $<?= number_format($campamento['costo'] ?? 0, 2) ?>
                        </h2>
                        <small class="text-muted">Costo total por persona</small>
                    </div>
                    <?php if ($miInscripcion): ?>
                        <div class="alert alert-info mb-0">
                            <small>
                                <strong>Tu Estado:</strong><br>
                                Pagado: $<?= number_format($miInscripcion['monto_pagado'] ?? 0, 2) ?><br>
                                Pendiente:
                                $<?= number_format(($campamento['costo'] ?? 0) - ($miInscripcion['monto_pagado'] ?? 0), 2) ?>
                            </small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Mi Estado -->
            <?php if ($miInscripcion): ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0"><i class="bi bi-person-check me-2"></i>Mi Inscripci&oacute;n</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Estado de Pago:</strong></p>
                        <span
                            class="badge bg-<?= ($miInscripcion['estado_pago'] ?? 'pendiente') == 'completado' ? 'success' : 'warning' ?> mb-3">
                            <?= ucfirst($miInscripcion['estado_pago'] ?? 'Pendiente') ?>
                        </span>

                        <p class="mb-2"><strong>Fecha de Inscripci&oacute;n:</strong></p>
                        <p class="small"><?= date('d/m/Y', strtotime($miInscripcion['fecha_inscripcion'])) ?></p>

                        <?php if (($miInscripcion['estado_pago'] ?? '') != 'completado'): ?>
                            <a href="pagar_inscripcion.php?id=<?= $miInscripcion['idinscripcion'] ?>"
                                class="btn btn-warning w-100">
                                <i class="bi bi-credit-card me-2"></i>Completar Pago
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>