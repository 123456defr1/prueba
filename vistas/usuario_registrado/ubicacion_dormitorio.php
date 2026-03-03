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

require_once(__DIR__ . '/../../controladores/ControladorDormitorio.php');
require_once(__DIR__ . '/../../controladores/controlador_inscripcion.php');

$usuario = $_SESSION['usuario'];
$controladorDormitorio = new ControladorDormitorio();
$controladorInscripcion = new ControladorInscripcion();

$idCampamento = $_GET['campamento'] ?? null;

if (!$idCampamento) {
    $_SESSION['mensaje'] = ['tipo' => 'warning', 'texto' => 'Selecciona un campamento'];
    header('Location: mis_inscripciones.php');
    exit();
}

// Obtener mi asignaci&oacute;n de dormitorio
$miAsignacion = $controladorDormitorio->obtenerAsignacionUsuario($usuario['idusuario'], $idCampamento);

include 'header.php';
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="mis_inscripciones.php">Mis Inscripciones</a></li>
                    <li class="breadcrumb-item active">Mi Dormitorio</li>
                </ol>
            </nav>
            <h1 class="fw-bold mb-2">
                <i class="bi bi-house-door me-2 text-primary"></i>Mi Ubicaci&oacute;n de Dormitorio
            </h1>
        </div>
    </div>

    <?php if ($miAsignacion): ?>
        <div class="row g-4">
            <!-- Informaci&oacute;n del Dormitorio -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0"><i class="bi bi-door-open me-2"></i>Informaci&oacute;n del Dormitorio</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="small text-muted">Nombre del Dormitorio</label>
                                <h4 class="fw-bold text-primary"><?= htmlspecialchars($miAsignacion['nombre_dormitorio']) ?>
                                </h4>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted">Capacidad</label>
                                <h4 class="fw-bold"><?= $miAsignacion['capacidad'] ?? '-' ?> personas</h4>
                            </div>
                            <?php if (!empty($miAsignacion['ubicacion'])): ?>
                                <div class="col-12">
                                    <label class="small text-muted">Ubicaci&oacute;n</label>
                                    <p class="mb-0">
                                        <i class="bi bi-geo-alt text-danger me-2"></i>
                                        <?= htmlspecialchars($miAsignacion['ubicacion']) ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Compa&ntilde;eros de Cuarto -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0"><i class="bi bi-people me-2"></i>Compa&ntilde;eros de Cuarto</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($miAsignacion['companeros'])): ?>
                            <div class="list-group">
                                <?php foreach ($miAsignacion['companeros'] as $companero): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                                <i class="bi bi-person-fill text-primary fs-4"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0"><?= htmlspecialchars($companero['nombre']) ?></h6>
                                                <small
                                                    class="text-muted"><?= htmlspecialchars($companero['distrito'] ?? '') ?></small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted mb-0">A&uacute;n no hay m&aacute;s personas asignadas a este dormitorio</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Sidebar con Informaci&oacute;n -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm bg-light mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Informaci&oacute;n Importante</h6>
                        <ul class="small mb-0">
                            <li class="mb-2">Mant&eacute;n limpio tu espacio</li>
                            <li class="mb-2">Respeta el horario de silencio</li>
                            <li class="mb-2">Cuida las instalaciones</li>
                            <li>Reporta cualquier da&ntilde;o al coordinador</li>
                        </ul>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold">&iquest;Necesitas ayuda?</h6>
                    </div>
                    <div class="card-body">
                        <p class="small mb-2">Si tienes alg&uacute;n problema con tu asignaci&oacute;n de dormitorio, contacta al
                            coordinador del campamento.</p>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-house-door text-muted" style="font-size: 4rem;"></i>
                <h5 class="mt-3">A&uacute;n no tienes dormitorio asignado</h5>
                <p class="text-muted">Te notificaremos cuando se te asigne un dormitorio</p>
                <a href="mis_inscripciones.php" class="btn btn-primary">
                    <i class="bi bi-arrow-left me-2"></i>Volver a Mis Inscripciones
                </a>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>