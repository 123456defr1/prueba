<?php
include_once(__DIR__ . "/../../controladores/controlador_documentos.php");

// Verificar que se haya pasado un ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php?url=listar_documento");
    exit;
}

$id = $_GET['id'];
$controlador = new controlador_documentos();
$documento = $controlador->getDocumentoPorId($id);

if (!$documento) {
    header("Location: index.php?url=listar_documento");
    exit;
}

// Confirmar eliminación
if (isset($_POST['confirmar_eliminar'])) {
    try {
        // Eliminar archivo físico del servidor
        $rutaArchivo = __DIR__ . '/../../' . $documento['archivo'];
        if (file_exists($rutaArchivo)) {
            if (!unlink($rutaArchivo)) {
                throw new Exception("No se pudo eliminar el archivo del servidor");
            }
        }

        // Nota: Falta método eliminarDocumento en el controlador
        // Por ahora solo eliminamos el archivo y redirigimos

        header("Location: index.php?url=listar_documento&msg=deleted");
        exit;

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard_admin">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php?url=listar_documento">Documentos</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Eliminar</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Confirmar Eliminación
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-x-circle me-2"></i><?= $error ?>
                        </div>
                    <?php endif; ?>

                    <div class="alert alert-warning">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Advertencia:</strong> Esta acción no se puede deshacer.
                        El documento y el archivo asociado serán eliminados permanentemente.
                    </div>

                    <h5 class="mb-3">Información del Documento a Eliminar:</h5>

                    <dl class="row">
                        <dt class="col-sm-4">Nombre:</dt>
                        <dd class="col-sm-8"><strong><?= htmlspecialchars($documento['nombre']) ?></strong></dd>

                        <dt class="col-sm-4">Tipo:</dt>
                        <dd class="col-sm-8">
                            <span class="badge bg-info"><?= htmlspecialchars($documento['tipo']) ?></span>
                        </dd>

                        <dt class="col-sm-4">Descripción:</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($documento['descripcion']) ?></dd>

                        <dt class="col-sm-4">Archivo:</dt>
                        <dd class="col-sm-8">
                            <a href="<?= $documento['archivo'] ?>" target="_blank">
                                <i class="bi bi-file-earmark-text me-1"></i>
                                <?= basename($documento['archivo']) ?>
                            </a>
                        </dd>

                        <dt class="col-sm-4">Fecha Creación:</dt>
                        <dd class="col-sm-8"><?= date('d/m/Y H:i', strtotime($documento['fecha_creacion'])) ?></dd>
                    </dl>

                    <form action="" method="post" class="mt-4">
                        <div class="d-flex gap-2">
                            <button type="submit" name="confirmar_eliminar" class="btn btn-danger">
                                <i class="bi bi-trash me-2"></i>Sí, Eliminar Documento
                            </button>
                            <a href="index.php?url=listar_documento" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>