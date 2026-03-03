<?php
require_once '../../controladores/controlador_asignacion_dormitorio.php';
require_once '../../controladores/controlador_campamento.php';
require_once '../../controladores/controlador_dormitorio.php';

$controladorAsignacion = new ControladorAsignacionDormitorio();
$controladorCampamento = new controlador_campamento();
$controladorDormitorio = new ControladorDormitorio();

// Obtener campamento seleccionado
$idCampamento = $_GET['campamento'] ?? null;
// Obtener departamento del usuario
$iddepartamento = obtenerDepartamentoUsuario();

// Obtener campamentos según rol
if (esUsuarioAdmin()) {
    $campamentos = $controladorCampamento->listarCampamentos([]);
} else {
    $campamentos = $controladorCampamento->listarCampamentosPorDepartamento($iddepartamento);
}

// VALIDACIÓN DE ACCESO (si se seleccionó un campamento manualment por URL)
if ($idCampamento && !esUsuarioAdmin()) {
    $acceso = false;
    foreach ($campamentos as $c) {
        if ($c['idactividad'] == $idCampamento) {
            $acceso = true;
            break;
        }
    }
    if (!$acceso) {
        $idCampamento = null;
    }
}

// Procesar asignación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['asignar'])) {
    $idinscripcion = $_POST['idinscripcion'];
    $iddormitorio = $_POST['iddormitorio'];

    $resultado = $controladorAsignacion->crear([
        'idinscripcion' => $idinscripcion,
        'iddormitorio' => $iddormitorio
    ]);
    if (isset($resultado['success']) && $resultado['success']) {
        $mensaje = "Dormitorio asignado correctamente";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error al asignar dormitorio";
        $tipo_mensaje = "danger";
    }
}

// Obtener datos si hay campamento seleccionado
$dormitorios = [];
$sinAsignar = [];
$asignaciones = [];
$campamentoInfo = null;

if ($idCampamento) {
    $dormitorios = $controladorDormitorio->obtenerDormitoriosPorCampamento($idCampamento);
    $sinAsignar = $controladorAsignacion->obtenerSinAsignacion($idCampamento);
    $campamentoInfo = $controladorCampamento->obtenerCampamento($idCampamento);
}

// header.php incluido por index.php
?>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold mb-0">
                <i class="bi bi-house-door-fill me-2"></i>Asignación de Dormitorios
            </h2>
            <p class="text-muted">Asigna participantes a los dormitorios del campamento</p>
        </div>
    </div>

    <?php if (isset($mensaje)): ?>
        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show">
            <?= $mensaje ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Selector de Campamento -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <input type="hidden" name="url" value="asignaciones_dormitorio">
                <div class="col-md-10">
                    <label class="form-label fw-semibold">Seleccionar Campamento</label>
                    <select name="campamento" class="form-select" onchange="this.form.submit()" required>
                        <option value="">-- Seleccione un campamento --</option>
                        <?php foreach ($campamentos as $camp): ?>
                            <option value="<?= $camp['idactividad'] ?>" <?= $idCampamento == $camp['idactividad'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($camp['nombre']) ?> -
                                <?= date('d/m/Y', strtotime($camp['fecha_inicio'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <a href="index.php?url=dormitorios&campamento=<?= $idCampamento ?>"
                        class="btn btn-outline-primary w-100">
                        <i class="bi bi-building me-1"></i>Gestionar Dormitorios
                    </a>
                </div>
            </form>
        </div>
    </div>

    <?php if ($idCampamento && $campamentoInfo): ?>
        <!-- Estadísticas -->
        <div class="row mb-4">
            <?php
            $totalCapacidad = array_sum(array_column($dormitorios, 'capacidad'));
            $totalAsignados = 0;
            foreach ($dormitorios as $dorm) {
                $asig = $controladorAsignacion->obtenerPorDormitorio($dorm['iddormitorio']);
                $totalAsignados += count($asig);
            }
            $sinAsignarCount = count($sinAsignar);
            ?>
            <div class="col-md-3">
                <div class="card bg-primary text-white shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="mb-0"><?= $totalCapacidad ?></h3>
                        <p class="mb-0">Capacidad Total</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="mb-0"><?= $totalAsignados ?></h3>
                        <p class="mb-0">Asignados</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-dark shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="mb-0"><?= $sinAsignarCount ?></h3>
                        <p class="mb-0">Sin Asignar</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="mb-0"><?= $totalCapacidad - $totalAsignados ?></h3>
                        <p class="mb-0">Espacios Disponibles</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Personas sin asignar -->
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="bi bi-person-x me-2"></i>Sin Asignar (<?= $sinAsignarCount ?>)
                        </h5>
                    </div>
                    <div class="card-body" style="max-height: 600px; overflow-y: auto;">
                        <?php if (empty($sinAsignar)): ?>
                            <div class="text-center py-4">
                                <i class="bi bi-check-circle display-1 text-success"></i>
                                <h5 class="mt-3">¡Todos asignados!</h5>
                                <p class="text-muted">No hay personas pendientes de asignación.</p>
                            </div>
                        <?php else: ?>
                            <div class="list-group">
                                <?php foreach ($sinAsignar as $persona): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">
                                                    <?= htmlspecialchars($persona['nombres'] . ' ' . $persona['apellidos']) ?>
                                                </h6>
                                                <p class="mb-1 small text-muted">
                                                    <i class="bi bi-person-badge me-1"></i><?= $persona['cedula'] ?>
                                                </p>
                                                <p class="mb-1 small">
                                                    <i
                                                        class="bi bi-gender-<?= $persona['sexo'] === 'M' ? 'male' : 'female' ?> me-1"></i>
                                                    <?= $persona['sexo'] === 'M' ? 'Masculino' : 'Femenino' ?>
                                                </p>
                                                <span
                                                    class="badge bg-<?= $persona['estado_pago'] === 'pagado' ? 'success' : 'warning' ?>">
                                                    <?= ucfirst($persona['estado_pago']) ?>
                                                </span>
                                            </div>
                                            <div>
                                                <button class="btn btn-sm btn-primary"
                                                    onclick="mostrarAsignar(<?= $persona['idinscripcion'] ?>, '<?= $persona['sexo'] ?>')">
                                                    <i class="bi bi-arrow-right"></i> Asignar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Dormitorios -->
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-building me-2"></i>Dormitorios
                        </h5>
                    </div>
                    <div class="card-body" style="max-height: 600px; overflow-y: auto;">
                        <?php if (empty($dormitorios)): ?>
                            <div class="text-center py-4">
                                <i class="bi bi-exclamation-triangle display-1 text-warning"></i>
                                <h5 class="mt-3">No hay dormitorios</h5>
                                <p class="text-muted">Primero debes crear dormitorios para este campamento.</p>
                                <a href="index.php?url=dormitorios&campamento=<?= $idCampamento ?>" class="btn btn-primary">
                                    Crear Dormitorios
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="accordion" id="accordionDormitorios">
                                <?php foreach ($dormitorios as $index => $dorm): ?>
                                    <?php
                                    $asignados = $controladorAsignacion->obtenerPorDormitorio($dorm['iddormitorio']);
                                    $ocupacion = count($asignados);
                                    $porcentaje = ($dorm['capacidad'] > 0) ? ($ocupacion / $dorm['capacidad']) * 100 : 0;
                                    ?>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button <?= $index > 0 ? 'collapsed' : '' ?>" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#dorm<?= $dorm['iddormitorio'] ?>">
                                                <div class="w-100 me-2">
                                                    <strong><?= htmlspecialchars($dorm['nombre']) ?></strong>
                                                    <small class="ms-2 text-muted">
                                                        (<?= $dorm['sexo'] === 'M' ? 'Masculino' : 'Femenino' ?> -
                                                        <?= $ocupacion ?>/<?= $dorm['capacidad'] ?>)
                                                    </small>
                                                    <div class="progress mt-2" style="height: 6px;">
                                                        <div class="progress-bar bg-<?= $porcentaje < 80 ? 'success' : ($porcentaje < 100 ? 'warning' : 'danger') ?>"
                                                            style="width: <?= min($porcentaje, 100) ?>%"></div>
                                                    </div>
                                                </div>
                                            </button>
                                        </h2>
                                        <div id="dorm<?= $dorm['iddormitorio'] ?>"
                                            class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>"
                                            data-bs-parent="#accordionDormitorios">
                                            <div class="accordion-body">
                                                <?php if (empty($asignados)): ?>
                                                    <p class="text-muted text-center">No hay personas asignadas</p>
                                                <?php else: ?>
                                                    <ul class="list-unstyled">
                                                        <?php foreach ($asignados as $asig): ?>
                                                            <li class="mb-2 pb-2 border-bottom">
                                                                <div class="d-flex justify-content-between align-items-center">
                                                                    <div>
                                                                        <strong><?= htmlspecialchars($asig['nombres'] . ' ' . $asig['apellidos']) ?></strong>
                                                                        <br>
                                                                        <small class="text-muted"><?= $asig['cedula'] ?></small>
                                                                    </div>
                                                                    <button class="btn btn-sm btn-danger"
                                                                        onclick="confirmarQuitar(<?= $asig['idasignacion'] ?>)">
                                                                        <i class="bi bi-x"></i>
                                                                    </button>
                                                                </div>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            Seleccione un campamento para gestionar las asignaciones.
        </div>
    <?php endif; ?>
</div>

<!-- Modal para asignar -->
<div class="modal fade" id="modalAsignar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Asignar Dormitorio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="idinscripcion" id="idinscripcion">
                    <input type="hidden" name="sexo_persona" id="sexo_persona">
                    <div class="mb-3">
                        <label class="form-label">Seleccionar Dormitorio</label>
                        <select name="iddormitorio" id="iddormitorio" class="form-select" required>
                            <option value="">-- Seleccione --</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="asignar" class="btn btn-primary">Asignar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const dormitorios = <?= json_encode($dormitorios) ?>;
    const modalAsignar = new bootstrap.Modal(document.getElementById('modalAsignar'));

    function mostrarAsignar(idinscripcion, sexo) {
        document.getElementById('idinscripcion').value = idinscripcion;
        document.getElementById('sexo_persona').value = sexo;

        // Filtrar dormitorios por sexo
        const select = document.getElementById('iddormitorio');
        select.innerHTML = '<option value="">-- Seleccione --</option>';

        dormitorios.filter(d => d.sexo === sexo).forEach(dorm => {
            const option = document.createElement('option');
            option.value = dorm.iddormitorio;
            option.textContent = `${dorm.nombre} (Disponibles: ${dorm.capacidad - dorm.ocupados || 0})`;
            select.appendChild(option);
        });

        modalAsignar.show();
    }

    function confirmarQuitar(idasignacion) {
        if (confirm('¿Está seguro de quitar esta asignación?')) {
            window.location.href = '?url=asignaciones_dormitorio&campamento=<?= $idCampamento ?>&quitar=' + idasignacion;
        }
    }
</script>

<?php // footer.php incluido por index.php ?>