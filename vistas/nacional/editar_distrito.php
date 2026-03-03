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

// Incluir helper de permisos y controlador
require_once(__DIR__ . '/includes/helper_permisos.php');
require_once(__DIR__ . '/../../controladores/controlador_distrito.php');

$controladorDistrito = new controlador_distrito();

// Obtener departamento del usuario
$iddepartamento_usuario = obtenerDepartamentoUsuario();

// Obtener ID del distrito
$idDistrito = $_GET['id'] ?? null;

if (!$idDistrito) {
    header('Location: listar_distritos.php');
    exit();
}

// Obtener datos del distrito
$distrito = $controladorDistrito->obtenerPorId($idDistrito);

if (!$distrito) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Distrito no encontrado'];
    header('Location: listar_distritos.php');
    exit();
}

// Verificar acceso al distrito
if (!esUsuarioAdmin() && ($distrito['iddepartamento'] ?? null) != $iddepartamento_usuario) {
    denegarAcceso('No tienes acceso a editar este distrito. Solo puedes editar distritos de tu departamento.', 'listar_distritos.php');
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Si no es admin, forzar el departamento actual del distrito (no permitir cambio)
    $iddepartamento = esUsuarioAdmin() ? $_POST['iddepartamento'] : $distrito['iddepartamento'];

    $datos = [
        'nombre' => trim($_POST['nombre']),
        'iddepartamento' => $iddepartamento,
        'responsable_idusuario' => !empty($_POST['responsable']) ? $_POST['responsable'] : null
    ];

    $resultado = $controladorDistrito->actualizar($idDistrito, $datos);

    if ($resultado['success']) {
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => $resultado['message']];
        header('Location: listar_distritos.php');
        exit();
    } else {
        $error = $resultado['message'];
    }
}

// Obtener departamentos (solo el del distrito si no es admin)
if (esUsuarioAdmin()) {
    $departamentos = $controladorDistrito->obtenerDepartamentos();
} else {
    // Solo mostrar el departamento del distrito (no permitir cambio)
    $departamentos = $controladorDistrito->obtenerDepartamentos();
    $departamentos = array_filter($departamentos, fn($d) => $d['iddepartamento'] == $distrito['iddepartamento']);
}


// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="listar_distritos.php">Distritos</a></li>
                    <li class="breadcrumb-item active">Editar Distrito</li>
                </ol>
            </nav>
            <h1 class="fw-bold mb-2">
                <i class="bi bi-pencil me-2 text-warning"></i>Editar Distrito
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
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Información del Distrito</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre del Distrito <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control" required
                                value="<?= htmlspecialchars($distrito['nombre']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Departamento <span class="text-danger">*</span></label>
                            <select name="iddepartamento" class="form-select" required>
                                <option value="">-- Seleccione un departamento --</option>
                                <?php foreach ($departamentos as $dept): ?>
                                    <option value="<?= $dept['iddepartamento'] ?>"
                                        <?= ($distrito['iddepartamento'] == $dept['iddepartamento']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($dept['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Responsable (ID Usuario)</label>
                            <input type="number" name="responsable" class="form-control"
                                value="<?= $distrito['responsable_idusuario'] ?? '' ?>">
                            <div class="form-text">ID del usuario responsable del distrito</div>
                        </div>

                        <hr>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning text-white">
                                <i class="bi bi-save me-2"></i>Actualizar Distrito
                            </button>
                            <a href="listar_distritos.php" class="btn btn-outline-secondary">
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
                    <h6 class="mb-0 fw-bold">Estadísticas</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Total de Personas</small>
                        <h4 class="mb-0 fw-bold text-primary"><?= $distrito['total_personas'] ?? 0 ?></h4>
                    </div>
                    <div>
                        <small class="text-muted">Total de Usuarios</small>
                        <h4 class="mb-0 fw-bold text-success"><?= $distrito['total_usuarios'] ?? 0 ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php // footer.php incluido por index.php ?>