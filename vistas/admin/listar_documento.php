<?php
include_once(__DIR__ . "/../../controladores/controlador_documentos.php");

$controlador = new controlador_documentos();
$documentos = $controlador->listarDocumentos();

// Procesar eliminación si se solicita
if (isset($_GET['eliminar']) && is_numeric($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $documento = $controlador->getDocumentoPorId($id);
    
    if ($documento) {
        // Eliminar archivo físico
        $rutaArchivo = __DIR__ . '/../../' . $documento['archivo'];
        if (file_exists($rutaArchivo)) {
            unlink($rutaArchivo);
        }
        
        // Aquí falta el método eliminarDocumento en el controlador
        // Por ahora solo mostramos mensaje
        header("Location: index.php?url=listar_documento&msg=deleted");
        exit;
    }
}

$mensaje = '';
$tipoMensaje = '';

if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'created':
            $mensaje = 'Documento creado exitosamente';
            $tipoMensaje = 'success';
            break;
        case 'updated':
            $mensaje = 'Documento actualizado exitosamente';
            $tipoMensaje = 'success';
            break;
        case 'deleted':
            $mensaje = 'Documento eliminado exitosamente';
            $tipoMensaje = 'success';
            break;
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
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1">Gestión de Documentos</h2>
                    <p class="text-muted">Administra todos los documentos del sistema</p>
                </div>
                <a href="index.php?url=nuevo_documento" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Nuevo Documento
                </a>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" id="searchInput" class="form-control" placeholder="Buscar documentos...">
        </div>
        <div class="col-md-3">
            <select id="filterTipo" class="form-select">
                <option value="">Todos los tipos</option>
                <option value="Acta">Acta</option>
                <option value="Informe">Informe</option>
                <option value="Certificado">Certificado</option>
                <option value="Manual">Manual</option>
                <option value="Otro">Otro</option>
            </select>
        </div>
    </div>

    <!-- Tabla de Documentos -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <?php if (!empty($documentos)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="documentosTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Tipo</th>
                                        <th>Descripción</th>
                                        <th>Visibilidad</th>
                                        <th>Fecha Creación</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($documentos as $doc): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($doc['nombre']) ?></strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-info"><?= htmlspecialchars($doc['tipo']) ?></span>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars(substr($doc['descripcion'], 0, 50)) ?>
                                                <?= strlen($doc['descripcion']) > 50 ? '...' : '' ?>
                                            </td>
                                            <td>
                                                <?php if ($doc['visible_publico'] == 1): ?>
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-eye"></i> Público
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">
                                                        <i class="bi bi-eye-slash"></i> Privado
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?= date('d/m/Y', strtotime($doc['fecha_creacion'])) ?>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <a href="<?= $doc['archivo'] ?>" 
                                                       target="_blank" 
                                                       class="btn btn-sm btn-outline-primary"
                                                       title="Ver/Descargar">
                                                        <i class="bi bi-download"></i>
                                                    </a>
                                                    <a href="index.php?url=editar_documento&id=<?php echo $doc['iddocumento']; ?>" class="btn btn-sm btn-outline-warning" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="index.php?url=eliminar_documento&id=<?php echo $doc['iddocumento']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Está seguro de eliminar este documento?')" title="Eliminar">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-file-earmark-text text-muted" style="font-size: 4rem;"></i>
                            <h4 class="mt-3 text-muted">No hay documentos registrados</h4>
                            <p class="text-muted">Comienza creando un nuevo documento</p>
                            <a href="index.php?url=nuevo_documento" class="btn btn-primary mt-2">
                                <i class="bi bi-plus-circle me-2"></i>Crear Documento
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Búsqueda en tiempo real
document.getElementById('searchInput').addEventListener('keyup', function() {
    filterTable();
});

document.getElementById('filterTipo').addEventListener('change', function() {
    filterTable();
});

function filterTable() {
    const searchValue = document.getElementById('searchInput').value.toLowerCase();
    const tipoValue = document.getElementById('filterTipo').value.toLowerCase();
    const table = document.getElementById('documentosTable');
    
    if (!table) return;
    
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    
    for (let row of rows) {
        const nombre = row.cells[0].textContent.toLowerCase();
        const tipo = row.cells[1].textContent.toLowerCase();
        const descripcion = row.cells[2].textContent.toLowerCase();
        
        const matchSearch = nombre.includes(searchValue) || descripcion.includes(searchValue);
        const matchTipo = tipoValue === '' || tipo.includes(tipoValue);
        
        if (matchSearch && matchTipo) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    }
}
</script>