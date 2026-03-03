<?php
// Página de diagnóstico de charset - ELIMINAR DESPUÉS DE USAR
echo "<pre>";
echo "PHP version: " . phpversion() . "\n";
echo "default_charset: " . ini_get('default_charset') . "\n";
echo "output_encoding: " . ini_get('output_encoding') . "\n";
echo "input_encoding: " . ini_get('input_encoding') . "\n";
echo "mbstring.internal_encoding: " . ini_get('mbstring.internal_encoding') . "\n";
echo "mbstring.http_output: " . ini_get('mbstring.http_output') . "\n";
echo "mbstring.encoding_translation: " . ini_get('mbstring.encoding_translation') . "\n";
echo "\n--- HTTP Headers sent ---\n";
foreach (headers_list() as $h) echo $h . "\n";
echo "\n--- Test string ---\n";
echo "Entidad HTML: &ntilde; &oacute; &ntilde;\n";
echo "UTF-8 directo: ñ ó á é í ú\n";
echo "</pre>";
?>
