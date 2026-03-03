<?php
session_start();

// Verificar autenticación y rol nacional
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 1) {
    header("Location: ../../index.php");
    exit();
}

$usuario = $_SESSION['usuario'];

// Verificar que se envió un ID
if (!isset($_GET['id'])) {
    header("Location: campamentos.php");
    exit();
}

$idcampamento = $_GET['id'];

// Incluir controladores necesarios
require_once(__DIR__ . "/../../controladores/controlador_campamento.php");
require_once(__DIR__ . "/../../controladores/controlador_inscripcion.php");

// Instanciar controladores
$controladorCampamento = new controlador_campamento();
$controladorInscripcion = new ControladorInscripcion();

// Obtener información del campamento
$campamento = $controladorCampamento->obtenerCampamento($idcampamento);

// Obtener departamento del usuario
require_once __DIR__ . '/includes/helper_permisos.php'; // Asegurar que helper esté incluido
$iddepartamento = obtenerDepartamentoUsuario();

// VALIDACIÓN DE ACCESO
if (!esUsuarioAdmin()) {
    if (!$controladorCampamento->verificarAccesoCampamento($idcampamento, $iddepartamento)) {
        // Redirigir a la lista con error
        header("Location: campamentos.php?error=acceso_denegado");
        exit();
    }
}

// Verificar que existe
if (!$campamento) {
    header("Location: campamentos.php?error=no_encontrado");
    exit();
}

// Obtener inscripciones (sin filtro de distrito, es nacional)
$resultado = $controladorInscripcion->obtenerInscripcionesConFiltros($idcampamento, null, []);
if ($resultado['success']) {
    $inscripciones = $resultado['inscripciones'];
} else {
    $inscripciones = [];
}

// obtención de grupos Simplificada
$grupos = [];//$controladorGrupo->obtenerGruposPorCampamento($idcampamento);

// Calcular estadísticas
$total_inscritos = count($inscripciones);
$total_pagos_aprobados = 0;
$total_pagos_pendientes = 0;
$total_recaudado = 0;

foreach ($inscripciones as $insc) {
    if ($insc['estado_pago'] == 'pagado' || $insc['estado_pago'] == 'aprobado' || $insc['estado_pago'] == 'validado') {
        $total_pagos_aprobados++;
        $total_recaudado += floatval($insc['monto_pagado'] ?? 0);
    } else {
        $total_pagos_pendientes++;
    }
}

require_once 'header.php';
?>

<div class="container-fluid px-4">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="campamentos.php">Campamentos</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($campamento['nombre']) ?></li>
        </ol>
    </nav>

    <!-- Encabezado -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-tree me-2 text-primary"></i><?= htmlspecialchars($campamento['nombre']) ?>
            </h1>
            <p class="text-muted">
                <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($campamento['lugar']) ?>
                <span class="mx-2">•</span>
                <i class="bi bi-calendar3 me-1"></i>
                <?= date('d/m/Y', strtotime($campamento['fecha_inicio'])) ?> -
                <?= date('d/m/Y', strtotime($campamento['fecha_fin'])) ?>
            </p>
        </div>
        <div class="col-md-4 text-end">
            <a href="editar_campamento.php?id=<?= $idcampamento ?>" class="btn btn-primary">
                <i class="bi bi-pencil me-2"></i>Editar Campamento
            </a>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Inscritos</h6>
                            <h2 class="mb-0 fw-bold"><?= $total_inscritos ?></h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="bi bi-people fs-1 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Pagos Aprobados</h6>
                            <h2 class="mb-0 fw-bold text-success"><?= $total_pagos_aprobados ?></h2>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-check-circle fs-1 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Pagos Pendientes</h6>
                            <h2 class="mb-0 fw-bold text-warning"><?= $total_pagos_pendientes ?></h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="bi bi-clock-history fs-1 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Recaudado</h6>
                            <h2 class="mb-0 fw-bold text-success">$<?= number_format($total_recaudado, 2) ?></h2>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-cash-stack fs-1 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-4" id="campamentoTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button">
                <i class="bi bi-info-circle me-2"></i>Información General
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="inscritos-tab" data-bs-toggle="tab" data-bs-target="#inscritos" type="button">
                <i class="bi bi-people me-2"></i>Inscritos (<?= $total_inscritos ?>)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="grupos-tab" data-bs-toggle="tab" data-bs-target="#grupos" type="button">
                <i class="bi bi-grid-3x3 me-2"></i>Grupos (<?= count($grupos) ?>)
            </button>
        </li>
    </ul>

    <div class="tab-content" id="campamentoTabsContent">

        <!-- Tab Información General -->
        <div class="tab-pane fade show active" id="info" role="tabpanel">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0"><i class="bi bi-file-text me-2"></i>Detalles del Campamento</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="text-muted small">Tipo</label>
                                    <p class="fw-bold"><?= ucfirst($campamento['tipo']) ?></p>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">Estado</label>
                                    <p>
                                        <?php
                                        switch ($campamento['estado']) {
                                            case 'abierta':
                                                $badge_estado = 'success';
                                                break;
                                            case 'cerrada':
                                                $badge_estado = 'danger';
                                                break;
                                            case 'finalizada':
                                                $badge_estado = 'secondary';
                                                break;
                                            default:
                                                $badge_estado = 'warning';
                                                break;
                                        }
                                        ?>
                                        <span
                                            class="badge bg-<?= $badge_estado ?>"><?= ucfirst($campamento['estado']) ?></span>
                                    </p>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="text-muted small">Descripción</label>
                                <p><?= nl2br(htmlspecialchars($campamento['descripcion'] ?? 'Sin descripción')) ?></p>
                            </div>

                            <hr>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="text-muted small">Fecha de Inicio</label>
                                    <p class="fw-bold"><i
                                            class="bi bi-calendar-check me-1"></i><?= date('d/m/Y', strtotime($campamento['fecha_inicio'])) ?>
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small">Fecha de Fin</label>
                                    <p class="fw-bold"><i
                                            class="bi bi-calendar-x me-1"></i><?= date('d/m/Y', strtotime($campamento['fecha_fin'])) ?>
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small">Límite Inscripción</label>
                                    <p class="fw-bold"><i
                                            class="bi bi-calendar-event me-1"></i><?= date('d/m/Y', strtotime($campamento['fecha_limite_inscripcion'])) ?>
                                    </p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label class="text-muted small">Departamento</label>
                                    <p class="fw-bold">
                                        <?= htmlspecialchars($campamento['nombre_departamento'] ?? 'Nacional') ?></p>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">Distrito</label>
                                    <p class="fw-bold">
                                        <?= htmlspecialchars($campamento['nombre_distrito'] ?? 'Nacional') ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0"><i class="bi bi-cash me-2"></i>Información Financiera</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="text-muted small">Costo por Persona</label>
                                <h3 class="fw-bold text-success mb-0">$<?= number_format($campamento['costo'], 2) ?>
                                </h3>
                            </div>
                            <hr>
                            <div>
                                <label class="text-muted small">Total a Recaudar</label>
                                <p class="fw-bold mb-0">
                                    $<?= number_format($campamento['costo'] * $total_inscritos, 2) ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm bg-light">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3"><i class="bi bi-lightning me-2 text-warning"></i>Acciones Rápidas
                            </h6>
                            <div class="d-grid gap-2">
                                <a href="editar_campamento.php?id=<?= $idcampamento ?>"
                                    class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-pencil me-2"></i>Editar Campamento
                                </a>
                                <a href="ver_grupos.php?campamento=<?= $idcampamento ?>"
                                    class="btn btn-outline-info btn-sm">
                                    <i class="bi bi-grid-3x3 me-2"></i>Gestionar Grupos
                                </a>
                                <a href="subir_galeria.php?idactividad=<?= $idcampamento ?>"
                                    class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-images me-2"></i>Galería Multimedia
                                </a>
                                <a href="<?= BASE_URL ?>vistas/galeria_campamento.php?idactividad=<?= $idcampamento ?>"
                                    class="btn btn-outline-dark btn-sm" target="_blank">
                                    <i class="bi bi-eye me-2"></i>Ver Galería Pública
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Inscritos -->
        <div class="tab-pane fade" id="inscritos" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-people me-2"></i>Lista de Inscritos</h5>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($inscripciones)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Participante</th>
                                        <th>Iglesia</th>
                                        <th>Estado Pago</th>
                                        <th>Monto Pagado</th>
                                        <th>Método</th>
                                        <th>Grupo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($inscripciones as $insc): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold">
                                                    <?= htmlspecialchars($insc['nombre_completo'] ?? $insc['nombre']) ?></div>
                                                <small class="text-muted"><?= htmlspecialchars($insc['email'] ?? '') ?></small>
                                            </td>
                                            <td><?= htmlspecialchars($insc['iglesia_nombre'] ?? 'N/A') ?></td>
                                            <td>
                                                <?php
                                                switch ($insc['estado_pago']) {
                                                    case 'pagado':
                                                    case 'aprobado':
                                                    case 'validado':
                                                        $badge = 'success';
                                                        break;
                                                    case 'pendiente':
                                                        $badge = 'warning';
                                                        break;
                                                    default:
                                                        $badge = 'secondary';
                                                        break;
                                                }
                                                ?>
                                                <span class="badge bg-<?= $badge ?>"><?= ucfirst($insc['estado_pago']) ?></span>
                                            </td>
                                            <td class="fw-bold">$<?= number_format($insc['monto_pagado'] ?? 0, 2) ?></td>
                                            <td><small><?= ucwords(str_replace('_', ' ', $insc['metodo_pago'] ?? 'N/A')) ?></small>
                                            </td>
                                            <td><?= htmlspecialchars($insc['grupo_nombre'] ?? '-') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3">No hay participantes inscritos todavía</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Tab Grupos -->
        <div class="tab-pane fade" id="grupos" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-grid-3x3 me-2"></i>Grupos del Campamento</h5>
                    <a href="ver_grupos.php?campamento=<?= $idcampamento ?>" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>Gestionar Grupos
                    </a>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($grupos)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nombre del Grupo</th>
                                        <th>Tipo</th>
                                        <th>Participantes</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($grupos as $grupo): ?>
                                        <tr>
                                            <td class="fw-bold"><?= htmlspecialchars($grupo['nombre']) ?></td>
                                            <td><span class="badge bg-info"><?= ucfirst($grupo['tipo']) ?></span></td>
                                            <td><?= $grupo['num_participantes'] ?? 0 ?> participantes</td>
                                            <td>
                                                <a href="ver_grupos.php?campamento=<?= $idcampamento ?>&grupo=<?= $grupo['idgrupo'] ?>"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-grid-3x3-gap text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3">No hay grupos creados para este campamento</p>
                            <a href="ver_grupos.php?campamento=<?= $idcampamento ?>" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i>Crear Primer Grupo
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div> <!-- Close container-fluid -->

<?php require_once 'footer.php'; ?>