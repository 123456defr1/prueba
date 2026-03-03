<?php
session_start();
require_once '../../config/config.php';

// Verificar que hay una sesi&oacute;n 2FA pendiente
if (!isset($_SESSION['2fa_pending']) || !$_SESSION['2fa_pending']) {
    header("Location: " . BASE_URL . "vistas/visitas/login.php");
    exit();
}

// Verificar que no haya expirado
if (time() > $_SESSION['2fa_expiracion']) {
    session_unset();
    session_destroy();
    header("Location: " . BASE_URL . "vistas/visitas/login.php?error=expired");
    exit();
}

include_once("../../controladores/controladorusuario.php");

$mensaje = "";
$tipo_mensaje = "";

if ($_POST && isset($_POST['codigo'])) {
    $controlador = new ControladorUsuario();
    $resultado = $controlador->verificar2FA($_POST['codigo']);

    if ($resultado['success']) {
        header("Location: " . $resultado['redirect']);
        exit();
    } else {
        $mensaje = $resultado['message'];
        $tipo_mensaje = "danger";
    }
}

// Calcular tiempo restante
$tiempo_restante = $_SESSION['2fa_expiracion'] - time();
$minutos_restantes = floor($tiempo_restante / 60);
$segundos_restantes = $tiempo_restante % 60;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificaci&oacute;n 2FA - Iglesia</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="<?= BASE_URL ?>vistas/css/login.css">

    <style>
        .code-input {
            font-size: 2rem;
            font-weight: bold;
            letter-spacing: 15px;
            text-align: center;
            padding: 20px;
            border-radius: 15px;
            border: 3px solid #741d2d;
            background: linear-gradient(135deg, #fff, #fef3c7);
        }

        .code-input:focus {
            border-color: #fbbf24;
            box-shadow: 0 0 20px rgba(251, 191, 36, 0.4);
            outline: none;
        }

        .timer {
            display: inline-block;
            background: linear-gradient(135deg, #741d2d, #a02838);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
            margin: 20px 0;
        }

        .security-icon {
            font-size: 4rem;
            color: #741d2d;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        .info-box {
            background: rgba(251, 191, 36, 0.1);
            border-left: 4px solid #fbbf24;
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="card login-card p-4 p-md-5">
            <div class="card-body">
                <div class="text-center mb-4">
                    <i class="bi bi-shield-lock security-icon"></i>
                    <h2 class="h1 mb-2 login-title text-dark fw-bold">Verificaci&oacute;n de Seguridad</h2>
                    <p class="text-muted">Ingresa el c&oacute;digo enviado a tu correo</p>
                </div>

                <div class="text-center">
                    <div class="timer">
                        <i class="bi bi-clock"></i>
                        Tiempo restante: <span id="timer">
                            <?= $minutos_restantes ?>:
                            <?= str_pad($segundos_restantes, 2, '0', STR_PAD_LEFT) ?>
                        </span>
                    </div>
                </div>

                <?php if ($mensaje): ?>
                    <div class="alert alert-<?= $tipo_mensaje ?> text-center mb-4">
                        <?= $mensaje; ?>
                    </div>
                <?php endif; ?>

                <!-- Modo desarrollo: Mostrar c&oacute;digo si el email fall&oacute; -->
                <?php if (isset($_SESSION['2fa_dev_mode'])): ?>
                    <div class="alert alert-warning text-center mb-4">
                        <i class="bi bi-code-square"></i>
                        <strong>MODO DESARROLLO</strong><br>
                        El c&oacute;digo de verificaci&oacute;n es: <strong
                            class="fs-3"><?= htmlspecialchars($_SESSION['2fa_codigo']) ?></strong>
                    </div>
                <?php endif; ?>

                <form method="post" action="">
                    <div class="mb-4">
                        <label for="codigo" class="form-label text-dark fw-medium mb-3 text-center d-block">
                            C&oacute;digo de Verificaci&oacute;n
                        </label>
                        <input type="text" class="form-control code-input" id="codigo" name="codigo" maxlength="6"
                            pattern="[0-9]{6}" required placeholder="000000" autofocus>
                    </div>

                    <div class="info-box text-center">
                        <i class="bi bi-envelope-check text-warning"></i>
                        <p class="mb-0 small">
                            Hemos enviado un c&oacute;digo de 6 d&iacute;gitos a <strong>
                                <?= htmlspecialchars($_SESSION['2fa_usuario']['email']) ?>
                            </strong>
                        </p>
                    </div>

                    <button type="submit" class="btn btn-primary btn-login btn-lg w-100 mt-3">
                        <i class="bi bi-check-circle me-2"></i>Verificar C&oacute;digo
                    </button>
                </form>

                <div class="text-center mt-4">
                    <a href="<?= BASE_URL ?>vistas/visitas/login.php" class="text-decoration-none">
                        <i class="bi bi-arrow-left"></i> Volver al login
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Temporizador de cuenta regresiva
        let tiempoRestante = <?= $tiempo_restante ?>;
        const timerElement = document.getElementById('timer');

        const countdown = setInterval(() => {
            tiempoRestante--;

            if (tiempoRestante <= 0) {
                clearInterval(countdown);
                alert('El c&oacute;digo ha expirado. Ser&aacute;s redirigido al login.');
                window.location.href = '<?= BASE_URL ?>vistas/visitas/login.php';
            } else {
                const minutos = Math.floor(tiempoRestante / 60);
                const segundos = tiempoRestante % 60;
                timerElement.textContent = `${minutos}:${segundos.toString().padStart(2, '0')}`;

                // Cambiar color cuando quede poco tiempo
                if (tiempoRestante < 60) {
                    timerElement.parentElement.style.background = 'linear-gradient(135deg, #dc2626, #ef4444)';
                }
            }
        }, 1000);

        // Auto-focus en el input
        document.getElementById('codigo').focus();

        // Permitir solo n&uacute;meros
        document.getElementById('codigo').addEventListener('input', function (e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>

</body>

</html>