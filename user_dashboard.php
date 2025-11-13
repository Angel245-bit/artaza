<?php
session_start();
require 'conexion.php';

if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}
?>

<h1>Panel de Usuario</h1>
<p>Bienvenido, <?php echo $_SESSION['usuario_nombre']; ?> | <a href="logout.php">Cerrar sesión</a></p>

<ul>
    <li><a href="abm_libros.php">ABM Libros</a></li>
    <li><a href="abm_partidas.php">ABM Partidas</a></li>
</ul>
