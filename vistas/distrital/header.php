<?php
// Iniciar sesión si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cargar información completa del usuario (incluyendo distrito y departamento)
// SIEMPRE actualizar para asegurar que sean los datos correctos de la BD
if (isset($_SESSION['usuario']) && isset($_SESSION['usuario']['idusuario'])) {
    require_once(__DIR__ . '/../../controladores/controladorusuario.php');
    $controladorUsuario = new ControladorUsuario();
    $usuario_completo = $controladorUsuario->getUsuarioPorId($_SESSION['usuario']['idusuario']);

    if ($usuario_completo) {
        // Actualizar sesión con datos completos de la BD
        $_SESSION['usuario']['distrito_nombre'] = $usuario_completo['distrito_nombre'] ?? 'Sin distrito';
        $_SESSION['usuario']['departamento_nombre'] = $usuario_completo['departamento_nombre'] ?? '';
        $_SESSION['usuario']['distrito_id'] = $usuario_completo['distrito_id'] ?? null;
        $_SESSION['usuario']['iddepartamento'] = $usuario_completo['iddepartamento'] ?? null;
    }
}

$usuario = $_SESSION['usuario'] ?? [];

// Al inicio del archivo navbar_distrital.php
include_once(__DIR__ . "/_contador_mensajes.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Distrital - Iglesia de Dios</title>
    <link rel="icon" href="<?= BASE_URL ?>vistas/Imagenes/Logo.png">

    <!-- BOOTSTRAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
            --text-dark: #1f2937;
        }

        body {
            background-color: #f8fafc;
            padding-top: 80px;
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

        .badge-notif {
            position: absolute;
            top: 5px;
            right: 8px;
            font-size: 0.65rem;
            padding: 0.25em 0.4em;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            font-size: 0.7rem;
        }

        .divider-vertical {
            width: 1px;
            height: 30px;
            background-color: rgba(255, 255, 255, 0.3);
            margin: 0 10px;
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
                flex-direction: column;
                align-items: flex-start;
            }

            .navbar-brand i {
                font-size: 1.2rem;
            }

            .navbar-brand small {
                font-size: 0.65rem !important;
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

            .dropdown-header {
                font-size: 0.7rem;
                padding: 0.5rem 1rem;
            }

            .badge-notif {
                font-size: 0.6rem;
                padding: 0.2em 0.35em;
            }

            .divider-vertical {
                display: none;
            }

            /* User info on mobile */
            .navbar-nav.ms-auto .nav-link {
                justify-content: flex-start;
            }

            .navbar-nav.ms-auto .nav-link .d-none {
                display: block !important;
            }

            .dropdown-menu-end {
                left: 0 !important;
                right: auto !important;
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

            .navbar-brand small {
                font-size: 0.68rem !important;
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

            .divider-vertical {
                display: none;
            }
        }

        /* Large Devices - Desktops (992px - 1199px) */
        @media (min-width: 992px) and (max-width: 1199.98px) {
            .container-fluid {
                padding-left: 2rem;
                padding-right: 2rem;
            }

            .navbar-brand {
                font-size: 1.3rem;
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
            .container-fluid {
                max-width: 1320px;
                margin: 0 auto;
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
            .container-fluid {
                max-width: 1500px;
                margin: 0 auto;
            }

            .navbar-brand {
                font-size: 1.6rem;
            }

            .navbar-brand small {
                font-size: 0.75rem !important;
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

            .dropdown-header {
                padding: 0.6rem 1.5rem;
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

    <!-- HEADER DISTRITAL -->
    <nav class="navbar navbar-expand-xxl navbar-dark navbar-custom fixed-top">
        <div class="container-fluid px-3 px-md-4">

            <!-- LOGO Y TÍTULO -->
            <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
                <i class="bi bi-shield-check fs-4 me-2"></i>
                <div class="d-flex flex-column">
                    <span class="fw-bold">Panel Distrital</span>
                    <small style="font-size: 0.7rem; opacity: 0.9;">Sistema de Gestión</small>
                </div>
            </a>

            <!-- BOTÓN HAMBURGUESA -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#menuDistrital">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- MENÚ COMPLETO -->
            <div class="collapse navbar-collapse" id="menuDistrital">

                <!-- SECCIÓN ADMINISTRATIVA DISTRITAL -->
                <ul class="navbar-nav me-auto">

                    <!-- Inicio -->
                    <li class="nav-item">
                        <a class="nav-link" href="inscripcion_manual.php">
                            <i class="bi bi-person-plus me-1"></i>Inscripción Manual
                        </a>
                    </li>

                    <!-- Campamentos -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle position-relative" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-tree me-1"></i>Campamentos
                            <?php if (isset($pagos_pendientes) && $pagos_pendientes > 0): ?>
                                <span class="badge bg-danger badge-notif"><?= $pagos_pendientes ?></span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="campamentos_distrito.php">
                                    <i class="bi bi-list-ul me-2"></i>Ver Campamentos
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="inscripciones_distrito.php">
                                    <i class="bi bi-people-fill me-2"></i>Validar Inscripciones
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="inscripcion_manual.php">
                                    <i class="bi bi-person-plus-fill me-2"></i>Inscripción Manual
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="codigos_pago.php">
                                    <i class="bi bi-qr-code me-2"></i>Códigos de Pago
                                    <?php if (isset($pagos_pendientes) && $pagos_pendientes > 0): ?>
                                        <span class="badge bg-danger float-end"><?= $pagos_pendientes ?></span>
                                    <?php endif; ?>
                                </a>
                            </li>

                        </ul>
                    </li>

                    <!-- Eventos Distritales -->
                    <li class="nav-item">
                        <a class="nav-link" href="eventos_distrito.php">
                            <i class="bi bi-calendar-event me-1"></i>Eventos
                        </a>
                    </li>



                    <!-- Chat WhatsApp -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>vistas/whatsapp_chat.php">
                            <i class="bi bi-whatsapp me-1"></i>Chat WhatsApp
                        </a>
                    </li>

                    <!--Reportes --  >
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-file-bar-graph me-1"></i>Reportes
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="reportes_inscripciones.php">
                                    <i class="bi bi-graph-up me-2"></i>Inscripciones
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="reportes_pagos.php">
                                    <i class="bi bi-cash-stack me-2"></i>Pagos
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="reportes_asistencia.php">
                                    <i class="bi bi-clipboard-check me-2"></i>Asistencia
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Divider -->
                    <li class="nav-item d-none d-lg-flex align-items-center">
                        <div class="divider-vertical"></div>
                    </li>

                    <!-- RECURSOS GENERALES -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-book me-1"></i>Recursos
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <h6 class="dropdown-header">Material Espiritual</h6>
                            </li>
                            <li>
                                <a class="dropdown-item" href="himnario-seleccionado.php">
                                    <i class="bi bi-music-note-list me-2"></i>Himnario Seleccionado
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="himnarioinspirado.php">
                                    <i class="bi bi-music-note-beamed me-2"></i>Himnario Inspirado
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="EscuelasSabaticas.php">
                                    <i class="bi bi-book-half me-2"></i>Escuelas Sabáticas
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="doctrina.php">
                                    <i class="bi bi-journal-text me-2"></i>Doctrina
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header">Información</h6>
                            </li>
                            <li>
                                <a class="dropdown-item" href="documentacion.php">
                                    <i class="bi bi-file-earmark-text me-2"></i>Documentación
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="localidades.php">
                                    <i class="bi bi-geo-alt me-2"></i>Localidades
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Multimedia -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-camera-video me-1"></i>Media
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="multimedia.php">
                                    <i class="bi bi-play-circle me-2"></i>Multimedia
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="radio.php">
                                    <i class="bi bi-broadcast me-2"></i>Radio
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="predicas.php">
                                    <i class="bi bi-mic me-2"></i>Prédicas
                                </a>
                            </li>
                        </ul>
                    </li>

                </ul>

                <!-- USUARIO Y NOTIFICACIONES -->
                <ul class="navbar-nav ms-auto align-items-xl-center">

                    <!-- Notificaciones -->
                    <li class="nav-item dropdown me-2">
                        <a class="nav-link position-relative" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-bell fs-5"></i>
                            <?php if (isset($notificaciones_nuevas) && $notificaciones_nuevas > 0): ?>
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?= $notificaciones_nuevas ?>
                                </span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end"
                            style="min-width: 300px; max-height: 400px; overflow-y: auto;">
                            <li>
                                <h6 class="dropdown-header">Notificaciones</h6>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="notificaciones.php">
                                    <small class="text-muted">Ver todas las notificaciones</small>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Perfil de Usuario -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#"
                            data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-4 me-2"></i>
                            <div class="d-none d-xl-block text-start">
                                <div class="fw-bold"><?= htmlspecialchars($usuario['nombre'] ?? 'Usuario') ?></div>
                                <small style="font-size: 0.75rem; opacity: 0.9;">
                                    <?= htmlspecialchars($usuario['distrito_nombre'] ?? 'Sin distrito') ?>
                                </small>
                            </div>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li class="dropdown-header">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-map me-2 text-primary"></i>
                                    <div>
                                        <strong>Distrito:</strong><br>
                                        <small><?= htmlspecialchars($usuario['distrito_nombre'] ?? 'No asignado') ?></small>
                                    </div>
                                </div>
                            </li>

                            <?php if (isset($usuario['departamento_nombre'])): ?>
                                <li class="dropdown-header">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-building me-2 text-success"></i>
                                        <div>
                                            <strong>Departamento:</strong><br>
                                            <small><?= htmlspecialchars($usuario['departamento_nombre']) ?></small>
                                        </div>
                                    </div>
                                </li>
                            <?php endif; ?>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item" href="perfil.php">
                                    <i class="bi bi-person-lines-fill me-2"></i>Mi Perfil
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="configuracion.php">
                                    <i class="bi bi-gear me-2"></i>Configuración
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item text-danger" href="logout.php">
                                    <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>

            </div>
        </div>
    </nav>