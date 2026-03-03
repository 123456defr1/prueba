<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once(__DIR__ . "/../../config/wompi_config.php");
include_once(__DIR__ . "/../../config/database.php");
include_once(__DIR__ . "/../../controladores/controlador_inscripcion.php");
include_once(__DIR__ . "/../../controladores/controlador_participante_conversacion.php");

$controladorInscripcion = new ControladorInscripcion();
$controladorParticipante = new controlador_participante_conversacion();

// Obtener datos de la URL
$referencia = $_GET['ref'] ?? $_GET['identificador'] ?? null;
$idinscripcion = null;
$es_pago_saldo = false;

// Extraer ID de inscripci&oacute;n de la referencia (formato: INS-123-timestamp o SALDO-123-timestamp)
if ($referencia && preg_match('/(INS|SALDO)-(\d+)-/', $referencia, $matches)) {
    $es_pago_saldo = ($matches[1] === 'SALDO');
    $idinscripcion = $matches[2];
}

$estado_pago = 'pendiente';
$mensaje = '';
$tipo_mensaje = 'info';
$detalles_transaccion = null;

if ($referencia) {
    // Verificar el pago con Wompi
    $resultado_wompi = wompi_verificar_pago($referencia);

    if ($resultado_wompi && isset($resultado_wompi['estado'])) {
        $detalles_transaccion = $resultado_wompi;

        // Determinar el estado seg&uacute;n la respuesta de Wompi
        $estado_wompi = $resultado_wompi['estado'];

        if ($estado_wompi === 'Completada') {
            $estado_pago = 'validado';
            $tipo_mensaje = 'success';

            // Actualizar la inscripci&oacute;n en la base de datos
            if ($idinscripcion) {
                try {
                    $pdo = getConnection();

                    if ($es_pago_saldo) {
                        // Es un pago de saldo - acumular al monto ya pagado
                        $monto_pago = $resultado_wompi['monto'] ?? 0;

                        // Log para debugging
                        error_log("PAGO SALDO - Monto recibido de Wompi: " . $monto_pago);

                        // Obtener datos actuales incluyendo el costo de la actividad
                        $stmt_datos = $pdo->prepare("
                            SELECT i.monto_pagado, a.costo 
                            FROM inscripcion i
                            INNER JOIN actividad a ON i.idactividad = a.idactividad
                            WHERE i.idinscripcion = ?
                        ");
                        $stmt_datos->execute([$idinscripcion]);
                        $datos = $stmt_datos->fetch(PDO::FETCH_ASSOC);

                        $monto_acumulado = ($datos['monto_pagado'] ?? 0) + $monto_pago;
                        $costo_total = $datos['costo'];

                        // Log para debugging
                        error_log("PAGO SALDO - Monto anterior: " . ($datos['monto_pagado'] ?? 0) . ", Nuevo pago: " . $monto_pago . ", Acumulado: " . $monto_acumulado . ", Costo total: " . $costo_total);

                        // Determinar estado: 'pagado' si ya cubri&oacute; todo, 'validado' si a&uacute;n falta
                        $nuevo_estado = ($monto_acumulado >= $costo_total) ? 'pagado' : 'validado';

                        error_log("PAGO SALDO - Nuevo estado: " . $nuevo_estado);

                        $stmt = $pdo->prepare("
                            UPDATE inscripcion 
                            SET monto_pagado = ?,
                                estado_pago = ?
                            WHERE idinscripcion = ?
                        ");
                        $stmt->execute([$monto_acumulado, $nuevo_estado, $idinscripcion]);

                        // Agregar usuario al chat del campamento si el pago fue validado
                        agregarUsuarioAChatCampamento($idinscripcion, $pdo, $controladorParticipante);

                        // ✉️ Enviar email de confirmaci&oacute;n de pago de saldo
                        enviarEmailConfirmacionPago($idinscripcion, $pdo, $monto_pago, ($costo_total - $monto_acumulado));

                        $mensaje = ($nuevo_estado == 'pagado')
                            ? '&iexcl;Pago completado! Has pagado el total de tu inscripci&oacute;n.'
                            : '&iexcl;Pago de saldo exitoso! Tu inscripci&oacute;n ha sido actualizada.';
                    } else {
                        // Es el pago inicial
                        $mensaje = '&iexcl;Pago aprobado exitosamente! Tu inscripci&oacute;n ha sido confirmada.';

                        // Actualizar estado del pago
                        $stmt = $pdo->prepare("
                            UPDATE inscripcion 
                            SET estado_pago = 'validado',
                                codigo_confirmacion = ?
                            WHERE idinscripcion = ?
                        ");
                        $stmt->execute([$referencia, $idinscripcion]);

                        // Agregar usuario al chat del campamento
                        agregarUsuarioAChatCampamento($idinscripcion, $pdo, $controladorParticipante);

                        // ✉️ Enviar email de confirmaci&oacute;n de pago inicial
                        enviarEmailConfirmacionPago($idinscripcion, $pdo, $inscripcion['monto_pagado'] ?? 0, 0);

                        // Asignar a un grupo autom&aacute;ticamente si no tiene (solo pago inicial)
                        $stmt_check = $pdo->prepare("
                            SELECT COUNT(*) FROM inscripcion_grupo WHERE idinscripcion = ?
                        ");
                        $stmt_check->execute([$idinscripcion]);

                        if ($stmt_check->fetchColumn() == 0) {
                            // Obtener el campamento para asignar grupo
                            $stmt_camp = $pdo->prepare("
                            SELECT idactividad FROM inscripcion WHERE idinscripcion = ?
                        ");
                            $stmt_camp->execute([$idinscripcion]);
                            $idactividad = $stmt_camp->fetchColumn();

                            if ($idactividad) {
                                // Buscar un grupo con espacio disponible
                                $stmt_grupo = $pdo->prepare("
                                SELECT ge.idgrupo_evento 
                                FROM grupo_evento ge
                                WHERE ge.idactividad = ?
                                AND (
                                    SELECT COUNT(*) 
                                    FROM inscripcion_grupo ig 
                                    WHERE ig.idgrupo_evento = ge.idgrupo_evento
                                ) < ge.capacidad
                                ORDER BY ge.idgrupo_evento
                                LIMIT 1
                            ");
                                $stmt_grupo->execute([$idactividad]);
                                $idgrupo = $stmt_grupo->fetchColumn();

                                if ($idgrupo) {
                                    $stmt_asignar = $pdo->prepare("
                                    INSERT INTO inscripcion_grupo (idinscripcion, idgrupo_evento)
                                    VALUES (?, ?)
                                ");
                                    $stmt_asignar->execute([$idinscripcion, $idgrupo]);
                                }
                            }
                        }
                    } // Cierre del else (pago inicial)

                } catch (Exception $e) {
                    error_log("Error al actualizar inscripci&oacute;n: " . $e->getMessage());
                }
            }

        } elseif ($estado_wompi === 'Pendiente') {
            $estado_pago = 'pendiente';
            $tipo_mensaje = 'warning';
            $mensaje = 'Tu pago est&aacute; siendo procesado. Te notificaremos cuando sea confirmado.';

        } elseif (in_array($estado_wompi, ['Rechazada', 'Cancelada'])) {
            $estado_pago = 'pendiente';
            $tipo_mensaje = 'danger';
            $mensaje = 'El pago fue rechazado o cancelado. Por favor intenta nuevamente.';

        } else {
            $estado_pago = 'pendiente';
            $tipo_mensaje = 'info';
            $mensaje = 'Estado del pago: ' . wompi_texto_estado($estado_wompi);
        }

    } else {
        $tipo_mensaje = 'warning';
        $mensaje = 'No se pudo verificar el estado del pago. Por favor contacta al administrador con tu referencia: ' . $referencia;
    }
} else {
    $tipo_mensaje = 'danger';
    $mensaje = 'No se recibi&oacute; informaci&oacute;n del pago. Por favor intenta nuevamente.';
}

$pago_exitoso = ($tipo_mensaje === 'success');

include 'header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
                <li class="breadcrumb-item"><a href="mis_inscripciones.php">Mis Inscripciones</a></li>
                <li class="breadcrumb-item active">Verificaci&oacute;n de Pago</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm">
            <div
                class="card-header bg-<?= $tipo_mensaje === 'success' ? 'success' : ($tipo_mensaje === 'danger' ? 'danger' : 'warning') ?> text-white py-3">
                <h5 class="mb-0">
                    <i
                        class="bi bi-<?= $tipo_mensaje === 'success' ? 'check-circle' : ($tipo_mensaje === 'danger' ? 'x-circle' : 'clock') ?> me-2"></i>
                    Verificaci&oacute;n de Pago
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-<?= $tipo_mensaje ?> mb-4">
                    <h5 class="alert-heading">
                        <?php if ($tipo_mensaje === 'success'): ?>
                            <i class="bi bi-check-circle-fill me-2"></i>&iexcl;Pago Exitoso!
                        <?php elseif ($tipo_mensaje === 'danger'): ?>
                            <i class="bi bi-x-circle-fill me-2"></i>Pago Rechazado
                        <?php else: ?>
                            <i class="bi bi-info-circle-fill me-2"></i>Informaci&oacute;n del Pago
                        <?php endif; ?>
                    </h5>
                    <hr>
                    <p class="mb-0"><?= $mensaje ?></p>
                </div>

                <?php if ($detalles_transaccion): ?>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">Detalles de la Transacci&oacute;n</h6>

                            <?php if (isset($detalles_transaccion['referencia'])): ?>
                                <p class="mb-2">
                                    <strong>Referencia:</strong><br>
                                    <code><?= htmlspecialchars($detalles_transaccion['referencia']) ?></code>
                                </p>
                            <?php endif; ?>

                            <?php if (isset($detalles_transaccion['monto'])): ?>
                                <p class="mb-2">
                                    <strong>Monto Pagado:</strong><br>
                                    <?= wompi_formatear_monto($detalles_transaccion['monto']) ?>
                                </p>
                            <?php endif; ?>

                            <p class="mb-2">
                                <strong>Estado:</strong><br>
                                <span class="badge <?= wompi_clase_estado($detalles_transaccion['estado']) ?>">
                                    <?= wompi_texto_estado($detalles_transaccion['estado']) ?>
                                </span>
                            </p>
                        </div>

                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">Informaci&oacute;n Adicional</h6>

                            <?php if (isset($detalles_transaccion['fechaTransaccion'])): ?>
                                <p class="mb-2">
                                    <strong>Fecha:</strong><br>
                                    <?= date('d/m/Y H:i:s', strtotime($detalles_transaccion['fechaTransaccion'])) ?>
                                </p>
                            <?php endif; ?>

                            <?php if (isset($detalles_transaccion['nombreProducto'])): ?>
                                <p class="mb-2">
                                    <strong>Concepto:</strong><br>
                                    <?= htmlspecialchars($detalles_transaccion['nombreProducto']) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <hr>

                <?php if ($tipo_mensaje === 'success'): ?>
                    <div class="text-center py-3">
                        <i class="bi bi-check-circle text-success" style="font-size: 5rem;"></i>
                        <h4 class="mt-3 mb-4">&iexcl;Tu inscripci&oacute;n est&aacute; confirmada!</h4>
                        <p class="text-muted mb-4">
                            Has sido asignado autom&aacute;ticamente a un grupo. Puedes ver los detalles en "Mis Inscripciones".
                        </p>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                            <a href="mis_inscripciones.php" class="btn btn-success btn-lg">
                                <i class="bi bi-list-check me-2"></i>Ver Mis Inscripciones
                            </a>
                            <a href="campamentos.php" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-calendar-event me-2"></i>Ver M&aacute;s Campamentos
                            </a>
                        </div>
                    </div>
                <?php elseif ($tipo_mensaje === 'danger'): ?>
                    <div class="text-center py-3">
                        <i class="bi bi-x-circle text-danger" style="font-size: 5rem;"></i>
                        <h4 class="mt-3 mb-4">El pago no pudo ser procesado</h4>
                        <p class="text-muted mb-4">
                            Por favor verifica tus datos de pago e intenta nuevamente.
                        </p>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                            <?php if ($idinscripcion): ?>
                                <a href="pagar_wompi.php?inscripcion=<?= $idinscripcion ?>" class="btn btn-primary btn-lg">
                                    <i class="bi bi-arrow-repeat me-2"></i>Intentar Nuevamente
                                </a>
                            <?php endif; ?>
                            <a href="mis_inscripciones.php" class="btn btn-outline-secondary btn-lg">
                                <i class="bi bi-arrow-left me-2"></i>Volver a Inscripciones
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3">
                        <i class="bi bi-clock-history text-warning" style="font-size: 5rem;"></i>
                        <h4 class="mt-3 mb-4">Pago en Proceso</h4>
                        <p class="text-muted mb-4">
                            Tu pago est&aacute; siendo verificado. Recibir&aacute;s una notificaci&oacute;n cuando sea confirmado.
                        </p>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                            <a href="mis_inscripciones.php" class="btn btn-primary btn-lg">
                                <i class="bi bi-list-check me-2"></i>Ver Mis Inscripciones
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Ayuda -->
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body">
                <h6 class="mb-3"><i class="bi bi-question-circle me-2"></i>&iquest;Necesitas Ayuda?</h6>
                <ul class="small mb-0">
                    <li class="mb-2">Si tu pago fue aprobado pero no ves cambios, espera unos minutos y recarga la
                        p&aacute;gina</li>
                    <li class="mb-2">Guarda tu n&uacute;mero de referencia para cualquier consulta</li>
                    <li class="mb-2">Si tienes problemas, contacta al administrador con tu referencia de pago</li>
                    <?php if ($referencia): ?>
                        <li class="mb-0">Tu referencia es: <code><?= htmlspecialchars($referencia) ?></code></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<?php if ($detalles_transaccion && isset($detalles_transaccion['data'])): ?>
    <dl class="row">
        <dt class="col-sm-4">ID de Transacci&oacute;n:</dt>
        <dd class="col-sm-8"><code><?= htmlspecialchars($transaction_id) ?></code></dd>

        <dt class="col-sm-4">Estado:</dt>
        <dd class="col-sm-8">
            <?php
            $status = $detalles_transaccion['data']['status'];
            $badge_class = wompi_clase_estado($status);
            $status_text = wompi_texto_estado($status);
            ?>
            <span class="badge <?= $badge_class ?>"><?= $status_text ?></span>
        </dd>

        <dt class="col-sm-4">Monto:</dt>
        <dd class="col-sm-8">
            $<?= number_format($detalles_transaccion['data']['amount_in_cents'] / 100, 2) ?>
            <?= $detalles_transaccion['data']['currency'] ?>
        </dd>

        <dt class="col-sm-4">Referencia:</dt>
        <dd class="col-sm-8"><?= htmlspecialchars($detalles_transaccion['data']['reference']) ?></dd>

        <?php if (isset($detalles_transaccion['data']['payment_method'])): ?>
            <dt class="col-sm-4">M&eacute;todo de Pago:</dt>
            <dd class="col-sm-8">
                <?= wompi_nombre_metodo_pago($detalles_transaccion['data']['payment_method']['type']) ?>
            </dd>
        <?php endif; ?>

        <?php if (isset($detalles_transaccion['data']['finalized_at'])): ?>
            <dt class="col-sm-4">Fecha de Transacci&oacute;n:</dt>
            <dd class="col-sm-8">
                <?= date('d/m/Y H:i:s', strtotime($detalles_transaccion['data']['finalized_at'])) ?>
            </dd>
        <?php endif; ?>
    </dl>
<?php else: ?>
    <p class="text-muted mb-0">No se pudieron obtener los detalles de la transacci&oacute;n.</p>
<?php endif; ?>

<hr>

<div class="d-flex justify-content-between">
    <a href="mis_inscripciones.php" class="btn btn-primary">
        <i class="bi bi-list me-2"></i>Ver Mis Inscripciones
    </a>
    <?php if ($pago_exitoso): ?>
        <a href="campamentos.php" class="btn btn-outline-success">
            <i class="bi bi-search me-2"></i>Ver M&aacute;s Campamentos
        </a>
    <?php else: ?>
        <a href="pagar_wompi.php?inscripcion=<?= $idinscripcion ?>" class="btn btn-outline-warning">
            <i class="bi bi-arrow-clockwise me-2"></i>Reintentar Pago
        </a>
    <?php endif; ?>
</div>
</div>
</div>

<?php if ($pago_exitoso): ?>
    <div class="card border-0 shadow-sm mt-4 bg-light">
        <div class="card-body text-center">
            <i class="bi bi-envelope-check text-success" style="font-size: 3rem;"></i>
            <h5 class="mt-3">Confirmaci&oacute;n Enviada</h5>
            <p class="text-muted mb-0">
                Hemos enviado una confirmaci&oacute;n de tu pago por correo electr&oacute;nico.
                Tambi&eacute;n puedes ver los detalles en "Mis Inscripciones".
            </p>
        </div>
    </div>
<?php endif; ?>
</div>
</div>

<?php
/** 
 * Funci&oacute;n helper para enviar email de confirmaci&oacute;n de pago
 */
function enviarEmailConfirmacionPago($idinscripcion, $pdo, $monto_pagado, $saldo_pendiente)
{
    try {
        // Obtener datos de la inscripci&oacute;n
        $stmt = $pdo->prepare("
            SELECT i.*, a.nombre as campamento_nombre, u.nombre as usuario_nombre, u.email,
                   i.codigo_confirmacion as referencia
            FROM inscripcion i
            INNER JOIN actividad a ON i.idactividad = a.idactividad
            INNER JOIN usuario u ON i.idusuario = u.idusuario
            WHERE i.idinscripcion = ?
        ");
        $stmt->execute([$idinscripcion]);
        $datos = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$datos || !$datos['email']) {
            error_log("No se pudo enviar email de confirmaci&oacute;n: datos incompletos para inscripci&oacute;n #$idinscripcion");
            return false;
        }

        // Preparar datos para el email
        $datos_pago = [
            'campamento' => $datos['campamento_nombre'],
            'referencia' => $datos['referencia'] ?? 'N/A',
            'monto' => $monto_pagado,
            'saldo' => $saldo_pendiente
        ];

        // Enviar email
        require_once(__DIR__ . '/../../helpers/EmailHelper.php');
        $emailHelper = new EmailHelper();
        $resultado = $emailHelper->enviarConfirmacionPago(
            $datos['email'],
            $datos['usuario_nombre'],
            $datos_pago
        );

        if ($resultado) {
            error_log("Email de confirmaci&oacute;n enviado exitosamente a {$datos['email']} para inscripci&oacute;n #$idinscripcion");
        }

        return $resultado;

    } catch (Exception $e) {
        error_log("Error enviando email de confirmaci&oacute;n: " . $e->getMessage());
        return false;
    }
}

/**
 * Funci&oacute;n para agregar usuario al chat del campamento cuando paga
 */
function agregarUsuarioAChatCampamento($idinscripcion, $pdo, $controladorParticipante)
{
    try {
        // Obtener datos de la inscripci&oacute;n y verificar que est&eacute; pagada
        $stmt = $pdo->prepare("
            SELECT i.idactividad, i.idusuario, i.estado_pago, u.nombre, u.distrito_id
            FROM inscripcion i
            INNER JOIN usuario u ON i.idusuario = u.idusuario
            WHERE i.idinscripcion = ?
        ");
        $stmt->execute([$idinscripcion]);
        $inscripcion = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$inscripcion) {
            error_log("CHAT: No se encontr&oacute; inscripci&oacute;n #$idinscripcion");
            return false;
        }

        // Verificar que el pago est&eacute; confirmado
        $estado_pago = $inscripcion['estado_pago'];
        if (!in_array($estado_pago, ['validado', 'pagado'])) {
            error_log("CHAT: Inscripci&oacute;n #$idinscripcion no est&aacute; confirmada (estado: $estado_pago)");
            return false;
        }

        $idactividad = $inscripcion['idactividad'];
        $idusuario = $inscripcion['idusuario'];
        $nombre_usuario = $inscripcion['nombre'];
        $iddistrito_usuario = $inscripcion['distrito_id'];

        error_log("CHAT: Procesando usuario #$idusuario ($nombre_usuario) - Distrito #$iddistrito_usuario - Actividad #$idactividad");

        if (!$iddistrito_usuario) {
            error_log("CHAT ERROR: Usuario #$idusuario no tiene distrito asignado");
            return false;
        }

        // Buscar conversaci&oacute;n de la actividad (campamento o convenci&oacute;n) para el distrito del usuario
        $stmt_conv = $pdo->prepare("
            SELECT c.idconversacion, c.titulo, c.tipo
            FROM conversaciones c
            WHERE c.tipo IN ('campamento', 'convencion') 
            AND c.idactividad = ? 
            AND c.iddistrito = ?
            AND c.estado IN ('activa', 'abierto')
            LIMIT 1
        ");
        $stmt_conv->execute([$idactividad, $iddistrito_usuario]);
        $conversacion = $stmt_conv->fetch(PDO::FETCH_ASSOC);

        if ($conversacion) {
            $idconversacion = $conversacion['idconversacion'];
            $titulo_chat = $conversacion['titulo'];

            error_log("CHAT: Encontrado chat '$titulo_chat' (ID: $idconversacion)");

            // Verificar si el usuario ya est&aacute; en el chat
            $stmt_check = $pdo->prepare("
                SELECT COUNT(*) 
                FROM participantes_conversacion 
                WHERE idconversacion = ? AND idusuario = ?
            ");
            $stmt_check->execute([$idconversacion, $idusuario]);

            if ($stmt_check->fetchColumn() == 0) {
                // Agregar usuario al chat de su distrito
                error_log("CHAT: Agregando usuario #$idusuario al chat #$idconversacion");

                $stmt_insert = $pdo->prepare("
                    INSERT INTO participantes_conversacion (idconversacion, idusuario, fecha_union)
                    VALUES (?, ?, NOW())
                ");
                $resultado = $stmt_insert->execute([$idconversacion, $idusuario]);

                if ($resultado) {
                    error_log("CHAT SUCCESS: Usuario #$idusuario ($nombre_usuario) agregado exitosamente al chat '$titulo_chat'");
                } else {
                    error_log("CHAT ERROR: Fallo al insertar usuario #$idusuario en chat #$idconversacion");
                }

                return $resultado;
            } else {
                error_log("CHAT: Usuario #$idusuario ya est&aacute; en el chat #$idconversacion");
                return true;
            }
        } else {
            // Si no existe el chat, intentar crearlo
            error_log("CHAT: No existe chat para distrito #$iddistrito_usuario y actividad #$idactividad - Intentando crear");

            // Obtener nombre de la actividad y distrito
            $stmt_nombres = $pdo->prepare("
                SELECT a.nombre as actividad_nombre, d.nombre as distrito_nombre
                FROM actividad a, distrito d
                WHERE a.idactividad = ? AND d.iddistrito = ?
            ");
            $stmt_nombres->execute([$idactividad, $iddistrito_usuario]);
            $nombres = $stmt_nombres->fetch(PDO::FETCH_ASSOC);

            if ($nombres) {
                $titulo = "Chat " . $nombres['distrito_nombre'] . " - " . $nombres['actividad_nombre'];

                // Crear la conversaci&oacute;n
                $stmt_crear = $pdo->prepare("
                    INSERT INTO conversaciones (titulo, tipo, idactividad, iddistrito, estado, fecha_creacion, fecha_actualizacion)
                    VALUES (?, 'campamento', ?, ?, 'activa', NOW(), NOW())
                ");
                $stmt_crear->execute([$titulo, $idactividad, $iddistrito_usuario]);
                $nueva_conversacion_id = $pdo->lastInsertId();

                error_log("CHAT: Creado nuevo chat #$nueva_conversacion_id - '$titulo'");

                // Agregar al usuario como primer participante
                $stmt_insert = $pdo->prepare("
                    INSERT INTO participantes_conversacion (idconversacion, idusuario, fecha_union)
                    VALUES (?, ?, NOW())
                ");
                $resultado = $stmt_insert->execute([$nueva_conversacion_id, $idusuario]);

                error_log("CHAT: Usuario #$idusuario agregado al nuevo chat #$nueva_conversacion_id");

                return $resultado;
            }
        }

        return true;
    } catch (Exception $e) {
        error_log("CHAT ERROR: " . $e->getMessage());
        error_log("CHAT ERROR Stack: " . $e->getTraceAsString());
        return false;
    }
}

include 'footer.php'; ?>