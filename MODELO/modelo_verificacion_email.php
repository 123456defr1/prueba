<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_verificacion_email
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    /**
     * Crear una nueva verificación de email
     * @param string $email
     * @param string $codigo - Código de 6 dígitos
     * @param string $nombre
     * @param string $password - Ya debe venir hasheada
     * @param int|null $distrito_id
     * @param int|null $iglesia_id
     * @param string $tipo - 'registro' o 'recuperacion_password'
     * @param int $minutos_expiracion - Minutos de validez del código
     * @return int|false - ID de verificación o false si falla
     */
    public function crearVerificacion($email, $codigo, $nombre, $password, $distrito_id, $iglesia_id, $tipo = 'registro', $minutos_expiracion = 15)
    {
        try {
            // Obtener IP del usuario
            $ip = $_SERVER['REMOTE_ADDR'] ?? null;

            // Calcular fecha de expiración
            $fecha_expiracion = date('Y-m-d H:i:s', time() + ($minutos_expiracion * 60));

            $sql = "INSERT INTO verificacion_email 
                    (email, codigo, nombre, password_hash, distrito_id, iglesia_id, tipo, fecha_expiracion, ip_origen) 
                    VALUES (:email, :codigo, :nombre, :password_hash, :distrito_id, :iglesia_id, :tipo, :fecha_expiracion, :ip_origen)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':email' => $email,
                ':codigo' => $codigo,
                ':nombre' => $nombre,
                ':password_hash' => $password,
                ':distrito_id' => $distrito_id,
                ':iglesia_id' => $iglesia_id,
                ':tipo' => $tipo,
                ':fecha_expiracion' => $fecha_expiracion,
                ':ip_origen' => $ip
            ]);

            return $this->pdo->lastInsertId();

        } catch (PDOException $e) {
            error_log("Error en crearVerificacion: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener verificación pendiente por ID
     * @param int $idverificacion
     * @return array|false
     */
    public function obtenerPorId($idverificacion)
    {
        try {
            $sql = "SELECT * FROM verificacion_email WHERE idverificacion = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $idverificacion]);
            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en obtenerPorId: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener verificación pendiente por email (no verificada y no expirada)
     * @param string $email
     * @return array|false
     */
    public function obtenerVerificacionPendiente($email)
    {
        try {
            $sql = "SELECT * FROM verificacion_email 
                    WHERE email = :email 
                    AND verificado = 0 
                    AND fecha_expiracion > NOW()
                    ORDER BY fecha_creacion DESC 
                    LIMIT 1";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':email' => $email]);
            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en obtenerVerificacionPendiente: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Verificar si el código es correcto
     * @param int $idverificacion
     * @param string $codigo_ingresado
     * @return bool
     */
    public function verificarCodigo($idverificacion, $codigo_ingresado)
    {
        try {
            $verificacion = $this->obtenerPorId($idverificacion);

            if (!$verificacion) {
                return false;
            }

            // Verificar que no haya expirado
            if (strtotime($verificacion['fecha_expiracion']) < time()) {
                return false;
            }

            // Verificar que no esté ya verificado
            if ($verificacion['verificado'] == 1) {
                return false;
            }

            // Verificar código
            return $verificacion['codigo'] === $codigo_ingresado;

        } catch (Exception $e) {
            error_log("Error en verificarCodigo: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Incrementar contador de intentos fallidos
     * @param int $idverificacion
     * @return bool
     */
    public function incrementarIntentos($idverificacion)
    {
        try {
            $sql = "UPDATE verificacion_email 
                    SET intentos = intentos + 1 
                    WHERE idverificacion = :id";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':id' => $idverificacion]);

        } catch (PDOException $e) {
            error_log("Error en incrementarIntentos: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Marcar verificación como completada
     * @param int $idverificacion
     * @return bool
     */
    public function marcarComoVerificado($idverificacion)
    {
        try {
            $sql = "UPDATE verificacion_email 
                    SET verificado = 1, fecha_verificacion = NOW() 
                    WHERE idverificacion = :id";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':id' => $idverificacion]);

        } catch (PDOException $e) {
            error_log("Error en marcarComoVerificado: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Limpiar verificaciones expiradas (para cron job o mantenimiento)
     * @return int - Número de registros eliminados
     */
    public function limpiarExpirados()
    {
        try {
            $sql = "DELETE FROM verificacion_email 
                    WHERE verificado = 0 
                    AND fecha_expiracion < NOW()";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->rowCount();

        } catch (PDOException $e) {
            error_log("Error en limpiarExpirados: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Verificar si el email ya tiene una verificación pendiente
     * @param string $email
     * @return bool
     */
    public function tieneVerificacionPendiente($email)
    {
        $verificacion = $this->obtenerVerificacionPendiente($email);
        return $verificacion !== false;
    }

    /**
     * Obtener tiempo restante de expiración en segundos
     * @param int $idverificacion
     * @return int|false - Segundos restantes o false si expirado/no existe
     */
    public function getTiempoRestante($idverificacion)
    {
        try {
            $verificacion = $this->obtenerPorId($idverificacion);

            if (!$verificacion) {
                return false;
            }

            $tiempo_restante = strtotime($verificacion['fecha_expiracion']) - time();

            return $tiempo_restante > 0 ? $tiempo_restante : false;

        } catch (Exception $e) {
            error_log("Error en getTiempoRestante: " . $e->getMessage());
            return false;
        }
    }
}
?>