<?php
// Exportar grupos con miembros a Excel o PDF
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol nacional
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 1) {
    die('No autorizado');
}

require_once __DIR__ . '/../../controladores/controlador_grupos.php';
require_once __DIR__ . '/../../controladores/controlador_actividad.php';
require_once __DIR__ . '/../../controladores/controlador_campamento.php';
require_once __DIR__ . '/includes/helper_permisos.php';

$controladorGrupos = new controlador_grupos();
$controladorActividad = new controlador_actividad();
$controladorCampamento = new controlador_campamento();

// Obtener departamento del usuario nacional
$iddepartamento = obtenerDepartamentoUsuario();

if (!$iddepartamento && $_SESSION['usuario']['idrol'] != 4) {
    die('Usuario sin departamento asignado');
}

// Obtener parámetros
$id_actividad = $_GET['actividad'] ?? null;
$formato = $_GET['formato'] ?? 'excel';

if (!$id_actividad) {
    die('Debe seleccionar una actividad');
}

// Obtener datos
$actividad = $controladorActividad->obtenerActividad($id_actividad);

// VALIDACIÓN DE ACCESO: Verificar que el campamento pertenece al departamento del usuario
if ($_SESSION['usuario']['idrol'] != 4) { // Si no es admin
    if (!$controladorCampamento->verificarAccesoCampamento($id_actividad, $iddepartamento)) {
        die('No tienes acceso a este campamento');
    }
}
$grupos = $controladorGrupos->obtenerGruposConMiembros($id_actividad);
$estadisticas = $controladorGrupos->obtenerEstadisticasGrupos($id_actividad);

if (empty($grupos)) {
    die('No hay grupos para exportar');
}

$nombre_actividad = $actividad['nombre'] ?? 'Actividad';

// ============================================================================
// EXPORTAR A EXCEL (CSV bien organizado)
// ============================================================================
if ($formato == 'excel') {
    $filename = 'grupos_' . date('Y-m-d_His') . '.csv';

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');

    // BOM para UTF-8
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

    // ========== ENCABEZADO (3 filas) ==========
    fputcsv($output, ['LISTADO DE GRUPOS CON MIEMBROS']);
    fputcsv($output, ['Campamento:', $nombre_actividad, '', 'Fecha:', date('d/m/Y H:i'), '', 'Usuario:', $_SESSION['usuario']['nombre']]);
    fputcsv($output, []); // Fila en blanco

    // ========== ESTADÍSTICAS (3 filas) ==========
    fputcsv($output, ['ESTADÍSTICAS']);
    fputcsv($output, ['Total de Grupos', 'Total de Participantes', 'Promedio por Grupo']);
    fputcsv($output, [$estadisticas['total_grupos'], $estadisticas['total_participantes'], $estadisticas['promedio_miembros']]);
    fputcsv($output, []); // Fila en blanco

    // ========== DATOS (Tabla completa) ==========
    fputcsv($output, ['LISTADO DE MIEMBROS POR GRUPO']);

    // Encabezados de columnas - UNA SOLA VEZ
    fputcsv($output, [
        'GRUPO',
        'LÍDER DEL GRUPO',
        '#',
        'NOMBRE COMPLETO',
        'GÉNERO',
        'TELÉFONO',
        'EMAIL',
        'ESTADO DE PAGO',
        'DISTRITO'
    ]);

    // Datos - Una fila por cada miembro
    foreach ($grupos as $grupo) {
        $nombre_grupo = strtoupper($grupo['nombre_grupo']);
        $nombre_lider = $grupo['nombre_lider'] ?? 'Sin líder';

        if (!empty($grupo['miembros'])) {
            $num = 1;
            foreach ($grupo['miembros'] as $miembro) {
                fputcsv($output, [
                    $nombre_grupo,
                    $nombre_lider,
                    $num++,
                    $miembro['nombre'],
                    $miembro['genero'] ?? 'No especificado',
                    $miembro['telefono'] ?? '',
                    $miembro['email'] ?? '',
                    strtoupper($miembro['estado_pago'] ?? 'PENDIENTE'),
                    $miembro['distrito_nombre'] ?? ''
                ]);
            }
        } else {
            fputcsv($output, [
                $nombre_grupo,
                $nombre_lider,
                '',
                'SIN MIEMBROS ASIGNADOS',
                '',
                '',
                '',
                '',
                ''
            ]);
        }
    }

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
        <title>Listado de Grupos</title>
        <style>
            body { font-family: Arial, sans-serif; font-size: 11px; margin: 20px; }
            h1 { color: #667eea; font-size: 22px; margin-bottom: 5px; border-bottom: 3px solid #667eea; padding-bottom: 5px; }
            h2 { color: #667eea; font-size: 14px; margin-top: 15px; margin-bottom: 8px; background: #f8f9fa; padding: 8px; border-left: 4px solid #667eea; }
            .header-info { margin-bottom: 15px; font-size: 10px; color: #6c757d; }
            .stats { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
            .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }
            .stat-item { text-align: center; }
            .stat-value { font-size: 28px; font-weight: bold; }
            .stat-label { font-size: 9px; text-transform: uppercase; opacity: 0.9; margin-top: 3px; }
            .group-card { margin-bottom: 20px; page-break-inside: avoid; border: 1px solid #e9ecef; border-radius: 8px; overflow: hidden; }
            .group-header { background: linear-gradient(90deg, #667eea, #764ba2); color: white; padding: 10px; }
            .group-title { font-size: 14px; font-weight: bold; margin: 0; }
            .group-leader { font-size: 10px; margin-top: 3px; opacity: 0.95; }
            .group-count { float: right; background: rgba(255,255,255,0.2); padding: 3px 10px; border-radius: 12px; font-size: 10px; }
            table { width: 100%; border-collapse: collapse; font-size: 10px; }
            th { background: #f8f9fa; color: #495057; padding: 8px 6px; text-align: left; font-size: 9px; border-bottom: 2px solid #dee2e6; }
            td { padding: 6px; border-bottom: 1px solid #f1f1f1; }
            tr:hover { background: #f8f9fa; }
            .badge { padding: 2px 6px; border-radius: 3px; font-size: 8px; font-weight: bold; }
            .badge-validado { background: #d1fae5; color: #065f46; }
            .badge-pendiente { background: #fef3c7; color: #92400e; }
            .badge-pagado { background: #dbeafe; color: #1e40af; }
            .empty-state { text-align: center; color: #6c757d; padding: 20px; font-style: italic; }
            .footer { margin-top: 30px; text-align: center; color: #6c757d; font-size: 9px; border-top: 1px solid #dee2e6; padding-top: 10px; }
            .page-break { page-break-after: always; }
        </style>
    </head>
    <body>
        <h1>👥 Listado de Grupos con Miembros</h1>
        <div class="header-info">
            <strong>Campamento:</strong> ' . htmlspecialchars($nombre_actividad) . '<br>
            <strong>Fecha de exportación:</strong> ' . date('d/m/Y H:i') . '<br>
            <strong>Generado por:</strong> ' . htmlspecialchars($_SESSION['usuario']['nombre']) . '
        </div>
        
        <div class="stats">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-value">' . $estadisticas['total_grupos'] . '</div>
                    <div class="stat-label">Grupos Totales</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">' . $estadisticas['total_participantes'] . '</div>
                    <div class="stat-label">Participantes</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">' . $estadisticas['promedio_miembros'] . '</div>
                    <div class="stat-label">Promedio por Grupo</div>
                </div>
            </div>
        </div>';

    $grupo_num = 1;
    foreach ($grupos as $grupo) {
        $total_miembros = count($grupo['miembros']);

        $html .= '
        <div class="group-card">
            <div class="group-header">
                <span class="group-count">' . $total_miembros . ' miembros</span>
                <div class="group-title">Grupo ' . $grupo_num++ . ': ' . htmlspecialchars($grupo['nombre_grupo']) . '</div>';

        if ($grupo['nombre_lider']) {
            $html .= '<div class="group-leader">👤 Líder: ' . htmlspecialchars($grupo['nombre_lider']) . '</div>';
        }

        $html .= '
            </div>';

        if (!empty($grupo['miembros'])) {
            $html .= '
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 25%">Nombre</th>
                        <th style="width: 10%">Género</th>
                        <th style="width: 15%">Teléfono</th>
                        <th style="width: 20%">Email</th>
                        <th style="width: 12%">Estado</th>
                        <th style="width: 13%">Distrito</th>
                    </tr>
                </thead>
                <tbody>';

            $num = 1;
            foreach ($grupo['miembros'] as $miembro) {
                $estado_class = 'badge-' . ($miembro['estado_pago'] ?? 'pendiente');
                $html .= '
                    <tr>
                        <td>' . $num++ . '</td>
                        <td><strong>' . htmlspecialchars($miembro['nombre']) . '</strong></td>
                        <td>' . ($miembro['genero'] === 'Masculino' ? '♂' : ($miembro['genero'] === 'Femenino' ? '♀' : '')) . ' ' . ($miembro['genero'] ?? '') . '</td>
                        <td>' . htmlspecialchars($miembro['telefono'] ?? '-') . '</td>
                        <td style="font-size: 9px">' . htmlspecialchars($miembro['email'] ?? '-') . '</td>
                        <td><span class="badge ' . $estado_class . '">' . ucfirst($miembro['estado_pago'] ?? 'pendiente') . '</span></td>
                        <td style="font-size: 9px">' . htmlspecialchars($miembro['distrito_nombre'] ?? '-') . '</td>
                    </tr>';
            }

            $html .= '
                </tbody>
            </table>';
        } else {
            $html .= '<div class="empty-state">Sin miembros asignados</div>';
        }

        $html .= '
        </div>';
    }

    $html .= '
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
        $dompdf->stream('grupos_' . date('Y-m-d') . '.pdf', ['Attachment' => true]);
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