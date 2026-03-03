<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_mensaje
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    // Enviar mensaje masivo
    public function enviarMensajeMasivo($titulo, $contenido, $tipo_envio, $iddistrito, $iddepartamento, $enviado_por)
    {
        try {
            $this->pdo->beginTransaction();

            // 1. Crear mensaje
            $sql = "INSERT INTO mensajes (titulo, contenido, enviado_por, tipo_envio, iddistrito, iddepartamento)
                    VALUES (:titulo, :contenido, :enviado_por, :tipo_envio, :iddistrito, :iddepartamento)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':titulo' => $titulo,
                ':contenido' => $contenido,
                ':enviado_por' => $enviado_por,
                ':tipo_envio' => $tipo_envio,
                ':iddistrito' => $iddistrito,
                ':iddepartamento' => $iddepartamento
            ]);

            $idmensaje = $this->pdo->lastInsertId();

            // 2. Obtener destinatarios según tipo
            $usuarios = $this->obtenerDestinatarios($tipo_envio, $iddistrito, $iddepartamento);

            // 3. Crear registros en mensajes_recibidos
            if (!empty($usuarios)) {
                $sql_recibidos = "INSERT INTO mensajes_recibidos (idmensaje, idusuario) VALUES (:idmensaje, :idusuario)";
                $stmt_recibidos = $this->pdo->prepare($sql_recibidos);

                foreach ($usuarios as $usuario) {
                    $stmt_recibidos->execute([
                        ':idmensaje' => $idmensaje,
                        ':idusuario' => $usuario['idusuario']
                    ]);
                }
            }

            $this->pdo->commit();
            return $idmensaje;

        } catch (PDOException $e) {
            $this->pdo->rollBack();
            error_log("Error en enviarMensajeMasivo: " . $e->getMessage());
            return false;
        }
    }

    // Obtener destinatarios según filtro
    private function obtenerDestinatarios($tipo_envio, $iddistrito, $iddepartamento)
    {
        try {
            $sql = "SELECT DISTINCT u.idusuario 
                    FROM usuario u
                    INNER JOIN persona p ON u.persona_id = p.idpersona
                    WHERE 1=1";

            $params = [];

            if ($tipo_envio == 'distrito' && $iddistrito) {
                $sql .= " AND u.distrito_id = :iddistrito";
                $params[':iddistrito'] = $iddistrito;
            } elseif ($tipo_envio == 'departamento' && $iddepartamento) {
                $sql .= " AND p.iddepartamento = :iddepartamento";
                $params[':iddepartamento'] = $iddepartamento;
            }
            // Si es 'general', no agrega filtros

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en obtenerDestinatarios: " . $e->getMessage());
            return [];
        }
    }

    // Obtener mensajes del usuario
    public function obtenerMensajesUsuario($idusuario, $solo_no_leidos = false)
    {
        try {
            $sql = "SELECT m.*, mr.leido, mr.fecha_lectura,
                           u.nombre as nombre_remitente
                    FROM mensajes m
                    INNER JOIN mensajes_recibidos mr ON m.idmensaje = mr.idmensaje
                    LEFT JOIN usuario u ON m.enviado_por = u.idusuario
                    WHERE mr.idusuario = :idusuario";

            if ($solo_no_leidos) {
                $sql .= " AND mr.leido = FALSE";
            }

            $sql .= " ORDER BY m.fecha_envio DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idusuario' => $idusuario]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en obtenerMensajesUsuario: " . $e->getMessage());
            return [];
        }
    }

    // Marcar mensaje como leído
    public function marcarComoLeido($idmensaje, $idusuario)
    {
        try {
            $sql = "UPDATE mensajes_recibidos 
                    SET leido = TRUE, fecha_lectura = NOW()
                    WHERE idmensaje = :idmensaje AND idusuario = :idusuario";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':idmensaje' => $idmensaje,
                ':idusuario' => $idusuario
            ]);

        } catch (PDOException $e) {
            error_log("Error en marcarComoLeido: " . $e->getMessage());
            return false;
        }
    }

    // Obtener estadísticas de un mensaje
    public function obtenerEstadisticas($idmensaje)
    {
        try {
            $sql = "SELECT 
                        COUNT(*) as total_destinatarios,
                        SUM(CASE WHEN leido = TRUE THEN 1 ELSE 0 END) as leidos,
                        SUM(CASE WHEN leido = FALSE THEN 1 ELSE 0 END) as no_leidos
                    FROM mensajes_recibidos
                    WHERE idmensaje = :idmensaje";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idmensaje' => $idmensaje]);
            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en obtenerEstadisticas: " . $e->getMessage());
            return null;
        }
    }

    // Contar mensajes no leídos
    public function contarNoLeidos($idusuario)
    {
        try {
            $sql = "SELECT COUNT(*) as total
                    FROM mensajes_recibidos
                    WHERE idusuario = :idusuario AND leido = FALSE";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idusuario' => $idusuario]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] ?? 0;

        } catch (PDOException $e) {
            error_log("Error en contarNoLeidos: " . $e->getMessage());
            return 0;
        }
    }

    // Verificar si usuario puede enviar mensajes masivos
    public function puedeEnviarMasivos($idusuario)
    {
        try {
            $sql = "SELECT r.nombre
                    FROM usuario u
                    INNER JOIN rol r ON u.idrol = r.idrol
                    WHERE u.idusuario = :idusuario
                    AND r.nombre IN ('admin', 'nacional')";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idusuario' => $idusuario]);
            return $stmt->fetch(PDO::FETCH_ASSOC) !== false;

        } catch (PDOException $e) {
            error_log("Error en puedeEnviarMasivos: " . $e->getMessage());
            return false;
        }
    }
}
?>