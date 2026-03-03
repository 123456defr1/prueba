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

$usuario = $_SESSION['usuario'];

// Incluir controladores
require_once(__DIR__ . '/../../controladores/ControladorReporte.php');

$controladorReporte = new ControladorReporte();

// Obtener datos para analytics
$datosAnalytics = $controladorReporte->obtenerDatosAnalytics();
$estadisticasGenerales = $controladorReporte->obtenerEstadisticasGenerales();

// header.php incluido por index.php
?>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<style>
    .analytics-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .analytics-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15) !important;
    }

    .metric-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        padding: 20px;
        color: white;
    }
</style>

<div class="container-fluid px-4">

    <!-- Encabezado -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard Analytics
            </h1>
            <p class="text-muted">Análisis avanzado y tendencias del sistema en tiempo real</p>
        </div>
    </div>

    <!-- KPIs Principales -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm analytics-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Usuarios</p>
                            <h2 class="mb-0 fw-bold"><?= number_format($estadisticasGenerales['total_usuarios']) ?></h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-people-fill text-primary fs-3"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-success"><i class="bi bi-arrow-up"></i> Activos</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm analytics-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Campamentos</p>
                            <h2 class="mb-0 fw-bold"><?= number_format($estadisticasGenerales['total_campamentos']) ?>
                            </h2>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-tree-fill text-success fs-3"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-info">Total</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm analytics-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Inscripciones</p>
                            <h2 class="mb-0 fw-bold"><?= number_format($estadisticasGenerales['total_inscripciones']) ?>
                            </h2>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-ticket-perforated-fill text-info fs-3"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-primary">Registradas</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm analytics-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Recaudado</p>
                            <h2 class="mb-0 fw-bold">$<?= number_format($estadisticasGenerales['total_recaudado'], 0) ?>
                            </h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-currency-dollar text-warning fs-3"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-success"><i class="bi bi-arrow-up"></i> Total</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos -->
    <div class="row g-4 mb-4">

        <!-- Gráfico de Inscripciones por Mes -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Inscripciones por Mes (Últimos 6 Meses)</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartInscripcionesMes" height="80"></canvas>
                </div>
            </div>
        </div>

        <!-- Gráfico de Pagos por Estado -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Distribución de Pagos</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartPagosEstado"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Distritos y Campamentos Próximos -->
    <div class="row g-4 mb-4">

        <!-- Top 5 Distritos -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-trophy me-2 text-warning"></i>Top 5 Distritos - Inscripciones</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartTopDistritos" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Campamentos Próximos -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-calendar-event me-2 text-success"></i>Campamentos Próximos</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($datosAnalytics['campamentos_proximos'])): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($datosAnalytics['campamentos_proximos'] as $camp): ?>
                                <div class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1 fw-bold"><?= htmlspecialchars($camp['nombre_campamento']) ?></h6>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar3"></i>
                                                <?= date('d/m/Y', strtotime($camp['fecha_inicio'])) ?> -
                                                <?= date('d/m/Y', strtotime($camp['fecha_fin'])) ?>
                                            </small>
                                        </div>
                                        <span class="badge bg-primary"><?= $camp['inscritos'] ?> inscritos</span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-calendar-x" style="font-size: 2rem;"></i>
                            <p class="mt-2">No hay campamentos próximos programados</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    // Datos de PHP a JavaScript
    const datosAnalytics = <?= json_encode($datosAnalytics) ?>;

    // Configuración de colores
    const colores = {
        primary: '#667eea',
        success: '#10b981',
        warning: '#f59e0b',
        danger: '#ef4444',
        info: '#3b82f6'
    };

    // Gráfico de Inscripciones por Mes
    const ctxInscripcionesMes = document.getElementById('chartInscripcionesMes').getContext('2d');
    new Chart(ctxInscripcionesMes, {
        type: 'line',
        data: {
            labels: datosAnalytics.inscripciones_por_mes.map(d => d.mes),
            datasets: [{
                label: 'Inscripciones',
                data: datosAnalytics.inscripciones_por_mes.map(d => d.total),
                borderColor: colores.primary,
                backgroundColor: colores.primary + '20',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Gráfico de Pagos por Estado
    const ctxPagosEstado = document.getElementById('chartPagosEstado').getContext('2d');
    const estadosColors = {
        'completado': colores.success,
        'pendiente': colores.warning,
        'aprobado': colores.info,
        'rechazado': colores.danger
    };

    new Chart(ctxPagosEstado, {
        type: 'doughnut',
        data: {
            labels: datosAnalytics.pagos_por_estado.map(d => d.estado_pago.charAt(0).toUpperCase() + d.estado_pago.slice(1)),
            datasets: [{
                data: datosAnalytics.pagos_por_estado.map(d => d.total),
                backgroundColor: datosAnalytics.pagos_por_estado.map(d => estadosColors[d.estado_pago] || colores.primary)
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Gráfico Top Distritos
    const ctxTopDistritos = document.getElementById('chartTopDistritos').getContext('2d');
    new Chart(ctxTopDistritos, {
        type: 'bar',
        data: {
            labels: datosAnalytics.top_distritos.map(d => d.distrito),
            datasets: [{
                label: 'Inscripciones',
                data: datosAnalytics.top_distritos.map(d => d.total_inscripciones),
                backgroundColor: colores.success,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            indexAxis: 'y',
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

<?php // footer.php incluido por index.php ?>