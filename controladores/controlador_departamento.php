<?php
include_once(__DIR__ . '/../MODELO/modelo_departamento.php');

class controlador_departamento
{
    private $modelo_departamento;

    public function __construct()
    {
        $this->modelo_departamento = new modelo_departamento();
    }

    public function listarDepartamentos()
    {
        return $this->modelo_departamento->listarDepartamentos();
    }

    public function getDepartamentoPorId($id)
    {
        if (!is_numeric($id)) {
            return false;
        }
        return $this->modelo_departamento->obtenerPorId($id);
    }
    public function crear($datos)
    {
        if (empty($datos['nombre'])) {
            return ['success' => false, 'message' => 'El nombre es requerido'];
        }
        
        try {
            $resultado = $this->modelo_departamento->crear($datos);
            return ['success' => $resultado, 'message' => $resultado ? 'Departamento creado exitosamente' : 'Error al crear departamento'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    public function actualizar($id, $datos)
    {
        if (!is_numeric($id) || $id <= 0) {
            return ['success' => false, 'message' => 'ID inválido'];
        }

        if (empty($datos['nombre'])) {
            return ['success' => false, 'message' => 'El nombre es requerido'];
        }

        try {
            $resultado = $this->modelo_departamento->actualizar($id, $datos);
            return ['success' => $resultado, 'message' => $resultado ? 'Departamento actualizado exitosamente' : 'Error al actualizar departamento'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    public function eliminar($id)
    {
        if (!is_numeric($id) || $id <= 0) {
            return ['success' => false, 'message' => 'ID inválido'];
        }

        try {
            $resultado = $this->modelo_departamento->eliminar($id);
            return ['success' => $resultado, 'message' => $resultado ? 'Departamento eliminado exitosamente' : 'Error al eliminar departamento'];
        } catch (Exception $e) {
             if (strpos($e->getMessage(), 'Constraint violation') !== false || strpos($e->getMessage(), 'foreign key') !== false) {
                return ['success' => false, 'message' => 'No se puede eliminar porque tiene registros asociados.'];
            }
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
}

?>