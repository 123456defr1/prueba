<?php
session_start();
header('Content-Type: application/json');

// Verificar autenticación
if (!isset($_SESSION['usuario'])) {
    echo json_encode(['success' => false, 'error' => 'No autenticado']);
    exit();
}

require_once(__DIR__ . '/../MODELO/modelo_mensaje_conversacion.php');

$modelo = new ModeloMensajeConversacion();
$idusuario = $_SESSION['usuario']['idusuario'];
$action = $_REQUEST['action'] ?? '';

try {
    switch ($action) {
        case 'obtener_conversaciones':
            // Obtener lista de conversaciones del usuario
            $conversaciones = $modelo->obtenerConversacionesUsuario($idusuario);
            echo json_encode(['success' => true, 'conversaciones' => $conversaciones]);
            break;

        case 'obtener_mensajes':
            // Obtener mensajes de una conversación
            $idconversacion = (int) ($_REQUEST['idconversacion'] ?? 0);
            if ($idconversacion === 0) {
                echo json_encode(['success' => false, 'error' => 'ID de conversación inválido']);
                break;
            }

            $limite = (int) ($_REQUEST['limite'] ?? 50);
            $offset = (int) ($_REQUEST['offset'] ?? 0);

            $mensajes = $modelo->obtenerMensajes($idconversacion, $limite, $offset);
            echo json_encode(['success' => true, 'mensajes' => $mensajes]);
            break;

        case 'enviar_mensaje':
            // Enviar un nuevo mensaje
            $idconversacion = (int) ($_POST['idconversacion'] ?? 0);
            $mensaje = trim($_POST['mensaje'] ?? '');

            if ($idconversacion === 0 || empty($mensaje)) {
                echo json_encode(['success' => false, 'error' => 'Datos incompletos']);
                break;
            }

            $idmensaje = $modelo->enviarMensaje($idconversacion, $idusuario, $mensaje);

            echo json_encode([
                'success' => true,
                'mensaje' => 'Mensaje enviado',
                'idmensaje' => $idmensaje,
                'idusuario' => $idusuario
            ]);
            break;

        case 'obtener_nuevos_mensajes':
            // Polling: obtener mensajes nuevos desde un timestamp
            $idconversacion = (int) ($_REQUEST['idconversacion'] ?? 0);
            $desde = $_REQUEST['desde'] ?? date('Y-m-d H:i:s', strtotime('-1 hour'));

            if ($idconversacion === 0) {
                echo json_encode(['success' => false, 'error' => 'ID de conversación inválido']);
                break;
            }

            $mensajes = $modelo->obtenerMensajesNuevos($idconversacion, $desde);
            echo json_encode(['success' => true, 'mensajes' => $mensajes]);
            break;

        case 'marcar_leidos':
            // Marcar mensajes como leídos
            $idconversacion = (int) ($_POST['idconversacion'] ?? 0);
            $ultimo_idmensaje = (int) ($_POST['ultimo_idmensaje'] ?? 0);

            if ($idconversacion === 0 || $ultimo_idmensaje === 0) {
                echo json_encode(['success' => false, 'error' => 'Datos incompletos']);
                break;
            }

            $resultado = $modelo->marcarMensajesComoLeidos($idconversacion, $idusuario, $ultimo_idmensaje);
            echo json_encode(['success' => $resultado, 'mensaje' => 'Mensajes marcados como leídos']);
            break;

        case 'buscar_conversaciones':
            // Buscar conversaciones
            $busqueda = trim($_REQUEST['busqueda'] ?? '');

            if (empty($busqueda)) {
                $conversaciones = $modelo->obtenerConversacionesUsuario($idusuario);
            } else {
                $conversaciones = $modelo->buscarConversaciones($idusuario, $busqueda);
            }

            echo json_encode(['success' => true, 'conversaciones' => $conversaciones]);
            break;

        case 'obtener_conversacion':
            // Obtener información de una conversación específica
            $idconversacion = (int) ($_REQUEST['idconversacion'] ?? 0);

            if ($idconversacion === 0) {
                echo json_encode(['success' => false, 'error' => 'ID de conversación inválido']);
                break;
            }

            $conversacion = $modelo->obtenerConversacion($idconversacion, $idusuario);
            $participantes = $modelo->obtenerParticipantes($idconversacion);

            echo json_encode([
                'success' => true,
                'conversacion' => $conversacion,
                'participantes' => $participantes
            ]);
            break;

        default:
            echo json_encode(['success' => false, 'error' => 'Acción no válida']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>