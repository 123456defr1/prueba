<?php
include_once(__DIR__ . "/../../config/database.php");
include_once(__DIR__ . "/../../controladores/controlador_campamento.php");
include_once(__DIR__ . "/../../controladores/controlador_agenda.php");
include_once(__DIR__ . "/../../controladores/controladorusuario.php");

$controladorCampamento = new controlador_campamento();
$controladorAgenda = new controlador_agenda();
$controladorUsuario = new controladorusuario();

$idcampamento = $_GET['id'] ?? 0;
$campamento = $controladorCampamento->obtenercampamento($idcampamento);

if (!$campamento) {
    header("Location: index.php?url=lista_campamentos");
    exit();
}

// Obtener lista de usuarios para asignar responsables
$usuarios = $controladorUsuario->listarUsuarios();

// Procesar acciones POST
$mensaje = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['accion'])) {

        // Función para validar fecha
        function validarFecha($fecha, $fecha_inicio, $fecha_fin)
        {
            $f = strtotime($fecha);
            $fi = strtotime($fecha_inicio);
            $ff = strtotime($fecha_fin);
            return ($f >= $fi && $f <= $ff);
        }

        // Función para validar hora (HH:MM y hora_fin puede ser vacía)
        function validarHora($hora)
        {
            return preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $hora);
        }

        // Agregar Actividad
        if ($_POST['accion'] == 'agregar') {
            $titulo = trim($_POST['titulo']);
            $descripcion = ''; // Campo removido del formulario
            $fecha = $_POST['fecha'];
            $hora_inicio = $_POST['hora_inicio'];
            $hora_fin = $_POST['hora_fin'];
            $tipo_actividad = $_POST['tipo_actividad'];
            $ubicacion = $_POST['ubicacion'] ?? null;
            $responsable_idusuario = !empty($_POST['responsable_idusuario']) ? $_POST['responsable_idusuario'] : null;

            // Validaciones
            if (empty($titulo)) {
                $mensaje = "El título es obligatorio";
                $tipo_mensaje = "danger";
            } elseif (!validarFecha($fecha, $campamento['fecha_inicio'], $campamento['fecha_fin'])) {
                $mensaje = "La fecha debe estar dentro del período del campamento";
                $tipo_mensaje = "danger";
            } elseif (!validarHora($hora_inicio)) {
                $mensaje = "Hora de inicio inválida";
                $tipo_mensaje = "danger";
            } elseif ($hora_fin && !validarHora($hora_fin)) {
                $mensaje = "Hora de fin inválida";
                $tipo_mensaje = "danger";
            } elseif ($responsable_idusuario && $controladorAgenda->verificarUsuarioAsignado($idcampamento, $responsable_idusuario)) {
                $mensaje = "Este usuario ya está asignado como responsable de otra actividad";
                $tipo_mensaje = "warning";
            } elseif ($hora_fin && $controladorAgenda->verificarConflictoHorario($idcampamento, $fecha, $hora_inicio, $hora_fin, $tipo_actividad)) {
                $mensaje = "Conflicto de horario: Ya existe otra actividad en ese horario (excepto talleres que pueden ser simultáneos)";
                $tipo_mensaje = "warning";
            } else {
                $resultado = $controladorAgenda->agregarActividad(
                    $idcampamento,
                    $titulo,
                    $descripcion,
                    $fecha,
                    $hora_inicio,
                    $hora_fin,
                    $tipo_actividad,
                    $ubicacion,
                    $responsable_idusuario
                );

                if ($resultado) {
                    $mensaje = "Actividad agregada correctamente";
                    $tipo_mensaje = "success";
                } else {
                    $mensaje = "Error al agregar actividad";
                    $tipo_mensaje = "danger";
                }
            }
        }
        // Guardar Orden
        elseif ($_POST['accion'] == 'guardar_orden') {
            $orden_items = json_decode($_POST['orden_items'], true);
            if ($orden_items && is_array($orden_items)) {
                $resultado = $controladorAgenda->actualizarOrden($orden_items);
                if ($resultado) {
                    $mensaje = "Orden actualizado correctamente";
                    $tipo_mensaje = "success";
                } else {
                    $mensaje = "Error al actualizar el orden";
                    $tipo_mensaje = "danger";
                }
            } else {
                $mensaje = "Orden inválido o vacío";
                $tipo_mensaje = "danger";
            }
        }
        // Actualizar Actividad
        elseif ($_POST['accion'] == 'actualizar') {
            $idagenda = $_POST['idagenda'];
            $titulo = trim($_POST['titulo']);
            $descripcion = ''; // Campo removido del formulario
            $fecha = $_POST['fecha'];
            $hora_inicio = $_POST['hora_inicio'];
            $hora_fin = $_POST['hora_fin'];
            $tipo_actividad = $_POST['tipo_actividad'];
            $ubicacion = $_POST['ubicacion'] ?? null;
            $responsable_idpersona = !empty($_POST['responsable_idpersona']) ? $_POST['responsable_idpersona'] : null;

            // Validaciones
            if (empty($titulo)) {
                $mensaje = "El título es obligatorio";
                $tipo_mensaje = "danger";
            } elseif (!validarFecha($fecha, $campamento['fecha_inicio'], $campamento['fecha_fin'])) {
                $mensaje = "La fecha debe estar dentro del período del campamento";
                $tipo_mensaje = "danger";
            } elseif (!validarHora($hora_inicio)) {
                $mensaje = "Hora de inicio inválida";
                $tipo_mensaje = "danger";
            } elseif ($hora_fin && !validarHora($hora_fin)) {
                $mensaje = "Hora de fin inválida";
                $tipo_mensaje = "danger";
            } else {
                $resultado = $controladorAgenda->actualizarActividad(
                    $idagenda,
                    $titulo,
                    $descripcion,
                    $fecha,
                    $hora_inicio,
                    $hora_fin,
                    $tipo_actividad,
                    $ubicacion,
                    $responsable_idpersona
                );

                if ($resultado) {
                    $mensaje = "Actividad actualizada correctamente";
                    $tipo_mensaje = "success";
                } else {
                    $mensaje = "Error al actualizar actividad";
                    $tipo_mensaje = "danger";
                }
            }
        }
        // Eliminar Actividad
        elseif ($_POST['accion'] == 'eliminar') {
            $idagenda = $_POST['idagenda'];
            $resultado = $controladorAgenda->eliminarActividad($idagenda);
            if ($resultado) {
                $mensaje = "Actividad eliminada";
                $tipo_mensaje = "success";
            } else {
                $mensaje = "Error al eliminar actividad";
                $tipo_mensaje = "danger";
            }
        }
    }
}

$agenda = $controladorAgenda->obtenerAgenda($idcampamento);
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard_admin">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php?url=lista_campamentos">Campamentos</a></li>
                    <li class="breadcrumb-item"><a
                            href="index.php?url=ver_campamento&id=<?= $idcampamento ?>"><?= htmlspecialchars($campamento['nombre']) ?></a>
                    </li>
                    <li class="breadcrumb-item active">Agenda</li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center">
                <h2><i class="bi bi-calendar-week me-2"></i>Agenda: <?= htmlspecialchars($campamento['nombre']) ?></h2>
                <a href="index.php?url=ver_campamento&id=<?= $idcampamento ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Volver
                </a>
            </div>
        </div>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show" role="alert">
            <?= $mensaje ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Formulario de Creación -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Nueva Actividad</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="accion" value="agregar">

                        <div class="mb-3">
                            <label class="form-label">Título</label>
                            <input type="text" name="titulo" class="form-control" required
                                placeholder="Ej: Culto de Apertura">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tipo <small class="text-muted">(Talleres pueden ser
                                    simultáneos)</small></label>
                            <select name="tipo_actividad" class="form-select" required>
                                <option value="culto">Culto</option>
                                <option value="taller">Taller</option>
                                <option value="recreacion">Recreación</option>
                                <option value="comida">Comida</option>
                                <option value="reunion">Reunión</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Fecha</label>
                            <input type="date" name="fecha" class="form-control" required
                                min="<?= $campamento['fecha_inicio'] ?>" max="<?= $campamento['fecha_fin'] ?>"
                                value="<?= $campamento['fecha_inicio'] ?>">
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Inicio</label>
                                <input type="time" name="hora_inicio" class="form-control" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">Fin</label>
                                <input type="time" name="hora_fin" class="form-control">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ubicación</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" name="ubicacion" class="form-control"
                                    placeholder="Ej: Auditorio Principal">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Responsable (Ayudante)</label>
                            <select name="responsable_idusuario" class="form-select">
                                <option value="">-- Seleccionar Responsable --</option>
                                <?php foreach ($usuarios as $usuario): ?>
                                    <option value="<?= $usuario['idusuario'] ?>">
                                        <?= htmlspecialchars($usuario['nombre'] . ' - ' . $usuario['email']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>



                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-plus-lg me-2"></i>Agregar a la Agenda
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Lista de Agenda (Drag & Drop + Edición) -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Itinerario <small class="text-muted">(Arrastra
                            para reordenar)</small></h5>
                    <form id="formGuardarOrden" method="POST" style="display: inline;">
                        <input type="hidden" name="accion" value="guardar_orden">
                        <input type="hidden" name="orden_items" id="inputOrdenItems">
                        <button type="button" onclick="guardarOrden()" class="btn btn-success text-white">
                            <i class="bi bi-check-circle me-2"></i>Confirmar Orden
                        </button>
                    </form>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($agenda)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x" style="font-size: 3rem;"></i>
                            <p class="mt-3">No hay actividades programadas aún.</p>
                        </div>
                    <?php else: ?>
                        <div id="lista-agenda" class="list-group list-group-flush">
                            <?php foreach ($agenda as $item): ?>
                                <div class="list-group-item p-3 item-agenda" data-id="<?= $item['idprograma'] ?>">
                                    <div class="d-flex align-items-center">
                                        <div class="handle me-3 text-muted" style="cursor: grab;">
                                            <i class="bi bi-grip-vertical fs-4"></i>
                                        </div>

                                        <div class="me-3 text-center" style="min-width: 80px;">
                                            <div class="fw-bold text-primary">
                                                <?= date('H:i', strtotime($item['hora_inicio'])) ?>
                                            </div>
                                            <?php if ($item['hora_fin']): ?>
                                                <div class="small text-muted"><?= date('H:i', strtotime($item['hora_fin'])) ?></div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between">
                                                <h6 class="mb-1 fw-bold"><?= htmlspecialchars($item['titulo']) ?></h6>
                                                <span class="badge bg-light text-dark border">
                                                    <?= date('d/m', strtotime($item['dia'])) ?>
                                                </span>
                                            </div>
                                            <div class="mb-1 small">
                                                <span
                                                    class="badge bg-secondary me-2"><?= ucfirst($item['tipo_actividad']) ?></span>
                                                <?php if ($item['ubicacion']): ?>
                                                    <span class="text-muted me-2"><i
                                                            class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($item['ubicacion']) ?></span>
                                                <?php endif; ?>
                                                <?php if ($item['nombre_responsable']): ?>
                                                    <span class="text-muted"><i
                                                            class="bi bi-person me-1"></i><?= htmlspecialchars($item['nombre_responsable']) ?></span>
                                                <?php endif; ?>
                                            </div>


                                        </div>

                                        <div class="ms-3">
                                            <button type="button" class="btn btn-sm btn-outline-primary border-0 me-1"
                                                onclick='abrirModalEditar(<?= json_encode($item) ?>)'>
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form method="POST" style="display: inline;"
                                                onsubmit="return confirm('¿Eliminar esta actividad?');">
                                                <input type="hidden" name="accion" value="eliminar">
                                                <input type="hidden" name="idagenda" value="<?= $item['idprograma'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger border-0">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Edición -->
<div class="modal fade" id="modalEditarActividad" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Actividad</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="accion" value="actualizar">
                    <input type="hidden" name="idagenda" id="edit_idagenda">

                    <div class="mb-3">
                        <label class="form-label">Título</label>
                        <input type="text" name="titulo" id="edit_titulo" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipo</label>
                        <select name="tipo_actividad" id="edit_tipo_actividad" class="form-select" required>
                            <option value="culto">Culto</option>
                            <option value="taller">Taller</option>
                            <option value="recreacion">Recreación</option>
                            <option value="comida">Comida</option>
                            <option value="reunion">Reunión</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Fecha</label>
                        <input type="date" name="fecha" id="edit_fecha" class="form-control" required
                            min="<?= $campamento['fecha_inicio'] ?>" max="<?= $campamento['fecha_fin'] ?>">
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Inicio</label>
                            <input type="time" name="hora_inicio" id="edit_hora_inicio" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Fin</label>
                            <input type="time" name="hora_fin" id="edit_hora_fin" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ubicación</label>
                        <input type="text" name="ubicacion" id="edit_ubicacion" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Responsable (Ayudante)</label>
                        <select name="responsable_idusuario" id="edit_responsable" class="form-select">
                            <option value="">-- Seleccionar Responsable --</option>
                            <?php foreach ($usuarios as $usuario): ?>
                                <option value="<?= $usuario['idusuario'] ?>">
                                    <?= htmlspecialchars($usuario['nombre'] . ' - ' . $usuario['email']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>


                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SortableJS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>

<style>
    /* Animación de highlight para elemento recién agregado */
    @keyframes highlight-fade {
        0% {
            background-color: #d4edda;
            border-left: 4px solid #28a745;
        }

        50% {
            background-color: #d4edda;
            border-left: 4px solid #28a745;
        }

        100% {
            background-color: transparent;
            border-left: 4px solid transparent;
        }
    }

    .nuevo-item {
        animation: highlight-fade 3s ease-in-out;
    }

    .item-agenda:hover {
        background-color: #f8f9fa;
    }
</style>

<script>
    // Inicializar Drag & Drop
    var el = document.getElementById('lista-agenda');
    if (el) {
        var sortable = Sortable.create(el, {
            handle: '.handle',
            animation: 150,
            ghostClass: 'bg-light',
            dataIdAttr: 'data-id',
            onEnd: function (evt) {
                console.log('Actividad movida de posición ' + evt.oldIndex + ' a ' + evt.newIndex);
            }
        });
    }

    // Función para guardar el orden
    function guardarOrden() {
        if (!sortable) {
            alert('No se pudo inicializar el orden');
            return;
        }
        var orden = sortable.toArray();
        if (orden.length === 0) {
            alert('No hay actividades para ordenar');
            return;
        }
        document.getElementById('inputOrdenItems').value = JSON.stringify(orden);
        document.getElementById('formGuardarOrden').submit();
    }

    // Función para abrir modal de edición
    function abrirModalEditar(item) {
        console.log('Datos recibidos:', item);

        document.getElementById('edit_idagenda').value = item.idprograma || '';
        document.getElementById('edit_titulo').value = item.titulo || '';
        document.getElementById('edit_tipo_actividad').value = item.tipo_actividad || '';
        document.getElementById('edit_fecha').value = item.dia || '';
        document.getElementById('edit_hora_inicio').value = item.hora_inicio || '';
        document.getElementById('edit_hora_fin').value = item.hora_fin || '';
        document.getElementById('edit_ubicacion').value = item.ubicacion || '';
        document.getElementById('edit_responsable').value = item.responsable_idusuario || '';


        // Abrir modal
        var modal = new bootstrap.Modal(document.getElementById('modalEditarActividad'));
        modal.show();
    }

    // Scroll automático a elemento recién agregado
    <?php if (isset($id_nueva_actividad) && $id_nueva_actividad): ?>
        window.addEventListener('DOMContentLoaded', function () {
            setTimeout(function () {
                var elemento = document.querySelector('[data-id="<?= $id_nueva_actividad ?>"]');
                if (elemento) {
                    elemento.classList.add('nuevo-item');
                    elemento.scrollIntoView({ behavior: 'smooth', block: 'center' });

                    setTimeout(function () {
                        elemento.classList.remove('nuevo-item');
                    }, 3000);
                }
            }, 500);
        });
    <?php endif; ?>
</script>