<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once(__DIR__ . "/../../controladores/controlador_Evento.php");
include_once(__DIR__ . "/../../controladores/controlador_distrito.php");
include_once(__DIR__ . "/../../controladores/controlador_departamento.php");

$controlador = new controlador_Evento();
$controlador_distrito = new controlador_distrito();
$distritos = $controlador_distrito->listarDistritos();

$controlador_departamento = new controlador_departamento();
$departamentos = $controlador_departamento->listarDepartamentos();
$mensaje = "";

if (isset($_POST['guardar'])) {
    $fotosSubidas = [];
    $fotoPortadaBD = ""; // Variable para guardar la ruta de la portada

    // Procesar múltiples archivos
    if (isset($_FILES["fotos"]) && !empty($_FILES["fotos"]["name"][0])) {
        
        // __DIR__ es 'vistas/admin', subimos a 'vistas' (..) y entramos a 'Imagenes'
        $rutaBaseFisica = __DIR__ . "/../Imagenes/";
        $dirGaleria = $rutaBaseFisica . "galeria/";
        $dirPortada = $rutaBaseFisica . "imagen/"; // Carpeta para la foto de portada

        // Crear carpetas si no existen
        if (!file_exists($dirGaleria)) mkdir($dirGaleria, 0777, true);
        if (!file_exists($dirPortada)) mkdir($dirPortada, 0777, true);

        $totalArchivos = count($_FILES["fotos"]["name"]);

        for ($i = 0; $i < $totalArchivos; $i++) {
            if (is_uploaded_file($_FILES['fotos']['tmp_name'][$i])) {
                $nombreOriginal = $_FILES["fotos"]["name"][$i];
                
                // Limpiar nombre para evitar errores en Windows/Web
                $nombreLimpio = preg_replace("/[^a-zA-Z0-9.]/", "_", $nombreOriginal);
                $idUnico = time() . "_" . $i;
                $nombreFinal = $idUnico . "-" . $nombreLimpio;

                // Destino físico final
                $rutaDestinoGaleria = $dirGaleria . $nombreFinal;

                if (move_uploaded_file($_FILES["fotos"]["tmp_name"][$i], $rutaDestinoGaleria)) {
                    
                    // 2. DEFINIR RUTA WEB (Lo que se guarda en la BD para el <img src>)
                    $rutaWebGaleria = "vistas/Imagenes/galeria/" . $nombreFinal;
                    $fotosSubidas[] = $rutaWebGaleria;

                    // LÓGICA DE PORTADA:
                    // Si es la primera foto ($i === 0), la copiamos a la carpeta 'imagen'
                    // para que sirva de foto principal del evento.
                    if ($i === 0) {
                        copy($rutaDestinoGaleria, $dirPortada . $nombreFinal);
                        $fotoPortadaBD = "vistas/Imagenes/imagen/" . $nombreFinal;
                    }

                } else {
                    $mensaje = '<div class="alert alert-danger d-flex align-items-center" role="alert">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <div> Error al mover la imagen ' . htmlspecialchars($nombreOriginal) . '</div>
                                </div>';
                    break;
                }
            }
        }
    }

    if (empty($mensaje) && !empty($fotosSubidas)) {
        // Usamos la foto que copiamos a la carpeta de portada, o la primera de galería si falló la copia
        $fotoPrincipal = !empty($fotoPortadaBD) ? $fotoPortadaBD : $fotosSubidas[0];

        $resultado = $controlador->nuevoEvento(
            $_POST['tipo'],
            $_POST['titulo'],
            $fotoPrincipal, // Aquí va la ruta de portada
            $_POST['lugar'],
            $_POST['fecha'],
            $_POST['hora'],
            $_POST['iddistrito'],
            $_POST['iddepartamento'],
            $_SESSION['usuario']['idusuario']
        );

        if ($resultado['success'] && isset($resultado['id'])) {
            // Agregar todas las fotos a la tabla de galería
            $controlador->agregarFotosGaleria($resultado['id'], $fotosSubidas);
        }

        $mensaje = $resultado['message'];
    } elseif (empty($fotosSubidas) && empty($mensaje)) {
        $mensaje = '<div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <div> Debes seleccionar al menos una imagen</div>
                    </div>';
    }
}
?>


    <style>
        /* ==================== ESTILOS BASE (TU DISEÑO) ==================== */
        :root {
            --primary: #741d2d;
            --primary-light: #a02838;
            --gold: #fbbf24;
            --gold-dark: #d97706;
            --dark: #1a1a2e;
            --light: #fef3c7;
        }

        /* Removed body style to avoid conflict */

        /* ==================== TARJETA DE FORMULARIO ==================== */
        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            border: none;
            box-shadow: 0 20px 60px rgba(116, 29, 45, 0.15);
            overflow: hidden;
            position: relative;
            margin-top: 50px;
        }

        /* Borde superior decorativo */
        .form-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--gold), var(--primary), var(--gold-dark));
        }

        .card-header-custom {
            background: transparent;
            padding: 40px 0 20px;
            text-align: center;
        }

        .form-title {
            font-size: 2.5rem;
            font-weight: 900;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ==================== INPUTS Y SELECTS ==================== */
        .form-label {
            font-weight: 700;
            color: var(--primary);
            font-size: 0.95rem;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border-radius: 15px;
            border: 2px solid #e5e7eb;
            padding: 12px 15px;
            transition: all 0.3s ease;
            background-color: #f9fafb;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 4px rgba(251, 191, 36, 0.15);
            background-color: #fff;
        }

        .section-title {
            color: var(--dark);
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid rgba(116, 29, 45, 0.1);
            display: flex;
            align-items: center;
        }

        .section-title i {
            color: var(--gold-dark);
        }

        /* ==================== UPLOAD ZONE ==================== */
        .file-upload-container {
            position: relative;
            width: 100%;
            height: 120px;
            border: 2px dashed var(--gold);
            border-radius: 20px;
            background: rgba(251, 191, 36, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .file-upload-container:hover {
            background: rgba(251, 191, 36, 0.15);
            transform: translateY(-2px);
        }

        .file-upload-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: var(--primary);
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            height: 100%;
            justify-content: center;
        }

        .file-icon {
            font-size: 2rem;
            margin-bottom: 10px;
            color: var(--gold-dark);
        }

        /* Ocultar input real pero dejarlo funcional */
        input[type="file"] {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        /* ==================== BOTÓN ==================== */
        .btn-submit-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 15px 50px;
            border-radius: 50px;
            border: none;
            font-weight: 700;
            font-size: 1.1rem;
            box-shadow: 0 10px 20px rgba(116, 29, 45, 0.3);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-submit-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(116, 29, 45, 0.4);
            color: var(--gold);
        }

        .required-field::after {
            content: " *";
            color: var(--primary);
        }

        /* Animación suave */
        .form-section {
            animation: fadeIn 0.8s ease forwards;
            opacity: 0;
        }

        .form-section:nth-child(1) {
            animation-delay: 0.1s;
        }

        .form-section:nth-child(2) {
            animation-delay: 0.2s;
        }

        .form-section:nth-child(3) {
            animation-delay: 0.3s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">

                <div class="form-card">
                    <div class="card-header-custom">
                        <h2 class="form-title"><i class="fas fa-calendar-plus me-3"></i>Nuevo Evento</h2>
                        <p class="text-muted">Ingresa los detalles para publicar en la plataforma</p>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <?php if (!empty($mensaje)): ?>
                            <div class="mb-4">
                                <?= $mensaje ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">

                            <div class="form-section mb-5">
                                <h4 class="section-title"><i class="fas fa-info-circle me-2"></i>Información Básica</h4>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label for="tipo" class="form-label required-field">Tipo de Evento</label>
                                        <input type="text" class="form-control" name="tipo" id="tipo"
                                            placeholder="Ej: Conferencia, Vigilia" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="titulo" class="form-label required-field">Título del Evento</label>
                                        <input type="text" class="form-control" name="titulo" id="titulo"
                                            placeholder="Ej: Convención de Jóvenes 2025" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section mb-5">
                                <h4 class="section-title"><i class="fas fa-images me-2"></i>Galería Multimedia</h4>
                                <div class="mb-3">
                                    <label class="form-label required-field">Fotos del Evento</label>
                                    <div class="file-upload-container">
                                        <input type="file" name="fotos[]" id="fotos" accept="image/*" multiple required>
                                        <div class="file-upload-label">
                                            <i class="fas fa-cloud-upload-alt file-icon"></i>
                                            <span id="file-count">Haz clic para subir fotos</span>
                                            <small
                                                style="font-weight: 400; font-size: 0.8rem; margin-top: 5px; opacity: 0.7;">(La
                                                primera será la portada)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section mb-5">
                                <h4 class="section-title"><i class="fas fa-map-marker-alt me-2"></i>Ubicación y
                                    Organización</h4>
                                <div class="mb-3">
                                    <label for="lugar" class="form-label required-field">Lugar del Evento</label>
                                    <input type="text" class="form-control" name="lugar" id="lugar"
                                        placeholder="Ej: Auditorio Central" required>
                                </div>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label for="iddistrito" class="form-label required-field">Distrito</label>
                                        <select class="form-select" name="iddistrito" id="iddistrito" required>
                                            <option value="">Seleccionar...</option>
                                            <option value="0">Todos los distritos (Nacional)</option>
                                            <?php foreach ($distritos as $distrito): ?>
                                                <option value="<?= $distrito['iddistrito'] ?>">
                                                    <?= $distrito['nombre'] ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="iddepartamento"
                                            class="form-label required-field">Departamento</label>
                                        <select class="form-select" name="iddepartamento" id="iddepartamento" required>
                                            <option value="">Seleccionar...</option>
                                            <?php foreach ($departamentos as $departamento): ?>
                                                <option value="<?= $departamento['iddepartamento'] ?>">
                                                    <?= $departamento['nombre'] ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section mb-5">
                                <h4 class="section-title"><i class="far fa-clock me-2"></i>Fecha y Hora</h4>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label for="fecha" class="form-label required-field">Fecha</label>
                                        <input type="date" class="form-control" name="fecha" id="fecha" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="hora" class="form-label required-field">Hora</label>
                                        <input type="time" class="form-control" name="hora" id="hora" required>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-5">
                                <button type="submit" name="guardar" class="btn-submit-custom">
                                    <i class="fas fa-save"></i> Guardar Evento
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

   
    <script>
        // Script para mostrar cuántos archivos se seleccionaron
        document.getElementById('fotos').addEventListener('change', function (e) {
            var fileCount = e.target.files.length;
            var text = fileCount > 0 ? fileCount + ' imagen(es) lista(s)' : 'Haz clic para subir fotos';
            document.getElementById('file-count').textContent = text;

            // Cambio visual al seleccionar
            if (fileCount > 0) {
                document.querySelector('.file-upload-container').style.borderColor = 'var(--primary)';
                document.querySelector('.file-upload-container').style.backgroundColor = 'rgba(116, 29, 45, 0.05)';
            }
        });

        // Validar fecha mínima (hoy)
        document.getElementById('fecha').min = new Date().toISOString().split("T")[0];
    </script>