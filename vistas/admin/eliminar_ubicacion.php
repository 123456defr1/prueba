<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../controladores/Controlador_Mapa.php';

// Obtener ID
$id = $_GET['id'] ?? null;
if (!$id) {
    $_SESSION['mensaje_error'] = 'ID de ubicación no válido';
    header('Location: index.php?url=gestionar_mapa');
    exit;
}

// Eliminar ubicación
$controlador = new Controlador_Mapa();
$controlador->eliminar($id);
