<?php
require_once '../../controladores/controlador_campamento.php';
require_once '../../controladores/controlador_departamento.php';
require_once '../../controladores/controlador_distrito.php';

$controladorCampamento = new controlador_campamento();
$controladorDepartamento = new controlador_departamento();
$controladorDistrito = new controlador_distrito();

$mensaje = '';
$tipo_mensaje = '';

$usuario = $_SESSION['usuario'] ?? null;
$esAdmin = $usuario && isset($usuario['idrol']) && (int) $usuario['idrol'] === 4;
$iddepartamento_usuario = $usuario['iddepartamento'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $fecha_inicio = $_POST['fecha_inicio'] ?? '';
    $fecha_fin = $_POST['fecha_fin'] ?? '';
    $fecha_limite_inscripcion = $_POST['fecha_limite'] ?? '';
    $lugar = $_POST['lugar'] ?? '';
    $costo = $_POST['costo'] ?? 0;
    $iddepartamento = $_POST['iddepartamento'] ?? null;
    $iddistrito = $_POST['iddistrito'] ?? null;
    $estado = $_POST['estado'] ?? 'activo';

    if (!$esAdmin && $iddepartamento_usuario) {
        $iddepartamento = $iddepartamento_usuario;

        if (!empty($iddistrito)) {
            $distritoInfo = $controladorDistrito->obtenerPorId($iddistrito);
            $iddepartamento_distrito = $distritoInfo['iddepartamento'] ?? null;
            if ((int) $iddepartamento_distrito !== (int) $iddepartamento_usuario) {
                $iddistrito = null;
            }
        }
    }

    if ($nombre && $tipo && $fecha_inicio && $fecha_fin && $fecha_limite_inscripcion && $iddepartamento) {
        $resultado = $controladorCampamento->crearCampamento(
            $nombre,
            $tipo,
            $descripcion,
            $fecha_inicio,
            $fecha_fin,
            $fecha_limite_inscripcion,
            $lugar,
            $costo,
            0, // pago_minimo por defecto
            $iddepartamento,
            $iddistrito,
            $estado,
            $_SESSION['usuario']['idusuario'] ?? null
        );

        if ($resultado) {
            header("Location: campamentos.php?success=1");
            exit();
        } else {
            $mensaje = 'Error al crear el campamento';
            $tipo_mensaje = 'danger';
        }
    } else {
        $mensaje = 'Por favor complete todos los campos requeridos';
        $tipo_mensaje = 'warning';
    }
}

$departamentos = $controladorDepartamento->listarDepartamentos();
$distritos = $controladorDistrito->listarDistritos();

if (!$esAdmin && $iddepartamento_usuario) {
    $departamentos = array_values(array_filter($departamentos, function ($dept) use ($iddepartamento_usuario) {
        return isset($dept['iddepartamento']) && (int) $dept['iddepartamento'] === (int) $iddepartamento_usuario;
    }));
}

?>

<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="campamentos.php">Campamentos</a></li>
                <li class="breadcrumb-item active">Crear Campamento</li>
            </ol>
        </nav>
        <h2 class="mb-0 fw-bold">Crear Nuevo Campamento</h2>
        <p class="text-muted">Registra un nuevo campamento o convención</p>
    </div>
</div>

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show" role="alert">
        <?= $mensaje ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="POST" action="">

                    <div class="row g-3">

                        <div class="col-md-8">
                            <label class="form-label">Nombre del Campamento <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tipo <span class="text-danger">*</span></label>
                            <select name="tipo" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <option value="campamento">Campamento</option>
                                <option value="convencion">Convención</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Departamento <span class="text-danger">*</span></label>
                            <select name="iddepartamento" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <?php foreach ($departamentos as $dept): ?>
                                    <option value="<?= $dept['iddepartamento'] ?>">
                                        <?= htmlspecialchars($dept['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Distrito (Opcional)</label>
                            <select name="iddistrito" class="form-select">
                                <option value="">Nacional (Todos los distritos)</option>
                                <?php foreach ($distritos as $dist): ?>
                                    <option value="<?= $dist['iddistrito'] ?>">
                                        <?= htmlspecialchars($dist['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Dejar vacío para campamento nacional</small>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Fecha Inicio <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_inicio" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Fecha Fin <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_fin" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Límite Inscripción <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_limite" class="form-control" required>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Lugar</label>
                            <input type="text" name="lugar" class="form-control"
                                placeholder="Ej: Centro Recreativo La Montaña">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Costo (USD) <span class="text-danger">*</span></label>
                            <input type="number" name="costo" class="form-control" step="0.01" min="0" value="0"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Estado <span class="text-danger">*</span></label>
                            <select name="estado" class="form-select" required>
                                <option value="activo" selected>Activo</option>
                                <option value="cerrado">Cerrado</option>
                                <option value="cancelado">Cancelado</option>
                            </select>
                        </div>

                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between">
                        <a href="campamentos.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Crear Campamento
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm bg-light">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-info-circle me-2"></i>Información</h5>
                <hr>
                <p class="small mb-2"><strong>Campamento:</strong> Evento de varios días con actividades recreativas y
                    espirituales.</p>
                <p class="small mb-2"><strong>Convención:</strong> Evento formal con conferencias y talleres.</p>
                <p class="small mb-2"><strong>Nacional:</strong> Si no selecciona distrito, será visible para todos los
                    distritos.</p>
                <p class="small mb-0"><strong>Estado Activo:</strong> Los miembros podrán inscribirse al campamento.</p>
            </div>
        </div>
    </div>
</div>
