<?php
include_once(__DIR__ . "/../../controladores/controlador_evento.php");
$controlador = new controlador_evento();

$evento = $controlador->getEventoPorId($_GET['id']);

if ($evento && !empty($evento['foto'])) {
    // CORRECCIÓN: Ruta basada en web root
    // CORRECCIÓN: Ruta física basada en __DIR__ y eliminando '/iglesia/' del path relativo si existe
    $pathRelativo = str_replace('/iglesia/', '', $evento['foto']);
    // $pathRelativo debería ser 'vistas/Imagenes/...'
    // Desde vistas/admin/eliminar_evento.php, subimos a 'vistas' (..) y luego concatenamos
    // Pero si $pathRelativo empieza con 'vistas/', entonces __DIR__ . '/../../' apunta a root/iglesia
    // __DIR__ es .../vistas/admin
    // __DIR__ . '/../' es .../vistas
    // __DIR__ . '/../../' es .../iglesia (root)
    $rutaImagen = __DIR__ . "/../../" . $pathRelativo;
    
    if (file_exists($rutaImagen)) {
        unlink($rutaImagen);
    }
}


$controlador->eliminarEvento($_GET['id']);

header("Location: index.php?url=todos_evetos");
?>