<?php
include_once '../../config/config.php';
include_once '../../controladores/controlador_distrito.php';
include_once '../../controladores/controlador_iglesia.php';

// Validaci&oacute;n de email duplicado implementada - 2026-01-09
$mensaje = "";
$tipo_mensaje = "";
$controladorDistrito = new controlador_distrito();
$distritos = $controladorDistrito->listar();
$controladorIglesia = new controlador_iglesia();
$iglesias = $controladorIglesia->listarIglesias();

if ($_POST) {
    try {
        $nombre = $_POST['nombre'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';
        $distrito_id = $_POST['distrito_id'] ?? null;
        $iglesia_id = $_POST['iglesia_id'] ?? null;

        // Validaciones
        if (empty($nombre) || empty($email) || empty($password)) {
            throw new Exception("Todos los campos son obligatorios");
        }

        if ($password !== $password_confirm) {
            throw new Exception("Las contrase&ntilde;as no coinciden");
        }

        if (strlen($password) < 6) {
            throw new Exception("La contrase&ntilde;a debe tener al menos 6 caracteres");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("El correo electr&oacute;nico no es v&aacute;lido");
        }

        // Verificar si el email ya existe en el sistema
        include_once("../../controladores/controladorusuario.php");
        include_once("../../MODELO/modeloUsuario.php");

        $modeloUsuario = new ModeloUsuario();
        $usuarioExistente = $modeloUsuario->existeUsuario($email);

        if ($usuarioExistente) {
            throw new Exception("Ya existe una cuenta registrada con este correo electr&oacute;nico. Por favor, inicia sesi&oacute;n o usa otro correo.");
        }

        // Verificar si ya hay una verificaci&oacute;n pendiente para este email
        require_once("../../MODELO/modelo_verificacion_email.php");
        $modeloVerificacion = new modelo_verificacion_email();

        if ($modeloVerificacion->tieneVerificacionPendiente($email)) {
            throw new Exception("Ya tienes un c&oacute;digo de verificaci&oacute;n pendiente para este correo. Por favor, revisa tu email o espera a que expire para solicitar uno nuevo.");
        }

        // Generar c&oacute;digo de verificaci&oacute;n
        require_once("../../helpers/EmailHelper.php");

        $emailHelper = new EmailHelper();
        $codigo = EmailHelper::generarCodigo();

        // Guardar en base de datos - PASSWORD SIN HASHEAR
        $idverificacion = $modeloVerificacion->crearVerificacion(
            $email,
            $codigo,
            $nombre,
            $password, // ⚠️ Sin hashear aqu&iacute;!
            $distrito_id,
            $iglesia_id,
            'registro',
            15 // 15 minutos de expiraci&oacute;n
        );

        if (!$idverificacion) {
            throw new Exception("Error al crear la verificaci&oacute;n. Por favor intenta nuevamente.");
        }

        // Enviar c&oacute;digo por correo
        $enviado = $emailHelper->enviarCodigo2FA($email, $nombre, $codigo);

        // Guardar solo el ID en sesi&oacute;n para rastreo
        session_start();
        $_SESSION['verificacion_id'] = $idverificacion;

        // Si falla el env&iacute;o, activar modo desarrollo
        if (!$enviado) {
            $_SESSION['dev_mode'] = true;
        }

        // Redirigir a p&aacute;gina de verificaci&oacute;n con ID en URL
        header("Location: " . BASE_URL . "vistas/visitas/verificar_registro.php?id=" . $idverificacion);
        exit();

    } catch (Exception $e) {
        $mensaje = $e->getMessage();
        $tipo_mensaje = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Iglesia</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="<?= BASE_URL ?>vistas/css/login.css">
</head>

<body>

    <div class="login-container">
        <div class="card login-card p-4 p-md-5">
            <div class="card-body">
                <h2 class="h1 mb-4 login-title text-center text-dark fw-bold">
                    Registro de Usuario
                    <br><small class="h5">Sistema Iglesia</small>
                </h2>

                <?php if ($mensaje): ?>
                    <div class="alert alert-<?= $tipo_mensaje ?> text-center mb-4">
                        <?= $mensaje; ?>
                        <?php if ($tipo_mensaje === 'success'): ?>
                            <br><br>
                            <a href="<?= BASE_URL ?>vistas/visitas/login.php" class="btn btn-primary">
                                Ir al Login
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($tipo_mensaje !== 'success'): ?>
                    <form method="post" action="">

                        <!-- NOMBRE COMPLETO -->
                        <div class="mb-3">
                            <label for="nombre" class="form-label text-dark fw-medium mb-2">Nombre Completo</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i
                                        class="bi bi-person-fill text-primary"></i></span>
                                <input type="text" class="form-control form-control-lg bg-light text-dark" id="nombre"
                                    name="nombre" required placeholder="Tu nombre completo"
                                    value="<?= $_POST['nombre'] ?? '' ?>">
                            </div>
                        </div>

                        <!-- CORREO -->
                        <div class="mb-3">
                            <label for="email" class="form-label text-dark fw-medium mb-2">Correo Electr&oacute;nico</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i
                                        class="bi bi-envelope-fill text-primary"></i></span>
                                <input type="email" class="form-control form-control-lg bg-light text-dark" id="email"
                                    name="email" required placeholder="correo@ejemplo.com"
                                    value="<?= $_POST['email'] ?? '' ?>">
                            </div>
                        </div>

                        <!-- DISTRITO -->
                        <div class="mb-3">
                            <label for="distrito_id" class="form-label text-dark fw-medium mb-2">Distrito (Opcional)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i
                                        class="bi bi-geo-alt-fill text-primary"></i></span>
                                <select class="form-select form-select-lg bg-light text-dark" id="distrito_id"
                                    name="distrito_id">
                                    <option value="">Selecciona tu distrito</option>
                                    <?php foreach ($distritos as $distrito): ?>
                                        <option value="<?= $distrito['iddistrito'] ?>" <?= (isset($_POST['distrito_id']) && $_POST['distrito_id'] == $distrito['iddistrito']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($distrito['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- IGLESIA -->
                        <div class="mb-3">
                            <label for="iglesia_id" class="form-label text-dark fw-medium mb-2">Iglesia donde se congrega
                                (Opcional)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i
                                        class="bi bi-house-heart-fill text-primary"></i></span>
                                <select class="form-select form-select-lg bg-light text-dark" id="iglesia_id"
                                    name="iglesia_id">
                                    <option value="">Selecciona tu iglesia</option>
                                    <?php foreach ($iglesias as $iglesia): ?>
                                        <option value="<?= $iglesia['id'] ?>" data-distrito="<?= $iglesia['iddistrito'] ?? '' ?>"
                                            <?= (isset($_POST['iglesia_id']) && $_POST['iglesia_id'] == $iglesia['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($iglesia['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <small class="text-muted">Las iglesias se filtrar&aacute;n seg&uacute;n el distrito seleccionado</small>
                        </div>

                        <!-- CONTRASE&Ntilde;A -->
                        <div class="mb-3">
                            <label for="password" class="form-label text-dark fw-medium mb-2">Contrase&ntilde;a</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock-fill text-primary"></i></span>
                                <input type="password" class="form-control form-control-lg bg-light text-dark" id="password"
                                    name="password" required placeholder="M&iacute;nimo 6 caracteres">
                            </div>
                            <small class="text-muted">M&iacute;nimo 6 caracteres</small>
                        </div>

                        <!-- CONFIRMAR CONTRASE&Ntilde;A -->
                        <div class="mb-3">
                            <label for="password_confirm" class="form-label text-dark fw-medium mb-2">Confirmar
                                Contrase&ntilde;a</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock-fill text-primary"></i></span>
                                <input type="password" class="form-control form-control-lg bg-light text-dark"
                                    id="password_confirm" name="password_confirm" required
                                    placeholder="Repite tu contrase&ntilde;a">
                            </div>
                        </div>

                        <!-- INFO BOX -->
                        <div class="alert alert-info" role="alert">
                            <i class="bi bi-shield-check"></i>
                            <strong>🔒 Verificaci&oacute;n de Seguridad</strong><br>
                            <p class="mb-2 mt-2">
                                Te enviaremos un c&oacute;digo de verificaci&oacute;n a tu correo electr&oacute;nico para confirmar que eres una
                                persona real
                                y proteger la seguridad de la aplicaci&oacute;n.
                            </p>
                            <p class="mb-0 small">
                                <strong>&iquest;Por qu&eacute;?</strong> La verificaci&oacute;n del correo nos ayuda a prevenir registros falsos
                                y garantizar usuarios reales. Una vez verificado tu correo, <strong>tu cuenta quedar&aacute; activa
                                    autom&aacute;ticamente</strong> y podr&aacute;s acceder al sistema sin necesidad de aprobaci&oacute;n
                                adicional.
                            </p>
                        </div>

                        <button type="submit" class="btn btn-primary btn-login btn-lg w-100 mt-3">
                            <i class="bi bi-person-plus-fill me-2"></i>Crear Cuenta
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted">
                            &iquest;Ya tienes cuenta?
                            <a href="<?= BASE_URL ?>vistas/visitas/login.php" class="text-decoration-none fw-bold">
                                Inicia sesi&oacute;n aqu&iacute;
                            </a>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Validar que las contrase&ntilde;as coincidan
        document.querySelector('form')?.addEventListener('submit', function (e) {
            const password = document.getElementById('password').value;
            const passwordConfirm = document.getElementById('password_confirm').value;

            if (password !== passwordConfirm) {
                e.preventDefault();
                alert('Las contrase&ntilde;as no coinciden');
                return false;
            }
        });

        // Filtrar iglesias por distrito seleccionado
        const distritoSelect = document.getElementById('distrito_id');
        const iglesiaSelect = document.getElementById('iglesia_id');
        
        if (distritoSelect && iglesiaSelect) {
            // Guardar todas las opciones de iglesias
            const todasLasIglesias = Array.from(iglesiaSelect.options).slice(1); // Excluir la primera opci&oacute;n "Selecciona tu iglesia"
            
            // Funci&oacute;n para filtrar iglesias
            function filtrarIglesias() {
                const distritoSeleccionado = distritoSelect.value;
                
                // Limpiar el select de iglesias (mantener solo la primera opci&oacute;n)
                iglesiaSelect.innerHTML = '<option value="">Selecciona tu iglesia</option>';
                
                if (!distritoSeleccionado) {
                    // Si no hay distrito seleccionado, mostrar todas las iglesias
                    todasLasIglesias.forEach(option => {
                        iglesiaSelect.appendChild(option.cloneNode(true));
                    });
                } else {
                    // Mostrar solo las iglesias del distrito seleccionado
                    const iglesiasFiltradas = todasLasIglesias.filter(option => {
                        return option.dataset.distrito === distritoSeleccionado;
                    });
                    
                    if (iglesiasFiltradas.length > 0) {
                        iglesiasFiltradas.forEach(option => {
                            iglesiaSelect.appendChild(option.cloneNode(true));
                        });
                    } else {
                        // Si no hay iglesias para ese distrito
                        const noIglesiasOption = document.createElement('option');
                        noIglesiasOption.value = '';
                        noIglesiasOption.textContent = 'No hay iglesias registradas en este distrito';
                        noIglesiasOption.disabled = true;
                        iglesiaSelect.appendChild(noIglesiasOption);
                    }
                }
            }
            
            // Ejecutar filtrado cuando cambie el distrito
            distritoSelect.addEventListener('change', filtrarIglesias);
            
            // Ejecutar una vez al cargar la p&aacute;gina para el caso de un distrito pre-seleccionado
            if (distritoSelect.value) {
                filtrarIglesias();
            }
        }
    </script>

</body>

</html>