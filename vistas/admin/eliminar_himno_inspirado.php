<?php
session_start();
include_once(__DIR__ . "/../../controladores/controladorusuario.php");

// Verificar sesión y permisos
$usuario = verificarSesion();
verificarRol(['4']); // Solo admins

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $id_pad = str_pad($id, 3, '0', STR_PAD_LEFT);
    
    $json_dir = __DIR__ . '/../../vistas/himnos_inspirados/';
    $json_file = $json_dir . $id_pad . '.json';
    
    // Verificar si existe el archivo JSON
    if (file_exists($json_file)) {
        // Leer contenido para ver si tiene audio adjunto
        $contenido = json_decode(file_get_contents($json_file), true);
        
        // Eliminar archivo de audio si existe
        if (isset($contenido['audio']) && !empty($contenido['audio'])) {
            $audio_path = __DIR__ . '/../../' . $contenido['audio'];
            if (file_exists($audio_path)) {
                unlink($audio_path);
            }
        }
        
        // Eliminar archivo JSON
        if (unlink($json_file)) {
            // Éxito
            header("Location: ../../index.php?url=listar_himnario_inspirado&msg=Himno eliminado correctamente&type=success");
        } else {
            // Error al borrar
            header("Location: ../../index.php?url=listar_himnario_inspirado&msg=Error al eliminar el archivo&type=danger");
        }
    } else {
        // No existe
        header("Location: ../../index.php?url=listar_himnario_inspirado&msg=El himno no existe&type=warning");
    }
} else {
    // ID no proporcionado
    header("Location: ../../index.php?url=listar_himnario_inspirado");
}
exit;
?>
