<?php
// Incluir controladores necesarios
require_once '../../controladores/ControladorMensajeConversacion.php';

// Verificar si el usuario está autenticado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ' . BASE_URL . 'vistas/distrital/login.php');
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$por_pagina = 10;

// Parámetros de búsqueda
$busqueda = isset($_GET['q']) ? trim($_GET['q']) : '';
$fecha_inicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : '';
$fecha_fin = isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : '';
$orden = isset($_GET['orden']) ? $_GET['orden'] : 'recientes';
$conversacion_id = isset($_GET['conversacion_id']) ? (int)$_GET['conversacion_id'] : 0;

// Validar fechas
if ($fecha_inicio && !strtotime($fecha_inicio)) $fecha_inicio = '';
if ($fecha_fin && !strtotime($fecha_fin)) $fecha_fin = '';

// Si hay una búsqueda, obtener resultados
$resultados = [];
$total_resultados = 0;
$total_paginas = 0;

if (isset($_GET['buscar']) || $busqueda !== '' || $fecha_inicio || $fecha_fin || $conversacion_id) {
    $resultados_busqueda = buscarMensajes(
        $usuario_id,
        $busqueda,
        $fecha_inicio,
        $fecha_fin,
        $conversacion_id,
        $orden,
        $pagina,
        $por_pagina
    );
    
    if ($resultados_busqueda['status'] === 'success') {
        $resultados = $resultados_busqueda['data'];
        $total_resultados = $resultados_busqueda['total'];
        $total_paginas = ceil($total_resultados / $por_pagina);
    }
}
?>

<?php include 'header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>
        
        <!-- Contenido principal -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Buscar en mensajes</h1>
            </div>
            
            <!-- Formulario de búsqueda -->
            <div class="card mb-4">
                <div class="card-body">
                    <form id="form-buscar" method="GET" action="">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="q" class="form-label">Buscar en mensajes</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="q" name="q" 
                                           value="<?php echo htmlspecialchars($busqueda); ?>" 
                                           placeholder="Buscar palabras clave...">
                                    <button class="btn btn-primary" type="submit" name="buscar">
                                        <i class="fas fa-search"></i> Buscar
                                    </button>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <label for="fecha_inicio" class="form-label">Fecha desde</label>
                                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" 
                                       value="<?php echo htmlspecialchars($fecha_inicio); ?>">
                            </div>
                            
                            <div class="col-md-3">
                                <label for="fecha_fin" class="form-label">Fecha hasta</label>
                                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" 
                                       value="<?php echo htmlspecialchars($fecha_fin); ?>">
                            </div>
                            
                            <div class="col-md-4">
                                <label for="conversacion_id" class="form-label">Filtrar por conversación</label>
                                <select class="form-select" id="conversacion_id" name="conversacion_id">
                                    <option value="0">Todas las conversaciones</option>
                                    <?php 
                                    $conversaciones = obtenerConversacionesUsuario($usuario_id, 1, 1000);
                                    if (isset($conversaciones['data'])): 
                                        foreach ($conversaciones['data'] as $conversacion): 
                                            $selected = $conversacion_id == $conversacion['idconversacion'] ? 'selected' : '';
                                    ?>
                                        <option value="<?php echo $conversacion['idconversacion']; ?>" <?php echo $selected; ?>>
                                            <?php echo htmlspecialchars($conversacion['titulo']); ?>
                                        </option>
                                    <?php 
                                        endforeach; 
                                    endif; 
                                    ?>
                                </select>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="orden" class="form-label">Ordenar por</label>
                                <select class="form-select" id="orden" name="orden">
                                    <option value="recientes" <?php echo $orden === 'recientes' ? 'selected' : ''; ?>>Más recientes primero</option>
                                    <option value="antiguos" <?php echo $orden === 'antiguos' ? 'selected' : ''; ?>>Más antiguos primero</option>
                                    <option value="relevancia" <?php echo $orden === 'relevancia' ? 'selected' : ''; ?>>Mayor relevancia</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4 d-flex align-items-end">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="solo_mis_mensajes" name="solo_mis_mensajes"
                                           value="1" <?php echo isset($_GET['solo_mis_mensajes']) ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="solo_mis_mensajes">Solo mis mensajes</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary me-2" name="buscar">
                                <i class="fas fa-search"></i> Buscar
                            </button>
                            <a href="buscar_mensajes.php" class="btn btn-outline-secondary">
                                <i class="fas fa-undo"></i> Limpiar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Resultados de la búsqueda -->
            <?php if (isset($_GET['buscar']) || $busqueda !== '' || $fecha_inicio || $fecha_fin || $conversacion_id): ?>
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <?php if ($total_resultados > 0): ?>
                                Mostrando <?php echo min(($pagina - 1) * $por_pagina + 1, $total_resultados); ?> - 
                                <?php echo min($pagina * $por_pagina, $total_resultados); ?> de 
                                <?php echo $total_resultados; ?> resultado<?php echo $total_resultados != 1 ? 's' : ''; ?>
                            <?php else: ?>
                                No se encontraron resultados
                            <?php endif; ?>
                        </h5>
                        
                        <?php if ($total_resultados > 0): ?>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                                        id="dropdownExportar" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-download"></i> Exportar
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownExportar">
                                    <li><a class="dropdown-item" href="#" id="exportar-pdf">
                                        <i class="fas fa-file-pdf text-danger"></i> Exportar a PDF
                                    </a></li>
                                    <li><a class="dropdown-item" href="#" id="exportar-excel">
                                        <i class="fas fa-file-excel text-success"></i> Exportar a Excel
                                    </a></li>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($total_resultados > 0): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($resultados as $mensaje): 
                                $fecha = new DateTime($mensaje['fecha_envio']);
                                $esMio = $mensaje['id_emisor'] == $usuario_id;
                            ?>
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">
                                            <a href="ver_conversacion.php?id=<?php echo $mensaje['idconversacion']; ?>" 
                                               class="text-decoration-none">
                                                <?php echo htmlspecialchars($mensaje['titulo_conversacion']); ?>
                                            </a>
                                        </h6>
                                        <small class="text-muted"><?php echo $fecha->format('d/m/Y H:i'); ?></small>
                                    </div>
                                    
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0 me-2">
                                            <div class="avatar-sm bg-<?php echo $esMio ? 'primary' : 'light'; ?> text-<?php echo $esMio ? 'white' : 'dark'; ?> rounded-circle d-flex align-items-center justify-content-center" 
                                                 style="width: 32px; height: 32px;">
                                                <?php echo strtoupper(substr($mensaje['nombre_emisor'] ?? 'U', 0, 1)); ?>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-1">
                                                <strong><?php echo $esMio ? 'Tú' : htmlspecialchars($mensaje['nombre_emisor']); ?></strong>:
                                                <?php 
                                                $texto = htmlspecialchars($mensaje['mensaje']);
                                                if ($busqueda) {
                                                    $texto = preg_replace(
                                                        "/($busqueda)/i", 
                                                        '<span class="bg-warning">$1</span>', 
                                                        $texto
                                                    );
                                                }
                                                echo $texto;
                                                ?>
                                            </p>
                                            <?php if (!empty($mensaje['archivo'])): ?>
                                                <div class="mt-1">
                                                    <a href="<?php echo htmlspecialchars($mensaje['archivo']); ?>" 
                                                       class="btn btn-sm btn-outline-secondary" target="_blank">
                                                        <i class="fas fa-paperclip"></i> Ver archivo adjunto
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-2 text-muted">
                                        <small>
                                            <i class="far fa-comment"></i> 
                                            <a href="ver_conversacion.php?id=<?php echo $mensaje['idconversacion']; ?>#mensaje-<?php echo $mensaje['idmensaje']; ?>" 
                                               class="text-muted">
                                                Ver en contexto
                                            </a>
                                        </small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Paginación -->
                        <?php if ($total_paginas > 1): ?>
                            <div class="card-footer">
                                <nav aria-label="Paginación de resultados">
                                    <ul class="pagination justify-content-center mb-0">
                                        <?php if ($pagina > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['pagina' => 1])); ?>">
                                                    &laquo; Primera
                                                </a>
                                            </li>
                                            <li class="page-item">
                                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['pagina' => $pagina - 1])); ?>">
                                                    &lsaquo; Anterior
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                        
                                        <?php 
                                        $inicio = max(1, $pagina - 2);
                                        $fin = min($total_paginas, $pagina + 2);
                                        
                                        if ($inicio > 1) {
                                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                        }
                                        
                                        for ($i = $inicio; $i <= $fin; $i++): 
                                        ?>
                                            <li class="page-item <?php echo $i == $pagina ? 'active' : ''; ?>">
                                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['pagina' => $i])); ?>">
                                                    <?php echo $i; ?>
                                                </a>
                                            </li>
                                        <?php 
                                        endfor; 
                                        
                                        if ($fin < $total_paginas) {
                                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                        }
                                        ?>
                                        
                                        <?php if ($pagina < $total_paginas): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['pagina' => $pagina + 1])); ?>">
                                                    Siguiente &rsaquo;
                                                </a>
                                            </li>
                                            <li class="page-item">
                                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['pagina' => $total_paginas])); ?>">
                                                    Última &raquo;
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            </div>
                        <?php endif; ?>
                        
                    <?php else: ?>
                        <div class="card-body text-center py-5">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <h5>No se encontraron resultados</h5>
                            <p class="text-muted">
                                Intenta con otros términos de búsqueda o ajusta los filtros.
                            </p>
                            <a href="buscar_mensajes.php" class="btn btn-outline-primary mt-2">
                                <i class="fas fa-undo"></i> Limpiar búsqueda
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<!-- Modal de vista previa de archivo -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="previewModalLabel">Vista previa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body text-center" id="previewContent">
                <!-- El contenido del archivo se cargará aquí -->
            </div>
            <div class="modal-footer">
                <a href="#" class="btn btn-primary" id="descargarArchivo">
                    <i class="fas fa-download"></i> Descargar
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<!-- Scripts específicos para esta vista -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Configurar el datepicker para las fechas
    const fechaInicio = document.getElementById('fecha_inicio');
    const fechaFin = document.getElementById('fecha_fin');
    
    // Establecer la fecha máxima como hoy para ambos campos
    const hoy = new Date().toISOString().split('T')[0];
    if (fechaInicio) fechaInicio.max = hoy;
    if (fechaFin) fechaFin.max = hoy;
    
    // Validar que la fecha de inicio no sea mayor a la de fin
    if (fechaInicio && fechaFin) {
        fechaInicio.addEventListener('change', function() {
            fechaFin.min = this.value;
            if (fechaFin.value && fechaFin.value < this.value) {
                fechaFin.value = this.value;
            }
        });
        
        fechaFin.addEventListener('change', function() {
            if (fechaInicio.value && this.value < fechaInicio.value) {
                this.value = fechaInicio.value;
            }
        });
    }
    
    // Exportar a PDF
    document.getElementById('exportar-pdf')?.addEventListener('click', function(e) {
        e.preventDefault();
        const form = document.getElementById('form-buscar');
        form.target = '_blank';
        form.action = 'acciones/exportar_pdf.php';
        form.submit();
        form.target = '';
        form.action = '';
    });
    
    // Exportar a Excel
    document.getElementById('exportar-excel')?.addEventListener('click', function(e) {
        e.preventDefault();
        const form = document.getElementById('form-buscar');
        form.target = '_blank';
        form.action = 'acciones/exportar_excel.php';
        form.submit();
        form.target = '';
        form.action = '';
    });
    
    // Vista previa de archivos
    document.querySelectorAll('[data-preview]').forEach(element => {
        element.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('href');
            const extension = url.split('.').pop().toLowerCase();
            const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
            const previewContent = document.getElementById('previewContent');
            const descargarBtn = document.getElementById('descargarArchivo');
            
            // Configurar el botón de descarga
            descargarBtn.href = url;
            
            // Mostrar contenido según la extensión
            if (['jpg', 'jpeg', 'png', 'gif'].includes(extension)) {
                previewContent.innerHTML = `<img src="${url}" class="img-fluid" alt="Vista previa">`;
            } else if (['pdf'].includes(extension)) {
                previewContent.innerHTML = `<embed src="${url}" type="application/pdf" width="100%" height="500px" />`;
            } else if (['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'].includes(extension)) {
                previewContent.innerHTML = `
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        Vista previa no disponible para este tipo de archivo. Por favor, descárguelo para verlo.
                    </div>
                `;
            } else {
                previewContent.innerHTML = `
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> 
                        No se puede mostrar una vista previa de este tipo de archivo.
                    </div>
                `;
            }
            
            previewModal.show();
        });
    });
    
    // Resaltar términos de búsqueda
    const searchParams = new URLSearchParams(window.location.search);
    const searchTerm = searchParams.get('q');
    
    if (searchTerm) {
        const regex = new RegExp(`(${searchTerm})`, 'gi');
        const elements = document.querySelectorAll('.mensaje-texto, .card-title, .card-text');
        
        elements.forEach(element => {
            const html = element.innerHTML;
            const highlighted = html.replace(regex, '<span class="bg-warning">$1</span>');
            element.innerHTML = highlighted;
        });
    }
});

// Función para copiar al portapapeles
function copiarAlPortapapeles(texto) {
    navigator.clipboard.writeText(texto).then(function() {
        // Mostrar notificación de éxito
        const toast = document.createElement('div');
        toast.className = 'position-fixed bottom-0 end-0 m-3 p-3 bg-success text-white rounded';
        toast.style.zIndex = '1100';
        toast.textContent = '¡Texto copiado al portapapeles!';
        document.body.appendChild(toast);
        
        // Eliminar la notificación después de 3 segundos
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }).catch(function(err) {
        console.error('Error al copiar al portapapeles: ', err);
    });
}
</script>
