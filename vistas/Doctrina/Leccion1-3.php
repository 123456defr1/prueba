<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lección 3 - Símbolos del bautismo</title>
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
            <div class="lesson-number">Lección 3</div>
            <h1 class="lesson-title">Símbolos del bautismo</h1>
            <div class="intro-text">
                En esta ocasión se estudiará algunos símbolos del bautismo, con el propósito de que toda persona que
                desee realizar su bautismo esté consciente de lo que esto significa, para que su vida cristiana sea un
                verdadero éxito.
            </div>

            <div class="section">
                <div class="section-number">1</div>
                <h2 class="section-title">BAUTIZARSE SIGNIFICA MORIR</h2>
                <div class="section-content">
                    <p>La palabra "Bautizar" se deriva del latín "Baptizarre" que significa "sumergir". Por esta razón
                        al momento de bautizar a una persona se le sumerge totalmente en el agua, es decir se le
                        sepulta.</p>
                    <div class="verse">Romanos 6:4</div>

                    <p style="margin-top:20px;">Pero este término de morir no debe aplicarse únicamente al momento de
                        sumergir a la persona en el agua, verdaderamente la persona debe morir. ¿Qué es lo que muere en
                        el bautismo? Lo que muere es el viejo hombre, la antigua personalidad de pecado.</p>
                    <div class="verse">Efesios 4:22; 2ª Corintios 5:17</div>

                    <p style="margin-top:20px;">Como ya hemos reconocido que nuestra condición es de pecado y nos hemos
                        arrepentido de ese sistema de vida, y ese mismo arrepentimiento ha hecho que nos convirtamos a
                        Dios, esto mismo da por resultado nuestra muerte al pecado.</p>
                    <div class="verse">Romanos 6:2; 6:11</div>

                    <p
                        style="margin-top:20px;padding:20px;background:linear-gradient(to right,#fef3c7,transparent);border-left:4px solid var(--accent-gold);border-radius:10px;">
                        <strong>Importante:</strong> El nuevo hombre, es el que debe salir de las aguas bautismales. El
                        hombre que ha sido engendrado por la voluntad de Dios.
                    </p>
                    <div class="verse">Juan 1:13; Efesios 4:24</div>
                </div>
            </div>

            <div class="section">
                <div class="section-number">2</div>
                <h2 class="section-title">BAUTIZARSE SIGNIFICA HACER UN PACTO</h2>
                <div class="section-content">
                    <p>La palabra pacto quiere decir: "Acuerdo entre dos partes: Dios y la persona".</p>
                    <div class="verse">Gálatas 3:15</div>

                    <p style="margin-top:20px;">En este caso del bautismo, una parte es Dios y otra la persona. Dios en
                        su plan Redentor se compromete:</p>

                    <div
                        style="background:#f0fdf4;padding:20px;border-radius:15px;margin:20px 0;border-left:4px solid #10b981;">
                        <h4 style="color:#059669;margin-bottom:15px;"><i class="bi bi-check-circle"></i> DIOS SE
                            COMPROMETE A:</h4>
                        <ul style="margin:0;padding-left:20px;">
                            <li style="margin:10px 0;">Perdonar sus pecados (1ª Juan 2:12)</li>
                            <li style="margin:10px 0;">Participar del Don del Espíritu Santo y darle la vida eterna
                                (Hechos 10:43-45; 1ª Juan 2:25)</li>
                        </ul>
                    </div>

                    <div
                        style="background:#fef2f2;padding:20px;border-radius:15px;margin:20px 0;border-left:4px solid #dc2626;">
                        <h4 style="color:#dc2626;margin-bottom:15px;"><i class="bi bi-person-check"></i> USTED QUEDA
                            OBLIGADO A:</h4>
                        <ul style="margin:0;padding-left:20px;">
                            <li style="margin:10px 0;">Aceptar a Jesucristo (Juan 1:12)</li>
                            <li style="margin:10px 0;">Obedecer la fe (Romanos 16:26)</li>
                            <li style="margin:10px 0;">Estar firme hasta el fin (Hebreos 3:14)</li>
                        </ul>
                    </div>

                    <p style="margin-top:25px;">Al bautizarse usted ingresa al nuevo pacto realizado por Cristo en la
                        cruz del calvario.</p>
                    <div class="verse">Mateo 26:28</div>

                    <p style="margin-top:20px;"><strong>Importante:</strong> A partir de su bautismo no debe poner la
                        mirada en los hombres, porque ellos están llenos de defectos. Jamás tendrá razón si quebranta el
                        pacto por motivo de los humanos.</p>
                    <div class="verse">Hebreos 12:2</div>

                    <p style="margin-top:20px;">No ponga la mirada en quien le evangelizó; ni en el Ministro de la
                        Iglesia, ni en ningún miembro. Manténgase viendo al invisible.</p>
                    <div class="verse">Hebreos 11:26-27</div>

                    <p
                        style="margin-top:20px;padding:20px;background:linear-gradient(to right,#fef3c7,transparent);border-left:4px solid var(--accent-gold);border-radius:10px;">
                        <strong>Recuerde:</strong> En este pacto Dios es fiel a su palabra y jamás la quebrantará (2ª
                        Timoteo 2:13). Ahora sólo resta que usted sea fiel cumpliendo con el compromiso adquirido
                        delante de Dios.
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