<?php
session_start();
require_once '../../config/config.php';

$mensaje = "";
$tipo_mensaje = "";
$paso = 1; // 1=solicitar email, 2=verificar c&oacute;digo, 3=nueva contrase&ntilde;a

// Verificar si hay una sesi&oacute;n de recuperaci&oacute;n activa
if (isset($_SESSION['recuperacion_id'])) {
    $paso = isset($_SESSION['recuperacion_verificado']) ? 3 : 2;
}

if ($_POST) {
    require_once("../../MODELO/modelo_verificacion_email.php");
    require_once("../../helpers/EmailHelper.php");

    $modeloVerificacion = new modelo_verificacion_email();

    // PASO 1: Solicitar email
    if (isset($_POST['solicitar_codigo'])) {
        $email = trim($_POST['email']);

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $mensaje = "Por favor ingresa un correo v&aacute;lido.";
            $tipo_mensaje = "danger";
        } else {
            // Verificar que el email existe en el sistema
            include_once("../../MODELO/modeloUsuario.php");
            $modeloUsuario = new modeloUsuario();
            $usuario = $modeloUsuario->getUsuarioPorEmail($email);

            if ($usuario) {
                // Generar c&oacute;digo y crear verificaci&oacute;n
                $emailHelper = new EmailHelper();
                $codigo = EmailHelper::generarCodigo();

                $idverificacion = $modeloVerificacion->crearVerificacion(
                    $email,
                    $codigo,
                    $usuario['nombre'],
                    '', // No necesitamos password aqu&iacute;
                    null,
                    'recuperacion_password',
                    15 // 15 minutos
                );

                if ($idverificacion) {
                    // Enviar c&oacute;digo por email
                    $enviado = $emailHelper->enviarCodigo2FA($email, $usuario['nombre'], $codigo);

                    $_SESSION['recuperacion_id'] = $idverificacion;
                    $_SESSION['recuperacion_email'] = $email;

                    if (!$enviado) {
                        $_SESSION['dev_mode'] = true;
                    }

                    $paso = 2;
                    $mensaje = "Te hemos enviado un c&oacute;digo de verificaci&oacute;n a tu correo.";
                    $tipo_mensaje = "success";
                } else {
                    $mensaje = "Error al generar el c&oacute;digo. Intenta nuevamente.";
                    $tipo_mensaje = "danger";
                }
            } else {
                $mensaje = "No existe una cuenta con ese correo electr&oacute;nico.";
                $tipo_mensaje = "danger";
            }
        }
    }

    // PASO 2: Verificar c&oacute;digo
    elseif (isset($_POST['verificar_codigo'])) {
        $codigo = trim($_POST['codigo']);
        $idverificacion = $_SESSION['recuperacion_id'] ?? 0;

        if ($modeloVerificacion->verificarCodigo($idverificacion, $codigo)) {
            $_SESSION['recuperacion_verificado'] = true;
            $paso = 3;
            $mensaje = "C&oacute;digo verificado correctamente. Ahora puedes cambiar tu contrase&ntilde;a.";
            $tipo_mensaje = "success";
        } else {
            $modeloVerificacion->incrementarIntentos($idverificacion);
            $mensaje = "C&oacute;digo incorrecto. Intenta nuevamente.";
            $tipo_mensaje = "danger";
            $paso = 2;
        }
    }

    // PASO 3: Cambiar contrase&ntilde;a
    elseif (isset($_POST['cambiar_password'])) {
        $password = $_POST['password'];
        $password_confirm = $_POST['password_confirm'];

        if ($password !== $password_confirm) {
            $mensaje = "Las contrase&ntilde;as no coinciden.";
            $tipo_mensaje = "danger";
            $paso = 3;
        } elseif (strlen($password) < 6) {
            $mensaje = "La contrase&ntilde;a debe tener al menos 6 caracteres.";
            $tipo_mensaje = "danger";
            $paso = 3;
        } else {
            // Actualizar contrase&ntilde;a
            include_once("../../MODELO/modeloUsuario.php");
            $modeloUsuario = new modeloUsuario();
            $email = $_SESSION['recuperacion_email'];

            if ($modeloUsuario->actualizarPasswordPorEmail($email, $password)) {
                // Marcar verificaci&oacute;n como completada
                $modeloVerificacion->marcarComoVerificado($_SESSION['recuperacion_id']);

                // Limpiar sesi&oacute;n
                unset($_SESSION['recuperacion_id']);
                unset($_SESSION['recuperacion_email']);
                unset($_SESSION['recuperacion_verificado']);
                unset($_SESSION['dev_mode']);

                $mensaje = "&iexcl;Contrase&ntilde;a actualizada exitosamente! Ya puedes iniciar sesi&oacute;n.";
                $tipo_mensaje = "success";
                $paso = 4; // Paso final
            } else {
                $mensaje = "Error al actualizar la contrase&ntilde;a. Intenta nuevamente.";
                $tipo_mensaje = "danger";
                $paso = 3;
            }
        }
    }
}

// Calcular tiempo restante si hay verificaci&oacute;n activa
$tiempo_restante = 0;
if (isset($_SESSION['recuperacion_id']) && $paso == 2) {
    $tiempo_restante = $modeloVerificacion->getTiempoRestante($_SESSION['recuperacion_id']);
    if ($tiempo_restante === false) {
        $tiempo_restante = 0;
        $mensaje = "El c&oacute;digo ha expirado. Solicita uno nuevo.";
        $tipo_mensaje = "warning";
        unset($_SESSION['recuperacion_id']);
        unset($_SESSION['recuperacion_email']);
        $paso = 1;
    }
}

$minutos_restantes = floor($tiempo_restante / 60);
$segundos_restantes = $tiempo_restante % 60;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contrase&ntilde;a - Iglesia</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="<?= BASE_URL ?>vistas/css/login.css?v=2.0">
</head>

<body>

    <!-- Hero Section -->
    <div class="hero-login">
        <div class="container hero-content text-center">
            <i class="bi bi-key-fill hero-icon"></i>
            <h1 class="hero-title">Recuperar Contrase&ntilde;a</h1>
            <p class="hero-subtitle">Restablece el acceso a tu cuenta de forma segura</p>
        </div>
    </div>

    <!-- Card -->
    <div class="login-container">
        <div class="card login-card">
            <div class="card-body">

                <?php if ($paso == 1): ?>
                    <h2 class="login-title">&iquest;Olvidaste tu contrase&ntilde;a?</h2>
                    <p class="text-muted">Ingresa tu correo y te enviaremos un c&oacute;digo de verificaci&oacute;n</p>
                <?php elseif ($paso == 2): ?>
                    <h2 class="login-title">Verificaci&oacute;n de Seguridad</h2>
                    <p class="text-muted">Ingresa el c&oacute;digo enviado a tu correo</p>
                    <div class="text-center mb-3">
                        <div class="timer">
                            <i class="bi bi-clock"></i>
                            <span id="timer">
                                <?= $minutos_restantes ?>:
                                <?= str_pad($segundos_restantes, 2, '0', STR_PAD_LEFT) ?>
                            </span>
                        </div>
                    </div>
                <?php elseif ($paso == 3): ?>
                    <h2 class="login-title">Nueva Contrase&ntilde;a</h2>
                    <p class="text-muted">Elige una contrase&ntilde;a segura para tu cuenta</p>
                <?php else: ?>
                    <h2 class="login-title">&iexcl;Listo!</h2>
                <?php endif; ?>

                <?php if ($mensaje): ?>
                    <div class="alert alert-<?= $tipo_mensaje ?> text-center mb-4">
                        <?= $mensaje ?>
                        <?php if ($paso == 4): ?>
                            <br><br>
                            <a href="<?= BASE_URL ?>vistas/visitas/login.php" class="btn btn-primary">
                                <i class="bi bi-box-arrow-in-right"></i> Ir al Login
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <!-- Modo desarrollo -->
                <?php if (isset($_SESSION['dev_mode']) && $paso == 2): ?>
                    <?php
                    $verificacion = $modeloVerificacion->obtenerPorId($_SESSION['recuperacion_id']);
                    ?>
                    <div class="alert alert-warning text-center mb-4">
                        <i class="bi bi-code-square"></i>
                        <strong>MODO DESARROLLO</strong><br>
                        C&oacute;digo: <strong class="fs-3">
                            <?= htmlspecialchars($verificacion['codigo']) ?>
                        </strong>
                    </div>
                <?php endif; ?>

                <?php if ($paso == 1): ?>
                    <form method="post" action="">
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo Electr&oacute;nico</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                                <input type="email" class="form-control" id="email" name="email" required
                                    placeholder="tucorreo@ejemplo.com" autofocus>
                            </div>
                        </div>
                        <button type="submit" name="solicitar_codigo" class="btn btn-primary btn-login">
                            <i class="bi bi-send-fill me-2"></i>Enviar C&oacute;digo
                        </button>
                    </form>

                <?php elseif ($paso == 2): ?>
                    <form method="post" action="">
                        <div class="mb-4">
                            <label for="codigo" class="form-label text-center d-block">C&oacute;digo de Verificaci&oacute;n</label>
                            <input type="text" class="form-control code-input" id="codigo" name="codigo" maxlength="6"
                                pattern="[0-9]{6}" required placeholder="000000" autofocus>
                        </div>
                        <button type="submit" name="verificar_codigo" class="btn btn-primary btn-login">
                            <i class="bi bi-check-circle me-2"></i>Verificar C&oacute;digo
                        </button>
                    </form>

                <?php elseif ($paso == 3): ?>
                    <form method="post" action="">
                        <div class="mb-3">
                            <label for="password" class="form-label">Nueva Contrase&ntilde;a</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required
                                    placeholder="M&iacute;nimo 6 caracteres" autofocus>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirm" class="form-label">Confirmar Contrase&ntilde;a</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" id="password_confirm" name="password_confirm"
                                    required placeholder="Repite tu contrase&ntilde;a">
                            </div>
                        </div>
                        <button type="submit" name="cambiar_password" class="btn btn-primary btn-login">
                            <i class="bi bi-key-fill me-2"></i>Cambiar Contrase&ntilde;a
                        </button>
                    </form>
                <?php endif; ?>

                <?php if ($paso < 4): ?>
                    <div class="text-center mt-4">
                        <a href="<?= BASE_URL ?>vistas/visitas/login.php" class="text-decoration-none">
                            <i class="bi bi-arrow-left"></i> Volver al Login
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Timer para c&oacute;digo
        <?php if ($paso == 2 && $tiempo_restante > 0): ?>
                let tiempoRestante = <?= $tiempo_restante ?>;
            const timerElement = document.getElementById('timer');

            const countdown = setInterval(() => {
                tiempoRestante--;

                if (tiempoRestante <= 0) {
                    clearInterval(countdown);
                    alert('El c&oacute;digo ha expirado. Solicita uno nuevo.');
                    window.location.reload();
                } else {
                    const minutos = Math.floor(tiempoRestante / 60);
                    const segundos = tiempoRestante % 60;
                    timerElement.textContent = `${minutos}:${segundos.toString().padStart(2, '0')}`;
                }
            }, 1000);

            // Solo n&uacute;meros en c&oacute;digo
            document.getElementById('codigo').addEventListener('input', function (e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        <?php endif; ?>

        // Validar contrase&ntilde;as coincidan
        <?php if ($paso == 3): ?>
                document.querySelector('form').addEventListener('submit', function (e) {
                    const pass = document.getElementById('password').value;
                    const passConfirm = document.getElementById('password_confirm').value;

                    if (pass !== passConfirm) {
                        e.preventDefault();
                        alert('Las contrase&ntilde;as no coinciden');
                        return false;
                    }
                });
        <?php endif; ?>
    </script>

</body>

</html>