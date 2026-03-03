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

$usuario = $_SESSION['usuario'];

// Incluir controlador necesario
require_once(__DIR__ . "/../../controladores/controlador_campamento.php");

$controladorCampamento = new controlador_campamento();

// Procesar formulario
$mensaje = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $tipo = $_POST['tipo'] ?? '';
    $descripcion = trim($_POST['descripcion'] ?? '');
    $fecha_inicio = $_POST['fecha_inicio'] ?? '';
    $fecha_fin = $_POST['fecha_fin'] ?? '';
    $fecha_limite_inscripcion = $_POST['fecha_limite_inscripcion'] ?? '';
    $lugar = trim($_POST['lugar'] ?? '');
    $costo = floatval($_POST['costo'] ?? 0);
    $estado = 'abierta'; // Estado inicial

    // Validaciones
    $errores = [];

    if (empty($nombre))
        $errores[] = "El nombre es obligatorio";
    if (empty($tipo))
        $errores[] = "El tipo es obligatorio";
    if (empty($fecha_inicio))
        $errores[] = "La fecha de inicio es obligatoria";
    if (empty($fecha_fin))
        $errores[] = "La fecha de fin es obligatoria";
    if (empty($fecha_limite_inscripcion))
        $errores[] = "La fecha límite de inscripción es obligatoria";
    if (empty($lugar))
        $errores[] = "El lugar es obligatorio";
    if ($costo < 0)
        $errores[] = "El costo no puede ser negativo";

    // Validar fechas
    if (!empty($fecha_inicio) && !empty($fecha_fin)) {
        if (strtotime($fecha_inicio) > strtotime($fecha_fin)) {
            $errores[] = "La fecha de inicio no puede ser posterior a la fecha de fin";
        }
    }

    if (!empty($fecha_limite_inscripcion) && !empty($fecha_inicio)) {
        if (strtotime($fecha_limite_inscripcion) > strtotime($fecha_inicio)) {
            $errores[] = "La fecha límite de inscripción debe ser antes de la fecha de inicio";
        }
    }

    if (empty($errores)) {
        // Crear campamento usando controlador
        $resultado = $controladorCampamento->nuevocampamento(
            $nombre,
            $tipo,
            $descripcion,
            $fecha_inicio,
            $fecha_fin,
            $fecha_limite_inscripcion,
            $lugar,
            $costo,
            $usuario['departamento_id'],
            $usuario['distrito_id'],
            $estado,
            $usuario['idusuario']
        );

        if ($resultado) {
            $_SESSION['mensaje'] = "Campamento creado exitosamente";
            $_SESSION['tipo_mensaje'] = "success";
            header("Location: ver_campamento.php?id=" . $resultado);
            exit();
        } else {
            $mensaje = "Error al crear el campamento. Intente nuevamente.";
            $tipo_mensaje = "danger";
        }
    } else {
        $mensaje = implode("<br>", $errores);
        $tipo_mensaje = "danger";
    }
}

// Obtener departamentos
$departamentos = $modeloDepartamento->listarDepartamentos();

include 'header.php';
?>

<div class="container-fluid px-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="campamentos_distrito.php">Campamentos</a></li>
            <li class="breadcrumb-item active">Nuevo Campamento</li>
        </ol>
    </nav>

    <!-- Encabezado -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-plus-circle me-2 text-primary"></i>Crear Nuevo Campamento
            </h1>
            <p class="text-muted">Complete la información del campamento para el distrito</p>
        </div>
    </div>

    <!-- Mensajes -->
    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show" role="alert">
            <?= $mensaje ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Formulario -->
    <form method="POST" action="" class="needs-validation" novalidate>
        <div class="row g-4">

            <!-- Columna Izquierda: Información Básica -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0"><i class="bi bi-file-text me-2"></i>Información Básica</h5>
                    </div>
                    <div class="card-body">

                        <!-- Nombre -->
                        <div class="mb-3">
                            <label for="nombre" class="form-label">
                                Nombre del Campamento <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="nombre" name="nombre"
                                value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" required>
                            <div class="invalid-feedback">Por favor ingrese el nombre del campamento</div>
                        </div>

                        <!-- Tipo -->
                        <div class="mb-3">
                            <label for="tipo" class="form-label">
                                Tipo de Campamento <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="tipo" name="tipo" required>
                                <option value="">Seleccione un tipo</option>
                                <option value="campamento" <?= ($_POST['tipo'] ?? '') == 'campamento' ? 'selected' : '' ?>>
                                    Campamento</option>
                                <option value="retiro" <?= ($_POST['tipo'] ?? '') == 'retiro' ? 'selected' : '' ?>>Retiro
                                </option>
                                <option value="conferencia" <?= ($_POST['tipo'] ?? '') == 'conferencia' ? 'selected' : '' ?>>Conferencia</option>
                                <option value="capacitacion" <?= ($_POST['tipo'] ?? '') == 'capacitacion' ? 'selected' : '' ?>>Capacitación</option>
                                <option value="evento" <?= ($_POST['tipo'] ?? '') == 'evento' ? 'selected' : '' ?>>Evento
                                    Especial</option>
                            </select>
                            <div class="invalid-feedback">Por favor seleccione el tipo de campamento</div>
                        </div>

                        <!-- Descripción -->
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="4"
                                placeholder="Descripción detallada del campamento..."><?= htmlspecialchars($_POST['descripcion'] ?? '') ?></textarea>
                            <small class="text-muted">Proporcione información relevante sobre el campamento</small>
                        </div>

                        <!-- Lugar -->
                        <div class="mb-3">
                            <label for="lugar" class="form-label">
                                Lugar <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="lugar" name="lugar"
                                value="<?= htmlspecialchars($_POST['lugar'] ?? '') ?>"
                                placeholder="Ej: Finca El Paraíso, Santa Ana" required>
                            <div class="invalid-feedback">Por favor ingrese el lugar del campamento</div>
                        </div>

                    </div>
                </div>

                <!-- Fechas -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0"><i class="bi bi-calendar3 me-2"></i>Fechas</h5>
                    </div>
                    <div class="card-body">

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="fecha_inicio" class="form-label">
                                    Fecha de Inicio <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio"
                                    value="<?= htmlspecialchars($_POST['fecha_inicio'] ?? '') ?>" required>
                                <div class="invalid-feedback">Requerida</div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="fecha_fin" class="form-label">
                                    Fecha de Fin <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin"
                                    value="<?= htmlspecialchars($_POST['fecha_fin'] ?? '') ?>" required>
                                <div class="invalid-feedback">Requerida</div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="fecha_limite_inscripcion" class="form-label">
                                    Límite de Inscripción <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control" id="fecha_limite_inscripcion"
                                    name="fecha_limite_inscripcion"
                                    value="<?= htmlspecialchars($_POST['fecha_limite_inscripcion'] ?? '') ?>" required>
                                <div class="invalid-feedback">Requerida</div>
                            </div>
                        </div>

                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Nota:</strong> La fecha límite de inscripción debe ser anterior a la fecha de inicio
                            del campamento.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Columna Derecha: Detalles Adicionales -->
            <div class="col-lg-4">

                <!-- Costo -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0"><i class="bi bi-cash-stack me-2"></i>Costo</h5>
                    </div>
                    <div class="card-body">
                        <label for="costo" class="form-label">
                            Costo por Persona <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" id="costo" name="costo"
                                value="<?= htmlspecialchars($_POST['costo'] ?? '0.00') ?>" step="0.01" min="0" required>
                        </div>
                        <small class="text-muted">Ingrese 0 si el campamento es gratuito</small>
                    </div>
                </div>

                <!-- Información del Distrito -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0"><i class="bi bi-building me-2"></i>Asignación</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-muted small">Departamento</label>
                            <p class="fw-bold mb-0">
                                <i class="bi bi-geo-alt me-1"></i>
                                <?= htmlspecialchars($usuario['departamento_nombre'] ?? 'No asignado') ?>
                            </p>
                        </div>
                        <div class="mb-0">
                            <label class="form-label text-muted small">Distrito</label>
                            <p class="fw-bold mb-0">
                                <i class="bi bi-map me-1"></i>
                                <?= htmlspecialchars($usuario['distrito_nombre'] ?? 'No asignado') ?>
                            </p>
                        </div>
                        <hr>
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            El campamento se asignará automáticamente a tu distrito
                        </small>
                    </div>
                </div>

                <!-- Ayuda -->
                <div class="card border-0 shadow-sm bg-light">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-lightbulb me-2 text-warning"></i>Consejos
                        </h6>
                        <ul class="small mb-0">
                            <li class="mb-2">Complete todos los campos obligatorios (*)</li>
                            <li class="mb-2">Verifique bien las fechas antes de crear</li>
                            <li class="mb-2">La descripción ayuda a los participantes a entender el propósito</li>
                            <li>Puede editar la información después de crear</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="row mt-4 mb-5">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-0 text-muted">
                                    <i class="bi bi-asterisk text-danger me-1"></i>
                                    Todos los campos marcados con <span class="text-danger">*</span> son obligatorios
                                </p>
                            </div>
                            <div>
                                <a href="campamentos_distrito.php" class="btn btn-outline-secondary me-2">
                                    <i class="bi bi-x-circle me-2"></i>Cancelar
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle me-2"></i>Crear Campamento
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    // Validación de Bootstrap
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()

    // Validación de fechas en tiempo real
    document.getElementById('fecha_inicio').addEventListener('change', validarFechas);
    document.getElementById('fecha_fin').addEventListener('change', validarFechas);
    document.getElementById('fecha_limite_inscripcion').addEventListener('change', validarFechas);

    function validarFechas() {
        const fechaInicio = document.getElementById('fecha_inicio').value;
        const fechaFin = document.getElementById('fecha_fin').value;
        const fechaLimite = document.getElementById('fecha_limite_inscripcion').value;

        if (fechaInicio && fechaFin) {
            if (new Date(fechaInicio) > new Date(fechaFin)) {
                document.getElementById('fecha_fin').setCustomValidity('La fecha de fin debe ser posterior a la fecha de inicio');
            } else {
                document.getElementById('fecha_fin').setCustomValidity('');
            }
        }

        if (fechaLimite && fechaInicio) {
            if (new Date(fechaLimite) > new Date(fechaInicio)) {
                document.getElementById('fecha_limite_inscripcion').setCustomValidity('Debe ser anterior a la fecha de inicio');
            } else {
                document.getElementById('fecha_limite_inscripcion').setCustomValidity('');
            }
        }
    }
</script>

<?php include 'footer.php'; ?>