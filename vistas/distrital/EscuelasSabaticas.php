<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header("Location: ../../index.php");
    exit();
}
$usuario = $_SESSION['usuario'];

include_once(__DIR__ . "/../../controladores/controlador_Escuelasabatica.php");
$controladorEscuela = new controlador_Escuelasabatica();
$escuelas = $controladorEscuela->listarEscuelasSabatica();

// Función para escanear y parsear PDFs históricos
function obtenerEscuelasHistoricas()
{
    $directorio = __DIR__ . "/../EscuelasPDF/";
    $archivos = [];

    if (!is_dir($directorio)) {
        return $archivos;
    }

    $files = scandir($directorio);

    foreach ($files as $file) {
        if ($file === '.' || $file === '..' || !preg_match('/\.pdf$/i', $file)) {
            continue;
        }

        // Parseamos el nombre del archivo
        $info = parsearNombreEscuela($file);
        if ($info) {
            $info['archivo'] = $file;
            $info['ruta'] = BASE_URL . "vistas/EscuelasPDF/" . $file;
            $archivos[] = $info;
        }
    }

    // Ordenar por año descendente, luego por trimestre descendente
    usort($archivos, function ($a, $b) {
        if ($a['año'] != $b['año']) {
            return $b['año'] - $a['año'];
        }
        return $b['trimestre'] - $a['trimestre'];
    });

    return $archivos;
}

function parsearNombreEscuela($filename)
{
    // Remover timestamp si existe (archivos duplicados con timestamp al inicio)
    $nombre = preg_replace('/^\d+-/', '', $filename);

    // Patrones comunes: escuela[departamento][trimestre][año].pdf
    $patrones = [
        '/^escuelafemenil(\d{2})(\d{4})\.pdf$/i' => 'Femenil',
        '/^escuelageneral(\d{2})(\d{4})\.pdf$/i' => 'General',
        '/^escuelainfantil(\d{2})(\d{4})\.pdf$/i' => 'Infantil',
        '/^escuelajuvenil(\d{2})(\d{4})\.pdf$/i' => 'Juvenil',
        '/^escuelaadultos(\d{2})(\d{4})\.pdf$/i' => 'Adultos',
        // Patrón alternativo con guión: escuela[departamento]-[año][trimestre].pdf
        '/^escuelafemenil-(\d{4})(\d{2})\.pdf$/i' => 'Femenil',
        '/^escuelageneral-(\d{4})(\d{2})\.pdf$/i' => 'General',
        '/^escuelainfantil-(\d{4})(\d{2})\.pdf$/i' => 'Infantil',
        '/^escuelajuvenil-(\d{4})(\d{2})\.pdf$/i' => 'Juvenil',
        '/^escuelaadultos-(\d{4})(\d{2})\.pdf$/i' => 'Adultos',
        // Otro patrón: escuela[departamento]_[texto][año]_[timestamp].pdf
        '/^escuelafemenil_\w+(\d{4})_\d+\.pdf$/i' => 'Femenil',
    ];

    foreach ($patrones as $patron => $departamento) {
        if (preg_match($patron, $nombre, $matches)) {
            // Determinar si es formato [trimestre][año] o [año][trimestre]
            if (strlen($matches[1]) == 2 && strlen($matches[2]) == 4) {
                // Formato: [trimestre][año]
                $trimestre = intval($matches[1]);
                $año = intval($matches[2]);
            } elseif (strlen($matches[1]) == 4 && isset($matches[2]) && strlen($matches[2]) == 2) {
                // Formato: [año][trimestre]
                $año = intval($matches[1]);
                $trimestre = intval($matches[2]);
            } elseif (strlen($matches[1]) == 4 && !isset($matches[2])) {
                // Solo año, extraer trimestre del nombre si es posible
                $año = intval($matches[1]);
                if (preg_match('/primer/i', $nombre)) {
                    $trimestre = 1;
                } else {
                    $trimestre = 1; // Default
                }
            } else {
                continue;
            }

            // Validar trimestre
            if ($trimestre < 1 || $trimestre > 4) {
                continue;
            }

            return [
                'departamento' => $departamento,
                'trimestre' => $trimestre,
                'año' => $año
            ];
        }
    }

    return null;
}

// Obtener escuelas históricas
$escuelasHistoricas = obtenerEscuelasHistoricas();

// Aplicar filtros
$filtro_departamento = isset($_GET['departamento']) ? $_GET['departamento'] : '';
$filtro_año = isset($_GET['año']) ? intval($_GET['año']) : 0;
$filtro_trimestre = isset($_GET['trimestre']) ? intval($_GET['trimestre']) : 0;
$filtro_busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';

$escuelasFiltradas = array_filter($escuelasHistoricas, function ($escuela) use ($filtro_departamento, $filtro_año, $filtro_trimestre, $filtro_busqueda) {
    if ($filtro_departamento && $escuela['departamento'] != $filtro_departamento) {
        return false;
    }
    if ($filtro_año && $escuela['año'] != $filtro_año) {
        return false;
    }
    if ($filtro_trimestre && $escuela['trimestre'] != $filtro_trimestre) {
        return false;
    }
    if ($filtro_busqueda) {
        $texto = strtolower($escuela['departamento'] . ' ' . $escuela['año'] . ' ' . $escuela['trimestre']);
        if (strpos($texto, strtolower($filtro_busqueda)) === false) {
            return false;
        }
    }
    return true;
});

// Obtener años únicos para el filtro
$años_disponibles = array_unique(array_map(function ($e) {
    return $e['año'];
}, $escuelasHistoricas));
rsort($años_disponibles);

include 'header.php';
?>

<style>
    .escuelas-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
        padding: 2rem 0;
    }

    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 3rem 0;
        margin-bottom: 2rem;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .hero-section h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .hero-section p {
        font-size: 1.1rem;
        opacity: 0.9;
    }

    .filters-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .filter-group {
        margin-bottom: 1rem;
    }

    .filter-group label {
        font-weight: 600;
        color: #333;
        margin-bottom: 0.5rem;
        display: block;
    }

    .department-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .dept-btn {
        padding: 0.5rem 1rem;
        border: 2px solid #e0e0e0;
        background: white;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
        text-decoration: none;
        color: #333;
    }

    .dept-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .dept-btn.active {
        border-color: #667eea;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .dept-btn.general {
        border-color: #4CAF50;
    }

    .dept-btn.general.active {
        background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
    }

    .dept-btn.femenil {
        border-color: #E91E63;
    }

    .dept-btn.femenil.active {
        background: linear-gradient(135deg, #E91E63 0%, #C2185B 100%);
    }

    .dept-btn.infantil {
        border-color: #FF9800;
    }

    .dept-btn.infantil.active {
        background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);
    }

    .dept-btn.juvenil {
        border-color: #2196F3;
    }

    .dept-btn.juvenil.active {
        background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
    }

    .dept-btn.adultos {
        border-color: #795548;
    }

    .dept-btn.adultos.active {
        background: linear-gradient(135deg, #795548 0%, #5D4037 100%);
    }

    .escuelas-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }

    .escuela-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border-left: 5px solid #667eea;
    }

    .escuela-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .escuela-card.general {
        border-left-color: #4CAF50;
    }

    .escuela-card.femenil {
        border-left-color: #E91E63;
    }

    .escuela-card.infantil {
        border-left-color: #FF9800;
    }

    .escuela-card.juvenil {
        border-left-color: #2196F3;
    }

    .escuela-card.adultos {
        border-left-color: #795548;
    }

    .escuela-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .escuela-icon {
        font-size: 2rem;
    }

    .escuela-title {
        font-size: 1.25rem;
        font-weight: 700;
        margin: 0;
        color: #333;
    }

    .escuela-meta {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    .badge {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .badge-quarter {
        background: #e3f2fd;
        color: #1976d2;
    }

    .badge-year {
        background: #f3e5f5;
        color: #7b1fa2;
    }

    .download-btn {
        width: 100%;
        padding: 0.75rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .download-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .results-info {
        background: white;
        padding: 1rem;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 1rem;
        font-weight: 600;
        color: #666;
    }

    .empty-state {
        background: white;
        border-radius: 15px;
        padding: 3rem;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .empty-state i {
        font-size: 4rem;
        color: #ccc;
        margin-bottom: 1rem;
    }

    .form-select,
    .form-control {
        border-radius: 8px;
        border: 2px solid #e0e0e0;
        padding: 0.5rem 1rem;
    }

    .form-select:focus,
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
</style>

<div class="escuelas-container">
    <div class="container-fluid px-4">
        <div class="hero-section">
            <div class="container">
                <h1>
                    <i class="bi bi-book-half me-3"></i>Escuelas Sabáticas Históricas
                </h1>
                <p>Archivo completo de lecciones por departamento, año y trimestre</p>
            </div>
        </div>

        <div class="filters-card">
            <h5 class="mb-3"><i class="bi bi-funnel me-2"></i>Filtros</h5>
            <form method="GET" id="filterForm">
                <div class="row">
                    <div class="col-12 filter-group">
                        <label>Departamento</label>
                        <div class="department-buttons">
                            <a href="?<?= http_build_query(array_merge($_GET, ['departamento' => ''])) ?>"
                                class="dept-btn <?= $filtro_departamento == '' ? 'active' : '' ?>">
                                Todos
                            </a>
                            <a href="?<?= http_build_query(array_merge($_GET, ['departamento' => 'General'])) ?>"
                                class="dept-btn general <?= $filtro_departamento == 'General' ? 'active' : '' ?>">
                                <i class="bi bi-people me-1"></i>General
                            </a>
                            <a href="?<?= http_build_query(array_merge($_GET, ['departamento' => 'Femenil'])) ?>"
                                class="dept-btn femenil <?= $filtro_departamento == 'Femenil' ? 'active' : '' ?>">
                                <i class="bi bi-person-hearts me-1"></i>Femenil
                            </a>
                            <a href="?<?= http_build_query(array_merge($_GET, ['departamento' => 'Infantil'])) ?>"
                                class="dept-btn infantil <?= $filtro_departamento == 'Infantil' ? 'active' : '' ?>">
                                <i class="bi bi-emoji-smile me-1"></i>Infantil
                            </a>
                            <a href="?<?= http_build_query(array_merge($_GET, ['departamento' => 'Juvenil'])) ?>"
                                class="dept-btn juvenil <?= $filtro_departamento == 'Juvenil' ? 'active' : '' ?>">
                                <i class="bi bi-person-raised-hand me-1"></i>Juvenil
                            </a>
                            <a href="?<?= http_build_query(array_merge($_GET, ['departamento' => 'Adultos'])) ?>"
                                class="dept-btn adultos <?= $filtro_departamento == 'Adultos' ? 'active' : '' ?>">
                                <i class="bi bi-person-badge me-1"></i>Adultos
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-4 filter-group">
                        <label for="año">Año</label>
                        <select name="año" id="año" class="form-select" onchange="this.form.submit()">
                            <option value="0">Todos los años</option>
                            <?php foreach ($años_disponibles as $año): ?>
                                <option value="<?= $año ?>" <?= $filtro_año == $año ? 'selected' : '' ?>>
                                    <?= $año ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 filter-group">
                        <label for="trimestre">Trimestre</label>
                        <select name="trimestre" id="trimestre" class="form-select" onchange="this.form.submit()">
                            <option value="0">Todos los trimestres</option>
                            <option value="1" <?= $filtro_trimestre == 1 ? 'selected' : '' ?>>1er Trimestre (Ene-Mar)
                            </option>
                            <option value="2" <?= $filtro_trimestre == 2 ? 'selected' : '' ?>>2do Trimestre (Abr-Jun)
                            </option>
                            <option value="3" <?= $filtro_trimestre == 3 ? 'selected' : '' ?>>3er Trimestre (Jul-Sep)
                            </option>
                            <option value="4" <?= $filtro_trimestre == 4 ? 'selected' : '' ?>>4to Trimestre (Oct-Dic)
                            </option>
                        </select>
                    </div>
                    <div class="col-md-4 filter-group">
                        <label for="busqueda">Búsqueda</label>
                        <input type="text" name="busqueda" id="busqueda" class="form-control" placeholder="Buscar..."
                            value="<?= htmlspecialchars($filtro_busqueda) ?>">
                    </div>
                </div>
            </form>
        </div>

        <?php if (!empty($escuelasFiltradas)): ?>
            <div class="results-info">
                <i class="bi bi-info-circle me-2"></i>
                Mostrando <?= count($escuelasFiltradas) ?> resultado<?= count($escuelasFiltradas) != 1 ? 's' : '' ?>
            </div>

            <div class="escuelas-grid">
                <?php foreach ($escuelasFiltradas as $escuela): ?>
                    <div class="escuela-card <?= strtolower($escuela['departamento']) ?>">
                        <div class="escuela-header">
                            <div class="escuela-icon">
                                <?php
                                $iconos = [
                                    'General' => '📖',
                                    'Femenil' => '💝',
                                    'Infantil' => '🎨',
                                    'Juvenil' => '🎯',
                                    'Adultos' => '📚'
                                ];
                                echo $iconos[$escuela['departamento']] ?? '📄';
                                ?>
                            </div>
                            <h3 class="escuela-title"><?= htmlspecialchars($escuela['departamento']) ?></h3>
                        </div>
                        <div class="escuela-meta">
                            <span class="badge badge-quarter">
                                <i class="bi bi-calendar3 me-1"></i><?= $escuela['trimestre'] ?>° Trimestre
                            </span>
                            <span class="badge badge-year">
                                <i class="bi bi-calendar-event me-1"></i><?= $escuela['año'] ?>
                            </span>
                        </div>
                        <a href="<?= htmlspecialchars($escuela['ruta']) ?>" class="download-btn" target="_blank">
                            <i class="bi bi-file-earmark-pdf me-2"></i>Descargar PDF
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-search"></i>
                <h3>No se encontraron resultados</h3>
                <p class="text-muted">Intenta ajustar los filtros para ver más escuelas sabáticas</p>
                <a href="EscuelasSabaticas.php" class="btn btn-primary mt-3">
                    <i class="bi bi-arrow-clockwise me-2"></i>Limpiar filtros
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>