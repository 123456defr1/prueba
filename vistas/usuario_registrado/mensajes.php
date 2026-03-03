<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario'])) {
    header('Location: ../../index.php');
    exit();
}

$usuario = $_SESSION['usuario'];

require_once(__DIR__ . '/../../controladores/ControladorMensajes.php');

$controlador = new ControladorMensajes();
// Redirect to new chat view
header("Location: conversaciones_responsive.php");
exit();

// Marcar como le&iacute;do si se hace clic
if (isset($_GET['leer'])) {
    $controlador->marcarComoLeido($_GET['leer'], $usuario['idusuario']);
    header("Location: index.php?url=mensajes");
    exit();
}

if (!defined('DESDE_INDEX')) {
    include 'header.php';
}
?>

<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card bg-warning text-dark border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
                <div class="card-body p-5 position-relative">
                    <div class="position-absolute top-0 end-0 opacity-25" style="transform: translate(10%, -10%);">
                        <i class="bi bi-envelope-open-fill" style="font-size: 20rem; color: #fff;"></i>
                    </div>
                    <div class="position-relative z-1">
                        <h1 class="display-5 fw-bold mb-2">Buz&oacute;n de Mensajes</h1>
                        <p class="lead mb-0 opacity-90">Revisa tus notificaciones y comunicaciones importantes.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages List -->
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <?php if (!empty($mensajes)): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($mensajes as $msg): ?>
                                <a href="index.php?url=ver_mensaje&id=<?= $msg['idmensaje'] ?>"
                                    class="list-group-item list-group-item-action p-4 border-bottom hover-bg-light transition-all <?= !$msg['leido'] ? 'bg-light' : '' ?>">
                                    <div class="d-flex w-100 justify-content-between align-items-start">
                                        <div class="d-flex align-items-start">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center <?= !$msg['leido'] ? 'bg-primary text-white' : 'bg-secondary bg-opacity-10 text-secondary' ?>"
                                                    style="width: 48px; height: 48px;">
                                                    <i
                                                        class="bi <?= !$msg['leido'] ? 'bi-envelope-fill' : 'bi-envelope-open' ?> fs-5"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="d-flex align-items-center mb-1">
                                                    <h6 class="mb-0 fw-bold text-dark me-2">
                                                        <?= htmlspecialchars($msg['titulo']) ?>
                                                    </h6>
                                                    <?php if (!$msg['leido']): ?>
                                                        <span class="badge bg-primary rounded-pill"
                                                            style="font-size: 0.65rem;">NUEVO</span>
                                                    <?php endif; ?>
                                                </div>
                                                <p class="mb-1 text-muted small">
                                                    De: <strong><?= htmlspecialchars($msg['nombre_remitente']) ?></strong>
                                                </p>
                                                <p class="mb-0 text-muted small text-truncate" style="max-width: 500px;">
                                                    <?= htmlspecialchars(substr($msg['contenido'], 0, 100)) ?>...
                                                </p>
                                            </div>
                                        </div>
                                        <div class="text-end ms-3">
                                            <small class="text-muted d-block mb-1">
                                                <i class="bi bi-clock me-1"></i>
                                                <?= date('d M', strtotime($msg['fecha_envio'])) ?>
                                            </small>
                                            <small class="text-muted" style="font-size: 0.75rem;">
                                                <?= date('H:i', strtotime($msg['fecha_envio'])) ?>
                                            </small>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="bi bi-inbox text-muted opacity-25" style="font-size: 4rem;"></i>
                            </div>
                            <h5 class="text-muted fw-bold">Buz&oacute;n vac&iacute;o</h5>
                            <p class="text-muted small">No tienes mensajes nuevos en este momento.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-bg-light:hover {
        background-color: #f8f9fa !important;
    }

    .transition-all {
        transition: all 0.2s ease;
    }
</style>

<?php
if (!defined('DESDE_INDEX')) {
    include 'footer.php';
}
?>