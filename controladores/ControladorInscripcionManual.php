<?php
/**
 * Controlador para manejo de inscripciones manuales por usuarios distritales
 */

class ControladorInscripcionManual
{
    private $modeloPersona;
    private $modeloCampamento;
    private $modeloIglesia;
    private $modeloDistrito;
    private $modeloDepartamento;
    private $controladorCampamento;
    private $controladorInscripcion;

    public function __construct()
    {
        require_once(__DIR__ . '/../MODELO/modelo_persona.php');
        require_once(__DIR__ . '/../MODELO/modelo_campamento.php');
        require_once(__DIR__ . '/../MODELO/modelo_iglesia.php');
        require_once(__DIR__ . '/../MODELO/modelo_distrito.php');
        require_once(__DIR__ . '/../MODELO/modelo_departamento.php');
        require_once(__DIR__ . '/controlador_campamento.php');
        require_once(__DIR__ . '/controlador_inscripcion.php');
        require_once(__DIR__ . '/../config/database.php');

        $this->modeloPersona = new modelo_persona();
        $this->modeloCampamento = new modelo_campamento();
        $this->modeloIglesia = new modelo_iglesia();
        $this->modeloDistrito = new modelo_distrito();
        $this->modeloDepartamento = new modelo_departamento();
        $this->controladorCampamento = new controlador_campamento();
        $this->controladorInscripcion = new ControladorInscripcion();
    }

    /**
     * Procesar inscripción manual
     */
    public function procesarInscripcionManual($datos, $idusuario)
    {
        try {
            // Validaciones
            $errores = $this->validarDatos($datos);

            if (!empty($errores)) {
                return [
                    'success' => false,
                    'message' => implode(', ', $errores),
                    'tipo' => 'danger'
                ];
            }

            // Calcular fecha de nacimiento a partir de la edad
            $edad = (int) $datos['edad'];
            $fecha_nacimiento = date('Y-m-d', strtotime("-$edad years"));

            // Preparar datos de la persona
            $datos_persona = [
                'nombre' => trim($datos['nombre']),
                'genero' => $datos['genero'],
                'fecha_nacimiento' => $fecha_nacimiento,
                'edad' => $edad,
                'dui' => !empty($datos['dui']) ? trim($datos['dui']) : null,
                'idtalla_de_camisa' => !empty($datos['idtalla_de_camisa']) ? $datos['idtalla_de_camisa'] : null
            ];

            // Si el usuario que crea la persona es distrital, asignar automáticamente su distrito
            if (isset($_SESSION['usuario']['distrito_id']) && $_SESSION['usuario']['distrito_id']) {
                $datos_persona['iddistrito'] = $_SESSION['usuario']['distrito_id'];
            }

            // Crear la persona
            $idpersona = $this->modeloPersona->crearPersona($datos_persona);

            if (!$idpersona) {
                return [
                    'success' => false,
                    'message' => 'Error al crear la persona. Intenta nuevamente.',
                    'tipo' => 'danger'
                ];
            }

            // Asociar con iglesia
            $this->modeloPersona->asociarConIglesia($idpersona, $datos['idiglesia']);

            // Verificar si ya está inscrito
            $yaInscrito = $this->controladorInscripcion->verificarInscripcion(
                $datos['idactividad'],
                $idpersona
            );

            if ($yaInscrito) {
                return [
                    'success' => false,
                    'message' => 'Persona creada pero ya estaba inscrita en este campamento.',
                    'tipo' => 'warning'
                ];
            }

            // Crear inscripción
            $metodo_pago = $datos['metodo_pago'] ?? 'efectivo_fisico';
            $monto = $datos['monto_pagado'] ?? 0;

            $idinscripcion = $this->controladorInscripcion->crearInscripcion(
                $datos['idactividad'],
                $idpersona,
                $idusuario,
                $metodo_pago,
                $monto
            );

            if (!$idinscripcion) {
                return [
                    'success' => false,
                    'message' => 'Persona creada pero error al inscribir en el campamento.',
                    'tipo' => 'warning'
                ];
            }

            // Actualizar estado a pagado
            $this->actualizarEstadoPago($idinscripcion);

            return [
                'success' => true,
                'message' => '¡Éxito! Persona creada e inscrita en el campamento con pago confirmado.',
                'tipo' => 'success'
            ];

        } catch (Exception $e) {
            error_log("Error en procesarInscripcionManual: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'tipo' => 'danger'
            ];
        }
    }

    /**
     * Validar datos del formulario
     */
    private function validarDatos($datos)
    {
        $errores = [];

        if (empty($datos['nombre'])) {
            $errores[] = 'El nombre es requerido';
        }
        if (empty($datos['genero'])) {
            $errores[] = 'El género es requerido';
        }
        if (empty($datos['edad']) || !is_numeric($datos['edad'])) {
            $errores[] = 'La edad es requerida y debe ser un número';
        }
        if (empty($datos['idiglesia'])) {
            $errores[] = 'La iglesia es requerida';
        }
        if (empty($datos['idactividad'])) {
            $errores[] = 'El campamento es requerido';
        }
        if (!empty($datos['edad']) && ($datos['edad'] < 0 || $datos['edad'] > 120)) {
            $errores[] = 'La edad debe estar entre 0 y 120 años';
        }

        return $errores;
    }

    /**
     * Actualizar estado de pago de inscripción a pagado
     */
    private function actualizarEstadoPago($idinscripcion)
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare("
            UPDATE inscripcion 
            SET estado_pago = 'pagado'
            WHERE idinscripcion = :idinscripcion
        ");
        $stmt->execute(['idinscripcion' => $idinscripcion]);
    }

    /**
     * Obtener campamentos disponibles
     */
    public function obtenerCampamentos()
    {
        return $this->controladorCampamento->listarCampamentos();
    }

    /**
     * Obtener departamentos
     */
    public function obtenerDepartamentos()
    {
        return $this->modeloDepartamento->obtenerTodos();
    }

    /**
     * Obtener distritos
     */
    public function obtenerDistritos($distrito_id = null)
    {
        if ($distrito_id) {
            $distrito = $this->modeloDistrito->obtenerPorId($distrito_id);
            return $distrito ? [$distrito] : [];
        }
        return $this->modeloDistrito->obtenerTodos();
    }

    /**
     * Obtener iglesias de un distrito
     */
    public function obtenerIglesias($distrito_id)
    {
        if (!$distrito_id) {
            return [];
        }
        return $this->modeloIglesia->obtenerPorDistrito($distrito_id);
    }

    /**
     * Obtener tallas de camisa
     */
    public function obtenerTallas()
    {
        $pdo = getConnection();
        $stmt = $pdo->query("SELECT * FROM talla_de_camisa ORDER BY idtalla_de_camisa");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>