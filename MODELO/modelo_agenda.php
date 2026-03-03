<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_agenda
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    /**
     * Obtiene la instancia de PDO
     * @return PDO
     */
    public function getPdo()
    {
        return $this->pdo;
    }

    // Obtener toda la agenda de un campamento
    public function obtenerAgenda($idcampamento)
    {
        try {
            // Obtener las actividades
            // La tabla es programa_dia, y usa idactividad en lugar de idcampamento
            $sql = "SELECT p.*, u.nombre as nombre_responsable 
                    FROM programa_dia p
                    LEFT JOIN usuario u ON p.responsable_idusuario = u.idusuario
                    WHERE p.idactividad = :idcampamento 
                    ORDER BY p.dia ASC, p.hora_inicio ASC, p.orden ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idcampamento' => $idcampamento]);
            $actividades = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($actividades)) {
                return [];
            }

            return $actividades;

        } catch (PDOException $e) {
            error_log("Error en obtenerAgenda (idcampamento=$idcampamento): " . $e->getMessage());
            return [];
        } catch (Exception $e) {
            error_log("Error inesperado en obtenerAgenda: " . $e->getMessage());
            return [];
        }
    }

    // Verificar si existe conflicto horario
    public function verificarConflictoHorario($idcampamento, $fecha, $hora_inicio, $hora_fin, $tipo_actividad, $idagenda_excluir = null)
    {
        try {
            $sql = "SELECT idprograma as idagenda, titulo, hora_inicio, hora_fin, tipo_actividad
                    FROM programa_dia
                    WHERE idactividad = :idcampamento
                    AND dia = :fecha";

            if ($idagenda_excluir) {
                $sql .= " AND idprograma != :idagenda_excluir";
            }

            $stmt = $this->pdo->prepare($sql);
            $params = [
                ':idcampamento' => $idcampamento,
                ':fecha' => $fecha
            ];

            if ($idagenda_excluir) {
                $params[':idagenda_excluir'] = $idagenda_excluir;
            }

            $stmt->execute($params);
            $actividades_del_dia = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($actividades_del_dia)) {
                return false;
            }

            $hora_inicio_nueva = strtotime($hora_inicio);
            $hora_fin_nueva = $hora_fin ? strtotime($hora_fin) : strtotime($hora_inicio) + 3600;

            foreach ($actividades_del_dia as $actividad) {
                $hora_inicio_existe = strtotime($actividad['hora_inicio']);
                $hora_fin_existe = $actividad['hora_fin'] ? strtotime($actividad['hora_fin']) : strtotime($actividad['hora_inicio']) + 3600;

                $hay_solapamiento = (
                    ($hora_inicio_nueva >= $hora_inicio_existe && $hora_inicio_nueva < $hora_fin_existe) ||
                    ($hora_fin_nueva > $hora_inicio_existe && $hora_fin_nueva <= $hora_fin_existe) ||
                    ($hora_inicio_nueva <= $hora_inicio_existe && $hora_fin_nueva >= $hora_fin_existe)
                );

                if ($hay_solapamiento) {
                    if ($tipo_actividad === 'taller' && $actividad['tipo_actividad'] === 'taller') {
                        continue;
                    }

                    return [
                        'conflicto' => true,
                        'actividad' => $actividad['titulo'],
                        'hora' => date('H:i', $hora_inicio_existe) . ' - ' . date('H:i', $hora_fin_existe)
                    ];
                }
            }

            return false;

        } catch (PDOException $e) {
            error_log("Error en verificarConflictoHorario: " . $e->getMessage());
            return false;
        }
    }

    // Verificar si un usuario ya está asignado como responsable en otra actividad
    public function verificarUsuarioAsignado($idcampamento, $idusuario, $idagenda_excluir = null)
    {
        try {
            if (!$idusuario) {
                return false; // Si no hay usuario, no hay conflicto
            }

            $sql = "SELECT idprograma as idagenda, titulo, dia as fecha, hora_inicio, hora_fin
                    FROM programa_dia
                    WHERE idactividad = :idcampamento
                    AND responsable_idusuario = :idusuario";

            if ($idagenda_excluir) {
                $sql .= " AND idprograma != :idagenda_excluir";
            }

            $stmt = $this->pdo->prepare($sql);
            $params = [
                ':idcampamento' => $idcampamento,
                ':idusuario' => $idusuario
            ];

            if ($idagenda_excluir) {
                $params[':idagenda_excluir'] = $idagenda_excluir;
            }

            $stmt->execute($params);
            $actividad = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($actividad) {
                return [
                    'asignado' => true,
                    'actividad' => $actividad['titulo'],
                    'fecha' => date('d/m/Y', strtotime($actividad['fecha'])),
                    'hora' => date('H:i', strtotime($actividad['hora_inicio'])) .
                        ($actividad['hora_fin'] ? ' - ' . date('H:i', strtotime($actividad['hora_fin'])) : '')
                ];
            }

            return false;

        } catch (PDOException $e) {
            error_log("Error en verificarUsuarioAsignado: " . $e->getMessage());
            return false;
        }
    }

    // Agregar una nueva actividad
    public function agregarActividad($idcampamento, $titulo, $descripcion, $fecha, $hora_inicio, $hora_fin, $tipo_actividad, $ubicacion = null, $responsable_idusuario = null)
    {
        try {
            $sqlOrden = "SELECT MAX(orden) as max_orden FROM programa_dia WHERE idactividad = :idcampamento";
            $stmtOrden = $this->pdo->prepare($sqlOrden);
            $stmtOrden->execute([':idcampamento' => $idcampamento]);
            $result = $stmtOrden->fetch(PDO::FETCH_ASSOC);
            $nuevo_orden = ($result['max_orden'] ?? 0) + 1;

            $sql = "INSERT INTO programa_dia (idactividad, titulo, descripcion, dia, hora_inicio, hora_fin, tipo_actividad, ubicacion, responsable_idusuario, orden) 
                    VALUES (:idcampamento, :titulo, :descripcion, :fecha, :hora_inicio, :hora_fin, :tipo_actividad, :ubicacion, :responsable_idusuario, :nuevo_orden)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':idcampamento' => $idcampamento,
                ':titulo' => $titulo,
                ':descripcion' => $descripcion,
                ':fecha' => $fecha,
                ':hora_inicio' => $hora_inicio,
                ':hora_fin' => $hora_fin,
                ':tipo_actividad' => $tipo_actividad,
                ':ubicacion' => $ubicacion,
                ':responsable_idusuario' => $responsable_idusuario,
                ':nuevo_orden' => $nuevo_orden
            ]);

            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error en agregarActividad (idcampamento=$idcampamento, titulo=$titulo): " . $e->getMessage());
            return false;
        }
    }

    // Actualizar el orden de las actividades
    public function actualizarOrden($orden_items)
    {
        try {
            if (empty($orden_items) || !is_array($orden_items)) {
                error_log("Error en actualizarOrden: orden_items vacío o no es un array");
                return false;
            }

            $this->pdo->beginTransaction();

            $sql = "UPDATE programa_dia SET orden = :orden WHERE idprograma = :idagenda";
            $stmt = $this->pdo->prepare($sql);

            foreach ($orden_items as $index => $idagenda) {
                $stmt->execute([
                    ':orden' => $index + 1,
                    ':idagenda' => $idagenda
                ]);
            }

            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            error_log("Error en actualizarOrden: " . $e->getMessage());
            return false;
        }
    }

    // Eliminar actividad
    public function eliminarActividad($idagenda)
    {
        try {
            $sql = "DELETE FROM programa_dia WHERE idprograma = :idagenda";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':idagenda' => $idagenda]);
        } catch (PDOException $e) {
            error_log("Error en eliminarActividad (idagenda=$idagenda): " . $e->getMessage());
            return false;
        }
    }

    // Obtener una actividad específica
    public function obtenerActividad($idagenda)
    {
        try {
            // Se usa idprograma
            $sql = "SELECT *, idprograma as idagenda FROM programa_dia WHERE idprograma = :idagenda";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idagenda' => $idagenda]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerActividad (idagenda=$idagenda): " . $e->getMessage());
            return false;
        }
    }

    // Actualizar actividad
    public function actualizarActividad($idagenda, $titulo, $descripcion, $fecha, $hora_inicio, $hora_fin, $tipo_actividad, $ubicacion = null, $responsable_idusuario = null)
    {
        try {
            $sql = "UPDATE programa_dia 
                    SET titulo = :titulo, 
                        descripcion = :descripcion, 
                        dia = :fecha, 
                        hora_inicio = :hora_inicio, 
                        hora_fin = :hora_fin, 
                        tipo_actividad = :tipo_actividad,
                        ubicacion = :ubicacion,
                        responsable_idusuario = :responsable_idusuario
                    WHERE idprograma = :idagenda";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':titulo' => $titulo,
                ':descripcion' => $descripcion,
                ':fecha' => $fecha,
                ':hora_inicio' => $hora_inicio,
                ':hora_fin' => $hora_fin,
                ':tipo_actividad' => $tipo_actividad,
                ':ubicacion' => $ubicacion,
                ':responsable_idusuario' => $responsable_idusuario,
                ':idagenda' => $idagenda
            ]);
        } catch (PDOException $e) {
            error_log("Error en actualizarActividad (idagenda=$idagenda, titulo=$titulo): " . $e->getMessage());
            return false;
        }
    }

    // Obtener programa del día organizado por fechas (alias)
    public function obtenerProgramaDia($idcampamento)
    {
        try {
            $sql = "SELECT * FROM programa_dia 
                    WHERE idactividad = :idcampamento 
                    ORDER BY dia, hora_inicio";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idcampamento' => $idcampamento]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerProgramaDia: " . $e->getMessage());
            return [];
        }
    }
}
?>