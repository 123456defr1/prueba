<?php
session_start();

// Verificar autenticación y rol nacional
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 1) {
    header("Location: ../../index.php");
    exit();
}

$usuario = $_SESSION['usuario'];

// Incluir controladores necesarios
require_once(__DIR__ . "/../../controladores/ControladorReporte.php");
require_once(__DIR__ . "/../../controladores/controlador_campamento.php");
require_once(__DIR__ . "/../../controladores/controlador_departamento.php");
require_once __DIR__ . '/includes/helper_permisos.php';

// Instanciar controladores
$controladorReporte = new ControladorReporte();
$controladorCampamento = new controlador_campamento();
$controladorDepartamento = new controlador_departamento();

// Obtener departamento del usuario
$iddepartamento_usuario = obtenerDepartamentoUsuario();

// Obtener datos para filtros (filtrado por departamento)
if (!esUsuarioAdmin()) {
    // Usuario nacional: solo su departamento
    $campamentos = $controladorCampamento->listarCampamentosPorDepartamento($iddepartamento_usuario);
} else {
    // Admin: todos los campamentos
    $campamentos = $controladorCampamento->listarCampamentos([]);
}

$departamentos = $controladorDepartamento->listarDepartamentos();

// Capturar filtros
$filtros = [
    'campamento' => $_GET['campamento'] ?? '',
    'departamento' => $_GET['departamento'] ?? '',
    'estado' => $_GET['estado'] ?? '',
    'metodo' => $_GET['metodo'] ?? '',
    'fecha_inicio' => $_GET['fecha_inicio'] ?? '',
    'fecha_fin' => $_GET['fecha_fin'] ?? ''
];

// FORZAR filtro de departamento para usuarios nacionales
if (!esUsuarioAdmin() && $iddepartamento_usuario) {
    $filtros['departamento'] = $iddepartamento_usuario;
}

// Obtener reporte de pagos con estadísticas usando el controlador
$resultado = $controladorReporte->obtenerReportePagos($filtros);
$pagos = $resultado['pagos'];
$estadisticas = $resultado['estadisticas'];

// Extraer estadísticas
$total_recaudado = $estadisticas['total_recaudado'];
$total_pendiente = $estadisticas['total_pendiente'];
$total_pagos_aprobados = $estadisticas['total_pagos_aprobados'];
$total_pagos_pendientes = $estadisticas['total_pagos_pendientes'];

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
        filter: drop-shadow(0 2px 4px rgba(0,  0, 0, 0.3));
    }
    
    @media print {
        .no-print { display: none !important; }
        .hero-section { background: #741d2d !important; margin: 0; }
    }
</style>


<!-- Hero Section -->
<div class="hero-section mb-4">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="hero-icon">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <h1 class="display-5 fw-bold mb-2">
                    <?php 
                    $titulo_reporte = 'Reporte de Pagos General';
                    if (!empty($filtros['campamento'])) {
                        foreach ($campamentos as $c) {
                            if ($c['idactividad'] == $filtros['campamento']) {
                                $titulo_reporte = 'Reporte: ' . htmlspecialchars($c['nombre']);
                                break;
                            }
                        }
                    }
                    echo $titulo_reporte;
                    ?>
                </h1>
                <p class="lead mb-0 opacity-90">
                    Gestión y seguimiento de pagos a nivel nacional
                </p>
            </div>
            <div class="col-md-4 text-end no-print">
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
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Recaudado</h6>
                            <h2 class="mb-0 fw-bold text-success">$<?= number_format($total_recaudado, 2) ?></h2>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-cash-coin fs-1 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Pendiente</h6>
                            <h2 class="mb-0 fw-bold text-warning">$<?= number_format($total_pendiente, 2) ?></h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="bi bi-clock-history fs-1 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Pagos Aprobados</h6>
                            <h2 class="mb-0 fw-bold text-success"><?= $total_pagos_aprobados ?></h2>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-check-circle fs-1 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Pagos Pendientes</h6>
                            <h2 class="mb-0 fw-bold text-warning"><?= $total_pagos_pendientes ?></h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="bi bi-exclamation-circle fs-1 text-warning"></i>
                        </div>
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
                <?php if (esUsuarioAdmin()): ?>
                <div class="col-md-2">
                    <label class="form-label">Departamento</label>
                    <select name="departamento" class="form-select">
                        <option value="">Todos</option>
                        <?php foreach ($departamentos as $dept): ?>
                            <option value="<?= $dept['iddepartamento'] ?>" <?= ($filtros['departamento'] ?? '') == $dept['iddepartamento'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($dept['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php else: ?>
                <!-- Usuario nacional: departamento fijo (no editable) -->
                <input type="hidden" name="departamento" value="<?= $iddepartamento_usuario ?>">
                <?php endif; ?>

                <div class="col-md-3">
                    <label class="form-label">Campamento</label>
                    <select name="campamento" class="form-select">
                        <option value="">Todos los campamentos</option>
                        <?php foreach ($campamentos as $camp): ?>
                            <option value="<?= $camp['idactividad'] ?>" <?= ($filtros['campamento'] ?? '') == $camp['idactividad'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($camp['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="pagado" <?= ($filtros['estado'] ?? '') == 'pagado' ? 'selected' : '' ?>>Pagado
                        </option>
                        <option value="aprobado" <?= ($filtros['estado'] ?? '') == 'aprobado' ? 'selected' : '' ?>>Aprobado
                        </option>
                        <option value="validado" <?= ($filtros['estado'] ?? '') == 'validado' ? 'selected' : '' ?>>Validado
                        </option>
                        <option value="pendiente" <?= ($filtros['estado'] ?? '') == 'pendiente' ? 'selected' : '' ?>>
                            Pendiente</option>
                        <option value="rechazado" <?= ($filtros['estado'] ?? '') == 'rechazado' ? 'selected' : '' ?>>
                            Rechazado</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Método</label>
                    <select name="metodo" class="form-select">
                        <option value="">Todos</option>
                        <option value="efectivo_fisico" <?= ($filtros['metodo'] ?? '') == 'efectivo_fisico' ? 'selected' : '' ?>>
                            Efectivo</option>
                        <option value="transferencia" <?= ($filtros['metodo'] ?? '') == 'transferencia' ? 'selected' : '' ?>>
                            Transferencia</option>
                        <option value="codigo_pago" <?= ($filtros['metodo'] ?? '') == 'codigo_pago' ? 'selected' : '' ?>>
                            Código
                        </option>
                        <option value="wompi" <?= ($filtros['metodo'] ?? '') == 'wompi' ? 'selected' : '' ?>>Wompi</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Desde</label>
                    <input type="date" name="fecha_inicio" class="form-control"
                        value="<?= htmlspecialchars($filtros['fecha_inicio'] ?? '') ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Hasta</label>
                    <input type="date" name="fecha_fin" class="form-control"
                        value="<?= htmlspecialchars($filtros['fecha_fin'] ?? '') ?>">
                </div>

                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            <?php if (!empty($filtros['campamento']) || !empty($filtros['departamento']) || !empty($filtros['estado']) || !empty($filtros['metodo']) || !empty($filtros['fecha_inicio']) || !empty($filtros['fecha_fin'])): ?>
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
                                <th>Departamento</th>
                                <th>Costo</th>
                                <th>Pagado</th>
                                <th>Pendiente</th>
                                <th>Método</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pagos as $pago): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($pago['nombre']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($pago['email'] ?? '') ?></small>
                                    </td>
                                    <td><small><?= htmlspecialchars($pago['campamento_nombre']) ?></small></td>
                                    <td><small><?= htmlspecialchars($pago['departamento_nombre'] ?? 'N/A') ?></small></td>
                                    <td class="fw-bold">$<?= number_format($pago['campamento_costo'], 2) ?></td>
                                    <td class="text-success">$<?= number_format($pago['monto_pagado'] ?? 0, 2) ?></td>
                                    <td class="text-<?= $pago['pendiente'] > 0 ? 'warning' : 'success' ?>">
                                        $<?= number_format($pago['pendiente'], 2) ?>
                                    </td>
                                    <td><small><?= ucwords(str_replace('_', ' ', $pago['metodo_pago'] ?? 'N/A')) ?></small></td>
                                    <td>
                                        <?php
                                        if (in_array($pago['estado_pago'], ['pagado', 'aprobado', 'validado'])) {
                                            $estado_badge = 'success';
                                        } elseif ($pago['estado_pago'] === 'pendiente') {
                                            $estado_badge = 'warning';
                                        } elseif ($pago['estado_pago'] === 'rechazado') {
                                            $estado_badge = 'danger';
                                        } else {
                                            $estado_badge = 'secondary';
                                        }
                                        ?>
                                        <span class="badge bg-<?= $estado_badge ?>"><?= ucfirst($pago['estado_pago']) ?></span>
                                    </td>
                                    <td>
                                        <small>
                                            <?php if (isset($pago['fecha_pago']) && $pago['fecha_pago']): ?>
                                                <?= date('d/m/Y', strtotime($pago['fecha_pago'])) ?>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </small>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="4" class="text-end">TOTALES:</td>
                                <td class="text-success">$<?= number_format($total_recaudado, 2) ?></td>
                                <td class="text-warning">$<?= number_format($total_pendiente, 2) ?></td>
                                <td colspan="3"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">No se encontraron pagos con los filtros aplicados</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style media="print">
    .no-print {
        display: none !important;
    }

    .card {
        border: 1px solid #dee2e6 !important;
        box-shadow: none !important;
    }
</style>

<?php // footer.php incluido por index.php ?>