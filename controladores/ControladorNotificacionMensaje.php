<?php
include_once(__DIR__ . "/../MODELO/modelo_notificacion_mensaje.php");
include_once(__DIR__ . "/../MODELO/modelo_participante_conversacion.php");

class ControladorNotificacionMensaje
{
    private $modeloNotificacion;
    private $modeloParticipante;

    public function __construct()
    {
        $this->modeloNotificacion = new ModeloNotificacionMensaje();
        $this->modeloParticipante = new ModeloParticipanteConversacion();
    }

    // Obtener notificaciones no leídas de un usuario
    public function obtenerNoLeidas($idusuario, $limite = 20)
    {
        try {
            $notificaciones = $this->modeloNotificacion->obtenerNoLeidas($idusuario, $limite);

            // Contar total de no leídas
            $totalNoLeidas = $this->modeloNotificacion->contarNoLeidas($idusuario);

            return [
                'status' => 'success',
                'data' => $notificaciones,
                'total_no_leidas' => $totalNoLeidas
            ];

        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al obtener notificaciones: ' . $e->getMessage()];
        }
    }

    // Marcar notificación como leída
    public function marcarComoLeida($idnotificacion, $idusuario)
    {
        try {
            // Verificar que la notificación pertenezca al usuario
            $notificacion = $this->modeloNotificacion->obtenerNotificacion($idnotificacion);

            if (!$notificacion) {
                return ['status' => 'error', 'message' => 'La notificación no existe.'];
            }

            if ($notificacion['idusuario'] != $idusuario) {
                return ['status' => 'error', 'message' => 'No tienes permiso para marcar esta notificación.'];
            }

            $resultado = $this->modeloNotificacion->marcarComoLeida($idnotificacion);

            if ($resultado) {
                return ['status' => 'success', 'message' => 'Notificación marcada como leída.'];
            } else {
                return ['status' => 'error', 'message' => 'No se pudo marcar la notificación como leída.'];
            }

        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al marcar notificación: ' . $e->getMessage()];
        }
    }

    // Marcar todas las notificaciones como leídas
    public function marcarTodasComoLeidas($idusuario)
    {
        try {
            $sql = "UPDATE notificaciones_mensajes 
                    SET leido = TRUE, 
                        fecha_lectura = CURRENT_TIMESTAMP 
                    WHERE idusuario = :idusuario 
                    AND leido = FALSE";

            $stmt = $this->modeloNotificacion->pdo->prepare($sql);
            $resultado = $stmt->execute([':idusuario' => $idusuario]);

            if ($resultado) {
                return ['status' => 'success', 'message' => 'Todas las notificaciones marcadas como leídas.'];
            } else {
                return ['status' => 'error', 'message' => 'No se pudieron marcar las notificaciones como leídas.'];
            }

        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al marcar notificaciones: ' . $e->getMessage()];
        }
    }

    // Eliminar notificación
    public function eliminarNotificacion($idnotificacion, $idusuario)
    {
        try {
            // Verificar que la notificación pertenezca al usuario
            $notificacion = $this->modeloNotificacion->obtenerNotificacion($idnotificacion);

            if (!$notificacion) {
                return ['status' => 'error', 'message' => 'La notificación no existe.'];
            }

            if ($notificacion['idusuario'] != $idusuario) {
                return ['status' => 'error', 'message' => 'No tienes permiso para eliminar esta notificación.'];
            }

            $resultado = $this->modeloNotificacion->eliminarNotificacion($idnotificacion);

            if ($resultado) {
                return ['status' => 'success', 'message' => 'Notificación eliminada correctamente.'];
            } else {
                return ['status' => 'error', 'message' => 'No se pudo eliminar la notificación.'];
            }

        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al eliminar notificación: ' . $e->getMessage()];
        }
    }

    // Obtener notificaciones de una conversación
    public function obtenerNotificacionesConversacion($idconversacion, $idusuario, $pagina = 1, $porPagina = 20)
    {
        try {
            // Verificar que el usuario sea participante
            if (!$this->modeloParticipante->esParticipante($idconversacion, $idusuario)) {
                return ['status' => 'error', 'message' => 'No tienes permiso para ver notificaciones de esta conversación.'];
            }

            $offset = ($pagina - 1) * $porPagina;

            $sql = "SELECT * FROM notificaciones_mensajes 
                    WHERE idconversacion = :idconversacion 
                    AND idusuario = :idusuario
                    ORDER BY fecha_envio DESC
                    LIMIT :limite OFFSET :offset";

            $stmt = $this->modeloNotificacion->pdo->prepare($sql);
            $stmt->bindValue(':idconversacion', $idconversacion, PDO::PARAM_INT);
            $stmt->bindValue(':idusuario', $idusuario, PDO::PARAM_INT);
            $stmt->bindValue(':limite', (int) $porPagina, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
            $stmt->execute();

            $notificaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Contar total para la paginación
            $total = $this->contarNotificacionesConversacion($idconversacion, $idusuario);

            return [
                'status' => 'success',
                'data' => $notificaciones,
                'paginacion' => [
                    'pagina_actual' => (int) $pagina,
                    'por_pagina' => (int) $porPagina,
                    'total' => $total,
                    'total_paginas' => ceil($total / $porPagina)
                ]
            ];

        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al obtener notificaciones: ' . $e->getMessage()];
        }
    }

    // Contar notificaciones de una conversación
    private function contarNotificacionesConversacion($idconversacion, $idusuario)
    {
        $sql = "SELECT COUNT(*) as total 
                FROM notificaciones_mensajes 
                WHERE idconversacion = :idconversacion 
                AND idusuario = :idusuario";

        $stmt = $this->modeloNotificacion->pdo->prepare($sql);
        $stmt->execute([
            ':idconversacion' => $idconversacion,
            ':idusuario' => $idusuario
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) $result['total'];
    }

    // Limpiar notificaciones antiguas
    public function limpiarNotificacionesAntiguas()
    {
        try {
            $resultado = $this->modeloNotificacion->limpiarNotificacionesAntiguas();

            if ($resultado) {
                return ['status' => 'success', 'message' => 'Notificaciones antiguas limpiadas correctamente.'];
            } else {
                return ['status' => 'info', 'message' => 'No había notificaciones antiguas para limpiar.'];
            }

        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al limpiar notificaciones: ' . $e->getMessage()];
        }
    }
}
?>