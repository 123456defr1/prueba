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

require_once(__DIR__ . '/../../controladores/controlador_agenda.php');
require_once(__DIR__ . '/../../controladores/controlador_campamento.php');
require_once __DIR__ . '/includes/helper_permisos.php';

$controladorAgenda = new controlador_agenda();
$controladorCampamento = new controlador_campamento();

// Obtener departamento del usuario nacional
$iddepartamento = obtenerDepartamentoUsuario();

// Obtener campamentos del departamento del usuario
if (!esUsuarioAdmin()) {
    $campamentos = $controladorCampamento->listarCampamentosPorDepartamento($iddepartamento);
} else {
    $campamentos = $controladorCampamento->listarCampamentos([]);
}

$idcampamento = $_GET['campamento'] ?? null;
$agenda = [];

// VALIDACIÓN DE ACCESO
if ($idcampamento && !esUsuarioAdmin()) {
    if (!$controladorCampamento->verificarAccesoCampamento($idcampamento, $iddepartamento)) {
        header("Location: agenda_campamento.php");
        exit();
    }
}

if ($idcampamento) {
    $agenda = $controladorAgenda->obtenerAgendaPorCampamento($idcampamento);
}

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-bold mb-2">
                        <i class="bi bi-calendar-week me-2 text-primary"></i>Agenda de Campamentos
                    </h1>
                    <p class="text-muted">Gestión de actividades y horarios</p>
                </div>
                <?php if ($idcampamento): ?>
                    <a href="crear_actividad.php?campamento=<?= $idcampamento ?>" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Nueva Actividad
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Selector de Campamento -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET">
                <div class="row align-items-end g-3">
                    <div class="col-md-10">
                        <label class="form-label fw-bold">Seleccionar Campamento</label>
                        <select name="campamento" class="form-select" required>
                            <option value="">-- Seleccione un campamento --</option>
                            <?php foreach ($campamentos as $camp): ?>
                                <option value="<?= $camp['idcampamento'] ?? $camp['id'] ?? '' ?>"
                                    <?= ($idcampamento == ($camp['idcampamento'] ?? $camp['id'] ?? '')) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($camp['nombre'] ?? $camp['nombre_campamento'] ?? 'Sin nombre') ?> -
                                    <?= date('d/m/Y', strtotime($camp['fecha_inicio'])) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-2"></i>Ver Agenda
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if ($idcampamento): ?>
        <?php if (!empty($agenda)): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Actividades Programadas (<?= count($agenda) ?>)</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Orden</th>
                                    <th>Título</th>
                                    <th>Fecha/Hora</th>
                                    <th>Ubicación</th>
                                    <th>Responsable</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($agenda as $act): ?>
                                    <tr>
                                        <td><span class="badge bg-secondary"><?= $act['orden'] ?? '-' ?></span></td>
                                        <td class="fw-bold"><?= htmlspecialchars($act['titulo']) ?></td>
                                        <td>
                                            <?= date('d/m/Y H:i', strtotime($act['fecha_hora'])) ?>
                                        </td>
                                        <td><?= htmlspecialchars($act['ubicacion'] ?? 'No especificada') ?></td>
                                        <td><?= htmlspecialchars($act['responsable_nombre'] ?? 'Sin asignar') ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="editar_actividad.php?id=<?= $act['idactividad_agenda'] ?>"
                                                    class="btn btn-outline-warning">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <button class="btn btn-outline-danger"
                                                    onclick="confirmarEliminar(<?= $act['idactividad_agenda'] ?>)">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">No hay actividades programadas para este campamento</p>
                    <a href="crear_actividad.php?campamento=<?= $idcampamento ?>" class="btn btn-primary mt-2">
                        <i class="bi bi-plus-circle me-2"></i>Crear Primera Actividad
                    </a>
                </div>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-calendar-event text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">Selecciona un campamento para ver y gestionar su agenda</p>
            </div>
        </div>
    <?php endif; ?>

</div>

<script>
    function confirmarEliminar(id) {
        if (confirm('¿Estás seguro de que deseas eliminar esta actividad?')) {
            window.location.href = 'eliminar_actividad.php?id=' + id;
        }
    }
</script>

<?php // footer.php incluido por index.php ?>