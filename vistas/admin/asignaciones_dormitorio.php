<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario esté autenticado y sea administrador o nacional
if (!isset($_SESSION['idusuario']) || !isset($_SESSION['idrol'])) {
    header('Location: ../../index.php');
    exit;
}

// Solo administradores (4) y nacionales (1) pueden acceder
if (!in_array($_SESSION['idrol'], [1, 4])) {
    header('Location: ../../index.php');
    exit;
}

require_once __DIR__ . '/../../controladores/controlador_asignacion_dormitorio.php';
require_once __DIR__ . '/../../controladores/controlador_dormitorio.php';
require_once __DIR__ . '/../../controladores/controlador_campamento.php';

$controlador = new ControladorAsignacionDormitorio();
$controladorDormitorio = new ControladorDormitorio();
$controladorCampamento = new controlador_campamento();

// Procesar acciones
$mensaje = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        switch ($_POST['accion']) {
            case 'asignar':
                $resultado = $controlador->crear($_POST);
                if (isset($resultado['success'])) {
                    $mensaje = $resultado['mensaje'];
                    $tipo_mensaje = 'success';
                } else {
                    $mensaje = $resultado['error'];
                    $tipo_mensaje = 'danger';
                }
                break;

            case 'cambiar':
                $resultado = $controlador->cambiarDormitorio($_POST['idasignacion'], $_POST['nuevo_iddormitorio']);
                if (isset($resultado['success'])) {
                    $mensaje = $resultado['mensaje'];
                    $tipo_mensaje = 'success';
                } else {
                    $mensaje = $resultado['error'];
                    $tipo_mensaje = 'danger';
                }
                break;

            case 'eliminar':
                $resultado = $controlador->eliminar($_POST['idasignacion']);
                if (isset($resultado['success'])) {
                    $mensaje = $resultado['mensaje'];
                    $tipo_mensaje = 'success';
                } else {
                    $mensaje = $resultado['error'];
                    $tipo_mensaje = 'danger';
                }
                break;

            case 'asignar_multiples':
                if (!empty($_POST['inscripciones']) && !empty($_POST['iddormitorio'])) {
                    $resultado = $controlador->asignarMultiples($_POST['iddormitorio'], $_POST['inscripciones']);
                    $mensaje = $resultado['mensaje'];
                    $tipo_mensaje = $resultado['success'] ? 'success' : 'danger';
                    if (!empty($resultado['errores'])) {
                        $mensaje .= '<br><small>' . implode('<br>', $resultado['errores']) . '</small>';
                    }
                }
                break;
        }
    }
}

// Obtener campamentos activos
$campamentos = $controladorCampamento->listarCampamentos();
$filtro_actividad = $_GET['idactividad'] ?? '';
$filtro_dormitorio = $_GET['iddormitorio'] ?? '';

// Obtener datos según filtros
$asignaciones = [];
$dormitorios = [];
$sinAsignacion = [];
$estadisticas = null;

if ($filtro_actividad) {
    $dormitorios = $controladorDormitorio->obtenerPorActividad($filtro_actividad);
    $sinAsignacion = $controlador->obtenerSinAsignacion($filtro_actividad);
    $estadisticas = $controlador->obtenerEstadisticas($filtro_actividad);
    
    if ($filtro_dormitorio) {
        $asignaciones = $controlador->obtenerPorDormitorio($filtro_dormitorio);
    } else {
        $asignaciones = $controlador->obtenerPorActividad($filtro_actividad);
    }
}


?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-0"><i class="bi bi-house-door-fill me-2"></i>Asignación de Cabañas/Dormitorios</h2>
                    <p class="text-muted">Asigna cabañas a las personas que ya pagaron su inscripción</p>
                </div>
            </div>
        </div>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-<?= $tipo_mensaje === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?> me-2"></i>
            <?= $mensaje ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Filtros -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end" id="formFiltros">
                <input type="hidden" name="url" value="asignaciones_dormitorio">
                <div class="col-md-5">
                    <label class="form-label fw-bold"><i class="bi bi-calendar-event me-1"></i>Campamento <span class="text-danger">*</span></label>
                    <select name="idactividad" class="form-select" onchange="this.form.submit()" required>
                        <option value="">Seleccione un campamento</option>
                        <?php foreach ($campamentos as $camp): ?>
                            <option value="<?= $camp['idactividad'] ?>" <?= $filtro_actividad == $camp['idactividad'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($camp['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php if ($filtro_actividad && !empty($dormitorios)): ?>
                    <div class="col-md-5">
                        <label class="form-label fw-bold"><i class="bi bi-house-door me-1"></i>Dormitorio (Opcional)</label>
                        <select name="iddormitorio" class="form-select" onchange="this.form.submit()">
                            <option value="">Todos los dormitorios</option>
                            <?php foreach ($dormitorios as $dorm): ?>
                                <option value="<?= $dorm['iddormitorio'] ?>" <?= $filtro_dormitorio == $dorm['iddormitorio'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($dorm['nombre']) ?> (<?= $dorm['ocupados'] ?>/<?= $dorm['capacidad'] ?>) - <?= $dorm['genero_permitido'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <a href="?url=asignaciones_dormitorio" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-x-circle me-1"></i>Limpiar
                        </a>
                    </div>
                <?php endif; ?>
            </form>
            
            <?php if ($filtro_actividad): ?>
            <div class="alert alert-info mt-3 mb-0 d-flex align-items-center">
                <i class="bi bi-info-circle-fill me-2 flex-shrink-0" style="font-size: 1.5rem;"></i>
                <div>
                    <strong>Filtrando personas con pago confirmado:</strong> Solo se muestran personas con estado 
                    <span class="badge bg-success">Pagada</span> o <span class="badge bg-primary">Confirmada</span> 
                    que aún no tienen cabaña asignada.
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($filtro_actividad): ?>
        <!-- Estadísticas -->
        <?php if ($estadisticas): ?>
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary bg-opacity-10 border-0 h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-house-door text-primary" style="font-size: 2rem;"></i>
                            <h3 class="mt-2 mb-0 text-primary"><?= $estadisticas['total_dormitorios'] ?></h3>
                            <small class="text-muted">Dormitorios</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success bg-opacity-10 border-0 h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-people text-success" style="font-size: 2rem;"></i>
                            <h3 class="mt-2 mb-0 text-success"><?= $estadisticas['capacidad_total'] ?></h3>
                            <small class="text-muted">Capacidad Total</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info bg-opacity-10 border-0 h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-person-check text-info" style="font-size: 2rem;"></i>
                            <h3 class="mt-2 mb-0 text-info"><?= $estadisticas['asignados'] ?></h3>
                            <small class="text-muted">Asignados</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning bg-opacity-10 border-0 h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-person-x text-warning" style="font-size: 2rem;"></i>
                            <h3 class="mt-2 mb-0 text-warning"><?= count($sinAsignacion) ?></h3>
                            <small class="text-muted">Sin Asignar</small>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Personas sin asignación -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-warning bg-opacity-10 border-0">
                        <h5 class="mb-0 text-warning">
                            <i class="bi bi-person-x me-2"></i>Personas con Pago Confirmado Sin Asignar (<?= count($sinAsignacion) ?>)
                        </h5>
                        <small class="text-muted">Solo se muestran personas que ya pagaron</small>
                    </div>
                    <div class="card-body p-0" style="max-height: 600px; overflow-y: auto;">
                        <?php if (empty($sinAsignacion)): ?>
                            <div class="p-4 text-center text-muted">
                                <i class="bi bi-check-circle" style="font-size: 3rem;"></i>
                                <p class="mt-2">Todas las personas que pagaron están asignadas</p>
                            </div>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($sinAsignacion as $persona): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1"><?= htmlspecialchars($persona['nombre']) ?></h6>
                                                <div>
                                                    <small class="text-muted">
                                                        <i class="bi bi-gender-<?= strtolower($persona['genero']) === 'masculino' ? 'male' : 'female' ?>"></i>
                                                        <?= $persona['genero'] ?>
                                                    </small>
                                                    <span class="badge bg-<?= $persona['estado_inscripcion'] === 'pagada' ? 'success' : 'primary' ?> ms-2">
                                                        <?= ucfirst($persona['estado_inscripcion']) ?>
                                                    </span>
                                                </div>
                                            </div>
                                            <button class="btn btn-sm btn-outline-primary" 
                                                    onclick="asignarPersona(<?= $persona['idinscripcion'] ?>, '<?= htmlspecialchars($persona['nombre']) ?>', '<?= $persona['genero'] ?>')">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Asignaciones -->
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary bg-opacity-10 border-0 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-primary">
                            <i class="bi bi-list-check me-2"></i>
                            <?= $filtro_dormitorio ? 'Asignaciones del Dormitorio' : 'Todas las Asignaciones' ?>
                            (<?= count($asignaciones) ?>)
                        </h5>
                        <?php if (!empty($sinAsignacion) && !empty($dormitorios)): ?>
                            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalAsignacionMasiva">
                                <i class="bi bi-people-fill me-1"></i>Asignación Masiva
                            </button>
                        <?php endif; ?>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($asignaciones)): ?>
                            <div class="p-5 text-center text-muted">
                                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                <p class="mt-2">No hay asignaciones registradas</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Persona</th>
                                            <th>Género</th>
                                            <th>Dormitorio</th>
                                            <th>Fecha Asignación</th>
                                            <th class="text-end">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($asignaciones as $asig): ?>
                                            <tr>
                                                <td>
                                                    <strong><?= htmlspecialchars($asig['nombre_persona']) ?></strong>
                                                    <?php if (!empty($asig['telefono'])): ?>
                                                        <br><small class="text-muted"><i class="bi bi-phone me-1"></i><?= $asig['telefono'] ?></small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?= $asig['genero'] === 'Masculino' ? 'info' : 'danger' ?>">
                                                        <?= $asig['genero'] ?>
                                                    </span>
                                                </td>
                                                <td><?= htmlspecialchars($asig['nombre_dormitorio']) ?></td>
                                                <td>
                                                    <small><?= date('d/m/Y H:i', strtotime($asig['fecha_asignacion'])) ?></small>
                                                </td>
                                                <td class="text-end">
                                                    <button class="btn btn-sm btn-outline-warning" 
                                                            onclick="cambiarDormitorio(<?= $asig['idasignacion'] ?>, '<?= htmlspecialchars($asig['nombre_persona']) ?>', '<?= $asig['genero'] ?>')">
                                                        <i class="bi bi-shuffle"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger" 
                                                            onclick="confirmarEliminar(<?= $asig['idasignacion'] ?>, '<?= htmlspecialchars($asig['nombre_persona']) ?>')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-info-circle" style="font-size: 3rem;"></i>
            <h5 class="mt-3">Selecciona un campamento</h5>
            <p class="text-muted">Elige un campamento para gestionar las asignaciones de dormitorios</p>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Asignar Persona -->
<div class="modal fade" id="modalAsignarPersona" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="accion" value="asignar">
                <input type="hidden" name="idinscripcion" id="asig_idinscripcion">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Asignar Dormitorio</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Persona:</label>
                        <p class="form-control-plaintext" id="asig_nombre"></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Dormitorio <span class="text-danger">*</span></label>
                        <select name="iddormitorio" id="asig_iddormitorio" class="form-select" required>
                            <option value="">Seleccione un dormitorio</option>
                        </select>
                        <small class="text-muted">Solo se muestran dormitorios con espacio disponible y género compatible</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Asignar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Cambiar Dormitorio -->
<div class="modal fade" id="modalCambiarDormitorio" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="accion" value="cambiar">
                <input type="hidden" name="idasignacion" id="cambio_idasignacion">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="bi bi-shuffle me-2"></i>Cambiar Dormitorio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Persona:</label>
                        <p class="form-control-plaintext" id="cambio_nombre"></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nuevo Dormitorio <span class="text-danger">*</span></label>
                        <select name="nuevo_iddormitorio" id="cambio_iddormitorio" class="form-select" required>
                            <option value="">Seleccione un dormitorio</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save me-2"></i>Cambiar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Eliminar -->
<div class="modal fade" id="modalEliminarAsignacion" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="idasignacion" id="del_idasignacion">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2"></i>Confirmar Eliminación</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>¿Eliminar la asignación de dormitorio para <strong id="del_nombre"></strong>?</p>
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

<!-- Modal Asignación Masiva -->
<div class="modal fade" id="modalAsignacionMasiva" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="accion" value="asignar_multiples">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="bi bi-people-fill me-2"></i>Asignación Masiva</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Dormitorio Destino <span class="text-danger">*</span></label>
                        <select name="iddormitorio" class="form-select" required>
                            <option value="">Seleccione un dormitorio</option>
                            <?php foreach ($dormitorios as $dorm): ?>
                                <?php if ($dorm['disponibles'] > 0): ?>
                                    <option value="<?= $dorm['iddormitorio'] ?>">
                                        <?= htmlspecialchars($dorm['nombre']) ?> - Disponibles: <?= $dorm['disponibles'] ?> (<?= $dorm['genero_permitido'] ?>)
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Personas a Asignar <span class="text-danger">*</span></label>
                        <div class="border rounded p-3" style="max-height: 300px; overflow-y: auto;">
                            <?php foreach ($sinAsignacion as $persona): ?>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="inscripciones[]" 
                                           value="<?= $persona['idinscripcion'] ?>" id="masa_<?= $persona['idinscripcion'] ?>">
                                    <label class="form-check-label" for="masa_<?= $persona['idinscripcion'] ?>">
                                        <?= htmlspecialchars($persona['nombre']) ?>
                                        <span class="badge bg-<?= $persona['genero'] === 'Masculino' ? 'info' : 'danger' ?> ms-2">
                                            <?= $persona['genero'] ?>
                                        </span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-2"></i>Asignar Seleccionados
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const dormitorios = <?= json_encode($dormitorios) ?>;

function asignarPersona(idinscripcion, nombre, genero) {
    document.getElementById('asig_idinscripcion').value = idinscripcion;
    document.getElementById('asig_nombre').textContent = nombre;
    
    // Filtrar dormitorios por género y capacidad
    const select = document.getElementById('asig_iddormitorio');
    select.innerHTML = '<option value="">Seleccione un dormitorio</option>';
    
    dormitorios.forEach(dorm => {
        if (dorm.disponibles > 0 && (dorm.genero_permitido === genero || dorm.genero_permitido === 'Mixto')) {
            const option = document.createElement('option');
            option.value = dorm.iddormitorio;
            option.textContent = `${dorm.nombre} - Disponibles: ${dorm.disponibles}`;
            select.appendChild(option);
        }
    });
    
    new bootstrap.Modal(document.getElementById('modalAsignarPersona')).show();
}

function cambiarDormitorio(idasignacion, nombre, genero) {
    document.getElementById('cambio_idasignacion').value = idasignacion;
    document.getElementById('cambio_nombre').textContent = nombre;
    
    // Filtrar dormitorios por género y capacidad
    const select = document.getElementById('cambio_iddormitorio');
    select.innerHTML = '<option value="">Seleccione un dormitorio</option>';
    
    dormitorios.forEach(dorm => {
        if (dorm.disponibles > 0 && (dorm.genero_permitido === genero || dorm.genero_permitido === 'Mixto')) {
            const option = document.createElement('option');
            option.value = dorm.iddormitorio;
            option.textContent = `${dorm.nombre} - Disponibles: ${dorm.disponibles}`;
            select.appendChild(option);
        }
    });
    
    new bootstrap.Modal(document.getElementById('modalCambiarDormitorio')).show();
}

function confirmarEliminar(idasignacion, nombre) {
    document.getElementById('del_idasignacion').value = idasignacion;
    document.getElementById('del_nombre').textContent = nombre;
    new bootstrap.Modal(document.getElementById('modalEliminarAsignacion')).show();
}
</script>

