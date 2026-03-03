<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación
if (!isset($_SESSION['usuario'])) {
    header('Location: ../../index.php');
    exit;
}

$usuario = $_SESSION['usuario'];
// Solo admin (4) y nacional (1) pueden ver inscripciones
if (!in_array($usuario['idrol'], [1, 4])) {
    header('Location: ../../index.php');
    exit;
}

require_once(__DIR__ . "/../../controladores/controlador_campamento.php");
require_once(__DIR__ . "/../../controladores/controlador_inscripcion.php");

$controladorCampamento = new controlador_campamento();
$controladorInscripcion = new ControladorInscripcion();

// Filtros
$filtro_campamento = $_GET['campamento'] ?? '';
$filtro_estado = $_GET['estado_pago'] ?? '';
$filtro_metodo = $_GET['metodo'] ?? '';

$inscripciones = [];
$estadisticas = [
    'total_inscripciones' => 0,
    'pendientes' => 0,
    'pagados' => 0,
    'total_ingresos' => 0
];

// Si hay filtro de campamento, obtener inscripciones usando el controlador
if ($filtro_campamento) {
    // Pasar filtros al controlador si los soporta, o filtrar después
    $filtros = [
        'estado_pago' => $filtro_estado,
        'metodo_pago' => $filtro_metodo
    ];

    // El controlador devuelve una estructura con 'inscripciones' y 'estadisticas'
    $respuesta = $controladorInscripcion->obtenerInscripcionesCampamento($filtro_campamento, $filtros);

    if ($respuesta['success']) {
        $inscripciones = $respuesta['inscripciones'] ?? [];

        // Si el controlador no filtró completamente (depende de la implementación del modelo), filtramos aquí para asegurar
        if ($filtro_estado) {
            $inscripciones = array_filter($inscripciones, fn($i) => $i['estado_pago'] == $filtro_estado);
        }
        if ($filtro_metodo) {
            $inscripciones = array_filter($inscripciones, fn($i) => $i['metodo_pago'] == $filtro_metodo);
        }

        // Recalcular estadísticas basadas en los datos filtrados actuales
        $estadisticas['total_inscripciones'] = count($inscripciones);
        $estadisticas['pendientes'] = count(array_filter($inscripciones, fn($i) => $i['estado_pago'] == 'pendiente'));
        $estadisticas['pagados'] = count(array_filter($inscripciones, fn($i) => $i['estado_pago'] == 'pagado' || $i['estado_pago'] == 'validado'));
        $estadisticas['total_ingresos'] = array_sum(array_column($inscripciones, 'monto_pagado'));
    }
}

// Obtener campamentos para filtro
$campamentos = $controladorCampamento->listarCampamentos([]);
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="fw-bold">Gestión de Inscripciones</h2>
            <p class="text-muted">Administración de inscripciones y pagos de campamentos</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="index.php?url=codigos_pago" class="btn btn-primary">
                <i class="bi bi-upc-scan me-2"></i>Códigos de Pago
            </a>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-primary border-4">
                <div class="card-body">
                    <small class="text-muted d-block">Total Inscripciones</small>
                    <h2 class="mb-0"><?= $estadisticas['total_inscripciones'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-warning border-4">
                <div class="card-body">
                    <small class="text-muted d-block">Pendientes de Pago</small>
                    <h2 class="mb-0 text-warning"><?= $estadisticas['pendientes'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-success border-4">
                <div class="card-body">
                    <small class="text-muted d-block">Pagadas/Validadas</small>
                    <h2 class="mb-0 text-success"><?= $estadisticas['pagados'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-info border-4">
                <div class="card-body">
                    <small class="text-muted d-block">Ingresos Totales</small>
                    <h2 class="mb-0 text-info">
                        $<?= number_format($estadisticas['total_ingresos'], 2) ?>
                    </h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-3 align-items-end">
                <input type="hidden" name="url" value="inscripciones_campamento">
                <div class="col-md-3">
                    <label class="form-label small">Campamento <span class="text-danger">*</span></label>
                    <select name="campamento" class="form-select">
                        <option value="">Seleccione campamento...</option>
                        <?php foreach ($campamentos as $camp): ?>
                            <option value="<?= $camp['idactividad'] ?>" <?= $filtro_campamento == $camp['idactividad'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($camp['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Estado de Pago</label>
                    <select name="estado_pago" class="form-select">
                        <option value="">Todos</option>
                        <option value="pendiente" <?= $filtro_estado == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                        <option value="validado" <?= $filtro_estado == 'validado' ? 'selected' : '' ?>>Validado</option>
                        <option value="pagado" <?= $filtro_estado == 'pagado' ? 'selected' : '' ?>>Pagado</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Método de Pago</label>
                    <select name="metodo" class="form-select">
                        <option value="">Todos</option>
                        <option value="efectivo_fisico" <?= $filtro_metodo == 'efectivo_fisico' ? 'selected' : '' ?>>
                            Efectivo Físico</option>
                        <option value="wompi_online" <?= $filtro_metodo == 'wompi_online' ? 'selected' : '' ?>>Wompi Online
                        </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>Filtrar
                    </button>
                    <a href="index.php?url=inscripciones_campamento" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de Inscripciones -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <?php if (!empty($inscripciones)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Persona</th>
                                <th>Campamento</th>
                                <th>Método Pago</th>
                                <th>Código</th>
                                <th>Monto</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($inscripciones as $insc): ?>
                                <tr>
                                    <td><span class="badge bg-secondary">#<?= $insc['idinscripcion'] ?></span></td>
                                    <td>
                                        <strong><?= htmlspecialchars($insc['nombre_persona']) ?></strong>
                                    </td>
                                    <td>
                                        <small><?= htmlspecialchars($insc['nombre_campamento'] ?? 'N/A') ?></small>
                                    </td>
                                    <td>
                                        <?php if ($insc['metodo_pago'] == 'efectivo_fisico'): ?>
                                            <span class="badge bg-secondary"><i class="bi bi-cash"></i> Efectivo</span>
                                        <?php elseif ($insc['metodo_pago'] == 'wompi_online'): ?>
                                            <span class="badge bg-info"><i class="bi bi-credit-card"></i> Wompi</span>
                                        <?php else: ?>
                                            <span class="badge bg-success"><i class="bi bi-gift"></i> Exento</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($insc['codigo_confirmacion']): ?>
                                            <code class="small"><?= $insc['codigo_confirmacion'] ?></code>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong>$<?= number_format($insc['monto_pagado'], 2) ?></strong></td>
                                    <td>
                                        <?php
                                        $badge = $insc['estado_pago'] == 'pagado' || $insc['estado_pago'] == 'validado' ? 'success' : 'warning';
                                        ?>
                                        <span class="badge bg-<?= $badge ?>"><?= ucfirst($insc['estado_pago']) ?></span>
                                    </td>
                                    <td>
                                        <small><?= date('d/m/Y H:i', strtotime($insc['fecha_inscripcion'])) ?></small>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($insc['estado_pago'] == 'pendiente'): ?>
                                            <button type="button" class="btn btn-sm btn-success"
                                                onclick="validarPago(<?= $insc['idinscripcion'] ?>, '<?= addslashes($insc['nombre_persona']) ?>')"
                                                title="Validar Pago">
                                                <i class="bi bi-check-circle"></i> Validar
                                            </button>
                                        <?php else: ?>
                                            <span class="text-success"><i class="bi bi-check-circle-fill"></i></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                    <h5 class="mt-3">No hay inscripciones</h5>
                    <p class="text-muted">
                        <?= $filtro_campamento ? 'No se encontraron inscripciones con los filtros seleccionados' : 'Selecciona un campamento para ver sus inscripciones' ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Validar Pago -->
<div class="modal fade" id="validarPagoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-check-circle me-2"></i>Validar Pago</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Confirmar que <strong id="nombrePersona"></strong> ha completado el pago?</p>
                <div class="alert alert-info mb-0">
                    <small><i class="bi bi-info-circle me-2"></i>El estado cambiará a "Validado"</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="#" id="btnConfirmarValidacion" class="btn btn-success">
                    <i class="bi bi-check-circle me-2"></i>Validar Pago
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function validarPago(id, nombre) {
        document.getElementById('nombrePersona').textContent = nombre;
        document.getElementById('btnConfirmarValidacion').href = 'index.php?url=validar_pago&return=inscripciones_campamento&id=' + id;
        new bootstrap.Modal(document.getElementById('validarPagoModal')).show();
    }
</script>