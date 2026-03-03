<?php

include_once(__DIR__ . "/../../controladores/controlador_departamento.php");
include_once(__DIR__ . "/../../controladores/controladorusuario.php");

verificarSesion();
verificarRol(['4']);

$controlador = new controlador_departamento();

$mensaje = '';
$tipo_mensaje = '';

if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $resultado = $controlador->eliminar($id);
    if ($resultado['success']) {
        $mensaje = $resultado['message'];
        $tipo_mensaje = 'success';
    } else {
        $mensaje = $resultado['message'];
        $tipo_mensaje = 'danger';
    }
}

$departamentos = $controlador->listarDepartamentos();
?>


    <style>
        /* Reusing styles from lista_usuario.php via global CSS or inline fallback */
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
             --accent-gold: #fbbf24;
        }
        .page-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            padding: 30px 0;
            margin-bottom: 30px;
            box-shadow: 0 2px 15px rgba(116, 29, 45, 0.2);
            color: white;
        }
        .page-title { margin: 0; color: white; font-weight:700;}
        .toolbar {
            background: white; padding: 20px; border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08); margin-bottom: 25px;
            display: flex; justify-content: space-between; align-items: center; gap: 15px;
        }
        .search-box { position: relative; flex: 1; max-width: 400px; }
        .search-box input { width: 100%; padding: 10px 40px; border: 2px solid #e5e7eb; border-radius: 10px; }
        .search-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #9ca3af; }
        .btn-add {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-weight: 600;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-add:hover { color:white; transform: translateY(-2px); }
        .table-container { background: white; border-radius: 15px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08); overflow: hidden; }
        .users-table { width: 100%; border-collapse: collapse; }
        .users-table th { background: linear-gradient(135deg, var(--primary-color), var(--primary-light)); color: white; padding: 15px 20px; text-align: left; }
        .users-table td { padding: 15px 20px; border-bottom: 1px solid #f3f4f6; }
        .badge-mini { padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; }
        .badge-nacional { background: #dbeafe; color: #1e40af; }
        .action-buttons { display: flex; gap: 8px; }
        .btn-icon { padding: 6px 10px; border-radius: 6px; border: none; cursor: pointer; color: white; }
        .btn-edit { background: #3b82f6; } .btn-delete { background: #ef4444; }
    </style>

    <div class="page-header">
        <div class="container">
            <h1 class="page-title"><i class="bi bi-diagram-2-fill"></i> Gestión de Departamentos</h1>
        </div>
    </div>

    <div class="container" style="max-width: 1200px;">
        <?php if ($mensaje): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert" style="border-radius:12px;">
                <i class="bi bi-<?php echo $tipo_mensaje === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'; ?>"></i>
                <?php echo $mensaje; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="toolbar">
            <div class="search-box">
                <i class="bi bi-search search-icon"></i>
                <input type="text" id="searchInput" placeholder="Buscar departamento...">
            </div>
            <a href="index.php?url=agregar_departamento" class="btn-add">
                <i class="bi bi-plus-circle-fill"></i> Nuevo Departamento
            </a>
        </div>

        <div class="table-container">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>NOMBRE</th>
                        <th style="text-align:center;">ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php if (empty($departamentos)): ?>
                        <tr>
                            <td colspan="2" style="text-align:center; padding:40px;">
                                <i class="bi bi-diagram-2" style="font-size:3rem; color:#d1d5db;"></i>
                                <p style="margin-top:10px; color:#6b7280;">No hay departamentos registrados</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($departamentos as $depto): ?>
                            <tr data-search="<?php echo strtolower($depto['nombre']); ?>">
                                <td>
                                    <span class="user-name-text"><?php echo htmlspecialchars($depto['nombre']); ?></span>
                                </td>
                                <td>
                                    <div class="action-buttons" style="justify-content:center;">
                                        <button class="btn-icon btn-edit"
                                            onclick="window.location.href='index.php?url=editar_departamento&id=<?php echo $depto['iddepartamento']; ?>'">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn-icon btn-delete"
                                            onclick="confirmarEliminacion(<?php echo $depto['iddepartamento']; ?>, '<?php echo htmlspecialchars($depto['nombre']); ?>')">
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
        
         <div id="noResults" style="display:none; text-align:center; padding:40px; background:white; border-radius:15px; margin-top:20px;">
            <i class="bi bi-search" style="font-size:3rem; color:#d1d5db;"></i>
            <h4 style="margin-top:15px;">No se encontraron resultados</h4>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('searchInput');
        const tableRows = document.querySelectorAll('tbody tr[data-search]');
        const noResults = document.getElementById('noResults');

        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            let visibleCount = 0;

            tableRows.forEach(row => {
                const searchData = row.getAttribute('data-search');
                if (searchData.includes(searchTerm)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            noResults.style.display = visibleCount === 0 && searchTerm ? 'block' : 'none';
        });

        function confirmarEliminacion(id, nombre) {
            if (confirm(`¿Estás seguro de eliminar el departamento "${nombre}"?\n\nEsta acción no se puede deshacer.`)) {
                window.location.href = `index.php?url=gestionar_departamentos&eliminar=${id}`;
            }
        }
    </script>
