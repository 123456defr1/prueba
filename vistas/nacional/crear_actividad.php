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
require_once(__DIR__ . '/../../MODELO/modelo_campamento.php');

$controlador = new controlador_actividad();
require_once(__DIR__ . '/../../controladores/controlador_campamento.php');

$controladorCampamento = new controlador_campamento();

$idcampamento = $_GET['campamento'] ?? null;

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'titulo' => $_POST['titulo'],
        'descripcion' => $_POST['descripcion'],
        'fecha_hora' => $_POST['fecha'] . ' ' . $_POST['hora'],
        'ubicacion' => $_POST['ubicacion'],
        'orden' => $_POST['orden'] ?? 0,
        'idcampamento' => $_POST['idcampamento']
    ];

    $resultado = $controlador->crear($datos);
    if ($resultado) {
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Actividad creada exitosamente'];
        header('Location: agenda_campamento.php?campamento=' . $_POST['idcampamento']);
        exit();
    } else {
        $error = 'Error al crear la actividad';
    }
}

// Obtener departamento del usuario
$iddepartamento = obtenerDepartamentoUsuario();

// Validar que el campamento pertenezca al departamento
if (isset($_POST['idcampamento']) && !esUsuarioAdmin()) {
    if (!$controladorCampamento->verificarAccesoCampamento($_POST['idcampamento'], $iddepartamento)) {
        die("Acceso denegado a este campamento");
    }
}

// Obtener campamentos según rol
if (esUsuarioAdmin()) {
    $campamentos = $modeloCampamento->listarcampamentos([]);
} else {
    $campamentos = $controladorCampamento->listarCampamentosPorDepartamento($iddepartamento);
}

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="agenda_campamento.php">Agenda</a></li>
                    <li class="breadcrumb-item active">Nueva Actividad</li>
                </ol>
            </nav>
            <h1 class="fw-bold mb-2">
                <i class="bi bi-plus-circle me-2 text-primary"></i>Crear Nueva Actividad
            </h1>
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
                            <label class="form-label fw-bold">Campamento <span class="text-danger">*</span></label>
                            <select name="idcampamento" class="form-select" required>
                                <option value="">-- Seleccione un campamento --</option>
                                <?php foreach ($campamentos as $camp): ?>
                                    <option value="<?= $camp['idcampamento'] ?>" <?= $idcampamento == $camp['idcampamento'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($camp['nombre_campamento']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Título <span class="text-danger">*</span></label>
                            <input type="text" name="titulo" class="form-control" required
                                placeholder="Ej: Culto matutino">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3"
                                placeholder="Descripción de la actividad"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Fecha <span class="text-danger">*</span></label>
                                <input type="date" name="fecha" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Hora <span class="text-danger">*</span></label>
                                <input type="time" name="hora" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Ubicación</label>
                            <input type="text" name="ubicacion" class="form-control"
                                placeholder="Ej: Auditorio principal">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Orden</label>
                            <input type="number" name="orden" class="form-control" value="0" min="0">
                            <div class="form-text">Orden de aparición en la agenda</div>
                        </div>

                        <hr>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Guardar Actividad
                            </button>
                            <a href="agenda_campamento.php<?= $idcampamento ? '?campamento=' . $idcampamento : '' ?>"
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
                    <h6 class="fw-bold mb-3"><i class="bi bi-lightbulb me-2"></i>Sugerencias</h6>
                    <ul class="small">
                        <li class="mb-2">Usa títulos descriptivos y breves</li>
                        <li class="mb-2">Especifica la ubicación exacta</li>
                        <li class="mb-2">El orden determina la secuencia en la agenda</li>
                        <li>Puedes editar la actividad después de crearla</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

<?php // footer.php incluido por index.php ?>