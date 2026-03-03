<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../../index.php');
    exit();
}

$usuario = $_SESSION['usuario'];

include_once(__DIR__ . "/../../controladores/ControladorNotificaciones.php");

$controladorNotif = new ControladorNotificaciones();
$notificaciones = $controladorNotif->obtenerNotificacionesPorUsuario($usuario['idusuario']);

// Marcar como leída si se hace clic
if (isset($_GET['leer']) && $_GET['leer']) {
    $controladorNotif->marcarComoLeida($_GET['leer']);
    header("Location: notificaciones.php");
    exit();
}

// header.php incluido por index.php
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-0 fw-bold">Notificaciones</h2>
        <p class="text-muted">Notificaciones del sistema</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (!empty($notificaciones)): ?>
            <div class="list-group list-group-flush">
                <?php foreach ($notificaciones as $notif): ?>
                    <div class="list-group-item <?= !$notif['leida'] ? 'bg-light' : '' ?>">
                        <div class="d-flex w-100 justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <?php if (!$notif['leida']): ?>
                                    <span class="badge bg-primary mb-2">Nuevo</span>
                                <?php endif; ?>
                                <h6 class="mb-1"><?= htmlspecialchars($notif['titulo']) ?></h6>
                                <p class="mb-1"><?= htmlspecialchars($notif['mensaje']) ?></p>
                                <small class="text-muted">
                                    <i class="bi bi-clock"></i> <?= date('d/m/Y H:i', strtotime($notif['fecha_envio'])) ?>
                                </small>
                            </div>
                            <?php if (!$notif['leida']): ?>
                                <a href="?leer=<?= $notif['idnotificacion'] ?>" class="btn btn-sm btn-outline-primary ms-3">
                                    Marcar leída
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-bell-slash text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">No tienes notificaciones</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php // footer.php incluido por index.php ?>