<?php
ob_start();
define('DESDE_INDEX', true);
include_once(__DIR__ . "/../../controladores/controladorusuario.php");
$usuario = verificarSesion();
verificarRol(['3']);

$url = isset($_GET['url']) ? basename(rtrim($_GET['url'], "/")) : "dashboard_usuario";

$archivo = __DIR__ . "/" . $url . ".php";

if (!file_exists($archivo)) {
    // Log the error for debugging
    error_log("Archivo no encontrado: " . $archivo);
    error_log("URL solicitada: " . $url);

    // Redirect to dashboard
    header("Location: index.php?url=dashboard_usuario");
    exit();
}
include __DIR__ . "/header.php";
include $archivo;
include __DIR__ . "/footer.php";
ob_end_flush();



?>