<?php

include_once(__DIR__ . "/../../config/config.php");
include_once(__DIR__ . "/../../controladores/controlador_Escuelasabatica.php");
$controlador = new controlador_Escuelasabatica();

$mensaje = '';
$error = '';

// Obtener el ID de la escuela
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header('Location: index.php?url=listar_escuelas');
    exit();
}

// Obtener datos de la escuela
$escuela = $controlador->getEscuelaSabaticaPorId($id);

if (!$escuela) {
    header('Location: index.php?url=listar_escuelas');
    exit();
}

// Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $tipo = trim($_POST['tipo']);
    $trimestre = trim($_POST['trimestre']);
    $anio = trim($_POST['anio']);
    $archivo_actual = $escuela['archivo'];
    
    // Validaciones
    if (empty($nombre) || empty($tipo) || empty($trimestre) || empty($anio)) {
        $error = 'Todos los campos son obligatorios.';
    } else {
        // Manejar la subida de archivo si se proporciona uno nuevo
        if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
            $archivo_tmp = $_FILES['archivo']['tmp_name'];
            $archivo_nombre = $_FILES['archivo']['name'];
            $archivo_ext = strtolower(pathinfo($archivo_nombre, PATHINFO_EXTENSION));
            
            if ($archivo_ext !== 'pdf') {
                $error = 'Solo se permiten archivos PDF.';
            } else {
                // Crear nombre único para el archivo
                $nuevo_nombre = 'escuela' . $tipo . '_' . $trimestre . $anio . '_' . time() . '.pdf';
                $ruta_destino = __DIR__ . '/../EscuelasPDF/' . $nuevo_nombre;
                
                // Crear directorio si no existe
                if (!file_exists(__DIR__ . '/../EscuelasPDF/')) {
                    mkdir(__DIR__ . '/../EscuelasPDF/', 0777, true);
                }
                
                if (move_uploaded_file($archivo_tmp, $ruta_destino)) {
                    // Eliminar archivo anterior
                    $archivo_anterior = __DIR__ . '/../' . ltrim($archivo_actual, '/');
                    if (file_exists($archivo_anterior)) {
                        unlink($archivo_anterior);
                    }
                    $archivo_actual = 'EscuelasPDF/' . $nuevo_nombre;
                } else {
                    $error = 'Error al subir el archivo.';
                }
            }
        }
        
        if (empty($error)) {
            $resultado = $controlador->editarEscuela($id, $nombre, $tipo, $trimestre, $anio, $archivo_actual);
            
            if ($resultado) {
                $mensaje = 'Escuela actualizada exitosamente.';
                // Recargar datos actualizados
                $escuela = $controlador->getEscuelaSabaticaPorId($id);
            } else {
                $error = 'Error al actualizar la escuela.';
            }
        }
    }
}
?>


<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h3 class="mb-0 text-primary">
                        <i class="bi bi-pencil-square me-2"></i>Editar Escuela Sabática
                    </h3>
                    <a href="index.php?url=listar_escuelas" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Volver
                    </a>
                </div>
                
                <div class="card-body p-4">
                    <?php if ($mensaje): ?>
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <div><?php echo $mensaje; ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <div><?php echo $error; ?></div>
                        </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="bi bi-fonts me-1"></i>Nombre de la Escuela
                            </label>
                            <input type="text" name="nombre" value="<?php echo htmlspecialchars($escuela['nombre']); ?>" 
                                   class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="bi bi-tags me-1"></i>Tipo
                            </label>
                            <select name="tipo" class="form-select" required>
                                <option value="general" <?php echo $escuela['tipo'] === 'general' ? 'selected' : ''; ?>>General</option>
                                <option value="femenil" <?php echo $escuela['tipo'] === 'femenil' ? 'selected' : ''; ?>>Femenil</option>
                                <option value="juvenil" <?php echo $escuela['tipo'] === 'juvenil' ? 'selected' : ''; ?>>Juvenil</option>
                                <option value="infantil" <?php echo $escuela['tipo'] === 'infantil' ? 'selected' : ''; ?>>Infantil</option>
                            </select>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-calendar-event me-1"></i>Trimestre
                                </label>
                                <select name="trimestre" class="form-select" required>
                                    <option value="primer" <?php echo $escuela['trimestre'] === 'primer' ? 'selected' : ''; ?>>Primer Trimestre</option>
                                    <option value="segundo" <?php echo $escuela['trimestre'] === 'segundo' ? 'selected' : ''; ?>>Segundo Trimestre</option>
                                    <option value="tercer" <?php echo $escuela['trimestre'] === 'tercer' ? 'selected' : ''; ?>>Tercer Trimestre</option>
                                    <option value="cuarto" <?php echo $escuela['trimestre'] === 'cuarto' ? 'selected' : ''; ?>>Cuarto Trimestre</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-calendar me-1"></i>Año
                                </label>
                                <input type="number" name="anio" value="<?php echo htmlspecialchars($escuela['anio']); ?>" 
                                       min="2020" max="2100" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="bi bi-file-pdf me-1"></i>Archivo PDF Actual
                            </label>
                            <div class="p-3 bg-light rounded border mb-2">
                                <a href="<?= BASE_URL ?>vistas/<?php echo htmlspecialchars($escuela['archivo']); ?>" target="_blank" class="text-decoration-none">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Ver archivo actual
                                </a>
                            </div>
                            
                            <label class="form-label mt-2">Cambiar archivo (opcional)</label>
                            <input type="file" name="archivo" accept=".pdf" class="form-control">
                            <div class="form-text text-muted">Deja vacío si no deseas cambiar el archivo</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-save me-1"></i>Guardar Cambios
                            </button>
                            <a href="index.php?url=listar_escuelas" class="btn btn-secondary px-4">
                                <i class="bi bi-x-circle me-1"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
