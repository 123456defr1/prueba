<?php
// Verificar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario'])) {
    header("Location: " . BASE_URL . "vistas/visitas/login.php");
    exit();
}

$usuario = $_SESSION['usuario'];
$idrol = $_SESSION['idrol'];

// Verificar que sea rol nacional
if ($idrol != 1) {
    header("Location: " . BASE_URL . "vistas/visitas/login.php");
    exit();
}

// Obtener contadores de notificaciones
include_once(__DIR__ . "/../../controladores/ControladorNotificaciones.php");
include_once(__DIR__ . "/../../controladores/ControladorMensajes.php");

$controladorNotif = new ControladorNotificaciones();
$controladorMensajes = new ControladorMensajes();

$notificaciones_nuevas = $controladorNotif->contarNoLeidas($usuario['idusuario']);

// Mensajes nuevos - intentar contar, si falla usar 0
try {
    $mensajes_nuevos = $controladorMensajes->contarNoLeidos($usuario['idusuario']);
} catch (Exception $e) {
    $mensajes_nuevos = 0;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Nacional - Sistema Iglesia</title>
    <link rel="icon" href="<?= BASE_URL ?>vistas/Imagenes/Logo.png">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        .navbar-custom {
            background: linear-gradient(135deg, #741d2d 0%, #a02838 100%);
            box-shadow: 0 2px 10px rgba(116, 29, 45, 0.3);
            transition: all 0.3s ease;
        }

        .nav-link {
            transition: all 0.3s ease;
            border-radius: 5px;
            padding: 8px 12px !important;
            margin: 0 2px;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            font-weight: 600;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            border-radius: 8px;
            animation: fadeIn 0.2s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item {
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background-color: #fef3c7;
            padding-left: 25px;
        }

        .badge-notif {
            position: absolute;
            top: 5px;
            right: 5px;
            font-size: 0.65rem;
        }

        body {
            padding-top: 70px;
            background-color: #f8f9fa;
        }

        /* === RESPONSIVE STYLES === */

        /* Extra Small Devices (320px - 575px) */
        @media (max-width: 575.98px) {
            body {
                padding-top: 65px;
            }

            .navbar-custom {
                padding: 0.5rem 0;
            }

            .navbar-brand {
                font-size: 0.95rem;
            }

            .navbar-brand i {
                font-size: 1.1rem;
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

            .nav-link {
                padding: 0.65rem 1rem !important;
                margin: 0.25rem 0;
                font-size: 0.9rem;
            }

            .nav-link i {
                font-size: 1rem;
                margin-right: 0.5rem;
            }

            .dropdown-menu {
                border: none;
                box-shadow: none;
                background-color: rgba(255, 255, 255, 0.98);
                margin-left: 1rem;
                border-left: 3px solid #fbbf24;
            }

            .dropdown-item {
                padding: 0.6rem 1rem;
                font-size: 0.85rem;
            }

            .badge-notif {
                font-size: 0.6rem;
                padding: 0.2em 0.35em;
            }

            .dropdown-header {
                font-size: 0.7rem;
            }

            /* User dropdown on mobile */
            .navbar-nav.ms-auto .nav-link {
                justify-content: flex-start;
            }
        }

        /* Small Devices - Tablets Portrait (576px - 767px) */
        @media (min-width: 576px) and (max-width: 767.98px) {
            .navbar-brand {
                font-size: 1.1rem;
            }

            .nav-link {
                padding: 0.6rem 1rem !important;
                font-size: 0.95rem;
            }

            .dropdown-menu {
                min-width: 240px;
            }
        }

        /* Medium Devices - Tablets Landscape (768px - 1199px) */
        @media (min-width: 768px) and (max-width: 1199.98px) {
            .navbar-brand {
                font-size: 1.2rem;
            }

            .navbar-collapse {
                background-color: rgba(116, 29, 45, 0.95);
                margin-top: 1rem;
                padding: 1rem 1.5rem;
                border-radius: 12px;
            }

            .nav-link {
                padding: 0.65rem 1rem !important;
                margin: 0.2rem 0;
            }

            .dropdown-menu {
                border: none;
                box-shadow: none;
                background-color: rgba(255, 255, 255, 0.95);
                margin-left: 1rem;
            }
        }

        /* Extra Large Devices - Wide Screens (1200px - 1399px) */
        @media (min-width: 1200px) and (max-width: 1399.98px) {
            .container-fluid {
                max-width: 1320px;
                margin: 0 auto;
                padding-left: 2rem;
                padding-right: 2rem;
            }

            .nav-link {
                padding: 0.6rem 1rem !important;
            }

            .dropdown-menu {
                min-width: 250px;
            }
        }


        /* XXL Devices - Ultra Wide (1400px+) */
        @media (min-width: 1400px) {
            .container-fluid {
                max-width: 1440px;
                margin: 0 auto;
            }

            .navbar-brand {
                font-size: 1.3rem;
            }

            .nav-link {
                padding: 0.65rem 1.2rem !important;
                font-size: 1rem;
            }

            .dropdown-menu {
                min-width: 280px;
            }

            .dropdown-item {
                padding: 0.7rem 1.3rem;
            }
        }

        /* Touch Device Optimizations */
        @media (hover: none) and (pointer: coarse) {
            .nav-link {
                padding: 0.75rem 1rem !important;
            }

            .dropdown-item {
                padding: 0.75rem 1.2rem;
            }

            .navbar-toggler {
                padding: 0.6rem 0.8rem;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-xxl navbar-dark navbar-custom fixed-top">
        <div class="container-fluid px-3 px-md-4">

            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-globe-americas me-2"></i>
                <span class="d-none d-md-inline">Panel Nacional</span>
                <span class="d-inline d-md-none">Nacional</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#menuNacional">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuNacional">

                <ul class="navbar-nav me-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>

                    <!-- CAMPAMENTOS (Gestión + Inscripciones) -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-tree me-1"></i>Campamentos
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <h6 class="dropdown-header text-muted">GESTIÓN</h6>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?url=campamentos">
                                    <i class="bi bi-list-ul me-2"></i>Lista de Campamentos
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?url=crear_campamento">
                                    <i class="bi bi-plus-circle me-2"></i>Nuevo Campamento
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header text-muted">INSCRIPCIONES</h6>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?url=inscripciones_campamento">
                                    <i class="bi bi-people-fill me-2"></i>Inscripciones
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?url=codigos_pago">
                                    <i class="bi bi-qr-code me-2"></i>Códigos de Pago
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- ORGANIZACIÓN (Organización + Alojamiento) -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-diagram-3 me-1"></i>Organización
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <h6 class="dropdown-header text-muted">PLANIFICACIÓN</h6>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?url=agenda_campamento">
                                    <i class="bi bi-calendar3 me-2"></i>Agenda
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?url=ver_grupos">
                                    <i class="bi bi-people-fill me-2"></i>Grupos
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header text-muted">ALOJAMIENTO</h6>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?url=dormitorios">
                                    <i class="bi bi-building me-2"></i>Dormitorios
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?url=asignaciones_dormitorio">
                                    <i class="bi bi-person-check me-2"></i>Asignaciones
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- MULTIMEDIA -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-images me-1"></i>Multimedia
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="index.php?url=subir_galeria">
                                    <i class="bi bi-image me-2"></i>Galería Multimedia
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?url=asignaciones">
                                    <i class="bi bi-person-workspace me-2"></i>Asignaciones
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- REPORTES -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-bar-chart me-1"></i>Reportes
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="index.php?url=reportes_inscripciones">
                                    <i class="bi bi-graph-up-arrow me-2"></i>Inscripciones
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?url=reportes_pagos">
                                    <i class="bi bi-cash-stack me-2"></i>Pagos
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?url=reportes_distritos">
                                    <i class="bi bi-map me-2"></i>Distritos
                                </a>
                            </li>
                        </ul>
                    </li>

                </ul>

                <ul class="navbar-nav ms-auto align-items-xl-center">

                    <!-- Notificaciones -->
                    <li class="nav-item dropdown me-2">
                        <a class="nav-link position-relative" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-bell fs-5"></i>
                            <?php if ($notificaciones_nuevas > 0): ?>
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?= $notificaciones_nuevas ?>
                                </span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" style="min-width: 250px;">
                            <li>
                                <h6 class="dropdown-header">Notificaciones</h6>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="notificaciones.php">
                                    <small class="text-muted">Ver todas</small>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Usuario -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#"
                            data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-4 me-1"></i>
                            <span
                                class="d-none d-xl-inline"><?= htmlspecialchars($usuario['nombre'] ?? 'Usuario') ?></span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li class="dropdown-header">
                                <strong><?= htmlspecialchars($usuario['email']) ?></strong>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?url=perfil">
                                    <i class="bi bi-person me-2"></i>Mi Perfil
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?url=configuracion">
                                    <i class="bi bi-gear me-2"></i>Configuración
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?= BASE_URL ?>logout.php">
                                    <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>

            </div>
        </div>
    </nav>

    <div class="container-fluid px-4">