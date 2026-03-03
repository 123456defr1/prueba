<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_Escuelasabatica
{

    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    // =====================================================
    //       OBTENER TRIMESTRE ACTUAL AUTOMÁTICO
    // =====================================================
    private function trimestreActual()
    {
        $mes = date('n'); // 1 - 12

        if ($mes >= 1 && $mes <= 3)
            return 'primer';
        if ($mes >= 4 && $mes <= 6)
            return 'segundo';
        if ($mes >= 7 && $mes <= 9)
            return 'tercer';

        return 'cuarto';
    }

    // =====================================================
    //                LISTAR TODOS
    // =====================================================
    public function listarEscuelaSabatica()
    {
        $sql = "SELECT * FROM escuela_sabatica ORDER BY tipo ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // =====================================================
    //                 OBTENER POR ID
    // =====================================================
    public function getEscuelaSabaticaPorId($id)
    {
        $sql = "SELECT * FROM escuela_sabatica WHERE idescuela_sabatica = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // =====================================================
    //        NUEVO REGISTRO (AÑO + TRIMESTRE DEL FORMULARIO)
    // =====================================================
    public function nuevaEscuela($nombre, $tipo, $trimestre, $anio, $creado_por_usuario_id, $fecha_registro, $archivo)
    {
        try {
            $sql = "INSERT INTO escuela_sabatica 
                    (nombre, tipo, trimestre, anio, creado_por_usuario_id, fecha_registro, archivo) 
                    VALUES (:nombre, :tipo, :trimestre, :anio, :creado_por_usuario_id, :fecha_registro, :archivo)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindParam(':tipo', $tipo, PDO::PARAM_STR);
            $stmt->bindParam(':trimestre', $trimestre, PDO::PARAM_STR);
            $stmt->bindParam(':anio', $anio, PDO::PARAM_STR);
            $stmt->bindParam(':creado_por_usuario_id', $creado_por_usuario_id, PDO::PARAM_INT);
            $stmt->bindParam(':fecha_registro', $fecha_registro, PDO::PARAM_STR);
            $stmt->bindParam(':archivo', $archivo, PDO::PARAM_STR);

            $result = $stmt->execute();

            if ($result) {
                error_log("Escuela Sabática agregada exitosamente: $nombre, Trimestre: $trimestre, Año: $anio");
            } else {
                error_log("Error al agregar escuela: " . print_r($stmt->errorInfo(), true));
            }

            return $result;

        } catch (PDOException $e) {
            error_log("Error en nuevaEscuela: " . $e->getMessage());
            return false;
        }
    }

    // =====================================================
    //                       EDITAR
    // =====================================================
    public function editarEscuela($idescuela_sabatica, $nombre, $tipo, $trimestre, $anio, $archivo)
    {
        try {
            $sql = "UPDATE escuela_sabatica 
                    SET nombre = :nombre, tipo = :tipo, trimestre = :trimestre, anio = :anio, archivo = :archivo 
                    WHERE idescuela_sabatica = :id";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $idescuela_sabatica, PDO::PARAM_INT);
            $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindParam(':tipo', $tipo, PDO::PARAM_STR);
            $stmt->bindParam(':trimestre', $trimestre, PDO::PARAM_STR);
            $stmt->bindParam(':anio', $anio, PDO::PARAM_STR);
            $stmt->bindParam(':archivo', $archivo, PDO::PARAM_STR);

            return $stmt->execute();

        } catch (PDOException $e) {
            error_log("Error en editarEscuela: " . $e->getMessage());
            return false;
        }
    }

    // =====================================================
    //                     ELIMINAR
    // =====================================================
    public function eliminarEscuela($idescuela_sabatica)
    {
        try {
            $escuela = $this->getEscuelaSabaticaPorId($idescuela_sabatica);

            $sql = "DELETE FROM escuela_sabatica WHERE idescuela_sabatica = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $idescuela_sabatica, PDO::PARAM_INT);

            if ($stmt->execute()) {

                if ($escuela && !empty($escuela['archivo'])) {
                    $archivo_path = __DIR__ . '/../vistas/' . ltrim($escuela['archivo'], '/');
                    if (file_exists($archivo_path)) {
                        unlink($archivo_path);
                    }
                }

                return true;
            }

            return false;

        } catch (PDOException $e) {
            error_log("Error en eliminarEscuela: " . $e->getMessage());
            return false;
        }
    }

    // =====================================================
    //         IMPORTACIÓN MASIVA DESDE ESCUELASPDF
    // =====================================================
    public function importarEscuelasMasivas($creado_por_usuario_id)
    {
        $resultado = [
            'exitos' => [],
            'duplicados' => [],
            'errores' => [],
            'total_procesados' => 0,
            'total_exitosos' => 0,
            'total_duplicados' => 0,
            'total_errores' => 0
        ];

        try {
            // Ruta a la carpeta EscuelasPDF dentro de vistas (igual que agregar_escuela.php)
            $directorio = __DIR__ . '/../vistas/EscuelasPDF/';

            // Verificar que existe el directorio
            if (!is_dir($directorio)) {
                $resultado['errores'][] = "La carpeta vistas/EscuelasPDF no existe en la ruta: $directorio";
                return $resultado;
            }

            // Escanear archivos PDF en el directorio
            $archivos = glob($directorio . '*.pdf');

            if (empty($archivos)) {
                $resultado['errores'][] = "No se encontraron archivos PDF en la carpeta ESCUELASPDF";
                return $resultado;
            }

            $resultado['total_procesados'] = count($archivos);

            // Procesar cada archivo
            foreach ($archivos as $rutaCompleta) {
                $nombreArchivo = basename($rutaCompleta);
                $rutaRelativa = 'EscuelasPDF/' . $nombreArchivo;

                // Extraer metadatos del nombre del archivo
                $metadatos = $this->extraerMetadatosDeNombre($nombreArchivo);

                // Verificar si ya existe el archivo en la base de datos
                if ($this->archivoYaExiste($rutaRelativa)) {
                    $resultado['duplicados'][] = [
                        'archivo' => $nombreArchivo,
                        'motivo' => 'El archivo ya está registrado en la base de datos'
                    ];
                    $resultado['total_duplicados']++;
                    continue;
                }

                // Intentar insertar en la base de datos
                $fecha_registro = date('Y-m-d H:i:s');
                $insertado = $this->nuevaEscuela(
                    $metadatos['nombre'],
                    $metadatos['tipo'],
                    $metadatos['trimestre'],
                    $metadatos['anio'],
                    $creado_por_usuario_id,
                    $fecha_registro,
                    $rutaRelativa
                );

                if ($insertado) {
                    $resultado['exitos'][] = [
                        'archivo' => $nombreArchivo,
                        'nombre' => $metadatos['nombre'],
                        'tipo' => $metadatos['tipo'],
                        'trimestre' => $metadatos['trimestre'],
                        'anio' => $metadatos['anio']
                    ];
                    $resultado['total_exitosos']++;
                } else {
                    $resultado['errores'][] = [
                        'archivo' => $nombreArchivo,
                        'motivo' => 'Error al insertar en la base de datos'
                    ];
                    $resultado['total_errores']++;
                }
            }

            return $resultado;

        } catch (Exception $e) {
            error_log("Error en importarEscuelasMasivas: " . $e->getMessage());
            $resultado['errores'][] = "Error general: " . $e->getMessage();
            return $resultado;
        }
    }

    // =====================================================
    //     VERIFICAR SI ARCHIVO YA EXISTE EN BD
    // =====================================================
    private function archivoYaExiste($rutaArchivo)
    {
        try {
            $sql = "SELECT COUNT(*) as total FROM escuela_sabatica WHERE archivo = :archivo";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':archivo', $rutaArchivo, PDO::PARAM_STR);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] > 0;
        } catch (PDOException $e) {
            error_log("Error en archivoYaExiste: " . $e->getMessage());
            return false;
        }
    }

    // =====================================================
    //     EXTRAER METADATOS DEL NOMBRE DEL ARCHIVO
    // =====================================================
    private function extraerMetadatosDeNombre($nombreArchivo)
    {
        $nombre = pathinfo($nombreArchivo, PATHINFO_FILENAME);
        $nombreLower = strtolower($nombre);

        // Valores por defecto
        $tipo = 'general';
        $trimestre = $this->trimestreActual();
        $anio = date('Y');

        // Detectar tipo
        if (preg_match('/juvenil/i', $nombreLower)) {
            $tipo = 'juvenil';
        } elseif (preg_match('/femenil/i', $nombreLower)) {
            $tipo = 'femenil';
        } elseif (preg_match('/infantil/i', $nombreLower)) {
            $tipo = 'infantil';
        } elseif (preg_match('/general/i', $nombreLower)) {
            $tipo = 'general';
        }

        // Detectar año (4 dígitos)
        if (preg_match('/(\d{4})/', $nombreLower, $matches)) {
            $anioDetectado = intval($matches[1]);
            // Validar que sea un año razonable (2020-2030)
            if ($anioDetectado >= 2020 && $anioDetectado <= 2030) {
                $anio = $anioDetectado;
            }
        }

        // Detectar trimestre por nombre
        if (preg_match('/primer|primero|1er|01|02|03/i', $nombreLower)) {
            $trimestre = 'primer';
        } elseif (preg_match('/segundo|2do|04|05|06/i', $nombreLower)) {
            $trimestre = 'segundo';
        } elseif (preg_match('/tercer|tercero|3er|07|08|09/i', $nombreLower)) {
            $trimestre = 'tercer';
        } elseif (preg_match('/cuarto|4to|10|11|12/i', $nombreLower)) {
            $trimestre = 'cuarto';
        }

        // Crear nombre descriptivo
        $nombreFinal = ucfirst($tipo) . ' - ' . ucfirst($trimestre) . ' Trimestre ' . $anio;

        return [
            'nombre' => $nombreFinal,
            'tipo' => $tipo,
            'trimestre' => $trimestre,
            'anio' => $anio
        ];
    }
}
?>