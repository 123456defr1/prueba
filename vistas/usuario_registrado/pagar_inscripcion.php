<?php
// Controlador de pagos
require_once(__DIR__ . "/../../controladores/ControladorPagos.php");

$controladorPagos = new ControladorPagos();

// Obtener ID de inscripci&oacute;n
$idinscripcion = $_GET['id'] ?? 0;

// Obtener datos usando el controlador
$persona_id = $usuario['persona_id'] ?? null;
$resultado = $controladorPagos->obtenerDatosInscripcionPago($idinscripcion, $persona_id);

if (!$resultado['success']) {
    header("Location: index.php?url=mis_inscripciones");
    exit();
}

$inscripcion = $resultado['inscripcion'];
$campamento = $resultado['campamento'];

$mensaje = '';
$tipo_mensaje = '';

// Procesar el formulario de pago usando el controlador
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $metodo_pago = $_POST['metodo_pago'] ?? '';
    $archivo_comprobante = isset($_FILES['comprobante']) ? $_FILES['comprobante'] : null;

    // Procesar pago a trav&eacute;s del controlador
    $resultado = $controladorPagos->procesarPago($idinscripcion, $metodo_pago, $archivo_comprobante);

    $mensaje = $resultado['message'];
    $tipo_mensaje = $resultado['tipo'];

    if ($resultado['success']) {
        // Recargar datos de inscripci&oacute;n
        $datos_actualizados = $controladorPagos->obtenerDatosInscripcionPago($idinscripcion, $persona_id);
        if ($datos_actualizados['success']) {
            $inscripcion = $datos_actualizados['inscripcion'];
        }
    }
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="index.php?url=mis_inscripciones">Mis Inscripciones</a></li>
                    <li class="breadcrumb-item active">Pagar Inscripci&oacute;n</li>
                </ol>
            </nav>
            <h2 class="fw-bold">Realizar Pago</h2>
            <p class="text-muted">Completa tu inscripci&oacute;n realizando el pago</p>
        </div>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show">
            <i class="bi bi-<?= $tipo_mensaje === 'success' ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
            <?= $mensaje ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Resumen de Inscripci&oacute;n -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-receipt me-2"></i>Resumen de Inscripci&oacute;n</h5>
                </div>
                <div class="card-body">
                    <h6 class="fw-bold"><?= htmlspecialchars($campamento['nombre']) ?></h6>
                    <p class="small text-muted mb-3">
                        <i class="bi bi-tag me-1"></i><?= ucfirst($campamento['tipo']) ?>
                    </p>

                    <hr>

                    <div class="mb-3">
                        <small class="text-muted d-block">Fechas del evento</small>
                        <p class="mb-0">
                            <i class="bi bi-calendar3 me-1"></i>
                            <?= date('d/m/Y', strtotime($campamento['fecha_inicio'])) ?> -
                            <?= date('d/m/Y', strtotime($campamento['fecha_fin'])) ?>
                        </p>
                    </div>

                    <?php if ($campamento['lugar']): ?>
                        <div class="mb-3">
                            <small class="text-muted d-block">Ubicaci&oacute;n</small>
                            <p class="mb-0">
                                <i class="bi bi-geo-alt me-1"></i>
                                <?= htmlspecialchars($campamento['lugar']) ?>
                            </p>
                        </div>
                    <?php endif; ?>

                    <hr>

                    <div class="mb-3">
                        <small class="text-muted d-block">Fecha l&iacute;mite de pago</small>
                        <p class="mb-0 text-danger fw-bold">
                            <i class="bi bi-clock me-1"></i>
                            <?= date('d/m/Y', strtotime($campamento['fecha_limite_inscripcion'])) ?>
                        </p>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold">Total a pagar:</span>
                        <h3 class="text-success mb-0">$<?= number_format($campamento['costo'], 2) ?></h3>
                    </div>

                    <div class="mt-3">
                        <span
                            class="badge bg-<?= $inscripcion['estado_pago'] === 'pendiente' ? 'warning' : ($inscripcion['estado_pago'] === 'validado' ? 'success' : 'secondary') ?> w-100 py-2">
                            Estado: <?= ucfirst($inscripcion['estado_pago']) ?>
                        </span>
                    </div>

                    <?php if ($inscripcion['codigo_confirmacion']): ?>
                        <div class="mt-3 p-3 bg-light rounded">
                            <small class="text-muted d-block mb-1">C&oacute;digo de confirmaci&oacute;n</small>
                            <h6 class="mb-0 font-monospace"><?= $inscripcion['codigo_confirmacion'] ?></h6>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Formulario de Pago -->
        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-credit-card me-2"></i>M&eacute;todo de Pago</h5>
                </div>
                <div class="card-body">
                    <?php if ($inscripcion['estado_pago'] === 'validado'): ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>
                            &iexcl;Tu pago ya ha sido validado! No necesitas realizar ninguna acci&oacute;n adicional.
                        </div>
                        <a href="index.php?url=mis_inscripciones" class="btn btn-primary">
                            <i class="bi bi-arrow-left me-2"></i>Volver a Mis Inscripciones
                        </a>
                    <?php else: ?>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Selecciona tu m&eacute;todo de pago</label>

                                <!-- Opci&oacute;n: C&oacute;digo de Pago -->
                                <div class="form-check p-3 mb-3 border rounded">
                                    <input class="form-check-input" type="radio" name="metodo_pago" id="codigo_pago"
                                        value="codigo_pago" required>
                                    <label class="form-check-label w-100" for="codigo_pago">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-123 fs-3 text-primary me-3"></i>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">C&oacute;digo de Pago</h6>
                                                <small class="text-muted">
                                                    Solicita un c&oacute;digo a tu l&iacute;der distrital y &uacute;salo para registrar tu pago
                                                </small>
                                            </div>
                                        </div>
                                    </label>
                                </div>

                                <!-- Opci&oacute;n: Pago Digital -->
                                <div class="form-check p-3 mb-3 border rounded">
                                    <input class="form-check-input" type="radio" name="metodo_pago" id="pago_digital"
                                        value="pago_digital">
                                    <label class="form-check-label w-100" for="pago_digital">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-phone fs-3 text-success me-3"></i>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">Transferencia / Pago M&oacute;vil</h6>
                                                <small class="text-muted">
                                                    Realiza tu pago y sube el comprobante para validaci&oacute;n
                                                </small>
                                            </div>
                                        </div>
                                    </label>
                                </div>

                                <!-- Opci&oacute;n: Pago en Efectivo -->
                                <div class="form-check p-3 border rounded">
                                    <input class="form-check-input" type="radio" name="metodo_pago" id="pago_efectivo"
                                        value="pago_efectivo">
                                    <label class="form-check-label w-100" for="pago_efectivo">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-cash-stack fs-3 text-warning me-3"></i>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">Pago en Efectivo</h6>
                                                <small class="text-muted">
                                                    Paga en efectivo a tu l&iacute;der distrital o en la Nacional
                                                </small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Secci&oacute;n para subir comprobante (solo para pago digital) -->
                            <div id="comprobante_section" class="mb-4" style="display: none;">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="fw-bold mb-3">
                                            <i class="bi bi-upload me-2"></i>Sube tu comprobante de pago
                                        </h6>

                                        <div class="alert alert-info mb-3">
                                            <strong>Datos para transferencia:</strong><br>
                                            <small>
                                                Banco: [NOMBRE DEL BANCO]<br>
                                                Cuenta: [N&Uacute;MERO DE CUENTA]<br>
                                                Titular: [NOMBRE DEL TITULAR]<br>
                                                RIF/CI: [IDENTIFICACI&Oacute;N]
                                            </small>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Comprobante de Pago (imagen o PDF)</label>
                                            <input type="file" class="form-control" name="comprobante" accept="image/*,.pdf"
                                                id="comprobante_input">
                                            <small class="text-muted">
                                                Formatos aceptados: JPG, PNG, PDF. Tama&ntilde;o m&aacute;ximo: 5MB
                                            </small>
                                        </div>

                                        <div id="preview_comprobante" class="mt-3"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Informaci&oacute;n adicional -->
                            <div class="alert alert-warning">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Importante:</strong> Una vez registrado tu pago, ser&aacute; revisado por la
                                administraci&oacute;n.
                                Recibir&aacute;s una notificaci&oacute;n cuando sea validado.
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between">
                                <a href="index.php?url=mis_inscripciones" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Cancelar
                                </a>
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="bi bi-check-circle me-2"></i>Confirmar Pago
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const pagoDigital = document.getElementById('pago_digital');
        const comprobanteSection = document.getElementById('comprobante_section');
        const comprobanteInput = document.getElementById('comprobante_input');
        const previewDiv = document.getElementById('preview_comprobante');

        // Mostrar/ocultar secci&oacute;n de comprobante
        document.querySelectorAll('input[name="metodo_pago"]').forEach(radio => {
            radio.addEventListener('change', function () {
                if (this.id === 'pago_digital') {
                    comprobanteSection.style.display = 'block';
                    comprobanteInput.required = true;
                } else {
                    comprobanteSection.style.display = 'none';
                    comprobanteInput.required = false;
                }
            });
        });

        // Preview de imagen
        if (comprobanteInput) {
            comprobanteInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        if (file.type.startsWith('image/')) {
                            previewDiv.innerHTML = `
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="mb-2">Vista previa:</h6>
                                    <img src="${e.target.result}" class="img-fluid rounded" style="max-height: 300px;">
                                </div>
                            </div>
                        `;
                        } else {
                            previewDiv.innerHTML = `
                            <div class="alert alert-success">
                                <i class="bi bi-file-earmark-pdf me-2"></i>
                                Archivo PDF seleccionado: ${file.name}
                            </div>
                        `;
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>