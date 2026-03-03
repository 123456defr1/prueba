<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario'])) {
    header('Location: ../../index.php');
    exit();
}

$usuario = $_SESSION['usuario'];

include_once(__DIR__ . "/../../controladores/ControladorNotificaciones.php");

$controladorNotif = new ControladorNotificaciones();
$notificaciones = $controladorNotif->obtenerNotificacionesUsuario($usuario['idusuario']);

// Verificar si hay error o si no es un array
if (!is_array($notificaciones) || (isset($notificaciones['status']) && $notificaciones['status'] === 'error')) {
    $notificaciones = [];
}

if (isset($_GET['leer']) && $_GET['leer']) {
    $controladorNotif->marcarComoLeida($_GET['leer']);
    header("Location: index.php?url=notificaciones");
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
            <div class="card bg-danger text-white border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
                <div class="card-body p-5 position-relative">
                    <div class="position-absolute top-0 end-0 opacity-10" style="transform: translate(10%, -10%);">
                        <i class="bi bi-bell-fill" style="font-size: 20rem;"></i>
                    </div>
                    <div class="position-relative z-1">
                        <h1 class="display-5 fw-bold mb-2">Notificaciones</h1>
                        <p class="lead mb-0 opacity-90">Mantente informado sobre tus pagos, inscripciones y eventos.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifications List -->
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <?php if (!empty($notificaciones)): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($notificaciones as $notif):
                                $icono = 'bell';
                                $color = 'primary';
                                switch ($notif['tipo']) {
                                    case 'confirmacion_pago':
                                        $icono = 'check-circle';
                                        $color = 'success';
                                        break;
                                    case 'codigo_generado':
                                        $icono = 'qr-code';
                                        $color = 'info';
                                        break;
                                    case 'pago_validado':
                                        $icono = 'shield-check';
                                        $color = 'success';
                                        break;
                                    case 'recordatorio_campamento':
                                        $icono = 'calendar-event';
                                        $color = 'warning';
                                        break;
                                    case 'pago_rechazado':
                                        $icono = 'x-circle';
                                        $color = 'danger';
                                        break;
                                }
                                ?>
                                <div
                                    class="list-group-item p-4 border-bottom hover-bg-light transition-all <?= !$notif['leida'] ? 'bg-light' : '' ?>">
                                    <div class="d-flex w-100 justify-content-between align-items-start">
                                        <div class="d-flex align-items-start">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="rounded-circle bg-<?= $color ?> bg-opacity-10 text-<?= $color ?> d-flex align-items-center justify-content-center"
                                                    style="width: 48px; height: 48px;">
                                                    <i class="bi bi-<?= $icono ?> fs-4"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex align-items-center mb-1">
                                                    <h6 class="mb-0 fw-bold text-dark me-2">
                                                        <?= htmlspecialchars($notif['titulo']) ?></h6>
                                                    <?php if (!$notif['leida']): ?>
                                                        <span class="badge bg-danger rounded-pill"
                                                            style="font-size: 0.65rem;">NUEVA</span>
                                                    <?php endif; ?>
                                                </div>
                                                <p class="mb-2 text-muted"><?= htmlspecialchars($notif['mensaje']) ?></p>
                                                <small class="text-muted">
                                                    <i class="bi bi-clock me-1"></i>
                                                    <?= date('d M, Y \a \l\a\s H:i', strtotime($notif['fecha_envio'])) ?>
                                                </small>
                                            </div>
                                        </div>
                                        <?php if (!$notif['leida']): ?>
                                            <a href="index.php?url=notificaciones&leer=<?= $notif['idnotificacion'] ?>"
                                                class="btn btn-sm btn-outline-primary rounded-pill ms-3 shadow-sm"
                                                title="Marcar como le&iacute;da">
                                                <i class="bi bi-check2 me-1"></i>Le&iacute;da
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="bi bi-bell-slash text-muted opacity-25" style="font-size: 4rem;"></i>
                            </div>
                            <h5 class="text-muted fw-bold">Sin notificaciones</h5>
                            <p class="text-muted small">No tienes alertas pendientes en este momento.</p>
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