<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'nacional') {
    header('Location: ../../index.php');
    exit;
}

include_once("../../controladores/controlador_galeria_multimedia.php");

if (!isset($_GET['id']) || !isset($_GET['idactividad'])) {
    header('Location: subir_galeria.php');
    exit;
}

$controlador = new Controlador_Galeria_Multimedia();
$resultado = $controlador->eliminarMultimedia($_GET['id'], $_SESSION['usuario']['idusuario'] ?? null);

if ($resultado['success']) {
    header('Location: subir_galeria.php?idactividad=' . $_GET['idactividad'] . '&eliminado=1');
} else {
    header('Location: subir_galeria.php?idactividad=' . $_GET['idactividad'] . '&error=1');
}
exit;
?>
