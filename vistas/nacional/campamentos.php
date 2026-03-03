<?php
require_once '../../controladores/controlador_campamento.php';
require_once '../../controladores/controlador_departamento.php';
require_once '../../controladores/controlador_distrito.php';
require_once __DIR__ . '/includes/helper_permisos.php';

$controladorCampamento = new controlador_campamento();
$controladorDepartamento = new controlador_departamento();
$controladorDistrito = new controlador_distrito();

// Obtener departamento del usuario nacional
$iddepartamento_usuario = obtenerDepartamentoUsuario();

// IMPORTANTE: Usuarios nacionales SIEMPRE ven solo su departamento
// Solo admin puede cambiar de departamento
if (esUsuarioAdmin()) {
    // Admin puede filtrar por cualquier departamento
    $filtro_departamento = $_GET['departamento'] ?? '';
} else {
    // Usuario nacional SIEMPRE ve solo su departamento
    $filtro_departamento = $iddepartamento_usuario;
}

$filtro_estado = $_GET['estado'] ?? '';

// Construir filtros - SIEMPRE incluir departamento para usuarios nacionales
$filtros = [];

// CRÍTICO: Filtro de departamento es obligatorio para usuarios nacionales
if ($filtro_departamento) {
    $filtros['iddepartamento'] = $filtro_departamento;
}

if ($filtro_estado) {
    $filtros['estado'] = $filtro_estado;
}

// Solo campamentos nacionales (sin distrito específico)
$filtros['iddistrito'] = null;

// Obtener campamentos
$campamentos = $controladorCampamento->listarCampamentos($filtros);

// Obtener departamentos para el filtro (pero solo mostrar el del usuario si no es admin)
$departamentos = $controladorDepartamento->listarDepartamentos();

require_once 'header.php';
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="mb-0 fw-bold">Campamentos Nacionales</h2>
        <p class="text-muted">Gestión de campamentos a nivel nacional</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="crear_campamento.php" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Crear Campamento
        </a>
    </div>
</div>

<!-- Filtros -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Departamento</label>
                <?php if (esUsuarioAdmin()): ?>
                    <select name="departamento" class="form-select">
                        <option value="">Todos los departamentos</option>
                        <?php foreach ($departamentos as $dept): ?>
                            <option value="<?= $dept['iddepartamento'] ?>" <?= $filtro_departamento == $dept['iddepartamento'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($dept['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php else: ?>
                    <!-- Usuario nacional solo ve su departamento -->
                    <input type="text" class="form-control"
                        value="<?= htmlspecialchars($departamentos[array_search($iddepartamento_usuario, array_column($departamentos, 'iddepartamento'))]['nombre'] ?? 'Tu Departamento') ?>"
                        disabled>
                    <input type="hidden" name="departamento" value="<?= $iddepartamento_usuario ?>">
                    <small class="text-muted">Solo puedes ver campamentos de tu departamento</small>
                <?php endif; ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="">Todos los estados</option>
                    <option value="activo" <?= $filtro_estado == 'activo' ? 'selected' : '' ?>>Activo</option>
                    <option value="cerrado" <?= $filtro_estado == 'cerrado' ? 'selected' : '' ?>>Cerrado</option>
                    <option value="cancelado" <?= $filtro_estado == 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-funnel"></i> Filtrar
                </button>
                <a href="campamentos.php" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle"></i> Limpiar
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Lista de Campamentos -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (!empty($campamentos)): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th>Departamento</th>
                            <th>Distrito</th>
                            <th>Fechas</th>
                            <th>Costo</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($campamentos as $camp): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($camp['nombre']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($camp['lugar'] ?? '') ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= ucfirst($camp['tipo']) ?></span>
                                </td>
                                <td><?= htmlspecialchars($camp['nombre_departamento'] ?? 'N/A') ?></td>
                                <td>
                                    <?php if ($camp['iddistrito']): ?>
                                        <?= htmlspecialchars($camp['nombre_distrito'] ?? 'N/A') ?>
                                    <?php else: ?>
                                        <span class="badge bg-info">Nacional</span>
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
                                <td>
                                    <strong>$<?= number_format($camp['costo'], 2) ?></strong>
                                </td>
                                <td>
                                    <?php
                                    $badge_class = $camp['estado'] == 'activo' ? 'bg-success' :
                                        ($camp['estado'] == 'cerrado' ? 'bg-danger' : 'bg-warning');
                                    ?>
                                    <span class="badge <?= $badge_class ?>"><?= ucfirst($camp['estado']) ?></span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="ver_campamento.php?id=<?= $camp['idactividad'] ?>" class="btn btn-outline-info"
                                            title="Ver Detalles">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="?url=editar_campamento&id=<?= $camp['idactividad'] ?>"
                                            class="btn btn-outline-primary" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="index.php?url=codigos_pago&campamento=<?= $camp['idactividad'] ?>"
                                            class="btn btn-outline-secondary" title="Códigos QR">
                                            <i class="bi bi-qr-code"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger"
                                            onclick="confirmarEliminar(<?= $camp['idactividad'] ?>, '<?= htmlspecialchars($camp['nombre'], ENT_QUOTES) ?>')"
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
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3 mb-3">No se encontraron campamentos</p>
                <a href="crear_campamento.php" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Crear Primer Campamento
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="mt-3">
    <p class="text-muted">
        <i class="bi bi-info-circle"></i>
        Total de campamentos: <strong><?= count($campamentos) ?></strong>
    </p>
</div>

<script>
    function confirmarEliminar(id, nombre) {
        if (confirm('¿Estás seguro que deseas eliminar el campamento "' + nombre + '"?\n\nEsta acción no se puede deshacer.')) {
            // Redirigir a la página de eliminación
            window.location.href = 'eliminar_campamento.php?id=' + id;
        }
    }
</script>

<?php require_once 'footer.php'; ?>