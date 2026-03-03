<?php
require_once(__DIR__ . '/../../config/database.php');
require_once(__DIR__ . '/../../CONTROLADOR/controlador_campamento.php');

// Verificar si el usuario tiene permisos de administrador
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'No autorizado'
    ]);
    exit();
}

// Verificar si la solicitud es POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?url=editar_campamento/' . $_POST['id']);
    exit();
}

// Recoger y validar los datos del formulario
$datos = [
    'nombre' => trim($_POST['nombre'] ?? ''),
    'tipo' => trim($_POST['tipo'] ?? ''),
    'descripcion' => trim($_POST['descripcion'] ?? ''),
    'fecha_inicio' => trim($_POST['fecha_inicio'] ?? ''),
    'fecha_fin' => trim($_POST['fecha_fin'] ?? ''),
    'fecha_limite_inscripcion' => trim($_POST['fecha_limite_inscripcion'] ?? ''),
    'lugar' => trim($_POST['lugar'] ?? ''),
    'costo' => floatval($_POST['costo'] ?? 0),
    'iddepartamento' => intval($_POST['iddepartamento'] ?? 0),
    'iddistrito' => intval($_POST['iddistrito'] ?? 0),
    'estado' => isset($_POST['estado']) ? 1 : 0,
    'usuario_id' => $_SESSION['usuario_id']
];

// Validar campos requeridos
$camposRequeridos = [
    'nombre',
    'tipo',
    'fecha_inicio',
    'fecha_fin',
    'fecha_limite_inscripcion',
    'lugar',
    'iddepartamento',
    'iddistrito'
];

$errores = [];
foreach ($camposRequeridos as $campo) {
    if (empty($datos[$campo])) {
        $errores[] = "El campo " . ucfirst(str_replace('_', ' ', $campo)) . " es requerido";
    }
}

// Validar fechas
$fechaInicio = DateTime::createFromFormat('Y-m-d', $datos['fecha_inicio']);
$fechaFin = DateTime::createFromFormat('Y-m-d', $datos['fecha_fin']);
$fechaLimite = DateTime::createFromFormat('Y-m-d', $datos['fecha_limite_inscripcion']);

if (!$fechaInicio || !$fechaFin || !$fechaLimite) {
    $errores[] = "Formato de fecha inválido";
} else {
    if ($fechaFin < $fechaInicio) {
        $errores[] = "La fecha de fin debe ser posterior a la fecha de inicio";
    }
    if ($fechaLimite > $fechaInicio) {
        $errores[] = "La fecha límite de inscripción debe ser anterior a la fecha de inicio";
    }
}

// Si hay errores, redirigir de vuelta al formulario
if (!empty($errores)) {
    $_SESSION['errores'] = $errores;
    $_SESSION['datos_formulario'] = $datos;

    $pagina = isset($_POST['id']) ? 'editar_campamento&id=' . $_POST['id'] : 'editar_campamento';
    header('Location: index.php?url=' . str_replace('&id=', '/', $pagina));
    exit();
}

$controlador = new ControladorCampamento();
$resultado = null;

// Determinar si es una creación o actualización
if (isset($_POST['id']) && is_numeric($_POST['id'])) {
    // Actualizar campamento existente
    $resultado = $controlador->actualizarCampamento(
        $_POST['id'],
        $datos['nombre'],
        $datos['tipo'],
        $datos['descripcion'],
        $datos['fecha_inicio'],
        $datos['fecha_fin'],
        $datos['fecha_limite_inscripcion'],
        $datos['lugar'],
        $datos['costo'],
        $datos['iddepartamento'],
        $datos['iddistrito'],
        $datos['estado'],
        $datos['usuario_id']
    );
    $mensaje = $resultado ? 'Campamento actualizado correctamente' : 'Error al actualizar el campamento';
} else {
    // Crear nuevo campamento
    $resultado = $controlador->crearCampamento(
        $datos['nombre'],
        $datos['tipo'],
        $datos['descripcion'],
        $datos['fecha_inicio'],
        $datos['fecha_fin'],
        $datos['fecha_limite_inscripcion'],
        $datos['lugar'],
        $datos['costo'],
        $datos['iddepartamento'],
        $datos['iddistrito'],
        $datos['estado'],
        $datos['usuario_id']
    );
    $mensaje = $resultado ? 'Campamento creado correctamente' : 'Error al crear el campamento';
}

// Redirigir con un mensaje de éxito o error
if ($resultado) {
    $_SESSION['mensaje'] = $mensaje;
    $_SESSION['tipo_mensaje'] = 'success';
    header('Location: index.php?url=lista_campamentos');
} else {
    $_SESSION['errores'] = [$mensaje];
    $_SESSION['datos_formulario'] = $datos;
    $pagina = isset($_POST['id']) ? 'editar_campamento&id=' . $_POST['id'] : 'editar_campamento';
    header('Location: index.php?url=' . str_replace('&id=', '/', $pagina));
}
exit();
