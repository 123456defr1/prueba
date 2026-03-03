<?php
require_once __DIR__ . '/../MODELO/modelo_dormitorio.php';

class ControladorDormitorio
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new ModeloDormitorio();
    }

    /**
     * Obtener todos los dormitorios
     */
    public function obtenerTodos()
    {
        return $this->modelo->obtenerTodos();
    }

    /**
     * Obtener dormitorios por actividad
     */
    public function obtenerPorActividad($idactividad)
    {
        if (!$idactividad || !is_numeric($idactividad)) {
            return ['error' => 'ID de actividad inválido'];
        }
        return $this->modelo->obtenerPorActividad($idactividad);
    }

    /**
     * Obtener un dormitorio por ID
     */
    public function obtenerPorId($iddormitorio)
    {
        if (!$iddormitorio || !is_numeric($iddormitorio)) {
            return ['error' => 'ID de dormitorio inválido'];
        }
        return $this->modelo->obtenerPorId($iddormitorio);
    }

    /**
     * Crear un nuevo dormitorio
     */
    public function crear($datos)
    {
        // Validaciones
        $errores = $this->validarDatos($datos);
        if (!empty($errores)) {
            return ['error' => implode(', ', $errores)];
        }

        $resultado = $this->modelo->crear($datos);

        if ($resultado) {
            return ['success' => true, 'id' => $resultado, 'mensaje' => 'Dormitorio creado exitosamente'];
        } else {
            return ['error' => 'No se pudo crear el dormitorio'];
        }
    }

    /**
     * Actualizar un dormitorio
     */
    public function actualizar($iddormitorio, $datos)
    {
        if (!$iddormitorio || !is_numeric($iddormitorio)) {
            return ['error' => 'ID de dormitorio inválido'];
        }

        // Validaciones
        $errores = $this->validarDatos($datos, false);
        if (!empty($errores)) {
            return ['error' => implode(', ', $errores)];
        }

        $resultado = $this->modelo->actualizar($iddormitorio, $datos);

        if ($resultado) {
            return ['success' => true, 'mensaje' => 'Dormitorio actualizado exitosamente'];
        } else {
            return ['error' => 'No se pudo actualizar el dormitorio'];
        }
    }

    /**
     * Eliminar un dormitorio
     */
    public function eliminar($iddormitorio)
    {
        if (!$iddormitorio || !is_numeric($iddormitorio)) {
            return ['error' => 'ID de dormitorio inválido'];
        }

        $resultado = $this->modelo->eliminar($iddormitorio);

        if (is_array($resultado) && isset($resultado['error'])) {
            return $resultado;
        }

        if ($resultado) {
            return ['success' => true, 'mensaje' => 'Dormitorio eliminado exitosamente'];
        } else {
            return ['error' => 'No se pudo eliminar el dormitorio'];
        }
    }

    /**
     * Obtener dormitorios disponibles por género
     */
    public function obtenerDisponiblesPorGenero($idactividad, $genero)
    {
        if (!$idactividad || !is_numeric($idactividad)) {
            return ['error' => 'ID de actividad inválido'];
        }

        if (!in_array($genero, ['Masculino', 'Femenino'])) {
            return ['error' => 'Género inválido'];
        }

        return $this->modelo->obtenerDisponiblesPorGenero($idactividad, $genero);
    }

    /**
     * Verificar capacidad disponible
     */
    public function tieneCapacidadDisponible($iddormitorio)
    {
        if (!$iddormitorio || !is_numeric($iddormitorio)) {
            return false;
        }
        return $this->modelo->tieneCapacidadDisponible($iddormitorio);
    }

    /**
     * Validar datos de dormitorio
     */
    private function validarDatos($datos, $requiereActividad = true)
    {
        $errores = [];

        if ($requiereActividad && (empty($datos['idactividad']) || !is_numeric($datos['idactividad']))) {
            $errores[] = 'ID de actividad es requerido y debe ser numérico';
        }

        if (empty($datos['nombre']) || strlen(trim($datos['nombre'])) < 3) {
            $errores[] = 'El nombre del dormitorio es requerido (mínimo 3 caracteres)';
        }

        if (isset($datos['capacidad'])) {
            if (!is_numeric($datos['capacidad']) || $datos['capacidad'] < 1) {
                $errores[] = 'La capacidad debe ser un número mayor a 0';
            }
        }

        if (!empty($datos['genero_permitido']) && !in_array($datos['genero_permitido'], ['Masculino', 'Femenino', 'Mixto'])) {
            $errores[] = 'Género permitido inválido (debe ser Masculino, Femenino o Mixto)';
        }

        return $errores;
    }

    /**
     * Obtener resumen de un dormitorio con sus asignaciones
     */
    public function obtenerResumen($iddormitorio)
    {
        if (!$iddormitorio || !is_numeric($iddormitorio)) {
            return ['error' => 'ID de dormitorio inválido'];
        }

        $dormitorio = $this->modelo->obtenerPorId($iddormitorio);

        if (!$dormitorio) {
            return ['error' => 'Dormitorio no encontrado'];
        }

        return [
            'dormitorio' => $dormitorio,
            'porcentaje_ocupacion' => $dormitorio['capacidad'] > 0
                ? round(($dormitorio['ocupados'] / $dormitorio['capacidad']) * 100, 2)
                : 0
        ];
    }

    // ===== ALIAS METHODS FOR COMPATIBILITY =====

    /**
     * Alias para obtenerPorActividad (compatibilidad con vistas)
     */
    public function obtenerDormitoriosPorCampamento($idcampamento)
    {
        return $this->obtenerPorActividad($idcampamento);
    }

    /**
     * Alias para crear (compatibilidad con vistas)
     */
    public function crearDormitorio($datos)
    {
        return $this->crear($datos);
    }

    /**
     * Alias para actualizar (compatibilidad con vistas)
     */
    public function actualizarDormitorio($iddormitorio, $datos)
    {
        return $this->actualizar($iddormitorio, $datos);
    }

    /**
     * Alias para eliminar (compatibilidad con vistas)
     */
    public function eliminarDormitorio($iddormitorio)
    {
        return $this->eliminar($iddormitorio);
    }
}
?>