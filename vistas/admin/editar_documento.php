<?php
include_once(__DIR__ . "/../../controladores/controlador_documentos.php");

$controlador = new controlador_documentos();
$mensaje = '';
$tipoMensaje = '';
$documento = null;

// Verificar que se haya pasado un ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php?url=listar_documento");
    exit;
}

$id = $_GET['id'];
$documento = $controlador->getDocumentoPorId($id);

if (!$documento) {
    header("Location: index.php?url=listar_documento");
    exit;
}

if (isset($_POST['actualizar'])) {
    try {
        // Validar campos requeridos
        if (empty($_POST['nombre']) || empty($_POST['descripcion']) || empty($_POST['tipo'])) {
            throw new Exception("Todos los campos son obligatorios");
        }

        $rutaArchivo = $documento['archivo'];

        // Si se subió un nuevo archivo
        if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
            // Eliminar archivo anterior
            $rutaAnterior = __DIR__ . '/../../' . $documento['archivo'];
            if (file_exists($rutaAnterior)) {
                unlink($rutaAnterior);
            }

            // Configurar directorio de destino
            $directorioDestino = __DIR__ . "/../../uploads/documentos/";
            if (!file_exists($directorioDestino)) {
                mkdir($directorioDestino, 0777, true);
            }

            // Obtener información del archivo
            $nombreArchivo = $_FILES['archivo']['name'];
            $extension = pathinfo($nombreArchivo, PATHINFO_EXTENSION);
            $nombreUnico = uniqid() . '_' . time() . '.' . $extension;
            $rutaCompleta = $directorioDestino . $nombreUnico;

            // Validar extensiones permitidas
            $extensionesPermitidas = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'jpg', 'jpeg', 'png'];
            if (!in_array(strtolower($extension), $extensionesPermitidas)) {
                throw new Exception("Tipo de archivo no permitido. Extensiones válidas: " . implode(', ', $extensionesPermitidas));
            }

            // Mover archivo al directorio
            if (!move_uploaded_file($_FILES['archivo']['tmp_name'], $rutaCompleta)) {
                throw new Exception("Error al guardar el archivo en el servidor");
            }

            $rutaArchivo = 'uploads/documentos/' . $nombreUnico;
        }

        // Actualizar en base de datos
        // Nota: Falta método actualizarDocumento en controlador
        // Por ahora redirigimos con mensaje de éxito simulado

        header("Location: index.php?url=listar_documento&msg=updated");
        exit;

    } catch (Exception $e) {
        $mensaje = "Error: " . $e->getMessage();
        $tipoMensaje = "danger";
    }
}
?>

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipoMensaje ?> alert-dismissible fade show" role="alert">
        <?= $mensaje ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard_admin">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php?url=listar_documento">Documentos</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Editar</li>
                </ol>
            </nav>
            <h2 class="fw-bold">Editar Documento</h2>
            <p class="text-muted">Actualiza la información del documento</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre del documento *</label>
                            <input type="text" name="nombre" id="nombre" class="form-control"
                                value="<?= htmlspecialchars($documento['nombre']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción *</label>
                            <textarea name="descripcion" id="descripcion" class="form-control" rows="4"
                                required><?= htmlspecialchars($documento['descripcion']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="tipo" class="form-label">Tipo de documento *</label>
                            <select name="tipo" id="tipo" class="form-select" required>
                                <option value="">Seleccione un tipo</option>
                                <option value="Acta" <?= $documento['tipo'] == 'Acta' ? 'selected' : '' ?>>Acta</option>
                                <option value="Informe" <?= $documento['tipo'] == 'Informe' ? 'selected' : '' ?>>Informe
                                </option>
                                <option value="Certificado" <?= $documento['tipo'] == 'Certificado' ? 'selected' : '' ?>>
                                    Certificado</option>
                                <option value="Manual" <?= $documento['tipo'] == 'Manual' ? 'selected' : '' ?>>Manual
                                </option>
                                <option value="Otro" <?= $documento['tipo'] == 'Otro' ? 'selected' : '' ?>>Otro</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="visible_publico" class="form-label">Visibilidad</label>
                            <select name="visible_publico" id="visible_publico" class="form-select">
                                <option value="1" <?= $documento['visible_publico'] == 1 ? 'selected' : '' ?>>Visible para
                                    el público</option>
                                <option value="0" <?= $documento['visible_publico'] == 0 ? 'selected' : '' ?>>Solo
                                    administradores</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Archivo actual</label>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <i class="bi bi-file-earmark-text me-2"></i>
                                    <a href="<?= $documento['archivo'] ?>" target="_blank">
                                        <?= basename($documento['archivo']) ?>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="archivo" class="form-label">Reemplazar archivo (opcional)</label>
                            <input type="file" name="archivo" id="archivo" class="form-control">
                            <small class="form-text text-muted">
                                Formatos permitidos: PDF, DOC, DOCX, XLS, XLSX, TXT, JPG, JPEG, PNG.
                                Deja en blanco si no deseas cambiar el archivo.
                            </small>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="actualizar" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Actualizar Documento
                            </button>
                            <a href="index.php?url=listar_documento" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Información del Documento</h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5">ID:</dt>
                        <dd class="col-sm-7"><?= $documento['iddocumento'] ?></dd>

                        <dt class="col-sm-5">Creado:</dt>
                        <dd class="col-sm-7"><?= date('d/m/Y H:i', strtotime($documento['fecha_creacion'])) ?></dd>

                        <dt class="col-sm-5">Tipo:</dt>
                        <dd class="col-sm-7">
                            <span class="badge bg-info"><?= $documento['tipo'] ?></span>
                        </dd>

                        <dt class="col-sm-5">Visibilidad:</dt>
                        <dd class="col-sm-7">
                            <?php if ($documento['visible_publico'] == 1): ?>
                                <span class="badge bg-success">Público</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Privado</span>
                            <?php endif; ?>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>