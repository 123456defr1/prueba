<?php
require_once(__DIR__ . "/../MODELO/modelo_codigos_pago.php");

class controlador_codigos_pago
{
    private $modeloCodigosPago;

    public function __construct()
    {
        $this->modeloCodigosPago = new modelo_codigos_pago();
    }

    /**
     * Generar un código de pago
     */
    public function generarCodigo($idcampamento, $generado_por)
    {
        try {
            return $this->modeloCodigosPago->generarCodigo($idcampamento, $generado_por);
        } catch (Exception $e) {
            error_log("Error en generarCodigo: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Generar múltiples códigos
     */
    public function generarCodigosLote($idcampamento, $cantidad, $generado_por)
    {
        try {
            return $this->modeloCodigosPago->generarCodigosLote($idcampamento, $cantidad, $generado_por);
        } catch (Exception $e) {
            error_log("Error en generarCodigosLote: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener código por ID
     */
    public function obtenerCodigo($idcodigo)
    {
        try {
            return $this->modeloCodigosPago->obtenerCodigo($idcodigo);
        } catch (Exception $e) {
            error_log("Error en obtenerCodigo: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Buscar código por string
     */
    public function buscarCodigo($codigo)
    {
        try {
            return $this->modeloCodigosPago->obtenerCodigoPorCodigo($codigo);
        } catch (Exception $e) {
            error_log("Error en buscarCodigo: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Marcar código como usado
     */
    public function marcarComoUsado($idcodigo, $idpersona)
    {
        try {
            return $this->modeloCodigosPago->marcarComoUsado($idcodigo, $idpersona);
        } catch (Exception $e) {
            error_log("Error en marcarComoUsado: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Listar códigos de campamento
     */
    public function listarCodigos($idcampamento, $usado = null)
    {
        try {
            return $this->modeloCodigosPago->listarCodigosCampamento($idcampamento, $usado);
        } catch (Exception $e) {
            error_log("Error en listarCodigos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Verificar disponibilidad de código
     */
    public function verificarDisponibilidad($codigo)
    {
        try {
            return $this->modeloCodigosPago->verificarCodigoDisponible($codigo);
        } catch (Exception $e) {
            error_log("Error en verificarDisponibilidad: " . $e->getMessage());
            return ['disponible' => false, 'mensaje' => 'Error al verificar'];
        }
    }
}