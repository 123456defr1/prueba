<?php
require_once(__DIR__ . "/../MODELO/modelo_directiva.php");

class controlador_directiva
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new modelo_directiva();
    }

    /**
     * Crear miembro de directiva
     */
    public function crear($idpersona, $iddepartamento, $cargo, $fecha_inicio, $fecha_fin = null)
    {
        try {
            return $this->modelo->crearDirectiva($idpersona, $iddepartamento, $cargo, $fecha_inicio, $fecha_fin);
        } catch (Exception $e) {
            error_log("Error en crear directiva: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener directiva por ID
     */
    public function obtener($iddirectiva)
    {
        try {
            return $this->modelo->obtenerDirectiva($iddirectiva);
        } catch (Exception $e) {
            error_log("Error en obtener directiva: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Listar toda la directiva o filtrada por departamento
     */
    public function listar($iddepartamento = null)
    {
        try {
            return $this->modelo->listarDirectiva($iddepartamento);
        } catch (Exception $e) {
            error_log("Error en listar directiva: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Listar directiva activa
     */
    public function listarActivos($iddepartamento = null)
    {
        try {
            return $this->modelo->listarDirectivaActiva($iddepartamento);
        } catch (Exception $e) {
            error_log("Error en listarActivos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Actualizar directiva
     */
    public function actualizar($iddirectiva, $datos)
    {
        try {
            return $this->modelo->actualizarDirectiva(
                $iddirectiva,
                $datos['cargo'] ?? null,
                $datos['fecha_inicio'] ?? null,
                $datos['fecha_fin'] ?? null
            );
        } catch (Exception $e) {
            error_log("Error en actualizar directiva: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Desactivar directiva
     */
    public function desactivar($iddirectiva)
    {
        try {
            return $this->modelo->desactivarDirectiva($iddirectiva);
        } catch (Exception $e) {
            error_log("Error en desactivar directiva: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener directiva por persona y departamento
     */
    public function obtenerPorPersona($idpersona, $iddepartamento)
    {
        try {
            return $this->modelo->obtenerDirectivaPorPersona($idpersona, $iddepartamento);
        } catch (Exception $e) {
            error_log("Error en obtenerPorPersona: " . $e->getMessage());
            return null;
        }
    }
}
?>