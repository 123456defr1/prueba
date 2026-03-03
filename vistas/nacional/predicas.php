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

require_once(__DIR__ . '/../../controladores/controlador_predicas.php');

$controlador = new controlador_predicas();
$predicas = $controlador->listar();

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-mic me-2 text-success"></i>Prédicas
            </h1>
            <p class="text-muted">Mensajes y predicaciones</p>
        </div>
    </div>

    <?php if (!empty($predicas)): ?>
        <div class="row g-4">
            <?php foreach ($predicas as $predica): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                                    <i class="bi bi-mic-fill text-success fs-4"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="card-title fw-bold mb-1"><?= htmlspecialchars($predica['titulo']) ?></h5>
                                    <small class="text-muted">
                                        <?= htmlspecialchars($predica['predicador'] ?? 'Desconocido') ?>
                                    </small>
                                </div>
                            </div>
                            <?php if (!empty($predica['descripcion'])): ?>
                                <p class="card-text small"><?= htmlspecialchars($predica['descripcion']) ?></p>
                            <?php endif; ?>
                            <div class="d-flex gap-2">
                                <?php if (!empty($predica['archivo_audio'])): ?>
                                    <a href="<?= htmlspecialchars($predica['archivo_audio']) ?>"
                                        class="btn btn-sm btn-success flex-grow-1">
                                        <i class="bi bi-play-circle me-2"></i>Reproducir
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($predica['archivo_pdf'])): ?>
                                    <a href="<?= htmlspecialchars($predica['archivo_pdf']) ?>" target="_blank"
                                        class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-file-pdf"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-mic text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">No hay prédicas disponibles</p>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php // footer.php incluido por index.php ?>