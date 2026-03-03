<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include necessary controllers with correct paths
include_once(__DIR__ . "/../controladores/controlador_galeria_multimedia.php");
include_once(__DIR__ . "/../controladores/controlador_campamento.php");

$controlador_galeria = new Controlador_Galeria_Multimedia();
$controlador_campamento = new controlador_campamento();

// Obtener todos los campamentos con galería
$campamentos = $controlador_campamento->listarCampamentos();

// Obtener últimas fotos
$ultimas_fotos = $controlador_galeria->obtenerUltimasFotos(12);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galerías de Campamentos - Iglesia de Dios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0 60px;
            margin-bottom: 50px;
        }
        .campamento-card {
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .campamento-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.2);
        }
        .campamento-card .card-img-top {
            height: 250px;
            object-fit: cover;
        }
        .badge-photos {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        .foto-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .foto-item {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
            box-shadow: 0 3px 12px rgba(0,0,0,0.15);
            transition: transform 0.3s;
        }
        .foto-item:hover {
            transform: scale(1.05);
        }
        .foto-item img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        .foto-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            color: white;
            padding: 15px;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero">
        <div class="container text-center">
            <h1 class="display-3 fw-bold mb-3">
                <i class="bi bi-images"></i> Galerías Multimedia
            </h1>
            <p class="lead">Revive los mejores momentos de nuestros campamentos</p>
        </div>
    </div>

    <div class="container mb-5">
        <!-- Últimas Fotos -->
        <?php if (count($ultimas_fotos) > 0): ?>
            <div class="mb-5">
                <h2 class="mb-4 text-center">
                    <i class="bi bi-star-fill text-warning"></i> Últimas Fotos Subidas
                </h2>
                <div class="foto-grid">
                    <?php foreach ($ultimas_fotos as $foto): ?>
                        <div class="foto-item" onclick="window.location.href='vistas/galeria_campamento.php?idactividad=<?php echo $foto['idactividad']; ?>'">
                            <img src="<?php echo htmlspecialchars($foto['url_archivo']); ?>" alt="Foto">
                            <div class="foto-overlay">
                                <small>
                                    <i class="bi bi-tree"></i> <?php echo htmlspecialchars($foto['campamento_nombre']); ?>
                                    <br>
                                    <i class="bi bi-calendar"></i> <?php echo date('d/m/Y', strtotime($foto['fecha_subida'])); ?>
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Campamentos con Galería -->
        <h2 class="mb-4 text-center">
            <i class="bi bi-collection"></i> Todas las Galerías
        </h2>
        <div class="row g-4">
            <?php foreach ($campamentos as $campamento): 
                $estadisticas = $controlador_galeria->obtenerEstadisticasCampamento($campamento['idactividad']);
                if ($estadisticas['total'] == 0) continue; // Solo mostrar campamentos con fotos
                $fotos = $controlador_galeria->obtenerFotos($campamento['idactividad']);
                $foto_principal = $fotos[0]['url_archivo'] ?? 'https://via.placeholder.com/400x250?text=Sin+Fotos';
            ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card campamento-card">
                        <div class="position-relative">
                            <img src="<?php echo htmlspecialchars($foto_principal); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($campamento['nombre']); ?>">
                            <span class="badge-photos">
                                <i class="bi bi-images"></i> <?php echo $estadisticas['fotos']; ?> 
                                <i class="bi bi-camera-video ms-2"></i> <?php echo $estadisticas['videos']; ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($campamento['nombre']); ?></h5>
                            <p class="text-muted mb-3">
                                <i class="bi bi-calendar-event"></i> 
                                <?php echo date('d/m/Y', strtotime($campamento['fecha_inicio'])); ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">
                                    <?php echo $estadisticas['total']; ?> archivos totales
                                </span>
                                <a href="vistas/galeria_campamento.php?idactividad=<?php echo $campamento['idactividad']; ?>" 
                                   class="btn btn-primary btn-sm">
                                    <i class="bi bi-eye"></i> Ver Galería
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (count(array_filter($campamentos, function($c) use ($controlador_galeria) {
            $stats = $controlador_galeria->obtenerEstadisticasCampamento($c['idactividad']);
            return $stats['total'] > 0;
        })) == 0): ?>
            <div class="alert alert-info text-center mt-5">
                <i class="bi bi-info-circle fs-1 d-block mb-3"></i>
                <h4>No hay galerías disponibles aún</h4>
                <p class="mb-0">Las galerías de los campamentos aparecerán aquí cuando se suban fotos y videos.</p>
            </div>
        <?php endif; ?>

        <!-- Botón volver -->
        <div class="text-center mt-5">
            <a href="index.php" class="btn btn-outline-primary btn-lg">
                <i class="bi bi-house-door"></i> Volver al Inicio
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
