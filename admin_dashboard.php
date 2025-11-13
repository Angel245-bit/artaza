<?php
session_start();

// Verificar si está logueado y es admin
if(!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel - Historic.Chess</title>
<link rel="stylesheet" href="estilos.css">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
/* Reset y cuerpo */
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    background: url('textura-color-verde-oscuro-grunge_469558-36318.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #fff;
}

/* Overlay épico */
body::before {
    content: "";
    position: fixed;
    top:0; left:0;
    width:100%; height:100%;
    background: rgba(0,0,0,0.75);
    z-index: -1;
}

/* Header */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 40px;
    background: rgba(0,0,0,0.85);
    box-shadow: 0 5px 25px rgba(0,0,0,0.8);
    position: sticky;
    top: 0;
    z-index: 1000;
    border-bottom: 3px solid #FFD700;
}
header h1 {
    font-size: 2em;
    color: #FFD700;
    font-family: 'Orbitron', sans-serif;
    text-shadow: 0 0 10px #FFD700, 0 0 20px #FFA500;
}
header a {
    color: #FFD700;
    text-decoration: none;
    font-weight: bold;
    padding: 10px 25px;
    border: 2px solid #FFD700;
    border-radius: 12px;
    transition: all 0.4s ease;
}
header a:hover {
    background: #FFD700;
    color: #111;
    transform: scale(1.1) rotate(-2deg);
    box-shadow: 0 0 20px #FFD700, 0 0 40px #FFA500;
}

/* Contenedor principal */
.main-container {
    max-width: 1400px;
    margin: 50px auto;
    padding: 20px;
    text-align: center;
}

/* Dashboard estilo épico */
.dashboard-buttons {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 50px;
    margin-bottom: 50px;
}

.dashboard-card {
    background: linear-gradient(145deg, rgba(255,215,0,0.85), rgba(255,165,0,0.85));
    color: #111;
    padding: 40px 25px;
    border-radius: 25px;
    font-size: 1.3em;
    font-weight: 700;
    text-decoration: none;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.8);
    position: relative;
    overflow: hidden;
    transition: all 0.5s ease;
}
.dashboard-card::before {
    content: "";
    position: absolute;
    top: -50%; left: -50%;
    width: 200%; height: 200%;
    background: rgba(255,255,255,0.15);
    transform: rotate(45deg);
    transition: all 0.6s ease;
}
.dashboard-card:hover::before {
    top: -20%;
    left: -20%;
}
.dashboard-card:hover {
    transform: translateY(-15px) scale(1.08) rotate(-1deg);
    box-shadow: 0 20px 40px rgba(0,0,0,0.9), 0 0 20px #FFD700, 0 0 40px #FFA500;
}
.dashboard-card i {
    font-size: 2.5em;
    margin-bottom: 10px;
    animation: pulse 2s infinite;
}

/* Animación pulsante */
@keyframes pulse {
    0%,100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}

/* Sección info */
.info-section {
    font-size: 1.25em;
    margin-top: 30px;
    color: #fff;
    text-shadow: 1px 1px 5px #000;
}

/* Tipografía de iconos */
i.fas { color: #111; text-shadow: 0 0 5px #FFD700, 0 0 15px #FFA500; }

/* Responsive */
@media(max-width:600px){
    header { flex-direction: column; gap: 15px; }
    .dashboard-card { font-size:1.1em; padding:30px 20px; }
}
</style>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>

<header>
    <h1>Panel: <?php echo htmlspecialchars($usuario['nombre']); ?> </h1>
    <a href="logout.php" onclick="return confirm('¿Seguro que querés cerrar sesión?')">Cerrar sesión</a>
</header>

<div class="main-container">
    <div class="dashboard-buttons">
    <!-- ABM existentes -->
    <a class="dashboard-card" href="abm_usuarios.php"><i class="fas fa-user"></i>Gestion Usuarios</a>
    <a class="dashboard-card" href="abm_libros.php"><i class="fas fa-book"></i>Gestion Libros</a>
    <a class="dashboard-card" href="abm_partidas.php"><i class="fas fa-chess"></i>Gestion Partidas</a>
    <a class="dashboard-card" href="abm_galeria.php"><i class="fas fa-images"></i>Gestion Galería</a>

    <!-- Nuevos ABM -->
    <a class="dashboard-card" href="abm_historia.php"><i class="fas fa-landmark"></i>Gestion Historia</a>
    <a class="dashboard-card" href="acerca.html"><i class="fas fa-info-circle"></i>Gestion Acerca</a>
    <a class="dashboard-card" href="leyendas.html"><i class="fas fa-scroll"></i>Gestion Leyendas</a>
    <a class="dashboard-card" href="opiniones.html"><i class="fas fa-comment-alt"></i>Gestion Opiniones</a>
    <a class="dashboard-card" href="peliculas y series.html"><i class="fas fa-film"></i>Gestion Películas & Series</a>
    <a class="dashboard-card" href="blog.php"><i class="fas fa-blog"></i>Gestion Blog</a>
    <a class="dashboard-card" href="cv.php"><i class="fas fa-file-alt"></i>Gestion CV</a>
    <a class="dashboard-card" href="ver_cvs.php"><i class="fas fa-users"></i>Gestion Ver CVs</a>
</div>


    <div class="info-section">
        Desde aquí podés administrar todos los usuarios, libros, partidas y la galería del sitio.<br>
        Usa los botones arriba para acceder a cada sección del ABM.
    </div>
</div>

</body>
</html>
