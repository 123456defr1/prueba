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

// Incluir controladores necesarios
require_once __DIR__ . '/../../controladores/ControladorReporte.php';
require_once __DIR__ . '/../../controladores/controlador_campamento.php';
require_once __DIR__ . '/../../controladores/controlador_distrito.php';
require_once __DIR__ . '/includes/helper_permisos.php';

$controladorReporte = new ControladorReporte();
$controladorCampamento = new controlador_campamento();
$controladorDistrito = new controlador_distrito();

// Obtener departamento del usuario nacional
$iddepartamento = obtenerDepartamentoUsuario();

// Obtener campamentos y distritos del departamento
$campamentos = $controladorCampamento->listarCampamentosPorDepartamento($iddepartamento);
$distritos = $controladorDistrito->obtenerDistritosPorDepartamento($iddepartamento);

// Obtener filtros de la URL
$filtros = [
    'idcampamento' => $_GET['campamento'] ?? null,
    'iddistrito' => $_GET['distrito'] ?? null,
    'estado_pago' => $_GET['estado'] ?? null,
    'fecha_desde' => $_GET['fecha_desde'] ?? null,
    'fecha_hasta' => $_GET['fecha_hasta'] ?? null,
    'iddepartamento' => $iddepartamento // Filtrar por departamento del usuario
];

// Obtener reporte si hay filtros aplicados
$inscripciones = [];
$estadisticas = [
    'total_inscripciones' => 0,
    'pagos_completados' => 0,
    'pagos_pendientes' => 0,
    'pagos_aprobados' => 0,
    'total_recaudado' => 0
];

if (array_filter($filtros, fn($v) => $v !== null && $v !== '')) {
    $resultado = $controladorReporte->obtenerReporteInscripciones($filtros);
    if ($resultado['success']) {
        $inscripciones = $resultado['inscripciones'] ?? [];

        // Calcular estadísticas a partir de los datos
        $estadisticas['total_inscripciones'] = count($inscripciones);
        $estadisticas['pagos_completados'] = count(array_filter($inscripciones, fn($i) => $i['estado_pago'] === 'completado' || $i['estado_pago'] === 'pagado'));
        $estadisticas['pagos_pendientes'] = count(array_filter($inscripciones, fn($i) => $i['estado_pago'] === 'pendiente'));
        $estadisticas['pagos_aprobados'] = count(array_filter($inscripciones, fn($i) => $i['estado_pago'] === 'aprobado' || $i['estado_pago'] === 'validado'));
        $estadisticas['total_recaudado'] = array_sum(array_column($inscripciones, 'monto_pagado'));
    }
}

// No incluir header.php aquí - index.php ya lo incluye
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

        .card {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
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
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <h1 class="display-5 fw-bold mb-2">
                    <?php 
                    $titulo_reporte = 'Reporte de Inscripciones General';
                    if (!empty($filtros['idcampamento'])) {
                        foreach ($campamentos as $c) {
                            // Verificar ambas claves posibles (idcampamento o id)
                            $id_c = $c['idcampamento'] ?? $c['id'] ?? null;
                            if ($id_c == $filtros['idcampamento']) {
                                $titulo_reporte = 'Reporte: ' . htmlspecialchars($c['nombre'] ?? $c['nombre_campamento']);
                                break;
                            }
                        }
                    }
                    echo $titulo_reporte;
                    ?>
                </h1>
                <p class="lead mb-0 opacity-90">
                    Visualiza estadísticas y métricas de inscripciones a nivel nacional
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="card border-0 shadow-sm mb-4 no-print">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filtros de Búsqueda</h5>
    </div>
    <div class="card-body">
        <form method="GET" id="formFiltros">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Campamento</label>
                    <select name="campamento" class="form-select">
                        <option value="">Todos los campamentos</option>
                        <?php foreach ($campamentos as $camp): ?>
                            <option value="<?= $camp['idcampamento'] ?? $camp['id'] ?? '' ?>"
                                <?= (isset($filtros['idcampamento']) && $filtros['idcampamento'] == ($camp['idcampamento'] ?? $camp['id'] ?? '')) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($camp['nombre'] ?? $camp['nombre_campamento'] ?? 'Sin nombre') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Distrito</label>
                    <select name="distrito" class="form-select">
                        <option value="">Todos los distritos</option>
                        <?php foreach ($distritos as $dist): ?>
                            <option value="<?= $dist['iddistrito'] ?>" <?= ($filtros['iddistrito'] == $dist['iddistrito']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($dist['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Estado de Pago</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="pendiente" <?= ($filtros['estado_pago'] == 'pendiente') ? 'selected' : '' ?>>
                            Pendiente</option>
                        <option value="completado" <?= ($filtros['estado_pago'] == 'completado') ? 'selected' : '' ?>>
                            Completado</option>
                        <option value="aprobado" <?= ($filtros['estado_pago'] == 'aprobado') ? 'selected' : '' ?>>
                            Aprobado</option>
                        <option value="rechazado" <?= ($filtros['estado_pago'] == 'rechazado') ? 'selected' : '' ?>>
                            Rechazado</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Fecha Desde</label>
                    <input type="date" name="fecha_desde" class="form-control"
                        value="<?= $filtros['fecha_desde'] ?? '' ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Fecha Hasta</label>
                    <input type="date" name="fecha_hasta" class="form-control"
                        value="<?= $filtros['fecha_hasta'] ?? '' ?>">
                </div>

                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search me-2"></i>Buscar
                    </button>
                    <a href="reportes_inscripciones.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if (!empty($estadisticas)): ?>
    <!-- Tarjetas de Estadísticas -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-people-fill text-primary" style="font-size: 2rem;"></i>
                    <h3 class="mb-0 fw-bold text-primary mt-2">
                        <?= number_format($estadisticas['total_inscripciones']) ?>
                    </h3>
                    <p class="mb-0 text-muted small">Total Inscripciones</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                    <h3 class="mb-0 fw-bold text-success mt-2">
                        <?= number_format($estadisticas['pagos_completados']) ?>
                    </h3>
                    <p class="mb-0 text-muted small">Pagos Completados</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-clock-fill text-warning" style="font-size: 2rem;"></i>
                    <h3 class="mb-0 fw-bold text-warning mt-2">
                        <?= number_format($estadisticas['pagos_pendientes']) ?>
                    </h3>
                    <p class="mb-0 text-muted small">Pagos Pendientes</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-currency-dollar text-info" style="font-size: 2rem;"></i>
                    <h3 class="mb-0 fw-bold text-info mt-2">$
                        <?= number_format($estadisticas['total_recaudado'], 2) ?>
                    </h3>
                    <p class="mb-0 text-muted small">Total Recaudado</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráfico de Progreso -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Distribución de Pagos</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <?php
                $porcentaje_completados = $estadisticas['total_inscripciones'] > 0
                    ? round(($estadisticas['pagos_completados'] / $estadisticas['total_inscripciones']) * 100, 1)
                    : 0;
                $porcentaje_pendientes = $estadisticas['total_inscripciones'] > 0
                    ? round(($estadisticas['pagos_pendientes'] / $estadisticas['total_inscripciones']) * 100, 1)
                    : 0;
                $porcentaje_aprobados = $estadisticas['total_inscripciones'] > 0
                    ? round(($estadisticas['pagos_aprobados'] / $estadisticas['total_inscripciones']) * 100, 1)
                    : 0;
                ?>
                <div class="col-md-12">
                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span><strong>Completados:</strong>
                            <?= $estadisticas['pagos_completados'] ?>
                        </span>
                        <span class="badge bg-success">
                            <?= $porcentaje_completados ?>%
                        </span>
                    </div>
                    <div class="progress mb-3" style="height: 25px;">
                        <div class="progress-bar bg-success" style="width: <?= $porcentaje_completados ?>%">
                            <?= $porcentaje_completados ?>%
                        </div>
                    </div>

                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span><strong>Pendientes:</strong>
                            <?= $estadisticas['pagos_pendientes'] ?>
                        </span>
                        <span class="badge bg-warning text-dark">
                            <?= $porcentaje_pendientes ?>%
                        </span>
                    </div>
                    <div class="progress mb-3" style="height: 25px;">
                        <div class="progress-bar bg-warning" style="width: <?= $porcentaje_pendientes ?>%">
                            <?= $porcentaje_pendientes ?>%
                        </div>
                    </div>

                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span><strong>Aprobados:</strong>
                            <?= $estadisticas['pagos_aprobados'] ?>
                        </span>
                        <span class="badge bg-info">
                            <?= $porcentaje_aprobados ?>%
                        </span>
                    </div>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-info" style="width: <?= $porcentaje_aprobados ?>%">
                            <?= $porcentaje_aprobados ?>%
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla Detallada -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Detalle de Inscripciones (
                <?= count($inscripciones) ?> resultados)
            </h5>
            <div class="btn-group no-print">
                <button class="btn btn-sm btn-outline-primary" onclick="window.print()">
                    <i class="bi bi-printer me-2"></i>Imprimir
                </button>
                <a href="?<?= http_build_query(array_merge($filtros, ['exportar' => 'csv'])) ?>"
                    class="btn btn-sm btn-outline-success">
                    <i class="bi bi-file-earmark-excel me-2"></i>Exportar CSV
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Fecha</th>
                            <th>Participante</th>
                            <th>Teléfono</th>
                            <th>Distrito</th>
                            <th>Campamento</th>
                            <th>Monto</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($inscripciones as $insc): ?>
                            <tr>
                                <td>
                                    <?= $insc['idinscripcion'] ?>
                                </td>
                                <td>
                                    <?= date('d/m/Y', strtotime($insc['fecha_inscripcion'])) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($insc['nombre_persona'] . ' ' . $insc['apellido']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($insc['telefono']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($insc['distrito_nombre'] ?? 'N/A') ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($insc['nombre_campamento']) ?>
                                </td>
                                <td class="fw-bold">$
                                    <?= number_format($insc['monto_pagado'], 2) ?>
                                </td>
                                <td>
                                    <?php
                                    switch ($insc['estado_pago']) {
                                        case 'completado':
                                            $badge = 'success';
                                            break;
                                        case 'pendiente':
                                            $badge = 'warning';
                                            break;
                                        case 'aprobado':
                                            $badge = 'info';
                                            break;
                                        case 'rechazado':
                                            $badge = 'danger';
                                            break;
                                        default:
                                            $badge = 'secondary';
                                    }
                                    ?>
                                    <span class="badge bg-<?= $badge ?>">
                                        <?= ucfirst($insc['estado_pago']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php elseif (array_filter($filtros)): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
            <p class="text-muted mt-3">No se encontraron resultados con los filtros seleccionados</p>
        </div>
    </div>
<?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-funnel text-muted" style="font-size: 3rem;"></i>
            <p class="text-muted mt-3">Selecciona al menos un filtro para generar el reporte</p>
        </div>
    </div>
<?php endif; ?>
</div>

<?php // No incluir footer.php aquí - index.php ya lo incluye ?>