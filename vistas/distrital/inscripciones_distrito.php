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

// Get user and district info
$usuario = $_SESSION['usuario'];
$distrito_id = $_SESSION['distrito_id'] ?? $usuario['distrito_id'] ?? null;

// Check if user has a district assigned
if (!$distrito_id) {
    die('Error: Usuario distrital sin distrito asignado');
}

// Include necessary controllers (MVC pattern)
require_once __DIR__ . '/../../controladores/controlador_inscripcion.php';
require_once __DIR__ . '/../../controladores/controlador_campamento.php';

// Initialize controllers
$controladorInscripcion = new ControladorInscripcion();
$controladorCampamento = new controlador_campamento();

// Get campaigns for this district through controller (MVC compliant)
$campamentos = $controladorCampamento->obtenerCampamentosDistrito($distrito_id);

// Obtener parámetros
$campamento_id = $_GET['campamento'] ?? null;
$inscripciones = [];
$stats_inscripciones = [];
$mensaje = '';
$tipo_mensaje = '';

// Procesar validación en lote
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['validar_lote'])) {
    $ids_seleccionados = $_POST['selected_inscripciones'] ?? [];

    if (!empty($ids_seleccionados)) {
        $resultado = $controladorInscripcion->validarEnLote($ids_seleccionados, $distrito_id);

        if ($resultado['success']) {
            $mensaje = $resultado['message'];
            $tipo_mensaje = 'success';
        } else {
            $mensaje = $resultado['message'];
            $tipo_mensaje = 'danger';
        }
    } else {
        $mensaje = 'No se seleccionaron inscripciones para validar';
        $tipo_mensaje = 'warning';
    }
}

// Obtener inscripciones con filtros
if ($campamento_id) {
    // Recoger filtros
    $filtros = [
        'estado_pago' => $_GET['estado'] ?? '',
        'metodo_pago' => $_GET['metodo'] ?? '',
        'fecha_desde' => $_GET['fecha_desde'] ?? '',
        'fecha_hasta' => $_GET['fecha_hasta'] ?? '',
        'busqueda' => $_GET['busqueda'] ?? ''
    ];

    $inscripciones = []; // Inicializar
    $resultado = $controladorInscripcion->obtenerInscripcionesConFiltros($campamento_id, $distrito_id, $filtros);
    if ($resultado['success']) {
        $inscripciones = $resultado['inscripciones'];
    }

    // Calcular estadísticas manualmente desde las inscripciones
    $stats_inscripciones = [
        'total' => count($inscripciones),
        'pendientes' => 0,
        'validados' => 0,
        'pagados' => 0,
        'total_recaudado' => 0
    ];

    foreach ($inscripciones as $insc) {
        if ($insc['estado_pago'] == 'pendiente') {
            $stats_inscripciones['pendientes']++;
        } elseif ($insc['estado_pago'] == 'validado') {
            $stats_inscripciones['validados']++;
        } elseif ($insc['estado_pago'] == 'pagado') {
            $stats_inscripciones['pagados']++;
        }
        $stats_inscripciones['total_recaudado'] += floatval($insc['monto_pagado'] ?? 0);
    }

    // DEBUG: Log calculated statistics
    error_log("=== STATS CALCULATION ===");
    error_log("Campamento ID: " . $campamento_id);
    error_log("Inscripciones count: " . count($inscripciones));
    error_log("Estadisticas: " . json_encode($stats_inscripciones));
    error_log("========================");
}

// Procesar actualización de pago individual
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar_pago'])) {
    $idinscripcion = $_POST['idinscripcion'];
    $monto_pagado = $_POST['monto_pagado'];
    $estado_pago = $_POST['estado_pago'];

    $resultado = $controladorInscripcion->actualizarPagoInscripcion(
        $idinscripcion,
        $monto_pagado,
        $estado_pago,
        $distrito_id
    );

    if ($resultado['success']) {
        header("Location: inscripciones_distrito.php?campamento=" . $_GET['campamento'] . "&actualizado=1");
        exit();
    } else {
        header("Location: inscripciones_distrito.php?campamento=" . $_GET['campamento'] . "&error_permiso=1");
        exit();
    }
}

// Mensajes de redirección
if (isset($_GET['actualizado'])) {
    $mensaje = 'Pago actualizado exitosamente';
    $tipo_mensaje = 'success';
} elseif (isset($_GET['error_permiso'])) {
    $mensaje = 'Error: No tienes permiso para modificar esta inscripción';
    $tipo_mensaje = 'danger';
}

include 'header.php';
?>

<style>
    :root {
        --primary-red: #741d2d;
        --primary-light: #a02838;
        --accent-gold: #fbbf24;
        --gold-light: #fef3c7;
        --success-green: #059669;
        --warning-yellow: #f59e0b;
        --danger-red: #dc2626;
    }

    /* Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: linear-gradient(135deg, var(--primary-red), var(--primary-light));
        border-radius: 12px;
        padding: 1.5rem;
        color: white;
        box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        transition: transform 0.2s, box-shadow 0.2s;
        border: 2px solid var(--accent-gold);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 10px 10px -5px rgb(0 0 0 / 0.04);
    }

    .stat-card-icon {
        font-size: 2.5rem;
        opacity: 0.9;
        margin-bottom: 0.5rem;
    }

    .stat-card-value {
        font-size: 2rem;
        font-weight: 700;
        margin: 0.5rem 0;
    }

    .stat-card-label {
        font-size: 0.875rem;
        opacity: 0.95;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    /* Filters Section */
    .filters-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1);
        border: 1px solid var(--accent-gold);
        margin-bottom: 2rem;
    }

    .filter-group {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        align-items: end;
    }

    /* Search Box */
    .search-box {
        position: relative;
    }

    .search-box input {
        padding-left: 2.5rem;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .search-box input:focus {
        border-color: var(--accent-gold);
        box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
        outline: none;
    }

    .search-icon {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
    }

    /* Buttons */
    .btn-primary-custom {
        background: linear-gradient(135deg, var(--primary-red), var(--primary-light));
        border: none;
        color: white;
        padding: 0.5rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.2s;
        box-shadow: 0 2px 4px rgba(116, 29, 45, 0.2);
    }

    .btn-primary-custom:hover {
        background: linear-gradient(135deg, var(--primary-light), var(--primary-red));
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(116, 29, 45, 0.3);
        color: white;
    }

    .btn-gold {
        background: var(--accent-gold);
        border: none;
        color: #78350f;
        padding: 0.5rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.2s;
    }

    .btn-gold:hover {
        background: #f59e0b;
        transform: translateY(-2px);
        color: #78350f;
    }

    /* Table */
    .table-modern {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1);
    }

    .table-modern thead {
        background: linear-gradient(135deg, var(--primary-red), var(--primary-light));
        color: white;
    }

    .table-modern thead th {
        border: none;
        padding: 1rem;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.875rem;
        letter-spacing: 0.05em;
    }

    .table-modern tbody tr {
        transition: background-color 0.2s;
        border-bottom: 1px solid #f3f4f6;
    }

    .table-modern tbody tr:hover {
        background-color: var(--gold-light);
    }

    .table-modern tbody td {
        padding: 1rem;
        vertical-align: middle;
    }

    /* Batch Actions Bar */
    .batch-actions-bar {
        position: sticky;
        bottom: 0;
        background: linear-gradient(135deg, var(--primary-red), var(--primary-light));
        padding: 1rem;
        border-radius: 12px 12px 0 0;
        box-shadow: 0 -4px 6px -1px rgb(0 0 0 / 0.1);
        display: none;
        align-items: center;
        justify-content: space-between;
        color: white;
        margin-top: -12px;
    }

    .batch-actions-bar.active {
        display: flex;
    }

    /* Charts Section */
    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .chart-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1);
        border: 1px solid var(--accent-gold);
    }

    /* Badges personalizados */
    .badge-pendiente {
        background: #fef3c7;
        color: #92400e;
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .badge-validado {
        background: #d1fae5;
        color: #065f46;
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .badge-pagado {
        background: #dbeafe;
        color: #1e40af;
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.875rem;
    }

    /* Animaciones */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in {
        animation: fadeIn 0.3s ease-out;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .container-fluid {
            padding: 0.5rem !important;
        }

        .filter-group {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }

        .stat-card {
            padding: 1rem;
        }

        .stat-card-value {
            font-size: 1.5rem;
        }

        .charts-grid {
            grid-template-columns: 1fr;
        }

        /* Tabla responsive */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            font-size: 0.875rem;
            min-width: 900px;
            /* Forzar ancho mínimo para activar scroll */
        }

        .btn-sm {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }

        h1 {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .stat-card-value {
            font-size: 1.25rem;
        }

        .stat-card-label {
            font-size: 0.75rem;
        }
    }
</style>

<div class="container-fluid px-4 py-3">
    <!-- Encabezado -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2" style="color: var(--primary-red);">
                <i class="bi bi-clipboard-check-fill me-2" style="color: var(--accent-gold);"></i>
                Validación de Inscripciones
            </h1>
            <p class="text-muted">Gestiona y valida las inscripciones de tu distrito</p>
        </div>
    </div>

    <!-- Mensaje de notificación -->
    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show fade-in" role="alert">
            <i class="bi bi-<?= $tipo_mensaje == 'success' ? 'check-circle' : 'exclamation-triangle' ?>-fill me-2"></i>
            <?= $mensaje ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Selector de Campamento -->
    <div class="filters-card mb-4">
        <h5 class="mb-3" style="color: var(--primary-red);">
            <i class="bi bi-funnel-fill me-2" style="color: var(--accent-gold);"></i>
            Seleccionar Campamento
        </h5>
        <form method="GET" id="campamentoForm">
            <div class="row g-3">
                <div class="col-md-10">
                    <select name="campamento" class="form-select" required onchange="this.form.submit()">
                        <option value="">Seleccione un campamento...</option>
                        <?php foreach ($campamentos as $camp): ?>
                            <option value="<?= $camp['idactividad'] ?>" <?= $camp['idactividad'] == $campamento_id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($camp['nombre']) ?>
                                (<?= date('d/m/Y', strtotime($camp['fecha_inicio'])) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary-custom w-100">
                        <i class="bi bi-search me-2"></i>Cargar
                    </button>
                </div>
            </div>
        </form>
    </div>

    <?php if ($campamento_id): ?>
        <?php
        echo "<!-- DEBUG VAR_DUMP -->";
        echo "\n<!-- Campamento: $campamento_id -->\n";
        echo "<!-- Estadisticas: ";
        print_r($stats_inscripciones);
        echo " -->\n";
        ?>
        <!--Estadísticas -->
        <div class="stats-grid fade-in">
            <div class="stat-card">
                <div class="stat-card-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-card-value">
                    <?= $stats_inscripciones['total'] ?? 0 ?>
                </div>
                <div class="stat-card-label">Total Inscripciones</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="stat-card-value"><?= $stats_inscripciones['pendientes'] ?? 0 ?></div>
                <div class="stat-card-label">Pendientes</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="stat-card-value"><?= $stats_inscripciones['validados'] ?? 0 ?></div>
                <div class="stat-card-label">Validados</div>
            </div>

            <div class="stat-card">
                <div class="stat-card-icon">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <div class="stat-card-value">$<?= number_format($stats_inscripciones['total_recaudado'] ?? 0, 2) ?></div>
                <div class="stat-card-label">Total Recaudado</div>
            </div>
        </div>

        <!-- Gráficos -->
        <div class="charts-grid fade-in">
            <div class="chart-card">
                <h6 class="mb-3" style="color: var(--primary-red);">Distribución por Estado</h6>
                <canvas id="statusChart"></canvas>
            </div>
            <div class="chart-card">
                <h6 class="mb-3" style="color: var(--primary-red);">Métodos de Pago</h6>
                <canvas id="methodChart"></canvas>
            </div>
        </div>

        <!-- Filtros Avanzados y Búsqueda -->
        <div class="filters-card fade-in">
            <h5 class="mb-3" style="color: var(--primary-red);">
                <i class="bi bi-sliders me-2" style="color: var(--accent-gold);"></i>
                Filtros y Búsqueda
            </h5>
            <form method="GET" id="filtrosForm">
                <input type="hidden" name="campamento" value="<?= $campamento_id ?>">

                <div class="filter-group mb-3">
                    <!-- Búsqueda -->
                    <div class="search-box">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="busqueda" class="form-control"
                            placeholder="Buscar por nombre, email o código..."
                            value="<?= htmlspecialchars($_GET['busqueda'] ?? '') ?>">
                    </div>

                    <!-- Estado -->
                    <div>
                        <label class="form-label small fw-bold">Estado de Pago</label>
                        <select name="estado" class="form-select">
                            <option value="">Todos los estados</option>
                            <option value="pendiente" <?= ($_GET['estado'] ?? '') == 'pendiente' ? 'selected' : '' ?>>Pendiente
                            </option>
                            <option value="validado" <?= ($_GET['estado'] ?? '') == 'validado' ? 'selected' : '' ?>>Validado
                            </option>
                            <option value="pagado" <?= ($_GET['estado'] ?? '') == 'pagado' ? 'selected' : '' ?>>Pagado</option>
                        </select>
                    </div>

                    <!-- Método -->
                    <div>
                        <label class="form-label small fw-bold">Método de Pago</label>
                        <select name="metodo" class="form-select">
                            <option value="">Todos los métodos</option>
                            <option value="efectivo_fisico" <?= ($_GET['metodo'] ?? '') == 'efectivo_fisico' ? 'selected' : '' ?>>Efectivo</option>
                            <option value="wompi_online" <?= ($_GET['metodo'] ?? '') == 'wompi_online' ? 'selected' : '' ?>>
                                Pago Digital</option>
                            <option value="exento" <?= ($_GET['metodo'] ?? '') == 'exento' ? 'selected' : '' ?>>Exento</option>
                        </select>
                    </div>

                    <!-- Fecha Desde -->
                    <div>
                        <label class="form-label small fw-bold">Desde</label>
                        <input type="date" name="fecha_desde" class="form-control"
                            value="<?= htmlspecialchars($_GET['fecha_desde'] ?? '') ?>">
                    </div>

                    <!-- Fecha Hasta -->
                    <div>
                        <label class="form-label small fw-bold">Hasta</label>
                        <input type="date" name="fecha_hasta" class="form-control"
                            value="<?= htmlspecialchars($_GET['fecha_hasta'] ?? '') ?>">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-funnel-fill me-2"></i>Aplicar Filtros
                    </button>
                    <a href="inscripciones_distrito.php?campamento=<?= $campamento_id ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-2"></i>Limpiar
                    </a>
                    <button type="button" class="btn btn-gold ms-auto" onclick="exportarExcel()">
                        <i class="bi bi-file-earmark-excel me-2"></i>Exportar Excel
                    </button>
                    <button type="button" class="btn btn-outline-danger" onclick="exportarPDF()">
                        <i class="bi bi-file-earmark-pdf me-2"></i>Exportar PDF
                    </button>
                </div>
            </form>
        </div>

        <!-- Tabla de Inscripciones -->
        <?php if (!empty($inscripciones)): ?>
            <form method="POST" id="batchForm">
                <input type="hidden" name="validar_lote" value="1">

                <div class="card border-0 shadow-sm table-modern fade-in">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">
                                            <input type="checkbox" id="selectAll" class="form-check-input">
                                        </th>
                                        <th>#</th>
                                        <th>Participante</th>
                                        <th>Método</th>
                                        <th>Monto</th>
                                        <th>Estado</th>
                                        <th>Fecha</th>
                                        <th>Comprobante</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($inscripciones as $insc): ?>
                                        <tr>
                                            <td>
                                                <?php if ($insc['estado_pago'] == 'pendiente'): ?>
                                                    <input type="checkbox" name="selected_inscripciones[]"
                                                        value="<?= $insc['idinscripcion'] ?>"
                                                        class="form-check-input inscription-checkbox">
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $insc['idinscripcion'] ?></td>
                                            <td>
                                                <strong><?= htmlspecialchars($insc['nombre_persona'] ?? '') ?></strong>
                                            </td>
                                            <td>
                                                <?php
                                                $metodo_icons = [
                                                    'efectivo_fisico' => '<i class="bi bi-cash-coin text-success"></i> Efectivo',
                                                    'wompi_online' => '<i class="bi bi-credit-card text-primary"></i> Digital',
                                                    'exento' => '<i class="bi bi-gift text-warning"></i> Exento'
                                                ];
                                                echo $metodo_icons[$insc['metodo_pago']] ?? $insc['metodo_pago'];
                                                ?>
                                            </td>
                                            <td class="fw-bold">$<?= number_format($insc['monto_pagado'] ?? 0, 2) ?></td>
                                            <td>
                                                <?php
                                                $badges = [
                                                    'pendiente' => '<span class="badge-pendiente"><i class="bi bi-clock-history"></i> Pendiente</span>',
                                                    'validado' => '<span class="badge-validado"><i class="bi bi-check-circle-fill"></i> Validado</span>',
                                                    'pagado' => '<span class="badge-pagado"><i class="bi bi-cash-stack"></i> Pagado</span>'
                                                ];
                                                echo $badges[$insc['estado_pago']] ?? $insc['estado_pago'];
                                                ?>
                                            </td>
                                            <td><?= date('d/m/Y H:i', strtotime($insc['fecha_inscripcion'])) ?></td>
                                            <td>
                                                <?php if (!empty($insc['comprobante_pago'])): ?>
                                                    <a href="<?= BASE_URL?><?= $insc['comprobante_pago'] ?>" target="_blank"
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-file-earmark-image"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-muted small">Sin comprobante</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($insc['estado_pago'] == 'pendiente'): ?>
                                                    <button type="button" class="btn btn-sm btn-primary-custom"
                                                        onclick="validarIndividual(<?= $insc['idinscripcion'] ?>)">
                                                        <i class="bi bi-check2"></i> Validar
                                                    </button>
                                                <?php else: ?>
                                                    <span class="text-muted small">No disponible</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Barra de acciones en lote -->
                <div class="batch-actions-bar" id="batchActionsBar">
                    <div>
                        <i class="bi bi-check2-square me-2"></i>
                        <span id="selectedCount">0</span> inscripciones seleccionadas
                    </div>
                    <div>
                        <button type="submit" class="btn btn-light">
                            <i class="bi bi-check-all me-2"></i>Validar Seleccionados
                        </button>
                    </div>
                </div>
            </form>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                No se encontraron inscripciones con los filtros aplicados.
            </div>
        <?php endif; ?>

    <?php elseif ($campamento_id): ?>
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle me-2"></i>
            No hay inscripciones registradas para este campamento en tu distrito.
        </div>
    <?php endif; ?>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Datos de estadísticas
    const stats = <?= json_encode($estadisticas) ?>;

    // Gráfico de Estados
    if (document.getElementById('statusChart') && stats.total > 0) {
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: ['Pendientes', 'Validados', 'Pagados'],
                datasets: [{
                    data: [
                        stats.pendientes || 0,
                        stats.validados || 0,
                        stats.pagados || 0
                    ],
                    backgroundColor: ['#f59e0b', '#059669', '#3b82f6'],
                    borderWidth: 2,
                    borderColor: '#fff'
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
    }

    // Gráfico de Métodos
    if (document.getElementById('methodChart') && stats.total > 0) {
        new Chart(document.getElementById('methodChart'), {
            type: 'bar',
            data: {
                labels: ['Efectivo', 'Digital', 'Exento'],
                datasets: [{
                    label: 'Inscripciones',
                    data: [
                        stats.pago_efectivo || 0,
                        stats.pago_digital || 0,
                        stats.exentos || 0
                    ],
                    backgroundColor: ['#059669', '#3b82f6', '#f59e0b'],
                    borderRadius: 8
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
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }

    // Select All Functionality
    document.getElementById('selectAll')?.addEventListener('change', function () {
        const checkboxes = document.querySelectorAll('.inscription-checkbox');
        checkboxes.forEach(cb => cb.checked = this.checked);
        updateBatchBar();
    });

    // Update batch bar when individual checkboxes change
    document.querySelectorAll('.inscription-checkbox').forEach(cb => {
        cb.addEventListener('change', updateBatchBar);
    });

    function updateBatchBar() {
        const checked = document.querySelectorAll('.inscription-checkbox:checked').length;
        const bar = document.getElementById('batchActionsBar');
        const count = document.getElementById('selectedCount');

        count.textContent = checked;

        if (checked > 0) {
            bar.classList.add('active');
        } else {
            bar.classList.remove('active');
        }
    }

    // Validar individual
    function validarIndividual(id) {
        if (confirm('¿Confirmar validación de esta inscripción?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
            <input type="hidden" name="validar_lote" value="1">
            <input type="hidden" name="selected_inscripciones[]" value="${id}">
        `;
            document.body.appendChild(form);
            form.submit();
        }
    }

    // Exportar funciones
    function exportarExcel() {
        const params = new URLSearchParams(window.location.search);
        params.set('exportar', 'excel');
        window.location.href = 'exportar_inscripciones.php?' + params.toString();
    }

    function exportarPDF() {
        const params = new URLSearchParams(window.location.search);
        params.set('exportar', 'pdf');
        window.open('exportar_inscripciones.php?' + params.toString(), '_blank');
    }

    // Confirmación de validación en lote
    document.getElementById('batchForm')?.addEventListener('submit', function (e) {
        const count = document.querySelectorAll('.inscription-checkbox:checked').length;
        if (count === 0) {
            e.preventDefault();
            alert('Debe seleccionar al menos una inscripción');
            return false;
        }

        if (!confirm(`¿Confirmar validación de ${count} inscripción(es)?`)) {
            e.preventDefault();
            return false;
        }
    });
</script>

<?php include 'footer.php'; ?>