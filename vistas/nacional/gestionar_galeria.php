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

require_once(__DIR__ . '/../../controladores/controlador_galeria_multimedia.php');
require_once(__DIR__ . '/../../controladores/controlador_campamento.php');

$controlador = new controlador_galeria_multimedia();
$controladorCampamento = new controlador_campamento();

// Obtener departamento del usuario
$iddepartamento = obtenerDepartamentoUsuario();

$idcampamento = $_GET['campamento'] ?? null;

// Obtener campamentos según rol
if (esUsuarioAdmin()) {
    $campamentos = $controladorCampamento->listarCampamentos([]);
} else {
    $campamentos = $controladorCampamento->listarCampamentosPorDepartamento($iddepartamento);
}

// Validar acceso al campamento seleccionado
if ($idcampamento && !esUsuarioAdmin()) {
    $acceso = false;
    foreach ($campamentos as $c) {
        if ($c['idcampamento'] == $idcampamento) { // Nota: verificar si es idcampamento o idactividad en el array
             $acceso = true;
             break;
        }
         // Fallback por si la clave varía
        if (isset($c['idactividad']) && $c['idactividad'] == $idcampamento) {
             $acceso = true;
             break;
        }
    }
    
    if (!$acceso) {
        $idcampamento = null;
    }
}

if ($idcampamento) {
    $galerias = $controlador->listarPorCampamento($idcampamento);
}

// header.php incluido por index.php
?>

<div class="container-fluid px-4">

    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold mb-2">
                <i class="bi bi-images me-2 text-primary"></i>Gestionar Galerías
            </h1>
            <p class="text-muted">Administración de multimedia de campamentos</p>
        </div>
    </div>

    <!-- Selector de Campamento -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET">
                <div class="row align-items-end g-3">
                    <div class="col-md-10">
                        <label class="form-label fw-bold">Seleccionar Campamento</label>
                        <select name="campamento" class="form-select" required>
                            <option value="">-- Seleccione un campamento --</option>
                            <?php foreach ($campamentos as $camp): ?>
                                <option value="<?= $camp['idcampamento'] ?>" <?= $idcampamento == $camp['idcampamento'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($camp['nombre_campamento']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-2"></i>Ver Galería
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if ($idcampamento): ?>
        <?php if (!empty($galerias)): ?>
            <div class="row g-4">
                <?php foreach ($galerias as $item): ?>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="card border-0 shadow-sm h-100">
                            <?php if ($item['tipo'] == 'imagen'): ?>
                                <img src="<?= htmlspecialchars($item['url']) ?>" class="card-img-top"
                                    style="height: 200px; object-fit: cover;">
                            <?php else: ?>
                                <div class="card-img-top bg-dark d-flex align-items-center justify-content-center"
                                    style="height: 200px;">
                                    <i class="bi bi-play-circle text-white" style="font-size: 3rem;"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body">
                                <p class="card-text small text-muted mb-2">
                                    <?= ucfirst($item['tipo']) ?> -
                                    <?= date('d/m/Y', strtotime($item['fecha_subida'])) ?>
                                </p>
                                <?php if (!empty($item['descripcion'])): ?>
                                    <p class="card-text small"><?= htmlspecialchars($item['descripcion']) ?></p>
                                <?php endif; ?>
                                <div class="d-flex gap-2">
                                    <a href="<?= htmlspecialchars($item['url']) ?>" target="_blank"
                                        class="btn btn-sm btn-primary flex-grow-1">
                                        <i class="bi bi-eye"></i> Ver
                                    </a>
                                    <button class="btn btn-sm btn-danger" onclick="confirmarEliminar(<?= $item['id'] ?>)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-images text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">No hay multimedia en este campamento</p>
                </div>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">Selecciona un campamento para ver su galería</p>
            </div>
        </div>
    <?php endif; ?>

</div>

<script>
    function confirmarEliminar(id) {
        if (confirm('¿Eliminar este elemento de la galería?')) {
            window.location.href = 'eliminar_galeria.php?id=' + id;
        }
    }
</script>

<?php // footer.php incluido por index.php ?>