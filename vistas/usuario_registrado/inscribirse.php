<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include necessary controllers
require_once(__DIR__ . '/../../controladores/controladorusuario.php');
require_once(__DIR__ . '/../../controladores/controlador_campamento.php');
require_once(__DIR__ . '/../../controladores/controlador_inscripcion.php');
require_once(__DIR__ . '/../../controladores/controladorpersona.php');

// Verify user is logged in and has the right role
$usuario = verificarSesion();
verificarRol(['3']); // Assuming '3' is the role ID for regular users

// Inicializar controladores
$controladorCampamento = new controlador_campamento();
$controladorInscripcion = new ControladorInscripcion();
$controladorPersona = new controlador_persona();
$controladorUsuario = new ControladorUsuario();

$id_actividad = $_GET['id'] ?? 0;
$campamento = $controladorCampamento->obtenercampamento($id_actividad);

if (!$campamento || !in_array($campamento['estado'], ['activo', 'abierta'])) {
    header("Location: campamentos.php");
    exit();
}

// SOLUCI&Oacute;N: Si el usuario no tiene persona_id, crear una persona autom&aacute;ticamente
if (!isset($usuario['persona_id']) || !$usuario['persona_id']) {
    $nueva_persona_id = $controladorUsuario->garantizarPersonaUsuario($usuario);
    if ($nueva_persona_id) {
        $usuario['persona_id'] = $nueva_persona_id;
    }
}

// Verificar si ya est&aacute; inscrito
$ya_inscrito = false;
$inscripcion_existente = null;
if (isset($usuario['persona_id']) && $usuario['persona_id']) {
    $inscripcion_existente = $controladorInscripcion->verificarInscripcion($id_actividad, $usuario['persona_id']);
    $ya_inscrito = !empty($inscripcion_existente);
}

// Obtener informaci&oacute;n de la persona
$persona = null;
if (isset($usuario['persona_id']) && $usuario['persona_id']) {
    $persona = $controladorPersona->obtenerPersonaPorId($usuario['persona_id']);
}

$mensaje = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$ya_inscrito) {
    $metodo_pago = $_POST['metodo_pago'] ?? '';
    $talla_camisa = $_POST['talla_camisa'] ?? null;
    $monto_pagar = isset($_POST['monto_pagar']) ? (float) $_POST['monto_pagar'] : 0;

    // Calcular pago m&iacute;nimo
    $pago_minimo = $campamento['pago_minimo'] ?? ($campamento['costo'] * 0.5);

    // Validar monto
    if ($monto_pagar < $pago_minimo) {
        $mensaje = 'El monto debe ser al menos el anticipo m&iacute;nimo de $' .
            number_format($pago_minimo, 2);
        $tipo_mensaje = 'danger';
    } elseif ($monto_pagar > $campamento['costo']) {
        $mensaje = 'El monto no puede exceder el costo total de $' . number_format($campamento['costo'], 2);
        $tipo_mensaje = 'danger';
    } elseif ($metodo_pago && isset($usuario['persona_id']) && $usuario['persona_id']) {
        try {
            // Actualizar la talla de camisa de la persona si se proporcion&oacute;
            if ($talla_camisa) {
                $pdo = getConnection();
                $stmt = $pdo->prepare("UPDATE persona SET idtalla_de_camisa = ? WHERE idpersona = ?");
                $stmt->execute([$talla_camisa, $usuario['persona_id']]);
            }

            $resultado = $controladorInscripcion->crearInscripcion(
                $id_actividad,
                $usuario['persona_id'],
                $usuario['idusuario'],
                $metodo_pago,
                $monto_pagar
            );

            if ($resultado) {
                if ($metodo_pago === 'wompi_online') {
                    // Redirigir a p&aacute;gina de pago Wompi
                    header("Location: pagar_wompi.php?inscripcion=" . $resultado);
                    exit();
                } else {
                    // Pago en efectivo - redirigir con el ID de inscripci&oacute;n para mostrar el c&oacute;digo
                    header("Location: codigo_pago.php?inscripcion=" . $resultado);
                    exit();
                }
            } else {
                $mensaje = 'Error al crear la inscripci&oacute;n. Por favor intenta de nuevo.';
                $tipo_mensaje = 'danger';
            }
        } catch (Exception $e) {
            $mensaje = 'Error: ' . $e->getMessage();
            $tipo_mensaje = 'danger';
            error_log("Error en inscripci&oacute;n: " . $e->getMessage());
        }
    } else {
        $mensaje = 'Datos incompletos. Por favor selecciona un m&eacute;todo de pago.';
        $tipo_mensaje = 'danger';
    }
}

include 'header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
                <li class="breadcrumb-item"><a href="campamentos.php">Campamentos</a></li>
                <li class="breadcrumb-item active">Inscripci&oacute;n</li>
            </ol>
        </nav>
    </div>
</div>

<?php if ($mensaje): ?>
    <div class="alert alert-
    <?= $tipo_mensaje ?> alert-dismissible fade show">
        <?= $mensaje ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($ya_inscrito): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        Ya est&aacute;s inscrito en este campamento. <a href="mis_inscripciones.php">Ver mis inscripciones</a>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <!-- Informaci&oacute;n del Campamento -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="badge bg-success mb-2">
                            <?= ucfirst($campamento['tipo']) ?>
                        </span>
                        <span class="badge bg-info ms-2">
                            <?= htmlspecialchars($campamento['nombre_departamento']) ?>
                        </span>
                    </div>
                    <h2 class="text-success mb-0">$
                        <?= number_format($campamento['costo'], 2) ?>
                    </h2>
                </div>

                <h3 class="mb-3">
                    <?= htmlspecialchars($campamento['nombre']) ?>
                </h3>

                <p class="text-muted">
                    <?= htmlspecialchars($campamento['descripcion']) ?>
                </p>

                <hr>

                <div class="row g-3">
                    <div class="col-md-6">
                        <p class="mb-2">
                            <i class="bi bi-calendar3 me-2 text-primary"></i>
                            <strong>Fecha Inicio:</strong>
                            <?= date('d/m/Y', strtotime($campamento['fecha_inicio'])) ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2">
                            <i class="bi bi-calendar-check me-2 text-primary"></i>
                            <strong>Fecha Fin:</strong> <?= date('d/m/Y', strtotime($campamento['fecha_fin'])) ?>
                        </p>
                    </div>
                    <div class=" col-md-6">
                        <p class="mb-2">
                            <i class="bi bi-hourglass me-2 text-warning"></i>
                            <strong>L&iacute;mite Inscripci&oacute;n:</strong>
                            <?= date('d/m/Y', strtotime($campamento['fecha_limite_inscripcion'])) ?>
                        </p>
                    </div>
                    <?php if ($campamento['lugar']): ?>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <i class="bi bi-geo-alt me-2 text-danger"></i>
                                <strong>Lugar:</strong> <?= htmlspecialchars($campamento['lugar']) ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Formulario de Inscripci&oacute;n -->
        <?php if (!$ya_inscrito): ?>
            <div class=" card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Completar
                        Inscripci&oacute;n</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">

                        <div class="alert alert-info">
                            <strong>Inscribiendo a:</strong>
                            <?= htmlspecialchars($persona['nombre'] ?? $usuario['nombre']) ?>
                        </div>

                        <h6 class="mb-3"><i class="bi bi-person-badge me-2"></i>Informaci&oacute;n
                            Personal</h6>
                        <div class="mb-4">
                            <label for="talla_camisa" class="form-label fw-bold">
                                Talla de Camisa <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-lg" id="talla_camisa" name="talla_camisa" required>
                                <option value="">-- Selecciona tu talla --</option>
                                <?php
                                require_once(__DIR__ . '/../../controladores/controlador_tallacamisa.php');
                                $controladorTalla = new controlador_tallacamisa();
                                $tallas = $controladorTalla->listarTallas();
                                $talla_actual = $persona['idtalla_de_camisa'] ?? null;
                                foreach ($tallas as $talla): ?>
                                    <option value="<?= $talla['idtalla_de_camisa'] ?>"
                                        <?= $talla_actual == $talla['idtalla_de_camisa'] ? 'selected' : '' ?>>
                                        Talla
                                        <?= htmlspecialchars($talla['talla']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Esta informaci&oacute;n es necesaria para la entrega de
                                camisas del campamento
                            </div>
                        </div>

                        <hr class="my-4">

                        <h6 class="mb-3"><i class="bi bi-currency-dollar me-2"></i>Informaci&oacute;n
                            de Costos</h6>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <div class="card border-primary">
                                    <div class="card-body text-center">
                                        <small class="text-muted d-block mb-1">Costo
                                            Total</small>
                                        <h3 class="mb-0 text-primary fw-bold">
                                            $
                                            <?= number_format($campamento['costo'], 2) ?>
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card border-warning">
                                    <div class="card-body text-center">
                                        <small class="text-muted d-block mb-1">Anticipo
                                            M&iacute;nimo</small>
                                        <h3 class="mb-0 text-warning fw-bold">
                                            $
                                            <?= number_format($campamento['pago_minimo'] ?? ($campamento['costo'] * 0.5), 2) ?>
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card border-info">
                                    <div class="card-body text-center">
                                        <small class="text-muted d-block mb-1">Puedes
                                            Pagar</small>
                                        <p class="mb-0 small fw-bold text-info">
                                            <i class="bi bi-check-circle me-1"></i>Solo
                                            el anticipo<br>
                                            <i class="bi bi-check-circle me-1"></i>O
                                            el total completo
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Importante:</strong> Debes pagar al menos el
                            <strong>anticipo m&iacute;nimo</strong>
                            ($
                            <?= number_format($campamento['pago_minimo'] ?? ($campamento['costo'] * 0.5), 2) ?>)
                            para confirmar tu inscripci&oacute;n. Puedes completar el
                            pago restante m&aacute;s adelante.
                        </div>

                        <hr class="my-4">

                        <h6 class="mb-3"><i class="bi bi-wallet2 me-2"></i>Monto a
                            Pagar</h6>

                        <div class="mb-4">
                            <label for="monto_pagar" class="form-label fw-bold">
                                &iquest;Cu&aacute;nto vas a pagar? <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
                                <input type="number" class="form-control" id="monto_pagar" name="monto_pagar"
                                    min="<?= $campamento['pago_minimo'] ?? ($campamento['costo'] * 0.5) ?>"
                                    max="<?= $campamento['costo'] ?>" step="0.01" required placeholder="Ingresa el monto">
                            </div>
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                M&iacute;nimo:
                                <strong>$
                                    <?= number_format($campamento['pago_minimo'] ?? ($campamento['costo'] * 0.5), 2) ?>
                                </strong>
                                | M&aacute;ximo: <strong>$
                                    <?= number_format($campamento['costo'], 2) ?>
                                </strong>
                            </div>
                            <div id="mensaje_monto" class="mt-2"></div>
                        </div>

                        <div class="d-grid gap-2 mb-4">
                            <button type="button" class="btn btn-outline-warning"
                                onclick="setMonto(<?= $campamento['pago_minimo'] ?? ($campamento['costo'] * 0.5) ?>)">
                                <i class="bi bi-piggy-bank me-2"></i>Pagar solo el
                                anticipo
                                ($
                                <?= number_format($campamento['pago_minimo'] ?? ($campamento['costo'] * 0.5), 2) ?>)
                            </button>
                            <button type="button" class="btn btn-outline-success"
                                onclick="setMonto(<?= $campamento['costo'] ?>)">
                                <i class="bi bi-check-circle me-2"></i>Pagar el
                                total completo
                                ($
                                <?= number_format($campamento['costo'], 2) ?>)
                            </button>
                        </div>

                        <hr class="my-4">

                        <h6 class="mb-3"><i class="bi bi-credit-card me-2"></i>M&eacute;todo de Pago
                        </h6>

                        <div class="mb-3">
                            <div class="form-check p-3 border rounded mb-3">
                                <input class="form-check-input" type="radio" name="metodo_pago" value="efectivo_fisico"
                                    id="efectivo" required>
                                <label class="form-check-label w-100" for="efectivo">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-cash-stack fs-3 me-3 text-success"></i>
                                        <div>
                                            <strong>Efectivo / Pago F&iacute;sico</strong>
                                            <p class="mb-0 small text-muted">
                                                Recibir&aacute;s un c&oacute;digo para pagar en tu
                                                distrito
                                            </p>
                                        </div>
                                    </div>
                                </label>
                            </div>

                            <div class="form-check p-3 border rounded mb-3">
                                <input class="form-check-input" type="radio" name="metodo_pago" value="wompi_online"
                                    id="wompi">
                                <label class="form-check-label w-100" for="wompi">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-credit-card fs-3 me-3 text-primary"></i>
                                        <div>
                                            <strong>Pago en L&iacute;nea (Wompi)</strong>
                                            <p class="mb-0 small text-muted">Paga
                                                con tarjeta de cr&eacute;dito o d&eacute;bito</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="terminos" required>
                            <label class="form-check-label" for="terminos">
                                Acepto los <a href="#" data-bs-toggle="modal" data-bs-target="#terminosModal">t&eacute;rminos y
                                    condiciones</a>
                            </label>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="campamentos.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Volver
                            </a>
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-check-circle me-2"></i>Confirmar
                                Inscripci&oacute;n
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm bg-light mb-3">
            <div class="card-body">
                <h6 class="mb-3"><i class="bi bi-info-circle me-2 text-primary"></i>Informaci&oacute;n
                    Importante</h6>
                <ul class="small mb-0">
                    <li class="mb-2"><i class="bi bi-check-circle text-success me-1"></i> Debes
                        seleccionar tu talla
                        de camisa</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-success me-1"></i> La
                        inscripci&oacute;n queda
                        pendiente hasta confirmar el pago</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-success me-1"></i> Si
                        eliges efectivo,
                        recibir&aacute;s un c&oacute;digo para pagar</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-success me-1"></i> El
                        pago en l&iacute;nea es
                        procesado de forma segura</li>
                    <li class="mb-0"><i class="bi bi-check-circle text-success me-1"></i>
                        Verifica el estado en "Mis
                        Inscripciones"</li>
                </ul>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="mb-3"><i class="bi bi-cash-coin me-2 text-success"></i>Resumen de
                    Pago</h6>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Costo del Campamento:</span>
                    <strong class="text-success fs-5">$
                        <?= number_format($campamento['costo'], 2) ?>
                    </strong>
                </div>
                <hr>
                <small class="text-muted">
                    <i class="bi bi-shield-check me-1"></i>
                    Pago seguro y verificado
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Modal T&eacute;rminos -->
<div class="modal fade" id="terminosModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">T&eacute;rminos y Condiciones</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Al inscribirte en el campamento aceptas:</p>
                <ul>
                    <li>Cumplir con las normas y horarios del campamento</li>
                    <li>El pago debe realizarse antes de la fecha l&iacute;mite de inscripci&oacute;n</li>
                    <li>Las cancelaciones no generan reembolso</li>
                    <li>La organizaci&oacute;n se reserva el derecho de cancelar el evento por
                        causas de fuerza mayor</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
    const costoTotal = <?= $campamento['costo'] ?>;
    const pagoMinimo = <?= $campamento['pago_minimo'] ?? ($campamento['costo'] * 0.5) ?>;

    // Funci&oacute;n para establecer el monto
    function setMonto(monto) {
        document.getElementById('monto_pagar').value = monto.toFixed(2);
        validarMonto();
    }

    // Funci&oacute;n para validar el monto en tiempo real
    function validarMonto() {
        const montoInput = document.getElementById('monto_pagar');
        const monto = parseFloat(montoInput.value) || 0;
        const mensajeDiv = document.getElementById('mensaje_monto');

        if (monto < pagoMinimo) {
            mensajeDiv.innerHTML = '<div class="alert alert-warning py-2"><i class="bi bi-exclamation-triangle me-2"></i>El monto debe ser al menos <strong>$' + pagoMinimo.toFixed(2) + '</strong> (anticipo m&iacute;nimo)</div>';
            montoInput.classList.add('is-invalid');
            montoInput.classList.remove('is-valid');
        } else if (monto > costoTotal) {
            mensajeDiv.innerHTML = '<div class="alert alert-danger py-2"><i class="bi bi-x-circle me-2"></i>El monto no puede exceder <strong>$' + costoTotal.toFixed(2) + '</strong> (costo total)</div>';
            montoInput.classList.add('is-invalid');
            montoInput.classList.remove('is-valid');
        } else if (monto === costoTotal) {
            mensajeDiv.innerHTML = '<div class="alert alert-success py-2"><i class="bi bi-check-circle me-2"></i><strong>&iexcl;Excelente!</strong> Pagar&aacute;s el total completo</div>';
            montoInput.classList.remove('is-invalid');
            montoInput.classList.add('is-valid');
        } else if (monto >= pagoMinimo) {
            const saldo = costoTotal - monto;
            mensajeDiv.innerHTML = '<div class="alert alert-info py-2"><i class="bi bi-info-circle me-2"></i>Pago parcial v&aacute;lido. Saldo restante: <strong>$' + saldo.toFixed(2) + '</strong></div>';
            montoInput.classList.remove('is-invalid');
            montoInput.classList.add('is-valid');
        } else {
            mensajeDiv.innerHTML = '';
            montoInput.classList.remove('is-invalid');
            montoInput.classList.remove('is-valid');
        }
    }

    // Agregar evento al input
    document.addEventListener('DOMContentLoaded', function () {
        const montoInput = document.getElementById('monto_pagar');
        if (montoInput) {
            montoInput.addEventListener('input', validarMonto);
            montoInput.addEventListener('change', validarMonto);

            // Establecer el anticipo m&iacute;nimo por defecto
            montoInput.value = pagoMinimo.toFixed(2);
            validarMonto();
        }
    });
</script>

<?php include 'footer.php'; ?>