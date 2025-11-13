<?php
session_start();
require 'conexion.php';

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $video_url = $_POST['video_url'];

    $stmt = $conn->prepare("INSERT INTO partidas (titulo, descripcion, video_url) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $titulo, $descripcion, $video_url);

    if ($stmt->execute()) {
        $_SESSION['mensaje'] = "Partida agregada correctamente.";
        header('Location: partidas.php');
        exit;
    } else {
        $error = "Error al agregar la partida: " . $conn->error;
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
<header>
    <div class="item"><a href="principal.php">Historic.Chess</a></div>
    <div class="item"><a href="partidas.php">Volver a Partidas</a></div>
</header>

<div class="content">
    <h1>Agregar Partida</h1>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" action="">
        <label>Título:</label><br>
        <input type="text" name="titulo" required><br><br>

        <label>Descripción:</label><br>
        <textarea name="descripcion" rows="4" required></textarea><br><br>

        <label>URL del Video (YouTube Embed):</label><br>
        <input type="text" name="video_url" placeholder="https://www.youtube.com/embed/VIDEO_ID" required><br><br>

        <button type="submit">Agregar Partida</button>
    </form>
</div>
</body>
</html>
