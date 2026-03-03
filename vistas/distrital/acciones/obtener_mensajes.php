<?php
session_start();
require_once '../../../controladores/ControladorConversaciones.php';

header('Content-Type: application/json');

if (!isset($_SESSION['usuario'])) {
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

$idconv = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$ultimo = isset($_GET['ultimo']) ? (int) $_GET['ultimo'] : 0;
$usuario_id = $_SESSION['usuario']['idusuario'];

if ($idconv <= 0) {
    echo json_encode(['mensajes' => []]);
    exit();
}

// Usar controlador para obtener mensajes
$controlador = new ControladorConversaciones();

// Verificar que el usuario es participante
if (!$controlador->esParticipante($idconv, $usuario_id)) {
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

// Obtener mensajes nuevos
$mensajes = $controlador->obtenerMensajesNuevos($idconv, $ultimo);

echo json_encode(['mensajes' => $mensajes]);

