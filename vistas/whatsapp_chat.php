<?php
session_start();

// Verificar autenticación
if (!isset($_SESSION['usuario'])) {
    header("Location: vistas/visitas/login.php");
    exit();
}

$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat de Soporte - WhatsApp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .chat-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .chat-header {
            background: linear-gradient(135deg, #128C7E 0%, #075E54 100%);
            color: white;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .chat-header i {
            font-size: 2rem;
        }

        .chat-body {
            padding: 30px;
            text-align: center;
        }

        .whatsapp-icon {
            font-size: 5rem;
            color: #25D366;
            margin-bottom: 20px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        .contact-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            margin: 20px 0;
            transition: all 0.3s ease;
        }

        .contact-card:hover {
            background: #e9ecef;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-whatsapp {
            background: #25D366;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);
        }

        .btn-whatsapp:hover {
            background: #128C7E;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.4);
        }

        .btn-back {
            background: white;
            color: #128C7E;
            border: 2px solid #128C7E;
        }

        .btn-back:hover {
            background: #128C7E;
            color: white;
        }

        .support-hours {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: left;
        }
    </style>
</head>

<body>
    <div class="chat-container">
        <div class="chat-header">
            <div>
                <h4 class="mb-0">
                    <i class="bi bi-whatsapp me-2"></i>
                    Chat de Soporte
                </h4>
            </div>
            <a href="javascript:history.back()" class="btn btn-sm btn-light">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>

        <div class="chat-body">
            <i class="bi bi-whatsapp whatsapp-icon"></i>

            <h2 class="mb-3">¿Necesitas Ayuda?</h2>
            <p class="text-muted mb-4">
                Contáctanos vía WhatsApp y te responderemos lo antes posible
            </p>

            <!-- Horario de Atención -->
            <div class="support-hours">
                <h6 class="fw-bold mb-2">
                    <i class="bi bi-clock-fill text-warning me-2"></i>
                    Horario de Atención
                </h6>
                <p class="mb-1"><strong>Lunes a Viernes:</strong> 8:00 AM - 5:00 PM</p>
                <p class="mb-0"><strong>Sábados:</strong> 9:00 AM - 1:00 PM</p>
                <small class="text-muted">Fuera de horario responderemos al siguiente día hábil</small>
            </div>

            <!-- Tarjeta de Contacto Principal -->
            <div class="contact-card">
                <h5 class="fw-bold mb-3">Soporte Técnico</h5>
                <p class="text-muted mb-3">
                    <i class="bi bi-person-circle me-2"></i>
                    Equipo de Soporte - Iglesia de Dios
                </p>
                <a href="https://wa.me/50378901234?text=Hola,%20necesito%20ayuda%20con%20el%20sistema%20de%20la%20iglesia"
                    class="btn btn-whatsapp" target="_blank">
                    <i class="bi bi-whatsapp"></i>
                    Abrir Chat de WhatsApp
                </a>
            </div>

            <!-- Información Adicional -->
            <div class="mt-4">
                <h6 class="fw-bold mb-3">¿Sobre qué podemos ayudarte?</h6>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 border rounded">
                            <i class="bi bi-people-fill text-primary fs-3"></i>
                            <p class="small mb-0 mt-2">Inscripciones</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 border rounded">
                            <i class="bi bi-credit-card-fill text-success fs-3"></i>
                            <p class="small mb-0 mt-2">Pagos</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 border rounded">
                            <i class="bi bi-tree-fill text-info fs-3"></i>
                            <p class="small mb-0 mt-2">Campamentos</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 border rounded">
                            <i class="bi bi-question-circle-fill text-warning fs-3"></i>
                            <p class="small mb-0 mt-2">Otros</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Nota -->
            <div class="alert alert-info mt-4" role="alert">
                <i class="bi bi-info-circle-fill me-2"></i>
                <strong>Nota:</strong> Ten a mano tu nombre de usuario y detalles de tu consulta para agilizar el
                soporte.
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>