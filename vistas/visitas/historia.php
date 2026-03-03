<?php
// Support direct access
if (!defined('BASE_URL')) {
    include_once(__DIR__ . "/../../config/config.php");
    include_once(__DIR__ . "/header.php");
    $direct_access = true;
}
?>
    <!-- Historia Fonts & Styles -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap" rel="stylesheet">

    <style>
        /* Estilos espec&iacute;ficos de Historia - Tema Claro */
        :root {
            --primary: #741d2d;
            --primary-light: #a02838;
            --gold: #fbbf24;
            --gold-dark: #d97706;
            --text-dark: #1f2937;
            --text-muted: #4b5563;
        }

        body {
            background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%) !important;
            color: var(--text-dark);
        }

        /* HERO */
        .hero-historia {
            min-height: 60vh;
            background: linear-gradient(135deg, var(--primary), var(--primary-light), #dc2626);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            margin-top: -20px;
            box-shadow: 0 10px 30px rgba(116, 29, 45, 0.2);
        }

        .hero-historia::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(251, 191, 36, 0.2), transparent);
            top: -300px;
            right: -200px;
            border-radius: 50%;
            animation: pulse 6s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.3; }
            50% { transform: scale(1.2); opacity: 0.5; }
        }

        .hero-content {
            text-align: center;
            max-width: 900px;
            padding: 60px 20px;
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: clamp(2.5rem, 6vw, 4rem);
            font-weight: 900;
            margin-bottom: 25px;
            color: white;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.2);
        }

        .hero-subtitle {
            font-size: 1.3rem;
            color: rgba(255, 255, 255, 0.95);
            font-style: italic;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid white;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .btn-back:hover {
            background: white;
            color: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        /* INTRO */
        .intro-section {
            max-width: 1100px;
            margin: -50px auto 80px;
            padding: 0 20px;
            position: relative;
            z-index: 10;
        }

        .intro-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 30px;
            padding: 50px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
        }

        .intro-text {
            font-size: 1.15rem;
            line-height: 1.9;
            color: var(--text-dark);
            text-align: justify;
        }

        /* TIMELINE */
        .timeline-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 50px 20px 100px;
            position: relative;
        }

        .timeline-line {
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(to bottom, var(--gold), var(--primary));
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 80px;
            opacity: 0;
            transform: translateY(100px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .timeline-item.visible {
            opacity: 1;
            transform: none;
        }

        .timeline-item:nth-child(odd) .timeline-content {
            margin-left: 0;
            margin-right: 55%;
        }

        .timeline-item:nth-child(even) .timeline-content {
            margin-left: 55%;
            margin-right: 0;
        }

        .timeline-dot {
            position: absolute;
            left: 50%;
            top: 0;
            transform: translateX(-50%);
            width: 24px;
            height: 24px;
            background: var(--gold);
            border-radius: 50%;
            box-shadow: 0 0 0 6px white, 0 0 0 10px rgba(251, 191, 36, 0.3);
            z-index: 2;
        }

        .timeline-content {
            background: white;
            border-radius: 25px;
            padding: 35px;
            position: relative;
            transition: all 0.4s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.03);
        }

        .timeline-content:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(116, 29, 45, 0.1);
            border-color: rgba(251, 191, 36, 0.5);
        }

        .timeline-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 25px;
            transition: transform 0.4s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .timeline-content:hover .timeline-image {
            transform: scale(1.02);
        }

        .timeline-title {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .timeline-text {
            font-size: 1rem;
            line-height: 1.7;
            color: var(--text-muted);
            text-align: justify;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .timeline-line { left: 30px; }
            .timeline-dot { left: 30px; }
            .timeline-item:nth-child(odd) .timeline-content,
            .timeline-item:nth-child(even) .timeline-content {
                margin-left: 80px;
                margin-right: 0;
            }
        }

        @media (max-width: 768px) {
            .intro-card { padding: 30px 25px; }
            .timeline-container { padding: 60px 20px; }
            .timeline-content { padding: 25px 20px; }
            .timeline-title { font-size: 1.4rem; }
            .timeline-image { height: 200px; }
        }
    </style>
</head>

<body>

    <!-- HERO -->
    <section class="hero-historia">
        <div class="hero-content">
            <h1 class="hero-title">Nuestra Historia</h1>
            <p class="hero-subtitle">
                No fue por accidente que Dios estableci&oacute; la Iglesia de Dios precisamente en ese momento: &Eacute;l hab&iacute;a
                preparado el escenario.
            </p>
            <a href="<?= BASE_URL ?>index.php" class="btn-back">
                <i class="bi bi-arrow-left"></i>
                Volver al Inicio
            </a>
        </div>
    </section>

    <!-- INTRO -->
    <section class="intro-section">
        <div class="intro-card">
            <p class="intro-text">
                Desde los d&iacute;as de Mois&eacute;s, los profetas hebreos se hab&iacute;an referido al futuro Mes&iacute;as en sus escritos. En
                el a&ntilde;o 4 A.C. lleg&oacute; el momento.
                M&aacute;s tarde, cuando el ap&oacute;stol Pablo escribir&iacute;a sobre la trascendental llegada del Hijo de Dios a la
                tierra, dir&iacute;a: "Pero cuando vino el
                cumplimiento del tiempo, Dios envi&oacute; a su hijo, nacido de mujer y nacido bajo la ley" (G&aacute;latas 4:4). Uno
                de los preparativos m&aacute;s importantes
                para el establecimiento de la Iglesia hab&iacute;a sido la dispersi&oacute;n de los jud&iacute;os por todo el mundo
                occidental. Gradualmente,
                los gentiles en las ciudades donde los ap&oacute;stoles llevaron su pr&eacute;dica se iban convirtiendo al camino de
                Dios.
            </p>
        </div>
    </section>

    <!-- TIMELINE -->
    <section class="timeline-container">
        <div class="timeline-line"></div>

        <!-- Item 1 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <img src="<?= BASE_URL ?>vistas/Imagenes/neron.jpg" alt="Ner&oacute;n en Roma" class="timeline-image">
                <h2 class="timeline-title">Cambios en Roma</h2>
                <p class="timeline-text">
                    En el a&ntilde;o 54 de nuestra era, gobern&oacute; en Roma un hombre llamado Ner&oacute;n. En el a&ntilde;o 64, este hombre
                    encendi&oacute; Roma, diez de los 14 distritos de la ciudad se quemaron. Los cristianos se convirtieron en
                    chivos expiatorios. Los horrores del a&ntilde;o 64 son una de las grandes tragedias de la historia de la
                    Iglesia. Fue la primera de diez persecuciones romanas que afligieron a la iglesia durante casi tres
                    siglos. Sin embargo ninguna persecuci&oacute;n podr&iacute;a borrar la Iglesia de Dios.
                </p>
            </div>
        </div>

        <!-- Item 2 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <img src="<?= BASE_URL ?>vistas/Imagenes/jerusalen.jpg" alt="Jerusalem" class="timeline-image">
                <h2 class="timeline-title">La Iglesia Huy&oacute;</h2>
                <p class="timeline-text">
                    A los seguidores de Jes&uacute;s se les llamaba com&uacute;nmente Nazarenos, por Jes&uacute;s de Nazareth. En la profec&iacute;a
                    del monte de los Olivos, Jes&uacute;s le hab&iacute;a hecho una advertencia a su Iglesia. Cuando Jerusalem cay&oacute; en
                    el a&ntilde;o 70, los cristianos ya hab&iacute;an huido de la ciudad. La Iglesia huy&oacute; al nororiente a la poblaci&oacute;n
                    de Pella, m&aacute;s all&aacute; del r&iacute;o Jord&aacute;n. "…edificar&eacute; mi Iglesia y las puertas del Hades no prevalecer&aacute;n
                    contra ellas" Mateo 16:18.
                </p>
            </div>
        </div>

        <!-- Item 3 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <img src="<?= BASE_URL ?>vistas/Imagenes/persecucion.jpg" alt="Persecuci&oacute;n" class="timeline-image">
                <h2 class="timeline-title">Sigue la Persecuci&oacute;n</h2>
                <p class="timeline-text">
                    Todos los que se dec&iacute;an Cristianos tuvieron que soportar pruebas y tribulaciones por casi 250 a&ntilde;os.
                    Los cristianos hab&iacute;an soportado no menos de nueve episodios graves de persecuci&oacute;n romana para el a&ntilde;o
                    303. La Iglesia de Dios logr&oacute; sobrevivir todos los intentos por erradicar a los cristianos. Se
                    produjo un cambio transcendental: Constantino tuvo una asombrosa visi&oacute;n y en ese momento cambi&oacute;
                    siempre la relaci&oacute;n de Roma con la Iglesia cristiana.
                </p>
            </div>
        </div>

        <!-- Item 4 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <img src="<?= BASE_URL ?>vistas/Imagenes/desierto.jpg" alt="Desierto" class="timeline-image">
                <h2 class="timeline-title">La Huida Profetizada</h2>
                <p class="timeline-text">
                    Jesucristo hab&iacute;a revelado una asombrosa profec&iacute;a al ap&oacute;stol Juan: "Y la mujer huy&oacute; al desierto,
                    donde tiene lugar preparado por Dios, para que all&iacute; la sustenten por mil doscientos sesenta d&iacute;as".
                    La Iglesia de Dios se ocult&oacute; por 1,260 a&ntilde;os. Los cristianos se ocultaron en catacumbas. La familia
                    valdenses habitaron en condiciones dif&iacute;ciles para sobrevivir, manteniendo siempre el mensaje de
                    Jesucristo.
                </p>
            </div>
        </div>

        <!-- Item 5 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <img src="<?= BASE_URL ?>vistas/Imagenes/wycliffe.jpg" alt="Wycliffe" class="timeline-image">
                <h2 class="timeline-title">La Iglesia Sale de las Sombras</h2>
                <p class="timeline-text">
                    Terminado los largos siglos de la Edad Media, el mundo vio un nuevo periodo de avance. Los grupos
                    peque&ntilde;os de cristianos perseguidos conservaron su credo. John Wiclef (1320-1384) hizo la primera
                    traducci&oacute;n de la Biblia al idioma Ingl&eacute;s. Con el advenimiento de la Biblia impresa, el conocimiento
                    de las Sagradas Escrituras se extender&iacute;a a millares, luego a millones.
                </p>
            </div>
        </div>

        <!-- Item 6 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <img src="<?= BASE_URL ?>vistas/Imagenes/europa.png" alt="Europa" class="timeline-image">
                <h2 class="timeline-title">Europa Central</h2>
                <p class="timeline-text">
                    John Huss se sinti&oacute; inspirado por las ense&ntilde;anzas de Wicleff. Su obra en lo que hoy es Checoslovaquia
                    tendr&iacute;a como seguidores a un importante grupo de cristianos que guardaban el s&aacute;bado. Mart&iacute;n Lutero
                    dio comienzo a una revoluci&oacute;n religiosa. Aquel d&iacute;a de octubre de 1517, cuando Lutero fij&oacute; sus
                    noventa y cinco tesis, comenz&oacute; un nuevo periodo en la historia de la Iglesia.
                </p>
            </div>
        </div>

        <!-- Item 7 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <img src="<?= BASE_URL ?>vistas/Imagenes/norteamerica.png" alt="Norteam&eacute;rica" class="timeline-image">
                <h2 class="timeline-title">Los Sabatarios Llegan a Am&eacute;rica</h2>
                <p class="timeline-text">
                    En el siglo XVII, algunos cristianos que guardaban el s&aacute;bado en Inglaterra tuvieron que abandonar el
                    pa&iacute;s. Las colonias reci&eacute;n establecidas en el continente norteamericano brindar&iacute;an seguridad. En
                    septiembre de 1868, se establecieron congregaciones en el estado de Missouri. En 1884 la Conferencia
                    adopt&oacute; una constituci&oacute;n y estatutos. En 1950 las oficinas generales fueron trasladadas a Denver,
                    Colorado.
                </p>
            </div>
        </div>

        <!-- Item 8 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <img src="<?= BASE_URL ?>vistas/Imagenes/mexico.png" alt="M&eacute;xico" class="timeline-image">
                <h2 class="timeline-title">La Iglesia de Dios en M&eacute;xico</h2>
                <p class="timeline-text">
                    La Iglesia de Dios hab&iacute;a tomado reconocimiento en los EE.UU. y se expandir&iacute;a al resto del mundo.
                    M&eacute;xico era el pa&iacute;s m&aacute;s cercano al Sur. Saltillo ser&iacute;a el primer foco eclesial en M&eacute;xico. El mensaje
                    se propag&oacute; a trav&eacute;s del ferrocarril. En el a&ntilde;o 1920, trabaj&oacute; el Hno. Arturo G. Taber, quien dej&oacute; la
                    simiente de la doctrina en el tren de Saltillo hacia la capital.
                </p>
            </div>
        </div>

        <!-- Item 9 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <img src="<?= BASE_URL ?>vistas/Imagenes/centroamerica.png" alt="Centroam&eacute;rica" class="timeline-image">
                <h2 class="timeline-title">La Iglesia en Centroam&eacute;rica</h2>
                <p class="timeline-text">
                    El Hno. Nicol&aacute;s Mazur recibi&oacute; la doctrina en M&eacute;xico y en 1945 pas&oacute; predicando por Honduras. El
                    Ministerio de M&eacute;xico envi&oacute; un Ministro para realizar los primeros bautizos en 1946. En mayo de 1958,
                    Otto Moys y Antonio Vega Seraf&iacute;n viajaron de Guatemala hacia Honduras para iniciar la obra. Es as&iacute;
                    como la Iglesia de Honduras qued&oacute; establecida y organizada.
                </p>
            </div>
        </div>

        <!-- Item 10 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <img src="<?= BASE_URL ?>vistas/Imagenes/guatemala.gif" alt="Guatemala" class="timeline-image">
                <h2 class="timeline-title">La Iglesia en Guatemala</h2>
                <p class="timeline-text">
                    Ernesto Valencia viaj&oacute; a Guatemala en 1952 para ense&ntilde;ar la sana doctrina. Logr&oacute; interesar a Carlos
                    Larios y Job Leiva Gonz&aacute;lez. Antonio Vega Seraf&iacute;n ingres&oacute; a Guatemala el 14 de Mayo de 1955,
                    celebrando la primera Escuela Sab&aacute;tica con 12 personas en la casa de la familia Larios.
                </p>
            </div>
        </div>

        <!-- Item 11 -->
        <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
                <img src="<?= BASE_URL ?>vistas/Imagenes/elsalvador.jpg" alt="El Salvador" class="timeline-image">
                <h2 class="timeline-title">La Iglesia en El Salvador</h2>
                <p class="timeline-text">
                    En agosto de 1955, Carlos Larios y Antonio Vega Seraf&iacute;n se lanzaron en viaje misionero a El Salvador
                    en busca de Jos&eacute; Desiderio Mart&iacute;nez. As&iacute; inicia la obra en nuestro pa&iacute;s en la Colonia San Pedro,
                    Ciudad Delgado. Los primeros bautismos fueron en 1957 en el Agua Caliente, Soyapango, por los
                    ministros mejicanos Santiago Montiel y Arnulfo Moreno. Desde entonces la Iglesia se ha mantenido
                    firme en la fe.
                </p>
            </div>
        </div>

    </section>

    <script>
        // Animaci&oacute;n de timeline al hacer scroll
        document.addEventListener('DOMContentLoaded', function() {
            // Check initial view
            checkTimelineVisibility();
            
            // Check on scroll
            window.addEventListener('scroll', checkTimelineVisibility);
        });

        function checkTimelineVisibility() {
            const items = document.querySelectorAll('.timeline-item');
            const triggerBottom = window.innerHeight * 0.8;

            items.forEach(item => {
                const itemTop = item.getBoundingClientRect().top;
                if (itemTop < triggerBottom) {
                    item.classList.add('visible');
                }
            });
        }
    </script>
<?php
if (isset($direct_access) && $direct_access) {
    include_once(__DIR__ . "/footer.php");
}
?>