<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario'])) {
    header('Location: ../../index.php');
    exit();
}

$usuario = $_SESSION['usuario'];
$usuario_id = $usuario['idusuario'];

require_once(__DIR__ . '/../../controladores/ControladorConversacion.php');
require_once(__DIR__ . '/../../controladores/ControladorMensajeConversacion.php');

// Obtener conversaciones usando el m&eacute;todo mejorado
$resConversaciones = listarConversacionesUsuario($usuario_id, null, 1, 100);
$conversaciones = $resConversaciones['data'] ?? [];

// Conversaci&oacute;n seleccionada
$idconv = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$conv_actual = null;
$mensajes = [];

if ($idconv > 0) {
    // Obtener detalles de la conversaci&oacute;n
    $resConv = obtenerConversacion($idconv, $usuario_id);
    if ($resConv['status'] === 'success') {
        $conv_actual = $resConv['data'];

        // Obtener mensajes
        $resMensajes = obtenerMensajesConversacion($idconv, $usuario_id, 1, 50);
        $mensajes = $resMensajes['data'] ?? [];

        // Invertir orden para mostrar cronol&oacute;gicamente (antiguos arriba, nuevos abajo)
        $mensajes = array_reverse($mensajes);
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Mensajes - Iglesia</title>
    <!-- Reutilizamos estilos del m&oacute;dulo distrital pero adaptados -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            /* Colores personalizados del proyecto */
            --primary-color: #0dcaf0;
            /* Usando el cyan/info proyecto */
            --primary-dark: #0aa2c0;
            --bg-chat: #f0f2f5;
        }

        body,
        html {
            height: 100%;
            overflow: hidden;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        .chat-container {
            display: flex;
            height: 100vh;
        }

        /* Sidebar */
        .chats-sidebar {
            width: 100%;
            max-width: 400px;
            background: white;
            border-right: 1px solid #ddd;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            background: var(--primary-color);
            color: white;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar-header h5 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .search-box {
            padding: 10px;
            background: #f8f9fa;
        }

        .search-box input {
            width: 100%;
            padding: 8px 15px;
            border: 1px solid #ddd;
            border-radius: 20px;
            background: white;
        }

        .chats-list {
            flex: 1;
            overflow-y: auto;
        }

        .chat-item {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
            transition: background 0.2s;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .chat-item:hover,
        .chat-item.active {
            background: #e9ecef;
        }

        .chat-item-inner {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .chat-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
            flex-shrink: 0;
            text-transform: uppercase;
        }

        .chat-info {
            flex: 1;
            min-width: 0;
        }

        .chat-info-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 4px;
        }

        .chat-name {
            font-weight: 600;
            font-size: 1rem;
            color: #333;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .chat-time {
            font-size: 0.75rem;
            color: #888;
        }

        .chat-preview {
            font-size: 0.85rem;
            color: #666;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .chat-preview.unread {
            font-weight: 600;
            color: #000;
        }

        .badge-count {
            background: var(--primary-color);
            color: white;
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 10px;
            min-width: 18px;
            text-align: center;
        }

        /* Chat Area */
        .chat-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: var(--bg-chat);
            position: relative;
        }

        .chat-area.empty {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
        }

        .empty-state {
            text-align: center;
            color: #999;
        }

        .empty-state i {
            font-size: 5rem;
            opacity: 0.2;
        }

        .chat-header {
            background: white;
            padding: 10px 20px;
            border-bottom: 1px solid #ddd;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            z-index: 10;
        }

        .back-btn {
            color: #555;
            font-size: 1.4rem;
            cursor: pointer;
            display: none;
        }

        .chat-header-info h6 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .chat-header-info small {
            font-size: 0.85rem;
            color: #777;
        }

        .messages-area {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .message {
            display: flex;
            flex-direction: column;
            max-width: 70%;
        }

        .message.sent {
            align-self: flex-end;
            align-items: flex-end;
        }

        .message.received {
            align-self: flex-start;
            align-items: flex-start;
        }

        .message-bubble {
            padding: 10px 15px;
            border-radius: 15px;
            position: relative;
            word-wrap: break-word;
            font-size: 0.95rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .message.sent .message-bubble {
            background: #dcf8c6;
            color: #303030;
            border-top-right-radius: 0;
        }

        .message.received .message-bubble {
            background: white;
            border-top-left-radius: 0;
        }

        .message-sender {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--primary-dark);
            margin-bottom: 2px;
            margin-left: 5px;
        }

        .message-time {
            font-size: 0.7rem;
            color: #999;
            text-align: right;
            margin-top: 4px;
            display: block;
        }

        .message-input-area {
            background: white;
            padding: 15px;
            display: flex;
            gap: 10px;
            align-items: center;
            border-top: 1px solid #ddd;
        }

        .message-input-area input {
            flex: 1;
            padding: 12px 20px;
            border: 1px solid #ddd;
            border-radius: 25px;
            outline: none;
            transition: border-color 0.2s;
        }

        .message-input-area input:focus {
            border-color: var(--primary-color);
        }

        .message-input-area button {
            background: var(--primary-color);
            color: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.2rem;
            transition: transform 0.2s;
        }

        .message-input-area button:hover {
            transform: scale(1.05);
        }

        /* Mobile */
        @media (max-width: 768px) {
            .back-btn {
                display: block;
            }

            .chat-container.chat-active .chats-sidebar {
                display: none;
            }

            .chat-container.chat-active .chat-area {
                display: flex;
            }

            .chat-container:not(.chat-active) .chat-area {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="chat-container <?= $conv_actual ? 'chat-active' : '' ?>">
        <!-- Sidebar -->
        <div class="chats-sidebar">
            <div class="sidebar-header">
                <div class="d-flex align-items-center gap-2">
                    <img src="<?= BASE_URL ?>vistas/Imagenes/Logo.png" alt="Logo Iglesia de Dios"
                        style="height: 35px; filter: brightness(0) invert(1);">
                    <h5>Mensajer&iacute;a</h5>
                </div>
                <a href="index.php" class="text-white" title="Volver al inicio"><i
                        class="bi bi-house-door-fill fs-5"></i></a>
            </div>

            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Buscar chat...">
            </div>

            <div class="chats-list">
                <?php if (empty($conversaciones)): ?>
                    <div class="text-center p-4 text-muted">
                        <i class="bi bi-chat-square fs-1 opacity-25"></i>
                        <p class="mt-2 text-small">No tienes conversaciones activas.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($conversaciones as $c):
                        $iniciales = strtoupper(substr($c['titulo'], 0, 1));
                        $active = ($c['idconversacion'] == $idconv) ? 'active' : '';
                        $ultimoMsg = $c['ultimo_mensaje'] ?? '<i>Sin mensajes</i>';
                        $hora = $c['fecha_ultimo_mensaje'] ? date('H:i', strtotime($c['fecha_ultimo_mensaje'])) : '';
                        $noLeidos = $c['mensajes_no_leidos'] ?? 0;
                        ?>
                        <a href="?id=<?= $c['idconversacion'] ?>" class="chat-item <?= $active ?>">
                            <div class="chat-item-inner">
                                <div class="chat-avatar"><?= $iniciales ?></div>
                                <div class="chat-info">
                                    <div class="chat-info-top">
                                        <span class="chat-name"><?= htmlspecialchars($c['titulo']) ?></span>
                                        <span class="chat-time"><?= $hora ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="chat-preview <?= $noLeidos > 0 ? 'unread' : '' ?>">
                                            <?= strip_tags($ultimoMsg) ?>
                                        </div>
                                        <?php if ($noLeidos > 0): ?>
                                            <span class="badge-count"><?= $noLeidos ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Chat Area -->
        <div class="chat-area <?= !$conv_actual ? 'empty' : '' ?>">
            <?php if (!$conv_actual): ?>
                <div class="empty-state">
                    <i class="bi bi-chat-square-text"></i>
                    <h3 class="mt-3 text-muted">Selecciona un chat</h3>
                    <p class="text-muted">Elige una conversaci&oacute;n para comenzar a mensajear.</p>
                </div>
            <?php else: ?>
                <div class="chat-header">
                    <i class="bi bi-arrow-left back-btn" onclick="location.href='conversaciones_responsive.php'"></i>
                    <div class="chat-avatar" style="width: 40px; height: 40px; font-size: 1rem;">
                        <?= strtoupper(substr($conv_actual['titulo'], 0, 1)) ?>
                    </div>
                    <div class="chat-header-info">
                        <h6><?= htmlspecialchars($conv_actual['titulo']) ?></h6>
                        <small>En l&iacute;nea</small>
                    </div>
                </div>

                <div class="messages-area" id="messagesArea">
                    <?php if (empty($mensajes)): ?>
                        <div class="text-center text-muted mt-5">
                            <small>No hay mensajes en esta conversaci&oacute;n.</small>
                        </div>
                    <?php else: ?>
                        <?php foreach ($mensajes as $m):
                            $esMio = ($m['idusuario'] == $usuario_id);
                            ?>
                            <div class="message <?= $esMio ? 'sent' : 'received' ?>" data-id="<?= $m['idmensaje_conversacion'] ?>">
                                <?php if (!$esMio): ?>
                                    <div class="message-sender"><?= htmlspecialchars($m['nombre_emisor']) ?></div>
                                <?php endif; ?>
                                <div class="message-bubble">
                                    <?= nl2br(htmlspecialchars($m['mensaje'])) ?>
                                    <span class="message-time"><?= date('H:i', strtotime($m['fecha_envio'])) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <form class="message-input-area" id="messsageForm">
                    <input type="hidden" name="idconversacion" value="<?= $idconv ?>">
                    <input type="text" name="mensaje" id="mensajeInput" placeholder="Escribe un mensaje..."
                        autocomplete="off" required>
                    <button type="submit"><i class="bi bi-send-fill"></i></button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const messagesArea = document.getElementById('messagesArea');
            if (messagesArea) {
                messagesArea.scrollTop = messagesArea.scrollHeight;
            }

            // Enviar Mensaje
            const form = document.getElementById('messsageForm');
            if (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const input = document.getElementById('mensajeInput');
                    const mensaje = input.value.trim();
                    if (!mensaje) return;

                    const formData = new FormData(this);

                    fetch('acciones/enviar_mensaje.php', {
                        method: 'POST',
                        body: formData
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                input.value = '';
                                agregarMensaje(data.mensaje, true);
                                scrollToBottom();
                            } else {
                                alert('Error: ' + data.message);
                            }
                        })
                        .catch(err => console.error(err));
                });
            }

            // Polling de Mensajes
            <?php if ($idconv > 0): ?>
                let ultimoId = 0;
                const mensajes = document.querySelectorAll('.message');
                if (mensajes.length > 0) {
                    ultimoId = mensajes[mensajes.length - 1].dataset.id || 0;
                }

                setInterval(() => {
                    fetch(`acciones/obtener_mensajes.php?id=<?= $idconv ?>&ultimo=${ultimoId}`)
                        .then(r => r.json())
                        .then(data => {
                            if (data.mensajes && data.mensajes.length > 0) {
                                data.mensajes.forEach(m => {
                                    if (m.emisor != <?= $usuario_id ?>) { // Solo agregar si no soy yo (mis mensajes ya se agregan al enviar)
                                        agregarMensajeRecibido(m);
                                        if (m.id > ultimoId) ultimoId = m.id;
                                    } else {
                                        // Si es m&iacute;o pero vino del server (puede pasar), actualizar ID
                                        if (m.id > ultimoId) ultimoId = m.id;
                                    }
                                });
                                scrollToBottom();
                            }
                        });
                }, 3000);
            <?php endif; ?>

            // Buscador
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.addEventListener('keyup', function () {
                    const term = this.value.toLowerCase();
                    document.querySelectorAll('.chat-item').forEach(item => {
                        const name = item.querySelector('.chat-name').innerText.toLowerCase();
                        if (name.includes(term)) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            }
        });

        function agregarMensaje(texto, esMio) {
            const area = document.getElementById('messagesArea');
            const div = document.createElement('div');
            div.className = `message ${esMio ? 'sent' : 'received'}`;
            const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

            div.innerHTML = `
                <div class="message-bubble">
                    ${escapeHtml(texto).replace(/\n/g, '<br>')}
                    <span class="message-time">${time}</span>
                </div>
            `;
            area.appendChild(div);
        }

        function agregarMensajeRecibido(m) {
            const area = document.getElementById('messagesArea');
            const div = document.createElement('div');
            div.className = 'message received';
            div.dataset.id = m.id;

            const time = new Date(m.fecha_envio).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

            div.innerHTML = `
                <div class="message-sender">${escapeHtml(m.emisor_nombre)}</div>
                <div class="message-bubble">
                    ${escapeHtml(m.mensaje).replace(/\n/g, '<br>')}
                    <span class="message-time">${time}</span>
                </div>
            `;
            area.appendChild(div);
        }

        function scrollToBottom() {
            const area = document.getElementById('messagesArea');
            if (area) area.scrollTop = area.scrollHeight;
        }

        function escapeHtml(text) {
            return text
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }
    </script>
</body>

</html>