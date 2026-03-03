// Obtener número del himno desde URL
const urlParams = new URLSearchParams(window.location.search);
const numeroHimno = urlParams.get('numero');

if (!numeroHimno) {
    alert('No se especificó el número del himno');
    window.location.href = `${typeof BASE_URL !== 'undefined' ? BASE_URL : '/iglesia/'}himnarioinspirado`;
}

// Cargar himno desde JSON
const jsonFile = `${typeof BASE_URL !== 'undefined' ? BASE_URL : '/iglesia/'}vistas/himnos_inspirados/${String(numeroHimno).padStart(3, '0')}.json`;

fetch(jsonFile)
    .then(response => {
        if (!response.ok) {
            throw new Error('Himno no encontrado');
        }
        return response.json();
    })
    .then(himno => {
        // Ocultar loading
        document.getElementById('loading').style.display = 'none';
        document.getElementById('hymn-content').classList.add('active');

        // Mostrar datos del himno
        document.getElementById('hymn-number').textContent = himno.numero;
        document.getElementById('hymn-title').textContent = himno.titulo;
        document.getElementById('header-title').textContent = himno.titulo;
        document.getElementById('player-title').textContent = himno.titulo;

        // Mostrar artista
        if (himno.artista) {
            document.getElementById('artist-text').textContent = himno.artista;
            document.getElementById('hymn-artist').style.display = 'block';
        } else {
            document.getElementById('hymn-artist').style.display = 'none';
        }

        // Mostrar departamento
        const deptNames = {
            'femenil': 'Actividades Femeniles',
            'infantil': 'Actividades Infantiles',
            'juvenil': 'Actividades Juveniles',
            'distrito1': 'Distrito 1',
            'distrito2': 'Distrito 2',
            'distrito3': 'Distrito 3',
            'distrito7': 'Distrito 7',
            'distrito8': 'Distrito 8',
            'otros': 'Otros'
        };
        document.getElementById('hymn-department').textContent = deptNames[himno.departamento] || himno.departamento;

        // Mostrar letra
        const letra = Array.isArray(himno.letra) ? himno.letra.join('\n') : himno.letra;
        document.getElementById('hymn-lyrics').textContent = letra;

        // Configurar audio si existe
        if (himno.audio && himno.audio.trim() !== '') {
            document.getElementById('audio-player-container').classList.add('active');
            setupAudioPlayer(himno.audio);
        } else {
            document.getElementById('no-audio').style.display = 'block';
        }
    })
    .catch(error => {
        document.getElementById('loading').innerHTML = `
            <i class="bi bi-exclamation-circle" style="font-size: 4rem; color: #ef4444;"></i>
            <h3 style="color: #1f2937; margin-top: 20px;">Error al cargar el himno</h3>
            <p style="color: #6b7280;">${error.message}</p>
            <a href="${typeof BASE_URL !== 'undefined' ? BASE_URL : '/iglesia/'}himnarioinspirado" class="btn btn-primary mt-3" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); border: none; padding: 12px 30px; border-radius: 25px; text-decoration: none; display: inline-block;">
                Volver al listado
            </a>
        `;
    });

// Configurar reproductor de audio
function setupAudioPlayer(audioSrc) {
    const audio = document.getElementById('audioPlayer');
    audio.src = audioSrc;
    // No additional listeners needed for default player controls
}

// Formatear tiempo
function formatTime(seconds) {
    if (isNaN(seconds)) return '0:00';
    const mins = Math.floor(seconds / 60);
    const secs = Math.floor(seconds % 60);
    return `${mins}:${secs.toString().padStart(2, '0')}`;
}
