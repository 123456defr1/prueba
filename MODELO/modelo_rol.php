<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_rol
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    /**
     * Obtener todos los roles
     */
    public function obtenerRoles()
    {
        try {
            $sql = "SELECT idrol, rol FROM rol ORDER BY idrol";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerRoles: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener un rol por ID
     */
    public function obtenerRol($idrol)
    {
        try {
            $sql = "SELECT idrol, rol FROM rol WHERE idrol = :idrol";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idrol' => $idrol]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerRol: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Obtener un rol por nombre
     */
    public function obtenerRolPorNombre($nombre)
    {
        try {
            $sql = "SELECT idrol, rol FROM rol WHERE rol = :nombre";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':nombre' => $nombre]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerRolPorNombre: " . $e->getMessage());
            return null;
        }
    }
}
?>