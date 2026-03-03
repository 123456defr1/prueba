<?php
require_once(__DIR__ . "/../MODELO/modelo_campamento.php");

class controlador_campamento
{
    private $modeloCampamento;

    public function __construct()
    {
        $this->modeloCampamento = new modelo_campamento();
    }

    /**
     * Crear un nuevo campamento
     */
    public function crearCampamento($nombre, $tipo, $descripcion, $fecha_inicio, $fecha_fin, $fecha_limite_inscripcion, $lugar, $costo, $pago_minimo, $iddepartamento, $iddistrito, $estado, $usuario_id)
    {
        try {
            $idCampamento = $this->modeloCampamento->nuevocampamento(
                $nombre,
                $tipo,
                $descripcion,
                $fecha_inicio,
                $fecha_fin,
                $fecha_limite_inscripcion,
                $lugar,
                $costo,
                $pago_minimo,
                $iddepartamento,
                $iddistrito,
                $estado,
                $usuario_id
            );

            if ($idCampamento) {
                // Crear chats de la actividad por distrito y agregar usuarios distritales
                $this->crearChatsPorDistritoActividad($idCampamento, $nombre, $tipo, $iddepartamento, $usuario_id);
            }

            return $idCampamento;
        } catch (Exception $e) {
            error_log("Error en crearCampamento: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Crear chats de la actividad (campamento/convención) por cada distrito del departamento
     */
    private function crearChatsPorDistritoActividad($idActividad, $nombreActividad, $tipo, $iddepartamento, $usuario_id)
    {
        require_once(__DIR__ . "/../MODELO/modelo_conversacion.php");
        require_once(__DIR__ . "/controlador_participante_conversacion.php");
        require_once(__DIR__ . "/controlador_distrito.php");

        $modeloConversacion = new modelo_conversacion();
        $controladorParticipante = new controlador_participante_conversacion();
        $controladorDistrito = new controlador_distrito();

        $pdo = getConnection();

        // Log inicial
        error_log("=== INICIANDO CREACIÓN DE CHATS ===");
        error_log("ID Actividad: $idActividad, Nombre: $nombreActividad, Tipo: $tipo, Departamento: $iddepartamento");

        // Obtener todos los distritos del departamento
        $stmt = $pdo->prepare("
            SELECT iddistrito, nombre 
            FROM distrito 
            WHERE iddepartamento = ?
        ");
        $stmt->execute([$iddepartamento]);
        $distritos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        error_log("Distritos encontrados: " . count($distritos));

        foreach ($distritos as $distrito) {
            $iddistrito = $distrito['iddistrito'];
            $nombreDistrito = $distrito['nombre'];

            error_log("Procesando distrito: $nombreDistrito (ID: $iddistrito)");

            // Crear conversación para este distrito
            $tipoTexto = ($tipo === 'convencion') ? 'la convención' : 'el campamento';
            $idconversacion = $modeloConversacion->crearConversacion(
                "Chat {$nombreDistrito} - {$nombreActividad}",
                $tipo,
                $idActividad,
                $usuario_id,
                "Chat del distrito {$nombreDistrito} para {$tipoTexto} {$nombreActividad}"
            );

            error_log("Conversación creada con ID: " . ($idconversacion ?: 'FALLÓ'));

            if ($idconversacion) {
                // Agregar campo iddistrito a la conversación
                $stmt_update = $pdo->prepare("
                    UPDATE conversaciones 
                    SET iddistrito = ? 
                    WHERE idconversacion = ?
                ");
                $stmt_update->execute([$iddistrito, $idconversacion]);
                error_log("Distrito asignado a conversación");

                // Obtener usuarios distritales de este distrito
                $stmt_distritales = $pdo->prepare("
                    SELECT u.idusuario 
                    FROM usuario u
                    INNER JOIN rol r ON u.idrol = r.idrol
                    WHERE u.distrito_id = ? 
                    AND r.rol = 'distrital'
                    AND u.estado = 'activo'
                ");
                $stmt_distritales->execute([$iddistrito]);
                $distritales = $stmt_distritales->fetchAll(PDO::FETCH_COLUMN);

                error_log("Distritales encontrados: " . count($distritales));

                // Agregar distritales como participantes
                foreach ($distritales as $idusuario) {
                    $controladorParticipante->agregar($idconversacion, $idusuario);
                    error_log("Usuario $idusuario agregado como participante");
                }

                error_log("✓ Chat creado para distrito '{$nombreDistrito}' de la actividad #{$idActividad} ({$tipo}) con " . count($distritales) . " distritales");
            }
        }

        error_log("=== CREACIÓN DE CHATS COMPLETADA ===");
        return true;
    }

    /**
     * Actualizar un campamento existente
     */
    public function actualizarCampamento($id, $nombre, $tipo, $descripcion, $fecha_inicio, $fecha_fin, $fecha_limite_inscripcion, $lugar, $costo, $iddepartamento, $iddistrito, $estado, $usuario_id)
    {
        try {
            $resultado = $this->modeloCampamento->actualizarcampamento(
                $id,
                $nombre,
                $tipo,
                $descripcion,
                $fecha_inicio,
                $fecha_fin,
                $fecha_limite_inscripcion,
                $lugar,
                $costo,
                $iddepartamento,
                $iddistrito,
                $estado,
                $usuario_id
            );

            return $resultado;
        } catch (Exception $e) {
            error_log("Error en actualizarCampamento: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar un campamento (borrado lógico)
     */
    public function eliminarCampamento($id, $usuarioId)
    {
        try {
            $resultado = $this->modeloCampamento->eliminarcampamento($id, $usuarioId);
            return $resultado;
        } catch (Exception $e) {
            error_log("Error en eliminarCampamento: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener un campamento por ID
     */
    public function obtenerCampamento($id)
    {
        try {
            $campamento = $this->modeloCampamento->obtenercampamento($id);
            return $campamento;
        } catch (Exception $e) {
            error_log("Error en obtenerCampamento: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Listar campamentos con filtros opcionales
     */
    public function listarCampamentos($filtros = [])
    {
        try {
            $campamentos = $this->modeloCampamento->listarcampamentos($filtros);
            return $campamentos ?: [];
        } catch (Exception $e) {
            error_log("Error en listarCampamentos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener un campamento por ID (alias de obtenerCampamento para compatibilidad)
     */
    public function obtenerCampamentoPorId($id)
    {
        return $this->obtenerCampamento($id);
    }

    /**
     * Obtener campamentos del departamento del usuario (para usuarios distritales)
     * Sigue el patrón MVC - toda la lógica de negocio está en el controlador
     * @param int $distrito_id ID del distrito del usuario
     * @return array Array con campamentos del departamento del usuario
     */
    public function obtenerCampamentosPorDepartamentoUsuario($distrito_id)
    {
        try {
            require_once(__DIR__ . '/../config/database.php');
            $pdo = getConnection();

            // IMPORTANTE: Obtener el departamento directamente del usuario
            // Los usuarios distritales tienen su departamento asignado en usuario.iddepartamento
            $stmt = $pdo->prepare("
                SELECT u.iddepartamento
                FROM usuario u
                WHERE u.distrito_id = :distrito_id
                LIMIT 1
            ");
            $stmt->execute([':distrito_id' => $distrito_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$result || !$result['iddepartamento']) {
                return [
                    'success' => false,
                    'message' => 'No se pudo determinar tu departamento. Por favor contacta al administrador.',
                    'campamentos' => []
                ];
            }

            $iddepartamento_usuario = $result['iddepartamento'];

            // Obtener TODOS los campamentos del departamento del usuario
            $stmt = $pdo->prepare("
                SELECT a.*,
                       d.nombre as nombre_departamento,
                       dist.nombre as nombre_distrito
                FROM actividad a
                LEFT JOIN departamento d ON a.iddepartamento = d.iddepartamento
                LEFT JOIN distrito dist ON a.iddistrito = dist.iddistrito
                WHERE a.iddepartamento = :iddepartamento
                AND a.tipo IN ('campamento', 'convencion')
                ORDER BY a.fecha_inicio DESC
            ");
            $stmt->execute([':iddepartamento' => $iddepartamento_usuario]);
            $campamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return [
                'success' => true,
                'campamentos' => $campamentos,
                'iddepartamento' => $iddepartamento_usuario
            ];

        } catch (Exception $e) {
            error_log("Error en obtenerCampamentosPorDepartamentoUsuario: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al obtener campamentos: ' . $e->getMessage(),
                'campamentos' => []
            ];
        }
    }

    /**
     * Obtener campamentos del departamento del usuario distrital
     * IMPORTANTE: Filtra por departamento, no solo por distrito
     * @param int $distrito_id ID del distrito
     * @return array Lista de campamentos del departamento del usuario
     */
    public function obtenerCampamentosDistrito($distrito_id)
    {
        try {
            require_once(__DIR__ . '/../config/database.php');
            $pdo = getConnection();

            // Obtener el departamento del usuario
            $stmt = $pdo->prepare("
                SELECT u.iddepartamento
                FROM usuario u
                WHERE u.distrito_id = :distrito_id
                LIMIT 1
            ");
            $stmt->execute([':distrito_id' => $distrito_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$result || !$result['iddepartamento']) {
                error_log("obtenerCampamentosDistrito: No se encontró departamento para distrito_id=$distrito_id");
                return [];
            }

            $iddepartamento = $result['iddepartamento'];

            // Obtener solo campamentos del mismo departamento
            return $this->modeloCampamento->listarcampamentos(['iddepartamento' => $iddepartamento]);
        } catch (Exception $e) {
            error_log("Error obteniendo campamentos del distrito: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Listar campamentos por departamento (para usuarios nacionales)
     * @param int $iddepartamento ID del departamento
     * @return array Lista de campamentos
     */
    public function listarCampamentosPorDepartamento($iddepartamento)
    {
        try {
            return $this->modeloCampamento->listarcampamentos([
                'iddepartamento' => $iddepartamento,
                'iddistrito' => null // Solo nacionales (sin distrito específico)
            ]);
        } catch (Exception $e) {
            error_log("Error en listarCampamentosPorDepartamento: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Verificar si usuario puede acceder al campamento según departamento
     * @param int $idcampamento ID del campamento
     * @param int $iddepartamento ID del departamento del usuario
     * @return bool true si puede acceder, false si no
     */
    public function verificarAccesoCampamento($idcampamento, $iddepartamento)
    {
        try {
            $campamento = $this->obtenerCampamento($idcampamento);
            if (!$campamento) {
                return false;
            }
            return $campamento['iddepartamento'] == $iddepartamento;
        } catch (Exception $e) {
            error_log("Error en verificarAccesoCampamento: " . $e->getMessage());
            return false;
        }
    }
}