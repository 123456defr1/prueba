<?php
include_once(__DIR__ . "/../../config/database.php");
include_once(__DIR__ . "/../../controladores/controlador_campamento.php");
include_once(__DIR__ . "/../../MODELO/modelo_departamento.php");
include_once(__DIR__ . "/../../MODELO/modelo_distrito.php");

verificarSesion();
verificarRol([1, 4]); // Nacional y Admin

$controladorCampamento = new controlador_campamento();
$modeloDepartamento = new modelo_departamento();
$modeloDistrito = new modelo_distrito();

$id = $_GET['id'] ?? 0;
$campamento = $controladorCampamento->obtenerCampamento($id);

if (!$campamento) {
    header("Location: index.php?url=lista_campamentos");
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
    $fecha_limite = $_POST['fecha_limite_inscripcion'] ?? '';
    $lugar = $_POST['lugar'] ?? '';
    $costo = $_POST['costo'] ?? 0;
    $iddepartamento = $_POST['iddepartamento'] ?? null;
    $iddistrito = $_POST['iddistrito'] ?? '';
    $iddistrito = empty($iddistrito) ? null : $iddistrito;
    $estado = $_POST['estado'] ?? 'activo';

    $resultado = $controladorCampamento->actualizarCampamento(
        $id,
        $nombre,
        $tipo,
        $descripcion,
        $fecha_inicio,
        $fecha_fin,
        $fecha_limite,
        $lugar,
        $costo,
        $iddepartamento,
        $iddistrito,
        $estado,
        $usuario['idusuario']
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

$departamentos = $modeloDepartamento->listarDepartamentos();
$distritos = $modeloDistrito->listarDistritos();
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard_admin">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php?url=lista_campamentos">Campamentos</a></li>
                    <li class="breadcrumb-item active">Editar</li>
                </ol>
            </nav>
            <h2 class="fw-bold">Editar Campamento</h2>
            <p class="text-muted"><?= htmlspecialchars($campamento['nombre']) ?></p>
        </div>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show">
            <?= $mensaje ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning py-3">
                    <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>Información del Campamento</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">

                        <div class="row g-3 mb-3">
                            <div class="col-md-9">
                                <label class="form-label fw-bold">Nombre del Campamento <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="nombre" class="form-control" required
                                    value="<?= htmlspecialchars($campamento['nombre']) ?>">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">Tipo <span class="text-danger">*</span></label>
                                <select name="tipo" class="form-select" required>
                                    <option value="campamento" <?= $campamento['tipo'] == 'campamento' ? 'selected' : '' ?>>Campamento</option>
                                    <option value="convencion" <?= $campamento['tipo'] == 'convencion' ? 'selected' : '' ?>>Convención</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Descripción</label>
                            <textarea name="descripcion" class="form-control"
                                rows="4"><?= htmlspecialchars($campamento['descripcion']) ?></textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Departamento <span
                                        class="text-danger">*</span></label>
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
                                <label class="form-label fw-bold">Distrito (Opcional)</label>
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
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Fecha Inicio <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="fecha_inicio" class="form-control" required
                                    value="<?= $campamento['fecha_inicio'] ?>">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Fecha Fin <span class="text-danger">*</span></label>
                                <input type="date" name="fecha_fin" class="form-control" required
                                    value="<?= $campamento['fecha_fin'] ?>">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Límite Inscripción <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="fecha_limite_inscripcion" class="form-control" required
                                    value="<?= $campamento['fecha_limite_inscripcion'] ?>">
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label class="form-label fw-bold">Lugar</label>
                                <input type="text" name="lugar" class="form-control"
                                    value="<?= htmlspecialchars($campamento['lugar']) ?>">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Costo (USD) <span class="text-danger">*</span></label>
                                <input type="number" name="costo" class="form-control" step="0.01" min="0"
                                    value="<?= $campamento['costo'] ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Estado <span class="text-danger">*</span></label>
                            <select name="estado" class="form-select" required>
                                <option value="activo" <?= $campamento['estado'] == 'activo' ? 'selected' : '' ?>>Activo
                                </option>
                                <option value="cerrado" <?= $campamento['estado'] == 'cerrado' ? 'selected' : '' ?>>Cerrado
                                </option>
                                <option value="cancelado" <?= $campamento['estado'] == 'cancelado' ? 'selected' : '' ?>>
                                    Cancelado</option>
                            </select>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="index.php?url=lista_campamentos" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Volver
                            </a>
                            <button type="submit" class="btn btn-warning btn-lg">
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
                    <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Detalles</h6>
                    <div class="small">
                        <p class="mb-2"><strong>ID:</strong> <?= $campamento['idactividad'] ?></p>
                        <p class="mb-2"><strong>Creado:</strong>
                            <?= isset($campamento['fecha_creacion']) ? date('d/m/Y H:i', strtotime($campamento['fecha_creacion'])) : 'N/A' ?></p>
                        <p class="mb-0">
                            <strong>Estado Actual:</strong>
                            <?php
                            $badge = $campamento['estado'] == 'activo' ? 'success' :
                                ($campamento['estado'] == 'cerrado' ? 'danger' : 'warning');
                            ?>
                            <span class="badge bg-<?= $badge ?>"><?= ucfirst($campamento['estado']) ?></span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-3 border-danger">
                <div class="card-body">
                    <h6 class="fw-bold text-danger mb-3"><i class="bi bi-exclamation-triangle me-2"></i>Zona de Peligro
                    </h6>
                    <p class="small text-muted mb-3">Eliminar el campamento lo marcará como cancelado.</p>
                    <button type="button" class="btn btn-outline-danger btn-sm w-100"
                        onclick="confirmarEliminar(<?= $id ?>, '<?= addslashes($campamento['nombre']) ?>')">
                        <i class="bi bi-trash me-2"></i>Eliminar Campamento
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmación -->
<div class="modal fade" id="eliminarModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirmar Eliminación</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Eliminar el campamento <strong id="nombreCampamento"></strong>?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="#" id="btnConfirmarEliminar" class="btn btn-danger">Eliminar</a>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmarEliminar(id, nombre) {
        document.getElementById('nombreCampamento').textContent = nombre;
        document.getElementById('btnConfirmarEliminar').href = 'index.php?url=eliminar_campamento&id=' + id;
        new bootstrap.Modal(document.getElementById('eliminarModal')).show();
    }
</script>