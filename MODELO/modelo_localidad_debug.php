<?php
include_once(__DIR__ . "/Modelo_Mapa.php");
include_once(__DIR__ . "/../config/database.php");

class modelo_localidad extends Modelo_Mapa
{
    private $pdo;

    public function __construct() {
        parent::__construct();
        $this->pdo = getConnection();
    }

    /**
     * Alias para mantener compatibilidad con el controlador
     */
    public function listarLocalidades()
    {
        return $this->listarUbicaciones();
    }

    /**
     * Alias para mantener compatibilidad con el controlador
     */
    public function obtenerLocalidad($id)
    {
        return $this->obtenerUbicacion($id);
    }

    /**
     * Alias para mantener compatibilidad con el controlador
     */
    public function agregarLocalidad($datos)
    {
        return $this->agregarUbicacion($datos);
    }

    /**
     * Alias para mantener compatibilidad con el controlador
     */
    public function actualizarLocalidad($id, $datos)
    {
        return $this->editarUbicacion($id, $datos);
    }

    /**
     * Alias para mantener compatibilidad con el controlador
     */
    public function eliminarLocalidad($id)
    {
        return $this->eliminarUbicacion($id);
    }

    /**
     * Sincronizar datos del JSON a la Base de Datos
     * IMPORTANTE: Esto sobrescribirá la tabla localidades con los datos del JSON
     */
    /**
     * También actualizará las tablas `distrito` y `iglesia` para uso administrativo
     */
    public function sincronizarConBD()
    {
        $log = [];
        try {
            $log[] = "Inicio";
            
            // 1. Obtener datos actuales del JSON
            $ubicaciones = $this->listarUbicaciones();
            $log[] = "Ubicaciones leídas: " . count($ubicaciones);

            if (empty($ubicaciones)) {
                return [
                    'success' => false,
                    'message' => 'No hay datos en el JSON para sincronizar'
                ];
            }

            // ---------------------------------------------------------
            // A. Sincronizar tabla `localidades` (Borrar y Reinsertar)
            // ---------------------------------------------------------
            $log[] = "Borrando localidades";
            $this->pdo->exec("DELETE FROM localidades");
            
            // 2. Iniciar transacción
            $log[] = "Iniciando transacción";
            $this->pdo->beginTransaction();
            $log[] = "Transacción iniciada: " . ($this->pdo->inTransaction() ? 'SI' : 'NO');
            
            $sqlLocalidades = "INSERT INTO localidades (id, nombre, departamento, ciudad, direccion, lat, lng, foto) 
                    VALUES (:id, :nombre, :departamento, :ciudad, :direccion, :lat, :lng, :foto)";
            
            $stmtLocalidades = $this->pdo->prepare($sqlLocalidades);

            // ---------------------------------------------------------
            // B. Preparar sentencias para `distrito` e `iglesia`
            // ---------------------------------------------------------
            
            // Buscar distrito por nombre
            $sqlBuscarDistrito = "SELECT iddistrito FROM distrito WHERE nombre = :nombre LIMIT 1";
            $stmtBuscarDistrito = $this->pdo->prepare($sqlBuscarDistrito);

            // Insertar distrito si no existe (sin departamento asignado)
            $sqlInsertarDistrito = "INSERT INTO distrito (nombre, iddepartamento) VALUES (:nombre, NULL)";
            $stmtInsertarDistrito = $this->pdo->prepare($sqlInsertarDistrito);

            // Insertar o Actualizar Iglesia
            $sqlUpsertIglesia = "INSERT INTO iglesia (idiglesia, nombre, iddistrito) 
                                 VALUES (:idiglesia, :nombre, :iddistrito) 
                                 ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), iddistrito = VALUES(iddistrito)";
            $stmtUpsertIglesia = $this->pdo->prepare($sqlUpsertIglesia);

            $countLocalidades = 0;
            $countIglesias = 0;
            $distritosCache = []; 

            foreach ($ubicaciones as $ubicacion) {
                // $log[] = "Procesando ID: " . $ubicacion['id'];
                
                // --- 1. Insertar en Localidades (Mapa) ---
                $paramsLocalidad = [
                    ':id' => $ubicacion['id'],
                    ':nombre' => $ubicacion['nombre'],
                    ':departamento' => $ubicacion['departamento'],
                    ':ciudad' => $ubicacion['ciudad'],
                    ':direccion' => $ubicacion['direccion'] ?? '',
                    ':lat' => $ubicacion['lat'],
                    ':lng' => $ubicacion['lng'],
                    ':foto' => $ubicacion['foto'] ?? null
                ];
                $stmtLocalidades->execute($paramsLocalidad);
                $countLocalidades++;

                // --- 2. Gestionar Distrito ---
                $nombreDistrito = trim($ubicacion['distrito']);
                $idDistrito = null;

                if (!empty($nombreDistrito)) {
                    if (isset($distritosCache[$nombreDistrito])) {
                        $idDistrito = $distritosCache[$nombreDistrito];
                    } else {
                        // Buscar en BD
                        $stmtBuscarDistrito->execute([':nombre' => $nombreDistrito]);
                        $distritoDB = $stmtBuscarDistrito->fetch(PDO::FETCH_ASSOC);

                        if ($distritoDB) {
                            $idDistrito = $distritoDB['iddistrito'];
                        } else {
                            // Crear nuevo
                            $stmtInsertarDistrito->execute([':nombre' => $nombreDistrito]);
                            $idDistrito = $this->pdo->lastInsertId();
                        }
                        // Guardar en cache
                        $distritosCache[$nombreDistrito] = $idDistrito;
                    }
                }

                // --- 3. Sincronizar Iglesia ---
                if (!empty($ubicacion['id'])) {
                    $stmtUpsertIglesia->execute([
                        ':idiglesia' => $ubicacion['id'],
                        ':nombre' => $ubicacion['nombre'],
                        ':iddistrito' => $idDistrito
                    ]);
                    $countIglesias++;
                }
            }

            // 5. Confirmar transacción
            $log[] = "Haciendo commit";
            try {
                if (!$this->pdo->commit()) {
                    throw new Exception("Commit falló");
                }
            } catch (Exception $e) {
                throw new Exception("Error en commit: " . $e->getMessage());
            }

            return [
                'success' => true,
                'message' => "Sincronización completada. $countLocalidades localidades y $countIglesias iglesias sincronizadas.",
                'count' => $countLocalidades
            ];

        } catch (Exception $e) {
            $msg = $e->getMessage();
            $log[] = "Excepción: " . $msg;
            
            // Revertir cambios si hay error y la transacción está activa
            try {
                if ($this->pdo->inTransaction()) {
                    $this->pdo->rollBack();
                    $log[] = "Rollback exitoso";
                } else {
                    $log[] = "No había transacción activa para rollback";
                }
            } catch (Exception $e2) {
                $msg .= " | Error rollback: " . $e2->getMessage();
                $log[] = "Error rollback: " . $e2->getMessage();
            }
            
            error_log("Error en sincronizarConBD: " . $msg);
            return [
                'success' => false,
                'message' => 'Error: ' . $msg . ' | Log: ' . implode(" -> ", $log)
            ];
        }
    }
}
?>
