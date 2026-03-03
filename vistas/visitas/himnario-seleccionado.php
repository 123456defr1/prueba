<?php
// Support direct access
if (!defined('BASE_URL')) {
    include_once(__DIR__ . "/../../config/config.php");
    include_once(__DIR__ . "/header.php");
    $direct_access = true;
} else {
    include_once(__DIR__ . "/header.php");
}
?>

    <title>Himnario Seleccionado - Iglesia de Dios</title>

    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --secondary-color: #1E4E59;
            --accent-gold: #fbbf24;
            --accent-blue: #3b82f6;
            --bg-light: #f8fafc;
            --bg-white: #ffffff;
        }

        body {
            background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%);
            min-height: 100vh;
            padding-top: 120px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Hero Section */
        .hero-himnario {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            padding: 80px 0 100px;
            margin-bottom: 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(116, 29, 45, 0.2);
        }

        .hero-himnario::before {
            content: '♪';
            position: absolute;
            font-size: 300px;
            color: rgba(255, 255, 255, 0.05);
            top: -80px;
            right: 10%;
            animation: float 6s ease-in-out infinite;
        }

        .hero-himnario::after {
            content: '♫';
            position: absolute;
            font-size: 200px;
            color: rgba(255, 255, 255, 0.05);
            bottom: -50px;
            left: 5%;
            animation: float 4s ease-in-out infinite reverse;
        }

        .hero-content {
            position: relative;
            z-index: 2;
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

        .hero-icon {
            font-size: 6rem;
            color: var(--accent-gold);
            margin-bottom: 25px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(5deg);
            }
        }

        /* Search Box */
        .search-container {
            max-width: 900px;
            margin: -50px auto 60px;
            position: relative;
            z-index: 10;
            padding: 0 20px;
        }

        .search-box {
            background: white;
            border-radius: 60px;
            padding: 12px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
            border: 4px solid var(--accent-gold);
            transition: all 0.3s ease;
        }

        .search-box:focus-within {
            border-color: var(--primary-color);
            box-shadow: 0 20px 60px rgba(116, 29, 45, 0.25);
        }

        .search-input {
            border: none;
            padding: 18px 30px;
            font-size: 1.15rem;
            border-radius: 60px;
            width: 100%;
            color: #1f2937;
        }

        .search-input::placeholder {
            color: #9ca3af;
        }

        .search-input:focus {
            outline: none;
        }

        .search-icon {
            position: absolute;
            right: 35px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.8rem;
            color: var(--primary-color);
            pointer-events: none;
        }

        /* Himnos List */
        .himnos-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px 60px;
        }

        .himnos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .himno-card {
            background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
            border-radius: 20px;
            padding: 25px;
            border: 3px solid transparent;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .himno-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #fbbf24, #f59e0b, #ef4444, #dc2626, #741d2d);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .himno-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 15px 40px rgba(116, 29, 45, 0.2);
            border-color: var(--primary-color);
        }

        .himno-card:hover::before {
            opacity: 1;
        }

        .himno-numero {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: white;
            padding: 12px 0;
            border-radius: 15px;
            font-weight: 800;
            font-size: 1.5rem;
            width: 80px;
            margin-bottom: 15px;
            box-shadow: 0 4px 12px rgba(116, 29, 45, 0.3);
            transition: all 0.3s ease;
        }

        .himno-card:hover .himno-numero {
            transform: scale(1.1);
            box-shadow: 0 6px 16px rgba(116, 29, 45, 0.4);
        }

        .himno-titulo {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1f2937;
            line-height: 1.4;
            margin-bottom: 12px;
        }

        .himno-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #6b7280;
            font-size: 0.9rem;
            margin-top: 10px;
        }

        .himno-icon {
            font-size: 2rem;
            color: var(--accent-gold);
            position: absolute;
            bottom: 20px;
            right: 20px;
            opacity: 0.7;
            transition: all 0.3s ease;
        }

        .himno-card:hover .himno-icon {
            opacity: 1;
            transform: translateX(5px);
            color: var(--primary-color);
        }

        /* No Results */
        .no-results {
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            margin: 40px auto;
            max-width: 600px;
        }

        .no-results i {
            font-size: 6rem;
            color: var(--accent-gold);
            margin-bottom: 25px;
        }

        .no-results h3 {
            font-size: 2rem;
            margin-bottom: 15px;
            color: #1f2937;
        }

        .no-results p {
            color: #6b7280;
            font-size: 1.1rem;
        }

        /* Loading */
        .loading {
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            margin: 40px auto;
            max-width: 400px;
        }

        .spinner {
            border: 6px solid #f3f4f6;
            border-left-color: var(--primary-color);
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1s linear infinite;
            margin: 0 auto 25px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .loading p {
            color: #6b7280;
            font-size: 1.1rem;
            font-weight: 600;
        }

        /* Scroll to top */
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(116, 29, 45, 0.4);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .scroll-top:hover {
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 10px 30px rgba(116, 29, 45, 0.5);
        }

        .scroll-top.show {
            display: flex;
        }



        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.2rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .hero-icon {
                font-size: 4rem;
            }

            .himnos-grid {
                grid-template-columns: 1fr;
            }


        }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <div class="hero-himnario">
        <div class="container hero-content text-center">
            <i class="bi bi-music-note-list hero-icon"></i>
            <h1 class="hero-title">Himnario Seleccionado</h1>
            <p class="hero-subtitle">Cantad a Jehov&aacute; c&aacute;ntico nuevo; Cantad a Jehov&aacute;, toda la tierra - Salmos 96:1</p>
        </div>
    </div>

    <!-- Search Box -->
    <div class="search-container">
        <div class="search-box">
            <div class="position-relative">
                <input type="text" id="buscar" class="search-input" placeholder="Buscar himno por n&uacute;mero o t&iacute;tulo...">
                <i class="bi bi-search search-icon"></i>
            </div>
        </div>
    </div>

    <!-- Himnos List -->
    <div class="himnos-container">
        <div id="loading" class="loading">
            <div class="spinner"></div>
            <p>Cargando himnos...</p>
        </div>



        <div id="lista-himnos" class="himnos-grid" style="display: none;">
            <!-- Los himnos se cargar&aacute;n aqu&iacute; din&aacute;micamente -->
        </div>

        <div id="no-results" class="no-results" style="display: none;">
            <i class="bi bi-search"></i>
            <h3>No se encontraron resultados</h3>
            <p>Intenta buscar con otros t&eacute;rminos</p>
        </div>
    </div>

    <!-- Scroll to top -->
    <div class="scroll-top" id="scrollTop">
        <i class="bi bi-arrow-up"></i>
    </div>

    <!-- Bootstrap Bundle -->

    <script>
        // Cargar himnos reales desde archivos JSON
        const himnos = [];
        let himnosCargados = false;

        // Funci&oacute;n para cargar un himno desde su archivo JSON
        async function cargarHimno(numero) {
            try {
                // Formatear n&uacute;mero con ceros a la izquierda (001, 002, etc.)
                const numeroFormateado = numero.toString().padStart(3, '0');
                const response = await fetch(`${BASE_URL}vistas/himnos/${numeroFormateado}.json`);
                if (response.ok) {
                    const data = await response.json();
                    return {
                        numero: data.id,
                        titulo: data.titulo,
                        letra: data.letra,
                        audio: data.audio || null
                    };
                }
                return null;
            } catch (error) {
                // Silenciar errores de archivos no encontrados
                return null;
            }
        }

        // Cargar los himnos disponibles (solo hasta 400)
        async function cargarTodosLosHimnos() {
            const promesas = [];
            for (let i = 1; i <= 400; i++) {
                promesas.push(cargarHimno(i));
            }

            const resultados = await Promise.all(promesas);

            // Filtrar null values y agregar al array
            resultados.forEach(himno => {
                if (himno && himno.titulo) {
                    himnos.push(himno);
                }
            });

            console.log(`${himnos.length} himnos cargados exitosamente`);
            himnosCargados = true;

            // Actualizar el total de himnos


            return himnos;
        }

        // Renderizar himnos
        function renderHimnos(himnosToShow) {
            const lista = document.getElementById('lista-himnos');
            const loading = document.getElementById('loading');
            const noResults = document.getElementById('no-results');


            if (himnosToShow.length === 0) {
                lista.style.display = 'none';
                loading.style.display = 'none';
                noResults.style.display = 'block';

                return;
            }

            lista.innerHTML = himnosToShow.map(himno => `
                <div class="himno-card" onclick="abrirHimno(${himno.numero})">
                    <div class="himno-numero">#${himno.numero}</div>
                    <div class="himno-titulo">${himno.titulo}</div>
                    <div class="himno-meta">
                        <i class="bi bi-music-note"></i>
                        <span>Himno seleccionado</span>
                    </div>
                    ${himno.audio ? '<i class="bi bi-play-circle-fill himno-icon"></i>' : '<i class="bi bi-file-text himno-icon"></i>'}
                </div>
            `).join('');

            loading.style.display = 'none';
            lista.style.display = 'grid';
            noResults.style.display = 'none';
        }

        // B&uacute;squeda mejorada por nombre y n&uacute;mero
        const inputBuscar = document.getElementById('buscar');
        inputBuscar.addEventListener('input', (e) => {
            const termino = e.target.value.toLowerCase().trim();

            if (!himnosCargados) {
                return; // Esperar a que los himnos se carguen
            }

            if (termino === '') {
                renderHimnos(himnos);
                return;
            }

            // Buscar por n&uacute;mero o por t&iacute;tulo
            const resultados = himnos.filter(himno => {
                const numero = himno.numero.toString();
                const titulo = himno.titulo.toLowerCase();

                // Buscar por n&uacute;mero exacto o parcial
                if (numero.includes(termino)) {
                    return true;
                }

                // Buscar por palabras en el t&iacute;tulo
                const palabras = termino.split(' ');
                return palabras.every(palabra => titulo.includes(palabra));
            });

            renderHimnos(resultados);
        });

        // Abrir himno
        function abrirHimno(numero) {
            window.location.href = `${BASE_URL}himno?numero=${numero}`;
        }

        // Scroll to top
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

        // Cargar himnos al inicio
        (async () => {
            await cargarTodosLosHimnos();
            renderHimnos(himnos);
        })();
    </script>


</body>

    <?php
    if (isset($direct_access) && $direct_access) {
        include_once(__DIR__ . "/footer.php");
    }
    ?>
    
    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>