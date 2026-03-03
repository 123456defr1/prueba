<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_distrito
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    public function listarDistritos()
    {
        $sql = "SELECT d.*, dep.nombre as departamento_nombre 
                FROM distrito d
                LEFT JOIN departamento dep ON d.iddepartamento = dep.iddepartamento
                ORDER BY d.nombre ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listar()
    {
        return $this->listarDistritos();
    }

    public function obtenerTodos()
    {
        return $this->listarDistritos();
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT d.*, dep.nombre as departamento_nombre,
                    (SELECT COUNT(*) FROM usuario u WHERE u.distrito_id = d.iddistrito) as total_usuarios
                FROM distrito d
                LEFT JOIN departamento dep ON d.iddepartamento = dep.iddepartamento
                WHERE d.iddistrito = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($datos)
    {
        $sql = "INSERT INTO distrito (nombre, iddepartamento) 
                VALUES (:nombre, :iddepartamento)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':nombre', $datos['nombre']);
        
        $iddepartamento = !empty($datos['iddepartamento']) ? $datos['iddepartamento'] : null;
        $stmt->bindParam(':iddepartamento', $iddepartamento, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    public function actualizar($id, $datos)
    {
        $sql = "UPDATE distrito 
                SET nombre = :nombre, 
                    iddepartamento = :iddepartamento
                WHERE iddistrito = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $datos['nombre']);
        
        $iddepartamento = !empty($datos['iddepartamento']) ? $datos['iddepartamento'] : null;
        $stmt->bindParam(':iddepartamento', $iddepartamento, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    // Método asignarResponsable eliminado por no existir la columna responsable_idusuario

    public function getDistritoPorId($id)
    {
        return $this->obtenerPorId($id);
    }

    public function obtenerDepartamentos()
    {
        $sql = "SELECT * FROM departamento ORDER BY nombre ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function eliminar($id)
    {
        $sql = "DELETE FROM distrito WHERE iddistrito = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>