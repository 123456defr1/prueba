<?php
// La variable $usuario debe venir de header.php, pero por seguridad la obtenemos de sesión
if (!isset($usuario)) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $usuario = $_SESSION['usuario'] ?? null;
}

include_once(__DIR__ . "/../../controladores/controlador_campamento.php");
include_once(__DIR__ . "/../../controladores/controlador_documentos.php");
include_once(__DIR__ . "/../../controladores/controlador_Evento.php");

// Obtener estadísticas
$controladorCampamento = new controlador_campamento();
$controladorDocumento = new controlador_documentos();
$controladorEvento = new controlador_Evento();

// Campamentos nacionales (todos sin filtro de distrito específico)
$campamentos = $controladorCampamento->listarCampamentos(['iddistrito' => null]);
$total_campamentos = count($campamentos ?? []);

// Documentos
$documentos = $controladorDocumento->listarDocumentos();
$total_documentos = count($documentos ?? []);

// Eventos
$eventos = $controladorEvento->listarEventos();
$total_eventos = count($eventos ?? []);

// Mensajes (temporalmente deshabilitado hasta que exista la tabla)
$total_mensajes = 0;


?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-0 fw-bold">Dashboard Nacional</h2>
        <p class="text-muted">Bienvenido al panel de gestión nacional</p>
    </div>
</div>

<!-- Tarjetas de Estadísticas -->
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-tree text-primary fs-2"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">Campamentos</h6>
                        <h2 class="mb-0 fw-bold"><?= $total_campamentos ?></h2>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="campamentos.php" class="btn btn-sm btn-outline-primary">Ver todos <i
                            class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-file-earmark-text text-success fs-2"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">Documentos</h6>
                        <h2 class="mb-0 fw-bold"><?= $total_documentos ?></h2>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="documentos.php" class="btn btn-sm btn-outline-success">Gestionar <i
                            class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-info bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-calendar-event text-info fs-2"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">Eventos</h6>
                        <h2 class="mb-0 fw-bold"><?= $total_eventos ?></h2>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="eventos.php" class="btn btn-sm btn-outline-info">Ver eventos <i
                            class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-envelope text-warning fs-2"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1">Mensajes</h6>
                        <h2 class="mb-0 fw-bold"><?= $total_mensajes ?></h2>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="mensajes_enviados.php" class="btn btn-sm btn-outline-warning">Ver enviados <i
                            class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Campamentos Recientes -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Campamentos Recientes</h5>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($campamentos)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nombre</th>
                                    <th>Tipo</th>
                                    <th>Departamento</th>
                                    <th>Fechas</th>
                                    <th>Costo</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $campamentos_recientes = array_slice($campamentos, 0, 5);
                                foreach ($campamentos_recientes as $camp):
                                    ?>
                                    <tr>
                                        <td class="fw-bold"><?= htmlspecialchars($camp['nombre']) ?></td>
                                        <td>
                                            <span class="badge bg-secondary"><?= htmlspecialchars($camp['tipo']) ?></span>
                                        </td>
                                        <td><?= htmlspecialchars($camp['nombre_departamento'] ?? 'N/A') ?></td>
                                        <td>
                                            <small>
                                                <?= date('d/m/Y', strtotime($camp['fecha_inicio'])) ?> -
                                                <?= date('d/m/Y', strtotime($camp['fecha_fin'])) ?>
                                            </small>
                                        </td>
                                        <td>$<?= number_format($camp['costo'], 2) ?></td>
                                        <td>
                                            <?php
                                            $badge_class = $camp['estado'] == 'activo' ? 'bg-success' :
                                                ($camp['estado'] == 'cerrado' ? 'bg-danger' : 'bg-warning');
                                            ?>
                                            <span class="badge <?= $badge_class ?>"><?= ucfirst($camp['estado']) ?></span>
                                        </td>
                                        <td>
                                            <a href="editar_campamento.php?id=<?= $camp['idactividad'] ?>"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3">No hay campamentos registrados</p>
                        <a href="crear_campamento.php" class="btn btn-primary">Crear Campamento</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Eventos Próximos -->
<div class="row">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Eventos Próximos</h5>
            </div>
            <div class="card-body">
                <?php
                $eventos_proximos = array_filter($eventos ?? [], function ($e) {
                    return strtotime($e['fecha']) >= time();
                });
                $eventos_proximos = array_slice($eventos_proximos, 0, 5);
                ?>

                <?php if (!empty($eventos_proximos)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($eventos_proximos as $evento): ?>
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0">
                                        <div class="bg-info bg-opacity-10 rounded p-2">
                                            <i class="bi bi-calendar-event text-info"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1"><?= htmlspecialchars($evento['titulo']) ?></h6>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar3"></i> <?= date('d/m/Y', strtotime($evento['fecha'])) ?>
                                            <?php if ($evento['hora']): ?>
                                                · <i class="bi bi-clock"></i> <?= date('H:i', strtotime($evento['hora'])) ?>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center py-3 mb-0">No hay eventos próximos</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Acciones Rápidas</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="campamentos.php" class="btn btn-outline-primary text-start">
                        <i class="bi bi-tree me-2"></i> Gestionar Campamentos
                    </a>
                    <a href="eventos.php" class="btn btn-outline-info text-start">
                        <i class="bi bi-calendar-event me-2"></i> Gestionar Eventos
                    </a>
                    <a href="index.php?url=reportes_inscripciones" class="btn btn-outline-success text-start">
                        <i class="bi bi-graph-up-arrow me-2"></i> Ver Reportes
                    </a>
                    <a href="index.php?url=codigos_pago" class="btn btn-outline-warning text-start">
                        <i class="bi bi-qr-code me-2"></i> Códigos de Pago
                    </a>
                    <a href="documentos.php" class="btn btn-outline-secondary text-start">
                        <i class="bi bi-file-earmark-text me-2"></i> Gestionar Documentos
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>