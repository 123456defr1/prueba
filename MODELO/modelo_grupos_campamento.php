<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_grupos_campamento
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    /**
     * Crear nuevo grupo
     */
    public function crearGrupo($idcampamento, $nombre_grupo, $color = null, $lider_idpersona = null, $descripcion = null)
    {
        try {
            $sql = "INSERT INTO grupo_evento (idactividad, nombre, lider_persona_id)
                    VALUES (:idactividad, :nombre, :lider_persona_id)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':idactividad' => $idcampamento,
                ':nombre' => $nombre_grupo,
                ':lider_persona_id' => $lider_idpersona
            ]);

            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error en crearGrupo: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar grupo
     */
    public function actualizarGrupo($idgrupo, $nombre_grupo, $color = null, $lider_idpersona = null, $descripcion = null)
    {
        try {
            $sql = "UPDATE grupo_evento 
                    SET nombre = :nombre, lider_persona_id = :lider_persona_id
                    WHERE idgrupo_evento = :idgrupo";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':idgrupo' => $idgrupo,
                ':nombre' => $nombre_grupo,
                ':lider_persona_id' => $lider_idpersona
            ]);
        } catch (PDOException $e) {
            error_log("Error en actualizarGrupo: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener grupo por ID
     */
    public function obtenerGrupo($idgrupo)
    {
        try {
            $sql = "SELECT g.*, a.nombre as nombre_actividad, p.nombre as lider_nombre,
                           (SELECT COUNT(*) FROM inscripcion_grupo WHERE idgrupo_evento = g.idgrupo_evento) as total_miembros
                    FROM grupo_evento g
                    INNER JOIN actividad a ON g.idactividad = a.idactividad
                    LEFT JOIN persona p ON g.lider_persona_id = p.idpersona
                    WHERE g.idgrupo_evento = :idgrupo";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idgrupo' => $idgrupo]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerGrupo: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Listar grupos de un campamento
     */
    public function listarGruposCampamento($idcampamento)
    {
        try {
            $sql = "SELECT g.*, a.nombre as nombre_actividad, p.nombre as lider_nombre,
                           (SELECT COUNT(*) FROM inscripcion_grupo WHERE idgrupo_evento = g.idgrupo_evento) as total_miembros
                    FROM grupo_evento g
                    INNER JOIN actividad a ON g.idactividad = a.idactividad
                    LEFT JOIN persona p ON g.lider_persona_id = p.idpersona
                    WHERE g.idactividad = :idcampamento
                    ORDER BY g.nombre";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idcampamento' => $idcampamento]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en listarGruposCampamento: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Eliminar grupo
     */
    public function eliminarGrupo($idgrupo)
    {
        try {
            // Las inscripciones se eliminan automáticamente por CASCADE
            $sql = "DELETE FROM grupo_evento WHERE idgrupo_evento = :idgrupo";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':idgrupo' => $idgrupo]);
        } catch (PDOException $e) {
            error_log("Error en eliminarGrupo: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Asignar líder al grupo
     */
    public function asignarLider($idgrupo, $lider_idpersona)
    {
        try {
            $sql = "UPDATE grupo_evento SET lider_persona_id = :lider_persona_id WHERE idgrupo_evento = :idgrupo";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':idgrupo' => $idgrupo,
                ':lider_persona_id' => $lider_idpersona
            ]);
        } catch (PDOException $e) {
            error_log("Error en asignarLider: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener miembros de un grupo
     */
    public function obtenerMiembrosGrupo($idgrupo)
    {
        try {
            $sql = "SELECT p.idpersona, p.nombre, p.genero, p.telefono, p.email,
                           i.idinscripcion, i.estado_pago
                    FROM inscripcion_grupo ig
                    INNER JOIN inscripcion i ON ig.idinscripcion = i.idinscripcion
                    INNER JOIN persona p ON i.idpersona = p.idpersona
                    WHERE ig.idgrupo_evento = :idgrupo
                    ORDER BY p.nombre";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idgrupo' => $idgrupo]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerMiembrosGrupo: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener grupos con sus miembros de una actividad
     */
    public function obtenerGruposConMiembros($idactividad)
    {
        try {
            // Obtener grupos
            $sql = "SELECT ge.idgrupo_evento, ge.nombre as nombre_grupo,
                           ge.lider_persona_id,
                           p_lider.nombre as nombre_lider
                    FROM grupo_evento ge
                    LEFT JOIN persona p_lider ON ge.lider_persona_id = p_lider.idpersona
                    WHERE ge.idactividad = :idactividad
                    ORDER BY ge.nombre";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idactividad' => $idactividad]);
            $grupos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Para cada grupo, obtener sus miembros
            foreach ($grupos as &$grupo) {
                $grupo['miembros'] = $this->obtenerMiembrosGrupo($grupo['idgrupo_evento']);
            }

            return $grupos;
        } catch (PDOException $e) {
            error_log("Error en obtenerGruposConMiembros: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener estadísticas de grupos de una actividad
     */
    public function obtenerEstadisticasGrupos($idactividad)
    {
        try {
            $grupos = $this->obtenerGruposConMiembros($idactividad);
            
            $totalGrupos = count($grupos);
            $totalParticipantes = 0;
            
            foreach ($grupos as $grupo) {
                $totalParticipantes += count($grupo['miembros']);
            }
            
            $promedioMiembros = $totalGrupos > 0 ? round($totalParticipantes / $totalGrupos, 1) : 0;
            
            return [
                'total_grupos' => $totalGrupos,
                'total_participantes' => $totalParticipantes,
                'promedio_miembros' => $promedioMiembros
            ];
        } catch (Exception $e) {
            error_log("Error en obtenerEstadisticasGrupos: " . $e->getMessage());
            return [
                'total_grupos' => 0,
                'total_participantes' => 0,
                'promedio_miembros' => 0
            ];
        }
    }
}
?>