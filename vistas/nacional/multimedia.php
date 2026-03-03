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

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-play-btn me-2 text-danger"></i>Multimedia
            </h1>
            <p class="text-muted">Videos, audios y contenido multimedia</p>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <select class="form-select">
                        <option value="">Todas las categorías</option>
                        <option>Eventos</option>
                        <option>Campamentos</option>
                        <option>Especiales</option>
                        <option>Prédicas</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select class="form-select">
                        <option value="">Todos los tipos</option>
                        <option>Videos</option>
                        <option>Audios</option>
                        <option>Imágenes</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Buscar...">
                </div>
            </div>
        </div>
    </div>

    <!-- Grid de Multimedia -->
    <div class="row g-4">
        <?php
        // Ejemplo de contenido multimedia
        $multimedia = [
            ['tipo' => 'video', 'titulo' => 'Campamento 2024', 'categoria' => 'Campamentos', 'fecha' => '2024-01-15'],
            ['tipo' => 'audio', 'titulo' => 'Prédica Domingo', 'categoria' => 'Prédicas', 'fecha' => '2024-02-10'],
            ['tipo' => 'video', 'titulo' => 'Evento Especial', 'categoria' => 'Eventos', 'fecha' => '2024-03-05'],
        ];

        foreach ($multimedia as $item):
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <?php if ($item['tipo'] == 'video'): ?>
                        <div class="card-img-top bg-dark d-flex align-items-center justify-content-center"
                            style="height: 200px;">
                            <i class="bi bi-play-circle-fill text-white" style="font-size: 4rem;"></i>
                        </div>
                    <?php elseif ($item['tipo'] == 'audio'): ?>
                        <div class="card-img-top bg-success bg-opacity-10 d-flex align-items-center justify-content-center"
                            style="height: 200px;">
                            <i class="bi bi-music-note-beamed text-success" style="font-size: 4rem;"></i>
                        </div>
                    <?php endif; ?>

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($item['titulo']) ?></h5>
                            <span class="badge bg-<?= $item['tipo'] == 'video' ? 'danger' : 'success' ?>">
                                <?= ucfirst($item['tipo']) ?>
                            </span>
                        </div>
                        <p class="card-text small text-muted">
                            <i class="bi bi-tag me-1"></i><?= $item['categoria'] ?><br>
                            <i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y', strtotime($item['fecha'])) ?>
                        </p>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-primary flex-grow-1">
                                <i class="bi bi-<?= $item['tipo'] == 'video' ? 'play' : 'volume-up' ?> me-2"></i>
                                Reproducir
                            </button>
                            <button class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-download"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Si no hay contenido -->
    <?php if (empty($multimedia)): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-film text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">No hay contenido multimedia disponible</p>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php // footer.php incluido por index.php ?>