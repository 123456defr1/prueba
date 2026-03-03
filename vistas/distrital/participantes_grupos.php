<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header('Location: ../../index.php');
    exit();
}

$usuario = $_SESSION['usuario'];
$distrito_id = $usuario['distrito_id'] ?? null;

require_once '../../config/database.php';
$pdo = getConnection();

// Obtener actividades donde los usuarios del distrito han inscrito personas
$stmt = $pdo->prepare("
    SELECT DISTINCT a.idactividad, a.nombre, a.fecha_inicio
    FROM actividad a
    INNER JOIN inscripcion i ON a.idactividad = i.idactividad
    INNER JOIN usuario u ON i.inscrito_por_usuario_id = u.idusuario
    WHERE u.distrito_id = :distrito_id
    ORDER BY a.fecha_inicio DESC
");
$stmt->execute([':distrito_id' => $distrito_id]);
$actividades = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Filtro de actividad
$idactividad = $_GET['actividad'] ?? null;
$participantes = [];

if ($idactividad) {
    // Obtener participantes con sus grupos (solo del distrito)
    $stmt = $pdo->prepare("
        SELECT 
            i.idinscripcion,
            p.nombre as nombre_persona,
            p.fecha_nacimiento,
            p.genero,
            p.telefono,
            p.email,
            p.dui,
            i.estado_pago,
            i.metodo_pago,
            i.fecha_inscripcion,
            i.monto_pagado,
            ge.nombre as nombre_grupo,
            ge.idgrupo_evento,
            u.nombre as inscrito_por
        FROM inscripcion i
        INNER JOIN persona p ON i.idpersona = p.idpersona
        INNER JOIN actividad a ON i.idactividad = a.idactividad
        INNER JOIN usuario u ON i.inscrito_por_usuario_id = u.idusuario
        LEFT JOIN inscripcion_grupo ig ON i.idinscripcion = ig.idinscripcion
        LEFT JOIN grupo_evento ge ON ig.idgrupo_evento = ge.idgrupo_evento
        WHERE i.idactividad = :idactividad
        AND u.distrito_id = :distrito_id
        ORDER BY i.fecha_inscripcion DESC
    ");
    $stmt->execute([
        ':idactividad' => $idactividad,
        ':distrito_id' => $distrito_id
    ]);
    $participantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

include 'header.php';
?>

<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-people me-2"></i>Participantes Inscritos por Grupo</h2>
            <p class="text-muted">Listado de personas inscritas y sus grupos asignados</p>
        </div>
    </div>

    <!-- Filtro de Actividad -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Seleccionar Actividad:</label>
                    <select name="actividad" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Seleccione una actividad --</option>
                        <?php foreach ($actividades as $act): ?>
                        <option value="<?= $act['idactividad'] ?>" <?= $idactividad == $act['idactividad'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($act['nombre']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <?php if ($idactividad && !empty($participantes)): ?>
    <!-- Tabla de Participantes -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-list-ul me-2"></i>
                Total de Participantes: <?= count($participantes) ?>
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Fecha Nac.</th>
                            <th>Género</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>DUI</th>
                            <th>Grupo Asignado</th>
                            <th>Estado Pago</th>
                            <th>Fecha Inscripción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($participantes as $index => $part): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td>
                                <strong><?= htmlspecialchars($part['nombre_persona']) ?></strong>
                                <?php if ($part['inscrito_por']): ?>
                                <br><small class="text-muted">Por: <?= htmlspecialchars($part['inscrito_por']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($part['fecha_nacimiento']): ?>
                                    <?= date('d/m/Y', strtotime($part['fecha_nacimiento'])) ?>
                                    <br><small class="text-muted">
                                        <?php 
                                        $edad = date_diff(date_create($part['fecha_nacimiento']), date_create('today'))->y;
                                        echo $edad . ' años';
                                        ?>
                                    </small>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($part['genero'] === 'Masculino'): ?>
                                    <i class="bi bi-gender-male text-primary"></i> M
                                <?php elseif ($part['genero'] === 'Femenino'): ?>
                                    <i class="bi bi-gender-female text-danger"></i> F
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($part['telefono'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($part['email'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($part['dui'] ?? '-') ?></td>
                            <td>
                                <?php if ($part['nombre_grupo']): ?>
                                    <span class="badge bg-success">
                                        <i class="bi bi-people-fill me-1"></i>
                                        <?= htmlspecialchars($part['nombre_grupo']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Sin grupo</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $badge_class = [
                                    'pendiente' => 'bg-warning',
                                    'pagado' => 'bg-info',
                                    'validado' => 'bg-success'
                                ];
                                $estado_texto = ucfirst($part['estado_pago']);
                                $badge = $badge_class[$part['estado_pago']] ?? 'bg-secondary';
                                ?>
                                <span class="badge <?= $badge ?>">
                                    <?= $estado_texto ?>
                                </span>
                            </td>
                            <td>
                                <?= date('d/m/Y H:i', strtotime($part['fecha_inscripcion'])) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Resumen por Grupos -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-diagram-3 me-2"></i>Resumen por Grupos</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php
                        // Agrupar por grupos
                        $grupos = [];
                        foreach ($participantes as $part) {
                            $grupo_nombre = $part['nombre_grupo'] ?? 'Sin grupo';
                            if (!isset($grupos[$grupo_nombre])) {
                                $grupos[$grupo_nombre] = 0;
                            }
                            $grupos[$grupo_nombre]++;
                        }
                        
                        foreach ($grupos as $nombre => $cantidad):
                        ?>
                        <div class="col-md-3 mb-3">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <h3 class="text-primary"><?= $cantidad ?></h3>
                                    <p class="mb-0"><?= htmlspecialchars($nombre) ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php elseif ($idactividad && empty($participantes)): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        No hay participantes inscritos en esta actividad aún.
    </div>
    <?php elseif (!$idactividad): ?>
    <div class="alert alert-secondary">
        <i class="bi bi-arrow-up me-2"></i>
        Selecciona una actividad para ver los participantes inscritos.
    </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
