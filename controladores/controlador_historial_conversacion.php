<?php
require_once(__DIR__ . "/../MODELO/modelo_historial_conversacion.php");

class controlador_historial_conversacion
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new modelo_historial_conversacion();
    }

    /**
     * Registrar cambio de estado en conversación
     */
    public function registrarCambio($idconversacion, $estado_anterior, $nuevo_estado, $cambiado_por)
    {
        try {
            return $this->modelo->registrarCambio($idconversacion, $estado_anterior, $nuevo_estado, $cambiado_por);
        } catch (Exception $e) {
            error_log("Error en registrarCambio: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener historial de una conversación
     */
    public function obtenerHistorial($idconversacion)
    {
        try {
            return $this->modelo->obtenerHistorial($idconversacion);
        } catch (Exception $e) {
            error_log("Error en obtenerHistorial: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener último cambio de estado
     */
    public function obtenerUltimoCambio($idconversacion)
    {
        try {
            return $this->modelo->obtenerUltimoCambio($idconversacion);
        } catch (Exception $e) {
            error_log("Error en obtenerUltimoCambio: " . $e->getMessage());
            return null;
        }
    }
}
?>