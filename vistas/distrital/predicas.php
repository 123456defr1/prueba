<?php
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header("Location: ../../index.php");
    exit();
}
$usuario = $_SESSION['usuario'];

require_once(__DIR__ . "/../../controladores/controlador_predicas.php");
$controladorPredicas = new controlador_predicas();
$predicas = $controladorPredicas->modelo->listarPredicas();

include 'header.php';
?>

<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-mic me-2 text-primary"></i>Prédicas
            </h1>
            <p class="text-muted">Recursos espirituales y sermones disponibles</p>
        </div>
    </div>

    <?php if (!empty($predicas)): ?>
        <div class="row g-4">
            <?php foreach ($predicas as $predica): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <?php
                        // Intentar extraer ID de YouTube para la miniatura
                        $video_id = '';
                        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $predica['url_video'], $matches)) {
                            $video_id = $matches[1];
                        }
                        ?>

                        <?php if ($video_id): ?>
                            <img src="https://img.youtube.com/vi/<?= $video_id ?>/mqdefault.jpg" class="card-img-top"
                                alt="<?= htmlspecialchars($predica['titulo']) ?>">
                        <?php else: ?>
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="bi bi-play-circle text-muted" style="font-size: 3rem;"></i>
                            </div>
                        <?php endif; ?>

                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($predica['titulo']) ?></h5>
                            <p class="card-text text-muted small">
                                <?= htmlspecialchars(substr($predica['descripcion'] ?? '', 0, 100)) ?>...
                            </p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <small class="text-muted">
                                    <i
                                        class="bi bi-person me-1"></i><?= htmlspecialchars($predica['predicador'] ?? 'Desconocido') ?>
                                </small>
                                <small class="text-muted">
                                    <i
                                        class="bi bi-calendar3 me-1"></i><?= date('d/m/Y', strtotime($predica['fecha_publicacion'])) ?>
                                </small>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-top-0">
                            <a href="<?= htmlspecialchars($predica['url_video']) ?>" target="_blank"
                                class="btn btn-outline-danger w-100">
                                <i class="bi bi-youtube me-2"></i>Ver en YouTube
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>No hay prédicas disponibles en este momento.
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>