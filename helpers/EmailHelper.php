<?php
/**
 * Helper para enviar correos electrónicos con SMTP
 * Usa PHPMailer para envío SMTP confiable
 */

// Importar PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Cargar PHPMailer
require_once(__DIR__ . '/../vendor/PHPMailer/PHPMailer.php');
require_once(__DIR__ . '/../vendor/PHPMailer/SMTP.php');
require_once(__DIR__ . '/../vendor/PHPMailer/Exception.php');

// Cargar configuración
require_once(__DIR__ . '/../config/email_config.php');

class EmailHelper
{
    private $from_email;
    private $from_name;
    private $mailer;

    public function __construct()
    {
        $this->from_email = EMAIL_FROM_ADDRESS;
        $this->from_name = EMAIL_FROM_NAME;
    }

    /**
     * Configurar PHPMailer con SMTP
     */
    private function setupMailer()
    {
        $mail = new PHPMailer(true);

        try {
            // Configuración del servidor SMTP
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USERNAME;
            $mail->Password = SMTP_PASSWORD;
            $mail->SMTPSecure = SMTP_ENCRYPTION;
            $mail->Port = SMTP_PORT;
            $mail->CharSet = EMAIL_CHARSET;

            // Debug (solo si está activado)
            if (defined('SMTP_DEBUG') && SMTP_DEBUG) {
                $mail->SMTPDebug = SMTP::DEBUG_SERVER;
            }

            // Timeout
            if (defined('SMTP_TIMEOUT')) {
                $mail->Timeout = SMTP_TIMEOUT;
            }

            // Remitente
            $mail->setFrom($this->from_email, $this->from_name);

            // Formato HTML
            $mail->isHTML(true);

            return $mail;
        } catch (Exception $e) {
            error_log("Error configurando mailer: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Enviar código de verificación 2FA (mantiene compatibilidad)
     */
    public function enviarCodigo2FA($destinatario, $nombre_usuario, $codigo)
    {
        $mail = $this->setupMailer();
        if (!$mail) {
            return $this->modoDesarrollo($destinatario, $codigo);
        }

        try {
            $mail->addAddress($destinatario, $nombre_usuario);
            $mail->Subject = 'Código de Verificación - Iglesia de Dios';

            // Usar template de configuración
            $mail->Body = getEmailHeader('Código de Verificación') . '
                <p style="font-size: 16px; color: #333;">Hola <strong>' . htmlspecialchars($nombre_usuario) . '</strong>,</p>
                <p style="color: #666;">Has solicitado iniciar sesión o registrarte en el Sistema de la Iglesia de Dios.</p>
                <p style="color: #666; font-weight: bold;">Tu código de verificación es:</p>
                
                <div class="code-box">' . $codigo . '</div>
                
                <div class="info-box">
                    <strong>⚠️ Importante:</strong> Este código expirará en <strong>10 minutos</strong> y solo puede usarse una vez.
                </div>
                
                <p style="color: #666; font-size: 14px;">Si no solicitaste este código, ignora este mensaje y tu cuenta permanecerá segura.</p>
                <p style="color: #666; font-size: 14px;"><strong>Nunca compartas este código con nadie.</strong></p>
            ' . getEmailFooter();

            $mail->send();
            return true;

        } catch (Exception $e) {
            error_log("Error enviando código 2FA: " . $mail->ErrorInfo);
            return $this->modoDesarrollo($destinatario, $codigo);
        }
    }

    /**
     * Enviar email de bienvenida al confirmar registro
     */
    public function enviarBienvenida($destinatario, $nombre_usuario)
    {
        $mail = $this->setupMailer();
        if (!$mail) {
            return $this->modoDesarrollo($destinatario, "Email de bienvenida");
        }

        try {
            $mail->addAddress($destinatario, $nombre_usuario);
            $mail->Subject = '¡Bienvenido! Tu cuenta ha sido activada - Iglesia de Dios';

            $mail->Body = getEmailHeader('¡Bienvenido!') . '
                <p style="font-size: 18px; color: #333; text-align: center;">
                    <strong>¡Hola ' . htmlspecialchars($nombre_usuario) . '!</strong>
                </p>
                <p style="text-align: center; font-size: 16px; color: #666; margin: 20px 0;">
                    🎉 Tu cuenta ha sido <strong style="color: #741d2d;">activada exitosamente</strong>
                </p>
                
                <div class="info-box">
                    <p style="margin: 10px 0;"><strong>✅ Tu cuenta está lista</strong></p>
                    <p style="margin: 5px 0;">Ya puedes acceder a todas las funcionalidades del sistema:</p>
                    <ul style="margin: 10px 0; padding-left: 25px;">
                        <li>Inscribirte a campamentos y eventos</li>
                        <li>Ver tu agenda de actividades</li>
                        <li>Acceder a documentos y multimedia</li>
                        <li>Participar en los chats de grupo</li>
                    </ul>
                </div>
                
                <div style="text-align: center; margin: 30px 0;">
                    <a href="http://localhost/iglesia/vistas/visitas/login.php" class="btn">
                        🔐 Iniciar Sesión Ahora
                    </a>
                </div>
                
                <p style="color: #666; font-size: 14px; text-align: center;">
                    Si tienes alguna pregunta, no dudes en contactarnos.
                </p>
            ' . getEmailFooter();

            $mail->send();
            return true;

        } catch (Exception $e) {
            error_log("Error enviando bienvenida: " . $mail->ErrorInfo);
            return false;
        }
    }

    /**
     * Enviar confirmación de pago de campamento
     */
    public function enviarConfirmacionPago($destinatario, $nombre_usuario, $datos_pago)
    {
        $mail = $this->setupMailer();
        if (!$mail) {
            return $this->modoDesarrollo($destinatario, "Confirmación de pago");
        }

        try {
            $mail->addAddress($destinatario, $nombre_usuario);
            $mail->Subject = '¡Pago Confirmado! - ' . ($datos_pago['campamento'] ?? 'Inscripción');

            $es_pago_completo = ($datos_pago['saldo'] ?? 0) <= 0;
            $titulo = $es_pago_completo ? '¡Pago Completado!' : 'Pago Recibido';

            $mail->Body = getEmailHeader($titulo) . '
                <p style="font-size: 18px; color: #333;">Hola <strong>' . htmlspecialchars($nombre_usuario) . '</strong>,</p>
                <p style="color: #666; font-size: 16px;">
                    ' . ($es_pago_completo
                ? '¡Excelente noticia! Tu pago ha sido <strong style="color: #059669;">completado exitosamente</strong>.'
                : 'Hemos recibido tu pago correctamente.') . '
                </p>
                
                <div class="info-box" style="background: ' . ($es_pago_completo ? 'rgba(5, 150, 105, 0.1)' : 'rgba(251, 191, 36, 0.1)') . ';">
                    <h3 style="color: #741d2d; margin-top: 0;">📋 Detalles del Pago</h3>
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="padding: 8px 0; color: #666;"><strong>Campamento:</strong></td>
                            <td style="padding: 8px 0;">' . htmlspecialchars($datos_pago['campamento'] ?? 'N/A') . '</td>
                        </tr>
                        <tr>
                            <td style="padding: 8px 0; color: #666;"><strong>Referencia:</strong></td>
                            <td style="padding: 8px 0;"><code>' . htmlspecialchars($datos_pago['referencia'] ?? 'N/A') . '</code></td>
                        </tr>
                        <tr>
                            <td style="padding: 8px 0; color: #666;"><strong>Monto Pagado:</strong></td>
                            <td style="padding: 8px 0; color: #059669; font-weight: bold;">$' . number_format($datos_pago['monto'] ?? 0, 2) . '</td>
                        </tr>
                        ' . (($datos_pago['saldo'] ?? 0) > 0 ? '
                        <tr>
                            <td style="padding: 8px 0; color: #666;"><strong>Saldo Pendiente:</strong></td>
                            <td style="padding: 8px 0; color: #dc2626; font-weight: bold;">$' . number_format($datos_pago['saldo'], 2) . '</td>
                        </tr>
                        ' : '') . '
                        <tr>
                            <td style="padding: 8px 0; color: #666;"><strong>Fecha:</strong></td>
                            <td style="padding: 8px 0;">' . date('d/m/Y H:i:s') . '</td>
                        </tr>
                    </table>
                </div>
                
                <div style="text-align: center; margin: 30px 0;">
                    <a href="http://localhost/iglesia/vistas/usuario_registrado/mis_inscripciones.php" class="btn">
                        📝 Ver Mis Inscripciones
                    </a>
                </div>
                
                ' . ($es_pago_completo ? '
                <p style="text-align: center; color: #059669; font-weight: bold; font-size: 16px;">
                    ✅ Tu inscripción está completamente pagada. ¡Nos vemos en el campamento!
                </p>
                ' : '
                <p style="text-align: center; color: #666;">
                    Puedes pagar el saldo restante en cualquier momento desde "Mis Inscripciones".
                </p>
                ') . '
            ' . getEmailFooter();

            $mail->send();
            return true;

        } catch (Exception $e) {
            error_log("Error enviando confirmación de pago: " . $mail->ErrorInfo);
            return false;
        }
    }

    /**
     * Enviar confirmación de cambio de contraseña
     */
    public function enviarCambioPassword($destinatario, $nombre_usuario)
    {
        $mail = $this->setupMailer();
        if (!$mail) {
            return $this->modoDesarrollo($destinatario, "Confirmación de cambio de contraseña");
        }

        try {
            $mail->addAddress($destinatario, $nombre_usuario);
            $mail->Subject = 'Contraseña Actualizada - Iglesia de Dios';

            $mail->Body = getEmailHeader('Contraseña Actualizada') . '
                <p style="font-size: 18px; color: #333;">Hola <strong>' . htmlspecialchars($nombre_usuario) . '</strong>,</p>
                <p style="color: #666; font-size: 16px;">
                    Tu contraseña ha sido <strong style="color: #741d2d;">cambiada exitosamente</strong>.
                </p>
                
                <div class="info-box">
                    <h3 style="color: #741d2d; margin-top: 0;">🔒 Cambio de Contraseña Confirmado</h3>
                    <p style="margin: 10px 0;"><strong>Fecha y hora:</strong> ' . date('d/m/Y H:i:s') . '</p>
                    <p style="margin: 10px 0;">Si <strong>NO realizaste este cambio</strong>, contacta inmediatamente al administrador.</p>
                </div>
                
                <div style="text-align: center; margin: 30px 0;">
                    <a href="http://localhost/iglesia/vistas/visitas/login.php" class="btn">
                        🔐 Iniciar Sesión con Nueva Contraseña
                    </a>
                </div>
                
                <p style="color: #666; font-size: 14px; text-align: center;">
                    Este es un email automático de seguridad.
                </p>
            ' . getEmailFooter();

            $mail->send();
            return true;

        } catch (Exception $e) {
            error_log("Error enviando confirmación de cambio de contraseña: " . $mail->ErrorInfo);
            return false;
        }
    }

    /**
     * Modo desarrollo - Mostrar código en logs si SMTP falla
     */
    private function modoDesarrollo($destinatario, $info)
    {
        error_log("======================================");
        error_log("EMAIL (Modo Desarrollo - SMTP Falló)");
        error_log("Para: $destinatario");
        error_log("Info: $info");
        error_log("======================================");

        // Retornar true para no romper el flujo
        return true;
    }

    /**
     * Generar código de 6 dígitos
     */
    public static function generarCodigo()
    {
        return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }
}
?>