<?php
include_once(__DIR__ . '/../MODELO/modelo_distrito.php');

class controlador_distrito
{
    private $modelo_distrito;

    public function __construct()
    {
        $this->modelo_distrito = new modelo_distrito();
    }

    public function listarDistritos()
    {
        return $this->modelo_distrito->listarDistritos();
    }

    public function listar()
    {
        return $this->modelo_distrito->listar();
    }

    public function obtenerPorId($id)
    {
        if (!is_numeric($id) || $id <= 0) {
            return false;
        }
        return $this->modelo_distrito->obtenerPorId($id);
    }

    public function crear($datos)
    {
        // Validar datos
        if (empty($datos['nombre'])) {
            return ['success' => false, 'message' => 'Nombre es requerido'];
        }

        try {
            $resultado = $this->modelo_distrito->crear($datos);
            return ['success' => $resultado, 'message' => $resultado ? 'Distrito creado exitosamente' : 'Error al crear distrito'];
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
            return ['success' => false, 'message' => 'Nombre es requerido'];
        }

        try {
            $resultado = $this->modelo_distrito->actualizar($id, $datos);
            return ['success' => $resultado, 'message' => $resultado ? 'Distrito actualizado exitosamente' : 'Error al actualizar distrito'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    // Método asignarResponsable eliminado del modelo

    public function obtenerDepartamentos()
    {
        return $this->modelo_distrito->obtenerDepartamentos();
    }

    /**
     * Obtener distritos filtrados por departamento
     * @param int $iddepartamento ID del departamento
     * @return array Lista de distritos del departamento
     */
    public function obtenerDistritosPorDepartamento($iddepartamento)
    {
        if (!is_numeric($iddepartamento) || $iddepartamento <= 0) {
            return [];
        }

        try {
            require_once(__DIR__ . '/../config/database.php');
            $pdo = getConnection();

            $sql = "SELECT d.*, 
                           dept.nombre as departamento_nombre,
                           COUNT(DISTINCT p.idpersona) as total_personas,
                           COUNT(DISTINCT u.idusuario) as total_usuarios
                    FROM distrito d
                    LEFT JOIN departamento dept ON d.iddepartamento = dept.iddepartamento
                    LEFT JOIN persona p ON p.iddistrito = d.iddistrito
                    LEFT JOIN usuario u ON u.distrito_id = d.iddistrito
                    WHERE d.iddepartamento = :iddepartamento
                    GROUP BY d.iddistrito
                    ORDER BY d.nombre ASC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([':iddepartamento' => $iddepartamento]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en obtenerDistritosPorDepartamento: " . $e->getMessage());
            return [];
        }
    }

    public function getDistritoPorId($id)
    {
        return $this->obtenerPorId($id);
    }
    public function eliminar($id)
    {
        if (!is_numeric($id) || $id <= 0) {
            return ['success' => false, 'message' => 'ID inválido'];
        }

        try {
            $resultado = $this->modelo_distrito->eliminar($id);
            return ['success' => $resultado, 'message' => $resultado ? 'Distrito eliminado exitosamente' : 'Error al eliminar distrito'];
        } catch (Exception $e) {
            if (strpos($e->getMessage(), 'Constraint violation') !== false || strpos($e->getMessage(), 'foreign key') !== false) {
                return ['success' => false, 'message' => 'No se puede eliminar el distrito porque tiene registros asociados.'];
            }
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
}
?>