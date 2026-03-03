<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_personas_grupos
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    /**
     * Asignar persona a un grupo
     */
    public function asignarPersona($idgrupo, $idpersona)
    {
        try {
            $sql = "INSERT INTO personas_grupos (idgrupo, idpersona)
                    VALUES (:idgrupo, :idpersona)";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':idgrupo' => $idgrupo,
                ':idpersona' => $idpersona
            ]);
        } catch (PDOException $e) {
            // Error por duplicado (persona ya en el grupo)
            if ($e->getCode() == 23000) {
                error_log("Persona ya asignada al grupo");
                return false;
            }
            error_log("Error en asignarPersona: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Remover persona de un grupo
     */
    public function removerPersona($idgrupo, $idpersona)
    {
        try {
            $sql = "DELETE FROM personas_grupos 
                    WHERE idgrupo = :idgrupo AND idpersona = :idpersona";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':idgrupo' => $idgrupo,
                ':idpersona' => $idpersona
            ]);
        } catch (PDOException $e) {
            error_log("Error en removerPersona: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener todas las personas de un grupo
     */
    public function obtenerPersonasGrupo($idgrupo)
    {
        try {
            $sql = "SELECT pg.*, p.nombre, p.genero, p.edad, 
                           i.nombre as nombre_iglesia, d.nombre as nombre_distrito
                    FROM personas_grupos pg
                    INNER JOIN persona p ON pg.idpersona = p.idpersona
                    LEFT JOIN iglesia i ON p.idiglesia = i.idiglesia
                    LEFT JOIN distrito d ON p.iddistrito = d.iddistrito
                    WHERE pg.idgrupo = :idgrupo
                    ORDER BY p.nombre";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idgrupo' => $idgrupo]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerPersonasGrupo: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener el grupo de una persona en un campamento específico
     */
    public function obtenerGrupoPersona($idpersona, $idcampamento)
    {
        try {
            $sql = "SELECT g.*, pg.fecha_asignacion
                    FROM personas_grupos pg
                    INNER JOIN grupos_campamento g ON pg.idgrupo = g.idgrupo
                    WHERE pg.idpersona = :idpersona AND g.idcampamento = :idcampamento";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':idpersona' => $idpersona,
                ':idcampamento' => $idcampamento
            ]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerGrupoPersona: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Reasignar persona a otro grupo (cambiar de grupo)
     */
    public function reasignarPersona($idpersona, $nuevo_idgrupo, $idcampamento)
    {
        try {
            $this->pdo->beginTransaction();

            // Obtener el grupo actual
            $grupo_actual = $this->obtenerGrupoPersona($idpersona, $idcampamento);

            if ($grupo_actual) {
                // Remover del grupo actual
                $this->removerPersona($grupo_actual['idgrupo'], $idpersona);
            }

            // Asignar al nuevo grupo
            $resultado = $this->asignarPersona($nuevo_idgrupo, $idpersona);

            $this->pdo->commit();
            return $resultado;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Error en reasignarPersona: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Contar personas por grupo en un campamento
     */
    public function contarPersonasPorGrupo($idcampamento)
    {
        try {
            $sql = "SELECT g.idgrupo, g.nombre_grupo, g.color, COUNT(pg.idpersona) as total
                    FROM grupos_campamento g
                    LEFT JOIN personas_grupos pg ON g.idgrupo = pg.idgrupo
                    WHERE g.idcampamento = :idcampamento
                    GROUP BY g.idgrupo
                    ORDER BY g.nombre_grupo";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idcampamento' => $idcampamento]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en contarPersonasPorGrupo: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener grupo asignado por inscripción
     */
    public function obtenerGrupoPorInscripcion($idinscripcion)
    {
        try {
            $sql = "SELECT g.*, pg.fecha_asignacion
                    FROM personas_grupos pg
                    INNER JOIN grupos_campamento g ON pg.idgrupo = g.idgrupo
                    INNER JOIN inscripcion i ON i.idpersona = pg.idpersona AND i.idactividad = g.idcampamento
                    WHERE i.idinscripcion = :idinscripcion";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idinscripcion' => $idinscripcion]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerGrupoPorInscripcion: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Verificar si una persona tiene grupo asignado en un campamento
     */
    public function verificarAsignacionGrupo($idpersona, $idactividad)
    {
        try {
            $sql = "SELECT g.*, pg.fecha_asignacion
                    FROM personas_grupos pg
                    INNER JOIN grupos_campamento g ON pg.idgrupo = g.idgrupo
                    WHERE pg.idpersona = :idpersona AND g.idcampamento = :idactividad";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':idpersona' => $idpersona,
                ':idactividad' => $idactividad
            ]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en verificarAsignacionGrupo: " . $e->getMessage());
            return null;
        }
    }
}
?>