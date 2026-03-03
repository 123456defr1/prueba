<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header("Location: ../../index.php");
    exit();
}
$usuario = $_SESSION['usuario'];

require_once(__DIR__ . "/../../controladores/controlador_documentos.php");
$controladorDoc = new controlador_documentos();
$documentos = $controladorDoc->listarDocumentos();

include 'header.php';
?>

<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>Documentación
            </h1>
            <p class="text-muted">Documentos oficiales y recursos administrativos</p>
        </div>
    </div>

    <div class="row g-4">
        <?php if (!empty($documentos)): ?>
            <?php foreach ($documentos as $doc): ?>
                <?php if ($doc['visible_publico'] || $doc['tipo'] == 'distrital'): // Filtrar documentos visibles ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-start">
                                    <div class="bg-primary bg-opacity-10 p-3 rounded me-3">
                                        <i class="bi bi-file-earmark-text fs-3 text-primary"></i>
                                    </div>
                                    <div>
                                        <h5 class="card-title mb-1"><?= htmlspecialchars($doc['nombre']) ?></h5>
                                        <small
                                            class="text-muted d-block mb-2"><?= date('d/m/Y', strtotime($doc['fecha_creacion'])) ?></small>
                                        <p class="card-text small text-muted">
                                            <?= htmlspecialchars(substr($doc['descripcion'] ?? '', 0, 80)) ?>...
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-white border-top-0 text-end">
                                <a href="<?= BASE_URL ?>uploads/documentos/<?= basename($doc['archivo']) ?>"
                                    class="btn btn-sm btn-primary" target="_blank">
                                    <i class="bi bi-download me-2"></i>Descargar
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>No hay documentos disponibles.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>