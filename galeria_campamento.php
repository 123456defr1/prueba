<?php
include_once("controladores/controlador_galeria_multimedia.php");
include_once("controladores/controlador_campamento.php");

$controlador_galeria = new Controlador_Galeria_Multimedia();
$controlador_campamento = new controlador_campamento();

// Obtener ID del campamento desde GET (puede venir como 'id' o 'idactividad')
$idactividad = isset($_GET['idactividad']) ? $_GET['idactividad'] : (isset($_GET['id']) ? $_GET['id'] : null);

if (!$idactividad) {
    // En lugar de redirigir, mostrar mensaje
    $error = "No se especificó un campamento.";
    $mostrar_error = true;
} else {
    // Obtener información del campamento
    $campamento = $controlador_campamento->obtenerCampamento($idactividad);

    if (!$campamento) {
        $error = "El campamento solicitado no existe o no está disponible.";
        $mostrar_error = true;
    } else {
        // Obtener galería
        $fotos = $controlador_galeria->obtenerFotos($idactividad);
        $videos = $controlador_galeria->obtenerVideos($idactividad);
        $estadisticas = $controlador_galeria->obtenerEstadisticasCampamento($idactividad);
        $mostrar_error = false;

        // DEBUG TEMPORAL
        error_log("ID Actividad: " . $idactividad);
        error_log("Total fotos: " . count($fotos));
        error_log("Total videos: " . count($videos));
        if (!empty($fotos)) {
            error_log("Primera foto: " . print_r($fotos[0], true));
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería - <?php echo $mostrar_error ? 'Error' : htmlspecialchars($campamento['nombre']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%);
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            padding-bottom: 60px;
        }

        :root {
            --primary: #741d2d;
            --primary-light: #a02838;
            --gold: #fbbf24;
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            padding: 60px 0;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(116, 29, 45, 0.2);
        }

        .hero-section h1 {
            font-size: 2rem;
            font-weight: 800;
            color: white;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .hero-section .subtitle {
            color: rgba(255, 255, 255, 0.95);
            font-size: 1rem;
            margin-top: 8px;
        }

        .hero-section i {
            color: var(--gold);
        }

        .content-wrapper {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .post-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 24px;
            overflow: hidden;
            border: 2px solid rgba(251, 191, 36, 0.2);
            transition: all 0.3s ease;
        }

        .post-card:hover {
            box-shadow: 0 8px 25px rgba(116, 29, 45, 0.15);
            border-color: var(--gold);
            transform: translateY(-4px);
        }

        .post-header {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(251, 191, 36, 0.2);
        }

        .post-header .date {
            color: #6b7280;
            font-size: 0.875rem;
        }

        .media-container {
            background: #000;
            position: relative;
            width: 100%;
        }

        .media-container img {
            width: 100%;
            height: auto;
            display: block;
            cursor: pointer;
            max-height: 680px;
            object-fit: contain;
        }

        .media-container video {
            width: 100%;
            height: auto;
            display: block;
            max-height: 680px;
        }

        .play-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(255, 255, 255, 0.9);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .play-overlay:hover {
            background: rgba(255, 255, 255, 1);
            transform: translate(-50%, -50%) scale(1.1);
        }

        .play-overlay i {
            color: #1877f2;
            font-size: 24px;
            margin-left: 3px;
        }

        .stats-bar {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            padding: 24px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-around;
            align-items: center;
            border: 2px solid rgba(251, 191, 36, 0.25);
        }

        .stat-item {
            text-align: center;
        }

        .stat-item .number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
            display: block;
        }

        .stat-item .label {
            font-size: 0.875rem;
            color: #65676b;
        }

        .stat-icon {
            font-size: 1.5rem;
            margin-bottom: 8px;
        }

        .empty-state {
            background: white;
            border-radius: 20px;
            padding: 80px 30px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .empty-state i {
            font-size: 5rem;
            color: var(--primary);
            opacity: 0.6;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: var(--primary);
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .empty-state p {
            color: #65676b;
            font-size: 0.95rem;
        }

        .btn-back {
            background: linear-gradient(135deg, var(--gold), #fcd34d);
            color: var(--primary);
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.9375rem;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(251, 191, 36, 0.4);
            color: var(--primary);
        }

        .modal-content {
            background: #242526;
            border: none;
        }

        .modal-header {
            border: none;
            padding: 8px;
        }

        .modal-body {
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #242526;
        }

        .modal-img {
            max-height: 90vh;
            max-width: 100%;
            object-fit: contain;
        }

        .btn-close-white {
            filter: brightness(0) invert(1);
        }

        .video-container {
            position: relative;
        }

        .debug-info {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 16px;
            font-size: 0.875rem;
        }
    </style>
</head>

<body>
    <?php if ($mostrar_error): ?>
        <!-- Mensaje de Error -->
        <div class="content-wrapper mt-5">
            <div class="empty-state">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <h3>Galería No Disponible</h3>
                <p><?php echo htmlspecialchars($error); ?></p>
                <a href="visitas/eventos.php" class="btn btn-back mt-3">
                    <i class="bi bi-arrow-left"></i> Volver a Eventos
                </a>
            </div>
        </div>
    <?php else: ?>

        <!-- Header -->
        <div class="hero-section">
            <div class="content-wrapper">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h1><i class="bi bi-images"></i> <?php echo htmlspecialchars($campamento['nombre']); ?></h1>
                        <div class="subtitle">
                            <i class="bi bi-calendar-event"></i>
                            <?php echo date('d/m/Y', strtotime($campamento['fecha_inicio'])); ?>
                            -
                            <?php echo date('d/m/Y', strtotime($campamento['fecha_fin'])); ?>
                        </div>
                    </div>
                    <a href="index.php" class="btn btn-back">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
        </div>

        <div class="content-wrapper">
            <!-- Estadísticas -->
            <div class="stats-bar">
                <div class="stat-item">
                    <i class="bi bi-collection stat-icon" style="color: #1877f2;"></i>
                    <span class="number"><?php echo $estadisticas['total']; ?></span>
                    <span class="label">Total</span>
                </div>
                <div class="stat-item">
                    <i class="bi bi-image stat-icon" style="color: #44bec7;"></i>
                    <span class="number"><?php echo $estadisticas['fotos']; ?></span>
                    <span class="label">Fotos</span>
                </div>
                <div class="stat-item">
                    <i class="bi bi-camera-video stat-icon" style="color: #f3425f;"></i>
                    <span class="number"><?php echo $estadisticas['videos']; ?></span>
                    <span class="label">Videos</span>
                </div>
            </div>

            <!-- Feed de Fotos y Videos -->
            <?php if ($estadisticas['total'] > 0): ?>
                <?php foreach (array_merge($fotos, $videos) as $item): ?>
                    <div class="post-card">
                        <div class="post-header">
                            <?php if (!empty($item['titulo'])): ?>
                                <div class="fw-semibold mb-1" style="color: #050505;">
                                    <?php echo htmlspecialchars($item['titulo']); ?>
                                </div>
                            <?php endif; ?>
                            <div class="date">
                                <i class="bi bi-clock"></i>
                                <?php echo date('d \d\e F \d\e Y \a \l\a\s H:i', strtotime($item['fecha_subida'])); ?>
                            </div>
                        </div>
                        <div class="media-container">
                            <?php if ($item['tipo'] === 'foto'): ?>
                                <img src="<?php echo htmlspecialchars($item['url_archivo']); ?>" alt="Foto del campamento"
                                    onclick="verImagen('<?php echo htmlspecialchars($item['url_archivo']); ?>')">
                            <?php else: ?>
                                <div class="video-container">
                                    <video controls>
                                        <source src="<?php echo htmlspecialchars($item['url_archivo']); ?>">
                                        Tu navegador no soporta video HTML5.
                                    </video>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-images"></i>
                    <h3>No hay contenido aún</h3>
                    <p>Las fotos y videos de este campamento se publicarán próximamente.</p>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Modal para ver imagen -->
    <div class="modal fade" id="modalImagen" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <img id="imagenModal" src="" class="modal-img">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php if (!$mostrar_error): ?>
        <script>
            function verImagen(url) {
                document.getElementById('imagenModal').src = url;
                new bootstrap.Modal(document.getElementById('modalImagen')).show();
            }
        </script>
    <?php endif; ?>
</body>

</html>