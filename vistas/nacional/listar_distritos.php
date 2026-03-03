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
$iddepartamento = obtenerDepartamentoUsuario();

// Obtener distritos filtrados por departamento (o todos si es admin)
if (esUsuarioAdmin()) {
    $distritos = $controladorDistrito->listar();
} else {
    if (!$iddepartamento) {
        denegarAcceso('No tienes un departamento asignado. Contacta al administrador.', 'index.php');
    }
    $distritos = $controladorDistrito->obtenerDistritosPorDepartamento($iddepartamento);
}


// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <!-- Encabezado -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-bold mb-2">
                        <i class="bi bi-map me-2 text-primary"></i>Gestión de Distritos
                    </h1>
                    <p class="text-muted">Administración de distritos a nivel nacional</p>
                </div>
                <div>
                    <a href="crear_distrito.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Nuevo Distrito
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas Rápidas -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total de Distritos</p>
                            <h2 class="mb-0 fw-bold"><?= count($distritos) ?></h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-map-fill text-primary fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Distritos Activos</p>
                            <h2 class="mb-0 fw-bold text-success"><?= count($distritos) ?></h2>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-check-circle-fill text-success fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Distritos -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Lista de Distritos</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Departamento</th>
                            <th>Personas</th>
                            <th>Usuarios</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($distritos as $distrito): ?>
                            <tr>
                                <td><?= $distrito['iddistrito'] ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($distrito['nombre']) ?></td>
                                <td><?= htmlspecialchars($distrito['departamento_nombre'] ?? 'N/A') ?></td>
                                <td><span class="badge bg-info"><?= $distrito['total_personas'] ?? '-' ?></span></td>
                                <td><span class="badge bg-primary"><?= $distrito['total_usuarios'] ?? '-' ?></span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="ver_distrito.php?id=<?= $distrito['iddistrito'] ?>"
                                            class="btn btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="editar_distrito.php?id=<?= $distrito['iddistrito'] ?>"
                                            class="btn btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="asignar_responsable_distrito.php?id=<?= $distrito['iddistrito'] ?>"
                                            class="btn btn-outline-success">
                                            <i class="bi bi-person-plus"></i>
                                        </a>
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