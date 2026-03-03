<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol distrital
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header("Location: ../../index.php");
    exit();
}

require_once(__DIR__ . '/../../controladores/ControladorDormitorio.php');

$usuario = $_SESSION['usuario'];
$controlador = new ControladorDormitorio();

$idCampamento = $_GET['campamento'] ?? null;

if (!$idCampamento) {
    header('Location: campamentos_distrito.php');
    exit();
}

// Verificar que el campamento pertenece al distrito usando controlador
$campamento = $controlador->obtenerCampamento($idCampamento);
if (!$campamento || $campamento['iddistrito'] != $usuario['iddistrito']) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'No tienes acceso a este campamento'];
    header('Location: campamentos_distrito.php');
    exit();
}

// Obtener dormitorios y participantes usando controlador
$dormitorios = $controlador->obtenerDormitoriosPorCampamento($idCampamento);
$inscripciones = $controlador->obtenerParticipantesSinAsignar($idCampamento);

// Procesar asignación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idinscripcion = $_POST['idinscripcion'];
    $iddormitorio = $_POST['iddormitorio'];

    $resultado = $modeloDormitorio->asignarParticipante($idinscripcion, $iddormitorio);

    if ($resultado) {
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Participante asignado exitosamente'];
        header('Location: asignaciones_dormitorio.php?campamento=' . $idCampamento);
        exit();
    } else {
        $error = 'Error al asignar el participante';
    }
}

// Separar inscritos asignados y sin asignar
$sinAsignar = [];
$asignados = [];

foreach ($inscripciones as $insc) {
    if (empty($insc['iddormitorio'])) {
        $sinAsignar[] = $insc;
    } else {
        $asignados[] = $insc;
    }
}

include 'header.php';
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="campamentos_distrito.php">Campamentos</a></li>
                    <li class="breadcrumb-item"><a
                            href="ver_campamento.php?id=<?= $idCampamento ?>"><?= htmlspecialchars($campamento['nombre_campamento']) ?></a>
                    </li>
                    <li class="breadcrumb-item active">Asignaciones de Dormitorio</li>
                </ol>
            </nav>
            <h1 class="fw-bold mb-2">
                <i class="bi bi-house-door me-2 text-primary"></i>Asignaciones de Dormitorio
            </h1>
            <p class="text-muted">Asignar participantes a dormitorios</p>
        </div>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?= $_SESSION['mensaje']['tipo'] ?> alert-dismissible fade show">
            <?= $_SESSION['mensaje']['texto'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['mensaje']); ?>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Participantes sin asignar -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning bg-opacity-10 py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                        Sin Asignar (<?= count($sinAsignar) ?>)
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($sinAsignar)): ?>
                        <div class="list-group">
                            <?php foreach ($sinAsignar as $insc): ?>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1"><?= htmlspecialchars($insc['nombre_completo']) ?></h6>
                                            <small class="text-muted">
                                                <?= $insc['genero'] ?? 'No especificado' ?> •
                                                <?= $insc['edad'] ?? '?' ?> años
                                            </small>
                                        </div>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#asignarModal<?= $insc['idinscripcion'] ?>">
                                            Asignar
                                        </button>
                                    </div>

                                    <!-- Modal de asignación -->
                                    <div class="modal fade" id="asignarModal<?= $insc['idinscripcion'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Asignar a Dormitorio</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST">
                                                    <div class="modal-body">
                                                        <p><strong><?= htmlspecialchars($insc['nombre_completo']) ?></strong>
                                                        </p>
                                                        <input type="hidden" name="idinscripcion"
                                                            value="<?= $insc['idinscripcion'] ?>">
                                                        <div class="mb-3">
                                                            <label class="form-label">Seleccionar Dormitorio</label>
                                                            <select name="iddormitorio" class="form-select" required>
                                                                <option value="">-- Seleccione --</option>
                                                                <?php foreach ($dormitorios as $dorm): ?>
                                                                    <option value="<?= $dorm['iddormitorio'] ?>">
                                                                        <?= htmlspecialchars($dorm['nombre']) ?>
                                                                        (<?= $dorm['ocupados'] ?? 0 ?>/<?= $dorm['capacidad'] ?>)
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Cancelar</button>
                                                        <button type="submit" class="btn btn-primary">Asignar</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                            <p class="mt-2 mb-0">Todos los participantes han sido asignados</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Dormitorios con asignaciones -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success bg-opacity-10 py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-house-check text-success me-2"></i>
                        Dormitorios (<?= count($dormitorios) ?>)
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($dormitorios)): ?>
                        <?php foreach ($dormitorios as $dorm): ?>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="fw-bold mb-0"><?= htmlspecialchars($dorm['nombre']) ?></h6>
                                        <span class="badge bg-primary">
                                            <?= $dorm['ocupados'] ?? 0 ?>/<?= $dorm['capacidad'] ?>
                                        </span>
                                    </div>
                                    <div class="progress mb-2" style="height: 8px;">
                                        <div class="progress-bar"
                                            style="width: <?= ($dorm['ocupados'] ?? 0) / $dorm['capacidad'] * 100 ?>%">
                                        </div>
                                    </div>
                                    <?php
                                    $asignadosDorm = array_filter($asignados, function ($a) use ($dorm) {
                                        return $a['iddormitorio'] == $dorm['iddormitorio'];
                                    });
                                    ?>
                                    <?php if (!empty($asignadosDorm)): ?>
                                        <small class="text-muted d-block">
                                            <?php foreach ($asignadosDorm as $a): ?>
                                                <span class="badge bg-light text-dark me-1">
                                                    <?= htmlspecialchars($a['nombre_completo']) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-house" style="font-size: 2rem;"></i>
                            <p class="mt-2 mb-0">No hay dormitorios creados</p>
                            <a href="dormitorios.php?campamento=<?= $idCampamento ?>" class="btn btn-sm btn-primary mt-2">
                                Crear Dormitorios
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>