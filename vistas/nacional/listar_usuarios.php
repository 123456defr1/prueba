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

// Incluir helpers y controladores
require_once(__DIR__ . '/includes/helper_permisos.php');
require_once(__DIR__ . '/../../controladores/controladorusuario.php');
require_once(__DIR__ . '/../../controladores/controlador_distrito.php');

$controladorUsuario = new ControladorUsuario();
$controladorDistrito = new controlador_distrito();

// Obtener departamento del usuario nacional
$iddepartamento = obtenerDepartamentoUsuario();

// Obtener todos los usuarios (para nacional con su departamento, para admin todos)
$usuarios = $controladorUsuario->listarUsuarios();

//Filter usuarios por departamento si no es admin
if (!esUsuarioAdmin() && $iddepartamento) {
    // Filtrar usuarios que pertenecen a distritos del mismo departamento
    $usuarios = array_filter($usuarios, function ($u) use ($iddepartamento, $controladorDistrito) {
        // Admin y nacional: acceso total dentro de su departamento
        if ($u['idrol'] == 4 || $u['idrol'] == 1) {
            return ($u['iddepartamento'] ?? null) == $iddepartamento;
        }
        // Distrital: verificar que su distrito pertenezca al departamento
        if ($u['idrol'] == 2 || $u['idrol'] == 3) {
            if (isset($u['distrito_id']) && $u['distrito_id']) {
                $distrito = $controladorDistrito->obtenerPorId($u['distrito_id']);
                return $distrito && ($distrito['iddepartamento'] ?? null) == $iddepartamento;
            }
        }
        return false;
    });
}

// Obtener distritos para dropdown de filtros (solo del departamento del usuario)
if (esUsuarioAdmin()) {
    $distritos = $controladorDistrito->listar();
} else {
    $distritos = $controladorDistrito->obtenerDistritosPorDepartamento($iddepartamento);
}

// Filtros adicionales from GET
$filtroRol = $_GET['rol'] ?? null;
$filtroDistrito = $_GET['distrito'] ?? null;
$filtroEstado = $_GET['estado'] ?? null;

if ($filtroRol) {
    $usuarios = array_filter($usuarios, fn($u) => $u['idrol'] == $filtroRol);
}
if ($filtroDistrito) {
    $usuarios = array_filter($usuarios, fn($u) => ($u['distrito_id'] ?? null) == $filtroDistrito);
}
if ($filtroEstado !== null) {
    $usuarios = array_filter($usuarios, fn($u) => ($u['estado'] ?? 'inactivo') == ($filtroEstado == '1' ? 'activo' : 'inactivo'));
}

// Convertir array para reindexar después de filtros
$usuarios = array_values($usuarios);

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-bold mb-2">
                        <i class="bi bi-people me-2 text-primary"></i>Gestión de Usuarios
                    </h1>
                    <p class="text-muted">Administración de usuarios del sistema</p>
                </div>
                <a href="crear_usuario.php" class="btn btn-primary">
                    <i class="bi bi-person-plus me-2"></i>Nuevo Usuario
                </a>
            </div>
        </div>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?= $_SESSION['mensaje']['tipo'] ?> alert-dismissible fade show">
            <?= $_SESSION['mensaje']['texto'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['mensaje']); ?>
    <?php endif; ?>

    <!-- Filtros -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Rol</label>
                    <select name="rol" class="form-select">
                        <option value="">Todos</option>
                        <option value="1" <?= $filtroRol == 1 ? 'selected' : '' ?>>Nacional</option>
                        <option value="2" <?= $filtroRol == 2 ? 'selected' : '' ?>>Distrital</option>
                        <option value="3" <?= $filtroRol == 3 ? 'selected' : '' ?>>Usuario Registrado</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Distrito</label>
                    <select name="distrito" class="form-select">
                        <option value="">Todos</option>
                        <?php foreach ($distritos as $d): ?>
                            <option value="<?= $d['iddistrito'] ?>" <?= $filtroDistrito == $d['iddistrito'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($d['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="1" <?= $filtroEstado === '1' ? 'selected' : '' ?>>Activos</option>
                        <option value="0" <?= $filtroEstado === '0' ? 'selected' : '' ?>>Inactivos</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search me-2"></i>Filtrar
                    </button>
                    <a href="listar_usuarios.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de Usuarios -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Usuarios Registrados (<?= count($usuarios) ?>)</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Distrito</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usr): ?>
                            <tr>
                                <td><?= $usr['idusuario'] ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($usr['nombre_usuario']) ?></td>
                                <td><?= htmlspecialchars($usr['nombre'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($usr['email'] ?? 'N/A') ?></td>
                                <td>
                                    <?php
                                    switch ($usr['idrol']) {
                                        case 1:
                                            $rolBadge = ['bg-danger', 'Nacional'];
                                            break;
                                        case 2:
                                            $rolBadge = ['bg-warning', 'Distrital'];
                                            break;
                                        case 3:
                                            $rolBadge = ['bg-info', 'Usuario'];
                                            break;
                                        default:
                                            $rolBadge = ['bg-secondary', 'Desconocido'];
                                            break;
                                    }
                                    ?>
                                    <span class="badge <?= $rolBadge[0] ?>"><?= $rolBadge[1] ?></span>
                                </td>
                                <td><?= htmlspecialchars($usr['distrito_nombre'] ?? '-') ?></td>
                                <td>
                                    <?php if ($usr['activo']): ?>
                                        <span class="badge bg-success">Activo</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="editar_usuario.php?id=<?= $usr['idusuario'] ?>"
                                            class="btn btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php if ($usr['activo']): ?>
                                            <a href="desactivar_usuario.php?id=<?= $usr['idusuario'] ?>&accion=desactivar"
                                                class="btn btn-outline-danger" onclick="return confirm('¿Desactivar usuario?')">
                                                <i class="bi bi-x-circle"></i>
                                            </a>
                                        <?php else: ?>
                                            <a href="desactivar_usuario.php?id=<?= $usr['idusuario'] ?>&accion=activar"
                                                class="btn btn-outline-success" onclick="return confirm('¿Activar usuario?')">
                                                <i class="bi bi-check-circle"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php // footer.php incluido por index.php ?>