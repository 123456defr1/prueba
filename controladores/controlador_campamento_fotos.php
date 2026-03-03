<?php
require_once(__DIR__ . "/../MODELO/modelo_campamento_fotos.php");

class controlador_campamento_fotos
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new modelo_campamento_fotos();
    }

    /**
     * Subir foto del campamento
     */
    public function subirFoto($idcampamento, $ruta_imagen, $descripcion = null, $creadopor)
    {
        try {
            return $this->modelo->subirFoto($idcampamento, $ruta_imagen, $descripcion, $creadopor);
        } catch (Exception $e) {
            error_log("Error en sub irFoto: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Listar fotos del campamento
     */
    public function listarFotos($idcampamento)
    {
        try {
            return $this->modelo->listarFotosCampamento($idcampamento);
        } catch (Exception $e) {
            error_log("Error en listarFotos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener foto por ID
     */
    public function obtenerFoto($idfoto)
    {
        try {
            return $this->modelo->obtenerFoto($idfoto);
        } catch (Exception $e) {
            error_log("Error en obtenerFoto: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Eliminar foto
     */
    public function eliminarFoto($idfoto)
    {
        try {
            return $this->modelo->eliminarFoto($idfoto);
        } catch (Exception $e) {
            error_log("Error en eliminarFoto: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar descripción de foto
     */
    public function actualizarDescripcion($idfoto, $descripcion)
    {
        try {
            return $this->modelo->actualizarDescripcion($idfoto, $descripcion);
        } catch (Exception $e) {
            error_log("Error en actualizarDescripcion: " . $e->getMessage());
            return false;
        }
    }
}
?>