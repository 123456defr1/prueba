<?php
/**
 * Vista gen&eacute;rica para departamentos
 * Se usa para Juvenil, Femenil e Infantil
 * El tipo se obtiene desde GET parameter 'tipo'
 */

require_once(__DIR__ . "/../../controladores/ControladorDepartamento.php");

// Obtener tipo de departamento desde URL
$tipo = isset($_GET['tipo']) ? strtolower($_GET['tipo']) : '';

// Inicializar controlador
$controlador = new ControladorDepartamento();

// Validar acceso
if (!$controlador->validarAcceso($tipo)) {
    header("Location: ../../index.php");
    exit();
}

// Obtener datos del departamento
$datos = $controlador->obtenerDatosDepartamento($tipo);
if (!$datos) {
    header("Location: ../../index.php");
    exit();
}

// Extraer datos
$departamento = $datos['departamento'];
$escuelas = $datos['escuelas'];
$actividades = $datos['actividades'];
$estadisticas = $datos['estadisticas'];
$fotos = $datos['fotos'] ?? [];

// Incluir header (This outputs DOCTYPE, HTML, HEAD content, and starts BODY via NAV)
include_once(__DIR__ . "/header.php");
?>

<!-- ==================== DEPARTMENT ASSETS ==================== -->
<!-- Injected after header.php; these will be rendered in the body but browsers handle this. -->

<!-- Fonts Specific to Theme -->
<?php if ($tipo === 'infantil'): ?>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<?php elseif ($tipo === 'juvenil'): ?>
    <link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&family=Anton&family=Urbanist:wght@400;700;900&display=swap" rel="stylesheet">
<?php elseif ($tipo === 'femenil'): ?>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Great+Vibes&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
<?php endif; ?>

<!-- Custom Department CSS -->
<link href="<?= BASE_URL ?>vistas/css/departamento.css?v=<?= time() ?>" rel="stylesheet">

<style>
    /* Dynamic Colors injected here */
    :root {
        --dept-primary: <?= $departamento['color_primario'] ?>;
        --dept-secondary: <?= $departamento['color_secundario'] ?>;
        --dept-accent: <?= $departamento['color_acento'] ?>;
    }
</style>

<!-- JS to apply theme class to body immediately -->
<script>
    document.body.classList.add('theme-<?= $tipo ?>');
</script>

<!-- ==================== CONTENIDO ==================== -->

<!-- FEMENIL: DISE&Ntilde;O "PURA GRACIA" -->
<?php if ($tipo === 'femenil'): ?>

    <!-- FONDO DE TEXTURA DE PAPEL -->
    <div class="paper-texture"></div>

    <!-- 1. HERO: LA INVITACI&Oacute;N -->
    <div class="hero-floral d-flex align-items-center justify-content-center position-relative overflow-hidden">
        <!-- SVG Decorativo Izquierda -->
        <svg class="floral-deco floral-left" viewBox="0 0 200 400" xmlns="http://www.w3.org/2000/svg">
            <path class="draw-flower" d="M100,400 Q50,200 100,100" fill="none" stroke-width="1.5"/>
            <path class="draw-flower flower-bloom" d="M100,100 Q150,50 100,0 M100,100 Q50,150 20,100 M100,100 Q150,150 180,100" fill="none" stroke-width="2"/>
        </svg>

        <div class="text-center z-2 p-5 position-relative hero-content-box">
            <span class="d-block mb-3 text-terracotta tracking-widest text-uppercase small fw-bold">Departamento Femenil</span>
            <h1 class="display-1 mb-4 editorial-font">Jard&iacute;n de Gracia</h1>
            <div class="floral-divider mx-auto my-4">
                <i class="bi bi-flower1 fs-3 text-rose"></i>
            </div>
            <p class="lead serif-font fst-italic text-muted mb-5">
                "Fuerza y dignidad son su vestidura,<br>y sonr&iacute;e al futuro."
            </p>
            <a href="#manantial" class="btn btn-outline-gold rounded-0 px-5 py-3 tracking-widest text-uppercase small">Entrar al Jard&iacute;n</a>
        </div>

        <!-- SVG Decorativo Derecha -->
        <svg class="floral-deco floral-right" viewBox="0 0 200 400" xmlns="http://www.w3.org/2000/svg">
            <path class="draw-flower delay-1" d="M100,400 Q150,200 100,150" fill="none" stroke-width="1.5"/>
            <path class="draw-flower flower-bloom delay-1" d="M100,150 Q50,100 100,50 M100,50 Q150,0 100,150 M100,150 Q50,200 20,150" fill="none" stroke-width="2"/>
        </svg>
    </div>

    <!-- 2. MANANTIAL DE &Aacute;NIMO -->
    <section class="py-5 bg-ivory position-relative" id="manantial">
        <div class="container py-5">
            <div class="postcard mx-auto p-5 shadow-sm position-relative bg-white" id="promesa-card" style="border-top: 5px solid var(--femenil-terracotta);">
                <div class="stamp position-absolute top-0 end-0 m-4 border border-2 border-danger p-2 opacity-50">
                    <i class="bi bi-heart-fill text-rose"></i>
                </div>
                
                <div class="row align-items-center">
                    <div class="col-md-8 border-end pe-5" style="border-color: var(--femenil-rose) !important;">
                        <small class="text-muted text-uppercase tracking-widest mb-3 d-block">Mensaje para ti</small>
                        <h3 id="promesa-texto" class="serif-font display-6 mb-4 text-dark fst-italic">
                            "Jehov&aacute; te pastorear&aacute; siempre, y en las sequ&iacute;as saciar&aacute; tu alma."
                        </h3>
                        <p id="promesa-cita" class="text-end text-sage fw-bold font-monospace mt-3">- Isa&iacute;as 58:11</p>
                    </div>
                    <div class="col-md-4 ps-md-5 text-center mt-4 mt-md-0">
                        <button onclick="nuevaPromesa()" class="btn btn-link text-decoration-none text-dark p-0">
                            <div class="stamp-btn border rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; border-color: var(--femenil-rose-deep) !important;">
                                <i class="bi bi-arrow-clockwise fs-2 text-terracotta"></i>
                            </div>
                            <span class="small text-uppercase tracking-widest text-rose">Nueva Palabra</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. VIRTUDES -->
    <section class="py-5 bg-white position-relative overflow-hidden">
        <div class="container py-5">
            <!-- Valent&iacute;a -->
            <div class="row align-items-center mb-5 pb-5">
                <div class="col-md-5 offset-md-1 order-md-1 order-2">
                    <span class="display-1 opacity-25 position-absolute mt-n5 ms-n4 serif-font text-sage">01</span>
                    <h2 class="display-4 serif-font mb-4 position-relative text-terracotta">Valent&iacute;a</h2>
                    <p class="text-muted lead mb-4 font-light">Como Ester, que no temi&oacute; al destino. La valent&iacute;a no es rugir, es la voz suave que dice "si perezco, que perezca" por una causa mayor.</p>
                    <div class="line-gold w-25" style="background: var(--femenil-sage);"></div>
                </div>
                <div class="col-md-5 order-md-2 order-1 text-center mb-4 mb-md-0">
                    <svg viewBox="0 0 300 300" class="floral-svg mx-auto" style="max-width: 250px;">
                        <circle cx="150" cy="150" r="100" fill="#fdfbf7"/>
                        <path class="draw-flower flower-bloom" d="M150,250 C100,200 100,100 150,50 C200,100 200,200 150,250 Z" stroke-width="1.5" fill="none"/>
                        <path class="draw-flower delay-1" d="M150,150 L100,100 M150,150 L200,100" stroke-width="1" fill="none"/>
                    </svg>
                </div>
            </div>
            <!-- Fe -->
            <div class="row align-items-center mb-5 pb-5">
                <div class="col-md-5 offset-md-1 order-1 text-center mb-4 mb-md-0">
                    <svg viewBox="0 0 300 300" class="floral-svg mx-auto" style="max-width: 250px;">
                         <circle cx="150" cy="150" r="100" fill="#fff0f3"/>
                        <path class="draw-flower flower-bloom delay-2" d="M150,250 Q100,150 150,50 Q200,150 150,250" stroke-width="1.5" fill="none"/>
                        <path class="draw-flower delay-2" d="M150,150 Q100,150 80,100 M150,150 Q200,150 220,100" stroke-width="1" fill="none"/>
                    </svg>
                </div>
                <div class="col-md-5 order-2">
                    <span class="display-1 opacity-25 position-absolute mt-n5 ms-n4 serif-font text-rose">02</span>
                    <h2 class="display-4 serif-font mb-4 position-relative text-rose">Fe</h2>
                    <p class="text-muted lead mb-4 font-light">Como Ana, que sembr&oacute; l&aacute;grimas y cosech&oacute; risas. La fe es la certeza de lo que se espera, la convicci&oacute;n de lo que no se ve.</p>
                    <div class="line-gold w-25" style="background: var(--femenil-rose-deep);"></div>
                </div>
            </div>
            <!-- Amor -->
            <div class="row align-items-center">
                <div class="col-md-5 offset-md-1 order-md-1 order-2">
                    <span class="display-1 opacity-25 position-absolute mt-n5 ms-n4 serif-font text-terracotta">03</span>
                    <h2 class="display-4 serif-font mb-4 position-relative text-gold">Amor</h2>
                    <p class="text-muted lead mb-4 font-light">Como Rut, lealtad inquebrantable. El amor es el v&iacute;nculo perfecto que une lo que estaba roto y sana lo que estaba herido.</p>
                    <div class="line-gold w-25"></div>
                </div>
                <div class="col-md-5 order-md-2 order-1 text-center mb-4 mb-md-0">
                     <svg viewBox="0 0 300 300" class="floral-svg mx-auto" style="max-width: 250px;">
                         <circle cx="150" cy="150" r="100" fill="#fff9eb"/>
                        <path class="draw-flower flower-bloom delay-3" d="M150,250 C100,200 50,100 150,80 C250,100 200,200 150,250" stroke-width="1.5" fill="none"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Historias -->
    <section class="py-5 bg-soft-rose position-relative overflow-hidden" id="historias">
        <div class="container py-5">
            <div class="text-center mb-5">
                <i class="bi bi-stars fs-1 text-gold mb-3"></i>
                <h2 class="display-4 serif-font text-terracotta">Historias Inspiradoras</h2>
                <div class="floral-divider mx-auto my-3 w-50"></div>
                <p class="text-muted fst-italic">Testimonios que edifican nuestra fe</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="bg-white p-4 h-100 text-center" style="border: 1px solid #f0f0f0;">
                        <h4 class="serif-font text-rose mb-3">Valent&iacute;a con Prop&oacute;sito</h4>
                        <p class="text-secondary small mb-4 font-light">
                            "Si perezco, que perezca." Ester demostr&oacute; que la verdadera belleza reside en el coraje.
                        </p>
                        <h6 class="mb-0 text-dark small fw-bold">Reina Ester</h6>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="bg-white p-4 h-100 text-center" style="border-top: 3px solid var(--femenil-gold);">
                        <h4 class="serif-font text-rose mb-3">La Fuerza de la Oraci&oacute;n</h4>
                        <p class="text-secondary small mb-4 font-light">
                            Ana transform&oacute; su amargura en bendici&oacute;n a trav&eacute;s de la oraci&oacute;n perseverante.
                        </p>
                        <h6 class="mb-0 text-dark small fw-bold">Ana</h6>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="bg-white p-4 h-100 text-center">
                        <h4 class="serif-font text-rose mb-3">Lealtad Inquebrantable</h4>
                        <p class="text-secondary small mb-4 font-light">
                            "Tu pueblo ser&aacute; mi pueblo." Rut, ejemplo de amor y fidelidad.
                        </p>
                        <h6 class="mb-0 text-dark small fw-bold">Rut</h6>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <a href="historias_biblicas.php" class="btn-outline-gold rounded-0 px-4 py-2 small tracking-widest text-uppercase text-decoration-none">Leer m&aacute;s historias</a>
            </div>
        </div>
    </section>

    <!-- 5. Galer&iacute;a (Femenil) -->
    <?php if (!empty($actividades)): ?>
    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="display-5 serif-font text-dark">Galer&iacute;a de Vida</h2>
            </div>
            <div class="row g-4">
                <?php foreach ($actividades as $actividad): ?>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm hover-lift" style="border-radius: 20px; overflow: hidden;">
                            <div class="position-relative" style="height: 200px; background-color: var(--femenil-rose-deep);">
                                <?php if (!empty($actividad['foto_url'])): ?>
                                    <img src="<?= htmlspecialchars($actividad['foto_url']) ?>" class="w-100 h-100 object-fit-cover" alt="<?= htmlspecialchars($actividad['titulo']) ?>">
                                <?php else: ?>
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-soft-rose">
                                        <i class="<?= $actividad['icono'] ?> display-1 text-white opacity-50"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-body p-4 text-center">
                                <h5 class="card-title serif-font text-terracotta mb-2"><?= htmlspecialchars($actividad['titulo']) ?></h5>
                                <p class="card-text small text-muted"><?= htmlspecialchars($actividad['descripcion']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- 6. Footer Floral -->
    <section class="py-5 bg-ivory text-center">
        <div class="container py-5">
            <h3 class="serif-font mb-5 text-rose">Comunidad & Crecimiento</h3>
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <a href="https://www.facebook.com/dfnid/" target="_blank" class="text-decoration-none">
                        <div class="border p-4 bg-white hover-lift" style="border-color: var(--femenil-terracotta) !important;">
                            <i class="bi bi-facebook fs-3 mb-3 text-terracotta"></i>
                            <h5 class="serif-font text-dark">pagina de Facebook</h5>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php else: ?>
    <!-- JUVENIL / INFANTIL VIEWS -->
    
    <!-- Hero Moderno -->
    <div class="hero-section">
        <div class="hero-pattern"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <span class="hero-badge"><?= htmlspecialchars($tipo) ?></span>
                    <h1 class="hero-title"><?= htmlspecialchars($departamento['nombre']) ?></h1>
                    <p class="hero-description"><?= htmlspecialchars($departamento['descripcion']) ?></p>
                    <div class="d-flex gap-3 justify-content-lg-start justify-content-center">
                        <a href="#actividades" class="btn btn-light rounded-pill px-4 py-3 fw-bold shadow">Ver Actividades</a>
                        
                    </div>
                </div>
                <div class="col-lg-6 hero-visual">
                    <div class="blob-shape"></div>
                    <i class="<?= $departamento['icono'] ?> hero-icon-3d"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container px-4">
        <div class="info-card">
            <h3><i class="bi bi-quote me-2"></i>Nuestra Visi&oacute;n</h3>
            <p class="lead mb-0"><?= htmlspecialchars($departamento['descripcion_larga']) ?></p>
        </div>
    </div>
<?php endif; ?>

<!-- JUVENIL: Event & Social -->
<?php if ($tipo === 'juvenil'): ?>
    <?php
        $proxEvento = null;
        $now = date('Y-m-d H:i:s');
        $futuros = array_filter($actividades, function($a) use ($now) {
            return !empty($a['fecha_iso']) && !empty($a['hora_iso']) && ($a['fecha_iso'] . ' ' . $a['hora_iso']) > $now;
        });
        usort($futuros, function($a, $b) {
            return strcmp($a['fecha_iso'] . ' ' . $a['hora_iso'], $b['fecha_iso'] . ' ' . $b['hora_iso']);
        });
        $proxEvento = !empty($futuros) ? reset($futuros) : null;
        $proxEventoStr = $proxEvento ? $proxEvento['fecha_iso'] . 'T' . $proxEvento['hora_iso'] : '';
    ?>
    <section class="py-5 position-relative overflow-hidden" style="background: #111;">
        <div class="container text-center position-relative z-2">
            <h2 class="section-title text-center mb-5">PR&Oacute;XIMO EVENTO</h2>
            <div id="countdown-timer" class="d-flex flex-wrap justify-content-center mb-5" data-event-date="<?= $proxEventoStr ?>">
                <div class="countdown-box my-3"><div id="days" class="countdown-number">00</div><div class="countdown-label">D&iacute;as</div></div>
                <div class="countdown-box my-3"><div id="hours" class="countdown-number">00</div><div class="countdown-label">Horas</div></div>
                <div class="countdown-box my-3"><div id="minutes" class="countdown-number">00</div><div class="countdown-label">Min</div></div>
                <div class="countdown-box my-3"><div id="seconds" class="countdown-number">00</div><div class="countdown-label">Seg</div></div>
            </div>
            <h3 class="h4 text-white mb-3" style="font-family: 'Anton'; letter-spacing: 1px;">S&Iacute;GUENOS EN REDES</h3>
            <div class="d-flex justify-content-center gap-3">
                <a href="https://www.facebook.com/JovenID" target="_blank" class="social-btn"><i class="bi bi-facebook"></i></a>
                <a href="https://www.instagram.com/juventud_id_2026/" target="_blank" class="social-btn"><i class="bi bi-instagram"></i></a>
                <a href="https://www.tiktok.com/@juventud_id" target="_blank" class="social-btn"><i class="bi bi-tiktok"></i></a>
                <a href="https://www.youtube.com/@JuventudID" target="_blank" class="social-btn"><i class="bi bi-youtube"></i></a>
            </div>
        </div>
        <div style="position:absolute; top:0; left:0; width:100%; height:100%; background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI1MCIgaGVpZ2h0PSI1MCI+CjxyZWN0IHdpZHRoPSI1MCIgaGVpZ2h0PSI1MCIgZmlsbD0iIzIyMiIvPgo8Y2lyY2xlIGN4PSIyNSIgY3k9IjI1IiByPSIxIiBmaWxsPSIjMzMzIi8+Cjwvc3ZnPg=='); opacity: 0.1;"></div>
    </section>
<?php endif; ?>

<!-- INFANTIL: Games -->
<?php if ($tipo === 'infantil'): ?>


    
    <div class="theme-switcher-container">
        <div class="theme-btn" style="background: #38bdf8;" onclick="changeTheme('#38bdf8', '#0ea5e9', '#dbeafe', this)"></div>
        <div class="theme-btn" style="background: #f472b6;" onclick="changeTheme('#f472b6', '#db2777', '#fce7f3', this)"></div>
        <div class="theme-btn" style="background: #a78bfa;" onclick="changeTheme('#a78bfa', '#7c3aed', '#ede9fe', this)"></div>
        <div class="theme-btn" style="background: #4ade80;" onclick="changeTheme('#4ade80', '#16a34a', '#d1fae5', this)"></div>
        <div class="theme-btn" style="background: #fbbf24;" onclick="changeTheme('#fbbf24', '#d97706', '#fef3c7', this)"></div>
    </div>

     <section class="py-5 bg-ivory text-center">
        <div class="container py-5">
            <h3 class="serif-font mb-5 text-rose">Comunidad & Corecimiento</h3>
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <a href="https://www.facebook.com/DirectivaInfantilNacional" target="_blank" class="text-decoration-none">
                        <div class="border p-4 bg-white hover-lift" style="border-color: var(--femenil-terracotta) !important;">
                            <i class="bi bi-facebook fs-3 mb-3 text-terracotta"></i>
                            <h5 class="serif-font text-dark">pagina de facebook </h5>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    

    <section class="py-5" id="juegos" style="background: linear-gradient(180deg, #fff 0%, #f0f9ff 100%);">
        <div class="container py-5">
            <h2 class="section-title text-center mb-5">&iexcl;Zona de Juegos!</h2>
            <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                    <div class="game-card text-center pb-4" style="border-color: #f472b6;" onclick="abrirJuego('rompecabezas')">
                        <div class="game-card-img" style="color: #f472b6;"><i class="bi bi-puzzle"></i></div>
                        <h3 class="mt-3" style="font-family: 'Fredoka One'; color: #db2777;">Rompecabezas</h3>
                    </div>
                </div>
                <div class="col-md-4">
                     <div class="game-card text-center pb-4" style="border-color: #4ade80;" onclick="abrirJuego('memoria')">
                        <div class="game-card-img" style="color: #4ade80;"><i class="bi bi-controller"></i></div>
                        <h3 class="mt-3" style="font-family: 'Fredoka One'; color: #16a34a;">Memoria B&iacute;blica</h3>
                    </div>
                </div>
                <div class="col-md-4">
                     <div class="game-card text-center pb-4" style="border-color: #fbbf24;" onclick="abrirJuego('colorear')">
                        <div class="game-card-img" style="color: #fbbf24;"><i class="bi bi-palette"></i></div>
                        <h3 class="mt-3" style="font-family: 'Fredoka One'; color: #d97706;">Colorear</h3>
                    </div>
                </div>
            </div>
          
        </div>
    </section>

    <!-- MODAL JUEGOS -->
    <div class="modal fade" id="modalJuego" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0" style="border-radius: 20px; overflow: hidden;">
                <div class="modal-header text-white" style="background: var(--dept-primary);">
                    <h5 class="modal-title" id="tituloJuego" style="font-family: 'Fredoka One';">Juego</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0 bg-light" id="contenedorJuego" style="min-height: 400px; display: flex; justify-content: center; align-items: center;"></div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- STANDARD ACTIVITIES (Infantil/Juvenil) -->
<?php if (!empty($actividades) && $tipo !== 'femenil'): ?>
<section class="py-5" id="actividades">
    <div class="container py-5">
        <h2 class="section-title text-center mb-5">Actividades Destacadas</h2>
        <div class="row g-4 mt-4">
            <?php foreach ($actividades as $actividad): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="modern-card h-100">
                        <div class="card-icon-wrapper"><i class="<?= $actividad['icono'] ?>"></i></div>
                        <span class="badge-age"><?= htmlspecialchars($actividad['edad']) ?></span>
                        <h4><?= htmlspecialchars($actividad['titulo']) ?></h4>
                        <p class="text-muted mb-4"><?= htmlspecialchars($actividad['descripcion']) ?></p>
                        <div class="d-flex align-items-center text-muted small mt-auto">
                            <i class="bi bi-clock-history me-2 text-warning fs-5"></i>
                            <?= htmlspecialchars($actividad['horario']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<?php endif; ?>




<!-- GALER&Iacute;A (Carousel for Infantil, Grid for others) -->
<?php if (!empty($fotos)): ?>
    <?php if ($tipo === 'infantil'): ?>
        <section class="py-5" style="background: #fff; overflow:hidden;">
            <div class="container py-4">
                <h2 class="section-title text-center mb-5">Nuestras Aventuras</h2>
                <div id="carouselInfantil" class="carousel slide kid-carousel mx-auto" style="max-width: 800px;" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <?php foreach ($fotos as $index => $foto): ?>
                            <button type="button" data-bs-target="#carouselInfantil" data-bs-slide-to="<?= $index ?>" class="<?= $index === 0 ? 'active' : '' ?>"></button>
                        <?php endforeach; ?>
                    </div>
                    <div class="carousel-inner">
                        <?php foreach ($fotos as $index => $foto): ?>
                            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                <img src="<?= htmlspecialchars($foto['url_archivo']) ?>" class="d-block w-100" alt="<?= htmlspecialchars($foto['titulo']) ?>">
                                <div class="carousel-caption d-none d-md-block">
                                    <h5 style="font-family: 'Fredoka One';"><?= htmlspecialchars($foto['actividad_nombre']) ?></h5>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselInfantil" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselInfantil" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
                </div>
            </div>
        </section>
    <?php else: ?>
        <section class="py-5" style="background: rgba(255,255,255,0.05);">
            <div class="container py-4">
                <h2 class="section-title text-center">Momentos Especiales</h2>
                <div class="gallery-grid mt-5">
                    <?php foreach ($fotos as $foto): ?>
                        <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#modalFoto<?= $foto['idmultimedia'] ?>">
                            <img src="<?= htmlspecialchars($foto['url_archivo']) ?>" alt="<?= htmlspecialchars($foto['titulo']) ?>">
                            <div class="gallery-overlay">
                                <h5 class="gallery-title"><?= htmlspecialchars($foto['actividad_nombre']) ?></h5>
                            </div>
                        </div>
                        <div class="modal fade" id="modalFoto<?= $foto['idmultimedia'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content bg-dark border-0">
                                    <div class="modal-body p-0 position-relative">
                                        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal"></button>
                                        <img src="<?= htmlspecialchars($foto['url_archivo']) ?>" class="w-100 rounded">
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
<?php endif; ?>

<!-- AUDIO PLAYER -->
<?php if ($tipo === 'juvenil' || $tipo === 'femenil' || $tipo === 'infantil'): ?>
<?php
    $himnos_player = [];
    $json_dir = __DIR__ . '/../himnos_inspirados/';
    if (is_dir($json_dir)) {
        $files = glob($json_dir . '*.json');
        foreach ($files as $file) {
            if (basename($file) === 'ejemplo.json') continue;
            $h = json_decode(file_get_contents($file), true);
            if ($h && (strtolower($h['departamento']??'') === strtolower($tipo) || strtolower($h['departamento']??'') === 'general')) {
                $himnos_player[] = $h;
            }
        }
    }
?>
<section class="py-5 bg-black text-white position-relative overflow-hidden" id="music-player-section">
    <div class="container position-relative z-2">
        <div class="row align-items-center">
            <div class="col-lg-4 mb-4 mb-lg-0 text-center">
                <div class="p-4 rounded-4 bg-dark bg-opacity-50 border border-secondary shadow-lg">
                    <img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4" id="album-art" class="w-100 rounded mb-3" style="max-height:300px; object-fit:cover;">
                    <h4 class="fw-bold mb-1 text-truncate" id="player-title">Selecciona una pista</h4>
                    <p class="text-muted small mb-3" id="player-artist">Himnos Inspirados</p>
                    <input type="range" class="form-range" id="seek-slider" min="0" max="100" value="0">
                    <div class="d-flex justify-content-center gap-3 align-items-center mt-3">
                        <button class="btn btn-outline-light rounded-circle p-2" onclick="prevTrack()"><i class="bi bi-skip-start-fill"></i></button>
                        <button class="btn btn-warning rounded-circle p-3" onclick="togglePlay()" id="play-btn"><i class="bi bi-play-fill fs-4"></i></button>
                        <button class="btn btn-outline-light rounded-circle p-2" onclick="nextTrack()"><i class="bi bi-skip-end-fill"></i></button>
                    </div>
                    <audio id="main-audio"></audio>
                </div>
            </div>
            <div class="col-lg-8">
                <h2 class="display-6 fw-bold mb-4">Playlist Inspirada</h2>
                <div class="playlist-container custom-scrollbar" style="max-height: 500px; overflow-y: auto;">
                    <ul class="list-group list-group-flush bg-transparent">
                        <?php foreach ($himnos_player as $index => $himno): ?>
                        <li class="list-group-item bg-transparent border-secondary text-white d-flex align-items-center justify-content-between track-item p-3" 
                            data-index="<?= $index ?>" 
                            data-src="<?= htmlspecialchars($himno['audio']) ?>"
                            data-title="<?= htmlspecialchars($himno['titulo']) ?>"
                            data-artist="<?= htmlspecialchars($himno['artista'] ?? 'Autor desconocido') ?>"
                            onclick="loadTrack(<?= $index ?>)">
                            <div class="d-flex align-items-center gap-3">
                                <span>#<?= $himno['numero'] ?></span>
                                <div><h6 class="mb-0"><?= htmlspecialchars($himno['titulo']) ?></h6></div>
                            </div>
                            <i class="bi bi-play-circle fs-4 text-warning play-icon"></i>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<div style="height: 100px;"></div>

<!-- External JS -->
<script src="<?= BASE_URL ?>vistas/js/departamento.js?v=<?= time() ?>"></script>