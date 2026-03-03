<?php
// Incluir controladores PRIMERO (sin salida)
include_once(__DIR__ . "/../../controladores/controladorusuario.php");

// Verificar autenticaci&oacute;n (sin salida)
session_status() === PHP_SESSION_NONE && session_start();
$usuario = verificarSesion();
verificarRol(['3']); // Usuario registrado

// Redirigir al himnario principal ANTES de incluir header (que genera HTML)
header('Location: ../visitas/HimnarioInspirado.php');
exit;
?>