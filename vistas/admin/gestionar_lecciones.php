<?php
include_once(__DIR__ . "/../../controladores/controlador_leccion_admin.php");

// El controlador de usuario ya está incluido por index.php
// La verificación de sesión y rol también se maneja en index.php

$controlador = new ControladorLeccionAdmin();
$categorias = $controlador->listarLecciones();

// Manejo de acciones
$mensaje = '';
$tipoMensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'eliminar' && isset($_POST['categoria_id']) && isset($_POST['numero'])) {
        $resultado = $controlador->eliminarLeccion($_POST['categoria_id'], $_POST['numero']);
        if ($resultado) {
            $mensaje = "Lección eliminada exitosamente";
            $tipoMensaje = "success";
            // Recargar datos
            $categorias = $controlador->listarLecciones();
        } else {
            $mensaje = "Error al eliminar la lección";
            $tipoMensaje = "danger";
        }
    }
}
?>

<style>
    /* Estilos específicos para esta página */
    .page-header-lecciones {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        color: white;
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(116, 29, 45, 0.3);
    }

    .categoria-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        border-top: 4px solid var(--accent-gold);
    }

    .categoria-title {
        color: var(--primary-color);
        font-weight: 700;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .badge-disponible {
        background: #10b981;
    }

    .badge-proximamente {
        background: var(--accent-gold);
        color: #1f2937;
    }

    .table-hover tbody tr:hover {
        background-color: #fef3c7;
    }

    .action-buttons {
        display: flex;
        gap: 5px;
    }
</style>

<div class="container-fluid">
    <!-- Header -->
    <div class="page-header-lecciones">
        <h1><i class="bi bi-book-half"></i> Gestionar Lecciones de Doctrina</h1>
        <p class="mb-0">Administración del contenido de lecciones en JSON</p>
    </div>

    <!-- Mensajes -->
    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipoMensaje ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($mensaje) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Categorías y Lecciones -->
    <?php foreach ($categorias as $categoria): ?>
        <div class="categoria-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="categoria-title">
                    <i class="bi bi-<?= htmlspecialchars($categoria['icono']) ?>"></i>
                    <?= htmlspecialchars($categoria['nombre']) ?>
                </h2>
                <a href="index.php?url=editor_leccion&categoria=<?= urlencode($categoria['id']) ?>"
                    class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Nueva Lección
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th width="80">Nº</th>
                            <th>Título</th>
                            <th>Descripción</th>
                            <th width="120">Estado</th>
                            <th width="150">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($categoria['lecciones'])): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No hay lecciones en esta categoría
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($categoria['lecciones'] as $leccion): ?>
                                <tr>
                                    <td>
                                        <strong>
                                            <?= $leccion['numero'] ?>
                                        </strong>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($leccion['titulo']) ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($leccion['descripcion']) ?>
                                    </td>
                                    <td>
                                        <?php if ($leccion['disponible']): ?>
                                            <span class="badge badge-disponible">
                                                <i class="bi bi-check-circle"></i> Disponible
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-proximamente">
                                                <i class="bi bi-clock"></i> Próximamente
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="index.php?url=editor_leccion&categoria=<?= urlencode($categoria['id']) ?>&numero=<?= $leccion['numero'] ?>"
                                                class="btn btn-sm btn-warning" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="<?= BASE_URL ?>vistas/usuario_registrado/leccion.php?categoria=<?= urlencode($categoria['id']) ?>&numero=<?= $leccion['numero'] ?>"
                                                class="btn btn-sm btn-info" target="_blank" title="Ver">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger"
                                                onclick="confirmarEliminar('<?= htmlspecialchars($categoria['id']) ?>', <?= $leccion['numero'] ?>, '<?= htmlspecialchars($leccion['titulo']) ?>')"
                                                title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Modal de confirmación -->
<div class="modal fade" id="modalEliminar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirmar Eliminación</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas eliminar la lección <strong id="leccionTitulo"></strong>?</p>
                <p class="text-danger"><i class="bi bi-exclamation-triangle"></i> Esta acción no se puede deshacer.
                </p>
            </div>
            <div class="modal-footer">
                <form method="POST" id="formEliminar">
                    <input type="hidden" name="action" value="eliminar">
                    <input type="hidden" name="categoria_id" id="categoriaId">
                    <input type="hidden" name="numero" id="leccionNumero">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmarEliminar(categoriaId, numero, titulo) {
        document.getElementById('categoriaId').value = categoriaId;
        document.getElementById('leccionNumero').value = numero;
        document.getElementById('leccionTitulo').textContent = titulo;

        const modal = new bootstrap.Modal(document.getElementById('modalEliminar'));
        modal.show();
    }
</script>