<?php
// Support direct access
if (!defined('BASE_URL')) {
    include_once(__DIR__ . "/../../config/config.php");
    $direct_access = true;
}
?>

    <!-- Himno Inspirado Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
            --text-dark: #1f2937;
        }

        body {
            background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%) !important;
            padding-bottom: 60px;
            padding-top: 80px !important; /* Asegurar espacio para el header fijo */
        }

        /* Ocultar navbar global de index.php */
        .modern-navbar {
            display: none !important;
        }

        /* Header moderno */
        .header-himno {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            padding: 20px 0;
            position: fixed;
            top: 0; /* Reset top since global navbar is hidden */
            left: 0;
            right: 0;
            z-index: 999;
            box-shadow: 0 4px 20px rgba(116, 29, 45, 0.3);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid white;
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            background: white;
            color: var(--primary-color);
            transform: translateX(-5px);
        }

        .header-title {
            color: white;
            font-size: 1.8rem;
            font-weight: 800;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        /* Contenedor principal */
        .himno-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Loading State */
        .loading-container {
            text-align: center;
            padding: 100px 20px;
        }

        .spinner {
            border: 6px solid #f3f4f6;
            border-left-color: var(--primary-color);
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1s linear infinite;
            margin: 0 auto 25px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Card de la letra */
        .letra-card {
            background: linear-gradient(to bottom, #fffbeb 0%, #ffffff 100%);
            border-radius: 20px;
            padding: 60px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
            border: 3px solid #fbbf24;
            display: none;
        }

        .letra-card.active {
            display: block;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .letra-card::before {
            content: '♪';
            position: absolute;
            font-size: 250px;
            color: rgba(251, 191, 36, 0.08);
            top: -60px;
            right: -40px;
            font-weight: bold;
        }

        .himno-numero-badge {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 1.3rem;
            font-weight: 700;
            display: inline-block;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(116, 29, 45, 0.3);
        }

        .himno-titulo-principal {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 20px;
            line-height: 1.3;
            text-align: center;
            font-family: 'Georgia', 'Times New Roman', serif;
        }

        .himno-departamento {
            text-align: center;
            color: #6b7280;
            font-size: 1.1rem;
            margin-bottom: 40px;
            font-style: italic;
        }

        .letra-himno {
            font-size: 2.8rem; /* Maximized as requested */
            line-height: 1.6;
            color: #1f2937;
            position: relative;
            z-index: 1;
            font-family: 'Georgia', 'Times New Roman', serif;
            max-width: 800px;
            margin: 0 auto;
            white-space: pre-line;
            text-align: center;
            font-weight: 500;
        }

        .letra-himno p {
            margin: 20px 0;
            font-weight: 500;
        }

        /* Reproductor moderno */
        .player-wrapper {
            max-width: 600px;
            margin: 0 auto;
        }

        .player-container {
            background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
            border-radius: 25px;
            padding: 35px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            border: 3px solid var(--accent-gold);
            display: none;
        }

        .player-container.active {
            display: block;
            animation: slideUp 0.5s ease-out;
        }

        .player-title {
            text-align: center;
            margin-bottom: 25px;
        }

        .player-title h3 {
            color: var(--primary-color);
            font-size: 1.3rem;
            font-weight: 700;
            margin: 0;
        }

        .player-controls {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .play-button {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            border: none;
            color: white;
            font-size: 2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(116, 29, 45, 0.3);
        }

        .play-button:hover {
            transform: scale(1.1);
            box-shadow: 0 10px 30px rgba(116, 29, 45, 0.4);
        }

        .progress-section {
            flex: 1;
        }

        .time-display {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .progress-bar-custom {
            width: 100%;
            height: 10px;
            background: #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            position: relative;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-gold));
            width: 0%;
            transition: width 0.1s;
            border-radius: 10px;
        }

        .no-audio-message {
            text-align: center;
            color: #6b7280;
            font-style: italic;
            padding: 30px;
            background: #f9fafb;
            border-radius: 15px;
            margin-top: 30px;
        }

        .no-audio-message i {
            font-size: 3rem;
            color: #d1d5db;
            margin-bottom: 15px;
            display: block;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .himno-titulo-principal {
                font-size: 2rem;
            }

            .letra-card {
                padding: 40px 25px;
            }

            .letra-himno {
                font-size: 1.2rem;
                line-height: 1.9;
            }

            .player-controls {
                flex-direction: column;
                gap: 15px;
            }

            .play-button {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }
        }

        /* Mobile specific optimizations */
        @media (max-width: 576px) {
            .header-title {
                font-size: 1.4rem;
            }
            
            .header-content {
                padding: 0 15px;
            }

            .himno-titulo-principal {
                font-size: 1.8rem;
                margin-bottom: 15px;
            }

            .letra-card {
                padding: 30px 20px;
                border-radius: 15px;
            }

            .letra-himno {
                font-size: 2.2rem;  /* Increased proportionally */
                line-height: 1.5;
            }

            .btn-back {
                padding: 8px 15px;
                font-size: 0.9rem;
            }
            
            .himno-container {
                padding: 0 15px;
                margin-top: 30px;
            }

            .himno-numero-badge {
                font-size: 1rem;
                padding: 8px 20px;
                margin-bottom: 20px;
            }
            
            .letra-card::before {
                font-size: 150px;
                top: -30px;
                right: -20px;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header class="header-himno">
        <div class="header-content">
            <a href="<?= BASE_URL ?>himnarioinspirado" class="btn-back">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
            <h1 class="header-title" id="header-title">Himno Inspirado</h1>
        </div>
    </header>

    <!-- Contenedor principal -->
    <div class="himno-container">
        <!-- Loading -->
        <div id="loading" class="loading-container">
            <div class="spinner"></div>
            <p style="color: #6b7280; font-weight: 600;">Cargando himno...</p>
        </div>

        <!-- Contenido del himno -->
        <div class="letra-card" id="hymn-content">
            <div class="himno-numero-badge">Himno #<span id="hymn-number"></span></div>
            <h2 class="himno-titulo-principal" id="hymn-title"></h2>
            <p class="himno-artista" id="hymn-artist" style="display: none; color: #6b7280; font-size: 1.1rem; margin-bottom: 10px; font-weight: 600; text-align: center;">
                <i class="bi bi-person-circle"></i> <span id="artist-text"></span>
            </p>
            <p class="himno-departamento" id="hymn-department"></p>
            <div class="letra-himno" id="hymn-lyrics"></div>
        </div>

        <!-- Reproductor de audio -->
        <div class="player-wrapper">
            <div class="player-container" id="audio-player-container">
                <div class="player-title">
                    <h3 id="player-title">Reproducir Himno</h3>
                </div>
                <!-- Default Browser Player -->
                <audio id="audioPlayer" controls style="width: 100%; height: 50px; border-radius: 25px;"></audio>
            </div>

            <div id="no-audio" class="no-audio-message" style="display: none;">
                <i class="bi bi-music-note-beamed"></i>
                <p>Este himno no tiene audio disponible</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>vistas/js/himno-inspirado.js?v=2"></script>
    
  