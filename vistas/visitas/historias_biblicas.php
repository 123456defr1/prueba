<?php
// Historias B&iacute;blicas - Departamento Femenil
include_once(__DIR__ . "/../../config/config.php");
include_once(__DIR__ . "/header.php");
?>

    <title>Historias de Fe - Mujeres de la Biblia</title>
    
    <!-- Femenil Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Great+Vibes&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --femenil-gold: #D4A574;
            --femenil-ivory: #FFF8F0;
            --femenil-charcoal: #3D3D3D;
            --femenil-rose-deep: #C95B7D;
            --femenil-sage: #6B9080;
            --femenil-terracotta: #D88A6F;
            --femenil-cream: #FFFBF5;
        }

        body {
            background: linear-gradient(135deg, var(--femenil-cream) 0%, #FFF0E6 100%);
            color: var(--femenil-charcoal);
            font-family: 'Lato', sans-serif;
            padding-top: 80px;
        }

        .editorial-font {
            font-family: 'Great Vibes', cursive;
            color: var(--femenil-rose-deep);
        }
        
        .serif-font {
            font-family: 'Playfair Display', serif;
        }

        .hero-small {
            background: linear-gradient(135deg, #FFF5F0 0%, #FFE8E0 100%);
            padding: 80px 0;
            text-align: center;
            border-bottom: 1px solid rgba(212, 165, 116, 0.3);
        }

        .story-card {
            background: white;
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            height: 100%;
        }
        
        .story-card:hover {
            transform: translateY(-5px);
        }

        .story-img-placeholder {
            height: 200px;
            background-color: var(--femenil-sage);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }

        .btn-back {
            color: var(--femenil-charcoal);
            text-decoration: none;
            transition: color 0.3s;
        }
        .btn-back:hover {
            color: var(--femenil-rose-deep);
        }
    </style>
</head>
<body>

    <!-- Hero -->
    <section class="hero-small">
        <div class="container">
            <h1 class="display-3 editorial-font mb-3">Mujeres de Fe</h1>
            <p class="lead serif-font text-terracotta">Legado eterno en las p&aacute;ginas de la historia</p>
        </div>
    </section>

    <!-- Contenido -->
    <section class="py-5">
        <div class="container">
            <div class="mb-4">
                <a href="departamento.php?tipo=femenil" class="btn-back">
                    <i class="bi bi-arrow-left me-2"></i> Volver al Departamento
                </a>
            </div>

            <div class="row g-5">
                <!-- Ester -->
                <div class="col-md-6 mb-4">
                    <div class="story-card">
                        <div class="story-img-placeholder" style="background: linear-gradient(135deg, #C95B7D, #D88A6F);">
                            <span class="serif-font">E</span>
                        </div>
                        <div class="p-4">
                            <h2 class="serif-font text-gold">Reina Ester</h2>
                            <h6 class="text-muted text-uppercase small mb-3">Libro de Ester</h6>
                            <p>Ester, una joven jud&iacute;a hu&eacute;rfana, se convirti&oacute; en reina de Persia en un tiempo donde su pueblo enfrentaba la extinci&oacute;n. Arriesgando su propia vida al presentarse ante el rey sin ser llamada, pronunci&oacute; las famosas palabras "Y si perezco, que perezca".</p>
                            <p>Su valent&iacute;a, ayuno y sabidur&iacute;a estrat&eacute;gica salvaron a toda su naci&oacute;n. Nos ense&ntilde;a que Dios nos pone en lugares estrat&eacute;gicos "para un momento como este".</p>
                        </div>
                    </div>
                </div>

                <!-- Rut -->
                <div class="col-md-6 mb-4">
                    <div class="story-card">
                        <div class="story-img-placeholder" style="background: linear-gradient(135deg, #D4A574, #6B9080);">
                            <span class="serif-font">R</span>
                        </div>
                        <div class="p-4">
                            <h2 class="serif-font text-gold">Rut la Moabita</h2>
                            <h6 class="text-muted text-uppercase small mb-3">Libro de Rut</h6>
                            <p>Rut es un ejemplo supremo de lealtad y amor redentor. Tras quedar viuda, decidi&oacute; no abandonar a su suegra Noem&iacute;, declarando "Tu pueblo ser&aacute; mi pueblo, y tu Dios mi Dios".</p>
                            <p>Como extranjera en Israel, trabaj&oacute; humildemente espigando campos. Su car&aacute;cter virtuoso llam&oacute; la atenci&oacute;n de Booz, su pariente redentor. De su linaje nacer&iacute;a el Rey David y, finalmente, Jes&uacute;s.</p>
                        </div>
                    </div>
                </div>

                <!-- Ana -->
                <div class="col-md-6 mb-4">
                    <div class="story-card">
                        <div class="story-img-placeholder" style="background: linear-gradient(135deg, #6B9080, #C95B7D);">
                            <span class="serif-font">A</span>
                        </div>
                        <div class="p-4">
                            <h2 class="serif-font text-gold">Ana</h2>
                            <h6 class="text-muted text-uppercase small mb-3">1 Samuel 1-2</h6>
                            <p>Ana sufri&oacute; durante a&ntilde;os la burla por su esterilidad. En medio de su profunda angustia, derram&oacute; su alma ante Dios en el templo, prometiendo dedicar su hijo al servicio divino.</p>
                            <p>Dios escuch&oacute; su oraci&oacute;n y naci&oacute; Samuel, uno de los profetas m&aacute;s grandes de Israel. Ana cumpli&oacute; su promesa, entregando a su hijo peque&ntilde;o al servicio del templo, demostrando que la verdadera adoraci&oacute;n implica sacrificio y entrega total.</p>
                        </div>
                    </div>
                </div>

                <!-- Mar&iacute;a -->
                <div class="col-md-6 mb-4">
                    <div class="story-card">
                        <div class="story-img-placeholder" style="background: linear-gradient(135deg, #8B5A73, #D4A574);">
                            <span class="serif-font">M</span>
                        </div>
                        <div class="p-4">
                            <h2 class="serif-font text-gold">Mar&iacute;a de Nazaret</h2>
                            <h6 class="text-muted text-uppercase small mb-3">Los Evangelios</h6>
                            <p>Una joven humilde elegida para la tarea m&aacute;s grande de la historia: ser la madre del Salvador. Su respuesta al &aacute;ngel Gabriel, "H&aacute;gase en m&iacute; conforme a tu palabra", resuena a trav&eacute;s de los siglos como el ep&iacute;tome de la sumisi&oacute;n y fe.</p>
                            <p>Mar&iacute;a guard&oacute; muchas cosas en su coraz&oacute;n, permaneciendo fiel desde el pesebre hasta la cruz, testificando el cumplimiento de las promesas de Dios.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <p class="serif-font fst-italic text-muted">A&ntilde;adiremos m&aacute;s historias inspiradoras pronto.</p>
            </div>
        </div>
    </section>

    <!-- Footer simple -->
    <footer class="bg-white py-4 text-center border-top">
        <p class="small text-muted mb-0">Departamento Femenil - Iglesia de Dios</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
