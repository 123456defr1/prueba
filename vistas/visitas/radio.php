<?php
include_once(__DIR__ . "/../../controladores/controlador_predicas.php");
$controlador = new controlador_predicas();
$predicas = $controlador->listarPredicas();

function getYoutubeVideoId($input)
{
    if (empty($input))
        return null;
    if (stripos($input, '<iframe') !== false) {
        if (preg_match('/src=["\']([ ^"\']+)["\']/', $input, $m)) {
            $input = $m[1];
        }
    }
    $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i';
    if (preg_match($pattern, $input, $matches)) {
        return $matches[1];
    }
    return null;
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Scoped styles for radio page */
    :root {
        --radio-primary: #800020;
        /* Royal Burgundy */
        --radio-primary-dark: #4a0012;
        --radio-accent: #FFD700;
        /* Pure Gold */
        --radio-accent-glow: rgba(255, 215, 0, 0.6);
        --radio-glass-bg: rgba(20, 20, 30, 0.6);
        --radio-glass-border: rgba(255, 255, 255, 0.1);
        --radio-text-light: #f3f4f6;
        --radio-text-gold: #fbbf24;
    }

    /* Page specific overrides */
    .radio-page-content {
        font-family: 'Poppins', sans-serif;
        background: #0f0c29;
        background: linear-gradient(-45deg, #0f0c29, #302b63, #24243e, #800020);
        background-size: 400% 400%;
        animation: gradientBG 15s ease infinite;
        color: var(--radio-text-light);
        min-height: 100vh;
        /* Adjust for fixed header */
        margin-top: -20px;
        padding-top: 80px;
    }

    @keyframes gradientBG {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    /* HERO & VISUALIZER */
    .hero-radio {
        min-height: 85vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        padding: 20px;
    }

    .hero-content-radio {
        text-align: center;
        max-width: 1000px;
        z-index: 2;
        padding: 40px;
        background: rgba(0, 0, 0, 0.2);
        backdrop-filter: blur(5px);
        border-radius: 40px;
        border: 1px solid var(--radio-glass-border);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
    }

    .radio-icon-huge {
        font-size: 8rem;
        background: linear-gradient(to bottom, #FFD700, #B8860B);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        filter: drop-shadow(0 0 40px rgba(255, 215, 0, 0.4));
        animation: float 6s ease-in-out infinite;
        margin-bottom: 2rem;
        display: inline-block;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-20px);
        }
    }

    .hero-title-radio {
        font-size: clamp(3.5rem, 8vw, 6rem);
        font-weight: 900;
        margin: 0;
        line-height: 1.1;
        text-transform: uppercase;
        letter-spacing: -2px;
        background: linear-gradient(to right, #ffffff, #e0e0e0);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }

    .hero-subtitle-radio {
        font-size: clamp(1.2rem, 3vw, 1.8rem);
        color: var(--radio-text-gold);
        font-weight: 300;
        margin-top: 15px;
        margin-bottom: 40px;
        text-transform: uppercase;
        letter-spacing: 4px;
    }

    /* PRO AUDIO VISUALIZER */
    .audio-visualizer {
        display: flex;
        align-items: flex-end;
        justify-content: center;
        gap: 6px;
        height: 100px;
        margin-top: 30px;
    }

    .bar {
        width: 8px;
        background: var(--radio-accent);
        border-radius: 5px;
        box-shadow: 0 0 15px var(--radio-accent-glow);
        animation: soundWave 1.2s ease-in-out infinite;
    }

    /* Generate multiple bar animations delays */
    .bar:nth-child(2n) {
        animation-duration: 1.1s;
    }

    .bar:nth-child(3n) {
        animation-duration: 1.3s;
    }

    .bar:nth-child(4n) {
        animation-duration: 0.9s;
    }

    .bar:nth-child(5n) {
        animation-duration: 1.4s;
    }

    @keyframes soundWave {

        0%,
        100% {
            height: 10%;
            opacity: 0.5;
        }

        50% {
            height: 100%;
            opacity: 1;
        }
    }

    /* ICONIC CARDS */
    .players-section {
        padding: 80px 20px;
        max-width: 1400px;
        margin: 0 auto;
    }

    .player-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 40px;
    }

    .player-card-modern {
        position: relative;
        background: var(--radio-glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--radio-glass-border);
        border-radius: 40px;
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    .player-card-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, transparent, var(--radio-accent), transparent);
        opacity: 0;
        transition: opacity 0.5s;
    }

    .player-card-modern:hover {
        transform: translateY(-15px) scale(1.02);
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4), 0 0 30px rgba(255, 215, 0, 0.1);
        border-color: rgba(255, 215, 0, 0.3);
    }

    .player-card-modern:hover::before {
        opacity: 1;
    }

    .player-header-modern {
        padding: 50px 30px 20px;
        text-align: center;
    }

    .player-icon-modern {
        font-size: 4rem;
        color: var(--radio-text-gold);
        margin-bottom: 20px;
        filter: drop-shadow(0 0 15px rgba(251, 191, 36, 0.3));
    }

    .player-title-modern {
        font-size: 2.2rem;
        font-weight: 800;
        color: #fff;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .live-badge-modern {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(220, 38, 38, 0.2);
        color: #ff4d4d;
        border: 1px solid rgba(220, 38, 38, 0.4);
        padding: 8px 16px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 2px;
        margin-top: 15px;
        box-shadow: 0 0 20px rgba(220, 38, 38, 0.2);
    }

    .live-dot {
        width: 8px;
        height: 8px;
        background: #ff4d4d;
        border-radius: 50%;
        box-shadow: 0 0 10px #ff4d4d;
        animation: pulse-red 1.5s infinite;
    }

    @keyframes pulse-red {
        0% {
            opacity: 1;
            transform: scale(1);
        }

        50% {
            opacity: 0.5;
            transform: scale(1.2);
        }

        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    .player-body-modern {
        padding: 30px 30px 50px;
    }

    /* IFRAME CONTAINER */
    .player-iframe-wrapper {
        position: relative;
        padding-bottom: 56.25%; /* 16:9 */
        height: 0;
        overflow: hidden;
        border-radius: 20px !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        background: #000;
    }

    .player-iframe-wrapper iframe, 
    .video-container {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    iframe[name="contenedorPlayer"] {
        border-radius: 20px !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        background: #000;
    }

    /* SOCIAL BUTTONS */
    .social-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-top: 35px;
    }

    .btn-social {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.05);
        color: #fff;
        border: 1px solid var(--radio-glass-border);
        font-size: 1.2rem;
        transition: all 0.3s;
        text-decoration: none;
    }

    .btn-social:hover {
        background: var(--radio-primary);
        color: var(--radio-accent);
        transform: translateY(-5px) rotate(15deg);
        border-color: var(--radio-primary);
        box-shadow: 0 0 20px rgba(128, 0, 32, 0.6);
    }

    /* PREDICAS */
    .predicas-section {
        padding: 50px 20px 100px;
        max-width: 1400px;
        margin: 0 auto;
    }

    .section-title-predicas {
        text-align: center;
        font-size: 3rem;
        font-weight: 900;
        color: #fff;
        margin-bottom: 20px;
    }

    .section-subtitle-predicas {
        text-align: center;
        color: rgba(255, 255, 255, 0.6);
        margin-bottom: 60px;
    }

    .predica-card {
        background: rgba(30, 30, 40, 0.6);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s ease;
        cursor: pointer;
    }

    .predica-card:hover {
        transform: translateY(-10px);
        border-color: var(--radio-text-gold);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
    }

    .predica-title {
        color: #fff;
    }

    .predica-desc {
        color: rgba(255, 255, 255, 0.7);
    }

    .predica-meta {
        color: rgba(255, 255, 255, 0.5);
    }

    .predica-meta i {
        color: var(--radio-text-gold);
    }

    .play-overlay-predica {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .predica-card:hover .play-overlay-predica {
        opacity: 1;
    }

    .play-overlay-predica i {
        font-size: 4rem;
        color: #fff;
        filter: drop-shadow(0 0 10px rgba(0, 0, 0, 0.5));
    }

    .predica-thumbnail {
        position: relative;
        overflow: hidden;
        aspect-ratio: 16/9;
    }

    .predica-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .predica-card:hover .predica-thumbnail img {
        transform: scale(1.1);
    }

    .predica-body {
        padding: 20px;
    }


    /* PREDICAS GRID */
    .predicas-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 30px;
    }

    /* RESPONSIVE OVERRIDES */
    @media (max-width: 992px) {
        .hero-radio {
            padding: 40px 20px;
            flex-direction: column;
            text-align: center;
        }

        .radio-icon-huge {
            font-size: 6rem;
        }

        .hero-title-radio {
            font-size: 4rem;
        }

        .predicas-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .hero-title-radio {
            font-size: 3rem;
        }

        .radio-icon-huge {
            font-size: 5rem;
            margin-bottom: 1rem;
        }

        .player-grid {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .audio-visualizer {
            height: 60px;
            margin-top: 20px;
        }

        .predicas-grid {
            grid-template-columns: 1fr;
        }

        .predicas-section {
            padding: 40px 15px;
        }

        .section-title-predicas {
            font-size: 2.5rem;
        }

        /* Compact Cards for mobile */
        .player-header-modern {
            padding: 30px 20px 10px;
        }

        .player-body-modern {
            padding: 20px;
        }

        .player-icon-modern {
            font-size: 3rem;
        }

        .player-title-modern {
            font-size: 1.8rem;
        }
    }

    @media (max-width: 480px) {
        .hero-content-radio {
            padding: 20px;
            border-radius: 20px;
        }

        .hero-title-radio {
            font-size: 2.2rem;
            letter-spacing: -1px;
        }

        .hero-subtitle-radio {
            font-size: 1rem;
            letter-spacing: 2px;
        }

        .social-buttons {
            flex-direction: column;
            gap: 10px;
        }

        .btn-social {
            width: 100%;
            border-radius: 10px;
            justify-content: center;
            gap: 10px;
        }

        .btn-social:hover {
            transform: translateY(-2px);
        }
    }
    @media (max-width: 768px) {
        .radio-page-content {
            animation: none !important;
            background: linear-gradient(180deg, #0f0c29 0%, #302b63 100%) !important;
            background-size: 100% 100% !important;
        }

        .hero-content-radio,
        .player-card-modern,
        .predica-card,
        .modern-navbar .navbar-collapse {
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            background: rgba(20, 20, 30, 0.95) !important;
            border: 1px solid rgba(255,255,255,0.05) !important;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3) !important;
        }

        .radio-icon-huge {
            animation: none !important;
            filter: drop-shadow(0 0 10px rgba(255, 215, 0, 0.3)) !important;
        }

        .bar {
            box-shadow: none !important; /* Visualizer shadows are expensive */
        }
        
        .live-dot {
            animation: none !important; /* Stop pulse animation */
            opacity: 1 !important;
        }
    }
</style>

<div class="radio-page-content">
    <!-- HERO -->
    <section class="hero-radio">
        <div class="hero-content-radio">
            <i class="bi bi-broadcast radio-icon-huge"></i>
            <h1 class="hero-title-radio">Radio y TV</h1>
            <p class="hero-subtitle-radio">Transmisi&oacute;n en vivo 24/7 · Contenido espiritual</p>

            <div class="audio-visualizer">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>
        </div>
    </section>

    <!-- PLAYERS -->
    <section class="players-section">
        <div class="player-grid">
            <!-- RADIO -->
            <div class="player-card-modern">
                <div class="player-header-modern">
                    <i class="fas fa-broadcast-tower player-icon-modern"></i>
                    <h3 class="player-title-modern">RADIO ABBA</h3>
                    <small style="color: rgba(255, 255, 255, 0.8);">Transmisi&oacute;n en vivo</small>
                </div>
                <div class="player-body-modern">
                    <iframe name="contenedorPlayer" allow="autoplay" width="100%" height="280" frameborder="0"
                        scrolling="no" loading="lazy"
                        src="https://cp.usastreams.com/pr2g/APPlayerRadioHTML5.aspx?stream=https://whmsonic.playerfullhd.com/8008/stream&fondo=05&formato=mp3&color=14&titulo=2&autoStart=0&vol=10&tipo=20&nombre=RADIO+ABBA+.ORG&imagen=https://cp.usastreams.com/playerHTML5/img/cover.png&server=https://radio.playerfullhd.com/8008/index.htmlCHUMILLASsid=1"
                        title="Radio ABBA" style="border-radius: 20px;">
                    </iframe>

                    <div class="social-buttons">
                        <a href="https://www.facebook.com/iglesiadedios.or" target="_blank"
                            class="btn-social btn-facebook">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                        <a href="https://wa.me/50360185110" target="_blank" class="btn-social btn-whatsapp">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <!-- TV -->
            <div class="player-card-modern">
                <div class="player-header-modern">
                    <i class="fas fa-tv player-icon-modern"></i>
                    <h3 class="player-title-modern">TV EN VIVO</h3>
                    <div class="live-badge-modern">
                        <div class="live-dot"></div>
                        EN VIVO
                    </div>
                </div>
                <div class="player-body-modern">
                    <div class="player-iframe-wrapper">
                        <iframe src="https://panel.streamingtv-mediacp.online:2000/VideoPlayer/wmabgczpsh?autoplay=0"
                            scrolling="no" allow="autoplay" allowfullscreen loading="lazy"
                            title="TV Iglesia de Dios"></iframe>
                    </div>

                    <div class="social-buttons">
                        <a href="https://www.facebook.com/iglesiadedios.or" target="_blank"
                            class="btn-social btn-facebook">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                        <a href="https://wa.me/50360185110" target="_blank" class="btn-social btn-whatsapp">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PREDICAS -->
    <section class="predicas-section" id="predicas">
        <h2 class="section-title-predicas">Predicaciones</h2>
        <p class="section-subtitle-predicas">Mensajes edificantes para fortalecer tu fe</p>

        <?php if (empty($predicas)): ?>
            <div
                style="text-align: center; padding: 80px 40px; background: rgba(255, 255, 255, 0.03); border-radius: 30px;">
                <i class="bi bi-inbox"
                    style="font-size: 5rem; color: var(--radio-text-gold); opacity: 0.5; margin-bottom: 25px; display: block;"></i>
                <h4>No hay predicaciones disponibles</h4>
                <p style="color: rgba(255, 255, 255, 0.6);">Pronto agregaremos contenido nuevo</p>
            </div>
        <?php else: ?>
            <div class="predicas-grid">
                <?php foreach ($predicas as $predica):
                    $videoId = getYoutubeVideoId($predica['url_youtube']);
                    $thumbnail = !empty($predica['miniatura']) ? $predica['miniatura'] : "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg";
                    ?>
                    <div class="predica-card" data-bs-toggle="modal" data-bs-target="#videoModal<?= $predica['idpredica'] ?>">
                        <div class="predica-thumbnail">
                            <img src="<?= htmlspecialchars($thumbnail) ?>" alt="<?= htmlspecialchars($predica['titulo']) ?>"
                                onerror="this.src='https://via.placeholder.com/640x360/741d2d/ffffff?text=Video'">
                            <div class="play-overlay-predica">
                                <i class="bi bi-play-fill"></i>
                            </div>
                        </div>
                        <div class="predica-body">
                            <h5 class="predica-title"><?= htmlspecialchars($predica['titulo']) ?></h5>
                            <p class="predica-desc"><?= htmlspecialchars($predica['descripcion']) ?></p>
                            <?php if (!empty($predica['predicador'])): ?>
                                <div class="predica-meta">
                                    <i class="bi bi-person-circle"></i>
                                    <span><?= htmlspecialchars($predica['predicador']) ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="predica-meta">
                                <i class="bi bi-calendar-event"></i>
                                <span><?= date('d/m/Y', strtotime($predica['fecha_publicacion'])) ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL -->
                    <div class="modal fade" id="videoModal<?= $predica['idpredica'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content"
                                style="background: #1a1a2e; border: 2px solid rgba(255, 255, 255, 0.1); border-radius: 25px;">
                                <div class="modal-header"
                                    style="background: linear-gradient(135deg, var(--radio-primary), var(--radio-primary-light)); border-bottom: none; border-radius: 25px 25px 0 0;">
                                    <h5 class="modal-title" style="color: white; font-weight: 700;">
                                        <?= htmlspecialchars($predica['titulo']) ?>
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Cerrar"></button>
                                </div>
                                <div class="modal-body" style="padding: 0;">
                                    <div class="player-iframe-wrapper">
                                        <div class="video-container" data-video-id="<?= htmlspecialchars($videoId) ?>"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<script>
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('show.bs.modal', function() {
            const container = this.querySelector('.video-container');
            const videoId = container.getAttribute('data-video-id');
            if (!container.querySelector('iframe')) {
                const iframe = document.createElement('iframe');
                iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
                iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
                iframe.allowFullscreen = true;
                iframe.style.cssText = 'position:absolute;top:0;left:0;width:100%;height:100%;border:none;';
                container.appendChild(iframe);
            }
        });
        modal.addEventListener('hidden.bs.modal', function() {
            this.querySelector('.video-container').innerHTML = '';
        });
    });
</script>