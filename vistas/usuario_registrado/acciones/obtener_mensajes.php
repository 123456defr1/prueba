<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

if (!isset($_SESSION['usuario'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

require_once(__DIR__ . '/../../../controladores/ControladorMensajeConversacion.php');

$idconversacion = $_GET['id'] ?? 0;
$ultimoId = $_GET['ultimo'] ?? 0;
$usuario_id = $_SESSION['usuario']['idusuario'];

if (!$idconversacion) {
    echo json_encode(['mensajes' => []]);
    exit;
}

// Usar el controlador para obtener mensajes
$controlador = new ControladorMensajeConversacion();
$resultado = $controlador->obtenerMensajes($idconversacion, $usuario_id, 1, 50);

$nuevos = [];
if ($resultado['status'] === 'success') {
    $mensajes = $resultado['data'];
    // Los mensajes vienen ordenados DESC (más nuevos primero)
    // Los ordenamos ASC para procesarlos
    $mensajes = array_reverse($mensajes);

    foreach ($mensajes as $m) {
        if ($m['idmensaje_conversacion'] > $ultimoId) {
            $nuevos[] = [
                'id' => $m['idmensaje_conversacion'],
                'mensaje' => $m['mensaje'],
                'fecha_envio' => $m['fecha_envio'],
                'emisor' => $m['idusuario'],
                'emisor_nombre' => $m['nombre_emisor'] ?? 'Usuario'
            ];
        }
    }
}

echo json_encode(['mensajes' => $nuevos]);
