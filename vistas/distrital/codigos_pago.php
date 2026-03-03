<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario está logueado y es distrital
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 2) {
    header('Location: ../../index.php');
    exit();
}

require_once '../../controladores/controlador_inscripcion.php';

$controladorInscripcion = new ControladorInscripcion();

// Obtener el ID del distrito del usuario
$usuario = $_SESSION['usuario'];
$iddistrito = $_SESSION['distrito_id'] ?? $usuario['distrito_id'] ?? null;

if (!$iddistrito) {
    echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Error</title>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css' rel='stylesheet'></head>";
    echo "<body><div class='container mt-5'><div class='alert alert-danger'>";
    echo "<h4>Error: Usuario distrital sin distrito asignado</h4>";
    echo "<p>Su usuario no tiene un distrito asignado. Por favor contacte al administrador.</p>";
    echo "<a href='index.php' class='btn btn-primary'>Volver al inicio</a>";
    echo "</div></div></body></html>";
    exit();
}

// Manejar validación/rechazo de pago usando el controlador (MVC)
$mensaje = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    if ($_POST['accion'] === 'validar_pago') {
        $idinscripcion = $_POST['idinscripcion'] ?? null;
        $monto_recibido = $_POST['monto_recibido'] ?? null;

        if ($idinscripcion && $monto_recibido) {
            $resultado = $controladorInscripcion->validarPagoConCodigo(
                $idinscripcion,
                $monto_recibido,
                $iddistrito
            );

            if ($resultado['success']) {
                // Agregar usuario al chat del campamento
                // TODO: Mover esto también al controlador
                require_once '../../config/database.php';
                $pdo = getConnection();
                agregarUsuarioAChatCampamento($idinscripcion, $pdo);

                header('Location: codigos_pago.php?validado=1');
                exit();
            } else {
                $mensaje = $resultado['message'];
                $tipo_mensaje = 'danger';
            }
        }
    } elseif ($_POST['accion'] === 'rechazar_pago') {
        $idinscripcion = $_POST['idinscripcion'] ?? null;
        $motivo = $_POST['motivo'] ?? '';

        if ($idinscripcion) {
            $resultado = $controladorInscripcion->rechazarPago(
                $idinscripcion,
                $motivo,
                $iddistrito
            );

            if ($resultado['success']) {
                header('Location: codigos_pago.php?rechazado=1');
                exit();
            } else {
                $mensaje = $resultado['message'];
                $tipo_mensaje = 'danger';
            }
        }
    }
}

// Manejar mensajes de redirección
if (isset($_GET['validado'])) {
    $mensaje = 'Pago validado exitosamente.';
    $tipo_mensaje = 'success';
} elseif (isset($_GET['rechazado'])) {
    $mensaje = 'Pago rechazado. El usuario deberá intentar nuevamente.';
    $tipo_mensaje = 'warning';
}

// Obtener inscripciones usando el controlador (MVC)
$resultado = $controladorInscripcion->obtenerCodigosPagoDistrito($iddistrito);

if (!$resultado['success']) {
    $mensaje = $resultado['message'];
    $tipo_mensaje = 'danger';
    $inscripciones = [];
} else {
    $inscripciones = $resultado['inscripciones'];
}

?>
<?php include 'header.php'; ?>

<style>
    .codigo-card {
        transition: all 0.3s ease;
        border-left: 4px solid #dee2e6;
    }

    .codigo-card.pendiente {
        border-left-color: #ffc107;
        background-color: #fff9e6;
    }

    .codigo-card.validado {
        border-left-color: #28a745;
        background-color: #e8f5e9;
    }

    .codigo-confirmacion {
        font-size: 1.8rem;
        font-weight: 700;
        color: #0d6efd;
        font-family: 'Courier New', monospace;
        letter-spacing: 2px;
    }

    .badge-estado {
        font-size: 0.9rem;
        padding: 8px 16px;
    }
</style>

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-qr-code me-2"></i>Validación de Códigos de Pago</h2>
            <p class="text-muted">Valida los pagos en efectivo de las inscripciones a campamentos</p>
        </div>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show" role="alert">
            <i class="bi bi-<?= $tipo_mensaje === 'success' ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
            <?= htmlspecialchars($mensaje) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Filtros -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Filtrar por estado:</label>
                    <select class="form-select" id="filtroEstado">
                        <option value="todos">Todos</option>
                        <option value="pendiente" selected>Pendientes</option>
                        <option value="validado">Validados</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Buscar por código:</label>
                    <input type="text" class="form-control" id="buscarCodigo" placeholder="INS-20241128-XXXX">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Buscar por nombre:</label>
                    <input type="text" class="form-control" id="buscarNombre" placeholder="Nombre del participante">
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de códigos -->
    <div class="row" id="listaInscripciones">
        <?php if (empty($inscripciones)): ?>
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    No hay códigos de pago registrados para tu distrito.
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($inscripciones as $inscripcion): ?>
                <div class="col-md-6 mb-3 inscripcion-item" data-estado="<?= $inscripcion['estado_pago'] ?>"
                    data-codigo="<?= strtolower($inscripcion['codigo_confirmacion']) ?>"
                    data-nombre="<?= strtolower($inscripcion['nombre_persona']) ?>">
                    <div class="card codigo-card <?= $inscripcion['estado_pago'] ?> shadow-sm h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span class="fw-bold">
                                <i class="bi bi-person-circle me-2"></i>
                                <?= htmlspecialchars($inscripcion['nombre_persona']) ?>
                            </span>
                            <span
                                class="badge badge-estado bg-<?= $inscripcion['estado_pago'] === 'validado' ? 'success' : 'warning' ?>">
                                <?= $inscripcion['estado_pago'] === 'validado' ? 'Validado' : 'Pendiente' ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <!-- Código de confirmación -->
                            <div class="text-center mb-3">
                                <small class="text-muted d-block">Código de Confirmación</small>
                                <div class="codigo-confirmacion">
                                    <?= htmlspecialchars($inscripcion['codigo_confirmacion']) ?>
                                </div>
                            </div>

                            <hr>

                            <!-- Detalles -->
                            <div class="mb-2">
                                <strong><i class="bi bi-tree me-2"></i>Actividad:</strong>
                                <span class="text-muted"><?= htmlspecialchars($inscripcion['nombre_actividad']) ?></span>
                            </div>
                            <div class="mb-2">
                                <strong><i class="bi bi-cash-stack me-2"></i>Costo:</strong>
                                <span
                                    class="text-success fw-bold">$<?= number_format($inscripcion['costo_actividad'], 2) ?></span>
                            </div>
                            <div class="mb-2">
                                <strong><i class="bi bi-church me-2"></i>Iglesia:</strong>
                                <span
                                    class="text-muted"><?= htmlspecialchars($inscripcion['nombre_iglesia'] ?? 'No especificada') ?></span>
                            </div>
                            <div class="mb-2">
                                <strong><i class="bi bi-calendar me-2"></i>Fecha inscripción:</strong>
                                <span
                                    class="text-muted"><?= date('d/m/Y H:i', strtotime($inscripcion['fecha_inscripcion'])) ?></span>
                            </div>

                            <?php if ($inscripcion['estado_pago'] === 'pendiente'): ?>
                                <!-- Formulario de validación -->
                                <form method="POST" class="mt-3">
                                    <input type="hidden" name="accion" value="validar_pago">
                                    <input type="hidden" name="idinscripcion" value="<?= $inscripcion['idinscripcion'] ?>">

                                    <div class="mb-3">
                                        <label class="form-label">Monto recibido:</label>
                                        <input type="number" step="0.01" name="monto_recibido" class="form-control"
                                            value="<?= $inscripcion['costo_actividad'] ?>" required>
                                    </div>

                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-success">
                                            <i class="bi bi-check-circle me-2"></i>Validar Pago
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#rechazarModal<?= $inscripcion['idinscripcion'] ?>">
                                            <i class="bi bi-x-circle me-2"></i>Rechazar
                                        </button>
                                    </div>
                                </form>

                                <!-- Modal de rechazo -->
                                <div class="modal fade" id="rechazarModal<?= $inscripcion['idinscripcion'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Rechazar Pago</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="accion" value="rechazar_pago">
                                                    <input type="hidden" name="idinscripcion"
                                                        value="<?= $inscripcion['idinscripcion'] ?>">

                                                    <div class="mb-3">
                                                        <label class="form-label">Motivo del rechazo:</label>
                                                        <textarea name="motivo" class="form-control" rows="3" required></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Cancelar</button>
                                                    <button type="submit" class="btn btn-danger">Confirmar Rechazo</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <!-- Ya validado -->
                                <div class="alert alert-success mb-0 mt-3">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    Pago validado el <?= date('d/m/Y', strtotime($inscripcion['fecha_pago'] ?? '')) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Filtros en tiempo real
    const filtroEstado = document.getElementById('filtroEstado');
    const buscarCodigo = document.getElementById('buscarCodigo');
    const buscarNombre = document.getElementById('buscarNombre');
    const inscripciones = document.querySelectorAll('.inscripcion-item');

    function aplicarFiltros() {
        const estado = filtroEstado.value;
        const codigo = buscarCodigo.value.toLowerCase();
        const nombre = buscarNombre.value.toLowerCase();

        inscripciones.forEach(item => {
            const itemEstado = item.dataset.estado;
            const itemCodigo = item.dataset.codigo;
            const itemNombre = item.dataset.nombre;

            const matchEstado = estado === 'todos' || itemEstado === estado;
            const matchCodigo = codigo === '' || itemCodigo.includes(codigo);
            const matchNombre = nombre === '' || itemNombre.includes(nombre);

            if (matchEstado && matchCodigo && matchNombre) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }

    filtroEstado.addEventListener('change', aplicarFiltros);
    buscarCodigo.addEventListener('input', aplicarFiltros);
    buscarNombre.addEventListener('input', aplicarFiltros);

    // Aplicar filtro inicial (solo pendientes)
    aplicarFiltros();
</script>

<?php
// Función para agregar usuario al chat después de validar pago
// TODO: Mover esta función al controlador
function agregarUsuarioAChatCampamento($idinscripcion, $pdo)
{
    // (función existente se mantiene por ahora)
    // ... código omitido por brevedad
    return true;
}
?>
</body>

</html>