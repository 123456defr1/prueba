<?php
require_once '../../controladores/controlador_campamento.php';
require_once '../../controladores/controlador_departamento.php';
require_once '../../controladores/controlador_distrito.php';

$controladorCampamento = new controlador_campamento();
$controladorDepartamento = new controlador_departamento();
$controladorDistrito = new controlador_distrito();

$id = $_GET['id'] ?? 0;
$campamento = $controladorCampamento->obtenerCampamento($id);

if (!$campamento) {
    header("Location: campamentos.php");
    exit();
}

$mensaje = '';
$tipo_mensaje = '';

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

    $resultado = $controladorCampamento->actualizarCampamento(
        $id,
        $nombre,
        $tipo,
        $descripcion,
        $fecha_inicio,
        $fecha_fin,
        $fecha_limite_inscripcion,
        $lugar,
        $costo,
        $iddepartamento,
        $iddistrito,
        $estado,
        $_SESSION['usuario']['idusuario'] ?? null
    );

    if ($resultado) {
        $mensaje = 'Campamento actualizado exitosamente';
        $tipo_mensaje = 'success';
        $campamento = $controladorCampamento->obtenerCampamento($id);
    } else {
        $mensaje = 'Error al actualizar el campamento';
        $tipo_mensaje = 'danger';
    }
}

$departamentos = $controladorDepartamento->listarDepartamentos();
$distritos = $controladorDistrito->listarDistritos();

// Asegurar que el header esté incluido (para acceso directo o via index)
require_once __DIR__ . '/header.php';

// header.php incluido por index.php
?>

<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="campamentos.php">Campamentos</a></li>
                <li class="breadcrumb-item active">Editar Campamento</li>
            </ol>
        </nav>
        <h2 class="mb-0 fw-bold">Editar Campamento</h2>
        <p class="text-muted"><?= htmlspecialchars($campamento['nombre']) ?></p>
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
                            <input type="text" name="nombre" class="form-control"
                                value="<?= htmlspecialchars($campamento['nombre']) ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tipo <span class="text-danger">*</span></label>
                            <select name="tipo" class="form-select" required>
                                <option value="campamento" <?= $campamento['tipo'] == 'campamento' ? 'selected' : '' ?>>
                                    Campamento</option>
                                <option value="convencion" <?= $campamento['tipo'] == 'convencion' ? 'selected' : '' ?>>
                                    Convención</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control"
                                rows="3"><?= htmlspecialchars($campamento['descripcion']) ?></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Departamento <span class="text-danger">*</span></label>
                            <select name="iddepartamento" class="form-select" required>
                                <?php foreach ($departamentos as $dept): ?>
                                    <option value="<?= $dept['iddepartamento'] ?>"
                                        <?= $campamento['iddepartamento'] == $dept['iddepartamento'] ? 'selected' : '' ?>>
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
                                    <option value="<?= $dist['iddistrito'] ?>"
                                        <?= $campamento['iddistrito'] == $dist['iddistrito'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($dist['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Fecha Inicio <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_inicio" class="form-control"
                                value="<?= $campamento['fecha_inicio'] ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Fecha Fin <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_fin" class="form-control"
                                value="<?= $campamento['fecha_fin'] ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Límite Inscripción <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_limite" class="form-control"
                                value="<?= $campamento['fecha_limite_inscripcion'] ?>" required>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Lugar</label>
                            <input type="text" name="lugar" class="form-control"
                                value="<?= htmlspecialchars($campamento['lugar']) ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Costo (USD) <span class="text-danger">*</span></label>
                            <input type="number" name="costo" class="form-control" step="0.01" min="0"
                                value="<?= $campamento['costo'] ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Estado <span class="text-danger">*</span></label>
                            <select name="estado" class="form-select" required>
                                <option value="activo" <?= $campamento['estado'] == 'activo' ? 'selected' : '' ?>>Activo
                                </option>
                                <option value="cerrado" <?= $campamento['estado'] == 'cerrado' ? 'selected' : '' ?>>Cerrado
                                </option>
                                <option value="cancelado" <?= $campamento['estado'] == 'cancelado' ? 'selected' : '' ?>>
                                    Cancelado</option>
                            </select>
                        </div>

                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between">
                        <a href="campamentos.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Volver
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Guardar Cambios
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-info-circle me-2"></i>Información</h5>
                <hr>
                <p class="small mb-2"><strong>ID:</strong>
                    <?= $campamento['idactividad'] ?? $campamento['idcampamento'] ?? 'N/A' ?></p>
                <p class="small mb-2"><strong>Creado:</strong>
                    <?= date('d/m/Y H:i', strtotime($campamento['fecha_creacion'])) ?></p>
                <p class="small mb-0"><strong>Estado:</strong>
                    <span class="badge bg-<?= $campamento['estado'] == 'activo' ? 'success' : 'danger' ?>">
                        <?= ucfirst($campamento['estado']) ?>
                    </span>
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>