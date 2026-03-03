<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol nacional
if (
    !isset($_SESSION['usuario']) || $_SESSION['usuario']['id

rol'] != 1
) {
    header("Location: ../../index.php");
    exit();
}

$usuario = $_SESSION['usuario'];

// Incluir controladores
require_once(__DIR__ . '/../../controladores/ControladorReporte.php');

$controladorReporte = new ControladorReporte();

// Obtener estadísticas generales
$estadisticas = $controladorReporte->obtenerEstadisticasGenerales();

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <!-- Encabezado -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-bar-chart-line me-2 text-primary"></i>Estadísticas Generales
            </h1>
            <p class="text-muted">Panorama general del sistema a nivel nacional</p>
        </div>
    </div>

    <!-- Tarjetas de KPIs Principales -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 bg-gradient"
                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-0 opacity-75">Total Usuarios</p>
                            <h2 class="mb-0 fw-bold"><?= number_format($estadisticas['total_usuarios']) ?></h2>
                        </div>
                        <div>
                            <i class="bi bi-people-fill" style="font-size: 3rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 bg-gradient"
                style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-0 opacity-75">Campamentos</p>
                            <h2 class="mb-0 fw-bold"><?= number_format($estadisticas['total_campamentos']) ?></h2>
                        </div>
                        <div>
                            <i class="bi bi-tree-fill" style="font-size: 3rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 bg-gradient"
                style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-0 opacity-75">Inscripciones</p>
                            <h2 class="mb-0 fw-bold"><?= number_format($estadisticas['total_inscripciones']) ?></h2>
                        </div>
                        <div>
                            <i class="bi bi-ticket-perforated-fill" style="font-size: 3rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 bg-gradient"
                style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-0 opacity-75">Total Recaudado</p>
                            <h2 class="mb-0 fw-bold">$<?= number_format($estadisticas['total_recaudado'], 2) ?></h2>
                        </div>
                        <div>
                            <i class="bi bi-currency-dollar" style="font-size: 3rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas por Distrito -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-map me-2"></i>Distritos Activos</h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-geo-alt-fill text-info" style="font-size: 4rem;"></i>
                    </div>
                    <h1 class="display-4 fw-bold text-info mb-0"><?= number_format($estadisticas['total_distritos']) ?>
                    </h1>
                    <p class="text-muted mt-2">Distritos registrados en el sistema</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-calculator me-2"></i>Promedio por Campamento</h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-person-check-fill text-success" style="font-size: 4rem;"></i>
                    </div>
                    <?php
                    $promedio = $estadisticas['total_campamentos'] > 0
                        ? round($estadisticas['total_inscripciones'] / $estadisticas['total_campamentos'], 1)
                        : 0;
                    ?>
                    <h1 class="display-4 fw-bold text-success mb-0"><?= number_format($promedio, 1) ?></h1>
                    <p class="text-muted mt-2">Inscripciones promedio por campamento</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Enlaces Rápidos a Reportes -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0"><i class="bi bi-speedometer2 me-2"></i>Acceso Rápido a Reportes</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="reportes_inscripciones.php" class="text-decoration-none">
                        <div class="card border-primary h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-graph-up text-primary" style="font-size: 2rem;"></i>
                                <h6 class="mt-2 mb-0">Reporte de Inscripciones</h6>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="reportes_asistencia.php" class="text-decoration-none">
                        <div class="card border-success h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-clipboard-check text-success" style="font-size: 2rem;"></i>
                                <h6 class="mt-2 mb-0">Reporte de Asistencia</h6>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="reportes_distritos.php" class="text-decoration-none">
                        <div class="card border-info h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-map text-info" style="font-size: 2rem;"></i>
                                <h6 class="mt-2 mb-0">Reporte por Distritos</h6>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="dashboard_analytics.php" class="text-decoration-none">
                        <div class="card border-warning h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-bar-chart-line text-warning" style="font-size: 2rem;"></i>
                                <h6 class="mt-2 mb-0">Dashboard Analytics</h6>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

<?php // footer.php incluido por index.php ?>