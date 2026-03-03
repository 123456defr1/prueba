<?php
// Iniciar sesión
include_once __DIR__ . '/../config/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol distrital
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header("Location: " . BASE_URL . "index.php");
    exit();
}

// Incluir modelo de eventos
require_once(__DIR__ . '/../MODELO/modelo_evento.php');
require_once(__DIR__ . '/../config/database.php');

// Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = getConnection();

        // Validar datos requeridos
        if (empty($_POST['titulo']) || empty($_POST['fecha'])) {
            $_SESSION['error'] = 'Título y fecha son campos requeridos';
            header("Location: " . BASE_URL . "vistas/distrital/eventos_distrito.php");
            exit();
        }

        // Preparar datos
        $titulo = trim($_POST['titulo']);
        $tipo = $_POST['tipo'] ?? 'otro';
        $descripcion = trim($_POST['descripcion'] ?? '');
        $fecha = $_POST['fecha'];
        $hora = $_POST['hora'] ?? null;
        $lugar = trim($_POST['lugar'] ?? '');
        $iddistrito = $_POST['iddistrito'] ?? null;
        $creadopor = $_POST['creadopor'] ?? $_SESSION['usuario']['idusuario'];

        // Manejar subida de foto (opcional)
        $foto = null;
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/eventos/';

            // Crear directorio si no existe
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $nombreArchivo = 'evento_' . time() . '_' . uniqid() . '.' . $extension;
            $rutaDestino = $uploadDir . $nombreArchivo;

            if (move_uploaded_file($_FILES['foto']['tmp_name'], $rutaDestino)) {
                $foto = 'uploads/eventos/' . $nombreArchivo;
            }
        }

        // Insertar evento en base de datos
        $sql = "INSERT INTO evento (titulo, tipo, descripcion, fecha, hora, lugar, foto, iddistrito, creado_por, fecha_creacion)
                VALUES (:titulo, :tipo, :descripcion, :fecha, :hora, :lugar, :foto, :iddistrito, :creadopor, NOW())";

        $stmt = $pdo->prepare($sql);
        $resultado = $stmt->execute([
            ':titulo' => $titulo,
            ':tipo' => $tipo,
            ':descripcion' => $descripcion,
            ':fecha' => $fecha,
            ':hora' => $hora,
            ':lugar' => $lugar,
            ':foto' => $foto,
            ':iddistrito' => $iddistrito,
            ':creadopor' => $creadopor
        ]);

        if ($resultado) {
            $_SESSION['success'] = 'Evento creado exitosamente';
        } else {
            $_SESSION['error'] = 'Error al crear el evento';
        }

    } catch (PDOException $e) {
        error_log("Error al crear evento: " . $e->getMessage());
        $_SESSION['error'] = 'Error al crear el evento: ' . $e->getMessage();
    } catch (Exception $e) {
        error_log("Error general: " . $e->getMessage());
        $_SESSION['error'] = 'Error: ' . $e->getMessage();
    }

    // Redirigir de vuelta a la página de eventos
    header("Location: " . BASE_URL . "vistas/distrital/eventos_distrito.php");
    exit();
} else {
    // Si no es POST, redirigir
    header("Location: " . BASE_URL . "vistas/distrital/eventos_distrito.php");
    exit();
}
?>