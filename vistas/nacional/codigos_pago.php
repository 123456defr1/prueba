<?php
// Iniciar buffer de salida para evitar errores de cabeceras
ob_start();

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol nacional
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 1) {
    header("Location: ../../index.php");
    exit();
}

require_once(__DIR__ . '/../../controladores/controlador_codigos_pago.php');
require_once(__DIR__ . '/../../controladores/controlador_campamento.php');
require_once __DIR__ . '/includes/helper_permisos.php';

$controladorCodigos = new controlador_codigos_pago();
$controladorCampamento = new controlador_campamento();

// Obtener departamento del usuario
$iddepartamento = obtenerDepartamentoUsuario();

// Procesar creación de código ANTES de incluir header.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_codigo'])) {
    $idcampamento = $_POST['idcampamento'];
    $generado_por = $_SESSION['usuario']['idusuario'];

    $resultado = $controladorCodigos->generarCodigo($idcampamento, $generado_por);
    if ($resultado) {
        $_SESSION['mensaje'] = ['tipo' => 'success', 'texto' => 'Código generado correctamente'];
    } else {
        $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => 'Error al generar código'];
    }

    // Limpiar el buffer de salida antes de redirigir
    if (ob_get_level()) {
        ob_end_clean();
    }

    header('Location: codigos_pago.php');
    exit();
}

// Obtener campamentos del departamento del usuario
if (!esUsuarioAdmin()) {
    $campamentos = $controladorCampamento->listarCampamentosPorDepartamento($iddepartamento);
} else {
    $campamentos = $controladorCampamento->listarCampamentos([]);
}

// Obtener códigos de pago
$codigos = [];
if (!empty($campamentos)) {
    foreach ($campamentos as $camp) {
        $codigosCamp = $controladorCodigos->listarCodigos($camp['idactividad']);
        if (!empty($codigosCamp)) {
            // Agregar nombre del campamento a cada código (verificar ambos posibles nombres de campo)
            $nombreCampamento = $camp['nombre'] ?? $camp['nombre_campamento'] ?? 'Campamento #' . $camp['idactividad'];
            foreach ($codigosCamp as &$cod) {
                $cod['nombre_campamento'] = $nombreCampamento;
            }
            $codigos = array_merge($codigos, $codigosCamp);
        }
    }
}

// Incluir header DESPUÉS de procesar los redirects
require_once 'header.php';
?>

<style>
    :root {
        --primary-red: #741d2d;
        --primary-light: #a02838;
        --accent-gold: #fbbf24;
    }

    .hero-section {
        background: linear-gradient(135deg, var(--primary-red) 0%, var(--primary-light) 100%);
        color: white;
        padding: 2.5rem 0;
        margin: -1.5rem -1.5rem 2rem -1.5rem;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 4px 15px rgba(116, 29, 45, 0.3);
    }

    .hero-icon {
        font-size: 3rem;
        color: var(--accent-gold);
        margin-bottom: 1rem;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }
</style>


<!-- Hero Section -->
<div class="hero-section mb-4">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="hero-icon">
                    <i class="bi bi-qr-code"></i>
                </div>
                <h1 class="display-5 fw-bold mb-2">
                    Gestión de Códigos de Pago
                </h1>
                <p class="lead mb-0 opacity-90">
                    Generación y control de códigos de pago
                </p>
            </div>
        </div>
    </div>
</div>

<?php if (isset($_SESSION['mensaje'])): ?>
    <div class="alert alert-<?= $_SESSION['mensaje']['tipo'] ?> alert-dismissible fade show">
        <?= $_SESSION['mensaje']['texto'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['mensaje']); ?>
<?php endif; ?>

<div class="row">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Generar Nuevo Código</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="crear_codigo" value="1">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Campamento</label>
                        <select name="idcampamento" class="form-select" required>
                            <option value="">-- Seleccione --</option>
                            <?php foreach ($campamentos as $camp): ?>
                                <option value="<?= $camp['idactividad'] ?>">
                                    <?= htmlspecialchars($camp['nombre'] ?? $camp['nombre_campamento'] ?? 'Campamento') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-qr-code me-2"></i>Generar Código
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Códigos Generados (<?= count($codigos) ?>)</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Código</th>
                                <th>Campamento</th>
                                <th>Estado</th>
                                <th>Fecha Creación</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($codigos as $cod): ?>
                                <tr>
                                    <td>
                                        <code class="fs-5 fw-bold"><?= htmlspecialchars($cod['codigo']) ?></code>
                                    </td>
                                    <td><?= htmlspecialchars($cod['nombre_campamento'] ?? 'N/A') ?></td>
                                    <td>
                                        <?php if ($cod['usado']): ?>
                                            <span class="badge bg-success">Usado</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">Disponible</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($cod['fecha_generacion'] ?? 'now')) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</div>

<?php require_once 'footer.php'; ?>