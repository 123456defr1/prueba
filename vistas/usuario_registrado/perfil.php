<?php
include_once(__DIR__ . "/../usuario_registrado/header.php");
include_once(__DIR__ . "/../../controladores/controladorusuario.php");

$usuario = verificarSesion();
verificarRol(['3']); // Solo miembros

$controlador = new ControladorUsuario();
$mensaje = '';
$tipo_mensaje = '';

// Obtener datos del usuario
$idUsuario = $usuario['idusuario'] ?? $usuario['id'] ?? null;
if (!$idUsuario) {
    die('Error: No se pudo obtener el ID del usuario');
}
$usuario_data = $controlador->getUsuarioPorId($idUsuario);

// Intentar obtener datos de persona si existe
$persona_data = null;
if (isset($usuario_data['idpersona']) && $usuario_data['idpersona']) {
    try {
        include_once(__DIR__ . "/../../controladores/controladorpersona.php");
        $controladorPersona = new controlador_persona();
        $persona_data = $controladorPersona->obtenerPersonaPorId($usuario_data['idpersona']);
    } catch (Exception $e) {
        // Ignorar si no existe tabla persona
    }
}

// Procesar actualizaci&oacute;n de perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar_perfil'])) {
    try {
        // Log para debugging
        error_log("Intentando actualizar usuario ID: " . $idUsuario);
        error_log("Nuevo nombre: " . $_POST['nombre']);
        error_log("Nuevo email: " . ($_POST['email'] ?? 'N/A (readonly)'));

        // ⚠️ El email NO se puede cambiar desde el perfil (seguridad)
        $resultado = $controlador->editarUsuario(
            $idUsuario,
            $_POST['nombre'],
            $usuario_data['email'], // Email fijo, no se permite cambio
            '', // Sin cambio de contrase&ntilde;a
            $usuario_data['estado'],
            $usuario_data['idrol'],
            $usuario_data['distrito_id'] ?? null,
            $usuario_data['idiglesia'] ?? null
        );

        error_log("Resultado de editarUsuario: " . json_encode($resultado));

        if ($resultado['status'] === 'success') {
            $mensaje = 'Perfil actualizado correctamente';
            $tipo_mensaje = 'success';
            $usuario_data = $controlador->getUsuarioPorId($idUsuario);

            // Actualizar sesi&oacute;n con nuevo email
            $_SESSION['usuario']['email'] = $usuario_data['email'];
            $_SESSION['usuario']['nombre'] = $usuario_data['nombre'];
        } else {
            $mensaje = $resultado['message'];
            $tipo_mensaje = 'danger';
            error_log("Error al actualizar: " . $resultado['message']);
        }
    } catch (Exception $e) {
        $mensaje = 'Error al actualizar: ' . $e->getMessage();
        $tipo_mensaje = 'danger';
        error_log("Exception al actualizar perfil: " . $e->getMessage());
        error_log("Stack trace: " . $e->getTraceAsString());
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil</title>

    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
            --text-dark: #1f2937;
        }

        .profile-container {
            max-width: 1200px;
            margin: 80px auto 60px;
            padding: 0 20px;
        }

        .profile-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            padding: 50px;
            border-radius: 25px 25px 0 0;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .profile-header::before {
            content: '👤';
            position: absolute;
            font-size: 300px;
            opacity: 0.05;
            top: -80px;
            right: 10%;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            margin: 0 auto 20px;
            border: 5px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .profile-name {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .profile-email {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .profile-body {
            background: white;
            border-radius: 0 0 25px 25px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border: 3px solid var(--accent-gold);
            border-top: none;
        }

        .profile-content {
            padding: 40px;
        }

        .info-card {
            background: #fef3c7;
            padding: 25px;
            border-radius: 20px;
            margin-bottom: 25px;
            border-left: 5px solid var(--accent-gold);
        }

        .info-card h5 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 15px;
        }

        .info-item {
            background: white;
            padding: 15px;
            border-radius: 12px;
        }

        .info-label {
            font-size: 0.85rem;
            color: #6b7280;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .info-value {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .status-active {
            background: #d1fae5;
            color: #065f46;
        }

        .status-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .form-control {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
            outline: none;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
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
        }

        .btn-save:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(116, 29, 45, 0.4);
            color: white;
        }

        .btn-secondary-action {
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
            gap: 8px;
        }

        .btn-secondary-action:hover {
            border-color: var(--accent-gold);
            background: #fef3c7;
            color: var(--text-dark);
        }

        .btn-danger-action {
            background: white;
            color: #dc2626;
            border: 2px solid #fee2e2;
            padding: 12px 25px;
            border-radius: 20px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-danger-action:hover {
            background: #fee2e2;
            border-color: #dc2626;
            color: #dc2626;
        }

        .alert-custom {
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }
    </style>
</head>

<body>
    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar">
                <?php
                $inicial = strtoupper(substr($usuario_data['nombre'] ?? 'U', 0, 1));
                echo $inicial;
                ?>
            </div>
            <h1 class="profile-name"><?= htmlspecialchars($usuario_data['nombre'] ?? 'Usuario') ?></h1>
            <p class="profile-email"><?= htmlspecialchars($usuario_data['email'] ?? '') ?></p>
        </div>

        <div class="profile-body">
            <div class="profile-content">
                <?php if ($mensaje): ?>
                    <div class="alert alert-<?= $tipo_mensaje ?> alert-custom">
                        <i
                            class="bi bi-<?= $tipo_mensaje === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?>"></i>
                        <?= $mensaje ?>
                    </div>
                <?php endif; ?>

                <!-- Informaci&oacute;n de la Cuenta -->
                <div class="info-card">
                    <h5><i class="bi bi-shield-check"></i> Estado de la Cuenta</h5>
                    <div class="info-row">
                        <div class="info-item">
                            <div class="info-label"><i class="bi bi-toggle-on"></i> Estado</div>
                            <div class="info-value">
                                <?php if (($usuario_data['estado'] ?? '') === 'activo'): ?>
                                    <span class="status-badge status-active">✅ Activa</span>
                                <?php else: ?>
                                    <span class="status-badge status-inactive">❌ Inactiva</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label"><i class="bi bi-award"></i> Rol</div>
                            <div class="info-value">👤 Miembro</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label"><i class="bi bi-hash"></i> ID de Usuario</div>
                            <div class="info-value">#<?= $usuario_data['idusuario'] ?? '---' ?></div>
                        </div>
                    </div>
                </div>

                <!-- Informaci&oacute;n del Distrito -->
                <?php if (!empty($usuario_data['distrito_nombre']) || !empty($usuario_data['iglesia_nombre'])): ?>
                    <div class="info-card">
                        <h5><i class="bi bi-geo-alt"></i> Informaci&oacute;n del Distrito</h5>
                        <div class="info-row">
                            <?php if (!empty($usuario_data['distrito_nombre'])): ?>
                                <div class="info-item">
                                    <div class="info-label"><i class="bi bi-map"></i> Distrito Asignado</div>
                                    <div class="info-value">
                                        <?= htmlspecialchars($usuario_data['distrito_nombre']) ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($usuario_data['iglesia_nombre'])): ?>
                                <div class="info-item">
                                    <div class="info-label"><i class="bi bi-building"></i> Iglesia</div>
                                    <div class="info-value">
                                        <?= htmlspecialchars($usuario_data['iglesia_nombre']) ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Formulario de Edici&oacute;n -->
                <div class="info-card">
                    <h5><i class="bi bi-person-circle"></i> Informaci&oacute;n Personal</h5>
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="bi bi-person"></i> Nombre Completo
                                </label>
                                <input type="text" name="nombre" class="form-control"
                                    value="<?= htmlspecialchars($usuario_data['nombre'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="bi bi-envelope"></i> Correo Electr&oacute;nico
                                    <span class="badge bg-secondary ms-2" style="font-size: 0.7rem;">🔒 No
                                        editable</span>
                                </label>
                                <input type="email" name="email" class="form-control"
                                    value="<?= htmlspecialchars($usuario_data['email'] ?? '') ?>" readonly disabled
                                    style="background-color: #f3f4f6; cursor: not-allowed;"
                                    title="El email no puede cambiarse por razones de seguridad">
                                <small class="text-muted d-block mt-1">
                                    <i class="bi bi-info-circle"></i> El correo electr&oacute;nico no puede modificarse por
                                    seguridad
                                </small>
                            </div>
                        </div>
                        <div class="text-end mt-4">
                            <button type="submit" name="actualizar_perfil" class="btn-save">
                                <i class="bi bi-save"></i> Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>

                <?php if ($persona_data): ?>
                    <!-- Informaci&oacute;n Adicional -->
                    <div class="info-card">
                        <h5><i class="bi bi-info-circle"></i> Informaci&oacute;n Adicional</h5>
                        <div class="info-row">
                            <div class="info-item">
                                <div class="info-label"><i class="bi bi-gender-ambiguous"></i> G&eacute;nero</div>
                                <div class="info-value">
                                    <?= htmlspecialchars($persona_data['genero'] ?? 'No especificado') ?>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-label"><i class="bi bi-calendar"></i> Edad</div>
                                <div class="info-value"><?= $persona_data['edad'] ?? '---' ?> a&ntilde;os</div>
                            </div>
                            <?php if (!empty($persona_data['fecha_nacimiento'])): ?>
                                <div class="info-item">
                                    <div class="info-label"><i class="bi bi-cake"></i> Fecha de Nacimiento</div>
                                    <div class="info-value"><?= date('d/m/Y', strtotime($persona_data['fecha_nacimiento'])) ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($persona_data['talla'])): ?>
                                <div class="info-item">
                                    <div class="info-label"><i class="bi bi-person-badge"></i> Talla de Camisa</div>
                                    <div class="info-value"><?= htmlspecialchars($persona_data['talla']) ?></div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="alert alert-info mt-3 mb-0" style="border-radius:12px;">
                            <small>
                                <i class="bi bi-info-circle me-2"></i>
                                Para actualizar informaci&oacute;n adicional, contacta con tu administrador de distrito
                            </small>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Acciones -->
                <div class="actions-grid">
                    <a href="cambiar_password.php" class="btn-secondary-action">
                        <i class="bi bi-key"></i> Cambiar Contrase&ntilde;a
                    </a>
                    <a href="<?= BASE_URL ?>logout.php" class="btn-danger-action">
                        <i class="bi bi-box-arrow-right"></i> Cerrar Sesi&oacute;n
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>

</html>