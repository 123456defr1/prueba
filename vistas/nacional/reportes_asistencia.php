<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol nacional
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 1) {
    header("Location: ../../index.php");
    exit();
}

// Campamento seleccionado
$idcampamento = $_GET['campamento'] ?? null;
$asistentes = [];
$estadisticas = [];
$campamento_info = null;

if ($idcampamento) {
    try {
        $asistentes = $controladorReporte->obtenerReporteAsistencia($idcampamento);
        $estadisticas = $controladorReporte->obtenerEstadisticasAsistencia($idcampamento);

        // Obtener información del campamento
        foreach ($campamentos as $camp) {
            if ($camp['idcampamento'] == $idcampamento) {
                $campamento_info = $camp;
                break;
            }
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Exportar a CSV
if (isset($_GET['exportar']) && $_GET['exportar'] === 'csv' && !empty($asistentes)) {
    $controladorReporte->exportarCSV($asistentes, 'asistencia_' . $idcampamento . '_' . date('Y-m-d'));
}

// header.php incluido por index.php
?>

<style>
    @media print {
        .no-print {
            display: none !important;
        }
    }
</style>

<div class="container-fluid px-4">

    <!-- Encabezado -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-clipboard-check me-2 text-success"></i>Reporte de Asistencia
            </h1>
            <p class="text-muted">Control y seguimiento de asistencia a campamentos</p>
        </div>
    </div>

    <!-- Selector de Campamento -->
    <div class="card border-0 shadow-sm mb-4 no-print">
        <div class="card-body">
            <form method="GET">
                <div class="row align-items-end g-3">
                    <div class="col-md-10">
                        <label class="form-label"><strong>Seleccionar Campamento</strong></label>
                        <select name="campamento" class="form-select" required>
                            <option value="">-- Seleccione un campamento --</option>
                            <?php foreach ($campamentos as $camp): ?>
                                <option value="<?= $camp['idcampamento'] ?>" <?= ($idcampamento == $camp['idcampamento']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($camp['nombre_campamento']) ?> -
                                    <?= date('d/m/Y', strtotime($camp['fecha_inicio'])) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-search me-2"></i>Generar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if ($idcampamento && !empty($estadisticas)): ?>

        <!-- Información del Campamento -->
        <?php if ($campamento_info): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold">
                        <?= htmlspecialchars($campamento_info['nombre_campamento']) ?>
                    </h5>
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <small class="text-muted">Fecha Inicio</small>
                            <p class="mb-0 fw-bold">
                                <?= date('d/m/Y', strtotime($campamento_info['fecha_inicio'])) ?>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Fecha Fin</small>
                            <p class="mb-0 fw-bold">
                                <?= date('d/m/Y', strtotime($campamento_info['fecha_fin'])) ?>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Ubicación</small>
                            <p class="mb-0 fw-bold">
                                <?= htmlspecialchars($campamento_info['ubicacion'] ?? 'No especificada') ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Estadísticas de Asistencia -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-people-fill text-primary" style="font-size: 2.5rem;"></i>
                        <h2 class="mb-0 fw-bold text-primary mt-2">
                            <?= number_format($estadisticas['total_inscritos']) ?>
                        </h2>
                        <p class="mb-0 text-muted">Total Inscritos</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 2.5rem;"></i>
                        <h2 class="mb-0 fw-bold text-success mt-2">
                            <?= number_format($estadisticas['confirmados']) ?>
                        </h2>
                        <p class="mb-0 text-muted">Confirmados</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-clock-fill text-warning" style="font-size: 2.5rem;"></i>
                        <h2 class="mb-0 fw-bold text-warning mt-2">
                            <?= number_format($estadisticas['pendientes']) ?>
                        </h2>
                        <p class="mb-0 text-muted">Pendientes</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Porcentaje de Confirmación -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Tasa de Confirmación</h5>
            </div>
            <div class="card-body">
                <?php
                $porcentaje_confirmados = $estadisticas['total_inscritos'] > 0
                    ? round(($estadisticas['confirmados'] / $estadisticas['total_inscritos']) * 100, 1)
                    : 0;
                ?>
                <div class="mb-2 d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Confirmados</span>
                    <span class="badge bg-success fs-6">
                        <?= $porcentaje_confirmados ?>%
                    </span>
                </div>
                <div class="progress" style="height: 30px;">
                    <div class="progress-bar bg-success" style="width: <?= $porcentaje_confirmados ?>%">
                        <?= $estadisticas['confirmados'] ?> de
                        <?= $estadisticas['total_inscritos'] ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de Asistentes por Distrito -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Lista de Asistentes por Distrito</h5>
                <div class="btn-group no-print">
                    <button class="btn btn-sm btn-outline-primary" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i>Imprimir
                    </button>
                    <a href="?campamento=<?= $idcampamento ?>&exportar=csv" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-file-earmark-excel me-2"></i>Exportar CSV
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0" id="tablaAsistentes">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Nombre Completo</th>
                                <th>Teléfono</th>
                                <th>Distrito</th>
                                <th>Estado</th>
                                <th>Fecha Inscripción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $distrito_actual = '';
                            $contador = 1;
                            foreach ($asistentes as $asist):
                                // Separador de distrito
                                if ($distrito_actual != $asist['distrito']):
                                    $distrito_actual = $asist['distrito'];
                                    ?>
                                    <tr class="table-secondary">
                                        <td colspan="6" class="fw-bold">
                                            <i class="bi bi-geo-alt-fill me-2"></i>
                                            <?= htmlspecialchars($distrito_actual ?? 'Sin Distrito') ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <tr>
                                    <td>
                                        <?= $contador++ ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($asist['nombre'] . ' ' . $asist['apellido']) ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($asist['telefono']) ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($asist['distrito'] ?? 'N/A') ?>
                                    </td>
                                    <td>
                                        <?php
                                        $badge = ($asist['estado_asistencia'] == 'Confirmado') ? 'success' : 'warning';
                                        ?>
                                        <span class="badge bg-<?= $badge ?>">
                                            <?= $asist['estado_asistencia'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= date('d/m/Y', strtotime($asist['fecha_inscripcion'])) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <?php elseif ($idcampamento): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">No hay inscripciones para este campamento</p>
            </div>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-calendar-event text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">Selecciona un campamento para ver el reporte de asistencia</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php // footer.php incluido por index.php ?>