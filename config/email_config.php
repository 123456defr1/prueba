<?php



define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587); // TLS
define('SMTP_ENCRYPTION', 'tls'); // o 'ssl' para puerto 465


define('SMTP_USERNAME', 'fpenatebarrera168@gmail.com'); // Email de Gmail
define('SMTP_PASSWORD', 'pnkkedciehiwgewf'); // App Password (sin espacios)

    // Información del remitente
define('EMAIL_FROM_ADDRESS', 'noreply@iglesiadedios.org');
define('EMAIL_FROM_NAME', 'Iglesia de Dios - El Salvador');

    // Email de respuesta (opcional)
define('EMAIL_REPLY_TO', 'contacto@iglesiadedios.org');


// Modo debug (activar solo en desarrollo)
define('SMTP_DEBUG', false); // true = mostrar logs detallados

// Timeout de conexión (segundos)
define('SMTP_TIMEOUT', 30);

// Charset
define('EMAIL_CHARSET', 'UTF-8');


function getEmailHeader($titulo = 'Iglesia de Dios')
{
    return '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
            body { 
                font-family: Arial, sans-serif; 
                background-color: #f4f4f4; 
                margin: 0; 
                padding: 0; 
            }
            .container { 
                max-width: 600px; 
                margin: 0 auto; 
                background-color: #ffffff; 
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
            }
            .header { 
                background: linear-gradient(135deg, #741d2d, #a02838); 
                color: white; 
                padding: 40px 30px; 
                text-align: center; 
            }
            .header h1 { 
                margin: 0; 
                font-size: 28px; 
                font-weight: 700;
            }
            .content { 
                padding: 40px 30px; 
            }
            .footer { 
                text-align: center; 
                color: #999; 
                font-size: 12px; 
                padding: 20px; 
                background: #f9fafb;
                border-top: 1px solid #eee; 
            }
            .btn { 
                display: inline-block; 
                padding: 15px 40px; 
                background: linear-gradient(135deg, #741d2d, #a02838);
                color: white; 
                text-decoration: none; 
                border-radius: 25px; 
                font-weight: bold; 
                margin: 20px 0;
            }
            .info-box {
                background: rgba(251, 191, 36, 0.1);
                border-left: 4px solid #fbbf24;
                padding: 15px;
                border-radius: 10px;
                margin: 20px 0;
            }
            .code-box { 
                background: linear-gradient(135deg, #fbbf24, #f59e0b); 
                color: #741d2d; 
                font-size: 42px; 
                font-weight: bold; 
                padding: 20px; 
                border-radius: 15px; 
                margin: 30px 0; 
                letter-spacing: 8px; 
                text-align: center;
                box-shadow: 0 4px 12px rgba(251, 191, 36, 0.3); 
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1> ' . htmlspecialchars($titulo) . '</h1>
            </div>
            <div class="content">
    ';
}


function getEmailFooter()
{
    $year = date('Y');
    return '
            </div>
            <div class="footer">
                <p>© ' . $year . ' Iglesia de Dios - El Salvador</p>
                <p>Este es un correo automático, por favor no responder.</p>
            </div>
        </div>
    </body>
    </html>
    ';
}

?>