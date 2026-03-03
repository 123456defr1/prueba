<?php
include_once(__DIR__ . "/header.php");
include_once(__DIR__ . "/../../controladores/controladorusuario.php");
include_once(__DIR__ . "/../../controladores/controlador_Escuelasabatica.php");

// Verificar autenticaci&oacute;n
$usuario = verificarSesion();
verificarRol(['3']); // Usuario registrado

// Usar controlador (patr&oacute;n MVC)
$controlador = new controlador_Escuelasabatica();
$escuelas = $controlador->listar();

// Agrupar por tipo
$por_tipo = ['juvenil' => [], 'femenil' => [], 'infantil' => [], 'general' => []];
foreach ($escuelas as $esc) {
    $tipo = $esc['tipo'] ?? 'general';
    $por_tipo[$tipo][] = $esc;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escuelas Sab&aacute;ticas - Iglesia de Dios</title>

    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
            --text-dark: #1f2937;
        }

        .escuelas-container {
            max-width: 1200px;
            margin: 80px auto 60px;
            padding: 0 20px;
        }

        .hero-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            border-radius: 25px;
            padding: 40px;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }

        .hero-header::before {
            content: '📚';
            position: absolute;
            font-size: 180px;
            opacity: 0.08;
            top: -30px;
            right: 8%;
        }

        .tabs {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .tab {
            padding: 12px 30px;
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .tab:hover {
            border-color: var(--accent-gold);
            background: #fef3c7;
        }

        .tab.active {
            background: linear-gradient(135deg, var(--accent-gold), #fcd34d);
            border-color: var(--accent-gold);
            color: var(--text-dark);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .materials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .material-card {
            background: white;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .material-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(116, 29, 45, 0.15);
            border-color: var(--accent-gold);
        }

        .material-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        .material-meta {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-download {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(116, 29, 45, 0.3);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
        }
    </style>
</head>

<body>
    <div class="escuelas-container">
        <!-- Hero -->
        <div class="hero-header">
            <div style="position: relative; z-index: 2;">
                <h1 style="margin: 0 0 10px 0; font-size: 2.5rem; font-weight: 800;">
                    📚 Escuelas Sab&aacute;ticas
                </h1>
                <p style="margin: 0; font-size: 1.1rem; opacity: 0.95;">
                    Material de estudio para cada departamento
                </p>
            </div>
        </div>

        <!-- Tabs -->
        <div class="tabs">
            <div class="tab active" onclick="showTab('juvenil')">
                <i class="bi bi-people-fill"></i> Juvenil
            </div>
            <div class="tab" onclick="showTab('femenil')">
                <i class="bi bi-person-hearts"></i> Femenil
            </div>
            <div class="tab" onclick="showTab('infantil')">
                <i class="bi bi-balloon-heart-fill"></i> Infantil
            </div>
            <div class="tab" onclick="showTab('general')">
                <i class="bi bi-book-half"></i> General
            </div>
        </div>

        <?php foreach (['juvenil', 'femenil', 'infantil', 'general'] as $tipo): ?>
            <div class="tab-content <?= $tipo === 'juvenil' ? 'active' : '' ?>" id="tab-<?= $tipo ?>">
                <?php if (!empty($por_tipo[$tipo])): ?>
                    <div class="materials-grid">
                        <?php foreach ($por_tipo[$tipo] as $esc): ?>
                            <div class="material-card">
                                <h3 class="material-title"><?= htmlspecialchars($esc['nombre']) ?></h3>
                                <?php if (!empty($esc['trimestre']) || !empty($esc['anio'])): ?>
                                    <div class="material-meta">
                                        <i class="bi bi-calendar3"></i>
                                        <?= ucfirst($esc['trimestre'] ?? '') ?> Trimestre <?= $esc['anio'] ?? '' ?>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($esc['archivo'])): ?>
                                    <a href="<?= BASE_URL ?>uploads/escuelas/<?= $esc['archivo'] ?>" target="_blank" class="btn-download">
                                        <i class="bi bi-file-pdf"></i> Descargar PDF
                                    </a>
                                <?php else: ?>
                                    <button class="btn-download" style="opacity: 0.5; cursor: not-allowed;" disabled>
                                        <i class="bi bi-lock"></i> Pr&oacute;ximamente
                                    </button>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="bi bi-inbox" style="font-size: 4rem; color: #e5e7eb;"></i>
                        <p style="color: #6b7280; margin-top: 15px;">
                            No hay material disponible para <?= ucfirst($tipo) ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
        function showTab(tipo) {
            // Ocultar todos
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));

            // Mostrar seleccionado
            event.target.closest('.tab').classList.add('active');
            document.getElementById('tab-' + tipo).classList.add('active');
        }
    </script>

    <?php include 'footer.php'; ?>
</body>

</html>