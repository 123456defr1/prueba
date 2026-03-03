<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lección 1 - Hacer notar que somos pecadores</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
            --text-dark: #1f2937;
            --bg-light: #fef3c7;
        }

        body {
            background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 80px;
            padding-bottom: 60px;
        }

        /* Header fijo */
        .lesson-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            padding: 20px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(116, 29, 45, 0.3);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .lesson-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 20px;
            border-radius: 50px;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .lesson-title-header {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid white;
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            background: white;
            color: var(--primary-color);
            transform: translateX(-5px);
        }

        /* Contenedor principal */
        .lesson-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Card principal */
        .lesson-card {
            background: white;
            border-radius: 25px;
            padding: 60px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            border: 3px solid var(--accent-gold);
        }

        .lesson-card::before {
            content: '📖';
            position: absolute;
            font-size: 200px;
            opacity: 0.03;
            top: -50px;
            right: -30px;
            transform: rotate(15deg);
        }

        .lesson-number {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            padding: 15px 30px;
            border-radius: 20px;
            display: inline-block;
            font-weight: 800;
            font-size: 1.2rem;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(116, 29, 45, 0.3);
        }

        .lesson-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 40px;
            line-height: 1.3;
            position: relative;
            z-index: 1;
        }

        .intro-text {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #4b5563;
            background: linear-gradient(to right, #fef3c7, transparent);
            padding: 20px;
            border-left: 4px solid var(--accent-gold);
            border-radius: 10px;
            margin-bottom: 40px;
            font-style: italic;
        }

        /* Secciones */
        .section {
            margin-bottom: 50px;
            padding: 30px;
            background: linear-gradient(to bottom, #fffbeb, #ffffff);
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .section::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            background: linear-gradient(to bottom, var(--primary-color), var(--accent-gold));
        }

        .section:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .section-number {
            background: var(--accent-gold);
            color: var(--text-dark);
            padding: 8px 20px;
            border-radius: 50px;
            display: inline-block;
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        .section-content {
            font-size: 1.1rem;
            line-height: 1.9;
            color: #374151;
        }

        /* Sub-secciones */
        .subsection {
            margin: 25px 0;
            padding: 20px 25px;
            background: white;
            border-radius: 15px;
            border-left: 4px solid var(--primary-light);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .subsection-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary-light);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .subsection-title::before {
            content: '•';
            color: var(--accent-gold);
            font-size: 2rem;
            font-weight: bold;
        }

        .verse {
            background: #f9fafb;
            padding: 15px 20px;
            border-radius: 10px;
            margin: 10px 0;
            font-style: italic;
            color: #6b7280;
            border-left: 3px solid var(--accent-gold);
        }

        /* Progress bar */
        .progress-indicator {
            position: fixed;
            top: 76px;
            left: 0;
            right: 0;
            height: 4px;
            background: rgba(255, 255, 255, 0.3);
            z-index: 999;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-gold));
            width: 0%;
            transition: width 0.1s;
        }

        /* Botón flotante */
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
            font-size: 1.5rem;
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
            .lesson-card {
                padding: 30px 20px;
            }

            .lesson-title {
                font-size: 1.8rem;
            }

            .section-title {
                font-size: 1.4rem;
            }

            .header-content {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>

<body>
    <!-- Progress Bar -->
    <div class="progress-indicator">
        <div class="progress-fill" id="progressBar"></div>
    </div>

    <!-- Header -->
    <header class="lesson-header">
        <div class="header-content">
            <a href="/iglesia/doctrina" class="btn-back">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
            <span class="lesson-badge">📖 Preparación Bautismal</span>
        </div>
    </header>

    <!-- Contenido -->
    <div class="lesson-container">
        <div class="lesson-card">
            <div class="lesson-number">Lección 1</div>
            <h1 class="lesson-title">Hacer notar que somos pecadores</h1>

            <div class="intro-text">
                En vista de que estas lecciones tienen por objeto prepararlo para su bautismo, le son expuestas a fin de
                que pueda entender esencialmente los temas; por consiguiente, es necesario que dedique una parte de su
                tiempo para estudiar estas lecciones, pues es muy importante que las indicaciones que aquí encontrará
                sean parte de su vida y para que en usted se efectúe un verdadero bautismo.
            </div>

            <!-- Sección 1 -->
            <div class="section">
                <div class="section-number">1</div>
                <h2 class="section-title">USTED ES PECADOR</h2>
                <div class="section-content">
                    <p>Lo primero que usted debe entender y aceptar es: que su actual condición es de pecado, por dos
                        razones:</p>

                    <div class="subsection">
                        <h4 class="subsection-title">Por la naturaleza humana de la cual procede</h4>
                        <div class="verse">
                            Salmo 51:5 - "He aquí en maldad he sido formado y en pecado me concibió mi madre."
                        </div>
                        <div class="verse">
                            Génesis 8:21 - "...Porque el intento del corazón del hombre es malo desde su juventud."
                        </div>
                        <div class="verse">
                            Romanos 5:12 - "Por tanto, así como el pecado entró en el mundo por medio de un hombre, y
                            por medio del pecado la muerte, así también la muerte alcanzó a todos los hombres, por
                            cuanto todos pecaron."
                        </div>
                    </div>

                    <div class="subsection">
                        <h4 class="subsection-title">Porque ha practicado el pecado</h4>
                        <div class="verse">
                            Romanos 3:9-23; 1ª Juan 1:10
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección 2 -->
            <div class="section">
                <div class="section-number">2</div>
                <h2 class="section-title">¿QUÉ ES PECADO?</h2>
                <div class="section-content">
                    <p>Pecado es un error que el humano comete, y con el cual contradice la voluntad de Dios.
                        Consideremos algunos ejemplos:</p>

                    <div class="subsection">
                        <h4 class="subsection-title">Es saber hacer lo bueno y no hacerlo</h4>
                        <div class="verse">Santiago 4:17</div>
                    </div>

                    <div class="subsection">
                        <h4 class="subsection-title">Es la transgresión de la ley</h4>
                        <div class="verse">1ª Juan 3:4</div>
                    </div>

                    <div class="subsection">
                        <h4 class="subsection-title">Toda maldad</h4>
                        <div class="verse">1ª Juan 5:17</div>
                    </div>

                    <p style="margin-top: 20px;">Si, toda maldad ya sea física o mental, es pecado delante de Dios. Por
                        medio de la conciencia se sabe qué es lo bueno y al no obedecer se peca. Romanos 2:14-15.</p>
                </div>
            </div>

            <!-- Sección 3 -->
            <div class="section">
                <div class="section-number">3</div>
                <h2 class="section-title">EFECTOS DEL PECADO</h2>
                <div class="section-content">
                    <p>Toda acción que la persona efectúa en la cual está involucrada la voluntad de Dios, tendrá su
                        justa recompensa. ¿Cuál será la recompensa para quienes contradicen la voluntad de Dios?
                        Miremos:</p>

                    <div class="subsection">
                        <h4 class="subsection-title">Es estar destituido de la gloria de Dios</h4>
                        <div class="verse">Romanos 3:23</div>
                    </div>

                    <div class="subsection">
                        <h4 class="subsection-title">La paga del pecado es muerte</h4>
                        <div class="verse">Romanos 6:23</div>
                    </div>

                    <p style="margin-top: 20px;">Usted debe tener muy en cuenta que, si muere en su condición de pecado,
                        no tendrá parte en el reino de Dios, por lo tanto, necesita aceptar el único medio de remisión
                        que Dios le ofrece para el perdón de sus pecados.</p>
                </div>
            </div>

            <!-- Sección 4 -->
            <div class="section">
                <div class="section-number">4</div>
                <h2 class="section-title">EL MEDIO QUE DIOS OFRECE PARA LIMPIAR SUS PECADOS</h2>
                <div class="section-content">
                    <p>El medio que Dios brinda para perdonar al pecador es gratuitamente, por su gracia y por la sangre
                        de nuestro Señor Jesucristo. Dios solamente pide tener fe en su Hijo, merecíamos la muerte, pero
                        él murió por nosotros.</p>

                    <div class="subsection">
                        <h4 class="subsection-title">Por medio de la sangre de Cristo se obtiene el perdón de los
                            pecados</h4>
                        <div class="verse">Efesios 1:7</div>
                    </div>

                    <div class="subsection">
                        <h4 class="subsection-title">Cristo Jesús vino al mundo para salvar a los pecadores</h4>
                        <div class="verse">1ª Timoteo 2:6</div>
                    </div>
                </div>
            </div>

            <!-- Sección 5 -->
            <div class="section">
                <div class="section-number">5</div>
                <h2 class="section-title">¿CUÁNDO ES QUE EL PECADOR ACEPTA EL MEDIO DE REMISIÓN?</h2>
                <div class="section-content">
                    <p>La persona que acepta el único medio de remisión de pecados que Dios ofrece, lo demuestra cuando
                        es sumergida en las aguas del bautismo.</p>
                    <div class="verse">Hechos 2:37-38</div>

                    <p style="margin-top: 20px;">La persona que no acepta el bautismo, demuestra con su forma de
                        proceder que no acepta la sangre de Jesucristo para remisión de sus pecados. La aceptación es
                        interna silenciosa en el corazón, como dice: Romanos 10:10.</p>

                    <div class="verse">
                        "Porque con el corazón se cree para justicia, y con la boca se confiesa para salvación."
                    </div>

                    <p style="margin-top: 20px;">Pero la señal evidente de esta aceptación la da la persona cuando es
                        bautizado.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll to top -->
    <div class="scroll-top" id="scrollTop" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
        <i class="bi bi-arrow-up"></i>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Progress bar al hacer scroll
        window.addEventListener('scroll', () => {
            const winScroll = document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            document.getElementById('progressBar').style.width = scrolled + '%';

            // Mostrar botón scroll-to-top
            const scrollTopBtn = document.getElementById('scrollTop');
            if (window.scrollY > 300) {
                scrollTopBtn.classList.add('show');
            } else {
                scrollTopBtn.classList.remove('show');
            }
        });
    </script>
</body>

</html>