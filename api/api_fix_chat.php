<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Solo permitir acceso como admin
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Acceso denegado']);
    exit();
}

header('Content-Type: application/json');

require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../controladores/controlador_participante_conversacion.php');

$pdo = getConnection();
$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';

try {
    switch ($action) {
        case 'agregar_usuario_chat':
            $idinscrivcion = $data['idinscripcion'] ?? 0;

            if (!$idinscripcion) {
                echo json_encode(['success' => false, 'message' => 'ID de inscripción inválido']);
                exit();
            }

            // Incluir la función agregarUsuarioAChatCampamento
            include_once(__DIR__ . '/../vistas/usuario_registrado/verificar_pago_wompi.php');

            $controladorParticipante = new controlador_participante_conversacion();
            $resultado = agregarUsuarioAChatCampamento($idinscripcion, $pdo, $controladorParticipante);

            if ($resultado) {
                echo json_encode(['success' => true, 'message' => 'Usuario agregado al chat exitosamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'No se pudo agregar el usuario al chat']);
            }
            break;

        case 'agregar_todos_chat':
            // Obtener todas las inscripciones con pago validado sin acceso a chat
            $stmt = $pdo->query("
                SELECT i.idinscripcion
                FROM inscripcion i
                INNER JOIN usuario u ON i.idusuario = u.idusuario
                INNER JOIN actividad a ON i.idactividad = a.idactividad
                WHERE i.estado_pago IN ('validado', 'pagado')
                AND NOT EXISTS (
                    SELECT 1 FROM participantes_conversacion pc
                    INNER JOIN conversaciones c ON pc.idconversacion = c.idconversacion
                    WHERE pc.idusuario = u.idusuario 
                    AND c.idactividad = a.idactividad
                    AND c.tipo IN ('campamento', 'convencion')
                )
            ");
            $inscripciones = $stmt->fetchAll(PDO::FETCH_COLUMN);

            // Incluir la función
            include_once(__DIR__ . '/../vistas/usuario_registrado/verificar_pago_wompi.php');
            $controladorParticipante = new controlador_participante_conversacion();

            $exitosos = 0;
            $fallidos = 0;

            foreach ($inscripciones as $idinscripcion) {
                $resultado = agregarUsuarioAChatCampamento($idinscripcion, $pdo, $controladorParticipante);
                if ($resultado) {
                    $exitosos++;
                } else {
                    $fallidos++;
                }
            }

            echo json_encode([
                'success' => true,
                'message' => "Agregados $exitosos usuarios al chat. Fallidos: $fallidos"
            ]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>