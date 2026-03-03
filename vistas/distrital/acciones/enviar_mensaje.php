<?php
session_start();
require_once '../../../controladores/ControladorMensajeConversacion.php';

// Verificar autenticación
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit();
}

$usuario_id = $_SESSION['usuario']['idusuario'];

// Verificar que sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = 'Método no permitido';
    header('Location: ../conversaciones.php');
    exit();
}

// Obtener datos del formulario
$idconversacion = isset($_POST['idconversacion']) ? (int) $_POST['idconversacion'] : 0;
$mensaje = isset($_POST['mensaje']) ? trim($_POST['mensaje']) : '';
$archivo = null;

// Validar datos
if ($idconversacion <= 0) {
    $_SESSION['error'] = 'Conversación no válida';
    header('Location: ../conversaciones.php');
    exit();
}

if (empty($mensaje) && !isset($_FILES['archivo'])) {
    $_SESSION['error'] = 'Debes escribir un mensaje o adjuntar un archivo';
    header("Location: ../ver_conversacion.php?id=$idconversacion");
    exit();
}

// Procesar archivo si existe
if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../../../uploads/mensajes/';

    // Crear directorio si no existe
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $filename = time() . '_' . basename($_FILES['archivo']['name']);
    $uploadFile = $uploadDir . $filename;

    if (move_uploaded_file($_FILES['archivo']['tmp_name'], $uploadFile)) {
        $archivo = 'uploads/mensajes/' . $filename;
    } else {
        $_SESSION['error'] = 'Error al subir el archivo';
        header("Location: ../ver_conversacion.php?id=$idconversacion");
        exit();
    }
}

// Enviar mensaje
$controlador = new ControladorMensajeConversacion();
$resultado = $controlador->enviarMensaje($idconversacion, $usuario_id, $mensaje, $archivo);

// Si es AJAX, devolver JSON
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    header('Content-Type: application/json');
    echo json_encode($resultado);
    exit();
}

// Si no es AJAX, redirigir (fallback)
if ($resultado['status'] === 'success') {
    $_SESSION['success'] = 'Mensaje enviado correctamente';
} else {
    $_SESSION['error'] = $resultado['message'] ?? 'Error al enviar el mensaje';
}

// Redirigir según el archivo de origen
if (file_exists('../conversaciones_responsive.php')) {
    header("Location: ../conversaciones_responsive.php?id=$idconversacion");
} elseif (file_exists('../ver_chat.php')) {
    header("Location: ../ver_chat.php?id=$idconversacion");
} else {
    header("Location: ../ver_conversacion.php?id=$idconversacion");
}
exit();
?>