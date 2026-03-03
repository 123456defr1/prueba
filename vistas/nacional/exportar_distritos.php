<?php
// Exportar participantes agrupados por distrito (Excel o PDF)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol nacional
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 1) {
    die('No autorizado');
}

require_once __DIR__ . '/../../controladores/controlador_inscripcion.php';
require_once __DIR__ . '/../../controladores/controlador_actividad.php';
require_once __DIR__ . '/../../controladores/controlador_distrito.php';
require_once __DIR__ . '/../../controladores/controlador_campamento.php';
require_once __DIR__ . '/includes/helper_permisos.php';

$controladorInscripcion = new ControladorInscripcion();
$controladorActividad = new controlador_actividad();
$controladorDistrito = new controlador_distrito();
$controladorCampamento = new controlador_campamento();

// Obtener parámetros
$id_actividad = $_GET['actividad'] ?? null;
$formato = $_GET['formato'] ?? 'excel';

if (!$id_actividad) {
    die('Debe seleccionar una actividad');
}

// Obtener datos
$actividad = $controladorActividad->obtenerActividad($id_actividad);
$nombre_actividad = $actividad['nombre'] ?? 'Actividad';

// Obtener departamento del usuario
$iddepartamento = obtenerDepartamentoUsuario();

if (!$iddepartamento && $_SESSION['usuario']['idrol'] != 4) {
    die('Usuario sin departamento asignado');
}

// VALIDACIÓN DE ACCESO: Verificar que el campamento pertenece al departamento del usuario
if ($_SESSION['usuario']['idrol'] != 4) { // Si no es admin
    if (!$controladorCampamento->verificarAccesoCampamento($id_actividad, $iddepartamento)) {
        die('No tienes acceso a este campamento');
    }
}

// Obtener inscripciones y agrupar por distrito
$distritos = [];
$total_participantes = 0;

// Obtener distritos del departamento
$listaDistritos = $controladorDistrito->obtenerDistritosPorDepartamento($iddepartamento);

foreach ($listaDistritos as $distrito) {
    $filtros = ['iddistrito' => $distrito['iddistrito']];
    $resultado = $controladorInscripcion->obtenerInscripcionesActividad($id_actividad, $filtros);

    if (!empty($resultado['inscripciones'])) {
        $distritos[] = [
            'nombre' => $distrito['nombre'],
            'participantes' => $resultado['inscripciones'],
            'total' => count($resultado['inscripciones'])
        ];
        $total_participantes += count($resultado['inscripciones']);
    }
}

if (empty($distritos)) {
    die('No hay participantes inscritos para exportar');
}

// ============================================================================
// EXPORTAR A EXCEL (CSV)
// ============================================================================
if ($formato == 'excel') {
    $filename = 'participantes_por_distrito_' . date('Y-m-d_His') . '.csv';

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');

    // BOM para UTF-8
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

    // ========== TÍTULO Y ENCABEZADO ==========
    fputcsv($output, ['═══════════════════════════════════════════════════════════════════════════']);
    fputcsv($output, ['📍 PARTICIPANTES POR DISTRITO']);
    fputcsv($output, ['═══════════════════════════════════════════════════════════════════════════']);
    fputcsv($output, []);

    // Información del reporte
    fputcsv($output, ['🏕️ INFORMACIÓN DEL REPORTE']);
    fputcsv($output, ['Campamento:', $nombre_actividad]);
    fputcsv($output, ['Fecha de exportación:', date('d/m/Y H:i')]);
    fputcsv($output, ['Generado por:', $_SESSION['usuario']['nombre']]);
    fputcsv($output, []);

    // ========== ESTADÍSTICAS ==========
    fputcsv($output, ['📊 RESUMEN GENERAL']);
    fputcsv($output, ['───────────────────────────────────────────────────────────────────────────']);
    fputcsv($output, ['Total de Distritos', 'Total de Participantes']);
    fputcsv($output, [count($distritos), $total_participantes]);
    fputcsv($output, ['───────────────────────────────────────────────────────────────────────────']);
    fputcsv($output, []);

    // ========== LISTADO DE PARTICIPANTES POR DISTRITO ==========
    fputcsv($output, ['👥 LISTADO DETALLADO POR DISTRITO']);
    fputcsv($output, ['═══════════════════════════════════════════════════════════════════════════']);
    fputcsv($output, []);

    // Encabezados de columnas
    fputcsv($output, [
        'DISTRITO',
        '#',
        'NOMBRE COMPLETO',
        'GRUPO',
        'GÉNERO',
        'TELÉFONO',
        'CORREO ELECTRÓNICO',
        'ESTADO DE PAGO',
        'MÉTODO DE PAGO',
        'MONTO',
        'FECHA DE INSCRIPCIÓN'
    ]);

    // Datos por distrito
    foreach ($distritos as $index => $distrito) {
        $nombre_distrito = strtoupper($distrito['nombre']);

        // Separador visual antes de cada distrito (excepto el primero)
        if ($index > 0) {
            fputcsv($output, ['', '', '', '', '', '', '', '', '', '', '']);
        }

        $num = 1;
        foreach ($distrito['participantes'] as $participante) {
            fputcsv($output, [
                $nombre_distrito,
                $num++,
                $participante['nombre_persona'] ?? $participante['nombre'] ?? 'Sin nombre',
                $participante['nombre_grupo'] ?? 'Sin grupo asignado',
                $participante['genero'] ?? 'No especificado',
                $participante['telefono'] ?? 'Sin teléfono',
                $participante['email'] ?? 'Sin email',
                strtoupper($participante['estado_pago'] ?? 'PENDIENTE'),
                $participante['metodo_pago'] ?? 'No especificado',
                '$' . number_format($participante['monto_pagado'] ?? 0, 2),
                date('d/m/Y', strtotime($participante['fecha_inscripcion'] ?? 'now'))
            ]);
        }
    }

    // ========== RESUMEN POR DISTRITO ==========
    fputcsv($output, []);
    fputcsv($output, ['═══════════════════════════════════════════════════════════════════════════']);
    fputcsv($output, ['📊 RESUMEN POR DISTRITO']);
    fputcsv($output, ['───────────────────────────────────────────────────────────────────────────']);
    fputcsv($output, ['Distrito', 'Total Participantes']);

    foreach ($distritos as $distrito) {
        fputcsv($output, [$distrito['nombre'], $distrito['total']]);
    }

    fputcsv($output, ['───────────────────────────────────────────────────────────────────────────']);
    fputcsv($output, ['TOTAL GENERAL', $total_participantes]);
    fputcsv($output, ['───────────────────────────────────────────────────────────────────────────']);

    // Pie de página
    fputcsv($output, []);
    fputcsv($output, ['═══════════════════════════════════════════════════════════════════════════']);
    fputcsv($output, ['Fin del reporte - Total de distritos: ' . count($distritos) . ' | Total de participantes: ' . $total_participantes]);
    fputcsv($output, ['Generado el: ' . date('d/m/Y H:i:s')]);
    fputcsv($output, ['Sistema de Gestión - Iglesia de Dios El Salvador']);
    fputcsv($output, ['═══════════════════════════════════════════════════════════════════════════']);

    fclose($output);
    exit;
}

// ============================================================================
// EXPORTAR A PDF
// ============================================================================
if ($formato == 'pdf') {
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Participantes por Distrito</title>
        <style>
            body { font-family: Arial, sans-serif; font-size: 10px; margin: 20px; }
            h1 { color: #0d6efd; font-size: 22px; margin-bottom: 5px; border-bottom: 3px solid #0d6efd; padding-bottom: 5px; }
            h2 { color: #0d6efd; font-size: 13px; margin-top: 15px; margin-bottom: 8px; background: #f8f9fa; padding: 8px; border-left: 4px solid #0d6efd; }
            .header-info { margin-bottom: 15px; font-size: 9px; color: #6c757d; }
            .stats { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
            .stats-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
            .stat-item { text-align: center; }
            .stat-value { font-size: 32px; font-weight: bold; }
            .stat-label { font-size: 9px; text-transform: uppercase; opacity: 0.9; margin-top: 3px; }
            .distrito-card { margin-bottom: 25px; page-break-inside: avoid; border: 1px solid #dee2e6; border-radius: 8px; overflow: hidden; }
            .distrito-header { background: linear-gradient(90deg, #0d6efd, #0a58ca); color: white; padding: 10px; }
            .distrito-title { font-size: 13px; font-weight: bold; margin: 0; }
            .distrito-count { float: right; background: rgba(255,255,255,0.25); padding: 3px 10px; border-radius: 12px; font-size: 10px; }
            table { width: 100%; border-collapse: collapse; font-size: 9px; }
            th { background: #f8f9fa; color: #495057; padding: 6px 4px; text-align: left; font-size: 8px; border-bottom: 2px solid #dee2e6; }
            td { padding: 5px 4px; border-bottom: 1px solid #f1f1f1; }
            tr:hover { background: #f8f9fa; }
            .badge { padding: 2px 5px; border-radius: 3px; font-size: 7px; font-weight: bold; white-space: nowrap; }
            .badge-validado { background: #d1fae5; color: #065f46; }
            .badge-pendiente { background: #fef3c7; color: #92400e; }
            .badge-pagado { background: #dbeafe; color: #1e40af; }
            .badge-completado { background: #d1fae5; color: #065f46; }
            .footer { margin-top: 30px; text-align: center; color: #6c757d; font-size: 8px; border-top: 1px solid #dee2e6; padding-top: 10px; }
            .resumen-final { margin-top: 20px; background: #f8f9fa; padding: 15px; border-radius: 8px; }
            .resumen-final h3 { color: #0d6efd; font-size: 14px; margin-top: 0; }
            .resumen-table { width: 100%; }
            .resumen-table td { padding: 5px; border-bottom: 1px solid #dee2e6; }page-break-after: always; }
        </style>
    </head>
    <body>
        <h1>🌍 Participantes por Distrito</h1>
        <div class="header-info">
            <strong>Campamento:</strong> ' . htmlspecialchars($nombre_actividad) . '<br>
            <strong>Fecha de exportación:</strong> ' . date('d/m/Y H:i') . '<br>
            <strong>Generado por:</strong> ' . htmlspecialchars($_SESSION['usuario']['nombre']) . '
        </div>
        
        <div class="stats">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-value">' . count($distritos) . '</div>
                    <div class="stat-label">Distritos Participantes</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">' . $total_participantes . '</div>
                    <div class="stat-label">Total Participantes</div>
                </div>
            </div>
        </div>';

    foreach ($distritos as $distrito) {
        $html .= '
        <div class="distrito-card">
            <div class="distrito-header">
                <span class="distrito-count">' . $distrito['total'] . ' participantes</span>
                <div class="distrito-title">📍 ' . htmlspecialchars($distrito['nombre']) . '</div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 4%">#</th>
                        <th style="width: 24%">Nombre</th>
                        <th style="width: 18%">Email</th>
                        <th style="width: 8%">Género</th>
                        <th style="width: 12%">Teléfono</th>
                        <th style="width: 10%">Estado</th>
                        <th style="width: 12%">Método</th>
                        <th style="width: 8%">Monto</th>
                    </tr>
                </thead>
                <tbody>';

        $num = 1;
        foreach ($distrito['participantes'] as $participante) {
            $estado_class = 'badge-' . ($participante['estado_pago'] ?? 'pendiente');
            $genero_icon = '';
            if (($participante['genero'] ?? '') === 'Masculino')
                $genero_icon = '♂ ';
            if (($participante['genero'] ?? '') === 'Femenino')
                $genero_icon = '♀ ';

            $html .= '
                <tr>
                    <td>' . $num++ . '</td>
                    <td><strong>' . htmlspecialchars($participante['nombre_persona'] ?? $participante['nombre'] ?? 'N/A') . '</strong></td>
                    <td style="font-size: 8px">' . htmlspecialchars($participante['email'] ?? '-') . '</td>
                    <td>' . $genero_icon . ($participante['genero'] ?? '-') . '</td>
                    <td>' . htmlspecialchars($participante['telefono'] ?? '-') . '</td>
                    <td><span class="badge ' . $estado_class . '">' . ucfirst($participante['estado_pago'] ?? 'pendiente') . '</span></td>
                    <td style="font-size: 8px">' . ($participante['metodo_pago'] ?? '-') . '</td>
                    <td>$' . number_format($participante['monto_pagado'] ?? 0, 2) . '</td>
                </tr>';
        }

        $html .= '
                </tbody>
            </table>
        </div>';
    }

    // Resumen final
    $html .= '
        <div class="resumen-final">
            <h3>📊 Resumen por Distrito</h3>
            <table class="resumen-table">
                <thead>
                    <tr>
                        <th>Distrito</th>
                        <th style="text-align: right">Participantes</th>
                    </tr>
                </thead>
                <tbody>';

    foreach ($distritos as $distrito) {
        $html .= '
                    <tr>
                        <td><strong>' . htmlspecialchars($distrito['nombre']) . '</strong></td>
                        <td style="text-align: right"><strong>' . $distrito['total'] . '</strong></td>
                    </tr>';
    }

    $html .= '
                    <tr style="background: #e9ecef; font-weight: bold;">
                        <td>TOTAL GENERAL</td>
                        <td style="text-align: right">' . $total_participantes . '</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="footer">
            Generado por Sistema de Gestión - Iglesia de Dios El Salvador<br>
            ' . date('Y') . ' - Todos los derechos reservados
        </div>
    </body>
    </html>';

    // Try to use DomPDF if available, otherwise output HTML
    $use_dompdf = class_exists('Dompdf\\Dompdf');

    if ($use_dompdf) {
        require_once __DIR__ . '/../../vendor/autoload.php';
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('participantes_distrito_' . date('Y-m-d') . '.pdf', ['Attachment' => true]);
    } else {
        // Fallback: Print HTML for browser-based PDF generation
        header('Content-Type: text/html; charset=utf-8');
        echo $html;
        echo '<script>window.print();</script>';
    }

    exit;
}

// Formato no soportado
die('Formato de exportación no soportado');
?>