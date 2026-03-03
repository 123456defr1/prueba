<?php
// Página principal del dashboard admin
include_once(__DIR__ . "/../../controladores/controlador_campamento.php");

$controladorCampamento = new controlador_campamento();

// Obtener estadísticas
$todos_campamentos = $controladorCampamento->listarCampamentos([]);
$total_campamentos = is_array($todos_campamentos) ? count($todos_campamentos) : 0;

// Campamentos activos
$activos = is_array($todos_campamentos) ? array_filter($todos_campamentos, fn($c) => $c['estado'] == 'activo') : [];
$total_activos = count($activos);

// Campamentos próximos (fecha inicio futura)
$proximos = is_array($todos_campamentos) ? array_filter($todos_campamentos, fn($c) => strtotime($c['fecha_inicio']) > time()) : [];
$total_proximos = count($proximos);

// Campamentos en curso
$en_curso = is_array($todos_campamentos) ? array_filter($todos_campamentos, function ($c) {
    $hoy = time();
    return strtotime($c['fecha_inicio']) <= $hoy && strtotime($c['fecha_fin']) >= $hoy;
}) : [];
$total_en_curso = count($en_curso);
?>

<div class="container-fluid">
    <!-- Header con gradiente -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body py-4 text-white">
                    <h2 class="fw-bold mb-1">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard Administrativo
                    </h2>
                    <p class="mb-0 opacity-75">Bienvenido,
                        <?= htmlspecialchars($_SESSION['usuario']['nombre'] ?? 'Admin') ?> - Panel de control del
                        sistema</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas Mejoradas -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Total Campamentos</p>
                            <h2 class="fw-bold mb-0 text-primary"><?= $total_campamentos ?></h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-tree fs-3 text-primary"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center text-success small">
                        <i class="bi bi-arrow-up me-1"></i>
                        <span>Todos los eventos</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Activos</p>
                            <h2 class="fw-bold mb-0 text-success"><?= $total_activos ?></h2>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-check-circle fs-3 text-success"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center text-muted small">
                        <i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i>
                        <span>Disponibles para inscripción</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="text-muted mb-1 small">En Curso</p>
                            <h2 class="fw-bold mb-0 text-warning"><?= $total_en_curso ?></h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-play-circle fs-3 text-warning"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center text-muted small">
                        <i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i>
                        <span>Actualmente en ejecución</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Próximos</p>
                            <h2 class="fw-bold mb-0 text-info"><?= $total_proximos ?></h2>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-calendar-event fs-3 text-info"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center text-muted small">
                        <i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i>
                        <span>Próximos a comenzar</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Acciones Rápidas Mejoradas -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-lightning-charge text-warning me-2"></i>Acciones Rápidas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <a href="index.php?url=nuevo_campamento"
                                class="btn btn-primary w-100 py-3 d-flex flex-column align-items-center text-decoration-none hover-shadow">
                                <i class="bi bi-plus-circle-fill fs-1 mb-2"></i>
                                <span class="fw-bold">Nuevo Campamento</span>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <a href="index.php?url=lista_campamentos"
                                class="btn btn-outline-primary w-100 py-3 d-flex flex-column align-items-center text-decoration-none">
                                <i class="bi bi-list-ul fs-1 mb-2"></i>
                                <span class="fw-bold">Ver Campamentos</span>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <a href="index.php?url=inscripciones_campamento"
                                class="btn btn-outline-success w-100 py-3 d-flex flex-column align-items-center text-decoration-none">
                                <i class="bi bi-person-check-fill fs-1 mb-2"></i>
                                <span class="fw-bold">Inscripciones</span>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <a href="index.php?url=agregar_usuario"
                                class="btn btn-outline-info w-100 py-3 d-flex flex-column align-items-center text-decoration-none">
                                <i class="bi bi-person-plus-fill fs-1 mb-2"></i>
                                <span class="fw-bold">Nuevo Usuario</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Campamentos Recientes con diseño mejorado -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-clock-history text-primary me-2"></i>Campamentos Recientes
                        </h5>
                        <a href="index.php?url=lista_campamentos" class="btn btn-sm btn-outline-primary">
                            Ver Todos <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($todos_campamentos)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 ps-4">Nombre</th>
                                        <th class="border-0">Tipo</th>
                                        <th class="border-0">Fechas</th>
                                        <th class="border-0">Costo</th>
                                        <th class="border-0">Estado</th>
                                        <th class="border-0 pe-4">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $recientes = array_slice($todos_campamentos, 0, 5);
                                    foreach ($recientes as $camp):
                                        ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                                        <i class="bi bi-tree text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <strong><?= htmlspecialchars($camp['nombre']) ?></strong>
                                                        <br>
                                                        <small
                                                            class="text-muted"><?= htmlspecialchars($camp['lugar'] ?? 'Sin ubicación') ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-secondary rounded-pill"><?= ucfirst($camp['tipo']) ?></span>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    <?= date('d/m/Y', strtotime($camp['fecha_inicio'])) ?><br>
                                                    <i class="bi bi-calendar-check me-1"></i>
                                                    <?= date('d/m/Y', strtotime($camp['fecha_fin'])) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <strong class="text-success">$<?= number_format($camp['costo'], 2) ?></strong>
                                            </td>
                                            <td>
                                                <?php
                                                $badge = $camp['estado'] == 'activo' ? 'success' :
                                                    ($camp['estado'] == 'cerrado' ? 'danger' : 'warning');
                                                ?>
                                                <span class="badge bg-<?= $badge ?> rounded-pill">
                                                    <i class="bi bi-circle-fill me-1" style="font-size: 6px;"></i>
                                                    <?= ucfirst($camp['estado']) ?>
                                                </span>
                                            </td>
                                            <td class="pe-4">
                                                <div class="btn-group btn-group-sm">
                                                    <a href="index.php?url=ver_campamento&id=<?= $camp['idactividad'] ?>"
                                                        class="btn btn-outline-info" title="Ver detalles">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="index.php?url=editar_campamento&id=<?= $camp['idactividad'] ?>"
                                                        class="btn btn-outline-primary" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                            </div>
                            <h5 class="text-muted mb-3">No hay campamentos registrados</h5>
                            <p class="text-muted mb-4">Comienza creando tu primer campamento</p>
                            <a href="index.php?url=nuevo_campamento" class="btn btn-primary btn-lg">
                                <i class="bi bi-plus-circle me-2"></i>Crear Primer Campamento
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Animaciones y efectos hover */
    .hover-lift {
        transition: all 0.3s ease;
    }

    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
    }

    .hover-shadow:hover {
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2) !important;
    }

    /* Animación para los números */
    .card-body h2 {
        animation: fadeInUp 0.6s ease;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Mejorar tabla */
    .table tbody tr {
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: #f8f9fa !important;
        transform: scale(1.01);
    }

    /* Botones de acción rápida */
    .btn {
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
    }
</style>