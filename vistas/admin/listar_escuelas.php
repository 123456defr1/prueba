<?php
include_once(__DIR__ . "/../../controladores/controlador_Escuelasabatica.php");
$controlador = new controlador_Escuelasabatica();
$escuelas = $controlador->listarEscuelasSabatica();

$mensaje_exito = isset($_SESSION['mensaje_exito']) ? $_SESSION['mensaje_exito'] : '';
$mensaje_error = isset($_SESSION['mensaje_error']) ? $_SESSION['mensaje_error'] : '';
unset($_SESSION['mensaje_exito']);
unset($_SESSION['mensaje_error']);

$escuelas_por_trimestre = [];
foreach ($escuelas as $escuela) {
    $trimestre = $escuela['trimestre'];
    $anio = $escuela['anio'];
    if (!isset($escuelas_por_trimestre["$anio-$trimestre"])) {
        $escuelas_por_trimestre["$anio-$trimestre"] = [];
    }
    $escuelas_por_trimestre["$anio-$trimestre"][] = $escuela;
}

// Ordenar por año y trimestre (más reciente primero)
krsort($escuelas_por_trimestre);

$nombres_trimestres = [
    'primer' => 'Primer Trimestre',
    'segundo' => 'Segundo Trimestre',
    'tercer' => 'Tercer Trimestre',
    'cuarto' => 'Cuarto Trimestre'
];

$iconos_tipo = [
    'general' => 'bi-book',
    'femenil' => 'bi-person-heart',
    'juvenil' => 'bi-people',
    'infantil' => 'bi-balloon'
];
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>

    <!-- Alert Messages -->
    <?php if ($mensaje_exito || $mensaje_error): ?>
        <div class="alert-container">
            <?php if ($mensaje_exito): ?>
                <div class="alert alert-success custom-alert d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill me-3 fs-4"></i>
                    <div><strong><?php echo htmlspecialchars($mensaje_exito); ?></strong></div>
                </div>
            <?php endif; ?>

            <?php if ($mensaje_error): ?>
                <div class="alert alert-danger custom-alert d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
                    <div><strong><?php echo htmlspecialchars($mensaje_error); ?></strong></div>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Escuelas por Trimestre -->
    <?php if (empty($escuelas_por_trimestre)): ?>
        <div class="section-container">
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h3>No hay escuelas registradas</h3>
                <p>Comienza agregando materiales de estudio para cada trimestre</p>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($escuelas_por_trimestre as $key => $grupo_escuelas):
            list($anio, $trimestre) = explode('-', $key);
            $nombre_trimestre = $nombres_trimestres[$trimestre] ?? ucfirst($trimestre) . ' Trimestre';
            ?>
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="bi bi-calendar-event"></i>
                        <?php echo "$nombre_trimestre $anio"; ?>
                    </h2>
                    <?php if ($key === array_key_first($escuelas_por_trimestre)): ?>
                        <a href="index.php?url=dashboard_admin" class="btn-volver">
                            <i class="bi bi-arrow-left me-2"></i>Volver al Dashboard
                        </a>
                    <?php endif; ?>
                </div>

                <div class="escuelas-grid">
                    <?php
                    $tipos_ordenados = ['general', 'femenil', 'juvenil', 'infantil'];

                    foreach ($tipos_ordenados as $tipo):
                        $escuela_tipo = null;
                        foreach ($grupo_escuelas as $escuela) {
                            if ($escuela['tipo'] === $tipo) {
                                $escuela_tipo = $escuela;
                                break;
                            }
                        }

                        if ($escuela_tipo):
                            $nombre_tipo = ucfirst($tipo);
                            $pdf_url = BASE_URL . 'vistas/' . ltrim($escuela_tipo['archivo'], '/');
                            $icono = $iconos_tipo[$tipo] ?? 'bi-book';
                            ?>
                            <div class="escuela-card">
                                <div class="pdf-preview" data-pdf-url="<?php echo $pdf_url; ?>"
                                    data-escuela-id="<?php echo $escuela_tipo['idescuela_sabatica']; ?>">
                                    <canvas class="pdf-preview-canvas"
                                        id="canvas-<?php echo $escuela_tipo['idescuela_sabatica']; ?>"></canvas>
                                    <div class="pdf-loading">
                                        <div class="spinner-border" role="status"></div>
                                        <div class="mt-2"><small>Cargando vista previa...</small></div>
                                    </div>
                                </div>

                                <div class="escuela-info">
                                    <div class="escuela-tipo">
                                        <i class="<?php echo $icono; ?>"></i>
                                        Escuela <?php echo $nombre_tipo; ?>
                                    </div>

                                    <div class="escuela-nombre">
                                        <?php echo htmlspecialchars($escuela_tipo['nombre']); ?>
                                    </div>

                                    <div class="escuela-meta">
                                        <span><i class="bi bi-calendar3 me-1"></i><?php echo $anio; ?></span>
                                        <span><i class="bi bi-clock me-1"></i><?php echo $nombre_trimestre; ?></span>
                                    </div>

                                    <div class="escuela-actions">
                                        <a href="<?php echo $pdf_url; ?>" target="_blank" class="btn-action btn-view"
                                            onclick="event.stopPropagation();">
                                            <i class="bi bi-eye me-1"></i>Ver PDF
                                        </a>
                                        <a href="index.php?url=editar_escuela&id=<?php echo $escuela_tipo['idescuela_sabatica']; ?>"
                                            class="btn-action btn-edit" onclick="event.stopPropagation();">
                                            <i class="bi bi-pencil me-1"></i>Editar
                                        </a>
                                        <a href="index.php?url=eliminar_escuela&id=<?php echo $escuela_tipo['idescuela_sabatica']; ?>"
                                            class="btn-action btn-delete"
                                            onclick="event.stopPropagation(); return confirm('¿Estás seguro de eliminar esta escuela?')">
                                            <i class="bi bi-trash me-1"></i>Eliminar
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php
                        endif;
                    endforeach;
                    ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Scroll to top button -->
    <button class="scroll-top" id="scrollTop">
        <i class="bi bi-arrow-up"></i>
    </button>

    <script>
        // PDF.js setup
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

                const container = canvas.parentElement;
                const scale = 1.5;
                const viewport = page.getViewport({ scale: scale });

                canvas.width = viewport.width;
                canvas.height = viewport.height;

                const renderTask = page.render({
                    canvasContext: context,
                    viewport: viewport
                });
                renderTasks[canvasId] = renderTask;

                await renderTask.promise;
                delete renderTasks[canvasId];

                if (container) {
                    const loadingDiv = container.querySelector('.pdf-loading');
                    if (loadingDiv) {
                        loadingDiv.style.display = 'none';
                    }
                }
            } catch (error) {
                if (error.name === 'RenderingCancelledException') {
                    return;
                }
                console.error('Error al cargar el PDF:', error);
                const errorCanvas = document.getElementById(canvasId);
                if (errorCanvas && errorCanvas.parentElement) {
                    const loadingDiv = errorCanvas.parentElement.querySelector('.pdf-loading');
                    if (loadingDiv) {
                        loadingDiv.innerHTML = '<i class="bi bi-exclamation-triangle fs-1"></i><div class="mt-2"><small>Error al cargar</small></div>';
                    }
                }
            }
        }

        // Load all PDF previews
        document.addEventListener('DOMContentLoaded', function () {
            const previews = document.querySelectorAll('.pdf-preview[data-pdf-url]');

            previews.forEach(preview => {
                const pdfUrl = preview.getAttribute('data-pdf-url');
                const escuelaId = preview.getAttribute('data-escuela-id');
                const canvasId = `canvas-${escuelaId}`;

                renderPDFPreview(pdfUrl, canvasId);
            });
        });

        // Scroll to top functionality
        const scrollTopBtn = document.getElementById('scrollTop');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                scrollTopBtn.classList.add('show');
            } else {
                scrollTopBtn.classList.remove('show');
            }
        });

        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.custom-alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>