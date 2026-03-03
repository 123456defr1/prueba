<?php
// Incluir controladores necesarios
require_once '../../controladores/ControladorNotificacionMensaje.php';

// Verificar si el usuario está autenticado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ' . BASE_URL . 'vistas/distrital/login.php');
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
$mostrar = isset($_GET['mostrar']) ? $_GET['mostrar'] : 'no-leidas'; // 'todas' o 'no-leidas'

// Obtener notificaciones
$notificaciones = obtenerNotificacionesNoLeidas($usuario_id, 20, ($pagina - 1) * 20, $mostrar === 'todas');
$totalNotificaciones = $notificaciones['total_no_leidas'] ?? 0;
$notificaciones = $notificaciones['data'] ?? [];

// Contar total de páginas
$porPagina = 20;
$totalPaginas = ceil(count($notificaciones) / $porPagina);
?>

<?php include 'header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>

        <!-- Contenido principal -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div
                class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Notificaciones</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <a href="?mostrar=no-leidas"
                            class="btn btn-sm btn-outline-secondary <?php echo $mostrar === 'no-leidas' ? 'active' : ''; ?>">
                            No leídas
                        </a>
                        <a href="?mostrar=todas"
                            class="btn btn-sm btn-outline-secondary <?php echo $mostrar === 'todas' ? 'active' : ''; ?>">
                            Todas
                        </a>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger" id="btnLimpiarNotificaciones">
                        <i class="fas fa-trash-alt"></i> Limpiar notificaciones leídas
                    </button>
                </div>
            </div>

            <!-- Lista de notificaciones -->
            <div class="list-group">
                <?php if (empty($notificaciones)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                        <h5>No hay notificaciones</h5>
                        <p class="text-muted">
                            <?php echo $mostrar === 'no-leidas' ?
                                'No tienes notificaciones sin leer.' :
                                'No hay notificaciones para mostrar.';
                            ?>
                        </p>
                    </div>
                <?php else: ?>
                    <?php foreach ($notificaciones as $notificacion):
                        $fecha = new DateTime($notificacion['fecha_envio']);
                        $hoy = new DateTime();
                        $diferencia = $hoy->diff($fecha);

                        if ($diferencia->days == 0) {
                            $fecha_formateada = 'Hoy a las ' . $fecha->format('H:i');
                        } elseif ($diferencia->days == 1) {
                            $fecha_formateada = 'Ayer a las ' . $fecha->format('H:i');
                        } else {
                            $fecha_formateada = $fecha->format('d/m/Y H:i');
                        }

                        $leida = $notificacion['leido'] == 1;
                        $claseNotificacion = $leida ? '' : 'bg-light';
                        $clasePunto = $leida ? 'd-none' : 'text-primary';
                        ?>
                        <a href="ver_conversacion.php?id=<?php echo $notificacion['idconversacion']; ?>"
                            class="list-group-item list-group-item-action py-3 <?php echo $claseNotificacion; ?>"
                            data-id="<?php echo $notificacion['idnotificacion']; ?>" data-leido="<?php echo $leida ? '1' : '0'; ?>>
                            <div class=" d-flex w-100 justify-content-between">
                            <h6 class="mb-1">
                                <span class="me-2 <?php echo $clasePunto; ?>">•</span>
                                <?php echo htmlspecialchars($notificacion['mensaje']); ?>
                            </h6>
                            <small class="text-muted"><?php echo $fecha_formateada; ?></small>
                    </div>
                    <p class="mb-1 text-muted">
                        <small>
                            <?php echo htmlspecialchars($notificacion['titulo_conversacion'] ?? 'Conversación'); ?>
                        </small>
                    </p>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
    </div>

    <!-- Paginación -->
    <?php if ($totalPaginas > 1): ?>
        <nav aria-label="Paginación de notificaciones" class="mt-3">
            <ul class="pagination justify-content-center">
                <?php if ($pagina > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?pagina=1<?php echo $mostrar ? '&mostrar=' . urlencode($mostrar) : ''; ?>">
                            &laquo; Primera
                        </a>
                    </li>
                    <li class="page-item">
                        <a class="page-link"
                            href="?pagina=<?php echo $pagina - 1; ?><?php echo $mostrar ? '&mostrar=' . urlencode($mostrar) : ''; ?>">
                            &lsaquo; Anterior
                        </a>
                    </li>
                <?php endif; ?>

                <?php
                $inicio = max(1, $pagina - 2);
                $fin = min($totalPaginas, $pagina + 2);

                if ($inicio > 1) {
                    echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }

                for ($i = $inicio; $i <= $fin; $i++):
                    ?>
                    <li class="page-item <?php echo $i == $pagina ? 'active' : ''; ?>">
                        <a class="page-link"
                            href="?pagina=<?php echo $i; ?><?php echo $mostrar ? '&mostrar=' . urlencode($mostrar) : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php
                endfor;

                if ($fin < $totalPaginas) {
                    echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }
                ?>

                <?php if ($pagina < $totalPaginas): ?>
                    <li class="page-item">
                        <a class="page-link"
                            href="?pagina=<?php echo $pagina + 1; ?><?php echo $mostrar ? '&mostrar=' . urlencode($mostrar) : ''; ?>">
                            Siguiente &rsaquo;
                        </a>
                    </li>
                    <li class="page-item">
                        <a class="page-link"
                            href="?pagina=<?php echo $totalPaginas; ?><?php echo $mostrar ? '&mostrar=' . urlencode($mostrar) : ''; ?>">
                            Última &raquo;
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    <?php endif; ?>
    </main>
</div>
</div>

<!-- Modal Confirmar Limpieza -->
<div class="modal fade" id="confirmarLimpiezaModal" tabindex="-1" aria-labelledby="confirmarLimpiezaModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmarLimpiezaModalLabel">Confirmar limpieza</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas marcar todas las notificaciones como leídas y eliminar las antiguas?</p>
                <p class="text-muted">Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirmarLimpieza">Sí, limpiar notificaciones</button>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<!-- Scripts específicos para esta vista -->
<script>
    // Marcar notificación como leída al hacer clic
    document.addEventListener('DOMContentLoaded', function () {
        // Configurar el modal de confirmación de limpieza
        const btnLimpiar = document.getElementById('btnLimpiarNotificaciones');
        const confirmarLimpiezaModal = new bootstrap.Modal(document.getElementById('confirmarLimpiezaModal'));

        if (btnLimpiar) {
            btnLimpiar.addEventListener('click', function () {
                confirmarLimpiezaModal.show();
            });
        }

        // Confirmar limpieza de notificaciones
        document.getElementById('confirmarLimpieza')?.addEventListener('click', function () {
            fetch('acciones/limpiar_notificaciones.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        location.reload();
                    } else {
                        alert('Error al limpiar notificaciones: ' + (data.message || 'Error desconocido'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error de conexión. Por favor, inténtalo de nuevo.');
                });
        });

        // Marcar notificación como leída al hacer clic
        document.querySelectorAll('.list-group-item-action[data-leido="0"]').forEach(item => {
            item.addEventListener('click', function (e) {
                const notificacionId = this.dataset.id;

                // No prevenir el comportamiento predeterminado para permitir la navegación
                // Solo marcamos como leída en segundo plano
                if (notificacionId) {
                    fetch('acciones/marcar_notificacion_leida.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ id: notificacionId })
                    });
                }
            });
        });
    });

    // Actualizar contador de notificaciones en tiempo real
    function actualizarContadorNotificaciones() {
        fetch('acciones/contar_notificaciones_no_leidas.php')
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const contador = document.getElementById('contador-notificaciones');
                    const contadorBadge = document.getElementById('contador-badge');

                    if (contador) contador.textContent = data.total;
                    if (contadorBadge) {
                        if (data.total > 0) {
                            contadorBadge.textContent = data.total;
                            contadorBadge.style.display = 'inline-block';
                        } else {
                            contadorBadge.style.display = 'none';
                        }
                    }
                }
            })
            .catch(error => console.error('Error al actualizar contador:', error));
    }

    // Actualizar cada minuto
    setInterval(actualizarContadorNotificaciones, 60000);

    // Actualizar al cargar la página
    actualizarContadorNotificaciones();
</script>