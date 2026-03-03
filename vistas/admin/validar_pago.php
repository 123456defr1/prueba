<?php

require_once(__DIR__ . "/../../controladores/controlador_inscripcion.php");

$id = $_GET['id'] ?? 0;

if (!$id) {
    header("Location: index.php?url=codigos_pago&error=1");
    exit();
}

// Obtener el ID del usuario que valida
$validado_por = $_SESSION['usuario']['idusuario'] ?? null;

if (!$validado_por) {
    header("Location: index.php?url=codigos_pago&error=1");
    exit();
}

$controladorInsc = new ControladorInscripcion();
$resultado = $controladorInsc->validarPago($id, $validado_por);

// El resultado es un array con 'success' y 'message'
if (is_array($resultado) && isset($resultado['success']) && $resultado['success']) {
    // Redireccionar
    $url_redirect = isset($_GET['return']) ? $_GET['return'] : 'codigos_pago';
    header("Location: index.php?url=" . urlencode($url_redirect) . "&validado=1");
} else {
    $mensaje_error = is_array($resultado) ? $resultado['message'] : 'Error desconocido';
    header("Location: index.php?url=codigos_pago&error=1&msg=" . urlencode($mensaje_error));
}
exit();
?>