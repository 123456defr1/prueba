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
require_once __DIR__ . '/includes/helper_permisos.php';

require_once __DIR__ . '/../../controladores/controlador_campamento.php';

$controladorReporte = new ControladorReporte();
$controladorCampamento = new controlador_campamento();

// Obtener departamento del usuario
$iddepartamento_usuario = obtenerDepartamentoUsuario();

// Obtener campamentos para el filtro
$campamentos = $controladorCampamento->listarCampamentosPorDepartamento($iddepartamento_usuario);

// Capturar filtro de campaña
$idcampamento = $_GET['campamento'] ?? null;

// Obtener datos de distritos (filtrados por campaña si existe)
$reporteDistritosCompleto = $controladorReporte->obtenerReporteDistritos($idcampamento);

// Filtrar solo los distritos del departamento del usuario nacional
$reporteDistritos = $reporteDistritosCompleto; // Si ya filtro por campaña e iddep, el modelo ya hizo parte, pero verificamos propiedad
if ($iddepartamento_usuario) {
    $reporteDistritos = [];
    foreach ($reporteDistritosCompleto as $distrito) {
        if (isset($distrito['iddepartamento']) && $distrito['iddepartamento'] == $iddepartamento_usuario) {
            $reporteDistritos[] = $distrito;
        }
    }
}

// Exportar a CSV
if (isset($_GET['exportar']) && $_GET['exportar'] === 'csv' && !empty($reporteDistritos)) {
    $controladorReporte->exportarCSV($reporteDistritos, 'reporte_distritos_' . date('Y-m-d'));
}

// header.php incluido por index.php
?>

<style>
    :root {
        --primary-red: #741d2d;
        --primary-light: #a02838;
        --accent-gold: #fbbf24;
    }

    .hero-section {
        background: linear-gradient(135deg, var(--primary-red) 0%, var(--primary-light) 100%);
        color: white;
        padding: 2.5rem 0;
        margin: -1.5rem -1.5rem 2rem -1.5rem;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 4px 15px rgba(116, 29, 45, 0.3);
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(251, 191, 36, 0.2) 0%, transparent 70%);
    }

    .hero-icon {
        font-size: 3rem;
        color: var(--accent-gold);
        margin-bottom: 1rem;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    @media print {
        .no-print {
            display: none !important;
        }

        .hero-section {
            background: #741d2d !important;
            margin: 0;
        }
    }
</style>


<!-- Hero Section -->
<div class="hero-section mb-4">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="hero-icon">
                    <i class="bi bi-map"></i>
                </div>
                <h1 class="display-5 fw-bold mb-2">
                    <?php 
                    $titulo_reporte = 'Reporte por Distritos (General)';
                    if ($idcampamento) {
                        foreach ($campamentos as $c) {
                             // Compatibilidad de llaves
                             $idc = $c['idactividad'] ?? $c['idcampamento'] ?? $c['id'] ?? null;
                            if ($idc == $idcampamento) {
                                $titulo_reporte = 'Distritos: ' . htmlspecialchars($c['nombre'] ?? $c['nombre_campamento']);
                                break;
                            }
                        }
                    }
                    echo $titulo_reporte;
                    ?>
                </h1>
                <p class="lead mb-0 opacity-90">
                    Análisis comparativo de actividad por distrito
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="card border-0 shadow-sm mb-4 no-print">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Filtrar por Campamento</label>
                <select name="campamento" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos los campamentos (General)</option>
                    <?php foreach ($campamentos as $camp): ?>
                        <?php $val = $camp['idactividad'] ?? $camp['idcampamento'] ?? $camp['id']; ?>
                        <option value="<?= $val ?>" <?= ($idcampamento == $val) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($camp['nombre'] ?? $camp['nombre_campamento']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 text-end">
                <button type="button" class="btn btn-outline-dark me-2" onclick="window.print()">
                    <i class="bi bi-printer me-2"></i>Imprimir
                </button>
                <a href="?url=reportes_distritos&exportar=csv" class="btn btn-success">
                    <i class="bi bi-file-earmark-excel me-2"></i>Exportar CSV
                </a>
            </div>
        </form>
    </div>
</div>

<?php if (!empty($reporteDistritos)): ?>

    <!-- Tabla de Distritos -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Resumen por Distrito (<?= count($reporteDistritos) ?> distritos)</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Distrito</th>
                            <th>Departamento</th>
                            <th>Usuarios</th>
                            <th>Inscripciones</th>
                            <th>Confirmadas</th>
                            <th>Total Recaudado</th>
                            <th>% Conversión</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $contador = 1;
                        $totales = [
                            'usuarios' => 0,
                            'inscripciones' => 0,
                            'confirmadas' => 0,
                            'recaudado' => 0
                        ];

                        foreach ($reporteDistritos as $dist):
                            $totales['usuarios'] += $dist['total_usuarios'];
                            $totales['inscripciones'] += $dist['total_inscripciones'];
                            $totales['confirmadas'] += $dist['inscripciones_confirmadas'];
                            $totales['recaudado'] += $dist['total_recaudado'];

                            $porcentaje_conversion = $dist['total_inscripciones'] > 0
                                ? round(($dist['inscripciones_confirmadas'] / $dist['total_inscripciones']) * 100, 1)
                                : 0;
                            ?>
                            <tr>
                                <td><?= $contador++ ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($dist['distrito_nombre']) ?></td>
                                <td><?= htmlspecialchars($dist['departamento_nombre']) ?></td>
                                <td>
                                    <span class="badge bg-secondary"><?= number_format($dist['total_usuarios']) ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?= number_format($dist['total_inscripciones']) ?></span>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-success"><?= number_format($dist['inscripciones_confirmadas']) ?></span>
                                </td>
                                <td class="fw-bold text-success">
                                    $<?= number_format($dist['total_recaudado'], 2) ?>
                                </td>
                                <td>
                                    <div class="progress" style="height: 25px; min-width: 80px;">
                                        <div class="progress-bar bg-info" style="width: <?= $porcentaje_conversion ?>%">
                                            <?= $porcentaje_conversion ?>%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr class="fw-bold">
                            <td colspan="3">TOTALES</td>
                            <td><span class="badge bg-secondary fs-6"><?= number_format($totales['usuarios']) ?></span>
                            </td>
                            <td><span class="badge bg-primary fs-6"><?= number_format($totales['inscripciones']) ?></span>
                            </td>
                            <td><span class="badge bg-success fs-6"><?= number_format($totales['confirmadas']) ?></span>
                            </td>
                            <td class="text-success fs-5">$<?= number_format($totales['recaudado'], 2) ?></td>
                            <td>
                                <?php
                                $conversion_total = $totales['inscripciones'] > 0
                                    ? round(($totales['confirmadas'] / $totales['inscripciones']) * 100, 1)
                                    : 0;
                                ?>
                                <span class="badge bg-info fs-6"><?= $conversion_total ?>%</span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Gráficos Visuales -->
    <div class="row mt-4 g-4">

        <!-- Top 5 Distritos por Inscripciones -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Top 5 Distritos - Inscripciones</h5>
                </div>
                <div class="card-body">
                    <?php
                    $top5_inscripciones = array_slice($reporteDistritos, 0, 5);
                    $max_inscripciones = max(array_column($top5_inscripciones, 'total_inscripciones'));
                    ?>
                    <?php foreach ($top5_inscripciones as $dist): ?>
                        <?php
                        $ancho = $max_inscripciones > 0
                            ? ($dist['total_inscripciones'] / $max_inscripciones) * 100
                            : 0;
                        ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-bold"><?= htmlspecialchars($dist['distrito_nombre']) ?></span>
                                <span class="badge bg-primary"><?= $dist['total_inscripciones'] ?></span>
                            </div>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-primary" style="width: <?= $ancho ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Top 5 Distritos por Recaudación -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Top 5 Distritos - Recaudación</h5>
                </div>
                <div class="card-body">
                    <?php
                    // Ordenar por total recaudado
                    usort($reporteDistritos, function ($a, $b) {
                        return $b['total_recaudado'] <=> $a['total_recaudado'];
                    });
                    $top5_recaudacion = array_slice($reporteDistritos, 0, 5);
                    $max_recaudado = max(array_column($top5_recaudacion, 'total_recaudado'));
                    ?>
                    <?php foreach ($top5_recaudacion as $dist): ?>
                        <?php
                        $ancho = $max_recaudado > 0
                            ? ($dist['total_recaudado'] / $max_recaudado) * 100
                            : 0;
                        ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-bold"><?= htmlspecialchars($dist['distrito_nombre']) ?></span>
                                <span class="badge bg-success">$<?= number_format($dist['total_recaudado'], 2) ?></span>
                            </div>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-success" style="width: <?= $ancho ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
            <p class="text-muted mt-3">No hay datos de distritos disponibles</p>
        </div>
    </div>
<?php endif; ?>
</div>

<?php // footer.php incluido por index.php ?>