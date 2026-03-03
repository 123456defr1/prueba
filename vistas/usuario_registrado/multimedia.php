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

include 'header.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multimedia - Iglesia de Dios</title>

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
        .hero-multimedia {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            padding: 80px 0 100px;
            margin: -24px -24px 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(116, 29, 45, 0.2);
        }

        .hero-multimedia::before {
            content: '🎬';
            position: absolute;
            font-size: 300px;
            opacity: 0.05;
            top: -80px;
            right: 10%;
            animation: float 6s ease-in-out infinite;
        }

        .hero-multimedia::after {
            content: '🎥';
            position: absolute;
            font-size: 200px;
            opacity: 0.05;
            bottom: -50px;
            left: 5%;
            animation: float 4s ease-in-out infinite reverse;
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
            max-width: 700px;
            margin: 0 auto;
        }

        .hero-icon {
            font-size: 6rem;
            color: var(--accent-gold);
            margin-bottom: 25px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(5deg);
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

        /* Coming Soon Card */
        .coming-soon-card {
            background: white;
            border-radius: 30px;
            padding: 80px 40px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
            border: 4px solid var(--accent-gold);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .coming-soon-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #fbbf24, #f59e0b, #ef4444, #dc2626, #741d2d);
        }

        .coming-soon-icon {
            font-size: 6rem;
            color: var(--accent-gold);
            margin-bottom: 30px;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }
        }

        .coming-soon-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 20px;
        }

        .coming-soon-text {
            font-size: 1.2rem;
            color: #6b7280;
            line-height: 1.7;
            max-width: 600px;
            margin: 0 auto;
        }

        .features-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .feature-item {
            background: linear-gradient(135deg, #fef3c7 0%, #fef9c3 100%);
            padding: 25px;
            border-radius: 20px;
            border: 2px solid var(--accent-gold);
            transition: all 0.3s ease;
        }

        .feature-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(251, 191, 36, 0.3);
        }

        .feature-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .feature-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .feature-description {
            font-size: 0.9rem;
            color: #6b7280;
            margin: 0;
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

            .coming-soon-title {
                font-size: 1.8rem;
            }

            .coming-soon-card {
                padding: 60px 30px;
            }
        }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <div class="hero-multimedia">
        <div class="container hero-content text-center">
            <i class="bi bi-film hero-icon"></i>
            <h1 class="hero-title">Multimedia</h1>
            <p class="hero-subtitle">Videos, audios y contenido espiritual para edificar tu fe</p>
        </div>
    </div>

    <!-- Content -->
    <div class="content-container">
        <div class="coming-soon-card">
            <i class="bi bi-camera-reels coming-soon-icon"></i>
            <h2 class="coming-soon-title">Pr&oacute;ximamente</h2>
            <p class="coming-soon-text">
                Estamos preparando una biblioteca completa de contenido multimedia para enriquecer tu experiencia
                espiritual. Muy pronto tendr&aacute;s acceso a recursos de calidad.
            </p>

            <div class="features-list">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="bi bi-play-circle-fill"></i>
                    </div>
                    <h3 class="feature-title">Videos</h3>
                    <p class="feature-description">Pr&eacute;dicas, testimonios y ense&ntilde;anzas</p>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="bi bi-headphones"></i>
                    </div>
                    <h3 class="feature-title">Audios</h3>
                    <p class="feature-description">M&uacute;sica, estudios y mensajes</p>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="bi bi-collection-play"></i>
                    </div>
                    <h3 class="feature-title">Galer&iacute;as</h3>
                    <p class="feature-description">Eventos y actividades</p>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>

</html>