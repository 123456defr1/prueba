<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_campamento_fotos
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    /**
     * Subir nueva foto
     */
    public function subirFoto($idcampamento, $ruta_imagen, $descripcion = null, $creadopor)
    {
        try {
            $sql = "INSERT INTO campamento_fotos (idcampamento, ruta_imagen, descripcion, creadopor)
                    VALUES (:idcampamento, :ruta_imagen, :descripcion, :creadopor)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':idcampamento' => $idcampamento,
                ':ruta_imagen' => $ruta_imagen,
                ':descripcion' => $descripcion,
                ':creadopor' => $creadopor
            ]);

            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error en subirFoto: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener foto por ID
     */
    public function obtenerFoto($idfoto)
    {
        try {
            $sql = "SELECT f.*, c.nombre as nombre_campamento, u.nombre as nombre_creador
                    FROM campamento_fotos f
                    INNER JOIN campamentos c ON f.idcampamento = c.idcampamento
                    LEFT JOIN usuario u ON f.creadopor = u.idusuario
                    WHERE f.idfoto = :idfoto";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idfoto' => $idfoto]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerFoto: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Listar fotos de un campamento
     */
    public function listarFotosCampamento($idcampamento)
    {
        try {
            $sql = "SELECT f.*, u.nombre as nombre_creador
                    FROM campamento_fotos f
                    LEFT JOIN usuario u ON f.creadopor = u.idusuario
                    WHERE f.idcampamento = :idcampamento
                    ORDER BY f.fecha_subida DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idcampamento' => $idcampamento]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en listarFotosCampamento: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Eliminar foto
     */
    public function eliminarFoto($idfoto)
    {
        try {
            // Obtener la ruta de la imagen antes de eliminar
            $foto = $this->obtenerFoto($idfoto);

            if (!$foto) {
                return false;
            }

            $sql = "DELETE FROM campamento_fotos WHERE idfoto = :idfoto";
            $stmt = $this->pdo->prepare($sql);
            $resultado = $stmt->execute([':idfoto' => $idfoto]);

            // Si se eliminó de la BD, intentar eliminar el archivo físico
            if ($resultado && file_exists($foto['ruta_imagen'])) {
                unlink($foto['ruta_imagen']);
            }

            return $resultado;
        } catch (PDOException $e) {
            error_log("Error en eliminarFoto: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar descripción de foto
     */
    public function actualizarDescripcion($idfoto, $descripcion)
    {
        try {
            $sql = "UPDATE campamento_fotos SET descripcion = :descripcion WHERE idfoto = :idfoto";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':idfoto' => $idfoto,
                ':descripcion' => $descripcion
            ]);
        } catch (PDOException $e) {
            error_log("Error en actualizarDescripcion: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Contar fotos de un campamento
     */
    public function contarFotos($idcampamento)
    {
        try {
            $sql = "SELECT COUNT(*) as total FROM campamento_fotos WHERE idcampamento = :idcampamento";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idcampamento' => $idcampamento]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado['total'] ?? 0;
        } catch (PDOException $e) {
            error_log("Error en contarFotos: " . $e->getMessage());
            return 0;
        }
    }
}
?>