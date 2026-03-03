<?php
// Script para actualizar registros existentes con año y trimestre
include_once(__DIR__ . "/../../config/database.php");
include_once(__DIR__ . "/../../MODELO/modelo_escuela_sabatica.php");

try {
    $pdo = getConnection();
    $modelo = new modelo_Escuelasabatica();

    // Obtener TODOS los registros para actualizar año y trimestre correctamente
    $sql = "SELECT * FROM escuela_sabatica ORDER BY idescuela_sabatica";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $escuelas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $actualizados = 0;
    $errores = 0;

    echo "<h2>Actualizando registros de escuelas...</h2>\n";
    echo "<p>Total de registros a actualizar: " . count($escuelas) . "</p>\n";
    echo "<hr>\n";

    foreach ($escuelas as $escuela) {
        // Extraer el nombre del archivo de la ruta
        $archivo = basename($escuela['archivo']);

        // Limpiar timestamp si existe (formato: 1763574164-archivo.pdf)
        $archivo_limpio = preg_replace('/^\d{10,}-/', '', $archivo);

        $nombre = pathinfo($archivo_limpio, PATHINFO_FILENAME);
        $nombreLower = strtolower($nombre);

        // Detectar año y mes con múltiples patrones
        $anio = date('Y'); // default
        $mes = 1; // default

        // Patrón 1: escuelageneral032018 (mes+año: 03+2018)
        if (preg_match('/(\d{2})(20\d{2})(?:\D|$)/', $nombreLower, $matches)) {
            $posible_mes = intval($matches[1]);
            $posible_anio = intval($matches[2]);
            if ($posible_mes >= 1 && $posible_mes <= 12 && $posible_anio >= 2010 && $posible_anio <= 2030) {
                $mes = $posible_mes;
                $anio = $posible_anio;
            }
        }
        // Patrón 2: escuelafemenil-201004 (año+mes: 2010+04)
        elseif (preg_match('/(20\d{2})(\d{2})(?:\D|$)/', $nombreLower, $matches)) {
            $posible_anio = intval($matches[1]);
            $posible_mes = intval($matches[2]);
            if ($posible_anio >= 2010 && $posible_anio <= 2030 && $posible_mes >= 1 && $posible_mes <= 12) {
                $anio = $posible_anio;
                $mes = $posible_mes;
            }
        }
        // Patrón 3: solo año (escuelafemenil2018)
        elseif (preg_match('/(20\d{2})/', $nombreLower, $matches)) {
            $posible_anio = intval($matches[1]);
            if ($posible_anio >= 2010 && $posible_anio <= 2030) {
                $anio = $posible_anio;
            }
        }

        // Determinar trimestre basándose en el mes
        if ($mes >= 1 && $mes <= 3) {
            $trimestre = 'primer';
        } elseif ($mes >= 4 && $mes <= 6) {
            $trimestre = 'segundo';
        } elseif ($mes >= 7 && $mes <= 9) {
            $trimestre = 'tercer';
        } elseif ($mes >= 10 && $mes <= 12) {
            $trimestre = 'cuarto';
        } else {
            $trimestre = 'primer'; // default
        }

        // Si no se pudo detectar por números, intentar por palabras clave
        if ($mes == 1 && !preg_match('/\d{2}(20\d{2})/', $nombreLower)) { // Only if month wasn't clearly detected by number+year pattern
            if (preg_match('/primer|primero|1er/i', $nombreLower)) {
                $trimestre = 'primer';
            } elseif (preg_match('/segundo|2do/i', $nombreLower)) {
                $trimestre = 'segundo';
            } elseif (preg_match('/tercer|tercero|3er/i', $nombreLower)) {
                $trimestre = 'tercer';
            } elseif (preg_match('/cuarto|4to/i', $nombreLower)) {
                $trimestre = 'cuarto';
            }
        }

        // Crear nombre descriptivo actualizado
        $tipo = $escuela['tipo'];
        $nombres_trim = [
            'primer' => 'Primer',
            'segundo' => 'Segundo',
            'tercer' => 'Tercer',
            'cuarto' => 'Cuarto'
        ];
        $trimestre_nombre = $nombres_trim[$trimestre] ?? ucfirst($trimestre);
        $nombreActualizado = ucfirst($tipo) . ' - ' . $trimestre_nombre . ' Trimestre ' . $anio;

        // Actualizar el registro (año, trimestre Y nombre)
        $sqlUpdate = "UPDATE escuela_sabatica SET anio = :anio, trimestre = :trimestre, nombre = :nombre WHERE idescuela_sabatica = :id";
        $stmtUpdate = $pdo->prepare($sqlUpdate);
        $stmtUpdate->bindParam(':anio', $anio);
        $stmtUpdate->bindParam(':trimestre', $trimestre);
        $stmtUpdate->bindParam(':nombre', $nombreActualizado);
        $stmtUpdate->bindParam(':id', $escuela['idescuela_sabatica']);

        if ($stmtUpdate->execute()) {
            $actualizados++;
            echo "<p style='color: green;'>✓ Actualizado ID {$escuela['idescuela_sabatica']}: {$archivo} -> Año: {$anio}, Trimestre: {$trimestre}</p>\n";
        } else {
            $errores++;
            echo "<p style='color: red;'>✗ Error al actualizar ID {$escuela['idescuela_sabatica']}: {$archivo}</p>\n";
        }
    }

    echo "<hr>\n";
    echo "<h3 style='color: #741d2d;'>Resumen Final</h3>\n";
    echo "<p><strong>Total procesados:</strong> " . count($escuelas) . "</p>\n";
    echo "<p style='color: green;'><strong>Actualizados correctamente:</strong> {$actualizados}</p>\n";
    echo "<p style='color: red;'><strong>Errores:</strong> {$errores}</p>\n";
    echo "<hr>\n";
    echo "<p><a href='index.php?url=listar_escuelas' style='background: #741d2d; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; display: inline-block;'>Ver Escuelas Actualizadas</a></p>\n";

} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>\n";
}
?>