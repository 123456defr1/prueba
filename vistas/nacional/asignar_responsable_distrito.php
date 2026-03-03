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

require_once(__DIR__ . '/../../controladores/controlador_distrito.php');
require_once(__DIR__ . '/../../controladores/controladorusuario.php');

$controladorDistrito = new controlador_distrito();
$controladorUsuario = new controladorusuario();

$idDistrito = $_GET['id'] ?? null;

if (!$idDistrito) {
    header('Location: listar_distritos.php');
    exit();
}

$distrito = $controladorDistrito->obtenerPorId($idDistrito);

if (!$distrito) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Distrito no encontrado'];
    header('Location: listar_distritos.php');
    exit();
}

// Procesar asignación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idUsuario = $_POST['idusuario'];
    $resultado = $controladorDistrito->asignarResponsable($idDistrito, $idUsuario);

    if ($resultado['success']) {
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => $resultado['message']];
        header('Location: ver_distrito.php?id=' . $idDistrito);
        exit();
    } else {
        $error = $resultado['message'];
    }
}

// Obtener usuarios disponibles (rol distrital = 2)
$usuarios = $controladorUsuario->listarTodos();

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="listar_distritos.php">Distritos</a></li>
                    <li class="breadcrumb-item"><a
                            href="ver_distrito.php?id=<?= $idDistrito ?>"><?= htmlspecialchars($distrito['nombre']) ?></a>
                    </li>
                    <li class="breadcrumb-item active">Asignar Responsable</li>
                </ol>
            </nav>
            <h1 class="fw-bold mb-2">
                <i class="bi bi-person-plus me-2 text-success"></i>Asignar Responsable
            </h1>
            <p class="text-muted">Distrito: <strong><?= htmlspecialchars($distrito['nombre']) ?></strong></p>
        </div>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle me-2"></i><?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Seleccionar Usuario Responsable</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Usuario <span class="text-danger">*</span></label>
                            <select name="idusuario" class="form-select" required>
                                <option value="">-- Seleccione un usuario --</option>
                                <?php foreach ($usuarios as $usr): ?>
                                    <option value="<?= $usr['idusuario'] ?>"
                                        <?= ($distrito['responsable_idusuario'] == $usr['idusuario']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($usr['nombre'] ?? 'Usuario #' . $usr['idusuario']) ?>
                                        - Rol:
                                        <?= $usr['idrol'] == 2 ? 'Distrital' : ($usr['idrol'] == 1 ? 'Nacional' : 'Usuario') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Seleccione el usuario que será responsable del distrito</div>
                        </div>

                        <hr>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle me-2"></i>Asignar Responsable
                            </button>
                            <a href="ver_distrito.php?id=<?= $idDistrito ?>" class="btn btn-outline-secondary">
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
                    <p class="small mb-2">El responsable del distrito tendrá acceso a:</p>
                    <ul class="small">
                        <li>Gestionar campamentos del distrito</li>
                        <li>Ver inscripciones del distrito</li>
                        <li>Generar reportes del distrito</li>
                        <li>Administrar códigos de pago</li>
                    </ul>
                    <?php if ($distrito['responsable_idusuario']): ?>
                        <div class="alert alert-info small mb-0 mt-3">
                            <i class="bi bi-info-circle me-2"></i>
                            Actualmente asignado: Usuario #<?= $distrito['responsable_idusuario'] ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>

<?php // footer.php incluido por index.php ?>