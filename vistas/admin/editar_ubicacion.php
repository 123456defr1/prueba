<?php

require_once __DIR__ . '/../../controladores/Controlador_Mapa.php';

$controlador = new Controlador_Mapa();
$errores = [];

// Obtener ID
$id = $_GET['id'] ?? null;
if (!$id) {
    $_SESSION['mensaje_error'] = 'ID de ubicación no válido';
    header('Location: index.php?url=gestionar_mapa');
    exit;
}

// Obtener ubicación
$ubicacion = $controlador->obtener($id);
if (!$ubicacion) {
    $_SESSION['mensaje_error'] = 'Ubicación no encontrada';
    header('Location: index.php?url=gestionar_mapa');
    exit;
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = $controlador->editar($id);
    if (!$resultado['success']) {
        $errores = $resultado['errores'] ?? [];
    }
}

// Usar datos POST si existen, sino usar datos de la ubicación
$datos = $_POST ?: $ubicacion;


?>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
    .form-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        padding: 32px;
        margin-bottom: 24px;
    }

    .card-header {
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 2px solid #f3f4f6;
    }

    .card-header h2 {
        margin: 0;
        color: #1f2937;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
        font-size: 0.938rem;
    }

    .form-label .required {
        color: #ef4444;
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: #741d2d;
        box-shadow: 0 0 0 3px rgba(116, 29, 45, 0.1);
    }

    .form-control.error {
        border-color: #ef4444;
    }

    .error-message {
        color: #ef4444;
        font-size: 0.875rem;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .form-help {
        font-size: 0.875rem;
        color: #6b7280;
        margin-top: 6px;
    }

    #mapPicker {
        height: 400px;
        border-radius: 12px;
        margin-top: 12px;
    }

    .button-group {
        display: flex;
        gap: 12px;
        margin-top: 32px;
    }

    .btn {
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-submit {
        background: linear-gradient(135deg, #741d2d 0%, #5a1623 100%);
        color: white;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(116, 29, 45, 0.3);
    }

    .btn-cancel {
        background: #f3f4f6;
        color: #6b7280;
    }

    .btn-cancel:hover {
        background: #e5e7eb;
        color: #374151;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        #mapPicker {
            height: 300px;
        }
    }
</style>

<div class="form-container">
    <div class="mb-4">
        <h1 class="h2 fw-bold mb-2">
            <i class="bi bi-pencil-square text-primary"></i> Editar Ubicación
        </h1>
        <p class="text-muted mb-0">Modifica la información de la ubicación en el mapa</p>
    </div>

    <form method="POST" action="">
        <div class="card">
            <div class="card-header">
                <h2><i class="bi bi-info-circle"></i> Información Básica</h2>
            </div>

            <div class="form-grid">
                <div class="form-group full-width">
                    <label class="form-label">
                        Nombre de la Iglesia <span class="required">*</span>
                    </label>
                    <input type="text" name="nombre"
                        class="form-control <?php echo isset($errores['nombre']) ? 'error' : ''; ?>"
                        value="<?php echo htmlspecialchars($datos['nombre']); ?>" placeholder="Ej: Iglesia Central"
                        required>
                    <?php if (isset($errores['nombre'])): ?>
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle"></i>
                            <?php echo $errores['nombre']; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form-group full-width">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direccion" class="form-control"
                        value="<?php echo htmlspecialchars($datos['direccion']); ?>"
                        placeholder="Ej: Calle Principal #123, Colonia Centro">
                    <div class="form-help">Dirección completa (opcional)</div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Departamento <span class="required">*</span>
                    </label>
                    <select name="departamento"
                        class="form-control <?php echo isset($errores['departamento']) ? 'error' : ''; ?>" required>
                        <option value="">Seleccionar...</option>
                        <?php
                        $departamentos = ['San Salvador', 'La Libertad', 'Santa Ana', 'Sonsonate', 'Ahuachapán', 'La Paz', 'San Miguel', 'Usulután', 'La Unión', 'Morazán', 'Chalatenango', 'Cabañas', 'Cuscatlán', 'San Vicente'];
                        foreach ($departamentos as $depto):
                            ?>
                            <option value="<?php echo $depto; ?>" <?php echo $datos['departamento'] === $depto ? 'selected' : ''; ?>>
                                <?php echo $depto; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Distrito <span class="required">*</span>
                    </label>
                    <select name="distrito"
                        class="form-control <?php echo isset($errores['distrito']) ? 'error' : ''; ?>" required>
                        <option value="">Seleccionar...</option>
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                            <option value="Distrito <?php echo $i; ?>" <?php echo $datos['distrito'] === "Distrito $i" ? 'selected' : ''; ?>>
                                Distrito
                                <?php echo $i; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2><i class="bi bi-geo-alt"></i> Coordenadas GPS</h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">
                        Latitud <span class="required">*</span>
                    </label>
                    <input type="number" step="any" name="lat" id="latInput"
                        class="form-control <?php echo isset($errores['lat']) ? 'error' : ''; ?>"
                        value="<?php echo htmlspecialchars($datos['lat']); ?>" required>
                    <?php if (isset($errores['lat'])): ?>
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle"></i>
                            <?php echo $errores['lat']; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Longitud <span class="required">*</span>
                    </label>
                    <input type="number" step="any" name="lng" id="lngInput"
                        class="form-control <?php echo isset($errores['lng']) ? 'error' : ''; ?>"
                        value="<?php echo htmlspecialchars($datos['lng']); ?>" required>
                    <?php if (isset($errores['lng'])): ?>
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle"></i>
                            <?php echo $errores['lng']; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form-group full-width">
                    <div class="form-help">
                        <i class="bi bi-info-circle"></i>
                        Haz clic en el mapa para actualizar la ubicación o arrastra el marcador
                    </div>
                    <div id="mapPicker"></div>
                </div>
            </div>
        </div>

        <div class="button-group">
            <button type="submit" class="btn btn-submit">
                <i class="bi bi-check-circle-fill"></i> Guardar Cambios
            </button>
            <a href="index.php?url=gestionar_mapa" class="btn btn-cancel">
                <i class="bi bi-x-circle"></i> Cancelar
            </a>
        </div>
    </form>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const latInput = document.getElementById('latInput');
    const lngInput = document.getElementById('lngInput');

    // Inicializar mapa con la ubicación actual
    const map = L.map('mapPicker').setView([parseFloat(latInput.value), parseFloat(lngInput.value)], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 18
    }).addTo(map);

    // Crear marcador arrastrable
    const marker = L.marker([parseFloat(latInput.value), parseFloat(lngInput.value)], {
        draggable: true
    }).addTo(map);

    // Actualizar inputs al arrastrar marcador
    marker.on('dragend', function (e) {
        const pos = marker.getLatLng();
        latInput.value = pos.lat.toFixed(6);
        lngInput.value = pos.lng.toFixed(6);
    });

    // Click en el mapa
    map.on('click', function (e) {
        latInput.value = e.latlng.lat.toFixed(6);
        lngInput.value = e.latlng.lng.toFixed(6);
        marker.setLatLng(e.latlng);
    });

    // Actualizar marcador al cambiar inputs
    function updateMarker() {
        const lat = parseFloat(latInput.value);
        const lng = parseFloat(lngInput.value);

        if (!isNaN(lat) && !isNaN(lng)) {
            marker.setLatLng([lat, lng]);
            map.setView([lat, lng], 14);
        }
    }

    latInput.addEventListener('change', updateMarker);
    lngInput.addEventListener('change', updateMarker);
</script>

