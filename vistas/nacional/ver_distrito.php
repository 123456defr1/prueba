<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol nacional
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 1) {
    header("Location: ../../index.php");
    exit();
}

// Incluir helper de permisos y controladores
require_once(__DIR__ . '/includes/helper_permisos.php');
require_once(__DIR__ . '/../../controladores/controlador_distrito.php');
require_once(__DIR__ . '/../../controladores/controlador_inscripcion.php');

$controladorDistrito = new controlador_distrito();
$controladorInscripcion = new ControladorInscripcion();

// Obtener departamento del usuario nacional
$iddepartamento = obtenerDepartamentoUsuario();

// Obtener ID del distrito
$idDistrito = $_GET['id'] ?? null;

if (!$idDistrito) {
    header('Location: listar_distritos.php');
    exit();
}

// Obtener datos del distrito
$distrito = $controladorDistrito->obtenerPorId($idDistrito);

if (!$distrito) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Distrito no encontrado'];
    header('Location: listar_distritos.php');
    exit();
}

// Verificar que el usuario tiene acceso a este distrito (mismo departamento)
if (!esUsuarioAdmin() && ($distrito['iddepartamento'] ?? null) != $iddepartamento) {
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'No tienes acceso a este distrito. Solo puedes ver distritos de tu departamento.'];
    header('Location: listar_distritos.php');
    exit();
}


// Obtener inscripciones del distrito usando controlador
$resultadoInscripciones = $controladorInscripcion->obtenerInscripcionesPorDistrito($idDistrito);
$inscripciones = $resultadoInscripciones['inscripciones'] ?? [];


// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="listar_distritos.php">Distritos</a></li>
                    <li class="breadcrumb-item active">Ver Distrito</li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="fw-bold mb-0">
                    <i class="bi bi-geo-alt-fill me-2 text-info"></i>
                    <?= htmlspecialchars($distrito['nombre']) ?>
                </h1>
                <div class="btn-group">
                    <a href="editar_distrito.php?id=<?= $idDistrito ?>" class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>Editar
                    </a>
                    <a href="asignar_responsable_distrito.php?id=<?= $idDistrito ?>" class="btn btn-success">
                        <i class="bi bi-person-plus me-2"></i>Asignar Responsable
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Información General -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-3">Información General</h6>
                    <div class="mb-3">
                        <small class="text-muted">Departamento</small>
                        <p class="mb-0 fw-bold">
                            <?= htmlspecialchars($distrito['departamento_nombre']) ?>
                        </p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">ID Distrito</small>
                        <p class="mb-0 fw-bold">
                            <?= $distrito['iddistrito'] ?>
                        </p>
                    </div>
                    <div>
                        <small class="text-muted">Responsable</small>
                        <p class="mb-0 fw-bold">
                            <?= $distrito['responsable_idusuario'] ? 'Usuario #' . $distrito['responsable_idusuario'] : 'Sin asignar' ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 bg-primary text-white">
                <div class="card-body text-center">
                    <i class="bi bi-people-fill" style="font-size: 3rem; opacity: 0.5;"></i>
                    <h2 class="fw-bold mt-2">
                        <?= $distrito['total_personas'] ?? 0 ?>
                    </h2>
                    <p class="mb-0">Total de Personas</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 bg-success text-white">
                <div class="card-body text-center">
                    <i class="bi bi-person-check-fill" style="font-size: 3rem; opacity: 0.5;"></i>
                    <h2 class="fw-bold mt-2">
                        <?= $distrito['total_usuarios'] ?? 0 ?>
                    </h2>
                    <p class="mb-0">Usuarios Activos</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Inscripciones Recientes -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Inscripciones del Distrito</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($inscripciones)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha</th>
                                <th>Participante</th>
                                <th>Campamento</th>
                                <th>Estado</th>
                                <th>Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($inscripciones, 0, 10) as $insc): ?>
                                <tr>
                                    <td>
                                        <?= date('d/m/Y', strtotime($insc['fecha_inscripcion'])) ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($insc['nombre_persona'] ?? 'N/A') ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($insc['nombre_campamento'] ?? 'N/A') ?>
                                    </td>
                                    <td>
                                        <?php
                                        $estadoPago = $insc['estado_pago'] ?? 'pendiente';
                                        switch ($estadoPago) {
                                            case 'completado':
                                                $badge = 'success';
                                                break;
                                            case 'pendiente':
                                                $badge = 'warning';
                                                break;
                                            case 'aprobado':
                                                $badge = 'info';
                                                break;
                                            default:
                                                $badge = 'secondary';
                                                break;
                                        }
                                        ?>
                                        <span class="badge bg-<?= $badge ?>">
                                            <?= ucfirst($estadoPago) ?>
                                        </span>
                                    </td>
                                    <td class="fw-bold">$
                                        <?= number_format($insc['monto_pagado'] ?? 0, 2) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (count($inscripciones) > 10): ?>
                    <div class="text-center mt-3">
                        <a href="reportes_inscripciones.php?distrito=<?= $idDistrito ?>" class="btn btn-outline-primary btn-sm">
                            Ver todas las inscripciones (
                            <?= count($inscripciones) ?>)
                        </a>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-center text-muted py-4">
                    <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                    <p class="mt-2">No hay inscripciones registradas para este distrito</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php // footer.php incluido por index.php ?>