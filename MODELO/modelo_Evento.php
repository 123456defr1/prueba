<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_Evento
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }



    public function listarEventos()
    {
        // MODIFICACIÓN: Filtrar solo eventos futuros o del día
        $sql = "SELECT * FROM evento WHERE fecha >= CURDATE() ORDER BY tipo ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarEventosRecientes($limite = 3)
    {
        $sql = "SELECT * FROM evento ORDER BY fecha DESC, hora DESC LIMIT :limite";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarEventosPorDepartamento($iddepartamento)
    {
        $sql = "SELECT * FROM evento WHERE iddepartamento = :iddepartamento ORDER BY fecha DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':iddepartamento', $iddepartamento, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEventoPorId($idevento)
    {
        $sql = "SELECT * FROM evento WHERE idevento = :idevento";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':idevento', $idevento, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function nuevoEvento($tipo, $titulo, $foto, $lugar, $fecha, $hora, $iddistrito, $iddepartamento, $creadopor)
    {
        // Si el distrito es 0 (Nacional), lo guardamos como NULL
        if ($iddistrito == 0) {
            $iddistrito = null;
        } else {
            // Verificar si el distrito existe solo si NO es NULL
            $sql_check = "SELECT 1 FROM distrito WHERE iddistrito = :iddistrito";
            $stmt_check = $this->pdo->prepare($sql_check);
            $stmt_check->bindParam(':iddistrito', $iddistrito, PDO::PARAM_INT);
            $stmt_check->execute();

            if ($stmt_check->rowCount() === 0) {
                throw new Exception("El distrito especificado no existe");
            }
        }

        $sql = "INSERT INTO evento (tipo, titulo, foto, lugar, fecha, hora, iddistrito, iddepartamento, creadopor)
                VALUES (:tipo, :titulo, :foto, :lugar, :fecha, :hora, :iddistrito, :iddepartamento, :creadopor)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':tipo', $tipo, PDO::PARAM_STR);
        $stmt->bindParam(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindParam(':foto', $foto, PDO::PARAM_STR);
        $stmt->bindParam(':lugar', $lugar, PDO::PARAM_STR);
        $stmt->bindParam(':fecha', $fecha, PDO::PARAM_STR);
        $stmt->bindParam(':hora', $hora, PDO::PARAM_STR);
        $stmt->bindParam(':iddistrito', $iddistrito, PDO::PARAM_INT);
        $stmt->bindParam(':iddepartamento', $iddepartamento, PDO::PARAM_INT);
        $stmt->bindParam(':creadopor', $creadopor, PDO::PARAM_INT);

        if (!$stmt->execute()) {
            $error = $stmt->errorInfo();
            throw new Exception("Error al crear el evento: " . ($error[2] ?? 'Error desconocido'));
        }

        return $this->pdo->lastInsertId();
    }

    public function editarEvento($idevento, $tipo, $titulo, $foto, $lugar, $fecha, $hora, $iddistrito, $iddepartamento, $creadopor)
    {
        $sql = "UPDATE evento
            SET tipo = :tipo,
                titulo = :titulo,
                foto = :foto,
                lugar = :lugar,
                fecha = :fecha,
                hora = :hora,
                iddistrito = :iddistrito,
                iddepartamento = :iddepartamento,
                creadopor = :creadopor
            WHERE idevento = :idevento";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':idevento', $idevento, PDO::PARAM_INT);
        $stmt->bindParam(':tipo', $tipo, PDO::PARAM_STR);
        $stmt->bindParam(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindParam(':foto', $foto, PDO::PARAM_STR);
        $stmt->bindParam(':lugar', $lugar, PDO::PARAM_STR);
        $stmt->bindParam(':fecha', $fecha, PDO::PARAM_STR);
        $stmt->bindParam(':hora', $hora, PDO::PARAM_STR);
        $stmt->bindParam(':iddistrito', $iddistrito, PDO::PARAM_INT);
        $stmt->bindParam(':iddepartamento', $iddepartamento, PDO::PARAM_INT);
        $stmt->bindParam(':creadopor', $creadopor, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function eliminarEvento($idevento)
    {
        $sql = "DELETE FROM evento WHERE idevento = :idevento";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':idevento', $idevento, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function existeEventoMismoDiaHora($fecha, $hora)
    {
        $sql = "SELECT * FROM evento WHERE fecha = :fecha AND hora = :hora";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':fecha', $fecha, PDO::PARAM_STR);
        $stmt->bindParam(':hora', $hora, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    // ================= MÉTODOS DE GALERÍA =================

    public function obtenerFotosEvento($idevento)
    {
        $sql = "SELECT * FROM galeria_evento WHERE idevento = :idevento ORDER BY orden ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':idevento', $idevento, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregarFotosGaleria($idevento, $fotos)
    {
        $sql = "INSERT INTO galeria_evento (idevento, foto, orden) VALUES (:idevento, :foto, :orden)";
        $stmt = $this->pdo->prepare($sql);

        foreach ($fotos as $index => $foto) {
            $stmt->bindParam(':idevento', $idevento, PDO::PARAM_INT);
            $stmt->bindParam(':foto', $foto, PDO::PARAM_STR);
            $stmt->bindParam(':orden', $index, PDO::PARAM_INT);
            $stmt->execute();
        }
        return true;
    }

    public function eliminarFotoGaleria($idgaleria)
    {
        // Obtener ruta de la foto antes de eliminar
        $sql = "SELECT foto FROM galeria_evento WHERE idgaleria = :idgaleria";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':idgaleria', $idgaleria, PDO::PARAM_INT);
        $stmt->execute();
        $foto = $stmt->fetch(PDO::FETCH_ASSOC);

        // Eliminar archivo físico
        // CORRECCIÓN: Usar document root para ruta absoluta
        if ($foto && !empty($foto['foto'])) {
            $rutaFisica = $_SERVER['DOCUMENT_ROOT'] . $foto['foto'];
            if (file_exists($rutaFisica)) {
                unlink($rutaFisica);
            }
        }

        // Eliminar registro
        $sql = "DELETE FROM galeria_evento WHERE idgaleria = :idgaleria";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':idgaleria', $idgaleria, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // ================= ELIMINACIÓN AUTOMÁTICA =================

    public function eliminarEventosPasados()
    {
        // 1. Obtener eventos pasados que aún tienen foto o galería
        // Buscamos eventos con fecha < hoy Y (que tengan foto O tengan galería)
        // Nota: Si ya se limpiaron (foto IS NULL), no los procesamos de nuevo
        $sql = "SELECT e.idevento, e.foto 
                FROM evento e
                WHERE e.fecha < CURDATE() AND (e.foto IS NOT NULL AND e.foto != '')";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $archivosEliminados = 0;

        foreach ($eventos as $evento) {
            // A. Eliminar foto principal
            if (!empty($evento['foto'])) {
                $rutaFisica = $_SERVER['DOCUMENT_ROOT'] . $evento['foto'];
                if (file_exists($rutaFisica)) {
                    unlink($rutaFisica);
                    $archivosEliminados++;
                }
            }

            // B. Obtener y eliminar fotos de la galería de este evento
            $fotosGaleria = $this->obtenerFotosEvento($evento['idevento']);
            foreach ($fotosGaleria as $fotoG) {
                if (!empty($fotoG['foto'])) {
                    $rutaFisicaG = $_SERVER['DOCUMENT_ROOT'] . $fotoG['foto'];
                    if (file_exists($rutaFisicaG)) {
                        unlink($rutaFisicaG);
                        $archivosEliminados++;
                    }
                }
            }

            // C. Limpiar registros de galería
            $sqlDelGal = "DELETE FROM galeria_evento WHERE idevento = :idevento";
            $stmtDelGal = $this->pdo->prepare($sqlDelGal);
            $stmtDelGal->bindParam(':idevento', $evento['idevento'], PDO::PARAM_INT);
            $stmtDelGal->execute();

            // D. Actualizar evento: Quitar foto, pero MANTENER el registro (nombre, fecha, etc.)
            $sqlUpd = "UPDATE evento SET foto = NULL WHERE idevento = :idevento";
            $stmtUpd = $this->pdo->prepare($sqlUpd);
            $stmtUpd->bindParam(':idevento', $evento['idevento'], PDO::PARAM_INT);
            $stmtUpd->execute();
        }

        return [
            'eventos_procesados' => count($eventos),
            'archivos_eliminados' => $archivosEliminados
        ];
    }

}

?>