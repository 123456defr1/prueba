<?php
// Cargar himnos inspirados desde archivos JSON
$himnos_inspirados = [];

$json_dir = __DIR__ . '/../himnos_inspirados/';
if (is_dir($json_dir)) {
    $files = glob($json_dir . '*.json');
    foreach ($files as $file) {
        if (basename($file) === 'ejemplo.json')
            continue;
        $json_content = file_get_contents($file);
        $himno = json_decode($json_content, true);
        if ($himno) {
            $himnos_inspirados[] = $himno;
        }
    }
    usort($himnos_inspirados, function ($a, $b) {
        return $a['numero'] <=> $b['numero'];
    });
}

$total_himnos = count($himnos_inspirados);
?>

<style>
    :root {
        --primary-color: #741d2d;
        --primary-light: #a02838;
        --accent-gold: #fbbf24;
    }

    body {
        background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%);
        min-height: 100vh;
        padding-top: 120px;
        font-family: 'Poppins', sans-serif;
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
        font-size: clamp(2.5rem, 7vw, 3.5rem);
        font-weight: 800;
        color: white;
        margin-bottom: 20px;
        text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.2);
        letter-spacing: 1px;
    }

    .hero-subtitle {
        font-size: clamp(1rem, 3vw, 1.2rem);
        color: #fef3c7;
        font-style: italic;
        max-width: 700px;
        margin: 0 auto;
    }

    .hero-icon {
        font-size: clamp(4rem, 10vw, 6rem);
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
        font-size: clamp(1rem, 2vw, 1.15rem);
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

    /* Stats Bar */
    .stats-bar {
        background: white;
        padding: 20px;
        border-radius: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 40px;
        display: flex;
        justify-content: space-around;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: clamp(2rem, 5vw, 2.5rem);
        font-weight: 800;
        color: var(--primary-color);
        display: block;
    }

    .stat-label {
        color: #6b7280;
        font-size: clamp(0.8rem, 2vw, 0.9rem);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Himnos Container */
    .himnos-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px 60px;
    }

    .himnos-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(min(100%, 320px), 1fr));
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
        text-decoration: none;
        color: inherit;
        display: block;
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
        text-decoration: none;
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
        font-size: clamp(1.3rem, 3vw, 1.5rem);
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
        font-size: clamp(1.1rem, 3vw, 1.25rem);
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
        font-size: clamp(0.85rem, 2vw, 0.9rem);
        margin-top: 10px;
    }

    .himno-meta i {
        color: var(--accent-gold);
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

    /* Empty State */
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
        font-size: clamp(4rem, 10vw, 6rem);
        color: var(--accent-gold);
        margin-bottom: 25px;
    }

    .no-results h3 {
        font-size: clamp(1.5rem, 4vw, 2rem);
        margin-bottom: 15px;
        color: #1f2937;
    }

    .no-results p {
        color: #6b7280;
        font-size: clamp(1rem, 2vw, 1.1rem);
    }

    /* Scroll to Top */
    .scroll-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        color: white;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        cursor: pointer;
        box-shadow: 0 6px 20px rgba(116, 29, 45, 0.4);
        transition: all 0.3s ease;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
    }

    .scroll-top.show {
        opacity: 1;
        visibility: visible;
    }

    .scroll-top:hover {
        transform: translateY(-5px) scale(1.1);
        box-shadow: 0 10px 30px rgba(116, 29, 45, 0.5);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .stats-bar {
            flex-direction: column;
        }
    }
</style>
</head>

<body>

    <!-- Hero Section -->
    <div class="hero-himnario">
        <div class="container hero-content text-center">
            <i class="bi bi-music-note-beamed hero-icon"></i>
            <h1 class="hero-title">Himnario Inspirado</h1>
            <p class="hero-subtitle">Colecci&oacute;n de himnos para adorar y glorificar a Dios</p>
        </div>
    </div>

    <!-- Search Box -->
    <div class="search-container">
        <div class="search-box">
            <div class="position-relative">
                <input type="text" id="searchInput" class="search-input"
                    placeholder="Buscar himno por n&uacute;mero, t&iacute;tulo o autor..." onkeyup="filtrarHimnos()">
                <i class="bi bi-search search-icon"></i>
            </div>
        </div>
    </div>

    <!-- Himnos Container -->
    <div class="himnos-container">
        <!-- Stats Bar -->
        <div class="stats-bar">
            <div class="stat-item">
                <span class="stat-number" id="totalHimnos"><?= $total_himnos ?></span>
                <span class="stat-label">Total Himnos</span>
            </div>
            <div class="stat-item">
                <span class="stat-number" id="mostrandoHimnos"><?= $total_himnos ?></span>
                <span class="stat-label">Mostrando</span>
            </div>
        </div>

        <?php if (empty($himnos_inspirados)): ?>
            <div class="no-results">
                <i class="bi bi-music-note-beamed"></i>
                <h3>No hay himnos disponibles</h3>
                <p>Pr&oacute;ximamente agregaremos himnos al himnario</p>
            </div>
        <?php else: ?>
            <div class="himnos-grid" id="himnosGrid">
                <?php foreach ($himnos_inspirados as $himno): ?>
                    <a href="<?= BASE_URL ?>vistas/visitas/himno-inspirado.php?numero=<?= $himno['numero'] ?>" class="himno-card">
                        <div class="himno-numero">#<?= $himno['numero'] ?></div>
                        <div class="himno-titulo"><?= htmlspecialchars($himno['titulo']) ?></div>

                        <?php if (!empty($himno['autor'])): ?>
                            <div class="himno-meta">
                                <i class="bi bi-person-circle"></i>
                                <span><?= htmlspecialchars($himno['autor']) ?></span>
                            </div>
                        <?php endif; ?>

                        <i class="bi bi-play-circle-fill himno-icon"></i>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Scroll to Top -->
    <div class="scroll-top" id="scrollTop" onclick="scrollToTop()">
        <i class="bi bi-arrow-up"></i>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Filtrar himnos
        function filtrarHimnos() {
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            const cards = document.querySelectorAll('.himno-card');
            let visibles = 0;

            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                if (text.includes(searchInput)) {
                    card.style.display = 'block';
                    visibles++;
                } else {
                    card.style.display = 'none';
                }
            });

            document.getElementById('mostrandoHimnos').textContent = visibles;
        }

        // Scroll to top
        window.addEventListener('scroll', function () {
            const scrollTop = document.getElementById('scrollTop');
            if (window.pageYOffset > 300) {
                scrollTop.classList.add('show');
            } else {
                scrollTop.classList.remove('show');
            }
        });

        function scrollToTop() {
            window.scrollTo({
</body>

</html >