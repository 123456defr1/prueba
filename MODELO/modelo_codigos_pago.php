<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_codigos_pago
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    /**
     * Generar código único para pago
     */
    private function generarCodigoUnico($idcampamento)
    {
        $fecha = date('Ymd');
        $numero = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        return "INS-{$fecha}-{$numero}";
    }

    /**
     * Generar un nuevo código de pago (crear inscripción vacía)
     */
    public function generarCodigo($idcampamento, $generado_por)
    {
        try {
            $intentos = 0;
            $max_intentos = 10;

            do {
                $codigo = $this->generarCodigoUnico($idcampamento);
                $existe = $this->obtenerCodigoPorCodigo($codigo);
                $intentos++;
            } while ($existe && $intentos < $max_intentos);

            if ($intentos >= $max_intentos) {
                throw new Exception("No se pudo generar un código único");
            }

            // Crear una inscripción "placeholder" sin persona asignada aún
            $sql = "INSERT INTO inscripcion (idactividad, idpersona, codigo_confirmacion, inscrito_por_usuario_id, estado_pago, metodo_pago)
                    VALUES (:idactividad, 0, :codigo, :generado_por, 'pendiente', 'efectivo_fisico')";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':idactividad' => $idcampamento,
                ':codigo' => $codigo,
                ':generado_por' => $generado_por
            ]);

            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error en generarCodigo: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Generar múltiples códigos en lote
     */
    public function generarCodigosLote($idcampamento, $cantidad, $generado_por)
    {
        try {
            $this->pdo->beginTransaction();
            $codigos_generados = [];

            for ($i = 0; $i < $cantidad; $i++) {
                $idcodigo = $this->generarCodigo($idcampamento, $generado_por);
                if ($idcodigo) {
                    $codigos_generados[] = $idcodigo;
                }
            }

            $this->pdo->commit();
            return $codigos_generados;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Error en generarCodigosLote: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener código por ID
     */
    public function obtenerCodigo($idinscripcion)
    {
        try {
            $sql = "SELECT i.*, a.nombre as nombre_campamento, 
                           p.nombre as nombre_persona_uso,
                           u.nombre as nombre_generador
                    FROM inscripcion i
                    INNER JOIN actividad a ON i.idactividad = a.idactividad
                    LEFT JOIN persona p ON i.idpersona = p.idpersona AND i.idpersona > 0
                    LEFT JOIN usuario u ON i.inscrito_por_usuario_id = u.idusuario
                    WHERE i.idinscripcion = :idinscripcion";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idinscripcion' => $idinscripcion]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerCodigo: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Buscar código por string
     */
    public function obtenerCodigoPorCodigo($codigo)
    {
        try {
            $sql = "SELECT i.*, a.nombre as nombre_campamento
                    FROM inscripcion i
                    INNER JOIN actividad a ON i.idactividad = a.idactividad
                    WHERE i.codigo_confirmacion = :codigo";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':codigo' => $codigo]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerCodigoPorCodigo: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Marcar código como usado (asignar persona)
     */
    public function marcarComoUsado($idinscripcion, $idpersona)
    {
        try {
            $sql = "UPDATE inscripcion 
                    SET idpersona = :idpersona
                    WHERE idinscripcion = :idinscripcion AND idpersona = 0";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':idinscripcion' => $idinscripcion,
                ':idpersona' => $idpersona
            ]);
        } catch (PDOException $e) {
            error_log("Error en marcarComoUsado: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Listar códigos de un campamento
     */
    public function listarCodigosCampamento($idcampamento, $usado = null)
    {
        try {
            $sql = "SELECT i.idinscripcion, i.codigo_confirmacion as codigo, 
                           i.estado_pago, i.fecha_inscripcion as fecha_generacion,
                           i.idpersona > 0 as usado,
                           p.nombre as nombre_persona_uso,
                           u.nombre as nombre_generador
                    FROM inscripcion i
                    LEFT JOIN persona p ON i.idpersona = p.idpersona AND i.idpersona > 0
                    LEFT JOIN usuario u ON i.inscrito_por_usuario_id = u.idusuario
                    WHERE i.idactividad = :idcampamento";

            if ($usado !== null) {
                $sql .= $usado ? " AND i.idpersona > 0" : " AND i.idpersona = 0";
            }

            $sql .= " ORDER BY i.fecha_inscripcion DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idcampamento' => $idcampamento]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en listarCodigosCampamento: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Verificar si un código está disponible
     */
    public function verificarCodigoDisponible($codigo)
    {
        try {
            $sql = "SELECT idinscripcion, idpersona FROM inscripcion WHERE codigo_confirmacion = :codigo";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':codigo' => $codigo]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$resultado) {
                return ['disponible' => false, 'mensaje' => 'Código no existe'];
            }

            if ($resultado['idpersona'] > 0) {
                return ['disponible' => false, 'mensaje' => 'Código ya usado'];
            }

            return ['disponible' => true, 'idinscripcion' => $resultado['idinscripcion']];
        } catch (PDOException $e) {
            error_log("Error en verificarCodigoDisponible: " . $e->getMessage());
            return ['disponible' => false, 'mensaje' => 'Error al verificar código'];
        }
    }
}