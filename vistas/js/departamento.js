
// ==================== GLOBAL FUNCTIONS ====================

// Define changeTheme globally so it's always available
window.changeTheme = function (primary, secondary, bg, btnElement) {
    const root = document.documentElement;
    document.body.style.transition = "background 0.5s ease";

    root.style.setProperty('--dept-primary', primary);
    root.style.setProperty('--dept-secondary', secondary);

    document.body.style.backgroundColor = bg;

    const hero = document.querySelector('.hero-section');
    if (hero) {
        hero.style.background = `linear-gradient(180deg, ${secondary} 0%, ${primary} 100%)`;
    }

    const blob = document.querySelector('.blob-shape');
    if (blob) {
        blob.style.background = bg;
        blob.style.borderColor = primary;
    }

    // Update active class
    const btns = document.querySelectorAll('.theme-btn');
    btns.forEach(b => b.classList.remove('active'));

    if (btnElement) {
        btnElement.classList.add('active');
    } else if (window.event && window.event.target) {
        // Fallback for inline calls without 'this'
        window.event.target.classList.add('active');
    }
};

window.nuevaPromesa = function () {
    const txt = document.getElementById('promesa-texto');
    const cite = document.getElementById('promesa-cita');

    if (!txt || !cite) return;

    const promesas = [
        { t: "Bástate mi gracia; porque mi poder se perfecciona en la debilidad.", c: "- 2 Corintios 12:9" },
        { t: "Jehová está en medio de ti, poderoso, él salvará; se gozará sobre ti con alegría.", c: "- Sofonías 3:17" },
        { t: "Deléitate asimismo en Jehová, y él te concederá las peticiones de tu corazón.", c: "- Salmo 37:4" },
        { t: "Bienaventurada la que creyó, porque se cumplirá lo que le fue dicho de parte del Señor.", c: "- Lucas 1:45" },
        { t: "Todo lo puedo en Cristo que me fortalece.", c: "- Filipenses 4:13" },
        { t: "Mujer virtuosa, ¿quién la hallará? Porque su estima sobrepasa largamente a la de las piedras preciosas.", c: "- Proverbios 31:10" }
    ];

    txt.style.opacity = 0;
    cite.style.opacity = 0;

    setTimeout(() => {
        const random = promesas[Math.floor(Math.random() * promesas.length)];
        txt.innerText = '"' + random.t + '"';
        cite.innerText = random.c;

        txt.style.opacity = 1;
        cite.style.opacity = 1;
    }, 500);
};

// ==================== INITIALIZATION ====================

function initPage() {
    // Music Player
    if (document.getElementById('main-audio')) {
        initMusicPlayer();
    }

    // Countdown
    const countdownContainer = document.getElementById('countdown-timer');
    if (countdownContainer) {
        if (countdownContainer.dataset.eventDate) {
            initCountdown(countdownContainer.dataset.eventDate);
        } else {
            countdownContainer.innerHTML = "<h4 class='text-white'>Próximamente más eventos</h4>";
        }
    }

    // Infantil Games
    if (document.getElementById('modalJuego')) {
        initInfantilGames();
    }
}

// Run init when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPage);
} else {
    initPage();
}

// ==================== FEATURE SPECIFIC FUNCTIONS ====================

function initMusicPlayer() {
    let currentTrackIndex = -1;
    const tracks = document.querySelectorAll('.track-item');
    const audio = document.getElementById('main-audio');
    const playBtn = document.getElementById('play-btn');
    const titleEl = document.getElementById('player-title');
    const artistEl = document.getElementById('player-artist');
    const seekSlider = document.getElementById('seek-slider');
    const currentTimeEl = document.getElementById('current-time');
    const totalDurationEl = document.getElementById('total-duration');
    let isPlaying = false;

    window.loadTrack = function (index) {
        if (index < 0 || index >= tracks.length) return;

        tracks.forEach(t => {
            t.classList.remove('bg-dark', 'bg-opacity-50');
            const icon = t.querySelector('.play-icon');
            if (icon) {
                icon.classList.replace('bi-pause-circle-fill', 'bi-play-circle');
                icon.classList.add('opacity-50');
            }
        });

        const track = tracks[index];
        track.classList.add('bg-dark', 'bg-opacity-50');
        const icon = track.querySelector('.play-icon');
        if (icon) {
            icon.classList.replace('bi-play-circle', 'bi-pause-circle-fill');
            icon.classList.remove('opacity-50');
        }

        // Safety check for elements
        if (titleEl) titleEl.textContent = track.dataset.title;
        if (artistEl) artistEl.textContent = track.dataset.artist;

        if (seekSlider) seekSlider.value = 0;
        if (currentTimeEl) currentTimeEl.textContent = "0:00";

        let src = track.dataset.src;
        if (audio) {
            audio.src = src;
            currentTrackIndex = index;
            playTrack();
        }
    };

    window.playTrack = function () {
        audio.play();
        isPlaying = true;
        playBtn.innerHTML = '<i class="bi bi-pause-fill fs-4"></i>';
        document.querySelectorAll('.bar').forEach(b => b.style.animationPlayState = 'running');
    };

    window.togglePlay = function () {
        if (currentTrackIndex === -1) {
            loadTrack(0);
            return;
        }

        if (isPlaying) {
            audio.pause();
            isPlaying = false;
            playBtn.innerHTML = '<i class="bi bi-play-fill fs-4"></i>';
            document.querySelectorAll('.bar').forEach(b => b.style.animationPlayState = 'paused');
        } else {
            playTrack();
        }
    };

    window.nextTrack = function () {
        let next = currentTrackIndex + 1;
        if (next >= tracks.length) next = 0;
        loadTrack(next);
    };

    window.prevTrack = function () {
        let prev = currentTrackIndex - 1;
        if (prev < 0) prev = tracks.length - 1;
        loadTrack(prev);
    };

    if (audio) {
        audio.addEventListener('ended', nextTrack);
        audio.addEventListener('timeupdate', updateProgress);
        audio.addEventListener('loadedmetadata', () => {
            if (totalDurationEl) totalDurationEl.textContent = formatTime(audio.duration);
            if (seekSlider) seekSlider.max = Math.floor(audio.duration);
        });
    }

    if (seekSlider && audio) {
        seekSlider.addEventListener('input', () => {
            audio.currentTime = seekSlider.value;
        });
    }

    function updateProgress() {
        if (audio && audio.duration && seekSlider && currentTimeEl) {
            seekSlider.value = audio.currentTime;
            currentTimeEl.textContent = formatTime(audio.currentTime);
        }
    }

    function formatTime(seconds) {
        const min = Math.floor(seconds / 60);
        const sec = Math.floor(seconds % 60);
        return `${min}:${sec < 10 ? '0' : ''}${sec}`;
    }
}

function initCountdown(eventDateStr) {
    const countDownDate = new Date(eventDateStr).getTime();

    const timer = setInterval(function () {
        const now = new Date().getTime();
        const distance = countDownDate - now;

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        if (document.getElementById("days")) document.getElementById("days").innerHTML = days < 10 ? "0" + days : days;
        if (document.getElementById("hours")) document.getElementById("hours").innerHTML = hours < 10 ? "0" + hours : hours;
        if (document.getElementById("minutes")) document.getElementById("minutes").innerHTML = minutes < 10 ? "0" + minutes : minutes;
        if (document.getElementById("seconds")) document.getElementById("seconds").innerHTML = seconds < 10 ? "0" + seconds : seconds;

        if (distance < 0) {
            clearInterval(timer);
            const container = document.getElementById("countdown-timer");
            if (container) container.innerHTML = "<h3 class='text-white'>¡EL EVENTO HA COMENZADO!</h3>";
        }
    }, 1000);
}

function initInfantilGames() {
    let currentGame = null;
    const modalElement = document.getElementById('modalJuego');
    const modalBody = document.getElementById('contenedorJuego');
    const tituloJuego = document.getElementById('tituloJuego');
    let modalInstance = null;

    if (!modalElement || !modalBody) return;

    window.abrirJuego = function (juego) {
        if (!modalInstance) {
            // Check if bootstrap is available
            if (typeof bootstrap !== 'undefined') {
                modalInstance = new bootstrap.Modal(modalElement);
            } else {
                console.error("Bootstrap JS not loaded");
                return;
            }
        }
        currentGame = juego;
        modalBody.innerHTML = '';

        if (juego === 'memoria') {
            tituloJuego.innerText = 'Memoria Bíblica';
            iniciarMemoria();
        } else if (juego === 'rompecabezas') {
            tituloJuego.innerText = 'Rompecabezas';
            iniciarRompecabezas();
        } else if (juego === 'colorear') {
            tituloJuego.innerText = '¡A Colorear!';
            iniciarColorear();
        }

        modalInstance.show();
    };

    // --- MEMORIA ---
    const memoryIcons = [
        'bi-heart-fill', 'bi-star-fill', 'bi-book-half', 'bi-gift-fill',
        'bi-cloud-fill', 'bi-sun-fill', 'bi-flower1', 'bi-music-note-beamed'
    ];

    window.iniciarMemoria = function () {
        let cards = [...memoryIcons, ...memoryIcons];
        cards.sort(() => 0.5 - Math.random());

        let html = '<div id="game-board-memory">';
        cards.forEach((icon, index) => {
            html += `
                <div class="memory-card" data-icon="${icon}" onclick="flipCard(this)">
                    <div class="back"><i class="bi bi-question-circle-fill"></i></div>
                    <div class="front text-primary"><i class="bi ${icon}"></i></div>
                </div>
            `;
        });
        html += '</div>';
        html += '<div class="text-center w-100 pb-3"><button class="btn btn-warning btn-sm rounded-pill" onclick="iniciarMemoria()">Reiniciar</button></div>';
        modalBody.innerHTML = html;
    };

    let hasFlippedCard = false;
    let lockBoard = false;
    let firstCard, secondCard;

    window.flipCard = function (card) {
        if (lockBoard) return;
        if (card === firstCard) return;

        card.classList.add('flipped');

        if (!hasFlippedCard) {
            hasFlippedCard = true;
            firstCard = card;
            return;
        }

        secondCard = card;
        checkForMatch();
    };

    function checkForMatch() {
        let isMatch = firstCard.dataset.icon === secondCard.dataset.icon;
        isMatch ? disableCards() : unflipCards();
    }

    function disableCards() {
        firstCard.onclick = null;
        secondCard.onclick = null;
        resetBoard();
    }

    function unflipCards() {
        lockBoard = true;
        setTimeout(() => {
            firstCard.classList.remove('flipped');
            secondCard.classList.remove('flipped');
            resetBoard();
        }, 1000);
    }

    function resetBoard() {
        [hasFlippedCard, lockBoard] = [false, false];
        [firstCard, secondCard] = [null, null];
    }

    // --- ROMPECABEZAS ---
    const puzzleImage = 'https://picsum.photos/320?random=1';

    window.iniciarRompecabezas = function () {
        let html = `
            <div class="d-flex flex-column align-items-center p-3">
                <p class="mb-2 small">Haz clic en dos piezas para intercambiarlas.</p>
                <div id="puzzle-container"></div>
                <button class="btn btn-warning btn-sm rounded-pill mt-3" onclick="iniciarRompecabezas()">Mezclar</button>
                <div id="puzzle-message" class="mt-2 fw-bold text-success"></div>
            </div>
        `;
        modalBody.innerHTML = html;

        const container = document.getElementById('puzzle-container');
        let pieces = [];
        for (let i = 0; i < 9; i++) pieces.push(i);

        pieces.sort(() => 0.5 - Math.random());

        pieces.forEach((pos, index) => {
            let div = document.createElement('div');
            div.className = 'puzzle-piece';
            let row = Math.floor(pos / 3);
            let col = pos % 3;
            div.style.backgroundImage = `url(${puzzleImage})`;
            div.style.backgroundPosition = `-${col * 106}px -${row * 106}px`;
            div.dataset.current = index;
            div.dataset.correct = pos;
            div.onclick = () => selectPiece(div);
            container.appendChild(div);
        });
    };

    let selectedPiece = null;

    function selectPiece(piece) {
        if (!selectedPiece) {
            selectedPiece = piece;
            piece.style.opacity = '0.5';
            piece.style.transform = 'scale(0.9)';
        } else {
            let tempBg = selectedPiece.style.backgroundPosition;
            let tempCorrect = selectedPiece.dataset.correct;

            selectedPiece.style.backgroundPosition = piece.style.backgroundPosition;
            selectedPiece.dataset.correct = piece.dataset.correct;

            piece.style.backgroundPosition = tempBg;
            piece.dataset.correct = tempCorrect;

            selectedPiece.style.opacity = '1';
            selectedPiece.style.transform = 'none';
            selectedPiece = null;

            checkPuzzleWin();
        }
    }

    function checkPuzzleWin() {
        const pieces = document.querySelectorAll('.puzzle-piece');
        let win = true;
        pieces.forEach((p, index) => {
            if (parseInt(p.dataset.correct) !== index) win = false;
        });

        if (win) {
            document.getElementById('puzzle-message').innerText = "¡Excelente! ¡Lo lograste!";
            launchConfetti();
        }
    }

    // --- COLOREAR ---
    let painting = false;
    let brushColor = '#000000';
    let brushSize = 5;

    window.iniciarColorear = function () {
        let html = `
            <div id="canvas-container">
                <div class="color-palette mb-2">
                    <div class="color-swatch active" style="background:#000000" onclick="setColor(this, '#000000')"></div>
                    <div class="color-swatch" style="background:#ff0000" onclick="setColor(this, '#ff0000')"></div>
                    <div class="color-swatch" style="background:#00ff00" onclick="setColor(this, '#00ff00')"></div>
                    <div class="color-swatch" style="background:#0000ff" onclick="setColor(this, '#0000ff')"></div>
                    <div class="color-swatch" style="background:#ffff00" onclick="setColor(this, '#ffff00')"></div>
                    <div class="color-swatch" style="background:#ff00ff" onclick="setColor(this, '#ff00ff')"></div>
                    <div class="color-swatch border" style="background:#ffffff" onclick="setColor(this, '#ffffff')"><i class="bi bi-eraser text-dark d-block text-center" style="line-height:26px; font-size: 12px;"></i></div>
                </div>
                <canvas id="drawing-board" width="500" height="350"></canvas>
                <button class="btn btn-outline-danger btn-sm rounded-pill mt-2" onclick="limpiarLienzo()">Borrar Todo</button>
                <p class="small text-muted mt-1">¡Usa tu creatividad!</p>
            </div>
        `;
        modalBody.innerHTML = html;

        const canvas = document.getElementById('drawing-board');
        const ctx = canvas.getContext('2d');

        canvas.onmousedown = function (e) {
            painting = true;
            draw(e, canvas, ctx);
        };
        canvas.onmouseup = function () {
            painting = false;
            ctx.beginPath();
        };
        canvas.onmousemove = function (e) {
            draw(e, canvas, ctx);
        };

        canvas.addEventListener('touchstart', function (e) {
            painting = true;
            draw(e.touches[0], canvas, ctx);
            e.preventDefault();
        }, { passive: false });
        canvas.addEventListener('touchend', function (e) {
            painting = false;
            ctx.beginPath();
            e.preventDefault();
        });
        canvas.addEventListener('touchmove', function (e) {
            draw(e.touches[0], canvas, ctx);
            e.preventDefault();
        }, { passive: false });
    };

    window.setColor = function (el, color) {
        brushColor = color;
        brushSize = (color === '#ffffff') ? 20 : 5;

        document.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('active'));
        el.classList.add('active');
    };

    function draw(e, canvas, ctx) {
        if (!painting) return;

        const rect = canvas.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        ctx.lineWidth = brushSize;
        ctx.lineCap = 'round';
        ctx.strokeStyle = brushColor;

        ctx.lineTo(x, y);
        ctx.stroke();
        ctx.beginPath();
        ctx.moveTo(x, y);
    }

    window.limpiarLienzo = function () {
        const canvas = document.getElementById('drawing-board');
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    };

    function launchConfetti() {
        const container = document.getElementById('contenedorJuego');
        if (!container) return;
        for (let i = 0; i < 30; i++) {
            let c = document.createElement('div');
            c.style.position = 'absolute';
            c.style.width = '10px';
            c.style.height = '10px';
            c.style.background = ['#f00', '#0f0', '#00f', '#ff0'][Math.floor(Math.random() * 4)];
            c.style.left = (Math.random() * 80 + 10) + '%';
            c.style.top = '10%';
            c.style.borderRadius = '50%';
            c.style.transition = 'all 1s ease-out';
            container.appendChild(c);

            setTimeout(() => {
                c.style.top = (Math.random() * 80 + 20) + '%';
                c.style.opacity = 0;
            }, 50);
            setTimeout(() => c.remove(), 1000);
        }
    }
}
