<?php
include_once(__DIR__ . "/../../controladores/controladorusuario.php");
$usuario = verificarSesion();
verificarRol(['4']);

// Instanciar controlador
include_once(__DIR__ . "/../../controladores/ControladorPerfil.php");
$controlador = new ControladorPerfil();

// Procesar acciones
$controlador->actualizarPerfil();
$controlador->cambiarPassword();

// Obtener datos para la vista
$mensaje = $controlador->getMensaje();
$tipo_mensaje = $controlador->getTipoMensaje();
$datosUsuario = $controlador->getDatosUsuario();



<style>
    .profile-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .profile-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        margin-bottom: 30px;
    }

    .profile-header {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        color: white;
        padding: 40px 35px;
        text-align: center;
        position: relative;
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: var(--accent-gold);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        font-weight: 700;
        color: var(--primary-color);
        border: 5px solid rgba(255, 255, 255, 0.3);
        margin-bottom: 15px;
    }

    .profile-name {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .profile-role {
        font-size: 1rem;
        opacity: 0.9;
        background: rgba(255, 255, 255, 0.2);
        padding: 8px 20px;
        border-radius: 20px;
        display: inline-block;
    }

    .card-body {
        padding: 35px;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title i {
        color: var(--accent-gold);
    }

    .form-label {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
    }

    .form-control {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px 18px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(116, 29, 45, 0.1);
    }

    .btn-save {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(116, 29, 45, 0.3);
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(116, 29, 45, 0.4);
        color: white;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .info-item {
        background: #f9fafb;
        padding: 20px;
        border-radius: 12px;
        border-left: 4px solid var(--accent-gold);
    }

    .info-label {
        font-size: 0.85rem;
        color: #6b7280;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 1.1rem;
        color: var(--text-dark);
        font-weight: 600;
    }

    .alert-custom {
        border-radius: 12px;
        border: none;
        padding: 15px 20px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    @media (max-width: 768px) {
        .profile-header {
            padding: 30px 20px;
        }

        .profile-avatar {
            width: 90px;
            height: 90px;
            font-size: 2rem;
        }

        .profile-name {
            font-size: 1.5rem;
        }

        .card-body {
            padding: 25px 20px;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="profile-container">
    <?php if ($mensaje): ?>
        <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-custom alert-dismissible fade show" role="alert">
            <i
                class="bi bi-<?php echo $tipo_mensaje == 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'; ?>"></i>
            <?php echo $mensaje; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Encabezado del Perfil -->
    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar">
                <?php echo $datosUsuario['iniciales']; ?>
            </div>
            <div class="profile-name">
                <?php echo ucwords(strtolower($datosUsuario['nombre'])); ?>
            </div>
            <div class="profile-role">
                <i class="bi bi-shield-check"></i> Administrador
            </div>
        </div>
    </div>

    <!-- Información del Usuario -->
    <div class="profile-card">
        <div class="card-body">
            <h2 class="section-title">
                <i class="bi bi-info-circle-fill"></i> Información del Usuario
            </h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Nombre Completo</div>
                    <div class="info-value">
                        <?php echo ucwords(strtolower($datosUsuario['nombre'])); ?>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Correo Electrónico</div>
                    <div class="info-value">
                        <?php echo $datosUsuario['email']; ?>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Rol</div>
                    <div class="info-value">Administrador</div>
                </div>
                <div class="info-item">
                    <div class="info-label">ID de Usuario</div>
                    <div class="info-value">#
                        <?php echo $datosUsuario['idusuario']; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Editar Perfil -->
    <div class="profile-card">
        <div class="card-body">
            <h2 class="section-title">
                <i class="bi bi-pencil-square"></i> Editar Perfil
            </h2>
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nombre" class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control" id="nombre" name="nombre"
                            value="<?php echo htmlspecialchars($datosUsuario['nombre']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="<?php echo htmlspecialchars($datosUsuario['email']); ?>" required>
                    </div>
                </div>
                <button type="submit" name="actualizar_perfil" class="btn btn-save">
                    <i class="bi bi-save"></i> Guardar Cambios
                </button>
            </form>
        </div>
    </div>

    <!-- Cambiar Contraseña -->
    <div class="profile-card">
        <div class="card-body">
            <h2 class="section-title">
                <i class="bi bi-lock-fill"></i> Cambiar Contraseña
            </h2>
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="password_actual" class="form-label">Contraseña Actual</label>
                        <input type="password" class="form-control" id="password_actual" name="password_actual"
                            required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="password_nueva" class="form-label">Nueva Contraseña</label>
                        <input type="password" class="form-control" id="password_nueva" name="password_nueva"
                            minlength="6" required>
                        <small class="text-muted">Mínimo 6 caracteres</small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="password_confirmar" class="form-label">Confirmar Contraseña</label>
                        <input type="password" class="form-control" id="password_confirmar" name="password_confirmar"
                            minlength="6" required>
                    </div>
                </div>
                <button type="submit" name="cambiar_password" class="btn btn-save">
                    <i class="bi bi-shield-lock"></i> Actualizar Contraseña
                </button>
            </form>
        </div>
    </div>
</div>

