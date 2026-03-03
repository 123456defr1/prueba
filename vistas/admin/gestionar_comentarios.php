<?php
include_once __DIR__ . '/../../config/config.php';
// Verificar permisos (aunque ya lo hace index.php, es buena práctica)
if (!isset($_SESSION['idrol']) || $_SESSION['idrol'] != 4) {
    header("Location: " . BASE_URL . "vistas/error/sin_permisos.php");
    exit();
}

$archivoComentarios = __DIR__ . '/../../vistas/datos/comentarios.json';
$mensaje = '';

// Procesar eliminación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'eliminar') {
        $idEliminar = $_POST['id_comentario'];
        $comentarios = file_exists($archivoComentarios) ? json_decode(file_get_contents($archivoComentarios), true) : [];
        
        // Filtrar y reindexar
        $comentariosFiltrados = array_filter($comentarios, function($c) use ($idEliminar) {
            return isset($c['id']) ? $c['id'] !== $idEliminar : true;
        });
        
        file_put_contents($archivoComentarios, json_encode(array_values($comentariosFiltrados), JSON_PRETTY_PRINT));
        $mensaje = '<div class="alert alert-success">Comentario eliminado correctamente.</div>';
    }
    
    // Procesar respuesta desde admin
    if ($_POST['action'] === 'responder') {
        $idPadre = $_POST['id_padre'];
        $textoRespuesta = strip_tags(trim($_POST['respuesta']));
        
        if (!empty($textoRespuesta)) {
            $comentarios = file_exists($archivoComentarios) ? json_decode(file_get_contents($archivoComentarios), true) : [];
            
            foreach ($comentarios as &$c) {
                if (isset($c['id']) && $c['id'] === $idPadre) {
                    if (!isset($c['respuestas'])) $c['respuestas'] = [];
                    $c['respuestas'][] = [
                        'id' => uniqid(), // ID para la respuesta
                        'nombre' => 'Administración',
                        'email' => $_SESSION['usuario']['email'] ?? 'admin@iglesia.com',
                        'fecha' => date('Y-m-d H:i'),
                        'mensaje' => $textoRespuesta,
                        'es_admin' => true
                    ];
                    break;
                }
            }
            file_put_contents($archivoComentarios, json_encode($comentarios, JSON_PRETTY_PRINT));
            $mensaje = '<div class="alert alert-success">Respuesta enviada correctamente.</div>';
        }
    }

    // Procesar ELIMINAR RESPUESTA ESPECÍFICA
    if ($_POST['action'] === 'eliminar_respuesta') {
        $idComentario = $_POST['id_comentario'];
        $idRespuesta = $_POST['id_respuesta'];
        
        $comentarios = file_exists($archivoComentarios) ? json_decode(file_get_contents($archivoComentarios), true) : [];
        $cambios = false;

        foreach ($comentarios as &$c) {
            if (isset($c['id']) && $c['id'] === $idComentario && !empty($c['respuestas'])) {
                $c['respuestas'] = array_values(array_filter($c['respuestas'], function($r) use ($idRespuesta) {
                    // Si la respuesta no tiene ID (viejas), no tenemos forma segura de borrarla individualmente por ID único,
                    // así que asumimos que borramos por índice o generamos IDs.
                    // Para simplificar, borramos si hay match de ID o si coinciden texto/fecha (fallback arriesgado, mejor confiar en ID).
                    return isset($r['id']) ? $r['id'] !== $idRespuesta : true; 
                }));
                $cambios = true;
                break;
            }
        }
        
        if ($cambios) {
            file_put_contents($archivoComentarios, json_encode($comentarios, JSON_PRETTY_PRINT));
            $mensaje = '<div class="alert alert-success">Respuesta eliminada.</div>';
        }
    }
}

// Leer comentarios actuales
$listaComentarios = file_exists($archivoComentarios) ? json_decode(file_get_contents($archivoComentarios), true) : [];

// Migrar respuestas sin ID (Auto-fix)
$cambiosIds = false;
foreach ($listaComentarios as &$c) {
    if (!empty($c['respuestas'])) {
        foreach ($c['respuestas'] as &$r) {
            if (!isset($r['id'])) {
                $r['id'] = uniqid();
                $cambiosIds = true;
            }
        }
    }
}
if ($cambiosIds) {
    file_put_contents($archivoComentarios, json_encode($listaComentarios, JSON_PRETTY_PRINT));
}
?>

<div class="container-fluid py-4">
    <!-- ... (header code remains same) ... -->
    
    <?= $mensaje ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <!-- ... (thead remains same) ... -->
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Usuario</th>
                            <th>Mensaje</th>
                            <th>Fecha</th>
                            <th>Estado/Respuestas</th>
                            <th class="pe-4 text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- ... (empty check remains same) ... -->
                        <?php if (empty($listaComentarios)): ?>
                            <tr><td colspan="5" class="text-center py-5 text-muted">No hay comentarios.</td></tr>
                        <?php else: ?>
                            <?php foreach ($listaComentarios as $c): 
                                $id = $c['id'] ?? uniqid();
                                $tieneRespuestas = !empty($c['respuestas']);
                            ?>
                                <tr>
                                    <!-- ... (columns 1-3 remain same) ... -->
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                <?= strtoupper(substr($c['nombre'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold"><?= htmlspecialchars($c['nombre']) ?></h6>
                                                <small class="text-muted"><?= htmlspecialchars($c['email'] ?? 'Sin correo') ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="max-width: 400px;">
                                        <p class="mb-0 text-truncate-2"><?= htmlspecialchars($c['mensaje']) ?></p>
                                    </td>
                                    <td>
                                        <small><?= date('d/m/Y', strtotime($c['fecha'])) ?></small><br>
                                        <small class="text-muted"><?= date('H:i', strtotime($c['fecha'])) ?></small>
                                    </td>
                                    <td>
                                        <?php if ($tieneRespuestas): ?>
                                            <span class="badge bg-info text-dark"><?= count($c['respuestas']) ?> respuestas</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Sin respuesta</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <button class="btn btn-sm btn-outline-primary me-2" type="button" data-bs-toggle="collapse" data-bs-target="#admin-reply-<?= $id ?>">
                                            <i class="bi bi-eye"></i> / <i class="bi bi-reply-fill"></i>
                                        </button>
                                        <form method="POST" onsubmit="return confirm('¿Estás seguro de eliminar todo el hilo?');" style="display:inline;">
                                            <input type="hidden" name="action" value="eliminar">
                                            <input type="hidden" name="id_comentario" value="<?= $id ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <!-- Fila de respuesta del admin -->
                                <tr class="collapse bg-light" id="admin-reply-<?= $id ?>">
                                    <td colspan="5" class="p-4">
                                        
                                        <?php if ($tieneRespuestas): ?>
                                            <div class="mb-4">
                                                <h6 class="text-muted border-bottom pb-2 mb-3">Respuestas en este hilo:</h6>
                                                <?php foreach ($c['respuestas'] as $r): 
                                                    $esAdmin = isset($r['es_admin']) && $r['es_admin'];
                                                    $bgClass = $esAdmin ? 'bg-white border-primary' : 'bg-white';
                                                    $badge = $esAdmin ? '<span class="badge bg-primary">Admin</span>' : '<span class="badge bg-secondary">Usuario</span>';
                                                    $rId = $r['id'] ?? uniqid();
                                                ?>
                                                    <div class="card mb-2 shadow-sm <?= $bgClass ?>" style="border-left: 4px solid <?= $esAdmin ? 'var(--bs-primary)' : '#6c757d' ?>;">
                                                        <div class="card-body py-2 px-3 d-flex justify-content-between align-items-center">
                                                            <div>
                                                                <small class="d-block text-muted">
                                                                    <?= $badge ?> 
                                                                    <strong><?= htmlspecialchars($r['nombre']) ?></strong> 
                                                                    <span class="text-muted fst-italic ms-1">(<?= htmlspecialchars($r['email'] ?? 'No email') ?>)</span>
                                                                    - <?= date('d/m/Y H:i', strtotime($r['fecha'])) ?>
                                                                </small>
                                                                <span class="text-dark"><?= htmlspecialchars($r['mensaje']) ?></span>
                                                            </div>
                                                            
                                                            <form method="POST" onsubmit="return confirm('¿Eliminar esta respuesta?');">
                                                                <input type="hidden" name="action" value="eliminar_respuesta">
                                                                <input type="hidden" name="id_comentario" value="<?= $id ?>">
                                                                <input type="hidden" name="id_respuesta" value="<?= $rId ?>">
                                                                <button type="submit" class="btn btn-sm btn-outline-danger border-0">
                                                                    <i class="bi bi-x-circle"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>

                                        <form method="POST">
                                            <input type="hidden" name="action" value="responder">
                                            <input type="hidden" name="id_padre" value="<?= $id ?>">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Agregar Respuesta Oficial:</label>
                                                <textarea name="respuesta" class="form-control" rows="2" placeholder="Escribe tu respuesta oficial aquí..." required></textarea>
                                            </div>
                                            <div class="text-end">
                                                <button type="submit" class="btn btn-primary btn-sm">Enviar Respuesta</button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
