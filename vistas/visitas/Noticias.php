<?php
if (!defined('BASE_URL')) {
    include_once(__DIR__ . "/../../config/config.php");
    include_once(__DIR__ . "/header.php");
    $direct_access = true;
}

include_once(__DIR__ . "/../../controladores/controlador_evento.php");
$controlador = new controlador_evento();
$eventos = $controlador->listarEventos();
?>
    <!-- Noticias Styles -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap" rel="stylesheet">

    <style>
        /* Noticias specific styles */
        :root {
            --primary: #741d2d;
            --primary-light: #a02838;
            --gold: #fbbf24;
        }

        body {
            background: #0f0f1e !important;
            color: #fff;
        }

        /* HERO */
        .hero-noticias {
            min-height: 60vh;
            background: linear-gradient(135deg, var(--primary), var(--primary-light), #dc2626);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            margin-top: -20px;
        }

        .hero-noticias::before {
            content: '📰';
            position: absolute;
            font-size: 350px;
            color: rgba(255, 255, 255, 0.03);
            top: -100px;
            right: -50px;
            animation: pulse 6s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 0.3;
            }

            50% {
                transform: scale(1.1);
                opacity: 0.5;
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
        }

        .hero-title {
            font-size: clamp(2.5rem, 6vw, 4rem);
            font-weight: 900;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #fff, var(--gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.85);
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid white;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            margin-top: 20px;
        }

        .btn-back:hover {
            background: white;
            color: var(--primary);
            transform: translateY(-3px);
        }

        /* CONTAINER */
        .noticias-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 80px 20px;
        }

        /* GRID */
        .noticias-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }

        .noticia-card {
            background: rgba(255, 255, 255, 0.03);
            border: 2px solid rgba(255, 255, 255, 0.05);
            border-radius: 25px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .noticia-card::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(135deg, var(--gold), var(--primary));
            border-radius: 25px;
            opacity: 0;
            transition: opacity 0.4s;
            z-index: -1;
        }

        .noticia-card:hover::before {
            opacity: 1;
        }

        .noticia-card:hover {
            transform: translateY(-10px);
            border-color: transparent;
        }

        .noticia-imagen {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .noticia-card:hover .noticia-imagen {
            transform: scale(1.1);
        }

        .noticia-body {
            padding: 25px;
        }

        .noticia-titulo {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .noticia-fecha {
            display: flex;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
        }

        /* MODAL */
        .modal-content {
            background: #1a1a2e;
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-bottom: none;
            border- radius: 25px 25px 0 0;
            padding: 25px;
        }

        .modal-title {
            color: white;
            font-weight: 700;
            font-size: 1.8rem;
        }

        .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-body {
            padding: 30px;
        }

        .modal-image {
            width: 100%;
            height: auto;
            max-height: 400px;
            object-fit: cover;
            border-radius: 20px;
            margin-bottom: 25px;
        }

        .modal-info {
            margin-bottom: 20px;
        }

        .modal-info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            color: rgba(255, 255, 255, 0.7);
        }

        .modal-info-item i {
            color: var(--gold);
            font-size: 1.2rem;
        }

        .modal-descripcion {
            color: rgba(255, 255, 255, 0.85);
            font-size: 1.05rem;
            line-height: 1.8;
        }

        .modal-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 20px 30px;
        }

        .btn-modal-close {
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .btn-modal-close:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 80px 40px;
            background: rgba(255, 255, 255, 0.03);
            border: 2px solid rgba(255, 255, 255, 0.05);
            border-radius: 30px;
            backdrop-filter: blur(20px);
        }

        .empty-icon {
            font-size: 5rem;
            color: var(--gold);
            margin-bottom: 25px;
            opacity: 0.5;
        }

        .empty-text {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .noticias-grid {
                grid-template-columns: 1fr;
            }

            .noticia-imagen {
                height: 200px;
            }
        }
    </style>
</head>

<body>

    <!-- HERO -->
    <section class="hero-noticias">
        <div class="hero-content">
            <i class="bi bi-newspaper hero-icon"></i>
            <h1 class="hero-title">Noticias y Eventos</h1>
            <p class="hero-subtitle">Mantente informado de todas nuestras actividades</p>
            <a href="<?= BASE_URL ?>index.php" class="btn-back">
                <i class="bi bi-arrow-left"></i>
                Volver al Inicio
            </a>
        </div>
    </section>

    <!-- NOTICIAS -->
    <section class="noticias-container">
        <?php if (empty($eventos)): ?>
            <div class="empty-state">
                <i class="bi bi-inbox empty-icon"></i>
                <h3>No hay noticias disponibles</h3>
                <p class="empty-text">Vuelve pronto para ver las &uacute;ltimas novedades</p>
            </div>
        <?php else: ?>
            <div class="noticias-grid">
                <?php foreach ($eventos as $evento): ?>
                    <div class="noticia-card" data-bs-toggle="modal" data-bs-target="#modal<?= $evento['idevento'] ?>">
                        <div style="overflow: hidden;">
                            <img src="<?= BASE_URL ?>vistas/admin/<?= htmlspecialchars($evento['foto']) ?>"
                                alt="<?= htmlspecialchars($evento['titulo']) ?>" class="noticia-imagen">
                        </div>
                        <div class="noticia-body">
                            <h3 class="noticia-titulo"><?= htmlspecialchars($evento['titulo']) ?></h3>
                            <div class="noticia-fecha">
                                <i class="bi bi-calendar-event"></i>
                                <?= date('d/m/Y', strtotime($evento['fecha'])) ?>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL -->
                    <div class="modal fade" id="modal<?= $evento['idevento'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="bi bi-newspaper me-2"></i>
                                        <?= htmlspecialchars($evento['titulo']) ?>
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <img src="<?= BASE_URL ?>vistas/admin/<?= htmlspecialchars($evento['foto']) ?>"
                                        alt="<?= htmlspecialchars($evento['titulo']) ?>" class="modal-image">

                                    <div class="modal-info">
                                        <div class="modal-info-item">
                                            <i class="bi bi-calendar-event"></i>
                                            <strong>Fecha:</strong> <?= date('d/m/Y', strtotime($evento['fecha'])) ?>
                                        </div>
                                        <?php if (!empty($evento['hora'])): ?>
                                            <div class="modal-info-item">
                                                <i class="bi bi-clock"></i>
                                                <strong>Hora:</strong> <?= htmlspecialchars($evento['hora']) ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($evento['lugar'])): ?>
                                            <div class="modal-info-item">
                                                <i class="bi bi-geo-alt"></i>
                                                <strong>Lugar:</strong> <?= htmlspecialchars($evento['lugar']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <p class="modal-descripcion">
                                        <?= nl2br(htmlspecialchars($evento['descripcion'] ?? 'Sin descripci&oacute;n disponible')) ?>
                                    </p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-modal-close" data-bs-dismiss="modal">
                                        <i class="bi bi-x-circle me-2"></i>Cerrar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

<?php
if (isset($direct_access) && $direct_access) {
    include_once(__DIR__ . "/footer.php");
}
?>