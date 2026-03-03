<?php
include_once(__DIR__ . "/../config/database.php");

class ModeloNotificacionMensaje
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    // Crear notificación
    public function crearNotificacion($idusuario, $idconversacion, $mensaje, $idmensaje = null)
    {
        $sql = "INSERT INTO notificaciones_mensajes 
                (idusuario, idconversacion, idmensaje, mensaje) 
                VALUES (:idusuario, :idconversacion, :idmensaje, :mensaje)";

        try {
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':idusuario' => $idusuario,
                ':idconversacion' => $idconversacion,
                ':idmensaje' => $idmensaje,
                ':mensaje' => $mensaje
            ]);
        } catch (PDOException $e) {
            throw new Exception("Error al crear notificación: " . $e->getMessage());
        }
    }

    // Marcar notificación como leída
    public function marcarComoLeida($idnotificacion, $idusuario = null)
    {
        $sql = "UPDATE notificaciones_mensajes 
                SET leido = TRUE, 
                    fecha_lectura = CURRENT_TIMESTAMP 
                WHERE idnotificacion = :id";

        $params = [':id' => $idnotificacion];

        if ($idusuario !== null) {
            $sql .= " AND idusuario = :idusuario";
            $params[':idusuario'] = $idusuario;
        }

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    // Marcar todas las notificaciones de una conversación como leídas
    public function marcarConversacionComoLeida($idconversacion, $idusuario)
    {
        $sql = "UPDATE notificaciones_mensajes 
                SET leido = TRUE, 
                    fecha_lectura = CURRENT_TIMESTAMP 
                WHERE idconversacion = :idconversacion 
                AND idusuario = :idusuario";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':idconversacion' => $idconversacion,
            ':idusuario' => $idusuario
        ]);
    }

    // Obtener notificaciones no leídas
    public function obtenerNoLeidas($idusuario, $limite = 20)
    {
        $sql = "SELECT n.*, c.titulo as titulo_conversacion
                FROM notificaciones_mensajes n
                JOIN conversaciones c ON n.idconversacion = c.idconversacion
                WHERE n.idusuario = :idusuario 
                AND n.leido = FALSE
                ORDER BY n.fecha_envio DESC
                LIMIT :limite";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':idusuario', $idusuario, PDO::PARAM_INT);
        $stmt->bindValue(':limite', (int) $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Contar notificaciones no leídas
    public function contarNoLeidas($idusuario)
    {
        $sql = "SELECT COUNT(*) as total 
                FROM notificaciones_mensajes 
                WHERE idusuario = :idusuario 
                AND leido = FALSE";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':idusuario' => $idusuario]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) $result['total'];
    }

    // Eliminar notificaciones antiguas (más de 30 días)
    public function limpiarNotificacionesAntiguas()
    {
        $sql = "DELETE FROM notificaciones_mensajes 
                WHERE fecha_envio < DATE_SUB(NOW(), INTERVAL 30 DAY)";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute();
    }
}
?>