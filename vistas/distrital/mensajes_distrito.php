<?php
include_once(__DIR__ . "/../../controladores/ControladorMensajes.php");
include_once(__DIR__ . "/../../controladores/controladorusuario.php");

$controladorMensajes = new ControladorMensajes();
$usuario = verificarSesion();
verificarRol(['1', '2', '4']); // Nacional, Distrital, Admin

$idusuario = $_SESSION['usuario']['idusuario'];
$mensajes = $controladorMensajes->obtenerMensajesRecibidos($idusuario);
$mensajes_nuevos = $controladorMensajes->contarNoLeidos($idusuario);
$noLeidos = $mensajes_nuevos;

// Incluir el header que contiene el navbar
include_once(__DIR__ . "/header.php");
?>

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding-top: 80px;
        }

        .messages-container {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .page-header {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .page-title {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stats-box {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-item i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .stat-item .stat-number {
            font-size: 2rem;
            font-weight: 700;
            display: block;
        }

        .stat-item .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .mensaje-card {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }

        .mensaje-card:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .mensaje-card.no-leido {
            border-left: 4px solid #2563eb;
            background: #f0f9ff;
        }

        .mensaje-card.leido {
            opacity: 0.8;
        }

        .mensaje-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .mensaje-remitente {
            font-weight: 600;
            color: #2c3e50;
            font-size: 1.1rem;
        }

        .mensaje-fecha {
            color: #7f8c8d;
            font-size: 0.85rem;
        }

        .mensaje-titulo {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }

        .mensaje-contenido {
            color: #555;
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .mensaje-contenido.truncate {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .mensaje-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid #e0e0e0;
        }

        .badge-tipo {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-general {
            background: #3498db;
            color: white;
        }

        .badge-distrito {
            background: #2ecc71;
            color: white;
        }

        .badge-departamento {
            background: #f39c12;
            color: white;
        }

        .badge-no-leido {
            background: #e74c3c;
            color: white;
            padding: 0.3rem 0.6rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            position: absolute;
            top: 1rem;
            right: 1rem;
        }

        .filter-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 0.6rem 1.2rem;
            border: 2px solid #e0e0e0;
            background: white;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: white;
            border-color: transparent;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #7f8c8d;
        }

        .empty-state i {
            font-size: 5rem;
            margin-bottom: 1rem;
            opacity: 0.3;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
        }

        .btn-outline-secondary {
            border-radius: 25px;
            padding: 0.7rem 1.5rem;
            font-weight: 600;
        }
    </style>

    <div class="container mt-4">
        <!-- Page Header -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title">
                        <i class="bi bi-envelope-fill me-2"></i>Mis Mensajes
                    </h1>
                    <p class="text-muted mb-0">Centro de mensajes y comunicaciones</p>
                </div>
                <div>
                    <a href="enviar_mensaje.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Nuevo Mensaje
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Box -->
        <div class="stats-box">
            <div class="stat-item">
                <i class="bi bi-envelope"></i>
                <span class="stat-number"><?php echo count($mensajes); ?></span>
                <span class="stat-label">Total de Mensajes</span>
            </div>
            <div class="stat-item">
                <i class="bi bi-envelope-open"></i>
                <span class="stat-number"><?php echo count($mensajes) - $noLeidos; ?></span>
                <span class="stat-label">Mensajes Leídos</span>
            </div>
            <div class="stat-item">
                <i class="bi bi-bell-fill"></i>
                <span class="stat-number text-warning"><?php echo $noLeidos; ?></span>
                <span class="stat-label">Mensajes No Leídos</span>
            </div>
        </div>

        <!-- Messages Container -->
        <div class="messages-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0">
                    <i class="bi bi-inbox-fill me-2"></i>Bandeja de Entrada
                </h3>
                <a href="mensajes_enviados.php" class="btn btn-outline-secondary">
                    <i class="bi bi-send me-2"></i>Ver Enviados
                </a>
            </div>

            <!-- Filter Tabs -->
            <div class="filter-tabs">
                <button class="filter-btn active" data-filter="all">
                    <i class="bi bi-list-ul me-1"></i>Todos
                </button>
                <button class="filter-btn" data-filter="no-leido">
                    <i class="bi bi-envelope me-1"></i>No Leídos
                </button>
                <button class="filter-btn" data-filter="general">
                    <i class="bi bi-globe me-1"></i>General
                </button>
                <button class="filter-btn" data-filter="distrito">
                    <i class="bi bi-map me-1"></i>Distrito
                </button>
                <button class="filter-btn" data-filter="departamento">
                    <i class="bi bi-building me-1"></i>Departamento
                </button>
            </div>
            
            <!-- Messages List -->
            <div id="mensajes-list">
                <?php if (empty($mensajes)): ?>
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <h3>No tienes mensajes</h3>
                        <p>Cuando recibas mensajes, aparecerán aquí.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($mensajes as $mensaje): ?>
                        <div class="mensaje-card <?php echo $mensaje['leido'] ? 'leido' : 'no-leido'; ?>" 
                             data-tipo="<?php echo $mensaje['tipo_envio']; ?>"
                             data-leido="<?php echo $mensaje['leido'] ? '1' : '0'; ?>"
                             onclick="verMensaje(<?php echo $mensaje['idmensaje']; ?>)">
                            
                            <?php if (!$mensaje['leido']): ?>
                                <span class="badge-no-leido">
                                    <i class="bi bi-circle-fill me-1"></i>Nuevo
                                </span>
                            <?php endif; ?>
                            
                            <div class="mensaje-header">
                                <div class="mensaje-remitente">
                                    <i class="bi bi-person-circle me-2"></i><?php echo htmlspecialchars($mensaje['nombre_remitente']); ?>
                                </div>
                                <div class="mensaje-fecha">
                                    <i class="bi bi-clock me-1"></i>
                                    <?php echo date('d/m/Y H:i', strtotime($mensaje['fecha_envio'])); ?>
                                </div>
                            </div>
                            
                            <div class="mensaje-titulo">
                                <?php echo htmlspecialchars($mensaje['titulo']); ?>
                            </div>
                            
                            <div class="mensaje-contenido truncate">
                                <?php echo htmlspecialchars($mensaje['contenido']); ?>
                            </div>
                            
                            <div class="mensaje-footer">
                                <span class="badge-tipo badge-<?php echo $mensaje['tipo_envio']; ?>">
                                    <i class="bi bi-tag me-1"></i>
                                    <?php echo ucfirst($mensaje['tipo_envio']); ?>
                                </span>
                                
                                <span class="text-primary">
                                    <i class="bi bi-eye me-1"></i>Ver completo
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        // Filtrar mensajes
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                const filter = this.dataset.filter;
                const mensajes = document.querySelectorAll('.mensaje-card');
                
                mensajes.forEach(mensaje => {
                    if (filter === 'all') {
                        mensaje.style.display = 'block';
                    } else if (filter === 'no-leido') {
                        mensaje.style.display = mensaje.dataset.leido === '0' ? 'block' : 'none';
                    } else {
                        mensaje.style.display = mensaje.dataset.tipo === filter ? 'block' : 'none';
                    }
                });
            });
        });
        
        // Ver mensaje completo
        function verMensaje(idmensaje) {
            window.location.href = `ver_mensaje.php?id=${idmensaje}`;
        }
    </script>
<?php include 'footer.php'; ?>