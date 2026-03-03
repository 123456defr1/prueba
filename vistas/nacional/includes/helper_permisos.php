<?php
/**
 * Helper de Permisos para Usuarios Nacionales
 * Maneja validación de acceso basado en departamento
 */

/**
 * Verificar que el usuario tiene permiso en el departamento especificado
 * @param int $iddepartamento_requerido ID del departamento a verificar
 * @return bool True si tiene permiso, False si no
 */
function verificarPermisoDepartamento($iddepartamento_requerido)
{
    $usuario = $_SESSION['usuario'] ?? null;

    if (!$usuario) {
        return false;
    }

    // Admin (rol 4) puede ver todo
    if (isset($usuario['idrol']) && $usuario['idrol'] == 4) {
        return true;
    }

    // Nacional (rol 1) debe estar en el mismo departamento
    if (isset($usuario['idrol']) && $usuario['idrol'] == 1) {
        $iddepartamento_usuario = $usuario['iddepartamento'] ?? null;
        return $iddepartamento_usuario == $iddepartamento_requerido;
    }

    return false;
}

/**
 * Obtener el departamento del usuario actualmente logueado
 * @return int|null ID del departamento o null si no tiene
 */
function obtenerDepartamentoUsuario()
{
    return $_SESSION['usuario']['iddepartamento'] ?? null;
}

/**
 * Redirigir con mensaje si no tiene acceso
 * @param string $mensaje Mensaje a mostrar
 * @param string $redireccion URL de redirección
 */
function denegarAcceso($mensaje = 'No tienes acceso a este recurso', $redireccion = 'index.php')
{
    $_SESSION['mensaje'] = ['tipo' => 'danger', 'texto' => $mensaje];
    header('Location: ' . $redireccion);
    exit();
}

/**
 * Verificar que el usuario es nacional
 * @return bool
 */
function esUsuarioNacional()
{
    $usuario = $_SESSION['usuario'] ?? null;
    return $usuario && isset($usuario['idrol']) && $usuario['idrol'] == 1;
}

/**
 * Verificar que el usuario es admin
 * @return bool
 */
function esUsuarioAdmin()
{
    $usuario = $_SESSION['usuario'] ?? null;
    return $usuario && isset($usuario['idrol']) && $usuario['idrol'] == 4;
}
