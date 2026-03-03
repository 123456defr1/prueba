<?php
// Generador de PDF simple del horario
session_start();

$idInscripcion = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$idInscripcion) {
    die('ID inv&aacute;lido');
}

require_once(__DIR__ . "/../../controladores/controlador_inscripcion.php");
require_once(__DIR__ . "/../../controladores/controlador_agenda.php");

$controladorInscripcion = new ControladorInscripcion();
$controladorAgenda = new controlador_agenda();

// Obtener informaci&oacute;n
$inscripcion = $controladorInscripcion->obtenerInscripcionPorId($idInscripcion);

if (!$inscripcion) {
    die('Inscripci&oacute;n no encontrada');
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

// Configurar headers para PDF (usando HTML to PDF simple)
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Horario - <?= htmlspecialchars($inscripcion['nombre'] ?? $inscripcion['nombre_actividad'] ?? 'Campamento') ?>
    </title>
    <style>
        @media print {
            body {
                margin: 0;
            }

            .no-print {
                display: none;
            }
        }

        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #741d2d;
            padding-bottom: 20px;
        }

        h1 {
            color: #741d2d;
            margin: 0 0 10px 0;
        }

        .participant-info {
            background: #fef3c7;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .day-section {
            margin: 30px 0;
            page-break-inside: avoid;
        }

        .day-title {
            background: #741d2d;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 1.2em;
            font-weight: bold;
        }

        .activity {
            padding: 15px;
            border-left: 4px solid #fbbf24;
            margin: 10px 0;
            background: #f9fafb;
        }

        .activity-time {
            color: #741d2d;
            font-weight: bold;
            font-size: 1.1em;
        }

        .activity-title {
            font-weight: bold;
            margin: 5px 0;
        }

        .activity-type {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 3px;
            font-size: 0.85em;
            background: #e5e7eb;
            margin-right: 10px;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            color: #6b7280;
            font-size: 0.9em;
            border-top: 1px solid #e5e7eb;
            padding-top: 20px;
        }

        .btn-print {
            background: #741d2d;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            margin: 20px 0;
        }

        .btn-print:hover {
            background: #a02838;
        }
    </style>
</head>

<body>
    <div class="no-print">
        <button onclick="window.print()" class="btn-print">🖨️ Imprimir / Guardar como PDF</button>
        <button onclick="window.close()" class="btn-print" style="background: #6b7280;">← Cerrar</button>
    </div>

    <div class="header">
        <h1><?= htmlspecialchars($inscripcion['nombre'] ?? $inscripcion['nombre_actividad'] ?? 'Campamento') ?></h1>
        <p><strong>Horario de Actividades</strong></p>
        <p>
            <?= date('d/m/Y', strtotime($inscripcion['fecha_inicio'])) ?> -
            <?= date('d/m/Y', strtotime($inscripcion['fecha_fin'])) ?>
        </p>
    </div>

    <div class="participant-info">
        <strong>Participante:</strong> <?= htmlspecialchars($inscripcion['nombre_persona']) ?><br>
        <strong>C&oacute;digo de Confirmaci&oacute;n:</strong> <?= htmlspecialchars($inscripcion['codigo_confirmacion'] ?? 'N/A') ?>
    </div>

    <?php foreach ($horario_por_dia as $dia => $actividades): ?>
        <div class="day-section">
            <div class="day-title">
                📅 <?= strftime('%A, %d de %B', strtotime($dia)) ?>
            </div>

            <?php foreach ($actividades as $actividad): ?>
                <div class="activity">
                    <div class="activity-time">
                        🕐 <?= date('g:i A', strtotime($actividad['hora_inicio'])) ?>
                        <?php if ($actividad['hora_fin']): ?>
                            - <?= date('g:i A', strtotime($actividad['hora_fin'])) ?>
                        <?php endif; ?>
                    </div>
                    <div class="activity-title"><?= htmlspecialchars($actividad['titulo']) ?></div>
                    <div style="margin-top: 8px;">
                        <span class="activity-type"><?= ucfirst($actividad['tipo_actividad']) ?></span>
                        <?php if ($actividad['ubicacion']): ?>
                            <span class="activity-type">📍 <?= htmlspecialchars($actividad['ubicacion']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

    <div class="footer">
        <p><strong>Iglesia de Dios</strong></p>
        <p>Documento generado el <?= date('d/m/Y H:i') ?></p>
        <p>&iexcl;Que Dios te bendiga en este evento!</p>
    </div>

    <script>
        // Auto-print si se pasa el par&aacute;metro
        if (window.location.search.includes('auto=1')) {
            window.print();
        }
    </script>
</body>

</html>