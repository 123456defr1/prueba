<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y SOLO admin (1) o nacional (4) pueden gestionar grupos
if (!isset($_SESSION['usuario']) || !in_array($_SESSION['usuario']['idrol'], [1, 4])) {
    header("Location: ../../index.php");
    exit();
}

$usuario = $_SESSION['usuario'];

// Incluir controlador
require_once(__DIR__ . "/../../controladores/ControladorGrupos.php");

$controlador = new ControladorGrupos();

// Obtener distrito del usuario
$distrito_id = $_SESSION['distrito_id'] ?? $usuario['distrito_id'] ?? null;

if (!$distrito_id) {
    echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Error</title>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css' rel='stylesheet'></head>";
    echo "<body><div class='container mt-5'><div class='alert alert-danger'>";
    echo "<h4>Error: Usuario distrital sin distrito asignado</h4>";
    echo "<p>Su usuario no tiene un distrito asignado. Por favor contacte al administrador.</p>";
    echo "<a href='actualizar_sesion.php' class='btn btn-primary me-2'>Actualizar Sesión</a>";
    echo "<a href='index.php' class='btn btn-secondary'>Volver al inicio</a>";
    echo "</div></div></body></html>";
    exit();
}

// Obtener campamentos del distrito usando el controlador
$campamentos = $controlador->obtenerCampamentosDistrito($distrito_id);

// Filtrar campamento seleccionado
$campamento_id = $_GET['campamento'] ?? null;
$grupos = [];

if ($campamento_id) {
    $grupos = $controlador->obtenerGruposPorCampamento($campamento_id);
}

include 'header.php';
?>

<div class="container-fluid px-4">

    <!-- Encabezado -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-people me-2 text-primary"></i>Gestión de Grupos
            </h1>
            <p class="text-muted">Organiza y administra los grupos de cada campamento</p>
        </div>
        <div class="col-md-4 text-end">
            <?php if ($campamento_id): ?>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#nuevoGrupoModal">
                    <i class="bi bi-plus-circle me-2"></i>Nuevo Grupo
                </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Selector de Campamento -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET">
                <div class="row align-items-end g-3">
                    <div class="col-md-10">
                        <label class="form-label"><strong>Seleccionar Campamento</strong></label>
                        <select name="campamento" class="form-select" required>
                            <option value="">-- Seleccione un campamento --</option>
                            <?php foreach ($campamentos as $camp): ?>
                                <option value="<?= $camp['idactividad'] ?>" <?= $campamento_id == $camp['idactividad'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($camp['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (empty($campamentos)): ?>
                            <small class="text-danger">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                No hay campamentos disponibles para tu distrito (ID: <?= $distrito_id ?>).
                                <a href="nuevo_campamento.php" class="text-primary">Crear nuevo campamento</a>
                            </small>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100" <?= empty($campamentos) ? 'disabled' : '' ?>>
                            <i class="bi bi-search me-2"></i>Ver Grupos
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista de Grupos -->
    <?php if ($campamento_id && !empty($grupos)): ?>
        <div class="row g-4">
            <?php foreach ($grupos as $grupo): ?>
                <?php
                // Obtener integrantes del grupo usando el controlador
                $integrantes = $controlador->obtenerIntegrantesGrupo($grupo['idgrupo_evento']);
                $total_integrantes = count($integrantes);
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-gradient"
                            style="background: linear-gradient(135deg, #741d2d 0%, #a02838 100%);">
                            <h5 class="text-white mb-0">
                                <i class="bi bi-people-fill me-2"></i><?= htmlspecialchars($grupo['nombre']) ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-primary"><?= $total_integrantes ?> integrantes</span>
                                <?php if (!empty($grupo['lider_nombre'])): ?>
                                    <span class="badge bg-success">
                                        <i class="bi bi-star-fill me-1"></i>Líder asignado
                                    </span>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($grupo['lider_nombre'])): ?>
                                <div class="alert alert-light border-start border-primary border-4 mb-3">
                                    <strong><i class="bi bi-person-badge me-2"></i>Líder:</strong><br>
                                    <?= htmlspecialchars($grupo['lider_nombre']) ?>
                                </div>
                            <?php endif; ?>

                            <!-- Lista de integrantes -->
                            <?php if (!empty($integrantes)): ?>
                                <h6 class="mb-2">Integrantes:</h6>
                                <div class="list-group list-group-flush" style="max-height: 200px; overflow-y: auto;">
                                    <?php foreach ($integrantes as $integrante): ?>
                                        <div class="list-group-item px-0 py-2">
                                            <i class="bi bi-person-circle me-2 text-primary"></i>
                                            <?= htmlspecialchars($integrante['nombre']) ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-3 text-muted">
                                    <i class="bi bi-inbox"></i>
                                    <p class="small mb-0">Sin integrantes</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer bg-white">
                            <div class="d-flex gap-2">
                                <a href="editar_grupo.php?id=<?= $grupo['idgrupo_evento'] ?>"
                                    class="btn btn-sm btn-outline-primary flex-fill">
                                    <i class="bi bi-pencil"></i> Editar
                                </a>
                                <a href="asignar_integrantes.php?grupo=<?= $grupo['idgrupo_evento'] ?>"
                                    class="btn btn-sm btn-outline-info flex-fill">
                                    <i class="bi bi-person-plus"></i> Asignar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php elseif ($campamento_id): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-people text-muted" style="font-size: 4rem;"></i>
                <h4 class="text-muted mt-3">No hay grupos creados</h4>
                <p class="text-muted">Crea el primer grupo para este campamento</p>
                <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#nuevoGrupoModal">
                    <i class="bi bi-plus-circle me-2"></i>Crear Primer Grupo
                </button>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Nuevo Grupo -->
<div class="modal fade" id="nuevoGrupoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="../../controladores/procesar_grupo.php" method="POST">
                <input type="hidden" name="idactividad" value="<?= $campamento_id ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Crear Nuevo Grupo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre del Grupo <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" class="form-control" required
                            placeholder="Ej: Equipo Rojo, Grupo 1, etc.">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Líder del Grupo (Opcional)</label>
                        <select name="lider_persona_id" class="form-select">
                            <option value="">-- Sin líder --</option>
                            <!-- Aquí se cargarían las personas disponibles -->
                        </select>
                        <small class="text-muted">Puede asignarse posteriormente</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Crear Grupo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>