<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_directiva
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    /**
     * Crear nuevo miembro de directiva
     */
    public function crearDirectiva($idpersona, $iddepartamento, $cargo, $fecha_inicio = null, $fecha_fin = null)
    {
        try {
            $sql = "INSERT INTO directiva (idpersona, iddepartamento, cargo, fecha_inicio, fecha_fin, activo)
                    VALUES (:idpersona, :iddepartamento, :cargo, :fecha_inicio, :fecha_fin, TRUE)";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':idpersona' => $idpersona,
                ':iddepartamento' => $iddepartamento,
                ':cargo' => $cargo,
                ':fecha_inicio' => $fecha_inicio,
                ':fecha_fin' => $fecha_fin
            ]);
        } catch (PDOException $e) {
            error_log("Error en crearDirectiva: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar directiva
     */
    public function actualizarDirectiva($iddirectiva, $cargo, $fecha_inicio = null, $fecha_fin = null)
    {
        try {
            $sql = "UPDATE directiva 
                    SET cargo = :cargo, fecha_inicio = :fecha_inicio, fecha_fin = :fecha_fin
                    WHERE iddirectiva = :iddirectiva";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':iddirectiva' => $iddirectiva,
                ':cargo' => $cargo,
                ':fecha_inicio' => $fecha_inicio,
                ':fecha_fin' => $fecha_fin
            ]);
        } catch (PDOException $e) {
            error_log("Error en actualizarDirectiva: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener directiva por ID
     */
    public function obtenerDirectiva($iddirectiva)
    {
        try {
            $sql = "SELECT d.*, p.nombre as nombre_persona, dep.nombre as nombre_departamento
                    FROM directiva d
                    INNER JOIN persona p ON d.idpersona = p.idpersona
                    INNER JOIN departamento dep ON d.iddepartamento = dep.iddepartamento
                    WHERE d.iddirectiva = :iddirectiva";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':iddirectiva' => $iddirectiva]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerDirectiva: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Listar directiva activa por departamento
     */
    public function listarDirectivaPorDepartamento($iddepartamento, $solo_activos = true)
    {
        try {
            $sql = "SELECT d.*, p.nombre as nombre_persona, dep.nombre as nombre_departamento
                    FROM directiva d
                    INNER JOIN persona p ON d.idpersona = p.idpersona
                    INNER JOIN departamento dep ON d.iddepartamento = dep.iddepartamento
                    WHERE d.iddepartamento = :iddepartamento";

            if ($solo_activos) {
                $sql .= " AND d.activo = TRUE";
            }

            $sql .= " ORDER BY d.fecha_inicio DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':iddepartamento' => $iddepartamento]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en listarDirectivaPorDepartamento: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Desactivar miembro de directiva
     */
    public function desactivarDirectiva($iddirectiva)
    {
        try {
            $sql = "UPDATE directiva SET activo = FALSE WHERE iddirectiva = :iddirectiva";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':iddirectiva' => $iddirectiva]);
        } catch (PDOException $e) {
            error_log("Error en desactivarDirectiva: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener directiva activa de un departamento
     */
    public function obtenerDirectivaActiva($iddepartamento)
    {
        try {
            $sql = "SELECT d.*, p.nombre as nombre_persona, p.genero, dep.nombre as nombre_departamento
                    FROM directiva d
                    INNER JOIN persona p ON d.idpersona = p.idpersona
                    INNER JOIN departamento dep ON d.iddepartamento = dep.iddepartamento
                    WHERE d.iddepartamento = :iddepartamento AND d.activo = TRUE
                    ORDER BY 
                        CASE d.cargo
                            WHEN 'Presidente' THEN 1
                            WHEN 'Vicepresidente' THEN 2
                            WHEN 'Secretario' THEN 3
                            ELSE 4
                        END";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':iddepartamento' => $iddepartamento]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerDirectivaActiva: " . $e->getMessage());
            return [];
        }
    }
}
?>