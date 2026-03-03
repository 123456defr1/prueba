<?php
include_once(__DIR__ . "/../../controladores/controlador_grupos.php");

// Verificar que se haya pasado un ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php?url=listar_grupo");
    exit;
}

$id = $_GET['id'];
$controlador = new controlador_grupos();
$grupo = $controlador->obtenerGrupo($id);

if (!$grupo) {
    header("Location: index.php?url=listar_grupo");
    exit;
}

// Confirmar eliminación
if (isset($_POST['confirmar_eliminar'])) {
    try {
        $resultado = $controlador->eliminarGrupo($id);
        
        if ($resultado) {
            header("Location: index.php?url=listar_grupo&msg=deleted");
            exit;
        } else {
            throw new Exception("Error al eliminar el grupo");
        }

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard_admin">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php?url=listar_grupo">Grupos</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Eliminar</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Confirmar Eliminación de Grupo
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-x-circle me-2"></i><?= $error ?>
                        </div>
                    <?php endif; ?>

                    <div class="alert alert-warning">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Advertencia:</strong> Esta acción no se puede deshacer.
                        El grupo será eliminado permanentemente del sistema.
                    </div>

                    <h5 class="mb-3">Información del Grupo a Eliminar:</h5>

                    <dl class="row">
                        <dt class="col-sm-4">ID:</dt>
                        <dd class="col-sm-8"><?= $grupo['idgrupo'] ?></dd>

                        <dt class="col-sm-4">Nombre:</dt>
                        <dd class="col-sm-8"><strong><?= htmlspecialchars($grupo['nombre']) ?></strong></dd>

                        <dt class="col-sm-4">Descripción:</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($grupo['descripcion'] ?? 'Sin descripción') ?></dd>

                        <?php if (isset($grupo['creado_por'])): ?>
                            <dt class="col-sm-4">Creado por:</dt>
                            <dd class="col-sm-8"><?= htmlspecialchars($grupo['creado_por']) ?></dd>
                        <?php endif; ?>
                    </dl>

                    <div class="alert alert-info">
                        <i class="bi bi-people me-2"></i>
                        <strong>Nota:</strong> Si hay personas asignadas a este grupo,
                        también se eliminarán esas asignaciones.
                    </div>

                    <form action="" method="post" class="mt-4">
                        <div class="d-flex gap-2">
                            <button type="submit" name="confirmar_eliminar" class="btn btn-danger">
                                <i class="bi bi-trash me-2"></i>Sí, Eliminar Grupo
                            </button>
                            <a href="index.php?url=listar_grupo" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>