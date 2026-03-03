<?php
include_once(__DIR__ . "/../config/database.php");

class ModeloConversacion
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    public function crearConversacion($titulo, $tipo, $descripcion, $idcampamento, $creado_por, $asignado_a = null)
    {
        try {
            $sql = "INSERT INTO conversaciones (titulo, tipo, descripcion, idcampamento, creado_por, asignado_a, estado, fecha_creacion)
                    VALUES (:titulo, :tipo, :descripcion, :idcampamento, :creado_por, :asignado_a, 'abierto', NOW())";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':titulo' => $titulo,
                ':tipo' => $tipo,
                ':descripcion' => $descripcion,
                ':idcampamento' => $idcampamento,
                ':creado_por' => $creado_por,
                ':asignado_a' => $asignado_a
            ]);

            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error en crearConversacion: " . $e->getMessage());
            return false;
        }
    }

    public function obtenerConversacionesPorUsuario($idusuario)
    {
        try {
            $sql = "SELECT c.*, 
                           u1.nombre as creador_nombre,
                           u2.nombre as asignado_nombre,
                           (SELECT COUNT(*) FROM mensajes_conversacion mc WHERE mc.idconversacion = c.idconversacion) as total_mensajes,
                           (SELECT COUNT(*) FROM participantes_conversacion pc WHERE pc.idconversacion = c.idconversacion) as total_participantes
                    FROM conversaciones c
                    LEFT JOIN usuario u1 ON c.creado_por = u1.idusuario
                    LEFT JOIN usuario u2 ON c.asignado_a = u2.idusuario
                    WHERE c.creado_por = :idusuario 
                       OR c.asignado_a = :idusuario
                       OR c.idconversacion IN (
                           SELECT idconversacion FROM participantes_conversacion WHERE idusuario = :idusuario
                       )
                    ORDER BY c.fecha_actualizacion DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idusuario' => $idusuario]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerConversacionesPorUsuario: " . $e->getMessage());
            return [];
        }
    }

    public function obtenerConversacionPorId($idconversacion)
    {
        try {
            $sql = "SELECT c.*, 
                           u1.nombre as creador_nombre,
                           u2.nombre as asignado_nombre
                    FROM conversaciones c
                    LEFT JOIN usuario u1 ON c.creado_por = u1.idusuario
                    LEFT JOIN usuario u2 ON c.asignado_a = u2.idusuario
                    WHERE c.idconversacion = :idconversacion";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idconversacion' => $idconversacion]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerConversacionPorId: " . $e->getMessage());
            return false;
        }
    }

    public function actualizarEstado($idconversacion, $estado)
    {
        try {
            $sql = "UPDATE conversaciones SET estado = :estado, fecha_actualizacion = NOW() WHERE idconversacion = :idconversacion";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':estado' => $estado,
                ':idconversacion' => $idconversacion
            ]);
        } catch (PDOException $e) {
            error_log("Error en actualizarEstado: " . $e->getMessage());
            return false;
        }
    }

    public function agregarParticipante($idconversacion, $idusuario)
    {
        try {
            $sql = "INSERT INTO participantes_conversacion (idconversacion, idusuario, fecha_union)
                    VALUES (:idconversacion, :idusuario, NOW())
                    ON DUPLICATE KEY UPDATE fecha_union = NOW()";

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

    public function obtenerParticipantes($idconversacion)
    {
        try {
            $sql = "SELECT pc.*, u.nombre, u.email
                    FROM participantes_conversacion pc
                    INNER JOIN usuario u ON pc.idusuario = u.idusuario
                    WHERE pc.idconversacion = :idconversacion
                    ORDER BY pc.fecha_union ASC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idconversacion' => $idconversacion]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerParticipantes: " . $e->getMessage());
            return [];
        }
    }

    public function eliminarConversacion($idconversacion)
    {
        try {
            $sql = "DELETE FROM conversaciones WHERE idconversacion = :idconversacion";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':idconversacion' => $idconversacion]);
        } catch (PDOException $e) {
            error_log("Error en eliminarConversacion: " . $e->getMessage());
            return false;
        }
    }

    public function contarConversacionesAbiertas($idusuario)
    {
        try {
            $sql = "SELECT COUNT(*) as total
                    FROM conversaciones c
                    WHERE (c.creado_por = :idusuario OR c.asignado_a = :idusuario)
                    AND c.estado != 'cerrado'";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idusuario' => $idusuario]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado['total'] ?? 0;
        } catch (PDOException $e) {
            error_log("Error en contarConversacionesAbiertas: " . $e->getMessage());
            return 0;
        }
    }

    // Obtener info completa de conversación
    public function obtenerConversacion($idconversacion)
    {
        try {
            $sql = "SELECT c.*, a.nombre as nombre_actividad, d.nombre as nombre_distrito,
                           u1.nombre as creador_nombre,
                           u2.nombre as asignado_nombre
                    FROM conversaciones c
                    LEFT JOIN actividad a ON c.idactividad = a.idactividad
                    LEFT JOIN distrito d ON c.iddistrito = d.iddistrito
                    LEFT JOIN usuario u1 ON c.creado_por = u1.idusuario
                    LEFT JOIN usuario u2 ON c.asignado_a = u2.idusuario
                    WHERE c.idconversacion = :idconversacion";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idconversacion' => $idconversacion]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerConversacion: " . $e->getMessage());
            return false;
        }
    }
    public function buscarConversaciones($termino, $idusuario, $limite = 20, $offset = 0)
    {
        try {
            $sql = "SELECT DISTINCT c.*, 
                    (SELECT COUNT(*) FROM mensajes_conversacion m WHERE m.idconversacion = c.idconversacion) as total_mensajes
                    FROM conversaciones c
                    JOIN participantes_conversacion p ON c.idconversacion = p.idconversacion
                    WHERE p.idusuario = :usuario_id 
                    AND (c.titulo LIKE :termino OR c.descripcion LIKE :termino2)
                    ORDER BY c.fecha_actualizacion DESC
                    LIMIT :limite OFFSET :offset";

            $stmt = $this->pdo->prepare($sql);
            $terminoBusqueda = "%$termino%";
            $stmt->bindValue(':usuario_id', $idusuario, PDO::PARAM_INT);
            $stmt->bindValue(':termino', $terminoBusqueda, PDO::PARAM_STR);
            $stmt->bindValue(':termino2', $terminoBusqueda, PDO::PARAM_STR);
            $stmt->bindValue(':limite', (int) $limite, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en buscarConversaciones: " . $e->getMessage());
            return [];
        }
    }

    public function contarBusquedaConversaciones($termino, $idusuario)
    {
        try {
            $sql = "SELECT COUNT(DISTINCT c.idconversacion) as total 
                    FROM conversaciones c
                    JOIN participantes_conversacion p ON c.idconversacion = p.idconversacion
                    WHERE p.idusuario = :usuario_id 
                    AND (c.titulo LIKE :termino OR c.descripcion LIKE :termino2)";

            $stmt = $this->pdo->prepare($sql);
            $terminoBusqueda = "%$termino%";
            $stmt->bindValue(':usuario_id', $idusuario, PDO::PARAM_INT);
            $stmt->bindValue(':termino', $terminoBusqueda, PDO::PARAM_STR);
            $stmt->bindValue(':termino2', $terminoBusqueda, PDO::PARAM_STR);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int) $result['total'];
        } catch (PDOException $e) {
            error_log("Error en contarBusquedaConversaciones: " . $e->getMessage());
            return 0;
        }
    }

    // --- MÉTODOS PARA ADMINISTRADOR ---

    public function listarTodasConversaciones($limite = 20, $offset = 0)
    {
        try {
            $sql = "SELECT c.*, 
                           u1.nombre as creador_nombre,
                           u2.nombre as asignado_nombre,
                           (SELECT COUNT(*) FROM mensajes_conversacion mc WHERE mc.idconversacion = c.idconversacion) as total_mensajes,
                           (SELECT mensaje FROM mensajes_conversacion mc2 WHERE mc2.idconversacion = c.idconversacion ORDER BY fecha_envio DESC LIMIT 1) as ultimo_mensaje,
                           (SELECT fecha_envio FROM mensajes_conversacion mc3 WHERE mc3.idconversacion = c.idconversacion ORDER BY fecha_envio DESC LIMIT 1) as fecha_ultimo_mensaje
                    FROM conversaciones c
                    LEFT JOIN usuario u1 ON c.creado_por = u1.idusuario
                    LEFT JOIN usuario u2 ON c.asignado_a = u2.idusuario
                    ORDER BY c.fecha_actualizacion DESC
                    LIMIT :limite OFFSET :offset";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':limite', (int) $limite, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en listarTodasConversaciones: " . $e->getMessage());
            return [];
        }
    }

    public function buscarConversacionesGlobal($termino, $limite = 20, $offset = 0)
    {
        try {
            $sql = "SELECT DISTINCT c.*, 
                    u1.nombre as creador_nombre,
                    (SELECT COUNT(*) FROM mensajes_conversacion m WHERE m.idconversacion = c.idconversacion) as total_mensajes,
                    (SELECT mensaje FROM mensajes_conversacion mc2 WHERE mc2.idconversacion = c.idconversacion ORDER BY fecha_envio DESC LIMIT 1) as ultimo_mensaje
                    FROM conversaciones c
                    LEFT JOIN usuario u1 ON c.creado_por = u1.idusuario
                    LEFT JOIN participantes_conversacion p ON c.idconversacion = p.idconversacion
                    LEFT JOIN usuario u_part ON p.idusuario = u_part.idusuario
                    WHERE c.titulo LIKE :termino 
                       OR c.descripcion LIKE :termino2
                       OR u1.nombre LIKE :termino3
                       OR u_part.nombre LIKE :termino4
                    ORDER BY c.fecha_actualizacion DESC
                    LIMIT :limite OFFSET :offset";

            $stmt = $this->pdo->prepare($sql);
            $terminoBusqueda = "%$termino%";
            $stmt->bindValue(':termino', $terminoBusqueda, PDO::PARAM_STR);
            $stmt->bindValue(':termino2', $terminoBusqueda, PDO::PARAM_STR);
            $stmt->bindValue(':termino3', $terminoBusqueda, PDO::PARAM_STR);
            $stmt->bindValue(':termino4', $terminoBusqueda, PDO::PARAM_STR);
            $stmt->bindValue(':limite', (int) $limite, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en buscarConversacionesGlobal: " . $e->getMessage());
            return [];
        }
    }
}
?>