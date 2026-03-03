<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol distrital
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header("Location: ../../index.php");
    exit();
}

require_once(__DIR__ . '/../../controladores/ControladorGaleria.php');

$usuario = $_SESSION['usuario'];
$controlador = new ControladorGaleria();

$idCampamento = $_GET['campamento'] ?? null;

if (!$idCampamento) {
    header('Location: campamentos_distrito.php');
    exit();
}

// Verificar que el campamento pertenece al distrito usando controlador
$campamento = $controlador->obtenerCampamento($idCampamento);
if (!$campamento || $campamento['iddistrito'] != $usuario['iddistrito']) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'No tienes acceso a este campamento'];
    header('Location: campamentos_distrito.php');
    exit();
}

$galeria = $controlador->obtenerMultimediaPorCampamento($idCampamento);

// Procesar subida de archivo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['archivo'])) {
    // Aquí iría la lógica de subida
    $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Archivo subido exitosamente'];
    header('Location: galeria_campamento.php?campamento=' . $idCampamento);
    exit();
}

include 'header.php';
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="campamentos_distrito.php">Campamentos</a></li>
                    <li class="breadcrumb-item"><a
                            href="ver_campamento.php?id=<?= $idCampamento ?>"><?= htmlspecialchars($campamento['nombre_campamento']) ?></a>
                    </li>
                    <li class="breadcrumb-item active">Galería</li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="fw-bold mb-0">
                    <i class="bi bi-images me-2 text-primary"></i>Galería del Campamento
                </h1>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#subirArchivoModal">
                    <i class="bi bi-upload me-2"></i>Subir Foto/Video
                </button>
            </div>
        </div>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?= $_SESSION['mensaje']['tipo'] ?> alert-dismissible fade show">
            <?= $_SESSION['mensaje']['texto'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['mensaje']); ?>
    <?php endif; ?>

    <?php if (!empty($galeria)): ?>
        <div class="row g-3">
            <?php foreach ($galeria as $item): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100">
                        <?php if ($item['tipo'] == 'imagen'): ?>
                            <img src="<?= htmlspecialchars($item['url']) ?>" class="card-img-top"
                                style="height: 200px; object-fit: cover;" data-bs-toggle="modal"
                                data-bs-target="#verImagenModal<?= $item['id'] ?>">
                        <?php else: ?>
                            <div class="card-img-top bg-dark d-flex align-items-center justify-content-center"
                                style="height: 200px;">
                                <i class="bi bi-play-circle-fill text-white" style="font-size: 3rem;"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body p-2">
                            <small class="text-muted d-block">
                                <?= date('d/m/Y', strtotime($item['fecha_subida'])) ?>
                            </small>
                            <?php if (!empty($item['descripcion'])): ?>
                                <small class="d-block"><?= htmlspecialchars($item['descripcion']) ?></small>
                            <?php endif; ?>
                            <button class="btn btn-sm btn-outline-danger mt-2 w-100"
                                onclick="confirmarEliminar(<?= $item['id'] ?>)">
                                <i class="bi bi-trash"></i> Eliminar
                            </button>
                        </div>
                    </div>

                    <!-- Modal para ver imagen -->
                    <?php if ($item['tipo'] == 'imagen'): ?>
                        <div class="modal fade" id="verImagenModal<?= $item['id'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Foto del Campamento</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <img src="<?= htmlspecialchars($item['url']) ?>" class="img-fluid">
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-images text-muted" style="font-size: 4rem;"></i>
                <h5 class="mt-3">No hay fotos en la galería</h5>
                <p class="text-muted">Comienza subiendo la primera foto del campamento</p>
                <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#subirArchivoModal">
                    <i class="bi bi-upload me-2"></i>Subir Primera Foto
                </button>
            </div>
        </div>
    <?php endif; ?>

</div>

<!-- Modal para subir archivo -->
<div class="modal fade" id="subirArchivoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Subir Foto/Video</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Archivo</label>
                        <input type="file" name="archivo" class="form-control" accept="image/*,video/*" required>
                        <div class="form-text">Fotos (JPG, PNG) o Videos (MP4)</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Descripción (opcional)</label>
                        <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload me-2"></i>Subir
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function confirmarEliminar(id) {
        if (confirm('¿Eliminar esta foto/video?')) {
            window.location.href = 'eliminar_galeria.php?id=' + id + '&campamento=<?= $idCampamento ?>';
        }
    }
</script>

<?php include 'footer.php'; ?>