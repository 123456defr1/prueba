<?php
include_once(__DIR__ . "/header.php");
include_once(__DIR__ . "/../../controladores/controladorusuario.php");
include_once(__DIR__ . "/../../controladores/controlador_predicas.php");

// Verificar autenticaci&oacute;n
$usuario = verificarSesion();
verificarRol(['3']); // Usuario registrado

// Usar controlador (patr&oacute;n MVC)
$controlador = new controlador_predicas();
$predicas = $controlador->listar();

// Funci&oacute;n para generar ID de YouTube
function getYouTubeID($url)
{
    if (empty($url))
        return null;
    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $url, $matches);
    return $matches[1] ?? null;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pr&eacute;dicas - Iglesia de Dios</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>vistas/css/predicas.css">
</head>

<body>
    <div class="predicas-container">
        <!-- Hero Header -->
        <div class="hero-header">
            <div style="position: relative; z-index: 2;">
                <h1 style="margin: 0 0 10px 0; font-size: 2.8rem; font-weight: 800;">
                    🎙️ Pr&eacute;dicas y Mensajes
                </h1>
                <p style="margin: 0; font-size: 1.1rem; opacity: 0.95;">
                    Escucha la palabra de Dios proclamada por nuestros pastores
                </p>
            </div>
        </div>

        <?php if (!empty($predicas)): ?>
            <div class="videos-grid">
                <?php foreach ($predicas as $predica):
                    $youtubeID = getYouTubeID($predica['url_youtube']);
                    $thumbnail = $youtubeID ? "https://img.youtube.com/vi/{$youtubeID}/maxresdefault.jpg" : null;
                    ?>
                    <div class="video-card" onclick="openVideo('<?= $youtubeID ?>')">
                        <div class="video-thumbnail">
                            <?php if ($thumbnail): ?>
                                <img src="<?= $thumbnail ?>" alt="<?= htmlspecialchars($predica['titulo']) ?>">
                            <?php endif; ?>
                            <div class="play-overlay">
                                <i class="bi bi-play-fill"></i>
                            </div>
                        </div>
                        <div class="video-info">
                            <h3 class="video-title"><?= htmlspecialchars($predica['titulo']) ?></h3>
                            <div class="video-predicador">
                                <i class="bi bi-person-circle"></i>
                                <?= htmlspecialchars($predica['predicador'] ?? 'Desconocido') ?>
                            </div>
                            <?php if (!empty($predica['descripcion'])): ?>
                                <p class="video-description"><?= htmlspecialchars($predica['descripcion']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($predica['fecha_publicacion'])): ?>
                                <div class="video-date">
                                    <i class="bi bi-calendar3"></i>
                                    <?= date('d M Y', strtotime($predica['fecha_publicacion'])) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="bi bi-mic"></i>
                </div>
                <h3 style="color: var(--text-dark); margin-bottom: 10px;">No hay pr&eacute;dicas disponibles</h3>
                <p style="color: #6b7280;">Pronto estaremos agregando nuevos mensajes</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Video Modal -->
    <div class="video-modal" id="videoModal">
        <button class="modal-close" onclick="closeVideo()">
            <i class="bi bi-x"></i>
        </button>
        <div class="modal-content">
            <div class="modal-video">
                <iframe id="youtubePlayer" src="" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
            </div>
        </div>
    </div>

    <script src="<?= BASE_URL ?>vistas/js/predicas.js"></script>

    <?php include 'footer.php'; ?>
</body>

</html>