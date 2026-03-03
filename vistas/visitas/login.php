<?php
// Support direct access
if (!defined('BASE_URL')) {
    include_once(__DIR__ . "/../../config/config.php");
    include_once(__DIR__ . "/header.php");
    $direct_access = true;
}

include_once __DIR__ . '/../../controladores/controladorusuario.php';

$mensaje = "";
if ($_POST) {
    $mensaje = login();
}
?>

<link rel="stylesheet" href="<?= BASE_URL ?>vistas/css/login.css?v=2.0">

<!-- Hero Section (como himnario) -->
    <div class="hero-login">
        <div class="container hero-content text-center">
            <i class="bi bi-shield-lock-fill hero-icon"></i>
            <h1 class="hero-title">Iglesia de Dios</h1>
            <p class="hero-subtitle">Sistema de Gesti&oacute;n y Administraci&oacute;n</p>
        </div>
    </div>

    <!-- Login Card (como search-box) -->
    <div class="login-container">
        <div class="card login-card">
            <div class="card-body">
                <h2 class="login-title">Iniciar Sesi&oacute;n</h2>
                <p class="text-muted">Ingresa tus credenciales para acceder</p>

                <?php if ($mensaje): ?>
                    <div class="alert alert-danger text-center mb-4">
                        <?= $mensaje; ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="">

                    <!-- Campos en una sola l&iacute;nea horizontal -->
                    <div class="row g-2 align-items-end mb-4">
                        <!-- CORREO -->
                        <div class="col-md-5">
                            <label for="email" class="form-label">Correo Electr&oacute;nico</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                                <input type="email" class="form-control" id="email" name="email" required
                                    placeholder="correo@ejemplo.com">
                            </div>
                        </div>

                        <!-- CONTRASE&Ntilde;A -->
                        <div class="col-md-4">
                            <label for="PASSWORD" class="form-label">Contrase&ntilde;a</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" id="PASSWORD" name="PASSWORD" required
                                    placeholder="••••••••">
                            </div>
                        </div>

                        <!-- BOT&Oacute;N -->
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary btn-login w-100">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Entrar
                            </button>
                        </div>
                    </div>
                </form>


            </div>
        </div>
    </div>

