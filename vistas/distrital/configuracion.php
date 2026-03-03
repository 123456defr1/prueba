<?php
session_start();

// Verificar autenticación y rol distrital
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header("Location: ../../index.php");
    exit();
}

$usuario = $_SESSION['usuario'];

// Incluir modelos necesarios
include_once(__DIR__ . "/../../controladores/ControladorUsuario.php");
include_once(__DIR__ . "/../../controladores/ControladorNotificaciones.php");

$controladorUsuario = new ControladorUsuario();
$controladorNotif = new ControladorNotificaciones();

$mensaje = '';
$tipo_mensaje = '';

// Procesar cambio de contraseña
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cambiar_password'])) {
    $password_actual = $_POST['password_actual'] ?? '';
    $password_nueva = $_POST['password_nueva'] ?? '';
    $password_confirmar = $_POST['password_confirmar'] ?? '';

    $errores = [];

    if (empty($password_actual)) {
        $errores[] = "Debe ingresar la contraseña actual";
    }

    if (empty($password_nueva)) {
        $errores[] = "Debe ingresar la nueva contraseña";
    } elseif (strlen($password_nueva) < 6) {
        $errores[] = "La contraseña debe tener al menos 6 caracteres";
    }

    if ($password_nueva !== $password_confirmar) {
        $errores[] = "Las contraseñas no coinciden";
    }

    if (empty($errores)) {
        // Verificar contraseña actual y cambiar
        $resultado = $controladorUsuario->cambiarPassword(
            $usuario['idusuario'],
            $password_actual,
            $password_nueva
        );

        if ($resultado) {
            $mensaje = "Contraseña actualizada exitosamente";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "La contraseña actual no es correcta";
            $tipo_mensaje = "danger";
        }
    } else {
        $mensaje = implode("<br>", $errores);
        $tipo_mensaje = "danger";
    }
}

// Procesar configuración de notificaciones
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['guardar_notificaciones'])) {
    $notif_email = isset($_POST['notif_email']) ? 1 : 0;
    $notif_sistema = isset($_POST['notif_sistema']) ? 1 : 0;

    // Aquí se guardarían las preferencias en la base de datos
    // Por ahora solo mostramos mensaje de éxito
    $mensaje = "Preferencias de notificaciones actualizadas";
    $tipo_mensaje = "success";
}

include 'header.php';
?>

<style>
    :root {
        --primary-color: #741d2d;
        --primary-light: #a02838;
        --accent-gold: #fbbf24;
        --background-gradient: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
        --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        --card-hover-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    }

    .hero-section {
        background: var(--background-gradient);
        color: white;
        padding: 2.5rem 0;
        margin: -1.5rem -1.5rem 2rem -1.5rem;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 4px 15px rgba(139, 0, 0, 0.3);
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(218, 165, 32, 0.2) 0%, transparent 70%);
        animation: pulse 3s ease-in-out infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
            opacity: 0.5;
        }

        50% {
            transform: scale(1.1);
            opacity: 0.8;
        }
    }

    .hero-icon {
        font-size: 3rem;
        color: var(--accent-gold);
        margin-bottom: 1rem;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    .card {
        border: 1px solid rgba(218, 165, 32, 0.2);
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
    }

    .card:hover {
        box-shadow: var(--card-hover-shadow);
    }

    .card-header {
        background: linear-gradient(90deg, var(--primary-color), var(--primary-light)) !important;
        color: white !important;
        border-bottom: 2px solid var(--accent-gold);
    }

    .btn-primary {
        background: var(--background-gradient);
        border: 1px solid var(--accent-gold);
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(139, 0, 0, 0.3);
    }

    .breadcrumb-item a {
        color: var(--primary-color);
        text-decoration: none;
    }

    .breadcrumb-item a:hover {
        color: var(--accent-gold);
    }

    .badge.bg-primary {
        background: var(--background-gradient) !important;
    }
</style>

<div class="container-fluid px-4">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Configuración</li>
        </ol>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container-fluid">
            <div class="hero-icon">
                <i class="bi bi-gear"></i>
            </div>
            <h1 class="fw-bold mb-2">Configuración</h1>
            <p class="mb-0 opacity-90">Administra las preferencias de tu cuenta</p>
        </div>
    </div>

    <!-- Mensajes -->
    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show" role="alert">
            <?= $mensaje ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">

        <!-- Columna Izquierda -->
        <div class="col-lg-8">

            <!-- Información de la Cuenta -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Información de la Cuenta</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Nombre</label>
                            <p class="fw-bold mb-0"><?= htmlspecialchars($usuario['nombre']) ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Email</label>
                            <p class="fw-bold mb-0"><?= htmlspecialchars($usuario['email']) ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Rol</label>
                            <p class="fw-bold mb-0">
                                <span class="badge bg-primary">Usuario Distrital</span>
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Estado</label>
                            <p class="fw-bold mb-0">
                                <span class="badge bg-success">Activo</span>
                            </p>
                        </div>
                    </div>
                    <hr>
                    <a href="perfil.php" class="btn btn-outline-primary">
                        <i class="bi bi-pencil me-2"></i>Editar Perfil
                    </a>
                </div>
            </div>

            <!-- Seguridad -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i>Seguridad</h5>
                </div>
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Cambiar Contraseña</h6>
                    <form method="POST" action="" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="password_actual" class="form-label">Contraseña Actual</label>
                                <input type="password" class="form-control" id="password_actual" name="password_actual"
                                    required>
                                <div class="invalid-feedback">Requerida</div>
                            </div>

                            <div class="col-md-6">
                                <label for="password_nueva" class="form-label">Nueva Contraseña</label>
                                <input type="password" class="form-control" id="password_nueva" name="password_nueva"
                                    minlength="6" required>
                                <small class="text-muted">Mínimo 6 caracteres</small>
                                <div class="invalid-feedback">Mínimo 6 caracteres</div>
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmar" class="form-label">Confirmar Nueva Contraseña</label>
                                <input type="password" class="form-control" id="password_confirmar"
                                    name="password_confirmar" required>
                                <div class="invalid-feedback">Requerida</div>
                            </div>
                        </div>

                        <hr class="my-3">

                        <button type="submit" name="cambiar_password" class="btn btn-primary">
                            <i class="bi bi-key me-2"></i>Cambiar Contraseña
                        </button>
                    </form>
                </div>
            </div>

            <!-- Notificaciones -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-bell me-2"></i>Notificaciones</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="notif_email" name="notif_email"
                                    checked>
                                <label class="form-check-label" for="notif_email">
                                    <strong>Notificaciones por Email</strong>
                                    <p class="text-muted small mb-0">Recibir notificaciones importantes por correo
                                        electrónico</p>
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="notif_sistema" name="notif_sistema"
                                    checked>
                                <label class="form-check-label" for="notif_sistema">
                                    <strong>Notificaciones del Sistema</strong>
                                    <p class="text-muted small mb-0">Mostrar notificaciones en el panel del sistema</p>
                                </label>
                            </div>
                        </div>

                        <hr class="my-3">

                        <button type="submit" name="guardar_notificaciones" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Guardar Preferencias
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Columna Derecha -->
        <div class="col-lg-4">

            <!-- Información del Distrito -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-building me-2"></i>Mi Distrito</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Departamento</label>
                        <p class="fw-bold mb-0">
                            <i class="bi bi-geo-alt me-1 text-primary"></i>
                            <?= htmlspecialchars($usuario['departamento_nombre'] ?? 'No asignado') ?>
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Distrito</label>
                        <p class="fw-bold mb-0">
                            <i class="bi bi-map me-1 text-success"></i>
                            <?= htmlspecialchars($usuario['distrito_nombre'] ?? 'No asignado') ?>
                        </p>
                    </div>

                    <hr>

                    <p class="text-muted small mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Tienes permisos de administración para este distrito
                    </p>
                </div>
            </div>

            <!-- Actividad Reciente -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Actividad</h5>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <small class="text-muted">Último acceso</small>
                        <p class="fw-bold mb-0"><?= date('d/m/Y H:i') ?></p>
                    </div>

                    <div class="mb-2">
                        <small class="text-muted">IP de acceso</small>
                        <p class="fw-bold mb-0"><?= $_SERVER['REMOTE_ADDR'] ?? 'N/A' ?></p>
                    </div>

                    <div class="mb-0">
                        <small class="text-muted">Navegador</small>
                        <p class="fw-bold mb-0">
                            <small><?= substr($_SERVER['HTTP_USER_AGENT'] ?? 'N/A', 0, 50) ?>...</small>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Ayuda -->
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-question-circle me-2 text-info"></i>¿Necesitas ayuda?
                    </h6>
                    <p class="small text-muted mb-3">
                        Si tienes problemas con tu cuenta o necesitas asistencia, consulta nuestra documentación.
                    </p>
                    <a href="documentacion.php" class="btn btn-sm btn-outline-info w-100">
                        <i class="bi bi-book me-2"></i>Ver Documentación
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Validación de formulario
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()

    // Validar que las contraseñas coincidan
    document.getElementById('password_confirmar').addEventListener('input', function () {
        const nueva = document.getElementById('password_nueva').value;
        const confirmar = this.value;

        if (nueva !== confirmar) {
            this.setCustomValidity('Las contraseñas no coinciden');
        } else {
            this.setCustomValidity('');
        }
    });
</script>

<?php include 'footer.php'; ?>