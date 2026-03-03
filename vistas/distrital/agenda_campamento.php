<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol distrital
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header("Location: ../../index.php");
    exit();
}

// Usar controlador siguiendo patrón MVC
require_once(__DIR__ . '/../../controladores/ControladorAgenda.php');

$usuario = $_SESSION['usuario'];
$distrito_id = $usuario['distrito_id'] ?? $_SESSION['distrito_id'] ?? null;

if (!$distrito_id) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Usuario sin distrito asignado'];
    header('Location: dashboard.php');
    exit();
}

$controladorAgenda = new ControladorAgenda();
$idCampamento = $_GET['campamento'] ?? null;

if (!$idCampamento) {
    header('Location: campamentos_distrito.php');
    exit();
}

// Obtener agenda usando el controlador (MVC) con validación de departamento
$resultado = $controladorAgenda->obtenerAgendaCampamento($idCampamento, $distrito_id);

if (!$resultado['success']) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => $resultado['message']];
    header('Location: campamentos_distrito.php');
    exit();
}

// Extraer datos del resultado
$campamento = $resultado['campamento'];
$agenda = $resultado['agenda'];
$agendaPorDia = $resultado['agendaPorDia'];

include 'header.php';
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="campamentos_distrito.php">Campamentos</a></li>
                    <li class="breadcrumb-item"><a
                            href="ver_campamento.php?id=<?= $idCampamento ?>"><?= htmlspecialchars($campamento['nombre_campamento']) ?></a>
                    </li>
                    <li class="breadcrumb-item active">Agenda</li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="fw-bold mb-0">
                    <i class="bi bi-calendar-week me-2 text-primary"></i>Agenda del Campamento
                </h1>
                <a href="crear_actividad.php?campamento=<?= $idCampamento ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Nueva Actividad
                </a>
            </div>
        </div>
    </div>

    <!-- Información del Campamento -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="fw-bold mb-2"><?= htmlspecialchars($campamento['nombre_campamento']) ?></h5>
                    <p class="text-muted mb-0">
                        <i class="bi bi-calendar-event me-2"></i>
                        <?= date('d/m/Y', strtotime($campamento['fecha_inicio'])) ?> -
                        <?= date('d/m/Y', strtotime($campamento['fecha_fin'])) ?>
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <span class="badge bg-primary fs-6"><?= count($agenda) ?> actividades</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Agenda por Día -->
    <?php if (!empty($agendaPorDia)): ?>
        <?php foreach ($agendaPorDia as $fecha => $actividades): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar-day me-2"></i>
                        <?= date('l, d \d\e F \d\e Y', strtotime($fecha)) ?>
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <?php foreach ($actividades as $act): ?>
                            <div class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <div class="bg-primary bg-opacity-10 p-3 rounded text-center" style="min-width: 90px;">
                                            <div class="fw-bold text-primary fs-4">
                                                <?= date('H:i', strtotime($act['fecha_hora'])) ?>
                                            </div>
                                            <small class="text-muted">Orden: <?= $act['orden'] ?? 0 ?></small>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <h5 class="mb-1 fw-bold"><?= htmlspecialchars($act['titulo']) ?></h5>
                                        <?php if (!empty($act['descripcion'])): ?>
                                            <p class="mb-2 text-muted"><?= htmlspecialchars($act['descripcion']) ?></p>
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
                                    <div class="col-auto">
                                        <div class="btn-group">
                                            <a href="editar_actividad.php?id=<?= $act['id'] ?>"
                                                class="btn btn-sm btn-outline-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-danger"
                                                onclick="confirmarEliminar(<?= $act['id'] ?>)">
                                                <i class="bi bi-trash"></i>
                                            </button>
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
                <h5 class="mt-3">No hay actividades programadas</h5>
                <p class="text-muted">Comienza creando la primera actividad para este campamento</p>
                <a href="crear_actividad.php?campamento=<?= $idCampamento ?>" class="btn btn-primary mt-2">
                    <i class="bi bi-plus-circle me-2"></i>Crear Primera Actividad
                </a>
            </div>
        </div>
    <?php endif; ?>

</div>

<script>
    function confirmarEliminar(id) {
        if (confirm('¿Estás seguro de eliminar esta actividad?')) {
            window.location.href = 'eliminar_actividad.php?id=' + id + '&campamento=<?= $idCampamento ?>';
        }
    }
</script>

<?php include 'footer.php'; ?>