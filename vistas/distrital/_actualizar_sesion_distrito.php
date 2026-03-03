<?php
/**
 * Script para actualizar la sesión con información del distrito y departamento
 * Se ejecuta automáticamente al cargar cualquier página después del fix
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Solo ejecutar si el usuario está autenticado
if (isset($_SESSION['usuario']['idusuario'])) {
    require_once(__DIR__ . '/../../controladores/controladorusuario.php');
    $controladorUsuario = new ControladorUsuario();
    $usuario_completo = $controladorUsuario->getUsuarioPorId($_SESSION['usuario']['idusuario']);

    if ($usuario_completo) {
        // Actualizar sesión con datos completos
        $_SESSION['usuario']['distrito_nombre'] = $usuario_completo['distrito_nombre'] ?? 'Sin distrito';
        $_SESSION['usuario']['departamento_nombre'] = $usuario_completo['departamento_nombre'] ?? '';

        // Mensaje de debug (opcional, se puede comentar en producción)
        error_log("Sesión actualizada - Distrito: " . ($_SESSION['usuario']['distrito_nombre'] ?? 'N/A') .
            ", Departamento: " . ($_SESSION['usuario']['departamento_nombre'] ?? 'N/A'));
    }
}
?>