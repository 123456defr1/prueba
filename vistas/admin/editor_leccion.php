<?php
include_once(__DIR__ . "/../../controladores/controlador_leccion_admin.php");


$usuario = verificarSesion();
verificarRol(['1', '4']); // Nacional o Admin

$controlador = new ControladorLeccionAdmin();

// Determinar modo: nuevo o editar
$categoriaId = $_GET['categoria'] ?? '';
$numero = $_GET['numero'] ?? null;
$esNuevo = is_null($numero);

// Cargar datos si es edición
$leccion = null;
$categoriaNombre = '';
if (!$esNuevo) {
    $resultado = $controlador->obtenerLeccion($categoriaId, $numero);
    if ($resultado) {
        $leccion = $resultado['leccion'];
        $categoriaNombre = $resultado['categoria']['nombre'];
    }
} else {
    // Obtener nombre de categoría
    $categorias = $controlador->obtenerCategorias();
    foreach ($categorias as $cat) {
        if ($cat['id'] === $categoriaId) {
            $categoriaNombre = $cat['nombre'];
            break;
        }
    }
}

// Procesar formulario
$mensaje = '';
$tipoMensaje = '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Construir datos de lección
    $leccionData = [
        'numero' => intval($_POST['numero'] ?? 0),
        'titulo' => trim($_POST['titulo'] ?? ''),
        'descripcion' => trim($_POST['descripcion'] ?? ''),
        'disponible' => isset($_POST['disponible']),
        'objetivo' => trim($_POST['objetivo'] ?? ''),
        'introduccion' => trim($_POST['introduccion'] ?? ''),
        'secciones' => []
    ];

    // Procesar secciones
    if (isset($_POST['secciones']) && is_array($_POST['secciones'])) {
        foreach ($_POST['secciones'] as $secIndex => $secData) {
            $seccion = [
                'numero' => intval($secData['numero'] ?? ($secIndex + 1)),
                'titulo' => trim($secData['titulo'] ?? ''),
                'descripcion' => trim($secData['descripcion'] ?? ''),
                'puntos' => []
            ];

            // Procesar puntos de la sección
            if (isset($secData['puntos']) && is_array($secData['puntos'])) {
                foreach ($secData['puntos'] as $puntoData) {
                    $punto = [
                        'titulo' => trim($puntoData['titulo'] ?? ''),
                        'contenido' => trim($puntoData['contenido'] ?? ''),
                        'versiculos' => []
                    ];

                    // Procesar versículos del punto
                    if (isset($puntoData['versiculos']) && is_array($puntoData['versiculos'])) {
                        foreach ($puntoData['versiculos'] as $verData) {
                            if (!empty(trim($verData['referencia']))) {
                                $punto['versiculos'][] = [
                                    'referencia' => trim($verData['referencia']),
                                    'texto' => trim($verData['texto'] ?? '')
                                ];
                            }
                        }
                    }

                    if (!empty($punto['titulo'])) {
                        $seccion['puntos'][] = $punto;
                    }
                }
            }

            // Agregar conclusión si existe
            if (!empty(trim($secData['conclusion']))) {
                $seccion['conclusion'] = trim($secData['conclusion']);
            }

            if (!empty($seccion['titulo'])) {
                $leccionData['secciones'][] = $seccion;
            }
        }
    }

    // Validar
    $errores = $controlador->validarLeccion($leccionData);

    if (empty($errores)) {
        // Guardar
        $resultado = $controlador->guardarLeccion($categoriaId, $leccionData);
        if ($resultado) {
            $mensaje = "Lección guardada exitosamente";
            $tipoMensaje = "success";
            // Redirigir después de 2 segundos
            header("refresh:2;url=index.php?url=gestionar_lecciones");
        } else {
            $mensaje = "Error al guardar la lección";
            $tipoMensaje = "danger";
        }
    } else {
        $tipoMensaje = "danger";
    }
}

// Inicializar datos por defecto para nueva lección
if ($esNuevo && !$leccion) {
    $leccion = [
        'numero' => '',
        'titulo' => '',
        'descripcion' => '',
        'disponible' => false,
        'objetivo' => '',
        'introduccion' => '',
        'secciones' => []
    ];
}
?>


    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
        }

        body {
            background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%);
            min-height: 100vh;
            padding: 20px 0;
        }

        .page-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(116, 29, 45, 0.3);
        }

        .form-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .section-group {
            background: #f9fafb;
            border: 2px solid var(--accent-gold);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .punto-group {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .versiculo-group {
            background: #f3f4f6;
            border-left: 3px solid var(--accent-gold);
            padding: 10px;
            margin-bottom: 10px;
        }

        .btn-remove {
            background: #ef4444;
            color: white;
            border: none;
        }

        .btn-remove:hover {
            background: #dc2626;
            color: white;
        }

        .btn-add {
            background: var(--accent-gold);
            color: #1f2937;
            border: none;
        }

        .btn-add:hover {
            background: #f59e0b;
        }

        .section-header {
            background: var(--primary-color);
            color: white;
            padding: 10px 15px;
            border-radius: 8px 8px 0 0;
            margin: -20px -20px 15px -20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1>
                <i class="bi bi-pencil-square"></i> 
                <?= $esNuevo ? 'Nueva' : 'Editar' ?> Lección - <?= htmlspecialchars($categoriaNombre) ?>
            </h1>
            <a href="index.php?url=gestionar_lecciones" class="btn btn-light mt-2">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>

        <!-- Mensajes -->
        <?php if ($mensaje): ?>
            <div class="alert alert-<?= $tipoMensaje ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($mensaje) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($errores)): ?>
            <div class="alert alert-danger">
                <strong>Errores de validación:</strong>
                <ul class="mb-0">
                    <?php foreach ($errores as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Formulario -->
        <form method="POST" id="formLeccion">
            <!-- Datos Básicos -->
            <div class="form-card">
                <h3 class="mb-3"><i class="bi bi-info-circle"></i> Datos Básicos</h3>
                
                <div class="row">
                    <div class="col-md-2">
                        <label class="form-label">Número *</label>
                        <input type="number" name="numero" class="form-control" 
                               value="<?= htmlspecialchars($leccion['numero'] ?? '') ?>" 
                               required <?= $esNuevo ? '' : 'readonly' ?>>
                    </div>
                    <div class="col-md-10">
                        <label class="form-label">Título *</label>
                        <input type="text" name="titulo" class="form-control" 
                               value="<?= htmlspecialchars($leccion['titulo'] ?? '') ?>" required>
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label">Descripción Breve *</label>
                    <input type="text" name="descripcion" class="form-control" 
                           value="<?= htmlspecialchars($leccion['descripcion'] ?? '') ?>" required>
                    <small class="text-muted">Aparece en el listado de lecciones</small>
                </div>

                <div class="mt-3">
                    <label class="form-label">Objetivo</label>
                    <textarea name="objetivo" class="form-control" rows="2"><?= htmlspecialchars($leccion['objetivo'] ?? '') ?></textarea>
                </div>

                <div class="mt-3">
                    <label class="form-label">Introducción</label>
                    <textarea name="introduccion" class="form-control" rows="3"><?= htmlspecialchars($leccion['introduccion'] ?? '') ?></textarea>
                    <small class="text-muted">Texto que aparece al inicio de la lección</small>
                </div>

                <div class="mt-3">
                    <div class="form-check">
                        <input type="checkbox" name="disponible" class="form-check-input" id="disponible"
                               <?= ($leccion['disponible'] ?? false) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="disponible">
                            Lección disponible para usuarios
                        </label>
                    </div>
                </div>
            </div>

            <!-- Secciones -->
            <div class="form-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3><i class="bi bi-list-ol"></i> Secciones</h3>
                    <button type="button" class="btn btn-add" onclick="agregarSeccion()">
                        <i class="bi bi-plus-circle"></i> Agregar Sección
                    </button>
                </div>

                <div id="seccionesContainer">
                    <?php if (!empty($leccion['secciones'])): ?>
                        <?php foreach ($leccion['secciones'] as $secIndex => $seccion): ?>
                            <!-- La sección se renderizará con JavaScript al cargar -->
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Botones -->
            <div class="text-end">
                <a href="index.php?url=gestionar_lecciones" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Guardar Lección
                </button>
            </div>
        </form>
    </div>


    <script>
        let seccionIndex = 0;
        const seccionesData = <?= json_encode($leccion['secciones'] ?? []) ?>;

        // Cargar secciones existentes
        document.addEventListener('DOMContentLoaded', function() {
            seccionesData.forEach(seccion => {
                agregarSeccion(seccion);
            });
        });

        function agregarSeccion(data = null) {
            const index = seccionIndex++;
            const container = document.getElementById('seccionesContainer');
            
            const seccionHTML = `
                <div class="section-group" data-index="${index}">
                    <div class="section-header">
                        <span><i class="bi bi-bookmark"></i> Sección #<span class="seccion-num">${index + 1}</span></span>
                        <button type="button" class="btn btn-sm btn-remove" onclick="eliminarSeccion(this)">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>

                    <div class="row">
                        <div class="col-md-2">
                            <label class="form-label">Número</label>
                            <input type="number" name="secciones[${index}][numero]" class="form-control" 
                                   value="${data ? data.numero : index + 1}">
                        </div>
                        <div class="col-md-10">
                            <label class="form-label">Título de Sección *</label>
                            <input type="text" name="secciones[${index}][titulo]" class="form-control" 
                                   value="${data ? escapeHtml(data.titulo) : ''}" required>
                        </div>
                    </div>

                    <div class="mt-2">
                        <label class="form-label">Descripción</label>
                        <textarea name="secciones[${index}][descripcion]" class="form-control" rows="2">${data ? escapeHtml(data.descripcion || '') : ''}</textarea>
                    </div>

                    <div class="mt-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>Puntos</strong>
                            <button type="button" class="btn btn-sm btn-add" onclick="agregarPunto(${index})">
                                <i class="bi bi-plus"></i> Agregar Punto
                            </button>
                        </div>
                        <div id="puntosContainer${index}" class="mt-2">
                            <!-- Puntos aquí -->
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label">Conclusión (opcional)</label>
                        <textarea name="secciones[${index}][conclusion]" class="form-control" rows="2">${data ? escapeHtml(data.conclusion || '') : ''}</textarea>
                    </div>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', seccionHTML);

            // Agregar puntos si existen
            if (data && data.puntos) {
                data.puntos.forEach(punto => {
                    agregarPunto(index, punto);
                });
            }
        }

        let puntosIndexes = {};

        function agregarPunto(secIndex, data = null) {
            if (!puntosIndexes[secIndex]) puntosIndexes[secIndex] = 0;
            const puntoIndex = puntosIndexes[secIndex]++;
            const container = document.getElementById(`puntosContainer${secIndex}`);

            const puntoHTML = `
                <div class="punto-group">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>Punto #${puntoIndex + 1}</strong>
                        <button type="button" class="btn btn-sm btn-remove" onclick="eliminarPunto(this)">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>

                    <label class="form-label">Título del Punto</label>
                    <input type="text" name="secciones[${secIndex}][puntos][${puntoIndex}][titulo]" 
                           class="form-control mb-2" value="${data ? escapeHtml(data.titulo) : ''}">

                    <label class="form-label">Contenido</label>
                    <textarea name="secciones[${secIndex}][puntos][${puntoIndex}][contenido]" 
                              class="form-control mb-2" rows="2">${data ? escapeHtml(data.contenido || '') : ''}</textarea>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>Versículos</strong>
                        <button type="button" class="btn btn-sm btn-add" onclick="agregarVersiculo(${secIndex}, ${puntoIndex})">
                            <i class="bi bi-plus"></i> Agregar Versículo
                        </button>
                    </div>
                    <div id="versiculosContainer${secIndex}_${puntoIndex}">
                        <!-- Versículos aquí -->
                    </div>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', puntoHTML);

            // Agregar versículos si existen
            if (data && data.versiculos) {
                data.versiculos.forEach(versiculo => {
                    agregarVersiculo(secIndex, puntoIndex, versiculo);
                });
            }
        }

        let versiculosIndexes = {};

        function agregarVersiculo(secIndex, puntoIndex, data = null) {
            const key = `${secIndex}_${puntoIndex}`;
            if (!versiculosIndexes[key]) versiculosIndexes[key] = 0;
            const verIndex = versiculosIndexes[key]++;
            const container = document.getElementById(`versiculosContainer${key}`);

            const versiculoHTML = `
                <div class="versiculo-group">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" name="secciones[${secIndex}][puntos][${puntoIndex}][versiculos][${verIndex}][referencia]" 
                                   class="form-control form-control-sm" placeholder="Ej: Juan 3:16"
                                   value="${data ? escapeHtml(data.referencia) : ''}">
                        </div>
                        <div class="col-md-7">
                            <input type="text" name="secciones[${secIndex}][puntos][${puntoIndex}][versiculos][${verIndex}][texto]" 
                                   class="form-control form-control-sm" placeholder="Texto del versículo (opcional)"
                                   value="${data ? escapeHtml(data.texto || '') : ''}">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-sm btn-remove w-100" onclick="eliminarVersiculo(this)">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', versiculoHTML);
        }

        function eliminarSeccion(btn) {
            if (confirm('¿Eliminar esta sección?')) {
                btn.closest('.section-group').remove();
                actualizarNumerosSeccion();
            }
        }

        function eliminarPunto(btn) {
            btn.closest('.punto-group').remove();
        }

        function eliminarVersiculo(btn) {
            btn.closest('.versiculo-group').remove();
        }

        function actualizarNumerosSeccion() {
            document.querySelectorAll('.section-group').forEach((sec, index) => {
                sec.querySelector('.seccion-num').textContent = index + 1;
            });
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>

