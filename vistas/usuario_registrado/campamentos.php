<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario'])) {
    header("Location: ../../index.php");
    exit();
}

// Obtener datos necesarios
require_once(__DIR__ . "/../../controladores/controlador_campamento.php");
require_once(__DIR__ . "/../../controladores/controlador_inscripcion.php");

// Instanciar controladores
$controladorCampamento = new controlador_campamento();
$controladorInscripcion = new ControladorInscripcion();

$usuario = $_SESSION['usuario'] ?? null;
$mensaje = $_GET['mensaje'] ?? '';
$tipo_mensaje = $_GET['tipo'] ?? '';

// Filtros
$filtros = [];
if (isset($_GET['tipo'])) {
    $filtros['tipo'] = $_GET['tipo'];
}
if (isset($_GET['departamento'])) {
    $filtros['iddepartamento'] = $_GET['departamento'];
}

// Obtener todos los campamentos (sin filtro de estado)
$todos_campamentos = $controladorCampamento->listarCampamentos($filtros);
$todos_campamentos = is_array($todos_campamentos) ? $todos_campamentos : [];

// Filtrar campamentos activos/abiertos
$todos_campamentos = array_filter($todos_campamentos, function ($camp) {
    return in_array($camp['estado'], ['activo', 'abierta', 'abierto']);
});

// Obtener inscripciones del usuario para marcar en qu&eacute; est&aacute; inscrito
$ids_inscritos = [];
if ($usuario && isset($usuario['persona_id']) && $usuario['persona_id']) {
    $mis_inscripciones = $controladorInscripcion->obtenerInscripcionesPorPersona($usuario['persona_id']);
    if (is_array($mis_inscripciones)) {
        $ids_inscritos = array_column($mis_inscripciones, 'idactividad');
    }
}

// Determinar filtro de inscripci&oacute;n
$filtro_inscripcion = $_GET['inscripcion'] ?? 'abiertos';

// Variable para comparar fechas (usada en filtros y badges)
$hoy_temp = new DateTime();

// Aplicar filtro de inscripci&oacute;n
if ($filtro_inscripcion === 'abiertos') {
    // Filtrar solo campamentos con inscripci&oacute;n abierta (fecha l&iacute;mite no pasada)
    $campamentos = array_filter($todos_campamentos, function ($camp) use ($hoy_temp) {
        if (empty($camp['fecha_limite_inscripcion'])) {
            return true; // Sin fecha l&iacute;mite = abierto
        }
        $fecha_limite = new DateTime($camp['fecha_limite_inscripcion']);
        return $fecha_limite >= $hoy_temp;
    });
} else {
    // Mostrar todos los campamentos activos
    $campamentos = $todos_campamentos;
}

if (!defined('DESDE_INDEX')) {
    include 'header.php';
}
?>

<!-- Encabezado con Banner -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card text-white border-0 shadow overflow-hidden"
            style="border-radius: 15px; background: linear-gradient(135deg, #741d2d 0%, #a02838 100%);">
            <div class="card-body p-5 position-relative">
                <div class="position-absolute top-0 end-0 opacity-10" style="transform: translate(20%, -20%);">
                    <i class="bi bi-tree-fill" style="font-size: 15rem;"></i>
                </div>
                <div class="position-relative z-1">
                    <i class="bi bi-tree-fill"
                        style="font-size: 4rem; color: #fbbf24; margin-bottom: 1rem; filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));"></i>
                    <h1 class="display-5 fw-bold mb-2">Campamentos Disponibles</h1>
                    <p class="lead mb-0" style="color: #fef3c7;">Explora, inscr&iacute;bete y vive experiencias inolvidables.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex gap-2 flex-wrap align-items-center">
            <span class="text-muted fw-bold me-2"><i class="bi bi-funnel me-1"></i>Filtrar:</span>
            <a href="?inscripcion=abiertos"
                class="btn btn-sm rounded-pill <?= $filtro_inscripcion === 'abiertos' ? 'btn-primary' : 'btn-outline-secondary' ?>"
                style="<?= $filtro_inscripcion === 'abiertos' ? 'background: linear-gradient(135deg, #741d2d, #a02838); border: none;' : '' ?>">
                <i class="bi bi-unlock me-1"></i>Solo Abiertos
                <span class="badge bg-light text-dark ms-1"><?= count(array_filter($todos_campamentos, function ($c) use ($hoy_temp) {
                    if (empty($c['fecha_limite_inscripcion']))
                        return true;
                    $fl = new DateTime($c['fecha_limite_inscripcion']);
                    return $fl >= $hoy_temp;
                })) ?></span>
            </a>
            <a href="?inscripcion=todos"
                class="btn btn-sm rounded-pill <?= $filtro_inscripcion === 'todos' ? 'btn-primary' : 'btn-outline-secondary' ?>"
                style="<?= $filtro_inscripcion === 'todos' ? 'background: linear-gradient(135deg, #741d2d, #a02838); border: none;' : '' ?>">
                <i class="bi bi-grid-3x3-gap me-1"></i>Todos
                <span class="badge bg-light text-dark ms-1"><?= count($todos_campamentos) ?></span>
            </a>
        </div>
    </div>
</div>

<!-- Lista de Campamentos -->
<div class="row g-4">
    <?php if (!empty($campamentos)): ?>
        <?php foreach ($campamentos as $camp):
            $ya_inscrito = in_array($camp['idactividad'], $ids_inscritos);

            // Calcular d&iacute;as restantes
            $fecha_limite = !empty($camp['fecha_limite_inscripcion']) ? new DateTime($camp['fecha_limite_inscripcion']) : null;
            $hoy = new DateTime();
            $dias_restantes = $fecha_limite ? $hoy->diff($fecha_limite)->days : null;
            // Si la fecha ya pas&oacute;, dias_restantes sigue siendo positivo pero necesitamos verificar si es pasado
            if ($fecha_limite && $fecha_limite < $hoy) {
                $dias_restantes = -1;
            }
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm hover-card transition-all"
                    style="border: 4px solid #fbbf24; border-radius: 20px; position: relative; overflow: hidden;">
                    <div
                        style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(90deg, #fbbf24, #f59e0b, #ef4444, #dc2626, #741d2d); z-index: 1;">
                    </div>
                    <!-- Cabecera de la tarjeta -->
                    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                                <i class="bi bi-tag-fill me-1"></i><?= ucfirst($camp['tipo']) ?>
                            </span>
                            <?php if ($ya_inscrito): ?>
                                <span class="badge bg-success px-3 py-2 rounded-pill">
                                    <i class="bi bi-check-circle-fill me-1"></i>Inscrito
                                </span>
                            <?php elseif ($dias_restantes !== null && $dias_restantes < 0): ?>
                                <span class="badge bg-secondary px-3 py-2 rounded-pill">
                                    <i class="bi bi-lock-fill me-1"></i>Inscripci&oacute;n Cerrada
                                </span>
                            <?php elseif ($dias_restantes !== null && $dias_restantes >= 0 && $dias_restantes <= 5): ?>
                                <span class="badge bg-danger px-3 py-2 rounded-pill animate-pulse">
                                    <i class="bi bi-clock-history me-1"></i>&iexcl;Cierra pronto!
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card-body px-4 pt-3 pb-4">
                        <h4 class="card-title fw-bold mb-3 text-dark">
                            <?= htmlspecialchars($camp['nombre']) ?>
                        </h4>

                        <p class="card-text text-muted mb-4" style="min-height: 3rem;">
                            <?= htmlspecialchars(substr($camp['descripcion'] ?? 'Sin descripci&oacute;n disponible.', 0, 120)) ?>...
                        </p>

                        <div class="d-flex flex-column gap-2 mb-4">
                            <div class="d-flex align-items-center text-muted">
                                <div class="icon-box bg-light rounded-circle p-2 me-3 text-primary">
                                    <i class="bi bi-calendar-event"></i>
                                </div>
                                <div>
                                    <small class="d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Fecha</small>
                                    <span class="fw-medium">
                                        <?= date('d M', strtotime($camp['fecha_inicio'])) ?> -
                                        <?= date('d M, Y', strtotime($camp['fecha_fin'])) ?>
                                    </span>
                                </div>
                            </div>

                            <div class="d-flex align-items-center text-muted">
                                <div class="icon-box bg-light rounded-circle p-2 me-3 text-danger">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                                <div>
                                    <small class="d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Lugar</small>
                                    <span class="fw-medium">
                                        <?= htmlspecialchars($camp['lugar'] ?? 'Por definir') ?>
                                    </span>
                                </div>
                            </div>

                            <div class="d-flex align-items-center text-muted">
                                <div class="icon-box bg-light rounded-circle p-2 me-3 text-warning">
                                    <i class="bi bi-hourglass-split"></i>
                                </div>
                                <div>
                                    <small class="d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Cierre
                                        Inscripci&oacute;n</small>
                                    <span
                                        class="fw-medium <?= ($dias_restantes !== null && $dias_restantes <= 3) ? 'text-danger fw-bold' : '' ?>">
                                        <?= !empty($camp['fecha_limite_inscripcion']) ? date('d/m/Y', strtotime($camp['fecha_limite_inscripcion'])) : 'Sin fecha l&iacute;mite' ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <hr class="border-light my-4">

                        <div class="d-flex justify-content-between align-items-end">
                            <div>
                                <small class="text-muted d-block mb-1">Costo de inscripci&oacute;n</small>
                                <h3 class="mb-0 fw-bold" style="color: #741d2d;">$<?= number_format($camp['costo'], 2) ?></h3>
                            </div>

                            <?php if ($ya_inscrito): ?>
                                <a href="mis_inscripciones.php" class="btn btn-outline-primary px-4 rounded-pill">
                                    Ver mi inscripci&oacute;n
                                </a>
                            <?php elseif ($dias_restantes !== null && $dias_restantes < 0): ?>
                                <button class="btn btn-secondary px-4 py-2 rounded-pill" disabled>
                                    <i class="bi bi-lock-fill me-2"></i>Inscripci&oacute;n Cerrada
                                </button>
                            <?php else: ?>
                                <a href="inscribirse.php?id=<?= $camp['idactividad'] ?>"
                                    class="btn px-4 py-2 rounded-pill shadow-sm btn-hover-scale"
                                    style="background: linear-gradient(135deg, #741d2d, #a02838); color: white; border: none; font-weight: 700;">
                                    Inscribirme <i class="bi bi-arrow-right ms-2"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 py-5">
                <div class="card-body text-center">
                    <div class="bg-light rounded-circle d-inline-flex p-4 mb-4">
                        <i class="bi bi-calendar-x" style="font-size: 3rem; color: #fbbf24;"></i>
                    </div>
                    <h4 class="fw-bold text-secondary">No hay campamentos disponibles</h4>
                    <p class="text-muted mb-0">En este momento no hay inscripciones abiertas. &iexcl;Vuelve pronto!</p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
</div>

<style>
    .hover-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .hover-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(116, 29, 45, 0.2) !important;
        border-color: #741d2d !important;
    }

    .btn-hover-scale {
        transition: transform 0.2s;
    }

    .btn-hover-scale:hover {
        transform: scale(1.05);
    }

    .animate-pulse {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            opacity: 1;
        }

        50% {
            opacity: 0.7;
        }

        100% {
            opacity: 1;
        }
    }
</style>

<?php
if (!defined('DESDE_INDEX')) {
    include 'footer.php';
}
?>