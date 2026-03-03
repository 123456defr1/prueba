<?php
include_once(__DIR__ . "/../../controladores/controlador_predicas.php");
$controlador = new controlador_predicas();

// Procesar el formulario PRIMERO
if ( isset($_POST['guardar'])) {
    try {
        // Basic input validation
        $titulo = trim($_POST['titulo'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $url_youtube = trim($_POST['url_youtube'] ?? '');
        $miniatura = trim($_POST['miniatura'] ?? '');
        $predicador = trim($_POST['predicador'] ?? '');
       

        if (empty($titulo) || empty($descripcion) || empty($url_youtube)) {
            throw new Exception("Por favor complete todos los campos requeridos");
        }

        $inserted_id = $controlador->nuevaPredica(
            $titulo,
            $descripcion,
            $url_youtube,
            $miniatura,
            $predicador,
            $_SESSION['usuario']['idusuario']
        );

        if ($inserted_id) {
            // Redirect to prevent form resubmission
            header("Location: index.php?url=nueva_predicacion&success=1&id=" . $inserted_id);
            exit();
        } else {
            throw new Exception("Error al guardar la predicación");
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Cargar las predicaciones DESPUÉS del procesamiento (o después del redirect)
$predicas = $controlador->listarPredicas();

// Function to extract YouTube video ID
function getYoutubeVideoId($input) {
    if (empty($input)) {
        return null;
    }

    // Si viene un iframe completo, extraer primero el atributo src
    if (stripos($input, '<iframe') !== false) {
        if (preg_match('/src=["\']([^"\']+)["\']/i', $input, $m)) {
            $input = $m[1];
        }
    }

    $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i';
    if (preg_match($pattern, $input, $matches)) {
        return $matches[1];
    }
    return null;
}
?>

    <style>
        :root {
            --primary: #741d2d;
            --primary-light: #a02838;
            --gold: #fbbf24;
            --gold-dark: #d97706;
            --dark: #1a1a2e;
            --light: #fef3c7;
            --glass-bg: rgba(255, 255, 255, 0.95);
            --glass-border: rgba(255, 255, 255, 0.2);
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        /* Removed body style as it will be inherited from the main layout */

        /* --- Layout & Card Styles --- */
        .page-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow);
            padding: 30px;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--gold));
        }

        .section-header {
            margin-bottom: 30px;
            text-align: center;
        }

        .section-title {
            font-weight: 700;
            color: var(--primary);
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .section-subtitle {
            color: #6b7280;
            font-size: 0.9rem;
        }

        /* --- Form Elements --- */
        .form-label {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .form-control {
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s;
            background-color: #f9fafb;
        }

        .form-control:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 4px rgba(251, 191, 36, 0.15);
            background-color: #fff;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 40px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            box-shadow: 0 10px 20px rgba(116, 29, 45, 0.2);
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(116, 29, 45, 0.3);
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            color: white;
            white-space: nowrap;
        }

        /* --- Predica Cards --- */
        .predica-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }

        .predica-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
            border: none;
            height: 100%;
            display: flex;
            flex-direction: column;
            cursor: pointer;
        }

        .predica-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .predica-img-container {
            position: relative;
            padding-top: 56.25%; /* 16:9 Aspect Ratio */
            background-color: #000;
            overflow: hidden;
        }

        .predica-img-container img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .predica-card:hover .predica-img-container img {
            transform: scale(1.05);
        }

        .play-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .predica-card:hover .play-overlay {
            opacity: 1;
        }

        .play-icon {
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .predica-content {
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .predica-title {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 10px;
            color: var(--dark);
            line-height: 1.4;
        }

        .predica-desc {
            font-size: 0.85rem;
            color: #6b7280;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex: 1;
        }

        .predica-meta {
            margin-top: auto;
            border-top: 1px solid #f3f4f6;
            padding-top: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            color: #9ca3af;
        }

        .predicador-badge {
            background: #fef2f2;
            color: var(--primary);
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .no-results {
            text-align: center;
            padding: 50px;
            color: #9ca3af;
        }
        
        .no-results i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        /* --- Alerts --- */
        .alert {
            border-radius: 12px;
            border: none;
            padding: 15px 20px;
        }
        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
        }
        .alert-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>

    <div class="page-container">
        
        <!-- Header Section -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="glass-card">
                    <div class="section-header">
                        <h1 class="section-title">
                            <i class="bi bi-camera-reels me-2"></i>Nueva Predicación
                        </h1>
                        <p class="section-subtitle">Sube y gestiona el contenido multimedia de la iglesia</p>
                    </div>

                    <!-- Messages -->
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger d-flex align-items-center mb-4">
                            <i class="bi bi-exclamation-octagon-fill me-2 fs-5"></i>
                            <div><?php echo htmlspecialchars($error); ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success d-flex align-items-center mb-4">
                            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                            <div>¡Predicación publicada exitosamente!</div>
                        </div>
                    <?php endif; ?>

                    <!-- Form -->
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="row g-4">
                            <div class="col-12">
                                <label for="titulo" class="form-label">Título del Video <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="titulo" name="titulo" placeholder="Ej: El Poder de la Fe - Domingo" required>
                            </div>

                            <div class="col-12">
                                <label for="descripcion" class="form-label">Descripción o Notas <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="descripcion" name="descripcion" rows="3" placeholder="Breve resumen del mensaje..." required></textarea>
                            </div>

                            <div class="col-md-6">
                                <label for="url_youtube" class="form-label">Link de YouTube / Iframe <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="url_youtube" name="url_youtube" placeholder="https://youtube.com/..." required>
                                <div class="form-text mt-2"><i class="bi bi-info-circle"></i> Pega la URL directa o el código de inserción.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="predicador" class="form-label">Predicador</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control border-start-0 ps-0" id="predicador" name="predicador" placeholder="Nombre del predicador">
                                </div>
                            </div>
                            
                            <!-- Opcional: Miniatura si decides implementarlo visualmente mejor -->
                            <!-- <div class="col-12">
                                <label for="miniatura" class="form-label">URL Miniatura (Opcional)</label>
                                <input type="text" class="form-control" id="miniatura" name="miniatura" placeholder="https://...">
                            </div> -->

                            <div class="col-12 text-center mt-4">
                                <button type="submit" name="guardar" class="btn btn-primary-custom">
                                    <i class="bi bi-cloud-arrow-up me-2"></i>Publicar Predicación
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- List Section -->
        <div class="text-center mb-5">
            <h2 style="font-weight: 700; color: var(--dark); font-size: 1.8rem;">
                Biblioteca de Mensajes <span class="badge bg-light text-dark rounded-pill border fs-6 align-middle ms-2"><?php echo count($predicas); ?></span>
            </h2>
        </div>

        <?php if (empty($predicas)): ?>
            <div class="no-results glass-card text-center">
                <i class="bi bi-collection-play"></i>
                <h4>No hay predicaciones aún</h4>
                <p>Sé el primero en compartir un mensaje con la congregación.</p>
            </div>
        <?php else: ?>
            <div class="predica-grid">
                <?php foreach ($predicas as $predica): 
                    $videoId = getYoutubeVideoId($predica['url_youtube']);
                    $thumbnail = !empty($predica['miniatura']) ? $predica['miniatura'] : "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg";
                ?>
                    <div class="predica-card" data-bs-toggle="modal" data-bs-target="#videoModal<?php echo $predica['idpredica']; ?>">
                        <div class="predica-img-container">
                            <img src="<?php echo htmlspecialchars($thumbnail); ?>" 
                                 alt="<?php echo htmlspecialchars($predica['titulo']); ?>"
                                 onerror="this.src='https://via.placeholder.com/640x360/eee/999?text=Sin+Imagen'">
                            <div class="play-overlay">
                                <div class="play-icon">
                                    <i class="bi bi-play-fill"></i>
                                </div>
                            </div>
                        </div>
                        <div class="predica-content">
                            <h3 class="predica-title"><?php echo htmlspecialchars($predica['titulo']); ?></h3>
                            <p class="predica-desc"><?php echo htmlspecialchars($predica['descripcion']); ?></p>
                            <div class="predica-meta">
                                <?php if (!empty($predica['predicador'])): ?>
                                    <span class="predicador-badge"><i class="bi bi-mic me-1"></i><?php echo htmlspecialchars($predica['predicador']); ?></span>
                                <?php else: ?>
                                    <span></span>
                                <?php endif; ?>
                                <button class="btn btn-sm btn-link text-muted p-0" title="Editar" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editModal<?php echo $predica['idpredica']; ?>"
                                        onclick="event.stopPropagation();">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Video -->
                    <div class="modal fade" id="videoModal<?php echo $predica['idpredica']; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content bg-dark">
                                <div class="modal-header border-bottom-0">
                                    <h5 class="modal-title text-white"><?php echo htmlspecialchars($predica['titulo']); ?></h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-0">
                                    <div class="ratio ratio-16x9 video-container" data-video-id="<?php echo htmlspecialchars($videoId); ?>">
                                        <!-- Iframe injected via JS -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Edit (Preserved functionality) -->
                    <div class="modal fade" id="editModal<?php echo $predica['idpredica']; ?>" tabindex="-1" aria-hidden="true" onclick="event.stopPropagation();">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content rounded-4 border-0 shadow-lg">
                                <div class="modal-header border-bottom-0 pb-0">
                                    <h5 class="modal-title fw-bold text-primary">Editar Predicación</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="idpredica" value="<?php echo $predica['idpredica']; ?>">
                                        
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold text-uppercase text-muted">Título</label>
                                            <input type="text" class="form-control bg-light border-0" name="titulo" value="<?php echo htmlspecialchars($predica['titulo']); ?>" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold text-uppercase text-muted">Descripción</label>
                                            <textarea class="form-control bg-light border-0" name="descripcion" rows="3" required><?php echo htmlspecialchars($predica['descripcion']); ?></textarea>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold text-uppercase text-muted">URL YouTube</label>
                                            <input type="text" class="form-control bg-light border-0" name="url_youtube" value="<?php echo htmlspecialchars($predica['url_youtube']); ?>" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-bold text-uppercase text-muted">Predicador</label>
                                            <input type="text" class="form-control bg-light border-0" name="predicador" value="<?php echo htmlspecialchars($predica['predicador'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="modal-footer border-top-0 pt-0">
                                        <button type="button" class="btn btn-link text-decoration-none text-muted" data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" name="editar" class="btn btn-primary rounded-pill px-4">Guardar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Scripts -->
    <script>
        // Form Validation
        (function () {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms)
                .forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }
                        form.classList.add('was-validated')
                    }, false)
                })
        })()

        // Lazy Load Videos in Modal
        const videoModals = document.querySelectorAll('.modal');
        videoModals.forEach(modal => {
            modal.addEventListener('show.bs.modal', function (event) {
                // Check if it's a video modal
                const container = this.querySelector('.video-container');
                if (container) {
                    const videoId = container.getAttribute('data-video-id');
                    if (!container.querySelector('iframe')) {
                        const iframe = document.createElement('iframe');
                        iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0`;
                        iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
                        iframe.allowFullscreen = true;
                        container.appendChild(iframe);
                    }
                }
            });

            modal.addEventListener('hidden.bs.modal', function () {
                const container = this.querySelector('.video-container');
                if (container) {
                    container.innerHTML = ''; // Stop video when closed
                }
            });
        });
    </script>