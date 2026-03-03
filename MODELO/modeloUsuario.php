<?php
include_once(__DIR__ . "/../config/database.php");

class ModeloUsuario
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }


    public function login($email, $PASSWORD)
    {
        // Obtener usuario por email
        $query = "SELECT * 
                  FROM usuario 
                  WHERE email = :email 
                    AND estado = 'activo'
                  LIMIT 1";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) {
            return false; // Usuario no encontrado
        }

        // Verificar contraseña - soporta tanto hasheada como texto plano
        $passwordValida = false;

        // Primero intentar con password_verify (contraseñas hasheadas)
        if (password_verify($PASSWORD, $usuario['PASSWORD'])) {
            $passwordValida = true;
        }
        // Si falla, intentar comparación directa (contraseñas en texto plano)
        elseif ($PASSWORD === $usuario['PASSWORD']) {
            $passwordValida = true;
        }

        if ($passwordValida) {
            return $usuario;
        }

        return false;
    }



    public function nuevoUsuario($email, $nombre, $PASSWORD, $idrol, $estado, $iddistrito = null, $idiglesia = null, $iddepartamento = null)
    {
        if ($this->existeUsuario($email)) {
            return false;
        }
        $queryValidarRol = "SELECT COUNT(*) FROM rol WHERE idrol = :idrol";
        $stmtValidar = $this->pdo->prepare($queryValidarRol);
        $stmtValidar->bindParam(':idrol', $idrol, PDO::PARAM_INT);
        $stmtValidar->execute();

        if ($stmtValidar->fetchColumn() == 0) {
            throw new Exception("El rol seleccionado no existe");
        }

        // Hashear contraseña antes de guardar
        $hashedPassword = password_hash($PASSWORD, PASSWORD_DEFAULT);

        $query = "INSERT INTO usuario (nombre, email, PASSWORD, idrol, estado, distrito_id, idiglesia, iddepartamento) 
              VALUES (:nombre, :email, :PASSWORD, :idrol, :estado, :distrito_id, :idiglesia, :iddepartamento)";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':PASSWORD', $hashedPassword);
        $stmt->bindParam(':estado', $estado);
        $stmt->bindParam(':idrol', $idrol, PDO::PARAM_INT);
        $stmt->bindParam(':distrito_id', $iddistrito, PDO::PARAM_INT);
        $stmt->bindParam(':idiglesia', $idiglesia, PDO::PARAM_INT);
        $stmt->bindParam(':iddepartamento', $iddepartamento, PDO::PARAM_INT);

        return $stmt->execute();
    }



    public function editarUsuario($idusuario, $nombre, $email, $PASSWORD, $estado, $idrol, $iddistrito = null, $idiglesia = null, $iddepartamento = null)
    {
        if (empty($PASSWORD)) {
            // No se cambia la contraseña, solo otros datos
            $query = "UPDATE usuario
                  SET nombre = :nombre,
                      email = :email,
                      estado = :estado,
                      idrol = :idrol,
                      distrito_id = :distrito_id,
                      idiglesia = :idiglesia,
                      iddepartamento = :iddepartamento
                  WHERE idusuario = :idusuario";

            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':idusuario', $idusuario);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':estado', $estado);
            $stmt->bindParam(':idrol', $idrol);
            $stmt->bindParam(':distrito_id', $iddistrito, PDO::PARAM_INT);
            $stmt->bindParam(':idiglesia', $idiglesia, PDO::PARAM_INT);
            $stmt->bindParam(':iddepartamento', $iddepartamento, PDO::PARAM_INT);
        } else {
            // Se cambia la contraseña, hashearla antes de guardar
            $hashedPassword = password_hash($PASSWORD, PASSWORD_DEFAULT);

            $query = "UPDATE usuario
                  SET nombre = :nombre,
                      email = :email,
                      PASSWORD = :PASSWORD,
                      estado = :estado,
                      idrol = :idrol,
                      distrito_id = :distrito_id,
                      idiglesia = :idiglesia,
                      iddepartamento = :iddepartamento
                  WHERE idusuario = :idusuario";

            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':idusuario', $idusuario);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':PASSWORD', $hashedPassword);
            $stmt->bindParam(':estado', $estado);
            $stmt->bindParam(':idrol', $idrol);
            $stmt->bindParam(':distrito_id', $iddistrito, PDO::PARAM_INT);
            $stmt->bindParam(':idiglesia', $idiglesia, PDO::PARAM_INT);
            $stmt->bindParam(':iddepartamento', $iddepartamento, PDO::PARAM_INT);
        }

        return $stmt->execute();
    }


    public function eliminarUsuario($idusuario)
    {
        $query = "DELETE FROM usuario WHERE idusuario = :idusuario";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idusuario', $idusuario);
        return $stmt->execute();
    }



    public function listarUsuarios()
    {
        $query = "SELECT * FROM usuario ORDER BY idusuario DESC";

        $stmt = $this->pdo->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



    public function getUsuarioPorId($idusuario)
    {

        $query = "SELECT idusuario, nombre, email, PASSWORD, estado, idrol, distrito_id, idiglesia, iddepartamento, persona_id
                  FROM usuario 
                  WHERE idusuario = :idusuario";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idusuario', $idusuario);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }



    public function existeUsuario($email)
    {
        $query = "SELECT * FROM usuario WHERE email = :email";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener usuario por email (para recuperación de contraseña)
     */
    public function getUsuarioPorEmail($email)
    {
        $query = "SELECT idusuario, nombre, email, PASSWORD, estado, idrol, distrito_id, idiglesia, iddepartamento
                  FROM usuario 
                  WHERE email = :email
                  LIMIT 1";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Actualizar contraseña por email (para recuperación de contraseña)
     */
    public function actualizarPasswordPorEmail($email, $nuevaPassword)
    {
        $hashedPassword = password_hash($nuevaPassword, PASSWORD_DEFAULT);

        $query = "UPDATE usuario 
                  SET PASSWORD = :PASSWORD 
                  WHERE email = :email";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':PASSWORD', $hashedPassword);
        $stmt->bindParam(':email', $email);

        return $stmt->execute();
    }

    /**
     * Actualizar perfil de usuario (nombre y email)
     */
    public function actualizarPerfil($idusuario, $nombre, $email)
    {
        $query = "UPDATE usuario 
                  SET nombre = :nombre,
                      email = :email
                  WHERE idusuario = :idusuario";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idusuario', $idusuario, PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);

        return $stmt->execute();
    }

    /**
     * Actualizar contraseña por ID de usuario
     */
    public function actualizarPassword($idusuario, $password_hash)
    {
        $query = "UPDATE usuario 
                  SET PASSWORD = :PASSWORD 
                  WHERE idusuario = :idusuario";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':PASSWORD', $password_hash);
        $stmt->bindParam(':idusuario', $idusuario, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * Obtener usuario por ID con contraseña (para verificación)
     */
    public function obtenerUsuarioPorId($idusuario)
    {
        $query = "SELECT idusuario, nombre, email, contrasena, PASSWORD, estado, idrol, distrito_id, idiglesia, iddepartamento
                  FROM usuario 
                  WHERE idusuario = :idusuario";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idusuario', $idusuario, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

?>