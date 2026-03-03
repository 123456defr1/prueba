<?php
include_once(__DIR__ . "/../MODELO/ModeloNotificacion.php");

class ControladorNotificaciones
{
    private $modeloNotificacion;

    public function __construct()
    {
        $this->modeloNotificacion = new ModeloNotificacion();
    }

    // Crear notificación manual
    public function crearNotificacion($tipo, $titulo, $mensaje, $idusuario_destino, $idcampamento = null, $idinscripcion = null)
    {
        try {
            $idnotificacion = $this->modeloNotificacion->crearNotificacion(
                $tipo,
                $titulo,
                $mensaje,
                $idusuario_destino,
                $idcampamento,
                $idinscripcion
            );

            if ($idnotificacion) {
                return ['status' => 'success', 'message' => 'Notificación creada exitosamente.', 'idnotificacion' => $idnotificacion];
            } else {
                return ['status' => 'error', 'message' => 'Error al crear la notificación.'];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    // Obtener notificaciones por usuario
    public function obtenerNotificacionesPorUsuario($idusuario, $limite = 20)
    {
        try {
            $notificaciones = $this->modeloNotificacion->obtenerNotificacionesPorUsuario($idusuario, $limite);
            return $notificaciones;
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    // Alias para compatibilidad
    public function obtenerNotificacionesUsuario($idusuario, $limite = 20)
    {
        return $this->obtenerNotificacionesPorUsuario($idusuario, $limite);
    }

    // Obtener notificaciones no leídas
    public function obtenerNoLeidas($idusuario)
    {
        try {
            $notificaciones = $this->modeloNotificacion->obtenerNoLeidas($idusuario);
            return $notificaciones;
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    // Obtener notificación por ID
    public function obtenerNotificacionPorId($idnotificacion)
    {
        try {
            $notificacion = $this->modeloNotificacion->obtenerNotificacionPorId($idnotificacion);

            if ($notificacion) {
                return $notificacion;
            } else {
                return ['status' => 'error', 'message' => 'Notificación no encontrada.'];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    // Marcar notificación como leída
    public function marcarComoLeida($idnotificacion)
    {
        try {
            $resultado = $this->modeloNotificacion->marcarComoLeida($idnotificacion);

            if ($resultado) {
                return ['status' => 'success', 'message' => 'Notificación marcada como leída.'];
            } else {
                return ['status' => 'error', 'message' => 'Error al marcar la notificación.'];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    // Marcar todas las notificaciones como leídas
    public function marcarTodasLeidas($idusuario)
    {
        try {
            $resultado = $this->modeloNotificacion->marcarTodasLeidas($idusuario);

            if ($resultado) {
                return ['status' => 'success', 'message' => 'Todas las notificaciones marcadas como leídas.'];
            } else {
                return ['status' => 'error', 'message' => 'Error al marcar las notificaciones.'];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    // Contar notificaciones no leídas
    public function contarNoLeidas($idusuario)
    {
        try {
            $total = $this->modeloNotificacion->contarNoLeidas($idusuario);
            return $total;
        } catch (Exception $e) {
            return 0;
        }
    }

    // Eliminar notificación
    public function eliminarNotificacion($idnotificacion)
    {
        try {
            $resultado = $this->modeloNotificacion->eliminarNotificacion($idnotificacion);

            if ($resultado) {
                return ['status' => 'success', 'message' => 'Notificación eliminada exitosamente.'];
            } else {
                return ['status' => 'error', 'message' => 'Error al eliminar la notificación.'];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    // Limpiar notificaciones antiguas
    public function limpiarAntiguas($dias = 30)
    {
        try {
            $resultado = $this->modeloNotificacion->eliminarAntiguas($dias);

            if ($resultado) {
                return ['status' => 'success', 'message' => "Notificaciones anteriores a {$dias} días eliminadas."];
            } else {
                return ['status' => 'error', 'message' => 'Error al limpiar notificaciones antiguas.'];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    // Listar todas las notificaciones (para admin)
    public function listarNotificaciones($limite = 100)
    {
        try {
            $notificaciones = $this->modeloNotificacion->listarNotificaciones($limite);
            return $notificaciones;
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    // ============================================
    // MÉTODOS PARA NOTIFICACIONES AUTOMÁTICAS
    // ============================================

    // Notificar confirmación de pago
    public function notificarConfirmacionPago($idusuario, $idcampamento, $idinscripcion)
    {
        try {
            $resultado = $this->modeloNotificacion->notificarConfirmacionPago($idusuario, $idcampamento, $idinscripcion);

            if ($resultado) {
                return ['status' => 'success', 'message' => 'Notificación de confirmación enviada.'];
            } else {
                return ['status' => 'error', 'message' => 'Error al enviar la notificación.'];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    // Notificar recordatorio
    public function notificarRecordatorio($idusuario, $idcampamento, $mensaje_personalizado)
    {
        try {
            $resultado = $this->modeloNotificacion->notificarRecordatorio($idusuario, $idcampamento, $mensaje_personalizado);

            if ($resultado) {
                return ['status' => 'success', 'message' => 'Recordatorio enviado.'];
            } else {
                return ['status' => 'error', 'message' => 'Error al enviar el recordatorio.'];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    // Notificar código generado
    public function notificarCodigoGenerado($idusuario, $idcampamento, $codigo)
    {
        try {
            $resultado = $this->modeloNotificacion->notificarCodigoGenerado($idusuario, $idcampamento, $codigo);

            if ($resultado) {
                return ['status' => 'success', 'message' => 'Notificación de código enviada.'];
            } else {
                return ['status' => 'error', 'message' => 'Error al enviar la notificación.'];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    // Notificar pago validado
    public function notificarPagoValidado($idusuario, $idcampamento, $idinscripcion)
    {
        try {
            $resultado = $this->modeloNotificacion->notificarPagoValidado($idusuario, $idcampamento, $idinscripcion);

            if ($resultado) {
                return ['status' => 'success', 'message' => 'Notificación de validación enviada.'];
            } else {
                return ['status' => 'error', 'message' => 'Error al enviar la notificación.'];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }

    // Notificar inscripción exitosa
    public function notificarInscripcionExitosa($idusuario, $idcampamento, $idinscripcion)
    {
        try {
            $resultado = $this->modeloNotificacion->notificarInscripcionExitosa($idusuario, $idcampamento, $idinscripcion);

            if ($resultado) {
                return ['status' => 'success', 'message' => 'Notificación de inscripción enviada.'];
            } else {
                return ['status' => 'error', 'message' => 'Error al enviar la notificación.'];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
        }
    }
}

// Funciones helper para usar directamente
function crearNotificacion($tipo, $titulo, $mensaje, $idusuario_destino, $idcampamento = null, $idinscripcion = null)
{
    $controlador = new ControladorNotificaciones();
    return $controlador->crearNotificacion($tipo, $titulo, $mensaje, $idusuario_destino, $idcampamento, $idinscripcion);
}

function obtenerNotificacionesPorUsuario($idusuario, $limite = 20)
{
    $controlador = new ControladorNotificaciones();
    return $controlador->obtenerNotificacionesPorUsuario($idusuario, $limite);
}

function obtenerNotificacionesNoLeidas($idusuario)
{
    $controlador = new ControladorNotificaciones();
    return $controlador->obtenerNoLeidas($idusuario);
}

function obtenerNotificacionPorId($idnotificacion)
{
    $controlador = new ControladorNotificaciones();
    return $controlador->obtenerNotificacionPorId($idnotificacion);
}

function marcarNotificacionLeida($idnotificacion)
{
    $controlador = new ControladorNotificaciones();
    return $controlador->marcarComoLeida($idnotificacion);
}

function marcarTodasNotificacionesLeidas($idusuario)
{
    $controlador = new ControladorNotificaciones();
    return $controlador->marcarTodasLeidas($idusuario);
}

function contarNotificacionesNoLeidas($idusuario)
{
    $controlador = new ControladorNotificaciones();
    return $controlador->contarNoLeidas($idusuario);
}

function eliminarNotificacion($idnotificacion)
{
    $controlador = new ControladorNotificaciones();
    return $controlador->eliminarNotificacion($idnotificacion);
}

function limpiarNotificacionesAntiguas($dias = 30)
{
    $controlador = new ControladorNotificaciones();
    return $controlador->limpiarAntiguas($dias);
}

function listarNotificaciones($limite = 100)
{
    $controlador = new ControladorNotificaciones();
    return $controlador->listarNotificaciones($limite);
}

function notificarConfirmacionPago($idusuario, $idcampamento, $idinscripcion)
{
    $controlador = new ControladorNotificaciones();
    return $controlador->notificarConfirmacionPago($idusuario, $idcampamento, $idinscripcion);
}

function notificarRecordatorio($idusuario, $idcampamento, $mensaje_personalizado)
{
    $controlador = new ControladorNotificaciones();
    return $controlador->notificarRecordatorio($idusuario, $idcampamento, $mensaje_personalizado);
}

function notificarCodigoGenerado($idusuario, $idcampamento, $codigo)
{
    $controlador = new ControladorNotificaciones();
    return $controlador->notificarCodigoGenerado($idusuario, $idcampamento, $codigo);
}

function notificarPagoValidado($idusuario, $idcampamento, $idinscripcion)
{
    $controlador = new ControladorNotificaciones();
    return $controlador->notificarPagoValidado($idusuario, $idcampamento, $idinscripcion);
}

function notificarInscripcionExitosa($idusuario, $idcampamento, $idinscripcion)
{
    $controlador = new ControladorNotificaciones();
    return $controlador->notificarInscripcionExitosa($idusuario, $idcampamento, $idinscripcion);
}

?>