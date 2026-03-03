<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol nacional
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 1) {
    header("Location: ../../index.php");
    exit();
}

require_once(__DIR__ . '/../../controladores/controlador_documentos.php');

$controlador = new controlador_documentos();
$documentos = $controlador->listarPorCategoria('doctrina');

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-book-half me-2 text-info"></i>Doctrina
            </h1>
            <p class="text-muted">Documentos doctrinales de la iglesia</p>
        </div>
    </div>

    <?php if (!empty($documentos)): ?>
        <div class="row g-4">
            <?php foreach ($documentos as $doc): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-info bg-opacity-10 p-3 rounded-circle me-3">
                                    <i class="bi bi-file-earmark-text-fill text-info fs-4"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="card-title fw-bold mb-1"><?= htmlspecialchars($doc['titulo']) ?></h5>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar3"></i>
                                        <?= date('d/m/Y', strtotime($doc['fecha'])) ?>
                                    </small>
                                </div>
                            </div>
                            <?php if (!empty($doc['descripcion'])): ?>
                                <p class="card-text small"><?= htmlspecialchars($doc['descripcion']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($doc['archivo_pdf'])): ?>
                                <a href="<?= htmlspecialchars($doc['archivo_pdf']) ?>" target="_blank"
                                    class="btn btn-info text-white w-100">
                                    <i class="bi bi-file-pdf me-2"></i>Descargar PDF
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-book-half text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">No hay documentos de doctrina disponibles</p>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php // footer.php incluido por index.php ?>