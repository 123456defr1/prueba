<?php
// Support direct access
if (!defined('BASE_URL')) {
    include_once(__DIR__ . "/../../config/config.php");
    include_once(__DIR__ . "/header.php");
    $direct_access = true;
}

include_once(__DIR__ . "/../../controladores/controlador_doctrina.php");

// Obtener par&aacute;metros
$categoriaId = $_GET['categoria'] ?? '';
$numero = $_GET['numero'] ?? 0;

// Obtener contenido de la lecci&oacute;n
$controlador = new controlador_doctrina();
$leccion = $controlador->obtenerContenidoLeccion($categoriaId, $numero);

// Redirect si no existe
if (!$leccion) {
    echo "<script>window.location.href = '" . BASE_URL . "index.php?vista=Doctrina';</script>";
    exit();
}

// Obtener info de categor&iacute;a  
$categorias = $controlador->obtenerCategorias();
$categoriaNombre = '';
foreach ($categorias as $cat) {
    if ($cat['id'] === $categoriaId) {
        $categoriaNombre = $cat['nombre'];
        break;
    }
}
?>

    <!-- Leccion Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
            --text-dark: #1f2937;
            --bg-light: #fef3c7;
        }

        body {
            background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%) !important;
            padding-bottom: 60px;
        }


        /* Header fijo */
        .lesson-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            padding: 20px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(116, 29, 45, 0.3);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .lesson-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 20px;
            border-radius: 50px;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid white;
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            background: white;
            color: var(--primary-color);
            transform: translateX(-5px);
        }

        /* Contenedor principal */
        .lesson-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Card principal */
        .lesson-card {
            background: white;
            border-radius: 25px;
            padding: 60px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            border: 3px solid var(--accent-gold);
        }

        .lesson-card::before {
            content: '📖';
            position: absolute;
            font-size: 200px;
            opacity: 0.03;
            top: -50px;
            right: -30px;
            transform: rotate(15deg);
        }

        .lesson-number {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            padding: 15px 30px;
            border-radius: 20px;
            display: inline-block;
            font-weight: 800;
            font-size: 1.2rem;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(116, 29, 45, 0.3);
        }

        .lesson-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 40px;
            line-height: 1.3;
            position: relative;
            z-index: 1;
        }

        .intro-text {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #4b5563;
            background: linear-gradient(to right, #fef3c7, transparent);
            padding: 20px;
            border-left: 4px solid var(--accent-gold);
            border-radius: 10px;
            margin-bottom: 40px;
            font-style: italic;
        }

        /* Secciones */
        .section {
            margin-bottom: 50px;
            padding: 30px;
            background: linear-gradient(to bottom, #fffbeb, #ffffff);
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .section::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            background: linear-gradient(to bottom, var(--primary-color), var(--accent-gold));
        }

        .section:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .section-number {
            background: var(--accent-gold);
            color: var(--text-dark);
            padding: 8px 20px;
            border-radius: 50px;
            display: inline-block;
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        .section-content {
            font-size: 1.1rem;
            line-height: 1.9;
            color: #374151;
        }

        /* Sub-secciones */
        .subsection {
            margin: 25px 0;
            padding: 20px 25px;
            background: white;
            border-radius: 15px;
            border-left: 4px solid var(--primary-light);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .subsection-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary-light);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .subsection-title.with-bullet::before {
            content: '•';
            color: var(--accent-gold);
            font-size: 2rem;
            font-weight: bold;
        }

        .verse {
            background: #f9fafb;
            padding: 15px 20px;
            border-radius: 10px;
            margin: 10px 0;
            font-style: italic;
            color: #6b7280;
            border-left: 3px solid var(--accent-gold);
        }

        .verse-ref {
            font-weight: 600;
            color: var(--primary-color);
            display: block;
            margin-bottom: 5px;
        }

        .conclusion {
            margin-top: 20px;
            padding: 20px;
            background: #fef3c7;
            border-radius: 10px;
            font-style: italic;
        }

        /* Progress bar */
        .progress-indicator {
            position: fixed;
            top: 76px;
            left: 0;
            right: 0;
            height: 4px;
            background: rgba(255, 255, 255, 0.3);
            z-index: 999;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-gold));
            width: 0%;
            transition: width 0.1s;
        }

        /* Bot&oacute;n flotante */
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(116, 29, 45, 0.4);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .scroll-top:hover {
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 10px 30px rgba(116, 29, 45, 0.5);
        }

        .scroll-top.show {
            display: flex;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .lesson-card {
                padding: 30px 20px;
            }

            .lesson-title {
                font-size: 1.8rem;
            }

            .section-title {
                font-size: 1.4rem;
            }

            .header-content {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>

<body>
    <!-- Progress Bar -->
    <div class="progress-indicator">
        <div class="progress-fill" id="progressBar"></div>
    </div>

    <!-- Header -->
    <header class="lesson-header">
        <div class="header-content">
            <a href="doctrina.php" class="btn-back">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
            <span class="lesson-badge">📖
                <?= htmlspecialchars($categoriaNombre) ?>
            </span>
        </div>
    </header>

    <!-- Contenido -->
    <div class="lesson-container">
        <div class="lesson-card">
            <div class="lesson-number">Lecci&oacute;n
                <?= $leccion['numero'] ?>
            </div>
            <h1 class="lesson-title">
                <?= htmlspecialchars($leccion['titulo']) ?>
            </h1>

            <?php if (isset($leccion['introduccion'])): ?>
                <div class="intro-text">
                    <?= htmlspecialchars($leccion['introduccion']) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($leccion['secciones'])): ?>
                <?php foreach ($leccion['secciones'] as $seccion): ?>
                    <div class="section">
                        <?php if (isset($seccion['numero'])): ?>
                            <div class="section-number">
                                <?= $seccion['numero'] ?>
                            </div>
                        <?php endif; ?>

                        <h2 class="section-title">
                            <?= htmlspecialchars($seccion['titulo']) ?>
                        </h2>

                        <div class="section-content">
                            <?php if (isset($seccion['descripcion']) && !empty($seccion['descripcion'])): ?>
                                <p>
                                    <?= nl2br(htmlspecialchars($seccion['descripcion'])) ?>
                                </p>
                            <?php endif; ?>

                            <?php if (isset($seccion['contenido'])): ?>
                                <p>
                                    <?= htmlspecialchars($seccion['contenido']) ?>
                                </p>
                            <?php endif; ?>

                            <?php if (isset($seccion['puntos']) && !empty($seccion['puntos'])): ?>
                                <?php foreach ($seccion['puntos'] as $punto): ?>
                                    <div class="subsection">
                                        <h4 class="subsection-title <?= !isset($punto['letra']) ? 'with-bullet' : '' ?>">
                                            <?php if (isset($punto['letra'])): ?>
                                                <?= htmlspecialchars($punto['letra']) ?>)
                                            <?php endif; ?>
                                            <?php if (isset($punto['titulo'])): ?>
                                                <?= htmlspecialchars($punto['titulo']) ?>
                                            <?php endif; ?>
                                        </h4>

                                        <?php if (isset($punto['contenido'])): ?>
                                            <p>
                                                <?= nl2br(htmlspecialchars($punto['contenido'])) ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <?php if (isset($seccion['subsecciones'])): ?>
                                <?php foreach ($seccion['subsecciones'] as $subseccion): ?>
                                    <div class="subsection">
                                        <h4 class="subsection-title">
                                            <?= htmlspecialchars($subseccion['titulo']) ?>
                                        </h4>

                                        <?php if (isset($subseccion['contenido'])): ?>
                                            <p>
                                                <?= htmlspecialchars($subseccion['contenido']) ?>
                                            </p>
                                        <?php endif; ?>

                                        <?php if (isset($subseccion['versiculos'])): ?>
                                            <?php foreach ($subseccion['versiculos'] as $versiculo): ?>
                                                <div class="verse">
                                                    <span class="verse-ref">
                                                        <?= htmlspecialchars($versiculo['referencia']) ?>
                                                    </span>
                                                    <?php if (!empty($versiculo['texto'])): ?>
                                                        <?= htmlspecialchars($versiculo['texto']) ?>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <?php if (isset($seccion['versiculos'])): ?>
                                <?php foreach ($seccion['versiculos'] as $versiculo): ?>
                                    <div class="verse">
                                        <span class="verse-ref">
                                            <?= htmlspecialchars($versiculo['referencia']) ?>
                                        </span>
                                        <?php if (!empty($versiculo['texto'])): ?>
                                            <?= htmlspecialchars($versiculo['texto']) ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <?php if (isset($seccion['conclusion'])): ?>
                                <div class="conclusion">
                                    <?= htmlspecialchars($seccion['conclusion']) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Scroll to top -->
    <div class="scroll-top" id="scrollTop" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
        <i class="bi bi-arrow-up"></i>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Progress bar al hacer scroll
        window.addEventListener('scroll', () => {
            const winScroll = document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            document.getElementById('progressBar').style.width = scrolled + '%';

            // Mostrar bot&oacute;n scroll-to-top
            const scrollTopBtn = document.getElementById('scrollTop');
            if (window.scrollY > 300) {
                scrollTopBtn.classList.add('show');
            } else {
                scrollTopBtn.classList.remove('show');
            }
        });
    </script>
    </script>
<?php
if (isset($direct_access) && $direct_access) {
    include_once(__DIR__ . "/footer.php");
}
?>