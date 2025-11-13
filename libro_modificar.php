<?php
session_start();
require 'conexion.php';

// Verificar login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Obtener id del libro
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: libros.php');
    exit;
}

// Obtener datos actuales del libro
$stmt = $conn->prepare("SELECT * FROM libros WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$libro = $result->fetch_assoc();

if (!$libro) {
    $_SESSION['mensaje'] = "Libro no encontrado.";
    header('Location: libros.php');
    exit;
}

// Procesar modificación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $enlace = $_POST['enlace'];

    $stmt = $conn->prepare("UPDATE libros SET titulo=?, autor=?, enlace=? WHERE id=?");
    $stmt->bind_param("sssi", $titulo, $autor, $enlace, $id);

    if ($stmt->execute()) {
        $_SESSION['mensaje'] = "Libro modificado correctamente.";
        header('Location: libros.php');
        exit;
    } else {
        $error = "Error al modificar el libro: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modificar Libro - Historic.Chess</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <div class="item"><a href="principal.php">Historic.Chess</a></div>
    <div class="item"><a href="libros.php">Volver a Libros</a></div>
</header>

<div class="content">
    <h1>Modificar Libro</h1>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" action="">
        <label>Título:</label><br>
        <input type="text" name="titulo" value="<?php echo htmlspecialchars($libro['titulo']); ?>" required><br><br>

        <label>Autor:</label><br>
        <input type="text" name="autor" value="<?php echo htmlspecialchars($libro['autor']); ?>"><br><br>

        <label>Enlace (URL):</label><br>
        <input type="text" name="enlace" value="<?php echo htmlspecialchars($libro['enlace']); ?>" required><br><br>

        <button type="submit">Modificar Libro</button>
    </form>
</div>
</body>
</html>
