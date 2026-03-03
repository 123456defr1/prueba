<?php
ini_set('default_charset', 'UTF-8');
header('Content-Type: text/html; charset=UTF-8');
ob_start();

$url = isset($_GET['url']) ? rtrim($_GET['url'], "/") : "inicio";

// SANITIZACIÓN: Prevenir LFI / Directory Traversal
$url = preg_replace('/[^a-zA-Z0-9\/\-_]/', '', $url);
$url = str_replace('..', '', $url); // Eliminar intentos de subir de directorio
$archivo = "vistas/visitas/" . $url . ".php";

// Incluir configuración global
require_once 'config/config.php';


// Verificar si es una ruta de la sección distrital
if (strpos($url, 'distrital/') === 0) {
    $archivo = "vistas/" . $url . ".php";

    // Verificar si el archivo existe
    if (!file_exists($archivo)) {
        // Si no existe, intentar sin el prefijo distrital/
        $archivo_alternativo = "vistas/" . substr($url, 9) . ".php";
        if (file_exists($archivo_alternativo)) {
            $archivo = $archivo_alternativo;
        } else {
            header("HTTP/1.0 404 Not Found");
            include '404.php';
            exit();
        }
    }

    // Incluir header específico de distrital
    include "vistas/distrital/header.php";
    include $archivo;
    include "vistas/distrital/footer.php";
} else {
    // Ruta normal para visitas
    if (!file_exists($archivo)) {
        header("HTTP/1.0 404 Not Found");
        include '404.php';
        exit();
    }

    include "vistas/visitas/header.php";
    include $archivo;
    include "vistas/visitas/footer.php";
}

ob_end_flush();
?>

