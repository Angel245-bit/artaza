<?php
session_start();
require 'conexion.php';

// Verificar si es admin
if(!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 'admin'){
    header("Location: principal.php");
    exit;
}

$error = '';
if(isset($_POST['guardar'])){
    $titulo = $conn->real_escape_string($_POST['titulo']);
    $descripcion = $conn->real_escape_string($_POST['descripcion']);
    $video_url = $conn->real_escape_string($_POST['video_url']);

    if($titulo != '' && $video_url != ''){
        $conn->query("INSERT INTO partidas (titulo, descripcion, video_url) VALUES ('$titulo','$descripcion','$video_url')");
        header("Location: partidas.php");
        exit;
    } else {
        $error = "Debe completar al menos título y URL del video.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Agregar Partida - Historic.Chess</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="content">
    <h1>Agregar Nueva Partida</h1>
    <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
        <label>Título:</label><br>
        <input type="text" name="titulo" required><br><br>
        <label>Descripción:</label><br>
        <textarea name="descripcion" rows="4"></textarea><br><br>
        <label>URL del Video:</label><br>
        <input type="text" name="video_url" required><br><br>
        <button type="submit" name="guardar" class="btn-ver">Guardar</button>
        <a href="partidas.php" class="btn-ver">Cancelar</a>
    </form>
</div>
<script src="script.js"></script>
</body>
</html>
