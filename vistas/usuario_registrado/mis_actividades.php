<?php
// Iniciar sesi&oacute;n
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticaci&oacute;n
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 3) {
    header("Location: ../../index.php");
    exit();
}

// Incluir controladores necesarios
require_once(__DIR__ . '/../../controladores/controlador_inscripcion.php');
require_once(__DIR__ . '/../../controladores/controlador_agenda.php');

// Obtener las inscripciones del usuario
$controladorInscripcion = new ControladorInscripcion();
$controladorAgenda = new controlador_agenda();

$misInscripciones = $controladorInscripcion->misInscripciones();
$proximasActividades = [];

// Obtener actividades de cada campamento inscrito
if (!empty($misInscripciones) && is_array($misInscripciones)) {
    foreach ($misInscripciones as $inscripcion) {
        // Validar que la inscripci&oacute;n sea un array
        if (!is_array($inscripcion) || !isset($inscripcion['idcampamento'])) {
            continue;
        }

        $agenda = $controladorAgenda->obtenerAgenda($inscripcion['idcampamento']);

        if (!empty($agenda) && is_array($agenda)) {
            foreach ($agenda as $act) {
                // Validar que act sea un array y tenga fecha_hora
                if (!is_array($act) || !isset($act['fecha_hora'])) {
                    continue;
                }

                // Solo incluir actividades futuras
                if (strtotime($act['fecha_hora']) >= time()) {
                    $act['campamento_nombre'] = $inscripcion['nombre_campamento'] ?? 'Campamento';
                    $proximasActividades[] = $act;
                }
            }
        }
    }

    // Ordenar por fecha
    if (!empty($proximasActividades)) {
        usort($proximasActividades, function ($a, $b) {
            return strtotime($a['fecha_hora']) - strtotime($b['fecha_hora']);
        });
    }

    // Tomar solo las pr&oacute;ximas 10
    if (!empty($proximasActividades)) {
        $proximasActividades = array_slice($proximasActividades, 0, 10);
    }
}


include 'header.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Actividades - Iglesia de Dios</title>

    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
            --bg-light: #f8fafc;
            --text-dark: #1f2937;
        }

        body {
            background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%);
            min-height: 100vh;
        }

        /* Hero Section */
        .hero-activities {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            padding: 80px 0 100px;
            margin: -24px -24px 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(116, 29, 45, 0.2);
        }

        .hero-activities::before {
            content: '📅';
            position: absolute;
            font-size: 300px;
            opacity: 0.05;
            top: -80px;
            right: 10%;
            animation: float 6s ease-in-out infinite;
        }

        .hero-activities::after {
            content: '⏰';
            position: absolute;
            font-size: 200px;
            opacity: 0.05;
            bottom: -50px;
            left: 5%;
            animation: float 4s ease-in-out infinite reverse;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(5deg);
            }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: white;
            margin-bottom: 20px;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.2);
            letter-spacing: 1px;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: #fef3c7;
            font-style: italic;
        }

        .hero-icon {
            font-size: 6rem;
            color: var(--accent-gold);
            margin-bottom: 25px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        /* Content Container */
        .content-container {
            max-width: 1400px;
            margin: -50px auto 60px;
            position: relative;
            z-index: 10;
            padding: 0 20px;
        }

        /* Activity Cards */
        .activity-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            border: 4px solid var(--accent-gold);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .activity-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #fbbf24, #f59e0b, #ef4444, #dc2626, #741d2d);
        }

        .activity-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(116, 29, 45, 0.2);
            border-color: var(--primary-color);
        }

        .activity-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 12px;
        }

        .activity-badge {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .activity-date {
            color: #6b7280;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 12px 0;
        }

        .activity-date i {
            color: var(--accent-gold);
            font-size: 1.1rem;
        }

        .activity-location {
            color: var(--text-dark);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .activity-location i {
            color: var(--primary-color);
        }

        /* Empty State */
        .empty-state {
            background: white;
            border-radius: 30px;
            padding: 80px 40px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
            border: 4px solid var(--accent-gold);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .empty-state::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #fbbf24, #f59e0b, #ef4444, #dc2626, #741d2d);
        }

        .empty-icon {
            font-size: 6rem;
            color: var(--accent-gold);
            margin-bottom: 25px;
        }

        .empty-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 15px;
        }

        .empty-text {
            font-size: 1.1rem;
            color: #6b7280;
            margin-bottom: 30px;
        }

        .btn-custom {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 15px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(116, 29, 45, 0.3);
            color: white;
        }

        /* Grid */
        .activities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.2rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .hero-icon {
                font-size: 4rem;
            }

            .activity-card {
                padding: 20px;
            }

            .empty-state {
                padding: 60px 30px;
            }
        }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <div class="hero-activities">
        <div class="container hero-content text-center">
            <i class="bi bi-clock-history hero-icon"></i>
            <h1 class="hero-title">Mis Pr&oacute;ximas Actividades</h1>
            <p class="hero-subtitle">Mantente al d&iacute;a con tus eventos y programaci&oacute;n</p>
        </div>
    </div>

    <!-- Content -->
    <div class="content-container">
        <?php if (!empty($proximasActividades)): ?>
            <div class="activities-grid">
                <?php foreach ($proximasActividades as $act): ?>
                    <div class="activity-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h6 class="activity-title mb-0"><?= htmlspecialchars($act['titulo']) ?></h6>
                            <span class="activity-badge"><?= htmlspecialchars($act['campamento_nombre']) ?></span>
                        </div>

                        <div class="activity-date">
                            <i class="bi bi-calendar-event"></i>
                            <span><?= date('d/m/Y H:i', strtotime($act['fecha_hora'])) ?></span>
                        </div>

                        <?php if (!empty($act['ubicacion'])): ?>
                            <div class="activity-location">
                                <i class="bi bi-geo-alt-fill"></i>
                                <span><?= htmlspecialchars($act['ubicacion']) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-calendar-check empty-icon"></i>
                <h2 class="empty-title">No hay actividades pr&oacute;ximas</h2>
                <p class="empty-text">
                    Inscr&iacute;bete en un campamento para ver tus pr&oacute;ximas actividades y eventos programados.
                </p>
                <a href="campamentos.php" class="btn-custom">
                    <i class="bi bi-search"></i>
                    Ver Campamentos Disponibles
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>
</body>

</html>