<?php
// Iniciar sesi&oacute;n
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticaci&oacute;n
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 3) {
    header("Location: ../../index.php");
    exit();
}

$usuario = $_SESSION['usuario'];

include 'header.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuraci&oacute;n - Iglesia de Dios</title>

    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
            --bg-light: #f8fafc;
            --text-dark: #1f2937;
        }

        body {
            background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%);
            min-height: 100vh;
        }

        /* Hero Section */
        .hero-config {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            padding: 80px 0 100px;
            margin: -24px -24px 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(116, 29, 45, 0.2);
        }

        .hero-config::before {
            content: '⚙️';
            position: absolute;
            font-size: 300px;
            opacity: 0.05;
            top: -80px;
            right: 10%;
            animation: rotate 20s linear infinite;
        }

        .hero-config::after {
            content: '🔧';
            position: absolute;
            font-size: 200px;
            opacity: 0.05;
            bottom: -50px;
            left: 5%;
            animation: float 4s ease-in-out infinite;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: white;
            margin-bottom: 20px;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.2);
            letter-spacing: 1px;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: #fef3c7;
            font-style: italic;
        }

        .hero-icon {
            font-size: 6rem;
            color: var(--accent-gold);
            margin-bottom: 25px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        /* Content Container */
        .content-container {
            max-width: 1200px;
            margin: -50px auto 60px;
            position: relative;
            z-index: 10;
            padding: 0 20px;
        }

        /* Settings Cards */
        .settings-card {
            background: white;
            border-radius: 25px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 4px solid var(--accent-gold);
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .settings-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #fbbf24, #f59e0b, #ef4444, #dc2626, #741d2d);
        }

        .settings-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(116, 29, 45, 0.15);
        }

        .card-header-custom {
            background: none;
            border: none;
            padding: 0 0 20px 0;
            margin-bottom: 20px;
            border-bottom: 2px solid #f3f4f6;
        }

        .card-header-custom h5 {
            color: var(--primary-color);
            font-weight: 800;
            font-size: 1.5rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-header-custom i {
            color: var(--accent-gold);
            font-size: 1.8rem;
        }

        /* Form Switches */
        .form-check-input {
            width: 3rem;
            height: 1.5rem;
            cursor: pointer;
            border: 2px solid var(--accent-gold);
        }

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 0.25rem rgba(116, 29, 45, 0.25);
        }

        .form-check-label {
            color: var(--text-dark);
            font-weight: 500;
            cursor: pointer;
        }

        .form-check {
            padding: 15px;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .form-check:hover {
            background: #fef3c7;
        }

        /* Buttons */
        .btn-custom {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 15px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(116, 29, 45, 0.3);
            color: white;
        }

        .btn-custom i {
            font-size: 1.2rem;
        }

        .btn-outline-custom {
            background: white;
            color: var(--primary-color);
            border: 3px solid var(--accent-gold);
            padding: 15px 30px;
            border-radius: 15px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-outline-custom:hover {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            border-color: var(--primary-color);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(116, 29, 45, 0.3);
        }

        /* Responsive Grid */
        .settings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.2rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .hero-icon {
                font-size: 4rem;
            }

            .settings-card {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <div class="hero-config">
        <div class="container hero-content text-center">
            <i class="bi bi-gear-fill hero-icon"></i>
            <h1 class="hero-title">Configuraci&oacute;n</h1>
            <p class="hero-subtitle">Personaliza tu experiencia y preferencias</p>
        </div>
    </div>

    <!-- Content -->
    <div class="content-container">
        <div class="settings-grid">
            <!-- Notifications Card -->
            <div class="settings-card">
                <div class="card-header-custom">
                    <h5>
                        <i class="bi bi-bell-fill"></i>
                        Notificaciones
                    </h5>
                </div>
                <div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="notif1" checked>
                        <label class="form-check-label" for="notif1">
                            Recibir notificaciones de nuevos campamentos
                        </label>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="notif2" checked>
                        <label class="form-check-label" for="notif2">
                            Recordatorios de actividades
                        </label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="notif3">
                        <label class="form-check-label" for="notif3">
                            Notificaciones por email
                        </label>
                    </div>
                </div>
            </div>

            <!-- Account Card -->
            <div class="settings-card">
                <div class="card-header-custom">
                    <h5>
                        <i class="bi bi-person-circle"></i>
                        Cuenta
                    </h5>
                </div>
                <div class="d-grid gap-3">
                    <a href="perfil.php" class="btn-outline-custom">
                        <i class="bi bi-person"></i>
                        Editar Perfil
                    </a>
                    <a href="cambiar_contrase&ntilde;a.php" class="btn-custom">
                        <i class="bi bi-key"></i>
                        Cambiar Contrase&ntilde;a
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>

</html>