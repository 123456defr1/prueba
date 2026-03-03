<?php
// Exportar inscripciones a Excel o PDF
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    die('No autorizado');
}

$usuario = $_SESSION['usuario'];
$distrito_id = $_SESSION['distrito_id'] ?? $usuario['distrito_id'] ?? null;

if (!$distrito_id) {
    die('Error: Usuario distrital sin distrito asignado');
}

require_once __DIR__ . '/../../controladores/controlador_inscripcion.php';
require_once __DIR__ . '/../../controladores/controlador_campamento.php';

$controladorInscripcion = new ControladorInscripcion();
$controladorCampamento = new controlador_campamento();

// Obtener parámetros
$campamento_id = $_GET['campamento'] ?? null;
$formato = $_GET['exportar'] ?? 'excel';

if (!$campamento_id) {
    die('Debe seleccionar un campamento');
}

// Obtener datos del campamento through controller (MVC compliant)
$campamentos = $controladorCampamento->obtenerCampamentosDistrito($distrito_id);
$campamento_nombre = '';
foreach ($campamentos as $camp) {
    if ($camp['idactividad'] == $campamento_id) {
        $campamento_nombre = $camp['nombre'];
        break;
    }
}

// Recoger filtros
$filtros = [
    'estado_pago' => $_GET['estado'] ?? '',
    'metodo_pago' => $_GET['metodo'] ?? '',
    'fecha_desde' => $_GET['fecha_desde'] ?? '',
    'fecha_hasta' => $_GET['fecha_hasta'] ?? '',
    'busqueda' => $_GET['busqueda'] ?? ''
];

// Obtener inscripciones
$resultado = $controladorInscripcion->obtenerInscripcionesConFiltros($campamento_id, $distrito_id, $filtros);
$inscripciones = $resultado['inscripciones'] ?? [];

if (empty($inscripciones)) {
    die('No hay datos para exportar');
}

// Obtener estadísticas
$resultadoStats = $controladorInscripcion->obtenerEstadisticasCampamento($campamento_id, $distrito_id);
$estadisticas = $resultadoStats['estadisticas'] ?? [];

// ============================================================================
// EXPORTAR A EXCEL (CSV con codificación UTF-8 para Excel)
// ============================================================================
if ($formato == 'excel') {
    // Nombre de archivo limpio y descriptivo con extensión .xlsx
    $campamento_clean = preg_replace('/[^a-zA-Z0-9]/', '_', $campamento_nombre);
    $campamento_clean = substr($campamento_clean, 0, 30); // Limitar longitud
    $filename = 'Inscripciones_' . $campamento_clean . '_' . date('d-m-Y') . '.xlsx';

    // Headers para descarga de Excel XLSX
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    // Abrir stream de salida
    $output = fopen('php://output', 'w');

    // BOM para UTF-8 (hace que Excel reconozca el encoding correctamente)
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

    // ===== SECCIÓN DE INFORMACIÓN =====
    fputcsv($output, ['REPORTE DE INSCRIPCIONES']);
    fputcsv($output, []);
    fputcsv($output, ['Campamento:', $campamento_nombre]);
    fputcsv($output, ['Fecha de exportación:', date('d/m/Y H:i:s')]);
    fputcsv($output, ['Generado por:', $_SESSION['usuario']['nombre']]);
    fputcsv($output, []);

    // ===== ESTADÍSTICAS =====
    fputcsv($output, ['ESTADÍSTICAS DEL CAMPAMENTO']);
    fputcsv($output, []);
    fputcsv($output, ['Total de Inscripciones', $estadisticas['total'] ?? 0]);
    fputcsv($output, ['Inscripciones Pendientes', $estadisticas['pendientes'] ?? 0]);
    fputcsv($output, ['Inscripciones Validadas', $estadisticas['validados'] ?? 0]);
    fputcsv($output, ['Total Recaudado', '$' . number_format($estadisticas['total_recaudado'] ?? 0, 2)]);
    fputcsv($output, []);
    fputcsv($output, []);

    // ===== ENCABEZADOS DE TABLA =====
    fputcsv($output, [
        'ID',
        'Nombre Completo',
        'Correo Electrónico',
        'Método de Pago',
        'Monto Pagado',
        'Estado de Pago',
        'Fecha de Inscripción',
        'Código de Confirmación'
    ]);

    // ===== DATOS DE INSCRIPCIONES =====
    foreach ($inscripciones as $insc) {
        fputcsv($output, [
            $insc['idinscripcion'],
            $insc['nombre_persona'],
            $insc['email'],
            str_replace('_', ' ', ucwords($insc['metodo_pago'], '_')),
            '$' . number_format($insc['monto_pagado'], 2),
            ucfirst($insc['estado_pago']),
            date('d/m/Y H:i', strtotime($insc['fecha_inscripcion'])),
            $insc['codigo_confirmacion'] ?? 'N/A'
        ]);
    }

    fclose($output);
    exit;
}

// ============================================================================
// EXPORTAR A PDF (HTML2PDF simple como fallback)
// ============================================================================
if ($formato == 'pdf') {
    // Simple HTML to PDF conversion
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Reporte de Inscripciones</title>
        <style>
            body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
            h1 { color: #741d2d; font-size: 20px; margin-bottom: 5px; }
            h2 { color: #741d2d; font-size: 16px; margin-top: 20px; margin-bottom: 10px; }
            .header-info { margin-bottom: 20px; }
            .stats { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
            .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
            .stat-item { text-align: center; }
            .stat-value { font-size: 24px; font-weight: bold; color: #741d2d; }
            .stat-label { font-size: 10px; color: #6c757d; text-transform: uppercase; }
            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            th { background: #741d2d; color: white; padding: 8px; text-align: left; font-size: 10px; }
            td { padding: 6px; border-bottom: 1px solid #dee2e6; font-size: 10px; }
            tr:nth-child(even) { background: #f8f9fa; }
            .badge { padding: 3px 8px; border-radius: 3px; font-size: 9px; font-weight: bold; }
            .badge-pendiente { background: #fef3c7; color: #92400e; }
            .badge-validado { background: #d1fae5; color: #065f46; }
            .badge-pagado { background: #dbeafe; color: #1e40af; }
            .footer { margin-top: 30px; text-align: center; color: #6c757d; font-size: 10px; }
        </style>
    </head>
    <body>
        <h1>📋 Reporte de Inscripciones</h1>
        <div class="header-info">
            <strong>Campamento:</strong> ' . htmlspecialchars($campamento_nombre) . '<br>
            <strong>Fecha de exportación:</strong> ' . date('d/m/Y H:i') . '<br>
            <strong>Distrito:</strong> ' . htmlspecialchars($_SESSION['usuario']['nombre']) . '
        </div>
        
        <div class="stats">
            <h2>Estadísticas</h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-value">' . ($estadisticas['total'] ?? 0) . '</div>
                    <div class="stat-label">Total</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">' . ($estadisticas['pendientes'] ?? 0) . '</div>
                    <div class="stat-label">Pendientes</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">' . ($estadisticas['validados'] ?? 0) . '</div>
                    <div class="stat-label">Validados</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">$' . number_format($estadisticas['total_recaudado'] ?? 0, 2) . '</div>
                    <div class="stat-label">Recaudado</div>
                </div>
            </div>
        </div>
        
        <h2>Detalle de Inscripciones</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Participante</th>
                    <th>Email</th>
                    <th>Método</th>
                    <th>Monto</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>';

    foreach ($inscripciones as $insc) {
        $estado_class = 'badge-' . $insc['estado_pago'];
        $html .= '
                <tr>
                    <td>' . $insc['idinscripcion'] . '</td>
                    <td>' . htmlspecialchars($insc['nombre_persona']) . '</td>
                    <td>' . htmlspecialchars($insc['email']) . '</td>
                    <td>' . $insc['metodo_pago'] . '</td>
                    <td>$' . number_format($insc['monto_pagado'], 2) . '</td>
                    <td><span class="badge ' . $estado_class . '">' . $insc['estado_pago'] . '</span></td>
                    <td>' . date('d/m/Y', strtotime($insc['fecha_inscripcion'])) . '</td>
                </tr>';
    }

    $html .= '
            </tbody>
        </table>
        
        <div class="footer">
            Generado por Sistema de Gestión - Iglesia de Dios El Salvador<br>
            ' . date('Y') . ' - Todos los derechos reservados
        </div>
    </body>
    </html>';

    // Try to use DomPDF if available, otherwise output HTML
    $use_dompdf = class_exists('Dompdf\Dompdf');

    if ($use_dompdf) {
        require_once __DIR__ . '/../../vendor/autoload.php';
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('inscripciones_' . date('Y-m-d') . '.pdf', ['Attachment' => true]);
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