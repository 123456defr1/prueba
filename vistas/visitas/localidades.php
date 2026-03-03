<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<!-- CSS espec&iacute;fico de mapa -->
<link rel="stylesheet" href="<?php echo BASE_URL; ?>vistas/css/localidades.css">
<!-- Font Awesome para iconos -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap" rel="stylesheet">

<!-- HERO COMPACTO -->
<section class="hero-compact">
    <div class="hero-content-compact">
        <div class="hero-icon">
            <i class="fas fa-map-marked-alt"></i>
        </div>
        <h1 class="hero-title">Nuestras Ubicaciones</h1>
        <p class="hero-subtitle">Encuentra la casa de oraci&oacute;n m&aacute;s cercana a ti</p>
        
        <!-- Stats flotantes -->
        <div class="stats-floating">
            <div class="stat-badge">
                <i class="fas fa-location-dot"></i>
                <div class="stat-info">
                    <span class="stat-number" id="totalIglesias">0</span>
                    <span class="stat-label">Ubicaciones</span>
                </div>
            </div>
            <div class="stat-badge">
                <i class="fas fa-map"></i>
                <div class="stat-info">
                    <span class="stat-number" id="totalDepartamentos">0</span>
                    <span class="stat-label">Departamentos</span>
                </div>
            </div>
            <div class="stat-badge">
                <i class="fas fa-sitemap"></i>
                <div class="stat-info">
                    <span class="stat-number" id="totalDistritos">0</span>
                    <span class="stat-label">Distritos</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CONTENEDOR PRINCIPAL -->
<div class="localidades-container">
    
    <!-- Toggle para m&oacute;vil -->
    <div class="view-toggle" id="viewToggle">
        <button class="toggle-btn active" data-view="mapa">
            <i class="fas fa-map"></i>
            Mapa
        </button>
        <button class="toggle-btn" data-view="lista">
            <i class="fas fa-list"></i>
            Lista
        </button>
    </div>

    <!-- Layout principal -->
    <div class="map-layout">
        
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2 class="sidebar-title">
                    <i class="fas fa-map"></i>
                    Buscar Ubicaci&oacute;n
                </h2>
                
                <!-- Buscador -->
                <div class="search-box">
                    <input 
                        type="text" 
                        id="buscador" 
                        class="search-input" 
                        placeholder="Buscar por nombre, distrito o departamento..."
                    >
                    <i class="fas fa-search search-icon"></i>
                </div>

                <!-- Bot&oacute;n de Geolocalizaci&oacute;n -->
                <button class="btn-ubicarme" id="btnUbicarme">
                    <i class="fas fa-location-crosshairs"></i>
                    Encontrar la m&aacute;s cercana
                </button>

                <!-- Filtros avanzados -->
                <div class="filters-container">
                    <button class="filters-toggle" id="filtersToggle">
                        <span><i class="fas fa-filter"></i> Filtros avanzados</span>
                        <i class="fas fa-chevron-down" id="filter-chevron"></i>
                    </button>
                    
                    <div class="filters-panel" id="filtersPanel">
                        <!-- Filtro por departamento -->
                        <div class="filter-group">
                            <label class="filter-label">
                                <i class="fas fa-map-marked-alt"></i>
                                Departamento
                            </label>
                            <select id="filtroDepartamento" class="filter-select">
                                <option value="">Todos los departamentos</option>
                            </select>
                        </div>

                        <!-- Filtro por distrito -->
                        <div class="filter-group">
                            <label class="filter-label">
                                <i class="fas fa-layer-group"></i>
                                Distrito
                            </label>
                            <select id="filtroDistrito" class="filter-select">
                                <option value="">Todos los distritos</option>
                            </select>
                        </div>

                        <!-- Filtro por distancia (si hay geolocalizaci&oacute;n) -->
                        <div class="filter-group" id="filtroDistanciaContainer" style="display: none;">
                            <label class="filter-label">
                                <i class="fas fa-ruler"></i>
                                Distancia m&aacute;xima
                            </label>
                            <div class="distance-slider-container">
                                <input 
                                    type="range" 
                                    id="filtroDistancia" 
                                    class="distance-slider" 
                                    min="1" 
                                    max="100" 
                                    value="50" 
                                    step="1"
                                >
                                <div class="distance-label">
                                    <span id="distanciaValor">50</span> km
                                </div>
                            </div>
                        </div>

                        <!-- Acciones de filtro -->
                        <div class="filter-actions">
                            <button class="btn-clear-filters" id="btnLimpiarFiltros">
                                <i class="fas fa-eraser"></i>
                                Limpiar
                            </button>
                            <button class="btn-apply-filters" id="btnAplicarFiltros">
                                <i class="fas fa-check"></i>
                                Aplicar
                            </button>
                        </div>
                    </div>

                    <!-- Filtros activos -->
                    <div class="active-filters" id="activeFiltros"></div>
                </div>

                <!-- Contador de resultados -->
                <div class="results-counter" id="resultsCounter">
                    Mostrando <strong>0</strong> ubicaciones
                </div>
            </div>

            <!-- Lista de iglesias -->
            <div class="churches-list" id="listaUbicaciones">
                <!-- Se llenar&aacute; din&aacute;micamente -->
            </div>
        </aside>

        <!-- MAPA -->
        <div class="map-wrapper">
            <div class="map-header">
                <h2 class="map-title">
                    <i class="fas fa-globe-americas"></i>
                    Mapa Interactivo
                </h2>
            </div>
            <div id="map"></div>
        </div>

    </div>
</div>

<!-- Modal para vista de imagen -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Vista de Imagen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<!-- Bootstrap JS (si usas modal) -->

<!-- Mapa JS mejorado -->
<script src="<?php echo BASE_URL; ?>vistas/js/localidades_mejorado.js?v=<?php echo time(); ?>"></script>