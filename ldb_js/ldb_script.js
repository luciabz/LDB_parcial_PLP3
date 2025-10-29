// ldb_script.js
// Reproductor interactivo y lógica de UI

document.addEventListener('DOMContentLoaded', function() {
  // Cargar galería de canciones
  fetch('ldb_includes/ldb_galeria.php' + window.location.search)
    .then(r => r.text())
    .then(html => {
      document.getElementById('ms-galeria').innerHTML = html;
      inicializarReproductor();
      inicializarFavoritos();
    });

  // Busqueda
  document.getElementById('busqueda-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const q = this.q.value.trim();
    window.location.search = q ? ('?q=' + encodeURIComponent(q)) : '';
  });

  // Suscripción (feedback)
  const form = document.getElementById('suscripcion-form');
  if (form) {
    form.addEventListener('submit', function(e) {
      if (!form.nombre.value.trim() || !form.email.value.trim()) {
        e.preventDefault();
        alert('Completa todos los campos correctamente.');
      }
    });
  }
});

// Reproductor interactivo
let playlist = [];
let current = 0;
let audio = null;

function inicializarReproductor() {
  const cards = document.querySelectorAll('.ms-card');
  playlist = Array.from(cards).map(card => {
    return {
      id: card.dataset.id,
      titulo: card.querySelector('.ms-titulo').textContent,
      artista: card.querySelector('.ms-artista').textContent,
      src: card.querySelector('audio').src
    };
  });
  if (playlist.length === 0) return;
  // Restaurar última canción
  const last = localStorage.getItem('ms_last');
  current = last ? playlist.findIndex(c => c.id === last) : 0;
  renderReproductor();
}

function renderReproductor() {
  const cont = document.getElementById('ms-reproductor');
  if (!playlist.length) {
    cont.innerHTML = '<p>No hay canciones para reproducir.</p>';
    return;
  }
  const song = playlist[current];
  cont.innerHTML = `
    <div><strong>${song.titulo}</strong> - <span>${song.artista}</span></div>
    <div class="ms-controles">
      <button id="ms-prev" title="Anterior">⏮️</button>
      <button id="ms-play" title="Play/Pause">▶️</button>
      <button id="ms-next" title="Siguiente">⏭️</button>
    </div>
    <div class="ms-barra-progreso"><div class="ms-progreso" style="width:0%"></div></div>
    <audio id="ms-audio" src="${song.src}"></audio>
    <div class="ms-playlist">
      ${playlist.map((c, i) => `<div class="ms-playlist-item${i===current?' active':''}" data-idx="${i}">${c.titulo} - <span>${c.artista}</span></div>`).join('')}
    </div>
  `;
  audio = cont.querySelector('#ms-audio');
  const playBtn = cont.querySelector('#ms-play');
  let playing = false;
  playBtn.onclick = () => {
    if (audio.paused) { audio.play(); playBtn.textContent = '⏸️'; playing = true; }
    else { audio.pause(); playBtn.textContent = '▶️'; playing = false; }
  };
  cont.querySelector('#ms-prev').onclick = () => cambiarCancion(-1);
  cont.querySelector('#ms-next').onclick = () => cambiarCancion(1);
  audio.ontimeupdate = () => {
    const prog = cont.querySelector('.ms-progreso');
    prog.style.width = ((audio.currentTime/audio.duration)*100 || 0) + '%';
  };
  audio.onended = () => cambiarCancion(1);
  // Playlist click
  cont.querySelectorAll('.ms-playlist-item').forEach(item => {
    item.onclick = () => {
      current = parseInt(item.dataset.idx);
      localStorage.setItem('ms_last', playlist[current].id);
      renderReproductor();
    };
  });
  // Guardar última canción
  localStorage.setItem('ms_last', song.id);
}

function cambiarCancion(dir) {
  current = (current + dir + playlist.length) % playlist.length;
  renderReproductor();
}

// Favoritos (solo UI, persistencia vía AJAX a futuro)
function inicializarFavoritos() {
  document.querySelectorAll('.ms-favorito').forEach(btn => {
    btn.onclick = function() {
      this.classList.toggle('fav');
      // Aquí se puede hacer un fetch/AJAX a ldb_favoritos.php
    };
  });
}
