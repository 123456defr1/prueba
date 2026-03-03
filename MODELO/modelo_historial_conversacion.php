<?php
include_once(__DIR__ . "/../config/database.php");

class ModeloHistorialConversacion {
    private $pdo;

    public function __construct() {
        $this->pdo = getConnection();
    }

    // Registrar un cambio en el historial
    public function registrarCambio($idconversacion, $estado_anterior, $nuevo_estado, $cambiado_por) {
        $sql = "INSERT INTO historial_conversacion 
                (idconversacion, estado_anterior, nuevo_estado, cambiado_por) 
                VALUES (:idconversacion, :estado_anterior, :nuevo_estado, :cambiado_por)";
        
        try {
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':idconversacion' => $idconversacion,
                ':estado_anterior' => $estado_anterior,
                ':nuevo_estado' => $nuevo_estado,
                ':cambiado_por' => $cambiado_por
            ]);
        } catch (PDOException $e) {
            throw new Exception("Error al registrar en el historial: " . $e->getMessage());
        }
    }

    // Obtener historial de una conversación
    public function obtenerHistorial($idconversacion, $limite = 50, $offset = 0) {
        $sql = "SELECT h.*, u.nombre as nombre_usuario, u.foto as foto_usuario
                FROM historial_conversacion h
                JOIN usuario u ON h.cambiado_por = u.idusuario
                WHERE h.idconversacion = :idconversacion
                ORDER BY h.fecha_cambio DESC
                LIMIT :limite OFFSET :offset";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':idconversacion', $idconversacion, PDO::PARAM_INT);
        $stmt->bindValue(':limite', (int)$limite, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener el último estado de una conversación
    public function obtenerUltimoEstado($idconversacion) {
        $sql = "SELECT h.*, u.nombre as nombre_usuario
                FROM historial_conversacion h
                JOIN usuario u ON h.cambiado_por = u.idusuario
                WHERE h.idconversacion = :idconversacion
                ORDER BY h.fecha_cambio DESC
                LIMIT 1";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':idconversacion' => $idconversacion]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obtener estadísticas de cambios de estado
    public function obtenerEstadisticas($idconversacion) {
        $sql = "SELECT 
                    COUNT(CASE WHEN nuevo_estado = 'abierto' THEN 1 END) as veces_abierto,
                    COUNT(CASE WHEN nuevo_estado = 'en_progreso' THEN 1 END) as veces_en_progreso,
                    COUNT(CASE WHEN nuevo_estado = 'cerrado' THEN 1 END) as veces_cerrado,
                    COUNT(*) as total_cambios,
                    MIN(fecha_cambio) as primera_vez,
                    MAX(fecha_cambio) as ultima_vez
                FROM historial_conversacion 
                WHERE idconversacion = :idconversacion";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':idconversacion' => $idconversacion]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Limpiar historial antiguo (más de 1 año)
    public function limpiarHistorialAntiguo() {
        $sql = "DELETE FROM historial_conversacion 
                WHERE fecha_cambio < DATE_SUB(NOW(), INTERVAL 1 YEAR)";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute();
    }
}
?>
