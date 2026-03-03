<?php
include_once(__DIR__ . "/../MODELO/modelo_mensaje_conversacion.php");
include_once(__DIR__ . "/../MODELO/modelo_participante_conversacion.php");
include_once(__DIR__ . "/../MODELO/modelo_notificacion_mensaje.php");

class ControladorMensajeConversacion {
    private $modeloMensaje;
    private $modeloParticipante;
    private $modeloNotificacion;
    
    public function __construct() {
        $this->modeloMensaje = new ModeloMensajeConversacion();
        $this->modeloParticipante = new ModeloParticipanteConversacion();
        $this->modeloNotificacion = new ModeloNotificacionMensaje();
    }
    
    // Enviar mensaje a una conversación
    public function enviarMensaje($idconversacion, $id_emisor, $mensaje, $archivo = null) {
        try {
            // Verificar que el emisor sea participante
            if (!$this->modeloParticipante->esParticipante($idconversacion, $id_emisor)) {
                return ['status' => 'error', 'message' => 'No eres participante de esta conversación.'];
            }
            
            // Validar mensaje
            $mensaje = trim($mensaje);
            if (empty($mensaje) && empty($archivo)) {
                return ['status' => 'error', 'message' => 'El mensaje no puede estar vacío.'];
            }
            
            // Enviar mensaje
            $idmensaje = $this->modeloMensaje->enviarMensaje(
                $idconversacion,
                $id_emisor,
                $mensaje,
                $archivo
            );
            
            if (!$idmensaje) {
                throw new Exception("No se pudo enviar el mensaje");
            }
            
            // Obtener participantes para notificaciones (todos menos el emisor)
            $participantes = $this->modeloParticipante->obtenerParticipantes($idconversacion);
            $notificacionesEnviadas = 0;
            
            foreach ($participantes as $participante) {
                if ($participante['idusuario'] != $id_emisor) {
                    // Crear notificación para cada participante
                    $this->modeloNotificacion->crearNotificacion(
                        $participante['idusuario'],
                        $idconversacion,
                        'Tienes un nuevo mensaje',
                        $idmensaje
                    );
                    $notificacionesEnviadas++;
                }
            }
            
            // Obtener el mensaje recién creado para devolverlo
            $mensajeEnviado = $this->modeloMensaje->obtenerMensaje($idmensaje);
            
            return [
                'status' => 'success',
                'message' => 'Mensaje enviado correctamente.',
                'idmensaje' => $idmensaje,
                'notificaciones_enviadas' => $notificacionesEnviadas,
                'data' => $mensajeEnviado
            ];
            
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al enviar el mensaje: ' . $e->getMessage()];
        }
    }
    
    // Obtener mensajes de una conversación
    public function obtenerMensajes($idconversacion, $idusuario, $pagina = 1, $porPagina = 50) {
        try {
            // Verificar que el usuario sea participante
            if (!$this->modeloParticipante->esParticipante($idconversacion, $idusuario)) {
                return ['status' => 'error', 'message' => 'No tienes permiso para ver los mensajes de esta conversación.'];
            }
            
            $offset = ($pagina - 1) * $porPagina;
            
            // Obtener mensajes
            $mensajes = $this->modeloMensaje->obtenerMensajes(
                $idconversacion,
                $porPagina,
                $offset
            );
            
            // Contar total de mensajes
            $total = $this->modeloMensaje->contarMensajes($idconversacion);
            
            // Marcar mensajes como leídos
            $this->marcarMensajesComoLeidos($idconversacion, $idusuario);
            
            return [
                'status' => 'success',
                'data' => $mensajes,
                'paginacion' => [
                    'pagina_actual' => (int)$pagina,
                    'por_pagina' => (int)$porPagina,
                    'total' => $total,
                    'total_paginas' => ceil($total / $porPagina)
                ]
            ];
            
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al obtener mensajes: ' . $e->getMessage()];
        }
    }
    
    // Marcar mensajes como leídos
    private function marcarMensajesComoLeidos($idconversacion, $idusuario) {
        try {
            // Marcar notificaciones como leídas
            $this->modeloNotificacion->marcarConversacionComoLeida($idconversacion, $idusuario);
            
            // Aquí podrías agregar lógica adicional, como actualizar un campo 'visto' en la tabla de mensajes
            
            return true;
            
        } catch (Exception $e) {
            // No detenemos el flujo si falla el marcado como leído
            error_log("Error al marcar mensajes como leídos: " . $e->getMessage());
            return false;
        }
    }
    
    // Eliminar mensaje
    public function eliminarMensaje($idmensaje, $idusuario) {
        try {
            // Verificar que el mensaje pertenezca al usuario
            $mensaje = $this->modeloMensaje->obtenerMensaje($idmensaje);
            
            if (!$mensaje) {
                return ['status' => 'error', 'message' => 'El mensaje no existe.'];
            }
            
            if ($mensaje['id_emisor'] != $idusuario) {
                return ['status' => 'error', 'message' => 'Solo puedes eliminar tus propios mensajes.'];
            }
            
            // Verificar límite de tiempo (ej. 5 minutos para editar/eliminar)
            $fechaMensaje = new DateTime($mensaje['fecha_envio']);
            $ahora = new DateTime();
            $diferencia = $ahora->getTimestamp() - $fechaMensaje->getTimestamp();
            
            if ($diferencia > 300) { // 300 segundos = 5 minutos
                return ['status' => 'error', 'message' => 'Solo puedes eliminar mensajes recientes (hasta 5 minutos).'];
            }
            
            // Eliminar mensaje
            $resultado = $this->modeloMensaje->eliminarMensaje($idmensaje, $idusuario);
            
            if ($resultado) {
                return ['status' => 'success', 'message' => 'Mensaje eliminado correctamente.'];
            } else {
                return ['status' => 'error', 'message' => 'No se pudo eliminar el mensaje.'];
            }
            
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al eliminar el mensaje: ' . $e->getMessage()];
        }
    }
    
    // Buscar mensajes en una conversación
    public function buscarMensajes($idconversacion, $termino, $idusuario, $pagina = 1, $porPagina = 20) {
        try {
            // Verificar que el usuario sea participante
            if (!$this->modeloParticipante->esParticipante($idconversacion, $idusuario)) {
                return ['status' => 'error', 'message' => 'No tienes permiso para buscar en esta conversación.'];
            }
            
            $offset = ($pagina - 1) * $porPagina;
            
            // Buscar mensajes
            $mensajes = $this->modeloMensaje->buscarMensajes(
                $idconversacion,
                $termino,
                $porPagina,
                $offset
            );
            
            // Contar total de resultados
            $total = $this->modeloMensaje->contarBusquedaMensajes($idconversacion, $termino);
            
            return [
                'status' => 'success',
                'data' => $mensajes,
                'paginacion' => [
                    'pagina_actual' => (int)$pagina,
                    'por_pagina' => (int)$porPagina,
                    'total' => $total,
                    'total_paginas' => ceil($total / $porPagina)
                ]
            ];
            
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al buscar mensajes: ' . $e->getMessage()];
        }
    }
    
    // Obtener mensaje por ID
    public function obtenerMensaje($idmensaje, $idusuario) {
        try {
            $mensaje = $this->modeloMensaje->obtenerMensaje($idmensaje);
            
            if (!$mensaje) {
                return ['status' => 'error', 'message' => 'El mensaje no existe.'];
            }
            
            // Verificar que el usuario sea participante de la conversación
            if (!$this->modeloParticipante->esParticipante($mensaje['idconversacion'], $idusuario)) {
                return ['status' => 'error', 'message' => 'No tienes permiso para ver este mensaje.'];
            }
            
            return ['status' => 'success', 'data' => $mensaje];
            
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al obtener el mensaje: ' . $e->getMessage()];
        }
    }
}

// Funciones helper para uso directo
function enviarMensajeConversacion($idconversacion, $id_emisor, $mensaje, $archivo = null) {
    $controlador = new ControladorMensajeConversacion();
    return $controlador->enviarMensaje($idconversacion, $id_emisor, $mensaje, $archivo);
}

function obtenerMensajesConversacion($idconversacion, $idusuario, $pagina = 1, $porPagina = 50) {
    $controlador = new ControladorMensajeConversacion();
    return $controlador->obtenerMensajes($idconversacion, $idusuario, $pagina, $porPagina);
}

function eliminarMensajeConversacion($idmensaje, $idusuario) {
    $controlador = new ControladorMensajeConversacion();
    return $controlador->eliminarMensaje($idmensaje, $idusuario);
}

function buscarMensajesConversacion($idconversacion, $termino, $idusuario, $pagina = 1, $porPagina = 20) {
    $controlador = new ControladorMensajeConversacion();
    return $controlador->buscarMensajes($idconversacion, $termino, $idusuario, $pagina, $porPagina);
}

function obtenerMensajeConversacion($idmensaje, $idusuario) {
    $controlador = new ControladorMensajeConversacion();
    return $controlador->obtenerMensaje($idmensaje, $idusuario);
}
?>
