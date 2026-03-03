<?php
require_once(__DIR__ . '/../modelos/modelo_galeria.php');

class controlador_galeria {
    public $modelo;
    
    public function __construct() {
        $this->modelo = new modelo_galeria();
    }
}

// Clase del modelo que será utilizada por el controlador
class modelo_galeria {
    public function obtenerPorCampamento($idCampamento) {
        // Aquí iría la lógica para obtener las imágenes de la galería
        // Por ahora, retornamos un array vacío
        return [];
    }
}
?>
