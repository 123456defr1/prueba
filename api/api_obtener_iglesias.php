<?php
/**
 * API para obtener iglesias filtradas por distrito
 * Usado para llenar dinámicamente el select de iglesias
 */

header('Content-Type: application/json');

if (!isset($_GET['distrito_id'])) {
    echo json_encode(['success' => false, 'message' => 'ID de distrito requerido']);
    exit;
}

$distrito_id = intval($_GET['distrito_id']);

if ($distrito_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID de distrito inválido']);
    exit;
}

try {
    require_once(__DIR__ . '/../config/database.php');
    $pdo = getConnection();

    $stmt = $pdo->prepare("
        SELECT idiglesia as id, nombre 
        FROM iglesia 
        WHERE iddistrito = :distrito_id 
        ORDER BY nombre ASC
    ");

    $stmt->execute([':distrito_id' => $distrito_id]);
    $iglesias = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'iglesias' => $iglesias
    ]);

} catch (PDOException $e) {
    error_log("Error en api_obtener_iglesias: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener iglesias'
    ]);
}
