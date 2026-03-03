<?php
session_start();

require_once(__DIR__ . "/../../config/database.php");
require_once(__DIR__ . "/../../controladores/controlador_inscripcion.php");
require_once(__DIR__ . "/../../controladores/controlador_campamento.php");

try {
    $pdo = getConnection();
    $controladorInscripcion = new ControladorInscripcion();
    $controladorCampamento = new controlador_campamento();

    // Filtro por campamento
    $filtro_campamento = $_GET['campamento'] ?? '';

    // Obtener inscripciones con código de pago efectivo
    $sql = "SELECT i.idinscripcion,
                   i.codigo_confirmacion,
                   i.metodo_pago,
                   i.estado_pago,
                   i.monto_pagado,
                   i.fecha_inscripcion,
                   p.nombre as nombre_persona,
                   p.idpersona,
                   a.nombre as nombre_campamento,
                   a.idactividad
            FROM inscripcion i
            INNER JOIN persona p ON i.idpersona = p.idpersona
            INNER JOIN actividad a ON i.idactividad = a.idactividad
            WHERE i.metodo_pago = 'efectivo_fisico'";

    if ($filtro_campamento) {
        $sql .= " AND a.idactividad = :idactividad";
    }

    $sql .= " ORDER BY i.fecha_inscripcion DESC";

    $stmt = $pdo->prepare($sql);
    if ($filtro_campamento) {
        $stmt->execute([':idactividad' => $filtro_campamento]);
    } else {
        $stmt->execute();
    }

    $inscripciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Obtener campamentos para filtro
    $campamentos = $controladorCampamento->listarcampamentos([]);
    if (!is_array($campamentos)) {
        $campamentos = [];
    }

} catch (Exception $e) {
    echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    $inscripciones = [];
    $campamentos = [];
}

// Agrupar por estado
$pendientes = array_filter($inscripciones, fn($i) => $i['estado_pago'] == 'pendiente');
$validados = array_filter($inscripciones, fn($i) => $i['estado_pago'] != 'pendiente');

// Manejar mensajes de redirección
$mensaje = '';
$tipo_mensaje = '';
if (isset($_GET['validado'])) {
    $mensaje = 'Pago validado exitosamente.';
    $tipo_mensaje = 'success';
} elseif (isset($_GET['error'])) {
    $mensaje = $_GET['msg'] ?? 'Error al validar el pago.';
    $tipo_mensaje = 'danger';
}
?>

<div class="container-fluid">
    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show" role="alert">
            <i class="bi bi-<?= $tipo_mensaje === 'success' ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
            <?= htmlspecialchars($mensaje) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="fw-bold">Códigos de Pago</h2>
            <p class="text-muted">Gestión de códigos de confirmación de pago</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="index.php?url=inscripciones_campamento" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Volver a Inscripciones
            </a>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <h6 class="text-white-50 mb-1">Total Códigos</h6>
                    <h2 class="mb-0"><?= count($inscripciones) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-warning text-dark">
                <div class="card-body">
                    <h6 class="mb-1">Pendientes</h6>
                    <h2 class="mb-0"><?= count($pendientes) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <h6 class="text-white-50 mb-1">Validados</h6>
                    <h2 class="mb-0"><?= count($validados) ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtro -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-3 align-items-end">
                <input type="hidden" name="url" value="codigos_pago">
                <div class="col-md-6">
                    <label class="form-label">Filtrar por Campamento</label>
                    <select name="campamento" class="form-select">
                        <option value="">Todos los campamentos</option>
                        <?php foreach ($campamentos as $camp): ?>
                            <option value="<?= $camp['idactividad'] ?>" <?= $filtro_campamento == $camp['idactividad'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($camp['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>Filtrar
                    </button>
                    <a href="index.php?url=codigos_pago" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Limpiar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#pendientes" type="button">
                <i class="bi bi-clock-history me-2"></i>Pendientes (<?= count($pendientes) ?>)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#validados" type="button">
                <i class="bi bi-check-circle me-2"></i>Validados (<?= count($validados) ?>)
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Tab Pendientes -->
        <div class="tab-pane fade show active" id="pendientes">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <?php if (!empty($pendientes)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-warning">
                                    <tr>
                                        <th>Código</th>
                                        <th>Persona</th>
                                        <th>Campamento</th>
                                        <th>Monto</th>
                                        <th>Fecha Inscripción</th>
                                        <th class="text-center">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pendientes as $insc): ?>
                                        <tr>
                                            <td>
                                                <code
                                                    class="fs-5 fw-bold text-primary"><?= $insc['codigo_confirmacion'] ?></code>
                                            </td>
                                            <td>
                                                <strong><?= htmlspecialchars($insc['nombre_persona']) ?></strong><br>
                                                <small class="text-muted">ID: <?= $insc['idpersona'] ?></small>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($insc['nombre_campamento']) ?>
                                            </td>
                                            <td>
                                                <strong
                                                    class="text-success">$<?= number_format($insc['monto_pagado'], 2) ?></strong>
                                            </td>
                                            <td>
                                                <small><?= date('d/m/Y H:i', strtotime($insc['fecha_inscripcion'])) ?></small>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-success"
                                                    onclick="validarCodigo(<?= $insc['idinscripcion'] ?>, '<?= $insc['codigo_confirmacion'] ?>')">
                                                    <i class="bi bi-check-circle me-1"></i>Validar
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
                            <h5 class="mt-3">No hay códigos pendientes</h5>
                            <p class="text-muted">Todos los pagos han sido validados</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Tab Validados -->
        <div class="tab-pane fade" id="validados">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <?php if (!empty($validados)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-success">
                                    <tr>
                                        <th>Código</th>
                                        <th>Persona</th>
                                        <th>Campamento</th>
                                        <th>Monto</th>
                                        <th>Estado</th>
                                        <th>Fecha</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($validados as $insc): ?>
                                        <tr>
                                            <td>
                                                <code class="small text-muted"><?= $insc['codigo_confirmacion'] ?></code>
                                            </td>
                                            <td><?= htmlspecialchars($insc['nombre_persona']) ?></td>
                                            <td><small><?= htmlspecialchars($insc['nombre_campamento']) ?></small></td>
                                            <td>$<?= number_format($insc['monto_pagado'], 2) ?></td>
                                            <td>
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle"></i> <?= ucfirst($insc['estado_pago']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <small><?= date('d/m/Y', strtotime($insc['fecha_inscripcion'])) ?></small>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                            <h5 class="mt-3">No hay códigos validados</h5>
                            <p class="text-muted">Aún no se han validado pagos con código</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Validar Código -->
<div class="modal fade" id="validarCodigoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-check-circle me-2"></i>Validar Código de Pago</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Confirmar validación del código <code id="codigoDisplay" class="fs-5 text-primary"></code>?</p>
                <div class="alert alert-info mb-0">
                    <small><i class="bi bi-info-circle me-2"></i>El pago será marcado como validado</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="#" id="btnConfirmarValidacion" class="btn btn-success">
                    <i class="bi bi-check-circle me-2"></i>Validar Código
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function validarCodigo(id, codigo) {
        document.getElementById('codigoDisplay').textContent = codigo;
        document.getElementById('btnConfirmarValidacion').href = 'index.php?url=validar_pago&id=' + id;
        new bootstrap.Modal(document.getElementById('validarCodigoModal')).show();
    }
</script>