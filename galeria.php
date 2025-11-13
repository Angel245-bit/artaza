<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION['usuario'];
$esAdmin = ($usuario['rol'] ?? '') === 'admin';

// Subir nuevo comentario
if(isset($_POST['comentario']) && isset($_POST['imagen_id'])){
    $comentario = $_POST['comentario'];
    $imagen_id = $_POST['imagen_id'];
    $stmt = $conn->prepare("INSERT INTO comentarios (imagen_id, usuario_id, comentario) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $imagen_id, $usuario['id'], $comentario);
    $stmt->execute();
    header("Location: galeria.php");
    exit();
}

// Dar like
if(isset($_GET['like_id'])){
    $imagen_id = $_GET['like_id'];
    $stmt = $conn->prepare("INSERT IGNORE INTO likes (imagen_id, usuario_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $imagen_id, $usuario['id']);
    $stmt->execute();
    header("Location: galeria.php");
    exit();
}

// Eliminar imagen (solo admin)
if(isset($_GET['delete_img']) && $esAdmin){
    $id = intval($_GET['delete_img']);
    // borrar archivo físico
    $res = $conn->query("SELECT archivo FROM imagenes WHERE id=$id");
    if($res->num_rows > 0){
        $row = $res->fetch_assoc();
        if(file_exists($row['archivo'])) unlink($row['archivo']);
    }
    $conn->query("DELETE FROM imagenes WHERE id=$id");
    header("Location: galeria.php");
    exit();
}

// Eliminar comentario (solo admin)
if(isset($_GET['delete_com']) && $esAdmin){
    $id = intval($_GET['delete_com']);
    $conn->query("DELETE FROM comentarios WHERE id=$id");
    header("Location: galeria.php");
    exit();
}

// Obtener todas las imágenes
$result = $conn->query("
    SELECT imagenes.*, usuarios.usuario AS username,
    (SELECT COUNT(*) FROM likes WHERE likes.imagen_id = imagenes.id) AS total_likes
    FROM imagenes
    INNER JOIN usuarios ON imagenes.usuario_id = usuarios.id
    ORDER BY fecha DESC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Muro de Imágenes - Historic.Chess</title>
<link rel="stylesheet" href="estilos.css">
<style>
body { font-family: Arial, sans-serif; background: #111; color: #fff; text-align: center; }
.muro { display: flex; flex-direction: column; align-items: center; gap: 30px; margin-top: 20px; }
.card { background: rgba(30,30,30,0.95); padding: 20px; border-radius: 10px; width: 90%; max-width: 600px; }
.card img { width: 100%; border-radius: 10px; margin-bottom: 10px; }
textarea, input[type="text"] { width: 100%; padding: 8px; margin: 5px 0; border-radius: 5px; border: none; }
button { padding: 6px 12px; background: #facc15; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
button:hover { background: #eab308; }
.admin-btn { background: #f00; color: #fff; margin-left: 10px; font-size: 0.8em; }
.admin-btn:hover { background: #c00; }
.comentarios { text-align: left; margin-top: 10px; }
.comentario { border-top: 1px solid #444; padding: 5px 0; }
</style>
</head>
<body>

<h1>Muro de Historic.Chess</h1>
<a href="principal.php">⬅️ Volver al inicio</a>
<hr>

<!-- Subir nueva imagen -->
<div class="card">
<h2>Subir nueva imagen</h2>
<form action="subir_imagen.php" method="post" enctype="multipart/form-data">
    <input type="text" name="titulo" placeholder="Título de la imagen" required>
    <textarea name="descripcion" placeholder="Descripción" rows="3"></textarea>
    <input type="file" name="imagen" accept="image/*" required>
    <br>
    <button type="submit">Subir Imagen</button>
</form>
</div>

<!-- Mostrar imágenes -->
<div class="muro">
<?php while($img = $result->fetch_assoc()): ?>
    <div class="card">
        <h3>
            <?php echo htmlspecialchars($img['titulo']); ?> 
            <small>por <?php echo htmlspecialchars($img['username']); ?></small>
            <?php if($esAdmin): ?>
                <a href="?delete_img=<?php echo $img['id']; ?>" class="admin-btn" onclick="return confirm('¿Seguro que querés eliminar esta imagen?')">Eliminar</a>
            <?php endif; ?>
        </h3>
        <img src="<?php echo $img['archivo']; ?>" alt="<?php echo htmlspecialchars($img['titulo']); ?>">
        <p><?php echo nl2br(htmlspecialchars($img['descripcion'])); ?></p>
        <p>❤️ <?php echo $img['total_likes']; ?> <a href="?like_id=<?php echo $img['id']; ?>">Dar like</a></p>
        
        <!-- Comentarios -->
        <div class="comentarios">
            <strong>Comentarios:</strong>
            <?php
            $stmt = $conn->prepare("SELECT comentarios.*, usuarios.usuario FROM comentarios INNER JOIN usuarios ON comentarios.usuario_id = usuarios.id WHERE imagen_id=? ORDER BY fecha ASC");
            $stmt->bind_param("i", $img['id']);
            $stmt->execute();
            $res_coment = $stmt->get_result();
            while($c = $res_coment->fetch_assoc()):
            ?>
                <div class="comentario">
                    <strong><?php echo htmlspecialchars($c['usuario']); ?>:</strong>
                    <?php echo nl2br(htmlspecialchars($c['comentario'])); ?>
                    <small>(<?php echo $c['fecha']; ?>)</small>
                    <?php if($esAdmin): ?>
                        <a href="?delete_com=<?php echo $c['id']; ?>" class="admin-btn" onclick="return confirm('¿Seguro que querés eliminar este comentario?')">Eliminar</a>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
            <form method="post" style="margin-top:5px;">
                <input type="hidden" name="imagen_id" value="<?php echo $img['id']; ?>">
                <textarea name="comentario" placeholder="Escribe un comentario..." rows="2" required></textarea>
                <button type="submit">Comentar</button>
            </form>
        </div>
    </div>
<?php endwhile; ?>
</div>

</body>
</html>
