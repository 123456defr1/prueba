<?php
if (!defined('BASE_URL')) {
    include_once(__DIR__ . "/../../config/config.php");
    include_once(__DIR__ . "/header.php");
    $direct_access = true;
}
?>
    <link rel="stylesheet" href="<?= BASE_URL ?>vistas/css/login.css">
    
    <div class="login-container" style="margin-top: 40px;">
        <div class="card login-card p-4 p-md-5">
            <div class="card-body">
                <h2 class="h1 mb-4 login-title text-center text-dark fw-bold">
                    Solicitar Acceso
                    <br><small class="h5">Iglesia de Dios - El Salvador</small>
                </h2>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle-fill"></i>
                    <strong>&iquest;Necesitas ayuda para acceder al sistema?</strong>
                </div>

                <div class="text-center mb-4">
                    <p class="text-muted">Cont&aacute;ctanos a trav&eacute;s de los siguientes medios:</p>
                </div>

                <!-- Opciones de contacto -->
                <div class="d-grid gap-3">
                    <a href="mailto:admin@iglesiadedios.org" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-envelope-fill me-2"></i>
                        admin@iglesiadedios.org
                    </a>

                    <a href="https://wa.me/50312345678" target="_blank" class="btn btn-outline-success btn-lg">
                        <i class="bi bi-whatsapp me-2"></i>
                        WhatsApp: +503 1234-5678
                    </a>

                    <a href="tel:+50312345678" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-telephone-fill me-2"></i>
                        Tel&eacute;fono: +503 1234-5678
                    </a>
                </div>

                <div class="alert alert-warning mt-4">
                    <strong>Informaci&oacute;n necesaria:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Tu nombre completo</li>
                        <li>Correo electr&oacute;nico</li>
                        <li>Distrito al que perteneces</li>
                        <li>Motivo de solicitud de acceso</li>
                    </ul>
                </div>

                <div class="text-center mt-4">
                    <a href="<?= BASE_URL ?>login" class="btn btn-link">
                        <i class="bi bi-arrow-left"></i> Volver al login
                    </a>
                </div>

                <hr class="my-4">

                <div class="text-center">
                    <h5 class="text-dark mb-3">Horario de Atenci&oacute;n</h5>
                    <p class="text-muted mb-1"><i class="bi bi-clock"></i> Lunes a Viernes: 8:00 AM - 5:00 PM</p>
                    <p class="text-muted mb-1"><i class="bi bi-clock"></i> S&aacute;bados: 8:00 AM - 12:00 PM</p>
                    <p class="text-muted"><i class="bi bi-clock"></i> Domingos: Cerrado</p>
                </div>
            </div>
        </div>
    </div>