<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Himno - Himnario Seleccionado</title>

    <!-- Bootstrap 5 -->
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
            background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 80px;
            padding-bottom: 60px;
        }

        /* Header moderno */
        .header-himno {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            padding: 20px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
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

        .menu-toggle {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            font-size: 1.8rem;
            padding: 10px 15px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .menu-toggle:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        /* Contenedor principal */
        .himno-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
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
            margin-bottom: 40px;
            line-height: 1.3;
            text-align: center;
            font-family: 'Georgia', 'Times New Roman', serif;
        }

        .letra-himno {
            font-size: 1.5rem;
            line-height: 2.2;
            color: #1f2937;
            position: relative;
            z-index: 1;
            font-family: 'Georgia', 'Times New Roman', serif;
            max-width: 700px;
            margin: 0 auto;
        }

        .letra-himno p {
            margin: 20px 0;
            text-align: center;
            font-weight: 500;
        }

        .letra-himno br {
            display: block;
            content: "";
            margin: 15px 0;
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

        .song-info {
            text-align: center;
            margin-bottom: 25px;
        }

        .song-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .song-artist {
            font-size: 1rem;
            color: #6b7280;
        }

        .progress-area {
            margin-bottom: 10px;
        }

        .progress-container {
            height: 8px;
            background: #e5e7eb;
            border-radius: 50px;
            cursor: pointer;
            margin-bottom: 10px;
            position: relative;
        }

        .progress-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-gold));
            border-radius: 50px;
            position: relative;
            transition: width 0.1s linear;
        }

        .progress-bar::after {
            content: "";
            position: absolute;
            right: -6px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            background: white;
            border: 3px solid var(--primary-color);
            border-radius: 50%;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .progress-container:hover .progress-bar::after {
            opacity: 1;
        }

        .timer {
            display: flex;
            justify-content: space-between;
            color: #6b7280;
            font-size: 0.9rem;
            font-family: monospace;
        }

        .controls {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            margin: 25px 0;
        }

        .play-pause {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            border: none;
            color: white;
            font-size: 1.8rem;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(116, 29, 45, 0.4);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .play-pause:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(116, 29, 45, 0.5);
        }

        .play-pause:active {
            transform: scale(0.98);
        }

        .volume-container {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #f3f4f6;
            padding: 15px 20px;
            border-radius: 15px;
        }

        .volume-icon {
            color: var(--primary-color);
            font-size: 1.3rem;
        }

        .volume-slider {
            flex: 1;
            height: 6px;
            background: #e5e7eb;
            border-radius: 50px;
            outline: none;
            -webkit-appearance: none;
            cursor: pointer;
        }

        .volume-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: var(--primary-color);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .volume-slider::-webkit-slider-thumb:hover {
            transform: scale(1.2);
            box-shadow: 0 0 10px rgba(116, 29, 45, 0.5);
        }

        /* Loading */
        .loading-container {
            text-align: center;
            padding: 60px 20px;
        }

        .loading-spinner {
            border: 6px solid #f3f4f6;
            border-top-color: var(--primary-color);
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-title {
                font-size: 1.3rem;
            }

            .himno-titulo-principal {
                font-size: 2rem;
            }

            .letra-card {
                padding: 35px 25px;
            }

            .letra-himno {
                font-size: 1.3rem;
                line-height: 2;
            }

            .player-container {
                padding: 25px;
            }
        }

        audio {
            display: none;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header class="header-himno">
        <div class="header-content">
            <a href="javascript:history.back()" class="btn-back">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
            <h1 class="header-title" id="titulo-himno">Himno</h1>
            <button class="menu-toggle" id="menu-opciones">
                <i class="bi bi-list"></i>
            </button>
        </div>
    </header>

    <!-- Contenido principal -->
    <div class="himno-container">
        <!-- Card de letra -->
        <div class="letra-card">
            <div id="loading" class="loading-container">
                <div class="loading-spinner"></div>
                <p style="color: #6b7280; font-size: 1.1rem;">Cargando himno...</p>
            </div>

            <div id="letra-content" style="display: none;">
                <div id="himno-numero-display"></div>
                <h2 class="himno-titulo-principal" id="himno-titulo-display">T&iacute;tulo del himno</h2>
                <div class="letra-himno" id="letra-himno"></div>
            </div>
        </div>

        <!-- Reproductor -->
        <div class="player-wrapper">
            <div class="player-container" id="playerContainer">
                <div class="song-info">
                    <h3 class="song-title" id="songTitle">Cargando...</h3>
                    <p class="song-artist">Himnario Seleccionado</p>
                </div>

                <div class="progress-area">
                    <div class="progress-container" id="progressContainer">
                        <div class="progress-bar" id="progressBar"></div>
                    </div>
                    <div class="timer">
                        <span class="current-time" id="currentTime">0:00</span>
                        <span class="song-duration" id="songDuration">0:00</span>
                    </div>
                </div>

                <div class="controls">
                    <button class="play-pause" id="playPauseBtn">
                        <i class="fas fa-play"></i>
                    </button>
                </div>

                <div class="volume-container">
                    <i class="fas fa-volume-up volume-icon"></i>
                    <input type="range" class="volume-slider" id="volumeSlider" min="0" max="100" value="70">
                </div>

                <audio id="audioHimno">
                    Tu navegador no soporta el elemento de audio.
                </audio>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>vistas/js/himno.js?v=3"></script>

    <script>
        // Menu toggle (por si se implementa despu&eacute;s)
        const menuBtn = document.getElementById("menu-opciones");
        menuBtn.addEventListener("click", () => {
            alert("Men&uacute; pr&oacute;ximamente");
        });
    </script>
</body>

</html>