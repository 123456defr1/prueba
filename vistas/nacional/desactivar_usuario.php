<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol nacional
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 1) {
    header("Location: ../../index.php");
    exit();
}

require_once(__DIR__ . '/../../controladores/controladorusuario.php');

$controlador = new controladorusuario();

$idUsuario = $_GET['id'] ?? null;
$accion = $_GET['accion'] ?? 'desactivar';

if (!$idUsuario) {
    header('Location: listar_usuarios.php');
    exit();
}

// Procesar acción
if ($accion === 'desactivar') {
    $resultado = $controlador->desactivar($idUsuario);
    $mensaje = $resultado ? 'Usuario desactivado exitosamente' : 'Error al desactivar usuario';
} else {
    $resultado = $controlador->activar($idUsuario);
    $mensaje = $resultado ? 'Usuario activado exitosamente' : 'Error al activar usuario';
}

$_SESSION['mensaje'] = ['tipo' => $resultado ? 'success' : 'danger', 'texto' => $mensaje];
header('Location: listar_usuarios.php');
exit();
?>