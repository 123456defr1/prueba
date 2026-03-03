// ================= DATOS DE EVENTOS =================
// Aquí se almacenarán los datos de eventos cargados desde PHP
// eventosData se declara en el HTML generado por PHP

// ================= NAVEGACIÓN =================

function verEvento(eventoId) {
    // Ocultar lista de eventos
    document.getElementById('eventos-lista').classList.add('hidden');

    // Mostrar detalle del evento
    const detalleSection = document.getElementById('evento-detalle');
    detalleSection.classList.remove('hidden');

    // Cargar datos del evento
    cargarDetalleEvento(eventoId);

    // Scroll al inicio
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function volver() {
    // Ocultar detalle
    document.getElementById('evento-detalle').classList.add('hidden');

    // Mostrar lista
    document.getElementById('eventos-lista').classList.remove('hidden');

    // Scroll al inicio
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ================= CARGAR DETALLE =================

function cargarDetalleEvento(eventoId) {
    const evento = eventosData[eventoId] || {
        titulo: 'Evento de Ejemplo',
        imagen: `${typeof BASE_URL !== 'undefined' ? BASE_URL : '/iglesia/'}vistas/Imagenes/mas7.jpg`,
        fecha: '2026-01-30',
        lugar: 'Iglesia Central',
        descripcion: 'Descripción del evento aquí...',
        galeria: []
    };

    // Actualizar contenido
    document.getElementById('detalle-titulo').textContent = evento.titulo;
    document.getElementById('detalle-imagen').src = evento.imagen;
    document.getElementById('detalle-fecha').textContent = evento.fecha;
    document.getElementById('detalle-hora').textContent = evento.hora || 'Por confirmar';
    document.getElementById('detalle-lugar').textContent = evento.lugar;
    document.getElementById('detalle-descripcion').textContent = evento.descripcion;

    // Cargar galería de fotos
    const galeriaContainer = document.getElementById('galeria-fotos');
    galeriaContainer.innerHTML = ''; // Limpiar galería anterior

    if (evento.galeria && evento.galeria.length > 0) {

        // Agregar título a la galería
        const tituloGaleria = document.createElement('h3');
        tituloGaleria.textContent = 'Galería de Fotos';
        tituloGaleria.style.cssText = 'margin-bottom: 1rem; color: #741d2d; font-size: 1.5rem;';
        galeriaContainer.appendChild(tituloGaleria);

        // Crear contenedor para las imágenes
        const imageGrid = document.createElement('div');
        imageGrid.style.cssText = 'display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem;';

        evento.galeria.forEach(function (foto, index) {
            const img = document.createElement('img');
            img.src = foto;
            img.alt = evento.titulo + ' - Foto ' + (index + 1);
            img.loading = 'lazy';
            img.style.cssText = 'width: 100%; height: 200px; object-fit: cover; border-radius: 8px; cursor: pointer; transition: transform 0.3s;';
            img.onmouseover = function () { this.style.transform = 'scale(1.05)'; };
            img.onmouseout = function () { this.style.transform = 'scale(1)'; };
            // Add error handling for images
            img.onerror = function () {
                this.style.display = 'none';
            };
            imageGrid.appendChild(img);
        });

        galeriaContainer.appendChild(imageGrid);
    } else {
        galeriaContainer.innerHTML = '<div style="text-align:center; padding: 2rem; background: #f5f5f5; border-radius: 8px; margin-top: 1rem;"><i class="bi bi-images" style="font-size: 3rem; color: #ccc;"></i><p style="color:#999; margin-top: 1rem;">No hay fotos disponibles para este evento</p></div>';
    }
}

// ================= LIGHTBOX =================

const lightbox = document.getElementById('lightbox');
const lightboxImg = document.getElementById('lightbox-img');
const lightboxClose = document.querySelector('.lightbox-close');

// Abrir lightbox al hacer clic en imágenes de la galería
document.addEventListener('click', function (e) {
    if (e.target.matches('.galeria img') || e.target.matches('#galeria-fotos img')) {
        lightbox.classList.remove('hidden');
        lightboxImg.src = e.target.src;
        document.body.style.overflow = 'hidden'; // Prevenir scroll
    }
});

// Cerrar lightbox
function cerrarLightbox() {
    lightbox.classList.add('hidden');
    document.body.style.overflow = ''; // Restaurar scroll
}

if (lightboxClose) {
    lightboxClose.addEventListener('click', cerrarLightbox);
}

// Cerrar con ESC
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && !lightbox.classList.contains('hidden')) {
        cerrarLightbox();
    }
});

// Cerrar al hacer clic fuera de la imagen
lightbox?.addEventListener('click', function (e) {
    if (e.target === lightbox) {
        cerrarLightbox();
    }
});

// ================= HEADER SCROLL =================

const header = document.getElementById('header');

if (header) {
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
            header.classList.remove('transparent');
        } else {
            header.classList.add('transparent');
            header.classList.remove('scrolled');
        }
    });
}

// ================= MENÚ MÓVIL =================

const menuToggle = document.querySelector('.menu-toggle');
const mobileNav = document.querySelector('.mobile-nav');

if (menuToggle && mobileNav) {
    menuToggle.addEventListener('click', () => {
        mobileNav.classList.toggle('active');
    });
}

// ================= BOTÓN "VER MÁS FOTOS" =================

const verMasFotosBtn = document.getElementById('ver-mas-fotos');

if (verMasFotosBtn) {
    verMasFotosBtn.addEventListener('click', function () {
        // Cerrar lightbox y hacer scroll a la galería
        cerrarLightbox();
        const galeriaSection = document.getElementById('galeria-fotos');
        if (galeriaSection) {
            galeriaSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
}

// ================= INICIALIZACIÓN =================

document.addEventListener('DOMContentLoaded', function () {
    // Aquí puedes cargar datos de eventos desde PHP
    // Por ejemplo, usando una variable global definida en el HTML
    if (typeof EVENTOS_PHP !== 'undefined') {
        Object.assign(eventosData, EVENTOS_PHP);
    }
});
