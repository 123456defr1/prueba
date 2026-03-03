<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación
if (!isset($_SESSION['idusuario'])) {
    header('Location: ../../index.php');
    exit;
}

// Solo admin (4) y nacional (1) pueden acceder
if (!in_array($_SESSION['idrol'], [1, 4])) {
    header('Location: ../../index.php');
    exit;
}

require_once(__DIR__ . "/../../controladores/controlador_campamento.php");

// Inicializar el controlador
$controladorCampamento = new controlador_campamento();

// Obtener filtros de la URL
$filtro_tipo = $_GET['tipo'] ?? '';
$filtro_estado = $_GET['estado'] ?? '';

$filtros = [];
if ($filtro_tipo) {
    $filtros['tipo'] = $filtro_tipo;
}
if ($filtro_estado) {
    $filtros['estado'] = $filtro_estado;
}

$result = $controladorCampamento->listarCampamentos($filtros);
$campamentos = is_array($result) ? $result : [];
$success = $_GET['success'] ?? false;
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="fw-bold">Lista de Campamentos</h2>
            <p class="text-muted">Gestión completa de campamentos y convenciones</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="index.php?url=nuevo_campamento" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Nuevo Campamento
            </a>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>Campamento creado exitosamente!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Filtros -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-3 align-items-end">
                <input type="hidden" name="url" value="lista_campamentos">
                <div class="col-md-3">
                    <label class="form-label small">Tipo</label>
                    <select name="tipo" class="form-select">
                        <option value="">Todos</option>
                        <option value="campamento" <?= $filtro_tipo == 'campamento' ? 'selected' : '' ?>>Campamento
                        </option>
                        <option value="convencion" <?= $filtro_tipo == 'convencion' ? 'selected' : '' ?>>Convención
                        </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="activo" <?= $filtro_estado == 'activo' ? 'selected' : '' ?>>Activo</option>
                        <option value="cerrado" <?= $filtro_estado == 'cerrado' ? 'selected' : '' ?>>Cerrado</option>
                        <option value="cancelado" <?= $filtro_estado == 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>Filtrar
                    </button>
                    <a href="index.php?url=lista_campamentos" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </div>
                <div class="col-md-3 text-end">
                    <small class="text-muted">Total: <strong><?= count($campamentos) ?></strong> campamentos</small>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de Campamentos -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <?php if (!empty($campamentos)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Tipo</th>
                                <th>Departamento</th>
                                <th>Distrito</th>
                                <th>Fechas</th>
                                <th>Costo</th>
                                <th>Estado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($campamentos as $camp): ?>
                                <tr>
                                    <td><span class="badge bg-secondary">#<?= $camp['idactividad'] ?></span></td>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($camp['nombre']) ?></div>
                                        <?php if ($camp['lugar']): ?>
                                            <small class="text-muted">
                                                <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($camp['lugar']) ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?= ucfirst($camp['tipo']) ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($camp['nombre_departamento'] ?? 'N/A') ?></td>
                                    <td>
                                        <?php if ($camp['iddistrito']): ?>
                                            <?= htmlspecialchars($camp['nombre_distrito'] ?? 'N/A') ?>
                                        <?php else: ?>
                                            <span class="badge bg-primary">Nacional</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small>
                                            <i class="bi bi-calendar3"></i>
                                            <?= date('d/m/Y', strtotime($camp['fecha_inicio'])) ?><br>
                                            <i class="bi bi-calendar-check"></i>
                                            <?= date('d/m/Y', strtotime($camp['fecha_fin'])) ?>
                                        </small>
                                    </td>
                                    <td><strong>$<?= number_format($camp['costo'], 2) ?></strong></td>
                                    <td>
                                        <?php
                                        $badge = $camp['estado'] == 'activo' ? 'success' :
                                            ($camp['estado'] == 'cerrado' ? 'danger' : 'warning');
                                        ?>
                                        <span class="badge bg-<?= $badge ?>"><?= ucfirst($camp['estado']) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="index.php?url=ver_campamento&id=<?= $camp['idactividad'] ?>"
                                                class="btn btn-outline-info" title="Ver detalles">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="index.php?url=editar_campamento&id=<?= $camp['idactividad'] ?>"
                                                class="btn btn-outline-primary" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="index.php?url=agenda_campamento&id=<?= $camp['idactividad'] ?>"
                                                class="btn btn-outline-success" title="Agenda">
                                                <i class="bi bi-calendar-week"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger"
                                                onclick="confirmarEliminar(<?= $camp['idactividad'] ?>, '<?= addslashes($camp['nombre']) ?>')"
                                                title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                    <h5 class="mt-3">No se encontraron campamentos</h5>
                    <p class="text-muted">
                        <?= !empty($filtro_tipo) || !empty($filtro_estado) ?
                            'Intenta ajustar los filtros de búsqueda.' :
                            'Crea tu primer campamento para comenzar.'
                            ?>
                    </p>
                    <?php if (empty($filtro_tipo) && empty($filtro_estado)): ?>
                        <a href="index.php?url=nuevo_campamento" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Crear Campamento
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal de confirmación de eliminación -->
<div class="modal fade" id="eliminarModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2"></i>Confirmar Eliminación</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de eliminar el campamento <strong id="nombreCampamento"></strong>?</p>
                <p class="text-danger small mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Esta acción cambiará el estado a cancelado.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="#" id="btnConfirmarEliminar" class="btn btn-danger">
                    <i class="bi bi-trash me-2"></i>Eliminar
                </a>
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