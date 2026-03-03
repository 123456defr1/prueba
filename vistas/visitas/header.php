<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= BASE_URL ?>vistas/Imagenes/Logo.png">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    :root {
        --primary: #741d2d;
        --primary-light: #a02838;
        --primary-dark: #5a1623;
        --gold: #fbbf24;
        --gold-light: #fcd34d;
        --juvenil: #1E4E59;
        --femenil: #9d174d;
        --infantil: #059669;
        --glass-bg: rgba(116, 29, 45, 0.92);
        --glass-border: rgba(255, 255, 255, 0.18);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        padding-top: 76px;
    }

    /* ===== MODERN NAVBAR ===== */
    .modern-navbar {
        background: var(--glass-bg) !important;
        backdrop-filter: blur(20px) saturate(180%);
        -webkit-backdrop-filter: blur(20px) saturate(180%);
        box-shadow: 0 4px 30px rgba(116, 29, 45, 0.15);
        border-bottom: 1px solid var(--glass-border);
        font-family: 'Inter', sans-serif;
        padding: 16px 0;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .modern-navbar.navbar-scrolled {
        padding: 12px 0;
        box-shadow: 0 8px 40px rgba(116, 29, 45, 0.25);
        background: rgba(116, 29, 45, 0.96) !important;
    }

    /* ===== LOGO/BRAND ===== */
    .modern-navbar .navbar-brand {
        padding: 8px 16px;
        border-radius: 12px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .modern-navbar .navbar-brand::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(251, 191, 36, 0.1), transparent);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .modern-navbar .navbar-brand:hover::before {
        opacity: 1;
    }

    .modern-navbar .navbar-brand:hover {
        background: rgba(251, 191, 36, 0.08);
    }

    .modern-navbar .navbar-brand img {
        height: 42px;
        filter: brightness(1.1) drop-shadow(0 2px 8px rgba(255, 255, 255, 0.3));
        transition: transform 0.3s ease;
    }

    .modern-navbar .navbar-brand:hover img {
        transform: scale(1.05) rotate(-2deg);
    }

    /* ===== NAVBAR TOGGLER ===== */
    .modern-navbar .navbar-toggler {
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        padding: 8px 12px;
        transition: all 0.3s ease;
    }

    .modern-navbar .navbar-toggler:hover {
        background: rgba(251, 191, 36, 0.15);
        border-color: var(--gold);
    }

    .modern-navbar .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%23fbbf24' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2.5' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    /* ===== NAVIGATION LINKS ===== */
    .modern-navbar .nav-link {
        color: rgba(255, 255, 255, 0.92) !important;
        font-weight: 500;
        font-size: 0.938rem;
        letter-spacing: -0.01em;
        padding: 10px 16px !important;
        margin: 0 2px;
        border-radius: 10px;
        position: relative;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .modern-navbar .nav-link::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%) scaleX(0);
        width: 80%;
        height: 2px;
        background: var(--gold);
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .modern-navbar .nav-link:hover::before {
        transform: translateX(-50%) scaleX(1);
    }

    .modern-navbar .nav-link:hover {
        color: var(--gold-light) !important;
        background: rgba(251, 191, 36, 0.15);
        transform: translateY(-1px);
    }

    .modern-navbar .nav-link i {
        font-size: 1.125rem;
        transition: transform 0.3s ease;
    }

    .modern-navbar .nav-link:hover i {
        transform: scale(1.1);
    }

    /* ===== DEPARTMENT SELECTOR ===== */
    .dept-selector {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: rgba(255, 255, 255, 0.92);
        font-family: 'Inter', sans-serif;
        font-weight: 500;
        font-size: 0.938rem;
        padding: 10px 40px 10px 16px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        outline: none;
        appearance: none;
        border-radius: 10px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 16 16'%3E%3Cpath fill='rgba(255,255,255,0.9)' d='M8 11L3 6h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
    }

    .dept-selector:hover {
        color: var(--gold-light);
        background: rgba(251, 191, 36, 0.15);
        border-color: var(--gold);
        transform: translateY(-1px);
    }

    .dept-selector:focus {
        color: var(--gold-light);
        background: rgba(251, 191, 36, 0.18);
        border-color: var(--gold);
    }

    .dept-selector option {
        background: var(--primary);
        color: #fff;
        padding: 12px;
        font-weight: 500;
    }

    .dept-selector option:first-child {
        display: none;
    }

    /* ===== SPECIAL LINKS ===== */
    .nav-link-juvenil::before {
        background: #4fd1c5 !important;
    }

    .nav-link-femenil::before {
        background: #f472b6 !important;
    }

    .nav-link-infantil::before {
        background: #34d399 !important;
    }

    /* ===== LOGIN BUTTON ===== */
    .nav-link-login {
        background: linear-gradient(135deg, var(--gold), #f59e0b) !important;
        color: var(--primary) !important;
        font-weight: 700;
        box-shadow: 0 4px 15px rgba(251, 191, 36, 0.4);
        border: none;
    }

    .nav-link-login:hover {
        background: linear-gradient(135deg, #f59e0b, var(--gold)) !important;
        color: var(--primary) !important;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(251, 191, 36, 0.6);
    }

    .nav-link-login::before {
        display: none;
    }

    /* ===== RESPONS IVE STYLES ===== */
    @media (max-width: 1399.98px) {
        .modern-navbar .navbar-collapse {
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

        .modern-navbar .nav-link {
            padding: 12px 16px !important;
            margin: 4px 0;
        }

        .dept-selector {
            width: 100%;
            margin: 4px 0;
            padding: 12px 40px 12px 16px;
        }
    }

    @media (max-width: 768px) {
        .modern-navbar {
            padding: 12px 0;
        }

        body {
            padding-top: 68px;
        }

        .modern-navbar .navbar-brand img {
            height: 40px;
        }
    }

    @media (max-width: 575.98px) {
        .modern-navbar {
            padding: 10px 0;
        }

        body {
            padding-top: 64px;
        }

        .modern-navbar .navbar-brand img {
            height: 36px;
        }

        .modern-navbar .navbar-brand {
            padding: 6px 12px;
        }

        .modern-navbar .nav-link {
            font-size: 0.875rem;
            padding: 10px 14px !important;
        }

        .dept-selector {
            font-size: 0.875rem;
        }
    }

    @media (min-width: 1400px) {
        .container-fluid {
            max-width: 1320px;
            margin: 0 auto;
        }

        .modern-navbar .nav-link {
            padding: 10px 18px !important;
        }
    }

    @media (min-width: 1600px) {
        .container-fluid {
            max-width: 1500px;
            margin: 0 auto;
        }

        .modern-navbar {
            padding: 18px 0;
        }

        .modern-navbar .navbar-brand img {
            height: 55px;
        }

        .modern-navbar .nav-link {
            padding: 12px 20px !important;
            font-size: 1rem;
        }

        .modern-navbar .nav-link i {
            font-size: 1.2rem;
        }

        .dept-selector {
            font-size: 1rem;
            padding: 12px 44px 12px 20px;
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
        background: var(--gold);
        border-radius: 4px;
    }

    .navbar-collapse::-webkit-scrollbar-thumb:hover {
        background: var(--gold-light);
    }

    /* ===== TOUCH DEVICES ===== */
    @media (hover: none) and (pointer: coarse) {

        .modern-navbar .nav-link,
        .dept-selector {
            min-height: 44px;
            padding: 12px 16px !important;
        }
    }
    @media (max-width: 768px) {
        .modern-navbar,
        .modern-navbar .navbar-collapse {
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            background: #741d2d !important; /* Solid brand color */
            box-shadow: 0 4px 10px rgba(0,0,0,0.2) !important;
        }
        
        .modern-navbar.navbar-scrolled {
            background: #5a1623 !important; /* Darker shade on scroll */
        }
    }
</style>
</head>
<body>

<!-- HEADER -->
<nav class="navbar navbar-expand-xxl navbar-dark fixed-top modern-navbar" id="mainNavbar">
    <div class="container-fluid px-3 px-md-4">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="<?= BASE_URL ?>index.php">
            <img src="<?= BASE_URL ?>vistas/Imagenes/Logo.png" alt="Logo Iglesia" height="50">
        </a>

        <!-- Bot&oacute;n hamburguesa -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Men&uacute; -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>himnario-seleccionado">
                        <i class="bi bi-music-note-list me-1"></i>Himnario Seleccionado
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>himnarioinspirado">
                        <i class="bi bi-music-note-beamed me-1"></i>Himnario Inspirado
                    </a>
                </li>
                <li class="nav-item">
                    <select class="dept-selector" id="recursosSelector">
                        <option value="" selected disabled>📖 Recursos</option>
                        <option value="<?= BASE_URL ?>EscuelasSabaticas">📚 Escuelas Sab&aacute;ticas</option>
                        <option value="<?= BASE_URL ?>doctrina">📜 Doctrina</option>
                        <option value="<?= BASE_URL ?>documentacion">📄 Documentaci&oacute;n</option>
                    </select>
                </li>

                <!-- DEPARTAMENTOS -->
                <li class="nav-item">
                    <select class="dept-selector" id="deptSelector">
                        <option value="" selected disabled>📚 Departamentos</option>
                        <option value="<?= BASE_URL ?>juvenil">👥 Juvenil</option>
                        <option value="<?= BASE_URL ?>femenil">💖 Femenil</option>
                        <option value="<?= BASE_URL ?>infantil">🎈 Infantil</option>
                        <option value="<?= BASE_URL ?>radio">📻 Radio</option>
                    </select>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>localidades">
                        <i class="bi bi-geo-alt me-1"></i>Localidades
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>eventos">
                        <i class="bi bi-calendar-event me-1"></i>Eventos
                    </a>
                </li>


                <li class="nav-item">
                    <a class="nav-link nav-link-login" href="<?= BASE_URL ?>login">
                        <i class="bi bi-person-circle me-1"></i>Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
    // Add scroll effect to navbar
    // Throttled scroll effect
    let lastKnownScrollPosition = 0;
    let ticking = false;

    window.addEventListener('scroll', function() {
        lastKnownScrollPosition = window.scrollY;

        if (!ticking) {
            window.requestAnimationFrame(function() {
                const navbar = document.getElementById('mainNavbar');
                if (lastKnownScrollPosition > 50) {
                    navbar.classList.add('navbar-scrolled');
                } else {
                    navbar.classList.remove('navbar-scrolled');
                }
                ticking = false;
            });

            ticking = true;
        }
    });

    // Department selector navigation
    document.addEventListener('DOMContentLoaded', function () {
        const deptSelector = document.getElementById('deptSelector');
        const recursosSelector = document.getElementById('recursosSelector');

        if (deptSelector) {
            deptSelector.addEventListener('change', function () {
                const selectedValue = this.value;

                if (selectedValue) {
                    // Navigate to the selected department page
                    window.location.href = selectedValue;
                }
            });
        }

        if (recursosSelector) {
            recursosSelector.addEventListener('change', function () {
                const selectedValue = this.value;

                if (selectedValue) {
                    // Navigate to the selected resource page
                    window.location.href = selectedValue;
                }
            });
        }
    });
</script>

<!-- Espaciador para que el contenido no quede debajo del header -->
<div style="height: 20px;"></div>