<?php
include_once(__DIR__ . "/header.php");
include_once(__DIR__ . "/../../controladores/controladorusuario.php");

$usuario = verificarSesion();
verificarRol(['3']); // Solo miembros

$controlador = new ControladorUsuario();
$mensaje = '';
$tipo_mensaje = '';

// Obtener ID del usuario
$idUsuario = $usuario['idusuario'] ?? $usuario['id'] ?? null;

// Procesar cambio de contrase&ntilde;a
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_password'])) {
    $passwordActual = $_POST['password_actual'] ?? '';
    $passwordNueva = $_POST['password_nueva'] ?? '';
    $passwordConfirmar = $_POST['password_confirmar'] ?? '';

    // Validaciones
    if (empty($passwordActual) || empty($passwordNueva) || empty($passwordConfirmar)) {
        $mensaje = 'Todos los campos son obligatorios';
        $tipo_mensaje = 'danger';
    } elseif ($passwordNueva !== $passwordConfirmar) {
        $mensaje = 'Las contrase&ntilde;as nuevas no coinciden';
        $tipo_mensaje = 'danger';
    } elseif (strlen($passwordNueva) < 6) {
        $mensaje = 'La contrase&ntilde;a debe tener al menos 6 caracteres';
        $tipo_mensaje = 'danger';
    } else {
        try {
            // Verificar contrase&ntilde;a actual
            $usuario_data = $controlador->getUsuarioPorId($idUsuario);

            if ($usuario_data && password_verify($passwordActual, $usuario_data['password'])) {
                // Actualizar contrase&ntilde;a
                $resultado = $controlador->editarUsuario(
                    $idUsuario,
                    $usuario_data['nombre'],
                    $usuario_data['email'],
                    $passwordNueva, // Nueva contrase&ntilde;a
                    $usuario_data['estado'],
                    $usuario_data['idrol'],
                    $usuario_data['distrito_id'] ?? null,
                    $usuario_data['idiglesia'] ?? null
                );

                if ($resultado['status'] === 'success') {
                    $mensaje = 'Contrase&ntilde;a actualizada correctamente';
                    $tipo_mensaje = 'success';
                } else {
                    $mensaje = $resultado['message'];
                    $tipo_mensaje = 'danger';
                }
            } else {
                $mensaje = 'La contrase&ntilde;a actual es incorrecta';
                $tipo_mensaje = 'danger';
            }
        } catch (Exception $e) {
            $mensaje = 'Error al cambiar contrase&ntilde;a: ' . $e->getMessage();
            $tipo_mensaje = 'danger';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar Contrase&ntilde;a</title>

    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
            --text-dark: #1f2937;
        }

        .password-container {
            max-width: 600px;
            margin: 80px auto 60px;
            padding: 0 20px;
        }

        .password-card {
            background: white;
            border-radius: 25px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border: 3px solid var(--accent-gold);
            overflow: hidden;
        }

        .password-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            padding: 40px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .password-header::before {
            content: '🔐';
            position: absolute;
            font-size: 200px;
            opacity: 0.05;
            top: -50px;
            right: 10%;
        }

        .password-header h1 {
            margin: 0;
            font-weight: 800;
            font-size: 2rem;
            position: relative;
            z-index: 2;
        }

        .password-header p {
            margin: 10px 0 0;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        .password-body {
            padding: 40px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .password-input-wrapper {
            position: relative;
        }

        .form-control {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px 45px 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            width: 100%;
        }

        .form-control:focus {
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
            outline: none;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            font-size: 1.2rem;
            transition: color 0.3s ease;
        }

        .toggle-password:hover {
            color: var(--primary-color);
        }

        .password-requirements {
            background: #fef3c7;
            padding: 15px;
            border-radius: 12px;
            margin-top: 25px;
            border-left: 4px solid var(--accent-gold);
        }

        .password-requirements h6 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 0.9rem;
        }

        .password-requirements ul {
            margin: 0;
            padding-left: 20px;
            font-size: 0.85rem;
            color: #6b7280;
        }

        .password-requirements li {
            margin: 5px 0;
        }

        .alert-custom {
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-save {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            border: none;
            padding: 14px 40px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 1.05rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(116, 29, 45, 0.3);
            width: 100%;
        }

        .btn-save:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(116, 29, 45, 0.4);
            color: white;
        }

        .btn-cancel {
            background: white;
            color: var(--text-dark);
            border: 2px solid #e5e7eb;
            padding: 14px 40px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 1.05rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 15px;
        }

        .btn-cancel:hover {
            border-color: var(--accent-gold);
            background: #fef3c7;
            color: var(--text-dark);
        }

        .strength-meter {
            height: 8px;
            background: #e5e7eb;
            border-radius: 4px;
            margin-top: 8px;
            overflow: hidden;
        }

        .strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 4px;
        }

        .strength-weak {
            background: #ef4444;
            width: 33%;
        }

        .strength-medium {
            background: #f59e0b;
            width: 66%;
        }

        .strength-strong {
            background: #10b981;
            width: 100%;
        }
    </style>
</head>

<body>
    <div class="password-container">
        <div class="password-card">
            <div class="password-header">
                <i class="bi bi-shield-lock" style="font-size:3rem;margin-bottom:15px;"></i>
                <h1>Cambiar Contrase&ntilde;a</h1>
                <p>Actualiza tu contrase&ntilde;a de forma segura</p>
            </div>

            <div class="password-body">
                <?php if ($mensaje): ?>
                    <div class="alert alert-<?= $tipo_mensaje ?> alert-custom">
                        <i
                            class="bi bi-<?= $tipo_mensaje === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?>"></i>
                        <?= $mensaje ?>
                    </div>
                <?php endif; ?>

                <form method="POST" id="changePasswordForm">
                    <!-- Contrase&ntilde;a Actual -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-lock"></i> Contrase&ntilde;a Actual
                            <span style="color:#dc2626;">*</span>
                        </label>
                        <div class="password-input-wrapper">
                            <input type="password" name="password_actual" id="passwordActual" class="form-control"
                                placeholder="Ingresa tu contrase&ntilde;a actual" required>
                            <button type="button" class="toggle-password" onclick="togglePassword('passwordActual')">
                                <i class="bi bi-eye" id="iconActual"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Contrase&ntilde;a Nueva -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-key"></i> Nueva Contrase&ntilde;a
                            <span style="color:#dc2626;">*</span>
                        </label>
                        <div class="password-input-wrapper">
                            <input type="password" name="password_nueva" id="passwordNueva" class="form-control"
                                placeholder="M&iacute;nimo 6 caracteres" required minlength="6"
                                oninput="checkPasswordStrength()">
                            <button type="button" class="toggle-password" onclick="togglePassword('passwordNueva')">
                                <i class="bi bi-eye" id="iconNueva"></i>
                            </button>
                        </div>
                        <div class="strength-meter">
                            <div class="strength-bar" id="strengthBar"></div>
                        </div>
                        <small id="strengthText" style="color:#6b7280;font-size:0.85rem;"></small>
                    </div>

                    <!-- Confirmar Contrase&ntilde;a -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-check-circle"></i> Confirmar Nueva Contrase&ntilde;a
                            <span style="color:#dc2626;">*</span>
                        </label>
                        <div class="password-input-wrapper">
                            <input type="password" name="password_confirmar" id="passwordConfirmar" class="form-control"
                                placeholder="Repite la nueva contrase&ntilde;a" required>
                            <button type="button" class="toggle-password" onclick="togglePassword('passwordConfirmar')">
                                <i class="bi bi-eye" id="iconConfirmar"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Requisitos -->
                    <div class="password-requirements">
                        <h6><i class="bi bi-info-circle"></i> Requisitos de Seguridad</h6>
                        <ul>
                            <li>M&iacute;nimo 6 caracteres</li>
                            <li>Se recomienda usar may&uacute;sculas, min&uacute;sculas y n&uacute;meros</li>
                            <li>Evita usar informaci&oacute;n personal</li>
                        </ul>
                    </div>

                    <!-- Botones -->
                    <button type="submit" name="cambiar_password" class="btn-save">
                        <i class="bi bi-shield-check"></i> Cambiar Contrase&ntilde;a
                    </button>
                    <a href="perfil.php" class="btn-cancel">
                        <i class="bi bi-arrow-left"></i> Volver al Perfil
                    </a>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById('icon' + inputId.replace('password', ''));

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }

        function checkPasswordStrength() {
            const password = document.getElementById('passwordNueva').value;
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');

            let strength = 0;
            let text = '';

            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
            if (/\d/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;

            strengthBar.className = 'strength-bar';

            if (strength <= 2) {
                strengthBar.classList.add('strength-weak');
                text = 'D&eacute;bil';
                strengthText.style.color = '#ef4444';
            } else if (strength <= 4) {
                strengthBar.classList.add('strength-medium');
                text = 'Media';
                strengthText.style.color = '#f59e0b';
            } else {
                strengthBar.classList.add('strength-strong');
                text = 'Fuerte';
                strengthText.style.color = '#10b981';
            }

            strengthText.textContent = password.length > 0 ? 'Seguridad: ' + text : '';
        }

        // Validar que las contrase&ntilde;as coincidan antes de enviar
        document.getElementById('changePasswordForm').addEventListener('submit', function (e) {
            const nueva = document.getElementById('passwordNueva').value;
            const confirmar = document.getElementById('passwordConfirmar').value;

            if (nueva !== confirmar) {
                e.preventDefault();
                alert('Las contrase&ntilde;as no coinciden');
                return false;
            }
        });
    </script>

    <?php include 'footer.php'; ?>
</body>

</html>