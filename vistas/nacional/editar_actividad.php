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

require_once(__DIR__ . '/../../controladores/controlador_actividad.php');

$controlador = new controlador_actividad();

$idActividad = $_GET['id'] ?? null;

if (!$idActividad) {
    header('Location: agenda_campamento.php');
    exit();
}

$actividad = $controlador->obtenerPorId($idActividad);

if (!$actividad) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Actividad no encontrada'];
    header('Location: agenda_campamento.php');
    exit();
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'titulo' => $_POST['titulo'],
        'descripcion' => $_POST['descripcion'],
        'fecha_hora' => $_POST['fecha'] . ' ' . $_POST['hora'],
        'ubicacion' => $_POST['ubicacion'],
        'orden' => $_POST['orden'] ?? 0
    ];

    $resultado = $controlador->actualizar($idActividad, $datos);
    if ($resultado) {
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Actividad actualizada exitosamente'];
        header('Location: agenda_campamento.php?campamento=' . $actividad['idcampamento']);
        exit();
    } else {
        $error = 'Error al actualizar la actividad';
    }
}

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="agenda_campamento.php">Agenda</a></li>
                    <li class="breadcrumb-item active">Editar Actividad</li>
                </ol>
            </nav>
            <h1 class="fw-bold mb-2">
                <i class="bi bi-pencil me-2 text-warning"></i>Editar Actividad
            </h1>
        </div>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= $error ?>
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
                            <label class="form-label fw-bold">Título <span class="text-danger">*</span></label>
                            <input type="text" name="titulo" class="form-control" required
                                value="<?= htmlspecialchars($actividad['titulo']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Descripción</label>
                            <textarea name="descripcion" class="form-control"
                                rows="3"><?= htmlspecialchars($actividad['descripcion'] ?? '') ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Fecha <span class="text-danger">*</span></label>
                                <input type="date" name="fecha" class="form-control" required
                                    value="<?= date('Y-m-d', strtotime($actividad['fecha_hora'])) ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Hora <span class="text-danger">*</span></label>
                                <input type="time" name="hora" class="form-control" required
                                    value="<?= date('H:i', strtotime($actividad['fecha_hora'])) ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Ubicación</label>
                            <input type="text" name="ubicacion" class="form-control"
                                value="<?= htmlspecialchars($actividad['ubicacion'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Orden</label>
                            <input type="number" name="orden" class="form-control" min="0"
                                value="<?= $actividad['orden'] ?? 0 ?>">
                        </div>

                        <hr>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning text-white">
                                <i class="bi bi-save me-2"></i>Actualizar Actividad
                            </button>
                            <a href="agenda_campamento.php?campamento=<?= $actividad['idcampamento'] ?>"
                                class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

<?php // footer.php incluido por index.php ?>