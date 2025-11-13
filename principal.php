<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Historic.Chess - Página principal</title>

    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <img class="background-image" src="textura-color-verde-oscuro-grunge_469558-36318.jpg" alt="Fondo verde oscuro" />

    <header>
        <div class="item"><a href="acerca.html">Historic.Chess</a></div>
        <div class="item" id="fecha-hora">Fecha y hora</div>
        <div class="item" id="datos-usuario"><a href="usuario.php">Usuario</a></div>
        <button id="modo-btn" class="modo-btn">☀️ Modo claro</button>
        <div class="item">
            <a href="#" onclick="if(confirm('¿Seguro que querés cerrar sesión?')){ window.location.href='login.php'; }">Cerrar sesión</a>
        </div>
         
    </header>

    <div class="content">
        Bienvenido: <?php echo htmlspecialchars($usuario['nombre']); ?> (<?php echo htmlspecialchars($usuario['usuario']); ?>)

        
        <h3 id="bienvenido" class="bienvenida"></h3>
    <section class="carrusel">
    <div class="carrusel-container">
        <div class="slide active">
            <img src="../ajedrez_a/img/carlsen.png" alt="Imagen 1">
        </div>
        <div class="slide">
            <img src="../ajedrez_a/img/naka.png" alt="Imagen 2">
        </div>
        <div class="slide">
            <img src="../ajedrez_a/img/fide.png" alt="Imagen 3">
        </div>
        <!-- Botones -->
        <button class="prev">&#10094;</button>
        <button class="next">&#10095;</button>
    </div>
</section>




        <section class="menu-links">
            <div class="item"><a href="historia.php">Historias</a></div>
            <div class="item"><a href="partidas.php">Partidas interesantes</a></div>
            <div class="item"><a href="libros.php">Libros</a></div>
            <div class="item"><a href="peliculas y series.html">Películas y series</a></div>
            <div class="item"><a href="opiniones.html">Opiniones</a></div>
            <div class="item"><a href="leyendas.html">Leyendas</a></div>
            <div class="item"><a href="blog.php">Blog</a></div>
           <div class="item"><a href="cv.php">Mi CV</a></div>
            <div class="item"><a href="galeria.php">Galeria</a></div>
<div class="item"><a href="ver_cvs.php">Ver CVs</a></div>


        </section>

        <h2>🏆 Próximos torneos</h2>
        <div class="torneos">
            <div class="torneo-card">
                <h3>Argentina</h3>
                <p><strong>Descripcion:</strong> CLUB ARGENTINO DE AJEDREZ - BLITZ ESPECIAL CON ALEXEI SHIROV $300.000 EN PREMIOS!! - JUEVES 13/11</p>
                <a href="https://s2.chess-results.com/tnr1291241.aspx?lan=1&SNode=S0" target="_blank" class="btn-ver">Ver más</a>
            </div>
            <div class="torneo-card">
                <h3>Argentina</h3>
                <p><strong>Descripcion:</strong> Club Argentino de Ajedrez - TORNEO IRT Clasico Lunes y Jueves de Noviembre RONDA 3 EL PROXIMO LUNES 17</p>
                <a href="https://s1.chess-results.com/tnr1284592.aspx?lan=1&SNode=S0" target="_blank" class="btn-ver">Ver más</a>
            </div>
            <div class="torneo-card">
                <h3>Argentina</h3>
                <p><strong>Descripcion:</strong>Campeonato de la Ciudad de Buenos Aires 2025 - Sub10 (2016-2017) - FMDA - 9 y 16 de noviembre 15 hs - Clasificatorio a los campeonatos argentinos 2026</p>
                <a href="https://s1.chess-results.com/tnr1293512.aspx?lan=1&SNode=S0" target="_blank" class="btn-ver">Ver más</a>
            </div>
        </div>

        <main>
            <section class="noticias">
                <h2> Noticias recientes de ajedrez</h2>
                <div class="grid-noticias">
                    <article class="noticia">
                        <a href="https://www.chess.com/news/view/ian-nepomniachtchi-wins-2025-candidates-tournament" target="_blank">
                            <img src="../ajedrez_a/img/naka.png" alt="Nepomniachtchi gana los Candidatos 2025">
                            <h3>Nakamura Clinches Candidates Spot As FIDE Announces Cyprus As 2026 Host</h3>
                        </a>
                    </article>
                    <article class="noticia">
                        <a href="https://www.fide.com/news/3251" target="_blank">
                            <img src="../ajedrez_a/img/fide.png" alt="Campeonato Mundial de Ajedrez 2025">
                            <h3>Se confirma la sede del Mundial de Ajedrez 2025</h3>
                        </a>
                    </article>
                    <article class="noticia">
                        <a href="https://chesscul.com/faustino-oro-eliminacion-copa-mundo-ajedrez-2025/" target="_blank">
                            <img src="../ajedrez_a/img/faustino.png" alt="Firouzja regresa a la élite">
                            <h3>Gran enfado de Faustino Oro tras quedar eliminado en la Copa del Mundo de Ajedrez</h3>
                        </a>
                    </article>
                    <article class="noticia">
                        <a href="https://www.chess.com/news/view/chesscom-global-championship-2025" target="_blank">
                            <img src="../ajedrez_a/img/carlsen.png" alt="Chess.com Global Championship 2025">
                            <h3>Carlsen Takes Down Everyone En Route To 11/11</h3>
                        </a>
                    </article>
                </div>
            </section>
        </main>
    </div>

    <footer>
        <p>© 2025 Historic.Chess — Todos los derechos reservados.</p>
        <p>Desarrollado por <a href="#">Ángel Núñez</a></p>
    </footer>

    <script>
        // Actualizar fecha y hora
        function actualizarFechaHora() {
            const ahora = new Date();
            document.getElementById("fecha-hora").textContent = ahora.toLocaleString("es-AR", {
                dateStyle: "short",
                timeStyle: "medium"
            });
        }
        actualizarFechaHora();
        setInterval(actualizarFechaHora, 1000);

        // Mostrar datos completos del usuario logueado
        const usuario = JSON.parse(localStorage.getItem('usuarioRegistrado'));
        if (usuario) {
            document.getElementById("bienvenida").textContent =
                `Bienvenido, ${usuario.nombre} ${usuario.apellido} | Usuario: ${usuario.usuario} | Email: ${usuario.email}`;
            document.getElementById("datos-usuario").innerHTML =
                `${usuario.nombre} ${usuario.apellido} | ${usuario.email} | (${usuario.usuario})`;
        } else {
            document.getElementById("bienvenida").textContent = "Bienvenido a Historic.Chess";
        }
    </script>

    <!-- Botón de música -->
    <div class="music-container">
        <button id="music-btn" class="music-btn">🎵 Activar Música</button>
        <audio id="bg-music" loop>
            <source src="../ajedrez_a/musica/aviator.mp3" type="audio/mpeg">
            Tu navegador no soporta el elemento de audio.
        </audio>
    </div>

    <script src="script.js"></script>
    <script>
        const modoBtn = document.getElementById("modo-btn");

        // Cambiar entre modos
        modoBtn.addEventListener("click", () => {
            document.body.classList.toggle("modo-claro");
            if (document.body.classList.contains("modo-claro")) {
                modoBtn.textContent = "🌙 Modo oscuro";
                localStorage.setItem("modo", "claro");
            } else {
                modoBtn.textContent = "☀️ Modo claro";
                localStorage.setItem("modo", "oscuro");
            }
        });

        // Cargar la preferencia guardada
        if (localStorage.getItem("modo") === "claro") {
            document.body.classList.add("modo-claro");
            modoBtn.textContent = "🌙 Modo oscuro";
        }
    </script>
<script>
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const totalSlides = slides.length;

const showSlide = (index) => {
    slides.forEach((slide, i) => {
        slide.classList.toggle('active', i === index);
    });
}

document.querySelector('.prev').addEventListener('click', () => {
    currentSlide = (currentSlide === 0) ? totalSlides - 1 : currentSlide - 1;
    showSlide(currentSlide);
});

document.querySelector('.next').addEventListener('click', () => {
    currentSlide = (currentSlide + 1) % totalSlides;
    showSlide(currentSlide);
});

// Cambiar automáticamente cada 5 segundos
setInterval(() => {
    currentSlide = (currentSlide + 1) % totalSlides;
    showSlide(currentSlide);
}, 5000);

// Inicializar
showSlide(currentSlide);
</script>




</body>
</html>
