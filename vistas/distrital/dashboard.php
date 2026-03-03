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


// Incluir controladores necesarios
include_once(__DIR__ . "/../../controladores/ControladorDashboard.php");
include_once(__DIR__ . "/../../controladores/ControladorMensajes.php");
include_once(__DIR__ . "/../../controladores/ControladorNotificaciones.php");

// Inicializar controladores MVC
$controladorDashboard = new ControladorDashboard();
$controladorMensajes = new ControladorMensajes();
$controladorNotif = new ControladorNotificaciones();

// Obtener estadísticas del distrito usando el controlador
$distrito_id = $usuario['distrito_id'];
$estadisticas = $controladorDashboard->obtenerEstadisticasDistrito($distrito_id);

// Verificar resultado
if (!$estadisticas['success']) {
    $_SESSION['error'] = $estadisticas['message'] ?? 'Error al obtener estadísticas';
    header("Location: dashboard.php");
    exit();
}

// Extraer datos de estadísticas
$campamentos = $estadisticas['campamentos'];
$total_campamentos = $estadisticas['total_campamentos'];
$inscripciones_pendientes = $estadisticas['inscripciones_pendientes'];
$pagos_pendientes = $estadisticas['pagos_pendientes'];

// Obtener mensajes y notificaciones nuevas
$mensajes_nuevos = $controladorMensajes->contarNoLeidos($usuario['idusuario']);
$notificaciones_nuevas = $controladorNotif->contarNoLeidas($usuario['idusuario']);

include 'header.php';
?>

<style>
    :root {
        --primary-color: #741d2d;
        --primary-light: #a02838;
        --secondary-color: #1E4E59;
        --accent-gold: #fbbf24;
        --accent-blue: #3b82f6;
        --bg-light: #f8fafc;
    }

    body {
        background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%);
        min-height: 100vh;
    }

    /* Hero Section */
    .hero-dashboard {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
        padding: 60px 0;
        margin: -24px -24px 40px -24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(116, 29, 45, 0.2);
    }

    .hero-dashboard::before {
        content: '⚙';
        position: absolute;
        font-size: 250px;
        color: rgba(255, 255, 255, 0.05);
        top: -60px;
        right: 10%;
        animation: float 6s ease-in-out infinite;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-icon {
        font-size: 5rem;
        color: var(--accent-gold);
        margin-bottom: 20px;
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
        animation: float 3s ease-in-out infinite;
    }

    .hero-title {
        font-size: 3rem;
        font-weight: 800;
        color: white;
        margin-bottom: 15px;
        text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.2);
    }

    .hero-subtitle {
        font-size: 1.2rem;
        color: #fef3c7;
        font-weight: 500;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-15px);
        }
    }

    /* Cards mejoras */
    .card {
        border-radius: 20px;
        border: 3px solid transparent;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 15px 40px rgba(116, 29, 45, 0.2) !important;
        border-color: var(--accent-gold);
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #fbbf24, #f59e0b, #ef4444, #dc2626, #741d2d);
        opacity: 0;
        border-radius: 20px 20px 0 0;
        transition: opacity 0.3s ease;
    }

    .card:hover::before {
        opacity: 1;
    }

    /* Badges mejorados */
    .badge {
        padding: 8px 16px;
        font-weight: 600;
        border-radius: 10px;
    }

    /* Botones mejorados */
    .btn {
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .btn-outline-primary {
        border: 2px solid var(--primary-color);
        color: var(--primary-color);
    }

    .btn-outline-primary:hover {
        background: var(--primary-color);
        border-color: var(--primary-color);
    }

    /* Stat cards específicas */
    .stat-card-primary .bg-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light)) !important;
    }

    .stat-card-warning .bg-warning {
        background: linear-gradient(135deg, #f59e0b, #d97706) !important;
    }

    .stat-card-info .bg-info {
        background: linear-gradient(135deg, #3b82f6, #2563eb) !important;
    }

    .stat-card-success .bg-success {
        background: linear-gradient(135deg, #10b981, #059669) !important;
    }
</style>

<div class="container-fluid px-4">

    <!-- Hero Section -->
    <div class="hero-dashboard">
        <div class="container hero-content text-center">
            <i class="bi bi-speedometer2 hero-icon"></i>
            <h1 class="hero-title">Dashboard Distrital</h1>
            <p class="hero-subtitle">
                Bienvenido al panel de gestión del distrito
                <strong><?= htmlspecialchars($usuario['distrito_nombre'] ?? 'Sin Distrito') ?></strong>
            </p>
        </div>
    </div>

    <!-- Tarjetas de Estadísticas -->
    <div class="row g-4 mb-4">
        <!-- Total Campamentos -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100 stat-card-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Campamentos Activos</h6>
                            <h2 class="mb-0 fw-bold"><?= $total_campamentos ?></h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="bi bi-tree fs-1 text-primary"></i>
                        </div>
                    </div>
                    <small class="text-muted">Del distrito</small>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="campamentos_distrito.php" class="text-primary text-decoration-none small">
                        Ver todos <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Inscripciones Pendientes -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100 stat-card-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Inscripciones Pendientes</h6>
                            <h2 class="mb-0 fw-bold text-warning"><?= $inscripciones_pendientes ?></h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="bi bi-clock-history fs-1 text-warning"></i>
                        </div>
                    </div>
                    <small class="text-muted">Por validar</small>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="inscripciones_distrito.php" class="text-warning text-decoration-none small">
                        Validar <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Mensajes Nuevos -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100 stat-card-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Mensajes Nuevos</h6>
                            <h2 class="mb-0 fw-bold text-info"><?= $mensajes_nuevos ?? 0 ?></h2>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="bi bi-chat-dots fs-1 text-info"></i>
                        </div>
                    </div>
                    <small class="text-muted">Sin leer</small>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="conversaciones.php" class="text-info text-decoration-none small">
                        Ver mensajes <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Notificaciones -->
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100 stat-card-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Notificaciones</h6>
                            <h2 class="mb-0 fw-bold text-success"><?= $notificaciones_nuevas ?? 0 ?></h2>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-bell fs-1 text-success"></i>
                        </div>
                    </div>
                    <small class="text-muted">Pendientes</small>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="notificaciones.php" class="text-success text-decoration-none small">
                        Ver todas <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Campamentos Próximos -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar-event me-2 text-primary"></i>Campamentos Próximos
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($campamentos)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Tipo</th>
                                        <th>Fecha Inicio</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($campamentos, 0, 5) as $camp): ?>
                                        <tr>
                                            <td class="fw-bold"><?= htmlspecialchars($camp['nombre']) ?></td>
                                            <td>
                                                <span class="badge bg-info">
                                                    <?= ucfirst($camp['tipo']) ?>
                                                </span>
                                            </td>
                                            <td><?= date('d/m/Y', strtotime($camp['fecha_inicio'])) ?></td>
                                            <td>
                                                <?php
                                                switch ($camp['estado']) {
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
                                                <span class="badge bg-<?= $badge_class ?>">
                                                    <?= ucfirst($camp['estado']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="ver_campamento.php?id=<?= $camp['idactividad'] ?>"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i> Ver
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3">No hay campamentos registrados</p>
                            <a href="nuevo_campamento.php" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i>Crear Campamento
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer bg-white text-end">
                    <a href="campamentos_distrito.php" class="btn btn-sm btn-primary">
                        Ver todos los campamentos <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Accesos Rápidos -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-lightning me-2 text-warning"></i>Accesos Rápidos
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="codigos_pago.php" class="btn btn-outline-primary text-start">
                            <i class="bi bi-qr-code me-2"></i>Códigos de Pago
                            <?php if (isset($pagos_pendientes) && $pagos_pendientes > 0): ?>
                                <span class="badge bg-danger float-end"><?= $pagos_pendientes ?></span>
                            <?php endif; ?>
                        </a>

                        <a href="inscripciones_distrito.php" class="btn btn-outline-warning text-start">
                            <i class="bi bi-people me-2"></i>Validar Inscripciones
                            <?php if ($inscripciones_pendientes > 0): ?>
                                <span class="badge bg-warning float-end"><?= $inscripciones_pendientes ?></span>
                            <?php endif; ?>
                        </a>

                        <a href="eventos_distrito.php" class="btn btn-outline-success text-start">
                            <i class="bi bi-calendar-event me-2"></i>Eventos del Distrito
                        </a>

                        <a href="reportes_inscripciones.php" class="btn btn-outline-secondary text-start">
                            <i class="bi bi-graph-up me-2"></i>Ver Reportes
                        </a>

                        <a href="conversaciones.php" class="btn btn-outline-primary text-start">
                            <i class="bi bi-envelope me-2"></i>Mensajes
                        </a>
                    </div>
                </div>
            </div>

            <!-- Ayuda y Soporte -->
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-question-circle me-2 text-info"></i>¿Necesitas ayuda?
                    </h6>
                    <p class="small text-muted mb-3">
                        Encuentra recursos y documentación para gestionar tu distrito.
                    </p>
                    <a href="documentacion.php" class="btn btn-sm btn-outline-info w-100">
                        <i class="bi bi-book me-2"></i>Ver Documentación
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>