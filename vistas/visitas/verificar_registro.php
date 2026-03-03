<?php
session_start();

// Obtener ID de verificaci&oacute;n desde URL o sesi&oacute;n
require_once '../../config/config.php';
$idverificacion = isset($_GET['id']) ? intval($_GET['id']) : ($_SESSION['verificacion_id'] ?? 0);

if (!$idverificacion) {
    header("Location: " . BASE_URL . "vistas/visitas/registro.php");
    exit();
}

// Cargar modelo
require_once("../../MODELO/modelo_verificacion_email.php");
$modeloVerificacion = new modelo_verificacion_email();

// Obtener datos de verificaci&oacute;n desde BD
$verificacion = $modeloVerificacion->obtenerPorId($idverificacion);

if (!$verificacion) {
    header("Location: " . BASE_URL . "vistas/visitas/registro.php?error=invalid");
    exit();
}

// Verificar que no haya expirado
if (strtotime($verificacion['fecha_expiracion']) < time()) {
    $mensaje = "El c&oacute;digo ha expirado. Por favor reg&iacute;strate nuevamente.";
    $tipo_mensaje = "danger";
    $expirado = true;
} else {
    $expirado = false;
}

// Verificar que no est&eacute; ya verificado
if ($verificacion['verificado'] == 1) {
    $mensaje = "Este correo ya ha sido verificado. Puedes iniciar sesi&oacute;n.";
    $tipo_mensaje = "info";
}

$mensaje = "";
$tipo_mensaje = "";

if ($_POST && isset($_POST['codigo']) && !$expirado) {
    $codigo_ingresado = trim($_POST['codigo']);

    // Verificar intentos
    if ($verificacion['intentos'] >= 3) {
        $mensaje = "Demasiados intentos fallidos. Por favor reg&iacute;strate nuevamente.";
        $tipo_mensaje = "danger";
        $expirado = true;
    }
    // Verificar c&oacute;digo
    elseif ($modeloVerificacion->verificarCodigo($idverificacion, $codigo_ingresado)) {
        // C&oacute;digo correcto! Ahora S&Iacute; crear la cuenta
        include_once("../../controladores/controladorusuario.php");
        $controlador = new ControladorUsuario();

        try {
            // Crear usuario con rol de Usuario Registrado (3) y estado ACTIVO (1)
            // La verificaci&oacute;n del correo confirma que es un usuario real
            $controlador->nuevoUsuario(
                $verificacion['nombre'],
                $verificacion['email'],
                $verificacion['password_hash'], // Contrase&ntilde;a sin hashear (el controlador la hashear&aacute;)
                3,  // Rol: Usuario Registrado
                1,  // Estado: ACTIVO (verificado por correo)
                $verificacion['distrito_id'],
                $verificacion['iglesia_id']
            );

            // Marcar como verificado en BD
            $modeloVerificacion->marcarComoVerificado($idverificacion);

            // ✉️ Enviar email de bienvenida
            require_once("../../helpers/EmailHelper.php");
            $emailHelper = new EmailHelper();
            $emailHelper->enviarBienvenida($verificacion['email'], $verificacion['nombre']);

            // Limpiar sesi&oacute;n
            unset($_SESSION['verificacion_id']);
            unset($_SESSION['dev_mode']);

            $mensaje = "✅ &iexcl;Correo verificado exitosamente! Tu cuenta ha sido activada y ya puedes iniciar sesi&oacute;n. La verificaci&oacute;n del correo confirm&oacute; que eres un usuario real.";
            $tipo_mensaje = "success";

        } catch (Exception $e) {
            $mensaje = "Error al crear la cuenta: " . $e->getMessage();
            $tipo_mensaje = "danger";
        }
    } else {
        // C&oacute;digo incorrecto - incrementar intentos en BD
        $modeloVerificacion->incrementarIntentos($idverificacion);

        // Recargar verificaci&oacute;n para obtener intentos actualizados
        $verificacion = $modeloVerificacion->obtenerPorId($idverificacion);

        $intentos_restantes = 3 - $verificacion['intentos'];
        $mensaje = "C&oacute;digo incorrecto. Te quedan $intentos_restantes intentos.";
        $tipo_mensaje = "danger";
    }
}

// Calcular tiempo restante desde BD
$tiempo_restante = $modeloVerificacion->getTiempoRestante($idverificacion);
if ($tiempo_restante === false) {
    $tiempo_restante = 0;
}
$minutos_restantes = floor($tiempo_restante / 60);
$segundos_restantes = $tiempo_restante % 60;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificar Correo - Registro</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap"
        rel="stylesheet">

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
                    <i class="bi bi-shield-lock-fill security-icon"></i>
                    <h2 class="h1 mb-2 login-title text-dark fw-bold">Verificaci&oacute;n de Seguridad</h2>
                    <p class="text-muted">Ingresa el c&oacute;digo enviado a tu correo para confirmar tu identidad</p>
                    <p class="text-muted small">
                        <i class="bi bi-info-circle"></i> Este paso previene cuentas falsas y garantiza usuarios reales
                    </p>
                </div>

                <?php if ($tipo_mensaje !== 'success'): ?>
                    <div class="text-center">
                        <div class="timer">
                            <i class="bi bi-clock"></i>
                            Tiempo restante: <span id="timer">
                                <?= $minutos_restantes ?>:
                                <?= str_pad($segundos_restantes, 2, '0', STR_PAD_LEFT) ?>
                            </span>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($mensaje): ?>
                    <div class="alert alert-<?= $tipo_mensaje ?> text-center mb-4">
                        <?= $mensaje; ?>
                        <?php if ($tipo_mensaje === 'success'): ?>
                            <br><br>
                            <a href="<?= BASE_URL ?>vistas/visitas/login.php" class="btn btn-primary">
                                <i class="bi bi-box-arrow-in-right"></i> Ir al Login
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <!-- Modo desarrollo: Mostrar c&oacute;digo si el email fall&oacute; -->
                <?php if (isset($_SESSION['dev_mode'])): ?>
                    <div class="alert alert-warning text-center mb-4">
                        <i class="bi bi-code-square"></i>
                        <strong>MODO DESARROLLO</strong><br>
                        El c&oacute;digo de verificaci&oacute;n es: <strong class="fs-3">
                            <?= htmlspecialchars($verificacion['codigo']) ?>
                        </strong>
                    </div>
                <?php endif; ?>

                <?php if ($tipo_mensaje !== 'success'): ?>
                    <form method="post" action="">
                        <div class="mb-4">
                            <label for="codigo" class="form-label text-dark fw-medium mb-3 text-center d-block">
                                C&oacute;digo de Verificaci&oacute;n
                            </label>
                            <input type="text" class="form-control code-input" id="codigo" name="codigo" maxlength="6"
                                pattern="[0-9]{6}" required placeholder="000000" autofocus>
                        </div>

                        <div class="info-box text-center">
                            <i class="bi bi-shield-check text-warning"></i>
                            <p class="mb-2 small">
                                Hemos enviado un <strong>c&oacute;digo de verificaci&oacute;n temporal (PIN)</strong> a:
                            </p>
                            <p class="mb-2">
                                <strong><?= htmlspecialchars($verificacion['email']) ?></strong>
                            </p>
                            <p class="mb-0 small text-muted">
                                <i class="bi bi-lock-fill"></i> El c&oacute;digo tiene validez limitada y solo puede utilizarse una
                                vez.
                                Al verificarlo, <strong>tu cuenta se activar&aacute; autom&aacute;ticamente</strong> para que puedas
                                iniciar sesi&oacute;n de inmediato.
                            </p>
                        </div>

                        <button type="submit" class="btn btn-primary btn-login btn-lg w-100 mt-3">
                            <i class="bi bi-check-circle me-2"></i>Verificar y Crear Cuenta
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="<?= BASE_URL ?>vistas/visitas/registro.php" class="text-decoration-none">
                            <i class="bi bi-arrow-left"></i> Volver al registro
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Temporizador de cuenta regresiva
        <?php if ($tipo_mensaje !== 'success'): ?>
            let tiempoRestante = <?= $tiempo_restante ?>;
            const timerElement = document.getElementById('timer');

            const countdown = setInterval(() => {
                tiempoRestante--;

                if (tiempoRestante <= 0) {
                    clearInterval(countdown);
                    alert('El c&oacute;digo ha expirado. Ser&aacute;s redirigido al registro.');
                    window.location.href = '<?= BASE_URL ?>vistas/visitas/registro.php';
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
        <?php endif; ?>
    </script>

</body>

</html>