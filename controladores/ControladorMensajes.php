<?php
include_once(__DIR__ . "/../MODELO/ModeloMensaje.php");

class ControladorMensajes {
    private $modeloMensaje;
    
    public function __construct() {
        $this->modeloMensaje = new ModeloMensaje();
    }
    
    // Crear nuevo mensaje
    public function crearMensaje($titulo, $contenido, $enviado_por, $tipo_envio, $iddistrito = null, $iddepartamento = null) {
        try {
            $idmensaje = $this->modeloMensaje->crearMensaje(
                $titulo, 
                $contenido, 
                $enviado_por, 
                $tipo_envio, 
                $iddistrito, 
                $iddepartamento
            );
            
            if ($idmensaje) {
                return ['status' => 'success', 'message' => 'Mensaje enviado exitosamente.', 'idmensaje' => $idmensaje];
            } else {
                return ['status' => 'error', 'message' => 'Error al enviar el mensaje.'];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    // Obtener mensajes recibidos
    public function obtenerMensajesRecibidos($idusuario) {
        try {
            $mensajes = $this->modeloMensaje->obtenerMensajesRecibidos($idusuario);
            return $mensajes;
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    // Obtener mensajes enviados
    public function obtenerMensajesEnviados($idusuario) {
        try {
            $mensajes = $this->modeloMensaje->obtenerMensajesEnviados($idusuario);
            return $mensajes;
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    // Obtener mensaje por ID
    public function obtenerMensajePorId($idmensaje, $idusuario) {
        try {
            $mensaje = $this->modeloMensaje->obtenerMensajePorId($idmensaje, $idusuario);
            
            if ($mensaje) {
                return $mensaje;
            } else {
                return ['status' => 'error', 'message' => 'Mensaje no encontrado.'];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    // Marcar mensaje como leído
    public function marcarComoLeido($idmensaje, $idusuario) {
        try {
            $resultado = $this->modeloMensaje->marcarComoLeido($idmensaje, $idusuario);
            
            if ($resultado) {
                return ['status' => 'success', 'message' => 'Mensaje marcado como leído.'];
            } else {
                return ['status' => 'error', 'message' => 'Error al marcar el mensaje.'];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    // Contar mensajes no leídos
    public function contarNoLeidos($idusuario) {
        try {
            $total = $this->modeloMensaje->contarNoLeidos($idusuario);
            return $total;
        } catch (Exception $e) {
            return 0;
        }
    }
    
    // Eliminar mensaje
    public function eliminarMensaje($idmensaje) {
        try {
            $resultado = $this->modeloMensaje->eliminarMensaje($idmensaje);
            
            if ($resultado) {
                return ['status' => 'success', 'message' => 'Mensaje eliminado exitosamente.'];
            } else {
                return ['status' => 'error', 'message' => 'Error al eliminar el mensaje.'];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    // Listar todos los mensajes (para admin)
    public function listarMensajes() {
        try {
            $mensajes = $this->modeloMensaje->listarMensajes();
            return $mensajes;
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }
}

// Funciones helper para usar directamente
function crearMensaje($titulo, $contenido, $enviado_por, $tipo_envio, $iddistrito = null, $iddepartamento = null) {
    $controlador = new ControladorMensajes();
    return $controlador->crearMensaje($titulo, $contenido, $enviado_por, $tipo_envio, $iddistrito, $iddepartamento);
}

function obtenerMensajesRecibidos($idusuario) {
    $controlador = new ControladorMensajes();
    return $controlador->obtenerMensajesRecibidos($idusuario);
}

function obtenerMensajesEnviados($idusuario) {
    $controlador = new ControladorMensajes();
    return $controlador->obtenerMensajesEnviados($idusuario);
}

function obtenerMensajePorId($idmensaje, $idusuario) {
    $controlador = new ControladorMensajes();
    return $controlador->obtenerMensajePorId($idmensaje, $idusuario);
}

function marcarMensajeLeido($idmensaje, $idusuario) {
    $controlador = new ControladorMensajes();
    return $controlador->marcarComoLeido($idmensaje, $idusuario);
}

function contarMensajesNoLeidos($idusuario) {
    $controlador = new ControladorMensajes();
    return $controlador->contarNoLeidos($idusuario);
}

function eliminarMensaje($idmensaje) {
    $controlador = new ControladorMensajes();
    return $controlador->eliminarMensaje($idmensaje);
}

function listarMensajes() {
    $controlador = new ControladorMensajes();
    return $controlador->listarMensajes();
}

?>