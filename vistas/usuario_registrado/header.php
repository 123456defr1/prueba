<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['usuario'])) {
    // Redirect to login if not logged in
    header('Location: ../../index.php');
    exit();
}

// Get user data from session
$usuario = $_SESSION['usuario'];
$idrol = $_SESSION['idrol'] ?? 3; // Default to role 3 (regular user) if not set

// Initialize notification counters with default values
$notificaciones_nuevas = 0;
$mensajes_nuevos = 0;

// Include notification controllers only if the files exist
$notifControllerPath = __DIR__ . "/../../controladores/ControladorNotificaciones.php";
$notifMsgControllerPath = __DIR__ . "/../../controladores/ControladorNotificacionMensaje.php";
$modeloMensajePath = __DIR__ . "/../../controladores/ControladorMensajes.php";

if (file_exists($notifControllerPath) && file_exists($notifMsgControllerPath) && file_exists($modeloMensajePath)) {
    include_once($notifControllerPath);
    include_once($notifMsgControllerPath);
    include_once($modeloMensajePath);

    try {
        $controladorNotif = new ControladorNotificaciones();
        $controladorNotifMensajes = new ControladorNotificacionMensaje();
        $controladorMensajes = new ControladorMensajes();

        // Only try to count notifications if user ID is set
        if (isset($usuario['idusuario'])) {
            $notificaciones_nuevas = $controladorNotif->contarNoLeidas($usuario['idusuario']);
            $mensajes_nuevos = $controladorMensajes->contarNoLeidos($usuario['idusuario']);
        }
    } catch (Exception $e) {
        // Log error but don't break the page
        error_log("Error loading notifications: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel - Iglesia de Dios</title>
    <link rel="icon" href="<?= BASE_URL ?>vistas/Imagenes/Logo.png">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
            --text-dark: #1f2937;
        }

        .navbar-custom {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            padding: 0.75rem 0;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            transform: translateY(-2px);
        }

        .nav-link {
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            margin: 0 2px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            display: flex;
            align-items: center;
        }

        .nav-link i {
            margin-right: 8px;
            font-size: 1.1rem;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 15%;
            width: 70%;
            height: 3px;
            background-color: white;
            border-radius: 2px;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
            border-radius: 10px;
            padding: 0.5rem 0;
            margin-top: 8px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item {
            padding: 0.6rem 1.2rem;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
        }

        .dropdown-item i {
            width: 20px;
            margin-right: 10px;
        }

        .dropdown-item:hover {
            background-color: #fef2f2;
            padding-left: 1.5rem;
        }

        .dropdown-divider {
            margin: 0.4rem 0;
        }

        .badge-notification {
            position: absolute;
            top: 5px;
            right: 8px;
            font-size: 0.65rem;
            padding: 0.25em 0.4em;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 8px;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            font-size: 0.7rem;
        }

        body {
            padding-top: 80px;
            background-color: #f8fafc;
        }

        /* === RESPONSIVE STYLES === */

        /* Extra Small Devices (320px - 575px) */
        @media (max-width: 575.98px) {
            body {
                padding-top: 70px;
            }

            .navbar-custom {
                padding: 0.5rem 0;
            }

            .navbar-brand {
                font-size: 1rem;
            }

            .navbar-brand img {
                height: 38px !important;
            }

            .navbar-toggler {
                padding: 0.4rem 0.6rem;
                font-size: 1rem;
            }

            .navbar-collapse {
                background-color: rgba(116, 29, 45, 0.98);
                margin-top: 0.75rem;
                padding: 1rem;
                border-radius: 10px;
                max-height: 70vh;
                overflow-y: auto;
            }

            .navbar-nav {
                padding-top: 1rem;
            }

            .nav-item {
                margin: 0.25rem 0;
            }

            .nav-link {
                padding: 0.7rem 1rem !important;
                font-size: 0.9rem;
            }

            .nav-link i {
                font-size: 1rem;
                margin-right: 0.6rem;
            }

            .nav-link.active::after {
                display: none;
            }

            .dropdown-menu {
                border: 1px solid rgba(0, 0, 0, .1);
                margin-top: 0.25rem;
                margin-left: 1rem;
                box-shadow: none;
                border-left: 3px solid var(--accent-gold);
            }

            .dropdown-item {
                padding: 0.65rem 1rem;
                font-size: 0.85rem;
            }

            .user-avatar {
                width: 32px;
                height: 32px;
            }

            .notification-badge {
                font-size: 0.6rem;
            }
        }

        /* Small Devices - Tablets Portrait (576px - 767px) */
        @media (min-width: 576px) and (max-width: 767.98px) {
            body {
                padding-top: 75px;
            }

            .navbar-brand {
                font-size: 1.2rem;
            }

            .navbar-brand img {
                height: 42px !important;
            }

            .navbar-nav {
                padding-top: 1rem;
            }

            .nav-item {
                margin: 0.2rem 0;
            }

            .dropdown-menu {
                min-width: 240px;
            }
        }

        /* Medium Devices - Tablets Landscape (768px - 991px) */
        @media (min-width: 768px) and (max-width: 991.98px) {
            .navbar-brand {
                font-size: 1.3rem;
            }

            .navbar-collapse {
                background-color: rgba(116, 29, 45, 0.95);
                margin-top: 1rem;
                padding: 1rem 1.5rem;
                border-radius: 12px;
            }

            .navbar-nav {
                padding-top: 1rem;
            }

            .nav-item {
                margin: 0.2rem 0;
            }

            .nav-link {
                padding: 0.65rem 1rem !important;
            }

            .dropdown-menu {
                border: 1px solid rgba(0, 0, 0, .1);
                margin-top: 0;
                box-shadow: none;
            }

            .nav-link.active::after {
                display: none;
            }
        }

        /* Large Devices - Desktops (992px - 1199px) */
        @media (min-width: 992px) and (max-width: 1199.98px) {
            .container {
                max-width: 1140px;
            }

            .nav-link {
                padding: 0.5rem 0.9rem !important;
                font-size: 0.9rem;
            }

            .dropdown-menu {
                min-width: 230px;
            }
        }

        /* Extra Large Devices - Wide Screens (1200px - 1399px) */
        @media (min-width: 1200px) and (max-width: 1399.98px) {
            .container {
                max-width: 1320px;
            }

            .nav-link {
                padding: 0.6rem 1rem !important;
            }

            .dropdown-menu {
                min-width: 260px;
            }
        }

        /* XXL Devices - Ultra Wide (1400px+) */
        @media (min-width: 1400px) {
            .container {
                max-width: 1500px;
            }

            .navbar-brand {
                font-size: 1.6rem;
            }

            .navbar-brand img {
                height: 50px !important;
            }

            .nav-link {
                padding: 0.65rem 1.3rem !important;
                font-size: 1rem;
            }

            .dropdown-menu {
                min-width: 300px;
            }

            .dropdown-item {
                padding: 0.75rem 1.5rem;
            }

            .user-avatar {
                width: 40px;
                height: 40px;
            }
        }

        /* Touch Device Optimizations */
        @media (hover: none) and (pointer: coarse) {
            .nav-link {
                padding: 0.75rem 1rem !important;
            }

            .dropdown-item {
                padding: 0.8rem 1.3rem;
            }

            .navbar-toggler {
                padding: 0.6rem 0.8rem;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-xxl navbar-dark navbar-custom fixed-top">
        <div class="container">
            <!-- Brand/Logo -->
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="<?= BASE_URL ?>vistas/Imagenes/Logo.png" alt="Logo Iglesia de Dios" height="45" class="me-2"
                    style="filter: drop-shadow(0 4px 8px rgba(251, 191, 36, 0.3)); transition: all 0.3s ease;">
                <span class="brand-text"></span>
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Content -->
            <div class="collapse navbar-collapse" id="navbarContent">
                <!-- Left Menu Items -->
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="bi bi-house-door"></i>Inicio
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-tree"></i>Campamentos
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="campamentos.php">
                                    <i class="bi bi-search"></i>Ver Disponibles
                                </a></li>
                            <li><a class="dropdown-item" href="mis_inscripciones.php">
                                    <i class="bi bi-ticket-perforated"></i>Mis Inscripciones
                                </a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="mis_inscripciones.php">
                                    <i class="bi bi-credit-card"></i>Realizar Pago
                                </a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-book-half"></i>Recursos Espirituales
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="doctrina.php">
                                    <i class="bi bi-book"></i>Doctrina
                                </a></li>
                            <li><a class="dropdown-item" href="predicas.php">
                                    <i class="bi bi-mic"></i>Pr&eacute;dicas
                                </a></li>
                            <li><a class="dropdown-item" href="escuelas_sabaticas.php">
                                    <i class="bi bi-calendar-week"></i>Escuelas Sab&aacute;ticas
                                </a></li>
                            <li><a class="dropdown-item" href="index.php?url=himnario-seleccionado">
                                    <i class="bi bi-music-note-list"></i>Himnario Seleccionado
                                </a></li>
                            <li><a class="dropdown-item" href="index.php?url=HimnarioInspirado">
                                    <i class="bi bi-music-note-beamed"></i>Himnario Inspirado
                                </a></li>
                            <li></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="conversaciones_responsive.php">
                            <i class="bi bi-chat-dots-fill"></i>Chat
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="documentos.php">
                            <i class="bi bi-file-earmark-text"></i>Documentos
                        </a>
                    </li>



                    <!-- Right Menu Items -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Notifications -->
                        <li class="nav-item dropdown">
                            <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-bell fs-5"></i>
                                <?php if ($notificaciones_nuevas > 0): ?>
                                    <span
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notification-badge">
                                        <?= $notificaciones_nuevas ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <h6 class="dropdown-header">Notificaciones</h6>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="notificaciones.php">
                                        <i class="bi bi-bell"></i>Ver todas las notificaciones
                                    </a></li>
                            </ul>
                        </li>

                        <!-- User Menu -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                                data-bs-toggle="dropdown">
                                <div class="user-avatar">
                                    <i class="bi bi-person-fill text-white"></i>
                                </div>
                                <span class="d-none d-xl-inline">
                                    <?= htmlspecialchars($usuario['nombre'] ?? 'Usuario') ?>
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <h6 class="dropdown-header">
                                        <?= htmlspecialchars($usuario['email'] ?? 'usuario@ejemplo.com') ?>
                                    </h6>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="perfil.php">
                                        <i class="bi bi-person"></i>Mi Perfil
                                    </a></li>
                                <li><a class="dropdown-item" href="dashboard_registrado.php">
                                        <i class="bi bi-speedometer2"></i>Dashboard
                                    </a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-danger" href="logout.php">
                                        <i class="bi bi-box-arrow-right"></i>Cerrar Sesi&oacute;n
                                    </a></li>
                            </ul>
                        </li>
                    </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4">