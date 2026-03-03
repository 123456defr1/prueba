<?php
// Debug script para verificar tabla grupo
include_once(__DIR__ . '/../config/database.php');

try {
    $pdo = getConnection();

    echo "<h3>Verificando tabla grupo...</h3>";

    // Verificar si existe la tabla
    $stmt = $pdo->query("SHOW TABLES LIKE 'grupo'");
    $exists = $stmt->fetch();

    if ($exists) {
        echo "<p style='color:green'>✓ La tabla 'grupo' existe</p>";

        // Mostrar estructura
        echo "<h4>Estructura de la tabla:</h4>";
        $stmt = $pdo->query("DESCRIBE grupo");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Campo</th><th>Tipo</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        foreach ($columns as $col) {
            echo "<tr>";
            echo "<td>{$col['Field']}</td>";
            echo "<td>{$col['Type']}</td>";
            echo "<td>{$col['Null']}</td>";
            echo "<td>{$col['Key']}</td>";
            echo "<td>{$col['Default']}</td>";
            echo "<td>{$col['Extra']}</td>";
            echo "</tr>";
        }
        echo "</table>";

        // Intentar insertar un registro de prueba
        echo "<h4>Intentando insertar registro de prueba...</h4>";
        try {
            $stmt = $pdo->prepare("INSERT INTO grupo (nombre, descripcion, creado_por) VALUES (?, ?, ?)");
            $result = $stmt->execute(['Test Grupo', 'Descripcion de prueba', 1]);

            if ($result) {
                $id = $pdo->lastInsertId();
                echo "<p style='color:green'>✓ Inserción exitosa! ID: $id</p>";

                // Eliminar el registro de prueba
                $pdo->exec("DELETE FROM grupo WHERE idgrupo = $id");
                echo "<p style='color:blue'>Registro de prueba eliminado</p>";
            } else {
                echo "<p style='color:red'>✗ Error en INSERT execute()</p>";
            }
        } catch (PDOException $e) {
            echo "<p style='color:red'>✗ Error PDO: " . $e->getMessage() . "</p>";
        }

    } else {
        echo "<p style='color:red'>✗ La tabla 'grupo' NO existe</p>";
        echo "<h4>Tablas disponibles:</h4>";
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
    }

} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}
?>