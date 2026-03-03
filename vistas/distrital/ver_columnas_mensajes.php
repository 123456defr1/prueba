<?php
require_once '../../config/database.php';
$pdo = getConnection();

echo "<h2>Columnas de la tabla mensajes_conversacion:</h2>";
$stmt = $pdo->query("DESCRIBE mensajes_conversacion");
echo "<table border='1'>";
echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Key</th></tr>";
while($row = $stmt->fetch()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "</tr>";
}
echo "</table>";
?>
