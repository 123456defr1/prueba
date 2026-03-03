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

require_once(__DIR__ . '/../../controladores/controlador_Escuelasabatica.php');

$controlador = new controlador_Escuelasabatica();
$escuelas = $controlador->listar();

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-book me-2 text-primary"></i>Escuelas Sabáticas
            </h1>
            <p class="text-muted">Recursos y materiales de estudio</p>
        </div>
    </div>

    <?php if (!empty($escuelas)): ?>
        <div class="row g-4">
            <?php foreach ($escuelas as $escuela): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?= htmlspecialchars($escuela['titulo']) ?></h5>
                            <p class="text-muted small">
                                <i class="bi bi-calendar3"></i>
                                <?= date('d/m/Y', strtotime($escuela['fecha'])) ?>
                            </p>
                            <?php if (!empty($escuela['descripcion'])): ?>
                                <p class="card-text"><?= htmlspecialchars($escuela['descripcion']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($escuela['archivo_pdf'])): ?>
                                <a href="<?= htmlspecialchars($escuela['archivo_pdf']) ?>" target="_blank" class="btn btn-primary">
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
                <i class="bi bi-book text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">No hay escuelas sabáticas disponibles</p>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php // footer.php incluido por index.php ?>