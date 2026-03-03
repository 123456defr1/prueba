<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lección 5 - Deberes para con Dios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root{--primary-color:#741d2d;--primary-light:#a02838;--accent-gold:#fbbf24;--text-dark:#1f2937;}
        body{background:linear-gradient(135deg,#fef3c7 0%,#fce7f3 50%,#dbeafe 100%);min-height:100vh;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;padding-top:80px;padding-bottom:60px;}
        .lesson-header{background:linear-gradient(135deg,var(--primary-color),var(--primary-light));padding:20px 0;position:fixed;top:0;left:0;right:0;z-index:1000;box-shadow:0 4px 20px rgba(116,29,45,0.3);}
        .header-content{max-width:1200px;margin:0 auto;padding:0 20px;display:flex;justify-content:space-between;align-items:center;}
        .lesson-badge{background:rgba(255,255,255,0.2);padding:8px 20px;border-radius:50px;color:white;font-weight:700;font-size:0.9rem;}
        .btn-back{background:rgba(255,255,255,0.2);border:2px solid white;color:white;padding:8px 20px;border-radius:25px;text-decoration:none;font-weight:600;transition:all 0.3s ease;display:inline-flex;align-items:center;gap:8px;}
        .btn-back:hover{background:white;color:var(--primary-color);transform:translateX(-5px);}
        .lesson-container{max-width:900px;margin:40px auto;padding:0 20px;}
        .lesson-card{background:white;border-radius:25px;padding:60px;box-shadow:0 10px 40px rgba(0,0,0,0.1);position:relative;overflow:hidden;border:3px solid var(--accent-gold);}
        .lesson-card::before{content:'📖';position:absolute;font-size:200px;opacity:0.03;top:-50px;right:-30px;transform:rotate(15deg);}
        .lesson-number{background:linear-gradient(135deg,var(--primary-color),var(--primary-light));color:white;padding:15px 30px;border-radius:20px;display:inline-block;font-weight:800;font-size:1.2rem;margin-bottom:25px;box-shadow:0 4px 12px rgba(116,29,45,0.3);}
        .lesson-title{font-size:2.5rem;font-weight:800;color:var(--primary-color);margin-bottom:40px;line-height:1.3;}
        .intro-text{font-size:1.1rem;line-height:1.8;color:#4b5563;background:linear-gradient(to right,#fef3c7,transparent);padding:20px;border-left:4px solid var(--accent-gold);border-radius:10px;margin-bottom:40px;font-style:italic;}
        .section{margin-bottom:50px;padding:30px;background:linear-gradient(to bottom,#fffbeb,#ffffff);border-radius:20px;box-shadow:0 4px 15px rgba(0,0,0,0.05);transition:all 0.3s ease;position:relative;}
        .section::before{content:'';position:absolute;left:0;top:0;bottom:0;width:5px;background:linear-gradient(to bottom,var(--primary-color),var(--accent-gold));}
        .section:hover{transform:translateY(-5px);box-shadow:0 10px 25px rgba(0,0,0,0.1);}
        .section-number{background:var(--accent-gold);color:var(--text-dark);padding:8px 20px;border-radius:50px;display:inline-block;font-weight:700;margin-bottom:15px;font-size:1.1rem;}
        .section-title{font-size:1.8rem;font-weight:700;color:var(--primary-color);margin-bottom:20px;}
        .section-content{font-size:1.1rem;line-height:1.9;color:#374151;}
        .verse{background:#f9fafb;padding:15px 20px;border-radius:10px;margin:10px 0;font-style:italic;color:#6b7280;border-left:3px solid var(--accent-gold);}
        .list-box{background:#fef9e7;padding:20px 25px;border-radius:15px;margin:20px 0;border-left:4px solid var(--accent-gold);}
        .list-box h4{color:var(--primary-color);margin-bottom:15px;font-size:1.2rem;}
        .list-box ul{margin:0;padding-left:20px;}
        .list-box li{margin:10px 0;}
        .progress-indicator{position:fixed;top:76px;left:0;right:0;height:4px;background:rgba(255,255,255,0.3);z-index:999;}
        .progress-fill{height:100%;background:linear-gradient(90deg,var(--primary-color),var(--accent-gold));width:0%;transition:width 0.1s;}
        .scroll-top{position:fixed;bottom:30px;right:30px;background:linear-gradient(135deg,var(--primary-color),var(--primary-light));color:white;width:60px;height:60px;border-radius:50%;display:none;align-items:center;justify-content:center;font-size:1.5rem;cursor:pointer;box-shadow:0 6px 20px rgba(116,29,45,0.4);transition:all 0.3s ease;z-index:1000;}
        .scroll-top:hover{transform:translateY(-5px) scale(1.1);}
        .scroll-top.show{display:flex;}
        @media(max-width:768px){.lesson-card{padding:30px 20px;}.lesson-title{font-size:1.8rem;}}
    </style>
</head>
<body>
    <div class="progress-indicator"><div class="progress-fill" id="progressBar"></div></div>
    <header class="lesson-header">
        <div class="header-content">
            <a href="/iglesia/doctrina" class="btn-back"><i class="bi bi-arrow-left"></i> Volver</a>
            <span class="lesson-badge">📖 Preparación Bautismal</span>
        </div>
    </header>
    <div class="lesson-container">
        <div class="lesson-card">
            <div class="lesson-number">Lección 5</div>
            <h1 class="lesson-title">Deberes para con Dios</h1>
            <div class="intro-text">
                Nos proponemos en esta lección explicarle al creyente sus deberes para con Dios, considerando los puntos más sobresalientes, los cuales detallamos a continuación:
            </div>

            <!-- Deber 1: Santificar el sábado -->
            <div class="section">
                <div class="section-number">1</div>
                <h2 class="section-title">SANTIFICAR EL SÉPTIMO DÍA, SÁBADO PARA DIOS</h2>
                <div class="section-content">
                    <p>Esperamos que esta lección sirva para que usted, como creyente deseoso de obtener su salvación, fortalezca su relación con Dios. Por la Palabra de Dios sabemos que quien santificó este día fue el mismo Creador, y no encontramos en las Escrituras del Nuevo Pacto un solo versículo que indique que esa santificación y bendición se le haya quitado.</p>
                    <div class="verse">Génesis 2:1-2</div>
                    
                    <p style="margin-top:20px;">El sábado fue señalado como día de reposo dentro de los Diez Mandamientos que Dios dio a su pueblo.</p>
                    <div class="verse">Éxodo 20:1-17</div>
                    
                    <p style="margin-top:20px;">Nuestro Señor explicó que el sábado fue hecho por causa del hombre (Marcos 2:27-28), y él mismo cuando estuvo en la tierra también lo guardó.</p>
                    <div class="verse">Lucas 4:16</div>
                    
                    <p style="margin-top:20px;">Por lo tanto, nosotros al hacer pacto con Dios debemos reconocer la santificación y bendición de ese día para dedicarlo a Él.</p>
                    <div class="verse">Isaías 58:13</div>

                    <div class="list-box">
                        <h4><i class="bi bi-check2-circle"></i> Formas de cómo santificar el sábado:</h4>
                        <ul>
                            <li>✗ No ocuparse en trabajos remunerados (pagados)</li>
                            <li>✗ No ocuparse en trabajos o entretenimientos materiales</li>
                            <li>✗ No dedicarse a diversiones o paseos</li>
                            <li>✗ No hacer viajes con propósitos de paseo</li>
                            <li>✗ No hacer compras que estén fuera de necesidades impredecibles</li>
                            <li>✗ No dedicarse al aseo general de la casa</li>
                            <li>✓ Generalmente, el tiempo debe dedicarse a la asistencia al culto</li>
                            <li>✓ Puede dedicarse a visitar enfermos o a la evangelización</li>
                            <li>✓ Si no es posible salir de casa, debe ocuparse el tiempo orando y leyendo la Palabra de Dios</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Deber 2: Conmemorar la muerte del Señor -->
            <div class="section">
                <div class="section-number">2</div>
                <h2 class="section-title">CONMEMORAR LA MUERTE DEL SEÑOR</h2>
                <div class="section-content">
                    <p>Es una orden de nuestro Señor Jesucristo el hacer memoria de Él por medio de la Cena del Señor.</p>
                    <div class="verse">Lucas 22:19</div>
                    
                    <p style="margin-top:20px;">Por lo tanto, se constituye en un deber nuestro celebrar cada año la "Cena del Señor".</p>

                    <div class="list-box">
                        <h4><i class="bi bi-cup"></i> Forma en que debe celebrarse:</h4>
                        <ul>
                            <li><strong>a)</strong> Se busca en un calendario judío el 14 del mes de Nisán. Como el día principia por la parte oscura, la fecha exacta para conmemorarla es al finalizar el 13 de Nisán y comenzar el 14. Se compara con el calendario gregoriano (civil), sea marzo o abril según el año.</li>
                            <li><strong>b)</strong> Al principio del día 14 de Nisán (a las 6 p.m.) debemos hacernos presentes en el culto de la Cena del Señor sin faltar por ningún motivo secundario.</li>
                            <li><strong>c)</strong> Debemos estar preparados espiritualmente para participar del pan y del vino. Esta preparación espiritual debe mantenerse durante todo el año, no solo la noche del 14 de Nisán.</li>
                            <li><strong>d)</strong> Nuestro deber es comer del pan ázimo (símbolo del cuerpo de Cristo) y beber el jugo de la vid (símbolo de la sangre de Cristo).</li>
                            <li><strong>e)</strong> Por medio de este culto damos evidencia de dos cosas:
                                <ul>
                                    <li>• Anunciamos la muerte de Cristo hasta que venga</li>
                                    <li>• Anunciamos que somos parte del cuerpo de Cristo</li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Deber 3: Practicar el lavacro de los pies -->
            <div class="section">
                <div class="section-number">3</div>
                <h2 class="section-title">PRACTICAR EL LAVACRO DE LOS PIES</h2>
                <div class="section-content">
                    <p>A continuación, se expone la forma en que debe hacerse:</p>

                    <div class="list-box">
                        <h4><i class="bi bi-droplet"></i> Procedimiento del lavacro:</h4>
                        <ul>
                            <li><strong>a)</strong> Concluida la participación del pan y del vino, las hermanas pasan al lugar preparado y enseguida los varones; ambos grupos deben hacerlo separadamente.</li>
                            <li><strong>b)</strong> El acto consiste en lavarse los pies mutuamente: hermanas con hermanas y varones con varones. Se usa un lavatorio y una toalla.</li>
                            <li><strong>c)</strong> Al efectuar el acto se puede orar o decir palabras alusivas al hermano que se lava, por ejemplo:<br><em>"Hermano, nuevamente sus pies son lavados en este 14 de Nisán. Procuremos tenerlos limpios, porque Jehová aborrece los pies que corren al mal."</em></li>
                            <li><strong>d)</strong> La Iglesia de Dios practica este mandato porque el Señor Jesús lo ordenó.</li>
                        </ul>
                    </div>
                    <div class="verse">Juan 13:1-17</div>
                    <p style="margin-top:15px;">Este acto es muestra de humildad en la Iglesia de Dios. Al ser bautizado, debe practicarlo.</p>
                </div>
            </div>

            <!-- Deber 4: Pagar diezmos -->
            <div class="section">
                <div class="section-number">4</div>
                <h2 class="section-title">PAGAR AL SEÑOR LOS DIEZMOS</h2>
                <div class="section-content">
                    <p>La costumbre de diezmar la vemos en los hijos de Dios desde tiempos patriarcales. Abraham, el padre de la fe, lo practicó.</p>
                    <div class="verse">Génesis 14:20</div>
                    
                    <p style="margin-top:20px;">En el tiempo levítico, Dios explicó que el diezmo es cosa consagrada a Él.</p>
                    <div class="verse">Levítico 27:30</div>
                    
                    <p style="margin-top:20px;">Jesucristo lo confirmó en Mateo 23:23.</p>
                    
                    <p style="margin-top:20px;">Desde el momento en que usted ha entendido esta doctrina —dar a Dios lo que es de Dios y a César lo que es del César— puede comenzar a cumplir con esto.</p>
                    <div class="verse">Mateo 22:21</div>
                    
                    <p style="margin-top:20px;">A continuación se explica en qué forma se diezma y la finalidad de ello:</p>

                    <div class="list-box">
                        <h4><i class="bi bi-coin"></i> Aspectos importantes del diezmo:</h4>
                        <ul>
                            <li><strong>a)</strong> Diezmar es dar la décima parte de las bendiciones recibidas de parte de Dios.</li>
                            <li><strong>b)</strong> El diezmo es para el uso de las cosas de Dios en todo sentido.</li>
                            <li><strong>c)</strong> Al diezmar debemos hacerlo como al Señor le agrada y no como el hombre quiera hacerlo. Dejar de darlo significa robar a Dios.
                                <div class="verse">Malaquías 3:8-10</div>
                            </li>
                            <li><strong>d)</strong> No debe confundirse diezmo con ofrenda. La ofrenda es voluntaria; el diezmo es un mandamiento de Dios y debe darse cuando recibimos bendiciones.</li>
                            <li><strong>e)</strong> El diezmo puede darse mensualmente, quincenalmente, semanalmente o anualmente, según se reciban las bendiciones.</li>
                            <li><strong>f)</strong> Para poder cumplir con él, debemos apartarlo inmediatamente y entregarlo a la Iglesia lo más pronto posible para evitar gastarlo.</li>
                            <li><strong>g)</strong> El diezmo se coloca en el sobre preparado para ello, escribiendo el nombre del que diezma, la cantidad y la fecha, todo con claridad, para que el tesorero lleve el control.</li>
                        </ul>
                    </div>

                    <p style="margin-top:20px;padding:20px;background:linear-gradient(to right,#fef3c7,transparent);border-left:4px solid var(--accent-gold);border-radius:10px;">
                        <strong>Nota:</strong> Este hecho no significa tocar trompeta, sino simplemente seguir un orden establecido.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="scroll-top" id="scrollTop" onclick="window.scrollTo({top: 0, behavior: 'smooth'})"><i class="bi bi-arrow-up"></i></div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>window.addEventListener('scroll',()=>{const w=document.documentElement.scrollTop;const h=document.documentElement.scrollHeight-document.documentElement.clientHeight;const s=(w/h)*100;document.getElementById('progressBar').style.width=s+'%';const b=document.getElementById('scrollTop');if(window.scrollY>300){b.classList.add('show');}else{b.classList.remove('show');}});</script>
</body>
</html>
