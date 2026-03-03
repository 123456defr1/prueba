<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

// Verificar autenticación
if (!isset($_SESSION['usuario'])) {
    echo json_encode(['success' => false, 'error' => 'No autenticado']);
    exit();
}

$usuario_id = $_SESSION['usuario']['idusuario'];
$rol_id = $_SESSION['usuario']['idrol'];
$pdo = getConnection();

$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'obtener_conversaciones':
            obtenerConversaciones($pdo, $usuario_id);
            break;

        case 'obtener_mensajes':
            $idconversacion = $_GET['idconversacion'] ?? 0;
            obtenerMensajes($pdo, $idconversacion, $usuario_id);
            break;

        case 'obtener_nuevos_mensajes':
            $idconversacion = $_GET['idconversacion'] ?? 0;
            $desde_id = $_GET['desde_id'] ?? 0;
            obtenerNuevosMensajes($pdo, $idconversacion, $usuario_id, $desde_id);
            break;

        case 'enviar_mensaje':
            $idconversacion = $_POST['idconversacion'] ?? 0;
            $mensaje = $_POST['mensaje'] ?? '';
            enviarMensaje($pdo, $idconversacion, $usuario_id, $mensaje);
            break;

        case 'marcar_leido':
            $idconversacion = $_POST['idconversacion'] ?? 0;
            marcarLeido($pdo, $idconversacion, $usuario_id);
            break;

        case 'buscar_conversaciones':
            $termino = $_GET['termino'] ?? '';
            buscarConversaciones($pdo, $usuario_id, $termino);
            break;

        case 'actualizar_typing':
            $idconversacion = $_POST['idconversacion'] ?? 0;
            $typing = $_POST['typing'] ?? false;
            actualizarTyping($pdo, $idconversacion, $usuario_id, $typing);
            break;

        default:
            echo json_encode(['success' => false, 'error' => 'Acción no válida']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

function obtenerConversaciones($pdo, $usuario_id)
{
    $stmt = $pdo->prepare("
        SELECT 
            c.idconversacion,
            c.titulo,
            c.tipo,
            c.estado,
            c.fecha_actualizacion,
            c.idactividad,
            c.iddistrito,
            a.nombre as nombre_actividad,
            d.nombre as nombre_distrito,
            (SELECT COUNT(*) FROM mensajes_conversacion WHERE idconversacion = c.idconversacion) as total_mensajes,
            (SELECT mensaje FROM mensajes_conversacion WHERE idconversacion = c.idconversacion ORDER BY fecha_envio DESC LIMIT 1) as ultimo_mensaje,
            (SELECT fecha_envio FROM mensajes_conversacion WHERE idconversacion = c.idconversacion ORDER BY fecha_envio DESC LIMIT 1) as fecha_ultimo_mensaje,
            (SELECT nombre FROM usuario u INNER JOIN mensajes_conversacion m ON u.idusuario = m.idusuario WHERE m.idconversacion = c.idconversacion ORDER BY m.fecha_envio DESC LIMIT 1) as ultimo_emisor
        FROM conversaciones c
        INNER JOIN participantes_conversacion p ON c.idconversacion = p.idconversacion
        LEFT JOIN actividad a ON c.idactividad = a.idactividad
        LEFT JOIN distrito d ON c.iddistrito = d.iddistrito
        WHERE p.idusuario = ?
        ORDER BY COALESCE((SELECT MAX(fecha_envio) FROM mensajes_conversacion WHERE idconversacion = c.idconversacion), c.fecha_actualizacion) DESC
    ");
    $stmt->execute([$usuario_id]);
    $conversaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'conversaciones' => $conversaciones
    ]);
}

function obtenerMensajes($pdo, $idconversacion, $usuario_id)
{
    // Verificar acceso
    $stmt = $pdo->prepare("SELECT COUNT(*) as ok FROM participantes_conversacion WHERE idconversacion = ? AND idusuario = ?");
    $stmt->execute([$idconversacion, $usuario_id]);
    if ($stmt->fetch()['ok'] == 0) {
        echo json_encode(['success' => false, 'error' => 'Sin acceso']);
        return;
    }

    $stmt = $pdo->prepare("
        SELECT 
            m.idmensaje,
            m.mensaje,
            m.fecha_envio,
            m.idusuario as emisor_id,
            u.nombre as emisor_nombre
        FROM mensajes_conversacion m
        INNER JOIN usuario u ON m.idusuario = u.idusuario
        WHERE m.idconversacion = ?
        ORDER BY m.fecha_envio ASC
    ");
    $stmt->execute([$idconversacion]);
    $mensajes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'mensajes' => $mensajes
    ]);
}

function obtenerNuevosMensajes($pdo, $idconversacion, $usuario_id, $desde_id)
{
    // Verificar acceso
    $stmt = $pdo->prepare("SELECT COUNT(*) as ok FROM participantes_conversacion WHERE idconversacion = ? AND idusuario = ?");
    $stmt->execute([$idconversacion, $usuario_id]);
    if ($stmt->fetch()['ok'] == 0) {
        echo json_encode(['success' => false, 'error' => 'Sin acceso']);
        return;
    }

    $stmt = $pdo->prepare("
        SELECT 
            m.idmensaje,
            m.mensaje,
            m.fecha_envio,
            m.idusuario as emisor_id,
            u.nombre as emisor_nombre
        FROM mensajes_conversacion m
        INNER JOIN usuario u ON m.idusuario = u.idusuario
        WHERE m.idconversacion = ? AND m.idmensaje > ?
        ORDER BY m.fecha_envio ASC
    ");
    $stmt->execute([$idconversacion, $desde_id]);
    $mensajes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'mensajes' => $mensajes
    ]);
}

function enviarMensaje($pdo, $idconversacion, $usuario_id, $mensaje)
{
    if (empty(trim($mensaje))) {
        echo json_encode(['success' => false, 'error' => 'Mensaje vacío']);
        return;
    }

    // Verificar acceso
    $stmt = $pdo->prepare("SELECT COUNT(*) as ok FROM participantes_conversacion WHERE idconversacion = ? AND idusuario = ?");
    $stmt->execute([$idconversacion, $usuario_id]);
    if ($stmt->fetch()['ok'] == 0) {
        echo json_encode(['success' => false, 'error' => 'Sin acceso']);
        return;
    }

    // Insertar mensaje
    $stmt = $pdo->prepare("
        INSERT INTO mensajes_conversacion (idconversacion, idusuario, mensaje, fecha_envio)
        VALUES (?, ?, ?, NOW())
    ");
    $stmt->execute([$idconversacion, $usuario_id, $mensaje]);

    $idmensaje = $pdo->lastInsertId();

    // Actualizar fecha de la conversación
    $stmt = $pdo->prepare("UPDATE conversaciones SET fecha_actualizacion = NOW() WHERE idconversacion = ?");
    $stmt->execute([$idconversacion]);

    echo json_encode([
        'success' => true,
        'idmensaje' => $idmensaje
    ]);
}

function marcarLeido($pdo, $idconversacion, $usuario_id)
{
    // Por ahora solo confirmamos
    echo json_encode(['success' => true]);
}

function buscarConversaciones($pdo, $usuario_id, $termino)
{
    $termino = '%' . $termino . '%';

    $stmt = $pdo->prepare("
        SELECT 
            c.idconversacion,
            c.titulo,
            c.tipo,
            c.estado,
            c.fecha_actualizacion,
            (SELECT COUNT(*) FROM mensajes_conversacion WHERE idconversacion = c.idconversacion) as total_mensajes,
            (SELECT mensaje FROM mensajes_conversacion WHERE idconversacion = c.idconversacion ORDER BY fecha_envio DESC LIMIT 1) as ultimo_mensaje,
            (SELECT fecha_envio FROM mensajes_conversacion WHERE idconversacion = c.idconversacion ORDER BY fecha_envio DESC LIMIT 1) as fecha_ultimo_mensaje
        FROM conversaciones c
        INNER JOIN participantes_conversacion p ON c.idconversacion = p.idconversacion
        WHERE p.idusuario = ? AND c.titulo LIKE ?
        ORDER BY c.fecha_actualizacion DESC
    ");
    $stmt->execute([$usuario_id, $termino]);
    $conversaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'conversaciones' => $conversaciones
    ]);
}

function actualizarTyping($pdo, $idconversacion, $usuario_id, $typing)
{
    // Por ahora solo confirmamos (se puede implementar con tabla temporal o caché)
    echo json_encode(['success' => true]);
}
