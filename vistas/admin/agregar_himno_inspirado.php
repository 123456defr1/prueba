<?php
include_once(__DIR__ . "/../../controladores/controladorusuario.php");
$usuario = verificarSesion();
verificarRol(['4']);

$mensaje = '';
$tipo_mensaje = '';

if (isset($_POST['guardar'])) {
    $numero = $_POST['numero'];
    $titulo = $_POST['titulo'];
    $departamento = $_POST['departamento'];
    $artista = $_POST['artista'];
    $letra = $_POST['letra'];

    // Procesar archivo de audio si existe
    $audio_path = '';
    if (isset($_FILES['audio']) && $_FILES['audio']['error'] == 0) {
        $allowed = ['mp3', 'wav', 'ogg'];
        $filename = $_FILES['audio']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $new_filename = $numero . '.' . $ext;
            $upload_path = __DIR__ . '/../audio_himnos_inspirados/' . $new_filename;

            if (move_uploaded_file($_FILES['audio']['tmp_name'], $upload_path)) {
                $audio_path = 'vistas/audio_himnos_inspirados/' . $new_filename;
            }
        }
    }

    // Convertir letra a array de líneas
    $letra_array = explode("\n", $letra);
    $letra_array = array_map('trim', $letra_array);

    // Crear estructura JSON
    $himno_data = [
        'id' => (int) $numero,
        'numero' => (int) $numero,
        'titulo' => $titulo,
        'departamento' => $departamento,
        'artista' => $artista,
        'letra' => $letra_array,
        'audio' => $audio_path
    ];

    // Guardar en archivo JSON
    $json_filename = str_pad($numero, 3, '0', STR_PAD_LEFT) . '.json';
    $json_path = __DIR__ . '/../himnos_inspirados/' . $json_filename;

    if (file_put_contents($json_path, json_encode($himno_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))) {
        $mensaje = "¡Himno #$numero '$titulo' guardado exitosamente!";
        $tipo_mensaje = 'success';
        // Redireccionar a la lista o limpiar formulario si es nuevo
        if (!isset($_GET['id'])) {
            // Si es nuevo, limpiar post para el siguiente
            $_POST = [];
            // Recalcular siguiente numero
        }
    } else {
        $mensaje = "Error al guardar. Verifica permisos de escritura.";
        $tipo_mensaje = 'danger';
    }
}

// Lógica para Auto-incrementar y Editar
$titulo_pagina = "Agregar Himno Inspirado";
$datos_himno = [
    'numero' => '',
    'titulo' => '',
    'departamento' => '',
    'artista' => '',
    'letra' => '',
    'audio' => ''
];

$json_dir = __DIR__ . '/../himnos_inspirados/';
if (!is_dir($json_dir)) mkdir($json_dir, 0777, true);

// Calcular siguiente número
$files = glob($json_dir . '*.json');
$max_num = 0;
foreach ($files as $file) {
    if (basename($file) === 'ejemplo.json') continue;
    $num = (int)pathinfo($file, PATHINFO_FILENAME);
    if ($num > $max_num) $max_num = $num;
}
$siguiente_numero = $max_num + 1;
$datos_himno['numero'] = $siguiente_numero;

// Si es edición
if (isset($_GET['id'])) {
    $id_editar = str_pad($_GET['id'], 3, '0', STR_PAD_LEFT);
    $archivo_editar = $json_dir . $id_editar . '.json';
    
    if (file_exists($archivo_editar)) {
        $contenido = json_decode(file_get_contents($archivo_editar), true);
        if ($contenido) {
            $titulo_pagina = "Editar Himno #" . $contenido['numero'];
            $datos_himno['numero'] = $contenido['numero'];
            $datos_himno['titulo'] = $contenido['titulo'];
            $datos_himno['departamento'] = $contenido['departamento'];
            $datos_himno['artista'] = $contenido['artista'] ?? '';
            $datos_himno['letra'] = implode("\n", $contenido['letra']);
            $datos_himno['audio'] = $contenido['audio'] ?? '';
        }
    }
}
?>

<style>
    /* Scoped styles for this view */
    .form-container-custom {
        max-width: 700px;
        margin: 0 auto;
    }

    .form-card-custom {
        background: white;
        border-radius: 25px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .form-header-custom {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
        padding: 35px 30px;
        text-align: center;
    }

    .form-header-custom h2 {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .form-header-custom p {
        opacity: 0.9;
        margin: 0;
    }

    .form-body-custom {
        padding: 40px 35px;
    }

    .form-label-custom {
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 1rem;
    }

    .form-label-custom i {
        color: #6366f1;
    }

    .form-control-custom,
    .form-select-custom {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px 18px;
        font-size: 1rem;
        transition: all 0.3s ease;
        width: 100%;
        display: block;
        background-color: #fff;
        background-clip: padding-box;
        line-height: 1.5;
        color: #212529;
    }

    .form-control-custom:focus,
    .form-select-custom:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        outline: 0;
    }

    textarea.form-control-custom {
        min-height: 150px;
        resize: vertical;
    }

    .dept-select-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }

    .dept-option {
        position: relative;
    }

    .dept-option input[type="radio"] {
        position: absolute;
        opacity: 0;
    }

    .dept-option label {
        display: block;
        background: #f9fafb;
        border: 3px solid #e5e7eb;
        border-radius: 15px;
        padding: 15px 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .dept-option input[type="radio"]:checked+label {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
        border-color: #6366f1;
        transform: scale(1.05);
    }

    .dept-option label:hover {
        border-color: #6366f1;
        transform: translateY(-3px);
    }

    .dept-icon {
        font-size: 2rem;
        margin-bottom: 8px;
    }

    .dept-label {
        font-size: 0.85rem;
        font-weight: 600;
    }

    .btn-submit-custom {
        background: linear-gradient(135deg, #ec4899, #f97316);
        border: none;
        color: white;
        padding: 15px 40px;
        border-radius: 25px;
        font-size: 1.1rem;
        font-weight: 700;
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(236, 72, 153, 0.3);
        display: block;
    }

    .btn-submit-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(236, 72, 153, 0.4);
        color: white;
    }

    .btn-back-custom {
        background: #f3f4f6;
        border: none;
        color: #6b7280;
        padding: 12px 30px;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        display: block;
        text-align: center;
        transition: all 0.3s ease;
        width: 100%;
    }

    .btn-back-custom:hover {
        background: #e5e7eb;
        color: #374151;
    }

    .alert-custom {
        border-radius: 15px;
        border: none;
        padding: 20px;
        margin-bottom: 25px;
    }
</style>

<div class="form-container-custom">
    <div class="form-card-custom">
        <div class="form-header-custom">
            <h2><i class="bi bi-music-note-beamed"></i> Agregar Himno Inspirado</h2>
            <p>Completa el formulario para agregar un nuevo himno</p>
        </div>

        <div class="form-body-custom">
            <?php if ($mensaje): ?>
                <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-custom">
                    <i class="bi bi-check-circle-fill"></i> <?php echo $mensaje; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <!-- Número del Himno -->
                <div class="mb-4">
                    <label for="numero" class="form-label-custom">
                        <i class="bi bi-hash"></i> Número del Himno
                    </label>
                    <input type="number" class="form-control-custom" id="numero" name="numero" 
                           value="<?php echo htmlspecialchars($datos_himno['numero']); ?>" 
                           <?php echo isset($_GET['id']) ? 'readonly' : ''; ?> required>
                    <?php if(isset($_GET['id'])): ?>
                        <small class="text-muted">El número no se puede cambiar en modo edición.</small>
                    <?php endif; ?>
                </div>

                <!-- Título -->
                <div class="mb-4">
                    <label for="titulo" class="form-label-custom">
                        <i class="bi bi-pencil"></i> Título del Himno
                    </label>
                    <input type="text" class="form-control-custom" id="titulo" name="titulo"
                        placeholder="Ej: Alabanza de Júbilo" 
                        value="<?php echo htmlspecialchars($datos_himno['titulo']); ?>" required>
                </div>

                <!-- Audio -->
                <div class="mb-4">
                    <label for="audio" class="form-label-custom">
                        <i class="bi bi-file-music"></i> Audio del Himno (Opcional)
                    </label>
                    <?php if(!empty($datos_himno['audio'])): ?>
                        <div class="mb-2">
                            <span class="badge bg-success"><i class="bi bi-check"></i> Audio actual cargado</span>
                            <audio controls class="d-block mt-2 w-100">
                                <source src="<?php echo '../' . $datos_himno['audio']; ?>" type="audio/mpeg">
                            </audio>
                        </div>
                    <?php endif; ?>
                    <input type="file" class="form-control-custom" id="audio" name="audio" accept=".mp3,.wav,.ogg">
                    <small class="text-muted">Formatos: MP3, WAV, OGG. Dejar vacío para mantener el actual.</small>
                </div>

                <!-- Departamento -->
                <div class="mb-4">
                    <label class="form-label-custom"><i class="bi bi-people-fill"></i> Departamento</label>
                    <div class="dept-select-grid">
                        <?php 
                        $depts = [
                            'juvenil' => 'Juvenil', 
                            'femenil' => 'Femenil', 
                            'infantil' => 'Infantil', 
                            'general' => 'General',
                            'distrito1' => 'Distrito 1',
                            'distrito2' => 'Distrito 2',
                            'distrito3' => 'Distrito 3',
                            'distrito7' => 'Distrito 7',
                            'distrito8' => 'Distrito 8',
                            'otros' => 'Otros'
                        ];
                        foreach($depts as $val => $label): 
                            $checked = ($datos_himno['departamento'] == $val) ? 'checked' : '';
                        ?>
                        <div class="dept-option">
                            <input type="radio" name="departamento" id="dept_<?php echo $val; ?>" value="<?php echo $val; ?>" <?php echo $checked; ?> required>
                            <label for="dept_<?php echo $val; ?>">
                                <div class="dept-label"><?php echo $label; ?></div>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Artista / Autor -->
                <div class="mb-4">
                    <label for="artista" class="form-label-custom">
                        <i class="bi bi-person-circle"></i> Artista / Autor
                    </label>
                    <input type="text" class="form-control-custom" id="artista" name="artista"
                        placeholder="Ej: Hno. Santos Durán, Ministerio Eben-Ezer" 
                        value="<?php echo htmlspecialchars($datos_himno['artista']); ?>" required>
                </div>

                <!-- Letra del Himno -->
                <div class="mb-4">
                    <label for="letra" class="form-label-custom">
                        <i class="bi bi-file-text"></i> Letra del Himno
                    </label>
                    <textarea class="form-control-custom" id="letra" name="letra"
                        placeholder="Escribe aquí la letra completa del himno..." required><?php echo htmlspecialchars($datos_himno['letra']); ?></textarea>
                </div>

                <!-- Botones -->
                <div class="d-grid gap-3">
                    <button type="submit" name="guardar" class="btn-submit-custom">
                        <i class="bi bi-save"></i> Guardar Himno
                    </button>
                    <a href="index.php?url=listar_himnario_inspirado" class="btn-back-custom">
                        <i class="bi bi-arrow-left"></i> Volver al listado
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

