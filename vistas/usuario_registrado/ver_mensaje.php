$usuario = $_SESSION['usuario'];

include_once(__DIR__ . "/../../controladores/ControladorMensajes.php");

$controladorMensajes = new ControladorMensajes();

$id = $_GET['id'] ?? 0;
$mensaje = $controladorMensajes->obtenerMensajePorId($id, $usuario['idusuario']);

if (!$mensaje) {
header("Location: mensajes.php");
exit();
}

// Verificar que el usuario puede ver este mensaje
if (!$controladorMensajes->puedeVerMensaje($id, $usuario['idusuario'])) {
header("Location: mensajes.php?error=sin_permiso");
exit();
}

// Marcar como le&iacute;do
if (!$mensaje['leido']) {
$controladorMensajes->marcarComoLeido($id, $usuario['idusuario']);
}

// Procesar respuesta si se envi&oacute;
$respuesta_enviada = false;
$error_respuesta = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['respuesta'])) {
$contenido_respuesta = trim($_POST['respuesta']);

if (empty($contenido_respuesta)) {
$error_respuesta = 'La respuesta no puede estar vac&iacute;a';
} else {
if ($controladorMensajes->agregarRespuesta($id, $usuario['idusuario'], $contenido_respuesta)) {
$respuesta_enviada = true;
// Recargar para mostrar la nueva respuesta
header("Location: ver_mensaje.php?id=$id&enviado=1");
exit();
} else {
$error_respuesta = 'Error al enviar la respuesta';
}
}
}

// Obtener todas las respuestas
$respuestas = $controladorMensajes->obtenerRespuestas($id);

include 'header.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($mensaje['titulo']) ?> - Mensajes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding-bottom: 3rem;
        }

        .message-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .breadcrumb-custom {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 1rem 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .breadcrumb-custom .breadcrumb {
            margin-bottom: 0;
        }

        .message-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            margin-bottom: 2rem;
            animation: slideIn 0.4s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message-header {
            background: var(--primary-gradient);
            color: white;
            padding: 2rem;
            position: relative;
        }

        .message-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,149.3C960,160,1056,160,1152,138.7C1248,117,1344,75,1392,53.3L1440,32L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
            background-size: cover;
            opacity: 0.3;
        }

        .message-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
        }

        .message-meta {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            position: relative;
            z-index: 1;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.2);
            padding: 0.5rem 1rem;
            border-radius: 25px;
            backdrop-filter: blur(10px);
        }

        .meta-item i {
            font-size: 1.2rem;
        }

        .message-body {
            padding: 2.5rem;
        }

        .message-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #2c3e50;
            padding: 2rem;
            background: linear-gradient(to right, #f8f9fa, #ffffff);
            border-left: 4px solid #667eea;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .responses-section {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .responses-header {
            background: var(--success-gradient);
            color: white;
            padding: 1.5rem 2rem;
            font-weight: 600;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .responses-body {
            padding: 2rem;
            max-height: 600px;
            overflow-y: auto;
        }

        .response-item {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-left: 4px solid #667eea;
            animation: fadeIn 0.3s ease-out;
            transition: transform 0.2s ease;
        }

        .response-item:hover {
            transform: translateX(5px);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .response-author {
            font-weight: 700;
            color: #667eea;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .response-author i {
            font-size: 1.1rem;
        }

        .response-content {
            color: #2c3e50;
            line-height: 1.6;
            margin-bottom: 0.75rem;
        }

        .response-date {
            font-size: 0.85rem;
            color: #6c757d;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .response-form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .response-form-header {
            background: var(--secondary-gradient);
            color: white;
            padding: 1.5rem 2rem;
            font-weight: 600;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .response-form-body {
            padding: 2rem;
        }

        .form-control-modern {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control-modern:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            outline: none;
        }

        .btn-send-response {
            background: var(--primary-gradient);
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-send-response:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
            color: white;
        }

        .btn-back {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-back:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }

        .alert-modern {
            border: none;
            border-radius: 15px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            animation: slideDown 0.4s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .empty-responses {
            text-align: center;
            padding: 3rem 2rem;
            color: #6c757d;
        }

        .empty-responses i {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 1rem;
        }

        .empty-responses p {
            font-size: 1.1rem;
            margin-bottom: 0;
        }

        /* Scrollbar personalizado */
        .responses-body::-webkit-scrollbar {
            width: 8px;
        }

        .responses-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .responses-body::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
        }

        .responses-body::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #764ba2 0%, #667eea 100%);
        }

        @media (max-width: 768px) {
            .message-header {
                padding: 1.5rem;
            }

            .message-title {
                font-size: 1.4rem;
            }

            .message-body {
                padding: 1.5rem;
            }

            .message-meta {
                flex-direction: column;
            }

            .meta-item {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <div class="message-container">
        <!-- Breadcrumb -->
        <div class="breadcrumb-custom">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house-door"></i> Inicio</a></li>
                    <li class="breadcrumb-item"><a href="mensajes.php"><i class="bi bi-envelope"></i> Mensajes</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ver Mensaje</li>
                </ol>
            </nav>
            <a href="mensajes.php" class="btn-back">
                <i class="bi bi-arrow-left"></i> Volver al buz&oacute;n
            </a>
        </div>

        <?php if (isset($_GET['enviado'])): ?>
            <div class="alert alert-success alert-modern">
                <i class="bi bi-check-circle-fill me-2"></i>
                <strong>&iexcl;Respuesta enviada!</strong> Tu mensaje ha sido publicado exitosamente.
            </div>
        <?php endif; ?>

        <?php if ($error_respuesta): ?>
            <div class="alert alert-danger alert-modern">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Error:</strong> <?= htmlspecialchars($error_respuesta) ?>
            </div>
        <?php endif; ?>

        <!-- Mensaje Original -->
        <div class="message-card">
            <div class="message-header">
                <h1 class="message-title">
                    <i class="bi bi-envelope-open me-2"></i>
                    <?= htmlspecialchars($mensaje['titulo']) ?>
                </h1>
                <div class="message-meta">
                    <div class="meta-item">
                        <i class="bi bi-person-circle"></i>
                        <span><strong>De:</strong> <?= htmlspecialchars($mensaje['nombre_remitente']) ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="bi bi-calendar-event"></i>
                        <span><?= date('d/m/Y', strtotime($mensaje['fecha_envio'])) ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="bi bi-clock"></i>
                        <span><?= date('H:i', strtotime($mensaje['fecha_envio'])) ?></span>
                    </div>
                </div>
            </div>
            <div class="message-body">
                <div class="message-content">
                    <?= nl2br(htmlspecialchars($mensaje['contenido'])) ?>
                </div>
            </div>
        </div>

        <!-- Secci&oacute;n de Respuestas -->
        <div class="responses-section">
            <div class="responses-header">
                <i class="bi bi-chat-dots-fill"></i>
                Conversaci&oacute;n (<?= count($respuestas) ?> respuestas)
            </div>
            <div class="responses-body">
                <?php if (empty($respuestas)): ?>
                    <div class="empty-responses">
                        <i class="bi bi-chat-square-text"></i>
                        <p>No hay respuestas todav&iacute;a. &iexcl;S&eacute; el primero en responder!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($respuestas as $respuesta): ?>
                        <div class="response-item">
                            <div class="response-author">
                                <i class="bi bi-person-fill"></i>
                                <?= htmlspecialchars($respuesta['nombre_autor']) ?>
                                <?php if ($respuesta['idusuario'] == $mensaje['enviado_por']): ?>
                                    <span class="badge bg-primary">Autor</span>
                                <?php endif; ?>
                                <?php if ($respuesta['idusuario'] == $usuario['idusuario']): ?>
                                    <span class="badge bg-success">T&uacute;</span>
                                <?php endif; ?>
                            </div>
                            <div class="response-content">
                                <?= nl2br(htmlspecialchars($respuesta['contenido'])) ?>
                            </div>
                            <div class="response-date">
                                <i class="bi bi-clock"></i>
                                <?= date('d/m/Y H:i', strtotime($respuesta['fecha_respuesta'])) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Formulario de Respuesta -->
        <div class="response-form-card">
            <div class="response-form-header">
                <i class="bi bi-reply-fill"></i>
                Responder a este mensaje
            </div>
            <div class="response-form-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="respuesta" class="form-label">
                            <i class="bi bi-pencil-square me-2"></i>
                            Tu respuesta
                        </label>
                        <textarea class="form-control form-control-modern" id="respuesta" name="respuesta" rows="5"
                            placeholder="Escribe tu respuesta aqu&iacute;..." required></textarea>
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Tu respuesta ser&aacute; visible para todos los participantes de esta conversaci&oacute;n.
                        </small>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn-send-response">
                            <i class="bi bi-send-fill"></i>
                            Enviar Respuesta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-scroll a la &uacute;ltima respuesta si se acaba de enviar
        <?php if (isset($_GET['enviado'])): ?>
            document.addEventListener('DOMContentLoaded', function () {
                const responsesBody = document.querySelector('.responses-body');
                if (responsesBody) {
                    responsesBody.scrollTop = responsesBody.scrollHeight;
                }
            });
        <?php endif; ?>

        // Auto-expand textarea
        const textarea = document.getElementById('respuesta');
        textarea.addEventListener('input', function () {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    </script>

    <?php include 'footer.php'; ?>
</body>

</html>