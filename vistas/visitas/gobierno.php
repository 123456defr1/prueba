<?php
if (!defined('BASE_URL')) {
    include_once(__DIR__ . "/../../config/config.php");
    include_once(__DIR__ . "/header.php");
    $direct_access = true;
}
?>

<style>
    :root {
        --primary-color: #741d2d;
        --text-dark: #1f2937;
    }

    body {
        background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #dbeafe 100%) !important;
        min-height: 100vh;
    }

    .page-header {
        text-align: center;
        padding: 50px 20px 30px;
        background: transparent;
    }
    
    .page-title {
        font-size: 3rem;
        font-weight: 800;
        color: var(--primary-color, #741d2d);
        margin-bottom: 30px;
        font-family: 'Georgia', 'Times New Roman', serif;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
    }

    .leadership-list {
        max-width: 800px;
        margin: 0 auto;
        padding: 40px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(20px);
        border-radius: 30px;
        box-shadow: 0 10px 40px rgba(116, 29, 45, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .leader-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 25px 0;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
    }

    .leader-item:hover {
        transform: translateX(10px);
        background: linear-gradient(90deg, transparent, rgba(251, 191, 36, 0.05));
        border-radius: 10px;
        padding-left: 15px;
        padding-right: 15px;
    }

    .leader-item:last-child {
        border-bottom: none;
    }

    .leader-role {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--primary-color, #741d2d);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .leader-name {
        font-size: 1.4rem;
        color: var(--text-dark);
        font-weight: 600;
        text-align: right;
    }

    @media (max-width: 576px) {
        .leader-item {
            flex-direction: column;
            text-align: center;
            gap: 10px;
        }
        .leader-name {
            text-align: center;
        }
        .leadership-list {
            padding: 25px;
        }
        .page-title {
            font-size: 2.2rem;
        }
    }
</style>

<div class="container pb-5">
    <div class="page-header">
        <h1 class="page-title">Gobierno de la Iglesia</h1>
    </div>

    <div class="leadership-list">
        <!-- Presidente -->
        <div class="leader-item">
            <div class="leader-role">Presidente</div>
            <div class="leader-name">Medardo Nu&ntilde;ez</div>
        </div>

        <!-- Secretario -->
        <div class="leader-item">
            <div class="leader-role">Secretario</div>
            <div class="leader-name">Hno. Joel Belloso</div>
        </div>

        <!-- Tesorero -->
        <div class="leader-item">
            <div class="leader-role">Tesorero</div>
            <div class="leader-name">Por Designar</div>
        </div>

        <!-- Vocales -->
        <div class="leader-item">
            <div class="leader-role">Vocales</div>
            <div class="leader-name">Junta Directiva</div>
        </div>
    </div>

    <!-- Biblical Quote -->
    <div class="text-center mt-5" style="max-width: 800px; margin: 0 auto; padding: 20px;">
        <p style="font-size: 1.2rem; font-style: italic; color: #555; position: relative;">
            <i class="fas fa-quote-left" style="color: rgba(116, 29, 45, 0.2); font-size: 1.5rem; margin-right: 10px;"></i>
            Por tanto, mirad por vosotros, y por todo el reba&ntilde;o en que el Esp&iacute;ritu Santo os ha puesto por obispos, para apacentar la iglesia del Se&ntilde;or, la cual &eacute;l gan&oacute; por su propia sangre.
            <i class="fas fa-quote-right" style="color: rgba(116, 29, 45, 0.2); font-size: 1.5rem; margin-left: 10px;"></i>
        </p>
        <p style="font-weight: 700; color: #741d2d; margin-top: 10px;">- Hechos 20:28</p>
    </div>
</div>
<?php
if (isset($direct_access) && $direct_access) {
    include_once(__DIR__ . "/footer.php");
}
?>
