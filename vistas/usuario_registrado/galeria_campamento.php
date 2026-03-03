<?php
// Iniciar sesi&oacute;n
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticaci&oacute;n
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 3) {
    header("Location: " . BASE_URL . "index.php");
    exit();
}

require_once(__DIR__ . '/../../controladores/controlador_galeria.php');

$idCampamento = $_GET['campamento'] ?? null;

if (!$idCampamento) {
    header('Location: mis_inscripciones.php');
    exit();
}

$controladorGaleria = new controlador_galeria();
$galeria = $controladorGaleria->modelo->obtenerPorCampamento($idCampamento);

include 'header.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galer&iacute;a - Iglesia de Dios</title>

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
        .hero-gallery {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            padding: 80px 0 100px;
            margin: -24px -24px 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(116, 29, 45, 0.2);
        }

        .hero-gallery::before {
            content: '📸';
            position: absolute;
            font-size: 300px;
            opacity: 0.05;
            top: -80px;
            right: 10%;
            animation: float 6s ease-in-out infinite;
        }

        .hero-gallery::after {
            content: '🎨';
            position: absolute;
            font-size: 200px;
            opacity: 0.05;
            bottom: -50px;
            left: 5%;
            animation: float 4s ease-in-out infinite reverse;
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
            max-width: 1400px;
            margin: -50px auto 60px;
            position: relative;
            z-index: 10;
            padding: 0 20px;
        }

        /* Gallery Grid */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        /* Gallery Item */
        .gallery-item {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            border: 4px solid var(--accent-gold);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .gallery-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #fbbf24, #f59e0b, #ef4444, #dc2626, #741d2d);
            z-index: 1;
        }

        .gallery-item:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 50px rgba(116, 29, 45, 0.25);
            border-color: var(--primary-color);
        }

        .gallery-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
            transition: all 0.3s ease;
        }

        .gallery-item:hover .gallery-img {
            transform: scale(1.1);
        }

        .video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .gallery-item:hover .video-overlay {
            background: rgba(116, 29, 45, 0.8);
        }

        .play-icon {
            font-size: 4rem;
            color: var(--accent-gold);
            transition: all 0.3s ease;
        }

        .gallery-item:hover .play-icon {
            transform: scale(1.2);
            color: white;
        }

        /* Empty State */
        .empty-state {
            background: white;
            border-radius: 30px;
            padding: 80px 40px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
            border: 4px solid var(--accent-gold);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .empty-state::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #fbbf24, #f59e0b, #ef4444, #dc2626, #741d2d);
        }

        .empty-icon {
            font-size: 6rem;
            color: var(--accent-gold);
            margin-bottom: 25px;
        }

        .empty-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 15px;
        }

        .empty-text {
            font-size: 1.1rem;
            color: #6b7280;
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

            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }

            .gallery-img {
                height: 200px;
            }

            .empty-state {
                padding: 60px 30px;
            }
        }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <div class="hero-gallery">
        <div class="container hero-content text-center">
            <i class="bi bi-images hero-icon"></i>
            <h1 class="hero-title">Galer&iacute;a del Campamento</h1>
            <p class="hero-subtitle">Recuerdos y momentos especiales capturados</p>
        </div>
    </div>

    <!-- Content -->
    <div class="content-container">
        <?php if (!empty($galeria)): ?>
            <div class="gallery-grid">
                <?php foreach ($galeria as $item): ?>
                    <div class="gallery-item">
                        <?php if ($item['tipo'] == 'imagen'): ?>
                            <img src="<?= htmlspecialchars($item['url']) ?>" class="gallery-img" alt="Imagen de galer&iacute;a"
                                onclick="window.open('<?= htmlspecialchars($item['url']) ?>', '_blank')">
                        <?php else: ?>
                            <div style="position: relative; height: 250px;">
                                <img src="<?= htmlspecialchars($item['thumbnail'] ?? BASE_URL . 'assets/img/video-placeholder.jpg') ?>"
                                    class="gallery-img" alt="Video thumbnail">
                                <div class="video-overlay">
                                    <i class="bi bi-play-circle-fill play-icon"></i>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-camera empty-icon"></i>
                <h2 class="empty-title">No hay fotos disponibles a&uacute;n</h2>
                <p class="empty-text">
                    Las fotos y videos del campamento se publicar&aacute;n pronto.
                </p>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>
</body>

</html>