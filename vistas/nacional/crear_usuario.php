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

require_once(__DIR__ . '/../../controladores/controladorusuario.php');
require_once(__DIR__ . '/../../controladores/controlador_distrito.php');

$controladorUsuario = new controladorusuario();
$controladorDistrito = new controlador_distrito();

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'nombre_usuario' => $_POST['nombre_usuario'],
        'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
        'idrol' => $_POST['idrol'],
        'email' => $_POST['email'],
        'nombre' => $_POST['nombre'],
        'apellido' => $_POST['apellido'],
        'iddistrito' => !empty($_POST['iddistrito']) ? $_POST['iddistrito'] : null
    ];

    $resultado = $controladorUsuario->crear($datos);
    if ($resultado) {
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Usuario creado exitosamente'];
        header('Location: listar_usuarios.php');
        exit();
    } else {
        $error = 'Error al crear el usuario';
    }
}

$distritos = $controladorDistrito->listarDistritos();

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="listar_usuarios.php">Usuarios</a></li>
                    <li class="breadcrumb-item active">Nuevo Usuario</li>
                </ol>
            </nav>
            <h1 class="fw-bold mb-2">
                <i class="bi bi-person-plus me-2 text-primary"></i>Crear Nuevo Usuario
            </h1>
        </div>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Información del Usuario</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Nombre <span class="text-danger">*</span></label>
                                <input type="text" name="nombre" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Apellido <span class="text-danger">*</span></label>
                                <input type="text" name="apellido" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre de Usuario <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="nombre_usuario" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Contraseña <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" required minlength="6">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Rol <span class="text-danger">*</span></label>
                                <select name="idrol" class="form-select" required>
                                    <option value="">-- Seleccione --</option>
                                    <option value="1">Nacional</option>
                                    <option value="2">Distrital</option>
                                    <option value="3">Usuario Registrado</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Distrito</label>
                                <select name="iddistrito" class="form-select">
                                    <option value="">-- Ninguno --</option>
                                    <?php foreach ($distritos as $d): ?>
                                        <option value="<?= $d['iddistrito'] ?>"><?= htmlspecialchars($d['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Crear Usuario
                            </button>
                            <a href="listar_usuarios.php" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Información</h6>
                    <ul class="small">
                        <li class="mb-2">El nombre de usuario debe ser único</li>
                        <li class="mb-2">La contraseña debe tener al menos 6 caracteres</li>
                        <li class="mb-2">Usuario Nacional tiene acceso total</li>
                        <li>Usuario Distrital solo ve su distrito</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

<?php // footer.php incluido por index.php ?>