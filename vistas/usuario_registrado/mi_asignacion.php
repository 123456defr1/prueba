<?php
// Validaci&oacute;n ANTES de incluir header para poder usar header()
session_start();
$idInscripcion = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$idInscripcion) {
    header('Location: mis_inscripciones.php');
    exit;
}

// Ahora s&iacute; incluir header y verificar sesi&oacute;n
include_once(__DIR__ . "/header.php");
include_once(__DIR__ . "/../../controladores/controladorusuario.php");

$usuario = verificarSesion();
verificarRol(['3']); // Usuario registrado

require_once(__DIR__ . "/../../controladores/controlador_inscripcion.php");
require_once(__DIR__ . "/../../controladores/controlador_grupos.php");
require_once(__DIR__ . "/../../controladores/controlador_agenda.php");

$controladorInscripcion = new ControladorInscripcion();
$controladorGrupos = new controlador_grupos();
$controladorAgenda = new controlador_agenda();

// Obtener inscripci&oacute;n
$inscripcion = $controladorInscripcion->obtenerInscripcionPorId($idInscripcion);

if (!$inscripcion) {
    header('Location: mis_inscripciones.php');
    exit;
}

// Validar que est&eacute; pagado/validado
if (!in_array($inscripcion['estado_pago'], ['pagado', 'validado'])) {
    $_SESSION['mensaje'] = 'Tu pago a&uacute;n no ha sido validado';
    header('Location: mis_inscripciones.php');
    exit;
}

// Obtener asignaci&oacute;n de grupo
$grupo = $controladorGrupos->obtenerGrupoPorInscripcion($idInscripcion);

// Contar miembros del grupo  
$miembros_grupo = 0;
if ($grupo) {
    $miembros_grupo = $controladorGrupos->contarMiembrosGrupo($grupo['idgrupo_evento']);
}

// Obtener horario
$horario = $controladorAgenda->obtenerProgramaDia($inscripcion['idactividad']);

// Agrupar por d&iacute;a
$horario_por_dia = [];
foreach ($horario as $actividad) {
    $dia = $actividad['dia'];
    if (!isset($horario_por_dia[$dia])) {
        $horario_por_dia[$dia] = [];
    }
    $horario_por_dia[$dia][] = $actividad;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Asignaci&oacute;n - <?= htmlspecialchars($inscripcion['nombre_actividad']) ?></title>

    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
            --text-dark: #1f2937;
        }

        .assignment-container {
            max-width: 1200px;
            margin: 80px auto 60px;
            padding: 0 20px;
        }

        .header-card {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .header-card::before {
            content: '🏕️';
            position: absolute;
            font-size: 200px;
            opacity: 0.1;
            top: -50px;
            right: 20px;
        }

        .header-content {
            position: relative;
            z-index: 2;
        }

        .status-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-top: 10px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .info-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border: 2px solid #f3f4f6;
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border-color: var(--accent-gold);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--accent-gold), #fcd34d);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 10px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .card-value {
            font-size: 1.5rem;
            color: var(--text-dark);
            font-weight: 700;
            margin-bottom: 5px;
        }

        .card-detail {
            color: #9ca3af;
            font-size: 0.9rem;
        }

        .schedule-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .schedule-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .schedule-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .btn-download {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(116, 29, 45, 0.4);
            color: white;
        }

        .day-tabs {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .day-tab {
            padding: 12px 25px;
            border-radius: 25px;
            border: 2px solid #e5e7eb;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .day-tab:hover {
            border-color: var(--accent-gold);
            background: #fef3c7;
        }

        .day-tab.active {
            background: linear-gradient(135deg, var(--accent-gold), #fcd34d);
            border-color: var(--accent-gold);
            color: var(--text-dark);
        }

        .day-content {
            display: none;
        }

        .day-content.active {
            display: block;
        }

        .activity-item {
            background: #f9fafb;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 15px;
            border-left: 4px solid var(--accent-gold);
        }

        .activity-time {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 8px;
        }

        .activity-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        .activity-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-right: 8px;
        }

        .badge-culto {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-taller {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-comida {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-recreacion {
            background: #fecaca;
            color: #991b1b;
        }

        .badge-otro {
            background: #e5e7eb;
            color: #374151;
        }
    </style>
</head>

<body>
    <div class="assignment-container">
        <!-- Header -->
        <div class="header-card">
            <div class="header-content">
                <h1 style="margin: 0 0 10px 0; font-size: 2.5rem;">
                    <?= htmlspecialchars($inscripcion['nombre'] ?? $inscripcion['nombre_actividad'] ?? 'Campamento') ?>
                </h1>
                <p style="margin: 0; font-size: 1.1rem; opacity: 0.9;">
                    <i class="bi bi-calendar-event"></i>
                    <?= date('d/m/Y', strtotime($inscripcion['fecha_inicio'])) ?> -
                    <?= date('d/m/Y', strtotime($inscripcion['fecha_fin'])) ?>
                    <br>
                    <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($inscripcion['lugar'] ?? 'Por confirmar') ?>
                </p>
                <div class="status-badge">
                    <i class="bi bi-check-circle-fill"></i> Inscripci&oacute;n Validada
                </div>
            </div>
        </div>

        <!-- Cards de Informaci&oacute;n -->
        <div class="info-grid">
            <!-- Mi Grupo -->
            <div class="info-card">
                <div class="card-icon">👥</div>
                <div class="card-title">Mi Grupo Asignado</div>
                <?php if ($grupo): ?>
                    <div class="card-value"><?= htmlspecialchars($grupo['nombre_grupo']) ?></div>
                    <div class="card-detail">
                        <i class="bi bi-person-badge"></i>
                        L&iacute;der: <?= htmlspecialchars($grupo['nombre_lider'] ?? 'Por asignar') ?>
                    </div>
                    <div class="card-detail">
                        <i class="bi bi-people"></i>
                        <?= $miembros_grupo ?> participantes
                    </div>
                <?php else: ?>
                    <div class="card-value">Pendiente</div>
                    <div class="card-detail">Pronto ser&aacute;s asignado a un grupo</div>
                <?php endif; ?>
            </div>

            <!-- Participante -->
            <div class="info-card">
                <div class="card-icon">🎟️</div>
                <div class="card-title">Participante</div>
                <div class="card-value"><?= htmlspecialchars($inscripcion['nombre_persona']) ?></div>
                <div class="card-detail">
                    <i class="bi bi-hash"></i>
                    C&oacute;digo: <?= htmlspecialchars($inscripcion['codigo_confirmacion'] ?? 'N/A') ?>
                </div>
            </div>
        </div>

        <!-- Horario -->
        <div class="schedule-card">
            <div class="schedule-header">
                <h2 class="schedule-title">
                    <i class="bi bi-calendar-week"></i> Horario de Actividades
                </h2>
                <a href="generar_horario_pdf.php?id=<?= $idInscripcion ?>" class="btn-download" target="_blank">
                    <i class="bi bi-download"></i> Descargar PDF
                </a>
            </div>

            <?php if (!empty($horario_por_dia)): ?>
                <div class="day-tabs">
                    <?php $first = true;
                    foreach ($horario_por_dia as $dia => $actividades): ?>
                        <div class="day-tab <?= $first ? 'active' : '' ?>" onclick="showDay('<?= $dia ?>')">
                            <?= date('d M', strtotime($dia)) ?>
                        </div>
                        <?php $first = false; endforeach; ?>
                </div>

                <?php $first = true;
                foreach ($horario_por_dia as $dia => $actividades): ?>
                    <div class="day-content <?= $first ? 'active' : '' ?>" id="day-<?= $dia ?>">
                        <?php foreach ($actividades as $actividad): ?>
                            <div class="activity-item">
                                <div class="activity-time">
                                    <i class="bi bi-clock"></i>
                                    <?= date('g:i A', strtotime($actividad['hora_inicio'])) ?>
                                    <?php if ($actividad['hora_fin']): ?>
                                        - <?= date('g:i A', strtotime($actividad['hora_fin'])) ?>
                                    <?php endif; ?>
                                </div>
                                <div class="activity-title"><?= htmlspecialchars($actividad['titulo']) ?></div>
                                <div>
                                    <span class="activity-badge badge-<?= $actividad['tipo_actividad'] ?>">
                                        <?= ucfirst($actividad['tipo_actividad']) ?>
                                    </span>
                                    <?php if ($actividad['ubicacion']): ?>
                                        <span class="activity-badge badge-otro">
                                            <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($actividad['ubicacion']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php $first = false; endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; color: #9ca3af;">
                    <i class="bi bi-calendar-x" style="font-size: 3rem;"></i>
                    <p>El horario estar&aacute; disponible pr&oacute;ximamente</p>
                </div>
            <?php endif; ?>
        </div>

        <div style="margin-top: 30px; text-align: center;">
            <a href="mis_inscripciones.php" class="btn-download" style="background: #6b7280;">
                <i class="bi bi-arrow-left"></i> Volver a Mis Inscripciones
            </a>
        </div>
    </div>

    <script>
        function showDay(dia) {
            // Ocultar todos
            document.querySelectorAll('.day-tab').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.day-content').forEach(content => content.classList.remove('active'));

            // Mostrar seleccionado
            event.target.classList.add('active');
            document.getElementById('day-' + dia).classList.add('active');
        }
    </script>

    <?php include 'footer.php'; ?>
</body>

</html>