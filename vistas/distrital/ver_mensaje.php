<?php
include_once(__DIR__ . "/../../controladores/ControladorMensajes.php");
include_once(__DIR__ . "/../../controladores/controladorusuario.php");

$controladorMensajes = new ControladorMensajes();
$usuario = verificarSesion();
verificarRol(['1', '2', '3', '4']);

$idusuario = $_SESSION['usuario']['idusuario'];
$idmensaje = isset($_GET['id']) ? $_GET['id'] : null;

if (!$idmensaje) {
    header("Location: mensajes_distrito.php");
    exit;
}

$mensaje = $controladorMensajes->obtenerMensajePorId($idmensaje, $idusuario);

if (!$mensaje || isset($mensaje['status'])) {
    header("Location: mensajes_distrito.php?error=1");
    exit;
}

// Marcar como leído si no lo está
if (!$mensaje['leido']) {
    $controladorMensajes->marcarComoLeido($idmensaje, $idusuario);
}

// Incluir el header que contiene el navbar
include_once(__DIR__ . "/header.php");
?>

<style>
    :root {
        --primary-color: #3498db;
        --dark-color: #2c3e50;
    }

    .header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .message-container {
        background: white;
        border-radius: 15px;
        padding: 2.5rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
        max-width: 900px;
        margin-left: auto;
        margin-right: auto;
    }

    .message-header {
        border-bottom: 3px solid #667eea;
        padding-bottom: 1.5rem;
        margin-bottom: 2rem;
    }

    .message-title {
        color: var(--dark-color);
        font-weight: 700;
        font-size: 1.8rem;
        margin-bottom: 1rem;
    }

    .message-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 2rem;
        color: #7f8c8d;
        font-size: 0.95rem;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .meta-item i {
        color: #667eea;
    }

    .message-body {
        line-height: 1.8;
        color: #333;
        font-size: 1.05rem;
        padding: 2rem 0;
        min-height: 200px;
    }

    .badge-tipo {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-general {
        background: #3498db;
        color: white;
    }

    .badge-distrito {
        background: #2ecc71;
        color: white;
    }

    .badge-departamento {
        background: #f39c12;
        color: white;
    }

    .btn-back {
        background: white;
        color: #667eea;
        border: 2px solid white;
        padding: 0.7rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background: transparent;
        color: white;
        border-color: white;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e0e0e0;
        margin-top: 2rem;
    }

    .btn-action {
        flex: 1;
        padding: 0.8rem;
        border-radius: 10px;
        border: none;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-reply {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-reply:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-delete {
        background: #e74c3c;
        color: white;
    }

    .btn-delete:hover {
        background: #c0392b;
        transform: translateY(-2px);
    }

    footer {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        padding: 1.5rem;
        border-radius: 10px;
        margin-top: 2rem;
        text-align: center;
    }
</style>

<!-- Header -->
<div class="header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1><i class="fas fa-envelope-open-text me-2"></i>Mensaje</h1>
                <p class="lead mb-0">Detalles del mensaje recibido</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="mensajes_distrito.php" class="btn-back">
                    <i class="fas fa-arrow-left me-2"></i>Volver a Mensajes
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Message Container -->
    <div class="message-container">
        <div class="message-header">
            <h1 class="message-title">
                <?php echo htmlspecialchars($mensaje['titulo']); ?>
            </h1>

            <div class="message-meta">
                <div class="meta-item">
                    <i class="fas fa-user-circle"></i>
                    <strong>De:</strong>
                    <span><?php echo htmlspecialchars($mensaje['nombre_remitente']); ?></span>
                </div>

                <div class="meta-item">
                    <i class="far fa-calendar-alt"></i>
                    <strong>Fecha:</strong>
                    <span><?php echo date('d/m/Y', strtotime($mensaje['fecha_envio'])); ?></span>
                </div>

                <div class="meta-item">
                    <i class="far fa-clock"></i>
                    <strong>Hora:</strong>
                    <span><?php echo date('H:i', strtotime($mensaje['fecha_envio'])); ?></span>
                </div>

                <div class="meta-item">
                    <span class="badge-tipo badge-<?php echo $mensaje['tipo_envio']; ?>">
                        <i class="fas fa-tag me-1"></i>
                        <?php echo ucfirst($mensaje['tipo_envio']); ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="message-body">
            <?php echo nl2br(htmlspecialchars($mensaje['contenido'])); ?>
        </div>

        <div class="action-buttons">
            <a href="mensajes_distrito.php" class="btn-action btn-reply">
                <i class="fas fa-inbox me-2"></i>Volver a Bandeja
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p class="mb-0">Sistema de Gestión de Mensajes &copy; <?php echo date('Y'); ?></p>
    </footer>
</div>

<?php include 'footer.php'; ?>