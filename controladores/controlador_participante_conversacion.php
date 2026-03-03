<?php
require_once(__DIR__ . "/../MODELO/modelo_participante_conversacion.php");

class controlador_participante_conversacion
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new ModeloParticipanteConversacion();
    }

    /**
     * Agregar participante a conversación
     */
    public function agregar($idconversacion, $idusuario)
    {
        try {
            return $this->modelo->agregarParticipante($idconversacion, $idusuario);
        } catch (Exception $e) {
            error_log("Error en agregar participante: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Quitar participante de conversación
     */
    public function quitar($id)
    {
        try {
            return $this->modelo->quitarParticipante($id);
        } catch (Exception $e) {
            error_log("Error en quitar participante: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Listar participantes de una conversación
     */
    public function listar($idconversacion)
    {
        try {
            return $this->modelo->listarParticipantes($idconversacion);
        } catch (Exception $e) {
            error_log("Error en listar participantes: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Verificar si un usuario es participante
     */
    public function esParticipante($idconversacion, $idusuario)
    {
        try {
            return $this->modelo->esParticipante($idconversacion, $idusuario);
        } catch (Exception $e) {
            error_log("Error en esParticipante: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Listar conversaciones de un usuario
     */
    public function listarConversacionesUsuario($idusuario)
    {
        try {
            return $this->modelo->listarConversacionesUsuario($idusuario);
        } catch (Exception $e) {
            error_log("Error en listarConversacionesUsuario: " . $e->getMessage());
            return [];
        }
    }
}
?>