<?php
include_once(__DIR__ . "/../../controladores/controlador_predicas.php");

// Verificar que se haya pasado un ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php?url=lista_predicas");
    exit;
}

$id = $_GET['id'];
$controlador = new controlador_predicas();
$predica = $controlador->getPredicaPorId($id);

if (!$predica) {
    header("Location: index.php?url=lista_predicas");
    exit;
}

// Confirmar eliminación
if (isset($_POST['confirmar_eliminar'])) {
    try {
        $controlador->eliminarPredica($id);

        header("Location: index.php?url=lista_predicas&msg=deleted");
        exit;

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Función para extraer ID de video de YouTube
function getYouTubeVideoId($url)
{
    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches);
    return $matches[1] ?? null;
}

$videoId = getYouTubeVideoId($predica['url_youtube']);
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard_admin">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php?url=lista_predicas">Predicaciones</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Eliminar</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Confirmar Eliminación de Predicación
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-x-circle me-2"></i><?= $error ?>
                        </div>
                    <?php endif; ?>

                    <div class="alert alert-warning">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Advertencia:</strong> Esta acción no se puede deshacer.
                        La predicación será eliminada permanentemente del sistema.
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-3">Información de la Predicación:</h5>

                            <dl class="row">
                                <dt class="col-sm-4">Título:</dt>
                                <dd class="col-sm-8"><strong><?= htmlspecialchars($predica['titulo']) ?></strong></dd>

                                <dt class="col-sm-4">Predicador:</dt>
                                <dd class="col-sm-8"><?= htmlspecialchars($predica['predicador']) ?></dd>

                                <dt class="col-sm-4">Descripción:</dt>
                                <dd class="col-sm-8"><?= htmlspecialchars($predica['descripcion']) ?></dd>

                                <dt class="col-sm-4">URL YouTube:</dt>
                                <dd class="col-sm-8">
                                    <a href="<?= htmlspecialchars($predica['url_youtube']) ?>" target="_blank">
                                        Ver video <i class="bi bi-box-arrow-up-right"></i>
                                    </a>
                                </dd>

                                <?php if (isset($predica['fecha_creacion'])): ?>
                                    <dt class="col-sm-4">Fecha Creación:</dt>
                                    <dd class="col-sm-8"><?= date('d/m/Y H:i', strtotime($predica['fecha_creacion'])) ?>
                                    </dd>
                                <?php endif; ?>
                            </dl>
                        </div>

                        <div class="col-md-6">
                            <?php if ($videoId): ?>
                                <h5 class="mb-3">Vista Previa del Video:</h5>
                                <div class="ratio ratio-16x9">
                                    <iframe src="https://www.youtube.com/embed/<?= $videoId ?>" allowfullscreen>
                                    </iframe>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <form action="" method="post" class="mt-4">
                        <div class="d-flex gap-2">
                            <button type="submit" name="confirmar_eliminar" class="btn btn-danger">
                                <i class="bi bi-trash me-2"></i>Sí, Eliminar Predicación
                            </button>
                            <a href="index.php?url=lista_predicas" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>