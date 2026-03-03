<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header("Location: ../../index.php");
    exit();
}
$usuario = $_SESSION['usuario'];

require_once(__DIR__ . "/../../controladores/controlador_localidad.php");
$controladorLocalidad = new controlador_localidad();
$localidades = $controladorLocalidad->modelo->obtenerLocalidades();


?>

<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-geo-alt me-2 text-primary"></i>Localidades
            </h1>
            <p class="text-muted">Iglesias y congregaciones del distrito</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <?php if (!empty($localidades)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Nombre</th>
                                <th>Dirección</th>
                                <th>Departamento</th>
                                <th>Distrito</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($localidades as $localidad): ?>
                                <tr>
                                    <td class="fw-bold">
                                        <i class="bi bi-house-door text-primary me-2"></i>
                                        <?= htmlspecialchars($localidad['nombre_localidad']) ?>
                                    </td>
                                    <td><?= htmlspecialchars($localidad['direccion'] ?? 'No registrada') ?></td>
                                    <td><?= htmlspecialchars($localidad['nombre_departamento'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($localidad['nombre_distrito'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-map text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">No hay localidades registradas.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>