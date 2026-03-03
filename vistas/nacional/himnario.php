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

// Datos de ejemplo de himnario
$himnos = [
    ['numero' => 1, 'titulo' => 'Santo, Santo, Santo', 'categoria' => 'Alabanza'],
    ['numero' => 2, 'titulo' => 'A Dios sea la Gloria', 'categoria' => 'Alabanza'],
    ['numero' => 3, 'titulo' => 'Cuan Grande es Él', 'categoria' => 'Adoración'],
    ['numero' => 4, 'titulo' => 'Oh Amor de Dios', 'categoria' => 'Amor de Dios'],
    ['numero' => 5, 'titulo' => 'Sublime Gracia', 'categoria' => 'Gracia'],
];

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-music-note-list me-2 text-primary"></i>Himnario
            </h1>
            <p class="text-muted">Colección de himnos y cánticos</p>
        </div>
    </div>

    <!-- Buscador -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-8">
                    <input type="text" class="form-control" placeholder="Buscar himno por título...">
                </div>
                <div class="col-md-4">
                    <select class="form-select">
                        <option value="">Todas las categorías</option>
                        <option>Alabanza</option>
                        <option>Adoración</option>
                        <option>Amor de Dios</option>
                        <option>Gracia</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Himnos -->
    <div class="row g-4">
        <?php foreach ($himnos as $himno): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start mb-3">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                                <i class="bi bi-music-note-beamed text-primary fs-4"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="card-title fw-bold mb-1"><?= htmlspecialchars($himno['titulo']) ?></h5>
                                <small class="text-muted">Himno #<?= $himno['numero'] ?></small>
                            </div>
                        </div>
                        <p class="card-text">
                            <span class="badge bg-info"><?= $himno['categoria'] ?></span>
                        </p>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-primary flex-grow-1">
                                <i class="bi bi-play-circle me-2"></i>Reproducir
                            </button>
                            <button class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-file-text"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>

<?php // footer.php incluido por index.php ?>