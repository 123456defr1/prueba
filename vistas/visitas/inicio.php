<?php
include_once(__DIR__ . "/../../controladores/controlador_Evento.php");
include_once(__DIR__ . "/../../controladores/controlador_Escuelasabatica.php");

$controlador = new controlador_Evento();
$eventosRecientes = $controlador->listarEventosRecientes(6);

$controladorEscuela = new controlador_Escuelasabatica();
$todasEscuelas = $controladorEscuela->listarEscuelasSabatica();

$mesActual = date('n');
$anioActual = date('Y');
$trimestreActual = 'primer';
if ($mesActual >= 4 && $mesActual <= 6)
    $trimestreActual = 'segundo';
elseif ($mesActual >= 7 && $mesActual <= 9)
    $trimestreActual = 'tercer';
elseif ($mesActual >= 10)
    $trimestreActual = 'cuarto';

$escuelasActuales = array_filter($todasEscuelas, function ($e) use ($trimestreActual, $anioActual) {
    return $e['trimestre'] == $trimestreActual && $e['anio'] == $anioActual;
});

$escuelasPorTipo = ['general' => null, 'femenil' => null, 'juvenil' => null, 'infantil' => null];
foreach ($escuelasActuales as $e)
    $escuelasPorTipo[$e['tipo']] = $e;

$trimestresNombres = [
    'primer' => 'Primer Trimestre',
    'segundo' => 'Segundo Trimestre',
    'tercer' => 'Tercer Trimestre',
    'cuarto' => 'Cuarto Trimestre'
];
?>

<link rel="stylesheet" href="<?= BASE_URL ?>vistas/css/inicio.css?v=<?= time() ?>">
<html lang="es">
<!-- ==================== HERO &Uacute;NICO ==================== -->
<section class="hero-unique">
    <div class="hero-content-left">
        <div class="hero-badge">
            <i class="bi bi-star-fill"></i>
            Iglesia de Dios El Salvador
        </div>
        <h1 class="hero-title">
            Iglesia de Dios en
            <br>
            El Salvador
        </h1>
        <p class="hero-desc">
            Somos la Iglesia de Dios, fundada por nuestro Se&ntilde;or Jesucristo en el a&ntilde;o 26 de la Era Cristiana.
            Comisionando primeramente a 12 ap&oacute;stoles, a quienes se les encomienda la misi&oacute;n de predicar el evangelio
            a toda criatura, comenzando desde Jerusal&eacute;n, Judea, Samaria y hasta lo &uacute;ltimo de la tierra. Como
            organizaci&oacute;n cristiana nos esforzamos por mantener la observancia de los Mandamientos de nuestro Dios y
            el Testimonio de Jes&uacute;s, con una doctrina que se constituye en la columna y apoyo de la verdad.
        </p>
        <div class="hero-buttons">
            <a href="vistas/visitas/historia.php" class="btn-glow btn-primary-glow">
                <i class="bi bi-book-half me-2"></i>
                Nuestra Historia
            </a>
            <a href="vistas/visitas/gobierno.php" class="btn-glow btn-primary-glow">
                <i class="bi bi-book-half me-2"></i>
                Gobierno de la Iglesia
            </a>
            <a href="#eventos" class="btn-glow btn-secondary-glow">
                Ver Eventos
                <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>

    <div class="hero-visual">
        <div class="hero-image-container">
            <div class="blob-shape">
                <img src="vistas/Imagenes/ImagenPrincipal.jpg" alt="Iglesia">
            </div>
            <div class="floating-stats top-left">
                <div class="stat-bubble">
                    <span class="stat-number" data-target="<?= date('Y')  ?>">0</span>
                    <div class="stat-label">A&ntilde;os</div>
                </div>
            </div>
            <div class="floating-stats bottom-right">
                <div class="stat-bubble">
                    <span class="stat-number" data-target="<?= count($eventosRecientes) ?>">0</span>
                    <div class="stat-label">Eventos</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== VIDEO GOBIERNO ==================== -->
<section class="video-section container py-5" style="margin-top: 4rem; margin-bottom: 4rem;">
    <div class="text-center mb-4">
        <h2 class="section-title-unique text-primary-gradient">Gobierno de la Iglesia</h2>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="ratio ratio-16x9 rounded-4 shadow-lg overflow-hidden border border-white">
                <video controls class="w-100 h-100 object-fit-cover">
                    <source src="<?= BASE_URL ?>vistas/videos/gobierno ejecutivo.mp4" type="video/mp4">
                    Tu navegador no soporta el elemento de video.
                </video>
            </div>
        </div>
    </div>
</section>

<!-- ==================== DEPARTAMENTOS ==================== -->
<section class="dept-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title-unique text-primary-gradient">Nuestros Departamentos</h2>
            <p class="text-muted" style="max-width: 600px; margin: 0 auto;">
                Espacios dedicados para el crecimiento espiritual de cada miembro de la familia.
            </p>
        </div>
        
        <div class="row g-4">
            <!-- Juvenil -->
            <div class="col-12 col-md-4">
                <a href="juvenil" class="dept-card h-100 text-decoration-none text-dark">
                    <div class="dept-image-wrapper text-center p-3">
                        <img src="<?= BASE_URL ?>vistas/Imagenes/juventud.png" alt="Sociedad Juvenil" class="img-fluid dept-image">
                    </div>
                    <div class="dept-content p-4 d-flex flex-column flex-grow-1">
                        <h3>Departamento Juvenil</h3>
                        <p class="flex-grow-1">J&oacute;venes apasionados por Cristo, sirviendo con energ&iacute;a y devoci&oacute;n.</p>
                        <span class="dept-link mt-3">Visitar <i class="bi bi-arrow-right"></i></span>
                    </div>
                </a>
            </div>

            <!-- Femenil -->
            <div class="col-12 col-md-4">
                <a href="femenil" class="dept-card h-100 text-decoration-none text-dark">
                    <div class="dept-image-wrapper text-center p-3">
                        <img src="<?= BASE_URL ?>vistas/Imagenes/femenil.png" alt="Sociedad Femenil" class="img-fluid dept-image">
                    </div>
                    <div class="dept-content p-4 d-flex flex-column flex-grow-1">
                        <h3>Departamento Femenil</h3>
                        <p class="flex-grow-1">Mujeres virtuosas unidas en oraci&oacute;n y servicio a la obra de Dios.</p>
                        <span class="dept-link mt-3">Visitar <i class="bi bi-arrow-right"></i></span>
                    </div>
                </a>
            </div>

            <!-- Infantil -->
            <div class="col-12 col-md-4">
                <a href="infantil" class="dept-card h-100 text-decoration-none text-dark">
                    <div class="dept-image-wrapper text-center p-3">
                        <img src="<?= BASE_URL ?>vistas/Imagenes/infantil.jpg" alt="Sociedad Infantil" class="img-fluid dept-image">
                    </div>
                    <div class="dept-content p-4 d-flex flex-column flex-grow-1">
                        <h3>Departamento Infantil</h3>
                        <p class="flex-grow-1">Instruyendo al ni&ntilde;o en su camino con amor y ense&ntilde;anzas b&iacute;blicas.</p>
                        <span class="dept-link mt-3">Visitar <i class="bi bi-arrow-right"></i></span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ==================== MISI&Oacute;N/VISI&Oacute;N SPLIT ==================== -->


<section class="versiculo-del-dia">
    <div class="versiculo-container">
        <div class="versiculo-card">
            <div class="versiculo-icon">
                <i class="bi bi-book"></i>
            </div>
            <h2 class="versiculo-title">Vers&iacute;culo del D&iacute;a</h2>

            <?php
            // Cargar vers&iacute;culos desde archivo JSON
            $jsonPath = __DIR__ . '/../datos/versiculos.json';
            $versiculos = [];
            if (file_exists($jsonPath)) {
                $jsonContent = file_get_contents($jsonPath);
                $data = json_decode($jsonContent, true);
                if (is_array($data) && isset($data['versiculos'])) {
                    $versiculos = $data['versiculos'];
                }
            }
            if (empty($versiculos)) {
                $versiculos = [['ref' => 'Salmos 119:105', 'text' => 'Lámpara es a mis pies tu palabra, Y lumbrera a mi camino.']];
            }

            // Usar el d&iacute;a del a&ntilde;o para seleccionar un vers&iacute;culo diferente cada d&iacute;a
            $diaDelAnio = date('z'); // 0-365
            $indice = $diaDelAnio % count($versiculos);
            $versiculoDelDia = $versiculos[$indice];

            $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
            $mesActual = $meses[date('n') - 1];
            ?>

            <div class="versiculo-reference">
                <?= htmlspecialchars($versiculoDelDia['ref']) ?>
            </div>

            <div class="versiculo-text">
                <?= htmlspecialchars($versiculoDelDia['text']) ?>
            </div>

            <div class="versiculo-footer">
                <span class="versiculo-badge">
                    <i class="bi bi-calendar-heart"></i>
                    <?= date('d') ?> de
                    <?= $mesActual ?> de
                    <?= date('Y') ?>
                </span>
            </div>
        </div>
    </div>
</section>

<!-- ==================== ACCESOS R&Aacute;PIDOS ==================== -->
<section class="quick-section">
    <div class="quick-grid">
        <a href="Doctrina" class="quick-card">
            <div class="quick-icon-wrapper">
                <i class="bi bi-book-half"></i>
            </div>
            <h3 class="quick-title">Doctrina</h3>
            <p class="quick-desc">Fundamentos de nuestra fe</p>
        </a>

        <a href="HimnarioInspirado" class="quick-card">
            <div class="quick-icon-wrapper">
                <i class="bi bi-music-note-beamed"></i>
            </div>
            <h3 class="quick-title">Himnario</h3>
            <p class="quick-desc">Cantos de alabanza</p>
        </a>

        <a href="radio" class="quick-card">
            <div class="quick-icon-wrapper">
                <i class="bi bi-mic-fill"></i>
            </div>
            <h3 class="quick-title">Predicas</h3>
            <p class="quick-desc">Mensaje de la Palabra</p>
        </a>

        <a href="EscuelasSabaticas" class="quick-card">
            <div class="quick-icon-wrapper">
                <i class="bi bi-journal-text"></i>
            </div>
            <h3 class="quick-title">Escuelas</h3>
            <p class="quick-desc">Estudio trimestral</p>
        </a>
    </div>
</section>

<!-- ==================== EVENTOS BENTO ==================== -->
<section class="eventos-section" id="eventos">
    <h2 class="section-title-unique">Eventos Recientes</h2>
    <div class="bento-grid">
        <?php foreach (array_slice($eventosRecientes, 0, 6) as $i => $ev): 
            $fotoUrl = $ev['foto'];
            // Si ya es una ruta absoluta (empieza con / o http), usarla tal cual
            if (strpos($fotoUrl, '/') === 0 || strpos($fotoUrl, 'http') === 0) {
                // Ruta absoluta, usar tal cual
            } elseif (strpos($fotoUrl, 'vistas/') === 0) {
                // Ruta relativa desde la ra&iacute;z, agregar BASE_URL
                $fotoUrl = BASE_URL . $fotoUrl;
            } else {
                // Solo nombre de archivo, asumir que est&aacute; en galeria
                $fotoUrl = BASE_URL . 'vistas/Imagenes/galeria/' . $fotoUrl;
            }
        ?>
            <div class="bento-item">
                <img src="<?= htmlspecialchars($fotoUrl) ?>" class="bento-bg" alt="Evento">
                <div class="bento-overlay">
                    <span class="bento-category">
                        <?= $i === 0 ? 'ID Central' : ($i === 1 ? 'Distrito' : 'Nacional') ?>
                    </span>
                    <h3 class="bento-title">
                        <?= htmlspecialchars($ev['titulo']) ?>
                    </h3>
                    <div class="bento-date">
                        <i class="bi bi-calendar3 me-2"></i>
                        <?= date('d/m/Y', strtotime($ev['fecha'])) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ==================== ESCUELAS MODERNAS ==================== -->
<section class="escuelas-section">
    <div class="escuelas-header">
        <div class="escuelas-info">
            <h2>Escuelas Sab&aacute;ticas</h2>
            <div class="trim-badge">
                <i class="bi bi-calendar-check"></i>
                <?= $trimestresNombres[$trimestreActual] . ' ' . $anioActual ?>
            </div>
        </div>
        <a href="EscuelasSabaticas" class="btn-glow btn-primary-glow">
            Ver Todo
            <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>

    <div class="escuelas-grid">
        <?php
        $iconos = ['general' => 'people-fill', 'femenil' => 'person-hearts', 'juvenil' => 'lightning-fill', 'infantil' => 'balloon-heart-fill'];
        $nombres = ['general' => 'General', 'femenil' => 'Femenil', 'juvenil' => 'Juvenil', 'infantil' => 'Infantil'];
        $descs = ['general' => 'Para adultos', 'femenil' => 'Para mujeres', 'juvenil' => 'Para j&oacute;venes', 'infantil' => 'Para ni&ntilde;os'];

        foreach ($escuelasPorTipo as $tipo => $esc):
            $disponible = $esc && !empty($esc['archivo']);
            $pdfUrl = '#';
            if ($disponible) {
                $archivo = $esc['archivo'];
                if (strpos($archivo, 'vistas/EscuelasPDF/') === 0)
                    $pdfUrl = BASE_URL . '' . $archivo;
                elseif (strpos($archivo, 'EscuelasPDF/') === 0)
                    $pdfUrl = BASE_URL . 'vistas/' . $archivo;
                elseif (strpos($archivo, '/EscuelasPDF/') === 0)
                    $pdfUrl = BASE_URL . 'vistas' . $archivo;
                else
                    $pdfUrl = BASE_URL . 'vistas/EscuelasPDF/' . basename($archivo);
            }
            $clase = $disponible ? 'escuela-modern-card' : 'escuela-modern-card escuela-no-disponible';
            $currentIcon = $iconos[$tipo];
            if ($tipo === 'femenil' && !$disponible) {
                $currentIcon = 'flower1';
            }
            ?>
            <div class="<?= $clase ?>" <?= $disponible ? "onclick=\"window.open('$pdfUrl', '_blank')\"" : '' ?>>
                <?php if ($disponible): ?>
                    <canvas id="pdf-thumb-<?= $tipo ?>" class="pdf-thumbnail-canvas" style="width: 100%; height: 200px; object-fit: cover; border-radius: 10px; margin-bottom: 15px; display: none;"></canvas>
                    <div id="loading-<?= $tipo ?>" class="pdf-loading-placeholder" style="width: 100%; height: 200px; background: rgba(255,255,255,0.1); border-radius: 10px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center;">
                        <div class="spinner-border text-light" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const url = '<?= $pdfUrl ?>';
                            const canvasId = 'pdf-thumb-<?= $tipo ?>';
                            const loadingId = 'loading-<?= $tipo ?>';
                            
                            // Asynchronously load PDF
                            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.worker.min.js';
                            
                            const loadingTask = pdfjsLib.getDocument({
                                url: url,
                                cMapUrl: 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/cmaps/',
                                cMapPacked: true,
                                standardFontDataUrl: 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/standard_fonts/'
                            });
                            loadingTask.promise.then(function(pdf) {
                                // Fetch the first page
                                pdf.getPage(1).then(function(page) {
                                    const scale = 0.5;
                                    const viewport = page.getViewport({scale: scale});
                                    let canvas = document.getElementById(canvasId);
                                    
                                    if (canvas) {
                                        // CRITICAL FIX: Replace canvas to clear any stuck render states
                                        if (canvas.parentNode) {
                                            const newCanvas = canvas.cloneNode(true);
                                            canvas.parentNode.replaceChild(newCanvas, canvas);
                                            canvas = newCanvas;
                                        }

                                        const context = canvas.getContext('2d');
                                        
                                        canvas.height = viewport.height;
                                        canvas.width = viewport.width;
                                        
                                        const renderContext = {
                                            canvasContext: context,
                                            viewport: viewport
                                        };
                                        const renderTask = page.render(renderContext);
                                        
                                        renderTask.promise.then(function() {
                                            const loadingEl = document.getElementById(loadingId);
                                            if (loadingEl) loadingEl.style.display = 'none';
                                            if (canvas) canvas.style.display = 'block';
                                        });
                                    }
                                });
                            }, function (reason) {
                                // PDF loading error
                                console.error(reason);
                                const loadingEl = document.getElementById(loadingId);
                                if (loadingEl) {
                                    loadingEl.innerHTML = '<i class="bi bi-file-earmark-pdf fs-1 text-white-50"></i>';
                                }
                            });
                        });
                    </script>
                <?php else: ?>
                    <div class="escuela-icon-modern">
                        <i class="bi bi-<?= $currentIcon ?>"></i>
                    </div>
                <?php endif; ?>
                
                <h3 class="escuela-name-modern"><?= $nombres[$tipo] ?></h3>
                <p class="escuela-desc-modern"><?= $descs[$tipo] ?></p>
                <?php if ($disponible): ?>
                    <span class="badge-disponible">
                        <i class="bi bi-check-circle me-1"></i>Disponible
                    </span>
                <?php else: ?>
                    <span style="color: rgba(255,255,255,0.4);">
                        <i class="bi bi-clock me-1"></i>Pr&oacute;ximamente
                    </span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>



<!-- ==================== FORO COMUNITARIO (DISQUS) ==================== -->
<section class="community-section container py-5" id="comunidad">
    <div class="text-center mb-5">
        <h2 class="section-title-unique text-primary-gradient">Foro Comunitario</h2>
        <p class="text-muted lead">
            Un espacio para compartir dudas, preguntas y comentarios b&iacute;blicos. 
            <br>
            &iexcl;Participa en nuestra comunidad digital!
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="community-card p-4 bg-white rounded-4 shadow-sm border border-light">
                
<?php
    $archivoComentarios = __DIR__ . '/../datos/comentarios.json';
    $mensajeError = '';
    $mensajeExito = '';

    // Funci&oacute;n auxiliar para guardar
    function guardarComentarios($data, $archivo) {
        file_put_contents($archivo, json_encode($data, JSON_PRETTY_PRINT));
    }

    // Procesar acciones (POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        // 1. NUEVO COMENTARIO
        if (isset($_POST['btn_comentar'])) {
            $nombre = strip_tags(trim($_POST['nombre']));
            $email = strip_tags(trim($_POST['email']));
            $mensaje = strip_tags(trim($_POST['mensaje']));

            if (!empty($nombre) && !empty($mensaje) && !empty($email)) {
                $comentarios = file_exists($archivoComentarios) ? json_decode(file_get_contents($archivoComentarios), true) : [];
                
                $nuevoComentario = [
                    'id' => uniqid(), // ID &uacute;nico
                    'nombre' => $nombre,
                    'email' => $email,
                    'gravatar_hash' => md5(strtolower(trim($email))),
                    'fecha' => date('Y-m-d H:i'),
                    'mensaje' => $mensaje,
                    'respuestas' => [] 
                ];

                array_unshift($comentarios, $nuevoComentario);
                $comentarios = array_slice($comentarios, 0, 50); // Limitar a 50
                guardarComentarios($comentarios, $archivoComentarios);
                
                $_SESSION['mensaje_exito'] = "&iexcl;Comentario publicado correctamente!";
                header("Location: " . $_SERVER['PHP_SELF'] . "#comunidad");
                exit();
            } else {
                $_SESSION['mensaje_error'] = "Por favor completa todos los campos.";
            }
        }

        // 2. RESPONDER COMENTARIO (P&Uacute;BLICO)
        if (isset($_POST['action']) && $_POST['action'] === 'responder') {
            $idPadre = $_POST['id_padre'];
            $nombreRespuesta = isset($_POST['nombre_respuesta']) ? strip_tags(trim($_POST['nombre_respuesta'])) : '';
            $emailRespuesta = isset($_POST['email_respuesta']) ? strip_tags(trim($_POST['email_respuesta'])) : ''; // Email respuesta
            $respuestaTexto = strip_tags(trim($_POST['respuesta']));
            
            if (!empty($respuestaTexto) && !empty($nombreRespuesta) && !empty($emailRespuesta)) {
                $comentarios = file_exists($archivoComentarios) ? json_decode(file_get_contents($archivoComentarios), true) : [];
                
                $encontrado = false;
                foreach ($comentarios as &$c) {
                    if (isset($c['id']) && $c['id'] === $idPadre) {
                        if (!isset($c['respuestas'])) {
                            $c['respuestas'] = [];
                        }
                        $c['respuestas'][] = [
                            'id' => uniqid(),
                            'nombre' => $nombreRespuesta,
                            'email' => $emailRespuesta, // Guardamos email
                            'gravatar_hash' => md5(strtolower(trim($emailRespuesta))),
                            'fecha' => date('Y-m-d H:i'),
                            'mensaje' => $respuestaTexto,
                            'es_admin' => false
                        ];
                        $encontrado = true;
                        break;
                    }
                }
                
                if ($encontrado) {
                    guardarComentarios($comentarios, $archivoComentarios);
                    $_SESSION['mensaje_exito'] = "Respuesta enviada.";
                    header("Location: " . $_SERVER['PHP_SELF'] . "#comunidad");
                    exit();
                } else {
                    $_SESSION['mensaje_error'] = "No se encontr&oacute; el comentario original.";
                }
            } else {
                 $_SESSION['mensaje_error'] = "Debes escribir tu nombre, correo y el mensaje para responder.";
            }
        }
    }

    // Leer comentarios
    $listaComentarios = [];
    if (file_exists($archivoComentarios)) {
        $dec_comentarios = json_decode(file_get_contents($archivoComentarios), true);
        if (is_array($dec_comentarios)) {
            $listaComentarios = $dec_comentarios;
        }
    }
    
    // MIGRACI&Oacute;N AUTOM&Aacute;TICA DE IDs faltantes
    $cambios = false;
    foreach ($listaComentarios as &$c) {
        if (!isset($c['id'])) {
            $c['id'] = uniqid();
            $cambios = true;
        }
    }
    unset($c); // Romper referencia
    
    if ($cambios) {
        guardarComentarios($listaComentarios, $archivoComentarios);
    }
?>

            <div class="community-card p-4 bg-white rounded-4 shadow-sm border border-light">
                
                <!-- Formulario -->
                <div class="mb-5">
                    <h4 class="mb-3">Dejar un comentario</h4>
                    
                    <?php 
                    if (isset($_SESSION['mensaje_exito'])) {
                        echo '<div class="alert alert-success">' . $_SESSION['mensaje_exito'] . '</div>';
                        unset($_SESSION['mensaje_exito']);
                    }
                    if (isset($_SESSION['mensaje_error'])) {
                        echo '<div class="alert alert-danger">' . $_SESSION['mensaje_error'] . '</div>';
                        unset($_SESSION['mensaje_error']);
                    }
                    if ($mensajeExito) echo '<div class="alert alert-success">' . $mensajeExito . '</div>'; // Fallback
                    if ($mensajeError) echo '<div class="alert alert-danger">' . $mensajeError . '</div>'; // Fallback
                    ?>

                    <form method="POST" action="#comunidad">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tu Nombre:</label>
                                <input type="text" name="nombre" class="form-control" placeholder="Escribe tu nombre..." required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tu Correo Electr&oacute;nico (No ser&aacute; visible):</label>
                                <input type="email" name="email" class="form-control" placeholder="nombre@ejemplo.com" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tu Mensaje o Pregunta:</label>
                            <textarea name="mensaje" class="form-control" rows="3" placeholder="Escribe aqu&iacute;..." required></textarea>
                        </div>
                        <button type="submit" name="btn_comentar" class="btn btn-primary w-100" style="background: var(--primary); border: none;">
                            <i class="bi bi-send-fill me-2"></i> Publicar Comentario
                        </button>
                    </form>
                </div>

                <!-- Lista de Comentarios -->
                <h4 class="mb-4"><i class="bi bi-chat-square-text-fill text-warning me-2"></i>Comentarios Recientes</h4>
                <div class="comments-list">
                    <?php if (empty($listaComentarios)): ?>
                        <p class="text-muted text-center py-3">S&eacute; el primero en comentar.</p>
                    <?php else: ?>
                        <?php foreach($listaComentarios as $c): 
                            $hash = isset($c['gravatar_hash']) ? $c['gravatar_hash'] : md5(strtolower(trim($c['email'] ?? '')));
                            $avatarUrl = "https://www.gravatar.com/avatar/$hash?s=50&d=mp";
                            $comentarioID = $c['id']; // ID garantizado por migraci&oacute;n
                        ?>
                            <div class="comment-item p-3 mb-3 rounded-3" style="background: #f8f9fa; border-left: 4px solid var(--gold);">
                                <div class="d-flex align-items-start gap-3">
                                    <img src="<?= $avatarUrl ?>" alt="Avatar" class="rounded-circle" width="50" height="50">
                                    <div class="w-100">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <h5 class="mb-0 fw-bold text-dark"><?= htmlspecialchars($c['nombre']) ?></h5>
                                            <div class="d-flex align-items-center gap-2">
                                                <small class="text-muted" style="font-size: 0.8rem;">
                                                    <?= date('d/m/Y h:i A', strtotime($c['fecha'])) ?>
                                                </small>
                                            </div>
                                        </div>
                                        <p class="mb-2 text-secondary"><?= nl2br(htmlspecialchars($c['mensaje'])) ?></p>

                                        <!-- Respuestas -->
                                        <?php if (!empty($c['respuestas'])): ?>
                                            <div class="ms-4 mt-2 p-2 bg-white rounded border-start border-3 border-secondary">
                                                <?php foreach ($c['respuestas'] as $r): 
                                                     $esAdminReply = isset($r['es_admin']) && $r['es_admin'];
                                                     $claseTitulo = $esAdminReply ? 'text-danger' : 'text-dark';
                                                     $icono = $esAdminReply ? '<i class="bi bi-shield-check"></i>' : '<i class="bi bi-arrow-return-right"></i>';
                                                     
                                                     // Avatar respuesta
                                                     $hashR = isset($r['gravatar_hash']) ? $r['gravatar_hash'] : md5(strtolower(trim($r['email'] ?? '')));
                                                     $avatarUrlR = "https://www.gravatar.com/avatar/$hashR?s=30&d=mp";
                                                ?>
                                                    <div class="d-flex gap-2 mb-2 align-items-start">
                                                        <img src="<?= $avatarUrlR ?>" alt="Avatar" class="rounded-circle" width="30" height="30">
                                                        <div>
                                                            <div class="mb-0">
                                                                <strong class="<?= $claseTitulo ?>"><?= $icono ?> <?= htmlspecialchars($r['nombre']) ?>:</strong>
                                                                <span class="text-muted"><?= htmlspecialchars($r['mensaje']) ?></span>
                                                            </div>
                                                            <small class="text-muted" style="font-size: 0.7rem;"><?= date('d/m/Y H:i', strtotime($r['fecha'])) ?></small>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>

                                        <!-- Bot&oacute;n Responder (P&Uacute;BLICO) -->
                                        <button class="btn btn-sm btn-link text-decoration-none p-0 mt-1" type="button" data-bs-toggle="collapse" data-bs-target="#reply-<?= $comentarioID ?>">
                                            <i class="bi bi-reply"></i> Responder
                                        </button>
                                        <div class="collapse mt-2" id="reply-<?= $comentarioID ?>">
                                            <form method="POST" action="#comunidad" class="p-3 bg-light rounded border">
                                                <input type="hidden" name="action" value="responder">
                                                <input type="hidden" name="id_padre" value="<?= $comentarioID ?>">
                                                <div class="row g-2 mb-2">
                                                    <div class="col-md-6">
                                                        <input type="text" name="nombre_respuesta" class="form-control form-control-sm" placeholder="Tu nombre..." required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="email" name="email_respuesta" class="form-control form-control-sm" placeholder="Tu correo (privado)..." required>
                                                    </div>
                                                </div>
                                                <div class="input-group">
                                                    <input type="text" name="respuesta" class="form-control form-control-sm" placeholder="Escribe tu respuesta..." required>
                                                    <button class="btn btn-sm btn-primary" type="submit">Enviar</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

            </div>
            <div class="text-center mt-3">
                <small class="text-muted">
                    <i class="bi bi-shield-check"></i> Comentarios moderados por la administraci&oacute;n.
                </small>
            </div>
        </div>
    </div>
</section>

<section class="mision-vision-split">
    <div class="mision-side">
        <div class="mv-icon">🎯</div>
        <h3 class="mv-title">Nuestra Misi&oacute;n</h3>
        <p class="mv-text">
            Ense&ntilde;ar la doctrina que practicaron los ap&oacute;stoles de Jesucristo en Jerusalem, observando orden y
            decencia, todo basado en las Sagradas Escrituras, con el fin de librar al hombre de pecado para que, con
            fe en Cristo Jes&uacute;s, pueda ser &uacute;til a la humanidad y finalmente obtener la vida eterna.
        </p>
    </div>
    <div class="vision-side" style="color: #FFD700;">
        <div class="mv-icon">👁️</div>
        <h3 class="mv-title" style="color: #FFD700;">Nuestra Visi&oacute;n</h3>
        <p class="mv-text">
            Ser la Iglesia pura y sin mancha que saldr&aacute; al encuentro del Se&ntilde;or Jesucristo en su Segunda Venida, con
            el fin de vivir mil a&ntilde;os con &eacute;l, y despu&eacute;s una eternidad con el Padre Celestial.
        </p>
    </div>
</section>

<!-- ==================== CONTADOR DE VISITAS ==================== -->
<!-- ==================== CONTADOR DE VISITAS MEJORADO ==================== -->
<?php
    // Ruta al archivo JSON de estad&iacute;sticas
    $archivoStats = __DIR__ . '/../datos/stats.json';
    $fechaHoy = date('Y-m-d');
    
    // Estructura por defecto
    $stats = [
        'total' => 1024,
        'hoy' => [
            'fecha' => $fechaHoy,
            'cantidad' => 0
        ]
    ];

    if (file_exists($archivoStats)) {
        $contenido = file_get_contents($archivoStats);
        $data = json_decode($contenido, true);
        if ($data) {
            $stats = $data;
        }
    }

    // Actualizar conteos
    $stats['total']++;

    // Verificar si cambi&oacute; el d&iacute;a
    if ($stats['hoy']['fecha'] !== $fechaHoy) {
        $stats['hoy']['fecha'] = $fechaHoy;
        $stats['hoy']['cantidad'] = 1;
    } else {
        $stats['hoy']['cantidad']++;
    }

    // Guardar
    file_put_contents($archivoStats, json_encode($stats));
?>
<section class="visitor-counter py-4 bg-dark text-white" style="border-top: 1px solid rgba(255,255,255,0.1);">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <p class="mb-0" style="font-size: 1.1rem;">
                    <i class="bi bi-people-fill text-warning me-2"></i>
                    Visitas Totales: 
                    <span class="badge bg-warning text-dark fs-6 ms-2 rounded-pill">
                        <?= number_format($stats['total']) ?>
                    </span>
                </p>
            </div>
            <div class="col-md-6">
                <p class="mb-0" style="font-size: 1.1rem;">
                    <i class="bi bi-calendar-check text-info me-2"></i>
                    Visitas Hoy: 
                    <span class="badge bg-info text-dark fs-6 ms-2 rounded-pill">
                        <?= number_format($stats['hoy']['cantidad']) ?>
                    </span>
                </p>
            </div>
        </div>
    </div>
</section>

<script src="<?= BASE_URL ?>vistas/js/inicio.js"></script>