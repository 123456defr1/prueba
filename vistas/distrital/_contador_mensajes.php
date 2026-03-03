<?php

if (isset($_SESSION['usuario']['idusuario'])) {
    include_once(__DIR__ . "/../../controladores/ControladorMensajes.php");
    include_once(__DIR__ . "/../../controladores/ControladorNotificaciones.php");
    include_once(__DIR__ . "/../../controladores/ControladorDashboard.php");

    try {
        $controladorMensajes = new ControladorMensajes();
        $controladorNotif = new ControladorNotificaciones();
        $controladorDashboard = new ControladorDashboard();

        $idusuario = $_SESSION['usuario']['idusuario'];

        // Obtener contador de mensajes no leídos
        $mensajes_nuevos = $controladorMensajes->contarNoLeidos($idusuario);

        // Obtener contador de notificaciones no leídas
        $notificaciones_nuevas = $controladorNotif->contarNoLeidas($idusuario);

        // Obtener contador de pagos pendientes usando el controlador (MVC)
        $pagos_pendientes = 0;
        if (isset($_SESSION['usuario']['distrito_id'])) {
            $distrito_id = $_SESSION['usuario']['distrito_id'];
            $estadisticas = $controladorDashboard->obtenerEstadisticasDistrito($distrito_id);
            $pagos_pendientes = $estadisticas['pagos_pendientes'] ?? 0;
        }

    } catch (Exception $e) {
        // Si hay error, establecer valores por defecto
        $mensajes_nuevos = 0;
        $notificaciones_nuevas = 0;
        $pagos_pendientes = 0;
    }
} else {
    $mensajes_nuevos = 0;
    $notificaciones_nuevas = 0;
    $pagos_pendientes = 0;
}
?>