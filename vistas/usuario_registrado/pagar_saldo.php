<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../../index.php');
    exit;
}

include_once("../../controladores/controlador_inscripcion.php");
include_once("../../config/wompi_config.php");

$controlador = new ControladorInscripcion();

// Obtener ID de inscripci&oacute;n
$idinscripcion = $_GET['id'] ?? null;

if (!$idinscripcion) {
    $_SESSION['mensaje_error'] = "Inscripci&oacute;n no encontrada";
    header('Location: mis_inscripciones.php');
    exit;
}

// Obtener datos de la inscripci&oacute;n
$inscripcion = $controlador->obtenerInscripcionPorId($idinscripcion);

if (!$inscripcion) {
    $_SESSION['mensaje_error'] = "Inscripci&oacute;n no encontrada";
    header('Location: mis_inscripciones.php');
    exit;
}

// Validar que el usuario sea due&ntilde;o de la inscripci&oacute;n
if ($inscripcion['inscrito_por_usuario_id'] != $_SESSION['usuario']['idusuario']) {
    $_SESSION['mensaje_error'] = "No tienes permiso para acceder a esta inscripci&oacute;n";
    header('Location: mis_inscripciones.php');
    exit;
}

// Calcular saldo pendiente
$saldo_pendiente = $inscripcion['costo'] - ($inscripcion['monto_pagado'] ?? 0);

if ($saldo_pendiente <= 0) {
    $_SESSION['mensaje_info'] = "Esta inscripci&oacute;n ya est&aacute; pagada completamente";
    header('Location: mis_inscripciones.php');
    exit;
}

// Procesar pago
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $monto_a_pagar = floatval($_POST['monto_pagar']);
    
    // Validar monto
    if ($monto_a_pagar <= 0) {
        $error = "El monto debe ser mayor a 0";
    } elseif ($monto_a_pagar > $saldo_pendiente) {
        $error = "El monto no puede ser mayor al saldo pendiente";
    } else {
        // Redirigir a Wompi
        header('Location: pagar_wompi.php?id=' . $idinscripcion . '&monto=' . $monto_a_pagar . '&tipo=saldo');
        exit;
    }
}

include 'header.php';
?>

<style>
    :root {
        --primary-color: #741d2d;
        --primary-light: #a02838;
        --accent-gold: #fbbf24;
        --bg-light: #f8fafc;
        --text-dark: #1f2937;
    }

    body {
        background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%);
        min-height: 100vh;
    }

    .hero-payment {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
        padding: 60px 0 80px;
        margin: -24px -24px 40px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(116, 29, 45, 0.2);
    }

    .hero-payment::before {
        content: '💰';
        position: absolute;
        font-size: 250px;
        opacity: 0.08;
        top: -50px;
        right: 5%;
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-15px) rotate(3deg); }
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-icon {
        font-size: 4rem;
        color: var(--accent-gold);
        margin-bottom: 15px;
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
    }

    .hero-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: white;
        margin-bottom: 10px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
    }

    .hero-subtitle {
        font-size: 1.1rem;
        color: #fef3c7;
    }

    .payment-card {
        background: white;
        border-radius: 25px;
        padding: 35px;
        border: 4px solid var(--accent-gold);
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
        position: relative;
        overflow: hidden;
        margin-top: -50px;
        z-index: 10;
    }

    .payment-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #fbbf24, #f59e0b, #ef4444, #dc2626, #741d2d);
    }

    .info-box {
        background: linear-gradient(135deg, #f8fafc 0%, #e5e7eb 100%);
        border-radius: 15px;
        padding: 25px;
        border-left: 5px solid var(--accent-gold);
        margin-bottom: 25px;
    }

    .stat-box {
        text-align: center;
        padding: 15px;
        border-radius: 12px;
        background: white;
        border: 2px solid #e5e7eb;
    }

    .stat-label {
        font-size: 0.85rem;
        color: #6b7280;
        text-transform: uppercase;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 1.8rem;
        font-weight: 800;
        margin: 0;
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        border: none;
        color: white;
        font-weight: 700;
        padding: 15px 30px;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .btn-primary-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(116, 29, 45, 0.3);
        color: white;
    }

    .btn-gold {
        background: linear-gradient(135deg, #fbbf24, #f59e0b);
        border: none;
        color: #1f2937;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .btn-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(251, 191, 36, 0.4);
        color: #1f2937;
    }

    .amount-input {
        font-size: 1.5rem;
        font-weight: 700;
        text-align: center;
        border: 3px solid var(--accent-gold);
        border-radius: 12px;
        padding: 15px;
    }

    .amount-input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.25rem rgba(116, 29, 45, 0.15);
    }
</style>

<!-- Hero Section -->
<div class="hero-payment">
    <div class="container hero-content text-center">
        <i class="bi bi-cash-coin hero-icon"></i>
        <h1 class="hero-title">Completar Pago</h1>
        <p class="hero-subtitle">Paga el saldo restante de tu inscripci&oacute;n</p>
    </div>
</div>

<div class="container" style="max-width: 700px;">
    <div class="payment-card">
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger d-flex align-items-center">
                <i class="bi bi-exclamation-triangle fs-4 me-3"></i>
                <div><?php echo $error; ?></div>
            </div>
        <?php endif; ?>

        <!-- Informaci&oacute;n del Campamento -->
        <div class="info-box">
            <h5 class="mb-3" style="color: var(--primary-color);">
                <i class="bi bi-tree-fill me-2"></i><?php echo htmlspecialchars($inscripcion['nombre_campamento']); ?>
            </h5>
            <div class="row g-3">
                <div class="col-4">
                    <div class="stat-box">
                        <div class="stat-label">Costo Total</div>
                        <p class="stat-value" style="color: var(--primary-color);">
                            $<?php echo number_format($inscripcion['costo'], 2); ?>
                        </p>
                    </div>
                </div>
                <div class="col-4">
                    <div class="stat-box">
                        <div class="stat-label">Ya Pagado</div>
                        <p class="stat-value text-success">
                            $<?php echo number_format($inscripcion['monto_pagado'] ?? 0, 2); ?>
                        </p>
                    </div>
                </div>
                <div class="col-4">
                    <div class="stat-box" style="border-color: var(--accent-gold); border-width: 3px;">
                        <div class="stat-label" style="color: #b91c1c;">Saldo</div>
                        <p class="stat-value text-danger">
                            $<?php echo number_format($saldo_pendiente, 2); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulario de Pago -->
        <form method="POST" id="formPago">
            <div class="mb-4">
                <label class="form-label fw-bold fs-5">
                    <i class="bi bi-wallet2 me-2" style="color: var(--accent-gold);"></i>
                    &iquest;Cu&aacute;nto deseas pagar?
                </label>
                <input type="number" 
                       name="monto_pagar" 
                       id="monto_pagar"
                       class="form-control amount-input" 
                       step="0.01" 
                       min="0.01" 
                       max="<?php echo $saldo_pendiente; ?>"
                       value="<?php echo $saldo_pendiente; ?>"
                       required>
                <small class="text-muted d-block mt-2 text-center">
                    <i class="bi bi-info-circle me-1"></i>
                    Puedes pagar cualquier monto hasta el saldo pendiente
                </small>
            </div>

            <!-- Botones R&aacute;pidos -->
            <div class="mb-4">
                <label class="form-label fw-bold">Opciones R&aacute;pidas:</label>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-gold btn-lg" onclick="setMonto(<?php echo $saldo_pendiente; ?>)">
                        <i class="bi bi-check-all me-2"></i>Pagar Todo ($<?php echo number_format($saldo_pendiente, 2); ?>)
                    </button>
                    <?php if ($saldo_pendiente > 20): ?>
                    <button type="button" class="btn btn-outline-secondary" onclick="setMonto(<?php echo $saldo_pendiente / 2; ?>)">
                        <i class="bi bi-cash me-2"></i>Pagar la Mitad ($<?php echo number_format($saldo_pendiente / 2, 2); ?>)
                    </button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Resumen -->
            <div class="alert alert-info d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calculator me-2"></i><strong>Nuevo Saldo:</strong></span>
                <strong class="fs-4" id="nuevo_saldo">$<?php echo number_format(0, 2); ?></strong>
            </div>

            <!-- Botones de Acci&oacute;n -->
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary-custom btn-lg">
                    <i class="bi bi-credit-card me-2"></i>Proceder al Pago con Wompi
                </button>
                <a href="mis_inscripciones.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Volver a Mis Inscripciones
                </a>
            </div>
        </form>

    </div>
</div>

<script>
const saldoPendiente = <?php echo $saldo_pendiente; ?>;
const montoPagar = document.getElementById('monto_pagar');
const nuevoSaldo = document.getElementById('nuevo_saldo');

function setMonto(monto) {
    montoPagar.value = monto.toFixed(2);
    actualizarSaldo();
}

function actualizarSaldo() {
    const monto = parseFloat(montoPagar.value) || 0;
    const saldo = saldoPendiente - monto;
    nuevoSaldo.textContent = '$' + saldo.toFixed(2);
    
    if (monto > saldoPendiente) {
        montoPagar.value = saldoPendiente.toFixed(2);
        nuevoSaldo.textContent = '$0.00';
    }
    
    // Cambiar color seg&uacute;n el saldo
    if (saldo <= 0) {
        nuevoSaldo.style.color = '#059669'; // Verde
    } else {
        nuevoSaldo.style.color = '#dc2626'; // Rojo
    }
}

montoPagar.addEventListener('input', actualizarSaldo);
actualizarSaldo();
</script>

<?php include 'footer.php'; ?>
