<?php
// La variable $usuario ya est&aacute; disponible desde header.php
// Solo necesitamos verificar que exista
if (!isset($usuario)) {
    $usuario = $_SESSION['usuario'] ?? null;
}

// Incluir controladores necesarios
include_once(__DIR__ . "/../../controladores/controlador_campamento.php");
include_once(__DIR__ . "/../../controladores/controlador_inscripcion.php");

// Instanciar controladores
$controladorCampamento = new controlador_campamento();
$controladorInscripcion = new ControladorInscripcion();

// Obtener campamentos disponibles con manejo de errores
$campamentos_disponibles = $controladorCampamento->listarCampamentos(['estado' => 'activo']);
$campamentos_disponibles = is_array($campamentos_disponibles) ? $campamentos_disponibles : [];
$total_disponibles = count($campamentos_disponibles);

// Obtener inscripciones del usuario
$mis_inscripciones = [];
$idPersona = null;

// Intentar obtener idpersona de diferentes fuentes
if (isset($usuario['idpersona']) && $usuario['idpersona']) {
    $idPersona = $usuario['idpersona'];
} elseif (isset($usuario['persona_id']) && $usuario['persona_id']) {
    $idPersona = $usuario['persona_id'];
} else {
    // Buscar persona por idusuario usando el controlador
    try {
        include_once(__DIR__ . "/../../controladores/controladorusuario.php");
        $controladorUsuario = new ControladorUsuario();
        $idUsuario = $usuario['idusuario'] ?? $usuario['id'] ?? null;
        
        if ($idUsuario) {
            $usuario_completo = $controladorUsuario->getUsuarioPorId($idUsuario);
            
            if ($usuario_completo && isset($usuario_completo['persona_id'])) {
                $idPersona = $usuario_completo['persona_id'];
            }
        }
    } catch (Exception $e) {
        error_log("Error obteniendo persona: " . $e->getMessage());
    }
}

if ($idPersona) {
    try {
        $mis_inscripciones = $controladorInscripcion->obtenerInscripcionesPorPersona($idPersona);
        $mis_inscripciones = is_array($mis_inscripciones) ? $mis_inscripciones : [];
    } catch (Exception $e) {
        error_log("Error obteniendo inscripciones: " . $e->getMessage());
    }
}
$total_inscripciones = count($mis_inscripciones);

// Obtener notificaciones y mensajes (ya disponibles desde header)
$notificaciones_count = $notificaciones_nuevas ?? 0;
$mensajes_count = $mensajes_nuevos ?? 0;
?>

<style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
            --text-dark: #1f2937;
        }

        /* Hero Section */
        .hero-dashboard {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            padding: 60px 0;
            margin: -24px -24px 40px -24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(116, 29, 45, 0.2);
            border-radius: 0 0 30px 30px;
        }

        .hero-dashboard::before {
            content: '🏠';
            position: absolute;
            font-size: 300px;
            opacity: 0.05;
            top: -80px;
            right: 5%;
            animation: float 6s ease-in-out infinite;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 800;
            color: white;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: #fef3c7;
            font-weight: 500;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-15px);
            }
        }

        /* Stats Cards */
        .stat-card {
            border-radius: 20px;
            border: 4px solid transparent;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #fbbf24, #f59e0b, #ef4444, #dc2626, #741d2d);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 50px rgba(116, 29, 45, 0.25) !important;
            border-color: var(--accent-gold);
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .icon-box {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
        }

        /* Action Buttons */
        .btn-action {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            border: none;
            border-radius: 15px;
            padding: 14px 30px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(116, 29, 45, 0.3);
        }

        .btn-action:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(116, 29, 45, 0.4);
            color: white;
        }

        .btn-secondary {
            background: white;
            color: var(--text-dark);
            border: 2px solid var(--accent-gold);
            border-radius: 15px;
            padding: 12px 28px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: #fef3c7;
            color: var(--text-dark);
            transform: translateY(-2px);
        }

        /* Cards */
        .content-card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .content-card:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .list-group-item {
            border: none;
            border-bottom: 1px solid #f1f5f9;
            transition: background-color 0.2s ease;
        }

        .list-group-item:hover {
            background-color: #fef3c7;
        }

        .badge-custom {
            padding: 8px 16px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }
            
        }
    }
</style>

<div class="container-fluid px-4">
        
        <!-- Hero Section -->
        <div class="hero-dashboard">
            <div class="container hero-content text-center">
                <h1 class="hero-title">
                    &iexcl;Hola, <?= htmlspecialchars(explode(' ', $usuario['nombre'] ?? 'Usuario')[0]) ?>! 👋
                </h1>
                <p class="hero-subtitle">
                    Bienvenido a tu panel personal. Aqu&iacute; tienes un resumen de tu actividad.
                </p>
                <div class="d-flex gap-3 justify-content-center mt-4 flex-wrap">
                    <a href="campamentos.php" class="btn btn-action">
                        <i class="bi bi-search me-2"></i>Explorar Campamentos
                    </a>
                    <a href="perfil.php" class="btn btn-secondary">
                        <i class="bi bi-person-gear me-2"></i>Mi Perfil
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row g-4 mb-5">
            <!-- Campamentos Disponibles -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box bg-success bg-opacity-10 text-success me-3">
                                <i class="bi bi-tree-fill fs-3"></i>
                            </div>
                            <h6 class="card-subtitle text-muted text-uppercase fw-bold mb-0"
                                style="font-size: 0.75rem; letter-spacing: 1px;">Campamentos</h6>
                        </div>
                        <h2 class="display-5 fw-bold mb-1"><?= $total_disponibles ?></h2>
                        <p class="text-muted small mb-3">Eventos disponibles</p>
                        <a href="campamentos.php"
                            class="btn btn-link text-success p-0 text-decoration-none fw-bold stretched-link">
                            Ver disponibles <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Mis Inscripciones -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box bg-info bg-opacity-10 text-info me-3">
                                <i class="bi bi-ticket-perforated-fill fs-3"></i>
                            </div>
                            <h6 class="card-subtitle text-muted text-uppercase fw-bold mb-0"
                                style="font-size: 0.75rem; letter-spacing: 1px;">Inscripciones</h6>
                        </div>
                        <h2 class="display-5 fw-bold mb-1"><?= $total_inscripciones ?></h2>
                        <p class="text-muted small mb-3">Mis registros activos</p>
                        <a href="mis_inscripciones.php"
                            class="btn btn-link text-info p-0 text-decoration-none fw-bold stretched-link">
                            Ver mis inscripciones <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Mensajes -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box bg-warning bg-opacity-10 text-warning me-3">
                                <i class="bi bi-chat-dots-fill fs-3"></i>
                            </div>
                            <h6 class="card-subtitle text-muted text-uppercase fw-bold mb-0"
                                style="font-size: 0.75rem; letter-spacing: 1px;">Mensajes</h6>
                        </div>
                        <h2 class="display-5 fw-bold mb-1"><?= $mensajes_count ?></h2>
                        <p class="text-muted small mb-3">Mensajes nuevos</p>
                        <a href="conversaciones_responsive.php"
                            class="btn btn-link text-warning p-0 text-decoration-none fw-bold stretched-link">
                            Ir al chat <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Notificaciones -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box bg-danger bg-opacity-10 text-danger me-3">
                                <i class="bi bi-bell-fill fs-3"></i>
                            </div>
                            <h6 class="card-subtitle text-muted text-uppercase fw-bold mb-0"
                                style="font-size: 0.75rem; letter-spacing: 1px;">Notificaciones</h6>
                        </div>
                        <h2 class="display-5 fw-bold mb-1"><?= $notificaciones_count ?></h2>
                        <p class="text-muted small mb-3">Alertas recientes</p>
                        <a href="notificaciones.php"
                            class="btn btn-link text-danger p-0 text-decoration-none fw-bold stretched-link">
                            Ver notificaciones <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row g-4">
            <!-- Inscripciones Recientes -->
            <div class="col-lg-8">
                <div class="card content-card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 py-4 px-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="fw-bold mb-1" style="color: var(--primary-color);">
                                    <i class="bi bi-calendar-check me-2"></i>Inscripciones Recientes
                                </h5>
                                <p class="text-muted small mb-0">Tus &uacute;ltimas actividades registradas</p>
                            </div>
                            <a href="mis_inscripciones.php"
                                class="btn btn-sm rounded-pill px-3 fw-bold" 
                                style="background: var(--accent-gold); color: var(--text-dark);">
                                Ver todas
                            </a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <?php if (!empty($mis_inscripciones)): ?>
                            <div class="list-group list-group-flush">
                                <?php
                                $inscripciones_recientes = array_slice($mis_inscripciones, 0, 5);
                                foreach ($inscripciones_recientes as $insc):
                                    // Determine badge color based on payment status (PHP 7.x compatible)
                                    switch ($insc['estado_pago']) {
                                        case 'pagado':
                                            $estado_color = 'success';
                                            break;
                                        case 'validado':
                                            $estado_color = 'primary';
                                            break;
                                        case 'pendiente':
                                            $estado_color = 'warning';
                                            break;
                                        case 'rechazado':
                                            $estado_color = 'danger';
                                            break;
                                        default:
                                            $estado_color = 'secondary';
                                            break;
                                    }
                                ?>
                                    <div class="list-group-item px-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <div class="rounded-3 p-3 d-flex align-items-center justify-content-center"
                                                    style="width: 55px; height: 55px; background: linear-gradient(135deg, var(--primary-color), var(--primary-light)); color: white;">
                                                    <i class="bi bi-calendar-event fs-5"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <div class="d-flex justify-content-between align-items-start flex-wrap">
                                                    <div>
                                                        <h6 class="mb-1 fw-bold text-dark">
                                                            <?= htmlspecialchars($insc['nombre_campamento']) ?>
                                                        </h6>
                                                        <div class="d-flex align-items-center text-muted small">
                                                            <i class="bi bi-clock me-1"></i>
                                                            <?= date('d M, Y', strtotime($insc['fecha_inicio'])) ?>
                                                            <span class="mx-2">•</span>
                                                            <i class="bi bi-credit-card me-1"></i>
                                                            <?= ucfirst(str_replace('_', ' ', $insc['metodo_pago'])) ?>
                                                        </div>
                                                    </div>
                                                    <span class="badge badge-custom bg-<?= $estado_color ?> bg-opacity-10 text-<?= $estado_color ?>">
                                                        <?= ucfirst($insc['estado_pago']) ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5 px-4">
                                <div class="mb-3">
                                    <i class="bi bi-ticket-detailed opacity-25" style="font-size: 5rem; color: var(--accent-gold);"></i>
                                </div>
                                <h5 class="fw-bold" style="color: var(--text-dark);">No tienes inscripciones</h5>
                                <p class="text-muted mb-4">&iexcl;Explora los campamentos disponibles y &uacute;nete a la aventura!</p>
                                <a href="campamentos.php" class="btn btn-action px-4">
                                    <i class="bi bi-search me-2"></i>Ver Campamentos
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Accesos R&aacute;pidos -->
            <div class="col-lg-4">
                <div class="card content-card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 py-4 px-4">
                        <h5 class="fw-bold mb-0" style="color: var(--primary-color);">
                            <i class="bi bi-lightning-fill me-2" style="color: var(--accent-gold);"></i>Accesos R&aacute;pidos
                        </h5>
                    </div>
                    <div class="card-body p-3">
                        <div class="d-grid gap-2">
                            <a href="campamentos.php" class="btn btn-outline-primary text-start px-4 py-3 rounded-3">
                                <i class="bi bi-tree me-3"></i>Ver Campamentos
                            </a>
                            <a href="mis_inscripciones.php" class="btn btn-outline-info text-start px-4 py-3 rounded-3">
                                <i class="bi bi-ticket-perforated me-3"></i>Mis Inscripciones
                            </a>
                            <a href="conversaciones_responsive.php" class="btn btn-outline-warning text-start px-4 py-3 rounded-3">
                                <i class="bi bi-chat-dots me-3"></i>Chat
                                <?php if ($mensajes_count > 0): ?>
                                    <span class="badge bg-warning float-end"><?= $mensajes_count ?></span>
                                <?php endif; ?>
                            </a>
                            <a href="perfil.php" class="btn btn-outline-success text-start px-4 py-3 rounded-3">
                                <i class="bi bi-person-circle me-3"></i>Mi Perfil
                            </a>
                            <a href="doctrina.php" class="btn btn-outline-secondary text-start px-4 py-3 rounded-3">
                                <i class="bi bi-book me-3"></i>Recursos Espirituales
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Ayuda -->
                <div class="card content-card border-0 shadow-sm" style="border: 3px solid var(--accent-gold) !important;">
                    <div class="card-body p-4 text-center">
                        <div class="mb-3">
                            <i class="bi bi-question-circle-fill" style="font-size: 3rem; color: var(--accent-gold);"></i>
                        </div>
                        <h6 class="fw-bold mb-2" style="color: var(--primary-color);">&iquest;Necesitas ayuda?</h6>
                        <p class="small text-muted mb-3">
                            Encuentra recursos y documentaci&oacute;n para usar el sistema.
                        </p>
                        <a href="documentos.php" class="btn btn-sm btn-outline-primary w-100 rounded-pill">
                            <i class="bi bi-book me-2"></i>Ver Documentaci&oacute;n
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>