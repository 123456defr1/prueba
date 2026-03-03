<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header("Location: ../../index.php");
    exit();
}
$usuario = $_SESSION['usuario'];
include 'header.php';
?>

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
    }

    /* Hero Section */
    .hero-doctrina {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
        padding: 60px 0;
        margin: -24px -24px 40px -24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(116, 29, 45, 0.2);
    }

    .hero-doctrina::before {
        content: '📖';
        position: absolute;
        font-size: 250px;
        color: rgba(255, 255, 255, 0.05);
        top: -60px;
        right: 10%;
        animation: float 6s ease-in-out infinite;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-icon {
        font-size: 5rem;
        color: var(--accent-gold);
        margin-bottom: 20px;
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
        animation: float 3s ease-in-out infinite;
    }

    .hero-title {
        font-size: 3rem;
        font-weight: 800;
        color: white;
        margin-bottom: 15px;
        text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.2);
    }

    .hero-subtitle {
        font-size: 1.2rem;
        color: #fef3c7;
        font-weight: 500;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-15px);
        }
    }

    /* Cards */
    .resource-card {
        border-radius: 20px;
        border: 3px solid transparent;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: white;
        position: relative;
        overflow: hidden;
    }

    .resource-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #fbbf24, #f59e0b, #ef4444, #dc2626, #741d2d);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .resource-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 15px 40px rgba(116, 29, 45, 0.2);
        border-color: var(--accent-gold);
    }

    .resource-card:hover::before {
        opacity: 1;
    }

    .resource-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    .resource-card:hover .resource-icon {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 8px 20px rgba(116, 29, 45, 0.3);
    }

    .resource-icon i {
        font-size: 2.5rem;
        color: var(--accent-gold);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        border: 2px solid var(--accent-gold);
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(116, 29, 45, 0.3);
    }
</style>

<div class="container-fluid px-4">

    <!-- Hero Section -->
    <div class="hero-doctrina">
        <div class="container hero-content text-center">
            <i class="bi bi-journal-text hero-icon"></i>
            <h1 class="hero-title">Doctrina</h1>
            <p class="hero-subtitle">
                Fundamentos y enseñanzas de nuestra fe
            </p>
        </div>
    </div>

    <!-- Recursos Doctrinales -->
    <div class="row g-4">

        <!-- Lecciones Bíblicas -->
        <div class="col-md-6 col-lg-4">
            <div class="card resource-card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="resource-icon mx-auto">
                        <i class="bi bi-book"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Lecciones Bíblicas</h4>
                    <p class="text-muted mb-4">
                        Estudia las escrituras con guías estructuradas y material de apoyo
                    </p>
                    <a href="<?= BASE_URL ?>vistas/doctrina/lecciones.php" class="btn btn-primary w-100">
                        <i class="bi bi-arrow-right-circle me-2"></i>Explorar Lecciones
                    </a>
                </div>
            </div>
        </div>

        <!-- Fundamentos de la Fe -->
        <div class="col-md-6 col-lg-4">
            <div class="card resource-card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="resource-icon mx-auto">
                        <i class="bi bi-heart-fill"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Fundamentos de la Fe</h4>
                    <p class="text-muted mb-4">
                        Conoce los principios fundamentales de la doctrina cristiana
                    </p>
                    <a href="<?= BASE_URL ?>vistas/doctrina/fundamentos.php" class="btn btn-primary w-100">
                        <i class="bi bi-arrow-right-circle me-2"></i>Ver Fundamentos
                    </a>
                </div>
            </div>
        </div>

        <!-- Estudios Teológicos -->
        <div class="col-md-6 col-lg-4">
            <div class="card resource-card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="resource-icon mx-auto">
                        <i class="bi bi-mortarboard"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Estudios Teológicos</h4>
                    <p class="text-muted mb-4">
                        Profundiza en estudios avanzados de teología y doctrina
                    </p>
                    <a href="<?= BASE_URL ?>vistas/doctrina/estudios.php" class="btn btn-primary w-100">
                        <i class="bi bi-arrow-right-circle me-2"></i>Acceder Estudios
                    </a>
                </div>
            </div>
        </div>

        <!-- Material de Enseñanza -->
        <div class="col-md-6 col-lg-4">
            <div class="card resource-card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="resource-icon mx-auto">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Material de Enseñanza</h4>
                    <p class="text-muted mb-4">
                        Descarga PDFs, guías y material educativo para líderes
                    </p>
                    <a href="<?= BASE_URL ?>vistas/doctrina/materiales.php" class="btn btn-primary w-100">
                        <i class="bi bi-arrow-right-circle me-2"></i>Descargar Material
                    </a>
                </div>
            </div>
        </div>

        <!-- Videos Doctrinales -->
        <div class="col-md-6 col-lg-4">
            <div class="card resource-card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="resource-icon mx-auto">
                        <i class="bi bi-play-circle"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Videos Doctrinales</h4>
                    <p class="text-muted mb-4">
                        Accede a conferencias y enseñanzas en formato de video
                    </p>
                    <a href="<?= BASE_URL ?>vistas/doctrina/videos.php" class="btn btn-primary w-100">
                        <i class="bi bi-arrow-right-circle me-2"></i>Ver Videos
                    </a>
                </div>
            </div>
        </div>

        <!-- Preguntas Frecuentes -->
        <div class="col-md-6 col-lg-4">
            <div class="card resource-card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="resource-icon mx-auto">
                        <i class="bi bi-question-circle"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Preguntas Frecuentes</h4>
                    <p class="text-muted mb-4">
                        Encuentra respuestas a dudas comunes sobre nuestra doctrina
                    </p>
                    <a href="<?= BASE_URL ?>vistas/doctrina/faq.php" class="btn btn-primary w-100">
                        <i class="bi bi-arrow-right-circle me-2"></i>Ver Preguntas
                    </a>
                </div>
            </div>
        </div>

    </div>

    <!-- Info Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 100%);">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="fw-bold mb-2">
                                <i class="bi bi-info-circle me-2" style="color: var(--primary-color);"></i>
                                ¿Tienes dudas sobre algún tema doctrinal?
                            </h5>
                            <p class="mb-0 text-muted">
                                Contacta con los líderes o consulta el material disponible para profundizar en tu
                                conocimiento.
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="<?= BASE_URL ?>vistas/whatsapp_chat.php" class="btn btn-outline-primary">
                                <i class="bi bi-whatsapp me-2"></i>Contactar Líder
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
