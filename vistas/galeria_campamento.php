<?php
include_once("../controladores/controlador_galeria_multimedia.php");
include_once("../controladores/controlador_campamento.php");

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
    $campamento = $controlador_campamento->obtenerCampamentoPorId($idactividad);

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
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
        }

        .galeria-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .galeria-item {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            transition: transform 0.3s;
        }

        .galeria-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        .galeria-item img {
            width: 100%;
            height: 280px;
            object-fit: cover;
        }

        .galeria-item video {
            width: 100%;
            height: 280px;
            object-fit: cover;
        }

        .galeria-item .info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
            color: white;
            padding: 20px 15px 10px;
        }

        .video-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(220, 53, 69, 0.9);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .modal-img {
            max-height: 85vh;
            object-fit: contain;
        }

        .nav-tabs .nav-link {
            color: #667eea;
        }

        .nav-tabs .nav-link.active {
            color: #764ba2;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <?php if ($mostrar_error): ?>
        <!-- Mensaje de Error Amigable -->
        <div class="hero-section">
            <div class="container">
                <div class="text-center">
                    <i class="bi bi-exclamation-triangle-fill" style="font-size: 5rem; opacity: 0.8;"></i>
                    <h1 class="display-4 mt-4 mb-3">Galería No Disponible</h1>
                    <p class="lead mb-4"><?php echo htmlspecialchars($error); ?></p>
                    <a href="visitas/eventos.php" class="btn btn-light btn-lg">
                        <i class="bi bi-arrow-left"></i> Volver a Eventos
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Hero Section -->
        <div class="hero-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="col-md-9">
                            <h1 class="display-4 fw-bold mb-2"><?= htmlspecialchars($campamento['nombre']) ?></h1>
                            <p class="lead mb-2"><?= htmlspecialchars($campamento['lugar']) ?></p>
                            <p class="text-muted">
                                <i class="bi bi-calendar3 me-2"></i>
                                <?= date('d/m/Y', strtotime($campamento['fecha_inicio'] ?? 'now')) ?> -
                                <?= date('d/m/Y', strtotime($campamento['fecha_fin'] ?? 'now')) ?>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                    <a href="nacional/index.php" class="btn btn-light btn-lg">
                        <i class="bi bi-arrow-left"></i> Volver al Panel
                    </a>
                </div>
                </div>
            </div>
        </div>

        <div class="container mb-5">
            <!-- DEBUG TEMPORAL -->
            <div class="alert alert-warning">
                <strong>DEBUG:</strong><br>
                ID Actividad: <?= $idactividad ?><br>
                Total fotos en BD: <?= count($fotos) ?><br>
                Total videos en BD: <?= count($videos) ?><br>
                <?php if (!empty($fotos)): ?>
                    Primera foto URL: <?= htmlspecialchars($fotos[0]['url_archivo']) ?><br>
                    Tipo: <?= $fotos[0]['tipo'] ?><br>
                <?php endif; ?>
            </div>

            <!-- Estadísticas -->
            <div class="row mb-5">
                <div class="col-md-4 mb-3">
                    <div class="stats-card">
                        <i class="bi bi-collection text-primary" style="font-size: 2.5rem;"></i>
                        <h2 class="mt-2 mb-0"><?php echo $estadisticas['total']; ?></h2>
                        <p class="text-muted mb-0">Total Archivos</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="stats-card">
                        <i class="bi bi-image text-success" style="font-size: 2.5rem;"></i>
                        <h2 class="mt-2 mb-0"><?php echo $estadisticas['fotos']; ?></h2>
                        <p class="text-muted mb-0">Fotos</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="stats-card">
                        <i class="bi bi-camera-video text-danger" style="font-size: 2.5rem;"></i>
                        <h2 class="mt-2 mb-0"><?php echo $estadisticas['videos']; ?></h2>
                        <p class="text-muted mb-0">Videos</p>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <ul class="nav nav-tabs nav-fill mb-4" id="galleryTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="todas-tab" data-bs-toggle="tab" data-bs-target="#todas"
                        type="button">
                        <i class="bi bi-grid-3x3"></i> Todas (<?php echo $estadisticas['total']; ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="fotos-tab" data-bs-toggle="tab" data-bs-target="#fotos" type="button">
                        <i class="bi bi-image"></i> Fotos (<?php echo $estadisticas['fotos']; ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="videos-tab" data-bs-toggle="tab" data-bs-target="#videos" type="button">
                        <i class="bi bi-camera-video"></i> Videos (<?php echo $estadisticas['videos']; ?>)
                    </button>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="galleryTabsContent">
                <!-- Todas -->
                <div class="tab-pane fade show active" id="todas" role="tabpanel">
                    <?php if ($estadisticas['total'] > 0): ?>
                        <div class="galeria-grid">
                            <?php foreach (array_merge($fotos, $videos) as $item): ?>
                                <div class="galeria-item"
                                    onclick="<?php echo ($item['tipo'] === 'foto') ? "verImagen('" . htmlspecialchars($item['url_archivo']) . "')" : "verVideo('" . htmlspecialchars($item['url_archivo']) . "')"; ?>">

                                    <?php if ($item['tipo'] === 'foto'): ?>
                                        <img src="<?php echo htmlspecialchars($item['url_archivo']); ?>" alt="Foto">
                                    <?php else: ?>
                                        <video>
                                            <source src="<?php echo htmlspecialchars($item['url_archivo']); ?>">
                                        </video>
                                        <span class="video-badge">
                                            <i class="bi bi-play-circle"></i> Video
                                        </span>
                                    <?php endif; ?>

                                    <div class="info">
                                        <small>
                                            <i class="bi bi-calendar"></i>
                                            <?php echo date('d/m/Y', strtotime($item['fecha_subida'])); ?>
                                        </small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center py-5">
                            <i class="bi bi-images" style="font-size: 3rem; opacity: 0.5;"></i>
                            <h4 class="mt-3">Por el momento no hay fotos o videos</h4>
                            <p class="text-muted">Las fotos y videos del campamento se subirán próximamente.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Solo Fotos -->
                <div class="tab-pane fade" id="fotos" role="tabpanel">
                    <?php if (count($fotos) > 0): ?>
                        <div class="galeria-grid">
                            <?php foreach ($fotos as $foto): ?>
                                <div class="galeria-item"
                                    onclick="verImagen('<?php echo htmlspecialchars($foto['url_archivo']); ?>')">
                                    <img src="<?php echo htmlspecialchars($foto['url_archivo']); ?>" alt="Foto">
                                    <div class="info">
                                        <small>
                                            <i class="bi bi-calendar"></i>
                                            <?php echo date('d/m/Y', strtotime($foto['fecha_subida'])); ?>
                                        </small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center py-5">
                            <i class="bi bi-image" style="font-size: 3rem; opacity: 0.5;"></i>
                            <h4 class="mt-3">Por el momento no hay fotos</h4>
                            <p class="text-muted">Las fotos del campamento se subirán próximamente.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Solo Videos -->
                <div class="tab-pane fade" id="videos" role="tabpanel">
                    <?php if (count($videos) > 0): ?>
                        <div class="galeria-grid">
                            <?php foreach ($videos as $video): ?>
                                <div class="galeria-item"
                                    onclick="verVideo('<?php echo htmlspecialchars($video['url_archivo']); ?>')">
                                    <video>
                                        <source src="<?php echo htmlspecialchars($video['url_archivo']); ?>">
                                    </video>
                                    <span class="video-badge">
                                        <i class="bi bi-play-circle"></i> Video
                                    </span>
                                    <div class="info">
                                        <small>
                                            <i class="bi bi-calendar"></i>
                                            <?php echo date('d/m/Y', strtotime($video['fecha_subida'])); ?>
                                        </small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center py-5">
                            <i class="bi bi-camera-video" style="font-size: 3rem; opacity: 0.5;"></i>
                            <h4 class="mt-3">Por el momento no hay videos</h4>
                            <p class="text-muted">Los videos del campamento se subirán próximamente.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; // Fin del if mostrar_error ?>

    <!-- Modal para ver imagen -->
    <div class="modal fade" id="modalImagen" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content bg-dark">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0 text-center">
                    <img id="imagenModal" src="" class="modal-img w-100">
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para ver video -->
    <div class="modal fade" id="modalVideo" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content bg-dark">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <video id="videoModal" controls class="w-100">
                        <source id="videoSource" src="">
                    </video>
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

            function verVideo(url) {
                document.getElementById('videoSource').src = url;
                const video = document.getElementById('videoModal');
                video.load();
                new bootstrap.Modal(document.getElementById('modalVideo')).show();
            }

            // Pausar video al cerrar modal
            document.getElementById('modalVideo').addEventListener('hidden.bs.modal', function () {
                document.getElementById('videoModal').pause();
            });
        </script>
    <?php endif; ?>
</body>

</html>