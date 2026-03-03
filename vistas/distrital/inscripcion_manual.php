<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol distrital
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header("Location: ../../index.php");
    exit();
}

$usuario = $_SESSION['usuario'];

// Obtener distrito del usuario
$distrito_id = $_SESSION['distrito_id'] ?? $usuario['distrito_id'] ?? null;

if (!$distrito_id) {
    echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Error</title>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css' rel='stylesheet'></head>";
    echo "<body><div class='container mt-5'><div class='alert alert-danger'>";
    echo "<h4>Error: Usuario distrital sin distrito asignado</h4>";
    echo "<p>Su usuario no tiene un distrito asignado. Por favor contacte al administrador.</p>";
    echo "<a href='index.php' class='btn btn-primary'>Volver al inicio</a>";
    echo "</div></div></body></html>";
    exit();
}

// Incluir controlador para inscripción manual
require_once __DIR__ . '/../../controladores/ControladorInscripcionManual.php';

// Instanciar controlador
$controlador = new ControladorInscripcionManual();

// Variables para mensajes
$mensaje = '';
$tipo_mensaje = '';

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idusuario = $_SESSION['idusuario'] ?? $_SESSION['usuario']['idusuario'] ?? null;
    $resultado = $controlador->procesarInscripcionManual($_POST, $idusuario);

    $mensaje = $resultado['message'];
    $tipo_mensaje = $resultado['tipo'];
}

// Obtener datos para formularios usando el controlador
$campamentos = $controlador->obtenerCampamentos();
$departamentos = $controlador->obtenerDepartamentos();
$distritos = $controlador->obtenerDistritos($distrito_id);
$iglesias = $controlador->obtenerIglesias($distrito_id);
$tallas = $controlador->obtenerTallas();

include 'header.php';
?>

<style>
    :root {
        --primary-color: #741d2d;
        --primary-light: #a02838;
        --accent-gold: #fbbf24;
        --background-gradient: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
    }

    .card-header {
        background: linear-gradient(90deg, var(--primary-color), var(--primary-light)) !important;
        color: white !important;
        border-bottom: 2px solid var(--accent-gold);
    }

    .btn-primary {
        background: var(--background-gradient);
        border: 1px solid var(--accent-gold);
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(139, 0, 0, 0.3);
    }

    .text-primary {
        color: var(--primary-color) !important;
    }

    .border-bottom {
        border-color: var(--accent-gold) !important;
    }

    .breadcrumb-item a {
        color: var(--primary-color);
        text-decoration: none;
    }

    .breadcrumb-item a:hover {
        color: var(--accent-gold);
    }
</style>

<div class="container-fluid mt-4">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="inscripciones_distrito.php">Inscripciones</a></li>
                    <li class="breadcrumb-item active">Inscripción Manual</li>
                </ol>
            </nav>
        </div>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show shadow-sm" role="alert">
            <i
                class="bi bi-<?= $tipo_mensaje === 'success' ? 'check-circle-fill' : ($tipo_mensaje === 'warning' ? 'exclamation-triangle-fill' : 'x-circle-fill') ?> me-2"></i>
            <?= $mensaje ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-person-plus-fill me-2"></i>
                        Registrar e Inscribir Persona en Campamento
                    </h5>
                    <small>Complete todos los datos para crear la persona e inscribirla automáticamente con estado
                        PAGADA</small>
                </div>
                <div class="card-body p-4">
                    <form method="POST" id="formInscripcion">
                        <div class="row g-4">

                            <!-- SECCIÓN 1: Campamento -->
                            <div class="col-12">
                                <div class="alert alert-info d-flex align-items-center">
                                    <i class="bi bi-info-circle-fill fs-4 me-3"></i>
                                    <div>
                                        <strong>Primero selecciona el campamento</strong> donde se inscribirá la persona
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold fs-5">
                                    <i class="bi bi-tree-fill me-2 text-success"></i>
                                    Campamento <span class="text-danger">*</span>
                                </label>
                                <select name="idactividad" class="form-select form-select-lg" required
                                    id="selectCampamento">
                                    <option value="">Seleccione un campamento</option>
                                    <?php foreach ($campamentos as $camp): ?>
                                        <?php
                                        $fecha_limite = !empty($camp['fecha_limite_inscripcion']) ? new DateTime($camp['fecha_limite_inscripcion']) : null;
                                        $hoy = new DateTime();
                                        $activo = !$fecha_limite || $fecha_limite >= $hoy;
                                        ?>
                                        <option value="<?= $camp['idactividad'] ?>" data-costo="<?= $camp['costo'] ?>"
                                            data-pago-minimo="<?= $camp['pago_minimo'] ?? ($camp['costo'] * 0.5) ?>"
                                            <?= !$activo ? 'disabled' : '' ?>>
                                            <?= htmlspecialchars($camp['nombre']) ?> -
                                            $<?= number_format($camp['costo'], 2) ?>
                                            <?= !$activo ? ' (Inscripción cerrada)' : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- SECCIÓN 2: Datos de la Persona -->
                            <div class="col-12 mt-4">
                                <h6 class="text-primary border-bottom pb-2 mb-0">
                                    <i class="bi bi-person-vcard me-2"></i>Datos de la Persona
                                </h6>
                            </div>

                            <div class="col-md-8">
                                <label class="form-label fw-bold">Nombre Completo <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="nombre" class="form-control" required
                                    placeholder="Nombre completo de la persona">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Género <span class="text-danger">*</span></label>
                                <select name="genero" class="form-select" required>
                                    <option value="">Seleccionar</option>
                                    <option value="Masculino">Masculino</option>
                                    <option value="Femenino">Femenino</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Edad (años) <span class="text-danger">*</span></label>
                                <input type="number" name="edad" class="form-control" required placeholder="Ej: 25"
                                    min="0" max="120" step="1">
                                <small class="form-text text-muted">Ingrese la edad en años completos</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Talla de Camisa</label>
                                <select name="idtalla_de_camisa" class="form-select">
                                    <option value="">Seleccionar</option>
                                    <?php foreach ($tallas as $talla): ?>
                                        <option value="<?= $talla['idtalla_de_camisa'] ?>">
                                            <?= htmlspecialchars($talla['talla']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- SECCIÓN 4: Iglesia -->
                            <div class="col-12 mt-3">
                                <h6 class="text-primary border-bottom pb-2 mb-0">
                                    <i class="bi bi-building me-2"></i>Congregación
                                </h6>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">Iglesia <span class="text-danger">*</span></label>
                                <select name="idiglesia" class="form-select" required>
                                    <option value="">Seleccione una iglesia</option>
                                    <?php foreach ($iglesias as $iglesia): ?>
                                        <option value="<?= $iglesia['id'] ?>">
                                            <?= htmlspecialchars($iglesia['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Solo se muestran iglesias de tu distrito
                                </small>
                            </div>

                            <!-- SECCIÓN 5: Información de Costos -->
                            <div class="col-12 mt-3">
                                <h6 class="text-primary border-bottom pb-2 mb-0">
                                    <i class="bi bi-currency-dollar me-2"></i>Información de Costos
                                </h6>
                            </div>

                            <div class="col-12">
                                <div class="alert alert-info d-none" id="infoCostos">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <strong>Costo Total:</strong>
                                            <div class="fs-4 fw-bold text-primary">$<span id="costoTotal">0.00</span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Anticipo Mínimo:</strong>
                                            <div class="fs-4 fw-bold text-warning">$<span id="pagoMinimo">0.00</span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Saldo Restante:</strong>
                                            <div class="fs-4 fw-bold text-success">$<span id="saldoRestante">0.00</span>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div id="estadoPago" class="mt-2"></div>
                                </div>
                            </div>

                            <!-- SECCIÓN 6: Información de Pago -->
                            <div class="col-12 mt-3">
                                <h6 class="text-primary border-bottom pb-2 mb-0">
                                    <i class="bi bi-cash-coin me-2"></i>Información de Pago
                                </h6>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Método de Pago</label>
                                <select name="metodo_pago" class="form-select">
                                    <option value="efectivo">Efectivo</option>
                                    <option value="transferencia">Transferencia</option>
                                    <option value="deposito">Depósito Bancario</option>
                                    <option value="otro">Otro</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Monto Pagado <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="monto_pagado" class="form-control" step="0.01" min="0"
                                        id="montoPagado" placeholder="0.00" required>
                                </div>
                                <small class="text-muted" id="mensajeMonto">
                                    El costo del campamento se llenará automáticamente al seleccionarlo
                                </small>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Comprobante de Pago (Opcional)</label>
                                <input type="text" name="comprobante_pago" class="form-control"
                                    placeholder="Número de referencia, recibo, etc.">
                            </div>

                            <!-- Botón de envío -->
                            <div class="col-12 mt-4">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="bi bi-check-circle-fill me-2"></i>
                                        Crear Persona e Inscribir en Campamento
                                    </button>
                                    <a href="inscripciones_distrito.php" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-left me-2"></i>
                                        Volver a Inscripciones
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Variables globales para validación
    let costoActual = 0;
    let pagoMinimoActual = 0;

    // Auto-llenar el monto y mostrar información de costos cuando se selecciona un campamento
    document.getElementById('selectCampamento').addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const costo = parseFloat(selectedOption.getAttribute('data-costo')) || 0;
        const pagoMinimo = parseFloat(selectedOption.getAttribute('data-pago-minimo')) || (costo * 0.5);

        // Guardar valores globales
        costoActual = costo;
        pagoMinimoActual = pagoMinimo;

        if (costo > 0) {
            // Configurar límites del input
            const inputMonto = document.getElementById('montoPagado');
            inputMonto.setAttribute('max', costo.toFixed(2));
            inputMonto.setAttribute('min', pagoMinimo.toFixed(2));
            
            // Llenar el monto con el costo total por defecto
            inputMonto.value = costo.toFixed(2);

            // Actualizar mensaje del input
            document.getElementById('mensajeMonto').innerHTML = 
                `Mínimo: <strong>$${pagoMinimo.toFixed(2)}</strong> | Máximo: <strong>$${costo.toFixed(2)}</strong>`;

            // Mostrar información de costos
            document.getElementById('costoTotal').textContent = costo.toFixed(2);
            document.getElementById('pagoMinimo').textContent = pagoMinimo.toFixed(2);
            document.getElementById('saldoRestante').textContent = '0.00';
            document.getElementById('infoCostos').classList.remove('d-none');

            // Actualizar estado
            actualizarEstadoPago(costo, pagoMinimo, costo);
        } else {
            document.getElementById('infoCostos').classList.add('d-none');
            document.getElementById('montoPagado').removeAttribute('max');
            document.getElementById('montoPagado').removeAttribute('min');
        }
    });

    // Calcular saldo y validar cuando se cambia el monto pagado
    document.getElementById('montoPagado').addEventListener('input', function () {
        const montoPagado = parseFloat(this.value) || 0;

        if (costoActual > 0) {
            // Validar límites
            if (montoPagado > costoActual) {
                this.value = costoActual.toFixed(2);
                alert(`⚠️ El monto no puede ser mayor al costo total ($${costoActual.toFixed(2)})`);
                return;
            }

            if (montoPagado < pagoMinimoActual && montoPagado > 0) {
                this.setCustomValidity(`El pago debe ser al menos $${pagoMinimoActual.toFixed(2)} (anticipo mínimo)`);
            } else if (montoPagado > costoActual) {
                this.setCustomValidity(`El pago no puede exceder $${costoActual.toFixed(2)} (costo total)`);
            } else {
                this.setCustomValidity('');
            }

            const saldo = Math.max(0, costoActual - montoPagado);
            document.getElementById('saldoRestante').textContent = saldo.toFixed(2);
            actualizarEstadoPago(costoActual, pagoMinimoActual, montoPagado);
        }
    });

    // Validación antes de enviar el formulario
    document.getElementById('formInscripcion').addEventListener('submit', function (e) {
        const montoPagado = parseFloat(document.getElementById('montoPagado').value) || 0;

        if (costoActual > 0) {
            if (montoPagado < pagoMinimoActual) {
                e.preventDefault();
                alert(`❌ El monto pagado ($${montoPagado.toFixed(2)}) debe ser al menos el anticipo mínimo ($${pagoMinimoActual.toFixed(2)})`);
                document.getElementById('montoPagado').focus();
                return false;
            }

            if (montoPagado > costoActual) {
                e.preventDefault();
                alert(`❌ El monto pagado ($${montoPagado.toFixed(2)}) no puede ser mayor al costo total ($${costoActual.toFixed(2)})`);
                document.getElementById('montoPagado').focus();
                return false;
            }
        }

        return true;
    });

    function actualizarEstadoPago(costoTotal, pagoMinimo, montoPagado) {
        const estadoDiv = document.getElementById('estadoPago');
        let html = '';

        if (montoPagado > costoTotal) {
            html = '<div class="alert alert-danger mb-0 py-2"><i class="bi bi-x-circle-fill me-2"></i><strong>Error</strong> - El monto no puede exceder el costo total</div>';
        } else if (montoPagado >= costoTotal) {
            html = '<div class="alert alert-success mb-0 py-2"><i class="bi bi-check-circle-fill me-2"></i><strong>Pago Completo</strong> - Ha pagado el 100% del costo</div>';
        } else if (montoPagado >= pagoMinimo) {
            const porcentaje = ((montoPagado / costoTotal) * 100).toFixed(0);
            html = '<div class="alert alert-info mb-0 py-2"><i class="bi bi-check-circle me-2"></i><strong>Anticipo Pagado</strong> - Ha cubierto el anticipo mínimo (' + porcentaje + '% del total)</div>';
        } else if (montoPagado > 0) {
            const faltante = (pagoMinimo - montoPagado).toFixed(2);
            html = '<div class="alert alert-warning mb-0 py-2"><i class="bi bi-exclamation-triangle me-2"></i><strong>Pago Insuficiente</strong> - Falta $' + faltante + ' para alcanzar el anticipo mínimo. NO SE PUEDE INSCRIBIR.</div>';
        } else {
            html = '<div class="alert alert-danger mb-0 py-2"><i class="bi bi-x-circle me-2"></i><strong>Sin Pago</strong> - Debe registrar al menos el anticipo mínimo</div>';
        }

        estadoDiv.innerHTML = html;
    }
</script>

<?php include 'footer.php'; ?>