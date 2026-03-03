<?php
include_once(__DIR__ . "/../../controladores/ControladorMensajes.php");
include_once(__DIR__ . "/../../controladores/controladorusuario.php");

$controladorMensajes = new ControladorMensajes();
$usuario = verificarSesion();
verificarRol(['1', '2', '4']); // Nacional, Distrital, Admin

$idusuario = $_SESSION['usuario']['idusuario'];
$mensajesEnviados = $controladorMensajes->obtenerMensajesEnviados($idusuario);

// Incluir el header que contiene el navbar
include_once(__DIR__ . "/header.php");
?>

<style>
    .messages-container {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
    }

    .page-header {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .page-title {
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .stats-box {
        background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-around;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .stat-item {
        text-align: center;
    }

    .stat-item i {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .stat-item .stat-number {
        font-size: 2rem;
        font-weight: 700;
        display: block;
    }

    .stat-item .stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .mensaje-card {
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
        border-left: 4px solid #2563eb;
    }

    .mensaje-card:hover {
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .mensaje-header {
        display: flex;
        justify-content: between;
        align-items: center;
        margin-bottom: 1rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .mensaje-titulo {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
    }

    .mensaje-fecha {
        color: #7f8c8d;
        font-size: 0.85rem;
    }

    .mensaje-contenido {
        color: #555;
        line-height: 1.6;
        margin-bottom: 1rem;
    }

    .mensaje-contenido.truncate {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .mensaje-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 1rem;
        border-top: 1px solid #e0e0e0;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .badge-tipo {
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.75rem;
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

    .estadisticas-lectura {
        display: flex;
        gap: 1.5rem;
        font-size: 0.85rem;
    }

    .stat-lectura {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .stat-lectura i {
        font-size: 1rem;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #7f8c8d;
    }

    .empty-state i {
        font-size: 5rem;
        margin-bottom: 1rem;
        opacity: 0.3;
    }

    .btn-primary {
        background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
        border: none;
        padding: 0.7rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
    }

    .btn-outline-secondary {
        border-radius: 25px;
        padding: 0.7rem 1.5rem;
        font-weight: 600;
    }

    .progress-bar-lectura {
        height: 6px;
        background: #e5e7eb;
        border-radius: 10px;
        margin-top: 0.5rem;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #2563eb 0%, #10b981 100%);
        border-radius: 10px;
        transition: width 0.3s ease;
    }
</style>

<div class="container mt-4">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">
                    <i class="bi bi-send-fill me-2"></i>Mensajes Enviados
                </h1>
                <p class="text-muted mb-0">Historial de mensajes que has enviado</p>
            </div>
            <div>
                <a href="mensajes_distrito.php" class="btn btn-outline-secondary me-2">
                    <i class="bi bi-inbox me-2"></i>Recibidos
                </a>
                <a href="enviar_mensaje.php" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Nuevo Mensaje
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Box -->
    <div class="stats-box">
        <div class="stat-item">
            <i class="bi bi-send"></i>
            <span class="stat-number"><?php echo count($mensajesEnviados); ?></span>
            <span class="stat-label">Mensajes Enviados</span>
        </div>
        <div class="stat-item">
            <i class="bi bi-people"></i>
            <span class="stat-number">
                <?php
                $totalDestinatarios = 0;
                foreach ($mensajesEnviados as $msg) {
                    $totalDestinatarios += $msg['total_destinatarios'];
                }
                echo $totalDestinatarios;
                ?>
            </span>
            <span class="stat-label">Total Destinatarios</span>
        </div>
        <div class="stat-item">
            <i class="bi bi-envelope-open"></i>
            <span class="stat-number">
                <?php
                $totalLeidos = 0;
                foreach ($mensajesEnviados as $msg) {
                    $totalLeidos += $msg['total_leidos'];
                }
                echo $totalLeidos;
                ?>
            </span>
            <span class="stat-label">Mensajes Leídos</span>
        </div>
    </div>

    <!-- Messages Container -->
    <div class="messages-container">
        <h3 class="mb-4">
            <i class="bi bi-inbox-fill me-2"></i>Bandeja de Salida
        </h3>

        <!-- Messages List -->
        <div id="mensajes-list">
            <?php if (empty($mensajesEnviados)): ?>
                <div class="empty-state">
                    <i class="bi bi-send"></i>
                    <h3>No has enviado mensajes</h3>
                    <p>Cuando envíes mensajes, aparecerán aquí.</p>
                    <a href="enviar_mensaje.php" class="btn btn-primary mt-3">
                        <i class="bi bi-plus-circle me-2"></i>Enviar Primer Mensaje
                    </a>
                </div>
            <?php else: ?>
                <?php foreach ($mensajesEnviados as $mensaje): ?>
                    <?php
                    $porcentajeLeido = 0;
                    if ($mensaje['total_destinatarios'] > 0) {
                        $porcentajeLeido = ($mensaje['total_leidos'] / $mensaje['total_destinatarios']) * 100;
                    }
                    ?>
                    <div class="mensaje-card">
                        <div class="mensaje-header">
                            <div class="flex-grow-1">
                                <div class="mensaje-titulo">
                                    <i class="bi bi-envelope-paper me-2"></i>
                                    <?php echo htmlspecialchars($mensaje['titulo']); ?>
                                </div>
                                <div class="mensaje-fecha">
                                    <i class="bi bi-clock me-1"></i>
                                    Enviado el <?php echo date('d/m/Y H:i', strtotime($mensaje['fecha_envio'])); ?>
                                </div>
                            </div>
                        </div>

                        <div class="mensaje-contenido truncate">
                            <?php echo htmlspecialchars($mensaje['contenido']); ?>
                        </div>

                        <div class="mensaje-footer">
                            <span class="badge-tipo badge-<?php echo $mensaje['tipo_envio']; ?>">
                                <i class="bi bi-tag me-1"></i>
                                <?php echo ucfirst($mensaje['tipo_envio']); ?>
                            </span>

                            <div class="estadisticas-lectura">
                                <div class="stat-lectura">
                                    <i class="bi bi-people-fill text-primary"></i>
                                    <span><?php echo $mensaje['total_destinatarios']; ?> destinatarios</span>
                                </div>
                                <div class="stat-lectura">
                                    <i class="bi bi-envelope-open-fill text-success"></i>
                                    <span><?php echo $mensaje['total_leidos']; ?> leídos</span>
                                </div>
                                <div class="stat-lectura">
                                    <i class="bi bi-envelope-fill text-warning"></i>
                                    <span><?php echo $mensaje['total_destinatarios'] - $mensaje['total_leidos']; ?>
                                        pendientes</span>
                                </div>
                            </div>
                        </div>

                        <!-- Barra de progreso de lectura -->
                        <div class="mt-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-muted">Tasa de lectura</small>
                                <small class="text-muted fw-bold"><?php echo round($porcentajeLeido); ?>%</small>
                            </div>
                            <div class="progress-bar-lectura">
                                <div class="progress-fill" style="width: <?php echo $porcentajeLeido; ?>%"></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>