<?php
include_once(__DIR__ . "/header.php");
include_once(__DIR__ . "/../../controladores/controladorusuario.php");

// Verificar sesión y rol distrital
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header("Location: ../../index.php");
    exit();
}

$controlador = new ControladorUsuario();
$mensaje = '';
$tipo_mensaje = '';

// Obtener datos del usuario
$idUsuario = $_SESSION['usuario']['idusuario'] ?? $_SESSION['usuario']['id'] ?? null;
if (!$idUsuario) {
    die('Error: No se pudo obtener el ID del usuario');
}
$usuario_data = $controlador->getUsuarioPorId($idUsuario);

// Procesar cambio de contraseña
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_password'])) {
    $password_actual = $_POST['password_actual'] ?? '';
    $password_nueva = $_POST['password_nueva'] ?? '';
    $password_confirmar = $_POST['password_confirmar'] ?? '';

    // Validaciones
    if (empty($password_actual) || empty($password_nueva) || empty($password_confirmar)) {
        $mensaje = 'Todos los campos son obligatorios';
        $tipo_mensaje = 'danger';
    } elseif (strlen($password_nueva) < 8) {
        $mensaje = 'La nueva contraseña debe tener al menos 8 caracteres';
        $tipo_mensaje = 'danger';
    } elseif ($password_nueva !== $password_confirmar) {
        $mensaje = 'Las contraseñas nuevas no coinciden';
        $tipo_mensaje = 'danger';
    } else {
        // Verificar contraseña actual
        if (password_verify($password_actual, $usuario_data['PASSWORD'])) {
            try {
                // Actualizar con nueva contraseña
                $resultado = $controlador->editarUsuario(
                    $idUsuario,
                    $usuario_data['nombre'],
                    $usuario_data['email'],
                    $password_nueva, // Nueva contraseña
                    $usuario_data['estado'],
                    $usuario_data['idrol'],
                    $usuario_data['distrito_id'] ?? null,
                    $usuario_data['idiglesia'] ?? null
                );

                if ($resultado['status'] === 'success') {
                    $mensaje = '✅ Contraseña actualizada correctamente';
                    $tipo_mensaje = 'success';
                } else {
                    $mensaje = $resultado['message'];
                    $tipo_mensaje = 'danger';
                }
            } catch (Exception $e) {
                $mensaje = 'Error al actualizar la contraseña: ' . $e->getMessage();
                $tipo_mensaje = 'danger';
            }
        } else {
            $mensaje = 'La contraseña actual no es correcta';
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
    <title>Cambiar Contraseña - Panel Distrital</title>

    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
            --text-dark: #1f2937;
        }

        .password-container {
            max-width: 800px;
            margin: 100px auto 60px;
            padding: 0 20px;
        }

        .password-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            padding: 40px;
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
            right: 5%;
        }

        .password-icon {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin: 0 auto 20px;
            border: 5px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .password-title {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .password-subtitle {
            opacity: 0.9;
            font-size: 1rem;
        }

        .password-body {
            background: white;
            border-radius: 0 0 25px 25px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border: 3px solid var(--accent-gold);
            border-top: none;
            padding: 40px;
        }

        .form-card {
            background: #fef3c7;
            padding: 30px;
            border-radius: 20px;
            border-left: 5px solid var(--accent-gold);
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

        .form-control {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            width: 100%;
        }

        .form-control:focus {
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
            outline: none;
        }

        .password-requirements {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-top: 15px;
            font-size: 0.85rem;
        }

        .password-requirements ul {
            margin: 10px 0 0 0;
            padding-left: 20px;
        }

        .password-requirements li {
            color: #6b7280;
            margin: 5px 0;
        }

        .btn-save {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            border: none;
            padding: 14px 35px;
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
            padding: 12px 25px;
            border-radius: 20px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            margin-top: 10px;
        }

        .btn-cancel:hover {
            border-color: var(--accent-gold);
            background: #fef3c7;
            color: var(--text-dark);
        }

        .alert-custom {
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .password-header {
                padding: 30px 20px;
            }

            .password-icon {
                width: 80px;
                height: 80px;
                font-size: 2.5rem;
            }

            .password-title {
                font-size: 1.5rem;
            }

            .password-body {
                padding: 20px;
            }

            .form-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="password-container">
        <div class="password-header">
            <div class="password-icon">
                🔑
            </div>
            <h1 class="password-title">Cambiar Contraseña</h1>
            <p class="password-subtitle">Actualiza tu contraseña de acceso al sistema</p>
        </div>

        <div class="password-body">
            <?php if ($mensaje): ?>
                <div class="alert alert-<?= $tipo_mensaje ?> alert-custom">
                    <i
                        class="bi bi-<?= $tipo_mensaje === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?>"></i>
                    <?= $mensaje ?>
                </div>
            <?php endif; ?>

            <div class="form-card">
                <h5 style="color: var(--primary-color); font-weight: 700; margin-bottom: 20px;">
                    <i class="bi bi-shield-lock"></i> Seguridad de la Cuenta
                </h5>

                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-lock"></i> Contraseña Actual
                        </label>
                        <input type="password" name="password_actual" class="form-control"
                            placeholder="Ingresa tu contraseña actual" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-key"></i> Nueva Contraseña
                        </label>
                        <input type="password" name="password_nueva" class="form-control"
                            placeholder="Ingresa tu nueva contraseña" required minlength="8">
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-key-fill"></i> Confirmar Nueva Contraseña
                        </label>
                        <input type="password" name="password_confirmar" class="form-control"
                            placeholder="Confirma tu nueva contraseña" required minlength="8">
                    </div>

                    <div class="password-requirements">
                        <strong><i class="bi bi-info-circle"></i> Requisitos de la contraseña:</strong>
                        <ul>
                            <li>Mínimo 8 caracteres</li>
                            <li>Se recomienda usar una combinación de letras, números y símbolos</li>
                            <li>Evita usar información personal obvia</li>
                        </ul>
                    </div>

                    <button type="submit" name="cambiar_password" class="btn-save">
                        <i class="bi bi-check-circle"></i> Actualizar Contraseña
                    </button>

                    <a href="perfil.php" class="btn-cancel">
                        <i class="bi bi-arrow-left"></i> Volver al Perfil
                    </a>
                </form>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>

</html>