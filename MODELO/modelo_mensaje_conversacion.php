<?php
include_once(__DIR__ . "/../config/database.php");

class ModeloMensajeConversacion
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    // Enviar mensaje
    public function enviarMensaje($idconversacion, $idusuario, $mensaje, $archivo = null)
    {
        $sql = "INSERT INTO mensajes_conversacion 
                (idconversacion, idusuario, mensaje, archivo) 
                VALUES (:idconversacion, :idusuario, :mensaje, :archivo)";

        try {
            $this->pdo->beginTransaction();

            // Insertar el mensaje
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':idconversacion' => $idconversacion,
                ':idusuario' => $idusuario,
                ':mensaje' => $mensaje,
                ':archivo' => $archivo
            ]);

            $idMensaje = $this->pdo->lastInsertId();

            // Actualizar la fecha de actualización de la conversación
            $sqlUpdate = "UPDATE conversaciones 
                         SET fecha_actualizacion = CURRENT_TIMESTAMP 
                         WHERE idconversacion = :idconversacion";
            $stmt = $this->pdo->prepare($sqlUpdate);
            $stmt->execute([':idconversacion' => $idconversacion]);

            $this->pdo->commit();
            return $idMensaje;

        } catch (PDOException $e) {
            $this->pdo->rollBack();
            throw new Exception("Error al enviar el mensaje: " . $e->getMessage());
        }
    }

    // Obtener mensajes de una conversación
    public function obtenerMensajes($idconversacion, $limite = 50, $offset = 0)
    {
        $sql = "SELECT m.*, u.nombre as nombre_emisor, u.foto as foto_emisor
                FROM mensajes_conversacion m
                JOIN usuario u ON m.idusuario = u.idusuario
                WHERE m.idconversacion = :idconversacion
                ORDER BY m.fecha_envio DESC
                LIMIT :limite OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':idconversacion', $idconversacion, PDO::PARAM_INT);
        $stmt->bindValue(':limite', (int) $limite, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Eliminar mensaje (solo el emisor puede eliminar sus mensajes)
    public function eliminarMensaje($idmensaje, $idusuario)
    {
        $sql = "DELETE FROM mensajes_conversacion 
                WHERE idmensaje_conversacion = :idmensaje AND idusuario = :idusuario";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':idmensaje' => $idmensaje,
            ':idusuario' => $idusuario
        ]);
    }

    // Contar mensajes no leídos en una conversación para un usuario
    public function contarMensajesNoLeidos($idconversacion, $idusuario)
    {
        $sql = "SELECT COUNT(*) as total 
                FROM mensajes_conversacion m
                LEFT JOIN participantes_conversacion p ON m.idconversacion = p.idconversacion 
                    AND p.idusuario = :idusuario
                WHERE m.idconversacion = :idconversacion 
                AND m.idusuario != :idusuario
                AND (p.ultimo_mensaje_leido IS NULL OR m.idmensaje_conversacion > p.ultimo_mensaje_leido)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':idconversacion' => $idconversacion,
            ':idusuario' => $idusuario
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) $result['total'];
    }

    // Obtener lista de conversaciones para un usuario con último mensaje y contador
    public function obtenerConversacionesUsuario($idusuario)
    {
        $sql = "SELECT c.*, 
                       (SELECT mensaje FROM mensajes_conversacion 
                        WHERE idconversacion = c.idconversacion 
                        ORDER BY fecha_envio DESC LIMIT 1) as ultimo_mensaje,
                       (SELECT fecha_envio FROM mensajes_conversacion 
                        WHERE idconversacion = c.idconversacion 
                        ORDER BY fecha_envio DESC LIMIT 1) as fecha_ultimo_mensaje,
                       (SELECT u.nombre FROM mensajes_conversacion m
                        JOIN usuario u ON m.idusuario = u.idusuario
                        WHERE m.idconversacion = c.idconversacion 
                        ORDER BY m.fecha_envio DESC LIMIT 1) as autor_ultimo_mensaje,
                       p.ultimo_mensaje_leido,
                       (SELECT COUNT(*) FROM mensajes_conversacion m2
                        WHERE m2.idconversacion = c.idconversacion 
                        AND m2.idusuario != :idusuario
                        AND (p.ultimo_mensaje_leido IS NULL OR m2.idmensaje_conversacion > p.ultimo_mensaje_leido)) as mensajes_no_leidos
                FROM conversaciones c
                INNER JOIN participantes_conversacion p ON c.idconversacion = p.idconversacion
                WHERE p.idusuario = :idusuario
                ORDER BY c.fecha_actualizacion DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':idusuario' => $idusuario]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar conversaciones por título o contenido
    public function buscarConversaciones($idusuario, $busqueda)
    {
        $sql = "SELECT DISTINCT c.*, 
                       (SELECT mensaje FROM mensajes_conversacion 
                        WHERE idconversacion = c.idconversacion 
                        ORDER BY fecha_envio DESC LIMIT 1) as ultimo_mensaje,
                       (SELECT fecha_envio FROM mensajes_conversacion 
                        WHERE idconversacion = c.idconversacion 
                        ORDER BY fecha_envio DESC LIMIT 1) as fecha_ultimo_mensaje
                FROM conversaciones c
                INNER JOIN participantes_conversacion p ON c.idconversacion = p.idconversacion
                LEFT JOIN mensajes_conversacion m ON c.idconversacion = m.idconversacion
                WHERE p.idusuario = :idusuario
                AND (c.titulo LIKE :busqueda OR m.mensaje LIKE :busqueda)
                ORDER BY c.fecha_actualizacion DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':idusuario' => $idusuario,
            ':busqueda' => '%' . $busqueda . '%'
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener mensajes nuevos desde un timestamp (para polling)
    public function obtenerMensajesNuevos($idconversacion, $desde_timestamp)
    {
        $sql = "SELECT m.*, u.nombre as nombre_emisor, u.foto as foto_emisor
                FROM mensajes_conversacion m
                JOIN usuario u ON m.idusuario = u.idusuario
                WHERE m.idconversacion = :idconversacion
                AND m.fecha_envio > :desde_timestamp
                ORDER BY m.fecha_envio ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':idconversacion' => $idconversacion,
            ':desde_timestamp' => $desde_timestamp
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Marcar mensajes como leídos actualizando el último mensaje leído
    public function marcarMensajesComoLeidos($idconversacion, $idusuario, $ultimo_idmensaje)
    {
        $sql = "UPDATE participantes_conversacion 
                SET ultimo_mensaje_leido = :ultimo_idmensaje
                WHERE idconversacion = :idconversacion 
                AND idusuario = :idusuario
                AND (ultimo_mensaje_leido IS NULL OR ultimo_mensaje_leido < :ultimo_idmensaje)";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':idconversacion' => $idconversacion,
            ':idusuario' => $idusuario,
            ':ultimo_idmensaje' => $ultimo_idmensaje
        ]);
    }

    // Obtener información de una conversación
    public function obtenerConversacion($idconversacion, $idusuario)
    {
        $sql = "SELECT c.*, p.ultimo_mensaje_leido
                FROM conversaciones c
                INNER JOIN participantes_conversacion p ON c.idconversacion = p.idconversacion
                WHERE c.idconversacion = :idconversacion
                AND p.idusuario = :idusuario";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':idconversacion' => $idconversacion,
            ':idusuario' => $idusuario
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obtener participantes de una conversación
    public function obtenerParticipantes($idconversacion)
    {
        $sql = "SELECT u.idusuario, u.nombre, u.foto
                FROM participantes_conversacion p
                JOIN usuario u ON p.idusuario = u.idusuario
                WHERE p.idconversacion = :idconversacion";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':idconversacion' => $idconversacion]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>