<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once(__DIR__ . "/../../controladores/ControladorMensajes.php");
require_once(__DIR__ . "/../../controladores/controlador_departamento.php");
require_once(__DIR__ . "/../../controladores/controlador_distrito.php");

$controladorMensaje = new ControladorMensajes();
$controladorDepartamento = new controlador_departamento();
$controladorDistrito = new controlador_distrito();

$usuario = $_SESSION['usuario'];
// Verificar permisos (rol 4 es admin)
if ($usuario['idrol'] != 4 && $usuario['idrol'] != 1) { // Admin o Nacional
    $puede_enviar = false;
} else {
    $puede_enviar = true;
}

$mensaje = "";
$tipo_mensaje = "";

// Procesar envío
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $puede_enviar) {
    $titulo = $_POST['titulo'] ?? '';
    $contenido = $_POST['contenido'] ?? '';
    $tipo_envio = $_POST['tipo_envio'] ?? 'general';
    $iddistrito = !empty($_POST['iddistrito']) ? $_POST['iddistrito'] : null;
    $iddepartamento = !empty($_POST['iddepartamento']) ? $_POST['iddepartamento'] : null;

    $resultado = $controladorMensaje->crearMensaje(
        $titulo,
        $contenido,
        $usuario['idusuario'],
        $tipo_envio,
        $iddistrito,
        $iddepartamento
    );

    if ($resultado['status'] === 'success') {
        $mensaje = "Mensaje enviado correctamente";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error: " . $resultado['message'];
        $tipo_mensaje = "danger";
    }
}

// Obtener departamentos y distritos
$departamentos = $controladorDepartamento->listarDepartamentos();
$distritos = $controladorDistrito->listarDistritos();

if (!is_array($departamentos)) {
    $departamentos = [];
}
if (!is_array($distritos)) {
    $distritos = [];
}
?>

<div class="container-fluid">
    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($mensaje) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold"><i class="bi bi-broadcast me-2"></i>Mensajes Masivos</h2>
            <p class="text-muted">Enviar mensajes a todos los usuarios o por distrito/departamento</p>
        </div>
    </div>

    <?php if (!$puede_enviar): ?>
        <div class="alert alert-warning" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Sin permisos.</strong> Solo Admin y Directiva Nacional pueden enviar mensajes masivos.
        </div>
    <?php else: ?>

        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-envelope-plus me-2"></i>Nuevo Mensaje</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Título</label>
                                <input type="text" name="titulo" class="form-control" required maxlength="200">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tipo de Envío</label>
                                <select name="tipo_envio" id="tipo_envio" class="form-select" required>
                                    <option value="general">General - Todos los usuarios</option>
                                    <option value="distrito">Por Distrito</option>
                                    <option value="departamento">Por Departamento</option>
                                </select>
                            </div>

                            <div class="mb-3" id="divDistrito" style="display:none;">
                                <label class="form-label">Seleccionar Distrito</label>
                                <select name="iddistrito" class="form-select">
                                    <option value="">Elegir distrito...</option>
                                    <?php foreach ($distritos as $distrito): ?>
                                        <option value="<?= $distrito['iddistrito'] ?>">
                                            <?= htmlspecialchars($distrito['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3" id="divDepartamento" style="display:none;">
                                <label class="form-label">Seleccionar Departamento</label>
                                <select name="iddepartamento" class="form-select">
                                    <option value="">Elegir departamento...</option>
                                    <?php foreach ($departamentos as $depto): ?>
                                        <option value="<?= $depto['iddepartamento'] ?>">
                                            <?= htmlspecialchars($depto['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Contenido del Mensaje</label>
                                <textarea name="contenido" class="form-control" rows="8" required></textarea>
                                <small class="text-muted">Escribe el contenido del mensaje</small>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send me-2"></i>Enviar Mensaje
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm bg-light">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Información</h6>

                        <div class="mb-3">
                            <strong>Tipo de envíos:</strong>
                            <ul class="mt-2">
                                <li><strong>General:</strong> Todos los usuarios</li>
                                <li><strong>Distrito:</strong> Solo un distrito específico</li>
                                <li><strong>Departamento:</strong> Solo un departamento (juvenil, infantil, etc)</li>
                            </ul>
                        </div>

                        <div class="alert alert-info mb-0">
                            <small>
                                <i class="bi bi-lightbulb me-1"></i>
                                Los usuarios recibirán una notificación y podrán leer el mensaje en su panel.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tipoEnvio = document.getElementById('tipo_envio');
        const divDistrito = document.getElementById('divDistrito');
        const divDepartamento = document.getElementById('divDepartamento');

        function toggleDivs() {
            const value = tipoEnvio.value;
            divDistrito.style.display = value === 'distrito' ? 'block' : 'none';
            divDepartamento.style.display = value === 'departamento' ? 'block' : 'none';
        }

        tipoEnvio.addEventListener('change', toggleDivs);
        // Run on load just in case (e.g. back button)
        toggleDivs();
    });
</script>