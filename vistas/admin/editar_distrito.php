<?php

include_once(__DIR__ . "/../../controladores/controlador_distrito.php");
include_once(__DIR__ . "/../../controladores/controladorusuario.php");

verificarSesion();
verificarRol(['4']);

$controlador = new controlador_distrito();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$distrito = $controlador->obtenerPorId($id);
$departamentos = $controlador->obtenerDepartamentos();

if (!$distrito) {
    echo "<script>alert('Distrito no encontrado'); window.location.href='index.php?url=gestionar_distritos';</script>";
    exit;
}

$mensaje = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = $_POST['numero'];
    $datos = [
        'nombre' => 'Distrito ' . $numero,
        'iddepartamento' => null // Decoupled
    ];

    $resultado = $controlador->actualizar($id, $datos);
    
    if ($resultado['success']) {
        echo "<script>
            alert('" . $resultado['message'] . "');
            window.location.href = 'index.php?url=gestionar_distritos';
        </script>";
    } else {
        $mensaje = $resultado['message'];
        $tipo_mensaje = 'danger';
    }
}

// Extraer número del nombre si sigue el formato "Distrito X"
$nombre_actual = $distrito['nombre'];
$numero_actual = '';
if (preg_match('/Distrito\s+(\d+)/i', $nombre_actual, $matches)) {
    $numero_actual = $matches[1];
} elseif (is_numeric($nombre_actual)) {
    $numero_actual = $nombre_actual;
}
?>


    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 40px auto;
        }

        .form-title {
            color: var(--primary-color);
            margin-bottom: 25px;
            border-bottom: 2px solid #f3f4f6;
            padding-bottom: 10px;
        }

        .btn-save {
            background: var(--primary-color);
            color: white;
            padding: 10px 25px;
            border-radius: 10px;
            border: none;
            width: 100%;
            font-weight: 600;
        }

        .btn-save:hover {
            background: var(--primary-light);
            color: white;
        }
    </style>

    <div class="container">
        <div class="form-container">
            <h2 class="form-title"><i class="bi bi-pencil-square"></i> Editar Distrito</h2>

            <?php if ($mensaje): ?>
                <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show">
                    <?php echo $mensaje; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Número de Distrito</label>
                    <div class="input-group">
                        <span class="input-group-text">Distrito</span>
                        <input type="number" name="numero" class="form-control" required
                            value="<?php echo htmlspecialchars($numero_actual); ?>" min="1">
                    </div>
                    <div class="form-text">Nombre actual: <?php echo htmlspecialchars($nombre_actual); ?></div>
                </div>

                <div class="d-flex gap-2">
                    <a href="index.php?url=gestionar_distritos" class="btn btn-secondary" style="flex:1;">Cancelar</a>
                    <button type="submit" class="btn btn-save" style="flex:2;">Actualizar Distrito</button>
                </div>
            </form>
        </div>
    </div>
