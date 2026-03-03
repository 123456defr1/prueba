<?php
include_once(__DIR__ . "/../../controladores/controlador_predicas.php");

$controlador = new controlador_predicas();
$mensaje = '';
$tipoMensaje = '';
$predica = null;

// Verificar que se haya pasado un ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php?url=lista_predicas");
    exit;
}

$id = $_GET['id'];
$predica = $controlador->getPredicaPorId($id);

if (!$predica) {
    header("Location: index.php?url=lista_predicas");
    exit;
}

// Verificar sesión
if (!isset($_SESSION['usuario']['idusuario'])) {
    header("Location: index.php?url=login");
    exit;
}

if (isset($_POST['actualizar'])) {
    try {
        // Validar campos requeridos
        if (empty($_POST['titulo']) || empty($_POST['predicador']) || empty($_POST['url_youtube'])) {
            throw new Exception("Título, predicador y URL de YouTube son obligatorios");
        }

        $titulo = trim($_POST['titulo']);
        $descripcion = trim($_POST['descripcion'] ?? '');
        $url_youtube = trim($_POST['url_youtube']);
        $miniatura = trim($_POST['miniatura'] ?? '');
        $predicador = trim($_POST['predicador']);
        $creadopor = $_SESSION['usuario']['idusuario'];

        // Validar URL de YouTube
        if (!preg_match('/(?:youtube\.com|youtu\.be)/', $url_youtube)) {
            throw new Exception("La URL proporcionada no es válida de YouTube");
        }

        $controlador->editarPredica($id, $titulo, $descripcion, $url_youtube, $miniatura, $predicador, $creadopor);

        header("Location: index.php?url=lista_predicas&msg=updated");
        exit;

    } catch (Exception $e) {
        $mensaje = "Error: " . $e->getMessage();
        $tipoMensaje = "danger";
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

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipoMensaje ?> alert-dismissible fade show" role="alert">
        <?= $mensaje ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard_admin">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php?url=lista_predicas">Predicaciones</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Editar</li>
                </ol>
            </nav>
            <h2 class="fw-bold">Editar Predicación</h2>
            <p class="text-muted">Actualiza la información de la predicación</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="" method="post">
                        <div class="mb-3">
                            <label for="titulo" class="form-label">Título de la predicación *</label>
                            <input type="text" name="titulo" id="titulo" class="form-control"
                                value="<?= htmlspecialchars($predica['titulo']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="predicador" class="form-label">Predicador *</label>
                            <input type="text" name="predicador" id="predicador" class="form-control"
                                value="<?= htmlspecialchars($predica['predicador']) ?>"
                                placeholder="Nombre del predicador" required>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea name="descripcion" id="descripcion" class="form-control" rows="4"
                                placeholder="Describe el contenido de la predicación..."><?= htmlspecialchars($predica['descripcion']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="url_youtube" class="form-label">URL de YouTube *</label>
                            <input type="url" name="url_youtube" id="url_youtube" class="form-control"
                                value="<?= htmlspecialchars($predica['url_youtube']) ?>"
                                placeholder="https://www.youtube.com/watch?v=..." required>
                            <small class="form-text text-muted">
                                Pega la URL completa del video de YouTube
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="miniatura" class="form-label">URL de Miniatura (opcional)</label>
                            <input type="url" name="miniatura" id="miniatura" class="form-control"
                                value="<?= htmlspecialchars($predica['miniatura'] ?? '') ?>" placeholder="https://...">
                            <small class="form-text text-muted">
                                Si no se proporciona, se usará la miniatura automática de YouTube
                            </small>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="actualizar" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Actualizar Predicación
                            </button>
                            <a href="index.php?url=lista_predicas" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Vista Previa</h5>
                </div>
                <div class="card-body">
                    <?php if ($videoId): ?>
                        <div class="ratio ratio-16x9 mb-3">
                            <iframe src="https://www.youtube.com/embed/<?= $videoId ?>" allowfullscreen>
                            </iframe>
                        </div>
                    <?php else: ?>
                        <dd class="col-sm-7"><?= date('d/m/Y', strtotime($predica['fecha_creacion'])) ?></dd>
                    <?php endif; ?>
                    </dl>
                </div>
            </div>

            <div class="card border-0 shadow-sm bg-info bg-opacity-10">
                <div class="card-body">
                    <h6 class="text-info">
                        <i class="bi bi-info-circle me-2"></i>Formato de URL
                    </h6>
                    <p class="mb-0 small">
                        Formatos aceptados de YouTube:
                        <br>• youtube.com/watch?v=ID
                        <br>• youtu.be/ID
                        <br>• youtube.com/embed/ID
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>