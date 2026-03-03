<?php
include_once(__DIR__ . "/../../config/database.php");
include_once(__DIR__ . "/../../controladores/controlador_campamento.php");
include_once(__DIR__ . "/../../controladores/controlador_departamento.php");
include_once(__DIR__ . "/../../controladores/controlador_distrito.php");

verificarSesion();
verificarRol([1, 4]); // Nacional y Admin

$controladorCampamento = new controlador_campamento();
$controladorDepartamento = new controlador_departamento();
$controladorDistrito = new controlador_distrito();

$mensaje = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $fecha_inicio = $_POST['fecha_inicio'] ?? '';
    $fecha_fin = $_POST['fecha_fin'] ?? '';
    $fecha_limite = $_POST['fecha_limite_inscripcion'] ?? '';
    $lugar = $_POST['lugar'] ?? '';
    $costo = $_POST['costo'] ?? 0;
    $pago_minimo = $_POST['pago_minimo'] ?? null;
    $pago_minimo = empty($pago_minimo) ? null : $pago_minimo;
    $iddepartamento = $_POST['iddepartamento'] ?? '';
    $iddistrito = $_POST['iddistrito'] ?? '';
    $iddistrito = empty($iddistrito) ? null : $iddistrito;
    $estado = $_POST['estado'] ?? 'activo';

    if ($nombre && $tipo && $fecha_inicio && $fecha_fin && $fecha_limite && $iddepartamento) {
        $userId = $usuario['idusuario'] ?? $usuario['id'] ?? 1;
        
        try {
            $resultado = $controladorCampamento->crearCampamento(
                $nombre,
                $tipo,
                $descripcion,
                $fecha_inicio,
                $fecha_fin,
                $fecha_limite,
                $lugar,
                $costo,
                $pago_minimo,
                $iddepartamento,
                $iddistrito,
                $estado,
                $userId
            );

            if ($resultado && is_numeric($resultado)) {
                header("Location: index.php?url=lista_campamentos&success=1");
                exit();
            } else {
                // Registrar en log para debugging
                error_log("Fallo al crear campamento - Resultado: " . var_export($resultado, true));
                $mensaje = 'Error al crear el campamento. Revisa los logs del servidor.';
                $tipo_mensaje = 'danger';
            }
        } catch (Exception $e) {
            $mensaje = 'Error: ' . $e->getMessage();
            $tipo_mensaje = 'danger';
        } catch (PDOException $e) {
            $mensaje = 'Error de base de datos: ' . $e->getMessage();
            $tipo_mensaje = 'danger';
        }
    } else {
        $mensaje = 'Por favor complete todos los campos requeridos';
        $tipo_mensaje = 'warning';
    }
}

$departamentos = $controladorDepartamento->listarDepartamentos();
$distritos = $controladorDistrito->listarDistritos();
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard_admin">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php?url=lista_campamentos">Campamentos</a></li>
                    <li class="breadcrumb-item active">Nuevo Campamento</li>
                </ol>
            </nav>
            <h2 class="fw-bold">Nuevo Campamento</h2>
            <p class="text-muted">Crear un nuevo campamento o convención</p>
        </div>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show">
            <?= $mensaje ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Información del Campamento</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row g-3 mb-3">
                            <div class="col-md-9">
                                <label class="form-label fw-bold">Nombre del Campamento <span class="text-danger">*</span></label>
                                <input type="text" name="nombre" class="form-control" required placeholder="Ej: Campamento Nacional Juvenil 2024">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Tipo <span class="text-danger">*</span></label>
                                <select name="tipo" class="form-select" required>
                                    <option value="">Seleccione...</option>
                                    <option value="campamento">Campamento</option>
                                    <option value="convencion">Convención</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="4" placeholder="Descripción detallada del campamento..."></textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Departamento <span class="text-danger">*</span></label>
                                <select name="iddepartamento" class="form-select" required>
                                    <option value="">Seleccione...</option>
                                    <?php foreach ($departamentos as $dept): ?>
                                        <option value="<?= $dept['iddepartamento'] ?>">
                                            <?= htmlspecialchars($dept['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Distrito (Opcional)</label>
                                <select name="iddistrito" class="form-select">
                                    <option value="">Nacional (Todos los distritos)</option>
                                    <?php foreach ($distritos as $dist): ?>
                                        <option value="<?= $dist['iddistrito'] ?>">
                                            <?= htmlspecialchars($dist['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">Dejar vacío para campamento nacional</small>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Fecha Inicio <span class="text-danger">*</span></label>
                                <input type="date" name="fecha_inicio" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Fecha Fin <span class="text-danger">*</span></label>
                                <input type="date" name="fecha_fin" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Límite Inscripción <span class="text-danger">*</span></label>
                                <input type="date" name="fecha_limite_inscripcion" class="form-control" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Lugar</label>
                                <input type="text" name="lugar" class="form-control" placeholder="Ej: Centro Recreativo La Montaña">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Costo Total (USD) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="costo" id="costoTotal" class="form-control" step="0.01" min="0" value="0" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Anticipo Mínimo (USD)</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="pago_minimo" id="pagoMinimo" class="form-control" step="0.01" min="0" placeholder="Ej: 25.00">
                                </div>
                                <small class="text-muted">Dejar vacío para 50% del costo</small>
                            </div>
                        </div>                        <div class="mb-4">
                            <label class="form-label fw-bold">Estado <span class="text-danger">*</span></label>
                            <select name="estado" class="form-select" required>
                                <option value="activo" selected>Activo (Inscripciones abiertas)</option>
                                <option value="cerrado">Cerrado</option>
                                <option value="cancelado">Cancelado</option>
                            </select>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="index.php?url=lista_campamentos" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle me-2"></i>Crear Campamento
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Información</h6>
                    <div class="small">
                        <p class="mb-2"><i class="bi bi-check-circle text-success me-2"></i><strong>Campamento:</strong> Evento recreativo de varios días</p>
                        <p class="mb-2"><i class="bi bi-check-circle text-success me-2"></i><strong>Convención:</strong> Evento formal con conferencias</p>
                        <p class="mb-2"><i class="bi bi-check-circle text-success me-2"></i><strong>Nacional:</strong> Visible para todos los distritos si no seleccionas distrito específico</p>
                        <p class="mb-0"><i class="bi bi-check-circle text-success me-2"></i><strong>Estado Activo:</strong> Los miembros podrán inscribirse</p>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-lightbulb me-2"></i>Tips</h6>
                    <div class="small text-muted">
                        <p class="mb-2">• La fecha límite de inscripción debe ser antes de la fecha de inicio</p>
                        <p class="mb-2">• El costo puede ser 0 si el campamento es gratuito</p>
                        <p class="mb-0">• Puedes editar toda la información después de crear el campamento</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>