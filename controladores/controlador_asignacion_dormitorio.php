<?php
require_once __DIR__ . '/../MODELO/modelo_asignacion_dormitorio.php';

class ControladorAsignacionDormitorio {
    private $modelo;

    public function __construct() {
        $this->modelo = new ModeloAsignacionDormitorio();
    }

    /**
     * Obtener todas las asignaciones
     */
    public function obtenerTodas() {
        return $this->modelo->obtenerTodas();
    }

    /**
     * Obtener asignaciones por dormitorio
     */
    public function obtenerPorDormitorio($iddormitorio) {
        if (!$iddormitorio || !is_numeric($iddormitorio)) {
            return ['error' => 'ID de dormitorio inválido'];
        }
        return $this->modelo->obtenerPorDormitorio($iddormitorio);
    }

    /**
     * Obtener asignaciones por actividad
     */
    public function obtenerPorActividad($idactividad) {
        if (!$idactividad || !is_numeric($idactividad)) {
            return ['error' => 'ID de actividad inválido'];
        }
        return $this->modelo->obtenerPorActividad($idactividad);
    }

    /**
     * Obtener asignación por inscripción
     */
    public function obtenerPorInscripcion($idinscripcion) {
        if (!$idinscripcion || !is_numeric($idinscripcion)) {
            return ['error' => 'ID de inscripción inválido'];
        }
        return $this->modelo->obtenerPorInscripcion($idinscripcion);
    }

    /**
     * Crear una nueva asignación
     */
    public function crear($datos) {
        // Validaciones
        if (empty($datos['idinscripcion']) || !is_numeric($datos['idinscripcion'])) {
            return ['error' => 'ID de inscripción inválido'];
        }

        if (empty($datos['iddormitorio']) || !is_numeric($datos['iddormitorio'])) {
            return ['error' => 'ID de dormitorio inválido'];
        }

        $resultado = $this->modelo->crear($datos);
        
        // Si el modelo retorna un array con error
        if (is_array($resultado) && isset($resultado['error'])) {
            return $resultado;
        }
        
        if ($resultado) {
            return ['success' => true, 'id' => $resultado, 'mensaje' => 'Asignación creada exitosamente'];
        } else {
            return ['error' => 'No se pudo crear la asignación'];
        }
    }

    /**
     * Cambiar dormitorio de una asignación
     */
    public function cambiarDormitorio($idasignacion, $nuevo_iddormitorio) {
        if (!$idasignacion || !is_numeric($idasignacion)) {
            return ['error' => 'ID de asignación inválido'];
        }

        if (!$nuevo_iddormitorio || !is_numeric($nuevo_iddormitorio)) {
            return ['error' => 'ID de dormitorio inválido'];
        }

        $resultado = $this->modelo->cambiarDormitorio($idasignacion, $nuevo_iddormitorio);
        
        // Si el modelo retorna un array con error
        if (is_array($resultado) && isset($resultado['error'])) {
            return $resultado;
        }
        
        if ($resultado) {
            return ['success' => true, 'mensaje' => 'Dormitorio cambiado exitosamente'];
        } else {
            return ['error' => 'No se pudo cambiar el dormitorio'];
        }
    }

    /**
     * Eliminar una asignación
     */
    public function eliminar($idasignacion) {
        if (!$idasignacion || !is_numeric($idasignacion)) {
            return ['error' => 'ID de asignación inválido'];
        }

        $resultado = $this->modelo->eliminar($idasignacion);
        
        if ($resultado) {
            return ['success' => true, 'mensaje' => 'Asignación eliminada exitosamente'];
        } else {
            return ['error' => 'No se pudo eliminar la asignación'];
        }
    }

    /**
     * Obtener personas sin asignación de dormitorio
     */
    public function obtenerSinAsignacion($idactividad) {
        if (!$idactividad || !is_numeric($idactividad)) {
            return ['error' => 'ID de actividad inválido'];
        }
        return $this->modelo->obtenerSinAsignacion($idactividad);
    }

    /**
     * Obtener estadísticas de asignaciones
     */
    public function obtenerEstadisticas($idactividad) {
        if (!$idactividad || !is_numeric($idactividad)) {
            return ['error' => 'ID de actividad inválido'];
        }
        return $this->modelo->obtenerEstadisticas($idactividad);
    }

    /**
     * Asignar múltiples personas a un dormitorio
     */
    public function asignarMultiples($iddormitorio, $inscripciones) {
        if (!$iddormitorio || !is_numeric($iddormitorio)) {
            return ['error' => 'ID de dormitorio inválido'];
        }

        if (!is_array($inscripciones) || empty($inscripciones)) {
            return ['error' => 'Debe proporcionar al menos una inscripción'];
        }

        $exitosos = 0;
        $errores = [];

        foreach ($inscripciones as $idinscripcion) {
            $resultado = $this->crear([
                'idinscripcion' => $idinscripcion,
                'iddormitorio' => $iddormitorio
            ]);

            if (isset($resultado['success']) && $resultado['success']) {
                $exitosos++;
            } else {
                $errores[] = "Inscripción {$idinscripcion}: " . ($resultado['error'] ?? 'Error desconocido');
            }
        }

        return [
            'success' => $exitosos > 0,
            'exitosos' => $exitosos,
            'total' => count($inscripciones),
            'errores' => $errores,
            'mensaje' => "{$exitosos} de " . count($inscripciones) . " asignaciones creadas exitosamente"
        ];
    }

    /**
     * Validar si una persona puede ser asignada a un dormitorio
     */
    public function validarAsignacion($idinscripcion, $iddormitorio) {
        if (!$idinscripcion || !is_numeric($idinscripcion)) {
            return ['valido' => false, 'error' => 'ID de inscripción inválido'];
        }

        if (!$iddormitorio || !is_numeric($iddormitorio)) {
            return ['valido' => false, 'error' => 'ID de dormitorio inválido'];
        }

        // Verificar si ya tiene asignación
        $asignacionActual = $this->modelo->obtenerPorInscripcion($idinscripcion);
        if ($asignacionActual) {
            return ['valido' => false, 'error' => 'Ya tiene un dormitorio asignado'];
        }

        // El modelo ya valida género y capacidad en el método crear
        return ['valido' => true];
    }

    /**
     * Obtener reporte de ocupación por actividad
     */
    public function obtenerReporteOcupacion($idactividad) {
        if (!$idactividad || !is_numeric($idactividad)) {
            return ['error' => 'ID de actividad inválido'];
        }

        $estadisticas = $this->modelo->obtenerEstadisticas($idactividad);
        $sinAsignacion = $this->modelo->obtenerSinAsignacion($idactividad);

        if (!$estadisticas) {
            return ['error' => 'No se pudieron obtener las estadísticas'];
        }

        return [
            'estadisticas' => $estadisticas,
            'personas_sin_asignacion' => count($sinAsignacion),
            'porcentaje_ocupacion' => $estadisticas['capacidad_total'] > 0 
                ? round(($estadisticas['asignados'] / $estadisticas['capacidad_total']) * 100, 2)
                : 0
        ];
    }
}
?>
