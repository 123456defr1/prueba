<?php
require_once(__DIR__ . "/../MODELO/modelo_rol.php");

class controlador_rol
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new modelo_rol();
    }

    /**
     * Listar todos los roles
     */
    public function listar()
    {
        try {
            return $this->modelo->listarRoles();
        } catch (Exception $e) {
            error_log("Error en listar roles: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener rol por ID
     */
    public function obtener($idrol)
    {
        try {
            return $this->modelo->obtenerRol($idrol);
        } catch (Exception $e) {
            error_log("Error en obtener rol: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Crear nuevo rol
     */
    public function crear($nombre)
    {
        try {
            return $this->modelo->crearRol($nombre);
        } catch (Exception $e) {
            error_log("Error en crear rol: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar rol
     */
    public function actualizar($idrol, $nombre)
    {
        try {
            return $this->modelo->actualizarRol($idrol, $nombre);
        } catch (Exception $e) {
            error_log("Error en actualizar rol: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar rol
     */
    public function eliminar($idrol)
    {
        try {
            return $this->modelo->eliminarRol($idrol);
        } catch (Exception $e) {
            error_log("Error en eliminar rol: " . $e->getMessage());
            return false;
        }
    }
}
?>