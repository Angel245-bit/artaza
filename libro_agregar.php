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
    $autor = $_POST['autor'];
    $enlace = $_POST['enlace'];

    $stmt = $conn->prepare("INSERT INTO libros (titulo, autor, enlace) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $titulo, $autor, $enlace);

    if ($stmt->execute()) {
        $_SESSION['mensaje'] = "Libro agregado correctamente.";
        header('Location: libros.php');
        exit;
    } else {
        $error = "Error al agregar el libro: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Agregar Libro - Historic.Chess</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <div class="item"><a href="principal.php">Historic.Chess</a></div>
    <div class="item"><a href="libros.php">Volver a Libros</a></div>
</header>

<div class="content">
    <h1>Agregar Libro</h1>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" action="">
        <label>Título:</label><br>
        <input type="text" name="titulo" required><br><br>

        <label>Autor:</label><br>
        <input type="text" name="autor"><br><br>

        <label>Enlace (URL):</label><br>
        <input type="text" name="enlace" required><br><br>

        <button type="submit">Agregar Libro</button>
    </form>
</div>
</body>
</html>
