<?php
include_once(__DIR__ . "/../../config/database.php");
include_once(__DIR__ . "/../../controladores/controlador_campamento.php");
include_once(__DIR__ . "/../../controladores/controlador_agenda.php");
// include_once(__DIR__ . "/../../controladores/controlador_inscripcion.php"); // Uncomment when needed

$controladorCampamento = new controlador_campamento();
$controladorAgenda = new controlador_agenda();

$id = $_GET['id'] ?? 0;
$campamento = $controladorCampamento->obtenerCampamento($id);

// Depuración
// Obtener el itinerario
$itinerario = $controladorAgenda->obtenerAgenda($id);

if (!$campamento) {
    header("Location: index.php?url=lista_campamentos");
    exit();
}

// Obtener inscripciones (cuando el modelo exista)
$total_inscripciones = 0;
/*
try {
    $modeloInsc = new modelo_inscripcion();
    $inscripciones = $modeloInsc->obtenerInscripcionesPorCampamento($id);
    $total_inscripciones = count($inscripciones);
} catch (Exception $e) {
    // Si no existe el modelo, solo mostrar 0
}
*/
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard_admin">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php?url=lista_campamentos">Campamentos</a></li>
                    <li class="breadcrumb-item active">Detalles</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Información Principal -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-info text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="bi bi-tree me-2"></i><?= htmlspecialchars($campamento['nombre']) ?>
                        </h4>
                        <?php
                        $badge = $campamento['estado'] == 'activo' ? 'success' :
                            ($campamento['estado'] == 'cerrado' ? 'danger' : 'warning');
                        ?>
                        <span class="badge bg-<?= $badge ?> fs-6"><?= ucfirst($campamento['estado']) ?></span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-2">Tipo de Evento</h6>
                            <p class="mb-0">
                                <span class="badge bg-info fs-6"><?= ucfirst($campamento['tipo']) ?></span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-2">Costo</h6>
                            <h3 class="text-success mb-0">$<?= number_format($campamento['costo'], 2) ?></h3>
                        </div>
                    </div>

                    <?php if ($campamento['descripcion']): ?>
                        <hr>
                        <h6 class="text-muted mb-2">Descripción</h6>
                        <p class="mb-0"><?= nl2br(htmlspecialchars($campamento['descripcion'])) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Itinerario -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-calendar-week me-2"></i>Itinerario</h5>
                    <a href="index.php?url=agenda_campamento&id=<?= $id ?>" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil-square me-1"></i>Editar
                    </a>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($itinerario)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x" style="font-size: 3rem;"></i>
                            <p class="mt-3">No hay actividades programadas aún.</p>
                            <a href="index.php?url=agenda_campamento&id=<?= $id ?>" class="btn btn-primary mt-2">
                                <i class="bi bi-plus-lg me-1"></i>Agregar Actividades
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php
                            $dia_actual = '';
                            foreach ($itinerario as $item):
                                // Validar que dia sea numérico
                                $dia = is_numeric($item['dia']) ? (int)$item['dia'] : 1;
                                
                                // Calcular la fecha basándose en fecha_inicio + día
                                $fecha_calculada = date('Y-m-d', strtotime($campamento['fecha_inicio'] . ' +' . ($dia - 1) . ' days'));
                                $nueva_fecha = date('d/m/Y', strtotime($fecha_calculada));
                                
                                if ($dia_actual != $nueva_fecha):
                                    $dia_actual = $nueva_fecha;
                                    ?>
                                    <div class="list-group-item bg-light fw-bold">
                                        <i class="bi bi-calendar3 me-2"></i>Día <?= $dia ?> - <?= $dia_actual ?>
                                    </div>
                                <?php endif; ?>

                                <div class="list-group-item">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3 text-center" style="min-width: 100px;">
                                            <div class="fw-bold text-primary">
                                                <?= date('H:i', strtotime($item['hora_inicio'])) ?>
                                            </div>
                                            <?php if ($item['hora_fin']): ?>
                                                <div class="small text-muted"><?= date('H:i', strtotime($item['hora_fin'])) ?></div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between">
                                                <h6 class="mb-1 fw-bold"><?= htmlspecialchars($item['titulo']) ?></h6>
                                                <span class="badge bg-secondary"><?= ucfirst($item['tipo_actividad']) ?></span>
                                            </div>

                                            <div class="small">
                                                <?php if ($item['ubicacion']): ?>
                                                    <span class="text-muted me-3">
                                                        <i
                                                            class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($item['ubicacion']) ?>
                                                    </span>
                                                <?php endif; ?>

                                                <?php if ($item['nombre_responsable']): ?>
                                                    <span class="text-muted">
                                                        <i class="bi bi-person me-1"></i>
                                                        <?= htmlspecialchars($item['nombre_responsable'] . ' ' . ($item['apellido_responsable'] ?? '')) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>

                                            <?php if ($item['descripcion']): ?>
                                                <p class="mb-0 small text-muted mt-1">
                                                    <?= nl2br(htmlspecialchars($item['descripcion'])) ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Fechas y Ubicación -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-calendar-event me-2"></i>Fechas y Ubicación</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">Fecha Inicio</small>
                                <strong class="d-block">
                                    <i class="bi bi-calendar3 text-primary me-2"></i>
                                    <?= date('d/m/Y', strtotime($campamento['fecha_inicio'])) ?>
                                </strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">Fecha Fin</small>
                                <strong class="d-block">
                                    <i class="bi bi-calendar-check text-success me-2"></i>
                                    <?= date('d/m/Y', strtotime($campamento['fecha_fin'])) ?>
                                </strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">Límite Inscripción</small>
                                <strong class="d-block">
                                    <i class="bi bi-hourglass text-warning me-2"></i>
                                    <?= date('d/m/Y', strtotime($campamento['fecha_limite_inscripcion'])) ?>
                                </strong>
                            </div>
                        </div>
                        <?php if ($campamento['lugar']): ?>
                            <div class="col-12">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted d-block">Lugar</small>
                                    <strong class="d-block">
                                        <i class="bi bi-geo-alt text-danger me-2"></i>
                                        <?= htmlspecialchars($campamento['lugar']) ?>
                                    </strong>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Organización -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-building me-2"></i>Organización</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-2">Departamento</h6>
                            <p class="mb-3">
                                <strong><?= htmlspecialchars($campamento['nombre_departamento'] ?? 'N/A') ?></strong>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-2">Distrito</h6>
                            <p class="mb-3">
                                <?php if ($campamento['iddistrito']): ?>
                                    <strong><?= htmlspecialchars($campamento['nombre_distrito'] ?? 'N/A') ?></strong>
                                <?php else: ?>
                                    <span class="badge bg-primary">Nacional - Todos los distritos</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Estadísticas -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body text-center">
                    <i class="bi bi-people fs-1 text-primary mb-3 d-block"></i>
                    <h2 class="mb-1"><?= $total_inscripciones ?></h2>
                    <p class="text-muted mb-0">Inscripciones Totales</p>
                </div>
            </div>

            <!-- Información del Sistema -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Información del Sistema</h6>
                    <small class="d-block mb-2">
                        <strong>ID Campamento:</strong> #<?= $campamento['idactividad'] ?>
                    </small>
                    <small class="d-block mb-2">
                        <strong>Fecha Creación:</strong><br>
                        <?= isset($campamento['fecha_creacion']) ? date('d/m/Y H:i', strtotime($campamento['fecha_creacion'])) : 'N/A' ?>
                    </small>
                </div>
            </div>

            <!-- Acciones Rápidas -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body d-grid gap-2">
                    <a href="index.php?url=lista_campamentos" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Volver a Lista
                    </a>
                    <a href="index.php?url=editar_campamento&id=<?= $id ?>" class="btn btn-outline-primary">
                        <i class="bi bi-pencil me-2"></i>Editar Campamento
                    </a>
                    <a href="index.php?url=inscripciones_campamento&id=<?= $id ?>" class="btn btn-outline-info">
                        <i class="bi bi-people me-2"></i>Ver Inscripciones
                    </a>
                    <a href="index.php?url=subir_galeria&idactividad=<?= $id ?>" class="btn btn-outline-success">
                        <i class="bi bi-images me-2"></i>Galería Multimedia
                    </a>
                    <a href="<?= BASE_URL ?>vistas/galeria_campamento.php?idactividad=<?= $id ?>" class="btn btn-outline-dark" target="_blank">
                        <i class="bi bi-eye me-2"></i>Ver Galería Pública
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>