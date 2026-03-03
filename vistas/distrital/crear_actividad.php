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

require_once(__DIR__ . '/../../controladores/ControladorAgenda.php');
require_once(__DIR__ . '/../../controladores/controlador_campamento.php');

$usuario = $_SESSION['usuario'];
$controladorAgenda = new ControladorAgenda();
$controladorCampamento = new controlador_campamento();

$idCampamento = $_GET['campamento'] ?? null;

if (!$idCampamento) {
    header('Location: campamentos_distrito.php');
    exit();
}

// Verificar que el campamento pertenece al distrito
$campamento = $controladorCampamento->obtenercampamento($idCampamento);
if (!$campamento || $campamento['iddistrito'] != $usuario['iddistrito']) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'No tienes acceso a este campamento'];
    header('Location: campamentos_distrito.php');
    exit();
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'idcampamento' => $idCampamento,
        'titulo' => $_POST['titulo'],
        'descripcion' => $_POST['descripcion'] ?? '',
        'fecha_hora' => $_POST['fecha'] . ' ' . $_POST['hora'],
        'ubicacion' => $_POST['ubicacion'] ?? '',
        'orden' => $_POST['orden'] ?? 0,
        'responsable_idpersona' => !empty($_POST['responsable']) ? $_POST['responsable'] : null
    ];

    $resultado = $controladorAgenda->crear($datos);
    if ($resultado) {
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Actividad creada exitosamente'];
        header('Location: agenda_campamento.php?campamento=' . $idCampamento);
        exit();
    } else {
        $error = 'Error al crear la actividad';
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
                            href="agenda_campamento.php?campamento=<?= $idCampamento ?>">Agenda</a></li>
                    <li class="breadcrumb-item active">Nueva Actividad</li>
                </ol>
            </nav>
            <h1 class="fw-bold mb-2">
                <i class="bi bi-plus-circle me-2 text-primary"></i>Crear Nueva Actividad
            </h1>
            <p class="text-muted">Para: <?= htmlspecialchars($campamento['nombre_campamento']) ?></p>
        </div>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle me-2"></i><?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Detalles de la Actividad</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Título de la Actividad <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="titulo" class="form-control" required
                                placeholder="Ej: Culto de Adoración">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3"
                                placeholder="Descripción detallada de la actividad..."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Fecha <span class="text-danger">*</span></label>
                                <input type="date" name="fecha" class="form-control" required
                                    min="<?= $campamento['fecha_inicio'] ?>" max="<?= $campamento['fecha_fin'] ?>">
                                <div class="form-text">Entre
                                    <?= date('d/m/Y', strtotime($campamento['fecha_inicio'])) ?> y
                                    <?= date('d/m/Y', strtotime($campamento['fecha_fin'])) ?>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Hora <span class="text-danger">*</span></label>
                                <input type="time" name="hora" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Ubicación</label>
                            <input type="text" name="ubicacion" class="form-control"
                                placeholder="Ej: Auditorio Principal">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Orden de Aparición</label>
                            <input type="number" name="orden" class="form-control" min="0" value="0">
                            <div class="form-text">Para ordenar las actividades del mismo día</div>
                        </div>

                        <hr>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Crear Actividad
                            </button>
                            <a href="agenda_campamento.php?campamento=<?= $idCampamento ?>"
                                class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-lightbulb me-2"></i>Consejos</h6>
                    <ul class="small mb-0">
                        <li class="mb-2">Usa títulos descriptivos y cortos</li>
                        <li class="mb-2">Verifica bien la fecha y hora</li>
                        <li class="mb-2">Especifica la ubicación clara</li>
                        <li>El orden ayuda a mostrar actividades cronológicamente</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>