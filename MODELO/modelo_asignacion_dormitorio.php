<?php
require_once __DIR__ . '/../config/database.php';

class ModeloAsignacionDormitorio {
    private $pdo;

    public function __construct() {
        $this->pdo = getConnection();
    }

    /**
     * Obtener todas las asignaciones
     */
    public function obtenerTodas() {
        try {
            $stmt = $this->pdo->query("
                SELECT ad.*,
                    p.nombre as nombre_persona,
                    p.genero,
                    d.nombre as nombre_dormitorio,
                    d.genero_permitido,
                    a.nombre as nombre_actividad
                FROM asignacion_dormitorio ad
                INNER JOIN inscripcion i ON ad.idinscripcion = i.idinscripcion
                INNER JOIN persona p ON i.idpersona = p.idpersona
                INNER JOIN dormitorio d ON ad.iddormitorio = d.iddormitorio
                INNER JOIN actividad a ON d.idactividad = a.idactividad
                ORDER BY ad.fecha_asignacion DESC
            ");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener asignaciones: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener asignaciones por dormitorio
     */
    public function obtenerPorDormitorio($iddormitorio) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT ad.*,
                    p.idpersona,
                    p.nombre as nombre_persona,
                    p.genero,
                    p.telefono,
                    p.email,
                    i.idinscripcion,
                    i.estado as estado_inscripcion,
                    d.nombre as nombre_dormitorio,
                    d.iddormitorio
                FROM asignacion_dormitorio ad
                INNER JOIN inscripcion i ON ad.idinscripcion = i.idinscripcion
                INNER JOIN persona p ON i.idpersona = p.idpersona
                INNER JOIN dormitorio d ON ad.iddormitorio = d.iddormitorio
                WHERE ad.iddormitorio = :iddormitorio
                ORDER BY ad.fecha_asignacion DESC
            ");
            $stmt->execute(['iddormitorio' => $iddormitorio]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener asignaciones por dormitorio: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener asignaciones por actividad
     */
    public function obtenerPorActividad($idactividad) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT ad.*,
                    p.nombre as nombre_persona,
                    p.genero,
                    d.nombre as nombre_dormitorio,
                    d.iddormitorio
                FROM asignacion_dormitorio ad
                INNER JOIN inscripcion i ON ad.idinscripcion = i.idinscripcion
                INNER JOIN persona p ON i.idpersona = p.idpersona
                INNER JOIN dormitorio d ON ad.iddormitorio = d.iddormitorio
                WHERE d.idactividad = :idactividad
                ORDER BY d.nombre, ad.fecha_asignacion DESC
            ");
            $stmt->execute(['idactividad' => $idactividad]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener asignaciones por actividad: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener asignación por inscripción
     */
    public function obtenerPorInscripcion($idinscripcion) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT ad.*,
                    d.nombre as nombre_dormitorio,
                    d.capacidad,
                    d.genero_permitido,
                    a.nombre as nombre_actividad
                FROM asignacion_dormitorio ad
                INNER JOIN dormitorio d ON ad.iddormitorio = d.iddormitorio
                INNER JOIN actividad a ON d.idactividad = a.idactividad
                WHERE ad.idinscripcion = :idinscripcion
            ");
            $stmt->execute(['idinscripcion' => $idinscripcion]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener asignación por inscripción: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Crear una nueva asignación
     */
    public function crear($datos) {
        try {
            // Verificar que la inscripción no tenga ya una asignación
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) as total FROM asignacion_dormitorio WHERE idinscripcion = :idinscripcion
            ");
            $stmt->execute(['idinscripcion' => $datos['idinscripcion']]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result['total'] > 0) {
                return ['error' => 'Esta persona ya tiene un dormitorio asignado'];
            }

            // Verificar capacidad del dormitorio
            $stmt = $this->pdo->prepare("
                SELECT 
                    d.capacidad,
                    d.genero_permitido,
                    COUNT(ad.idasignacion) as ocupados,
                    p.genero as genero_persona
                FROM dormitorio d
                CROSS JOIN inscripcion i
                INNER JOIN persona p ON i.idpersona = p.idpersona
                LEFT JOIN asignacion_dormitorio ad ON d.iddormitorio = ad.iddormitorio
                WHERE d.iddormitorio = :iddormitorio AND i.idinscripcion = :idinscripcion
                GROUP BY d.iddormitorio, d.capacidad, d.genero_permitido, p.genero
            ");
            $stmt->execute([
                'iddormitorio' => $datos['iddormitorio'],
                'idinscripcion' => $datos['idinscripcion']
            ]);
            $dormitorio = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$dormitorio) {
                return ['error' => 'Dormitorio o inscripción no encontrados'];
            }

            if ($dormitorio['ocupados'] >= $dormitorio['capacidad']) {
                return ['error' => 'El dormitorio está lleno'];
            }

            // Verificar género si el dormitorio no es Mixto
            if ($dormitorio['genero_permitido'] !== 'Mixto' && 
                $dormitorio['genero_permitido'] !== $dormitorio['genero_persona']) {
                return ['error' => 'El género de la persona no coincide con el dormitorio'];
            }

            // Crear la asignación
            $stmt = $this->pdo->prepare("
                INSERT INTO asignacion_dormitorio (idinscripcion, iddormitorio)
                VALUES (:idinscripcion, :iddormitorio)
            ");
            
            $resultado = $stmt->execute([
                'idinscripcion' => $datos['idinscripcion'],
                'iddormitorio' => $datos['iddormitorio']
            ]);

            return $resultado ? $this->pdo->lastInsertId() : false;
        } catch (PDOException $e) {
            error_log("Error al crear asignación: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Cambiar dormitorio (actualizar asignación)
     */
    public function cambiarDormitorio($idasignacion, $nuevo_iddormitorio) {
        try {
            // Verificar capacidad del nuevo dormitorio
            $stmt = $this->pdo->prepare("
                SELECT 
                    d.capacidad,
                    d.genero_permitido,
                    COUNT(ad.idasignacion) as ocupados,
                    p.genero as genero_persona
                FROM dormitorio d
                CROSS JOIN asignacion_dormitorio ad_actual
                INNER JOIN inscripcion i ON ad_actual.idinscripcion = i.idinscripcion
                INNER JOIN persona p ON i.idpersona = p.idpersona
                LEFT JOIN asignacion_dormitorio ad ON d.iddormitorio = ad.iddormitorio
                WHERE d.iddormitorio = :nuevo_iddormitorio AND ad_actual.idasignacion = :idasignacion
                GROUP BY d.iddormitorio, d.capacidad, d.genero_permitido, p.genero
            ");
            $stmt->execute([
                'nuevo_iddormitorio' => $nuevo_iddormitorio,
                'idasignacion' => $idasignacion
            ]);
            $dormitorio = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$dormitorio) {
                return ['error' => 'Dormitorio no encontrado'];
            }

            if ($dormitorio['ocupados'] >= $dormitorio['capacidad']) {
                return ['error' => 'El dormitorio está lleno'];
            }

            if ($dormitorio['genero_permitido'] !== 'Mixto' && 
                $dormitorio['genero_permitido'] !== $dormitorio['genero_persona']) {
                return ['error' => 'El género de la persona no coincide con el dormitorio'];
            }

            // Actualizar la asignación
            $stmt = $this->pdo->prepare("
                UPDATE asignacion_dormitorio
                SET iddormitorio = :iddormitorio,
                    fecha_asignacion = CURRENT_TIMESTAMP
                WHERE idasignacion = :idasignacion
            ");
            
            return $stmt->execute([
                'idasignacion' => $idasignacion,
                'iddormitorio' => $nuevo_iddormitorio
            ]);
        } catch (PDOException $e) {
            error_log("Error al cambiar dormitorio: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar una asignación
     */
    public function eliminar($idasignacion) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM asignacion_dormitorio WHERE idasignacion = :idasignacion");
            return $stmt->execute(['idasignacion' => $idasignacion]);
        } catch (PDOException $e) {
            error_log("Error al eliminar asignación: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener personas sin asignación de dormitorio para una actividad
     */
    public function obtenerSinAsignacion($idactividad) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    i.idinscripcion,
                    i.idpersona,
                    p.nombre,
                    p.genero,
                    p.telefono,
                    p.email,
                    i.estado_pago,
                    i.estado as estado_inscripcion
                FROM inscripcion i
                INNER JOIN persona p ON i.idpersona = p.idpersona
                WHERE i.idactividad = :idactividad
                AND i.estado_pago IN ('validado', 'pagado')
                AND NOT EXISTS (
                    SELECT 1 FROM asignacion_dormitorio ad 
                    WHERE ad.idinscripcion = i.idinscripcion
                )
                ORDER BY p.nombre
            ");
            $stmt->execute(['idactividad' => $idactividad]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener personas sin asignación: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener estadísticas de asignaciones por actividad
     */
    public function obtenerEstadisticas($idactividad) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    COUNT(DISTINCT d.iddormitorio) as total_dormitorios,
                    SUM(d.capacidad) as capacidad_total,
                    COUNT(ad.idasignacion) as asignados,
                    (SUM(d.capacidad) - COUNT(ad.idasignacion)) as disponibles,
                    COUNT(DISTINCT CASE WHEN d.genero_permitido = 'Masculino' THEN d.iddormitorio END) as dormitorios_masculinos,
                    COUNT(DISTINCT CASE WHEN d.genero_permitido = 'Femenino' THEN d.iddormitorio END) as dormitorios_femeninos,
                    COUNT(DISTINCT CASE WHEN d.genero_permitido = 'Mixto' THEN d.iddormitorio END) as dormitorios_mixtos
                FROM dormitorio d
                LEFT JOIN asignacion_dormitorio ad ON d.iddormitorio = ad.iddormitorio
                WHERE d.idactividad = :idactividad
            ");
            $stmt->execute(['idactividad' => $idactividad]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener estadísticas: " . $e->getMessage());
            return null;
        }
    }
}
?>
