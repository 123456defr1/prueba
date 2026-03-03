<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario'])) {
    header('Location: ../../index.php');
    exit();
}

$usuario = $_SESSION['usuario'];

require_once '../../controladores/controlador_inscripcion.php';
require_once '../../controladores/controladorpersona.php';
require_once '../../controladores/controlador_grupos.php';

$controladorInscripcion = new ControladorInscripcion();
$controladorPersona = new controlador_persona();
$controladorGrupos = new controlador_grupos();

// Obtener ID de inscripci&oacute;n
$idinscripcion = $_GET['inscripcion'] ?? null;

if (!$idinscripcion) {
    header('Location: mis_inscripciones.php');
    exit();
}

// Verificar que la inscripci&oacute;n pertenece al usuario y est&aacute; validada
$inscripcion = $controladorInscripcion->obtenerInscripcionDetalladaUsuario($idinscripcion, $usuario['idusuario']);

if (!$inscripcion) {
    header('Location: mis_inscripciones.php');
    exit();
}

// Verificar que el pago est&aacute; validado
if ($inscripcion['estado_pago'] !== 'validado') {
    $_SESSION['mensaje_error'] = 'Debes esperar a que se valide tu pago antes de completar tus datos.';
    header('Location: mis_inscripciones.php');
    exit();
}

// Verificar si ya complet&oacute; sus datos (si tiene fecha de nacimiento y g&eacute;nero)
$datosCompletos = !empty($inscripcion['fecha_nacimiento']) && !empty($inscripcion['genero']);

// Verificar si ya est&aacute; asignado a un grupo
$yaAsignado = $controladorGrupos->verificarAsignacionGrupo($idinscripcion);

// Si ya complet&oacute; datos y est&aacute; asignado, redirigir
if ($datosCompletos && $yaAsignado) {
    $_SESSION['mensaje_info'] = 'Ya has completado tus datos y fuiste asignado a un grupo.';
    header('Location: mis_inscripciones.php');
    exit();
}

$mensaje = '';
$tipo_mensaje = '';
$grupo_asignado = null;

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $idpersona = $inscripcion['idpersona'];

        // Actualizar datos de persona
        $stmt = $pdo->prepare("
            UPDATE persona 
            SET nombre = :nombre,
                fecha_nacimiento = :fecha_nacimiento,
                genero = :genero,
                telefono = :telefono,
                email = :email
            WHERE idpersona = :idpersona
        ");

        // Si no hay nombre en POST, tomar del usuario
        $nombre = !empty($_POST['nombre']) ? $_POST['nombre'] : $inscripcion['nombre_usuario'];
        $email = !empty($_POST['email']) ? $_POST['email'] : $inscripcion['email_usuario'];

        $resultado = $stmt->execute([
            ':nombre' => $nombre,
            ':fecha_nacimiento' => $_POST['fecha_nacimiento'],
            ':genero' => $_POST['genero'],
            ':telefono' => $_POST['telefono'] ?? null,
            ':email' => $email,
            ':idpersona' => $idpersona
        ]);

        if ($resultado) {
            // Asignar a grupo autom&aacute;ticamente
            $stmt = $pdo->prepare("
                SELECT idgrupo_evento 
                FROM grupo_evento 
                WHERE idactividad = :idactividad
                ORDER BY RAND()
                LIMIT 1
            ");
            $stmt->execute([':idactividad' => $inscripcion['idactividad']]);
            $grupo = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($grupo) {
                // Verificar si ya est&aacute; asignado
                $stmt = $pdo->prepare("SELECT * FROM inscripcion_grupo WHERE idinscripcion = :idinscripcion");
                $stmt->execute([':idinscripcion' => $idinscripcion]);
                $yaAsignado = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$yaAsignado) {
                    // Asignar al grupo
                    $stmt = $pdo->prepare("
                        INSERT INTO inscripcion_grupo (idinscripcion, idgrupo_evento, fecha_asignacion)
                        VALUES (:idinscripcion, :idgrupo_evento, NOW())
                    ");
                    $stmt->execute([
                        ':idinscripcion' => $idinscripcion,
                        ':idgrupo_evento' => $grupo['idgrupo_evento']
                    ]);
                }

                // Obtener nombre del grupo
                $stmt = $pdo->prepare("SELECT nombre FROM grupo_evento WHERE idgrupo_evento = :idgrupo_evento");
                $stmt->execute([':idgrupo_evento' => $grupo['idgrupo_evento']]);
                $infoGrupo = $stmt->fetch(PDO::FETCH_ASSOC);

                $grupo_asignado = $infoGrupo['nombre'];

                // Redirigir con mensaje de &eacute;xito
                $_SESSION['mensaje_exito'] = '&iexcl;Datos completados exitosamente! Has sido asignado al grupo: ' . $grupo_asignado;
                header('Location: mis_inscripciones.php');
                exit();
            } else {
                $mensaje = 'Datos guardados, pero no hay grupos disponibles para esta actividad.';
                $tipo_mensaje = 'warning';
            }

            // Recargar datos
            $stmt = $pdo->prepare("
                SELECT i.*, a.nombre as nombre_actividad, a.idactividad,
                       p.nombre as nombre_persona, p.fecha_nacimiento, p.genero,
                       p.telefono, p.email
                FROM inscripcion i
                INNER JOIN actividad a ON i.idactividad = a.idactividad
                LEFT JOIN persona p ON i.idpersona = p.idpersona
                WHERE i.idinscripcion = :idinscripcion
            ");
            $stmt->execute([':idinscripcion' => $idinscripcion]);
            $inscripcion = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    } catch (Exception $e) {
        $mensaje = 'Error: ' . $e->getMessage();
        $tipo_mensaje = 'danger';
    }
}

// Verificar si ya tiene grupo asignado
$stmt = $pdo->prepare("
    SELECT ge.nombre 
    FROM inscripcion_grupo ig
    INNER JOIN grupo_evento ge ON ig.idgrupo_evento = ge.idgrupo_evento
    WHERE ig.idinscripcion = :idinscripcion
");
$stmt->execute([':idinscripcion' => $idinscripcion]);
$grupoActual = $stmt->fetch(PDO::FETCH_ASSOC);

include 'header.php';
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-person-lines-fill me-2"></i>
                        Completar Datos Personales
                    </h4>
                </div>
                <div class="card-body">

                    <?php if ($mensaje): ?>
                        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show">
                            <i
                                class="bi bi-<?= $tipo_mensaje === 'success' ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
                            <?= htmlspecialchars($mensaje) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Actividad:</strong> <?= htmlspecialchars($inscripcion['nombre_actividad']) ?><br>
                        <strong>Estado del pago:</strong> <span class="badge bg-success">Validado</span>
                        <?php if ($grupoActual): ?>
                            <br><strong>Grupo asignado:</strong> <span
                                class="badge bg-primary"><?= htmlspecialchars($grupoActual['nombre']) ?></span>
                        <?php endif; ?>
                    </div>

                    <form method="POST" class="needs-validation" novalidate>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="nombre" class="form-label">Nombre Completo <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nombre" name="nombre"
                                    value="<?= htmlspecialchars($inscripcion['nombre_persona'] ?? $inscripcion['nombre_usuario'] ?? '') ?>"
                                    required>
                                <small class="text-muted">Nombre tomado de tu usuario</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento <span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento"
                                    value="<?= htmlspecialchars($inscripcion['fecha_nacimiento'] ?? '') ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="genero" class="form-label">G&eacute;nero <span class="text-danger">*</span></label>
                                <select class="form-select" id="genero" name="genero" required>
                                    <option value="">Seleccione...</option>
                                    <option value="Masculino" <?= ($inscripcion['genero'] ?? '') === 'Masculino' ? 'selected' : '' ?>>Masculino</option>
                                    <option value="Femenino" <?= ($inscripcion['genero'] ?? '') === 'Femenino' ? 'selected' : '' ?>>Femenino</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="telefono" class="form-label">Tel&eacute;fono</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono"
                                    value="<?= htmlspecialchars($inscripcion['telefono'] ?? '') ?>"
                                    placeholder="0000-0000">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="<?= htmlspecialchars($inscripcion['email'] ?? $inscripcion['email_usuario'] ?? '') ?>"
                                    placeholder="correo@ejemplo.com">
                                <small class="text-muted">Email tomado de tu usuario</small>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save me-2"></i>Guardar y Asignar Grupo
                            </button>
                            <a href="mis_inscripciones.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Volver a Mis Inscripciones
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Validaci&oacute;n de Bootstrap
    (function () {
        'use strict';
        var forms = document.querySelectorAll('.needs-validation');
        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    })();

    // Formatear tel&eacute;fono
    document.getElementById('telefono').addEventListener('input', function (e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 4) {
            value = value.substring(0, 4) + '-' + value.substring(4, 8);
        }
        e.target.value = value;
    });
</script>

<?php include 'footer.php'; ?>