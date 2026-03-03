<?php
/**
 * Script para FORZAR actualización de la sesión con datos correctos de la BD
 */
session_start();

require_once(__DIR__ . '/config/database.php');
$pdo = getConnection();

echo "<!DOCTYPE html>";
echo "<html><head><meta charset='UTF-8'><title>Actualizar Sesión</title>";
echo "<style>
body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
.container { background: white; padding: 30px; border-radius: 10px; max-width: 800px; margin: 0 auto; }
h2 { color: #741d2d; }
table { width: 100%; border-collapse: collapse; margin: 20px 0; }
th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
th { background: #741d2d; color: white; }
.old { background: #fee; color: #c00; }
.new { background: #cfc; color: #060; }
.btn { padding: 15px 30px; background: #741d2d; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px 5px; cursor: pointer; border: none; font-size: 16px; }
.btn:hover { background: #a02838; }
.success { background: #4caf50; color: white; padding: 20px; border-radius: 10px; margin: 20px 0; }
</style></head><body><div class='container'>";

if (!isset($_SESSION['usuario']['idusuario'])) {
    echo "<p>No hay sesión activa. <a href='vistas/visitas/login.php'>Iniciar sesión</a></p>";
    exit;
}

$idusuario = $_SESSION['usuario']['idusuario'];

// Obtener datos ACTUALES de la BD
$sql = "SELECT u.*, d.nombre as distrito_nombre_bd, dept.nombre as departamento_nombre_bd
        FROM usuario u
        LEFT JOIN distrito d ON u.distrito_id = d.iddistrito
        LEFT JOIN departamento dept ON u.iddepartamento = dept.iddepartamento
        WHERE u.idusuario = :idusuario";

$stmt = $pdo->prepare($sql);
$stmt->execute([':idusuario' => $idusuario]);
$usuario_bd = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<h2>🔍 Comparación de Datos</h2>";
echo "<table>";
echo "<tr><th>Campo</th><th class='old'>Datos en SESIÓN (viejos)</th><th class='new'>Datos en BASE DE DATOS (correctos)</th></tr>";

echo "<tr>";
echo "<td><strong>distrito_id</strong></td>";
echo "<td class='old'>" . ($_SESSION['usuario']['distrito_id'] ?? 'NULL') . "</td>";
echo "<td class='new'><strong>" . ($usuario_bd['distrito_id'] ?? 'NULL') . "</strong></td>";
echo "</tr>";

echo "<tr>";
echo "<td><strong>Nombre del Distrito</strong></td>";
echo "<td class='old'>" . ($_SESSION['usuario']['distrito_nombre'] ?? 'NO CARGADO') . "</td>";
echo "<td class='new'><strong>" . ($usuario_bd['distrito_nombre_bd'] ?? 'NULL') . "</strong></td>";
echo "</tr>";

echo "<tr>";
echo "<td><strong>iddepartamento</strong></td>";
echo "<td class='old'>" . ($_SESSION['usuario']['iddepartamento'] ?? 'NULL') . "</td>";
echo "<td class='new'><strong>" . ($usuario_bd['iddepartamento'] ?? 'NULL') . "</strong></td>";
echo "</tr>";

echo "<tr>";
echo "<td><strong>Nombre del Departamento</strong></td>";
echo "<td class='old'>" . ($_SESSION['usuario']['departamento_nombre'] ?? 'NO CARGADO') . "</td>";
echo "<td class='new'><strong>" . ($usuario_bd['departamento_nombre_bd'] ?? 'NULL') . "</strong></td>";
echo "</tr>";

echo "</table>";

// Botón para actualizar
if (!isset($_POST['actualizar'])) {
    echo "<form method='POST'>";
    echo "<button type='submit' name='actualizar' class='btn'>✅ ACTUALIZAR SESIÓN CON DATOS CORRECTOS</button>";
    echo "</form>";
} else {
    // ACTUALIZAR LA SESIÓN
    $_SESSION['usuario']['distrito_id'] = $usuario_bd['distrito_id'];
    $_SESSION['usuario']['iddepartamento'] = $usuario_bd['iddepartamento'];
    $_SESSION['usuario']['distrito_nombre'] = $usuario_bd['distrito_nombre_bd'];
    $_SESSION['usuario']['departamento_nombre'] = $usuario_bd['departamento_nombre_bd'];
    $_SESSION['usuario']['nombre'] = $usuario_bd['nombre'];
    $_SESSION['usuario']['email'] = $usuario_bd['email'];
    $_SESSION['usuario']['estado'] = $usuario_bd['estado'];

    echo "<div class='success'>";
    echo "<h2>✅ SESIÓN ACTUALIZADA CORRECTAMENTE</h2>";
    echo "<p><strong>Distrito:</strong> " . $usuario_bd['distrito_nombre_bd'] . "</p>";
    echo "<p><strong>Departamento:</strong> " . $usuario_bd['departamento_nombre_bd'] . "</p>";
    echo "<br>";
    echo "<a href='vistas/distrital/dashboard.php' class='btn'>🏠 IR AL DASHBOARD</a>";
    echo "<a href='vistas/distrital/perfil.php' class='btn'>👤 IR AL PERFIL</a>";
    echo "</div>";

    echo "<h3>Datos actualizados en sesión:</h3>";
    echo "<pre>";
    print_r($_SESSION['usuario']);
    echo "</pre>";
}

echo "</div></body></html>";
?>