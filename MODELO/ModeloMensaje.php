<?php
include_once(__DIR__ . "/../config/database.php");


class ModeloMensaje
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    // Crear nuevo mensaje
    public function crearMensaje($titulo, $contenido, $enviado_por, $tipo_envio, $iddistrito = null, $iddepartamento = null)
    {
        // Validar tipo de envío
        if (!in_array($tipo_envio, ['general', 'distrito', 'departamento'])) {
            throw new Exception("Tipo de envío inválido");
        }

        // Validar que si es distrito o departamento, venga el ID correspondiente
        if ($tipo_envio == 'distrito' && empty($iddistrito)) {
            throw new Exception("Debe especificar un distrito");
        }

        if ($tipo_envio == 'departamento' && empty($iddepartamento)) {
            throw new Exception("Debe especificar un departamento");
        }

        $query = "INSERT INTO mensajes 
                  (titulo, contenido, enviado_por, tipo_envio, iddistrito, iddepartamento) 
                  VALUES (:titulo, :contenido, :enviado_por, :tipo_envio, :iddistrito, :iddepartamento)";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':contenido', $contenido);
        $stmt->bindParam(':enviado_por', $enviado_por);
        $stmt->bindParam(':tipo_envio', $tipo_envio);
        $stmt->bindParam(':iddistrito', $iddistrito);
        $stmt->bindParam(':iddepartamento', $iddepartamento);

        if ($stmt->execute()) {
            $idmensaje = $this->pdo->lastInsertId();

            // Distribuir el mensaje a los destinatarios
            if ($this->distribuirMensaje($idmensaje, $tipo_envio, $iddistrito, $iddepartamento)) {
                return $idmensaje;
            }
        }

        return false;
    }

    // Distribuir mensaje a destinatarios
    private function distribuirMensaje($idmensaje, $tipo_envio, $iddistrito = null, $iddepartamento = null)
    {
        $query = "INSERT INTO mensajes_recibidos (idmensaje, idusuario)
                  SELECT :idmensaje, u.idusuario
                  FROM usuario u
                  WHERE u.estado = 'activo'";

        switch ($tipo_envio) {
            case 'distrito':
                $query .= " AND u.distrito_id = :iddistrito";
                break;
            case 'departamento':
                // Obtener todos los usuarios cuyo distrito pertenece al departamento especificado
                $query .= " AND EXISTS (
                    SELECT 1 FROM distrito d
                    WHERE d.iddistrito = u.distrito_id
                    AND d.iddepartamento = :iddepartamento
                )";
                break;
            case 'general':
                // Todos los usuarios activos
                break;
        }

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idmensaje', $idmensaje);

        if ($tipo_envio == 'distrito' && $iddistrito) {
            $stmt->bindParam(':iddistrito', $iddistrito);
        }
        if ($tipo_envio == 'departamento' && $iddepartamento) {
            $stmt->bindParam(':iddepartamento', $iddepartamento);
        }

        return $stmt->execute();
    }

    // Obtener mensajes recibidos por usuario
    public function obtenerMensajesRecibidos($idusuario)
    {
        $query = "SELECT m.*, u.nombre as nombre_remitente,
                  mr.leido, mr.fecha_lectura
                  FROM mensajes m
                  INNER JOIN usuario u ON m.enviado_por = u.idusuario
                  INNER JOIN mensajes_recibidos mr ON m.idmensaje = mr.idmensaje
                  WHERE mr.idusuario = :idusuario
                  ORDER BY m.fecha_envio DESC";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idusuario', $idusuario);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener mensajes enviados por usuario
    public function obtenerMensajesEnviados($idusuario)
    {
        $query = "SELECT m.*, 
                  COUNT(mr.id) as total_destinatarios,
                  SUM(CASE WHEN mr.leido = 1 THEN 1 ELSE 0 END) as total_leidos
                  FROM mensajes m
                  LEFT JOIN mensajes_recibidos mr ON m.idmensaje = mr.idmensaje
                  WHERE m.enviado_por = :idusuario
                  GROUP BY m.idmensaje
                  ORDER BY m.fecha_envio DESC";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idusuario', $idusuario);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener un mensaje específico
    public function obtenerMensajePorId($idmensaje, $idusuario)
    {
        $query = "SELECT m.*, u.nombre as nombre_remitente,
                  mr.leido, mr.fecha_lectura
                  FROM mensajes m
                  INNER JOIN usuario u ON m.enviado_por = u.idusuario
                  LEFT JOIN mensajes_recibidos mr ON m.idmensaje = mr.idmensaje AND mr.idusuario = :idusuario
                  WHERE m.idmensaje = :idmensaje";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idmensaje', $idmensaje);
        $stmt->bindParam(':idusuario', $idusuario);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Marcar mensaje como leído
    public function marcarComoLeido($idmensaje, $idusuario)
    {
        $query = "UPDATE mensajes_recibidos 
                  SET leido = 1, fecha_lectura = NOW() 
                  WHERE idmensaje = :idmensaje AND idusuario = :idusuario";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idmensaje', $idmensaje);
        $stmt->bindParam(':idusuario', $idusuario);

        return $stmt->execute();
    }

    // Contar mensajes no leídos
    public function contarNoLeidos($idusuario)
    {
        try {
            $query = "SELECT COUNT(*) as total
                      FROM mensajes_recibidos
                      WHERE idusuario = :idusuario AND leido = 0";

            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':idusuario', $idusuario);
            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row['total'];
        } catch (PDOException $e) {
            // Si la tabla no existe, retornar 0
            error_log("Error al contar mensajes no leídos: " . $e->getMessage());
            return 0;
        }
    }

    // Eliminar mensaje
    public function eliminarMensaje($idmensaje)
    {
        $query = "DELETE FROM mensajes WHERE idmensaje = :idmensaje";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idmensaje', $idmensaje);

        return $stmt->execute();
    }

    // Obtener respuestas de un mensaje
    public function obtenerRespuestas($idmensaje)
    {
        $query = "SELECT r.*, u.nombre as nombre_autor, u.idusuario
                  FROM respuestas_mensaje r
                  INNER JOIN usuario u ON r.idusuario = u.idusuario
                  WHERE r.idmensaje = :idmensaje
                  ORDER BY r.fecha_respuesta ASC";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idmensaje', $idmensaje);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Agregar respuesta a un mensaje
    public function agregarRespuesta($idmensaje, $idusuario, $contenido)
    {
        $query = "INSERT INTO respuestas_mensaje (idmensaje, idusuario, contenido) 
                  VALUES (:idmensaje, :idusuario, :contenido)";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idmensaje', $idmensaje);
        $stmt->bindParam(':idusuario', $idusuario);
        $stmt->bindParam(':contenido', $contenido);

        return $stmt->execute();
    }

    // Verificar si un usuario puede ver un mensaje
    public function puedeVerMensaje($idmensaje, $idusuario)
    {
        // Verificar si es el remitente o un destinatario
        $query = "SELECT COUNT(*) as puede_ver
                  FROM mensajes m
                  LEFT JOIN mensajes_recibidos mr ON m.idmensaje = mr.idmensaje
                  WHERE m.idmensaje = :idmensaje 
                  AND (m.enviado_por = :idusuario OR mr.idusuario = :idusuario)";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idmensaje', $idmensaje);
        $stmt->bindParam(':idusuario', $idusuario);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['puede_ver'] > 0;
    }

    public function listarMensajes()
    {
        $query = "SELECT m.*, u.nombre as nombre_remitente,
                  COUNT(mr.id) as total_destinatarios
                  FROM mensajes m
                  INNER JOIN usuario u ON m.enviado_por = u.idusuario
                  LEFT JOIN mensajes_recibidos mr ON m.idmensaje = mr.idmensaje
                  GROUP BY m.idmensaje
                  ORDER BY m.fecha_envio DESC";

        $stmt = $this->pdo->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>