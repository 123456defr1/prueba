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

$usuario = $_SESSION['usuario'];

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-gear me-2 text-primary"></i>Configuración
            </h1>
            <p class="text-muted">Configuración general del sistema</p>
        </div>
    </div>

    <div class="row g-4">

        <!-- Configuración General -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-sliders me-2"></i>Configuración General</h5>
                </div>
                <div class="card-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre del Sistema</label>
                            <input type="text" class="form-control" value="Sistema de Gestión Iglesia">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email de Contacto</label>
                            <input type="email" class="form-control" value="contacto@iglesia.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Teléfono</label>
                            <input type="tel" class="form-control" value="+502 1234-5678">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Guardar Cambios
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Configuración de Wompi -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-credit-card me-2"></i>Configuración Wompi</h5>
                </div>
                <div class="card-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Public Key</label>
                            <input type="text" class="form-control" placeholder="pub_test_...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Private Key</label>
                            <input type="password" class="form-control" placeholder="prv_test_...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Modo</label>
                            <select class="form-select">
                                <option>Sandbox (Pruebas)</option>
                                <option>Producción</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save me-2"></i>Guardar Configuración
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Mi Perfil -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-info text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-person me-2"></i>Mi Perfil</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex p-4">
                            <i class="bi bi-person-fill text-info" style="font-size: 4rem;"></i>
                        </div>
                    </div>
                    <form>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Usuario</label>
                            <input type="text" class="form-control"
                                value="<?= htmlspecialchars($usuario['email'] ?? $usuario['nombre'] ?? 'Usuario') ?>"
                                readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre</label>
                            <input type="text" class="form-control"
                                value="<?= htmlspecialchars($usuario['nombre'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control"
                                value="<?= htmlspecialchars($usuario['email'] ?? '') ?>">
                        </div>
                        <button type="submit" class="btn btn-info text-white">
                            <i class="bi bi-save me-2"></i>Actualizar Perfil
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Cambiar Contraseña -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-warning text-dark py-3">
                    <h5 class="mb-0"><i class="bi bi-key me-2"></i>Cambiar Contraseña</h5>
                </div>
                <div class="card-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Contraseña Actual</label>
                            <input type="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nueva Contraseña</label>
                            <input type="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Confirmar Nueva Contraseña</label>
                            <input type="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-shield-lock me-2"></i>Cambiar Contraseña
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>

</div>

<?php // footer.php incluido por index.php ?>