<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_actividad
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    public function nuevaActividad(
        $nombre,
        $tipo,
        $descripcion,
        $fecha_inicio,
        $fecha_fin,
        $fecha_limite_inscripcion,
        $lugar = null,
        $costo,
        $iddepartamento = null,
        $iddistrito = null,
        $estado = 'activo'
    ) {
        try {
            $sql = "INSERT INTO actividad (
                nombre, tipo, descripcion, fecha_inicio, fecha_fin,
                fecha_limite_inscripcion, lugar, costo, iddepartamento, iddistrito, estado
            ) VALUES (
                :nombre, :tipo, :descripcion, :fecha_inicio, :fecha_fin,
                :fecha_limite_inscripcion, :lugar, :costo, :iddepartamento, :iddistrito, :estado
            )";

            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute([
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

            return $result ? $this->pdo->lastInsertId() : false;

        } catch (PDOException $e) {
            error_log("Error en nuevaActividad: " . $e->getMessage());
            return false;
        }
    }

    public function actualizarActividad(
        $id,
        $nombre,
        $tipo,
        $descripcion,
        $fecha_inicio,
        $fecha_fin,
        $fecha_limite_inscripcion,
        $lugar = null,
        $costo,
        $iddepartamento = null,
        $iddistrito = null,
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
            error_log("Error en actualizarActividad: " . $e->getMessage());
            return false;
        }
    }

    public function eliminarActividad($id)
    {
        try {
            $sql = "UPDATE actividad 
                   SET estado = 'cancelado'
                   WHERE idactividad = :id";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            error_log("Error en eliminarActividad: " . $e->getMessage());
            return false;
        }
    }

    public function obtenerActividad($id)
    {
        try {
            $sql = "SELECT a.*, 
                          d.nombre AS nombre_departamento, 
                          di.nombre AS nombre_distrito
                   FROM actividad a
                   LEFT JOIN departamento d ON a.iddepartamento = d.iddepartamento
                   LEFT JOIN distrito di ON a.iddistrito = di.iddistrito
                   WHERE a.idactividad = :id";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerActividad: " . $e->getMessage());
            return false;
        }
    }

    public function listarActividades($filtros = [])
    {
        try {
            $where = "WHERE 1=1";
            $params = [];

            if (!empty($filtros['tipo'])) {
                $where .= " AND a.tipo = :tipo";
                $params[':tipo'] = $filtros['tipo'];
            }

            if (!empty($filtros['estado'])) {
                $where .= " AND a.estado = :estado";
                $params[':estado'] = $filtros['estado'];
            }

            if (!empty($filtros['iddepartamento'])) {
                $where .= " AND a.iddepartamento = :iddepartamento";
                $params[':iddepartamento'] = $filtros['iddepartamento'];
            }

            if (!empty($filtros['iddistrito'])) {
                $where .= " AND a.iddistrito = :iddistrito";
                $params[':iddistrito'] = $filtros['iddistrito'];
            }

            $sql = "SELECT a.*, 
                          d.nombre AS nombre_departamento, 
                          di.nombre AS nombre_distrito
                   FROM actividad a
                   LEFT JOIN departamento d ON a.iddepartamento = d.iddepartamento
                   LEFT JOIN distrito di ON a.iddistrito = di.iddistrito
                   $where
                   ORDER BY a.fecha_inicio DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en listarActividades: " . $e->getMessage());
            return [];
        }
    }

    public function listarActividadesActivas()
    {
        return $this->listarActividades(['estado' => 'activo']);
    }

    public function listarCampamentos()
    {
        return $this->listarActividades(['tipo' => 'campamento']);
    }

    public function listarConvenciones()
    {
        return $this->listarActividades(['tipo' => 'convencion']);
    }

    // ================= ELIMINACIÓN AUTOMÁTICA =================

    public function eliminarActividadesPasadas()
    {
        try {
            // Obtener actividades a cerrar (fecha fin < hoy)
            // Procesar todas las que NO estén ya canceladas o cerradas
            $sql = "SELECT idactividad FROM actividad WHERE fecha_fin < CURDATE() AND estado NOT IN ('cerrado', 'cancelado', 'finalizada')";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            $actividades = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $actualizados = 0;

            foreach ($actividades as $actividad) {
                $id = $actividad['idactividad'];
                
                // 1. Eliminar carpeta de galería antigua (uploads/galeria/{id})
                $dir = __DIR__ . '/../uploads/galeria/' . $id;
                if (is_dir($dir)) {
                    $files = glob($dir . '/*');
                    foreach ($files as $file) {
                        if (is_file($file)) unlink($file);
                    }
                    rmdir($dir);
                }

                // 2. Eliminar fotos de la nueva tabla galeria_multimedia
                // Primero obtener las rutas
                $sqlGal = "SELECT url_archivo FROM galeria_multimedia WHERE idactividad = :id";
                $stmtGal = $this->pdo->prepare($sqlGal);
                $stmtGal->execute([':id' => $id]);
                $fotosGaleria = $stmtGal->fetchAll(PDO::FETCH_ASSOC);

                foreach ($fotosGaleria as $foto) {
                    $rutaFoto = __DIR__ . '/../' . $foto['url_archivo']; // url_archivo es relativa a root (según controlador)
                    if (file_exists($rutaFoto)) {
                        unlink($rutaFoto);
                    }
                }

                // Borrar registros de galería multimedia
                $sqlDelGal = "DELETE FROM galeria_multimedia WHERE idactividad = :id";
                $stmtDelGal = $this->pdo->prepare($sqlDelGal);
                $stmtDelGal->execute([':id' => $id]);

                // 3. Eliminar foto principal si existe
                $act = $this->obtenerActividad($id);
                if ($act && isset($act['foto']) && !empty($act['foto'])) {
                    $rutaPrincipal = __DIR__ . '/../vistas/Imagenes/galeria/' . basename($act['foto']);
                    if (file_exists($rutaPrincipal)) {
                         unlink($rutaPrincipal);
                    }
                    // Opcional: Limpiar campo foto en BD si se desea
                    // $sqlUpdateFoto = "UPDATE actividad SET foto = NULL WHERE idactividad = :id";
                    // $this->pdo->prepare($sqlUpdateFoto)->execute([':id' => $id]);
                }

                // 4. MARCAR COMO CERRADO (Para contabilidad)
                $sqlUpdate = "UPDATE actividad 
                              SET estado = 'cerrado'
                              WHERE idactividad = :id";
                $stmtUpdate = $this->pdo->prepare($sqlUpdate);
                $stmtUpdate->execute([':id' => $id]);
                
                $actualizados++;
            }

            return $actualizados;

        } catch (PDOException $e) {
            error_log("Error en eliminarActividadesPasadas: " . $e->getMessage());
            return 0;
        }
    }
}
?>