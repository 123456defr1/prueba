<?php

class ControladorPerfil
{
    private $modeloUsuario;
    private $mensaje = '';
    private $tipo_mensaje = '';

    public function __construct()
    {
        include_once(__DIR__ . "/../MODELO/modeloUsuario.php");
        $this->modeloUsuario = new ModeloUsuario();
    }

    /**
     * Procesar actualización de perfil
     */
    public function actualizarPerfil()
    {
        if (!isset($_POST['actualizar_perfil'])) {
            return;
        }

        $nombre = trim($_POST['nombre']);
        $email = trim($_POST['email']);
        $id_usuario = $_SESSION['usuario']['idusuario'];

        try {
            $resultado = $this->modeloUsuario->actualizarPerfil($id_usuario, $nombre, $email);

            if ($resultado) {
                $_SESSION['usuario']['nombre'] = $nombre;
                $_SESSION['usuario']['email'] = $email;
                $this->mensaje = "Perfil actualizado exitosamente";
                $this->tipo_mensaje = "success";
            } else {
                $this->mensaje = "Error al actualizar el perfil";
                $this->tipo_mensaje = "danger";
            }
        } catch (Exception $e) {
            $this->mensaje = "Error: " . $e->getMessage();
            $this->tipo_mensaje = "danger";
        }
    }

    /**
     * Procesar cambio de contraseña
     */
    public function cambiarPassword()
    {
        if (!isset($_POST['cambiar_password'])) {
            return;
        }

        $password_actual = $_POST['password_actual'];
        $password_nueva = $_POST['password_nueva'];
        $password_confirmar = $_POST['password_confirmar'];
        $id_usuario = $_SESSION['usuario']['idusuario'];

        // Validaciones
        if ($password_nueva !== $password_confirmar) {
            $this->mensaje = "Las contraseñas nuevas no coinciden";
            $this->tipo_mensaje = "danger";
            return;
        }

        if (strlen($password_nueva) < 6) {
            $this->mensaje = "La contraseña debe tener al menos 6 caracteres";
            $this->tipo_mensaje = "danger";
            return;
        }

        try {
            // Verificar contraseña actual
            $usuario_actual = $this->modeloUsuario->obtenerUsuarioPorId($id_usuario);

            if ($usuario_actual && password_verify($password_actual, $usuario_actual['PASSWORD'])) {
                $password_hash = password_hash($password_nueva, PASSWORD_DEFAULT);
                $resultado = $this->modeloUsuario->actualizarPassword($id_usuario, $password_hash);

                if ($resultado) {
                    $this->mensaje = "Contraseña actualizada exitosamente";
                    $this->tipo_mensaje = "success";
                } else {
                    $this->mensaje = "Error al actualizar la contraseña";
                    $this->tipo_mensaje = "danger";
                }
            } else {
                $this->mensaje = "La contraseña actual es incorrecta";
                $this->tipo_mensaje = "danger";
            }
        } catch (Exception $e) {
            $this->mensaje = "Error: " . $e->getMessage();
            $this->tipo_mensaje = "danger";
        }
    }

    /**
     * Obtener mensaje de resultado
     */
    public function getMensaje()
    {
        return $this->mensaje;
    }

    /**
     * Obtener tipo de mensaje
     */
    public function getTipoMensaje()
    {
        return $this->tipo_mensaje;
    }

    /**
     * Obtener datos del usuario actual
     */
    public function getDatosUsuario()
    {
        return [
            'nombre' => $_SESSION['usuario']['nombre'] ?? 'Usuario',
            'email' => $_SESSION['usuario']['email'] ?? 'N/A',
            'idusuario' => $_SESSION['usuario']['idusuario'] ?? 'N/A',
            'iniciales' => $this->getIniciales($_SESSION['usuario']['nombre'] ?? 'U')
        ];
    }

    /**
     * Obtener iniciales del nombre
     */
    private function getIniciales($nombre)
    {
        $iniciales = '';
        $palabras = explode(' ', $nombre);
        foreach (array_slice($palabras, 0, 2) as $palabra) {
            $iniciales .= strtoupper(substr($palabra, 0, 1));
        }
        return $iniciales;
    }
}
