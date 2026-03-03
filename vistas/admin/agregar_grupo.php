<?php
include_once(__DIR__ . "/../../controladores/controlador_grupos.php");

$controlador = new controlador_grupos();
$mensaje = '';
$tipoMensaje = '';

// Verificar sesión
if (!isset($_SESSION['usuario']['idusuario'])) {
    header("Location: index.php?url=login");
    exit;
}

if (isset($_POST['guardar'])) {
    try {
        // Validar campos requeridos
        if (empty($_POST['nombre'])) {
            throw new Exception("El nombre del grupo es obligatorio");
        }
        
        if (empty($_POST['idactividad'])) {
            throw new Exception("Debe seleccionar un campamento");
        }

        $idactividad = (int)$_POST['idactividad'];
        $nombre = trim($_POST['nombre']);
        $lider_persona_id = !empty($_POST['lider_persona_id']) ? (int)$_POST['lider_persona_id'] : null;

        $resultado = $controlador->crearGrupo($idactividad, $nombre, $lider_persona_id);

        if ($resultado) {
            header("Location: index.php?url=listar_grupo&msg=created");
            exit;
        } else {
            throw new Exception("Error al crear el grupo");
        }

    } catch (Exception $e) {
        $mensaje = "Error: " . $e->getMessage();
        $tipoMensaje = "danger";
    }
}

// Obtener lista de campamentos para el select
include_once(__DIR__ . "/../../controladores/controlador_campamento.php");
$controladorCampamento = new controlador_campamento();
$campamentos = $controladorCampamento->listarCampamentos();

// Obtener lista de personas para el líder
include_once(__DIR__ . "/../../controladores/controladorpersona.php");
$controladorPersona = new controlador_persona();
$personas = $controladorPersona->persona();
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
                    <li class="breadcrumb-item active" aria-current="page">Nuevo Grupo</li>
                </ol>
            </nav>
            <h2 class="fw-bold">Crear Nuevo Grupo de Campamento</h2>
            <p class="text-muted">Registra un nuevo grupo para un campamento específico</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="" method="post">
                        <div class="mb-3">
                            <label for="idactividad" class="form-label">Campamento *</label>
                            <select name="idactividad" id="idactividad" class="form-select" required>
                                <option value="">Seleccione un campamento</option>
                                <?php foreach ($campamentos as $campamento): ?>
                                    <option value="<?= $campamento['idactividad'] ?>"
                                        <?= (isset($_POST['idactividad']) && $_POST['idactividad'] == $campamento['idactividad']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($campamento['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="form-text text-muted">
                                Selecciona el campamento al que pertenecerá este grupo
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre del grupo *</label>
                            <input type="text" name="nombre" id="nombre" class="form-control"
                                placeholder="Ej: Equipo Rojo, Grupo Josué, etc."
                                value="<?= isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : '' ?>"
                                required>
                            <small class="form-text text-muted">
                                Ingresa un nombre descriptivo para el grupo
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="lider_persona_id" class="form-label">Líder del grupo</label>
                            <select name="lider_persona_id" id="lider_persona_id" class="form-select">
                                <option value="">Sin líder asignado</option>
                                <?php if (isset($personas) && is_array($personas)): ?>
                                    <?php foreach ($personas as $persona): ?>
                                        <option value="<?= $persona['idpersona'] ?>"
                                            <?= (isset($_POST['lider_persona_id']) && $_POST['lider_persona_id'] == $persona['idpersona']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($persona['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <small class="form-text text-muted">
                                Opcional: Selecciona un líder para el grupo
                            </small>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Nota:</strong> Los grupos son específicos de cada campamento.
                            Podrás asignar personas al grupo después de crearlo.
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="guardar" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Crear Grupo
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
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-lightbulb text-warning me-2"></i>Consejos
                    </h5>
                    <ul class="mb-0">
                        <li class="mb-2">Los grupos son específicos de cada campamento</li>
                        <li class="mb-2">Usa nombres descriptivos como "Equipo Rojo" o "Grupo Josué"</li>
                        <li class="mb-2">Puedes asignar un líder opcional</li>
                        <li>Los participantes se asignarán automáticamente al pagar</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>