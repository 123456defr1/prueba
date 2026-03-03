<?php
include_once(__DIR__ . "/../MODELO/modelo_galeria_multimedia.php");

class Controlador_Galeria_Multimedia {
    
    private $modelo;
    
    public function __construct() {
        $this->modelo = new modelo_galeria_multimedia();
    }
    
    /**
     * Subir archivo multimedia (foto o video)
     */
    public function subirArchivo($idactividad, $archivo, $tipo, $usuario_id = null, $titulo = null) {
        // Validar que se haya enviado un archivo
        if (!isset($archivo) || $archivo['error'] !== UPLOAD_ERR_OK) {
            return [
                'success' => false,
                'message' => 'Error al subir el archivo'
            ];
        }
        
        // Validar tipo de archivo
        $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        
        $extensiones_permitidas_foto = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $extensiones_permitidas_video = ['mp4', 'avi', 'mov', 'wmv', 'webm'];
        
        if ($tipo === 'foto' && !in_array($extension, $extensiones_permitidas_foto)) {
            return [
                'success' => false,
                'message' => 'Formato de imagen no permitido. Use: JPG, PNG, GIF o WEBP'
            ];
        }
        
        if ($tipo === 'video' && !in_array($extension, $extensiones_permitidas_video)) {
            return [
                'success' => false,
                'message' => 'Formato de video no permitido. Use: MP4, AVI, MOV o WEBM'
            ];
        }
        
        // Validar tamaño de archivo
        $tamanio_max_foto = 10 * 1024 * 1024; // 10 MB para fotos
        $tamanio_max_video = 100 * 1024 * 1024; // 100 MB para videos
        
        if ($tipo === 'foto' && $archivo['size'] > $tamanio_max_foto) {
            return [
                'success' => false,
                'message' => 'La foto no puede superar 10 MB'
            ];
        }
        
        if ($tipo === 'video' && $archivo['size'] > $tamanio_max_video) {
            return [
                'success' => false,
                'message' => 'El video no puede superar 100 MB'
            ];
        }
        
        // Crear directorio si no existe
        $directorio_base = __DIR__ . "/../vistas/Imagenes/galeria/";
        // Eliminar subcarpetas para mantener estructura plana compatible con eventos.php
        $directorio_actividad = $directorio_base;
        
        if (!file_exists($directorio_actividad)) {
            mkdir($directorio_actividad, 0777, true);
        }
        
        // Generar nombre único para el archivo
        $nombre_archivo = uniqid() . '_' . time() . '.' . $extension;
        $ruta_completa = $directorio_actividad . $nombre_archivo;
        // Guardar ruta relativa desde BASE_URL
        $ruta_bd = "vistas/Imagenes/galeria/" . $nombre_archivo;
        
        // Mover archivo subido
        if (move_uploaded_file($archivo['tmp_name'], $ruta_completa)) {
            // Guardar en base de datos
            $idmultimedia = $this->modelo->subirMultimedia($idactividad, $tipo, $ruta_bd, $usuario_id, $titulo);
            
            if ($idmultimedia) {
                return [
                    'success' => true,
                    'message' => 'Archivo subido exitosamente',
                    'idmultimedia' => $idmultimedia,
                    'url' => $ruta_bd
                ];
            } else {
                // Si falla la BD, eliminar archivo físico
                unlink($ruta_completa);
                return [
                    'success' => false,
                    'message' => 'Error al guardar en la base de datos'
                ];
            }
        } else {
            return [
                'success' => false,
                'message' => 'Error al mover el archivo al servidor'
            ];
        }
    }
    
    /**
     * Subir múltiples archivos
     */
    public function subirMultiplesArchivos($idactividad, $archivos, $tipo, $usuario_id = null, $titulos = []) {
        $resultados = [];
        $exitosos = 0;
        $fallidos = 0;
        
        foreach ($archivos['name'] as $key => $nombre) {
            $archivo = [
                'name' => $archivos['name'][$key],
                'type' => $archivos['type'][$key],
                'tmp_name' => $archivos['tmp_name'][$key],
                'error' => $archivos['error'][$key],
                'size' => $archivos['size'][$key]
            ];
            
            $titulo = isset($titulos[$key]) ? $titulos[$key] : null;
            $resultado = $this->subirArchivo($idactividad, $archivo, $tipo, $usuario_id, $titulo);
            
            if ($resultado['success']) {
                $exitosos++;
            } else {
                $fallidos++;
            }
            
            $resultados[] = $resultado;
        }
        
        return [
            'success' => $exitosos > 0,
            'total' => count($archivos['name']),
            'exitosos' => $exitosos,
            'fallidos' => $fallidos,
            'detalles' => $resultados
        ];
    }
    
    /**
     * Obtener galería de un campamento
     */
    public function obtenerGaleriaCampamento($idactividad, $tipo = null) {
        return $this->modelo->obtenerGaleriaCampamento($idactividad, $tipo);
    }
    
    /**
     * Obtener solo fotos
     */
    public function obtenerFotos($idactividad) {
        return $this->modelo->obtenerFotosCampamento($idactividad);
    }
    
    /**
     * Obtener solo videos
     */
    public function obtenerVideos($idactividad) {
        return $this->modelo->obtenerVideosCampamento($idactividad);
    }
    
    /**
     * Eliminar archivo multimedia
     */
    public function eliminarMultimedia($idmultimedia, $usuario_id = null) {
        $multimedia = $this->modelo->obtenerMultimediaPorId($idmultimedia);
        
        if (!$multimedia) {
            return [
                'success' => false,
                'message' => 'Archivo no encontrado'
            ];
        }
        
        // Verificar permisos solo si se proporciona usuario_id
        // Si es null, asumimos que es admin y puede eliminar
        if ($usuario_id !== null && $multimedia['subido_por_usuario_id'] != $usuario_id) {
            return [
                'success' => false,
                'message' => 'No tiene permisos para eliminar este archivo'
            ];
        }
        
        $resultado = $this->modelo->eliminarMultimedia($idmultimedia);
        
        if ($resultado) {
            return [
                'success' => true,
                'message' => 'Archivo eliminado correctamente'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Error al eliminar el archivo'
            ];
        }
    }
    
    /**
     * Obtener estadísticas de multimedia de un campamento
     */
    public function obtenerEstadisticasCampamento($idactividad) {
        return [
            'total' => $this->modelo->contarMultimediaCampamento($idactividad),
            'fotos' => $this->modelo->contarMultimediaCampamento($idactividad, 'foto'),
            'videos' => $this->modelo->contarMultimediaCampamento($idactividad, 'video')
        ];
    }
    
    /**
     * Obtener últimas fotos para galería principal
     */
    public function obtenerUltimasFotos($limite = 12) {
        return $this->modelo->obtenerUltimasFotos($limite);
    }
}
?>
