<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../controladores/Controlador_Mapa.php';

$controlador = new Controlador_Mapa();
$errores = [];

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = $controlador->agregar();
    if (!$resultado['success']) {
        $errores = $resultado['errores'] ?? [];
    }
}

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
            <i class="bi bi-plus-circle-fill text-primary"></i> Agregar Nueva Ubicación
        </h1>
        <p class="text-muted mb-0">Agrega una nueva ubicación al mapa interactivo</p>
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
                        value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>"
                        placeholder="Ej: Iglesia Central" required>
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
                        value="<?php echo htmlspecialchars($_POST['direccion'] ?? ''); ?>"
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
                        <option value="San Salvador" <?php echo ($_POST['departamento'] ?? '') === 'San Salvador' ? 'selected' : ''; ?>>San Salvador</option>
                        <option value="La Libertad" <?php echo ($_POST['departamento'] ?? '') === 'La Libertad' ? 'selected' : ''; ?>>La Libertad</option>
                        <option value="Santa Ana" <?php echo ($_POST['departamento'] ?? '') === 'Santa Ana' ? 'selected' : ''; ?>>Santa Ana</option>
                        <option value="Sonsonate" <?php echo ($_POST['departamento'] ?? '') === 'Sonsonate' ? 'selected' : ''; ?>>Sonsonate</option>
                        <option value="Ahuachapán" <?php echo ($_POST['departamento'] ?? '') === 'Ahuachapán' ? 'selected' : ''; ?>>Ahuachapán</option>
                        <option value="La Paz" <?php echo ($_POST['departamento'] ?? '') === 'La Paz' ? 'selected' : ''; ?>>La Paz</option>
                        <option value="San Miguel" <?php echo ($_POST['departamento'] ?? '') === 'San Miguel' ? 'selected' : ''; ?>>San Miguel</option>
                        <option value="Usulután" <?php echo ($_POST['departamento'] ?? '') === 'Usulután' ? 'selected' : ''; ?>>Usulután</option>
                        <option value="La Unión" <?php echo ($_POST['departamento'] ?? '') === 'La Unión' ? 'selected' : ''; ?>>La Unión</option>
                        <option value="Morazán" <?php echo ($_POST['departamento'] ?? '') === 'Morazán' ? 'selected' : ''; ?>>Morazán</option>
                        <option value="Chalatenango" <?php echo ($_POST['departamento'] ?? '') === 'Chalatenango' ? 'selected' : ''; ?>>Chalatenango</option>
                        <option value="Cabañas" <?php echo ($_POST['departamento'] ?? '') === 'Cabañas' ? 'selected' : ''; ?>>Cabañas</option>
                        <option value="Cuscatlán" <?php echo ($_POST['departamento'] ?? '') === 'Cuscatlán' ? 'selected' : ''; ?>>Cuscatlán</option>
                        <option value="San Vicente" <?php echo ($_POST['departamento'] ?? '') === 'San Vicente' ? 'selected' : ''; ?>>San Vicente</option>
                    </select>
                    <?php if (isset($errores['departamento'])): ?>
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle"></i>
                            <?php echo $errores['departamento']; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Distrito <span class="required">*</span>
                    </label>
                    <select name="distrito"
                        class="form-control <?php echo isset($errores['distrito']) ? 'error' : ''; ?>" required>
                        <option value="">Seleccionar...</option>
                        <option value="Distrito 1" <?php echo ($_POST['distrito'] ?? '') === 'Distrito 1' ? 'selected' : ''; ?>>Distrito 1</option>
                        <option value="Distrito 2" <?php echo ($_POST['distrito'] ?? '') === 'Distrito 2' ? 'selected' : ''; ?>>Distrito 2</option>
                        <option value="Distrito 3" <?php echo ($_POST['distrito'] ?? '') === 'Distrito 3' ? 'selected' : ''; ?>>Distrito 3</option>
                        <option value="Distrito 4" <?php echo ($_POST['distrito'] ?? '') === 'Distrito 4' ? 'selected' : ''; ?>>Distrito 4</option>
                        <option value="Distrito 5" <?php echo ($_POST['distrito'] ?? '') === 'Distrito 5' ? 'selected' : ''; ?>>Distrito 5</option>
                        <option value="Distrito 6" <?php echo ($_POST['distrito'] ?? '') === 'Distrito 6' ? 'selected' : ''; ?>>Distrito 6</option>
                        <option value="Distrito 7" <?php echo ($_POST['distrito'] ?? '') === 'Distrito 7' ? 'selected' : ''; ?>>Distrito 7</option>
                        <option value="Distrito 8" <?php echo ($_POST['distrito'] ?? '') === 'Distrito 8' ? 'selected' : ''; ?>>Distrito 8</option>
                    </select>
                    <?php if (isset($errores['distrito'])): ?>
                        <div class="error-message">
                            <i class="bi bi-exclamation-circle"></i>
                            <?php echo $errores['distrito']; ?>
                        </div>
                    <?php endif; ?>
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
                        value="<?php echo htmlspecialchars($_POST['lat'] ?? '13.7942'); ?>" placeholder="13.7942"
                        required>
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
                        value="<?php echo htmlspecialchars($_POST['lng'] ?? '-88.8965'); ?>" placeholder="-88.8965"
                        required>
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
                        Haz clic en el mapa para seleccionar la ubicación exacta
                    </div>
                    <div id="mapPicker"></div>
                </div>
            </div>
        </div>

        <div class="button-group">
            <button type="submit" class="btn btn-submit">
                <i class="bi bi-check-circle-fill"></i> Guardar Ubicación
            </button>
            <a href="index.php?url=gestionar_mapa" class="btn btn-cancel">
                <i class="bi bi-x-circle"></i> Cancelar
            </a>
        </div>
    </form>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Inicializar mapa
    const map = L.map('mapPicker').setView([13.7942, -88.8965], 9);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 18
    }).addTo(map);

    // Marcador
    let marker = null;
    const latInput = document.getElementById('latInput');
    const lngInput = document.getElementById('lngInput');

    // Actualizar marcador desde inputs
    function updateMarkerFromInputs() {
        const lat = parseFloat(latInput.value);
        const lng = parseFloat(lngInput.value);

        if (!isNaN(lat) && !isNaN(lng)) {
            if (marker) {
                marker.setLatLng([lat, lng]);
            } else {
                marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                marker.on('dragend', function (e) {
                    const pos = marker.getLatLng();
                    latInput.value = pos.lat.toFixed(6);
                    lngInput.value = pos.lng.toFixed(6);
                });
            }
            map.setView([lat, lng], 14);
        }
    }

    // Click en el mapa
    map.on('click', function (e) {
        latInput.value = e.latlng.lat.toFixed(6);
        lngInput.value = e.latlng.lng.toFixed(6);
        updateMarkerFromInputs();
    });

    // Actualizar al cambiar inputs
    latInput.addEventListener('change', updateMarkerFromInputs);
    lngInput.addEventListener('change', updateMarkerFromInputs);

    // Inicializar marcador
    updateMarkerFromInputs();
</script>