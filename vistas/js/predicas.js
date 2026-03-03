function openVideo(youtubeID) {
    if (!youtubeID) return;
    const modal = document.getElementById('videoModal');
    const iframe = document.getElementById('youtubePlayer');
    iframe.src = `https://www.youtube.com/embed/${youtubeID}?autoplay=1`;
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeVideo() {
    const modal = document.getElementById('videoModal');
    const iframe = document.getElementById('youtubePlayer');
    iframe.src = '';
    modal.classList.remove('active');
    document.body.style.overflow = '';
}

// Cerrar con ESC
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeVideo();
});

// Cerrar al click fuera del video
document.getElementById('videoModal').addEventListener('click', (e) => {
    if (e.target.id === 'videoModal') closeVideo();
});
