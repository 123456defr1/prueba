<?php
session_start();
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
                <i class="bi bi-broadcast me-2 text-primary"></i>Radio
            </h1>
            <p class="text-muted">Transmisiones en vivo</p>
        </div>
    </div>

    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>Esta sección está en construcción.
    </div>
</div>

<?php include 'footer.php'; ?>