<?php
session_start();
require_once "conexion.php";

// Redirigir si no está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Manejo de ABM
if (isset($_POST['agregar'])) {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $video_url = $_POST['video_url'];

    $stmt = $conn->prepare("INSERT INTO partidas (titulo, descripcion, video_url) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $titulo, $descripcion, $video_url);
    $stmt->execute();
    $stmt->close();
    header("Location: partidas.php");
}

if (isset($_POST['modificar'])) {
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $video_url = $_POST['video_url'];

    $stmt = $conn->prepare("UPDATE partidas SET titulo=?, descripcion=?, video_url=? WHERE id=?");
    $stmt->bind_param("sssi", $titulo, $descripcion, $video_url, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: partidas.php");
}

if (isset($_POST['eliminar'])) {
    $id = $_POST['id'];
    $stmt = $conn->prepare("DELETE FROM partidas WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: partidas.php");
}

// Traer partidas
$resultado = $conn->query("SELECT * FROM partidas ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>ABM Partidas - Historic.Chess</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <div class="item"><a href="principal.php">Historic.Chess</a></div>
    <div class="item"><a href="logout.php">Cerrar sesión</a></div>
</header>

<div class="content">
    <h1>ABM Partidas</h1>

    <!-- FORMULARIO AGREGAR / MODIFICAR -->
    <form id="formPartida" method="POST">
        <input type="hidden" name="id" id="id">
        <input type="text" name="titulo" id="titulo" placeholder="Título" required>
        <input type="text" name="descripcion" id="descripcion" placeholder="Descripción" required>
        <input type="text" name="video_url" id="video_url" placeholder="URL del video" required>
        <button type="submit" name="agregar" id="btnAgregar">Agregar</button>
        <button type="submit" name="modificar" id="btnModificar" style="display:none;">Modificar</button>
        <button type="button" id="btnCancelar" style="display:none;">Cancelar</button>
    </form>

    <!-- LISTA DE PARTIDAS -->
    <div class="torneos">
        <?php while($fila = $resultado->fetch_assoc()): ?>
            <div class="torneo-card">
                <h3><?php echo htmlspecialchars($fila['titulo']); ?></h3>
                <p><?php echo htmlspecialchars($fila['descripcion']); ?></p>
                <a href="<?php echo $fila['video_url']; ?>" target="_blank" class="btn-ver">Ver partida</a>

                <!-- Botones ABM -->
                <button class="editar-btn" 
                    data-id="<?php echo $fila['id']; ?>"
                    data-titulo="<?php echo htmlspecialchars($fila['titulo']); ?>"
                    data-descripcion="<?php echo htmlspecialchars($fila['descripcion']); ?>"
                    data-video="<?php echo $fila['video_url']; ?>">Editar</button>

                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
                    <button type="submit" name="eliminar" onclick="return confirm('¿Eliminar esta partida?')">Eliminar</button>
                </form>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>
