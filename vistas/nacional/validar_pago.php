<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol nacional
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 1) {
    header("Location: ../../index.php");
    exit();
}

require_once(__DIR__ . '/../../controladores/controlador_inscripcion.php');
require_once(__DIR__ . '/includes/helper_permisos.php');

$controladorInscripcion = new ControladorInscripcion();

// Obtener departamento del usuario nacional
$iddepartamento = obtenerDepartamentoUsuario();

// Obtener pagos pendientes filtrados por departamento
$pagosPendientes = $controladorInscripcion->listarPendientesValidacion($iddepartamento);

// Procesar validación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idinscripcion = $_POST['idinscripcion'];
    $accion = $_POST['accion'];

    if ($accion === 'aprobar') {
        $resultado = $controladorInscripcion->validarPago($idinscripcion);
        $mensaje = 'Pago aprobado exitosamente';
    } else {
        $resultado = $controladorInscripcion->rechazarPago($idinscripcion, 'Rechazado por usuario nacional', $_SESSION['usuario']['distrito_id'] ?? null);
        $mensaje = 'Pago rechazado';
    }

    if ($resultado && isset($resultado['success']) && $resultado['success']) {
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => $mensaje];
    } else {
        $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => $resultado['message'] ?? 'Error en la operación'];
    }
    header('Location: validar_pago.php');
    exit();
}

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-check2-square me-2 text-success"></i>Validación de Pagos
            </h1>
            <p class="text-muted">Aprobar o rechazar pagos pendientes</p>
        </div>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?= $_SESSION['mensaje']['tipo'] ?> alert-dismissible fade show">
            <?= $_SESSION['mensaje']['texto'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['mensaje']); ?>
    <?php endif; ?>

    <!-- Estadísticas -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-warning text-dark">
                <div class="card-body text-center">
                    <h2 class="fw-bold"><?= count($pagosPendientes) ?></h2>
                    <p class="mb-0">Pagos Pendientes</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Pagos Pendientes -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Pagos por Validar</h5>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($pagosPendientes)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Fecha</th>
                                <th>Participante</th>
                                <th>Campamento</th>
                                <th>Método</th>
                                <th>Monto</th>
                                <th>Comprobante</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pagosPendientes as $pago): ?>
                                <tr>
                                    <td><?= $pago['idinscripcion'] ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($pago['fecha_inscripcion'])) ?></td>
                                    <td><?= htmlspecialchars($pago['nombre_persona'] ?? 'N/A') ?></td>
                                    <td><?= htmlspecialchars($pago['nombre_campamento'] ?? 'N/A') ?></td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= ucwords(str_replace('_', ' ', $pago['metodo_pago'])) ?>
                                        </span>
                                    </td>
                                    <td class="fw-bold">$<?= number_format($pago['monto_pagado'], 2) ?></td>
                                    <td>
                                        <?php if (!empty($pago['comprobante'])): ?>
                                            <a href="<?= $pago['comprobante'] ?>" target="_blank"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-file-earmark-image"></i> Ver
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="idinscripcion" value="<?= $pago['idinscripcion'] ?>">
                                            <button type="submit" name="accion" value="aprobar" class="btn btn-sm btn-success"
                                                onclick="return confirm('¿Aprobar pago?')">
                                                <i class="bi bi-check-circle"></i> Aprobar
                                            </button>
                                            <button type="submit" name="accion" value="rechazar" class="btn btn-sm btn-danger"
                                                onclick="return confirm('¿Rechazar pago?')">
                                                <i class="bi bi-x-circle"></i> Rechazar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-check-circle" style="font-size: 3rem;"></i>
                    <p class="mt-3">No hay pagos pendientes de validación</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php // footer.php incluido por index.php ?>