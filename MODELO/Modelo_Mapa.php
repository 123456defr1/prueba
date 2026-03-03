<?php

class Modelo_Mapa
{
    private $archivoJson;

    public function __construct()
    {
        $this->archivoJson = __DIR__ . '/../vistas/json/iglesias.json';
    }

    /**
     * Leer todas las ubicaciones del archivo JSON
     */
    public function listarUbicaciones()
    {
        if (!file_exists($this->archivoJson)) {
            return [];
        }

        $contenido = file_get_contents($this->archivoJson);
        $ubicaciones = json_decode($contenido, true);

        return $ubicaciones ?? [];
    }

    /**
     * Obtener una ubicación por ID
     */
    public function obtenerUbicacion($id)
    {
        $ubicaciones = $this->listarUbicaciones();

        foreach ($ubicaciones as $ubicacion) {
            if ($ubicacion['id'] == $id) {
                return $ubicacion;
            }
        }

        return null;
    }

    /**
     * Agregar nueva ubicación
     */
    public function agregarUbicacion($datos)
    {
        // Crear backup antes de modificar
        $this->crearBackup();

        $ubicaciones = $this->listarUbicaciones();

        // Auto-incrementar ID
        $nuevoId = 1;
        if (!empty($ubicaciones)) {
            $ids = array_column($ubicaciones, 'id');
            $nuevoId = max($ids) + 1;
        }

        $nuevaUbicacion = [
            'id' => $nuevoId,
            'nombre' => trim($datos['nombre']),
            'direccion' => trim($datos['direccion'] ?? ''),
            'departamento' => trim($datos['departamento']),
            'distrito' => trim($datos['distrito']),
            'lat' => floatval($datos['lat']),
            'lng' => floatval($datos['lng'])
        ];

        $ubicaciones[] = $nuevaUbicacion;

        return $this->guardarUbicaciones($ubicaciones);
    }

    /**
     * Editar ubicación existente
     */
    public function editarUbicacion($id, $datos)
    {
        // Crear backup antes de modificar
        $this->crearBackup();

        $ubicaciones = $this->listarUbicaciones();
        $encontrado = false;

        foreach ($ubicaciones as &$ubicacion) {
            if ($ubicacion['id'] == $id) {
                $ubicacion['nombre'] = trim($datos['nombre']);
                $ubicacion['direccion'] = trim($datos['direccion'] ?? '');
                $ubicacion['departamento'] = trim($datos['departamento']);
                $ubicacion['distrito'] = trim($datos['distrito']);
                $ubicacion['lat'] = floatval($datos['lat']);
                $ubicacion['lng'] = floatval($datos['lng']);
                $encontrado = true;
                break;
            }
        }

        if (!$encontrado) {
            return false;
        }

        return $this->guardarUbicaciones($ubicaciones);
    }

    /**
     * Eliminar ubicación
     */
    public function eliminarUbicacion($id)
    {
        // Crear backup antes de modificar
        $this->crearBackup();

        $ubicaciones = $this->listarUbicaciones();
        $ubicacionesFiltradas = array_filter($ubicaciones, function ($ubicacion) use ($id) {
            return $ubicacion['id'] != $id;
        });

        // Reindexar array
        $ubicacionesFiltradas = array_values($ubicacionesFiltradas);

        return $this->guardarUbicaciones($ubicacionesFiltradas);
    }

    /**
     * Guardar ubicaciones en el archivo JSON
     */
    private function guardarUbicaciones($ubicaciones)
    {
        $json = json_encode($ubicaciones, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        if ($json === false) {
            return false;
        }

        $resultado = file_put_contents($this->archivoJson, $json);

        return $resultado !== false;
    }

    /**
     * Crear backup del archivo JSON
     */
    private function crearBackup()
    {
        if (!file_exists($this->archivoJson)) {
            return;
        }

        $directorioBackup = __DIR__ . '/../vistas/json/backups';
        if (!is_dir($directorioBackup)) {
            mkdir($directorioBackup, 0755, true);
        }

        $nombreBackup = 'iglesias_backup_' . date('Y-m-d_H-i-s') . '.json';
        $rutaBackup = $directorioBackup . '/' . $nombreBackup;

        copy($this->archivoJson, $rutaBackup);

        // Mantener solo los últimos 10 backups
        $this->limpiarBackupsAntiguos($directorioBackup);
    }

    /**
     * Limpiar backups antiguos
     */
    private function limpiarBackupsAntiguos($directorioBackup)
    {
        $archivos = glob($directorioBackup . '/iglesias_backup_*.json');

        if (count($archivos) > 10) {
            // Ordenar por fecha de modificación
            usort($archivos, function ($a, $b) {
                return filemtime($a) - filemtime($b);
            });

            // Eliminar los más antiguos
            $eliminar = count($archivos) - 10;
            for ($i = 0; $i < $eliminar; $i++) {
                unlink($archivos[$i]);
            }
        }
    }

    /**
     * Obtener estadísticas de ubicaciones
     */
    public function obtenerEstadisticas()
    {
        $ubicaciones = $this->listarUbicaciones();

        $stats = [
            'total' => count($ubicaciones),
            'por_departamento' => [],
            'por_distrito' => []
        ];

        foreach ($ubicaciones as $ubicacion) {
            // Contar por departamento
            $depto = $ubicacion['departamento'];
            if (!isset($stats['por_departamento'][$depto])) {
                $stats['por_departamento'][$depto] = 0;
            }
            $stats['por_departamento'][$depto]++;

            // Contar por distrito
            $distrito = $ubicacion['distrito'];
            if (!isset($stats['por_distrito'][$distrito])) {
                $stats['por_distrito'][$distrito] = 0;
            }
            $stats['por_distrito'][$distrito]++;
        }

        return $stats;
    }
}
