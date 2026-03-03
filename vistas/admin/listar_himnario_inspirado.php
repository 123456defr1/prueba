<?php
include_once(__DIR__ . "/../../controladores/controladorusuario.php");
$usuario = verificarSesion();
verificarRol(['4']);

// Leer himnos inspirados desde archivos JSON
$himnos_inspirados = [
    'femenil' => [],
    'infantil' => [],
    'juvenil' => [],
    'distrito1' => [],
    'distrito2' => [],
    'distrito3' => [],
    'distrito7' => [],
    'distrito8' => [],
    'otros' => [],
    'todos' => []
];

$json_dir = __DIR__ . '/../himnos_inspirados/';
if (is_dir($json_dir)) {
    $files = glob($json_dir . '*.json');

    foreach ($files as $file) {
        if (basename($file) === 'ejemplo.json')
            continue; // Saltar archivo de ejemplo

        $json_content = file_get_contents($file);
        $himno = json_decode($json_content, true);

        if ($himno && isset($himno['departamento'])) {
            $dept = $himno['departamento'];
            if (isset($himnos_inspirados[$dept])) {
                $himnos_inspirados[$dept][] = $himno;
            }
            $himnos_inspirados['todos'][] = $himno;
        }
    }

    // Ordenar por número
    foreach ($himnos_inspirados as $key => $himnos) {
        usort($himnos_inspirados[$key], function ($a, $b) {
            return $a['numero'] <=> $b['numero'];
        });
    }
}
?>



    <style>
        :root {
            --primary-indigo: #6366f1;
            --primary-pink: #ec4899;
        }



        .page-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-indigo);
            margin-bottom: 10px;
        }

        .page-subtitle {
            color: #6b7280;
            font-size: 1.1rem;
        }

        .departments-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto 50px;
        }

        .dept-card {
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .dept-icon {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            transition: all 0.3s ease;
            border: 4px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .dept-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .dept-icon.music-badge {
            background: linear-gradient(135deg, var(--primary-pink) 0%, #f97316 100%);
            color: white;
            font-weight: 800;
            border: 4px solid white;
            box-shadow: 0 8px 20px rgba(236, 72, 153, 0.3);
        }

        .dept-card:hover .dept-icon {
            transform: translateY(-10px) scale(1.1);
            box-shadow: 0 15px 35px rgba(99, 102, 241, 0.4);
        }

        .dept-card:hover .music-badge {
            box-shadow: 0 15px 35px rgba(236, 72, 153, 0.5);
        }

        .dept-name {
            font-weight: 700;
            color: #1f2937;
            font-size: 1.05rem;
        }

        .dept-count {
            color: #6b7280;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .btn-add-hymn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-indigo), #8b5cf6);
            color: white;
            border: none;
            font-size: 2rem;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.4);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .btn-add-hymn:hover {
            transform: scale(1.15) rotate(90deg);
            box-shadow: 0 12px 30px rgba(99, 102, 241, 0.5);
        }

        .hymn-list {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            display: none;
        }

        .hymn-list.active {
            display: block;
        }

        .list-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid var(--primary-indigo);
        }

        .hymn-item {
            background: #f9fafb;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 15px;
            border-left: 4px solid var(--primary-pink);
            transition: all 0.3s ease;
            position: relative;
        }

        .hymn-item:hover {
            transform: translateX(10px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .hymn-number {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary-indigo), #8b5cf6);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 700;
            margin-right: 15px;
        }

        .hymn-title {
            font-weight: 600;
            color: #1f2937;
            display: inline-block;
        }

        .hymn-audio-badge {
            display: inline-block;
            margin-left: 10px;
            color: var(--primary-pink);
            font-size: 0.9rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">Himnario Inspirado</h1>
            <p class="page-subtitle">Gestiona los himnos inspirados por departamento</p>
        </div>

        <!-- Departments Grid -->
        <div class="departments-grid">
            <!-- Actividades Femeniles -->
            <div class="dept-card" onclick="showDepartment('femenil')">
                <div class="dept-icon">
                    <img src="<?= BASE_URL ?>vistas/Imagenes/femenil.jpg" alt="Femenil"
                        onerror="this.parentElement.innerHTML='<i class=\'bi bi-person-hearts\'></i>'">
                </div>
                <div class="dept-name">Actividades Femeniles</div>
                <div class="dept-count"><?php echo count($himnos_inspirados['femenil']); ?> himnos</div>
            </div>

            <!-- Actividades Infantiles -->
            <div class="dept-card" onclick="showDepartment('infantil')">
                <div class="dept-icon">
                    <img src="<?= BASE_URL ?>vistas/Imagenes/infantil.jpg" alt="Infantil"
                        onerror="this.parentElement.innerHTML='<i class=\'bi bi-balloon-heart\'></i>'">
                </div>
                <div class="dept-name">Actividades Infantiles</div>
                <div class="dept-count"><?php echo count($himnos_inspirados['infantil']); ?> himnos</div>
            </div>

            <!-- Actividades Juveniles -->
            <div class="dept-card" onclick="showDepartment('juvenil')">
                <div class="dept-icon">
                    <img src="<?= BASE_URL ?>vistas/Imagenes/juvenil.jpg" alt="Juvenil"
                        onerror="this.parentElement.innerHTML='<i class=\'bi bi-people\'></i>'">
                </div>
                <div class="dept-name">Actividades Juveniles</div>
                <div class="dept-count"><?php echo count($himnos_inspirados['juvenil']); ?> himnos</div>
            </div>

            <!-- Distrito 1-8 y Otros -->
            <?php
            $distritos = [
                ['key' => 'distrito1', 'num' => '1'],
                ['key' => 'distrito2', 'num' => '2'],
                ['key' => 'distrito3', 'num' => '3'],
                ['key' => 'distrito7', 'num' => '7'],
                ['key' => 'distrito8', 'num' => '8']
            ];

            foreach ($distritos as $distrito): ?>
                <div class="dept-card" onclick="showDepartment('<?php echo $distrito['key']; ?>')">
                    <div class="dept-icon music-badge">
                        <i class="bi bi-music-note-beamed"></i> <?php echo $distrito['num']; ?>
                    </div>
                    <div class="dept-name">Distrito <?php echo $distrito['num']; ?></div>
                    <div class="dept-count"><?php echo count($himnos_inspirados[$distrito['key']]); ?> himnos</div>
                </div>
            <?php endforeach; ?>

            <!-- Otros -->
            <div class="dept-card" onclick="showDepartment('otros')">
                <div class="dept-icon music-badge">
                    <i class="bi bi-music-note-list"></i>
                </div>
                <div class="dept-name">Otros</div>
                <div class="dept-count"><?php echo count($himnos_inspirados['otros']); ?> himnos</div>
            </div>

            <!-- Todos -->
            <div class="dept-card" onclick="showDepartment('todos')">
                <div class="dept-icon">
                    <img src="<?= BASE_URL ?>vistas/Imagenes/todos.jpg" alt="Todos"
                        onerror="this.parentElement.innerHTML='<i class=\'bi bi-music-note-list\'></i>'">
                </div>
                <div class="dept-name">Todos</div>
                <div class="dept-count"><?php echo count($himnos_inspirados['todos']); ?> himnos</div>
            </div>
        </div>

        <!-- Hymn Lists -->
        <?php foreach ($himnos_inspirados as $dept_key => $himnos): ?>
            <div class="hymn-list" id="list-<?php echo $dept_key; ?>">
                <div class="list-header">
                    <h3>
                        <i class="bi bi-music-note-beamed" style="color: var(--primary-indigo);"></i>
                        Himnos de <?php
                        $dept_names = [
                            'femenil' => 'Actividades Femeniles',
                            'infantil' => 'Actividades Infantiles',
                            'juvenil' => 'Actividades Juveniles',
                            'distrito1' => 'Distrito 1',
                            'distrito2' => 'Distrito 2',
                            'distrito3' => 'Distrito 3',
                            'distrito7' => 'Distrito 7',
                            'distrito8' => 'Distrito 8',
                            'otros' => 'Otros',
                            'todos' => 'Todos'
                        ];
                        echo $dept_names[$dept_key];
                        ?>
                    </h3>
                    <button class="btn btn-outline-secondary" onclick="hideLists()">
                        <i class="bi bi-x-lg"></i> Cerrar
                    </button>
                </div>

                <?php if (empty($himnos)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox" style="font-size: 4rem;"></i>
                        <p class="mt-3">No hay himnos en este departamento</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($himnos as $himno): ?>
                        <div class="hymn-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="hymn-number">#<?php echo $himno['numero']; ?></span>
                                <span class="hymn-title"><?php echo htmlspecialchars($himno['titulo']); ?></span>
                                <?php if (!empty($himno['audio'])): ?>
                                    <span class="hymn-audio-badge"><i class="bi bi-file-music"></i> Audio</span>
                                <?php endif; ?>
                            </div>
                            <div class="hymn-actions">
                                <a href="index.php?url=agregar_himno_inspirado&id=<?php echo $himno['numero']; ?>" 
                                   class="btn btn-sm btn-outline-primary me-1" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" onclick="confirmarEliminacion(<?php echo $himno['numero']; ?>)" 
                                   class="btn btn-sm btn-outline-danger" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Add Hymn Button -->
    <button class="btn-add-hymn" onclick="window.location.href='index.php?url=agregar_himno_inspirado'"
        title="Agregar nuevo himno inspirado">
        <i class="bi bi-plus-lg"></i>
    </button>

    <script>
        function showDepartment(dept) {
            document.querySelectorAll('.hymn-list').forEach(list => {
                list.classList.remove('active');
            });

            document.getElementById('list-' + dept).classList.add('active');
            document.getElementById('list-' + dept).scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function hideLists() {
            document.querySelectorAll('.hymn-list').forEach(list => {
                list.classList.remove('active');
            });
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function confirmarEliminacion(id) {
            if (confirm('¿Estás seguro de que deseas eliminar el himno #' + id + '? Esta acción no se puede deshacer.')) {
                window.location.href = 'vistas/admin/eliminar_himno_inspirado.php?id=' + id;
            }
        }
    </script>
