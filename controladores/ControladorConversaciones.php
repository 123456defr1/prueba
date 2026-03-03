<?php
/**
 * Controlador para manejo de conversaciones y mensajería
 */

class ControladorConversaciones
{
    private $pdo;

    public function __construct()
    {
        require_once(__DIR__ . '/../config/database.php');
        $this->pdo = getConnection();
    }

    /**
     * Obtener todas las conversaciones de un usuario
     */
    public function obtenerConversacionesUsuario($usuario_id)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT c.*, 
                    (SELECT COUNT(*) FROM mensajes_conversacion m 
                     WHERE m.idconversacion = c.idconversacion) as total_mensajes
                FROM conversaciones c
                JOIN participantes_conversacion p ON c.idconversacion = p.idconversacion
                WHERE p.idusuario = ?
                ORDER BY c.fecha_actualizacion DESC
            ");
            $stmt->execute([$usuario_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error obteniendo conversaciones: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Verificar si un usuario es participante de una conversación
     */
    public function esParticipante($idconversacion, $usuario_id)
    {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT COUNT(*) as ok 
                 FROM participantes_conversacion 
                 WHERE idconversacion = ? AND idusuario = ?"
            );
            $stmt->execute([$idconversacion, $usuario_id]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado['ok'] > 0;
        } catch (PDOException $e) {
            error_log("Error verificando participante: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener detalles de una conversación
     */
    public function obtenerDetallesConversacion($idconversacion)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT c.*, 
                       a.nombre as nombre_actividad, 
                       d.nombre as nombre_distrito 
                FROM conversaciones c 
                LEFT JOIN actividad a ON c.idactividad = a.idactividad 
                LEFT JOIN distrito d ON c.iddistrito = d.iddistrito 
                WHERE c.idconversacion = ?
            ");
            $stmt->execute([$idconversacion]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error obteniendo detalles conversación: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Obtener mensajes de una conversación
     */
    public function obtenerMensajes($idconversacion)
    {
        try {
            // Intentar primero con idusuario_emisor (campo correcto)
            $stmt = $this->pdo->prepare("
                SELECT m.*, u.nombre as emisor_nombre 
                FROM mensajes_conversacion m 
                INNER JOIN usuario u ON m.idusuario_emisor = u.idusuario 
                WHERE m.idconversacion = ? 
                ORDER BY m.fecha_envio ASC
            ");
            $stmt->execute([$idconversacion]);
            $mensajes = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return [
                'success' => true,
                'mensajes' => $mensajes,
                'campo_emisor' => 'idusuario_emisor'
            ];
        } catch (PDOException $e) {
            // Fallback: intentar con id_emisor (campo antiguo)
            try {
                $stmt = $this->pdo->prepare("
                    SELECT m.*, u.nombre as emisor_nombre 
                    FROM mensajes_conversacion m 
                    INNER JOIN usuario u ON m.id_emisor = u.idusuario 
                    WHERE m.idconversacion = ? 
                    ORDER BY m.fecha_envio ASC
                ");
                $stmt->execute([$idconversacion]);
                $mensajes = $stmt->fetchAll(PDO::FETCH_ASSOC);

                return [
                    'success' => true,
                    'mensajes' => $mensajes,
                    'campo_emisor' => 'id_emisor'
                ];
            } catch (PDOException $e2) {
                error_log("Error obteniendo mensajes: " . $e2->getMessage());
                return [
                    'success' => false,
                    'mensajes' => [],
                    'campo_emisor' => 'idusuario_emisor'
                ];
            }
        }
    }

    /**
     * Obtener conversación completa con mensajes (todo en uno)
     */
    public function obtenerConversacionCompleta($idconversacion, $usuario_id)
    {
        // Verificar permisos
        if (!$this->esParticipante($idconversacion, $usuario_id)) {
            return [
                'success' => false,
                'error' => 'No tienes acceso a esta conversación'
            ];
        }

        // Obtener detalles
        $conversacion = $this->obtenerDetallesConversacion($idconversacion);
        if (!$conversacion) {
            return [
                'success' => false,
                'error' => 'Conversación no encontrada'
            ];
        }

        // Obtener mensajes
        $resultado_mensajes = $this->obtenerMensajes($idconversacion);

        return [
            'success' => true,
            'conversacion' => $conversacion,
            'mensajes' => $resultado_mensajes['mensajes'],
            'campo_emisor' => $resultado_mensajes['campo_emisor']
        ];
    }

    /**
     * Obtener mensajes nuevos desde un ID específico
     */
    public function obtenerMensajesNuevos($idconversacion, $ultimo_id)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT m.idmensaje as id, 
                       m.mensaje, 
                       m.fecha_envio,
                       m.idusuario_emisor as emisor,
                       u.nombre as emisor_nombre
                FROM mensajes_conversacion m
                INNER JOIN usuario u ON m.idusuario_emisor = u.idusuario
                WHERE m.idconversacion = ? AND m.idmensaje > ?
                ORDER BY m.fecha_envio ASC
            ");
            $stmt->execute([$idconversacion, $ultimo_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error obteniendo mensajes nuevos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Enviar un mensaje a una conversación
     */
    public function enviarMensaje($idconversacion, $usuario_id, $mensaje)
    {
        try {
            // Verificar que es participante
            if (!$this->esParticipante($idconversacion, $usuario_id)) {
                return [
                    'success' => false,
                    'error' => 'No tienes permiso para enviar mensajes a esta conversación'
                ];
            }

            // Insertar mensaje
            $stmt = $this->pdo->prepare("
                INSERT INTO mensajes_conversacion 
                (idconversacion, idusuario_emisor, mensaje, fecha_envio) 
                VALUES (?, ?, ?, NOW())
            ");
            $stmt->execute([$idconversacion, $usuario_id, $mensaje]);

            // Actualizar fecha de última actividad de la conversación
            $stmt = $this->pdo->prepare("
                UPDATE conversaciones 
                SET fecha_actualizacion = NOW() 
                WHERE idconversacion = ?
            ");
            $stmt->execute([$idconversacion]);

            return [
                'success' => true,
                'message' => 'Mensaje enviado correctamente'
            ];
        } catch (PDOException $e) {
            error_log("Error enviando mensaje: " . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Error al enviar el mensaje'
            ];
        }
    }

    /**
     * Crear una nueva conversación
     */
    public function crearConversacion($titulo, $tipo, $creador_id, $participantes, $idactividad = null, $iddistrito = null)
    {
        try {
            $this->pdo->beginTransaction();

            // Crear conversación
            $stmt = $this->pdo->prepare("
                INSERT INTO conversaciones 
                (titulo, tipo, creada_por, idactividad, iddistrito, fecha_creacion, fecha_actualizacion) 
                VALUES (?, ?, ?, ?, ?, NOW(), NOW())
            ");
            $stmt->execute([$titulo, $tipo, $creador_id, $idactividad, $iddistrito]);
            $idconversacion = $this->pdo->lastInsertId();

            // Agregar participantes
            $stmt = $this->pdo->prepare("
                INSERT INTO participantes_conversacion (idconversacion, idusuario) 
                VALUES (?, ?)
            ");

            foreach ($participantes as $participante_id) {
                $stmt->execute([$idconversacion, $participante_id]);
            }

            $this->pdo->commit();

            return [
                'success' => true,
                'idconversacion' => $idconversacion
            ];
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            error_log("Error creando conversación: " . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Error al crear la conversación'
            ];
        }
    }
}
?>