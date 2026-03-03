<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol distrital
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header("Location: ../../index.php");
    exit();
}

$usuario = $_SESSION['usuario'];

// Incluir modelos necesarios
include_once(__DIR__ . "/../../MODELO/modelo_campamento.php");
include_once(__DIR__ . "/../../config/database.php");

require_once(__DIR__ . '/../../controladores/controlador_campamento.php');

$controladorCampamento = new controlador_campamento();

// Obtener campamentos del departamento del usuario
$distrito_id = $usuario['distrito_id'];
$resultado = $controladorCampamento->obtenerCampamentosPorDepartamentoUsuario($distrito_id);

// Verificar resultado
if (!$resultado['success']) {
    $_SESSION['error'] = $resultado['message'] ?? 'No se pudo determinar tu departamento';
    header("Location: dashboard.php");
    exit();
}

$campamentos = $resultado['campamentos'];

// Aplicar filtros adicionales de estado y tipo si existen
if (!empty($_GET['estado']) || !empty($_GET['tipo'])) {
    $campamentos = array_filter($campamentos, function ($camp) {
        $cumple_estado = true;
        $cumple_tipo = true;

        // Filtrar por estado
        if (!empty($_GET['estado'])) {
            $cumple_estado = ($camp['estado'] == $_GET['estado']);
        }

        // Filtrar por tipo
        if (!empty($_GET['tipo'])) {
            $cumple_tipo = ($camp['tipo'] == $_GET['tipo']);
        }

        return $cumple_estado && $cumple_tipo;
    });
}

include 'header.php';
?>

<style>
    :root {
        --primary-color: #741d2d;
        --primary-light: #a02838;
        --accent-gold: #fbbf24;
        --background-gradient: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
        --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        --card-hover-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    }

    .hero-section {
        background: var(--background-gradient);
        color: white;
        padding: 2.5rem 0;
        margin: -1.5rem -1.5rem 2rem -1.5rem;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 4px 15px rgba(139, 0, 0, 0.3);
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(218, 165, 32, 0.2) 0%, transparent 70%);
        animation: pulse 3s ease-in-out infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
            opacity: 0.5;
        }

        50% {
            transform: scale(1.1);
            opacity: 0.8;
        }
    }

    .hero-icon {
        font-size: 3rem;
        color: var(--accent-gold);
        margin-bottom: 1rem;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    .card {
        border: 1px solid rgba(218, 165, 32, 0.2);
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: var(--card-hover-shadow);
        border-color: var(--accent-gold);
    }

    .card-header {
        background: linear-gradient(90deg, var(--primary-color), var(--primary-light)) !important;
        color: white !important;
        border-bottom: 2px solid var(--accent-gold);
    }

    .btn-primary {
        background: var(--background-gradient);
        border: 1px solid var(--accent-gold);
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(139, 0, 0, 0.3);
    }

    .badge {
        font-weight: 600;
        padding: 0.5em 1em;
    }
</style>

<div class="container-fluid px-4">

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="hero-icon">
                        <i class="bi bi-tree"></i>
                    </div>
                    <h1 class="fw-bold mb-2">Campamentos del Distrito</h1>
                    <p class="mb-0 opacity-90">Administra los campamentos de tu distrito</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="activo" <?= ($_GET['estado'] ?? '') == 'activo' ? 'selected' : '' ?>>Activo
                        </option>
                        <option value="cerrado" <?= ($_GET['estado'] ?? '') == 'cerrado' ? 'selected' : '' ?>>Cerrado
                        </option>
                        <option value="finalizada" <?= ($_GET['estado'] ?? '') == 'finalizada' ? 'selected' : '' ?>>
                            Finalizada</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Tipo</label>
                    <select name="tipo" class="form-select">
                        <option value="">Todos</option>
                        <option value="campamento" <?= ($_GET['tipo'] ?? '') == 'campamento' ? 'selected' : '' ?>>
                            Campamento</option>
                        <option value="convencion" <?= ($_GET['tipo'] ?? '') == 'convencion' ? 'selected' : '' ?>>
                            Convención</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel me-2"></i>Filtrar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista de Campamentos -->
    <?php if (!empty($campamentos)): ?>
        <div class="row g-4">
            <?php foreach ($campamentos as $camp): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <?= htmlspecialchars($camp['nombre']) ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <span class="badge bg-info mb-2">
                                    <?= ucfirst($camp['tipo']) ?>
                                </span>
                                <?php
                                switch ($camp['estado']) {
                                    case 'activo':
                                    case 'abierta':
                                        $badge_class = 'success';
                                        break;
                                    case 'cerrado':
                                    case 'cerrada':
                                        $badge_class = 'danger';
                                        break;
                                    case 'finalizada':
                                        $badge_class = 'secondary';
                                        break;
                                    default:
                                        $badge_class = 'warning';
                                        break;
                                }
                                ?>
                                <span class="badge bg-<?= $badge_class ?>">
                                    <?= ucfirst($camp['estado']) ?>
                                </span>
                            </div>

                            <p class="card-text text-muted small">
                                <?= htmlspecialchars(substr($camp['descripcion'] ?? '', 0, 120)) ?>...
                            </p>

                            <hr>

                            <div class="small">
                                <p class="mb-2">
                                    <i class="bi bi-calendar3 me-2 text-primary"></i>
                                    <strong>Inicio:</strong>
                                    <?= date('d/m/Y', strtotime($camp['fecha_inicio'])) ?>
                                </p>
                                <p class="mb-2">
                                    <i class="bi bi-calendar-check me-2 text-success"></i>
                                    <strong>Fin:</strong>
                                    <?= date('d/m/Y', strtotime($camp['fecha_fin'])) ?>
                                </p>
                                <p class="mb-2">
                                    <i class="bi bi-geo-alt me-2 text-danger"></i>
                                    <strong>Lugar:</strong>
                                    <?= htmlspecialchars($camp['lugar'] ?? 'No especificado') ?>
                                </p>
                                <p class="mb-0">
                                    <i class="bi bi-cash me-2 text-warning"></i>
                                    <strong>Costo:</strong> $
                                    <?= number_format($camp['costo'], 2) ?>
                                </p>
                            </div>
                        </div>
                        <div class="card-footer bg-white">
                            <div class="d-flex gap-2">
                                <a href="ver_campamento.php?id=<?= $camp['idactividad'] ?>"
                                    class="btn btn-sm btn-outline-primary flex-fill">
                                    <i class="bi bi-eye"></i> Ver
                                </a>
                                <a href="inscripciones_distrito.php?campamento=<?= $camp['idactividad'] ?>"
                                    class="btn btn-sm btn-outline-info flex-fill">
                                    <i class="bi bi-people"></i> Inscritos
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                <h4 class="text-muted mt-3">No hay campamentos registrados</h4>
                <p class="text-muted">Comienza creando tu primer campamento para el distrito</p>
                <a href="nuevo_campamento.php" class="btn btn-primary mt-3">
                    <i class="bi bi-plus-circle me-2"></i>Crear Primer Campamento
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>