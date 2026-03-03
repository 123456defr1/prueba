<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario esté autenticado y sea administrador
if (!isset($_SESSION['idusuario']) || !isset($_SESSION['idrol'])) {
    header('Location: ../../index.php');
    exit;
}

// Solo administradores (4) y nacionales (1) pueden acceder
if (!in_array($_SESSION['idrol'], [1, 4])) {
    header('Location: ../../index.php');
    exit;
}

require_once __DIR__ . '/../../controladores/controlador_dormitorio.php';
require_once __DIR__ . '/../../controladores/controlador_campamento.php';

$controlador = new ControladorDormitorio();
$controladorCampamento = new controlador_campamento();

// Procesar acciones
$mensaje = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        switch ($_POST['accion']) {
            case 'crear':
                $resultado = $controlador->crear($_POST);
                if (isset($resultado['success'])) {
                    $mensaje = $resultado['mensaje'];
                    $tipo_mensaje = 'success';
                } else {
                    $mensaje = $resultado['error'];
                    $tipo_mensaje = 'danger';
                }
                break;

            case 'editar':
                $resultado = $controlador->actualizar($_POST['iddormitorio'], $_POST);
                if (isset($resultado['success'])) {
                    $mensaje = $resultado['mensaje'];
                    $tipo_mensaje = 'success';
                } else {
                    $mensaje = $resultado['error'];
                    $tipo_mensaje = 'danger';
                }
                break;

            case 'eliminar':
                $resultado = $controlador->eliminar($_POST['iddormitorio']);
                if (isset($resultado['success'])) {
                    $mensaje = $resultado['mensaje'];
                    $tipo_mensaje = 'success';
                } else {
                    $mensaje = $resultado['error'];
                    $tipo_mensaje = 'danger';
                }
                break;
        }
    }
}

// Obtener campamentos activos
$campamentos = $controladorCampamento->listarCampamentos();
$filtro_actividad = $_GET['idactividad'] ?? '';

// Obtener dormitorios
if ($filtro_actividad) {
    $dormitorios = $controlador->obtenerPorActividad($filtro_actividad);
} else {
    $dormitorios = $controlador->obtenerTodos();
}

?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-0"><i class="bi bi-house-door me-2"></i>Gestión de Dormitorios</h2>
                    <p class="text-muted">Administra los dormitorios para cada campamento</p>
                </div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNuevoDormitorio">
                    <i class="bi bi-plus-circle me-2"></i>Nuevo Dormitorio
                </button>
            </div>
        </div>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show" role="alert">
            <i class="bi bi-<?= $tipo_mensaje === 'success' ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
            <?= htmlspecialchars($mensaje) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Filtros -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <input type="hidden" name="url" value="dormitorios">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Filtrar por Campamento</label>
                    <select name="idactividad" class="form-select" onchange="this.form.submit()">
                        <option value="">Todos los campamentos</option>
                        <?php foreach ($campamentos as $camp): ?>
                            <option value="<?= $camp['idactividad'] ?>" <?= $filtro_actividad == $camp['idactividad'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($camp['nombre']) ?> - <?= $camp['estado'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php if ($filtro_actividad): ?>
                    <div class="col-md-2">
                        <a href="?url=dormitorios" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-x-circle me-1"></i>Limpiar
                        </a>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Lista de Dormitorios -->
    <div class="row g-4">
        <?php if (empty($dormitorios)): ?>
            <div class="col-12">
                <div class="alert alert-info text-center py-5">
                    <i class="bi bi-info-circle" style="font-size: 3rem;"></i>
                    <h5 class="mt-3">No hay dormitorios registrados</h5>
                    <p class="text-muted">Comienza creando un nuevo dormitorio</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($dormitorios as $dorm): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm hover-card">
                        <div class="card-header bg-primary bg-opacity-10 border-0 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-primary">
                                <i class="bi bi-door-closed me-2"></i><?= htmlspecialchars($dorm['nombre']) ?>
                            </h5>
                            <span class="badge bg-<?= $dorm['genero_permitido'] === 'Masculino' ? 'info' : ($dorm['genero_permitido'] === 'Femenino' ? 'danger' : 'secondary') ?>">
                                <?= $dorm['genero_permitido'] ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <small class="text-muted d-block">Campamento</small>
                                <strong><?= htmlspecialchars($dorm['nombre_actividad'] ?? 'N/A') ?></strong>
                            </div>

                            <div class="row mb-3">
                                <div class="col-6">
                                    <div class="text-center p-2 bg-light rounded">
                                        <i class="bi bi-people text-primary d-block mb-1" style="font-size: 1.5rem;"></i>
                                        <small class="text-muted d-block">Capacidad</small>
                                        <strong class="text-primary"><?= $dorm['capacidad'] ?? 'N/A' ?></strong>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center p-2 bg-light rounded">
                                        <i class="bi bi-person-check text-success d-block mb-1" style="font-size: 1.5rem;"></i>
                                        <small class="text-muted d-block">Ocupados</small>
                                        <strong class="text-success"><?= $dorm['ocupados'] ?? 0 ?></strong>
                                    </div>
                                </div>
                            </div>

                            <?php 
                            $capacidad = $dorm['capacidad'] ?? 1;
                            $ocupados = $dorm['ocupados'] ?? 0;
                            $porcentaje = ($ocupados / $capacidad) * 100;
                            ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="text-muted">Ocupación</small>
                                    <small class="fw-bold"><?= round($porcentaje, 1) ?>%</small>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-<?= $porcentaje >= 90 ? 'danger' : ($porcentaje >= 70 ? 'warning' : 'success') ?>" 
                                         style="width: <?= $porcentaje ?>%"></div>
                                </div>
                                <small class="text-muted"><?= $dorm['disponibles'] ?? 0 ?> espacios disponibles</small>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 d-flex gap-2">
                            <button class="btn btn-sm btn-outline-primary flex-fill" 
                                    onclick="editarDormitorio(<?= htmlspecialchars(json_encode($dorm)) ?>)">
                                <i class="bi bi-pencil me-1"></i>Editar
                            </button>
                            <button class="btn btn-sm btn-outline-danger" 
                                    onclick="confirmarEliminar(<?= $dorm['iddormitorio'] ?>, '<?= htmlspecialchars($dorm['nombre']) ?>')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Nuevo Dormitorio -->
<div class="modal fade" id="modalNuevoDormitorio" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="formNuevoDormitorio">
                <input type="hidden" name="accion" value="crear">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Nuevo Dormitorio</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Campamento <span class="text-danger">*</span></label>
                        <select name="idactividad" class="form-select" required>
                            <option value="">Seleccione un campamento</option>
                            <?php foreach ($campamentos as $camp): ?>
                                <option value="<?= $camp['idactividad'] ?>"><?= htmlspecialchars($camp['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre del Dormitorio <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" class="form-control" required 
                               placeholder="Ej: Dormitorio A, Cabaña 1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Capacidad <span class="text-danger">*</span></label>
                        <input type="number" name="capacidad" class="form-control" required min="1" 
                               placeholder="Número de personas">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Género Permitido</label>
                        <select name="genero_permitido" class="form-select">
                            <option value="Mixto">Mixto</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Crear Dormitorio
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar Dormitorio -->
<div class="modal fade" id="modalEditarDormitorio" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="formEditarDormitorio">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="iddormitorio" id="edit_iddormitorio">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Editar Dormitorio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre del Dormitorio <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Capacidad <span class="text-danger">*</span></label>
                        <input type="number" name="capacidad" id="edit_capacidad" class="form-control" required min="1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Género Permitido</label>
                        <select name="genero_permitido" id="edit_genero_permitido" class="form-select">
                            <option value="Mixto">Mixto</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save me-2"></i>Actualizar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Eliminar -->
<div class="modal fade" id="modalEliminarDormitorio" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="iddormitorio" id="del_iddormitorio">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2"></i>Confirmar Eliminación</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>¿Estás seguro de eliminar el dormitorio <strong id="del_nombre"></strong>?</p>
                    <p class="text-danger"><i class="bi bi-info-circle me-1"></i>Esta acción no se puede deshacer.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-2"></i>Eliminar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.hover-card {
    transition: transform 0.2s, box-shadow 0.2s;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important;
}
</style>

<script>
function editarDormitorio(dorm) {
    document.getElementById('edit_iddormitorio').value = dorm.iddormitorio;
    document.getElementById('edit_nombre').value = dorm.nombre;
    document.getElementById('edit_capacidad').value = dorm.capacidad;
    document.getElementById('edit_genero_permitido').value = dorm.genero_permitido;
    new bootstrap.Modal(document.getElementById('modalEditarDormitorio')).show();
}

function confirmarEliminar(id, nombre) {
    document.getElementById('del_iddormitorio').value = id;
    document.getElementById('del_nombre').textContent = nombre;
    new bootstrap.Modal(document.getElementById('modalEliminarDormitorio')).show();
}
</script>


