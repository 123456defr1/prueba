<?php
// Cargar helpers y controladores ANTES del header
require_once '../../controladores/controlador_grupos.php';
require_once '../../controladores/controlador_actividad.php';
require_once '../../controladores/controlador_campamento.php';
require_once __DIR__ . '/includes/helper_permisos.php';

$controladorGrupos = new controlador_grupos();
$controladorActividad = new controlador_actividad();
$controladorCampamento = new controlador_campamento();

// Obtener departamento del usuario nacional
$iddepartamento = obtenerDepartamentoUsuario();

// Obtener ID de actividad desde parámetro (puede venir como 'campamento' o 'actividad')
$idactividad = $_GET['campamento'] ?? $_GET['actividad'] ?? null;

// Obtener solo campamentos del departamento del usuario
$actividades = $controladorCampamento->listarCampamentosPorDepartamento($iddepartamento);

if (!$idactividad && !empty($actividades)) {
    // Si no hay actividad seleccionada, usar la primera
    $idactividad = $actividades[0]['idactividad'];
}

// Verificar acceso al campamento seleccionado
if ($idactividad && !$controladorCampamento->verificarAccesoCampamento($idactividad, $iddepartamento)) {
    denegarAcceso('No tienes acceso a este campamento', 'index.php?url=campamentos');
}

// Obtener información de la actividad seleccionada
$actividad = null;
if ($idactividad) {
    $actividad = $controladorActividad->obtenerActividad($idactividad);
}

// Obtener grupos con sus miembros
$grupos = [];
$estadisticas = ['total_grupos' => 0, 'total_participantes' => 0, 'promedio_miembros' => 0];

if ($idactividad) {
    $grupos = $controladorGrupos->obtenerGruposConMiembros($idactividad);
    $estadisticas = $controladorGrupos->obtenerEstadisticasGrupos($idactividad);
}

// Incluir header después de procesar lógica

require_once 'header.php';
?>


    <!-- Encabezado -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-red-gold text-white border-0 shadow-lg">
                <div class="card-body p-4">
                    <h1 class="display-6 fw-bold mb-2">
                        <i class="bi bi-people-fill me-3"></i>Grupos del Campamento
                    </h1>
                    <p class="lead mb-0 opacity-90">
                        <?= $actividad ? htmlspecialchars($actividad['nombre']) : 'Selecciona un campamento' ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Selector de Actividad -->
    <?php if (count($actividades) > 1): ?>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <label class="form-label fw-bold">
                            <i class="bi bi-funnel me-2"></i>Filtrar por Campamento
                        </label>
                        <select class="form-select" id="filtroActividad" onchange="cambiarActividad(this.value)">
                            <?php foreach ($actividades as $act): ?>
                                <option value="<?= $act['idactividad'] ?>" <?= $act['idactividad'] == $idactividad ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($act['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Botones de Exportación -->
    <?php if ($idactividad && !empty($grupos)): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">
                            <i class="bi bi-download me-2 text-primary"></i>Exportar Datos
                        </h5>
                        <div class="row g-3">
                            <!-- Exportar Grupos -->
                            <div class="col-md-6">
                                <div class="export-box">
                                    <h6 class="fw-bold text-primary">
                                        <i class="bi bi-people-fill me-2"></i>Listado de Grupos con Miembros
                                    </h6>
                                    <p class="small text-muted mb-3">Exporta todos los grupos con sus respectivos miembros</p>
                                    <div class="btn-group w-100">
                                        <a href="exportar_grupos.php?actividad=<?= $idactividad ?>&formato=pdf" 
                                           class="btn btn-danger" target="_blank">
                                            <i class="bi bi-file-pdf me-2"></i>PDF
                                        </a>
                                        <a href="exportar_grupos.php?actividad=<?= $idactividad ?>&formato=excel" 
                                           class="btn btn-success">
                                            <i class="bi bi-file-excel me-2"></i>Excel
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Exportar por Distrito -->
                            <div class="col-md-6">
                                <div class="export-box">
                                    <h6 class="fw-bold text-info">
                                        <i class="bi bi-geo-alt-fill me-2"></i>Participantes por Distrito
                                    </h6>
                                    <p class="small text-muted mb-3">Agrupa participantes según su distrito de origen</p>
                                    <div class="btn-group w-100">
                                        <a href="exportar_distritos.php?actividad=<?= $idactividad ?>&formato=pdf" 
                                           class="btn btn-danger" target="_blank">
                                            <i class="bi bi-file-pdf me-2"></i>PDF
                                        </a>
                                        <a href="exportar_distritos.php?actividad=<?= $idactividad ?>&formato=excel" 
                                           class="btn btn-success">
                                            <i class="bi bi-file-excel me-2"></i>Excel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Resumen de Grupos -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary bg-opacity-10">
                <div class="card-body text-center">
                    <i class="bi bi-diagram-3 text-primary" style="font-size: 2.5rem;"></i>
                    <h3 class="mt-3 mb-0 fw-bold text-primary"><?= $estadisticas['total_grupos'] ?></h3>
                    <p class="text-muted mb-0">Grupos Totales</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success bg-opacity-10">
                <div class="card-body text-center">
                    <i class="bi bi-people text-success" style="font-size: 2.5rem;"></i>
                    <h3 class="mt-3 mb-0 fw-bold text-success"><?= $estadisticas['total_participantes'] ?></h3>
                    <p class="text-muted mb-0">Participantes</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-info bg-opacity-10">
                <div class="card-body text-center">
                    <i class="bi bi-bar-chart text-info" style="font-size: 2.5rem;"></i>
                    <h3 class="mt-3 mb-0 fw-bold text-info"><?= $estadisticas['promedio_miembros'] ?></h3>
                    <p class="text-muted mb-0">Promedio por Grupo</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Grupos -->
    <?php if (empty($grupos)): ?>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm text-center py-5">
                    <div class="card-body">
                        <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                        <h4 class="mt-3 text-muted">No hay grupos creados</h4>
                        <p class="text-muted">Aún no se han creado grupos para este campamento.</p>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($grupos as $grupo): ?>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-bold text-primary">
                                    <i class="bi bi-diagram-3-fill me-2"></i>
                                    <?= htmlspecialchars($grupo['nombre_grupo']) ?>
                                </h5>
                                <span class="badge bg-primary rounded-pill">
                                    <?= count($grupo['miembros']) ?> miembros
                                </span>
                            </div>
                            <?php if ($grupo['nombre_lider']): ?>
                                <small class="text-muted">
                                    <i class="bi bi-person-badge me-1"></i>
                                    Líder: <?= htmlspecialchars($grupo['nombre_lider']) ?>
                                </small>
                            <?php endif; ?>
                        </div>
                        <div class="card-body p-0">
                            <?php if (empty($grupo['miembros'])): ?>
                                <div class="text-center py-4 text-muted">
                                    <i class="bi bi-person-x fs-3"></i>
                                    <p class="mb-0 mt-2">Sin miembros asignados</p>
                                </div>
                            <?php else: ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach ($grupo['miembros'] as $miembro): ?>
                                        <div class="list-group-item">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle bg-primary bg-opacity-10 text-primary me-3">
                                                    <i class="bi bi-person-fill"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1 fw-bold">
                                                        <?= htmlspecialchars($miembro['nombre']) ?>
                                                    </h6>
                                                    <div class="d-flex gap-3 small text-muted">
                                                        <?php if ($miembro['genero']): ?>
                                                            <span>
                                                                <i
                                                                    class="bi bi-gender-<?= $miembro['genero'] === 'Masculino' ? 'male' : 'female' ?>"></i>
                                                                <?= $miembro['genero'] ?>
                                                            </span>
                                                        <?php endif; ?>
                                                        <?php if ($miembro['telefono']): ?>
                                                            <span>
                                                                <i class="bi bi-telephone"></i>
                                                                <?= htmlspecialchars($miembro['telefono']) ?>
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <span
                                                    class="badge bg-<?= $miembro['estado_pago'] === 'validado' ? 'success' : 'warning' ?>">
                                                    <?= ucfirst($miembro['estado_pago']) ?>
                                                </span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    .bg-gradient-red-gold {
        background: linear-gradient(135deg, #741d2d 0%, #a02838 100%);
    }

    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .export-box {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 1.5rem;
        border-radius: 10px;
        border-left: 4px solid var(--bs-primary);
        transition: all 0.3s ease;
    }

    .export-box:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .export-box h6 {
        margin-bottom: 0.5rem;
    }

    .btn-group .btn {
        flex: 1;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-group .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

</style>

<script>
    function cambiarActividad(idactividad) {
        window.location.href = 'index.php?url=ver_grupos&actividad=' + idactividad;
    }
</script>

<?php require_once 'footer.php'; ?>