<?php
// No session check required for visitors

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
            continue;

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

    // Ordenar por n&uacute;mero
    foreach ($himnos_inspirados as $key => $himnos) {
        usort($himnos_inspirados[$key], function ($a, $b) {
            return $a['numero'] <=> $b['numero'];
        });
    }
}

// Config included by index.php usually, but if accessed directly... well it's included by index.php
?>

    <style>
        :root {
            --primary-indigo: #6366f1;
            --primary-pink: #ec4899;
        }

        .page-header {
            text-align: center;
            margin-bottom: 50px;
            margin-top: 30px;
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
            background: white; /* Ensure background for icons */
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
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

        .dept-name {
            font-weight: 700;
            color: #1f2937;
            font-size: 1.05rem;
            margin-top: 10px;
        }

        .dept-count {
            color: #6b7280;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .hymn-list {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            display: none;
            margin-bottom: 50px;
        }

        .hymn-list.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .hymn-item:hover {
            transform: translateX(10px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            background: white;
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
            font-size: 1.1rem;
        }
        
        .hymn-info {
            display: flex;
            align-items: center;
        }

        .hymn-audio-badge {
            display: inline-block;
            margin-left: 10px;
            color: var(--primary-pink);
            font-size: 0.9rem;
        }
    </style>

    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">Himnario Inspirado</h1>
            <p class="page-subtitle">Alabanzas organizadas por departamento</p>
        </div>

        <!-- Departments Grid -->
        <div class="departments-grid">
            <!-- Actividades Femeniles -->
            <div class="dept-card" onclick="showDepartment('femenil')">
                <div class="dept-icon">
                    <img src="<?= BASE_URL ?>vistas/Imagenes/femenil.png" alt="Femenil"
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
                    <img src="<?= BASE_URL ?>vistas/Imagenes/juventud.png" alt="Juvenil"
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
                        <a href="<?= BASE_URL ?>himno-inspirado?numero=<?php echo $himno['numero']; ?>" class="hymn-item text-decoration-none" style="color: inherit; display: flex;">
                            <div class="hymn-info">
                                <span class="hymn-number">#<?php echo $himno['numero']; ?></span>
                                <div>
                                    <div class="hymn-title"><?php echo htmlspecialchars($himno['titulo']); ?></div>
                                    <?php if(!empty($himno['artista'])): ?>
                                        <small class="text-muted"><i class="bi bi-person"></i> <?php echo htmlspecialchars($himno['artista']); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="hymn-extras">
                                <?php if (!empty($himno['audio'])): ?>
                                    <span class="hymn-audio-badge"><i class="bi bi-file-music"></i> Audio</span>
                                <?php endif; ?>
                                <i class="bi bi-chevron-right text-muted ms-3"></i>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
        function showDepartment(dept) {
            document.querySelectorAll('.hymn-list').forEach(list => {
                list.classList.remove('active');
            });

            const target = document.getElementById('list-' + dept);
            if (target) {
                target.classList.add('active');
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        function hideLists() {
            document.querySelectorAll('.hymn-list').forEach(list => {
                list.classList.remove('active');
            });
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>