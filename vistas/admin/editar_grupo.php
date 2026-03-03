<?php
include_once(__DIR__ . "/../../controladores/controlador_grupos.php");

$controlador = new controlador_grupos();
$mensaje = '';
$tipoMensaje = '';
$grupo = null;

// Verificar que se haya pasado un ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php?url=listar_grupo");
    exit;
}

$id = $_GET['id'];
$grupo = $controlador->obtenerGrupo($id);

if (!$grupo) {
    header("Location: index.php?url=listar_grupo");
    exit;
}

// Verificar sesión
if (!isset($_SESSION['usuario']['idusuario'])) {
    header("Location: index.php?url=login");
    exit;
}

if (isset($_POST['actualizar'])) {
    try {
        // Validar campos requeridos
        if (empty($_POST['nombre'])) {
            throw new Exception("El nombre del grupo es obligatorio");
        }

        $nombre = trim($_POST['nombre']);
        $lider_persona_id = !empty($_POST['lider_persona_id']) ? (int) $_POST['lider_persona_id'] : null;

        $resultado = $controlador->actualizarGrupo($id, $nombre, $lider_persona_id);

        if ($resultado) {
            header("Location: index.php?url=listar_grupo&msg=updated");
            exit;
        } else {
            throw new Exception("Error al actualizar el grupo");
        }

    } catch (Exception $e) {
        $mensaje = "Error: " . $e->getMessage();
        $tipoMensaje = "danger";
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
                    <li class="breadcrumb-item"><a href="index.php?url=listar_grupo">Grupos</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Editar</li>
                </ol>
            </nav>
            <h2 class="fw-bold">Editar Grupo</h2>
            <p class="text-muted">Actualiza la información del grupo</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="" method="post">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre del grupo *</label>
                            <input type="text" name="nombre" id="nombre" class="form-control"
                                value="<?= htmlspecialchars($grupo['nombre']) ?>" required>
                            <small class="form-text text-muted">
                                Nombre descriptivo del grupo
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="lider_persona_id" class="form-label">Líder del grupo</label>
                            <select name="lider_persona_id" id="lider_persona_id" class="form-select">
                                <option value="">Sin líder asignado</option>
                                <?php 
                                include_once(__DIR__ . "/../../controladores/controladorpersona.php");
                                $controladorPersona = new controlador_persona();
                                $personas = $controladorPersona->persona();
                                if (isset($personas) && is_array($personas)): 
                                    foreach ($personas as $persona): ?>
                                        <option value="<?= $persona['idpersona'] ?>"
                                            <?= ($grupo['lider_persona_id'] == $persona['idpersona']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($persona['nombre']) ?>
                                        </option>
                                    <?php endforeach;
                                endif; ?>
                            </select>
                            <small class="form-text text-muted">
                                Opcional: Asigna un líder para el grupo
                            </small>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="actualizar" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Actualizar Grupo
                            </button>
                            <a href="index.php?url=listar_grupo" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Información del Grupo</h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5">ID del Grupo:</dt>
                        <dd class="col-sm-7"><?= $grupo['idgrupo_evento'] ?></dd>

                        <dt class="col-sm-5">Nombre Actual:</dt>
                        <dd class="col-sm-7"><strong><?= htmlspecialchars($grupo['nombre']) ?></strong></dd>

                        <dt class="col-sm-5">Miembros:</dt>
                        <dd class="col-sm-7"><?= $grupo['total_miembros'] ?? 0 ?> participante(s)</dd>
                    </dl>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-3 bg-warning bg-opacity-10">
                <div class="card-body">
                    <h6 class="text-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>Nota Importante
                    </h6>
                    <p class="mb-0 small">
                        Los cambios al nombre del grupo se reflejarán en todos los lugares donde se use este grupo.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>