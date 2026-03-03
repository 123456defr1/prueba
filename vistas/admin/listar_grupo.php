<?php
include_once(__DIR__ . "/../../controladores/controlador_grupos.php");
include_once(__DIR__ . "/../../controladores/controlador_campamento.php");

$controlador = new controlador_grupos();
$controladorCampamento = new controlador_campamento();

$mensaje = '';
$tipoMensaje = '';

// Obtener lista de campamentos para el filtro
$campamentos = $controladorCampamento->listarCampamentos();

// Obtener grupos (si se especifica un campamento)
$grupos = [];
$idactividad_filtro = isset($_GET['idactividad']) ? (int)$_GET['idactividad'] : null;

if ($idactividad_filtro) {
    $grupos = $controlador->listarGrupos($idactividad_filtro);
}

if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'created':
            $mensaje = 'Grupo creado exitosamente';
            $tipoMensaje = 'success';
            break;
        case 'updated':
            $mensaje = 'Grupo actualizado exitosamente';
            $tipoMensaje = 'success';
            break;
        case 'deleted':
            $mensaje = 'Grupo eliminado exitosamente';
            $tipoMensaje = 'success';
            break;
    }
}
?>

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipoMensaje ?> alert-dismissible fade show" role="alert">
        <?= $mensaje ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard_admin">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Grupos de Campamento</li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1">Gestión de Grupos</h2>
                    <p class="text-muted">Organiza y gestiona los grupos de cada campamento</p>
                </div>
                <a href="index.php?url=agregar_grupo" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Nuevo Grupo
                </a>
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <label for="filtro_campamento" class="form-label fw-bold">
                        <i class="bi bi-funnel me-2"></i>Filtrar por Campamento
                    </label>
                    <select id="filtro_campamento" class="form-select" onchange="filtrarGrupos(this.value)">
                        <option value="">Seleccione un campamento...</option>
                        <?php foreach ($campamentos as $campamento): ?>
                            <option value="<?= $campamento['idactividad'] ?>"
                                <?= ($idactividad_filtro == $campamento['idactividad']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($campamento['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <?php if (!$idactividad_filtro): ?>
                <div class="card border-0 shadow-sm bg-light">
                    <div class="card-body p-5 text-center">
                        <i class="bi bi-people text-muted" style="font-size: 4rem;"></i>
                        <h4 class="mt-3 text-muted">Selecciona un campamento</h4>
                        <p class="text-muted">Usa el filtro de arriba para ver los grupos de un campamento específico</p>
                    </div>
                </div>
            <?php elseif (empty($grupos)): ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-5 text-center">
                        <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                        <h4 class="mt-3 text-muted">No hay grupos registrados</h4>
                        <p class="text-muted">Aún no se han creado grupos para este campamento</p>
                        <a href="index.php?url=agregar_grupo" class="btn btn-primary mt-3">
                            <i class="bi bi-plus-circle me-2"></i>Crear Primer Grupo
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-people me-2"></i>
                            Grupos Registrados (<?= count($grupos) ?>)
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nombre del Grupo</th>
                                        <th>Líder</th>
                                        <th>Miembros</th>
                                        <th>Campamento</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($grupos as $grupo): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($grupo['nombre']) ?></strong>
                                            </td>
                                            <td>
                                                <?php if (!empty($grupo['lider_nombre'])): ?>
                                                    <i class="bi bi-person-badge me-1"></i>
                                                    <?= htmlspecialchars($grupo['lider_nombre']) ?>
                                                <?php else: ?>
                                                    <span class="text-muted">Sin líder</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary">
                                                    <?= $grupo['total_miembros'] ?? 0 ?> participante(s)
                                                </span>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($grupo['nombre_actividad']) ?>
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="index.php?url=editar_grupo&id=<?= $grupo['idgrupo_evento'] ?>"
                                                        class="btn btn-outline-warning" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <button onclick="confirmarEliminar(<?= $grupo['idgrupo_evento'] ?>)"
                                                        class="btn btn-outline-danger" title="Eliminar">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function filtrarGrupos(idactividad) {
    if (idactividad) {
        window.location.href = 'index.php?url=listar_grupo&idactividad=' + idactividad;
    } else {
        window.location.href = 'index.php?url=listar_grupo';
    }
}

function confirmarEliminar(idgrupo) {
    if (confirm('¿Está seguro de que desea eliminar este grupo?\n\nEsta acción no se puede deshacer.')) {
        window.location.href = 'index.php?url=eliminar_grupo&id=' + idgrupo;
    }
}
</script>