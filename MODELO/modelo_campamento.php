<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_campamento
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    public function nuevocampamento(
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
        $creadopor
    ) {
        try {
            // Crear campamento en la tabla actividad
            $sql = "INSERT INTO actividad (
                nombre, tipo, descripcion, fecha_inicio, fecha_fin,
                fecha_limite_inscripcion, lugar, costo, pago_minimo, iddepartamento,
                iddistrito, estado, creadopor
            ) VALUES (
                :nombre, :tipo, :descripcion, :fecha_inicio, :fecha_fin,
                :fecha_limite_inscripcion, :lugar, :costo, :pago_minimo, :iddepartamento,
                :iddistrito, :estado, :creadopor
            )";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':nombre' => $nombre,
                ':tipo' => $tipo,
                ':descripcion' => $descripcion,
                ':fecha_inicio' => $fecha_inicio,
                ':fecha_fin' => $fecha_fin,
                ':fecha_limite_inscripcion' => $fecha_limite_inscripcion,
                ':lugar' => $lugar,
                ':costo' => $costo,
                ':pago_minimo' => $pago_minimo,
                ':iddepartamento' => $iddepartamento,
                ':iddistrito' => $iddistrito,
                ':estado' => $estado,
                ':creadopor' => $creadopor
            ]);

            $idcampamento = $this->pdo->lastInsertId();

            // Intentar crear conversación/chat del campamento (opcional)
            try {
                // Verificar si existe la tabla conversaciones
                $checkTable = $this->pdo->query("SHOW TABLES LIKE 'conversaciones'");
                if ($checkTable->rowCount() > 0) {
                    include_once(__DIR__ . "/modelo_conversacion.php");
                    $modeloConv = new modelo_conversacion();

                    $titulo_chat = "Chat: " . $nombre;
                    $descripcion_chat = "Conversación del " . $tipo . " " . $nombre;

                    $modeloConv->crearConversacion(
                        $titulo_chat,
                        'campamento',
                        $idcampamento,
                        $creadopor,
                        $descripcion_chat
                    );
                }
            } catch (Exception $e) {
                error_log("Error al crear conversación del campamento (no crítico): " . $e->getMessage());
            }

            return $idcampamento;

        } catch (PDOException $e) {
            error_log("Error en nuevocampamento: " . $e->getMessage());
            return false;
        }
    }

    public function actualizarcampamento(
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
        $estado
    ) {
        try {
            $sql = "UPDATE actividad SET
                nombre = :nombre,
                tipo = :tipo,
                descripcion = :descripcion,
                fecha_inicio = :fecha_inicio,
                fecha_fin = :fecha_fin,
                fecha_limite_inscripcion = :fecha_limite_inscripcion,
                lugar = :lugar,
                costo = :costo,
                iddepartamento = :iddepartamento,
                iddistrito = :iddistrito,
                estado = :estado
                WHERE idactividad = :id";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id' => $id,
                ':nombre' => $nombre,
                ':tipo' => $tipo,
                ':descripcion' => $descripcion,
                ':fecha_inicio' => $fecha_inicio,
                ':fecha_fin' => $fecha_fin,
                ':fecha_limite_inscripcion' => $fecha_limite_inscripcion,
                ':lugar' => $lugar,
                ':costo' => $costo,
                ':iddepartamento' => $iddepartamento,
                ':iddistrito' => $iddistrito,
                ':estado' => $estado
            ]);
        } catch (PDOException $e) {
            error_log("Error en actualizarcampamento: " . $e->getMessage());
            return false;
        }
    }

    public function eliminarcampamento($id)
    {
        try {
            $sql = "UPDATE actividad 
                   SET estado = 'cancelado'
                   WHERE idactividad = :id";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            error_log("Error en eliminarcampamento: " . $e->getMessage());
            return false;
        }
    }

    public function obtenercampamento($id)
    {
        try {
            $sql = "SELECT c.*, d.nombre AS nombre_departamento, di.nombre AS nombre_distrito
                   FROM actividad c
                   LEFT JOIN departamento d ON c.iddepartamento = d.iddepartamento
                   LEFT JOIN distrito di ON c.iddistrito = di.iddistrito
                   WHERE c.idactividad = :id";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenercampamento: " . $e->getMessage());
            return false;
        }
    }

    public function listarcampamentos($filtros = [])
    {
        try {
            $where = "WHERE 1=1";
            $params = [];

            if (!empty($filtros['tipo'])) {
                $where .= " AND c.tipo = :tipo";
                $params[':tipo'] = $filtros['tipo'];
            }

            if (!empty($filtros['estado'])) {
                $where .= " AND c.estado = :estado";
                $params[':estado'] = $filtros['estado'];
            }

            if (!empty($filtros['iddepartamento'])) {
                $where .= " AND c.iddepartamento = :iddepartamento";
                $params[':iddepartamento'] = $filtros['iddepartamento'];
            }

            if (isset($filtros['iddistrito']) && $filtros['iddistrito'] === null) {
                // Solo campamentos nacionales (sin distrito asignado)
                $where .= " AND c.iddistrito IS NULL";
            } elseif (!empty($filtros['iddistrito'])) {
                // Campamentos de un distrito específico O nacionales
                $where .= " AND (c.iddistrito = :iddistrito OR c.iddistrito IS NULL)";
                $params[':iddistrito'] = $filtros['iddistrito'];
            }

            $sql = "SELECT c.*, d.nombre AS nombre_departamento, di.nombre AS nombre_distrito
                   FROM actividad c
                   LEFT JOIN departamento d ON c.iddepartamento = d.iddepartamento
                   LEFT JOIN distrito di ON c.iddistrito = di.iddistrito
                   $where
                   ORDER BY c.fecha_inicio DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $resultados;
        } catch (PDOException $e) {
            error_log("Error en listarcampamentos: " . $e->getMessage());
            return false;
        }
    }
}
?>