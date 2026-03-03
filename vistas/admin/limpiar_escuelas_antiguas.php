<?php
// Script para limpiar registros antiguos con ruta incorrecta
include_once(__DIR__ . "/../../config/database.php");

try {
    $pdo = getConnection();

    // Eliminar registros con la ruta incorrecta ESCUELASPDF/
    $sql = "DELETE FROM escuela_sabatica WHERE archivo LIKE 'ESCUELASPDF/%'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $rowsDeleted = $stmt->rowCount();

    echo "✅ Limpieza completada\n";
    echo "📊 Registros eliminados: $rowsDeleted\n";
    echo "\nAhora puedes volver a importar las escuelas desde la interfaz web.\n";

} catch (PDOException $e) {
    echo "❌ Error al limpiar la base de datos: " . $e->getMessage() . "\n";
}
?>