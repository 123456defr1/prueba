<?php
// Support direct access
if (!defined('BASE_URL')) {
    include_once(__DIR__ . "/../../config/config.php");
    include_once(__DIR__ . "/header.php");
    $direct_access = true;
}

include_once(__DIR__ . "/../../controladores/controlador_Evento.php");
include_once(__DIR__ . "/../../controladores/controlador_actividad.php");
include_once(__DIR__ . "/../../MODELO/modelo_campamento.php");

$controladorEvento = new controlador_Evento();
// Limpieza autom&aacute;tica de eventos pasados (ayer o antes)
$controladorEvento->eliminarEventosPasados();
$eventos = $controladorEvento->listarEventos();

$controladorActividad = new controlador_actividad();
// Limpieza autom&aacute;tica de actividades pasadas (fecha fin < hoy)
$controladorActividad->eliminarActividadesPasadas();
$actividades = $controladorActividad->listarActividadesActivas();

$modeloCampamento = new modelo_campamento();
$todosCampamentos = $modeloCampamento->listarcampamentos(['estado' => 'activo']);
$campamentos = is_array($todosCampamentos) ? $todosCampamentos : [];
?>
    <meta name="description"
        content="Descubre los pr&oacute;ximos eventos y actividades de la Iglesia de Dios. &Uacute;nete a nosotros en campamentos, conferencias y celebraciones.">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">



    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?= BASE_URL ?>vistas/css/eventos_nuevo.css">

    <script>var eventosData = {};</script>

    <style>
        /* Estilos r&aacute;pidos para la galer&iacute;a */
        .galeria-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 10px;
            margin-top: 15px;
        }

        .foto-galeria {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s;
            border: 1px solid #ddd;
        }

        .foto-galeria:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        body {
             background: #f4f4f4;
        }
    </style>

    <section class="section-banner">
        <div class="banner-overlay"></div>
        <img src="<?= BASE_URL ?>vistas/Imagenes/eventos-banner.jpg" alt="Eventos" class="banner-bg"
            onerror="this.src='<?= BASE_URL ?>vistas/Imagenes/low.jpg'">
        <div class="banner-content">
            <h1>Eventos</h1>
            <p>Inicio <span></span> Eventos</p>
        </div>
    </section>

    <main class="container">

        <section id="eventos-lista" class="eventos-grid">

            <?php if (empty($campamentos) && empty($eventos) && empty($actividades)): ?>
                <div class="empty-state">
                    <i class="bi bi-calendar-x empty-icon"></i>
                    <h4>No hay eventos disponibles</h4>
                    <p>Pr&oacute;ximamente publicaremos nuevos eventos</p>
                </div>
            <?php else: ?>

                <?php 
                // Inicializar controlador de galer&iacute;a
                include_once(__DIR__ . "/../../controladores/controlador_galeria_multimedia.php");
                $controladorGaleria = new Controlador_Galeria_Multimedia();
                ?>

                <?php foreach ($campamentos as $camp): ?>
                    <article class="evento-card">
                        <?php if (!empty($camp['foto'])): ?>
                            <div style="overflow: hidden;">
                                <img src="<?= BASE_URL ?>vistas/Imagenes/galeria/<?= basename($camp['foto']) ?>"
                                     alt="<?= htmlspecialchars($camp['nombre']) ?>">
                            </div>
                        <?php else: ?>
                            <div class="img-placeholder"><i class="bi bi-tree-fill"></i></div>
                        <?php endif; ?>

                        <div class="evento-info">
                            <span class="badge badge-campamento"><i class="bi bi-tree-fill me-1"></i>Campamento</span>
                            <h3><?= htmlspecialchars($camp['nombre']) ?></h3>
                            <p><i class="bi bi-calendar3"></i> <?= date('d/m/Y', strtotime($camp['fecha_inicio'])) ?> -
                                <?= date('d/m/Y', strtotime($camp['fecha_fin'])) ?>
                            </p>
                            <p><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($camp['lugar'] ?? 'Por confirmar') ?></p>
                            <p style="font-weight: 700; color: var(--gold); font-size: 1.2rem;">
                                $<?= number_format($camp['costo'], 2) ?></p>
                            <button onclick="verEvento('act-<?= $camp['idactividad'] ?>')"><i class="bi bi-images me-2"></i>Ver
                                Detalles</button>
                        </div>
                    </article>
                    <script>
                        <?php
                            // Variable base path for images
                            $galeriaPath = __DIR__ . '/../Imagenes/galeria/';
                            // Obtener fotos de la galer&iacute;a (solo fotos, 'foto' es el tipo en BD)
                            $fotosGaleriaCamp = $controladorGaleria->obtenerFotos($camp['idactividad']);
                        ?>
                        eventosData['act-<?= $camp['idactividad'] ?>'] = {
                            titulo: <?= json_encode($camp['nombre']) ?>,
                            imagen: <?= json_encode((!empty($camp['foto']) && file_exists($galeriaPath . basename($camp['foto']))) ? BASE_URL . 'vistas/Imagenes/galeria/' . basename($camp['foto']) : BASE_URL . 'vistas/Imagenes/mas7.jpg') ?>,
                            fecha: <?= json_encode(date('d/m/Y', strtotime($camp['fecha_inicio']))) ?>,
                            hora: 'N/A',
                            lugar: <?= json_encode($camp['lugar'] ?? '') ?>,
                            tipo: 'Campamento',
                            descripcion: <?= json_encode($camp['descripcion'] ?? 'M&aacute;s informaci&oacute;n en la iglesia.') ?>,
                            galeria: <?= json_encode(array_values(array_filter(array_map(function ($item) use ($galeriaPath) {
                                $archivo = basename($item['url_archivo']);
                                if (file_exists($galeriaPath . $archivo)) {
                                    return BASE_URL . 'vistas/Imagenes/galeria/' . $archivo;
                                }
                                return null;
                            }, $fotosGaleriaCamp)))) ?>
                        };
                    </script>
                <?php endforeach; ?>

                <?php foreach ($eventos as $evt): ?>
                    <article class="evento-card">
                        <?php if (!empty($evt['foto'])): ?>
                            <div style="overflow: hidden;">
                                <img src="<?= BASE_URL ?>vistas/Imagenes/galeria/<?= basename($evt['foto']) ?>"
                                     alt="<?= htmlspecialchars($evt['titulo']) ?>">
                            </div>
                        <?php else: ?>
                            <div class="img-placeholder"><i class="bi bi-calendar-event"></i></div>
                        <?php endif; ?>

                        <div class="evento-info">
                            <span class="badge badge-evento"><i
                                    class="bi bi-calendar-event me-1"></i><?= htmlspecialchars($evt['tipo']) ?></span>
                            <h3><?= htmlspecialchars($evt['titulo']) ?></h3>
                            <p><i class="bi bi-calendar3"></i> <?= date('d/m/Y', strtotime($evt['fecha'])) ?></p>
                            <p><i class="bi bi-clock"></i> <?= htmlspecialchars($evt['hora']) ?></p>
                            <p><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($evt['lugar']) ?></p>
                            <button onclick="verEvento(<?= $evt['idevento'] ?>)"><i class="bi bi-info-circle me-2"></i>Ver
                                m&aacute;s</button>
                        </div>
                    </article>

                    <script>
                         <?php
                        // Para eventos normales usa la tabla antigua 'galeria_evento' a trav&eacute;s del controladorEvento
                        $fotosGaleria = $controladorEvento->obtenerFotosEvento($evt['idevento']);
                        $galeriaPath = __DIR__ . '/../Imagenes/galeria/';
                        ?>
                        eventosData[<?= $evt['idevento'] ?>] = {
                            titulo: <?= json_encode($evt['titulo']) ?>,
                            imagen: <?= json_encode((!empty($evt['foto']) && file_exists($galeriaPath . basename($evt['foto']))) ? BASE_URL . 'vistas/Imagenes/galeria/' . basename($evt['foto']) : BASE_URL . 'vistas/Imagenes/mas7.jpg') ?>,
                            fecha: <?= json_encode(date('d/m/Y', strtotime($evt['fecha']))) ?>,
                            hora: <?= json_encode($evt['hora']) ?>,
                            lugar: <?= json_encode($evt['lugar']) ?>,
                            tipo: <?= json_encode($evt['tipo']) ?>,
                            descripcion: '&Uacute;nete a nosotros en este evento especial. Para m&aacute;s informaci&oacute;n contacta con la iglesia.',
                            /* === CORRECCI&Oacute;N DE RUTA DE GALER&Iacute;A === */
                            galeria: <?= json_encode(array_values(array_filter(array_map(function ($foto) use ($galeriaPath) {
                                $archivo = basename($foto['foto']);
                                if (file_exists($galeriaPath . $archivo)) {
                                    return BASE_URL . 'vistas/Imagenes/galeria/' . $archivo;
                                }
                                return null;
                            }, $fotosGaleria)))) ?>
                        };
                    </script>
                <?php endforeach; ?>

                <?php foreach ($actividades as $act): ?>
                    <?php 
                    // Evitar duplicados: Si es campamento, ya se mostr&oacute; arriba
                    if ($act['tipo'] === 'campamento' || $act['tipo'] === 'Campamento') continue; 
                    ?>
                    <article class="evento-card">
                        <?php if (!empty($act['foto'])): ?>
                            <div style="overflow: hidden;">
                                <img src="<?= BASE_URL ?>vistas/Imagenes/galeria/<?= basename($act['foto']) ?>"
                                     alt="<?= htmlspecialchars($act['nombre']) ?>">
                            </div>
                        <?php else: ?>
                            <div class="img-placeholder"><i class="bi bi-calendar-event"></i></div>
                        <?php endif; ?>

                        <div class="evento-info">
                            <span class="badge badge-evento"><i
                                    class="bi bi-calendar-event me-1"></i><?= htmlspecialchars($act['tipo']) ?></span>
                            <h3><?= htmlspecialchars($act['nombre']) ?></h3>
                            <p><i class="bi bi-calendar3"></i> <?= date('d/m/Y', strtotime($act['fecha_inicio'])) ?></p>
                            <p><i class="bi bi-clock"></i> <?= htmlspecialchars($act['hora'] ?? 'Por confirmar') ?></p>
                            <p><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($act['lugar'] ?? 'Por confirmar') ?></p>
                            <button onclick="verEvento('act-<?= $act['idactividad'] ?>')"><i
                                    class="bi bi-info-circle me-2"></i>Ver m&aacute;s</button>
                        </div>
                    </article>
                    <script>
                         <?php
                            // Obtener fotos de la galer&iacute;a para actividades varias
                            $fotosGaleriaAct = $controladorGaleria->obtenerFotos($act['idactividad']);
                            $galeriaPath = __DIR__ . '/../Imagenes/galeria/';
                        ?>
                        eventosData['act-<?= $act['idactividad'] ?>'] = {
                            titulo: <?= json_encode($act['nombre']) ?>,
                            imagen: <?= json_encode((!empty($act['foto']) && file_exists($galeriaPath . basename($act['foto']))) ? BASE_URL . 'vistas/Imagenes/galeria/' . basename($act['foto']) : BASE_URL . 'vistas/Imagenes/mas7.jpg') ?>,
                            fecha: <?= json_encode(date('d/m/Y', strtotime($act['fecha_inicio']))) ?>,
                            hora: <?= json_encode($act['hora'] ?? '') ?>,
                            lugar: <?= json_encode($act['lugar'] ?? '') ?>,
                            tipo: <?= json_encode($act['tipo']) ?>,
                            descripcion: <?= json_encode($act['descripcion'] ?? 'M&aacute;s informaci&oacute;n en la iglesia.') ?>,
                            galeria: <?= json_encode(array_values(array_filter(array_map(function ($item) use ($galeriaPath) {
                                $archivo = basename($item['url_archivo']);
                                if (file_exists($galeriaPath . $archivo)) {
                                    return BASE_URL . 'vistas/Imagenes/galeria/' . $archivo;
                                }
                                return null;
                            }, $fotosGaleriaAct)))) ?>
                        };
                    </script>
                <?php endforeach; ?>

            <?php endif; ?>

        </section>

        <section id="evento-detalle" class="evento-detalle hidden">
            <button class="volver" onclick="volver()">
                <i class="bi bi-arrow-left"></i> Volver
            </button>

            <h2 id="detalle-titulo">T&iacute;tulo del evento</h2>
            <img id="detalle-imagen" src="" alt="Evento">

            <div class="detalle-meta">
                <span><i class="bi bi-calendar3"></i> <span id="detalle-fecha"></span></span>
                <span><i class="bi bi-clock"></i> <span id="detalle-hora"></span></span>
                <span><i class="bi bi-geo-alt"></i> <span id="detalle-lugar"></span></span>
            </div>

            <p id="detalle-descripcion">Descripci&oacute;n del evento...</p>

            <div id="galeria-fotos" style="padding: 1rem; background: #f9f9f9; border-radius: 8px; margin: 2rem 0;">
                <p style="color: #999; text-align: center;">No hay fotos adicionales.</p>
            </div>

            <section class="faq">
                <h3>Preguntas frecuentes</h3>
                <details>
                    <summary>&iquest;C&oacute;mo me registro?</summary>
                    <p>Puedes registrarte directamente en la iglesia o contactando con el pastor de tu distrito.</p>
                </details>
                <details>
                    <summary>&iquest;Es gratuito?</summary>
                    <p>Algunos eventos son gratuitos, otros tienen un costo. Verifica la informaci&oacute;n.</p>
                </details>
            </section>
        </section>

        <div id="lightbox" class="lightbox hidden" style="display:none;">
            <span class="lightbox-close">&times;</span>
            <div class="lightbox-content">
                <img id="lightbox-img" src="" alt="Imagen ampliada">
            </div>
        </div>

        <section class="calendario-section" style="margin-top: 4rem;">
            <h2 style="text-align: center; color: var(--oscuro-header); margin-bottom: 2rem; font-size: 2rem;">
                Calendario de Actividades
            </h2>
            <div id="calendar"
                style="background: white; padding: 2rem; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.08);">
            </div>
        </section>

    </main>

    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/locales/es.global.min.js'></script>

    <script src="<?= BASE_URL ?>vistas/js/eventos.js?v=<?= time() ?>"></script>

    <script>
        // 1. Configuraci&oacute;n del Calendario
        document.addEventListener('DOMContentLoaded', function () {
            var calendarEl = document.getElementById('calendar');
            if (calendarEl) {
                var calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    locale: 'es',
                    height: 'auto',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,listWeek'
                    },
                    buttonText: { today: 'Hoy', month: 'Mes', list: 'Lista' },
                    events: <?php
                    $eventosCalendario = [];
                    foreach ($campamentos as $camp) {
                        $eventosCalendario[] = [
                            'title' => ' ' . $camp['nombre'],
                            'start' => date('Y-m-d', strtotime($camp['fecha_inicio'])),
                            'end' => date('Y-m-d', strtotime($camp['fecha_fin'])),
                            'color' => '#10b981',
                            'extendedProps' => ['eventoId' => 'act-' . $camp['idactividad']]
                        ];
                    }
                    foreach ($eventos as $evt) {
                        $eventosCalendario[] = [
                            'title' => ' ' . $evt['titulo'],
                            'start' => date('Y-m-d', strtotime($evt['fecha'])) . (empty($evt['hora']) ? '' : 'T' . $evt['hora']),
                            'color' => '#741d2d',
                            'extendedProps' => ['eventoId' => $evt['idevento']]
                        ];
                    }
                    foreach ($actividades as $act) {
                        $eventosCalendario[] = [
                            'title' => ' ' . $act['nombre'],
                            'start' => date('Y-m-d', strtotime($act['fecha_inicio'])) . (empty($act['hora']) ? '' : 'T' . $act['hora']),
                            'color' => '#3b82f6',
                            'extendedProps' => ['eventoId' => 'act-' . $act['idactividad']]
                        ];
                    }
                    echo json_encode($eventosCalendario, JSON_UNESCAPED_UNICODE);
                    ?>,
                    eventClick: function (info) {
                        info.jsEvent.preventDefault();
                        if (info.event.extendedProps.eventoId) {
                            verEvento(info.event.extendedProps.eventoId);
                        }
                    }
                });
                calendar.render();
            }
        });

        // 2. Funciones de Visualizaci&oacute;n (Aqu&iacute; ocurre la magia de la galer&iacute;a)
        function verEvento(id) {
            const data = eventosData[id];

            if (!data) {
                return;
            }

            // Llenar datos b&aacute;sicos
            document.getElementById('detalle-titulo').innerText = data.titulo;
            document.getElementById('detalle-imagen').src = data.imagen;
            document.getElementById('detalle-fecha').innerText = data.fecha;
            document.getElementById('detalle-hora').innerText = data.hora || '';
            document.getElementById('detalle-lugar').innerText = data.lugar || '';
            document.getElementById('detalle-descripcion').innerText = data.descripcion;

            // RENDERIZAR GALER&Iacute;A
            const contenedorGaleria = document.getElementById('galeria-fotos');
            contenedorGaleria.innerHTML = ''; // Limpiar anterior

            if (data.galeria && data.galeria.length > 0) {
                const grid = document.createElement('div');
                grid.className = 'galeria-grid';

                data.galeria.forEach(src => {
                    const img = document.createElement('img');
                    img.src = src;
                    img.className = 'foto-galeria';
                    img.alt = 'Foto galer&iacute;a';

                    // Manejo de error de imagen
                    img.onerror = function () {
                        this.style.display = 'none';
                    };

                    // Click para lightbox
                    img.onclick = function () { abrirLightbox(src); };

                    grid.appendChild(img);
                });
                contenedorGaleria.appendChild(grid);
            } else {
                contenedorGaleria.innerHTML = '<p style="text-align:center; color:#888;">No hay fotos adicionales en la galer&iacute;a.</p>';
            }

            // Mostrar secci&oacute;n detalle y ocultar lista
            document.getElementById('eventos-lista').classList.add('hidden');
            document.getElementById('evento-detalle').classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function volver() {
            document.getElementById('evento-detalle').classList.add('hidden');
            document.getElementById('eventos-lista').classList.remove('hidden');
        }

        function abrirLightbox(src) {
            const lightbox = document.getElementById('lightbox');
            const img = document.getElementById('lightbox-img');
            img.src = src;
            lightbox.classList.remove('hidden');
            lightbox.style.display = 'flex';
        }

        // Cerrar lightbox
        document.querySelector('.lightbox-close').addEventListener('click', function () {
            const lightbox = document.getElementById('lightbox');
            lightbox.classList.add('hidden');
            lightbox.style.display = 'none';
        });

        // Cerrar lightbox con click fuera
        document.getElementById('lightbox').addEventListener('click', function (e) {
            if (e.target === this) {
                this.classList.add('hidden');
                this.style.display = 'none';
            }
        });
    </script>
    
    <?php
    if (isset($direct_access) && $direct_access) {
        include_once(__DIR__ . "/footer.php");
    }
    ?>