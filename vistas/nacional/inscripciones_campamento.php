<?php
// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol nacional
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 1) {
    header("Location: ../../index.php");
    exit();
}

require_once '../../controladores/controlador_inscripcion.php';
require_once '../../controladores/controlador_campamento.php';
require_once __DIR__ . '/includes/helper_permisos.php';

$controladorInscripcion = new ControladorInscripcion();
$controladorCampamento = new controlador_campamento();

// Obtener departamento del usuario nacional
$iddepartamento = obtenerDepartamentoUsuario();

// Obtener el campamento seleccionado
$idCampamento = $_GET['campamento'] ?? null;

// Obtener solo campamentos del departamento del usuario
$campamentos = $controladorCampamento->listarCampamentosPorDepartamento($iddepartamento);

// Si hay campamento seleccionado, verificar acceso ANTES de incluir header
if ($idCampamento) {
    // Verificar que el usuario tenga acceso a este campamento
    if (!$controladorCampamento->verificarAccesoCampamento($idCampamento, $iddepartamento)) {
        $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'No tienes acceso a este campamento. Solo puedes ver campamentos de tu departamento.'];
        header('Location: index.php?url=campamentos');
        exit();
    }
}

// Include header AFTER all redirect logic
// header.php incluido por index.php

// Ahora obtener inscripciones después de cargar el header
$inscripciones = [];
$campamentoInfo = null;
if ($idCampamento) {
    $resultado = $controladorInscripcion->obtenerInscripcionesCampamento($idCampamento);
    $inscripciones = $resultado['inscripciones'] ?? [];
    $campamentoInfo = $controladorCampamento->obtenerCampamento($idCampamento);
}
?>


    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold mb-0">
                <i class="bi bi-people-fill me-2"></i>Inscripciones de Campamentos
            </h2>
            <p class="text-muted">Gestiona y visualiza las inscripciones de los participantes</p>
        </div>
    </div>

    <!-- Selector de Campamento -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <input type="hidden" name="url" value="inscripciones_campamento">
                <div class="col-md-10">
                    <label class="form-label fw-semibold">Seleccionar Campamento</label>
                    <select name="campamento" class="form-select" onchange="this.form.submit()" required>
                        <option value="">-- Seleccione un campamento --</option>
                        <?php foreach ($campamentos as $camp): ?>
                            <option value="<?= $camp['idactividad'] ?>" <?= $idCampamento == $camp['idactividad'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($camp['nombre']) ?> -
                                <?= date('d/m/Y', strtotime($camp['fecha_inicio'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>Buscar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($idCampamento && $campamentoInfo): ?>
        <!-- Info del Campamento -->
        <div class="card shadow-sm mb-4 border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i><?= htmlspecialchars($campamentoInfo['nombre']) ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <p class="mb-1"><strong>Fecha inicio:</strong></p>
                        <p class="text-muted"><?= date('d/m/Y', strtotime($campamentoInfo['fecha_inicio'])) ?></p>
                    </div>
                    <div class="col-md-3">
                        <p class="mb-1"><strong>Fecha fin:</strong></p>
                        <p class="text-muted"><?= date('d/m/Y', strtotime($campamentoInfo['fecha_fin'])) ?></p>
                    </div>
                    <div class="col-md-3">
                        <p class="mb-1"><strong>Costo:</strong></p>
                        <p class="text-muted">$<?= number_format($campamentoInfo['costo'], 2) ?></p>
                    </div>
                    <div class="col-md-3">
                        <p class="mb-1"><strong>Total Inscritos:</strong></p>
                        <p class="text-primary fw-bold fs-5"><?= count($inscripciones) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="row mb-4">
            <?php
            $pagados = count(array_filter($inscripciones, fn($i) => $i['estado_pago'] === 'pagado'));
            $validados = count(array_filter($inscripciones, fn($i) => $i['estado_pago'] === 'validado'));
            $pendientes = count(array_filter($inscripciones, fn($i) => $i['estado_pago'] === 'pendiente'));
            ?>
            <div class="col-md-4">
                <div class="card bg-success text-white shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="mb-0"><?= $pagados ?></h3>
                        <p class="mb-0">Pagados Completos</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-dark shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="mb-0"><?= $validados ?></h3>
                        <p class="mb-0">Validados (Parcial)</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-danger text-white shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="mb-0"><?= $pendientes ?></h3>
                        <p class="mb-0">Pendientes</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de Inscripciones -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="bi bi-table me-2"></i>Lista de Inscritos
                </h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($inscripciones)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-inbox display-1 text-muted"></i>
                        <h4 class="mt-3 text-muted">No hay inscripciones aún</h4>
                        <p class="text-muted">Aún no hay participantes inscritos en este campamento.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nombres</th>
                                    <th>Apellidos</th>
                                    <th>Cédula</th>
                                    <th>Iglesia</th>
                                    <th>Talla Camisa</th>
                                    <th>Monto Pagado</th>
                                    <th>Estado Pago</th>
                                    <th>Fecha Inscripción</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($inscripciones as $index => $inscrito): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= htmlspecialchars($inscrito['nombres']) ?></td>
                                        <td><?= htmlspecialchars($inscrito['apellidos']) ?></td>
                                        <td><?= htmlspecialchars($inscrito['cedula']) ?></td>
                                        <td><?= htmlspecialchars($inscrito['nombre_iglesia'] ?? 'N/A') ?></td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?= htmlspecialchars($inscrito['nombre_talla'] ?? 'N/A') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong>$<?= number_format($inscrito['monto_pagado'] ?? 0, 2) ?></strong>
                                        </td>
                                        <td>
                                            <?php
                                            $badgeClass = [
                                                'pagado' => 'success',
                                                'validado' => 'warning',
                                                'pendiente' => 'danger'
                                            ][$inscrito['estado_pago']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?= $badgeClass ?>">
                                                <?= ucfirst($inscrito['estado_pago']) ?>
                                            </span>
                                        </td>
                                        <td><?= date('d/m/Y H:i', strtotime($inscrito['fecha_inscripcion'])) ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-info"
                                                    onclick="verDetalle(<?= $inscrito['idinscripcion'] ?>)">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <?php if ($inscrito['estado_pago'] === 'pendiente'): ?>
                                                    <button class="btn btn-outline-success"
                                                        onclick="validarPago(<?= $inscrito['idinscripcion'] ?>)">
                                                        <i class="bi bi-check-circle"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    <?php else: ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            Seleccione un campamento para ver las inscripciones.
        </div>
    <?php endif; ?>

<script>
    function verDetalle(idinscripcion) {
        // Aquí puedes implementar un modal o redireccionar a página de detalle
        alert('Ver detalle de inscripción #' + idinscripcion);
    }

    function validarPago(idinscripcion) {
        if (confirm('¿Confirmar que el pago de esta inscripción ha sido validado?')) {
            // Aquí implementarías la lógica AJAX para validar el pago
            alert('Funcionalidad de validación - Por implementar');
        }
    }
</script>