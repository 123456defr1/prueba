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

$controlador = new controladorusuario();
$controladorDistrito = new controlador_distrito();

$idUsuario = $_GET['id'] ?? null;

if (!$idUsuario) {
    header('Location: listar_usuarios.php');
    exit();
}

$usuario = $controlador->obtenerPorId($idUsuario);

if (!$usuario) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Usuario no encontrado'];
    header('Location: listar_usuarios.php');
    exit();
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'nombre' => $_POST['nombre'],
        'apellido' => $_POST['apellido'],
        'email' => $_POST['email'],
        'idrol' => $_POST['idrol'],
        'iddistrito' => !empty($_POST['iddistrito']) ? $_POST['iddistrito'] : null
    ];

    // Actualizar contraseña solo si se proporciona
    if (!empty($_POST['password'])) {
        $datos['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
    }

    $resultado = $controlador->actualizar($idUsuario, $datos);
    if ($resultado) {
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Usuario actualizado exitosamente'];
        header('Location: listar_usuarios.php');
        exit();
    } else {
        $error = 'Error al actualizar el usuario';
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
                    <li class="breadcrumb-item active">Editar Usuario</li>
                </ol>
            </nav>
            <h1 class="fw-bold mb-2">
                <i class="bi bi-pencil me-2 text-warning"></i>Editar Usuario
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
                        <div class="mb-3">
                            <label class="form-label fw-bold">Usuario</label>
                            <input type="text" class="form-control"
                                value="<?= htmlspecialchars($usuario['nombre_usuario']) ?>" readonly>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Nombre</label>
                                <input type="text" name="nombre" class="form-control"
                                    value="<?= htmlspecialchars($usuario['nombre'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Apellido</label>
                                <input type="text" name="apellido" class="form-control"
                                    value="<?= htmlspecialchars($usuario['apellido'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control"
                                value="<?= htmlspecialchars($usuario['email'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nueva Contraseña (dejar vacío para no cambiar)</label>
                            <input type="password" name="password" class="form-control" minlength="6">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Rol</label>
                                <select name="idrol" class="form-select">
                                    <option value="1" <?= $usuario['idrol'] == 1 ? 'selected' : '' ?>>Nacional</option>
                                    <option value="2" <?= $usuario['idrol'] == 2 ? 'selected' : '' ?>>Distrital</option>
                                    <option value="3" <?= $usuario['idrol'] == 3 ? 'selected' : '' ?>>Usuario Registrado
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Distrito</label>
                                <select name="iddistrito" class="form-select">
                                    <option value="">-- Ninguno --</option>
                                    <?php foreach ($distritos as $d): ?>
                                        <option value="<?= $d['iddistrito'] ?>" <?= ($usuario['iddistrito'] ?? null) == $d['iddistrito'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($d['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning text-white">
                                <i class="bi bi-save me-2"></i>Actualizar Usuario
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
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Información</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">ID Usuario</small>
                        <p class="mb-0 fw-bold"><?= $usuario['idusuario'] ?></p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Estado</small>
                        <p class="mb-0">
                            <span class="badge bg-<?= $usuario['activo'] ? 'success' : 'secondary' ?>">
                                <?= $usuario['activo'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php // footer.php incluido por index.php ?>