<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header("Location: ../../index.php");
    exit();
}
$usuario = $_SESSION['usuario'];
include 'header.php';
?>

<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-music-note-list me-2 text-primary"></i>Himnario Seleccionado
            </h1>
            <p class="text-muted">Colección de himnos seleccionados</p>
        </div>
    </div>

    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>Esta sección está en construcción. Pronto podrás acceder a los himnos
        seleccionados.
    </div>
</div>

<?php include 'footer.php'; ?>