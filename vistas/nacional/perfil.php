<?php
// header.php incluido por index.php
include_once(__DIR__ . "/../../controladores/controladorusuario.php");

// Verificar sesión y rol nacional
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 1) {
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

// Procesar actualización de perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar_perfil'])) {
    try {
        // El email NO se puede cambiar desde el perfil (seguridad)
        $resultado = $controlador->editarUsuario(
            $idUsuario,
            $_POST['nombre'],
            $usuario_data['email'], // Email fijo, no se permite cambio
            '', // Sin cambio de contraseña
            $usuario_data['estado'],
            $usuario_data['idrol'],
            $usuario_data['distrito_id'] ?? null,
            $usuario_data['idiglesia'] ?? null,
            $usuario_data['iddepartamento'] ?? null
        );

        if ($resultado['status'] === 'success') {
            $mensaje = 'Perfil actualizado correctamente';
            $tipo_mensaje = 'success';
            $usuario_data = $controlador->getUsuarioPorId($idUsuario);

            // Actualizar sesión con nuevo nombre
            $_SESSION['usuario']['nombre'] = $usuario_data['nombre'];
        } else {
            $mensaje = $resultado['message'];
            $tipo_mensaje = 'danger';
        }
    } catch (Exception $e) {
        $mensaje = 'Error al actualizar: ' . $e->getMessage();
        $tipo_mensaje = 'danger';
    }
}
?>

// Incluir el header estándar (que ya inicia sesión y tiene estilos)
require_once 'header.php';

// El header ya carga el usuario en $usuario, pero por consistencia con el código existente:
$idUsuario = $_SESSION['usuario']['idusuario'] ?? $_SESSION['usuario']['id'] ?? null;
if (!$idUsuario) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Error: No se pudo obtener el ID del usuario</div></div>";
    require_once 'footer.php';
    exit();
}

// Obtener datos frescos
$usuario_data = $controlador->getUsuarioPorId($idUsuario);

// Procesar actualización si es necesario
// (El bloque POST anterior se mantiene arriba, antes del header)
?>

<style>
    /* Estilos específicos para el perfil que complementan los del header */
    :root {
        --primary-color: #741d2d;
        --accent-gold: #fbbf24;
    }

    .profile-header-card {
        background: linear-gradient(135deg, var(--primary-color), #a02838);
        border-radius: 15px;
        color: white;
        padding: 3rem 2rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(116, 29, 45, 0.2);
    }
    
    .profile-header-bg-icon {
        position: absolute;
        top: -20px;
        right: 20px;
        font-size: 15rem;
        opacity: 0.1;
        color: white;
        transform: rotate(15deg);
    }

    .avatar-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.2);
        color: white;
        font-size: 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 4px solid rgba(255, 255, 255, 0.3);
        font-weight: bold;
    }

    .info-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        transition: transform 0.2s;
        height: 100%;
    }
    
    .info-card:hover {
        transform: translateY(-5px);
    }

    .info-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        margin-bottom: 1rem;
    }

    .status-active {
        color: #198754;
        background-color: #d1e7dd;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
    }
</style>

<div class="container-fluid px-4">
    
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="my-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Mi Perfil</li>
        </ol>
    </nav>

    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show" role="alert">
            <i class="bi bi-<?= $tipo_mensaje === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?> me-2"></i>
            <?= $mensaje ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Encabezado de Perfil -->
    <div class="profile-header-card">
        <i class="bi bi-person-badge profile-header-bg-icon"></i>
        <div class="d-flex flex-column flex-md-row align-items-center gap-4 position-relative">
            <div class="avatar-circle">
                <?= strtoupper(substr($usuario_data['nombre'] ?? 'U', 0, 1)) ?>
            </div>
            <div class="text-center text-md-start">
                <h1 class="fw-bold mb-1"><?= htmlspecialchars($usuario_data['nombre'] ?? 'Usuario') ?></h1>
                <p class="mb-2 opacity-75">
                    <i class="bi bi-envelope me-2"></i><?= htmlspecialchars($usuario_data['email'] ?? '') ?>
                </p>
                <div class="d-flex gap-2 justify-content-center justify-content-md-start">
                    <span class="badge bg-warning text-dark"><i class="bi bi-shield me-1"></i>Nacional</span>
                    <?php if (($usuario_data['estado'] ?? '') === 'activo'): ?>
                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Activo</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Inactivo</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Columna Izquierda: Información -->
        <div class="col-lg-4">
            <!-- Tarjeta de Departamento -->
            <div class="card info-card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="info-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-building"></i>
                        </div>
                        <h5 class="card-title fw-bold mb-0 ms-3">Mi Departamento</h5>
                    </div>
                    
                    <div class="mb-3">
                        <label class="text-muted small text-uppercase fw-bold">Departamento Asignado</label>
                        <p class="fs-5 fw-semibold mb-0">
                            <?= htmlspecialchars($usuario_data['departamento_nombre'] ?? 'No asignado') ?>
                        </p>
                    </div>
                    
                    <?php if (!empty($usuario_data['iddepartamento'])): ?>
                        <div>
                            <label class="text-muted small text-uppercase fw-bold">ID Sistema</label>
                            <p class="fs-6 mb-0 text-secondary">#<?= htmlspecialchars($usuario_data['iddepartamento']) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tarjeta de Seguridad -->
            <div class="card info-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="info-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <h5 class="card-title fw-bold mb-0 ms-3">Seguridad</h5>
                    </div>
                    <p class="text-muted small mb-4">Mantén tu cuenta segura actualizando tu contraseña periódicamente.</p>
                    
                    <div class="d-grid gap-2">
                        <a href="cambiar_contraseña.php" class="btn btn-outline-warning text-dark fw-bold">
                            <i class="bi bi-key me-2"></i>Cambiar Contraseña
                        </a>
                        <!-- Botón de logout opcional, ya está en el header -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Columna Derecha: Formulario -->
        <div class="col-lg-8">
            <div class="card info-card">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2 text-primary"></i>Editar Información Personal</h5>
                </div>
                <div class="card-body p-4 pt-0">
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold">Nombre Completo</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                    <input type="text" name="nombre" class="form-control"
                                        value="<?= htmlspecialchars($usuario_data['nombre'] ?? '') ?>" required>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label fw-bold">Correo Electrónico</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control bg-light"
                                        value="<?= htmlspecialchars($usuario_data['email'] ?? '') ?>" 
                                        readonly disabled
                                        title="Contacte al administrador para cambiar el email">
                                    <span class="input-group-text bg-light" data-bs-toggle="tooltip" title="El email no es modificable"><i class="bi bi-lock-fill text-muted"></i></span>
                                </div>
                                <div class="form-text mt-2">
                                    <i class="bi bi-info-circle me-1"></i>Por razones de seguridad, el correo electrónico no puede ser modificado directamente.
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end">
                            <button type="submit" name="actualizar_perfil" class="btn btn-primary px-4 py-2 fw-bold">
                                <i class="bi bi-check-lg me-2"></i>Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Resumen Rápido (Opcional) -->
            <div class="row g-3 mt-2">
                <div class="col-md-6">
                    <div class="card border-0 bg-primary bg-opacity-10 h-100">
                        <div class="card-body d-flex align-items-center">
                            <i class="bi bi-info-circle fs-1 text-primary me-3"></i>
                            <div>
                                <h6 class="fw-bold text-primary mb-1">Rol Nacional</h6>
                                <p class="small mb-0 text-muted">Tienes acceso privilegiado a herramientas de gestión nacional.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                     <div class="card border-0 bg-success bg-opacity-10 h-100">
                        <div class="card-body d-flex align-items-center">
                            <i class="bi bi-calendar-check fs-1 text-success me-3"></i>
                            <div>
                                <h6 class="fw-bold text-success mb-1">Gestión Activa</h6>
                                <p class="small mb-0 text-muted">Revisa el dashboard para ver las últimas inscripciones.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<?php 
require_once 'footer.php'; 
?>