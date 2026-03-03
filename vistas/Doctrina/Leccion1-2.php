<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lección 2 - ¿Qué se necesita para ser bautizado?</title>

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
            background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 80px;
            padding-bottom: 60px;
        }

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

        .lesson-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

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

        .section {
            margin-bottom: 50px;
            padding: 30px;
            background: linear-gradient(to bottom, #fffbeb, #ffffff);
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            position: relative;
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
        }

        .scroll-top.show {
            display: flex;
        }

        @media (max-width: 768px) {
            .lesson-card {
                padding: 30px 20px;
            }

            .lesson-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>

<body>
    <div class="progress-indicator">
        <div class="progress-fill" id="progressBar"></div>
    </div>

    <header class="lesson-header">
        <div class="header-content">
            <a href="/iglesia/doctrina" class="btn-back">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
            <span class="lesson-badge">📖 Preparación Bautismal</span>
        </div>
    </header>

    <div class="lesson-container">
        <div class="lesson-card">
            <div class="lesson-number">Lección 2</div>
            <h1 class="lesson-title">¿Qué se necesita para ser bautizado?</h1>

            <div class="intro-text">
                Tenga presente que si usted desea obtener un verdadero bautismo deberá tener plena conciencia de sus
                deberes delante del Señor; además de eso, se le recomienda que ponga todo empeño en la obediencia que el
                Señor demanda, de esta manera su bautismo será el fruto de una conciencia sincera delante de Dios.
            </div>

            <h2 class="section-title">ALGUNOS DE LOS REQUISITOS PARA SER BAUTIZADOS SON:</h2>

            <!-- Requisito 1 -->
            <div class="section">
                <div class="section-number">1</div>
                <h3 class="section-title">TENER FE</h3>
                <div class="section-content">
                    <p>El requisito para ser bautizado es tener fe; fe en Dios, Hebreos 11:6; fe en Cristo, Romanos
                        3:22.</p>

                    <p><strong>Tener fe en Dios</strong> significa estar seguro que él diseñó el Plan de Salvación para
                        la humanidad, entregando a su Hijo Jesucristo.</p>
                    <div class="verse">Juan 3:16</div>

                    <p><strong>Tener fe en Cristo</strong> significa creer y estar plenamente seguro que su sangre
                        limpiará de todo pecado a la persona que se bautiza porque desea agradar a Dios.</p>

                    <p>Por medio de la fe, la persona manifiesta dos manifestaciones: Arrepentimiento y Conversión.</p>
                </div>
            </div>

            <!-- Requisito 2 -->
            <div class="section">
                <div class="section-number">2</div>
                <h3 class="section-title">ARREPENTIMIENTO</h3>
                <div class="section-content">
                    <p>El arrepentimiento se puede explicar a través de algunos conceptos teológicos entre los cuales
                        podemos enumerar los siguientes:</p>

                    <div class="subsection">
                        <h4 class="subsection-title">Sentimiento sincero del corazón</h4>
                        <p>Arrepentimiento es un sentimiento sincero que emana del corazón, el cual es la manifestación
                            de la fe en nuestro Señor Jesucristo.</p>
                    </div>

                    <div class="subsection">
                        <h4 class="subsection-title">Comprensión de estar alejado de Dios</h4>
                        <p>El arrepentimiento lo manifiesta la persona cuando ha comprendido que su vida ha estado
                            alejada de Dios y que por eso se allega a él, en forma humilde a suplicar de su misericordia
                            y perdón.</p>
                    </div>

                    <div class="subsection">
                        <h4 class="subsection-title">Pesar o remordimiento</h4>
                        <p>Arrepentimiento es el pesar o remordimiento que se siente por haber hecho lo contrario a la
                            voluntad de Dios.</p>
                    </div>

                    <div class="subsection">
                        <h4 class="subsection-title">Decisión de cambiar</h4>
                        <p>El arrepentimiento lo manifiesta la persona cuando deja el camino de perdición con el
                            propósito de entregarse a Dios para obedecerle.</p>
                    </div>
                </div>
            </div>

            <!-- Requisito 3 -->
            <div class="section">
                <div class="section-number">3</div>
                <h3 class="section-title">LA CONVERSIÓN</h3>
                <div class="section-content">
                    <div class="subsection">
                        <h4 class="subsection-title">Cambio de condición</h4>
                        <p>La conversión significa renovar o cambiar una cosa por otra, para nuestro caso, conversión
                            significa: Cambiar la condición de pecador a la condición de santidad.</p>
                        <div class="verse">Efesios 4:22-24</div>
                    </div>

                    <div class="subsection">
                        <h4 class="subsection-title">Cambio personal voluntario</h4>
                        <p>La conversión personal es un cambio que no debe ser forzado por iniciativa de otra persona,
                            más bien debe ser un motivo nacido de la condición individual que le ha hecho meditar en que
                            la vida alejada de Dios tiene consecuencias funestas para nuestras almas.</p>
                        <div class="verse">1ª Tesalonicenses 1:9</div>
                    </div>

                    <div class="subsection">
                        <h4 class="subsection-title">No requiere conocimiento teológico completo</h4>
                        <p>La conversión no se logra simplemente por medios teológicos, es decir, que para que usted
                            logre su conversión no necesita conocer toda la palabra de Dios, basta que simplemente
                            comprenda el propósito de la obra realizada por Cristo para su bien y lo acepte como su
                            Salvador personal.</p>
                        <div class="verse">Hechos 11:21</div>
                    </div>

                    <p
                        style="margin-top: 25px; padding: 20px; background: linear-gradient(to right, #fef3c7, transparent); border-left: 4px solid var(--accent-gold); border-radius: 10px;">
                        <strong>Conclusión:</strong> La fe que deposite en Cristo hará que usted acepte su sacrificio
                        con todo su corazón. La sinceridad con que usted actúe le producirá un verdadero arrepentimiento
                        y esto le proporcionará la conversión.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="scroll-top" id="scrollTop" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
        <i class="bi bi-arrow-up"></i>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.addEventListener('scroll', () => {
            const winScroll = document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            document.getElementById('progressBar').style.width = scrolled + '%';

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