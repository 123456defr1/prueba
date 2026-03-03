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

$usuario = $_SESSION['usuario'];
$distrito_id = $_SESSION['distrito_id'] ?? $usuario['distrito_id'] ?? null;

if (!$distrito_id) {
    echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Error</title>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css' rel='stylesheet'></head>";
    echo "<body><div class='container mt-5'><div class='alert alert-danger'>";
    echo "<h4>Error: Usuario distrital sin distrito asignado</h4>";
    echo "<p>Su usuario no tiene un distrito asignado. Por favor contacte al administrador.</p>";
    echo "<a href='index.php' class='btn btn-primary'>Volver al inicio</a>";
    echo "</div></div></body></html>";
    exit();
}

// Incluir controlador
require_once(__DIR__ . '/../../controladores/controlador_inscripcion.php');
$controladorInscripcion = new ControladorInscripcion();

// Obtener filtros
$filtros = [
    'campamento' => $_GET['campamento'] ?? '',
    'estado' => $_GET['estado'] ?? '',
    'metodo' => $_GET['metodo'] ?? '',
    'fecha_inicio' => $_GET['fecha_inicio'] ?? '',
    'fecha_fin' => $_GET['fecha_fin'] ?? ''
];

// Obtener datos del reporte usando el controlador
$reporte = $controladorInscripcion->obtenerReportePagos($distrito_id, $filtros);

// Extraer datos del reporte
$pagos = $reporte['pagos'] ?? [];
$campamentos = $reporte['campamentos'] ?? [];
$estadisticas = $reporte['estadisticas'] ?? [];
$total_recaudado = $estadisticas['total_recaudado'] ?? 0;
$total_pendiente = $estadisticas['total_pendiente'] ?? 0;
$total_pagos_completos = $estadisticas['total_pagos_completos'] ?? 0;
$total_pagos_minimo = $estadisticas['total_pagos_minimo'] ?? 0;
$total_pagos_pendientes = $estadisticas['total_pagos_pendientes'] ?? 0;

include 'header.php';
?>

<style>
    :root {
        --primary-color: #741d2d;
        --primary-light: #a02838;
        --accent-gold: #fbbf24;
        --background-gradient: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
        --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        --card-hover-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    }

    .hero-section {
        background: var(--background-gradient);
        color: white;
        padding: 2.5rem 0;
        margin: -1.5rem -1.5rem 2rem -1.5rem;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 4px 15px rgba(139, 0, 0, 0.3);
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
        background: radial-gradient(circle, rgba(218, 165, 32, 0.2) 0%, transparent 70%);
        border-radius: 50%;
        animation: pulse 3s ease-in-out infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
            opacity: 0.5;
        }

        50% {
            transform: scale(1.1);
            opacity: 0.8;
        }
    }

    .hero-icon {
        font-size: 3rem;
        color: var(--accent-gold);
        margin-bottom: 1rem;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    .stat-card {
        transition: all 0.3s ease;
        border: 2px solid transparent;
        background: white;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--card-hover-shadow);
        border-color: var(--accent-gold);
    }

    .stat-card-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
    }

    .stat-card-danger {
        background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
        color: white;
    }

    .stat-card-info {
        background: linear-gradient(135deg, #17a2b8 0%, #6610f2 100%);
        color: white;
    }

    .stat-card-warning {
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
        color: white;
    }

    .card {
        border: 1px solid rgba(218, 165, 32, 0.2);
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
    }

    .card:hover {
        box-shadow: var(--card-hover-shadow);
    }

    .card-header {
        background: linear-gradient(90deg, var(--primary-color), var(--primary-light));
        color: white;
        border-bottom: 2px solid var(--accent-gold);
    }

    .btn-primary {
        background: var(--background-gradient);
        border: 1px solid var(--accent-gold);
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(139, 0, 0, 0.3);
        border-color: var(--accent-gold);
    }

    .badge {
        font-weight: 600;
        padding: 0.4em 0.8em;
    }

    @media print {

        .hero-section,
        .card-header {
            background: white !important;
            color: black !important;
        }

        .stat-card {
            border: 1px solid #ddd;
        }
    }
</style>

<div class="container-fluid px-4">

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="hero-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <h1 class="fw-bold mb-2">Reporte de Pagos</h1>
                    <p class="mb-0 opacity-90">Gestión y seguimiento de pagos del distrito</p>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn btn-light btn-lg" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i>Imprimir Reporte
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card stat-card stat-card-success border-0 shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 opacity-90">Total Recaudado</h6>
                            <h2 class="mb-0 fw-bold">$<?= number_format($total_recaudado, 2) ?></h2>
                        </div>
                        <div>
                            <i class="bi bi-cash-coin fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card stat-card-danger border-0 shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 opacity-90">Pendiente Anticipo</h6>
                            <h2 class="mb-0 fw-bold">$<?= number_format($total_pendiente, 2) ?></h2>
                        </div>
                        <div>
                            <i class="bi bi-exclamation-triangle fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-2">
            <div class="card stat-card stat-card-success border-0 shadow">
                <div class="card-body">
                    <div class="text-center">
                        <h6 class="mb-1 opacity-90">Pago Completo</h6>
                        <h2 class="mb-0 fw-bold"><?= $total_pagos_completos ?></h2>
                        <i class="bi bi-check-circle-fill fs-4 mt-2 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-2">
            <div class="card stat-card stat-card-info border-0 shadow">
                <div class="card-body">
                    <div class="text-center">
                        <h6 class="mb-1 opacity-90">Anticipo Pagado</h6>
                        <h2 class="mb-0 fw-bold"><?= $total_pagos_minimo ?></h2>
                        <i class="bi bi-check-circle fs-4 mt-2 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-2">
            <div class="card stat-card stat-card-warning border-0 shadow">
                <div class="card-body">
                    <div class="text-center">
                        <h6 class="mb-1 opacity-90">Sin Anticipo</h6>
                        <h2 class="mb-0 fw-bold"><?= $total_pagos_pendientes ?></h2>
                        <i class="bi bi-clock-history fs-4 mt-2 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filtros</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Campamento</label>
                    <select name="campamento" class="form-select">
                        <option value="">Todos los campamentos</option>
                        <?php foreach ($campamentos as $camp): ?>
                            <option value="<?= $camp['idactividad'] ?>" <?= $filtros['campamento'] == $camp['idactividad'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($camp['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="pagado" <?= $filtros['estado'] == 'pagado' ? 'selected' : '' ?>>Pagado</option>
                        <option value="aprobado" <?= $filtros['estado'] == 'aprobado' ? 'selected' : '' ?>>Aprobado
                        </option>
                        <option value="validado" <?= $filtros['estado'] == 'validado' ? 'selected' : '' ?>>Validado
                        </option>
                        <option value="pendiente" <?= $filtros['estado'] == 'pendiente' ? 'selected' : '' ?>>Pendiente
                        </option>
                        <option value="rechazado" <?= $filtros['estado'] == 'rechazado' ? 'selected' : '' ?>>Rechazado
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Método de Pago</label>
                    <select name="metodo" class="form-select">
                        <option value="">Todos</option>
                        <option value="efectivo_fisico" <?= $filtros['metodo'] == 'efectivo_fisico' ? 'selected' : '' ?>>
                            Efectivo Físico</option>
                        <option value="transferencia" <?= $filtros['metodo'] == 'transferencia' ? 'selected' : '' ?>>
                            Transferencia</option>
                        <option value="codigo_pago" <?= $filtros['metodo'] == 'codigo_pago' ? 'selected' : '' ?>>Código de
                            Pago</option>
                        <option value="wompi" <?= $filtros['metodo'] == 'wompi' ? 'selected' : '' ?>>Wompi</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Desde</label>
                    <input type="date" name="fecha_inicio" class="form-control"
                        value="<?= htmlspecialchars($filtros['fecha_inicio']) ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Hasta</label>
                    <input type="date" name="fecha_fin" class="form-control"
                        value="<?= htmlspecialchars($filtros['fecha_fin']) ?>">
                </div>

                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            <?php if ($filtros['campamento'] || $filtros['estado'] || $filtros['metodo'] || $filtros['fecha_inicio'] || $filtros['fecha_fin']): ?>
                <div class="mt-3">
                    <a href="reportes_pagos.php" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i>Limpiar Filtros
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tabla de Pagos -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0"><i class="bi bi-table me-2"></i>Detalle de Pagos (<?= count($pagos) ?>)</h5>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($pagos)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Participante</th>
                                <th>Campamento</th>
                                <th>Costo Total</th>
                                <th>Anticipo</th>
                                <th>Pagado</th>
                                <th>Saldo</th>
                                <th>Estado Pago</th>
                                <th>Método</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pagos as $pago): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($pago['nombre']) ?></div>
                                        <?php if (!empty($pago['email'])): ?>
                                            <small class="text-muted"><?= htmlspecialchars($pago['email']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small><?= htmlspecialchars($pago['campamento_nombre']) ?></small>
                                    </td>
                                    <td class="fw-bold">$<?= number_format($pago['campamento_costo'], 2) ?></td>
                                    <td class="text-info">$<?= number_format($pago['pago_minimo'], 2) ?></td>
                                    <td class="text-success fw-bold">$<?= number_format($pago['monto_pagado'] ?? 0, 2) ?></td>
                                    <td class="text-<?= $pago['pendiente'] > 0 ? 'danger' : 'success' ?> fw-bold">
                                        $<?= number_format($pago['pendiente'], 2) ?>
                                    </td>
                                    <td>
                                        <?php
                                        switch ($pago['estado_real']) {
                                            case 'completo':
                                                $badge_class = 'success';
                                                $badge_icon = 'check-circle-fill';
                                                $badge_text = 'Completo';
                                                break;
                                            case 'minimo_alcanzado':
                                                $badge_class = 'info';
                                                $badge_icon = 'check-circle';
                                                $badge_text = 'Anticipo OK';
                                                break;
                                            case 'pendiente':
                                                $badge_class = 'warning';
                                                $badge_icon = 'clock-history';
                                                $badge_text = 'Sin Anticipo';
                                                break;
                                            default:
                                                $badge_class = 'secondary';
                                                $badge_icon = 'question-circle';
                                                $badge_text = 'N/A';
                                                break;
                                        }
                                        ?>
                                        <span class="badge bg-<?= $badge_class ?>">
                                            <i class="bi bi-<?= $badge_icon ?> me-1"></i><?= $badge_text ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small><?= ucwords(str_replace('_', ' ', $pago['metodo_pago'] ?? 'N/A')) ?></small>
                                    </td>
                                    <td>
                                        <small><?= date('d/m/Y', strtotime($pago['fecha_inscripcion'])) ?></small>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">No hay pagos registrados con los filtros seleccionados</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>