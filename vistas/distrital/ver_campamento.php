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

// Check if user has a district assigned
if (!$distrito_id) {
    die('Error: Usuario distrital sin distrito asignado');
}

// Verificar que se envió un ID
if (!isset($_GET['id'])) {
    header("Location: campamentos_distrito.php");
    exit();
}

$idcampamento = $_GET['id'];

// Incluir controladores necesarios
require_once(__DIR__ . "/../../controladores/controlador_campamento.php");
require_once(__DIR__ . "/../../controladores/controlador_inscripcion.php");

// Instanciar controladores
$controladorCampamento = new controlador_campamento();
$controladorInscripcion = new ControladorInscripcion();

// Obtener información del campamento
$campamento = $controladorCampamento->obtenerCampamento($idcampamento);

// Verificar que existe
if (!$campamento) {
    header("Location: campamentos_distrito.php?error=no_encontrado");
    exit();
}

// Nota: No verificamos distrito aquí porque los usuarios distritales
// solo ven campamentos donde su distrito ha inscrito personas.
// La lista en campamentos_distrito.php ya está filtrada por distrito.

// Obtener inscripciones usando método compatible con distrito
$resultado = $controladorInscripcion->obtenerInscripcionesConFiltros($idcampamento, $distrito_id, []);
if ($resultado['success']) {
    $inscripciones = $resultado['inscripciones'];
} else {
    $inscripciones = [];
}

// Obtener estadísticas usando controlador
$resultadoStats = $controladorInscripcion->obtenerEstadisticasCampamento($idcampamento, $distrito_id);
if ($resultadoStats['success']) {
    $estadisticas = $resultadoStats['estadisticas'];
    $total_inscritos = $estadisticas['total'] ?? 0;
    $pagos_pagados = $estadisticas['validados'] ?? 0;
    $pagos_pendientes = $estadisticas['pendientes'] ?? 0;
    $total_recaudado = $estadisticas['total_recaudado'] ?? 0;
} else {
    // Valores por defecto si falla
    $total_inscritos = 0;
    $pagos_pagados = 0;
    $pagos_pendientes = 0;
    $total_recaudado = 0;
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
    }

    .breadcrumb-item a {
        color: var(--primary-color);
        text-decoration: none;
        transition: color 0.3s;
    }

    .breadcrumb-item a:hover {
        color: var(--accent-gold);
    }

    .nav-tabs .nav-link {
        color: var(--primary-color);
        border-color: transparent;
        transition: all 0.3s;
    }

    .nav-tabs .nav-link:hover {
        border-color: var(--accent-gold);
        color: var(--accent-gold);
    }

    .nav-tabs .nav-link.active {
        background: var(--background-gradient);
        color: white;
        border-color: var(--accent-gold);
    }
</style>

<div class="container-fluid px-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="campamentos_distrito.php">Campamentos</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($campamento['nombre']) ?></li>
        </ol>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="fw-bold mb-2">
                        <i class="bi bi-tree me-2"></i><?= htmlspecialchars($campamento['nombre']) ?>
                    </h1>
                    <p class="mb-0 opacity-90">
                        <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($campamento['lugar']) ?>
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="editar_campamento.php?id=<?= $idcampamento ?>" class="btn btn-light btn-lg">
                        <i class="bi bi-pencil me-2"></i>Editar Campamento
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas Rápidas -->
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
                            <h6 class="mb-1 opacity-90">Pagos Aprobados</h6>
                            <h2 class="mb-0 fw-bold"><?= $pagos_pagados ?></h2>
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
                            <h6 class="mb-1 opacity-90">Pagos Pendientes</h6>
                            <h2 class="mb-0 fw-bold"><?= $pagos_pendientes ?></h2>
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
                            <h6 class="mb-1 opacity-90">Recaudado</h6>
                            <h2 class="mb-0 fw-bold">$<?= number_format($total_recaudado, 2) ?></h2>
                        </div>
                        <div>
                            <i class="bi bi-cash-stack fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs de Información -->
    <ul class="nav nav-tabs mb-3" id="campamentoTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button">
                <i class="bi bi-info-circle me-2"></i>Información General
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="inscritos-tab" data-bs-toggle="tab" data-bs-target="#inscritos" type="button">
                <i class="bi bi-people me-2"></i>Inscritos (<?= $total_inscritos ?>)
            </button>
        </li>
    </ul>

    <!-- Contenido de los Tabs -->
    <div class="tab-content" id="campamentoTabContent">

        <!-- Tab: Información General -->
        <div class="tab-pane fade show active" id="info" role="tabpanel">
            <div class="row g-4">
                <!-- Información Básica -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0"><i class="bi bi-file-text me-2"></i>Detalles del Campamento</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="text-muted small">Tipo de Actividad</label>
                                    <p class="fw-bold">
                                        <span class="badge bg-secondary"><?= ucfirst($campamento['tipo']) ?></span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">Estado</label>
                                    <p class="fw-bold">
                                        <?php
                                        switch ($campamento['estado']) {
                                            case 'activo':
                                            case 'abierta':
                                                $badge_class = 'success';
                                                break;
                                            case 'cerrado':
                                            case 'cerrada':
                                                $badge_class = 'danger';
                                                break;
                                            case 'finalizada':
                                                $badge_class = 'secondary';
                                                break;
                                            default:
                                                $badge_class = 'warning';
                                                break;
                                        }
                                        ?>
                                        <span
                                            class="badge bg-<?= $badge_class ?>"><?= ucfirst($campamento['estado']) ?></span>
                                    </p>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="text-muted small">Descripción</label>
                                <p><?= nl2br(htmlspecialchars($campamento['descripcion'] ?? 'Sin descripción')) ?></p>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="text-muted small">Fecha de Inicio</label>
                                    <p class="fw-bold">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        <?= date('d/m/Y', strtotime($campamento['fecha_inicio'])) ?>
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small">Fecha de Fin</label>
                                    <p class="fw-bold">
                                        <i class="bi bi-calendar-check me-1"></i>
                                        <?= date('d/m/Y', strtotime($campamento['fecha_fin'])) ?>
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small">Límite Inscripción</label>
                                    <p class="fw-bold">
                                        <i class="bi bi-calendar-x me-1"></i>
                                        <?= date('d/m/Y', strtotime($campamento['fecha_limite_inscripcion'])) ?>
                                    </p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label class="text-muted small">Costo por Persona</label>
                                    <p class="fw-bold text-success fs-4">$<?= number_format($campamento['costo'], 2) ?>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">Ubicación</label>
                                    <p class="fw-bold">
                                        <i class="bi bi-geo-alt-fill me-1 text-danger"></i>
                                        <?= htmlspecialchars($campamento['lugar']) ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información Administrativa -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0"><i class="bi bi-building me-2"></i>Administrativo</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="text-muted small">Departamento</label>
                                <p class="fw-bold"><?= htmlspecialchars($campamento['nombre_departamento'] ?? 'N/A') ?>
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Distrito</label>
                                <p class="fw-bold"><?= htmlspecialchars($campamento['nombre_distrito'] ?? 'N/A') ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Acciones Rápidas -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0"><i class="bi bi-lightning me-2"></i>Acciones</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="inscripciones_distrito.php?campamento=<?= $idcampamento ?>"
                                    class="btn btn-outline-primary">
                                    <i class="bi bi-people me-2"></i>Ver Inscripciones
                                </a>
                                <a href="codigos_pago.php?campamento=<?= $idcampamento ?>" class="btn btn-outline-info">
                                    <i class="bi bi-qr-code me-2"></i>Códigos de Pago
                                </a>
                                <a href="editar_campamento.php?id=<?= $idcampamento ?>" class="btn btn-outline-warning">
                                    <i class="bi bi-pencil me-2"></i>Editar Campamento
                                </a>
                                <a href="<?= BASE_URL ?>vistas/galeria_campamento.php?idactividad=<?= $idcampamento ?>"
                                    class="btn btn-outline-dark" target="_blank">
                                    <i class="bi bi-eye me-2"></i>Ver Galería Pública
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab: Inscritos -->
        <div class="tab-pane fade" id="inscritos" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <?php if (!empty($inscripciones)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Iglesia</th>
                                        <th>Estado Pago</th>
                                        <th>Monto</th>
                                        <th>Método</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($inscripciones as $insc): ?>
                                        <?php
                                        // Validar que $insc sea un array válido
                                        if (!is_array($insc) || empty($insc)) {
                                            continue;
                                        }

                                        // Establecer valores por defecto seguros
                                        $nombre = htmlspecialchars($insc['nombre_completo'] ?? $insc['nombre'] ?? 'Sin nombre');
                                        $email = htmlspecialchars($insc['email'] ?? '');
                                        $iglesia = htmlspecialchars($insc['iglesia_nombre'] ?? 'N/A');
                                        $estado_pago = $insc['estado_pago'] ?? 'pendiente';
                                        $monto_pagado = $insc['monto_pagado'] ?? 0;
                                        $metodo_pago = $insc['metodo_pago'] ?? 'N/A';
                                        $idinscripcion = $insc['idinscripcion'] ?? 0;
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold">
                                                    <?= $nombre ?>
                                                </div>
                                                <small class="text-muted"><?= $email ?></small>
                                            </td>
                                            <td><?= $iglesia ?></td>
                                            <td>
                                                <?php
                                                switch ($estado_pago) {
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
                                                    <?= ucfirst($estado_pago) ?>
                                                </span>
                                            </td>
                                            <td class="fw-bold">$<?= number_format($monto_pagado, 2) ?></td>
                                            <td>
                                                <small><?= ucwords(str_replace('_', ' ', $metodo_pago)) ?></small>
                                            </td>
                                            <td>
                                                <?php if ($idinscripcion > 0): ?>
                                                    <a href="inscripciones_distrito.php?ver=<?= $idinscripcion ?>"
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3">No hay inscripciones aún</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>


    </div>
</div>

<?php include 'footer.php'; ?>