<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_galeria_multimedia
{

    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    /**
     * Subir nuevo archivo multimedia
     */
    public function subirMultimedia($idactividad, $tipo, $url_archivo, $subido_por_usuario_id = null, $titulo = null)
    {
        try {
            $sql = "INSERT INTO galeria_multimedia (idactividad, tipo, titulo, url_archivo, subido_por_usuario_id) 
                    VALUES (:idactividad, :tipo, :titulo, :url_archivo, :subido_por_usuario_id)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':idactividad' => $idactividad,
                ':tipo' => $tipo,
                ':titulo' => $titulo,
                ':url_archivo' => $url_archivo,
                ':subido_por_usuario_id' => $subido_por_usuario_id
            ]);

            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error al subir multimedia: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener toda la galería de un campamento
     */
    public function obtenerGaleriaCampamento($idactividad, $tipo = null)
    {
        try {
            $sql = "SELECT gm.*, 
                           u.nombre as subido_por_nombre,
                           a.nombre as campamento_nombre
                    FROM galeria_multimedia gm
                    LEFT JOIN usuario u ON gm.subido_por_usuario_id = u.idusuario
                    LEFT JOIN actividad a ON gm.idactividad = a.idactividad
                    WHERE gm.idactividad = :idactividad";

            if ($tipo) {
                $sql .= " AND gm.tipo = :tipo";
            }

            $sql .= " ORDER BY gm.fecha_subida DESC";

            $stmt = $this->pdo->prepare($sql);
            $params = [':idactividad' => $idactividad];

            if ($tipo) {
                $params[':tipo'] = $tipo;
            }

            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener galería: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener solo fotos de un campamento
     */
    public function obtenerFotosCampamento($idactividad)
    {
        return $this->obtenerGaleriaCampamento($idactividad, 'foto');
    }

    /**
     * Obtener solo videos de un campamento
     */
    public function obtenerVideosCampamento($idactividad)
    {
        return $this->obtenerGaleriaCampamento($idactividad, 'video');
    }

    /**
     * Obtener un archivo multimedia por ID
     */
    public function obtenerMultimediaPorId($idmultimedia)
    {
        try {
            $sql = "SELECT gm.*, 
                           u.nombre as subido_por_nombre,
                           a.nombre as campamento_nombre
                    FROM galeria_multimedia gm
                    LEFT JOIN usuario u ON gm.subido_por_usuario_id = u.idusuario
                    LEFT JOIN actividad a ON gm.idactividad = a.idactividad
                    WHERE gm.idmultimedia = :idmultimedia";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idmultimedia' => $idmultimedia]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener multimedia: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Eliminar archivo multimedia
     */
    public function eliminarMultimedia($idmultimedia)
    {
        try {
            // Primero obtener la información para eliminar el archivo físico
            $multimedia = $this->obtenerMultimediaPorId($idmultimedia);

            if (!$multimedia) {
                return false;
            }

            // Eliminar de la base de datos
            $sql = "DELETE FROM galeria_multimedia WHERE idmultimedia = :idmultimedia";
            $stmt = $this->pdo->prepare($sql);
            $resultado = $stmt->execute([':idmultimedia' => $idmultimedia]);

            // Eliminar archivo físico si existe
            if ($resultado && file_exists($multimedia['url_archivo'])) {
                unlink($multimedia['url_archivo']);
            }

            return $resultado;
        } catch (PDOException $e) {
            error_log("Error al eliminar multimedia: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Contar archivos multimedia de un campamento
     */
    public function contarMultimediaCampamento($idactividad, $tipo = null)
    {
        try {
            $sql = "SELECT COUNT(*) as total 
                    FROM galeria_multimedia 
                    WHERE idactividad = :idactividad";

            if ($tipo) {
                $sql .= " AND tipo = :tipo";
            }

            $stmt = $this->pdo->prepare($sql);
            $params = [':idactividad' => $idactividad];

            if ($tipo) {
                $params[':tipo'] = $tipo;
            }

            $stmt->execute($params);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'];
        } catch (PDOException $e) {
            error_log("Error al contar multimedia: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Obtener últimas fotos subidas (para mostrar en inicio)
     */
    public function obtenerUltimasFotos($limite = 12)
    {
        try {
            $sql = "SELECT gm.*, 
                           a.nombre as campamento_nombre
                    FROM galeria_multimedia gm
                    INNER JOIN actividad a ON gm.idactividad = a.idactividad
                    WHERE gm.tipo = 'foto'
                    ORDER BY gm.fecha_subida DESC
                    LIMIT :limite";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener últimas fotos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener fotos de actividades de un departamento específico
     * @param int $iddepartamento - ID del departamento
     * @param int $limite - Número máximo de fotos a devolver
     * @return array - Array de fotos con información de la actividad
     */
    public function obtenerFotosPorDepartamento($iddepartamento, $limite = 8)
    {
        try {
            $sql = "SELECT gm.*, 
                           a.nombre as actividad_nombre,
                           a.tipo as actividad_tipo,
                           a.fecha_inicio,
                           a.fecha_fin
                    FROM galeria_multimedia gm
                    INNER JOIN actividad a ON gm.idactividad = a.idactividad
                    WHERE a.iddepartamento = :iddepartamento
                    AND gm.tipo = 'foto'
                    ORDER BY a.fecha_inicio DESC, gm.fecha_subida DESC
                    LIMIT :limite";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':iddepartamento', $iddepartamento, PDO::PARAM_INT);
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener fotos por departamento: " . $e->getMessage());
            return [];
        }
    }
}
?>