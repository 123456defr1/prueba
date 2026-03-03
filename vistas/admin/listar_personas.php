<?php
include_once(__DIR__ . "/../../controladores/controladorpersona.php");

$controlador = new controlador_persona();
$personas = $controlador->listarPersonasDetalladas();

?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h2>Listado de Personas</h2>
            <a href="index.php?url=agregar_persona" class="btn btn-success mb-3">
                <i class="bi bi-plus-circle"></i> Agregar Persona
            </a>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Fecha Nacimiento</th>
                        <th>Género</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>DUI</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($personas as $persona): ?>
                <tr>
                    <td><?= $persona['idpersona'] ?></td>
                    <td><?= htmlspecialchars($persona['nombre']) ?></td>
                    <td><?= $persona['fecha_nacimiento'] ? date('d/m/Y', strtotime($persona['fecha_nacimiento'])) : '-' ?></td>
                    <td><?= htmlspecialchars($persona['genero'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($persona['telefono'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($persona['email'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($persona['dui'] ?? '-') ?></td>
                    <td>
                        <a href="index.php?url=editar_persona&id=<?= $persona['idpersona'] ?>" class="btn btn-sm btn-primary">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>  