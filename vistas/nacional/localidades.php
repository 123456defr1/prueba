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

require_once(__DIR__ . '/../../controladores/controlador_localidad.php');

$controladorLocalidad = new controlador_localidad();
$localidades = $controladorLocalidad->obtenerLocalidades();

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-geo-alt me-2 text-success"></i>Localidades
            </h1>
            <p class="text-muted">Gestión de localidades y ubicaciones</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Lista de Localidades</h5>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($localidades)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Tipo</th>
                                <th>Ubicación</th>
                                <th>Capacidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($localidades as $loc): ?>
                                <tr>
                                    <td><?= $loc['id'] ?></td>
                                    <td class="fw-bold"><?= htmlspecialchars($loc['nombre']) ?></td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= ucfirst($loc['tipo'] ?? 'General') ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($loc['ubicacion'] ?? 'N/A') ?></td>
                                    <td><?= $loc['capacidad'] ?? '-' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-geo-alt" style="font-size: 3rem;"></i>
                    <p class="mt-3">No hay localidades registradas</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>