<?php
require_once(__DIR__ . "/../MODELO/modelo_grupos_campamento.php");
require_once(__DIR__ . "/../MODELO/modelo_personas_grupos.php");

class controlador_grupos
{
    private $modeloGrupos;
    private $modeloPersonasGrupos;

    public function __construct()
    {
        $this->modeloGrupos = new modelo_grupos_campamento();
        $this->modeloPersonasGrupos = new modelo_personas_grupos();
    }

    /**
     * Crear nuevo grupo
     */
    public function crearGrupo($idactividad, $nombre, $lider_persona_id = null)
    {
        try {
            return $this->modeloGrupos->crearGrupo($idactividad, $nombre, $lider_persona_id);
        } catch (Exception $e) {
            error_log("Error en crearGrupo: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar grupo
     */
    public function actualizarGrupo($idgrupo_evento, $nombre, $lider_persona_id = null)
    {
        try {
            return $this->modeloGrupos->actualizarGrupo($idgrupo_evento, $nombre, $lider_persona_id);
        } catch (Exception $e) {
            error_log("Error en actualizarGrupo: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener grupo
     */
    public function obtenerGrupo($idgrupo_evento)
    {
        try {
            return $this->modeloGrupos->obtenerGrupo($idgrupo_evento);
        } catch (Exception $e) {
            error_log("Error en obtenerGrupo: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Listar grupos de campamento
     */
    public function listarGrupos($idactividad)
    {
        try {
            return $this->modeloGrupos->listarGruposCampamento($idactividad);
        } catch (Exception $e) {
            error_log("Error en listarGrupos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Eliminar grupo
     */
    public function eliminarGrupo($idgrupo_evento)
    {
        try {
            return $this->modeloGrupos->eliminarGrupo($idgrupo_evento);
        } catch (Exception $e) {
            error_log("Error en eliminarGrupo: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Asignar persona a grupo
     */
    public function asignarPersona($idgrupo, $idpersona)
    {
        try {
            return $this->modeloPersonasGrupos->asignarPersona($idgrupo, $idpersona);
        } catch (Exception $e) {
            error_log("Error en asignarPersona: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Remover persona de grupo
     */
    public function removerPersona($idgrupo, $idpersona)
    {
        try {
            return $this->modeloPersonasGrupos->removerPersona($idgrupo, $idpersona);
        } catch (Exception $e) {
            error_log("Error en removerPersona: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener personas del grupo
     */
    public function obtenerPersonasGrupo($idgrupo)
    {
        try {
            return $this->modeloPersonasGrupos->obtenerPersonasGrupo($idgrupo);
        } catch (Exception $e) {
            error_log("Error en obtenerPersonasGrupo: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Reasignar persona a otro grupo
     */
    public function reasignarPersona($idpersona, $nuevo_idgrupo, $idcampamento)
    {
        try {
            return $this->modeloPersonasGrupos->reasignarPersona($idpersona, $nuevo_idgrupo, $idcampamento);
        } catch (Exception $e) {
            error_log("Error en reasignarPersona: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Contar personas por grupo
     */
    public function contarPersonasPorGrupo($idcampamento)
    {
        try {
            return $this->modeloPersonasGrupos->contarPersonasPorGrupo($idcampamento);
        } catch (Exception $e) {
            error_log("Error en contarPersonasPorGrupo: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener grupos con sus miembros
     */
    public function obtenerGruposConMiembros($idactividad)
    {
        try {
            return $this->modeloGrupos->obtenerGruposConMiembros($idactividad);
        } catch (Exception $e) {
            error_log("Error en obtenerGruposConMiembros: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener estadísticas de grupos
     */
    public function obtenerEstadisticasGrupos($idactividad)
    {
        try {
            return $this->modeloGrupos->obtenerEstadisticasGrupos($idactividad);
        } catch (Exception $e) {
            error_log("Error en obtenerEstadisticasGrupos: " . $e->getMessage());
            return [
                'total_grupos' => 0,
                'total_participantes' => 0,
                'promedio_miembros' => 0
            ];
        }
    }

    /**
     * Obtener grupo asignado por inscripción
     */
    public function obtenerGrupoPorInscripcion($idinscripcion)
    {
        try {
            return $this->modeloPersonasGrupos->obtenerGrupoPorInscripcion($idinscripcion);
        } catch (Exception $e) {
            error_log("Error en obtenerGrupoPorInscripcion: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Contar miembros de un grupo específico
     */
    public function contarMiembrosGrupo($idgrupo)
    {
        try {
            $personas = $this->modeloPersonasGrupos->obtenerPersonasGrupo($idgrupo);
            return is_array($personas) ? count($personas) : 0;
        } catch (Exception $e) {
            error_log("Error en contarMiembrosGrupo: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Verificar si una persona tiene grupo asignado en un campamento
     */
    public function verificarAsignacionGrupo($idpersona, $idactividad)
    {
        try {
            return $this->modeloPersonasGrupos->verificarAsignacionGrupo($idpersona, $idactividad);
        } catch (Exception $e) {
            error_log("Error en verificarAsignacionGrupo: " . $e->getMessage());
            return null;
        }
    }
}
?>