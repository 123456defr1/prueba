<?php
/**
 * Controlador para galería de campamentos
 */

class ControladorGaleria
{
    private $modeloGaleria;
    private $modeloCampamento;

    public function __construct()
    {
        require_once(__DIR__ . '/../MODELO/modelo_galeria_multimedia.php');
        require_once(__DIR__ . '/../MODELO/modelo_campamento.php');

        $this->modeloGaleria = new modelo_galeria_multimedia();
        $this->modeloCampamento = new modelo_campamento();
    }

    /**
     * Obtener multimedia por campamento
     */
    public function obtenerMultimediaPorCampamento($campamento_id)
    {
        try {
            return $this->modeloGaleria->listarPorCampamento($campamento_id);
        } catch (Exception $e) {
            error_log("Error obteniendo multimedia: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Subir multimedia
     */
    public function subirMultimedia($campamento_id, $archivo, $titulo = '', $descripcion = '')
    {
        try {
            // Validar archivo
            $validacion = $this->validarArchivo($archivo);
            if (!$validacion['success']) {
                return $validacion;
            }

            // Subir archivo
            $ruta = $this->guardarArchivo($archivo, $campamento_id);
            if (!$ruta) {
                return [
                    'success' => false,
                    'message' => 'Error al guardar el archivo'
                ];
            }

            // Guardar en BD
            $datos = [
                'campamento_id' => $campamento_id,
                'titulo' => $titulo,
                'descripcion' => $descripcion,
                'ruta' => $ruta,
                'tipo' => $archivo['type']
            ];

            $id = $this->modeloGaleria->crear($datos);

            if ($id) {
                return [
                    'success' => true,
                    'message' => 'Multimedia subido exitosamente',
                    'id' => $id
                ];
            }

            return [
                'success' => false,
                'message' => 'Error al registrar el multimedia'
            ];
        } catch (Exception $e) {
            error_log("Error subiendo multimedia: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Validar archivo multimedia
     */
    private function validarArchivo($archivo)
    {
        // Tipos permitidos
        $tipos_permitidos = [
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/gif',
            'video/mp4',
            'video/mpeg',
            'video/quicktime'
        ];

        if (!in_array($archivo['type'], $tipos_permitidos)) {
            return [
                'success' => false,
                'message' => 'Tipo de archivo no permitido. Solo imágenes (JPG, PNG, GIF) y videos (MP4, MPEG)'
            ];
        }

        // Tamaño máximo: 50MB
        if ($archivo['size'] > 50 * 1024 * 1024) {
            return [
                'success' => false,
                'message' => 'El archivo es demasiado grande. Tamaño máximo: 50MB'
            ];
        }

        return ['success' => true];
    }

    /**
     * Guardar archivo en servidor
     */
    private function guardarArchivo($archivo, $campamento_id)
    {
        $upload_dir = __DIR__ . '/../uploads/galeria/' . $campamento_id . '/';

        // Crear directorio si no existe
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
        $nombre_archivo = 'multimedia_' . time() . '_' . uniqid() . '.' . $extension;
        $ruta_completa = $upload_dir . $nombre_archivo;

        if (move_uploaded_file($archivo['tmp_name'], $ruta_completa)) {
            return 'uploads/galeria/' . $campamento_id . '/' . $nombre_archivo;
        }

        return false;
    }

    /**
     * Obtener campamento
     */
    public function obtenerCampamento($campamento_id)
    {
        try {
            return $this->modeloCampamento->obtenercampamento($campamento_id);
        } catch (Exception $e) {
            error_log("Error obteniendo campamento: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Eliminar multimedia
     */
    public function eliminarMultimedia($id)
    {
        try {
            // Obtener info del archivo
            $multimedia = $this->modeloGaleria->obtenerPorId($id);

            if ($multimedia && !empty($multimedia['ruta'])) {
                // Eliminar archivo físico
                $archivo = __DIR__ . '/../' . $multimedia['ruta'];
                if (file_exists($archivo)) {
                    unlink($archivo);
                }
            }

            // Eliminar de BD
            $resultado = $this->modeloGaleria->eliminar($id);

            if ($resultado) {
                return [
                    'success' => true,
                    'message' => 'Multimedia eliminado exitosamente'
                ];
            }

            return [
                'success' => false,
                'message' => 'Error al eliminar el multimedia'
            ];
        } catch (Exception $e) {
            error_log("Error eliminando multimedia: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }
}
?>