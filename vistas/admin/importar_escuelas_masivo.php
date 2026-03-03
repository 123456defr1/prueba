<?php
include_once(__DIR__ . "/../../controladores/controlador_Escuelasabatica.php");
include_once(__DIR__ . "/../../controladores/controladorusuario.php");

$usuario = verificarSesion();
verificarRol(['4']);

$controlador = new controlador_Escuelasabatica();

// Procesar importación si se envió el formulario
if (isset($_POST['importar_masivo'])) {
    $creado_por_usuario_id = $_SESSION['usuario']['idusuario'] ?? null;
    $resultado = $controlador->importarMasivo($creado_por_usuario_id);

    // Guardar resultado en sesión para mostrarlo
    $_SESSION['resultado_importacion'] = $resultado;

    header("Location: index.php?url=importar_escuelas_masivo&importado=1");
    exit;
}

// Obtener resultado de importación si existe
$resultadoImportacion = null;
if (isset($_GET['importado']) && isset($_SESSION['resultado_importacion'])) {
    $resultadoImportacion = $_SESSION['resultado_importacion'];
    unset($_SESSION['resultado_importacion']);
}

// Obtener lista de archivos PDF en la carpeta vistas/EscuelasPDF
$directorio = __DIR__ . "/../../vistas/EscuelasPDF/";
$archivosPDF = [];
if (is_dir($directorio)) {
    $archivos = glob($directorio . '*.pdf');
    foreach ($archivos as $archivo) {
        $archivosPDF[] = basename($archivo);
    }
}
?>



    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>vistas/css/agregarescuela.css">

    <style>
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .stat-card.success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .stat-card.warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stat-card.error {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            margin: 10px 0;
        }

        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
        }

        .file-list {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            max-height: 400px;
            overflow-y: auto;
        }

        .file-item {
            background: white;
            padding: 12px 15px;
            margin: 8px 0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .file-item i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .result-item {
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            border-left: 4px solid;
        }

        .result-item.success {
            background: #d4edda;
            border-color: #28a745;
            color: #155724;
        }

        .result-item.warning {
            background: #fff3cd;
            border-color: #ffc107;
            color: #856404;
        }

        .result-item.error {
            background: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }

        .btn-import {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 40px;
            font-size: 1.1rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .btn-import:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-file-import me-2"></i>Importación Masiva de Escuelas Sabáticas</h1>
                    <p class="lead mb-0">Importar todos los archivos PDF desde la carpeta vistas/EscuelasPDF</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="index.php?url=listar_escuelas" class="btn btn-outline-light">
                        <i class="fas fa-list me-2"></i>Ver Escuelas
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Mostrar resultado si existe -->
        <?php if ($resultadoImportacion): ?>
            <div class="form-container">
                <h2 class="form-title"><i class="fas fa-chart-bar me-2"></i>Resultado de la Importación</h2>

                <div class="stats-container">
                    <div class="stat-card">
                        <i class="fas fa-file-pdf" style="font-size: 2rem;"></i>
                        <div class="stat-number">
                            <?php echo $resultadoImportacion['total_procesados']; ?>
                        </div>
                        <div class="stat-label">Archivos Procesados</div>
                    </div>

                    <div class="stat-card success">
                        <i class="fas fa-check-circle" style="font-size: 2rem;"></i>
                        <div class="stat-number">
                            <?php echo $resultadoImportacion['total_exitosos']; ?>
                        </div>
                        <div class="stat-label">Importados Exitosamente</div>
                    </div>

                    <div class="stat-card warning">
                        <i class="fas fa-exclamation-triangle" style="font-size: 2rem;"></i>
                        <div class="stat-number">
                            <?php echo $resultadoImportacion['total_duplicados']; ?>
                        </div>
                        <div class="stat-label">Duplicados (Ignorados)</div>
                    </div>

                    <div class="stat-card error">
                        <i class="fas fa-times-circle" style="font-size: 2rem;"></i>
                        <div class="stat-number">
                            <?php echo $resultadoImportacion['total_errores']; ?>
                        </div>
                        <div class="stat-label">Errores</div>
                    </div>
                </div>

                <?php if (!empty($resultadoImportacion['exitos'])): ?>
                    <h3 class="mt-4"><i class="fas fa-check-circle text-success me-2"></i>Archivos Importados Exitosamente</h3>
                    <div class="file-list">
                        <?php foreach ($resultadoImportacion['exitos'] as $exito): ?>
                            <div class="result-item success">
                                <strong><i class="fas fa-file-pdf me-2"></i>
                                    <?php echo htmlspecialchars($exito['archivo']); ?>
                                </strong><br>
                                <small>
                                    Nombre:
                                    <?php echo htmlspecialchars($exito['nombre']); ?> |
                                    Tipo:
                                    <?php echo htmlspecialchars($exito['tipo']); ?> |
                                    Trimestre:
                                    <?php echo htmlspecialchars($exito['trimestre']); ?> |
                                    Año:
                                    <?php echo htmlspecialchars($exito['anio']); ?>
                                </small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($resultadoImportacion['duplicados'])): ?>
                    <h3 class="mt-4"><i class="fas fa-exclamation-triangle text-warning me-2"></i>Archivos Duplicados
                        (Ignorados)</h3>
                    <div class="file-list">
                        <?php foreach ($resultadoImportacion['duplicados'] as $duplicado): ?>
                            <div class="result-item warning">
                                <strong><i class="fas fa-file-pdf me-2"></i>
                                    <?php echo htmlspecialchars($duplicado['archivo']); ?>
                                </strong><br>
                                <small>
                                    <?php echo htmlspecialchars($duplicado['motivo']); ?>
                                </small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($resultadoImportacion['errores'])): ?>
                    <h3 class="mt-4"><i class="fas fa-times-circle text-danger me-2"></i>Errores</h3>
                    <div class="file-list">
                        <?php foreach ($resultadoImportacion['errores'] as $error): ?>
                            <div class="result-item error">
                                <?php if (is_array($error)): ?>
                                    <strong><i class="fas fa-file-pdf me-2"></i>
                                        <?php echo htmlspecialchars($error['archivo']); ?>
                                    </strong><br>
                                    <small>
                                        <?php echo htmlspecialchars($error['motivo']); ?>
                                    </small>
                                <?php else: ?>
                                    <strong><i class="fas fa-exclamation-circle me-2"></i>
                                        <?php echo htmlspecialchars($error); ?>
                                    </strong>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="text-center mt-4">
                    <a href="index.php?url=listar_escuelas" class="btn btn-primary">
                        <i class="fas fa-list me-2"></i>Ver Lista de Escuelas
                    </a>
                    <a href="index.php?url=importar_escuelas_masivo" class="btn btn-outline-secondary">
                        <i class="fas fa-redo me-2"></i>Nueva Importación
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Formulario de importación -->
            <div class="form-container">
                <h2 class="form-title"><i class="fas fa-folder-open me-2"></i>Archivos PDF Disponibles</h2>

                <div class="info-box">
                    <p class="mb-0">
                        <i class="fas fa-info-circle info-icon"></i>
                        Se encontraron <strong><?php echo count($archivosPDF); ?> archivos PDF</strong> en la carpeta
                        vistas/EscuelasPDF.
                        Al hacer clic en "Importar Todas las Escuelas", se procesarán todos los archivos y se agregarán a la
                        base de datos.
                    </p>
                </div>

                <?php if (empty($archivosPDF)): ?>
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <div>No se encontraron archivos PDF en la carpeta vistas/EscuelasPDF</div>
                    </div>
                <?php else: ?>
                    <h3 class="mt-4"><i class="fas fa-file-pdf me-2"></i>Lista de Archivos (
                        <?php echo count($archivosPDF); ?>)
                    </h3>
                    <div class="file-list">
                        <?php foreach ($archivosPDF as $archivo): ?>
                            <div class="file-item">
                                <i class="fas fa-file-pdf text-danger"></i>
                                <span>
                                    <?php echo htmlspecialchars($archivo); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <form method="post" action="" class="text-center mt-4">
                        <button type="submit" name="importar_masivo" class="btn-import">
                            <i class="fas fa-file-import me-2"></i>Importar Todas las Escuelas (
                            <?php echo count($archivosPDF); ?> archivos)
                        </button>
                    </form>
                <?php endif; ?>

                <div class="text-center mt-4">
                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
                    </a>
                </div>
            </div>
        <?php endif; ?>

