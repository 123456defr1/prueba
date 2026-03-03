<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'admin') {
    header('Location: ../../index.php');
    exit;
}

include_once(__DIR__ . "/../../controladores/controlador_galeria_multimedia.php");

if (!isset($_GET['id']) || !isset($_GET['idactividad'])) {
    header('Location: index.php?url=subir_galeria');
    exit;
}

$controlador = new Controlador_Galeria_Multimedia();
$resultado = $controlador->eliminarMultimedia($_GET['id'], $_SESSION['usuario']['idusuario'] ?? null);

if ($resultado['success']) {
    header('Location: index.php?url=subir_galeria&idactividad=' . $_GET['idactividad'] . '&eliminado=1');
} else {
    header('Location: index.php?url=subir_galeria&idactividad=' . $_GET['idactividad'] . '&error=1');
}
exit;
?>
