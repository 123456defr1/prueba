<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lección 4 - ¿Por qué al venir a la Iglesia de Dios usted tiene que bautizarse?</title>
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

        .verse {
            background: #f9fafb;
            padding: 15px 20px;
            border-radius: 10px;
            margin: 10px 0;
            font-style: italic;
            color: #6b7280;
            border-left: 3px solid var(--accent-gold);
        }

        .church-list {
            background: #fef3c7;
            padding: 25px;
            border-radius: 15px;
            margin: 20px 0;
        }

        .church-list h4 {
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        .church-list ul {
            columns: 1;
            column-gap: 20px;
            margin: 0;
            padding-left: 20px;
        }

        .church-list li {
            break-inside: avoid;
            margin: 8px 0;
            font-size: 0.95rem;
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

        @media(max-width:768px) {
            .lesson-card {
                padding: 30px 20px;
            }

            .lesson-title {
                font-size: 1.8rem;
            }

            .church-list ul {
                columns: 1;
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
            <a href="/iglesia/doctrina" class="btn-back"><i class="bi bi-arrow-left"></i> Volver</a>
            <span class="lesson-badge">📖 Preparación Bautismal</span>
        </div>
    </header>
    <div class="lesson-container">
        <div class="lesson-card">
            <div class="lesson-number">Lección 4</div>
            <h1 class="lesson-title">¿Por qué al venir a la Iglesia de Dios usted tiene que bautizarse?</h1>
            <div class="intro-text">
                Si usted ha sido de algún grupo evangélico debe analizar detenidamente esta lección, para que entienda
                por qué razón debe ser bautizado en la <strong>Iglesia de Dios</strong>. Concretemos únicamente en tres
                puntos para comprender mejor.
            </div>

            <div class="section">
                <div class="section-number">1</div>
                <h2 class="section-title">PORQUE ANTERIORMENTE FUIMOS BAUTIZADOS EN UN CUERPO EXTRAÑO</h2>
                <div class="section-content">
                    <p><strong>a)</strong> Según la Palabra de Dios, solamente una es la congregación de Dios.</p>
                    <div class="verse">Ester 3:8; Efesios 4:4; Cantares 6:8-9</div>

                    <p style="margin-top:20px;"><strong>b)</strong> Quedó fundada por nuestro Señor Jesucristo en
                        Jerusalén en el año 30 D.C.</p>
                    <div class="verse">Mateo 16:18</div>

                    <p style="margin-top:20px;"><strong>c)</strong> Cristo anunció que vendrían falsos Cristos (Mateo
                        24:4-5), falsos profetas (Mateo 7:15). El apóstol Pedro anunció que vendrían falsos maestros (2ª
                        Pedro 2:1,3). Pablo anunció que vendrían lobos rapaces (Hechos 20:29-30). Juan también anunció
                        la falsedad religiosa (1ª Juan 4:1; 2:18).</p>

                    <div class="church-list">
                        <h4><i class="bi bi-list-check"></i> Listado de organizaciones religiosas con sus respectivas
                            fechas de origen:</h4>
                        <ul>
                            <li>1. Iglesia Católica – Roma – 538 D.C. – Justiniano</li>
                            <li>2. Anabautista – Alemania – 1521 D.C. – Nicolás Stok</li>
                            <li>3. Luterana – Alemania – 1524 D.C. – Martín Lutero</li>
                            <li>4. Anglicana – Inglaterra – 1533 D.C. – Juan Knot</li>
                            <li>5. Episcopal – Inglaterra – 1534 D.C. – Enrique Octavo</li>
                            <li>6. Unitaria Colarius – Alemania – 1540 D.C.</li>
                            <li>8. Bautista – Rhodelland – 1639 D.C. – Roger William</li>
                            <li>9. Quaqueros – Inglaterra – 1648 – George Fox</li>
                            <li>10. Iglesia Metodista Episcopal – Inglaterra – 1780 – John Wesley</li>
                            <li>11. Iglesia Bautista Libre – Hawpshre – 1780 – Benjamín Randall</li>
                            <li>12. Iglesia Cambellista Cambell – Virginia – 1813 – Alex</li>
                            <li>13. Iglesia Metodista Reforma – Vermont – 1814 – Desconocido</li>
                            <li>14. Iglesia Metodista – E.E.U.U. – 1820 – Desconocido</li>
                            <li>15. Iglesia de Salvación – E.E.U.U. – 1829 – Guillermo Both</li>
                            <li>16. Iglesia Metodista Protestante – E.E.U.U. – 1830 – Desconocido</li>
                            <li>17. Iglesia Mormones – E.E.U.U. – 1830 – José Smith</li>
                            <li>18. Presbiteriana – E.E.U.U. – 1840 – Desconocido</li>
                            <li>19. Metodista Wesleyana – E.E.U.U. – 1843 – Desconocido</li>
                            <li>20. Adventista del 7° día – E.E.U.U. – 1844 – Helen G. White</li>
                            <li>21. Testigos de Jehová – E.E.U.U. – 1872 – Charles T. Russell</li>
                            <li>22. Iglesia del Nazareno – E.E.U.U. – 1890 – Desconocido</li>
                            <li>23. Fe Bahai – Persia – 1900 – Bahai</li>
                            <li>24. De la Profecía Universal – E.E.U.U. – 1903 – Tomibon</li>
                            <li>25. Iglesia Alfa y Omega – E.E.U.U. – 1904 – Bell Bright</li>
                            <li>26. Iglesia Pentecostal – México – 1912 – Aarón Joaquín</li>
                            <li>27. Asambleas de Dios – E.E.U.U. – 1917 – Presbiterianos</li>
                            <li>28. Misión Cristiana Elim – Guatemala – 1961 – Moisés Ríos</li>
                        </ul>
                    </div>

                    <p style="margin-top:20px;">La mayoría de grupos religiosos no están de acuerdo en guardar los
                        mandamientos de Dios, según la interpretación que dan a Efesios 2:8, olvidando lo que dice 1ª
                        Juan 2:3-4.</p>

                    <p>Además, muchas agrupaciones religiosas enseñan que la salvación no se pierde a pesar de cometer
                        pecado, basándose en 1ª Juan 2:1, pero olvidan lo que dice Apocalipsis 3:5.</p>

                    <p>Este sistema de creer da por resultado pastores adúlteros, fornicarios, mundanos, etc. Estos
                        mismos son los que forman nuevas agrupaciones. Estos son los pastores que bautizan a personas
                        sinceras que desean buscar a Dios.</p>
                    <div class="verse">Proverbios 28:9; Judas verso 4</div>
                </div>
            </div>

            <div class="section">
                <div class="section-number">3</div>
                <h2 class="section-title">PORQUE POR MEDIO DEL BAUTISMO SOMOS AÑADIDOS A LA IGLESIA DE DIOS</h2>
                <div class="section-content">
                    <p>El bautismo que recibimos en esos cuerpos extraños por ministros que violan los mandamientos de
                        Dios, no tiene valor. Es necesario ser bautizado en la Iglesia de Dios para ser añadido a ella.
                    </p>
                    <div class="verse">Hechos 2:41; 1ª Corintios 12:13 y 27</div>

                    <p style="margin-top:20px;">Aun Pablo fue necesario que recibiera el bautismo para que ingresara al
                        cuerpo de la Iglesia.</p>
                    <div class="verse">Hechos 9:18</div>

                    <p
                        style="margin-top:20px;padding:20px;background:linear-gradient(to right,#fef3c7,transparent);border-left:4px solid var(--accent-gold);border-radius:10px;">
                        <strong>Conclusión:</strong> Esperamos, estimado lector, que al estudiar esta lección se haya
                        formado una conciencia clara de lo que requiere nuestro Salvador.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="scroll-top" id="scrollTop" onclick="window.scrollTo({top: 0, behavior: 'smooth'})"><i
            class="bi bi-arrow-up"></i></div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>window.addEventListener('scroll', () => { const w = document.documentElement.scrollTop; const h = document.documentElement.scrollHeight - document.documentElement.clientHeight; const s = (w / h) * 100; document.getElementById('progressBar').style.width = s + '%'; const b = document.getElementById('scrollTop'); if (window.scrollY > 300) { b.classList.add('show'); } else { b.classList.remove('show'); } });</script>
</body>

</html>