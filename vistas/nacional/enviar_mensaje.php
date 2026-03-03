<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../../index.php');
    exit();
}

$usuario = $_SESSION['usuario'];

require_once(__DIR__ . '/../../controladores/ControladorMensajes.php');
require_once(__DIR__ . '/../../controladores/controlador_departamento.php');

$controladorMensajes = new ControladorMensajes();
$controladorDepartamento = new controlador_departamento();

$mensaje = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'] ?? '';
    $contenido = $_POST['contenido'] ?? '';
    $tipo_envio = $_POST['tipo_envio'] ?? '';
    $iddepartamento = $_POST['iddepartamento'] ?? null;

    // Si iddepartamento está vacío o es "0", convertir a null
    if (empty($iddepartamento) || $iddepartamento === '0' || $iddepartamento === 0) {
        $iddepartamento = null;
    }

    if ($titulo && $contenido && $tipo_envio) {
        try {
            $resultado = $modeloMensaje->crearMensaje(
                $titulo,
                $contenido,
                $usuario['idusuario'],
                $tipo_envio,
                null, // Sin distrito
                $iddepartamento
            );

            if ($resultado) {
                $mensaje = 'Mensaje enviado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al enviar el mensaje';
                $tipo_mensaje = 'danger';
            }
        } catch (Exception $e) {
            $mensaje = 'Error: ' . $e->getMessage();
            $tipo_mensaje = 'danger';
        }
    } else {
        $mensaje = 'Complete todos los campos requeridos';
        $tipo_mensaje = 'warning';
    }
}

$departamentos = $modeloDepartamento->listarDepartamentos();

// header.php incluido por index.php
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="mb-0 fw-bold">Enviar Mensaje</h2>
        <p class="text-muted">Enviar mensaje broadcast a nivel nacional o por departamento</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="mensajes_enviados.php" class="btn btn-outline-primary">
            <i class="bi bi-send me-2"></i>Ver Enviados
        </a>
    </div>
</div>

<?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show" role="alert">
        <?= $mensaje ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="POST" action="">

                    <div class="mb-3">
                        <label class="form-label">Título del Mensaje <span class="text-danger">*</span></label>
                        <input type="text" name="titulo" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contenido <span class="text-danger">*</span></label>
                        <textarea name="contenido" class="form-control" rows="6" required></textarea>
                        <small class="text-muted">El mensaje será enviado a todos los usuarios según el tipo
                            seleccionado</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipo de Envío <span class="text-danger">*</span></label>
                        <select name="tipo_envio" id="tipo_envio" class="form-select" required>
                            <option value="">Seleccione...</option>
                            <option value="general">General (Todos los usuarios)</option>
                            <option value="departamento">Por Departamento</option>
                        </select>
                    </div>

                    <div class="mb-3" id="div_departamento" style="display: none;">
                        <label class="form-label">Departamento</label>
                        <select name="iddepartamento" class="form-select">
                            <option value="">Seleccione un departamento...</option>
                            <?php foreach ($departamentos as $dept): ?>
                                <option value="<?= $dept['iddepartamento'] ?>">
                                    <?= htmlspecialchars($dept['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-2"></i>Enviar Mensaje
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm bg-light">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-info-circle me-2"></i>Información</h5>
                <hr>
                <p class="small mb-2"><strong>General:</strong> El mensaje llegará a TODOS los usuarios del sistema.</p>
                <p class="small mb-2"><strong>Departamento:</strong> Solo usuarios cuya persona pertenece a ese
                    departamento (juvenil, infantil, femenil).</p>
                <p class="small mb-0"><strong>Notificación:</strong> Los usuarios recibirán el mensaje en su bandeja de
                    entrada.</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-3">
            <div class="card-body">
                <h6 class="card-title">Vista Previa</h6>
                <hr>
                <div class="border rounded p-3 bg-white">
                    <h6 class="mb-2" id="preview_titulo">Título del mensaje</h6>
                    <small class="text-muted d-block mb-2">De: <?= htmlspecialchars($usuario['nombre']) ?></small>
                    <p class="mb-0 small" id="preview_contenido">El contenido del mensaje aparecerá aquí...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Mostrar/ocultar campo departamento
    document.getElementById('tipo_envio').addEventListener('change', function () {
        const divDept = document.getElementById('div_departamento');
        if (this.value === 'departamento') {
            divDept.style.display = 'block';
        } else {
            divDept.style.display = 'none';
        }
    });

    // Vista previa
    document.querySelector('input[name="titulo"]').addEventListener('input', function () {
        document.getElementById('preview_titulo').textContent = this.value || 'Título del mensaje';
    });

    document.querySelector('textarea[name="contenido"]').addEventListener('input', function () {
        document.getElementById('preview_contenido').textContent = this.value || 'El contenido del mensaje aparecerá aquí...';
    });
</script>

<?php // footer.php incluido por index.php ?>