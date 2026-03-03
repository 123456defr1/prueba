<?php
/**
 * Controlador para gestión de grupos de campamento
 */

class ControladorGrupos
{
    private $modeloGrupos;
    private $modeloCampamento;

    public function __construct()
    {
        require_once(__DIR__ . '/../MODELO/modelo_grupos_campamento.php');
        require_once(__DIR__ . '/../MODELO/modelo_campamento.php');

        $this->modeloGrupos = new modelo_grupos_campamento();
        $this->modeloCampamento = new modelo_campamento();
    }

    /**
     * Obtener campamentos de un distrito
     */
    public function obtenerCampamentosDistrito($distrito_id)
    {
        try {
            return $this->modeloCampamento->listarcampamentos(['iddistrito' => $distrito_id]);
        } catch (Exception $e) {
            error_log("Error obteniendo campamentos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener grupos por campamento
     */
    public function obtenerGruposPorCampamento($campamento_id)
    {
        try {
            return $this->modeloGrupos->obtenerGruposPorCampamento($campamento_id);
        } catch (Exception $e) {
            error_log("Error obteniendo grupos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener integrantes de un grupo
     */
    public function obtenerIntegrantesGrupo($grupo_id)
    {
        try {
            return $this->modeloGrupos->obtenerIntegrantesGrupo($grupo_id);
        } catch (Exception $e) {
            error_log("Error obteniendo integrantes: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Crear nuevo grupo
     */
    public function crearGrupo($idactividad, $nombre, $lider_persona_id = null)
    {
        try {
            $datos = [
                'idactividad' => $idactividad,
                'nombre' => $nombre,
                'lider_persona_id' => $lider_persona_id
            ];

            $idgrupo = $this->modeloGrupos->crearGrupo($datos);

            if ($idgrupo) {
                return [
                    'success' => true,
                    'message' => 'Grupo creado exitosamente',
                    'idgrupo' => $idgrupo
                ];
            }

            return [
                'success' => false,
                'message' => 'Error al crear el grupo'
            ];
        } catch (Exception $e) {
            error_log("Error creando grupo: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Actualizar grupo
     */
    public function actualizarGrupo($idgrupo, $nombre, $lider_persona_id = null)
    {
        try {
            $datos = [
                'nombre' => $nombre,
                'lider_persona_id' => $lider_persona_id
            ];

            $resultado = $this->modeloGrupos->actualizarGrupo($idgrupo, $datos);

            if ($resultado) {
                return [
                    'success' => true,
                    'message' => 'Grupo actualizado exitosamente'
                ];
            }

            return [
                'success' => false,
                'message' => 'Error al actualizar el grupo'
            ];
        } catch (Exception $e) {
            error_log("Error actualizando grupo: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Eliminar grupo
     */
    public function eliminarGrupo($idgrupo)
    {
        try {
            $resultado = $this->modeloGrupos->eliminarGrupo($idgrupo);

            if ($resultado) {
                return [
                    'success' => true,
                    'message' => 'Grupo eliminado exitosamente'
                ];
            }

            return [
                'success' => false,
                'message' => 'Error al eliminar el grupo'
            ];
        } catch (Exception $e) {
            error_log("Error eliminando grupo: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Asignar persona a grupo
     */
    public function asignarPersonaAGrupo($idgrupo, $idpersona)
    {
        try {
            $resultado = $this->modeloGrupos->asignarIntegrante($idgrupo, $idpersona);

            if ($resultado) {
                return [
                    'success' => true,
                    'message' => 'Persona asignada exitosamente al grupo'
                ];
            }

            return [
                'success' => false,
                'message' => 'Error al asignar la persona al grupo'
            ];
        } catch (Exception $e) {
            error_log("Error asignando persona: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Remover persona de grupo
     */
    public function removerPersonaDeGrupo($idgrupo, $idpersona)
    {
        try {
            $resultado = $this->modeloGrupos->removerIntegrante($idgrupo, $idpersona);

            if ($resultado) {
                return [
                    'success' => true,
                    'message' => 'Persona removida exitosamente del grupo'
                ];
            }

            return [
                'success' => false,
                'message' => 'Error al remover la persona del grupo'
            ];
        } catch (Exception $e) {
            error_log("Error removiendo persona: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }
}
?>