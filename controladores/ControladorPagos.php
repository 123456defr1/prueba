<?php
/**
 * Controlador para procesamiento de pagos de inscripciones
 */

class ControladorPagos
{
    private $modeloInscripcion;
    private $modeloCampamento;
    private $pdo;

    public function __construct()
    {
        require_once(__DIR__ . '/../MODELO/modelo_inscripcion.php');
        require_once(__DIR__ . '/../MODELO/modelo_campamento.php');
        require_once(__DIR__ . '/../config/database.php');

        $this->modeloInscripcion = new modelo_inscripcion();
        $this->modeloCampamento = new modelo_campamento();
        $this->pdo = getConnection();
    }

    /**
     * Obtener datos completos de una inscripción para pago
     */
    public function obtenerDatosInscripcionPago($idinscripcion, $usuario_persona_id = null)
    {
        try {
            $inscripcion = $this->modeloInscripcion->obtenerInscripcion($idinscripcion);

            if (!$inscripcion) {
                return [
                    'success' => false,
                    'error' => 'Inscripción no encontrada'
                ];
            }

            // Verificar permisos si se proporciona persona_id
            if ($usuario_persona_id && $inscripcion['idpersona'] != $usuario_persona_id) {
                return [
                    'success' => false,
                    'error' => 'No tienes permiso para ver esta inscripción'
                ];
            }

            // Obtener datos del campamento
            $campamento = $this->modeloCampamento->obtenercampamento($inscripcion['idactividad']);

            return [
                'success' => true,
                'inscripcion' => $inscripcion,
                'campamento' => $campamento
            ];
        } catch (Exception $e) {
            error_log("Error obteniendo datos de inscripción: " . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Error al obtener datos de la inscripción'
            ];
        }
    }

    /**
     * Procesar pago de inscripción
     */
    public function procesarPago($idinscripcion, $metodo_pago, $archivo_comprobante = null)
    {
        try {
            $comprobante = null;

            // Manejar subida de comprobante si existe
            if ($metodo_pago === 'pago_digital' && $archivo_comprobante && $archivo_comprobante['error'] === UPLOAD_ERR_OK) {
                $resultado_upload = $this->subirComprobante($idinscripcion, $archivo_comprobante);

                if (!$resultado_upload['success']) {
                    return $resultado_upload;
                }

                $comprobante = $resultado_upload['ruta'];
            }

            // Determinar estado según método de pago
            $estado_pago = $this->determinarEstadoPago($metodo_pago, $comprobante);

            // Actualizar inscripción
            $resultado = $this->actualizarPagoInscripcion(
                $idinscripcion,
                $metodo_pago,
                $estado_pago,
                $comprobante
            );

            if ($resultado) {
                $mensaje = $this->obtenerMensajePago($metodo_pago);
                return [
                    'success' => true,
                    'message' => $mensaje,
                    'tipo' => 'success'
                ];
            }

            return [
                'success' => false,
                'message' => 'Error al registrar el pago',
                'tipo' => 'danger'
            ];
        } catch (Exception $e) {
            error_log("Error procesando pago: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'tipo' => 'danger'
            ];
        }
    }

    /**
     * Subir comprobante de pago
     */
    private function subirComprobante($idinscripcion, $archivo)
    {
        $upload_dir = __DIR__ . '/../uploads/comprobantes/';

        // Crear directorio si no existe
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // Validar tipo de archivo
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
        if (!in_array($archivo['type'], $allowed_types)) {
            return [
                'success' => false,
                'message' => 'Tipo de archivo no permitido. Solo se aceptan imágenes (JPG, PNG) o PDF.',
                'tipo' => 'danger'
            ];
        }

        // Validar tamaño (máximo 5MB)
        if ($archivo['size'] > 5 * 1024 * 1024) {
            return [
                'success' => false,
                'message' => 'El archivo es demasiado grande. Tamaño máximo: 5MB',
                'tipo' => 'danger'
            ];
        }

        $file_extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
        $file_name = 'comprobante_' . $idinscripcion . '_' . time() . '.' . $file_extension;
        $file_path = $upload_dir . $file_name;

        if (move_uploaded_file($archivo['tmp_name'], $file_path)) {
            return [
                'success' => true,
                'ruta' => 'uploads/comprobantes/' . $file_name
            ];
        }

        return [
            'success' => false,
            'message' => 'Error al subir el comprobante',
            'tipo' => 'danger'
        ];
    }

    /**
     * Determinar estado de pago según método
     */
    private function determinarEstadoPago($metodo_pago, $comprobante)
    {
        if ($metodo_pago === 'pago_efectivo') {
            return 'pendiente';
        } elseif ($metodo_pago === 'pago_digital' && $comprobante) {
            return 'pendiente'; // Pendiente de validación
        } elseif ($metodo_pago === 'wompi_online') {
            return 'pagado'; // Wompi confirma automáticamente
        }

        return 'pendiente';
    }

    /**
     * Actualizar pago en la base de datos
     */
    private function actualizarPagoInscripcion($idinscripcion, $metodo_pago, $estado_pago, $comprobante)
    {
        $sql = "UPDATE inscripcion 
                SET metodo_pago = :metodo_pago,
                    estado_pago = :estado_pago,
                    comprobante_pago = :comprobante
                WHERE idinscripcion = :idinscripcion";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':metodo_pago' => $metodo_pago,
            ':estado_pago' => $estado_pago,
            ':comprobante' => $comprobante,
            ':idinscripcion' => $idinscripcion
        ]);
    }

    /**
     * Obtener mensaje apropiado según método de pago
     */
    private function obtenerMensajePago($metodo_pago)
    {
        $mensajes = [
            'pago_efectivo' => 'Pago en efectivo registrado exitosamente. Recuerda realizar el pago a tu líder distrital o en la Nacional. Tu inscripción quedará confirmada cuando el administrador valide el pago.',
            'pago_digital' => 'Comprobante de pago subido exitosamente. Está pendiente de validación por el administrador.',
            'wompi_online' => 'Pago procesado exitosamente a través de Wompi. Tu inscripción está confirmada.'
        ];

        return $mensajes[$metodo_pago] ?? 'Pago registrado exitosamente. Está pendiente de validación.';
    }

    /**
     * Validar pago (para administradores)
     */
    public function validarPago($idinscripcion, $validado = true)
    {
        try {
            $estado = $validado ? 'validado' : 'rechazado';

            $sql = "UPDATE inscripcion 
                    SET estado_pago = :estado 
                    WHERE idinscripcion = :idinscripcion";

            $stmt = $this->pdo->prepare($sql);
            $resultado = $stmt->execute([
                ':estado' => $estado,
                ':idinscripcion' => $idinscripcion
            ]);

            if ($resultado) {
                return [
                    'success' => true,
                    'message' => 'Pago ' . ($validado ? 'validado' : 'rechazado') . ' exitosamente'
                ];
            }

            return [
                'success' => false,
                'message' => 'Error al actualizar el estado del pago'
            ];
        } catch (Exception $e) {
            error_log("Error validando pago: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }
}
?>