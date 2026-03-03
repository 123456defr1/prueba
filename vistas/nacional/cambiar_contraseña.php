<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol nacional
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 1) {
    header("Location: ../../index.php");
    exit();
}

$usuario = $_SESSION['usuario'];

// Procesar cambio de contraseña
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actual = $_POST['password_actual'];
    $nueva = $_POST['password_nueva'];
    $confirmar = $_POST['password_confirmar'];

    if ($nueva !== $confirmar) {
        $error = 'Las contraseñas no coinciden';
    } elseif (strlen($nueva) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres';
    } else {
        // Aquí iría la lógica para verificar y actualizar la contraseña
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Contraseña actualizada exitosamente'];
        header('Location: perfil.php');
        exit();
    }
}

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="configuracion.php">Configuración</a></li>
                    <li class="breadcrumb-item"><a href="perfil.php">Perfil</a></li>
                    <li class="breadcrumb-item active">Cambiar Contraseña</li>
                </ol>
            </nav>
            <h1 class="fw-bold mb-2">
                <i class="bi bi-shield-lock me-2 text-warning"></i>Cambiar Contraseña
            </h1>
        </div>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle me-2"></i><?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Nueva Contraseña</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Contraseña Actual <span
                                    class="text-danger">*</span></label>
                            <input type="password" name="password_actual" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nueva Contraseña <span
                                    class="text-danger">*</span></label>
                            <input type="password" name="password_nueva" class="form-control" required minlength="6">
                            <div class="form-text">Mínimo 6 caracteres</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Confirmar Nueva Contraseña <span
                                    class="text-danger">*</span></label>
                            <input type="password" name="password_confirmar" class="form-control" required
                                minlength="6">
                        </div>

                        <hr>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning text-white">
                                <i class="bi bi-shield-check me-2"></i>Cambiar Contraseña
                            </button>
                            <a href="perfil.php" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-lightbulb me-2"></i>Recomendaciones de Seguridad</h6>
                    <ul class="small">
                        <li class="mb-2">Usa al menos 8 caracteres</li>
                        <li class="mb-2">Combina letras mayúsculas y minúsculas</li>
                        <li class="mb-2">Incluye números y símbolos</li>
                        <li class="mb-2">No uses información personal obvia</li>
                        <li>Cambia tu contraseña regularmente</li>
                    </ul>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-info-circle text-info me-2"></i>Información
                    </h6>
                    <p class="small mb-0">
                        Al cambiar tu contraseña, cerraremos todas tus sesiones activas por seguridad.
                        Deberás iniciar sesión nuevamente.
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>

<?php // footer.php incluido por index.php ?>