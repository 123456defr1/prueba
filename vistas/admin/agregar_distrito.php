<?php

include_once(__DIR__ . "/../../controladores/controlador_distrito.php");
include_once(__DIR__ . "/../../controladores/controladorusuario.php");

verificarSesion();
verificarRol(['4']);

$controlador = new controlador_distrito();
$departamentos = $controlador->obtenerDepartamentos();

$mensaje = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = $_POST['numero'];
    $datos = [
        'nombre' => 'Distrito ' . $numero,
        'iddepartamento' => null // Decoupled from departments
    ];

    $resultado = $controlador->crear($datos);
    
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
            margin-top: 20px;
        }

        .btn-save:hover {
            background: var(--primary-light);
            color: white;
        }
    </style>

    <div class="container">
        <div class="form-container">
            <h2 class="form-title"><i class="bi bi-plus-circle"></i> Nuevo Distrito</h2>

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
                        <input type="number" name="numero" class="form-control" required placeholder="Ej: 1" min="1">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="index.php?url=gestionar_distritos" class="btn btn-secondary" style="flex:1;">Cancelar</a>
                    <button type="submit" class="btn btn-save" style="flex:2; margin-top:0;">Guardar Distrito</button>
                </div>
            </form>
        </div>
    </div>
