<?php
// Support direct access
if (!defined('BASE_URL')) {
    include_once(__DIR__ . "/../../config/config.php");
    include_once(__DIR__ . "/header.php");
    $direct_access = true;
}

include_once(__DIR__ . "/../../controladores/controlador_Escuelasabatica.php");

$controlador = new controlador_Escuelasabatica();
$escuelas = $controlador->listarEscuelasSabatica();

// Agrupar escuelas por trimestre y a&ntilde;o
$escuelas_por_trimestre = [];
foreach ($escuelas as $escuela) {
    $trimestre = $escuela['trimestre'];
    $anio = $escuela['anio'];
    $key = "$anio-$trimestre";
    if (!isset($escuelas_por_trimestre[$key])) {
        $escuelas_por_trimestre[$key] = [
            'anio' => $anio,
            'trimestre' => $trimestre,
            'escuelas' => []
        ];
    }
    $escuelas_por_trimestre[$key]['escuelas'][] = $escuela;
}

// Ordenar por a&ntilde;o y trimestre (m&aacute;s reciente primero)
$trimestre_orden = ['primer' => 1, 'segundo' => 2, 'tercer' => 3, 'cuarto' => 4];
uasort($escuelas_por_trimestre, function ($a, $b) use ($trimestre_orden) {
    if ($a['anio'] != $b['anio']) {
        return $b['anio'] - $a['anio']; // A&ntilde;o m&aacute;s reciente primero
    }
    return ($trimestre_orden[$b['trimestre']] ?? 0) - ($trimestre_orden[$a['trimestre']] ?? 0);
});

$nombres_trimestres = [
    'primer' => 'Primer Trimestre',
    'segundo' => 'Segundo Trimestre',
    'tercer' => 'Tercer Trimestre',
    'cuarto' => 'Cuarto Trimestre'
];

// Configuraci&oacute;n de tipos de escuela
$config_tipos = [
    'general' => [
        'nombre' => 'Escuela General',
        'descripcion' => 'Material de estudio para adultos',
        'icono' => 'people-fill',
        'color' => '#741d2d'
    ],
    'femenil' => [
        'nombre' => 'Escuela Femenil',
        'descripcion' => 'Estudio especial para mujeres',
        'icono' => 'person-hearts',
        'color' => '#dc2626'
    ],
    'juvenil' => [
        'nombre' => 'Escuela Juvenil',
        'descripcion' => 'Material para j&oacute;venes',
        'icono' => 'lightning-fill',
        'color' => '#f59e0b'
    ],
    'infantil' => [
        'nombre' => 'Escuela Infantil',
        'descripcion' => 'Material para ni&ntilde;os',
        'icono' => 'balloon-heart-fill',
        'color' => '#3b82f6'
    ]
];
?>

    <!-- Escuelas Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
            --text-dark: #1f2937;
        }

        body {
            background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%) !important;
            padding-bottom: 60px;
        }

        /* Hero Section */
        .hero-escuelas {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            padding: 80px 0 100px;
            margin-bottom: 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(116, 29, 45, 0.2);
        }

        .hero-escuelas::after {
            content: '📚';
            position: absolute;
            font-size: 250px;
            opacity: 0.08;
            bottom: -50px;
            left: 5%;
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-icon {
            font-size: 6rem;
            color: var(--accent-gold);
            margin-bottom: 25px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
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

        /* Content Container */
        .content-container {
            max-width: 1400px;
            margin: -50px auto 0;
            padding: 0 20px;
            position: relative;
            z-index: 10;
        }

        /* Trimestre Section */
        .trimestre-section {
            margin-bottom: 60px;
        }

        .trimestre-header {
            background: white;
            border-radius: 20px;
            padding: 30px 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 6px solid var(--accent-gold);
        }

        .trimestre-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary-color);
            margin: 0;
        }

        .trimestre-badge {
            background: linear-gradient(135deg, var(--accent-gold), #f59e0b);
            color: var(--text-dark);
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 4px 12px rgba(251, 191, 36, 0.4);
        }

        /* Escuelas Grid */
        .escuelas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }

        /* Escuela Card */
        .escuela-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            border: 3px solid transparent;
        }

        .escuela-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 40px rgba(116, 29, 45, 0.2);
            border-color: var(--accent-gold);
        }

        .card-icon-container {
            background: #f3f4f6;
            padding: 0;
            height: 380px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-icon-container canvas {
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
            color: var(--primary-color);
        }

        .pdf-loading i {
            font-size: 3rem;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .card-icon-container::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: rotate(45deg);
            transition: all 0.6s ease;
        }

        .escuela-card:hover .card-icon-container::before {
            animation: shine 1.5s infinite;
        }

        @keyframes shine {
            0% {
                transform: translateX(-100%) translateY(-100%) rotate(45deg);
            }

            100% {
                transform: translateX(100%) translateY(100%) rotate(45deg);
            }
        }

        .card-icon {
            font-size: 4rem;
            color: var(--accent-gold);
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
            position: relative;
            z-index: 1;
        }

        .card-body-content {
            padding: 30px;
        }

        .card-type-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .card-description {
            color: #6b7280;
            font-size: 0.95rem;
            margin-bottom: 20px;
        }

        .btn-download {
            background: linear-gradient(135deg, var(--accent-gold), #f59e0b);
            color: var(--text-dark);
            border: none;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            width: 100%;
            justify-content: center;
        }

        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(251, 191, 36, 0.4);
            color: var(--text-dark);
        }

        /* Empty State */
        .empty-state {
            background: white;
            border-radius: 20px;
            padding: 60px 40px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .empty-icon {
            font-size: 5rem;
            color: #d1d5db;
            margin-bottom: 20px;
        }

        .empty-text {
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

            .trimestre-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .trimestre-title {
                font-size: 1.5rem;
            }

            .escuelas-grid {
                grid-template-columns: 1fr;
            }

            .content-container {
                margin-top: 0;
            }
        }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <div class="hero-escuelas">
        <div class="container hero-content text-center">
            <i class="bi bi-book-half hero-icon"></i>
            <h1 class="hero-title">Escuelas Sab&aacute;ticas</h1>
            <p class="hero-subtitle">Material de estudio trimestral para toda la familia</p>
        </div>
    </div>

    <!-- Content -->
    <div class="content-container">
        <?php if (empty($escuelas_por_trimestre)): ?>
            <div class="empty-state">
                <i class="bi bi-inbox empty-icon"></i>
                <p class="empty-text">No hay material disponible en este momento.<br>Por favor, regresa m&aacute;s tarde.</p>
            </div>
        <?php else: ?>
            <?php
            $es_primer_trimestre = true;
            foreach ($escuelas_por_trimestre as $grupo):
                $nombre_trimestre = $nombres_trimestres[$grupo['trimestre']] ?? ucfirst($grupo['trimestre']);
                ?>
                <div class="trimestre-section">
                    <div class="trimestre-header">
                        <h2 class="trimestre-title">
                            <i class="bi bi-calendar-event me-3"></i>
                            <?= $nombre_trimestre ?>         <?= $grupo['anio'] ?>
                        </h2>
                        <?php if ($es_primer_trimestre): ?>
                            <span class="trimestre-badge">
                                <i class="bi bi-star-fill me-2"></i>Trimestre Actual
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="escuelas-grid">
                        <?php
                        // Ordenar por tipo espec&iacute;fico
                        $tipos_ordenados = ['general', 'femenil', 'juvenil', 'infantil'];

                        foreach ($tipos_ordenados as $tipo):
                            // Buscar escuela de este tipo
                            $escuela_actual = null;
                            foreach ($grupo['escuelas'] as $escuela) {
                                if ($escuela['tipo'] === $tipo) {
                                    $escuela_actual = $escuela;
                                    break;
                                }
                            }

                            if (!$escuela_actual || empty($escuela_actual['archivo'])) {
                                continue;
                            }

                            // Construir URL del PDF
                            $archivo = $escuela_actual['archivo'];
                            if (strpos($archivo, 'vistas/EscuelasPDF/') === 0) {
                                $pdf_url = BASE_URL . $archivo;
                            } elseif (strpos($archivo, 'EscuelasPDF/') === 0) {
                                $pdf_url = BASE_URL . 'vistas/' . $archivo;
                            } elseif (strpos($archivo, '/EscuelasPDF/') === 0) {
                                $pdf_url = BASE_URL . 'vistas' . $archivo;
                            } else {
                                $pdf_url = BASE_URL . 'vistas/EscuelasPDF/' . basename($archivo);
                            }

                            $config = $config_tipos[$tipo];
                            ?>
                            <div class="escuela-card" onclick="window.open('<?= htmlspecialchars($pdf_url) ?>', '_blank')">
                                <div class="card-icon-container" data-pdf-url="<?= htmlspecialchars($pdf_url) ?>">
                                    <div class="pdf-loading">
                                        <i class="bi bi-hourglass-split"></i>
                                        <p>Cargando...</p>
                                    </div>
                                    <canvas id="pdf-canvas-<?= $tipo ?>-<?= md5($pdf_url) ?>"></canvas>
                                </div>
                                <div class="card-body-content">
                                    <h3 class="card-type-title"><?= $config['nombre'] ?></h3>
                                    <p class="card-description"><?= $config['descripcion'] ?></p>
                                    <button class="btn-download">
                                        <i class="bi bi-file-pdf-fill"></i>
                                        Descargar PDF
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php
                $es_primer_trimestre = false;
            endforeach;
            ?>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>

    <script>
        // Configure PDF.js worker
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.worker.min.js';

        // Track render tasks
        const renderTasks = {};

        // Function to render PDF preview
        async function renderPDFPreview(container) {
            const pdfUrl = container.getAttribute('data-pdf-url');
            let canvas = container.querySelector('canvas');
            const loading = container.querySelector('.pdf-loading');

            if (!canvas || !pdfUrl) return;

            // Use canvas ID as key, simplify if needed
            const canvasId = canvas.id;

            // Cancel previous task
            if (renderTasks[canvasId]) {
                try {
                    await renderTasks[canvasId].cancel();
                } catch (e) {}
                delete renderTasks[canvasId];
            }

            try {
                // Load PDF
                const loadingTask = pdfjsLib.getDocument({
                    url: pdfUrl,
                    cMapUrl: 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/cmaps/',
                    cMapPacked: true,
                    standardFontDataUrl: 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/standard_fonts/'
                });
                const pdf = await loadingTask.promise;

                // Get first page
                const page = await pdf.getPage(1);

                // Calculate scale to fit container
                const viewport = page.getViewport({ scale: 1 });
                const containerWidth = container.clientWidth;
                const scale = containerWidth / viewport.width;
                const scaledViewport = page.getViewport({ scale: scale });

                // CRITICAL FIX: Replace canvas to clear any stuck render states
                if (canvas.parentNode) {
                    const newCanvas = canvas.cloneNode(true);
                    canvas.parentNode.replaceChild(newCanvas, canvas);
                    canvas = newCanvas; // Update reference for closure if needed, though local var `canvas` is used below
                }

                // Set canvas dimensions
                canvas.width = scaledViewport.width;
                canvas.height = scaledViewport.height;

                // Render PDF page
                const context = canvas.getContext('2d');
                const renderContext = {
                    canvasContext: context,
                    viewport: scaledViewport
                };

                const renderTask = page.render(renderContext);
                renderTasks[canvasId] = renderTask;

                await renderTask.promise;
                delete renderTasks[canvasId];

                // Hide loading indicator
                if (loading) {
                    loading.style.display = 'none';
                }
            } catch (error) {
                if (error.name === 'RenderingCancelledException') {
                    return;
                }
                console.error('Error loading PDF:', error);
                if (loading) {
                    loading.innerHTML = '<i class="bi bi-exclamation-triangle"></i><p>Error al cargar</p>';
                }
            }
        }

        // Render all PDF previews when page loads
        document.addEventListener('DOMContentLoaded', function () {
            const containers = document.querySelectorAll('.card-icon-container[data-pdf-url]');
            containers.forEach(container => {
                renderPDFPreview(container);
            });
        });
    </script>
    <?php
    if (isset($direct_access) && $direct_access) {
        include_once(__DIR__ . "/footer.php");
    }
    ?>