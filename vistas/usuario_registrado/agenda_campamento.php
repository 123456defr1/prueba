<?php
// Iniciar sesi&oacute;n
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticaci&oacute;n
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 3) {
    header("Location: ../../index.php");
    exit();
}

require_once(__DIR__ . '/../../controladores/controlador_agenda.php');

$controladorAgenda = new controlador_agenda();
$idCampamento = $_GET['campamento'] ?? null;

if (!$idCampamento) {
    header('Location: campamentos.php');
    exit();
}

$agenda = $controladorAgenda->obtenerAgendaPorCampamento($idCampamento);

include 'header.php';
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-calendar3 me-2 text-primary"></i>Agenda del Campamento
            </h1>
        </div>
    </div>

    <?php if (!empty($agenda)): ?>
        <div class="timeline">
            <?php foreach ($agenda as $act): ?>
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-auto">
                                <div class="bg-primary text-white rounded p-3 text-center" style="min-width: 100px;">
                                    <div class="fw-bold"><?= date('H:i', strtotime($act['fecha_hora'])) ?></div>
                                    <small><?= date('d/m/Y', strtotime($act['fecha_hora'])) ?></small>
                                </div>
                            </div>
                            <div class="col">
                                <h5 class="fw-bold"><?= htmlspecialchars($act['titulo']) ?></h5>
                                <?php if (!empty($act['descripcion'])): ?>
                                    <p class="text-muted"><?= htmlspecialchars($act['descripcion']) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($act['ubicacion'])): ?>
                                    <p class="mb-0"><i
                                            class="bi bi-geo-alt text-danger me-2"></i><?= htmlspecialchars($act['ubicacion']) ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">No hay actividades programadas</p>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>