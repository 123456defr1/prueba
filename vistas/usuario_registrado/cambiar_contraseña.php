<?php
// Iniciar sesi&oacute;n
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticaci&oacute;n
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 3) {
    header("Location: ../../index.php");
    exit();
}

$usuario = $_SESSION['usuario'];

include_once(__DIR__ . "/../../controladores/controladorusuario.php");
$controlador = new ControladorUsuario();

$mensaje = '';
$tipo_mensaje = '';

// Procesar cambio de contrase&ntilde;a
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_password'])) {
    try {
        $password_actual = $_POST['password_actual'] ?? '';
        $password_nueva = $_POST['password_nueva'] ?? '';
        $password_confirmar = $_POST['password_confirmar'] ?? '';

        // 1. Validar que todos los campos est&eacute;n llenos
        if (empty($password_actual) || empty($password_nueva) || empty($password_confirmar)) {
            throw new Exception("Todos los campos son obligatorios");
        }

        // 2. Validar que la contrase&ntilde;a nueva tenga al menos 6 caracteres
        if (strlen($password_nueva) < 6) {
            throw new Exception("La nueva contrase&ntilde;a debe tener al menos 6 caracteres");
        }

        // 3. Validar que las contrase&ntilde;as nuevas coincidan
        if ($password_nueva !== $password_confirmar) {
            throw new Exception("Las nuevas contrase&ntilde;as no coinciden");
        }

        // 4. Verificar la contrase&ntilde;a actual
        $idUsuario = $usuario['idusuario'] ?? $usuario['id'];
        $usuario_data = $controlador->getUsuarioPorId($idUsuario);

        if (!$usuario_data || !isset($usuario_data['password'])) {
            throw new Exception("Error al obtener datos del usuario");
        }

        // Verificar contrase&ntilde;a actual
        if (!password_verify($password_actual, $usuario_data['password'])) {
            throw new Exception("La contrase&ntilde;a actual es incorrecta");
        }

        // 5. Actualizar contrase&ntilde;a
        $resultado = $controlador->editarUsuario(
            $idUsuario,
            $usuario_data['nombre'],
            $usuario_data['email'],
            $password_nueva, // Nueva contrase&ntilde;a
            $usuario_data['estado'],
            $usuario_data['idrol'],
            $usuario_data['distrito_id'] ?? null,
            $usuario_data['idiglesia'] ?? null
        );

        if ($resultado['status'] === 'success') {
            // 6. ✉️ Enviar email de confirmaci&oacute;n
            try {
                require_once(__DIR__ . '/../../helpers/EmailHelper.php');
                require_once(__DIR__ . '/../../config/email_config.php');

                $emailHelper = new EmailHelper();
                $emailHelper->enviarCambioPassword($usuario_data['email'], $usuario_data['nombre']);
            } catch (Exception $e) {
                error_log("Error enviando email de confirmaci&oacute;n de cambio de contrase&ntilde;a: " . $e->getMessage());
            }

            $mensaje = '&iexcl;Contrase&ntilde;a cambiada exitosamente! Se ha enviado una confirmaci&oacute;n a tu email.';
            $tipo_mensaje = 'success';
        } else {
            $mensaje = $resultado['message'] ?? 'Error al cambiar la contrase&ntilde;a';
            $tipo_mensaje = 'danger';
        }

    } catch (Exception $e) {
        $mensaje = $e->getMessage();
        $tipo_mensaje = 'danger';
    }
}

include 'header.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar Contrase&ntilde;a - Iglesia de Dios</title>

    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
            --text-dark: #1f2937;
        }

        body {
            background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%);
            min-height: 100vh;
        }

        .password-container {
            max-width: 800px;
            margin: 80px auto 60px;
            padding: 0 20px;
        }

        .password-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            padding: 50px;
            border-radius: 25px 25px 0 0;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .password-header::before {
            content: '🔐';
            position: absolute;
            font-size: 250px;
            opacity: 0.05;
            top: -60px;
            right: 10%;
        }

        .header-icon {
            font-size: 5rem;
            margin-bottom: 20px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
        }

        .password-body {
            background: white;
            border-radius: 0 0 25px 25px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border: 4px solid var(--accent-gold);
            border-top: none;
            padding: 40px;
        }

        .form-control {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
            outline: none;
        }

        .form-label {
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
        }

        .btn-change {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 1.05rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(116, 29, 45, 0.3);
            width: 100%;
        }

        .btn-change:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(116, 29, 45, 0.4);
            color: white;
        }

        .btn-cancel {
            background: white;
            color: var(--text-dark);
            border: 2px solid #e5e7eb;
            padding: 14px 30px;
            border-radius: 20px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
        }

        .btn-cancel:hover {
            border-color: var(--accent-gold);
            background: #fef3c7;
            color: var(--text-dark);
        }

        .security-tips {
            background: #fef3c7;
            padding: 25px;
            border-radius: 20px;
            margin-top: 30px;
            border-left: 5px solid var(--accent-gold);
        }

        .security-tips h5 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .security-tips ul {
            margin: 0;
            padding-left: 25px;
        }

        .security-tips li {
            color: var(--text-dark);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .alert-custom {
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .password-requirements {
            background: rgba(116, 29, 45, 0.05);
            border-left: 4px solid var(--primary-color);
            padding: 15px;
            border-radius: 10px;
            margin-top: 10px;
        }

        .password-requirements ul {
            margin: 8px 0 0 0;
            padding-left: 25px;
        }

        .password-requirements li {
            font-size: 0.85rem;
            color: #374151;
            margin-bottom: 4px;
        }
    </style>
</head>

<body>
    <div class="password-container">
        <div class="password-header">
            <div class="header-icon">🔒</div>
            <h1 style="margin: 0 0 10px 0; font-size: 2.5rem; font-weight: 800;">Cambiar Contrase&ntilde;a</h1>
            <p style="opacity: 0.9; font-size: 1.1rem; margin: 0;">Protege tu cuenta con una contrase&ntilde;a segura</p>
        </div>

        <div class="password-body">
            <?php if ($mensaje): ?>
                <div class="alert alert-<?= $tipo_mensaje ?> alert-custom">
                    <i
                        class="bi bi-<?= $tipo_mensaje === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?>"></i>
                    <?= $mensaje ?>
                </div>
            <?php endif; ?>

            <form method="POST" onsubmit="return validateForm()">
                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-lock-fill"></i> Contrase&ntilde;a Actual
                    </label>
                    <input type="password" name="password_actual" id="password_actual" class="form-control"
                        placeholder="Ingresa tu contrase&ntilde;a actual" required>
                    <small class="text-muted d-block mt-1">
                        <i class="bi bi-shield-check"></i> Necesitamos verificar que eres t&uacute;
                    </small>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-key-fill"></i> Nueva Contrase&ntilde;a
                    </label>
                    <input type="password" name="password_nueva" id="password_nueva" class="form-control"
                        placeholder="Ingresa tu nueva contrase&ntilde;a" required minlength="6">

                    <div class="password-requirements">
                        <strong style="font-size: 0.85rem; color: var(--primary-color);">
                            <i class="bi bi-info-circle"></i> Requisitos de seguridad:
                        </strong>
                        <ul>
                            <li>✓ M&iacute;nimo 6 caracteres (recomendado 8+)</li>
                            <li>✓ Combina letras, n&uacute;meros y s&iacute;mbolos</li>
                            <li>✓ Evita informaci&oacute;n personal obvia</li>
                        </ul>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-check2-circle"></i> Confirmar Nueva Contrase&ntilde;a
                    </label>
                    <input type="password" name="password_confirmar" id="password_confirmar" class="form-control"
                        placeholder="Confirma tu nueva contrase&ntilde;a" required minlength="6">
                </div>

                <hr style="margin: 30px 0; border-color: #e5e7eb;">

                <div class="row g-3">
                    <div class="col-md-7">
                        <button type="submit" name="cambiar_password" class="btn-change">
                            <i class="bi bi-shield-check"></i> Cambiar Contrase&ntilde;a
                        </button>
                    </div>
                    <div class="col-md-5">
                        <a href="configuracion.php" class="btn-cancel">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                    </div>
                </div>
            </form>

            <div class="security-tips">
                <h5><i class="bi bi-lightbulb-fill"></i> Consejos de Seguridad</h5>
                <ul>
                    <li><strong>Usa contrase&ntilde;as &uacute;nicas:</strong> No reutilices contrase&ntilde;as de otras cuentas</li>
                    <li><strong>Cambia regularmente:</strong> Se recomienda cada 3-6 meses</li>
                    <li><strong>Nunca compartas:</strong> Tu contrase&ntilde;a es personal e intransferible</li>
                    <li><strong>Confirma el cambio:</strong> Recibir&aacute;s un email de confirmaci&oacute;n</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        function validateForm() {
            const passwordNueva = document.getElementById('password_nueva').value;
            const passwordConfirmar = document.getElementById('password_confirmar').value;

            if (passwordNueva !== passwordConfirmar) {
                alert('Las contrase&ntilde;as no coinciden. Por favor verifica.');
                return false;
            }

            if (passwordNueva.length < 6) {
                alert('La contrase&ntilde;a debe tener al menos 6 caracteres.');
                return false;
            }

            return confirm('&iquest;Est&aacute; seguro que desea cambiar su contrase&ntilde;a?');
        }
    </script>

    <?php include 'footer.php'; ?>
</body>

</html>