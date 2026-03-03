<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Iglesia - Administración</title>
    <link rel="icon" href="<?= BASE_URL ?>vistas/Imagenes/Logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --primary-dark: #5a1623;
            --accent-gold: #fbbf24;
            --accent-gold-light: #fcd34d;
            --text-dark: #1f2937;
            --glass-bg: rgba(116, 29, 45, 0.92);
            --glass-border: rgba(255, 255, 255, 0.18);
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.12);
            --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.16);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            min-height: 100vh;
        }

        /* ===== MODERN NAVBAR ===== */
        .navbar {
            background: var(--glass-bg) !important;
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            box-shadow: 0 4px 30px rgba(116, 29, 45, 0.15);
            border-bottom: 1px solid var(--glass-border);
            padding: 16px 0;
            position: sticky;
            top: 0;
            z-index: 1030;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .navbar.scrolled {
            padding: 12px 0;
            box-shadow: 0 8px 40px rgba(116, 29, 45, 0.25);
        }

        .container-fluid {
            padding: 0 2rem;
        }

        /* ===== LOGO/BRAND ===== */
        .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            color: white !important;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            max-width: fit-content;
        }

        .navbar-brand::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(251, 191, 36, 0.1), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .navbar-brand:hover::before {
            opacity: 1;
        }

        .navbar-brand:hover {
            transform: translateY(-2px);
            background: rgba(251, 191, 36, 0.08);
        }

        .navbar-brand img {
            height: 42px;
            width: auto;
            filter: brightness(1.1) drop-shadow(0 2px 8px rgba(255, 255, 255, 0.3));
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover img {
            transform: scale(1.05) rotate(-2deg);
        }

        /* ===== NAVIGATION LINKS ===== */
        .navbar-nav {
            gap: 4px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.92) !important;
            font-weight: 500;
            font-size: 0.938rem;
            letter-spacing: -0.01em;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 10px;
            padding: 10px 16px !important;
            margin: 0;
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 80%;
            height: 2px;
            background: var(--accent-gold);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
        }

        .nav-link:hover::before,
        .nav-link.active::before {
            transform: translateX(-50%) scaleX(1);
        }

        .nav-link:hover,
        .nav-link.active {
            background: rgba(251, 191, 36, 0.15);
            color: var(--accent-gold-light) !important;
            transform: translateY(-1px);
        }

        .nav-link i {
            font-size: 1.125rem;
            transition: transform 0.3s ease;
        }

        .nav-link:hover i {
            transform: scale(1.1);
        }

        /* ===== MODERN DROPDOWNS ===== */
        .dropdown-menu {
            background: white;
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 16px;
            box-shadow: 0 12px 48px rgba(0, 0, 0, 0.12),
                0 0 1px rgba(0, 0, 0, 0.05);
            margin-top: 12px;
            padding: 10px;
            min-width: 280px;
            max-width: 320px;
            animation: dropdownSlideIn 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
        }

        @keyframes dropdownSlideIn {
            from {
                opacity: 0;
                transform: translateY(-12px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .dropdown-item {
            border-radius: 10px;
            padding: 12px 16px;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            color: var(--text-dark);
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: var(--primary-dark);
            transform: translateX(4px);
        }

        .dropdown-item:active {
            background: var(--accent-gold);
            color: white;
        }

        .dropdown-item i {
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-size: 1.125rem;
            transition: transform 0.2s ease;
        }

        .dropdown-item:hover i {
            transform: scale(1.15);
        }

        .dropdown-header {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 12px 16px 8px;
            margin-top: 4px;
        }

        .dropdown-divider {
            margin: 8px 0;
            border-top: 1px solid #f3f4f6;
            opacity: 1;
        }

        /* ===== USER DROPDOWN ===== */
        .user-dropdown {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            padding: 8px 16px 8px 12px !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-left: 8px;
        }

        .user-dropdown:hover {
            background: rgba(251, 191, 36, 0.18);
            border-color: var(--accent-gold);
            color: var(--accent-gold-light) !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(251, 191, 36, 0.2);
        }

        .user-dropdown i.bi-person-circle {
            font-size: 1.5rem;
            margin-right: 8px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-gold) 0%, var(--accent-gold-light) 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.875rem;
            color: var(--primary-color);
            margin-right: 10px;
            box-shadow: 0 4px 12px rgba(251, 191, 36, 0.3);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .dropdown-menu-end {
            right: 0;
            left: auto;
        }

        .text-danger {
            color: #ef4444 !important;
        }

        .text-danger:hover {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%) !important;
            color: #dc2626 !important;
        }

        /* ===== NAVBAR TOGGLER ===== */
        .navbar-toggler {
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 8px 12px;
            transition: all 0.3s ease;
        }

        .navbar-toggler:hover {
            background: rgba(251, 191, 36, 0.15);
            border-color: var(--accent-gold);
        }

        .navbar-toggler-icon {
            filter: brightness(0) invert(1);
        }

        /* ===== MAIN CONTENT ===== */
        main {
            min-height: calc(100vh - 72px);
            padding: 2rem;
        }

        /* ===== RESPONSIVE STYLES ===== */
        @media (max-width: 1399.98px) {
            .navbar-collapse {
                background: rgba(116, 29, 45, 0.98);
                backdrop-filter: blur(20px);
                border-radius: 16px;
                padding: 1.5rem;
                margin-top: 1rem;
                max-height: 70vh;
                overflow-y: auto;
                border: 1px solid rgba(255, 255, 255, 0.1);
                box-shadow: 0 12px 48px rgba(0, 0, 0, 0.2);
            }

            .nav-link {
                padding: 12px 16px !important;
                margin: 4px 0;
                border-radius: 12px;
            }

            .dropdown-menu {
                background: rgba(255, 255, 255, 0.98);
                border: none;
                margin-top: 8px;
                margin-left: 1rem;
            }
        }

        @media (max-width: 768px) {
            .container-fluid {
                padding: 0 1rem;
            }

            .navbar {
                padding: 12px 0;
            }

            .navbar-brand {
                font-size: 1.1rem;
                padding: 6px 12px;
            }

            .navbar-brand img {
                height: 32px;
            }

            main {
                padding: 1rem;
            }
        }

        @media (max-width: 575.98px) {
            .navbar-brand {
                font-size: 0.95rem;
            }

            .navbar-brand img {
                height: 28px;
            }

            .nav-link {
                font-size: 0.875rem;
            }

            .dropdown-menu {
                min-width: 240px;
            }
        }

        /* ===== SCROLL BEHAVIOR ===== */
        .navbar-collapse::-webkit-scrollbar {
            width: 8px;
        }

        .navbar-collapse::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 4px;
        }

        .navbar-collapse::-webkit-scrollbar-thumb {
            background: var(--accent-gold);
            border-radius: 4px;
        }

        .navbar-collapse::-webkit-scrollbar-thumb:hover {
            background: var(--accent-gold-light);
        }

        /* ===== LOADING STATE ===== */
        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .loading {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        /* Extra Small Devices - Mobile (max 575.98px) */
        @media (max-width: 575.98px) {
            .navbar-brand {
                font-size: 0.9rem;
            }

            .nav-link {
                font-size: 1rem;
            }

            .dropdown-menu {
                border-left: 3px solid var(--accent-gold);
                margin-left: 1rem;
                margin-top: 0.25rem;
                box-shadow: none;
                max-height: 300px;
                overflow-y: auto;
            }

            .dropdown-item {
                font-size: 0.8rem;
                padding: 0.6rem 1rem;
            }

            .dropdown-header {
                font-size: 0.65rem;
                padding: 0.5rem 1rem;
            }

            .user-dropdown {
                border-radius: 10px;
                margin-top: 0.5rem;
                padding: 0.6rem 1rem;
            }
        }

        /* Small Devices - Tablets Portrait (576px - 767px) */
        @media (min-width: 576px) and (max-width: 767.98px) {
            .navbar-brand {
                font-size: 1rem;
                gap: 8px;
            }

            .navbar-brand img {
                height: 30px;
            }

            .navbar-collapse {
                background-color: rgba(116, 29, 45, 0.95);
                border-radius: 12px;
                padding: 1rem;
                margin-top: 0.75rem;
            }

            .dropdown-menu {
                min-width: 230px;
            }
        }

        /* Medium Devices - Tablets Landscape (768px - 991px) */
        @media (min-width: 768px) and (max-width: 991.98px) {
            .navbar {
                padding: 10px 0;
            }

            .navbar-brand {
                font-size: 1.1rem;
                gap: 8px;
            }

            .navbar-brand img {
                height: 32px;
            }

            .navbar-collapse {
                background-color: rgba(0, 0, 0, 0.15);
                border-radius: 12px;
                padding: 15px;
                margin-top: 10px;
                max-height: 70vh;
                overflow-y: auto;
            }

            .nav-link {
                padding: 10px 12px !important;
                margin: 2px 0;
            }

            .dropdown-menu {
                border-left: 3px solid var(--accent-gold);
                margin-left: 15px;
                margin-top: 5px;
            }

            .user-dropdown {
                border-radius: 10px;
                margin-top: 10px;
                padding: 10px 15px;
            }
        }

        /* Large Devices - Desktops (992px - 1199px) */
        @media (min-width: 992px) and (max-width: 1199.98px) {
            .container-fluid {
                padding-left: 2rem;
                padding-right: 2rem;
            }

            .nav-link {
                padding: 0.5rem 0.9rem !important;
                font-size: 0.9rem;
            }

            .dropdown-menu {
                min-width: 240px;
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
                font-size: 1.4rem;
                gap: 12px;
            }

            .navbar-brand img {
                height: 40px;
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
                font-size: 0.95rem;
            }

            .dropdown-header {
                padding: 0.6rem 1.5rem;
                font-size: 0.75rem;
            }

            .user-avatar {
                width: 36px;
                height: 36px;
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
    <nav class="navbar navbar-expand-xxl navbar-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php?url=dashboard_admin">
                <img src="<?= BASE_URL ?>vistas/Imagenes/Logo.png" alt="Logo">

            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarAdmin">
                <ul class="navbar-nav me-auto">
                    <!-- Campamentos -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="campamentosDropdown" data-bs-toggle="dropdown">
                            <i class="bi bi-tree-fill"></i> Campamentos
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <h6 class="dropdown-header">Gestión</h6>
                            </li>
                            <li><a class="dropdown-item" href="index.php?url=lista_campamentos"><i
                                        class="bi bi-list-ul"></i>Lista de Campamentos</a></li>
                            <li><a class="dropdown-item" href="index.php?url=nuevo_campamento"><i
                                        class="bi bi-plus-circle"></i>Nuevo Campamento</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header">Inscripciones</h6>
                            </li>
                            <li><a class="dropdown-item" href="index.php?url=inscripciones_campamento"><i
                                        class="bi bi-person-check"></i>Inscripciones</a></li>
                            <li><a class="dropdown-item" href="index.php?url=codigos_pago"><i
                                        class="bi bi-upc-scan"></i>Códigos de Pago</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header">Organización</h6>
                            </li>
                            <li><a class="dropdown-item" href="index.php?url=agenda_campamento"><i
                                        class="bi bi-calendar-week"></i>Agenda</a></li>
                            <li><a class="dropdown-item" href="index.php?url=grupos_campamento"><i
                                        class="bi bi-people"></i>Grupos</a></li>
                            <li><a class="dropdown-item" href="index.php?url=ver_grupos"><i
                                        class="bi bi-diagram-3"></i>Ver Grupos</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header">Alojamiento</h6>
                            </li>
                            <li><a class="dropdown-item" href="index.php?url=dormitorios"><i
                                        class="bi bi-house-door"></i>Dormitorios</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header">Multimedia</h6>
                            </li>
                            <li><a class="dropdown-item" href="subir_galeria.php"><i class="bi bi-images"></i>Galería
                                    Multimedia</a></li>
                            <li><a class="dropdown-item" href="index.php?url=asignaciones_dormitorio"><i
                                        class="bi bi-person-badge"></i>Asignaciones</a></li>
                        </ul>
                    </li>

                    <!-- Usuarios -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="usuariosDropdown" data-bs-toggle="dropdown">
                            <i class="bi bi-people-fill"></i> Usuarios
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index.php?url=lista_usuario"><i
                                        class="bi bi-person-badge"></i>Lista de Usuarios</a></li>
                            <li><a class="dropdown-item" href="index.php?url=agregar_usuario"><i
                                        class="bi bi-person-plus"></i>Agregar Usuario</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="index.php?url=listar_personas"><i
                                        class="bi bi-people"></i>Lista de Personas</a></li>
                            <li><a class="dropdown-item" href="index.php?url=agregar_persona"><i
                                        class="bi bi-person-plus-fill"></i>Agregar Persona</a></li>
                        </ul>
                    </li>

                    <!-- Ministerios (Grupos + Predicas combinados) -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="ministeriosDropdown" data-bs-toggle="dropdown">
                            <i class="bi bi-diagram-3-fill"></i> Ministerios
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <h6 class="dropdown-header">Estructura</h6>
                            </li>
                            <li><a class="dropdown-item" href="index.php?url=gestionar_departamentos"><i
                                        class="bi bi-diagram-2"></i>Departamentos</a></li>
                            <li><a class="dropdown-item" href="index.php?url=gestionar_distritos"><i
                                        class="bi bi-geo-alt"></i>Distritos</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header">Grupos</h6>
                            </li>
                            <li><a class="dropdown-item" href="index.php?url=listar_grupo"><i
                                        class="bi bi-list-ul"></i>Lista de Grupos</a></li>
                            <li><a class="dropdown-item" href="index.php?url=agregar_grupo"><i
                                        class="bi bi-plus-circle"></i>Agregar Grupo</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header">Predicas</h6>
                            </li>
                            <li><a class="dropdown-item" href="index.php?url=lista_predicas"><i
                                        class="bi bi-mic-fill"></i>Lista de Predicas</a></li>
                            <li><a class="dropdown-item" href="index.php?url=nueva_predicacion"><i
                                        class="bi bi-plus-circle"></i>Nueva Predicación</a></li>
                        </ul>
                    </li>

                    <!-- Recursos -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="recursosDropdown" data-bs-toggle="dropdown">
                            <i class="bi bi-journal-text"></i> Recursos
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <h6 class="dropdown-header">Escuelas Sabáticas</h6>
                            </li>
                            <li><a class="dropdown-item" href="index.php?url=listar_escuelas"><i
                                        class="bi bi-list-ul"></i>Lista de Escuelas</a></li>
                            <li><a class="dropdown-item" href="index.php?url=agregar_escuela"><i
                                        class="bi bi-plus-circle"></i>Nueva Escuela</a></li>
                            <li><a class="dropdown-item" href="index.php?url=importar_escuelas_masivo"><i
                                        class="bi bi-file-earmark-arrow-up"></i>Importación Masiva</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header">Documentos</h6>
                            </li>
                            <li><a class="dropdown-item" href="index.php?url=listar_documento"><i
                                        class="bi bi-file-earmark-text"></i>Lista de Documentos</a></li>
                            <li><a class="dropdown-item" href="index.php?url=nuevo_documento"><i
                                        class="bi bi-file-earmark-plus"></i>Nuevo Documento</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header">Himnos</h6>
                            </li>
                            <li><a class="dropdown-item" href="index.php?url=añadir_alabaza"><i
                                        class="bi bi-music-note-beamed"></i>Agregar Himno Seleccionado</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header">Himnos Inspirados</h6>
                            </li>
                            <li><a class="dropdown-item" href="index.php?url=listar_himnario_inspirado"><i
                                        class="bi bi-music-note-list"></i>Gestionar Himnos Inspirados</a></li>
                            <li><a class="dropdown-item" href="index.php?url=agregar_himno_inspirado"><i
                                        class="bi bi-plus-circle"></i>Agregar Himno Inspirado</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header">Lecciones Doctrina</h6>
                            </li>
                            <li><a class="dropdown-item" href="index.php?url=gestionar_lecciones"><i
                                        class="bi bi-book-half"></i>Gestionar Lecciones</a></li>
                        </ul>
                    </li>
                    <!-- Mapa -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="mapaDropdown" data-bs-toggle="dropdown">
                            <i class="bi bi-map-fill"></i> Mapa
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <h6 class="dropdown-header">Ubicaciones</h6>
                            </li>
                            <li><a class="dropdown-item" href="index.php?url=gestionar_mapa"><i
                                        class="bi bi-list-ul"></i>Gestionar Ubicaciones</a></li>
                            <li><a class="dropdown-item" href="index.php?url=agregar_ubicacion"><i
                                        class="bi bi-plus-circle-fill"></i>Agregar Ubicación</a></li>
                        </ul>
                    </li>

                    <!-- Foro -->
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?url=gestionar_comentarios">
                            <i class="bi bi-chat-dots-fill"></i> Foro
                        </a>
                    </li>

                    <!-- Eventos -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="eventosDropdown" data-bs-toggle="dropdown">
                            <i class="bi bi-calendar-event"></i> Eventos
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index.php?url=todos_evetos"><i
                                        class="bi bi-list-ul"></i>Todos los Eventos</a></li>
                            <li><a class="dropdown-item" href="index.php?url=nuevo_evento"><i
                                        class="bi bi-plus-circle"></i>Nuevo Evento</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="index.php?url=localidades"><i
                                        class="bi bi-geo-alt"></i>Localidades</a></li>
                        </ul>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle user-dropdown" href="#" id="userDropdown"
                            data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                            <?php
                            $nombre_usuario = $_SESSION['usuario']['nombre'] ?? 'Usuario';
                            echo ucwords(strtolower($nombre_usuario));
                            ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="index.php?url=perfil"><i class="bi bi-person"></i>Mi
                                    Perfil</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="conversaciones_responsive.php"><i
                                        class="bi bi-chat-dots-fill"></i>Chat Soporte</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="index.php?url=logout"><i
                                        class="bi bi-box-arrow-right"></i>Cerrar Sesión</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>

    <main class="container-fluid py-4">