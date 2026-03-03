// Cargar ubicaciones desde el archivo JSON
fetch('iglesia/vistas/json/iglesias.json')
    .then(response => response.json())
    .then(iglesias => {
        inicializarMapa(iglesias);
    })
    .catch(error => {
        console.error('Error al cargar las ubicaciones:', error);
    });

function inicializarMapa(iglesias) {
    // Inicializar el mapa de Leaflet centrado en El Salvador
    const mapa = L.map('mapa').setView([13.7942, -88.8965], 9);

    // Agregar capa de tiles de OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 18
    }).addTo(mapa);

    // Objeto para guardar los marcadores
    const marcadores = {};

    // Función para renderizar la lista de ubicaciones
    function renderizarLista(iglesiasFiltradas = iglesias) {
        const lista = document.getElementById('listaUbicaciones');
        lista.innerHTML = '';

        iglesiasFiltradas.forEach((iglesia, index) => {
            const item = document.createElement('div');
            item.className = 'item';
            item.innerHTML = `
                <strong>${iglesia.nombre}</strong>
                <small>${iglesia.departamento} - ${iglesia.distrito}</small>
            `;

            // Al hacer clic en un item, centrar el mapa en esa ubicación
            item.addEventListener('click', () => {
                mapa.setView([iglesia.lat, iglesia.lng], 14);
                marcadores[iglesia.id].openPopup();

                // Marcar como activo
                document.querySelectorAll('.item').forEach(i => i.classList.remove('active'));
                item.classList.add('active');
            });

            lista.appendChild(item);
        });
    }

    // Agregar marcadores al mapa
    iglesias.forEach((iglesia) => {
        const marker = L.marker([iglesia.lat, iglesia.lng]).addTo(mapa);
        marker.bindPopup(`
            <strong>${iglesia.nombre}</strong><br>
            ${iglesia.direccion ? iglesia.direccion + '<br>' : ''}
            ${iglesia.departamento} - ${iglesia.distrito}
        `);
        marcadores[iglesia.id] = marker;
    });

    // Renderizar la lista inicial
    renderizarLista();

    // Poblar los filtros con opciones únicas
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

    // Funcionalidad de filtros
    function filtrarUbicaciones() {
        const distritoSeleccionado = filtroDistrito.value;
        const deptoSeleccionado = filtroDepartamento.value;

        const filtradas = iglesias.filter(iglesia => {
            const coincideDistrito = !distritoSeleccionado || iglesia.distrito === distritoSeleccionado;
            const coincideDepto = !deptoSeleccionado || iglesia.departamento === deptoSeleccionado;
            return coincideDistrito && coincideDepto;
        });

        renderizarLista(filtradas);

        // Ajustar vista del mapa para mostrar todas las ubicaciones filtradas
        if (filtradas.length > 0) {
            const bounds = L.latLngBounds(filtradas.map(i => [i.lat, i.lng]));
            mapa.fitBounds(bounds, { padding: [50, 50] });
        }
    }

    filtroDistrito.addEventListener('change', filtrarUbicaciones);
    filtroDepartamento.addEventListener('change', filtrarUbicaciones);
}