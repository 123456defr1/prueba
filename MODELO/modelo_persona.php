<?php
include_once(__DIR__ . "/../config/database.php");

class modelo_persona
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    public function listarIglesias()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM iglesia");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarDistritos()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM distrito");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarTallasCamisa()
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM talla_de_camisa");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    public function listarCondicionesMedicas()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM condicion_medica");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarActividades()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM actividad");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrarPersonaEInscripcion($datos)
    {
        try {
            $this->pdo->beginTransaction();

            $sql = "INSERT INTO persona (nombre, apellido, edad, genero, rol, estado, cantidad_pagos, monto_total, iglesia_id, distrito_id, usuario_id, talla_camisa_id, condicion_medica_id)
                    VALUES (:nombre, :apellido, :edad, :genero, :rol, :estado, :cantidad_pagos, :monto_total, :iglesia_id, :distrito_id, :usuario_id, :talla_camisa_id, :condicion_medica_id)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':nombre' => $datos['nombre'],
                ':apellido' => $datos['apellido'],
                ':edad' => $datos['edad'],
                ':genero' => $datos['genero'],
                ':rol' => $datos['rol'],
                ':estado' => $datos['estado'],
                ':cantidad_pagos' => $datos['cantidad_pagos'] ?? 0,
                ':monto_total' => $datos['monto_total'] ?? 0,
                ':iglesia_id' => $datos['iglesia_id'],
                ':distrito_id' => $datos['distrito_id'],
                ':usuario_id' => $datos['usuario_id'],
                ':talla_camisa_id' => $datos['talla_camisa_id'],
                ':condicion_medica_id' => $datos['condicion_medica_id']
            ]);

            $persona_id = $this->pdo->lastInsertId();

            $sql2 = "INSERT INTO inscripcion_actividad (persona_id, actividad_id, estado, observaciones)
                     VALUES (:persona_id, :actividad_id, :estado, :observaciones)";

            $stmt2 = $this->pdo->prepare($sql2);
            $stmt2->execute([
                ':persona_id' => $persona_id,
                ':actividad_id' => $datos['actividad_id'],
                ':estado' => $datos['estado_inscripcion'] ?? 'inscrito',
                ':observaciones' => $datos['observaciones'] ?? null
            ]);

            if (isset($datos['cantidad_pagos']) && $datos['cantidad_pagos'] > 0) {
                $sql3 = "INSERT INTO pago (persona_id, actividad_id, monto_total, fecha_pago)
                         VALUES (:persona_id, :actividad_id, :monto_total, NOW())";

                $stmt3 = $this->pdo->prepare($sql3);
                $stmt3->execute([
                    ':persona_id' => $persona_id,
                    ':actividad_id' => $datos['actividad_id'],
                    ':monto_total' => $datos['monto_total']
                ]);

                $pago_id = $this->pdo->lastInsertId();

                $sql4 = "INSERT INTO detalle_pago (pago_id, monto, metodo_pago, fecha_abono)
                         VALUES (:pago_id, :monto, :metodo_pago, NOW())";

                $stmt4 = $this->pdo->prepare($sql4);
                $stmt4->execute([
                    ':pago_id' => $pago_id,
                    ':monto' => $datos['cantidad_pagos'],
                    ':metodo_pago' => $datos['metodo_pago'] ?? 'efectivo'
                ]);
            }

            $this->pdo->commit();
            return $persona_id;

        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Error en registrarPersonaEInscripcion: " . $e->getMessage());
            return false;
        }
    }

    public function listarPersonaEInscripcion()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM persona WHERE estado = 'inscrito'");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function persona()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM persona");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarPersonasDetalladas()
    {
        $sql = "SELECT 
                    p.idpersona,
                    p.nombre,
                    p.fecha_nacimiento,
                    p.genero,
                    p.telefono,
                    p.dui
                FROM persona p
                ORDER BY p.nombre";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPersonaPorId($id)
    {
        try {
            $sql = "SELECT 
                        p.*, 
                        tc.talla,
                        YEAR(CURDATE()) - YEAR(p.fecha_nacimiento) - 
                        (DATE_FORMAT(CURDATE(), '%m%d') < DATE_FORMAT(p.fecha_nacimiento, '%m%d')) AS edad
                    FROM persona p
                    LEFT JOIN talla_de_camisa tc ON p.idtalla_de_camisa = tc.idtalla_de_camisa
                    WHERE p.idpersona = :id";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en obtenerPersonaPorId: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Crear una nueva persona
     */
    public function crearPersona($datos)
    {
        try {
            $sql = "INSERT INTO persona (
                        nombre, genero, fecha_nacimiento, edad, telefono, 
                        dui, idtalla_de_camisa, iddistrito
                    ) VALUES (
                        :nombre, :genero, :fecha_nacimiento, :edad, :telefono, 
                        :dui, :idtalla_de_camisa, :iddistrito
                    )";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':nombre' => $datos['nombre'],
                ':genero' => $datos['genero'],
                ':fecha_nacimiento' => $datos['fecha_nacimiento'],
                ':edad' => $datos['edad'],
                ':telefono' => $datos['telefono'] ?? null,
                ':dui' => $datos['dui'] ?? null,
                ':idtalla_de_camisa' => $datos['idtalla_de_camisa'] ?? null,
                ':iddistrito' => $datos['iddistrito'] ?? null
            ]);

            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error al crear persona: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Asociar persona con iglesia
     */
    public function asociarConIglesia($idpersona, $idiglesia)
    {
        try {
            $sql = "INSERT INTO persona_iglesia (idpersona, idiglesia) 
                    VALUES (:idpersona, :idiglesia)
                    ON DUPLICATE KEY UPDATE idiglesia = :idiglesia";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':idpersona' => $idpersona,
                ':idiglesia' => $idiglesia
            ]);
        } catch (PDOException $e) {
            error_log("Error al asociar persona con iglesia: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Editar una persona existente
     */
    public function editarPersona($id, $nombre, $apellido, $edad, $genero, $rol, $estado, $cantidad_pagos, $monto_total, $iglesia_id, $distrito_id, $usuario_id, $talla_camisa_id, $condicion_medica_id)
    {
        try {
            $sql = "UPDATE persona SET 
                        nombre = :nombre,
                        apellido = :apellido,
                        edad = :edad,
                        genero = :genero,
                        rol = :rol,
                        estado = :estado,
                        cantidad_pagos = :cantidad_pagos,
                        monto_total = :monto_total,
                        iglesia_id = :iglesia_id,
                        distrito_id = :distrito_id,
                        usuario_id = :usuario_id,
                        talla_camisa_id = :talla_camisa_id,
                        condicion_medica_id = :condicion_medica_id
                    WHERE idpersona = :id";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id' => $id,
                ':nombre' => $nombre,
                ':apellido' => $apellido,
                ':edad' => $edad,
                ':genero' => $genero,
                ':rol' => $rol,
                ':estado' => $estado,
                ':cantidad_pagos' => $cantidad_pagos,
                ':monto_total' => $monto_total,
                ':iglesia_id' => $iglesia_id,
                ':distrito_id' => $distrito_id,
                ':usuario_id' => $usuario_id,
                ':talla_camisa_id' => $talla_camisa_id,
                ':condicion_medica_id' => $condicion_medica_id
            ]);
        } catch (PDOException $e) {
            error_log("Error al editar persona: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener persona por ID de usuario
     */
    public function obtenerPersonaPorUsuario($idusuario)
    {
        try {
            $sql = "SELECT p.* FROM persona p 
                    INNER JOIN usuario u ON u.idpersona = p.idpersona 
                    WHERE u.idusuario = :idusuario";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':idusuario' => $idusuario]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener persona por usuario: " . $e->getMessage());
            return null;
        }
    }
}
?>