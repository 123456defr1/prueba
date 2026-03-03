<?php

include_once(__DIR__ . "/../MODELO/modelo_inscripcion.php");

class ControladorInscripcion
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new modelo_inscripcion();
    }

    // Obtener inscripciones del usuario actual
    public function misInscripciones()
    {
        if (!isset($_SESSION['usuario']['idusuario'])) {
            return [
                'success' => false,
                'message' => 'Usuario no autenticado',
                'data' => []
            ];
        }

        $idusuario = $_SESSION['usuario']['idusuario'];
        $inscripciones = $this->modelo->obtenerInscripcionesPorUsuario($idusuario);

        return [
            'success' => true,
            'message' => 'Inscripciones obtenidas correctamente',
            'data' => $inscripciones
        ];
    }

    // Obtener inscripciones por campamento (para administradores)
    public function obtenerInscripcionesCampamento($idcampamento, $filtros = [])
    {
        if (!$this->verificarPermisosAdmin()) {
            return [
                'success' => false,
                'message' => 'No tiene permisos para ver esta información'
            ];
        }

        $inscripciones = $this->modelo->obtenerInscripcionesPorCampamento($idcampamento, $filtros);
        $estadisticas = $this->modelo->obtenerEstadisticasCampamento($idcampamento);

        return [
            'success' => true,
            'inscripciones' => $inscripciones,
            'estadisticas' => $estadisticas
        ];
    }

    /**
     * Obtener inscripciones por persona
     * @param int $idpersona ID de la persona
     * @return array Array de inscripciones de la persona
     */
    public function obtenerInscripcionesPorPersona($idpersona)
    {
        try {
            if (!is_numeric($idpersona) || $idpersona <= 0) {
                error_log("ID de persona inválido: " . $idpersona);
                return [];
            }

            $inscripciones = $this->modelo->obtenerInscripcionesPorPersona($idpersona);
            return is_array($inscripciones) ? $inscripciones : [];
        } catch (Exception $e) {
            error_log("Error en obtenerInscripcionesPorPersona: " . $e->getMessage());
            return [];
        }
    }

    // Crear nueva inscripción
    public function nuevaInscripcion($datos)
    {
        if (!isset($_SESSION['persona_id'])) {
            return [
                'success' => false,
                'message' => 'Usuario no autenticado'
            ];
        }

        // Validar datos requeridos
        if (empty($datos['idcampamento']) || empty($datos['metodo_pago'])) {
            return [
                'success' => false,
                'message' => 'Faltan datos requeridos'
            ];
        }

        $idpersona = $_SESSION['persona_id'];
        $idusuario = $_SESSION['idusuario'] ?? null;

        // Generar código de confirmación
        $codigo_confirmacion = $this->generarCodigoConfirmacion();

        // VALIDACIÓN DE FECHA LÍMITE
        require_once(__DIR__ . "/../MODELO/modelo_campamento.php");
        $modeloCampamento = new modelo_campamento();
        $campamento = $modeloCampamento->obtenercampamento($datos['idcampamento']);

        if ($campamento) {
            $fecha_limite = $campamento['fecha_limite_inscripcion'];
            $fecha_actual = date('Y-m-d');
            
            if ($fecha_actual > $fecha_limite) {
                return [
                    'success' => false,
                    'message' => 'El periodo de inscripción para este campamento ha finalizado (Límite: ' . date('d/m/Y', strtotime($fecha_limite)) . ')'
                ];
            }
            
            // También validar que el campamento esté activo
            if ($campamento['estado'] !== 'activo') {
                return [
                    'success' => false,
                    'message' => 'Las inscripciones están cerradas porque el campamento no está activo.'
                ];
            }
        }

        $resultado = $this->modelo->nuevaInscripcion(
            $datos['idcampamento'],
            $idpersona,
            $datos['metodo_pago'],
            $datos['monto_pagado'] ?? 0,
            $idusuario,
            $codigo_confirmacion
        );

        if ($resultado) {
            return [
                'success' => true,
                'message' => 'Inscripción registrada exitosamente',
                'codigo_confirmacion' => $codigo_confirmacion
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Error al registrar la inscripción'
            ];
        }
    }

    // Validar pago (administradores y distritales)
    public function validarPago($idinscripcion, $validado_por = null)
    {
        // Permitir a admins (4), nacionales (1) y distritales (2)
        $rolesPermitidos = [1, 2, 4];
        $rolActual = $_SESSION['usuario']['idrol'] ?? null;

        if (!in_array($rolActual, $rolesPermitidos)) {
            return [
                'success' => false,
                'message' => 'No tiene permisos para validar pagos'
            ];
        }

        if (!$validado_por) {
            $validado_por = $_SESSION['usuario']['idusuario'] ?? null;
        }

        $resultado = $this->modelo->validarPago($idinscripcion, $validado_por);

        if ($resultado) {
            // Obtener información de la inscripción para asignar grupo
            $inscripcion = $this->modelo->obtenerInscripcion($idinscripcion);

            if ($inscripcion && isset($inscripcion['idactividad'])) {
                // Asignar automáticamente a un grupo equilibrado
                $idgrupo = $this->modelo->asignarGrupoAutomatico($idinscripcion, $inscripcion['idactividad']);

                // Obtener información del grupo asignado
                $infoGrupo = $this->modelo->obtenerInfoGrupoAsignado($idinscripcion);

                $mensaje = 'Pago validado exitosamente';
                if ($infoGrupo) {
                    $mensaje .= '. Asignado al grupo: ' . $infoGrupo['nombre_grupo'];
                }

                return [
                    'success' => true,
                    'message' => $mensaje,
                    'grupo_info' => $infoGrupo
                ];
            }

            return [
                'success' => true,
                'message' => 'Pago validado exitosamente'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Error al validar el pago'
            ];
        }
    }

    // Obtener estadísticas de campamento
    public function obtenerEstadisticas($idcampamento)
    {
        if (!$this->verificarPermisosAdmin()) {
            return [
                'success' => false,
                'message' => 'No tiene permisos para ver estadísticas'
            ];
        }

        $estadisticas = $this->modelo->obtenerEstadisticasCampamento($idcampamento);

        return [
            'success' => true,
            'data' => $estadisticas
        ];
    }

    // Obtener detalle de inscripción
    public function obtenerInscripcion($idinscripcion)
    {
        $inscripcion = $this->modelo->obtenerInscripcion($idinscripcion);

        if (!$inscripcion) {
            return [
                'success' => false,
                'message' => 'Inscripción no encontrada'
            ];
        }

        // Verificar permisos: solo el dueño o admin pueden ver
        if (!$this->verificarPermisosAdmin() && $inscripcion['idpersona'] != $_SESSION['persona_id']) {
            return [
                'success' => false,
                'message' => 'No tiene permisos para ver esta inscripción'
            ];
        }

        return [
            'success' => true,
            'data' => $inscripcion
        ];
    }

    // Métodos auxiliares
    private function verificarPermisosAdmin()
    {
        return isset($_SESSION['idrol']) && in_array($_SESSION['idrol'], [1, 2, 4]); // nacional, distrital, admin
    }

    private function generarCodigoConfirmacion()
    {
        return 'INS-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
    }

    // Manejar solicitudes AJAX
    public function procesarSolicitud()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $accion = $_POST['accion'] ?? '';

            switch ($accion) {
                case 'nueva_inscripcion':
                    return $this->nuevaInscripcion($_POST);

                case 'validar_pago':
                    $idinscripcion = $_POST['idinscripcion'] ?? 0;
                    return $this->validarPago($idinscripcion);

                case 'obtener_estadisticas':
                    $idcampamento = $_POST['idcampamento'] ?? 0;
                    return $this->obtenerEstadisticas($idcampamento);

                default:
                    return [
                        'success' => false,
                        'message' => 'Acción no válida'
                    ];
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $accion = $_GET['accion'] ?? '';

            switch ($accion) {
                case 'mis_inscripciones':
                    return $this->misInscripciones();

                case 'inscripciones_campamento':
                    $idcampamento = $_GET['idcampamento'] ?? 0;
                    $filtros = [
                        'estado_pago' => $_GET['estado_pago'] ?? '',
                        'metodo_pago' => $_GET['metodo_pago'] ?? ''
                    ];
                    return $this->obtenerInscripcionesCampamento($idcampamento, $filtros);

                case 'detalle_inscripcion':
                    $idinscripcion = $_GET['idinscripcion'] ?? 0;
                    return $this->obtenerInscripcion($idinscripcion);

                default:
                    return [
                        'success' => false,
                        'message' => 'Acción no válida'
                    ];
            }
        }
    }

    // Obtener códigos de pago para validación
    public function obtenerCodigosPago($idcampamento = null)
    {
        return $this->modelo->obtenerInscripcionesConCodigo($idcampamento);
    }

    // Verificar si una persona ya está inscrita en una actividad
    public function verificarInscripcion($idactividad, $idpersona)
    {
        return $this->modelo->verificarInscripcion($idactividad, $idpersona);
    }

    // Crear inscripción (método simplificado para usuarios)
    public function crearInscripcion($idactividad, $idpersona, $idusuario, $metodo_pago, $monto)
    {
        $codigo_confirmacion = $this->generarCodigoConfirmacion();

        return $this->modelo->nuevaInscripcion(
            $idactividad,
            $idpersona,
            $metodo_pago,
            $monto,
            $idusuario,
            $codigo_confirmacion
        );
    }

    // Obtener inscripción por ID
    public function obtenerInscripcionPorId($idinscripcion)
    {
        return $this->modelo->obtenerInscripcionPorId($idinscripcion);
    }

    /**
     * Obtener inscripciones por distrito
     * @param int $iddistrito ID del distrito
     * @return array Resultado con inscripciones del distrito
     */
    public function obtenerInscripcionesPorDistrito($iddistrito)
    {
        try {
            require_once(__DIR__ . '/../config/database.php');
            $pdo = getConnection();

            $sql = "SELECT i.*, 
                           p.nombre as nombre_persona,
                           p.apellido,
                           p.cedula,
                           p.telefono,
                           a.nombre as nombre_campamento,
                           a.costo,
                           d.nombre as distrito_nombre,
                           ig.nombre as nombre_iglesia,
                           t.nombre as nombre_talla
                    FROM inscripcion i
                    INNER JOIN persona p ON i.idpersona = p.idpersona
                    INNER JOIN actividad a ON i.idactividad = a.idactividad
                    LEFT JOIN distrito d ON p.iddistrito = d.iddistrito
                    LEFT JOIN iglesia ig ON p.idiglesia = ig.idiglesia
                    LEFT JOIN talla_camisa t ON p.idtalla = t.idtalla
                    WHERE p.iddistrito = :iddistrito
                    ORDER BY i.fecha_inscripcion DESC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([':iddistrito' => $iddistrito]);
            $inscripciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return [
                'success' => true,
                'inscripciones' => $inscripciones
            ];
        } catch (Exception $e) {
            error_log("Error en obtenerInscripcionesPorDistrito: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al obtener inscripciones del distrito',
                'inscripciones' => []
            ];
        }
    }

    /**
     * Obtener inscripciones con filtros para usuarios distritales
     * @param int $campamento_id ID del campamento
     * @param int $distrito_id ID del distrito del usuario
     * @param array $filtros Filtros a aplicar
     * @return array Resultado con inscripciones
     */
    public function obtenerInscripcionesConFiltros($campamento_id, $distrito_id, $filtros = [])
    {
        try {
            require_once(__DIR__ . '/../config/database.php');
            $pdo = getConnection();

            // PRIMERO: Verificar que el campamento pertenezca al departamento del usuario
            $stmt = $pdo->prepare("
                SELECT u.iddepartamento, a.iddepartamento as campamento_departamento
                FROM usuario u
                CROSS JOIN actividad a
                WHERE u.distrito_id = :distrito_id
                AND a.idactividad = :campamento_id
                LIMIT 1
            ");
            $stmt->execute([
                ':distrito_id' => $distrito_id,
                ':campamento_id' => $campamento_id
            ]);
            $validacion = $stmt->fetch(PDO::FETCH_ASSOC);

            // Validar que ambos departamentos coincidan
            if (!$validacion || $validacion['iddepartamento'] != $validacion['campamento_departamento']) {
                return [
                    'success' => false,
                    'message' => 'No tienes acceso a este campamento (diferente departamento)',
                    'inscripciones' => []
                ];
            }

            // Base query - obtener inscripciones del campamento
            $sql = "SELECT i.*, 
                           p.nombre as nombre_persona,
                           COALESCE(u.email, 'Sin correo') as email,
                           a.nombre as nombre_campamento
                    FROM inscripcion i
                    INNER JOIN persona p ON i.idpersona = p.idpersona
                    INNER JOIN actividad a ON i.idactividad = a.idactividad
                    LEFT JOIN usuario u ON u.persona_id = p.idpersona
                    WHERE i.idactividad = :campamento_id";

            $params = [':campamento_id' => $campamento_id];

            // Aplicar filtros
            if (!empty($filtros['estado_pago'])) {
                $sql .= " AND i.estado_pago = :estado_pago";
                $params[':estado_pago'] = $filtros['estado_pago'];
            }

            if (!empty($filtros['metodo_pago'])) {
                $sql .= " AND i.metodo_pago = :metodo_pago";
                $params[':metodo_pago'] = $filtros['metodo_pago'];
            }

            if (!empty($filtros['fecha_desde'])) {
                $sql .= " AND DATE(i.fecha_inscripcion) >= :fecha_desde";
                $params[':fecha_desde'] = $filtros['fecha_desde'];
            }

            if (!empty($filtros['fecha_hasta'])) {
                $sql .= " AND DATE(i.fecha_inscripcion) <= :fecha_hasta";
                $params[':fecha_hasta'] = $filtros['fecha_hasta'];
            }

            if (!empty($filtros['busqueda'])) {
                $sql .= " AND (p.nombre LIKE :busqueda OR p.email LIKE :busqueda OR i.codigo_confirmacion LIKE :busqueda)";
                $params[':busqueda'] = '%' . $filtros['busqueda'] . '%';
            }

            $sql .= " ORDER BY i.fecha_inscripcion DESC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $inscripciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Debug: Verificar que comprobante_pago esté en los resultados
            if (!empty($inscripciones) && count($inscripciones) > 0) {
                error_log("DEBUG Inscripciones - Sample fields: " . implode(", ", array_keys($inscripciones[0])));
                // Log first comprobante value to verify
                error_log("DEBUG Inscripciones - First comprobante_pago value: " . ($inscripciones[0]['comprobante_pago'] ?? 'NULL'));
            }

            return [
                'success' => true,
                'inscripciones' => $inscripciones
            ];
        } catch (Exception $e) {
            error_log("Error en obtenerInscripcionesConFiltros: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al obtener inscripciones',
                'inscripciones' => []
            ];
        }
    }

    /**
     * Obtener estadísticas de un campamento para distrito
     * @param int $campamento_id ID del campamento
     * @param int $distrito_id ID del distrito
     * @return array Resultado con estadísticas
     */
    public function obtenerEstadisticasCampamento($campamento_id, $distrito_id)
    {
        try {
            require_once(__DIR__ . '/../config/database.php');
            $pdo = getConnection();

            // Obtener estadísticas directamente
            // La validación de acceso ya se hizo en obtenerInscripcionesConFiltros
            $sql = "SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN estado_pago = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
                        SUM(CASE WHEN estado_pago = 'validado' THEN 1 ELSE 0 END) as validados,
                        SUM(CASE WHEN estado_pago = 'pagado' THEN 1 ELSE 0 END) as pagados,
                        SUM(CASE WHEN metodo_pago = 'efectivo_fisico' THEN 1 ELSE 0 END) as pago_efectivo,
                        SUM(CASE WHEN metodo_pago = 'wompi_online' THEN 1 ELSE 0 END) as pago_digital,
                        SUM(CASE WHEN metodo_pago = 'exento' THEN 1 ELSE 0 END) as exentos,
                        SUM(monto_pagado) as total_recaudado
                    FROM inscripcion
                    WHERE idactividad = :campamento_id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([':campamento_id' => $campamento_id]);
            $estadisticas = $stmt->fetch(PDO::FETCH_ASSOC);

            return [
                'success' => true,
                'estadisticas' => $estadisticas ?: []
            ];
        } catch (Exception $e) {
            error_log("Error en obtenerEstadisticasCampamento: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al obtener estadísticas',
                'estadisticas' => []
            ];
        }
    }

    /**
     * Validar múltiples inscripciones en lote
     * @param array $ids_inscripciones IDs de inscripciones a validar
     * @param int $distrito_id ID del distrito del usuario
     * @return array Resultado de la operación
     */
    public function validarEnLote($ids_inscripciones, $distrito_id)
    {
        try {
            require_once(__DIR__ . '/../config/database.php');
            $pdo = getConnection();

            $validado_por = $_SESSION['usuario']['idusuario'] ?? null;
            $count = 0;

            foreach ($ids_inscripciones as $id) {
                $sql = "UPDATE inscripcion 
                        SET estado_pago = 'validado',
                            validado_por = :validado_por,
                            fecha_validacion = NOW()
                        WHERE idinscripcion = :id 
                        AND estado_pago = 'pendiente'";

                $stmt = $pdo->prepare($sql);
                if ($stmt->execute([':id' => $id, ':validado_por' => $validado_por])) {
                    $count += $stmt->rowCount();
                }
            }

            return [
                'success' => true,
                'message' => "Se validaron $count inscripción(es) exitosamente"
            ];
        } catch (Exception $e) {
            error_log("Error en validarEnLote: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al validar inscripciones en lote'
            ];
        }
    }

    /**
     * Actualizar pago de una inscripción
     * @param int $idinscripcion ID de la inscripción
     * @param float $monto_pagado Monto pagado
     * @param string $estado_pago Estado del pago
     * @param int $distrito_id ID del distrito
     * @return array Resultado de la operación
     */
    public function actualizarPagoInscripcion($idinscripcion, $monto_pagado, $estado_pago, $distrito_id)
    {
        try {
            require_once(__DIR__ . '/../config/database.php');
            $pdo = getConnection();

            $sql = "UPDATE inscripcion 
                    SET monto_pagado = :monto_pagado,
                        estado_pago = :estado_pago,
                        validado_por = :validado_por,
                        fecha_validacion = NOW()
                    WHERE idinscripcion = :idinscripcion";

            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([
                ':idinscripcion' => $idinscripcion,
                ':monto_pagado' => $monto_pagado,
                ':estado_pago' => $estado_pago,
                ':validado_por' => $_SESSION['usuario']['idusuario'] ?? null
            ]);

            return [
                'success' => $result,
                'message' => $result ? 'Pago actualizado exitosamente' : 'Error al actualizar el pago'
            ];
        } catch (Exception $e) {
            error_log("Error en actualizarPagoInscripcion: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al actualizar el pago'
            ];
        }
    }

    /**
     * Obtener códigos de pago para distrito
     * @param int $distrito_id ID del distrito
     * @param array $filtros Filtros opcionales
     * @return array Resultado con códigos de pago
     */
    public function obtenerCodigosPagoDistrito($distrito_id, $filtros = [])
    {
        try {
            require_once(__DIR__ . '/../config/database.php');
            $pdo = getConnection();

            // Obtener el departamento del usuario
            $stmt = $pdo->prepare("
                SELECT iddepartamento
                FROM usuario
                WHERE distrito_id = :distrito_id
                LIMIT 1
            ");
            $stmt->execute([':distrito_id' => $distrito_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$result || !$result['iddepartamento']) {
                return [
                    'success' => false,
                    'message' => 'No se pudo determinar tu departamento',
                    'inscripciones' => []
                ];
            }

            $iddepartamento_usuario = $result['iddepartamento'];

            // Get payment codes ONLY from same department AND same district
            // IMPORTANTE: Filtra por departamento de la actividad Y distrito de la persona
            $sql = "SELECT i.*, 
                           p.nombre as nombre_persona,
                           u.email as email,
                           a.nombre as nombre_actividad,
                           a.nombre as nombre_campamento,
                           a.costo as costo_actividad,
                           a.idactividad,
                           a.iddepartamento,
                           ig.nombre as nombre_iglesia,
                           d.nombre as nombre_distrito,
                           i.codigo_confirmacion as codigo_pago
                    FROM inscripcion i
                    INNER JOIN persona p ON i.idpersona = p.idpersona
                    INNER JOIN actividad a ON i.idactividad = a.idactividad
                    LEFT JOIN usuario u ON u.persona_id = p.idpersona
                    LEFT JOIN iglesia ig ON u.idiglesia = ig.idiglesia
                    LEFT JOIN distrito d ON p.iddistrito = d.iddistrito
                    WHERE a.iddepartamento = :iddepartamento
                    AND p.iddistrito = :iddistrito
                    AND i.codigo_confirmacion IS NOT NULL
                    AND i.codigo_confirmacion != ''
                    AND i.metodo_pago = 'efectivo_fisico'";

            $params = [
                ':iddepartamento' => $iddepartamento_usuario,
                ':iddistrito' => $distrito_id
            ];

            // Apply filters
            if (!empty($filtros['estado_pago'])) {
                $sql .= " AND i.estado_pago = :estado_pago";
                $params[':estado_pago'] = $filtros['estado_pago'];
            }

            if (!empty($filtros['campamento_id'])) {
                $sql .= " AND i.idactividad = :campamento_id";
                $params[':campamento_id'] = $filtros['campamento_id'];
            }

            if (!empty($filtros['busqueda'])) {
                $sql .= " AND (p.nombre LIKE :busqueda OR i.codigo_pago LIKE :busqueda)";
                $params[':busqueda'] = '%' . $filtros['busqueda'] . '%';
            }

            $sql .= " ORDER BY i.fecha_inscripcion DESC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $codigos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return [
                'success' => true,
                'inscripciones' => $codigos
            ];
        } catch (Exception $e) {
            error_log("Error en obtenerCodigosPagoDistrito: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al obtener códigos de pago',
                'inscripciones' => []
            ];
        }
    }

    /**
     * Validar pago con código para distrito con validación de departamento
     * IMPORTANTE: Solo permite validar pagos de campamentos del mismo departamento
     * @param int $idinscripcion ID de la inscripción
     * @param float $monto_recibido Monto recibido
     * @param int $distrito_id ID del distrito del usuario
     * @return array Resultado de la validación
     */
    public function validarPagoConCodigo($idinscripcion, $monto_recibido, $distrito_id)
    {
        try {
            require_once(__DIR__ . '/../config/database.php');
            $pdo = getConnection();

            // VALIDAR: Verificar que el campamento de la inscripción pertenezca al departamento del usuario
            $stmt = $pdo->prepare("
                SELECT u.iddepartamento, a.iddepartamento as campamento_departamento, i.estado_pago
                FROM usuario u
                CROSS JOIN inscripcion i
                INNER JOIN actividad a ON i.idactividad = a.idactividad
                WHERE u.distrito_id = :distrito_id
                AND i.idinscripcion = :idinscripcion
                LIMIT 1
            ");
            $stmt->execute([
                ':distrito_id' => $distrito_id,
                ':idinscripcion' => $idinscripcion
            ]);
            $validacion = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$validacion) {
                return [
                    'success' => false,
                    'message' => 'Inscripción no encontrada'
                ];
            }

            if ($validacion['iddepartamento'] != $validacion['campamento_departamento']) {
                return [
                    'success' => false,
                    'message' => 'No tienes permiso para validar esta inscripción (diferente departamento)'
                ];
            }

            if ($validacion['estado_pago'] === 'validado') {
                return [
                    'success' => false,
                    'message' => 'Esta inscripción ya fue validada'
                ];
            }

            // Validar el pago
            $stmt = $pdo->prepare("
                UPDATE inscripcion 
                SET estado_pago = 'validado',
                    monto_pagado = :monto_recibido
                WHERE idinscripcion = :idinscripcion
            ");

            $result = $stmt->execute([
                ':idinscripcion' => $idinscripcion,
                ':monto_recibido' => $monto_recibido
            ]);

            return [
                'success' => $result,
                'message' => $result ? 'Pago validado exitosamente' : 'Error al validar el pago'
            ];

        } catch (Exception $e) {
            error_log("Error en validarPagoConCodigo: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al validar el pago: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Rechazar pago para distrito con validación de departamento
     * @param int $idinscripcion ID de la inscripción
     * @param string $motivo Motivo del rechazo
     * @param int $distrito_id ID del distrito del usuario
     * @return array Resultado del rechazo
     */
    public function rechazarPago($idinscripcion, $motivo, $distrito_id)
    {
        try {
            require_once(__DIR__ . '/../config/database.php');
            $pdo = getConnection();

            // VALIDAR: Verificar que el campamento de la inscripción pertenezca al departamento del usuario
            $stmt = $pdo->prepare("
                SELECT u.iddepartamento, a.iddepartamento as campamento_departamento
                FROM usuario u
                CROSS JOIN inscripcion i
                INNER JOIN actividad a ON i.idactividad = a.idactividad
                WHERE u.distrito_id = :distrito_id
                AND i.idinscripcion = :idinscripcion
                LIMIT 1
            ");
            $stmt->execute([
                ':distrito_id' => $distrito_id,
                ':idinscripcion' => $idinscripcion
            ]);
            $validacion = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$validacion) {
                return [
                    'success' => false,
                    'message' => 'Inscripción no encontrada'
                ];
            }

            if ($validacion['iddepartamento'] != $validacion['campamento_departamento']) {
                return [
                    'success' => false,
                    'message' => 'No tienes permiso para rechazar esta inscripción (diferente departamento)'
                ];
            }

            // Rechazar el pago
            $stmt = $pdo->prepare("
                UPDATE inscripcion 
                SET estado_pago = 'pendiente',
                    codigo_confirmacion = NULL,
                    monto_pagado = 0
                WHERE idinscripcion = :idinscripcion
            ");

            $result = $stmt->execute([':idinscripcion' => $idinscripcion]);

            // TODO: Enviar notificación al usuario con el motivo del rechazo

            return [
                'success' => $result,
                'message' => $result ? 'Pago rechazado exitosamente' : 'Error al rechazar el pago'
            ];

        } catch (Exception $e) {
            error_log("Error en rechazarPago: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al rechazar el pago: ' . $e->getMessage()
            ];
        }
    }
}

// Si se llama directamente, procesar solicitud
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    $controlador = new ControladorInscripcion();
    $resultado = $controlador->procesarSolicitud();
    header('Content-Type: application/json');
    echo json_encode($resultado);
}
?>