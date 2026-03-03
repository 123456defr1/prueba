<?php
include_once(__DIR__ . "/../../controladores/controlador_evento.php");
$controlador = new controlador_evento();
$eventos = $controlador->listarEventos();
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Eventos</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard_admin" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Lista de Eventos</li>
                </ol>
            </nav>
        </div>
        <a href="index.php?url=nuevo_evento" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Nuevo Evento
        </a>
    </div>

    <?php if (empty($eventos)): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-calendar-x display-1 text-muted mb-3"></i>
                <h4 class="text-muted">No hay eventos registrados</h4>
                <p class="text-secondary mb-4">Comienza creando un nuevo evento para la iglesia.</p>
                <a href="index.php?url=nuevo_evento" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i>Crear Primer Evento
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($eventos as $evento): ?>
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="card h-100 border-0 shadow-sm hover-card transition-all">
                        <div class="position-relative">
                            <?php if (!empty($evento['foto'])): ?>
                                <img src="<?= htmlspecialchars($evento['foto']) ?>" class="card-img-top object-fit-cover" alt="<?= htmlspecialchars($evento['titulo']) ?>" style="height: 200px;">
                            <?php else: ?>
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="bi bi-image text-muted fs-1"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-img-overlay bg-gradient-overlay d-flex align-items-end p-0">
                                <span class="badge bg-primary m-3 shadow-sm">
                                    <i class="bi bi-calendar-event me-1"></i>
                                    <?= date('d M, Y', strtotime($evento['fecha'])) ?>
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title text-truncate mb-2" title="<?= htmlspecialchars($evento['titulo']) ?>">
                                <?= htmlspecialchars($evento['titulo']) ?>
                            </h5>
                            <!-- Optional: Add description excerpt here -->
                        </div>
                        <div class="card-footer bg-transparent border-top-0 pb-3 pt-0">
                            <div class="d-flex gap-2">
                                <a href="index.php?url=editar_evento&id=<?= htmlspecialchars($evento['idevento']) ?>" class="btn btn-outline-primary btn-sm flex-grow-1">
                                    <i class="bi bi-pencil-square me-1"></i>Editar
                                </a>
                                <a href="#" onclick="confirmarEliminacion(<?= htmlspecialchars($evento['idevento']) ?>)" class="btn btn-outline-danger btn-sm" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    .hover-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .object-fit-cover {
        object-fit: cover;
    }
    .bg-gradient-overlay {
        background: linear-gradient(to top, rgba(0,0,0,0.4) 0%, transparent 100%);
        pointer-events: none;
    }
</style>

<script>
function confirmarEliminacion(id) {
    if(confirm('¿Estás seguro de que deseas eliminar este evento?')) {
        window.location.href = 'eliminar_evento.php?id=' + id;
    }
}
</script>