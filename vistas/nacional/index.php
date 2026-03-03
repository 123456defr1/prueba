<?php
// Iniciar buffer de salida para evitar errores de cabeceras
ob_start();

include_once(__DIR__ . "/../../controladores/controladorusuario.php");
$usuario = verificarSesion();
verificarRol([1]); // Nacional

$url = isset($_GET['url']) ? basename(rtrim($_GET['url'], "/")) : "dashboardnacional";

$archivo = __DIR__ . "/" . $url . ".php";

if (!file_exists($archivo)) {
    // Evitar bucle infinito - mostrar 404 en lugar de redirigir
    echo "<h1>Página no encontrada</h1>";
    echo "<p>El archivo solicitado no existe: " . htmlspecialchars($url) . "</p>";
    echo '<a href="index.php">Volver al inicio</a>';
    exit();
}
include __DIR__ . "/header.php";
include $archivo;
include __DIR__ . "/footer.php";
?>