<?php

include_once(__DIR__ . "/../../controladores/controladorusuario.php");
$usuarioSesion = verificarSesion();
verificarRol(['4']);

$controlador = new ControladorUsuario();

$mensaje = '';
$tipo_mensaje = '';

// Manejar eliminación
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $resultado = $controlador->eliminarUsuario($id);
    if ($resultado['status'] == 'success') {
        $mensaje = $resultado['message'];
        $tipo_mensaje = 'success';
    } else {
        $mensaje = 'Error: ' . $resultado['message'];
        $tipo_mensaje = 'danger';
    }
}

$usuarios = $controlador->listarUsuarios();
?>


    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
            --text-dark: #1f2937;
        }

        /* Header más compacto */
        .page-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            padding: 30px 0;
            margin-bottom: 30px;
            box-shadow: 0 2px 15px rgba(116, 29, 45, 0.2);
        }

        .page-title {
            color: white;
            font-weight: 700;
            font-size: 1.8rem;
            margin: 0;
        }

        /* Toolbar compacto */
        .toolbar {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .search-box {
            position: relative;
            flex: 1;
            min-width: 250px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 45px 12px 45px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }

        .btn-add {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            padding: 12px 25px;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(116, 29, 45, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(116, 29, 45, 0.4);
            color: white;
        }

        /* Tabla compacta y moderna */
        .table-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .users-table {
            width: 100%;
            border-collapse: collapse;
        }

        .users-table thead {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        }

        .users-table th {
            padding: 15px 20px;
            text-align: left;
            font-weight: 700;
            font-size: 0.85rem;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .users-table tbody tr {
            border-bottom: 1px solid #f3f4f6;
            transition: all 0.2s ease;
        }

        .users-table tbody tr:hover {
            background: #fef3c7;
        }

        .users-table td {
            padding: 16px 20px;
            font-size: 0.95rem;
            color: var(--text-dark);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar-small {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name-text {
            font-weight: 700;
            color: var(--text-dark);
        }

        .user-email-text {
            font-size: 0.85rem;
            color: #6b7280;
        }

        .badge-mini {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }

        .badge-admin {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-nacional {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-distrital {
            background: #fef3c7;
            color: #854d0e;
        }

        .badge-miembro {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-activo {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-inactivo {
            background: #fee2e2;
            color: #991b1b;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-icon {
            padding: 8px 12px;
            border-radius: 8px;
            border: none;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-edit {
            background: #3b82f6;
            color: white;
        }

        .btn-edit:hover {
            background: #2563eb;
            transform: translateY(-1px);
        }

        .btn-delete {
            background: #ef4444;
            color: white;
        }

        .btn-delete:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        .stats-mini {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-mini {
            background: white;
            padding: 15px 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .stat-mini-icon {
            font-size: 2rem;
        }

        .stat-mini-data .number {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .stat-mini-data .label {
            font-size: 0.8rem;
            color: #6b7280;
            font-weight: 600;
        }

        @media(max-width:768px) {
            .toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                width: 100%;
                min-width: auto;
            }

            .table-container {
                overflow-x: auto;
            }

            .users-table {
                min-width: 800px;
            }

            .stats-mini {
                flex-direction: column;
            }
        }
    </style>

    <div class="page-header">
        <div class="container">
            <h1 class="page-title"><i class="bi bi-people-fill"></i> Gestión de Usuarios</h1>
        </div>
    </div>

    <div class="container" style="max-width: 1400px;">
        <?php if ($mensaje): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert"
                style="border-radius:12px;">
                <i
                    class="bi bi-<?php echo $tipo_mensaje === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'; ?>"></i>
                <?php echo $mensaje; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Stats Mini -->
        <div class="stats-mini">
            <div class="stat-mini">
                <div class="stat-mini-icon">👥</div>
                <div class="stat-mini-data">
                    <div class="number"><?php echo count($usuarios); ?></div>
                    <div class="label">TOTAL</div>
                </div>
            </div>
            <div class="stat-mini">
                <div class="stat-mini-icon">✅</div>
                <div class="stat-mini-data">
                    <div class="number">
                        <?php echo count(array_filter($usuarios, fn($u) => $u['estado'] === 'activo')); ?>
                    </div>
                    <div class="label">ACTIVOS</div>
                </div>
            </div>
            <div class="stat-mini">
                <div class="stat-mini-icon">👑</div>
                <div class="stat-mini-data">
                    <div class="number"><?php echo count(array_filter($usuarios, fn($u) => $u['idrol'] == '4')); ?>
                    </div>
                    <div class="label">ADMINS</div>
                </div>
            </div>
        </div>

        <!-- Toolbar -->
        <div class="toolbar">
            <div class="search-box">
                <i class="bi bi-search search-icon"></i>
                <input type="text" id="searchInput" placeholder="Buscar por nombre, email o rol...">
            </div>
            <a href="index.php?url=agregar_usuario" class="btn-add">
                <i class="bi bi-person-plus-fill"></i> Nuevo Usuario
            </a>
        </div>

        <!-- Table -->
        <div class="table-container">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>USUARIO</th>
                        <th>ROL</th>
                        <th>ESTADO</th>
                        <th style="text-align:center;">ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php if (empty($usuarios)): ?>
                        <tr>
                            <td colspan="4" style="text-align:center; padding:40px;">
                                <i class="bi bi-inbox" style="font-size:3rem; color:#d1d5db;"></i>
                                <p style="margin-top:10px; color:#6b7280;">No hay usuarios registrados</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($usuarios as $usuario):
                            $roles = [
                                '1' => ['nombre' => 'Nacional', 'emoji' => '🌎', 'class' => 'badge-nacional'],
                                '2' => ['nombre' => 'Distrital', 'emoji' => '📍', 'class' => 'badge-distrital'],
                                '3' => ['nombre' => 'Miembro', 'emoji' => '👤', 'class' => 'badge-miembro'],
                                '4' => ['nombre' => 'Admin', 'emoji' => '👑', 'class' => 'badge-admin']
                            ];
                            $rol = $roles[$usuario['idrol']] ?? ['nombre' => 'Desconocido', 'emoji' => '❓', 'class' => ''];
                            $inicial = strtoupper(substr($usuario['nombre'], 0, 1));
                            ?>
                            <tr
                                data-search="<?php echo strtolower($usuario['nombre'] . ' ' . $usuario['email'] . ' ' . $rol['nombre']); ?>">
                                <td>
                                    <div class="user-info">
                                        <div class="user-avatar-small"><?php echo $inicial; ?></div>
                                        <div class="user-details">
                                            <span
                                                class="user-name-text"><?php echo htmlspecialchars($usuario['nombre']); ?></span>
                                            <span
                                                class="user-email-text"><?php echo htmlspecialchars($usuario['email']); ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-mini <?php echo $rol['class']; ?>">
                                        <?php echo $rol['emoji'] . ' ' . $rol['nombre']; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge-mini badge-<?php echo $usuario['estado']; ?>">
                                        <?php echo $usuario['estado'] === 'activo' ? '✅ Activo' : '❌ Inactivo'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons" style="justify-content:center;">
                                        <button class="btn-icon btn-edit"
                                            onclick="window.location.href='index.php?url=editar_usuario&idusuario=<?php echo $usuario['idusuario']; ?>'">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn-icon btn-delete"
                                            onclick="confirmarEliminacion(<?php echo $usuario['idusuario']; ?>, '<?php echo htmlspecialchars($usuario['nombre']); ?>')">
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

        <div id="noResults"
            style="display:none; text-align:center; padding:40px; background:white; border-radius:15px; margin-top:20px;">
            <i class="bi bi-search" style="font-size:3rem; color:#d1d5db;"></i>
            <h4 style="margin-top:15px;">No se encontraron resultados</h4>
            <p style="color:#6b7280;">Intenta con otros términos de búsqueda</p>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('searchInput');
        const tableRows = document.querySelectorAll('tbody tr[data-search]');
        const noResults = document.getElementById('noResults');

        searchInput.addEventListener('input', function () {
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
            if (confirm(`¿Estás seguro de eliminar al usuario "${nombre}"?\n\nEsta acción no se puede deshacer.`)) {
                window.location.href = `index.php?url=lista_usuario&eliminar=${id}`;
            }
        }
    </script>