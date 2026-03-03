<?php

class ModeloReporte
{
    private $conexion;

    public function __construct()
    {
        require_once(__DIR__ . '/../config/database.php');
        $this->conexion = getConnection();
    }

    /**
     * Obtiene reporte de inscripciones con filtros opcionales
     */
    public function obtenerReporteInscripciones($filtros = [])
    {
        $sql = "SELECT 
                    i.idinscripcion,
                    i.fecha_inscripcion,
                    i.estado_pago,
                    i.monto_pagado,
                    i.metodo_pago,
                    a.nombre as nombre_campamento,
                    a.fecha_inicio,
                    a.fecha_fin,
                    p.nombre as nombre_persona,
                    p.apellido,
                    p.telefono,
                    p.cedula,
                    d.nombre as distrito_nombre,
                    dep.nombre as departamento_nombre
                FROM inscripcion i
                INNER JOIN actividad a ON i.idactividad = a.idactividad
                INNER JOIN persona p ON i.idpersona = p.idpersona
                LEFT JOIN distrito d ON p.iddistrito = d.iddistrito
                LEFT JOIN departamento dep ON d.iddepartamento = dep.iddepartamento
                WHERE 1=1";

        $params = [];

        // Filtro por departamento (para usuarios nacionales)
        if (!empty($filtros['iddepartamento'])) {
            $sql .= " AND a.iddepartamento = ?";
            $params[] = $filtros['iddepartamento'];
        }

        if (!empty($filtros['idcampamento'])) {
            $sql .= " AND i.idactividad = ?";
            $params[] = $filtros['idcampamento'];
        }

        if (!empty($filtros['iddistrito'])) {
            $sql .= " AND p.iddistrito = ?";
            $params[] = $filtros['iddistrito'];
        }

        if (!empty($filtros['estado_pago'])) {
            $sql .= " AND i.estado_pago = ?";
            $params[] = $filtros['estado_pago'];
        }

        if (!empty($filtros['fecha_desde'])) {
            $sql .= " AND DATE(i.fecha_inscripcion) >= ?";
            $params[] = $filtros['fecha_desde'];
        }

        if (!empty($filtros['fecha_hasta'])) {
            $sql .= " AND DATE(i.fecha_inscripcion) <= ?";
            $params[] = $filtros['fecha_hasta'];
        }

        $sql .= " ORDER BY i.fecha_inscripcion DESC";

        try {
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute($params);
            $inscripciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return [
                'success' => true,
                'inscripciones' => $inscripciones
            ];
        } catch (PDOException $e) {
            error_log("Error en obtenerReporteInscripciones: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al obtener reporte',
                'inscripciones' => []
            ];
        }
    }

    /**
     * Obtiene estadísticas de inscripciones
     */
    public function obtenerEstadisticasInscripciones($filtros = [])
    {
        $sql = "SELECT 
                    COUNT(*) as total_inscripciones,
                    SUM(CASE WHEN i.estado_pago IN ('completado', 'pagado') THEN 1 ELSE 0 END) as pagos_completados,
                    SUM(CASE WHEN i.estado_pago = 'pendiente' THEN 1 ELSE 0 END) as pagos_pendientes,
                    SUM(CASE WHEN i.estado_pago IN ('aprobado', 'validado') THEN 1 ELSE 0 END) as pagos_aprobados,
                    SUM(i.monto_pagado) as total_recaudado,
                    AVG(i.monto_pagado) as promedio_pago
                FROM inscripcion i
                INNER JOIN actividad a ON i.idactividad = a.idactividad
                WHERE 1=1";

        $params = [];

        if (!empty($filtros['iddepartamento'])) {
            $sql .= " AND a.iddepartamento = ?";
            $params[] = $filtros['iddepartamento'];
        }

        if (!empty($filtros['idcampamento'])) {
            $sql .= " AND i.idactividad = ?";
            $params[] = $filtros['idcampamento'];
        }

        try {
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerEstadisticasInscripciones: " . $e->getMessage());
            return [
                'total_inscripciones' => 0,
                'pagos_completados' => 0,
                'pagos_pendientes' => 0,
                'pagos_aprobados' => 0,
                'total_recaudado' => 0,
                'promedio_pago' => 0
            ];
        }
    }

    /**
     * Obtiene reporte de asistencia por campamento
     */
    public function obtenerReporteAsistencia($idcampamento)
    {
        $sql = "SELECT 
                    p.nombre,
                    p.apellido,
                    p.telefono,
                    d.nombre as distrito,
                    i.estado_pago,
                    i.fecha_inscripcion,
                    CASE WHEN i.estado_pago IN ('completado', 'aprobado', 'pagado', 'validado') THEN 'Confirmado' ELSE 'Pendiente' END as estado_asistencia
                FROM inscripcion i
                INNER JOIN persona p ON i.idpersona = p.idpersona
                LEFT JOIN distrito d ON p.iddistrito = d.iddistrito
                WHERE i.idactividad = ?
                ORDER BY d.nombre, p.apellido, p.nombre";

        try {
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute([$idcampamento]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerReporteAsistencia: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene estadísticas de asistencia
     */
    public function obtenerEstadisticasAsistencia($idcampamento)
    {
        $sql = "SELECT 
                    COUNT(*) as total_inscritos,
                    SUM(CASE WHEN estado_pago IN ('completado', 'aprobado', 'pagado', 'validado') THEN 1 ELSE 0 END) as confirmados,
                    SUM(CASE WHEN estado_pago = 'pendiente' THEN 1 ELSE 0 END) as pendientes
                FROM inscripcion
                WHERE idactividad = ?";

        try {
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute([$idcampamento]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerEstadisticasAsistencia: " . $e->getMessage());
            return ['total_inscritos' => 0, 'confirmados' => 0, 'pendientes' => 0];
        }
    }

    /**
     * Obtiene reporte por distritos
     */
    public function obtenerReporteDistritos($idcampamento = null)
    {
        $sql = "SELECT 
                    d.iddistrito,
                    d.nombre as distrito_nombre,
                    d.iddepartamento,
                    dep.nombre as departamento_nombre,
                    COUNT(DISTINCT u.idusuario) as total_usuarios,
                    COUNT(DISTINCT i.idinscripcion) as total_inscripciones,
                    SUM(i.monto_pagado) as total_recaudado,
                    COUNT(DISTINCT CASE WHEN i.estado_pago IN ('completado', 'aprobado', 'pagado', 'validado') THEN i.idinscripcion END) as inscripciones_confirmadas
                FROM distrito d
                LEFT JOIN departamento dep ON d.iddepartamento = dep.iddepartamento
                LEFT JOIN persona p ON p.iddistrito = d.iddistrito
                LEFT JOIN usuario u ON u.persona_id = p.idpersona
                LEFT JOIN inscripcion i ON i.idpersona = p.idpersona";

        // Si se filtra por campamento, agregar condición al JOIN para no perder distritos sin inscripciones
        if ($idcampamento && is_numeric($idcampamento)) {
             $sql .= " AND i.idactividad = $idcampamento";
        }

        $sql .= " GROUP BY d.iddistrito, d.nombre, d.iddepartamento, dep.nombre
                 ORDER BY total_inscripciones DESC";

        try {
            $stmt = $this->conexion->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerReporteDistritos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene estadísticas generales del sistema
     */
    public function obtenerEstadisticasGenerales()
    {
        try {
            // Total de usuarios activos
            $sqlUsuarios = "SELECT COUNT(*) as total FROM usuario WHERE estado = 'activo'";
            $stmtUsuarios = $this->conexion->query($sqlUsuarios);
            $totalUsuarios = $stmtUsuarios->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

            // Total de campamentos/actividades
            $sqlCampamentos = "SELECT COUNT(*) as total FROM actividad WHERE tipo IN ('campamento', 'convencion')";
            $stmtCampamentos = $this->conexion->query($sqlCampamentos);
            $totalCampamentos = $stmtCampamentos->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

            // Total de inscripciones
            $sqlInscripciones = "SELECT COUNT(*) as total FROM inscripcion";
            $stmtInscripciones = $this->conexion->query($sqlInscripciones);
            $totalInscripciones = $stmtInscripciones->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

            // Total recaudado
            $sqlRecaudado = "SELECT SUM(monto_pagado) as total FROM inscripcion WHERE estado_pago IN ('completado', 'aprobado', 'pagado', 'validado')";
            $stmtRecaudado = $this->conexion->query($sqlRecaudado);
            $totalRecaudado = $stmtRecaudado->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

            // Distritos
            $sqlDistritos = "SELECT COUNT(*) as total FROM distrito";
            $stmtDistritos = $this->conexion->query($sqlDistritos);
            $totalDistritos = $stmtDistritos->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

            return [
                'total_usuarios' => $totalUsuarios,
                'total_campamentos' => $totalCampamentos,
                'total_inscripciones' => $totalInscripciones,
                'total_recaudado' => $totalRecaudado,
                'total_distritos' => $totalDistritos
            ];
        } catch (PDOException $e) {
            error_log("Error en obtenerEstadisticasGenerales: " . $e->getMessage());
            return [
                'total_usuarios' => 0,
                'total_campamentos' => 0,
                'total_inscripciones' => 0,
                'total_recaudado' => 0,
                'total_distritos' => 0
            ];
        }
    }

    /**
     * Obtiene datos para analytics (últimos 6 meses)
     */
    public function obtenerDatosAnalytics()
    {
        try {
            // Inscripciones por mes (últimos 6 meses)
            $sqlInscripcionesMes = "SELECT 
                                        DATE_FORMAT(fecha_inscripcion, '%Y-%m') as mes,
                                        COUNT(*) as total
                                    FROM inscripcion
                                    WHERE fecha_inscripcion >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                                    GROUP BY mes
                                    ORDER BY mes";
            $stmtInscripcionesMes = $this->conexion->query($sqlInscripcionesMes);
            $inscripcionesPorMes = $stmtInscripcionesMes->fetchAll(PDO::FETCH_ASSOC);

            // Pagos por estado
            $sqlPagosEstado = "SELECT 
                                    estado_pago,
                                    COUNT(*) as total
                                FROM inscripcion
                                GROUP BY estado_pago";
            $stmtPagosEstado = $this->conexion->query($sqlPagosEstado);
            $pagosPorEstado = $stmtPagosEstado->fetchAll(PDO::FETCH_ASSOC);

            // Top 5 distritos con más inscripciones
            $sqlTopDistritos = "SELECT 
                                    d.nombre as distrito,
                                    COUNT(i.idinscripcion) as total_inscripciones
                                FROM distrito d
                                LEFT JOIN persona p ON p.iddistrito = d.iddistrito
                                LEFT JOIN inscripcion i ON i.idpersona = p.idpersona
                                GROUP BY d.iddistrito, d.nombre
                                ORDER BY total_inscripciones DESC
                                LIMIT 5";
            $stmtTopDistritos = $this->conexion->query($sqlTopDistritos);
            $topDistritos = $stmtTopDistritos->fetchAll(PDO::FETCH_ASSOC);

            // Campamentos próximos
            $sqlProximos = "SELECT 
                                a.nombre as nombre_campamento,
                                a.fecha_inicio,
                                a.fecha_fin,
                                COUNT(i.idinscripcion) as inscritos
                            FROM actividad a
                            LEFT JOIN inscripcion i ON i.idactividad = a.idactividad
                            WHERE a.fecha_inicio >= CURDATE()
                            AND a.tipo IN ('campamento', 'convencion')
                            GROUP BY a.idactividad
                            ORDER BY a.fecha_inicio
                            LIMIT 5";
            $stmtProximos = $this->conexion->query($sqlProximos);
            $campamentosProximos = $stmtProximos->fetchAll(PDO::FETCH_ASSOC);

            return [
                'inscripciones_por_mes' => $inscripcionesPorMes,
                'pagos_por_estado' => $pagosPorEstado,
                'top_distritos' => $topDistritos,
                'campamentos_proximos' => $campamentosProximos
            ];
        } catch (PDOException $e) {
            error_log("Error en obtenerDatosAnalytics: " . $e->getMessage());
            return [
                'inscripciones_por_mes' => [],
                'pagos_por_estado' => [],
                'top_distritos' => [],
                'campamentos_proximos' => []
            ];
        }
    }

    /**
     * Cierra la conexión
     */
    public function __destruct()
    {
        $this->conexion = null;
    }
}
