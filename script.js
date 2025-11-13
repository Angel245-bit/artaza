const musicBtn = document.getElementById('music-btn');
const bgMusic = document.getElementById('bg-music');

let isPlaying = false;

musicBtn.addEventListener('click', () => {
  if (!isPlaying) {
    bgMusic.play();
    isPlaying = true;
    musicBtn.textContent = '⏸️ Pausar Música';
  } else {
    bgMusic.pause();
    isPlaying = false;
    musicBtn.textContent = '🎵 Activar Música';
  }
});
document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("formPartida");
    const btnAgregar = document.getElementById("btnAgregar");
    const btnModificar = document.getElementById("btnModificar");
    const btnCancelar = document.getElementById("btnCancelar");

    document.querySelectorAll(".editar-btn").forEach(btn => {
        btn.addEventListener("click", () => {
            document.getElementById("id").value = btn.dataset.id;
            document.getElementById("titulo").value = btn.dataset.titulo;
            document.getElementById("descripcion").value = btn.dataset.descripcion;
            document.getElementById("video_url").value = btn.dataset.video;

            btnAgregar.style.display = "none";
            btnModificar.style.display = "inline-block";
            btnCancelar.style.display = "inline-block";
        });
    });

    btnCancelar.addEventListener("click", () => {
        form.reset();
        btnAgregar.style.display = "inline-block";
        btnModificar.style.display = "none";
        btnCancelar.style.display = "none";
    });
});
document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("formLibro");
    const btnAgregar = document.getElementById("btnAgregar");
    const btnModificar = document.getElementById("btnModificar");
    const btnCancelar = document.getElementById("btnCancelar");

    document.querySelectorAll(".editar-btn").forEach(btn => {
        btn.addEventListener("click", () => {
            document.getElementById("id").value = btn.dataset.id;
            document.getElementById("titulo").value = btn.dataset.titulo;
            document.getElementById("autor").value = btn.dataset.autor;
            document.getElementById("enlace").value = btn.dataset.enlace;

            btnAgregar.style.display = "none";
            btnModificar.style.display = "inline-block";
            btnCancelar.style.display = "inline-block";
        });
    });

    btnCancelar.addEventListener("click", () => {
        form.reset();
        btnAgregar.style.display = "inline-block";
        btnModificar.style.display = "none";
        btnCancelar.style.display = "none";
    });
});


