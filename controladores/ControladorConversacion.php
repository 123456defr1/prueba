<?php
include_once(__DIR__ . "/../MODELO/ModeloConversacion.php");
include_once(__DIR__ . "/../MODELO/modelo_participante_conversacion.php");
include_once(__DIR__ . "/../MODELO/modelo_historial_conversacion.php");

include_once(__DIR__ . "/../MODELO/modelo_mensaje_conversacion.php");

class ControladorConversacion
{
    private $modeloConversacion;
    private $modeloParticipante;
    private $modeloHistorial;
    private $modeloMensaje;

    public function __construct()
    {
        $this->modeloConversacion = new ModeloConversacion();
        $this->modeloParticipante = new ModeloParticipanteConversacion();
        $this->modeloHistorial = new ModeloHistorialConversacion();
        $this->modeloMensaje = new ModeloMensajeConversacion();
    }

    // Crear una nueva conversación
    public function crearConversacion($titulo, $descripcion, $creado_por, $participantes = [])
    {
        try {
            // Validar que haya al menos un participante
            if (empty($participantes)) {
                return ['status' => 'error', 'message' => 'Debe haber al menos un participante en la conversación.'];
            }

            // Crear la conversación
            $idconversacion = $this->modeloConversacion->crearConversacion(
                $titulo,
                'general',      // tipo por defecto
                $descripcion,
                null,           // idcampamento por defecto
                $creado_por,
                null            // asignado_a por defecto
            );

            if (!$idconversacion) {
                throw new Exception("No se pudo crear la conversación");
            }

            // Agregar al creador como participante si no está en la lista
            if (!in_array($creado_por, $participantes)) {
                $participantes[] = $creado_por;
            }

            // Agregar participantes
            $this->modeloParticipante->agregarParticipantes($idconversacion, $participantes);

            // Registrar en el historial
            $this->modeloHistorial->registrarCambio(
                $idconversacion,
                null,
                'abierto',
                $creado_por
            );

            return [
                'status' => 'success',
                'message' => 'Conversación creada exitosamente.',
                'idconversacion' => $idconversacion
            ];

        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al crear la conversación: ' . $e->getMessage()];
        }
    }

    // Obtener conversación por ID
    public function obtenerConversacion($idconversacion, $idusuario)
    {
        try {
            // Verificar que el usuario sea participante
            if (!$this->modeloParticipante->esParticipante($idconversacion, $idusuario)) {
                return ['status' => 'error', 'message' => 'No tienes permiso para ver esta conversación.'];
            }

            $conversacion = $this->modeloConversacion->obtenerConversacion($idconversacion);

            if (!$conversacion) {
                return ['status' => 'error', 'message' => 'La conversación no existe.'];
            }

            // Obtener participantes
            $participantes = $this->modeloParticipante->obtenerParticipantes($idconversacion);
            $conversacion['participantes'] = $participantes;

            // Obtener historial
            $historial = $this->modeloHistorial->obtenerHistorial($idconversacion, 10, 0);
            $conversacion['historial'] = $historial;

            return ['status' => 'success', 'data' => $conversacion];

        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al obtener la conversación: ' . $e->getMessage()];
        }
    }

    // Listar conversaciones de un usuario
    public function listarConversacionesUsuario($idusuario, $estado = null, $pagina = 1, $porPagina = 20)
    {
        try {
            $offset = ($pagina - 1) * $porPagina;

            // Usamos modeloMensaje para obtener detalles completos (último mensaje, no leídos)
            $conversaciones = $this->modeloMensaje->obtenerConversacionesUsuario($idusuario);

            // Filtrar y paginar manualmente ya que el método del modelo trae todo (por ahora)
            // TODO: Optimizar el modelo para soportar paginación en la query

            // Contar total para la paginación
            $total = count($conversaciones);
            $conversaciones_paginadas = array_slice($conversaciones, $offset, $porPagina);

            return [
                'status' => 'success',
                'data' => $conversaciones_paginadas,
                'paginacion' => [
                    'pagina_actual' => (int) $pagina,
                    'por_pagina' => (int) $porPagina,
                    'total' => $total,
                    'total_paginas' => ceil($total / $porPagina)
                ]
            ];

        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al listar conversaciones: ' . $e->getMessage()];
        }
    }

    // Contar conversaciones de un usuario
    private function contarConversacionesUsuario($idusuario, $estado = null)
    {
        require_once(__DIR__ . "/../config/database.php");
        $pdo = getConnection();

        $sql = "SELECT COUNT(DISTINCT c.idconversacion) as total 
                FROM conversaciones c
                JOIN participantes_conversacion p ON c.idconversacion = p.idconversacion
                WHERE p.idusuario = :idusuario";

        $params = [':idusuario' => $idusuario];

        if ($estado) {
            $sql .= " AND c.estado = :estado";
            $params[':estado'] = $estado;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return (int) $result['total'];
    }

    // Actualizar estado de una conversación
    public function actualizarEstado($idconversacion, $nuevo_estado, $usuario_id)
    {
        try {
            // Verificar que el usuario sea participante
            if (!$this->modeloParticipante->esParticipante($idconversacion, $usuario_id)) {
                return ['status' => 'error', 'message' => 'No tienes permiso para modificar esta conversación.'];
            }

            $resultado = $this->modeloConversacion->actualizarEstado(
                $idconversacion,
                $nuevo_estado
            );

            if ($resultado) {
                return ['status' => 'success', 'message' => 'Estado actualizado correctamente.'];
            } else {
                return ['status' => 'error', 'message' => 'No se pudo actualizar el estado.'];
            }

        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al actualizar el estado: ' . $e->getMessage()];
        }
    }

    // Agregar participantes a una conversación
    public function agregarParticipantes($idconversacion, $ids_usuarios, $usuario_id)
    {
        try {
            // Verificar que el usuario sea participante
            if (!$this->modeloParticipante->esParticipante($idconversacion, $usuario_id)) {
                return ['status' => 'error', 'message' => 'No tienes permiso para modificar esta conversación.'];
            }

            // Filtrar usuarios ya participantes
            $nuevos_participantes = [];
            foreach ($ids_usuarios as $id_usuario) {
                if (!$this->modeloParticipante->esParticipante($idconversacion, $id_usuario)) {
                    $nuevos_participantes[] = $id_usuario;
                }
            }

            if (empty($nuevos_participantes)) {
                return ['status' => 'info', 'message' => 'Los usuarios ya son participantes de esta conversación.'];
            }

            // Agregar participantes
            $resultado = $this->modeloParticipante->agregarParticipantes($idconversacion, $nuevos_participantes);

            if ($resultado) {
                // Registrar en el historial
                $this->modeloHistorial->registrarCambio(
                    $idconversacion,
                    null,
                    'participantes_agregados',
                    $usuario_id
                );

                return [
                    'status' => 'success',
                    'message' => 'Participantes agregados correctamente.',
                    'agregados' => $nuevos_participantes
                ];
            } else {
                return ['status' => 'error', 'message' => 'No se pudieron agregar los participantes.'];
            }

        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al agregar participantes: ' . $e->getMessage()];
        }
    }

    // Eliminar participante de una conversación
    public function eliminarParticipante($idconversacion, $id_usuario_eliminar, $usuario_id)
    {
        try {
            // Verificar que el usuario que realiza la acción sea participante
            if (!$this->modeloParticipante->esParticipante($idconversacion, $usuario_id)) {
                return ['status' => 'error', 'message' => 'No tienes permiso para modificar esta conversación.'];
            }

            // No permitir que el creador sea eliminado
            $conversacion = $this->modeloConversacion->obtenerConversacion($idconversacion);
            if ($conversacion['creado_por'] == $id_usuario_eliminar) {
                return ['status' => 'error', 'message' => 'No se puede eliminar al creador de la conversación.'];
            }

            // Verificar que no sea el último participante
            $participantes = $this->modeloParticipante->obtenerParticipantes($idconversacion);
            if (count($participantes) <= 1) {
                return ['status' => 'error', 'message' => 'No se puede eliminar al único participante.'];
            }

            // Eliminar participante
            $resultado = $this->modeloParticipante->eliminarParticipante($idconversacion, $id_usuario_eliminar);

            if ($resultado) {
                // Registrar en el historial
                $this->modeloHistorial->registrarCambio(
                    $idconversacion,
                    null,
                    'participante_eliminado',
                    $usuario_id
                );

                return ['status' => 'success', 'message' => 'Participante eliminado correctamente.'];
            } else {
                return ['status' => 'error', 'message' => 'No se pudo eliminar al participante.'];
            }

        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al eliminar participante: ' . $e->getMessage()];
        }
    }

    // Buscar conversaciones por término de búsqueda
    public function buscarConversaciones($termino, $usuario_id, $pagina = 1, $porPagina = 20)
    {
        try {
            $offset = ($pagina - 1) * $porPagina;

            $conversaciones = $this->modeloConversacion->buscarConversaciones($termino, $usuario_id, $porPagina, $offset);

            // Contar total para la paginación
            $total = $this->modeloConversacion->contarBusquedaConversaciones($termino, $usuario_id);

            return [
                'status' => 'success',
                'data' => $conversaciones,
                'paginacion' => [
                    'pagina_actual' => (int) $pagina,
                    'por_pagina' => (int) $porPagina,
                    'total' => $total,
                    'total_paginas' => ceil($total / $porPagina)
                ]
            ];

        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error al buscar conversaciones: ' . $e->getMessage()];
        }
    }
    // --- MÉTODOS ANALYTICS Y ADMIN ---

    public function listarTodasConversaciones($limite = 20, $offset = 0)
    {
        return $this->modeloConversacion->listarTodasConversaciones($limite, $offset);
    }

    public function buscarConversacionesGlobal($termino, $limite = 20, $offset = 0)
    {
        return $this->modeloConversacion->buscarConversacionesGlobal($termino, $limite, $offset);
    }
}

// Funciones helper para uso directo
function crearConversacion($titulo, $descripcion, $creado_por, $participantes = [])
{
    $controlador = new ControladorConversacion();
    return $controlador->crearConversacion($titulo, $descripcion, $creado_por, $participantes);
}

function obtenerConversacion($idconversacion, $idusuario)
{
    $controlador = new ControladorConversacion();
    return $controlador->obtenerConversacion($idconversacion, $idusuario);
}

function listarConversacionesUsuario($idusuario, $estado = null, $pagina = 1, $porPagina = 20)
{
    $controlador = new ControladorConversacion();
    return $controlador->listarConversacionesUsuario($idusuario, $estado, $pagina, $porPagina);
}

function actualizarEstadoConversacion($idconversacion, $nuevo_estado, $usuario_id)
{
    $controlador = new ControladorConversacion();
    return $controlador->actualizarEstado($idconversacion, $nuevo_estado, $usuario_id);
}

function agregarParticipantesConversacion($idconversacion, $ids_usuarios, $usuario_id)
{
    $controlador = new ControladorConversacion();
    return $controlador->agregarParticipantes($idconversacion, $ids_usuarios, $usuario_id);
}

function eliminarParticipanteConversacion($idconversacion, $id_usuario_eliminar, $usuario_id)
{
    $controlador = new ControladorConversacion();
    return $controlador->eliminarParticipante($idconversacion, $id_usuario_eliminar, $usuario_id);
}

function buscarConversaciones($termino, $usuario_id, $pagina = 1, $porPagina = 20)
{
    $controlador = new ControladorConversacion();
    return $controlador->buscarConversaciones($termino, $usuario_id, $pagina, $porPagina);
}

function listarTodasConversaciones($limite = 20, $offset = 0)
{
    $controlador = new ControladorConversacion();
    return $controlador->listarTodasConversaciones($limite, $offset);
}

function buscarConversacionesGlobal($termino, $limite = 20, $offset = 0)
{
    $controlador = new ControladorConversacion();
    return $controlador->buscarConversacionesGlobal($termino, $limite, $offset);
}
?>