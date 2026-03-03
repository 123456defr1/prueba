<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../MODELO/Modelo_Mapa.php';

class Controlador_Mapa
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Modelo_Mapa();
    }

    /**
     * Listar todas las ubicaciones
     */
    public function listar()
    {
        return $this->modelo->listarUbicaciones();
    }

    /**
     * Obtener una ubicación específica
     */
    public function obtener($id)
    {
        return $this->modelo->obtenerUbicacion($id);
    }

    /**
     * Agregar nueva ubicación
     */
    public function agregar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return ['success' => false, 'message' => 'Método no permitido'];
        }

        // Validar datos
        $errores = $this->validarDatos($_POST);
        if (!empty($errores)) {
            return ['success' => false, 'message' => 'Errores de validación', 'errores' => $errores];
        }

        $resultado = $this->modelo->agregarUbicacion($_POST);

        if ($resultado) {
            $_SESSION['mensaje_exito'] = 'Ubicación agregada exitosamente';
        header('Location: ' . BASE_URL . 'index.php?url=gestionar_mapa');
            exit;
        } else {
            return ['success' => false, 'message' => 'Error al guardar la ubicación'];
        }
    }

    /**
     * Editar ubicación existente
     */
    public function editar($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return ['success' => false, 'message' => 'Método no permitido'];
        }

        // Validar datos
        $errores = $this->validarDatos($_POST);
        if (!empty($errores)) {
            return ['success' => false, 'message' => 'Errores de validación', 'errores' => $errores];
        }

        $resultado = $this->modelo->editarUbicacion($id, $_POST);

        if ($resultado) {
            $_SESSION['mensaje_exito'] = 'Ubicación actualizada exitosamente';
        header('Location: ' . BASE_URL . 'index.php?url=gestionar_mapa');
            exit;
        } else {
            return ['success' => false, 'message' => 'Error al actualizar la ubicación'];
        }
    }

    /**
     * Eliminar ubicación
     */
    public function eliminar($id)
    {
        $resultado = $this->modelo->eliminarUbicacion($id);

        if ($resultado) {
            $_SESSION['mensaje_exito'] = 'Ubicación eliminada exitosamente';
        } else {
            $_SESSION['mensaje_error'] = 'Error al eliminar la ubicación';
        }

        header('Location: index.php?url=gestionar_mapa');
        exit;
    }

    /**
     * Validar datos del formulario
     */
    private function validarDatos($datos)
    {
        $errores = [];

        // Nombre requerido
        if (empty(trim($datos['nombre'] ?? ''))) {
            $errores['nombre'] = 'El nombre es requerido';
        }

        // Departamento requerido
        if (empty(trim($datos['departamento'] ?? ''))) {
            $errores['departamento'] = 'El departamento es requerido';
        }

        // Distrito requerido
        if (empty(trim($datos['distrito'] ?? ''))) {
            $errores['distrito'] = 'El distrito es requerido';
        }

        // Latitud requerida y válida
        if (empty($datos['lat'])) {
            $errores['lat'] = 'La latitud es requerida';
        } elseif (!is_numeric($datos['lat']) || $datos['lat'] < -90 || $datos['lat'] > 90) {
            $errores['lat'] = 'La latitud debe estar entre -90 y 90';
        }

        // Longitud requerida y válida
        if (empty($datos['lng'])) {
            $errores['lng'] = 'La longitud es requerida';
        } elseif (!is_numeric($datos['lng']) || $datos['lng'] < -180 || $datos['lng'] > 180) {
            $errores['lng'] = 'La longitud debe estar entre -180 y 180';
        }

        return $errores;
    }

    /**
     * Obtener estadísticas
     */
    public function obtenerEstadisticas()
    {
        return $this->modelo->obtenerEstadisticas();
    }
}
