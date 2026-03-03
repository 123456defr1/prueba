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

// Incluir controladores necesarios
require_once(__DIR__ . '/../../controladores/controlador_inscripcion.php');

// Obtener distrito del usuario
$distrito_id = $_SESSION['distrito_id'] ?? $_SESSION['usuario']['distrito_id'] ?? null;
$campamento_id = $_GET['campamento'] ?? null;

// Obtener datos del reporte
$controlador = new ControladorInscripcion();
$resultado = $controlador->obtenerReporteInscripciones($distrito_id, $campamento_id);

// Verificar si hubo un error
if (!$resultado['success']) {
    echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Error</title>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css' rel='stylesheet'></head>";
    echo "<body><div class='container mt-5'><div class='alert alert-danger'>";
    echo "<h4>Error: " . htmlspecialchars($resultado['message'] ?? 'Error desconocido') . "</h4>";
    echo "<a href='index.php' class='btn btn-primary'>Volver al inicio</a>";
    echo "</div></div></body></html>";
    exit();
}

$data = $resultado['data'];
$campamentos = $data['campamentos'];
$estadisticas = $data['estadisticas'];

// Incluir la vista
include 'header.php';
?>

<div class="container-fluid px-4">
    <!-- Encabezado -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-graph-up me-2 text-primary"></i>Reporte de Inscripciones
            </h1>
            <p class="text-muted">Visualiza estadísticas y métricas de inscripciones</p>
        </div>
    </div>

    <!-- Selector de Campamento -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET">
                <div class="row align-items-end g-3">
                    <div class="col-md-10">
                        <label class="form-label"><strong>Seleccionar Campamento</strong></label>
                        <select name="campamento" class="form-select" required>
                            <option value="">-- Seleccione un campamento --</option>
                            <?php if (empty($campamentos)): ?>
                                <option value="" disabled>⚠️ No hay campamentos para tu distrito (ID: <?= $distrito_id ?>)
                                </option>
                            <?php endif; ?>
                            <?php foreach ($campamentos as $camp): ?>
                                <option value="<?= $camp['idactividad'] ?>" <?= $campamento_id == $camp['idactividad'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($camp['nombre']) ?> -
                                    <?= date('d/m/Y', strtotime($camp['fecha_inicio'])) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (empty($campamentos)): ?>
                            <div class="form-text text-danger">
                                <i class="bi bi-exclamation-triangle"></i>
                                No se encontraron campamentos asignados a tu distrito.
                                <a href="actualizar_sesion.php" class="text-primary">Actualizar sesión</a>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-2"></i>Generar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if ($campamento_id && !empty($estadisticas)): ?>
        <!-- Tarjetas de Resumen -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="mb-0 fw-bold text-primary"><?= $estadisticas['total'] ?></h3>
                        <p class="mb-0 text-muted small">Total Inscripciones</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="mb-0 fw-bold text-success"><?= $estadisticas['validados'] ?></h3>
                        <p class="mb-0 text-muted small">Validados</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="mb-0 fw-bold text-warning"><?= $estadisticas['pendientes'] ?></h3>
                        <p class="mb-0 text-muted small">Pendientes</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="mb-0 fw-bold text-info"><?= $estadisticas['pagados'] ?></h3>
                        <p class="mb-0 text-muted small">Pagados</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Recaudado -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-success text-white">
                    <div class="card-body text-center">
                        <h2 class="mb-0 fw-bold">$<?= number_format($estadisticas['total_recaudado'], 2) ?></h2>
                        <p class="mb-0"><i class="bi bi-cash-coin me-2"></i>Total Recaudado</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráfico de Progreso -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Progreso de Validación</h5>
            </div>
            <div class="card-body">
                <div class="mb-2 d-flex justify-content-between">
                    <span>Validados</span>
                    <span class="fw-bold"><?= $estadisticas['porcentaje_validados'] ?>%</span>
                </div>
                <div class="progress" style="height: 25px;">
                    <div class="progress-bar bg-success" role="progressbar"
                        style="width: <?= $estadisticas['porcentaje_validados'] ?>%"
                        aria-valuenow="<?= $estadisticas['porcentaje_validados'] ?>" aria-valuemin="0" aria-valuemax="100">
                        <?= $estadisticas['porcentaje_validados'] ?>%
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla Detallada -->
        <?php if (!empty($estadisticas['inscripciones'])): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Detalle de Inscripciones</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Participante</th>
                                    <th>Estado</th>
                                    <th>Monto Pagado</th>
                                    <th>Fecha Inscripción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($estadisticas['inscripciones'] as $index => $inscripcion): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= htmlspecialchars($inscripcion['nombre_completo'] ?? 'N/A') ?></td>
                                        <td>
                                            <span class="badge bg-<?= getBadgeClass($inscripcion['estado_pago'] ?? '') ?>">
                                                <?= ucfirst($inscripcion['estado_pago'] ?? 'pendiente') ?>
                                            </span>
                                        </td>
                                        <td>$<?= number_format($inscripcion['monto_pagado'] ?? 0, 2) ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($inscripcion['fecha_inscripcion'] ?? 'now')) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    <?php elseif ($campamento_id): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">No hay datos para generar el reporte</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
// Agregar función auxiliar para las clases de los badges
if (!function_exists('getBadgeClass')) {
    function getBadgeClass($estado)
    {
        switch ($estado) {
            case 'validado':
                return 'success';
            case 'pagado':
                return 'info';
            case 'pendiente':
                return 'warning';
            default:
                return 'secondary';
        }
    }
}

include 'footer.php';
?>