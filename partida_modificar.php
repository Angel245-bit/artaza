<?php
session_start();
require 'conexion.php';

// Verificar login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Obtener id de la partida
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: partidas.php');
    exit;
}

// Obtener datos actuales de la partida
$stmt = $conn->prepare("SELECT * FROM partidas WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$partida = $result->fetch_assoc();

if (!$partida) {
    $_SESSION['mensaje'] = "Partida no encontrada.";
    header('Location: partidas.php');
    exit;
}

// Procesar modificación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $video_url = $_POST['video_url'];

    $stmt = $conn->prepare("UPDATE partidas SET titulo=?, descripcion=?, video_url=? WHERE id=?");
    $stmt->bind_param("sssi", $titulo, $descripcion, $video_url, $id);

    if ($stmt->execute()) {
        $_SESSION['mensaje'] = "Partida modificada correctamente.";
        header('Location: partidas.php');
        exit;
    } else {
        $error = "Error al modificar la partida: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modificar Partida - Historic.Chess</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <div class="item"><a href="principal.php">Historic.Chess</a></div>
    <div class="item"><a href="partidas.php">Volver a Partidas</a></div>
</header>

<div class="content">
    <h1>Modificar Partida</h1>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" action="">
        <label>Título:</label><br>
        <input type="text" name="titulo" value="<?php echo htmlspecialchars($partida['titulo']); ?>" required><br><br>

        <label>Descripción:</label><br>
        <textarea name="descripcion" rows="4" required><?php echo htmlspecialchars($partida['descripcion']); ?></textarea><br><br>

        <label>URL del Video (YouTube Embed):</label><br>
        <input type="text" name="video_url" value="<?php echo htmlspecialchars($partida['video_url']); ?>" required><br><br>

        <button type="submit">Modificar Partida</button>
    </form>
</div>
</body>
</html>
