<?php
include_once(__DIR__ . "/../config/database.php");

// ============================================
// MODELO: ModeloNotificacion.php
// ============================================
class ModeloNotificacion {
    private $pdo;

    public function __construct() {
        $this->pdo = getConnection();
    }

    // Crear nueva notificación
    public function crearNotificacion($tipo, $titulo, $mensaje, $idusuario_destino, $idactividad = null, $idinscripcion = null) {
        // Validar tipo de notificación
        $tipos_validos = ['inscripcion', 'pago', 'recordatorio', 'programa', 'general'];
        if (!in_array($tipo, $tipos_validos)) {
            $tipo = 'general';
        }

        $query = "INSERT INTO notificacion 
                  (tipo, titulo, mensaje, idactividad, idinscripcion) 
                  VALUES (:tipo, :titulo, :mensaje, :idactividad, :idinscripcion)";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':tipo', $tipo);
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':mensaje', $mensaje);
        $stmt->bindParam(':idactividad', $idactividad);
        $stmt->bindParam(':idinscripcion', $idinscripcion);

        if ($stmt->execute()) {
            return $this->pdo->lastInsertId();
        }
        
        return false;
    }

    // Obtener notificaciones de un usuario
    public function obtenerNotificacionesPorUsuario($idusuario, $limite = 20) {
        $query = "SELECT n.*, a.nombre as nombre_campamento
                  FROM notificacion n
                  INNER JOIN inscripcion i ON n.idinscripcion = i.idinscripcion
                  INNER JOIN persona p ON i.idpersona = p.idpersona
                  INNER JOIN usuario u ON p.idpersona = u.persona_id
                  LEFT JOIN actividad a ON n.idactividad = a.idactividad
                  WHERE u.idusuario = :idusuario
                  ORDER BY n.fecha_envio DESC
                  LIMIT :limite";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idusuario', $idusuario);
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener notificaciones no leídas
    public function obtenerNoLeidas($idusuario) {
        $query = "SELECT n.*, a.nombre as nombre_campamento
                  FROM notificacion n
                  INNER JOIN inscripcion i ON n.idinscripcion = i.idinscripcion
                  INNER JOIN persona p ON i.idpersona = p.idpersona
                  INNER JOIN usuario u ON p.idpersona = u.persona_id
                  LEFT JOIN actividad a ON n.idactividad = a.idactividad
                  WHERE u.idusuario = :idusuario AND n.leido = 0
                  ORDER BY n.fecha_envio DESC";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idusuario', $idusuario);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener una notificación por ID
    public function obtenerNotificacionPorId($idnotificacion) {
        $query = "SELECT n.*, a.nombre as nombre_campamento
                  FROM notificacion n
                  LEFT JOIN actividad a ON n.idactividad = a.idactividad
                  WHERE n.idnotificacion = :idnotificacion";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idnotificacion', $idnotificacion);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Marcar notificación como leída
    public function marcarComoLeida($idnotificacion) {
        $query = "UPDATE notificacion 
                  SET leido = 1 
                  WHERE idnotificacion = :idnotificacion";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idnotificacion', $idnotificacion);

        return $stmt->execute();
    }

    // Marcar todas las notificaciones como leídas
    public function marcarTodasLeidas($idusuario) {
        $query = "UPDATE notificacion n
                  INNER JOIN inscripcion i ON n.idinscripcion = i.idinscripcion
                  INNER JOIN persona p ON i.idpersona = p.idpersona
                  INNER JOIN usuario u ON p.idpersona = u.persona_id
                  SET n.leido = 1
                  WHERE u.idusuario = :idusuario AND n.leido = 0";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idusuario', $idusuario);

        return $stmt->execute();
    }

    // Contar notificaciones no leídas
    public function contarNoLeidas($idusuario) {
        try {
            $query = "SELECT COUNT(*) as total
                      FROM notificacion n
                      INNER JOIN inscripcion i ON n.idinscripcion = i.idinscripcion
                      INNER JOIN persona p ON i.idpersona = p.idpersona
                      INNER JOIN usuario u ON p.idpersona = u.persona_id
                      WHERE u.idusuario = :idusuario AND n.leido = 0";

            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':idusuario', $idusuario);
            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row['total'] ?? 0;
        } catch (Exception $e) {
            return 0;
        }
    }

    // Eliminar notificación
    public function eliminarNotificacion($idnotificacion) {
        $query = "DELETE FROM notificacion WHERE idnotificacion = :idnotificacion";
        
        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':idnotificacion', $idnotificacion);
        
        return $stmt->execute();
    }

    // Eliminar notificaciones antiguas (más de X días)
    public function eliminarAntiguas($dias = 30) {
        $query = "DELETE FROM notificacion 
                  WHERE fecha_envio < DATE_SUB(NOW(), INTERVAL :dias DAY)";
        
        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':dias', $dias, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    // Listar todas las notificaciones (para admin)
    public function listarNotificaciones($limite = 100) {
        $query = "SELECT n.*, a.nombre as nombre_campamento
                  FROM notificacion n
                  LEFT JOIN actividad a ON n.idactividad = a.idactividad
                  ORDER BY n.fecha_envio DESC
                  LIMIT :limite";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ============================================
    // MÉTODOS PARA NOTIFICACIONES AUTOMÁTICAS
    // ============================================

    // Notificación de confirmación de pago
    public function notificarConfirmacionPago($idusuario, $idactividad, $idinscripcion) {
        return $this->crearNotificacion(
            'pago',
            'Pago Confirmado',
            'Tu pago para el campamento ha sido confirmado exitosamente.',
            $idusuario,
            $idactividad,
            $idinscripcion
        );
    }

    // Notificación de recordatorio
    public function notificarRecordatorio($idusuario, $idactividad, $mensaje_personalizado) {
        return $this->crearNotificacion(
            'recordatorio',
            'Recordatorio de Campamento',
            $mensaje_personalizado,
            $idusuario,
            $idactividad,
            null
        );
    }

    // Notificación de código generado
    public function notificarCodigoGenerado($idusuario, $idactividad, $codigo) {
        return $this->crearNotificacion(
            'general',
            'Código de Pago Generado',
            "Tu código de pago es: {$codigo}. Úsalo para completar tu inscripción.",
            $idusuario,
            $idactividad,
            null
        );
    }

    // Notificación de pago validado
    public function notificarPagoValidado($idusuario, $idactividad, $idinscripcion) {
        return $this->crearNotificacion(
            'pago',
            'Pago Validado',
            'Tu pago físico ha sido validado por el administrador.',
            $idusuario,
            $idactividad,
            $idinscripcion
        );
    }

    // Notificación de inscripción exitosa
    public function notificarInscripcionExitosa($idusuario, $idcampamento, $idinscripcion) {
        return $this->crearNotificacion(
            'inscripcion_exitosa',
            'Inscripción Exitosa',
            '¡Te has inscrito exitosamente al campamento!',
            $idusuario,
            $idcampamento,
            $idinscripcion
        );
    }
}

?>