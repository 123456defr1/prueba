<?php
include_once(__DIR__ . "/../../controladores/controlador_predicas.php");

$controlador = new controlador_predicas();
$predicas = $controlador->listarPredicas();

$mensaje = '';
$tipoMensaje = '';

if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'created':
            $mensaje = 'Predicacion creada exitosamente';
            $tipoMensaje = 'success';
            break;
        case 'updated':
            $mensaje = 'Predicacion actualizada exitosamente';
            $tipoMensaje = 'success';
            break;
        case 'deleted':
            $mensaje = 'Predicacion eliminada exitosamente';
            $tipoMensaje = 'success';
            break;
    }
}

// Funcion para extraer ID de video de YouTube
function getYouTubeVideoId($url)
{
    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches);
    return $matches[1] ?? null;
}
?>

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipoMensaje ?> alert-dismissible fade show" role="alert">
        <?= $mensaje ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1">Gestion de Predicaciones</h2>
                    <p class="text-muted">Administra todas las predicaciones del sistema</p>
                </div>
                <a href="index.php?url=nueva_predicacion" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Nueva Predicacion
                </a>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" id="searchInput" class="form-control" placeholder="Buscar por titulo o predicador...">
        </div>
    </div>

    <!-- Grid de Predicaciones -->
    <div class="row">
        <?php if (!empty($predicas)): ?>
            <?php foreach ($predicas as $predica):
                $videoId = getYouTubeVideoId($predica['url_youtube']);
                $thumbnail = $videoId ? "https://img.youtube.com/vi/{$videoId}/mqdefault.jpg" : ($predica['miniatura'] ?? 'https://via.placeholder.com/320x180?text=Sin+Miniatura');
                ?>
                <div class="col-md-6 col-lg-4 mb-4 predica-item" data-titulo="<?= htmlspecialchars($predica['titulo']) ?>"
                    data-predicador="<?= htmlspecialchars($predica['predicador']) ?>">
                    <div class="card border-0 shadow-sm h-100">
                        <!-- Miniatura -->
                        <div class="position-relative">
                            <img src="<?= $thumbnail ?>" class="card-img-top" alt="<?= htmlspecialchars($predica['titulo']) ?>"
                                style="height: 200px; object-fit: cover;">
                            <?php if ($videoId): ?>
                                <a href="<?= htmlspecialchars($predica['url_youtube']) ?>" target="_blank"
                                    class="position-absolute top-50 start-50 translate-middle btn btn-danger btn-lg rounded-circle"
                                    style="width: 60px; height: 60px; opacity: 0.9;">
                                    <i class="bi bi-play-fill fs-3"></i>
                                </a>
                            <?php endif; ?>
                        </div>

                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($predica['titulo']) ?></h5>
                            <p class="text-muted mb-2">
                                <i class="bi bi-person me-1"></i>
                                <strong><?= htmlspecialchars($predica['predicador']) ?></strong>
                            </p>
                            <p class="card-text text-muted small">
                                <?= htmlspecialchars(substr($predica['descripcion'], 0, 100)) ?>
                                <?= strlen($predica['descripcion']) > 100 ? '...' : '' ?>
                            </p>

                            <?php if (isset($predica['fecha_creacion'])): ?>
                                <p class="text-muted small mb-3">
                                    <i class="bi bi-calendar me-1"></i>
                                    <?= date('d/m/Y', strtotime($predica['fecha_creacion'])) ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="card-footer bg-white border-top">
                            <div class="d-flex gap-2">
                                <?php if ($videoId): ?>
                                    <a href="<?= htmlspecialchars($predica['url_youtube']) ?>" target="_blank"
                                        class="btn btn-sm btn-outline-danger flex-fill">
                                        <i class="bi bi-youtube me-1"></i>Ver Video
                                    </a>
                                <?php endif; ?>
                                <a href="index.php?url=editar_predicacion&id=<?= $predica['idpredica'] ?>"
                                    class="btn btn-sm btn-outline-warning" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="index.php?url=eliminar_predicacion&id=<?= $predica['idpredica'] ?>"
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Esta seguro de eliminar esta predicacion?')" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-mic text-muted" style="font-size: 4rem;"></i>
                        <h4 class="mt-3 text-muted">No hay predicaciones registradas</h4>
                        <p class="text-muted">Comienza agregando una nueva predicacion</p>
                        <a href="index.php?url=nueva_predicacion" class="btn btn-primary mt-2">
                            <i class="bi bi-plus-circle me-2"></i>Crear Predicacion
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function () {
        const searchValue = this.value.toLowerCase();
        const items = document.querySelectorAll('.predica-item');

        items.forEach(item => {
            const titulo = item.dataset.titulo.toLowerCase();
            const predicador = item.dataset.predicador.toLowerCase();

            if (titulo.includes(searchValue) || predicador.includes(searchValue)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>