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

// Si no es admin y no tiene departamento, no puede crear distritos
if (!esUsuarioAdmin() && !$iddepartamento_usuario) {
    denegarAcceso('No tienes un departamento asignado. Contacta al administrador.', 'listar_distritos.php');
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Si no es admin, forzar el departamento del usuario
    $iddepartamento = esUsuarioAdmin() ? $_POST['iddepartamento'] : $iddepartamento_usuario;

    $datos = [
        'nombre' => trim($_POST['nombre']),
        'iddepartamento' => $iddepartamento,
        'responsable_idusuario' => !empty($_POST['responsable']) ? $_POST['responsable'] : null
    ];

    $resultado = $controladorDistrito->crear($datos);

    if ($resultado['success']) {
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => $resultado['message']];
        header('Location: listar_distritos.php');
        exit();
    } else {
        $error = $resultado['message'];
    }
}

// Obtener departamentos (solo el del usuario si no es admin)
if (esUsuarioAdmin()) {
    $departamentos = $controladorDistrito->obtenerDepartamentos();
} else {
    // Solo mostrar el departamento del usuario
    $departamentos = $controladorDistrito->obtenerDepartamentos();
    $departamentos = array_filter($departamentos, fn($d) => $d['iddepartamento'] == $iddepartamento_usuario);
}


// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="listar_distritos.php">Distritos</a></li>
                    <li class="breadcrumb-item active">Nuevo Distrito</li>
                </ol>
            </nav>
            <h1 class="fw-bold mb-2">
                <i class="bi bi-plus-circle me-2 text-primary"></i>Crear Nuevo Distrito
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
                                placeholder="Ej: Distrito Central" value="<?= $_POST['nombre'] ?? '' ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Departamento <span class="text-danger">*</span></label>
                            <select name="iddepartamento" class="form-select" required>
                                <option value="">-- Seleccione un departamento --</option>
                                <?php foreach ($departamentos as $dept): ?>
                                    <option value="<?= $dept['iddepartamento'] ?>" <?= (isset($_POST['iddepartamento']) && $_POST['iddepartamento'] == $dept['iddepartamento']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($dept['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Responsable (Opcional)</label>
                            <input type="number" name="responsable" class="form-control"
                                placeholder="ID del usuario responsable" value="<?= $_POST['responsable'] ?? '' ?>">
                            <div class="form-text">Puede asignarse después desde la lista de distritos</div>
                        </div>

                        <hr>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Guardar Distrito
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
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Información</h6>
                    <ul class="small">
                        <li class="mb-2">El nombre del distrito debe ser único</li>
                        <li class="mb-2">El departamento es obligatorio</li>
                        <li class="mb-2">Puede asignar un responsable ahora o después</li>
                        <li>Los usuarios del distrito podrán ver solo los campamentos de su distrito</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

<?php // footer.php incluido por index.php ?>