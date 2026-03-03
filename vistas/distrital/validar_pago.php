<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol distrital
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header("Location: ../../index.php");
    exit();
}

require_once(__DIR__ . '/../../controladores/controlador_inscripcion.php');

$usuario = $_SESSION['usuario'];
$distrito_id = $_SESSION['distrito_id'] ?? $usuario['distrito_id'] ?? null;

if (!$distrito_id) {
    header("Location: ../../index.php");
    exit();
}

$controladorInscripcion = new ControladorInscripcion();

// Obtener códigos/pagos del departamento del usuario y filtrar por su distrito (regla de zona)
$resultado_codigos = $controladorInscripcion->obtenerCodigosPagoDistrito($distrito_id);
$pagosPendientes = [];
if (is_array($resultado_codigos) && ($resultado_codigos['success'] ?? false)) {
    $pagosPendientes = array_values(array_filter($resultado_codigos['inscripciones'] ?? [], function ($i) use ($distrito_id) {
        return ($i['estado_pago'] ?? null) === 'pendiente' && (string) ($i['distrito_persona'] ?? $i['iddistrito'] ?? '') === (string) $distrito_id;
    }));
}

// Procesar validación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    $idinscripcion = $_POST['idinscripcion'] ?? null;
    $accion = $_POST['accion']; // 'aprobar' o 'rechazar'
    $observaciones = $_POST['observaciones'] ?? '';
    $monto_recibido = $_POST['monto_recibido'] ?? null;

    if ($accion === 'aprobar' && $idinscripcion && $monto_recibido !== null) {
        $resultado = $controladorInscripcion->validarPagoConCodigo($idinscripcion, $monto_recibido, $distrito_id);
        $ok = is_array($resultado) ? ($resultado['success'] ?? false) : (bool) $resultado;
        if ($ok) {
            $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Pago aprobado exitosamente'];
            header('Location: validar_pago.php');
            exit();
        }
        $error = is_array($resultado) ? ($resultado['message'] ?? 'Error al procesar la validación') : 'Error al procesar la validación';
    } elseif ($accion === 'rechazar' && $idinscripcion) {
        $resultado = $controladorInscripcion->rechazarPago($idinscripcion, $observaciones ?: 'Rechazado por usuario distrital', $distrito_id);
        $ok = is_array($resultado) ? ($resultado['success'] ?? false) : (bool) $resultado;
        if ($ok) {
            $_SESSION['mensaje'] = ['tipo' => 'warning', 'texto' => 'Pago rechazado'];
            header('Location: validar_pago.php');
            exit();
        }
        $error = is_array($resultado) ? ($resultado['message'] ?? 'Error al procesar la validación') : 'Error al procesar la validación';
    }
}

include 'header.php';
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-check2-circle me-2 text-success"></i>Validar Pagos
            </h1>
            <p class="text-muted">Aprobar o rechazar pagos pendientes de tu distrito</p>
        </div>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?= $_SESSION['mensaje']['tipo'] ?> alert-dismissible fade show">
            <?= $_SESSION['mensaje']['texto'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['mensaje']); ?>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($pagosPendientes)): ?>
        <div class="row g-4">
            <?php foreach ($pagosPendientes as $pago): ?>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-warning bg-opacity-10 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="bi bi-hourglass-split text-warning me-2"></i>
                                    Pago Pendiente
                                </h5>
                                <span class="badge bg-warning"><?= ucfirst($pago['metodo_pago']) ?></span>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Información del Participante -->
                            <div class="mb-3">
                                <label class="small text-muted">Participante</label>
                                <p class="fw-bold mb-0"><?= htmlspecialchars($pago['nombre_persona'] ?? 'N/A') ?></p>
                            </div>

                            <!-- Información del Campamento -->
                            <div class="mb-3">
                                <label class="small text-muted">Campamento</label>
                                <p class="mb-0"><?= htmlspecialchars($pago['nombre_actividad'] ?? 'N/A') ?></p>
                            </div>

                            <!-- Detalles del Pago -->
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="small text-muted">Monto</label>
                                    <p class="fw-bold text-success mb-0">$<?= number_format((float) ($pago['monto_pagado'] ?? 0), 2) ?></p>
                                </div>
                                <div class="col-6">
                                    <label class="small text-muted">Fecha de Pago</label>
                                    <p class="mb-0">
                                        <?= !empty($pago['fecha_inscripcion']) ? date('d/m/Y', strtotime($pago['fecha_inscripcion'])) : '-' ?>
                                    </p>
                                </div>
                            </div>

                            <?php if (!empty($pago['comprobante_pago'])): ?>
                                <div class="mb-3">
                                    <label class="small text-muted">Comprobante</label>
                                    <div class="mt-2">
                                        <a href="<?= htmlspecialchars($pago['comprobante_pago']) ?>" target="_blank"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-file-earmark-image me-2"></i>Ver Comprobante
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($pago['observaciones'])): ?>
                                <div class="mb-3">
                                    <label class="small text-muted">Observaciones del Participante</label>
                                    <p class="small mb-0"><?= htmlspecialchars($pago['observaciones']) ?></p>
                                </div>
                            <?php endif; ?>

                            <hr>

                            <!-- Formulario de Validación -->
                            <form method="POST" onsubmit="return confirm('¿Confirmar esta acción?')">
                                <input type="hidden" name="idinscripcion" value="<?= (int) ($pago['idinscripcion'] ?? 0) ?>">

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Monto recibido</label>
                                    <input type="number" step="0.01" min="0" name="monto_recibido" class="form-control"
                                        value="<?= htmlspecialchars((string) ($pago['monto_pagado'] ?? '')) ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Observaciones (opcional)</label>
                                    <textarea name="observaciones" class="form-control" rows="2"
                                        placeholder="Notas sobre la validación..."></textarea>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" name="accion" value="aprobar" class="btn btn-success flex-grow-1">
                                        <i class="bi bi-check-circle me-2"></i>Aprobar
                                    </button>
                                    <button type="submit" name="accion" value="rechazar" class="btn btn-danger flex-grow-1">
                                        <i class="bi bi-x-circle me-2"></i>Rechazar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
                <h5 class="mt-3">No hay pagos pendientes de validación</h5>
                <p class="text-muted">Todos los pagos de tu distrito han sido procesados</p>
                <a href="inscripciones_distrito.php" class="btn btn-primary mt-2">
                    <i class="bi bi-arrow-left me-2"></i>Ver Inscripciones
                </a>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>