<?php
// Iniciar sesi&oacute;n
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$misInscripciones = $modeloInscripcion->obtenerPorUsuario($usuario['idusuario']);
if (!empty($misInscripciones)) {
    $idCampamento = $misInscripciones[0]['idcampamento'];
}

if (!$idCampamento) {
    $_SESSION['mensaje'] = ['tipo' => 'warning', 'texto' => 'No tienes inscripciones activas'];
    header('Location: campamentos.php');
    exit();
}

// Verificar que est&eacute; inscrito en el campamento
$miInscripcion = $modeloInscripcion->verificarInscripcion($usuario['idusuario'], $idCampamento);
if (!$miInscripcion) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'No est&aacute;s inscrito en este campamento'];
    header('Location: campamentos.php');
    exit();
}

$agenda = $modeloAgenda->obtenerAgendaPorCampamento($idCampamento);

// Agrupar por fecha
$agendaPorDia = [];
foreach ($agenda as $actividad) {
    $fecha = date('Y-m-d', strtotime($actividad['fecha_hora']));
    if (!isset($agendaPorDia[$fecha])) {
        $agendaPorDia[$fecha] = [];
    }
    $agendaPorDia[$fecha][] = $actividad;
}

include 'header.php';
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard_usuario.php">Inicio</a></li>
                    <li class="breadcrumb-item active">Mi Agenda</li>
                </ol>
            </nav>
            <h1 class="fw-bold mb-2">
                <i class="bi bi-calendar-week me-2 text-primary"></i>Mi Agenda Personal
            </h1>
            <p class="text-muted">Actividades programadas de tu campamento</p>
        </div>
    </div>

    <?php if (!empty($agendaPorDia)): ?>
        <?php foreach ($agendaPorDia as $fecha => $actividades): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar-day me-2"></i>
                        <?= strftime('%A, %d de %B de %Y', strtotime($fecha)) ?>
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <?php foreach ($actividades as $act): ?>
                            <div class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <div class="bg-primary bg-opacity-10 p-3 rounded text-center" style="min-width: 80px;">
                                            <div class="fw-bold text-primary fs-4">
                                                <?= date('H:i', strtotime($act['fecha_hora'])) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <h5 class="mb-1 fw-bold">
                                            <?= htmlspecialchars($act['titulo']) ?>
                                        </h5>
                                        <?php if (!empty($act['descripcion'])): ?>
                                            <p class="mb-2 text-muted small">
                                                <?= htmlspecialchars($act['descripcion']) ?>
                                            </p>
                                        <?php endif; ?>
                                        <div class="d-flex gap-3 small">
                                            <?php if (!empty($act['ubicacion'])): ?>
                                                <span>
                                                    <i class="bi bi-geo-alt text-danger me-1"></i>
                                                    <?= htmlspecialchars($act['ubicacion']) ?>
                                                </span>
                                            <?php endif; ?>
                                            <?php if (!empty($act['responsable_nombre'])): ?>
                                                <span>
                                                    <i class="bi bi-person text-success me-1"></i>
                                                    <?= htmlspecialchars($act['responsable_nombre']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-calendar-x text-muted" style="font-size: 4rem;"></i>
                <p class="text-muted mt-3 mb-0">No hay actividades programadas a&uacute;n</p>
            </div>
        </div>
    <?php endif; ?>

</div><?php include 'footer.php'; ?>