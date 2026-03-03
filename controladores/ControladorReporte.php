<?php

require_once(__DIR__ . '/../MODELO/ModeloReporte.php');

class ControladorReporte
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new ModeloReporte();
    }

    /**
     * Obtiene reporte de pagos con filtros y estadísticas
     * @param array $filtros Filtros opcionales (campamento, departamento, estado, metodo, fechas, distrito)
     * @return array ['pagos' => array, 'estadisticas' => array]
     */
    public function obtenerReportePagos($filtros = [])
    {
        require_once(__DIR__ . '/../config/database.php');
        $pdo = getConnection();

        // Construir condiciones SQL según filtros
        $where_conditions = ["1=1"];
        $params = [];

        // Filtro por distrito (para distritales)
        if (!empty($filtros['distrito_usuario'])) {
            $where_conditions[] = "u.distrito_id = :distrito_usuario";
            $params[':distrito_usuario'] = $filtros['distrito_usuario'];
        }

        // Filtro por campamento/actividad
        if (!empty($filtros['campamento'])) {
            $where_conditions[] = "a.idactividad = :idactividad";
            $params[':idactividad'] = $filtros['campamento'];
        }

        // Filtro por departamento
        if (!empty($filtros['departamento'])) {
            $where_conditions[] = "a.iddepartamento = :iddepartamento";
            $params[':iddepartamento'] = $filtros['departamento'];
        }

        // Filtro por estado de pago
        if (!empty($filtros['estado'])) {
            $where_conditions[] = "i.estado_pago = :estado_pago";
            $params[':estado_pago'] = $filtros['estado'];
        }

        // Filtro por método de pago
        if (!empty($filtros['metodo'])) {
            $where_conditions[] = "i.metodo_pago = :metodo_pago";
            $params[':metodo_pago'] = $filtros['metodo'];
        }

        // Filtro por fecha inicio
        if (!empty($filtros['fecha_inicio'])) {
            $where_conditions[] = "DATE(i.fecha_inscripcion) >= :fecha_inicio";
            $params[':fecha_inicio'] = $filtros['fecha_inicio'];
        }

        // Filtro por fecha fin
        if (!empty($filtros['fecha_fin'])) {
            $where_conditions[] = "DATE(i.fecha_inscripcion) <= :fecha_fin";
            $params[':fecha_fin'] = $filtros['fecha_fin'];
        }

        $where_sql = implode(' AND ', $where_conditions);

        // Consulta SQL para obtener todos los pagos
        $sql = "SELECT 
                    i.idinscripcion,
                    i.metodo_pago,
                    i.estado_pago,
                    i.monto_pagado,
                    i.fecha_inscripcion,
                    i.fecha_pago,
                    p.nombre,
                    p.email,
                    p.telefono,
                    p.dui,
                    a.nombre as campamento_nombre,
                    a.idactividad as campamento_id,
                    a.costo as campamento_costo,
                    d.nombre as departamento_nombre,
                    dist.nombre as distrito_nombre,
                    u.nombre as inscrito_por
                FROM inscripcion i
                INNER JOIN persona p ON i.idpersona = p.idpersona
                INNER JOIN actividad a ON i.idactividad = a.idactividad
                INNER JOIN usuario u ON i.inscrito_por_usuario_id = u.idusuario
                LEFT JOIN departamento d ON a.iddepartamento = d.iddepartamento
                LEFT JOIN distrito dist ON a.iddistrito = dist.iddistrito
                WHERE $where_sql
                ORDER BY i.fecha_inscripcion DESC";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $pagos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Calcular montos pendientes
            foreach ($pagos as &$pago) {
                $monto_pagado = floatval($pago['monto_pagado'] ?? 0);
                $monto_total = floatval($pago['campamento_costo']);
                $pago['pendiente'] = $monto_total - $monto_pagado;
            }

            // Calcular estadísticas
            $estadisticas = $this->calcularEstadisticasPagos($pagos);

            return [
                'pagos' => $pagos,
                'estadisticas' => $estadisticas
            ];
        } catch (PDOException $e) {
            error_log("Error en obtenerReportePagos: " . $e->getMessage());
            return [
                'pagos' => [],
                'estadisticas' => [
                    'total_recaudado' => 0,
                    'total_pendiente' => 0,
                    'total_pagos_aprobados' => 0,
                    'total_pagos_pendientes' => 0
                ]
            ];
        }
    }

    /**
     * Calcula estadísticas de pagos
     */
    private function calcularEstadisticasPagos($pagos)
    {
        $total_recaudado = 0;
        $total_pendiente = 0;
        $total_pagos_aprobados = 0;
        $total_pagos_pendientes = 0;

        foreach ($pagos as $pago) {
            $monto_pagado = floatval($pago['monto_pagado'] ?? 0);
            $pendiente = floatval($pago['pendiente'] ?? 0);

            if (in_array($pago['estado_pago'], ['pagado', 'aprobado', 'validado'])) {
                $total_recaudado += $monto_pagado;
                $total_pagos_aprobados++;
            } else {
                $total_pendiente += $pendiente;
                $total_pagos_pendientes++;
            }
        }

        return [
            'total_recaudado' => $total_recaudado,
            'total_pendiente' => $total_pendiente,
            'total_pagos_aprobados' => $total_pagos_aprobados,
            'total_pagos_pendientes' => $total_pagos_pendientes
        ];
    }

    /**
     * Obtiene reporte de inscripciones con validación de filtros
     */
    public function obtenerReporteInscripciones($filtros = [])
    {
        // Validar filtros
        $filtrosValidados = $this->validarFiltrosInscripciones($filtros);
        return $this->modelo->obtenerReporteInscripciones($filtrosValidados);
    }

    /**
     * Obtiene estadísticas de inscripciones
     */
    public function obtenerEstadisticasInscripciones($filtros = [])
    {
        $filtrosValidados = $this->validarFiltrosInscripciones($filtros);
        return $this->modelo->obtenerEstadisticasInscripciones($filtrosValidados);
    }

    /**
     * Valida filtros de inscripciones
     */
    private function validarFiltrosInscripciones($filtros)
    {
        $validados = [];

        if (!empty($filtros['idcampamento']) && is_numeric($filtros['idcampamento'])) {
            $validados['idcampamento'] = intval($filtros['idcampamento']);
        }

        if (!empty($filtros['iddistrito']) && is_numeric($filtros['iddistrito'])) {
            $validados['iddistrito'] = intval($filtros['iddistrito']);
        }

        if (!empty($filtros['estado_pago'])) {
            $estadosValidos = ['pendiente', 'completado', 'aprobado', 'rechazado'];
            if (in_array($filtros['estado_pago'], $estadosValidos)) {
                $validados['estado_pago'] = $filtros['estado_pago'];
            }
        }

        if (!empty($filtros['fecha_desde']) && $this->validarFecha($filtros['fecha_desde'])) {
            $validados['fecha_desde'] = $filtros['fecha_desde'];
        }

        if (!empty($filtros['fecha_hasta']) && $this->validarFecha($filtros['fecha_hasta'])) {
            $validados['fecha_hasta'] = $filtros['fecha_hasta'];
        }

        return $validados;
    }

    /**
     * Obtiene reporte de asistencia
     */
    public function obtenerReporteAsistencia($idcampamento)
    {
        if (!is_numeric($idcampamento) || $idcampamento <= 0) {
            throw new Exception("ID de campamento inválido");
        }

        return $this->modelo->obtenerReporteAsistencia(intval($idcampamento));
    }

    /**
     * Obtiene estadísticas de asistencia
     */
    public function obtenerEstadisticasAsistencia($idcampamento)
    {
        if (!is_numeric($idcampamento) || $idcampamento <= 0) {
            throw new Exception("ID de campamento inválido");
        }

        return $this->modelo->obtenerEstadisticasAsistencia(intval($idcampamento));
    }

    /**
     * Obtiene reporte por distritos
     */
    public function obtenerReporteDistritos($idcampamento = null)
    {
        return $this->modelo->obtenerReporteDistritos($idcampamento);
    }

    /**
     * Obtiene estadísticas generales
     */
    public function obtenerEstadisticasGenerales()
    {
        return $this->modelo->obtenerEstadisticasGenerales();
    }

    /**
     * Obtiene datos para analytics
     */
    public function obtenerDatosAnalytics()
    {
        return $this->modelo->obtenerDatosAnalytics();
    }

    /**
     * Exporta reporte a CSV
     */
    public function exportarCSV($datos, $nombreArchivo)
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '.csv"');

        $output = fopen('php://output', 'w');

        // BOM para UTF-8
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Encabezados
        if (!empty($datos)) {
            fputcsv($output, array_keys($datos[0]));

            // Datos
            foreach ($datos as $fila) {
                fputcsv($output, $fila);
            }
        }

        fclose($output);
        exit;
    }

    /**
     * Valida formato de fecha
     */
    private function validarFecha($fecha)
    {
        $d = DateTime::createFromFormat('Y-m-d', $fecha);
        return $d && $d->format('Y-m-d') === $fecha;
    }

    /**
     * Formatea número como moneda
     */
    public function formatearMoneda($monto)
    {
        return '$' . number_format($monto, 2, '.', ',');
    }

    /**
     * Calcula porcentaje
     */
    public function calcularPorcentaje($parte, $total)
    {
        if ($total == 0)
            return 0;
        return round(($parte / $total) * 100, 2);
    }
}
