<?php
session_start();
require_once 'controladores/controlador_dashboard.php';

$controlador = new ControladorDashboard();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Pagos y Chat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-blue: #0d6efd;
            --primary-purple: #6f42c1;
        }
        body { background: #f8f9fa; }
        .header {
            background: linear-gradient(135deg, var(--primary-blue), var(--primary-purple));
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, var(--primary-blue), var(--primary-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .stat-label { color: #6c757d; font-size: 0.9rem; }
        .table-container {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .badge-success { background: #28a745; }
        .badge-warning { background: #ffc107; color: #000; }
        .badge-danger { background: #dc3545; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1><i class="bi bi-graph-up"></i> Dashboard - Sistema de Pagos Wompi & Chat</h1>
            <p class="mb-0">Monitoreo en tiempo real del sistema integrado</p>
        </div>
    </div>

    <div class="container">
        <!-- Estadísticas Generales -->
        <?php $estadisticas = $controlador->getEstadisticasGenerales(); ?>
        <div class="row">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number"><?= $estadisticas['total_actividades'] ?></div>
                    <div class="stat-label">CAMPAMENTOS/CONVENCIONES</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number"><?= $estadisticas['total_chats'] ?></div>
                    <div class="stat-label">CHATS ACTIVOS</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number"><?= $estadisticas['total_pagos_aprobados'] ?></div>
                    <div class="stat-label">PAGOS APROBADOS</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-number"><?= $estadisticas['total_usuarios_chats'] ?></div>
                    <div class="stat-label">USUARIOS EN CHATS</div>
                </div>
            </div>
        </div>

        <!-- Chats por Distrito -->
        <div class="table-container mb-4">
            <h4><i class="bi bi-chat-dots"></i> Chats por Distrito</h4>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Chat</th>
                        <th>Tipo</th>
                        <th>Distrito</th>
                        <th>Participantes</th>
                        <th>Mensajes</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $chats = $controlador->getChatsPorDistrito();
                    foreach ($chats as $chat):
                        $tipo_badge = $chat['tipo'] == 'campamento' ? 'primary' : 'info';
                        $estado_badge = $chat['estado'] == 'abierto' ? 'success' : 'secondary';
                    ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($chat['titulo']) ?></strong></td>
                            <td><span class="badge bg-<?= $tipo_badge ?>"><?= ucfirst($chat['tipo']) ?></span></td>
                            <td><?= htmlspecialchars($chat['distrito'] ?? 'Sin distrito') ?></td>
                            <td><span class="badge bg-dark"><?= $chat['participantes'] ?></span></td>
                            <td><?= $chat['mensajes'] ?></td>
                            <td><span class="badge bg-<?= $estado_badge ?>"><?= ucfirst($chat['estado']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagos Recientes -->
        <div class="table-container mb-4">
            <h4><i class="bi bi-credit-card"></i> Pagos Recientes</h4>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Actividad</th>
                        <th>Monto</th>
                        <th>Estado</th>
                        <th>En Chat</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $pagos = $controlador->getPagosRecientes();
                    foreach ($pagos as $pago):
                        // Determine badge class based on payment status
                        switch($pago['estado_pago']) {
                            case 'pagado':
                                $estado_class = 'success';
                                break;
                            case 'validado':
                                $estado_class = 'warning';
                                break;
                            default:
                                $estado_class = 'danger';
                                break;
                        }
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($pago['usuario']) ?></td>
                            <td><?= htmlspecialchars($pago['actividad']) ?></td>
                            <td>$<?= number_format($pago['monto_pagado'], 0, ',', '.') ?></td>
                            <td><span class="badge badge-<?= $estado_class ?>"><?= ucfirst($pago['estado_pago']) ?></span></td>
                            <td>
                                <?php if ($pago['en_chat'] > 0): ?>
                                    <i class="bi bi-check-circle-fill text-success"></i> Sí
                                <?php else: ?>
                                    <i class="bi bi-x-circle-fill text-danger"></i> No
                                <?php endif; ?>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($pago['fecha_inscripcion'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Actividad de Mensajes -->
        <div class="row">
            <div class="col-md-6">
                <div class="table-container">
                    <h4><i class="bi bi-bar-chart"></i> Actividad por Distrito</h4>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Distrito</th>
                                <th>Chats</th>
                                <th>Usuarios</th>
                                <th>Mensajes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $actividad_distritos = $controlador->getActividadPorDistrito();
                            foreach ($actividad_distritos as $distrito):
                            ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($distrito['distrito']) ?></strong></td>
                                    <td><?= $distrito['chats'] ?></td>
                                    <td><?= $distrito['usuarios'] ?></td>
                                    <td><span class="badge bg-primary"><?= $distrito['mensajes'] ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-md-6">
                <div class="table-container">
                    <h4><i class="bi bi-people"></i> Usuarios Más Activos</h4>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Usuario</th>
                                <th>Rol</th>
                                <th>Mensajes</th>
                                <th>Chats</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $usuarios_activos = $controlador->getUsuariosMasActivos();
                            foreach ($usuarios_activos as $usuario):
                            ?>
                                <tr>
                                    <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                                    <td><span class="badge bg-secondary"><?= $usuario['rol'] ?></span></td>
                                    <td><strong><?= $usuario['mensajes'] ?></strong></td>
                                    <td><?= $usuario['chats'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Herramientas -->
        <div class="mt-4 mb-5">
            <h4><i class="bi bi-tools"></i> Herramientas de Administración</h4>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <a href="test_crear_campamento.php" class="btn btn-primary w-100">
                        <i class="bi bi-plus-circle"></i> Crear Campamento Prueba
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="test_wompi_chat.php" class="btn btn-success w-100">
                        <i class="bi bi-cash-coin"></i> Simular Pago Wompi
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="debug_chats.php" class="btn btn-info w-100 text-white">
                        <i class="bi bi-bug"></i> Diagnóstico de Chats
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="vistas/distrital/conversaciones_responsive.php" class="btn btn-warning w-100">
                        <i class="bi bi-chat-dots"></i> Ver Chats
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
