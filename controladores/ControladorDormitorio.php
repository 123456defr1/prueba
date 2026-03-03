<?php
/**
 * Controlador para asignaciones de dormitorios
 */

class ControladorDormitorio
{
    private $modeloDormitorio;
    private $modeloCampamento;
    private $modeloInscripcion;

    public function __construct()
    {
        require_once(__DIR__ . '/../MODELO/modelo_dormitorio.php');
        require_once(__DIR__ . '/../MODELO/modelo_campamento.php');
        require_once(__DIR__ . '/../MODELO/modelo_inscripcion.php');

        $this->modeloDormitorio = new modelo_dormitorio();
        $this->modeloCampamento = new modelo_campamento();
        $this->modeloInscripcion = new modelo_inscripcion();
    }

    /**
     * Obtener dormitorios por campamento
     */
    public function obtenerDormitoriosPorCampamento($campamento_id)
    {
        try {
            return $this->modeloDormitorio->listarPorCampamento($campamento_id);
        } catch (Exception $e) {
            error_log("Error obteniendo dormitorios: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener participantes sin asignar
     */
    public function obtenerParticipantesSinAsignar($campamento_id)
    {
        try {
            return $this->modeloInscripcion->listarSinDormitorio($campamento_id);
        } catch (Exception $e) {
            error_log("Error obteniendo participantes sin asignar: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener asignaciones de un dormitorio
     */
    public function obtenerAsignacionesDormitorio($dormitorio_id)
    {
        try {
            return $this->modeloDormitorio->listarAsignaciones($dormitorio_id);
        } catch (Exception $e) {
            error_log("Error obteniendo asignaciones: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Asignar persona a dormitorio
     */
    public function asignarPersona($dormitorio_id, $persona_id, $cama_numero = null)
    {
        try {
            $resultado = $this->modeloDormitorio->asignarPersona($dormitorio_id, $persona_id, $cama_numero);

            if ($resultado) {
                return [
                    'success' => true,
                    'message' => 'Persona asignada exitosamente al dormitorio'
                ];
            }

            return [
                'success' => false,
                'message' => 'Error al asignar persona al dormitorio'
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
     * Remover persona de dormitorio
     */
    public function removerPersona($dormitorio_id, $persona_id)
    {
        try {
            $resultado = $this->modeloDormitorio->removerPersona($dormitorio_id, $persona_id);

            if ($resultado) {
                return [
                    'success' => true,
                    'message' => 'Persona removida exitosamente del dormitorio'
                ];
            }

            return [
                'success' => false,
                'message' => 'Error al remover persona del dormitorio'
            ];
        } catch (Exception $e) {
            error_log("Error removiendo persona: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Crear nuevo dormitorio
     */
    public function crearDormitorio($campamento_id, $nombre, $capacidad, $tipo = 'mixto')
    {
        try {
            $datos = [
                'campamento_id' => $campamento_id,
                'nombre' => $nombre,
                'capacidad' => $capacidad,
                'tipo' => $tipo
            ];

            $id = $this->modeloDormitorio->crear($datos);

            if ($id) {
                return [
                    'success' => true,
                    'message' => 'Dormitorio creado exitosamente',
                    'id' => $id
                ];
            }

            return [
                'success' => false,
                'message' => 'Error al crear el dormitorio'
            ];
        } catch (Exception $e) {
            error_log("Error creando dormitorio: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Obtener campamento
     */
    public function obtenerCampamento($campamento_id)
    {
        try {
            return $this->modeloCampamento->obtenercampamento($campamento_id);
        } catch (Exception $e) {
            error_log("Error obteniendo campamento: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Obtener estadísticas de ocupación
     */
    public function obtenerEstadisticasOcupacion($campamento_id)
    {
        try {
            $dormitorios = $this->obtenerDormitoriosPorCampamento($campamento_id);

            $total_dormitorios = count($dormitorios);
            $total_capacidad = 0;
            $total_ocupados = 0;

            foreach ($dormitorios as $dorm) {
                $total_capacidad += $dorm['capacidad'] ?? 0;
                $total_ocupados += $dorm['ocupados'] ?? 0;
            }

            $porcentaje_ocupacion = $total_capacidad > 0 ?
                round(($total_ocupados / $total_capacidad) * 100, 1) : 0;

            return [
                'total_dormitorios' => $total_dormitorios,
                'total_capacidad' => $total_capacidad,
                'total_ocupados' => $total_ocupados,
                'espacios_disponibles' => $total_capacidad - $total_ocupados,
                'porcentaje_ocupacion' => $porcentaje_ocupacion
            ];
        } catch (Exception $e) {
            error_log("Error obteniendo estadísticas: " . $e->getMessage());
            return [
                'total_dormitorios' => 0,
                'total_capacidad' => 0,
                'total_ocupados' => 0,
                'espacios_disponibles' => 0,
                'porcentaje_ocupacion' => 0
            ];
        }
    }
}
?>