<?php
require_once __DIR__ . '/../config/database.php';

class ModeloDormitorio {
    private $pdo;

    public function __construct() {
        $this->pdo = getConnection();
    }

    /**
     * Obtener todos los dormitorios
     */
    public function obtenerTodos() {
        try {
            $stmt = $this->pdo->query("
                SELECT d.*, a.nombre as nombre_actividad
                FROM dormitorio d
                LEFT JOIN actividad a ON d.idactividad = a.idactividad
                ORDER BY d.idactividad DESC, d.nombre
            ");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener dormitorios: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener dormitorios por actividad
     */
    public function obtenerPorActividad($idactividad) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT d.*,
                    (SELECT COUNT(*) FROM asignacion_dormitorio ad WHERE ad.iddormitorio = d.iddormitorio) as ocupados,
                    (d.capacidad - (SELECT COUNT(*) FROM asignacion_dormitorio ad WHERE ad.iddormitorio = d.iddormitorio)) as disponibles
                FROM dormitorio d
                WHERE d.idactividad = :idactividad
                ORDER BY d.nombre
            ");
            $stmt->execute(['idactividad' => $idactividad]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener dormitorios por actividad: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener un dormitorio por ID
     */
    public function obtenerPorId($iddormitorio) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT d.*, a.nombre as nombre_actividad,
                    (SELECT COUNT(*) FROM asignacion_dormitorio ad WHERE ad.iddormitorio = d.iddormitorio) as ocupados,
                    (d.capacidad - (SELECT COUNT(*) FROM asignacion_dormitorio ad WHERE ad.iddormitorio = d.iddormitorio)) as disponibles
                FROM dormitorio d
                LEFT JOIN actividad a ON d.idactividad = a.idactividad
                WHERE d.iddormitorio = :iddormitorio
            ");
            $stmt->execute(['iddormitorio' => $iddormitorio]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener dormitorio: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Crear un nuevo dormitorio
     */
    public function crear($datos) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO dormitorio (idactividad, nombre, capacidad, genero_permitido)
                VALUES (:idactividad, :nombre, :capacidad, :genero_permitido)
            ");
            
            $resultado = $stmt->execute([
                'idactividad' => $datos['idactividad'],
                'nombre' => $datos['nombre'],
                'capacidad' => $datos['capacidad'] ?? null,
                'genero_permitido' => $datos['genero_permitido'] ?? 'Mixto'
            ]);

            return $resultado ? $this->pdo->lastInsertId() : false;
        } catch (PDOException $e) {
            error_log("Error al crear dormitorio: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar un dormitorio
     */
    public function actualizar($iddormitorio, $datos) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE dormitorio
                SET nombre = :nombre,
                    capacidad = :capacidad,
                    genero_permitido = :genero_permitido
                WHERE iddormitorio = :iddormitorio
            ");
            
            return $stmt->execute([
                'iddormitorio' => $iddormitorio,
                'nombre' => $datos['nombre'],
                'capacidad' => $datos['capacidad'] ?? null,
                'genero_permitido' => $datos['genero_permitido'] ?? 'Mixto'
            ]);
        } catch (PDOException $e) {
            error_log("Error al actualizar dormitorio: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar un dormitorio
     */
    public function eliminar($iddormitorio) {
        try {
            // Verificar si tiene asignaciones
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) as total FROM asignacion_dormitorio WHERE iddormitorio = :iddormitorio
            ");
            $stmt->execute(['iddormitorio' => $iddormitorio]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result['total'] > 0) {
                return ['error' => 'No se puede eliminar el dormitorio porque tiene asignaciones'];
            }

            $stmt = $this->pdo->prepare("DELETE FROM dormitorio WHERE iddormitorio = :iddormitorio");
            return $stmt->execute(['iddormitorio' => $iddormitorio]);
        } catch (PDOException $e) {
            error_log("Error al eliminar dormitorio: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener dormitorios disponibles para una persona (por género)
     */
    public function obtenerDisponiblesPorGenero($idactividad, $genero) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT d.*,
                    (SELECT COUNT(*) FROM asignacion_dormitorio ad WHERE ad.iddormitorio = d.iddormitorio) as ocupados,
                    (d.capacidad - (SELECT COUNT(*) FROM asignacion_dormitorio ad WHERE ad.iddormitorio = d.iddormitorio)) as disponibles
                FROM dormitorio d
                WHERE d.idactividad = :idactividad
                AND (d.genero_permitido = :genero OR d.genero_permitido = 'Mixto')
                AND d.capacidad > (SELECT COUNT(*) FROM asignacion_dormitorio ad WHERE ad.iddormitorio = d.iddormitorio)
                ORDER BY d.nombre
            ");
            $stmt->execute([
                'idactividad' => $idactividad,
                'genero' => $genero
            ]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener dormitorios disponibles: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Verificar si un dormitorio tiene capacidad disponible
     */
    public function tieneCapacidadDisponible($iddormitorio) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    d.capacidad,
                    COUNT(ad.idasignacion) as ocupados
                FROM dormitorio d
                LEFT JOIN asignacion_dormitorio ad ON d.iddormitorio = ad.iddormitorio
                WHERE d.iddormitorio = :iddormitorio
                GROUP BY d.iddormitorio, d.capacidad
            ");
            $stmt->execute(['iddormitorio' => $iddormitorio]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$result) return false;
            
            return $result['ocupados'] < $result['capacidad'];
        } catch (PDOException $e) {
            error_log("Error al verificar capacidad: " . $e->getMessage());
            return false;
        }
    }
}
?>
