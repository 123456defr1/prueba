<?php
require_once __DIR__ . '/../config/config.php';
include_once(__DIR__ . "/../MODELO/modeloUsuario.php");

require_once __DIR__ . '/../config/config.php';

class ControladorUsuario
{
    private $modeloUsuario;

    public function __construct()
    {
        $this->modeloUsuario = new ModeloUsuario();
    }

    public function login()
    {
        if ($_POST) {
            $email = $_POST['email'];
            $PASSWORD = $_POST['PASSWORD'];

            $usuario = $this->modeloUsuario->login($email, $PASSWORD);

            if ($usuario) {
                session_start();
                $_SESSION['usuario'] = $usuario;
                $_SESSION['idusuario'] = $usuario['idusuario'];
                $_SESSION['idrol'] = $usuario['idrol'];
                $_SESSION['estado'] = $usuario['estado'];
                $_SESSION['distrito_id'] = $usuario['distrito_id'] ?? null;
                $_SESSION['idiglesia'] = $usuario['idiglesia'] ?? null;

                // Array de redirecciones por rol (claves como enteros)
                $redirects = [
                    4 => BASE_URL . 'vistas/admin/index.php',
                    2 => BASE_URL . 'vistas/distrital/index.php',
                    3 => BASE_URL . 'vistas/usuario_registrado/index.php',
                    1 => BASE_URL . 'vistas/nacional/index.php',
                ];

                $idrol = (int) $usuario['idrol']; // Asegurar que sea entero

                if (isset($redirects[$idrol])) {
                    header("Location: " . $redirects[$idrol]);
                    exit();
                } else {
                    return "Rol de usuario no reconocido (ID: $idrol)";
                }
            } else {
                return "Usuario o contraseña incorrectos";
            }
        }
    }

    public function verificar2FA($codigo_ingresado)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Verificar que hay una sesión 2FA pendiente
        if (!isset($_SESSION['2fa_pending']) || !$_SESSION['2fa_pending']) {
            return ['success' => false, 'message' => 'No hay verificación pendiente'];
        }

        // Verificar expiración
        if (time() > $_SESSION['2fa_expiracion']) {
            $this->limpiar2FA();
            return ['success' => false, 'message' => 'El código ha expirado. Por favor inicia sesión nuevamente.'];
        }

        // Verificar intentos
        if ($_SESSION['2fa_intentos'] >= 3) {
            $this->limpiar2FA();
            return ['success' => false, 'message' => 'Demasiados intentos fallidos. Por favor inicia sesión nuevamente.'];
        }

        // Verificar código
        if ($codigo_ingresado === $_SESSION['2fa_codigo']) {
            $usuario = $_SESSION['2fa_usuario'];

            // Limpiar datos 2FA
            $this->limpiar2FA();

            // Establecer sesión completa
            $_SESSION['usuario'] = $usuario;
            $_SESSION['idusuario'] = $usuario['idusuario'];
            $_SESSION['idrol'] = $usuario['idrol'];
            $_SESSION['estado'] = $usuario['estado'];
            $_SESSION['distrito_id'] = $usuario['distrito_id'] ?? null;
            $_SESSION['idiglesia'] = $usuario['idiglesia'] ?? null;

            // Array de redirecciones por rol
            $redirects = [
                4 => BASE_URL . 'vistas/admin/index.php',
                2 => BASE_URL . 'vistas/distrital/index.php',
                3 => BASE_URL . 'vistas/usuario_registrado/index.php',
                1 => BASE_URL . 'vistas/nacional/index.php',
            ];

            $idrol = (int) $usuario['idrol'];
            $redirect_url = $redirects[$idrol] ?? BASE_URL . 'vistas/visitas/login.php';

            return ['success' => true, 'redirect' => $redirect_url];
        } else {
            $_SESSION['2fa_intentos']++;
            $intentos_restantes = 3 - $_SESSION['2fa_intentos'];
            return ['success' => false, 'message' => "Código incorrecto. Te quedan $intentos_restantes intentos."];
        }
    }

    private function limpiar2FA()
    {
        unset($_SESSION['2fa_pending']);
        unset($_SESSION['2fa_codigo']);
        unset($_SESSION['2fa_usuario']);
        unset($_SESSION['2fa_expiracion']);
        unset($_SESSION['2fa_intentos']);
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();
        header("Location: " . BASE_URL . "vistas/visitas/login.php");
        exit();
    }


    public function listarUsuarios()
    {
        $usuarios = $this->modeloUsuario->listarUsuarios();
        return $usuarios;
    }

    public function verificarSesion()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }


        if (!isset($_SESSION['usuario'])) {
            header("Location: " . BASE_URL . "vistas/visitas/login.php");
            exit();
        }
        return $_SESSION['usuario'];
    }


    public function verificarRol($rolesPermitidos)
    {

        if (!isset($_SESSION['idrol']) || !in_array($_SESSION['idrol'], $rolesPermitidos)) {
            header("Location: " . BASE_URL . "vistas/error/sin_permisos.php");
            exit();
        }
    }

    public function nuevoUsuario($nombre, $email, $PASSWORD, $idrol, $estado, $iddistrito = null, $idiglesia = null, $iddepartamento = null)
    {
        // Convertir strings vacíos a null
        $iddistrito = !empty($iddistrito) ? $iddistrito : null;
        $idiglesia = !empty($idiglesia) ? $idiglesia : null;
        $iddepartamento = !empty($iddepartamento) ? $iddepartamento : null;
        // Validar que la contraseña no esté vacía
        if (empty($PASSWORD)) {
            throw new Exception("La contraseña no puede estar vacía");
        }

        // Validar que si es rol distrital (2) o miembro (3), tenga distrito asignado
        if (($idrol == 2 || $idrol == 3) && empty($iddistrito)) {
            throw new Exception("Los usuarios distritales y miembros deben tener un distrito asignado");
        }

        // Validar que el distrito exista si se proporciona
        if (!empty($iddistrito)) {
            require_once __DIR__ . '/../MODELO/modelo_distrito.php';
            $modeloDistrito = new modelo_distrito();
            $distrito = $modeloDistrito->obtenerPorId($iddistrito);
            if (!$distrito) {
                throw new Exception("El distrito seleccionado no existe. Por favor seleccione un distrito válido.");
            }
        }

        // Validar que la iglesia exista si se proporciona
        if (!empty($idiglesia)) {
            require_once __DIR__ . '/../MODELO/modelo_iglesia.php';
            $modeloIglesia = new modelo_iglesia();
            $iglesia = $modeloIglesia->getIglesiaPorId($idiglesia);
            if (!$iglesia) {
                throw new Exception("La iglesia seleccionada no existe. Por favor seleccione una iglesia válida.");
            }
        }

        $resultado = $this->modeloUsuario->existeUsuario($email);
        if (!$resultado) {
            $idrol = (int) $idrol;
            // El modelo se encarga del hash de la contraseña
            $this->modeloUsuario->nuevoUsuario($email, $nombre, $PASSWORD, $idrol, $estado, $iddistrito, $idiglesia, $iddepartamento);
        } else {
            throw new Exception("El email ya está registrado");
        }
    }


    public function editarUsuario($id_usuario, $nombre, $email, $PASSWORD, $estado, $idrol, $iddistrito = null, $idiglesia = null, $iddepartamento = null)
    {
        try {
            // Convertir strings vacíos a null
            $iddistrito = !empty($iddistrito) ? $iddistrito : null;
            $idiglesia = !empty($idiglesia) ? $idiglesia : null;
            $iddepartamento = !empty($iddepartamento) ? $iddepartamento : null;

            $idrol = (int) $idrol;

            $usuarioExistente = $this->modeloUsuario->getUsuarioPorId($id_usuario);
            if (!$usuarioExistente) {
                return ['status' => 'error', 'message' => 'Usuario no encontrado.'];
            }

            // Validar que si es rol distrital (2) o miembro (3), tenga distrito asignado
            if (($idrol == 2 || $idrol == 3) && empty($iddistrito)) {
                return ['status' => 'error', 'message' => 'Los usuarios distritales y miembros deben tener un distrito asignado.'];
            }

            // Validar que el distrito exista si se proporciona
            if (!empty($iddistrito)) {
                require_once __DIR__ . '/../MODELO/modelo_distrito.php';
                $modeloDistrito = new modelo_distrito();
                $distrito = $modeloDistrito->obtenerPorId($iddistrito);
                if (!$distrito) {
                    return ['status' => 'error', 'message' => 'El distrito seleccionado no existe.'];
                }
            }

            // Validar que la iglesia exista si se proporciona
            if (!empty($idiglesia)) {
                require_once __DIR__ . '/../MODELO/modelo_iglesia.php';
                $modeloIglesia = new modelo_iglesia();
                $iglesia = $modeloIglesia->getIglesiaPorId($idiglesia);
                if (!$iglesia) {
                    return ['status' => 'error', 'message' => 'La iglesia seleccionada no existe.'];
                }
            }

            $emailExistente = $this->modeloUsuario->existeUsuario($email);
            if ($emailExistente && $emailExistente['idusuario'] != $id_usuario) {
                return ['status' => 'error', 'message' => 'El email ya está registrado por otro usuario.'];
            }

            // El modelo se encarga del hash si se proporciona nueva contraseña
            $respuesta = $this->modeloUsuario->editarUsuario($id_usuario, $nombre, $email, $PASSWORD, $estado, $idrol, $iddistrito, $idiglesia, $iddepartamento);

            if ($respuesta) {
                return ['status' => 'success', 'message' => 'Usuario editado exitosamente.'];
            } else {
                return ['status' => 'error', 'message' => 'Error al editar el usuario.'];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error en el servidor: ' . $e->getMessage()];
        }
    }

    public function getUsuarioPorId($id)
    {
        $usuario = $this->modeloUsuario->getUsuarioPorId($id);

        // Agregar nombre del distrito (zona geográfica) y departamento (ministerio del usuario)
        if ($usuario) {
            try {
                require_once(__DIR__ . '/../config/database.php');
                $pdo = getConnection();

                // Obtener el nombre del distrito (zona geográfica)
                if (isset($usuario['distrito_id']) && $usuario['distrito_id']) {
                    $sql_distrito = "SELECT nombre FROM distrito WHERE iddistrito = :distrito_id";
                    $stmt = $pdo->prepare($sql_distrito);
                    $stmt->execute([':distrito_id' => $usuario['distrito_id']]);
                    $distrito_info = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($distrito_info) {
                        $usuario['distrito_nombre'] = $distrito_info['nombre'];
                    }
                }

                // Obtener el nombre del departamento (ministerio donde sirve el usuario)
                if (isset($usuario['iddepartamento']) && $usuario['iddepartamento']) {
                    $sql_dept = "SELECT nombre FROM departamento WHERE iddepartamento = :iddepartamento";
                    $stmt_dept = $pdo->prepare($sql_dept);
                    $stmt_dept->execute([':iddepartamento' => $usuario['iddepartamento']]);
                    $dept_info = $stmt_dept->fetch(PDO::FETCH_ASSOC);

                    if ($dept_info) {
                        $usuario['departamento_nombre'] = $dept_info['nombre'];
                    }
                }
            } catch (PDOException $e) {
                error_log("Error obteniendo info de distrito/departamento: " . $e->getMessage());
            }
        }

        return $usuario;
    }

    public function eliminarUsuario($id)
    {
        try {
            $resultado = $this->modeloUsuario->eliminarUsuario($id);
            if ($resultado) {
                return ['status' => 'success', 'message' => 'Usuario eliminado exitosamente.'];
            } else {
                return ['status' => 'error', 'message' => 'Error al eliminar el usuario.'];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Error en el servidor: ' . $e->getMessage()];
        }
    }

    public function garantizarPersonaUsuario($usuario)
    {
        // Verificar si el usuario ya tiene persona_id
        if (isset($usuario['persona_id']) && $usuario['persona_id']) {
            return $usuario['persona_id'];
        }

        require_once __DIR__ . '/../config/database.php';
        $pdo = getConnection();

        try {
            $pdo->beginTransaction();

            // Insertar nueva persona
            $stmt = $pdo->prepare("INSERT INTO persona (nombre, genero, fecha_nacimiento) VALUES (?, 'Masculino', CURDATE())");
            $stmt->execute([
                $usuario['nombre'] ?? 'Usuario'
            ]);
            $nueva_persona_id = $pdo->lastInsertId();

            if ($nueva_persona_id) {
                // Actualizar usuario con el id de la nueva persona
                $stmt = $pdo->prepare("UPDATE usuario SET persona_id = ? WHERE idusuario = ?");
                $stmt->execute([$nueva_persona_id, $usuario['idusuario']]);

                // Actualizar sesión si está activa
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                if (isset($_SESSION['usuario'])) {
                    $_SESSION['usuario']['persona_id'] = $nueva_persona_id;
                }

                $pdo->commit();
                return $nueva_persona_id;
            } else {
                $pdo->rollBack();
                return false;
            }
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("Error garantizando persona para usuario: " . $e->getMessage());
            return false;
        }
    }
}

function login()
{
    $controlador = new ControladorUsuario();
    return $controlador->login();
}

function logout()
{
    $controlador = new ControladorUsuario();
    return $controlador->logout();
}

function verificarSesion()
{
    $controlador = new ControladorUsuario();
    return $controlador->verificarSesion();
}

function verificarRol($roles)
{
    $controlador = new ControladorUsuario();
    return $controlador->verificarRol($roles);
}
?>