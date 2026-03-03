// ========== CONFIGURACIÓN INICIAL ==========
let mapa;
let iglesiasData = [];
let marcadores = {};
let ubicacionUsuario = null;
let markerUsuario = null;

// Iconos personalizados para Leaflet
const iconoIglesia = L.icon({
    iconUrl: 'https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    popupAnchor: [1, -34],
    shadowSize: [41, 41]
});

const iconoUsuario = L.icon({
    iconUrl: 'https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    popupAnchor: [1, -34],
    shadowSize: [41, 41]
});

// ========== CARGAR DATOS ==========
fetch(BASE_URL + 'vistas/json/iglesias.json?v=' + new Date().getTime())
    .then(response => response.json())
    .then(iglesias => {
        iglesiasData = iglesias;
        inicializarMapa(iglesias);
        actualizarEstadisticas(iglesias);
        configurarEventListeners();
    })
    .catch(error => {
        console.error('Error al cargar las ubicaciones:', error);
        mostrarError('No se pudieron cargar las ubicaciones');
    });

// ========== INICIALIZAR MAPA ==========
function inicializarMapa(iglesias) {
    // Crear mapa centrado en El Salvador
    mapa = L.map('map').setView([13.7942, -88.8965], 9);

    // Agregar tiles de OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 18
    }).addTo(mapa);

    // Agregar marcadores
    agregarMarcadores(iglesias);

    // Poblar filtros
    poblarFiltros(iglesias);

    // Renderizar lista inicial
    renderizarLista(iglesias);
}

// ========== AGREGAR MARCADORES ==========
function agregarMarcadores(iglesias) {
    // Limpiar marcadores existentes
    Object.values(marcadores).forEach(marker => mapa.removeLayer(marker));
    marcadores = {};

    iglesias.forEach(iglesia => {
        const marker = L.marker([iglesia.lat, iglesia.lng], { icon: iconoIglesia }).addTo(mapa);

        // Popup personalizado
        const popupContent = crearPopupContent(iglesia);
        marker.bindPopup(popupContent);

        marcadores[iglesia.id] = marker;
    });
}

// ========== CREAR CONTENIDO DE POPUP ==========
function crearPopupContent(iglesia) {
    let distanciaHTML = '';

    if (ubicacionUsuario) {
        const distancia = calcularDistancia(
            ubicacionUsuario.lat,
            ubicacionUsuario.lng,
            iglesia.lat,
            iglesia.lng
        );
        const badgeClass = distancia < 10 ? 'badge-cerca' : distancia < 30 ? 'badge-media' : 'badge-lejos';
        distanciaHTML = `<div class="badge-distancia ${badgeClass}" style="margin: 8px 0;">
            <i class="fas fa-route"></i> ${distancia.toFixed(1)} km
        </div>`;
    }

    const direccionHTML = iglesia.direccion ? `<div class="church-detail"><i class="fas fa-map-marker-alt"></i>${iglesia.direccion}</div>` : '';

    const whatsappMsg = encodeURIComponent(`Hola, me interesa conocer más sobre la iglesia ${iglesia.nombre} en ${iglesia.departamento}`);

    return `
        <div style="min-width: 200px;">
            <h3>
                ${iglesia.nombre}
            </h3>
            ${direccionHTML}
            <div class="church-detail">
                <i class="fas fa-layer-group"></i>
                ${iglesia.distrito}
            </div>
            <div class="church-detail">
                <i class="fas fa-map-pin"></i>
                ${iglesia.departamento}
            </div>
            ${distanciaHTML}
            <div style="margin-top: 12px; display: flex; gap: 8px;">
                <a href="https://www.google.com/maps?q=${iglesia.lat},${iglesia.lng}" 
                   target="_blank" 
                   style="flex: 1; background: linear-gradient(135deg, #741d2d, #a02838); color: white; padding: 8px 12px; border-radius: 8px; text-decoration: none; text-align: center; font-weight: 600; font-size: 0.85rem;">
                    <i class="fas fa-route"></i> Cómo llegar
                </a>
            </div>
        </div>
    `;
}

// ========== RENDERIZAR LISTA ==========
function renderizarLista(iglesias) {
    const lista = document.getElementById('listaUbicaciones');
    lista.innerHTML = '';

    if (iglesias.length === 0) {
        lista.innerHTML = `
            <div class="no-results">
                <i class="fas fa-search"></i>
                <p>No se encontraron ubicaciones con los filtros aplicados</p>
            </div>
        `;
        return;
    }

    // Ordenar por distancia si hay ubicación del usuario
    if (ubicacionUsuario) {
        iglesias = [...iglesias].sort((a, b) => {
            const distA = calcularDistancia(ubicacionUsuario.lat, ubicacionUsuario.lng, a.lat, a.lng);
            const distB = calcularDistancia(ubicacionUsuario.lat, ubicacionUsuario.lng, b.lat, b.lng);
            return distA - distB;
        });
    }

    iglesias.forEach((iglesia, index) => {
        const item = document.createElement('div');
        item.className = 'church-item';

        let distanciaHTML = '';
        if (ubicacionUsuario) {
            const distancia = calcularDistancia(
                ubicacionUsuario.lat,
                ubicacionUsuario.lng,
                iglesia.lat,
                iglesia.lng
            );
            const badgeClass = distancia < 10 ? 'badge-cerca' : distancia < 30 ? 'badge-media' : 'badge-lejos';
            distanciaHTML = `
                <div class="badge-distancia ${badgeClass}">
                    <i class="fas fa-route"></i> ${distancia.toFixed(1)} km
                </div>
            `;
        }

        const whatsappMsg = encodeURIComponent(`Hola, me interesa conocer más sobre la iglesia ${iglesia.nombre}`);

        item.innerHTML = `
            <div class="church-name">${iglesia.nombre}</div>
            ${iglesia.direccion ? `<div class="church-detail"><i class="fas fa-map-marker-alt"></i>${iglesia.direccion}</div>` : ''}
            <div class="church-detail">
                <i class="fas fa-map-pin"></i>
                ${iglesia.departamento}
            </div>
            <div class="church-detail">
                <i class="fas fa-layer-group"></i>
                ${iglesia.distrito}
            </div>
            ${distanciaHTML}
            
        `;

        item.addEventListener('click', (e) => {


            mapa.setView([iglesia.lat, iglesia.lng], 14);
            marcadores[iglesia.id].openPopup();

            // Marcar como activo
            document.querySelectorAll('.church-item').forEach(i => i.classList.remove('active'));
            item.classList.add('active');
        });

        lista.appendChild(item);
    });

    // Actualizar contador
    actualizarContador(iglesias.length);
}

// ========== POBLAR FILTROS ==========
function poblarFiltros(iglesias) {
    const distritos = [...new Set(iglesias.map(i => i.distrito))].sort();
    const departamentos = [...new Set(iglesias.map(i => i.departamento))].sort();

    const filtroDistrito = document.getElementById('filtroDistrito');
    const filtroDepartamento = document.getElementById('filtroDepartamento');

    distritos.forEach(distrito => {
        const option = document.createElement('option');
        option.value = distrito;
        option.textContent = distrito;
        filtroDistrito.appendChild(option);
    });

    departamentos.forEach(depto => {
        const option = document.createElement('option');
        option.value = depto;
        option.textContent = depto;
        filtroDepartamento.appendChild(option);
    });
}

// ========== FILTRAR UBICACIONES ==========
function filtrarUbicaciones() {
    const buscador = document.getElementById('buscador').value.toLowerCase();
    const distritoSeleccionado = document.getElementById('filtroDistrito').value;
    const deptoSeleccionado = document.getElementById('filtroDepartamento').value;
    const distanciaMax = parseFloat(document.getElementById('filtroDistancia').value);

    let filtradas = iglesiasData.filter(iglesia => {
        const coincideBusqueda = !buscador ||
            iglesia.nombre.toLowerCase().includes(buscador) ||
            iglesia.departamento.toLowerCase().includes(buscador) ||
            iglesia.distrito.toLowerCase().includes(buscador) ||
            (iglesia.direccion && iglesia.direccion.toLowerCase().includes(buscador));

        const coincideDistrito = !distritoSeleccionado || iglesia.distrito === distritoSeleccionado;
        const coincideDepto = !deptoSeleccionado || iglesia.departamento === deptoSeleccionado;

        let coincideDistancia = true;
        if (ubicacionUsuario) {
            const distancia = calcularDistancia(
                ubicacionUsuario.lat,
                ubicacionUsuario.lng,
                iglesia.lat,
                iglesia.lng
            );
            coincideDistancia = distancia <= distanciaMax;
        }

        return coincideBusqueda && coincideDistrito && coincideDepto && coincideDistancia;
    });

    renderizarLista(filtradas);
    agregarMarcadores(filtradas);

    // Ajustar vista del mapa
    if (filtradas.length > 0) {
        const bounds = L.latLngBounds(filtradas.map(i => [i.lat, i.lng]));
        mapa.fitBounds(bounds, { padding: [50, 50] });
    }

    // Actualizar filtros activos
    actualizarFiltrosActivos();
}

// ========== GEOLOCALIZACIÓN ==========
function obtenerUbicacion() {
    const btn = document.getElementById('btnUbicarme');

    if (!navigator.geolocation) {
        alert('Tu navegador no soporta geolocalización');
        return;
    }

    btn.classList.add('loading');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Localizando...';

    navigator.geolocation.getCurrentPosition(
        (position) => {
            ubicacionUsuario = {
                lat: position.coords.latitude,
                lng: position.coords.longitude
            };

            // Agregar marcador de usuario
            if (markerUsuario) {
                mapa.removeLayer(markerUsuario);
            }

            markerUsuario = L.marker([ubicacionUsuario.lat, ubicacionUsuario.lng], {
                icon: iconoUsuario
            }).addTo(mapa);

            markerUsuario.bindPopup('<strong>Tu ubicación</strong>').openPopup();

            // Mostrar filtro de distancia
            document.getElementById('filtroDistanciaContainer').style.display = 'block';

            // Actualizar vista
            btn.classList.remove('loading');
            btn.classList.add('success');
            btn.innerHTML = '<i class="fas fa-check"></i> Ubicación encontrada';

            // Re-renderizar lista con distancias
            filtrarUbicaciones();

            setTimeout(() => {
                btn.classList.remove('success');
                btn.innerHTML = '<i class="fas fa-location-crosshairs"></i> Actualizar ubicación';
            }, 3000);
        },
        (error) => {
            console.error('Error de geolocalización:', error);
            btn.classList.remove('loading');
            btn.innerHTML = '<i class="fas fa-exclamation-triangle"></i> No se pudo obtener ubicación';
            alert('No se pudo obtener tu ubicación. Por favor, permite el acceso a tu ubicación.');
        }
    );
}

// ========== CALCULAR DISTANCIA ==========
function calcularDistancia(lat1, lon1, lat2, lon2) {
    const R = 6371; // Radio de la Tierra en km
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a =
        Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
        Math.sin(dLon / 2) * Math.sin(dLon / 2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return R * c;
}

// ========== ACTUALIZAR ESTADÍSTICAS ==========
function actualizarEstadisticas(iglesias) {
    const totalIglesias = iglesias.length;
    const departamentos = new Set(iglesias.map(i => i.departamento));
    const distritos = new Set(iglesias.map(i => i.distrito));

    document.getElementById('totalIglesias').textContent = totalIglesias;
    document.getElementById('totalDepartamentos').textContent = departamentos.size;
    document.getElementById('totalDistritos').textContent = distritos.size;
}

// ========== ACTUALIZAR CONTADOR ==========
function actualizarContador(cantidad) {
    const counter = document.getElementById('resultsCounter');
    counter.innerHTML = `Mostrando <strong>${cantidad}</strong> ${cantidad === 1 ? 'ubicación' : 'ubicaciones'}`;
}

// ========== ACTUALIZAR FILTROS ACTIVOS ==========
function actualizarFiltrosActivos() {
    const container = document.getElementById('activeFiltros');
    container.innerHTML = '';

    const distrito = document.getElementById('filtroDistrito').value;
    const depto = document.getElementById('filtroDepartamento').value;
    const buscador = document.getElementById('buscador').value;

    if (distrito) {
        agregarBadgeFiltro(container, `Distrito: ${distrito}`, () => {
            document.getElementById('filtroDistrito').value = '';
            filtrarUbicaciones();
        });
    }

    if (depto) {
        agregarBadgeFiltro(container, `Depto: ${depto}`, () => {
            document.getElementById('filtroDepartamento').value = '';
            filtrarUbicaciones();
        });
    }

    if (buscador) {
        agregarBadgeFiltro(container, `Búsqueda: ${buscador}`, () => {
            document.getElementById('buscador').value = '';
            filtrarUbicaciones();
        });
    }
}

// ========== AGREGAR BADGE DE FILTRO ==========
function agregarBadgeFiltro(container, texto, onRemove) {
    const badge = document.createElement('div');
    badge.className = 'filter-badge';
    badge.innerHTML = `
        ${texto}
        <i class="fas fa-times"></i>
    `;
    badge.querySelector('i').addEventListener('click', onRemove);
    container.appendChild(badge);
}

// ========== CONFIGURAR EVENT LISTENERS ==========
function configurarEventListeners() {
    // Buscador
    document.getElementById('buscador').addEventListener('input', filtrarUbicaciones);

    // Filtros
    document.getElementById('filtroDistrito').addEventListener('change', filtrarUbicaciones);
    document.getElementById('filtroDepartamento').addEventListener('change', filtrarUbicaciones);

    // Slider de distancia
    const sliderDistancia = document.getElementById('filtroDistancia');
    sliderDistancia.addEventListener('input', (e) => {
        document.getElementById('distanciaValor').textContent = e.target.value;
    });
    sliderDistancia.addEventListener('change', filtrarUbicaciones);

    // Toggle de filtros
    const filtersToggle = document.getElementById('filtersToggle');
    const filtersPanel = document.getElementById('filtersPanel');
    const filterChevron = document.getElementById('filter-chevron');

    filtersToggle.addEventListener('click', () => {
        filtersPanel.classList.toggle('open');
        filterChevron.classList.toggle('rotate');
        filtersToggle.classList.toggle('active');
    });

    // Limpiar filtros
    document.getElementById('btnLimpiarFiltros').addEventListener('click', () => {
        document.getElementById('buscador').value = '';
        document.getElementById('filtroDistrito').value = '';
        document.getElementById('filtroDepartamento').value = '';
        document.getElementById('filtroDistancia').value = 50;
        document.getElementById('distanciaValor').textContent = '50';
        filtrarUbicaciones();
    });

    // Aplicar filtros (solo cierra el panel en móvil)
    document.getElementById('btnAplicarFiltros').addEventListener('click', () => {
        filtrarUbicaciones();
        if (window.innerWidth < 1200) {
            filtersPanel.classList.remove('open');
            filterChevron.classList.remove('rotate');
            filtersToggle.classList.remove('active');
        }
    });

    // Geolocalización
    document.getElementById('btnUbicarme').addEventListener('click', obtenerUbicacion);

    // Toggle vista móvil
    const toggleBtns = document.querySelectorAll('.toggle-btn');
    toggleBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const view = btn.dataset.view;
            toggleBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const sidebar = document.querySelector('.sidebar');
            const mapWrapper = document.querySelector('.map-wrapper');

            if (view === 'mapa') {
                sidebar.style.display = 'none';
                mapWrapper.style.display = 'flex';
                setTimeout(() => mapa.invalidateSize(), 100);
            } else {
                sidebar.style.display = 'flex';
                mapWrapper.style.display = 'none';
            }
        });
    });
}

// ========== MOSTRAR ERROR ==========
function mostrarError(mensaje) {
    const lista = document.getElementById('listaUbicaciones');
    lista.innerHTML = `
        <div class="no-results">
            <i class="fas fa-exclamation-triangle"></i>
            <p>${mensaje}</p>
        </div>
    `;
}