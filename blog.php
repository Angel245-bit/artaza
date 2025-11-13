<?php
session_start();
require_once "conexion.php";

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION['usuario'];

// Crear carpeta uploads si no existe
if(!file_exists('uploads')){
    mkdir('uploads', 0777, true);
}

// Crear nuevo post con imagen
if(isset($_POST['publicar'])){
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $imagenPath = null;

    if(isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0){
        $imagenNombre = time() . "_" . $_FILES['imagen']['name'];
        $imagenPath = "uploads/" . $imagenNombre;
        move_uploaded_file($_FILES['imagen']['tmp_name'], $imagenPath);
    }

    $stmt = $conn->prepare("INSERT INTO posts (usuario_id, titulo, contenido, imagen) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $usuario['id'], $titulo, $contenido, $imagenPath);
    $stmt->execute();
}

// Crear un nuevo comentario
if(isset($_POST['comentar'])){
    $post_id = $_POST['post_id'];
    $comentario = $_POST['comentario'];
    
    $stmt = $conn->prepare("INSERT INTO comentarios (post_id, usuario_id, comentario) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $post_id, $usuario['id'], $comentario);
    $stmt->execute();
}

// Traer todos los posts con datos del usuario
$posts = $conn->query("SELECT posts.*, usuarios.nombre, usuarios.usuario, usuarios.id as usuario_id FROM posts JOIN usuarios ON posts.usuario_id = usuarios.id ORDER BY fecha DESC");

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blog - Historic.Chess</title>
<link rel="stylesheet" href="estilos.css">
<style>
body { font-family:'Cinzel', serif; background:#0a0a0a; color:#fff; margin:0; padding:0; }
.container { width:90%; max-width:900px; margin:50px auto; background:rgba(26,26,26,0.95); padding:20px; border-radius:15px; border:2px solid #facc15; }
input, textarea { width:100%; padding:10px; margin:5px 0; border-radius:5px; border:none; }
button { padding:8px 15px; border:none; border-radius:5px; background:#facc15; cursor:pointer; }
button:hover { background:#eab308; }
.post, .comentario { background:rgba(0,0,0,0.5); padding:10px; margin:10px 0; border-radius:10px; }
.post h3 { margin:0; color:#facc15; }
.post img { max-width:100%; margin-top:10px; border-radius:10px; }
.comentario { margin-left:20px; }
.avatar { width:40px; height:40px; border-radius:50%; vertical-align:middle; margin-right:5px; }
</style>
</head>
<body>
<div class="container">
<h1>Blog de Historic.Chess</h1>
<p>Bienvenido, <?php echo htmlspecialchars($usuario['nombre']); ?> | <a href="principal.php">Volver</a> | <a href="logout.php">Cerrar sesión</a></p>

<h2>Crear nueva publicación</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="titulo" placeholder="Título de tu publicación" required>
    <textarea name="contenido" rows="4" placeholder="Escribe algo..." required></textarea>
    <input type="file" name="imagen" accept="image/*">
    <button type="submit" name="publicar">Publicar</button>
</form>

<hr>

<h2>Publicaciones recientes</h2>

<?php while($post = $posts->fetch_assoc()): ?>
<div class="post">
    <div>
      
        <strong><?php echo htmlspecialchars($post['nombre']); ?> (<?php echo htmlspecialchars($post['usuario']); ?>)</strong> <small><?php echo $post['fecha']; ?></small>
    </div>
    <h3><?php echo htmlspecialchars($post['titulo']); ?></h3>
    <p><?php echo nl2br(htmlspecialchars($post['contenido'])); ?></p>
    <?php if($post['imagen']): ?>
        <img src="<?php echo htmlspecialchars($post['imagen']); ?>" alt="Imagen del post">
    <?php endif; ?>

    <!-- Comentarios -->
    <?php
    $comentarios = $conn->query("SELECT comentarios.*, usuarios.nombre, usuarios.usuario FROM comentarios JOIN usuarios ON comentarios.usuario_id = usuarios.id WHERE post_id=".$post['id']." ORDER BY fecha ASC");
    while($c = $comentarios->fetch_assoc()):
    ?>
    <div class="comentario">
        <strong><?php echo htmlspecialchars($c['nombre']); ?> (<?php echo htmlspecialchars($c['usuario']); ?>):</strong>
        <p><?php echo htmlspecialchars($c['comentario']); ?></p>
        <small><?php echo $c['fecha']; ?></small>
    </div>
    <?php endwhile; ?>

    <!-- Formulario de comentario -->
    <form method="POST">
        <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
        <input type="text" name="comentario" placeholder="Escribe un comentario..." required>
        <button type="submit" name="comentar">Comentar</button>
    </form>
</div>
<?php endwhile; ?>

</div>
</body>
</html>
