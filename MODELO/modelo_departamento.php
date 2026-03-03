<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_departamento {
    private $pdo;

    public function __construct() {
        $this->pdo = getConnection();
    }

    public function listarDepartamentos() {
        $sql = "SELECT* FROM departamento ORDER BY nombre ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerTodos() {
        return $this->listarDepartamentos();
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM departamento WHERE iddepartamento = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function crear($datos) {
        $sql = "INSERT INTO departamento (nombre) VALUES (:nombre)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':nombre', $datos['nombre']);
        return $stmt->execute();
    }

    public function actualizar($id, $datos) {
        $sql = "UPDATE departamento SET nombre = :nombre WHERE iddepartamento = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $datos['nombre']);
        return $stmt->execute();
    }

    public function eliminar($id) {
        $sql = "DELETE FROM departamento WHERE iddepartamento = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}