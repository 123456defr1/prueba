<?php
if (!defined('BASE_URL')) {
    include_once(__DIR__ . "/../../config/config.php");
    include_once(__DIR__ . "/header.php");
    $direct_access = true;
}
?>
    <!-- Acerca de Styles -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #741d2d;
            --primary-light: #a02838;
            --gold: #fbbf24;
            --dark: #1f2937;
        }

        body {
            color: #333;
            background-color: #f9fafb !important;
        }

        /* HERO SECTION */
        .page-hero {
            background: linear-gradient(rgba(116, 29, 45, 0.85), rgba(116, 29, 45, 0.95)), url('../Imagenes/ImagenPrincipal.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 80px 0;
            text-align: center;
            margin-bottom: 3rem;
            margin-top: -20px;
        }

        .page-title {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .page-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        /* CARDS */
        .info-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            padding: 2rem;
            height: 100%;
            transition: transform 0.3s ease;
            border-top: 4px solid var(--gold);
        }

        .info-card:hover {
            transform: translateY(-5px);
        }

        .card-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .card-title {
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--dark);
        }

        /* VALUES SECTION */
        .values-section {
            background-color: white;
            padding: 4rem 0;
            margin-top: 3rem;
        }

        .value-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }

        .value-icon {
            background-color: rgba(251, 191, 36, 0.2);
            color: var(--gold-dark);
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        /* CONTACT SECTION */
        .contact-preview {
            background: var(--dark);
            color: white;
            padding: 3rem;
            border-radius: 1rem;
            margin-top: 3rem;
            text-align: center;
        }
    </style>
</head>

<body>

    <header class="page-hero">
        <div class="container">
            <h1 class="page-title">Acerca de Nosotros</h1>
            <p class="page-subtitle">Conoce m&aacute;s sobre la Iglesia de Dios, nuestra misi&oacute;n y los valores que nos gu&iacute;an.</p>
        </div>
    </header>

    <div class="container mb-5">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="info-card">
                    <div class="card-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h3 class="card-title">Qui&eacute;nes Somos</h3>
                    <p class="text-secondary">
                        Somos una congregaci&oacute;n cristiana fundamentada en las ense&ntilde;anzas b&iacute;blicas. 
                        Nuestra comunidad busca vivir y compartir el evangelio de Jesucristo, 
                        fomentando el amor al pr&oacute;jimo y el servicio desinteresado. 
                        Creemos en la importancia de la familia y en el crecimiento espiritual constante.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-card">
                    <div class="card-icon">
                        <i class="bi bi-book-half"></i>
                    </div>
                    <h3 class="card-title">Nuestra Fe</h3>
                    <p class="text-secondary">
                        Basamos nuestra fe en las Sagradas Escrituras como la &uacute;nica regla de fe y conducta.
                        Observamos los mandamientos de Dios y el testimonio de Jesucristo.
                        Creemos en un Dios &uacute;nico y verdadero, y en su hijo Jesucristo como nuestro Salvador.
                        Esperamos la segunda venida de Cristo y el establecimiento de su reino.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <img src="<?= BASE_URL ?>vistas/Imagenes/galeria/bautismo.jpg" onerror="this.src='<?= BASE_URL ?>vistas/Imagenes/ImagenPrincipal.jpg'" alt="Valores" class="img-fluid rounded-4 shadow-lg">
                </div>
                <div class="col-lg-7 ps-lg-5">
                    <h2 class="fw-bold mb-4 text-dark">Nuestros Valores</h2>
                    
                    <div class="value-item">
                        <div class="value-icon"><i class="bi bi-heart-fill"></i></div>
                        <div>
                            <h5 class="fw-bold">Amor</h5>
                            <p class="text-secondary mb-0">Demostramos el amor de Dios en nuestras acciones diarias hacia todos.</p>
                        </div>
                    </div>

                    <div class="value-item">
                        <div class="value-icon"><i class="bi bi-shield-check"></i></div>
                        <div>
                            <h5 class="fw-bold">Integridad</h5>
                            <p class="text-secondary mb-0">Vivimos con honestidad y transparencia, fieles a nuestros principios.</p>
                        </div>
                    </div>

                    <div class="value-item">
                        <div class="value-icon"><i class="bi bi-people"></i></div>
                        <div>
                            <h5 class="fw-bold">Servicio</h5>
                            <p class="text-secondary mb-0">Estamos comprometidos a servir a nuestra comunidad y a los necesitados.</p>
                        </div>
                    </div>

                     <div class="value-item">
                        <div class="value-icon"><i class="bi bi-lightbulb-fill"></i></div>
                        <div>
                            <h5 class="fw-bold">Esperanza</h5>
                            <p class="text-secondary mb-0">Compartimos la esperanza de la vida eterna y el reino de Dios.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Leadership/Structure Brief -->
    <div class="container my-5">
        <div class="contact-preview">
            <h2 class="fw-bold mb-3">&iquest;Quieres saber m&aacute;s?</h2>
            <p class="mb-4 opacity-75">
                Explora nuestra historia detallada o conoce c&oacute;mo est&aacute; organizado nuestro gobierno eclesi&aacute;stico.
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="historia" class="btn btn-outline-light px-4 py-2 rounded-pill fw-medium">
                    <i class="bi bi-clock-history me-2"></i>Nuestra Historia
                </a>
                <a href="gobierno" class="btn btn-warning text-dark px-4 py-2 rounded-pill fw-bold">
                    <i class="bi bi-buildings me-2"></i>Gobierno
                </a>
            </div>
        </div>
    </div>

    </div>

<?php
if (isset($direct_access) && $direct_access) {
    include_once(__DIR__ . "/footer.php");
}
?>
