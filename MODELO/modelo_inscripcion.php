<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_inscripcion
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    // Obtener todas las inscripciones de un campamento
    public function obtenerInscripcionesPorCampamento($idcampamento, $filtros = [])
    {
        try {
            $where = "WHERE i.idcampamento = :idcampamento";
            $params = [':idcampamento' => $idcampamento];

            if (!empty($filtros['estado_pago'])) {
                $where .= " AND i.estado_pago = :estado_pago";
                $params[':estado_pago'] = $filtros['estado_pago'];
            }

            if (!empty($filtros['metodo_pago'])) {
                $where .= " AND i.metodo_pago = :metodo_pago";
                $params[':metodo_pago'] = $filtros['metodo_pago'];
            }

            $sql = "SELECT i.*, 
                           p.nombre as nombre_persona, 
                           p.apellido as apellido_persona,
                           p.dui as dui_persona,
                           p.telefono as telefono_persona,
                           u.nombre as nombre_usuario_inscriptor
                    FROM inscripciones_campamento i
                    INNER JOIN persona p ON i.idpersona = p.idpersona
                    LEFT JOIN usuario u ON i.inscrito_por_usuario = u.idusuario
                    $where
                    ORDER BY i.fecha_inscripcion DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Siempre retornar array, nunca false
            return is_array($result) ? $result : [];
        } catch (PDOException $e) {
            error_log("Error en obtenerInscripcionesPorCampamento: " . $e->getMessage());
            // Retornar array vacío en caso de error, no false
            return [];
        }
    }

    // Obtener estadísticas de inscripciones para un campamento
    public function obtenerEstadisticasCampamento($idcampamento)
    {
        try {
            $sql = "SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN estado_pago = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
                        SUM(CASE WHEN estado_pago = 'pagado' OR estado_pago = 'validado' THEN 1 ELSE 0 END) as pagados,
                        SUM(CASE WHEN estado_pago = 'validado' THEN monto_pagado ELSE 0 END) as total_recaudado
                    FROM inscripciones_campamento
                    WHERE idcampamento = :idcampamento";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idcampamento' => $idcampamento]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerEstadisticasCampamento: " . $e->getMessage());
            return ['total' => 0, 'pendientes' => 0, 'pagados' => 0, 'total_recaudado' => 0];
        }
    }

    // Validar un pago pendiente
    public function validarPago($idinscripcion, $validado_por)
    {
        try {
            $sql = "UPDATE inscripcion 
                    SET estado_pago = 'validado'
                    WHERE idinscripcion = :idinscripcion";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':idinscripcion' => $idinscripcion
            ]);
        } catch (PDOException $e) {
            error_log("Error en validarPago: " . $e->getMessage());
            return false;
        }
    }

    // Obtener inscripciones con código de pago
    public function obtenerInscripcionesConCodigo($idcampamento = null)
    {
        try {
            $where = "WHERE i.codigo_confirmacion IS NOT NULL";
            $params = [];

            if ($idcampamento) {
                $where .= " AND i.idcampamento = :idcampamento";
                $params[':idcampamento'] = $idcampamento;
            }

            $sql = "SELECT i.*,
                           p.nombre as nombre_persona,
                           p.apellido as apellido_persona,
                           p.dui as dui_persona,
                           c.nombre as nombre_campamento
                    FROM inscripciones_campamento i
                    INNER JOIN persona p ON i.idpersona = p.idpersona
                    INNER JOIN campamentos c ON i.idcampamento = c.idcampamento
                    $where
                    ORDER BY i.fecha_inscripcion DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerInscripcionesConCodigo: " . $e->getMessage());
            return [];
        }
    }

    // Nueva inscripción
    public function nuevaInscripcion(
        $idactividad,
        $idpersona,
        $metodo_pago,
        $monto_pagado,
        $inscrito_por_usuario = null,
        $codigo_confirmacion = null
    ) {
        try {
            // Log de parámetros para debugging
            error_log("=== DEBUG nuevaInscripcion ===");
            error_log("idactividad: " . $idactividad);
            error_log("idpersona: " . $idpersona);
            error_log("metodo_pago: " . $metodo_pago);
            error_log("monto_pagado: " . $monto_pagado);
            error_log("inscrito_por_usuario: " . $inscrito_por_usuario);
            error_log("codigo_confirmacion: " . $codigo_confirmacion);

            $sql = "INSERT INTO inscripcion 
                    (idactividad, idpersona, metodo_pago, monto_pagado, inscrito_por_usuario_id, 
                     codigo_confirmacion, estado_pago, fecha_inscripcion)
                    VALUES 
                    (:idactividad, :idpersona, :metodo_pago, :monto_pagado, :inscrito_por_usuario_id,
                     :codigo_confirmacion, :estado_pago, NOW())";

            // Determinar estado inicial según método de pago
            $estado_pago = ($metodo_pago == 'exento') ? 'validado' : 'pendiente';

            $stmt = $this->pdo->prepare($sql);
            $resultado = $stmt->execute([
                ':idactividad' => $idactividad,
                ':idpersona' => $idpersona,
                ':metodo_pago' => $metodo_pago,
                ':monto_pagado' => $monto_pagado,
                ':inscrito_por_usuario_id' => $inscrito_por_usuario,
                ':codigo_confirmacion' => $codigo_confirmacion,
                ':estado_pago' => $estado_pago
            ]);

            if ($resultado) {
                $lastId = $this->pdo->lastInsertId();
                error_log("Inscripción creada exitosamente. ID: " . $lastId);
                return $lastId;
            } else {
                error_log("Execute retornó false");
                $errorInfo = $stmt->errorInfo();
                error_log("Error SQL: " . print_r($errorInfo, true));
                throw new Exception("Error al ejecutar INSERT: " . $errorInfo[2]);
            }
        } catch (PDOException $e) {
            error_log("PDOException en nuevaInscripcion: " . $e->getMessage());
            error_log("Código de error: " . $e->getCode());
            error_log("Stack trace: " . $e->getTraceAsString());
            throw new Exception("Error en base de datos: " . $e->getMessage());
        }
    }

    // Obtener inscripción por ID
    public function obtenerInscripcion($idinscripcion)
    {
        try {
            $sql = "SELECT i.*,
                           p.nombre as nombre_persona,
                           a.nombre as nombre_campamento,
                           a.idactividad,
                           a.costo
                    FROM inscripcion i
                    INNER JOIN persona p ON i.idpersona = p.idpersona
                    INNER JOIN actividad a ON i.idactividad = a.idactividad
                    WHERE i.idinscripcion = :idinscripcion";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idinscripcion' => $idinscripcion]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerInscripcion: " . $e->getMessage());
            return false;
        }
    }

    // Obtener inscripciones por usuario
    public function obtenerInscripcionesPorUsuario($idusuario)
    {
        try {
            $sql = "SELECT i.*,
                           a.nombre as nombre_campamento,
                           a.fecha_inicio,
                           a.fecha_fin,
                           a.lugar,
                           a.costo,
                           p.nombre as nombre_persona
                    FROM inscripcion i
                    INNER JOIN actividad a ON i.idactividad = a.idactividad
                    LEFT JOIN persona p ON i.idpersona = p.idpersona
                    WHERE i.inscrito_por_usuario_id = :idusuario
                    ORDER BY i.fecha_inscripcion DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idusuario' => $idusuario]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerInscripcionesPorUsuario: " . $e->getMessage());
            return [];
        }
    }

    // Obtener inscripciones por persona
    public function obtenerInscripcionesPorPersona($idpersona)
    {
        try {
            $sql = "SELECT i.*,
                           a.nombre as nombre_campamento,
                           a.fecha_inicio,
                           a.fecha_fin,
                           a.lugar,
                           a.costo,
                           a.iddepartamento,
                           d.nombre as departamento_nombre,
                           p.nombre as nombre_persona
                    FROM inscripcion i
                    INNER JOIN actividad a ON i.idactividad = a.idactividad
                    LEFT JOIN departamento d ON a.iddepartamento = d.iddepartamento
                    LEFT JOIN persona p ON i.idpersona = p.idpersona
                    WHERE i.idpersona = :idpersona
                    ORDER BY i.fecha_inscripcion DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idpersona' => $idpersona]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerInscripcionesPorPersona: " . $e->getMessage());
            return [];
        }
    }

    // Asignar inscripción a un grupo de forma equilibrada
    public function asignarGrupoAutomatico($idinscripcion, $idactividad)
    {
        try {
            // Obtener grupos del campamento con su cantidad de miembros
            $sql = "SELECT ge.idgrupo_evento, ge.nombre,
                           COUNT(ig.id) as total_miembros
                    FROM grupo_evento ge
                    LEFT JOIN inscripcion_grupo ig ON ge.idgrupo_evento = ig.idgrupo_evento
                    WHERE ge.idactividad = :idactividad
                    GROUP BY ge.idgrupo_evento, ge.nombre
                    ORDER BY total_miembros ASC, RAND()
                    LIMIT 1";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idactividad' => $idactividad]);
            $grupo = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$grupo) {
                error_log("No hay grupos disponibles para el campamento $idactividad");
                return false;
            }

            // Asignar inscripción al grupo
            $sqlInsert = "INSERT INTO inscripcion_grupo (idinscripcion, idgrupo_evento) 
                         VALUES (:idinscripcion, :idgrupo_evento)
                         ON DUPLICATE KEY UPDATE idgrupo_evento = :idgrupo_evento";

            $stmtInsert = $this->pdo->prepare($sqlInsert);
            $stmtInsert->execute([
                ':idinscripcion' => $idinscripcion,
                ':idgrupo_evento' => $grupo['idgrupo_evento']
            ]);

            return $grupo['idgrupo_evento'];

        } catch (PDOException $e) {
            error_log("Error en asignarGrupoAutomatico: " . $e->getMessage());
            return false;
        }
    }

    // Obtener información del grupo asignado con ubicación y responsables
    public function obtenerInfoGrupoAsignado($idinscripcion)
    {
        try {
            $sql = "SELECT 
                        ge.nombre as nombre_grupo,
                        ge.idgrupo_evento,
                        p_lider.nombre as nombre_lider,
                        -- Obtener actividades del programa con responsables y ubicaciones
                        (SELECT GROUP_CONCAT(
                            CONCAT(pd.titulo, ' - ', IFNULL(u.nombre, 'Sin responsable'), ' en ', IFNULL(pd.ubicacion, 'Sin ubicación'))
                            SEPARATOR ' | '
                        )
                        FROM programa_dia pd
                        LEFT JOIN usuario u ON pd.responsable_idusuario = u.idusuario
                        WHERE pd.idactividad = ge.idactividad
                        LIMIT 5) as actividades_info
                    FROM inscripcion_grupo ig
                    INNER JOIN grupo_evento ge ON ig.idgrupo_evento = ge.idgrupo_evento
                    LEFT JOIN persona p_lider ON ge.lider_persona_id = p_lider.idpersona
                    WHERE ig.idinscripcion = :idinscripcion";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idinscripcion' => $idinscripcion]);
            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en obtenerInfoGrupoAsignado: " . $e->getMessage());
            return null;
        }
    }

    // Verificar si una persona ya está inscrita en una actividad
    public function verificarInscripcion($idactividad, $idpersona)
    {
        try {
            $sql = "SELECT * FROM inscripcion 
                    WHERE idactividad = :idactividad AND idpersona = :idpersona 
                    LIMIT 1";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':idactividad' => $idactividad,
                ':idpersona' => $idpersona
            ]);
            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en verificarInscripcion: " . $e->getMessage());
            return null;
        }
    }

    // Obtener inscripción por ID
    public function obtenerInscripcionPorId($idinscripcion)
    {
        try {
            $sql = "SELECT i.*, 
                           a.nombre as nombre_campamento,
                           a.fecha_inicio, a.fecha_fin, a.costo,
                           p.nombre as nombre_persona
                    FROM inscripcion i
                    INNER JOIN actividad a ON i.idactividad = a.idactividad
                    LEFT JOIN persona p ON i.idpersona = p.idpersona
                    WHERE i.idinscripcion = :idinscripcion
                    LIMIT 1";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idinscripcion' => $idinscripcion]);
            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en obtenerInscripcionPorId: " . $e->getMessage());
            return null;
        }
    }

    // Listar inscripciones por actividad
    public function listarInscripcionesPorActividad($idactividad)
    {
        try {
            $sql = "SELECT i.*, 
                           p.nombre as nombre_persona,
                           u.nombre as nombre_usuario,
                           u.email
                    FROM inscripcion i
                    INNER JOIN persona p ON i.idpersona = p.idpersona
                    LEFT JOIN usuario u ON i.inscrito_por_usuario_id = u.idusuario
                    WHERE i.idactividad = :idactividad
                    ORDER BY i.fecha_inscripcion DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idactividad' => $idactividad]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en listarInscripcionesPorActividad: " . $e->getMessage());
            return [];
        }
    }
}
?>