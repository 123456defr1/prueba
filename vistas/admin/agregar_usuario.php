<?php

include_once(__DIR__ . "/../../controladores/controladorusuario.php");
include_once(__DIR__ . "/../../config/database.php");
$usuario = verificarSesion();
verificarRol(['4']);
$controlador = new ControladorUsuario();

// Obtener distritos e iglesias
$pdo = getConnection();
$stmt_distritos = $pdo->query("SELECT iddistrito, nombre FROM distrito ORDER BY nombre");
$distritos = $stmt_distritos->fetchAll(PDO::FETCH_ASSOC);

$stmt_iglesias = $pdo->query("SELECT idiglesia, nombre FROM iglesia ORDER BY nombre");
$iglesias = $stmt_iglesias->fetchAll(PDO::FETCH_ASSOC);

$stmt_departamentos = $pdo->query("SELECT iddepartamento, nombre FROM departamento ORDER BY nombre");
$departamentos = $stmt_departamentos->fetchAll(PDO::FETCH_ASSOC);

$mensaje = '';
$tipo_mensaje = '';

if (isset($_POST['guardar'])) {
    try {
        $controlador->nuevoUsuario(
            $_POST['nombre'],
            $_POST['email'],
            $_POST['password'],
            $_POST['rol'],
            $_POST['estado'],
            !empty($_POST['iddistrito']) ? $_POST['iddistrito'] : null,
            !empty($_POST['idiglesia']) ? $_POST['idiglesia'] : null,
            !empty($_POST['iddepartamento']) ? $_POST['iddepartamento'] : null
        );
        $mensaje = 'Usuario creado exitosamente';
        $tipo_mensaje = 'success';
    } catch (Exception $e) {
        $mensaje = 'Error: ' . $e->getMessage();
        $tipo_mensaje = 'danger';
    }
}
?>


    <style>
        :root {
            --primary-color: #741d2d;
            --primary-light: #a02838;
            --accent-gold: #fbbf24;
            --text-dark: #1f2937;
        }

        /* 
        body {
            background: #f8f9fa;
        } 
        */

        .form-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }

        .form-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            padding: 25px 30px;
            color: white;
        }

        .form-header h2 {
            margin: 0;
            font-weight: 700;
            font-size: 1.6rem;
        }

        .form-header p {
            margin: 5px 0 0;
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .form-body {
            padding: 30px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
            display: block;
            font-size: 0.9rem;
        }

        .required-star {
            color: #dc2626;
        }

        .form-control,
        .form-select {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            outline: none;
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
        }

        .hint-text {
            font-size: 0.8rem;
            color: #6b7280;
            margin-top: 5px;
        }

        .section-divider {
            border: 0;
            border-top: 2px dashed #e5e7eb;
            margin: 25px 0;
        }

        .section-title {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.05rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 2px solid #f3f4f6;
        }

        .btn {
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-save {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            border: none;
            box-shadow: 0 2px 10px rgba(116, 29, 45, 0.3);
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(116, 29, 45, 0.4);
            color: white;
        }

        .btn-cancel {
            background: white;
            color: var(--text-dark);
            border: 2px solid #e5e7eb;
        }

        .btn-cancel:hover {
            border-color: var(--text-dark);
            background: #f9fafb;
        }

        .alert-custom {
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            border: none;
        }
    </style>

    <div class="container form-container">
        <div class="form-card">
            <div class="form-header">
                <h2><i class="bi bi-person-plus-fill"></i> Agregar Nuevo Usuario</h2>
                <p>Complete el formulario para crear un nuevo usuario en el sistema</p>
            </div>

            <div class="form-body">
                <?php if ($mensaje): ?>
                    <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-custom">
                        <i
                            class="bi bi-<?php echo $tipo_mensaje === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'; ?>"></i>
                        <?php echo $mensaje; ?>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <!-- Información Personal -->
                    <div class="section-title">
                        <i class="bi bi-person-circle"></i> Información Personal
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">
                                Nombre Completo <span class="required-star">*</span>
                            </label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ej: Juan Pérez"
                                required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Correo Electrónico <span class="required-star">*</span>
                            </label>
                            <input type="email" name="email" class="form-control" placeholder="usuario@ejemplo.com"
                                required>
                            <div class="hint-text">Este será el nombre de usuario para iniciar sesión</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Contraseña <span class="required-star">*</span>
                        </label>
                        <input type="password" name="password" class="form-control" placeholder="Mínimo 6 caracteres"
                            required>
                    </div>

                    <hr class="section-divider">

                    <!-- Rol y Permisos -->
                    <div class="section-title">
                        <i class="bi bi-shield-check"></i> Rol y Permisos
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">
                                Rol del Usuario <span class="required-star">*</span>
                            </label>
                            <select id="rol" name="rol" class="form-select" required>
                                <option value="">Seleccione un rol</option>
                                <option value="4">👑 Administrador</option>
                                <option value="1">🌎 Nacional</option>
                                <option value="2">📍 Distrital</option>
                                <option value="3">👤 Miembro</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Estado <span class="required-star">*</span>
                            </label>
                            <select name="estado" class="form-select" required>
                                <option value="activo">✅ Activo</option>
                                <option value="inactivo">❌ Inactivo</option>
                            </select>
                        </div>
                    </div>

                    <hr class="section-divider">

                    <!-- Asignaciones -->
                    <div class="section-title">
                        <i class="bi bi-geo-alt"></i> Asignaciones
                    </div>

                    <div class="form-group" id="distrito_field" style="display:none;">
                        <label class="form-label">
                            Distrito <span class="required-star">*</span>
                        </label>
                        <select id="iddistrito" name="iddistrito" class="form-select">
                            <option value="">Seleccione un distrito</option>
                            <?php foreach ($distritos as $distrito): ?>
                                <option value="<?= $distrito['iddistrito'] ?>">
                                    <?= htmlspecialchars($distrito['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="hint-text">Requerido para usuarios distritales y miembros</div>
                    </div>

                    <div class="form-group" id="departamento_section" style="display:none;">
                        <label class="form-label">
                            Departamento <span class="required-star">*</span>
                        </label>
                        <select id="iddepartamento" name="iddepartamento" class="form-select">
                            <option value="">Seleccione un departamento</option>
                            <?php foreach ($departamentos as $dept): ?>
                                <option value="<?= $dept['iddepartamento'] ?>">
                                    <?= htmlspecialchars($dept['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="hint-text">Departamento al que pertenece el usuario distrital</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Iglesia (Opcional)
                        </label>
                        <select name="idiglesia" class="form-select">
                            <option value="">Sin iglesia asignada</option>
                            <?php foreach ($iglesias as $iglesia): ?>
                                <option value="<?= $iglesia['idiglesia'] ?>">
                                    <?= htmlspecialchars($iglesia['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Botones -->
                    <div class="form-actions">
                        <a href="lista_usuario.php" class="btn btn-cancel">
                            <i class="bi bi-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" name="guardar" class="btn btn-save">
                            <i class="bi bi-save"></i> Guardar Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('rol').addEventListener('change', function () {
            const distritoField = document.getElementById('distrito_field');
            const distritoSelect = document.getElementById('iddistrito');
            const departamentoSection = document.getElementById('departamento_section');
            const departamentoSelect = document.getElementById('iddepartamento');

            // Rol Distrital (2) necesitadistrito Y departamento
            if (this.value === '2') {
                distritoField.style.display = 'block';
                distritoSelect.required = true;
                departamentoSection.style.display = 'block';
                departamentoSelect.required = true;
            }
            // Rol Miembro (3) solo necesita distrito
            else if (this.value === '3') {
                distritoField.style.display = 'block';
                distritoSelect.required = true;
                departamentoSection.style.display = 'none';
                departamentoSelect.required = false;
                departamentoSelect.value = '';
            }
            // Otros roles no necesitan distrito ni departamento
            else {
                distritoField.style.display = 'none';
                distritoSelect.required = false;
                distritoSelect.value = '';
                departamentoSection.style.display = 'none';
                departamentoSelect.required = false;
                departamentoSelect.value = '';
            }
        });

        // Ejecutar al cargar
        document.getElementById('rol').dispatchEvent(new Event('change'));
    </script>