<?php
require_once '../../controladores/controlador_Evento.php';
require_once '../../controladores/controlador_departamento.php';

$controladorEvento = new controlador_Evento();
$controladorDept = new controlador_departamento();

$eventos = $controladorEvento->listarEventos();
$departamentos = $controladorDept->listarDepartamentos();

require_once 'header.php';
?>

<style>
    .hero-eventos {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 3rem 0;
        margin: -1.5rem -1.5rem 2rem -1.5rem;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
    }

    .evento-card {
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        height: 100%;
    }

    .evento-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
    }

    .evento-img {
        height: 220px;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .evento-card:hover .evento-img {
        transform: scale(1.05);
    }

    .evento-placeholder {
        height: 220px;
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .tipo-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 8px 16px;
        border-radius: 25px;
        font-size: 0.785rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .badge-culto {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .badge-reunion {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .badge-conferencia {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }

    .badge-actividad {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }

    .badge-otro {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    }

    .evento-info-item {
        display: flex;
        align-items: center;
        padding: 10px 0;
        color: #6c757d;
        font-size: 0.925rem;
        transition: color 0.3s ease;
    }

    .evento-info-item:hover {
        color: #495057;
    }

    .evento-info-item i {
        width: 24px;
        margin-right: 10px;
        color: #667eea;
    }

    .empty-state {
        padding: 5rem 2rem;
        text-align: center;
    }

    .empty-state-icon {
        font-size: 5rem;
        color: #dee2e6;
        margin-bottom: 1.5rem;
    }
</style>

<!-- Hero Section -->
<div class="hero-eventos">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-calendar-event-fill me-3" style="font-size: 3rem;"></i>
                    <div>
                        <h1 class="display-5 fw-bold mb-0">Eventos Nacionales</h1>
                        <p class="lead mb-0 opacity-90">Gestión y calendario de eventos</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-end">
                <button class="btn btn-light btn-lg shadow" data-bs-toggle="modal" data-bs-target="#nuevoEventoModal">
                    <i class="bi bi-plus-circle me-2"></i>Crear Evento
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <?php if (!empty($eventos)): ?>
        <?php foreach ($eventos as $evento): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card evento-card shadow-sm">
                    <div class="position-relative overflow-hidden">
                        <?php if (!empty($evento['foto'])): ?>
                            <img src="<?= BASE_URL ?>vistas/admin/Imagenes/imagen/<?= basename($evento['foto']) ?>"
                                class="card-img-top evento-img" alt="<?= htmlspecialchars($evento['titulo']) ?>"
                                onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'evento-placeholder\'><i class=\'bi bi-calendar-event text-white\' style=\'font-size: 4rem;\'></i></div>';">
                        <?php else: ?>
                            <div class="evento-placeholder">
                                <i class="bi bi-calendar-event text-white" style="font-size: 4rem;"></i>
                            </div>
                        <?php endif; ?>

                        <!-- Tipo Badge -->
                        <span class="tipo-badge badge-<?= strtolower($evento['tipo'] ?? 'otro') ?> text-white">
                            <?= ucfirst($evento['tipo'] ?? 'Otro') ?>
                        </span>
                    </div>

                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-3"><?= htmlspecialchars($evento['titulo']) ?></h5>
                        <p class="card-text text-muted mb-4" style="line-height: 1.6;">
                            <?= htmlspecialchars(mb_substr($evento['descripcion'] ?? 'Sin descripción', 0, 120)) ?>...
                        </p>

                        <hr class="my-3">

                        <div class="evento-info-item">
                            <i class="bi bi-calendar3"></i>
                            <strong><?= date('d/m/Y', strtotime($evento['fecha'])) ?></strong>
                        </div>

                        <?php if ($evento['hora']): ?>
                            <div class="evento-info-item">
                                <i class="bi bi-clock-fill"></i>
                                <?= date('h:i A', strtotime($evento['hora'])) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($evento['lugar']): ?>
                            <div class="evento-info-item">
                                <i class="bi bi-geo-alt-fill"></i>
                                <?= htmlspecialchars($evento['lugar']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="card-footer bg-white border-top-0 p-3">
                        <div class="btn-group w-100" role="group">
                            <button type="button" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye"></i> Ver
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-pencil"></i> Editar
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body empty-state">
                    <i class="bi bi-calendar-x empty-state-icon"></i>
                    <h4 class="text-muted fw-bold mb-2">No hay eventos registrados</h4>
                    <p class="text-muted mb-4">Comienza creando tu primer evento</p>
                    <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#nuevoEventoModal">
                        <i class="bi bi-plus-circle me-2"></i>Crear Primer Evento
                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Nuevo Evento -->
<div class="modal fade" id="nuevoEventoModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <form action="procesar_evento.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header bg-gradient-primary text-white border-0">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-plus-circle me-2"></i>Crear Nuevo Evento
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Título del Evento</label>
                            <input type="text" name="titulo" class="form-control" placeholder="Ej: Culto de Jóvenes"
                                required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Tipo</label>
                            <select name="tipo" class="form-select">
                                <option value="culto">Culto</option>
                                <option value="reunion">Reunión</option>
                                <option value="conferencia">Conferencia</option>
                                <option value="actividad">Actividad</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3"
                                placeholder="Describe el evento..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Fecha</label>
                            <input type="date" name="fecha" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Hora</label>
                            <input type="time" name="hora" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Lugar</label>
                            <input type="text" name="lugar" class="form-control" placeholder="Ej: Iglesia Central">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Departamento</label>
                            <select name="iddepartamento" class="form-select">
                                <option value="">Todos los Departamentos</option>
                                <?php foreach ($departamentos as $dept): ?>
                                    <option value="<?= $dept['iddepartamento'] ?>">
                                        <?= htmlspecialchars($dept['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Foto del Evento <span
                                    class="text-muted">(opcional)</span></label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <small class="text-muted">Formatos aceptados: JPG, PNG, GIF</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Crear Evento
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
</style>

<?php require_once 'footer.php'; ?>