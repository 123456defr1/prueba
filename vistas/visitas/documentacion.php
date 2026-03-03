<?php
include_once(__DIR__ . "/../../controladores/controlador_documentos.php");

$controlador = new controlador_documentos();
$documentos = $controlador->listarDocumentos();
?>

<!-- FontAwesome for specific icons if needed, though Bootstrap Icons is preferred -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Scoped styles for documentation page */
    :root {
        --docs-primary: #741d2d;
        --docs-primary-light: #a02838;
        --docs-secondary: #1E4E59;
        --docs-gold: #fbbf24;
    }

    /* Hero Section */
    .hero-docs {
        background: linear-gradient(135deg, var(--docs-primary) 0%, var(--docs-primary-light) 100%);
        padding: 80px 0 100px;
        margin-bottom: 0;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(116, 29, 45, 0.2);
        color: white;
    }

    .hero-docs::before {
        content: '📄';
        position: absolute;
        font-size: 300px;
        opacity: 0.08;
        top: -80px;
        right: 8%;
        animation: float 6s ease-in-out infinite;
    }

    .hero-docs::after {
        content: '📁';
        position: absolute;
        font-size: 200px;
        opacity: 0.08;
        bottom: -50px;
        left: 5%;
        animation: float 4s ease-in-out infinite reverse;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(5deg); }
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-icon {
        font-size: 6rem;
        color: white;
        margin-bottom: 25px;
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
        animation: float 3s ease-in-out infinite;
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        color: white;
        margin-bottom: 20px;
        text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.2);
        letter-spacing: 1px;
    }

    .hero-subtitle {
        font-size: 1.2rem;
        color: #fef3c7;
        font-style: italic;
        max-width: 700px;
        margin: 0 auto;
    }

    /* Stats Bar */
    .stats-bar {
        max-width: 1400px;
        margin: -50px auto 50px;
        padding: 0 20px;
        position: relative;
        z-index: 10;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        text-align: center;
        border-top: 4px solid var(--docs-primary);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .stat-icon {
        font-size: 2.5rem;
        margin-bottom: 10px;
        color: var(--docs-secondary);
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--docs-primary);
        display: block;
        line-height: 1;
    }

    .stat-label {
        color: #6b7280;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 8px;
    }

    /* Documents Grid */
    .docs-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
        padding-bottom: 60px;
    }

    .docs-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 30px;
    }

    .doc-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        position: relative;
        border: 3px solid transparent;
    }

    .doc-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #fbbf24, #f59e0b, #ef4444, #dc2626, #741d2d);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .doc-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 15px 40px rgba(116, 29, 45, 0.2);
        border-color: var(--docs-primary);
    }

    .doc-card:hover::before {
        opacity: 1;
    }

    .pdf-preview-container {
        position: relative;
        height: 280px;
        background: linear-gradient(135deg, #f0fdfa 0%, #faf5ff 100%);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .pdf-preview-canvas {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .pdf-loading {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: var(--docs-secondary);
    }

    .pdf-loading i {
        font-size: 2rem;
        margin-bottom: 10px;
    }

    .doc-type-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: linear-gradient(135deg, var(--docs-secondary), #2d7a8a);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        box-shadow: 0 4px 10px rgba(30, 78, 89, 0.3);
        letter-spacing: 0.5px;
    }

    .doc-info {
        padding: 25px;
    }

    .doc-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 12px;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .doc-description {
        font-size: 0.95rem;
        color: #6b7280;
        line-height: 1.6;
        margin-bottom: 15px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .doc-meta {
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 0.85rem;
        color: #9ca3af;
        margin-bottom: 15px;
    }

    .doc-meta i {
        color: var(--docs-secondary);
    }

    .doc-footer {
        padding: 15px 25px;
        background: #f9fafb;
        border-top: 2px solid #f3f4f6;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .doc-date {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #6b7280;
        font-size: 0.85rem;
    }

    .doc-date i {
        color: var(--docs-primary-light);
    }

    .btn-view {
        background: linear-gradient(135deg, var(--docs-primary), var(--docs-primary-light));
        color: white;
        padding: 10px 25px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(116, 29, 45, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-view:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 16px rgba(116, 29, 45, 0.4);
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 30px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        max-width: 600px;
        margin: 0 auto;
    }

    .empty-state i {
        font-size: 6rem;
        color: var(--docs-gold);
        margin-bottom: 25px;
        opacity: 0.6;
    }

    .empty-state h3 {
        font-size: 2rem;
        margin-bottom: 15px;
        color: #1f2937;
    }

    .empty-state p {
        color: #6b7280;
        font-size: 1.1rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.2rem;
        }

        .hero-icon {
            font-size: 4rem;
        }

        .docs-grid {
            grid-template-columns: 1fr;
        }

        .stat-number {
            font-size: 2rem;
        }
    }
</style>

<!-- Hero Section -->
<div class="hero-docs">
    <div class="container hero-content text-center">
        <i class="bi bi-file-earmark-text hero-icon"></i>
        <h1 class="hero-title">Biblioteca de Documentos</h1>
        <p class="hero-subtitle">Accede a toda la documentaci&oacute;n oficial de la iglesia</p>
    </div>
</div>

<!-- Stats Bar -->
<div class="stats-bar">
    <div class="stats-grid">
        <div class="stat-card">
            <i class="bi bi-files stat-icon"></i>
            <span class="stat-number"><?php echo count($documentos); ?></span>
            <span class="stat-label">Documentos</span>
        </div>
    </div>
</div>

<!-- Documents Grid -->
<div class="docs-container">
    <?php if (empty($documentos)): ?>
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h3>No hay documentos</h3>
            <p>A&uacute;n no se han subido documentos a la biblioteca</p>
        </div>
    <?php else: ?>
        <div class="docs-grid">
            <?php foreach ($documentos as $doc):
                $pdf_url = BASE_URL . ltrim($doc['archivo'], '/');
                ?>
                <div class="doc-card" onclick="window.open('<?php echo $pdf_url; ?>', '_blank')">
                    <div class="pdf-preview-container">
                        <canvas id="canvas-<?php echo $doc['id']; ?>" class="pdf-preview-canvas"></canvas>
                        <div class="pdf-loading">
                            <i class="fas fa-spinner fa-spin"></i>
                            <div><small>Cargando...</small></div>
                        </div>
                        <div class="doc-type-badge">
                            <i class="bi bi-file-pdf"></i> PDF
                        </div>
                    </div>
                    <div class="doc-info">
                        <h3 class="doc-title"><?php echo htmlspecialchars($doc['nombre']); ?></h3>
                        <p class="doc-description"><?php echo htmlspecialchars($doc['descripcion']); ?></p>
                        <div class="doc-meta">
                            <span><i class="bi bi-file-earmark"></i> Documento oficial</span>
                        </div>
                    </div>
                    <div class="doc-footer">
                        <span class="doc-date">
                            <i class="bi bi-calendar-check"></i>
                            <?php echo htmlspecialchars($doc['fecha_creacion']); ?>
                        </span>
                        <a href="<?php echo $pdf_url; ?>" target="_blank" class="btn-view"
                            onclick="event.stopPropagation()">
                            <i class="bi bi-eye"></i> Ver PDF
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
    // Ensure PDF.js worker source is set (already loaded in header via CDN but good to configure)
    if (typeof pdfjsLib !== 'undefined') {
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.worker.min.js';
    }

    // Track render tasks to enable cancellation
    const renderTasks = {};

    async function renderPDFPreview(pdfUrl, canvasId) {
        // Cancel previous render task if it exists
        if (renderTasks[canvasId]) {
            try {
                await renderTasks[canvasId].cancel();
            } catch (e) {
                // Ignore cancellation errors
            }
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
            const scale = 1.5;
            const viewport = page.getViewport({ scale });

            canvas.width = viewport.width;
            canvas.height = viewport.height;

            // Start new render task
            const renderTask = page.render({ canvasContext: context, viewport });
            renderTasks[canvasId] = renderTask; // Store it

            await renderTask.promise;
            
            // Cleanup after success
            delete renderTasks[canvasId];

            if (canvas.parentElement) {
                const loadingDiv = canvas.parentElement.querySelector('.pdf-loading');
                if (loadingDiv) loadingDiv.style.display = 'none';
            }
        } catch (e) {
            if (e.name === 'RenderingCancelledException') {
                return; // Ignore cancelled
            }
            console.error('Error cargando PDF:', e);
            const errorCanvas = document.getElementById(canvasId);
            if (errorCanvas && errorCanvas.parentElement) {
                const loadingDiv = errorCanvas.parentElement.querySelector('.pdf-loading');
                if (loadingDiv) {
                    loadingDiv.innerHTML = '<i class="bi bi-exclamation-triangle text-danger"></i><br><small>Error al cargar</small>';
                }
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.doc-card').forEach(card => {
            const canvas = card.querySelector('canvas');
            if (canvas) {
                // Extract URL from onclick attribute safely
                const match = card.getAttribute('onclick').match(/'(.*?)'/);
                if (match && match[1]) {
                    const pdfUrl = match[1];
                    renderPDFPreview(pdfUrl, canvas.id);
                }
            }
        });
    });
</script>