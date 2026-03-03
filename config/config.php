<?php
// Constantes globales
// Detección automática de la URL base
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];

// Normalizar rutas para asegurar compatibilidad Windows/Linux
$projectDir = str_replace('\\', '/', dirname(__DIR__)); // Directorio raíz del proyecto
$docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']); // Directorio raíz del servidor

// Calcular la ruta relativa desde el DOCUMENT_ROOT
$baseDir = str_replace($docRoot, '', $projectDir);

// Asegurar que siempre inicie con / y termine con /
// Si está en la raíz, $baseDir será vacío o /, así que solo aseguramos el slash final
define('BASE_URL', rtrim($baseDir, '/') . '/');
?>
