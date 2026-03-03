<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header("Location: ../../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug - Información de Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">Información de Sesión - Usuario Distrital</h4>
            </div>
            <div class="card-body">
                <h5>Datos en $_SESSION:</h5>
                <pre class="bg-light p-3 rounded"><?php print_r($_SESSION); ?></pre>

                <hr>

                <h5>Verificación de distrito_id:</h5>
                <ul class="list-group">
                    <li class="list-group-item">
                        <strong>$_SESSION['distrito_id']:</strong> 
                        <span class="badge bg-<?= isset($_SESSION['distrito_id']) && $_SESSION['distrito_id'] ? 'success' : 'danger' ?>">
                            <?= $_SESSION['distrito_id'] ?? 'NO DEFINIDO' ?>
                        </span>
                    </li>
                    <li class="list-group-item">
                        <strong>$_SESSION['usuario']['distrito_id']:</strong> 
                        <span class="badge bg-<?= isset($_SESSION['usuario']['distrito_id']) && $_SESSION['usuario']['distrito_id'] ? 'success' : 'danger' ?>">
                            <?= $_SESSION['usuario']['distrito_id'] ?? 'NO DEFINIDO' ?>
                        </span>
                    </li>
                </ul>

                <div class="alert alert-info mt-3">
                    <h5>¿Qué hacer si distrito_id está vacío?</h5>
                    <ol>
                        <li>Verificar en la base de datos que el usuario tiene <code>distrito_id</code> asignado en la tabla <code>usuario</code></li>
                        <li>Cerrar sesión y volver a iniciar sesión para que se actualice la sesión</li>
                        <li>Si el problema persiste, contactar al administrador para que asigne el distrito</li>
                    </ol>
                </div>

                <div class="mt-3">
                    <a href="index.php" class="btn btn-primary">Volver al Inicio</a>
                    <a href="logout.php" class="btn btn-warning">Cerrar Sesión</a>
                </div>
            </div>
        </div>

        <?php if (isset($_SESSION['usuario']['idusuario'])): ?>
        <div class="card mt-3">
            <div class="card-header bg-warning">
                <h5 class="mb-0">Consulta SQL para verificar tu usuario</h5>
            </div>
            <div class="card-body">
                <p>Ejecuta esta consulta en phpMyAdmin o tu gestor de base de datos:</p>
                <pre class="bg-light p-3 rounded">SELECT idusuario, nombre, email, idrol, distrito_id, idiglesia 
FROM usuario 
WHERE idusuario = <?= $_SESSION['usuario']['idusuario'] ?>;</pre>
                <p class="text-muted">Si <code>distrito_id</code> es NULL, necesitas actualizarlo con:</p>
                <pre class="bg-light p-3 rounded">UPDATE usuario 
SET distrito_id = [ID_DEL_DISTRITO] 
WHERE idusuario = <?= $_SESSION['usuario']['idusuario'] ?>;</pre>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
