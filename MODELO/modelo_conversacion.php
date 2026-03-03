<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_conversacion
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    // Crear conversación (incluyendo para campamentos)
    public function crearConversacion($titulo, $tipo, $idcampamento, $creado_por, $descripcion = null)
    {
        try {
            $sql = "INSERT INTO conversaciones (titulo, tipo, idactividad, descripcion, creado_por)
                    VALUES (:titulo, :tipo, :idactividad, :descripcion, :creado_por)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':titulo' => $titulo,
                ':tipo' => $tipo,
                ':idactividad' => $idcampamento,
                ':descripcion' => $descripcion,
                ':creado_por' => $creado_por
            ]);

            return $this->pdo->lastInsertId();

        } catch (PDOException $e) {
            error_log("Error en crearConversacion: " . $e->getMessage());
            return false;
        }
    }

    // Agregar participante a conversación
    public function agregarParticipante($idconversacion, $idusuario)
    {
        try {
            $sql = "INSERT IGNORE INTO participantes_conversacion (idconversacion, idusuario)
                    VALUES (:idconversacion, :idusuario)";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':idconversacion' => $idconversacion,
                ':idusuario' => $idusuario
            ]);

        } catch (PDOException $e) {
            error_log("Error en agregarParticipante: " . $e->getMessage());
            return false;
        }
    }

    // Obtener conversación de un campamento
    public function obtenerConversacionCampamento($idactividad)
    {
        try {
            $sql = "SELECT * FROM conversaciones
                    WHERE tipo IN ('campamento', 'convencion') AND idactividad = :idactividad
                    LIMIT 1";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idactividad' => $idactividad]);
            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en obtenerConversacionCampamento: " . $e->getMessage());
            return false;
        }
    }

    // Verificar si usuario puede acceder a chat de campamento
    public function puedeAccederChatCampamento($idusuario, $idactividad)
    {
        try {
            // Verificar rol del usuario
            $sql_rol = "SELECT r.rol
                        FROM usuario u
                        INNER JOIN rol r ON u.idrol = r.idrol
                        WHERE u.idusuario = :idusuario";

            $stmt_rol = $this->pdo->prepare($sql_rol);
            $stmt_rol->execute([':idusuario' => $idusuario]);
            $rol = $stmt_rol->fetch(PDO::FETCH_ASSOC);

            // Admin, Nacional, Distrital tienen acceso directo
            if ($rol && in_array($rol['rol'], ['admin', 'nacional', 'distrital'])) {
                return true;
            }

            // Miembros solo si tienen pago validado
            $sql_pago = "SELECT COUNT(*) as tiene_acceso
                         FROM inscripcion
                         WHERE idactividad = :idactividad
                         AND idusuario = :idusuario
                         AND estado_pago IN ('validado', 'pagado')";

            $stmt_pago = $this->pdo->prepare($sql_pago);
            $stmt_pago->execute([
                ':idactividad' => $idactividad,
                ':idusuario' => $idusuario
            ]);

            $result = $stmt_pago->fetch(PDO::FETCH_ASSOC);
            return $result['tiene_acceso'] > 0;

        } catch (PDOException $e) {
            error_log("Error en puedeAccederChatCampamento: " . $e->getMessage());
            return false;
        }
    }

    // Enviar mensaje en conversación
    public function enviarMensaje($idconversacion, $id_emisor, $mensaje, $archivo = null)
    {
        try {
            $sql = "INSERT INTO mensajes_conversacion (idconversacion, id_emisor, mensaje, archivo)
                    VALUES (:idconversacion, :id_emisor, :mensaje, :archivo)";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':idconversacion' => $idconversacion,
                ':id_emisor' => $id_emisor,
                ':mensaje' => $mensaje,
                ':archivo' => $archivo
            ]);

        } catch (PDOException $e) {
            error_log("Error en enviarMensaje: " . $e->getMessage());
            return false;
        }
    }

    // Obtener mensajes de una conversación
    public function obtenerMensajes($idconversacion, $limit = 100)
    {
        try {
            $sql = "SELECT mc.*, u.nombre as nombre_emisor, u.email as email_emisor
                    FROM mensajes_conversacion mc
                    INNER JOIN usuario u ON mc.id_emisor = u.idusuario
                    WHERE mc.idconversacion = :idconversacion
                    ORDER BY mc.fecha_envio DESC
                    LIMIT :limit";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':idconversacion', $idconversacion, PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();

            $mensajes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return array_reverse($mensajes); // Orden cronológico

        } catch (PDOException $e) {
            error_log("Error en obtenerMensajes: " . $e->getMessage());
            return [];
        }
    }

    // Obtener participantes de una conversación
    public function obtenerParticipantes($idconversacion)
    {
        try {
            $sql = "SELECT u.idusuario, u.nombre, u.email, r.nombre as rol
                    FROM participantes_conversacion pc
                    INNER JOIN usuario u ON pc.idusuario = u.idusuario
                    INNER JOIN rol r ON u.idrol = r.idrol
                    WHERE pc.idconversacion = :idconversacion
                    ORDER BY u.nombre";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idconversacion' => $idconversacion]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en obtenerParticipantes: " . $e->getMessage());
            return [];
        }
    }

    // Obtener info completa de conversación
    public function obtenerConversacion($idconversacion)
    {
        try {
            $sql = "SELECT c.*, a.nombre as nombre_actividad, d.nombre as nombre_distrito
                    FROM conversaciones c
                    LEFT JOIN actividad a ON c.idactividad = a.idactividad
                    LEFT JOIN distrito d ON c.iddistrito = d.iddistrito
                    WHERE c.idconversacion = :idconversacion";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idconversacion' => $idconversacion]);
            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en obtenerConversacion: " . $e->getMessage());
            return false;
        }
    }
}
?>