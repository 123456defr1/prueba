<?php
require_once 'config/database.php';

class ModeloDashboard {
    private $pdo;

    public function __construct() {
        $this->pdo = getConnection();
    }

    public function getTotalActividades() {
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM actividad WHERE tipo IN ('campamento', 'convencion')");
        return $stmt->fetch()['total'];
    }

    public function getTotalChats() {
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM conversaciones WHERE tipo IN ('campamento', 'convencion')");
        return $stmt->fetch()['total'];
    }

    public function getTotalPagosAprobados() {
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM inscripcion WHERE estado_pago IN ('validado', 'pagado')");
        return $stmt->fetch()['total'];
    }

    public function getTotalUsuariosEnChats() {
        $stmt = $this->pdo->query("SELECT COUNT(DISTINCT idusuario) as total FROM participantes_conversacion pc INNER JOIN conversaciones c ON pc.idconversacion = c.idconversacion WHERE c.tipo IN ('campamento', 'convencion')");
        return $stmt->fetch()['total'];
    }

    public function getChatsPorDistrito() {
        $stmt = $this->pdo->query("
            SELECT c.idconversacion, c.titulo, c.tipo, c.estado, d.nombre as distrito,
                   (SELECT COUNT(*) FROM participantes_conversacion WHERE idconversacion = c.idconversacion) as participantes,
                   (SELECT COUNT(*) FROM mensajes_conversacion WHERE idconversacion = c.idconversacion) as mensajes
            FROM conversaciones c
            LEFT JOIN distrito d ON c.iddistrito = d.iddistrito
            WHERE c.tipo IN ('campamento', 'convencion')
            ORDER BY c.idconversacion DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPagosRecientes() {
        $stmt = $this->pdo->query("
            SELECT i.idinscripcion, u.nombre as usuario, a.nombre as actividad,
                   i.monto_pagado, i.estado_pago, i.fecha_inscripcion,
                   (SELECT COUNT(*) FROM participantes_conversacion pc
                    INNER JOIN conversaciones c ON pc.idconversacion = c.idconversacion
                    WHERE pc.idusuario = i.idusuario AND c.idactividad = i.idactividad
                    AND c.tipo IN ('campamento', 'convencion')) as en_chat
            FROM inscripcion i
            INNER JOIN usuario u ON i.idusuario = u.idusuario
            INNER JOIN actividad a ON i.idactividad = a.idactividad
            WHERE i.estado_pago != 'pendiente'
            ORDER BY i.fecha_inscripcion DESC
            LIMIT 10
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getActividadPorDistrito() {
        $stmt = $this->pdo->query("
            SELECT d.nombre as distrito,
                   COUNT(DISTINCT c.idconversacion) as chats,
                   COUNT(DISTINCT pc.idusuario) as usuarios,
                   (SELECT COUNT(*) FROM mensajes_conversacion mc
                    INNER JOIN conversaciones c2 ON mc.idconversacion = c2.idconversacion
                    WHERE c2.iddistrito = d.iddistrito) as mensajes
            FROM distrito d
            LEFT JOIN conversaciones c ON d.iddistrito = c.iddistrito
            LEFT JOIN participantes_conversacion pc ON c.idconversacion = pc.idconversacion
            WHERE c.tipo IN ('campamento', 'convencion') OR c.idconversacion IS NULL
            GROUP BY d.iddistrito
            ORDER BY mensajes DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUsuariosMasActivos() {
        $stmt = $this->pdo->query("
            SELECT u.nombre, r.rol,
                   (SELECT COUNT(*) FROM mensajes_conversacion mc
                    WHERE mc.id_emisor = u.idusuario OR mc.idusuario_emisor = u.idusuario) as mensajes,
                   (SELECT COUNT(DISTINCT idconversacion) FROM participantes_conversacion
                    WHERE idusuario = u.idusuario) as chats
            FROM usuario u
            INNER JOIN rol r ON u.idrol = r.idrol
            HAVING mensajes > 0
            ORDER BY mensajes DESC
            LIMIT 10
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
