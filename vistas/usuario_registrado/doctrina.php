<?php
include_once(__DIR__ . "/header.php");
include_once(__DIR__ . "/../../controladores/controlador_doctrina.php");

$controlador = new controlador_doctrina();
$lecciones = $controlador->obtenerTodasLasLecciones();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctrina - Iglesia de Dios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #741d2d;
            --primary-light: #a02838;
            --gold: #fbbf24;
            --gold-dark: #d97706;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%);
            color: #1f2937;
            overflow-x: hidden;
            padding-top: 80px;
            min-height: 100vh;
        }

        /* HERO */
        .hero-doctrina {
            min-height: 65vh;
            background: linear-gradient(135deg, var(--primary), var(--primary-light), #dc2626);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .hero-doctrina::before {
            content: '📖';
            position: absolute;
            font-size: 350px;
            color: rgba(255, 255, 255, 0.03);
            top: -100px;
            right: -50px;
            animation: float 6s ease-in-out infinite;
            transform-origin: center;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-30px) rotate(10deg);
            }
        }

        .hero-content {
            text-align: center;
            max-width: 900px;
            padding: 60px 20px;
            position: relative;
            z-index: 2;
        }

        .hero-icon {
            font-size: 5rem;
            color: var(--gold);
            margin-bottom: 25px;
            filter: drop-shadow(0 4px 12px rgba(251, 191, 36, 0.5));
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

        .hero-title {
            font-size: clamp(2rem, 6vw, 4rem);
            font-weight: 900;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #fff, var(--gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: clamp(1rem, 3vw, 1.2rem);
            color: rgba(255, 255, 255, 0.85);
            font-style: italic;
            max-width: 700px;
            margin: 0 auto;
        }

        /* INTRO CARD */
        .intro-section {
            max-width: 1100px;
            margin: -50px auto 80px;
            padding: 0 20px;
            position: relative;
            z-index: 10;
        }

        .intro-card {
            background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
            border: 3px solid transparent;
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .intro-text {
            font-size: clamp(0.95rem, 2vw, 1.05rem);
            line-height: 1.8;
            color: #1f2937;
            text-align: center;
        }

        /* LECCIONES CONTAINER */
        .lecciones-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px 80px;
        }

        .section-title-main {
            text-align: center;
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 900;
            margin-bottom: 60px;
            color: var(--primary);
        }

        /* LECCIONES GRID */
        .lecciones-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 320px), 1fr));
            gap: 25px;
        }

        .leccion-card {
            background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
            border: 3px solid transparent;
            border-radius: 25px;
            padding: 30px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }

        .leccion-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #fbbf24, #f59e0b, #ef4444, #dc2626, #741d2d);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .leccion-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(116, 29, 45, 0.2);
            border-color: var(--primary);
        }

        .leccion-card:hover::before {
            opacity: 1;
        }

        .leccion-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .leccion-numero {
            min-width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            font-weight: 900;
            color: var(--gold);
            box-shadow: 0 8px 20px rgba(116, 29, 45, 0.4);
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .leccion-card:hover .leccion-numero {
            transform: scale(1.15) rotate(5deg);
        }

        .leccion-icon {
            font-size: 2rem;
        }

        .leccion-titulo {
            font-size: clamp(1.1rem, 3vw, 1.3rem);
            font-weight: 700;
            margin-bottom: 15px;
            line-height: 1.4;
            color: #1f2937;
        }

        .leccion-descripcion {
            color: #6b7280;
            font-size: clamp(0.85rem, 2vw, 0.95rem);
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .leccion-estado {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .estado-disponible {
            background: rgba(16, 185, 129, 0.15);
            color: #10b981;
            border: 2px solid #10b981;
        }

        .estado-bloqueado {
            background: rgba(239, 68, 68, 0.15);
            color: #ef4444;
            border: 2px solid #ef4444;
        }

        .estado-proximamente {
            background: rgba(251, 191, 36, 0.2);
            color: var(--gold);
            border: 2px solid rgba(251, 191, 36, 0.3);
        }

        .leccion-play-icon {
            position: absolute;
            bottom: 25px;
            right: 25px;
            font-size: 2.5rem;
            color: var(--gold);
            opacity: 0.3;
            transition: all 0.3s ease;
        }

        .leccion-card:hover .leccion-play-icon {
            opacity: 1;
            transform: scale(1.2);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .intro-card {
                padding: 30px 25px;
            }

            .leccion-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .leccion-numero {
                min-width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }

            .leccion-play-icon {
                font-size: 2rem;
                bottom: 20px;
                right: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- HERO -->
    <section class="hero-doctrina">
        <div class="hero-content">
            <i class="bi bi-book-half hero-icon"></i>
            <h1 class="hero-title">Doctrina de la Iglesia</h1>
            <p class="hero-subtitle">
                Estudio sobre la verdadera doctrina de Cristo y los fundamentos de nuestra fe
            </p>
        </div>
    </section>

    <!-- INTRO -->
    <section class="intro-section">
        <div class="intro-card">
            <p class="intro-text">
                Bienvenido al estudio de la doctrina de la Iglesia de Dios. Aqu&iacute; encontrar&aacute;s las ense&ntilde;anzas
                fundamentales
                basadas en las Sagradas Escrituras, tal como fueron practicadas por los ap&oacute;stoles de Jesucristo en
                Jerusalem.
            </p>
        </div>
    </section>

    <!-- LECCIONES POR CATEGOR&Iacute;A -->
    <?php
    $categorias = $controlador->obtenerCategorias();
    foreach ($categorias as $categoria):
        ?>
        <section class="lecciones-container">
            <h2 class="section-title-main"><?= htmlspecialchars($categoria['nombre']) ?></h2>

            <div class="lecciones-grid">
                <?php foreach ($categoria['lecciones'] as $leccion):
                    // Determinar estado de disponibilidad
                    $disponible = $leccion['disponible'] ?? false;
                    $estadoClase = $disponible ? 'estado-disponible' : 'estado-proximamente';
                    $estadoTexto = $disponible ? 'Disponible' : 'Pr&oacute;ximamente';
                    $estadoIcono = $disponible ? 'check-circle-fill' : 'clock';

                    // URL de la lecci&oacute;n
                    $urlLeccion = $disponible
                        ? "leccion.php?categoria=" . urlencode($categoria['id']) . "&numero=" . $leccion['numero']
                        : "#";

                    // Atributos del enlace
                    $linkAttrs = $disponible ? '' : 'onclick="return false;"';
                    ?>
                    <a href="<?= $urlLeccion ?>" class="leccion-card" <?= $linkAttrs ?>>
                        <div class="leccion-header">
                            <div class="leccion-numero">
                                <i class="bi bi-<?= htmlspecialchars($categoria['icono']) ?> leccion-icon"></i>
                            </div>
                            <div style="flex: 1;">
                                <div class="leccion-titulo">
                                    <?= $leccion['numero'] ?> - <?= htmlspecialchars($leccion['titulo']) ?>
                                </div>
                            </div>
                        </div>
                        <p class="leccion-descripcion">
                            <?= htmlspecialchars($leccion['descripcion']) ?>
                        </p>
                        <span class="leccion-estado <?= $estadoClase ?>">
                            <i class="bi bi-<?= $estadoIcono ?>"></i>
                            <?= $estadoTexto ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>