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

$idconversacion = $_POST['idconversacion'] ?? 0;
$mensaje = $_POST['mensaje'] ?? '';
$usuario_id = $_SESSION['usuario']['idusuario'];

if (!$idconversacion || empty($mensaje)) {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
    exit;
}

$resultado = enviarMensajeConversacion($idconversacion, $usuario_id, $mensaje);

if ($resultado['status'] === 'success') {
    echo json_encode([
        'success' => true,
        'mensaje' => $mensaje,
        'fecha' => date('H:i')
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => $resultado['message']
    ]);
}
