<?php
// Iniciar buffer de salida para evitar errores de cabeceras
ob_start();

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol nacional (idrol = 1)
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 1) {
    // Limpiar buffer antes de redirigir
    if (ob_get_level()) {
        ob_end_clean();
    }
    header('Location: ../../index.php');
    exit;
}

include_once("../../controladores/controlador_galeria_multimedia.php");
include_once("../../controladores/controlador_campamento.php");

$controlador_galeria = new Controlador_Galeria_Multimedia();
$controlador_campamento = new controlador_campamento();

include_once(__DIR__ . "/includes/helper_permisos.php");

// Procesar subida de archivos
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subir_archivos'])) {
    $idactividad = $_POST['idactividad'];
    // Validar acceso antes de subir
    $iddepartamento = obtenerDepartamentoUsuario();
    if (!esUsuarioAdmin() && !$controlador_campamento->verificarAccesoCampamento($idactividad, $iddepartamento)) {
        die("Acceso denegado a este campamento");
    }

    $tipo = $_POST['tipo'];
    $titulo = !empty($_POST['titulo']) ? $_POST['titulo'] : null;
    $usuario_id = $_SESSION['usuario']['idusuario'] ?? null;
    
    if (isset($_FILES['archivos']) && count($_FILES['archivos']['name']) > 0) {
        // Crear array de títulos (mismo título para todos)
        $titulos = array_fill(0, count($_FILES['archivos']['name']), $titulo);
        $resultado = $controlador_galeria->subirMultiplesArchivos($idactividad, $_FILES['archivos'], $tipo, $usuario_id, $titulos);
        
        if ($resultado['success']) {
            $mensaje_exito = "Se subieron {$resultado['exitosos']} archivo(s) correctamente.";
            if ($resultado['fallidos'] > 0) {
                $mensaje_exito .= " {$resultado['fallidos']} archivo(s) fallaron.";
            }
        } else {
            $mensaje_error = "Error al subir los archivos.";
        }
    } else {
        $mensaje_error = "No se seleccionaron archivos.";
    }
}

// Obtener departamento del usuario
$iddepartamento = obtenerDepartamentoUsuario();

// Obtener campamentos según rol
if (esUsuarioAdmin()) {
    $campamentos = $controlador_campamento->listarCampamentos();
} else {
    $campamentos = $controlador_campamento->listarCampamentosPorDepartamento($iddepartamento);
}

// Si se seleccionó un campamento, obtener su galería
$idactividad_seleccionado = isset($_GET['idactividad']) ? $_GET['idactividad'] : null;

// Validación de acceso al campamento seleccionado
if ($idactividad_seleccionado && !esUsuarioAdmin()) {
    if (!$controlador_campamento->verificarAccesoCampamento($idactividad_seleccionado, $iddepartamento)) {
        $mensaje_error = "No tiene acceso a este campamento.";
        $idactividad_seleccionado = null;
    }
}

$galeria_actual = [];
$estadisticas = null;

if ($idactividad_seleccionado) {
    $galeria_actual = $controlador_galeria->obtenerGaleriaCampamento($idactividad_seleccionado);
    $estadisticas = $controlador_galeria->obtenerEstadisticasCampamento($idactividad_seleccionado);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Galería Multimedia - Nacional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .preview-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        .preview-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .preview-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .preview-item video {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .preview-item .overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 8px;
            font-size: 0.85rem;
        }
        .delete-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            z-index: 10;
        }
        .upload-zone {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 40px;
            text-align: center;
            background-color: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s;
        }
        .upload-zone:hover {
            border-color: #198754;
            background-color: #d1e7dd;
        }
        .upload-zone.dragover {
            border-color: #198754;
            background-color: #a3cfbb;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= BASE_URL ?>vistas/nacional/inicio.php">
                <i class="bi bi-house-door"></i> Nacional - Galería Multimedia
            </a>
            <div class="d-flex">
                <a href="inicio.php" class="btn btn-outline-light">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (isset($mensaje_exito)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle"></i> <?php echo $mensaje_exito; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($mensaje_error)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle"></i> <?php echo $mensaje_error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Seleccionar Campamento -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-images"></i> Seleccionar Campamento</h5>
            </div>
            <div class="card-body">
                <form method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-10">
                            <label class="form-label">Campamento:</label>
                            <select name="idactividad" class="form-select" required>
                                <option value="">Seleccione un campamento...</option>
                                <?php foreach ($campamentos as $campamento): ?>
                                <option value="<?php echo $campamento['idactividad']; ?>" 
                                        <?php echo ($idactividad_seleccionado == $campamento['idactividad']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($campamento['nombre']); ?> 
                                    (<?php echo date('Y', strtotime($campamento['fecha_inicio'])); ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-search"></i> Ver
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($idactividad_seleccionado): ?>
            <!-- Estadísticas -->
            <?php if ($estadisticas): ?>
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <h3><?php echo $estadisticas['total']; ?></h3>
                                <p class="mb-0">Total Archivos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h3><?php echo $estadisticas['fotos']; ?></h3>
                                <p class="mb-0">Fotos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <h3><?php echo $estadisticas['videos']; ?></h3>
                                <p class="mb-0">Videos</p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Formulario de Subida -->
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-cloud-upload"></i> Subir Archivos</h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" id="formSubida">
                        <input type="hidden" name="idactividad" value="<?php echo $idactividad_seleccionado; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Tipo de Archivo:</label>
                            <select name="tipo" class="form-select" id="tipoArchivo" required>
                                <option value="foto">Fotos (JPG, PNG, GIF, WEBP - máx 10MB)</option>
                                <option value="video">Videos (MP4, AVI, MOV, WEBM - máx 100MB)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Título (opcional):</label>
                            <input type="text" name="titulo" class="form-control" placeholder="Ej: Actividad del sábado por la mañana" maxlength="255">
                            <small class="text-muted">Este título se aplicará a todos los archivos que subas</small>
                        </div>

                        <div class="upload-zone" id="uploadZone">
                            <i class="bi bi-cloud-arrow-up" style="font-size: 3rem; color: #6c757d;"></i>
                            <h5 class="mt-3">Arrastra archivos aquí o haz clic para seleccionar</h5>
                            <p class="text-muted">Puedes seleccionar múltiples archivos</p>
                            <input type="file" name="archivos[]" id="archivos" class="d-none" multiple accept="image/*,video/*">
                        </div>

                        <div id="previewArchivos" class="mt-3"></div>

                        <button type="submit" name="subir_archivos" class="btn btn-success btn-lg w-100 mt-3" id="btnSubir" disabled>
                            <i class="bi bi-upload"></i> Subir Archivos
                        </button>
                    </form>
                </div>
            </div>

            <!-- Galería Actual -->
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="bi bi-collection"></i> Galería Actual</h5>
                </div>
                <div class="card-body">
                    <?php if (count($galeria_actual) > 0): ?>
                        <div class="preview-container">
                            <?php foreach ($galeria_actual as $item): ?>
                                <div class="preview-item">
                                    <?php if ($item['tipo'] === 'foto'): ?>
                                        <img src="<?= BASE_URL ?><?php echo htmlspecialchars($item['url_archivo']); ?>" 
                                             alt="Foto" 
                                             class="img-fluid"
                                             onclick="verImagen('../../<?php echo htmlspecialchars($item['url_archivo']); ?>')">
                                    <?php else: ?>
                                        <video controls>
                                            <source src="<?= BASE_URL ?><?php echo htmlspecialchars($item['url_archivo']); ?>">
                                        </video>
                                    <?php endif; ?>
                                    
                                    <div class="overlay">
                                        <small>
                                            <?php if (!empty($item['titulo'])): ?>
                                                <strong><?php echo htmlspecialchars($item['titulo']); ?></strong>
                                                <br>
                                            <?php endif; ?>
                                            <i class="bi bi-calendar"></i> <?php echo date('d/m/Y', strtotime($item['fecha_subida'])); ?>
                                            <br>
                                            <i class="bi bi-person"></i> <?php echo htmlspecialchars($item['subido_por_nombre'] ?? 'Desconocido'); ?>
                                        </small>
                                    </div>
                                    
                                    <button class="btn btn-danger btn-sm delete-btn" 
                                            onclick="eliminarArchivo(<?php echo $item['idmultimedia']; ?>)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center">
                            <i class="bi bi-info-circle"></i> No hay archivos en la galería aún.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal para ver imagen -->
    <div class="modal fade" id="modalImagen" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-0">
                    <img id="imagenModal" src="" class="img-fluid w-100">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const uploadZone = document.getElementById('uploadZone');
        const archivosInput = document.getElementById('archivos');
        const previewDiv = document.getElementById('previewArchivos');
        const btnSubir = document.getElementById('btnSubir');

        uploadZone.addEventListener('click', () => archivosInput.click());

        uploadZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadZone.classList.add('dragover');
        });

        uploadZone.addEventListener('dragleave', () => {
            uploadZone.classList.remove('dragover');
        });

        uploadZone.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadZone.classList.remove('dragover');
            archivosInput.files = e.dataTransfer.files;
            mostrarPreview();
        });

        archivosInput.addEventListener('change', mostrarPreview);

        function mostrarPreview() {
            const archivos = archivosInput.files;
            previewDiv.innerHTML = '';
            
            if (archivos.length > 0) {
                btnSubir.disabled = false;
                previewDiv.innerHTML = `<div class="alert alert-success">
                    <i class="bi bi-check-circle"></i> ${archivos.length} archivo(s) seleccionado(s)
                </div>`;
            } else {
                btnSubir.disabled = true;
            }
        }

        function verImagen(url) {
            document.getElementById('imagenModal').src = url;
            new bootstrap.Modal(document.getElementById('modalImagen')).show();
        }

        function eliminarArchivo(idmultimedia) {
            if (confirm('¿Está seguro de eliminar este archivo? Esta acción no se puede deshacer.')) {
                window.location.href = 'eliminar_multimedia.php?id=' + idmultimedia + '&idactividad=<?php echo $idactividad_seleccionado; ?>';
            }
        }
    </script>
</body>
</html>
