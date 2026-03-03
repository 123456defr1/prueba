<?php
include_once(__DIR__ . "/../config/database.php");

class ModeloParticipanteConversacion {
    private $pdo;

    public function __construct() {
        $this->pdo = getConnection();
    }

    // Agregar participante a conversación
    public function agregarParticipante($idconversacion, $idusuario) {
        $sql = "INSERT IGNORE INTO participantes_conversacion 
                (idconversacion, idusuario) 
                VALUES (:idconversacion, :idusuario)";
        
        try {
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':idconversacion' => $idconversacion,
                ':idusuario' => $idusuario
            ]);
        } catch (PDOException $e) {
            throw new Exception("Error al agregar participante: " . $e->getMessage());
        }
    }

    // Agregar múltiples participantes a la vez
    public function agregarParticipantes($idconversacion, $ids_usuarios) {
        if (empty($ids_usuarios)) {
            return true; // No hay usuarios para agregar
        }

        $placeholders = rtrim(str_repeat('(?, ?), ', count($ids_usuarios)), ', ');
        $values = [];
        
        foreach ($ids_usuarios as $id) {
            $values[] = $idconversacion;
            $values[] = $id;
        }
        
        $sql = "INSERT IGNORE INTO participantes_conversacion (idconversacion, idusuario) VALUES $placeholders";
        
        try {
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($values);
        } catch (PDOException $e) {
            throw new Exception("Error al agregar participantes: " . $e->getMessage());
        }
    }

    // Eliminar participante de conversación
    public function eliminarParticipante($idconversacion, $idusuario) {
        $sql = "DELETE FROM participantes_conversacion 
                WHERE idconversacion = :idconversacion 
                AND idusuario = :idusuario";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':idconversacion' => $idconversacion,
            ':idusuario' => $idusuario
        ]);
    }

    // Verificar si un usuario es participante de una conversación
    public function esParticipante($idconversacion, $idusuario) {
        $sql = "SELECT COUNT(*) as total FROM participantes_conversacion 
                WHERE idconversacion = :idconversacion 
                AND idusuario = :idusuario";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':idconversacion' => $idconversacion,
            ':idusuario' => $idusuario
        ]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] > 0;
    }

    // Obtener participantes de una conversación
    public function obtenerParticipantes($idconversacion) {
        $sql = "SELECT u.*, p.fecha_union 
                FROM usuario u
                JOIN participantes_conversacion p ON u.idusuario = p.idusuario
                WHERE p.idconversacion = :idconversacion
                ORDER BY u.nombre ASC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':idconversacion' => $idconversacion]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener conversaciones de un usuario
    public function obtenerConversacionesUsuario($idusuario, $limite = 20, $offset = 0) {
        $sql = "SELECT c.*, 
                (SELECT COUNT(*) FROM mensajes_conversacion m 
                 WHERE m.idconversacion = c.idconversacion) as total_mensajes,
                0 as mensajes_no_leidos
                FROM conversaciones c
                JOIN participantes_conversacion p ON c.idconversacion = p.idconversacion
                WHERE p.idusuario = :idusuario
                ORDER BY c.fecha_actualizacion DESC
                LIMIT :limite OFFSET :offset";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':idusuario', $idusuario, PDO::PARAM_INT);
        $stmt->bindValue(':limite', (int)$limite, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
