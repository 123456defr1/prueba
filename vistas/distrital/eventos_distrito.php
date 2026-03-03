<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol distrital
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header("Location: ../../index.php");
    exit;
}

$usuario = $_SESSION['usuario'];
$distrito_id = $_SESSION['distrito_id'] ?? $usuario['distrito_id'] ?? null;

// Incluir configuración de base de datos
require_once(__DIR__ . '/../../config/database.php');

// Obtener eventos del distrito
$eventos_distrito = [];
try {
    $pdo = getConnection();

    $sql = "SELECT * FROM evento 
            WHERE iddistrito = :distrito_id 
            ORDER BY fecha DESC, hora DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':distrito_id' => $distrito_id]);
    $eventos_distrito = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log("Error al obtener eventos: " . $e->getMessage());
    $eventos_distrito = [];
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
        border-radius: 50%;
        animation: pulse 3s ease-in-out infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
            opacity: 0.3;
        }

        50% {
            transform: scale(1.1);
            opacity: 0.5;
        }
    }

    .hero-icon {
        font-size: 3rem;
        margin-bottom: 0.5rem;
        display: inline-block;
        animation: pulse 2s ease-in-out infinite;
    }

    .card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        background: white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(116, 29, 45, 0.15);
    }

    .card-img-top {
        transition: transform 0.3s ease;
    }

    .card:hover .card-img-top {
        transform: scale(1.05);
    }

    .badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 500;
        font-size: 0.85rem;
    }

    .btn-light {
        background: white;
        color: var(--primary-color);
        border: 2px solid var(--accent-gold);
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-light:hover {
        background: var(--accent-gold);
        color: var(--primary-color);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(251, 191, 36, 0.4);
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: linear-gradient(135deg, rgba(116, 29, 45, 0.05) 0%, rgba(160, 40, 56, 0.05) 100%);
        border-radius: 20px;
        border: 2px dashed rgba(160, 40, 56, 0.3);
    }

    .empty-state i {
        font-size: 4rem;
        color: var(--primary-light);
        opacity: 0.5;
        margin-bottom: 1rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(116, 29, 45, 0.4);
    }

    .modal-content {
        border-radius: 20px;
        border: none;
    }

    .modal-header {
        background: var(--background-gradient);
        color: white;
        border-bottom: none;
    }

    .form-control,
    .form-select {
        border-radius: 10px;
        border: 2px solid #e5e7eb;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--accent-gold);
        box-shadow: 0 0 0 0.2rem rgba(251, 191, 36, 0.25);
    }

    .btn-outline-primary {
        border-color: var(--primary-color);
        color: var(--primary-color);
        transition: all 0.3s ease;
    }

    .btn-outline-primary:hover {
        background: var(--background-gradient);
        border-color: var(--accent-gold);
        transform: translateY(-2px);
    }

    .btn-outline-warning {
        transition: all 0.3s ease;
    }

    .btn-outline-warning:hover {
        transform: translateY(-2px);
    }
</style>

<div class="container-fluid px-4">

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="hero-icon">
                        <i class="bi bi-calendar-event"></i>
                    </div>
                    <h1 class="fw-bold mb-2">Eventos del Distrito</h1>
                    <p class="mb-0 opacity-90">Gestiona los eventos y actividades de tu distrito</p>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn btn-light btn-lg" data-bs-toggle="modal" data-bs-target="#nuevoEventoModal">
                        <i class="bi bi-plus-circle me-2"></i>Nuevo Evento
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Eventos -->
    <?php if (!empty($eventos_distrito)): ?>
        <div class="row g-4">
            <?php foreach ($eventos_distrito as $evento): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <?php if (!empty($evento['foto'])): ?>
                            <img src="<?= BASE_URL ?>vistas/admin/Imagenes/imagen/<?= basename($evento['foto']) ?>" class="card-img-top"
                                alt="<?= htmlspecialchars($evento['titulo']) ?>" style="height: 200px; object-fit: cover;"
                                onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'bg-light d-flex align-items-center justify-content-center\' style=\'height: 200px;\'><i class=\'bi bi-calendar-event text-muted\' style=\'font-size: 3rem;\'></i></div>';">
                        <?php else: ?>
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="bi bi-calendar-event text-muted" style="font-size: 3rem;"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">
                                <?= ucfirst($evento['tipo']) ?>
                            </span>
                            <h5 class="card-title">
                                <?= htmlspecialchars($evento['titulo']) ?>
                            </h5>
                            <p class="card-text text-muted small">
                                <?= htmlspecialchars(substr($evento['descripcion'] ?? '', 0, 100)) ?>...
                            </p>
                            <hr>
                            <p class="mb-2 small">
                                <i class="bi bi-calendar3 me-2 text-primary"></i>
                                <strong>
                                    <?= date('d/m/Y', strtotime($evento['fecha'])) ?>
                                </strong>
                            </p>
                            <?php if ($evento['hora']): ?>
                                <p class="mb-2 small">
                                    <i class="bi bi-clock me-2 text-info"></i>
                                    <?= date('H:i', strtotime($evento['hora'])) ?>
                                </p>
                            <?php endif; ?>
                            <?php if ($evento['lugar']): ?>
                                <p class="mb-0 small">
                                    <i class="bi bi-geo-alt me-2 text-danger"></i>
                                    <?= htmlspecialchars($evento['lugar']) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer bg-white">
                            <div class="d-flex gap-2">
                                <a href="ver_evento.php?id=<?= $evento['idevento'] ?>"
                                    class="btn btn-sm btn-outline-primary flex-fill">
                                    <i class="bi bi-eye"></i> Ver
                                </a>
                                <a href="editar_evento.php?id=<?= $evento['idevento'] ?>"
                                    class="btn btn-sm btn-outline-warning flex-fill">
                                    <i class="bi bi-pencil"></i> Editar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <!-- Estado Vacío -->
        <div class="empty-state">
            <div class="mb-4">
                <i class="bi bi-calendar-x"></i>
            </div>
            <h3 class="text-muted mb-3">No hay eventos registrados</h3>
            <p class="text-muted mb-4">Crea el primer evento para tu distrito</p>
            <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#nuevoEventoModal">
                <i class="bi bi-plus-circle me-2"></i>Crear Primer Evento
            </button>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Nuevo Evento -->
<div class="modal fade" id="nuevoEventoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="../../controladores/procesar_evento.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="iddistrito" value="<?= $distrito_id ?? 1 ?>">
                <input type="hidden" name="creadopor" value="<?= $usuario['idusuario'] ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Crear Nuevo Evento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Título del Evento <span class="text-danger">*</span></label>
                            <input type="text" name="titulo" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tipo <span class="text-danger">*</span></label>
                            <select name="tipo" class="form-select" required>
                                <option value="culto">Culto</option>
                                <option value="reunion">Reunión</option>
                                <option value="conferencia">Conferencia</option>
                                <option value="actividad">Actividad</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha <span class="text-danger">*</span></label>
                            <input type="date" name="fecha" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hora</label>
                            <input type="time" name="hora" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Lugar</label>
                            <input type="text" name="lugar" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Foto (opcional)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Crear Evento</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>