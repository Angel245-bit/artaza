<?php
session_start();
require_once "conexion.php";

// Redirigir si no está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// ABM libros
if (isset($_POST['agregar'])) {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $enlace = $_POST['enlace'];

    $stmt = $conn->prepare("INSERT INTO libros (titulo, autor, enlace) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $titulo, $autor, $enlace);
    $stmt->execute();
    $stmt->close();
    header("Location: libros.php");
}

if (isset($_POST['modificar'])) {
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $enlace = $_POST['enlace'];

    $stmt = $conn->prepare("UPDATE libros SET titulo=?, autor=?, enlace=? WHERE id=?");
    $stmt->bind_param("sssi", $titulo, $autor, $enlace, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: libros.php");
}

if (isset($_POST['eliminar'])) {
    $id = $_POST['id'];
    $stmt = $conn->prepare("DELETE FROM libros WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: abm_libros.php");
}

// Traer libros
$resultado = $conn->query("SELECT * FROM libros ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>ABM Libros - Historic.Chess</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <div class="item"><a href="principal.php">Historic.Chess</a></div>
    <div class="item"><a href="logout.php">Cerrar sesión</a></div>
</header>

<div class="content">
    <h1>ABM Libros</h1>

    <!-- FORMULARIO AGREGAR / MODIFICAR -->
    <form id="formLibro" method="POST">
        <input type="hidden" name="id" id="id">
        <input type="text" name="titulo" id="titulo" placeholder="Título" required>
        <input type="text" name="autor" id="autor" placeholder="Autor">
        <input type="text" name="enlace" id="enlace" placeholder="Enlace de compra o info" required>
        <button type="submit" name="agregar" id="btnAgregar">Agregar</button>
        <button type="submit" name="modificar" id="btnModificar" style="display:none;">Modificar</button>
        <button type="button" id="btnCancelar" style="display:none;">Cancelar</button>
    </form>

    <!-- LISTA DE LIBROS -->
    <div class="torneos">
        <?php while($fila = $resultado->fetch_assoc()): ?>
            <div class="torneo-card">
                <h3><?php echo htmlspecialchars($fila['titulo']); ?></h3>
                <p><strong>Autor:</strong> <?php echo htmlspecialchars($fila['autor']); ?></p>
                <a href="<?php echo $fila['enlace']; ?>" target="_blank" class="btn-ver">Ver más</a>

                <!-- Botones ABM -->
                <button class="editar-btn" 
                    data-id="<?php echo $fila['id']; ?>"
                    data-titulo="<?php echo htmlspecialchars($fila['titulo']); ?>"
                    data-autor="<?php echo htmlspecialchars($fila['autor']); ?>"
                    data-enlace="<?php echo $fila['enlace']; ?>">Editar</button>

                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
                    <button type="submit" name="eliminar" onclick="return confirm('¿Eliminar este libro?')">Eliminar</button>
                </form>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script src="libros_script.js"></script>
</body>
</html>
