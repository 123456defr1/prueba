<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../../index.php');
    exit();
}

$usuario = $_SESSION['usuario'];

require_once(__DIR__ . '/../../controladores/ControladorMensajes.php');

$controlador = new ControladorMensajes();

// Obtener mensajes enviados
$mensajes = $controlador->obtenerMensajesEnviados($usuario['idusuario']);

// header.php incluido por index.php
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="mb-0 fw-bold">Mensajes Enviados</h2>
        <p class="text-muted">Historial de mensajes broadcast enviados</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="enviar_mensaje.php" class="btn btn-primary">
            <i class="bi bi-envelope-plus me-2"></i>Enviar Nuevo
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (!empty($mensajes)): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Título</th>
                            <th>Tipo</th>
                            <th>Destinatarios</th>
                            <th>Leídos</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($mensajes as $msg): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($msg['titulo']) ?></div>
                                    <small
                                        class="text-muted"><?= htmlspecialchars(substr($msg['contenido'], 0, 60)) ?>...</small>
                                </td>
                                <td>
                                    <?php if ($msg['tipo_envio'] == 'general'): ?>
                                        <span class="badge bg-primary">General</span>
                                    <?php elseif ($msg['tipo_envio'] == 'departamento'): ?>
                                        <span class="badge bg-info">Departamento</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?= ucfirst($msg['tipo_envio']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?= $msg['total_destinatarios'] ?></strong> usuarios
                                </td>
                                <td>
                                    <?php
                                    $porcentaje = $msg['total_destinatarios'] > 0
                                        ? round(($msg['total_leidos'] / $msg['total_destinatarios']) * 100)
                                        : 0;
                                    ?>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 20px;">
                                            <div class="progress-bar" role="progressbar" style="width: <?= $porcentaje ?>%">
                                                <?= $porcentaje ?>%
                                            </div>
                                        </div>
                                        <small
                                            class="text-muted"><?= $msg['total_leidos'] ?>/<?= $msg['total_destinatarios'] ?></small>
                                    </div>
                                </td>
                                <td>
                                    <small><?= date('d/m/Y H:i', strtotime($msg['fecha_envio'])) ?></small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3 mb-3">No has enviado mensajes aún</p>
                <a href="enviar_mensaje.php" class="btn btn-primary">
                    <i class="bi bi-envelope-plus me-2"></i>Enviar Primer Mensaje
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php // footer.php incluido por index.php ?>