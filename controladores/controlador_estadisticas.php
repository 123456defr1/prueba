<?php
require_once(__DIR__ . "/../MODELO/modeloEstadisticas.php");

class controlador_estadisticas
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new modeloEstadisticas();
    }

    /**
     * Obtener contadores generales del sistema
     */
    public function obtenerContadores()
    {
        try {
            return $this->modelo->contar();
        } catch (Exception $e) {
            error_log("Error en obtenerContadores: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener eventos próximos
     */
    public function obtenerEventosProximos()
    {
        try {
            return $this->modelo->EVENTOSPRÓXIMOS();
        } catch (Exception $e) {
            error_log("Error en obtenerEventosProximos: " . $e->getMessage());
            return [];
        }
    }
}
?>