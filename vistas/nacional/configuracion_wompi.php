<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación y rol nacional
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['idrol'] != 1) {
    header("Location: ../../index.php");
    exit();
}

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="configuracion.php">Configuración</a></li>
                    <li class="breadcrumb-item active">Config Wompi</li>
                </ol>
            </nav>
            <h1 class="fw-bold mb-2">
                <i class="bi bi-credit-card me-2 text-success"></i>Configuración Wompi
            </h1>
            <p class="text-muted">Configuración de pasarela de pagos</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Credenciales de Wompi</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="guardar_wompi.php">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Public Key <span class="text-danger">*</span></label>
                            <input type="text" name="public_key" class="form-control" placeholder="pub_test_..."
                                required>
                            <div class="form-text">Clave pública para el frontend</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Private Key <span class="text-danger">*</span></label>
                            <input type="password" name="private_key" class="form-control" placeholder="prv_test_..."
                                required>
                            <div class="form-text">Clave privada para el backend (se guarda encriptada)</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Integrity Secret</label>
                            <input type="password" name="integrity_secret" class="form-control"
                                placeholder="test_integrity_...">
                            <div class="form-text">Para validar webhooks</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Modo <span class="text-danger">*</span></label>
                            <select name="modo" class="form-select" required>
                                <option value="sandbox">Sandbox (Pruebas)</option>
                                <option value="produccion">Producción</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">URL de Retorno</label>
                            <input type="url" name="url_retorno" class="form-control"
                                placeholder="https://tudominio.com/confirmar-pago">
                            <div class="form-text">URL donde redirigir después del pago</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">URL de Webhook</label>
                            <input type="url" name="url_webhook" class="form-control"
                                placeholder="https://tudominio.com/webhook/wompi">
                            <div class="form-text">URL para notificaciones de eventos</div>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="activo" id="activo" checked>
                            <label class="form-check-label" for="activo">
                                Activar pagos con Wompi
                            </label>
                        </div>

                        <hr>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save me-2"></i>Guardar Configuración
                            </button>
                            <button type="button" class="btn btn-outline-primary" onclick="probarConexion()">
                                <i class="bi bi-wifi me-2"></i>Probar Conexión
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm bg-success bg-opacity-10 mb-4">
                <div class="card-body">
                    <h6 class="fw-bold text-success mb-3">
                        <i class="bi bi-info-circle me-2"></i>Información Wompi
                    </h6>
                    <ul class="small mb-0">
                        <li class="mb-2">Obtén tus claves en el dashboard de Wompi</li>
                        <li class="mb-2">Usa modo Sandbox para pruebas</li>
                        <li class="mb-2">Cambia a Producción solo cuando estés listo</li>
                        <li>Las claves privadas se guardan encriptadas</li>
                    </ul>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Enlaces Útiles</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="https://docs.wompi.co" target="_blank" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-book me-2"></i>Documentación Wompi
                        </a>
                        <a href="https://dashboard.wompi.co" target="_blank" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard Wompi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    function probarConexion() {
        // Aquí iría la lógica para probar la conexión con Wompi
        alert('Probando conexión con Wompi...');
    }
</script>

<?php // footer.php incluido por index.php ?>