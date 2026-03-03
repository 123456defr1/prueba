<?php
// Verificar sesi&oacute;n si no se ha hecho
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once(__DIR__ . "/../../controladores/controlador_documentos.php");

$controlador = new controlador_documentos();
$documentos = $controlador->listarDocumentos();

// Incluir header si no viene del index
if (!defined('DESDE_INDEX')) {
    include 'header.php';
}
?>

<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card text-white border-0 shadow-lg overflow-hidden"
                style="border-radius: 20px; background: linear-gradient(135deg, #741d2d 0%, #a02838 100%);">
                <div class="card-body p-5 position-relative">
                    <div class="position-absolute top-0 end-0 opacity-10" style="transform: translate(10%, -10%);">
                        <i class="bi bi-file-earmark-richtext-fill" style="font-size: 20rem;"></i>
                    </div>
                    <div class="position-relative z-1">
                        <i class="bi bi-book-half"
                            style="font-size: 4rem; color: #fbbf24; margin-bottom: 1rem; filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));"></i>
                        <h1 class="display-5 fw-bold mb-2">Biblioteca de Documentos</h1>
                        <p class="lead mb-0" style="color: #fef3c7;">Accede a recursos, gu&iacute;as y material importante para
                            tu
                            ministerio.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Documents Grid -->
    <?php if (empty($documentos)): ?>
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 py-5 text-center">
                    <div class="card-body">
                        <div class="bg-light rounded-circle d-inline-flex p-4 mb-4">
                            <i class="bi bi-folder2-open text-muted" style="font-size: 4rem;"></i>
                        </div>
                        <h3 class="fw-bold text-secondary mb-3">No hay documentos disponibles</h3>
                        <p class="text-muted mb-0">Actualmente no hay archivos compartidos en la biblioteca.</p>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($documentos as $doc):
                $pdf_url = BASE_URL . ltrim($doc['archivo'], '/');
                ?>
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="card h-100 shadow-sm hover-card rounded-4 overflow-hidden group"
                        style="border: 4px solid #fbbf24; position: relative;">
                        <!-- PDF Preview Container -->
                        <div class="position-relative bg-light border-bottom" style="height: 200px; cursor: pointer;"
                            onclick="window.open('<?= $pdf_url ?>', '_blank')">
                            <canvas id="canvas-<?= $doc['id'] ?>" class="w-100 h-100 object-fit-cover"></canvas>

                            <!-- Loading State -->
                            <div class="pdf-loading position-absolute top-50 start-50 translate-middle text-center text-muted">
                                <div class="spinner-border spinner-border-sm mb-2" role="status"></div>
                                <div class="small">Cargando vista previa...</div>
                            </div>

                            <!-- Overlay on Hover -->
                            <div
                                class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-10 opacity-0 group-hover-opacity transition-all d-flex align-items-center justify-content-center">
                                <span class="btn btn-light rounded-pill shadow-sm fw-bold">
                                    <i class="bi bi-eye me-2"></i>Ver Documento
                                </span>
                            </div>
                        </div>

                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex align-items-start justify-content-between mb-2">
                                <div class="badge rounded-pill px-3 py-2"
                                    style="background: linear-gradient(135deg, #741d2d, #a02838); color: white;">
                                    <i class="bi bi-file-pdf me-1"></i>PDF
                                </div>
                                <small class="text-muted">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    <?= date('d M, Y', strtotime($doc['fecha_creacion'])) ?>
                                </small>
                            </div>

                            <h5 class="card-title fw-bold text-dark mb-2 text-truncate"
                                title="<?= htmlspecialchars($doc['nombre']) ?>">
                                <?= htmlspecialchars($doc['nombre']) ?>
                            </h5>

                            <p class="card-text text-muted small mb-4 flex-grow-1 line-clamp-3">
                                <?= htmlspecialchars($doc['descripcion']) ?>
                            </p>

                            <a href="<?= $pdf_url ?>" target="_blank" class="btn w-100 rounded-pill fw-bold"
                                style="background: linear-gradient(135deg, #741d2d, #a02838); color: white; border: none;">
                                <i class="bi bi-download me-2"></i>Descargar
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- PDF.js Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>

<script>
    // Configure PDF.js worker
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.worker.min.js';

    // Track render tasks
    const renderTasks = {};

    async function renderPDFPreview(pdfUrl, canvasId) {
        // Cancel previous task
        if (renderTasks[canvasId]) {
            try {
                await renderTasks[canvasId].cancel();
            } catch (e) {}
            delete renderTasks[canvasId];
        }

        try {
            const loadingTask = pdfjsLib.getDocument({
                url: pdfUrl,
                cMapUrl: 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/cmaps/',
                cMapPacked: true,
                standardFontDataUrl: 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/standard_fonts/'
            });
            const pdf = await loadingTask.promise;
            const page = await pdf.getPage(1);

            let canvas = document.getElementById(canvasId);
            if (!canvas) return;

            // CRITICAL FIX: Replace canvas to clear any stuck render states
            if (canvas.parentNode) {
                const newCanvas = canvas.cloneNode(true);
                canvas.parentNode.replaceChild(newCanvas, canvas);
                canvas = newCanvas; // Update reference
            }

            const context = canvas.getContext('2d');

            // Calculate scale to fit container width
            const containerWidth = canvas.parentElement ? canvas.parentElement.clientWidth : 800;
            const viewport = page.getViewport({ scale: 1.0 });
            const scale = containerWidth / viewport.width;
            const scaledViewport = page.getViewport({ scale: scale });

            canvas.width = scaledViewport.width;
            canvas.height = scaledViewport.height;

            const renderTask = page.render({
                canvasContext: context,
                viewport: scaledViewport
            });
            renderTasks[canvasId] = renderTask;

            await renderTask.promise;
            delete renderTasks[canvasId];

            // Hide loading indicator
            if (canvas.parentElement) {
                const loadingDiv = canvas.parentElement.querySelector('.pdf-loading');
                if (loadingDiv) loadingDiv.style.display = 'none';
            }

        } catch (e) {
            if (e.name === 'RenderingCancelledException') {
                return;
            }
            console.error('Error cargando PDF:', e);
            const errorCanvas = document.getElementById(canvasId);
            if (errorCanvas && errorCanvas.parentElement) {
                const loadingDiv = errorCanvas.parentElement.querySelector('.pdf-loading');
                if (loadingDiv) {
                    loadingDiv.innerHTML = '<div class="text-danger"><i class="bi bi-exclamation-triangle mb-1"></i><br><small>Vista no disponible</small></div>';
                }
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('canvas[id^="canvas-"]').forEach(canvas => {
            // Get URL from the onclick attribute of the parent
            const parent = canvas.closest('.position-relative');
            const onclickAttr = parent.getAttribute('onclick');
            if (onclickAttr) {
                const match = onclickAttr.match(/'(.*?)'/);
                if (match && match[1]) {
                    renderPDFPreview(match[1], canvas.id);
                }
            }
        });
    });
</script>

<style>
    .hover-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .hover-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #fbbf24, #f59e0b, #ef4444, #dc2626, #741d2d);
    }

    .hover-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(116, 29, 45, 0.2) !important;
        border-color: #741d2d !important;
    }

    .group:hover .group-hover-opacity {
        opacity: 1 !important;
    }

    .transition-all {
        transition: all 0.3s ease;
    }

    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .object-fit-cover {
        object-fit: cover;
    }
</style>

<?php
if (!defined('DESDE_INDEX')) {
    include 'footer.php';
}
?>