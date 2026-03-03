<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../controladores/Controlador_Mapa.php';

$controlador = new Controlador_Mapa();
$ubicaciones = $controlador->listar();
$stats = $controlador->obtenerEstadisticas();

// Obtener mensaje de sesión
$mensaje_exito = $_SESSION['mensaje_exito'] ?? null;
$mensaje_error = $_SESSION['mensaje_error'] ?? null;
unset($_SESSION['mensaje_exito'], $_SESSION['mensaje_error']);


?>

<style>
    .map-admin-container {
        max-width: 1600px;
        margin: 0 auto;
    }

    /* Alert Messages */
    .alert {
        padding: 16px 20px;
        border-radius: 12px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 500;
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border-left: 4px solid #10b981;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border-left: 4px solid #ef4444;
    }

    /* Stats Cards */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }

    .stat-box {
        background: white;
        padding: 24px;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        border-left: 4px solid #741d2d;
    }

    .stat-box h3 {
        font-size: 2rem;
        font-weight: 700;
        color: #741d2d;
        margin-bottom: 8px;
    }

    .stat-box p {
        color: #6b7280;
        margin: 0;
        font-size: 0.938rem;
    }

    /* Table Container */
    .table-container {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .table-header {
        padding: 24px;
        background: linear-gradient(135deg, #741d2d 0%, #5a1623 100%);
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .table-header h2 {
        margin: 0;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .search-box {
        position: relative;
        max-width: 300px;
    }

    .search-box input {
        padding: 10px 16px 10px 40px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.1);
        color: white;
        width: 100%;
        transition: all 0.3s ease;
    }

    .search-box input::placeholder {
        color: rgba(255, 255, 255, 0.6);
    }

    .search-box input:focus {
        outline: none;
        background: rgba(255, 255, 255, 0.2);
        border-color: #fbbf24;
    }

    .search-box i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.8);
    }

    .btn-primary {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        color: #1f2937;
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(251, 191, 36, 0.4);
        color: #1f2937;
    }

    /* Table */
    .locations-table {
        width: 100%;
        border-collapse: collapse;
    }

    .locations-table thead {
        background: #f9fafb;
    }

    .locations-table th {
        padding: 16px;
        text-align: left;
        font-weight: 600;
        color: #374151;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 2px solid #e5e7eb;
    }

    .locations-table td {
        padding: 16px;
        border-bottom: 1px solid #f3f4f6;
        color: #1f2937;
    }

    .locations-table tbody tr {
        transition: background 0.2s ease;
    }

    .locations-table tbody tr:hover {
        background: #f9fafb;
    }

    .badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.813rem;
        font-weight: 600;
    }

    .badge-blue {
        background: #dbeafe;
        color: #1e40af;
    }

    .badge-green {
        background: #d1fae5;
        color: #065f46;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-sm {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.875rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
        font-weight: 500;
    }

    .btn-edit {
        background: #fef3c7;
        color: #92400e;
    }

    .btn-edit:hover {
        background: #fde68a;
        color: #78350f;
    }

    .btn-delete {
        background: #fee2e2;
        color: #991b1b;
    }

    .btn-delete:hover {
        background: #fecaca;
        color: #7f1d1d;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6b7280;
    }

    .empty-state i {
        font-size: 4rem;
        color: #d1d5db;
        margin-bottom: 16px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .table-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .search-box {
            max-width: 100%;
        }

        .locations-table {
            font-size: 0.875rem;
        }

        .locations-table th,
        .locations-table td {
            padding: 12px 8px;
        }
    }
</style>

<div class="map-admin-container">
    <!-- Page Header -->
    <div class="mb-4">
        <h1 class="h2 fw-bold mb-2">
            <i class="bi bi-geo-alt-fill text-primary"></i> Gestión de Ubicaciones del Mapa
        </h1>
        <p class="text-muted mb-0">Administra las ubicaciones de las iglesias que se muestran en el mapa interactivo</p>
    </div>

    <!-- Mensajes -->
    <?php if ($mensaje_exito): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <?php echo htmlspecialchars($mensaje_exito); ?>
        </div>
    <?php endif; ?>

    <?php if ($mensaje_error): ?>
        <div class="alert alert-error">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <?php echo htmlspecialchars($mensaje_error); ?>
        </div>
    <?php endif; ?>

    <!-- Statistics -->
    <div class="stats-row">
        <div class="stat-box">
            <h3>
                <?php echo $stats['total']; ?>
            </h3>
            <p>Total de Ubicaciones</p>
        </div>
        <div class="stat-box">
            <h3>
                <?php echo count($stats['por_departamento']); ?>
            </h3>
            <p>Departamentos</p>
        </div>
        <div class="stat-box">
            <h3>
                <?php echo count($stats['por_distrito']); ?>
            </h3>
            <p>Distritos</p>
        </div>
    </div>

    <!-- Table -->
    <div class="table-container">
        <div class="table-header">
            <h2><i class="bi bi-list-ul"></i> Listado de Ubicaciones</h2>
            <div style="display: flex; gap: 12px; align-items: center;">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="searchInput" placeholder="Buscar ubicación...">
                </div>
                <button onclick="sincronizarBaseDatos()" class="btn-primary" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                    <i class="bi bi-arrow-repeat"></i> Sincronizar BD
                </button>
                <a href="index.php?url=agregar_ubicacion" class="btn-primary">
                    <i class="bi bi-plus-circle-fill"></i> Agregar Ubicación
                </a>
            </div>
        </div>

        <?php if (empty($ubicaciones)): ?>
            <div class="empty-state">
                <i class="bi bi-geo-alt"></i>
                <h3>No hay ubicaciones registradas</h3>
                <p>Comienza agregando tu primera ubicación en el mapa</p>
                <a href="index.php?url=agregar_ubicacion" class="btn-primary mt-3">
                    <i class="bi bi-plus-circle-fill"></i> Agregar Primera Ubicación
                </a>
            </div>
        <?php else: ?>
            <table class="locations-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Departamento</th>
                        <th>Distrito</th>
                        <th>Coordenadas</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php foreach ($ubicaciones as $ubicacion): ?>
                        <tr>
                            <td><strong>#
                                    <?php echo $ubicacion['id']; ?>
                                </strong></td>
                            <td><strong>
                                    <?php echo htmlspecialchars($ubicacion['nombre']); ?>
                                </strong></td>
                            <td>
                                <?php echo htmlspecialchars($ubicacion['direccion'] ?: '-'); ?>
                            </td>
                            <td><span class="badge badge-blue">
                                    <?php echo htmlspecialchars($ubicacion['departamento']); ?>
                                </span></td>
                            <td><span class="badge badge-green">
                                    <?php echo htmlspecialchars($ubicacion['distrito']); ?>
                                </span></td>
                            <td>
                                <small>
                                    <?php echo number_format($ubicacion['lat'], 6); ?>,
                                    <?php echo number_format($ubicacion['lng'], 6); ?>
                                </small>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="index.php?url=editar_ubicacion&id=<?php echo $ubicacion['id']; ?>"
                                        class="btn-sm btn-edit">
                                        <i class="bi bi-pencil-fill"></i> Editar
                                    </a>
                                    <button
                                        onclick="confirmarEliminar(<?php echo $ubicacion['id']; ?>, '<?php echo htmlspecialchars(addslashes($ubicacion['nombre'])); ?>')"
                                        class="btn-sm btn-delete">
                                        <i class="bi bi-trash-fill"></i> Eliminar
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<script>
    // Búsqueda en tiempo real
    document.getElementById('searchInput')?.addEventListener('input', function (e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('#tableBody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

    // Confirmar eliminación
    function confirmarEliminar(id, nombre) {
        if (confirm(`¿Estás seguro de eliminar la ubicación "${nombre}"?\n\nEsta acción no se puede deshacer.`)) {
            window.location.href = `index.php?url=eliminar_ubicacion&id=${id}`;
        }
    }

    function sincronizarBaseDatos() {
        if (!confirm('¿Estás seguro de que deseas sincronizar la base de datos con el archivo JSON? ¡Esto sobrescribirá los datos actuales en la base de datos!')) {
            return;
        }

        // Mostrar alerta de carga
        const alertContainer = document.querySelector('.map-admin-container');
        const loadingAlert = document.createElement('div');
        loadingAlert.className = 'alert alert-error';
        loadingAlert.style.background = '#fef3c7';
        loadingAlert.style.color = '#92400e';
        loadingAlert.style.borderLeft = '4px solid #f59e0b';
        loadingAlert.innerHTML = '<i class="bi bi-hourglass-split"></i> ⏳ Sincronizando datos... por favor espere.';
        
        // Insertar después del título
        const header = document.querySelector('.mb-4');
        header.parentNode.insertBefore(loadingAlert, header.nextSibling);

        fetch('../../api/localidades.php?action=sincronizar')
            .then(response => response.json())
            .then(data => {
                loadingAlert.remove();
                if (data.success) {
                    alert('✅ ' + data.message);
                    location.reload();
                } else {
                    alert('❌ Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                loadingAlert.remove();
                alert('❌ Error al conectar con el servidor');
            });
    }

    // Auto-hide alerts después de 5 segundos
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.3s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        });
    }, 5000);
</script>