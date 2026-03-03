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

// Incluir modelos y controladores necesarios
require_once(__DIR__ . '/../../MODELO/modelo_campamento.php');
require_once(__DIR__ . '/../../MODELO/modelo_inscripcion.php');
require_once(__DIR__ . '/../../controladores/controlador_campamento.php');
require_once(__DIR__ . '/../../controladores/controlador_inscripcion.php');
require_once(__DIR__ . '/../../controladores/controlador_grupos.php');

// Instanciar controladores
$controladorCampamento = new controlador_campamento();
$controladorInscripcion = new ControladorInscripcion();
$controladorGrupos = new controlador_grupos();

// Filtros
$filtro_campamento = $_GET['campamento'] ?? '';
$filtro_grupo = $_GET['grupo'] ?? '';
$filtro_estado_pago = $_GET['estado_pago'] ?? '';

// Obtener campamentos del distrito usando controlador
$campamentos = $distrito_id ? $controladorCampamento->listarcampamentos(['iddistrito' => $distrito_id]) : [];

// Obtener grupos si hay un campamento seleccionado
$grupos = [];
if ($filtro_campamento) {
    $grupos = $controladorGrupos->listarGrupos($filtro_campamento);
}

// Obtener asistencia según filtros
$asistentes = [];
$total_inscritos = 0;
$total_confirmados = 0;
$porcentaje_confirmacion = 0;

foreach ($campamentos as $camp) {
    // Aplicar filtro de campamento
    if ($filtro_campamento && $camp['idactividad'] != $filtro_campamento) {
        continue;
    }

    $inscripciones = $controladorInscripcion->listarInscripcionesPorActividad($camp['idactividad']);

    foreach ($inscripciones as $insc) {
        // Aplicar filtro de estado de pago
        if ($filtro_estado_pago && $insc['estado_pago'] != $filtro_estado_pago) {
            continue;
        }

        // Aplicar filtro de grupo
        if ($filtro_grupo && isset($insc['idgrupo']) && $insc['idgrupo'] != $filtro_grupo) {
            continue;
        }

        // Agregar información del campamento
        $insc['campamento_nombre'] = $camp['nombre'];
        $insc['campamento_id'] = $camp['idactividad'];
        $insc['campamento_fecha_inicio'] = $camp['fecha_inicio'];
        $insc['campamento_fecha_fin'] = $camp['fecha_fin'];

        // Determinar si está confirmado (pago aprobado)
        $confirmado = ($insc['estado_pago'] == 'pagado' || $insc['estado_pago'] == 'aprobado');
        $insc['confirmado'] = $confirmado;

        if ($confirmado) {
            $total_confirmados++;
        }

        $total_inscritos++;
        $asistentes[] = $insc;
    }
}

// Calcular porcentaje
if ($total_inscritos > 0) {
    $porcentaje_confirmacion = round(($total_confirmados / $total_inscritos) * 100, 1);
}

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
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--card-hover-shadow);
        border-color: var(--accent-gold);
    }

    .stat-card-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        color: white;
    }

    .stat-card-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
    }

    .stat-card-warning {
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
        color: white;
    }

    .stat-card-info {
        background: linear-gradient(135deg, #17a2b8 0%, #6610f2 100%);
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
                        <i class="bi bi-clipboard-check"></i>
                    </div>
                    <h1 class="fw-bold mb-2">Reporte de Asistencia</h1>
                    <p class="mb-0 opacity-90">Control de participantes y confirmaciones</p>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn btn-light btn-lg" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i>Imprimir
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card stat-card stat-card-primary border-0 shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 opacity-90">Total Inscritos</h6>
                            <h2 class="mb-0 fw-bold"><?= $total_inscritos ?></h2>
                        </div>
                        <div>
                            <i class="bi bi-people fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card stat-card-success border-0 shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 opacity-90">Confirmados</h6>
                            <h2 class="mb-0 fw-bold"><?= $total_confirmados ?></h2>
                        </div>
                        <div>
                            <i class="bi bi-check-circle fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card stat-card-warning border-0 shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 opacity-90">Por Confirmar</h6>
                            <h2 class="mb-0 fw-bold"><?= $total_inscritos - $total_confirmados ?></h2>
                        </div>
                        <div>
                            <i class="bi bi-clock-history fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card stat-card-info border-0 shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 opacity-90">% Confirmación</h6>
                            <h2 class="mb-0 fw-bold"><?= $porcentaje_confirmacion ?>%</h2>
                        </div>
                        <div>
                            <i class="bi bi-graph-up fs-1 opacity-75"></i>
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
            <form method="GET" action="" class="row g-3" id="filtrosForm">
                <div class="col-md-4">
                    <label class="form-label">Campamento</label>
                    <select name="campamento" class="form-select" id="campamentoSelect"
                        onchange="document.getElementById('filtrosForm').submit()">
                        <option value="">Todos los campamentos</option>
                        <?php foreach ($campamentos as $camp): ?>
                            <option value="<?= $camp['idactividad'] ?>" <?= $filtro_campamento == $camp['idactividad'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($camp['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php if (!empty($grupos)): ?>
                    <div class="col-md-3">
                        <label class="form-label">Grupo</label>
                        <select name="grupo" class="form-select">
                            <option value="">Todos los grupos</option>
                            <?php foreach ($grupos as $grupo): ?>
                                <option value="<?= $grupo['idgrupo'] ?>" <?= $filtro_grupo == $grupo['idgrupo'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($grupo['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="col-md-3">
                    <label class="form-label">Estado de Pago</label>
                    <select name="estado_pago" class="form-select">
                        <option value="">Todos</option>
                        <option value="pagado" <?= $filtro_estado_pago == 'pagado' ? 'selected' : '' ?>>Pagado</option>
                        <option value="aprobado" <?= $filtro_estado_pago == 'aprobado' ? 'selected' : '' ?>>Aprobado
                        </option>
                        <option value="pendiente" <?= $filtro_estado_pago == 'pendiente' ? 'selected' : '' ?>>Pendiente
                        </option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>Filtrar
                    </button>
                </div>
            </form>

            <?php if ($filtro_campamento || $filtro_grupo || $filtro_estado_pago): ?>
                <div class="mt-3">
                    <a href="reportes_asistencia.php" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i>Limpiar Filtros
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Lista de Asistencia -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Lista de Asistencia (<?= count($asistentes) ?>)</h5>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($asistentes)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Nombre Completo</th>
                                <th>Campamento</th>
                                <th>Iglesia</th>
                                <th>Grupo</th>
                                <th>Estado Pago</th>
                                <th>Confirmado</th>
                                <th>Contacto</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $contador = 1; ?>
                            <?php foreach ($asistentes as $asistente): ?>
                                <tr class="<?= $asistente['confirmado'] ? '' : 'table-warning' ?>">
                                    <td><?= $contador++ ?></td>
                                    <td>
                                        <div class="fw-bold">
                                            <?= htmlspecialchars($asistente['nombre_completo'] ?? $asistente['nombre']) ?></div>
                                        <small class="text-muted">
                                            <?php if (isset($asistente['edad'])): ?>
                                                <?= $asistente['edad'] ?> años •
                                            <?php endif; ?>
                                            <?= ucfirst($asistente['genero'] ?? 'N/A') ?>
                                        </small>
                                    </td>
                                    <td>
                                        <small><?= htmlspecialchars($asistente['campamento_nombre']) ?></small>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            <?= date('d/m/Y', strtotime($asistente['campamento_fecha_inicio'])) ?> -
                                            <?= date('d/m/Y', strtotime($asistente['campamento_fecha_fin'])) ?>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($asistente['iglesia_nombre'] ?? 'N/A') ?></td>
                                    <td>
                                        <?php if (isset($asistente['grupo_nombre'])): ?>
                                            <span class="badge bg-info"><?= htmlspecialchars($asistente['grupo_nombre']) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        switch ($asistente['estado_pago']) {
                                            case 'pagado':
                                            case 'aprobado':
                                                $estado_badge = 'success';
                                                break;
                                            case 'pendiente':
                                                $estado_badge = 'warning';
                                                break;
                                            case 'rechazado':
                                                $estado_badge = 'danger';
                                                break;
                                            default:
                                                $estado_badge = 'secondary';
                                                break;
                                        }
                                        ?>
                                        <span class="badge bg-<?= $estado_badge ?>">
                                            <?= ucfirst($asistente['estado_pago']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($asistente['confirmado']): ?>
                                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                        <?php else: ?>
                                            <i class="bi bi-x-circle-fill text-warning fs-5"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small>
                                            <?php if (isset($asistente['telefono']) && $asistente['telefono']): ?>
                                                <i class="bi bi-phone me-1"></i><?= htmlspecialchars($asistente['telefono']) ?><br>
                                            <?php endif; ?>
                                            <?php if (isset($asistente['email']) && $asistente['email']): ?>
                                                <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($asistente['email']) ?>
                                            <?php endif; ?>
                                        </small>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">No se encontraron participantes con los filtros aplicados</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($asistentes) && $filtro_campamento): ?>
        <!-- Resumen por Campamento -->
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Resumen</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold mb-3">Estadísticas de Confirmación</h6>
                        <div class="progress mb-2" style="height: 30px;">
                            <div class="progress-bar bg-success" role="progressbar"
                                style="width: <?= $porcentaje_confirmacion ?>%"
                                aria-valuenow="<?= $porcentaje_confirmacion ?>" aria-valuemin="0" aria-valuemax="100">
                                <?= $total_confirmados ?> Confirmados (<?= $porcentaje_confirmacion ?>%)
                            </div>
                        </div>
                        <p class="text-muted small mb-0">
                            <?= $total_inscritos - $total_confirmados ?> participantes aún pendientes de confirmar pago
                        </p>
                    </div>

                    <div class="col-md-6">
                        <h6 class="fw-bold mb-3">Distribución por Género</h6>
                        <?php
                        $hombres = 0;
                        $mujeres = 0;
                        foreach ($asistentes as $a) {
                            if (strtolower($a['genero'] ?? '') == 'masculino' || strtolower($a['genero'] ?? '') == 'm') {
                                $hombres++;
                            } elseif (strtolower($a['genero'] ?? '') == 'femenino' || strtolower($a['genero'] ?? '') == 'f') {
                                $mujeres++;
                            }
                        }
                        $porcentaje_hombres = $total_inscritos > 0 ? round(($hombres / $total_inscritos) * 100, 1) : 0;
                        $porcentaje_mujeres = $total_inscritos > 0 ? round(($mujeres / $total_inscritos) * 100, 1) : 0;
                        ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="bi bi-person text-primary"></i> Hombres</span>
                            <strong><?= $hombres ?> (<?= $porcentaje_hombres ?>%)</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span><i class="bi bi-person-dress text-danger"></i> Mujeres</span>
                            <strong><?= $mujeres ?> (<?= $porcentaje_mujeres ?>%)</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style media="print">
    .no-print {
        display: none !important;
    }

    .card {
        border: 1px solid #dee2e6 !important;
        box-shadow: none !important;
    }

    .table-warning {
        background-color: #fff3cd !important;
    }
</style>

<?php include 'footer.php'; ?>