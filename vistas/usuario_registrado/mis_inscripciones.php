<?php
include_once(__DIR__ . "/header.php");
include_once(__DIR__ . "/../../controladores/controladorusuario.php");
include_once(__DIR__ . "/../../controladores/controlador_inscripcion.php");

$usuario = verificarSesion();
verificarRol(['3']); // Usuario registrado

// Obtener ID del usuario
$idUsuario = $usuario['idusuario'] ?? $usuario['id'] ?? null;

// Usar controlador para obtener inscripciones
$controladorInscripcion = new ControladorInscripcion();
$persona = null;
$idPersona = null;

try {
    // Intentar obtener ID persona de la sesi&oacute;n
    if (isset($usuario['idpersona']) && $usuario['idpersona']) {
        $idPersona = $usuario['idpersona'];
    } elseif (isset($usuario['persona_id']) && $usuario['persona_id']) {
        $idPersona = $usuario['persona_id'];
    } else {
        // Buscar persona por ID usuario
        $controladorUsuario = new ControladorUsuario();
        $usuario_completo = $controladorUsuario->getUsuarioPorId($idUsuario);

        if ($usuario_completo && isset($usuario_completo['persona_id'])) {
            $idPersona = $usuario_completo['persona_id'];
        }
    }

    if ($idPersona) {
        $persona = ['idpersona' => $idPersona];
    }
} catch (Exception $e) {
    error_log("Error obteniendo persona: " . $e->getMessage());
}

// Obtener inscripciones usando el controlador
$inscripciones = [];
if ($idPersona) {
    try {
        $inscripciones = $controladorInscripcion->obtenerInscripcionesPorPersona($idPersona);

        // Debug
        error_log("Inscripciones encontradas para persona $idPersona: " . (is_array($inscripciones) ? count($inscripciones) : 0));
    } catch (Exception $e) {
        error_log("Error obteniendo inscripciones: " . $e->getMessage());
    }
}
?>

<div class="container-fluid px-4">
    <!-- Encabezado -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card text-white border-0 shadow overflow-hidden"
                style="border-radius: 15px; background: linear-gradient(135deg, #741d2d 0%, #a02838 100%);">
                <div class="card-body p-5 position-relative">
                    <div class="position-absolute top-0 end-0 opacity-10" style="transform: translate(20%, -20%);">
                        <i class="bi bi-ticket-perforated-fill" style="font-size: 15rem;"></i>
                    </div>
                    <div class="position-relative z-1">
                        <i class="bi bi-ticket-detailed"
                            style="font-size: 4rem; color: #fbbf24; margin-bottom: 1rem; filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));"></i>
                        <h1 class="display-5 fw-bold mb-2">Mis Inscripciones</h1>
                        <p class="lead mb-0" style="color: #fef3c7;">Gestiona tus participaciones en campamentos y
                            eventos.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Inscripciones -->
    <?php if (empty($inscripciones)): ?>
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 py-5 text-center">
                    <div class="card-body">
                        <div class="bg-light rounded-circle d-inline-flex p-4 mb-4">
                            <i class="bi bi-ticket-detailed" style="font-size: 4rem; color: #fbbf24;"></i>
                        </div>
                        <h3 class="fw-bold text-secondary mb-3">No tienes inscripciones activas</h3>
                        <p class="text-muted mb-4">A&uacute;n no te has inscrito a ning&uacute;n campamento o convenci&oacute;n. &iexcl;Explora las
                            opciones disponibles!</p>
                        <a href="index.php?url=campamentos" class="btn btn-lg rounded-pill px-5 shadow-sm hover-scale"
                            style="background: linear-gradient(135deg, #741d2d, #a02838); color: white; border: none; font-weight: 700;">
                            <i class="bi bi-search me-2"></i>Ver Campamentos
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($inscripciones as $inscripcion):
                // Determinar estado y colores
                // Determinar clase CSS seg&uacute;n estado de pago
                switch ($inscripcion['estado_pago']) {
                    case 'pagado':
                        $estado_clase = 'success';
                        break;
                    case 'validado':
                        $estado_clase = 'primary';
                        break;
                    case 'pendiente':
                        $estado_clase = 'warning';
                        break;
                    case 'rechazado':
                        $estado_clase = 'danger';
                        break;
                    default:
                        $estado_clase = 'secondary';
                }

                // Determinar texto a mostrar seg&uacute;n estado de pago
                switch ($inscripcion['estado_pago']) {
                    case 'pagado':
                        $estado_texto = 'Pagado';
                        break;
                    case 'validado':
                        $estado_texto = 'Validado';
                        break;
                    case 'pendiente':
                        $estado_texto = 'Pago Pendiente';
                        break;
                    case 'rechazado':
                        $estado_texto = 'Rechazado';
                        break;
                    default:
                        $estado_texto = ucfirst($inscripcion['estado_pago']);
                }

                // Determinar texto del m&eacute;todo de pago
                switch ($inscripcion['metodo_pago']) {
                    case 'wompi_online':
                        $metodo_pago = 'Pago Online (Wompi)';
                        break;
                    case 'efectivo_fisico':
                        $metodo_pago = 'Efectivo';
                        break;
                    case 'transferencia':
                        $metodo_pago = 'Transferencia';
                        break;
                    case 'exento':
                        $metodo_pago = 'Exento';
                        break;
                    default:
                        $metodo_pago = ucfirst(str_replace('_', ' ', $inscripcion['metodo_pago']));
                }
                ?>
                <div class="col-lg-6">
                    <div class="card h-100 border-0 shadow-sm hover-card transition-all rounded-4 overflow-hidden"
                        style="border: 4px solid #fbbf24; position: relative;">
                        <div class="card-top-bar"
                            style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(90deg, #fbbf24, #f59e0b, #ef4444, #dc2626, #741d2d); z-index: 1;">
                        </div>
                        <div
                            class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge bg-primary bg-opacity-10 text-primary mb-2">
                                    <i class="bi bi-tree-fill me-1"></i>Campamento
                                </span>
                                <h4 class="card-title fw-bold text-dark mb-0">
                                    <?= htmlspecialchars($inscripcion['nombre_campamento']) ?>
                                </h4>
                            </div>
                            <span class="badge bg-<?= $estado_clase ?> px-3 py-2 rounded-pill">
                                <?= $estado_texto ?>
                            </span>
                        </div>

                        <div class="card-body px-4 pt-3">
                            <div class="row g-3 mt-2">
                                <!-- Fechas y Lugar -->
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3 h-100">
                                        <div class="d-flex align-items-center mb-2 text-muted">
                                            <i class="bi bi-calendar-event me-2 text-primary"></i>
                                            <small class="fw-bold text-uppercase" style="font-size: 0.7rem;">Fecha</small>
                                        </div>
                                        <p class="mb-0 fw-medium">
                                            <?= date('d M', strtotime($inscripcion['fecha_inicio'])) ?> -
                                            <?= date('d M, Y', strtotime($inscripcion['fecha_fin'])) ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3 h-100">
                                        <div class="d-flex align-items-center mb-2 text-muted">
                                            <i class="bi bi-geo-alt me-2 text-danger"></i>
                                            <small class="fw-bold text-uppercase" style="font-size: 0.7rem;">Lugar</small>
                                        </div>
                                        <p class="mb-0 fw-medium text-truncate">
                                            <?= htmlspecialchars($inscripcion['lugar'] ?? 'Por confirmar') ?>
                                        </p>
                                    </div>
                                </div>

                                <!-- Detalles de Pago -->
                                <div class="col-12">
                                    <div class="border rounded-3 p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-muted small"><i class="bi bi-credit-card me-1"></i>M&eacute;todo</span>
                                            <span class="fw-medium"><?= $metodo_pago ?></span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-muted small"><i class="bi bi-cash-stack me-1"></i>Costo
                                                Total</span>
                                            <span class="fw-bold">$<?= number_format($inscripcion['costo'], 2) ?></span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-muted small"><i class="bi bi-check-circle me-1"></i>Pagado</span>
                                            <span
                                                class="fw-bold text-success">$<?= number_format($inscripcion['monto_pagado'] ?? 0, 2) ?></span>
                                        </div>
                                        <?php
                                        $saldo_pendiente = $inscripcion['costo'] - ($inscripcion['monto_pagado'] ?? 0);
                                        if ($saldo_pendiente > 0):
                                            ?>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="text-muted small"><i class="bi bi-wallet me-1"></i>Saldo
                                                    Pendiente</span>
                                                <span class="fw-bold text-danger">$<?= number_format($saldo_pendiente, 2) ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- C&oacute;digo de Confirmaci&oacute;n -->
                                <?php if (!empty($inscripcion['codigo_confirmacion'])): ?>
                                    <div class="col-12">
                                        <div class="alert alert-info d-flex align-items-center mb-0 py-2">
                                            <i class="bi bi-qr-code fs-4 me-3"></i>
                                            <div>
                                                <small class="d-block text-muted">C&oacute;digo de Confirmaci&oacute;n</small>
                                                <strong
                                                    class="font-monospace fs-5"><?= htmlspecialchars($inscripcion['codigo_confirmacion']) ?></strong>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-0 px-4 pb-4 pt-0">
                            <hr class="text-muted opacity-25 my-3">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <small class="text-muted">
                                    Inscrito el <?= date('d/m/Y', strtotime($inscripcion['fecha_inscripcion'])) ?>
                                </small>

                                <?php
                                $saldo_pendiente = $inscripcion['costo'] - ($inscripcion['monto_pagado'] ?? 0);
                                ?>

                                <div class="d-flex gap-2 flex-wrap">
                                    <?php if (in_array($inscripcion['estado_pago'], ['pagado', 'validado'])): ?>
                                        <a href="mi_asignacion.php?id=<?= $inscripcion['idinscripcion'] ?>"
                                            class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                                            <i class="bi bi-info-circle me-2"></i>Ver Mi Asignaci&oacute;n
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($inscripcion['estado_pago'] == 'pendiente'): ?>
                                        <a href="index.php?url=pagar_inscripcion&id=<?= $inscripcion['idinscripcion'] ?>"
                                            class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm">
                                            <i class="bi bi-credit-card me-2"></i>Pagar Ahora
                                        </a>
                                    <?php elseif ($inscripcion['estado_pago'] == 'validado' && $saldo_pendiente > 0.01): ?>
                                        <a href="pagar_saldo.php?id=<?= $inscripcion['idinscripcion'] ?>"
                                            class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
                                            <i class="bi bi-cash-coin me-2"></i>Pagar Resto
                                            ($<?= number_format($saldo_pendiente, 2) ?>)
                                        </a>
                                    <?php elseif ($inscripcion['estado_pago'] == 'pagado' || ($inscripcion['estado_pago'] == 'validado' && $saldo_pendiente <= 0.01)): ?>
                                        <button class="btn btn-outline-success rounded-pill px-4" disabled>
                                            <i class="bi bi-check-circle-fill me-2"></i>Pagado Completo
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-outline-secondary rounded-pill px-4" disabled>
                                            <i class="bi bi-check-lg me-2"></i>Al d&iacute;a
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    .hover-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .hover-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(116, 29, 45, 0.2) !important;
        border-color: #741d2d !important;
    }

    .hover-scale {
        transition: transform 0.2s;
    }

    .hover-scale:hover {
        transform: scale(1.03);
    }
</style>

<?php include 'footer.php'; ?>