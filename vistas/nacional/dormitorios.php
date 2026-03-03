<?php
require_once '../../controladores/controlador_dormitorio.php';
require_once '../../controladores/controlador_campamento.php';
require_once __DIR__ . '/includes/helper_permisos.php';

$controladorDormitorio = new ControladorDormitorio();
$controladorCampamento = new controlador_campamento();

// Obtener departamento del usuario
$iddepartamento = obtenerDepartamentoUsuario();

// Obtener campamento seleccionado
$idCampamento = $_GET['campamento'] ?? null;

// VALIDACIÓN DE ACCESO
if ($idCampamento && !esUsuarioAdmin()) {
    if (!$controladorCampamento->verificarAccesoCampamento($idCampamento, $iddepartamento)) {
        // Redirigir o mostrar error
        $idCampamento = null; // Anular selección inválida
        $mensaje = "No tienes acceso a este campamento";
        $tipo_mensaje = "danger";
    }
}

// Obtener campamentos del departamento del usuario
if (!esUsuarioAdmin()) {
    $campamentos = $controladorCampamento->listarCampamentosPorDepartamento($iddepartamento);
} else {
    $campamentos = $controladorCampamento->listarCampamentos([]);
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['crear'])) {
        $datos = [
            'nombre' => $_POST['nombre'],
            'capacidad' => $_POST['capacidad'],
            'sexo' => $_POST['sexo'],
            'idactividad' => $_POST['idactividad']
        ];

        if ($controladorDormitorio->crearDormitorio($datos)) {
            $mensaje = "Dormitorio creado correctamente";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "Error al crear dormitorio";
            $tipo_mensaje = "danger";
        }
    } elseif (isset($_POST['editar'])) {
        $datos = [
            'nombre' => $_POST['nombre'],
            'capacidad' => $_POST['capacidad'],
            'sexo' => $_POST['sexo']
        ];

        if ($controladorDormitorio->actualizarDormitorio($_POST['iddormitorio'], $datos)) {
            $mensaje = "Dormitorio actualizado correctamente";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "Error al actualizar dormitorio";
            $tipo_mensaje = "danger";
        }
    }
}

// Eliminar dormitorio
if (isset($_GET['eliminar'])) {
    if ($controladorDormitorio->eliminarDormitorio($_GET['eliminar'])) {
        $mensaje = "Dormitorio eliminado correctamente";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error al eliminar dormitorio. Puede tener personas asignadas.";
        $tipo_mensaje = "danger";
    }
}

// Obtener dormitorios si hay campamento seleccionado
$dormitorios = [];
$campamentoInfo = null;
if ($idCampamento) {
    $dormitorios = $controladorDormitorio->obtenerDormitoriosPorCampamento($idCampamento);
    $campamentoInfo = $controladorCampamento->obtenerCampamento($idCampamento);
}

// header.php incluido por index.php
?>

<style>
    :root {
        --primary-red: #741d2d;
        --primary-light: #a02838;
        --accent-gold: #fbbf24;
    }

    .hero-section {
        background: linear-gradient(135deg, var(--primary-red) 0%, var(--primary-light) 100%);
        color: white;
        padding: 2.5rem 0;
        margin: -1.5rem -1.5rem 2rem -1.5rem;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 4px 15px rgba(116, 29, 45, 0.3);
    }

    .hero-icon {
        font-size: 3rem;
        color: var(--accent-gold);
        margin-bottom: 1rem;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    .bg-pink {
        background-color: #ec4899 !important;
    }
</style>


<!-- Hero Section -->
<div class="hero-section mb-4">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="hero-icon">
                    <i class="bi bi-building-fill"></i>
                </div>
                <h1 class="display-5 fw-bold mb-2">
                    Gestión de Dormitorios
                </h1>
                <p class="lead mb-0 opacity-90">
                    Administra los dormitorios para los campamentos
                </p>
            </div>
            <div class="col-md-4 text-end">
                <?php if ($idCampamento): ?>
                    <button class="btn btn-light btn-lg" data-bs-toggle="modal" data-bs-target="#modalCrear">
                        <i class="bi bi-plus-circle me-2"></i>Nuevo Dormitorio
                    </button>
                <?php endif; ?>
            </div>
        </div>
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
                <input type="hidden" name="url" value="dormitorios">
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
                    <a href="index.php?url=asignaciones_dormitorio&campamento=<?= $idCampamento ?>"
                        class="btn btn-outline-primary w-100">
                        <i class="bi bi-person-check me-1"></i>Asignaciones
                    </a>
                </div>
            </form>
        </div>
    </div>

    <?php if ($idCampamento && $campamentoInfo): ?>
        <!-- Info del Campamento -->
        <div class="card shadow-sm mb-4 border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i><?= htmlspecialchars($campamentoInfo['nombre']) ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <p class="mb-1"><strong>Ubicación:</strong></p>
                        <p class="text-muted"><?= htmlspecialchars($campamentoInfo['lugar'] ?? 'No especificado') ?></p>
                    </div>
                    <div class="col-md-4">
                        <p class="mb-1"><strong>Fechas:</strong></p>
                        <p class="text-muted">
                            <?= date('d/m/Y', strtotime($campamentoInfo['fecha_inicio'])) ?> -
                            <?= date('d/m/Y', strtotime($campamentoInfo['fecha_fin'])) ?>
                        </p>
                    </div>
                    <div class="col-md-4">
                        <p class="mb-1"><strong>Total Dormitorios:</strong></p>
                        <p class="text-primary fw-bold fs-5"><?= count($dormitorios) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas -->
        <?php
        $totalCapacidad = array_sum(array_column($dormitorios, 'capacidad'));
        $dormM = count(array_filter($dormitorios, fn($d) => $d['sexo'] === 'M'));
        $dormF = count(array_filter($dormitorios, fn($d) => $d['sexo'] === 'F'));
        $capacidadM = array_sum(array_map(fn($d) => $d['sexo'] === 'M' ? $d['capacidad'] : 0, $dormitorios));
        $capacidadF = array_sum(array_map(fn($d) => $d['sexo'] === 'F' ? $d['capacidad'] : 0, $dormitorios));
        ?>
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="mb-0"><?= $totalCapacidad ?></h3>
                        <p class="mb-0">Capacidad Total</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="mb-0"><?= $dormM ?> / <?= $capacidadM ?></h3>
                        <p class="mb-0">Masculinos / Capacidad</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="mb-0"><?= $dormF ?> / <?= $capacidadF ?></h3>
                        <p class="mb-0">Femeninos / Capacidad</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="mb-0"><?= count($dormitorios) ?></h3>
                        <p class="mb-0">Total Dormitorios</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de Dormitorios -->
        <?php if (empty($dormitorios)): ?>
            <div class="card shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-building display-1 text-muted"></i>
                    <h4 class="mt-3 text-muted">No hay dormitorios creados</h4>
                    <p class="text-muted">Crea el primer dormitorio para este campamento.</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrear">
                        <i class="bi bi-plus-circle me-2"></i>Crear Dormitorio
                    </button>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($dormitorios as $dorm): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-header bg-<?= $dorm['sexo'] === 'M' ? 'info' : 'danger' ?> text-white">
                                <h5 class="mb-0">
                                    <i class="bi bi-building me-2"></i>
                                    <?= htmlspecialchars($dorm['nombre']) ?>
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <span class="badge bg-<?= $dorm['sexo'] === 'M' ? 'primary' : 'pink' ?>">
                                        <i class="bi bi-gender-<?= $dorm['sexo'] === 'M' ? 'male' : 'female' ?> me-1"></i>
                                        <?= $dorm['sexo'] === 'M' ? 'Masculino' : 'Femenino' ?>
                                    </span>
                                </div>

                                <div class="row text-center mb-3">
                                    <div class="col-6">
                                        <h4 class="text-primary mb-0"><?= $dorm['capacidad'] ?></h4>
                                        <small class="text-muted">Capacidad</small>
                                    </div>
                                    <div class="col-6">
                                        <h4 class="text-success mb-0"><?= $dorm['ocupados'] ?? 0 ?></h4>
                                        <small class="text-muted">Ocupados</small>
                                    </div>
                                </div>

                                <?php
                                $ocupados = $dorm['ocupados'] ?? 0;
                                $porcentaje = ($dorm['capacidad'] > 0) ? ($ocupados / $dorm['capacidad']) * 100 : 0;
                                ?>
                                <div class="progress mb-3" style="height: 20px;">
                                    <div class="progress-bar bg-<?= $porcentaje < 80 ? 'success' : ($porcentaje < 100 ? 'warning' : 'danger') ?>"
                                        style="width: <?= min($porcentaje, 100) ?>%">
                                        <?= round($porcentaje) ?>%
                                    </div>
                                </div>

                                <p class="text-muted small mb-0">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Disponibles: <strong><?= max(0, $dorm['capacidad'] - $ocupados) ?></strong>
                                </p>
                            </div>
                            <div class="card-footer bg-light">
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-outline-warning flex-fill"
                                        onclick="editarDormitorio(<?= htmlspecialchars(json_encode($dorm)) ?>)">
                                        <i class="bi bi-pencil"></i> Editar
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger flex-fill"
                                        onclick="confirmarEliminar(<?= $dorm['iddormitorio'] ?>)">
                                        <i class="bi bi-trash"></i> Eliminar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            Seleccione un campamento para gestionar sus dormitorios.
        </div>
    <?php endif; ?>

    <!-- Modal Crear -->
    <div class="modal fade" id="modalCrear" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="bi bi-plus-circle me-2"></i>Nuevo Dormitorio
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="idactividad" value="<?= $idCampamento ?>">

                        <div class="mb-3">
                            <label class="form-label">Nombre del Dormitorio *</label>
                            <input type="text" name="nombre" class="form-control" required
                                placeholder="Ej: Dormitorio A, Cabaña 1, etc.">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Capacidad *</label>
                            <input type="number" name="capacidad" class="form-control" required min="1"
                                placeholder="Número de personas">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sexo *</label>
                            <select name="sexo" class="form-select" required>
                                <option value="">-- Seleccione --</option>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" name="crear" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Crear Dormitorio
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Editar -->
    <div class="modal fade" id="modalEditar" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title">
                            <i class="bi bi-pencil me-2"></i>Editar Dormitorio
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="iddormitorio" id="edit_iddormitorio">

                        <div class="mb-3">
                            <label class="form-label">Nombre del Dormitorio *</label>
                            <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Capacidad *</label>
                            <input type="number" name="capacidad" id="edit_capacidad" class="form-control" required
                                min="1">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sexo *</label>
                            <select name="sexo" id="edit_sexo" class="form-select" required>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" name="editar" class="btn btn-warning">
                            <i class="bi bi-save me-1"></i>Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const modalEditar = new bootstrap.Modal(document.getElementById('modalEditar'));

        function editarDormitorio(dorm) {
            document.getElementById('edit_iddormitorio').value = dorm.iddormitorio;
            document.getElementById('edit_nombre').value = dorm.nombre;
            document.getElementById('edit_capacidad').value = dorm.capacidad;
            document.getElementById('edit_sexo').value = dorm.sexo;
            modalEditar.show();
        }

        function confirmarEliminar(iddormitorio) {
            if (confirm('¿Está seguro de eliminar este dormitorio?\n\nNota: No se puede eliminar si tiene personas asignadas.')) {
                window.location.href = '?url=dormitorios&campamento=<?= $idCampamento ?>&eliminar=' + iddormitorio;
            }
        }
    </script>

    <?php // footer.php incluido por index.php ?>