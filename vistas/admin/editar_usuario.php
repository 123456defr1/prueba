<?php

include_once(__DIR__ . "/../../controladores/controladorusuario.php");
include_once(__DIR__ . "/../../MODELO/modelo_distrito.php");
include_once(__DIR__ . "/../../MODELO/modelo_iglesia.php");

$sesion = verificarSesion();
verificarRol(['4']);
$controlador = new ControladorUsuario();
$modeloDistrito = new modelo_distrito();
$modeloIglesia = new modelo_iglesia();

$idUsuario = isset($_GET['idusuario']) ? intval($_GET['idusuario']) : 0;

$mensaje = '';
$tipo_mensaje = '';

// Validar que el ID sea válido
if ($idUsuario <= 0) {
    $mensaje = 'ID de usuario inválido';
    $tipo_mensaje = 'danger';
    $usuario = null;
} else {
    $usuario = $controlador->getUsuarioPorId($idUsuario);
    
    if (!$usuario) {
        $mensaje = 'Usuario no encontrado';
        $tipo_mensaje = 'danger';
    }
}

// Obtener datos para los selects
$distritos = $modeloDistrito->obtenerTodos();
$iglesias = $modeloIglesia->listarIglesias();

// Cargar departamentos
include_once(__DIR__ . "/../../config/database.php");
$pdo = getConnection();
$stmt_departamentos = $pdo->query("SELECT iddepartamento, nombre FROM departamento ORDER BY nombre");
$departamentos = $stmt_departamentos->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['guardar']) && $usuario) {
    try {
        $respuesta = $controlador->editarUsuario(
            $idUsuario, 
            $_POST['nombre'], 
            $_POST['email'],
            $_POST['password'],
            $_POST['estado'],
            $_POST['idrol'],
            !empty($_POST['distrito_id']) ? $_POST['distrito_id'] : null,
            !empty($_POST['idiglesia']) ? $_POST['idiglesia'] : null,
            !empty($_POST['iddepartamento']) ? $_POST['iddepartamento'] : null
        );
        
        if($respuesta['status'] === 'success'){
            $mensaje = $respuesta['message'];
            $tipo_mensaje = 'success';
            $usuario = $controlador->getUsuarioPorId($idUsuario);
        } else {
            $mensaje = $respuesta['message'];
            $tipo_mensaje = 'danger';
        }
    } catch (Exception $e) {
        $mensaje = 'Error: ' . htmlspecialchars($e->getMessage());
        $tipo_mensaje = 'danger';
    }
}
?>


    <style>
        :root{
            --primary-color:#741d2d;
            --primary-light:#a02838;
            --accent-gold:#fbbf24;
            --text-dark:#1f2937;
        }
        
        .form-container{
            max-width:1000px;
            margin:40px auto;
            padding:0 20px;
        }
        
        .form-card{
            background:white;
            border-radius:25px;
            box-shadow:0 10px 40px rgba(0,0,0,0.1);
            border:3px solid var(--accent-gold);
            overflow:hidden;
        }
        
        .form-header{
            background:linear-gradient(135deg,var(--primary-color),var(--primary-light));
            padding:30px;
            text-align:center;
            color:white;
            position:relative;
        }
        
        .form-header::before{
            content:'✏️';
            position:absolute;
            font-size:150px;
            opacity:0.1;
            top:-30px;
            right:20px;
        }
        
        .form-header h2{
            margin:0;
            font-weight:800;
            font-size:2rem;
            position:relative;
            z-index:2;
        }
        
        .form-header p{
            margin:10px 0 0;
            opacity:0.9;
            position:relative;
            z-index:2;
        }
        
        .user-id-badge{
            display:inline-block;
            background:rgba(255,255,255,0.2);
            padding:5px 15px;
            border-radius:20px;
            margin-top:10px;
            font-size:0.9rem;
        }
        
        .form-body{
            padding:40px;
        }
        
        .form-section{
            margin-bottom:30px;
            padding-bottom:30px;
            border-bottom:2px dashed #e5e7eb;
        }
        
        .form-section:last-child{
            border-bottom:none;
            margin-bottom:0;
            padding-bottom:0;
        }
        
        .form-section-title{
            color:var(--primary-color);
            font-weight:700;
            font-size:1.1rem;
            margin-bottom:20px;
            display:flex;
            align-items:center;
            gap:10px;
        }
        
        .form-label{
            font-weight:600;
            color:var(--text-dark);
            margin-bottom:8px;
            display:flex;
            align-items:center;
            gap:8px;
        }
        
        .form-control,.form-select{
            border:2px solid #e5e7eb;
            border-radius:12px;
            padding:12px 15px;
            font-size:0.95rem;
            transition:all 0.3s ease;
        }
        
        .form-control:focus,.form-select:focus{
            border-color:var(--accent-gold);
            box-shadow:0 0 0 3px rgba(251,191,36,0.1);
            outline:none;
        }
        
        .input-group-icon{
            position:relative;
        }
        
        .input-group-icon i{
            position:absolute;
            left:15px;
            top:50%;
            transform:translateY(-50%);
            color:#9ca3af;
            font-size:1.1rem;
        }
        
        .input-group-icon .form-control,
        .input-group-icon .form-select{
            padding-left:45px;
        }
        
        .alert-custom{
            border-radius:15px;
            padding:20px;
            margin-bottom:30px;
            border:none;
            box-shadow:0 4px 15px rgba(0,0,0,0.1);
        }
        
        .btn-save{
            background:linear-gradient(135deg,var(--primary-color),var(--primary-light));
            color:white;
            border:none;
            padding:14px 40px;
            border-radius:25px;
            font-weight:700;
            font-size:1.05rem;
            transition:all 0.3s ease;
            box-shadow:0 4px 15px rgba(116,29,45,0.3);
        }
        
        .btn-save:hover{
            transform:translateY(-3px);
            box-shadow:0 6px 20px rgba(116,29,45,0.4);
            color:white;
        }
        
        .btn-cancel{
            background:white;
            color:var(--text-dark);
            border:2px solid #e5e7eb;
            padding:14px 40px;
            border-radius:25px;
            font-weight:700;
            font-size:1.05rem;
            transition:all 0.3s ease;
            text-decoration:none;
            display:inline-block;
        }
        
        .btn-cancel:hover{
            border-color:var(--accent-gold);
            background:#fef3c7;
            color:var(--text-dark);
        }
        
        .hint-text{
            font-size:0.85rem;
            color:#6b7280;
            margin-top:5px;
            display:flex;
            align-items:center;
            gap:5px;
        }
        
        .required-star{
            color:#dc2626;
            font-weight:bold;
        }
        
        .role-preview{
            display:inline-block;
            padding:6px 12px;
            border-radius:20px;
            font-size:0.8rem;
            font-weight:600;
            margin-left:10px;
        }
    </style>

    <div class="form-container">
        <?php if (!$usuario && $mensaje): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-custom">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <?php echo $mensaje; ?>
                <br><br>
                <a href="index.php?url=lista_usuario" class="btn-cancel">Volver a la lista</a>
            </div>
        <?php else: ?>
            <div class="form-card">
                <div class="form-header">
                    <h2><i class="bi bi-pencil-square"></i> Editar Usuario</h2>
                    <p>Actualiza la información del usuario en el sistema</p>
                    <div class="user-id-badge">ID: #<?php echo $idUsuario; ?></div>
                </div>
                
                <div class="form-body">
                    <?php if ($mensaje): ?>
                        <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-custom">
                            <i class="bi bi-<?php echo $tipo_mensaje === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'; ?>"></i>
                            <?php echo $mensaje; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="post">
                        <!-- Información Personal -->
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="bi bi-person-circle"></i> Información Personal
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-person"></i> Nombre Completo
                                    <span class="required-star">*</span>
                                </label>
                                <div class="input-group-icon">
                                    <i class="bi bi-person"></i>
                                    <input type="text" name="nombre" class="form-control" 
                                           value="<?= htmlspecialchars($usuario['nombre'] ?? '') ?>" 
                                           placeholder="Nombre completo" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-envelope"></i> Correo Electrónico
                                    <span class="required-star">*</span>
                                </label>
                                <div class="input-group-icon">
                                    <i class="bi bi-envelope"></i>
                                    <input type="email" name="email" class="form-control" 
                                           value="<?= htmlspecialchars($usuario['email'] ?? '') ?>" 
                                           placeholder="usuario@ejemplo.com" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-key"></i> Nueva Contraseña
                                </label>
                                <div class="input-group-icon">
                                    <i class="bi bi-key"></i>
                                    <input type="password" name="password" class="form-control" 
                                           placeholder="Dejar vacío para mantener la actual">
                                </div>
                                <div class="hint-text">
                                    <i class="bi bi-info-circle"></i> Solo completa este campo si deseas cambiar la contraseña
                                </div>
                            </div>
                        </div>
                        
                        <!-- Rol y Permisos -->
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="bi bi-shield-check"></i> Rol y Permisos
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-award"></i> Rol del Usuario
                                    <span class="required-star">*</span>
                                </label>
                                <div class="input-group-icon">
                                    <i class="bi bi-award"></i>
                                    <select id="idrol" name="idrol" class="form-select" required>
                                        <option value="">Seleccione un rol</option>
                                        <option value="4" <?= ($usuario['idrol'] ?? '') == 4 ? 'selected' : '' ?>>👑 Administrador</option>
                                        <option value="1" <?= ($usuario['idrol'] ?? '') == 1 ? 'selected' : '' ?>>🌎 Nacional</option>
                                        <option value="2" <?= ($usuario['idrol'] ?? '') == 2 ? 'selected' : '' ?>>📍 Distrital</option>
                                        <option value="3" <?= ($usuario['idrol'] ?? '') == 3 ? 'selected' : '' ?>>👤 Miembro</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-toggle-on"></i> Estado
                                    <span class="required-star">*</span>
                                </label>
                                <div class="input-group-icon">
                                    <i class="bi bi-toggle-on"></i>
                                    <select name="estado" class="form-select" required>
                                        <option value="activo" <?= ($usuario['estado'] ?? '') === 'activo' ? 'selected' : '' ?>>✅ Activo</option>
                                        <option value="inactivo" <?= ($usuario['estado'] ?? '') === 'inactivo' ? 'selected' : '' ?>>❌ Inactivo</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Asignaciones -->
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="bi bi-geo-alt"></i> Asignaciones
                            </div>
                            
                            <div class="mb-3" id="distritoContainer">
                                <label class="form-label">
                                    <i class="bi bi-map"></i> Distrito
                                    <span class="required-star">*</span>
                                </label>
                                <div class="input-group-icon">
                                    <i class="bi bi-map"></i>
                                    <select id="distrito_id" name="distrito_id" class="form-select">
                                        <option value="">Seleccione un distrito</option>
                                        <?php foreach ($distritos as $distrito): ?>
                                            <option value="<?= $distrito['iddistrito'] ?>" 
                                                    <?= ($usuario['distrito_id'] ?? '') == $distrito['iddistrito'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($distrito['nombre']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="hint-text">
                                    <i class="bi bi-info-circle"></i> Requerido para usuarios distritales y miembros
                                </div>
                            </div>
                            
                            <div class="mb-3" id="iglesiaContainer">
                                <label class="form-label">
                                    <i class="bi bi-building"></i> Iglesia (Opcional)
                                </label>
                                <div class="input-group-icon">
                                    <i class="bi bi-building"></i>
                                    <select id="idiglesia" name="idiglesia" class="form-select">
                                        <option value="">Sin iglesia asignada</option>
                                        <?php foreach ($iglesias as $iglesia): ?>
                                            <option value="<?= $iglesia['id'] ?>" 
                                                    <?= ($usuario['idiglesia'] ?? '') == $iglesia['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($iglesia['nombre']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3" id="departamentoContainer" style="display:none;">
                                <label class="form-label">
                                    <i class="bi bi-pin-map"></i> Departamento
                                    <span class="required-star">*</span>
                                </label>
                                <div class="input-group-icon">
                                    <i class="bi bi-pin-map"></i>
                                    <select id="iddepartamento" name="iddepartamento" class="form-select">
                                        <option value="">Seleccione un departamento</option>
                                        <?php foreach ($departamentos as $dept): ?>
                                            <option value="<?= $dept['iddepartamento'] ?>" 
                                                    <?= ($usuario['iddepartamento'] ?? '') == $dept['iddepartamento'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($dept['nombre']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="hint-text">
                                    <i class="bi bi-info-circle"></i> Departamento al que pertenece el usuario distrital
                                </div>
                            </div>
                        </div>
                        
                        <!-- Botones -->
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="index.php?url=lista_usuario" class="btn-cancel">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" name="guardar" class="btn-save">
                                <i class="bi bi-save"></i> Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        document.getElementById('idrol').addEventListener('change', function() {
            const rol = this.value;
            const distritoContainer = document.getElementById('distritoContainer');
            const iglesiaContainer = document.getElementById('iglesiaContainer');
            const departamentoContainer = document.getElementById('departamentoContainer');
            const distritoSelect = document.getElementById('distrito_id');
            const departamentoSelect = document.getElementById('iddepartamento');
            
            // Rol Distrital (2) necesita distrito Y departamento
            if (rol == '2') {
                distritoContainer.style.display = 'block';
                distritoSelect.required = true;
                departamentoContainer.style.display = 'block';
                departamentoSelect.required = true;
                iglesiaContainer.style.display = 'block';
            }
            // Rol Miembro (3) solo necesita distrito e iglesia
            else if (rol == '3') {
                distritoContainer.style.display = 'block';
                distritoSelect.required = true;
                departamentoContainer.style.display = 'none';
                departamentoSelect.required = false;
                departamentoSelect.value = '';
                iglesiaContainer.style.display = 'block';
            }
            // Otros roles no necesitan estas asignaciones
            else {
                distritoContainer.style.display = 'none';
                distritoSelect.required = false;
                distritoSelect.value = '';
                departamentoContainer.style.display = 'none';
                departamentoSelect.required = false;
                departamentoSelect.value = '';
                iglesiaContainer.style.display = 'none';
                document.getElementById('idiglesia').value = '';
            }
        });
        
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('idrol').dispatchEvent(new Event('change'));
        });
    </script>