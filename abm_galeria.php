<?php
session_start();
require 'conexion.php';

if(!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}
$usuario = $_SESSION['usuario'];

// Eliminar imagen o comentario
if(isset($_GET['delete_img'])) { $id=intval($_GET['delete_img']); $res=$conn->query("SELECT archivo FROM imagenes WHERE id=$id"); if($res->num_rows>0){$row=$res->fetch_assoc(); if(file_exists($row['archivo'])) unlink($row['archivo']);} $conn->query("DELETE FROM imagenes WHERE id=$id"); header("Location: abm_galeria.php"); exit();}
if(isset($_GET['delete_com'])) { $id=intval($_GET['delete_com']); $conn->query("DELETE FROM comentarios WHERE id=$id"); header("Location: abm_galeria.php"); exit(); }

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
<title>ABM Galería - Épico</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body { font-family:'Poppins',sans-serif; margin:0; padding:0; background:#111 url('textura-color-verde-oscuro-grunge_469558-36318.jpg') no-repeat center center fixed; background-size:cover; color:#fff; }
body::before { content:""; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:-1; }
header { display:flex; justify-content:space-between; align-items:center; padding:20px; background:rgba(0,0,0,0.85); border-bottom:3px solid #FFD700; }
header h1 { font-family:'Orbitron',sans-serif; color:#FFD700; text-shadow:0 0 10px #FFD700,0 0 20px #FFA500; }
header a { color:#FFD700; text-decoration:none; font-weight:bold; padding:8px 20px; border:2px solid #FFD700; border-radius:10px; transition:0.4s; }
header a:hover { background:#FFD700; color:#111; transform:scale(1.1); box-shadow:0 0 20px #FFD700,0 0 40px #FFA500; }

.main-container { max-width:1200px; margin:40px auto; padding:20px; }
.card { background: rgba(255,215,0,0.85); color:#111; padding:20px; border-radius:15px; margin-bottom:20px; box-shadow:0 8px 20px rgba(0,0,0,0.8); transition:0.3s; }
.card:hover { transform: translateY(-5px) scale(1.02); box-shadow:0 15px 30px rgba(0,0,0,0.9),0 0 15px #FFD700; }

.card img { width:100%; border-radius:10px; margin-bottom:10px; }
textarea, input[type="text"] { width:100%; padding:8px; margin:5px 0; border-radius:5px; border:none; }
button { padding:6px 12px; background:#FFD700; border:none; border-radius:5px; cursor:pointer; font-weight:bold; margin-top:5px; transition:0.3s; }
button:hover { background:#eab308; }
.admin-btn { background:#f00; color:#fff; margin-left:10px; font-size:0.8em; border-radius:5px; padding:2px 6px; }
.admin-btn:hover { background:#c00; }

.comentarios { text-align:left; margin-top:10px; }
.comentario { border-top:1px solid #444; padding:5px 0; }
</style>
</head>
<body>
<header>
<h1>ABM Galería - <?php echo htmlspecialchars($usuario['nombre']); ?></h1>
<a href="admin_dashboard.php">⬅️ Dashboard</a>
<a href="logout.php" onclick="return confirm('¿Seguro que querés cerrar sesión?')">Cerrar sesión</a>
</header>

<div class="main-container">
<h2>Subir nueva imagen</h2>
<div class="card">
<form action="subir_imagen.php" method="post" enctype="multipart/form-data">
<input type="text" name="titulo" placeholder="Título de la imagen" required>
<textarea name="descripcion" placeholder="Descripción" rows="3"></textarea>
<input type="file" name="imagen" accept="image/*" required>
<br>
<button type="submit">Subir Imagen</button>
</form>
</div>

<h2>Administrar imágenes existentes</h2>
<?php while($img=$result->fetch_assoc()): ?>
<div class="card">
<h3>
<?php echo htmlspecialchars($img['titulo']); ?> 
<small>por <?php echo htmlspecialchars($img['username']); ?></small>
<a href="?delete_img=<?php echo $img['id']; ?>" class="admin-btn" onclick="return confirm('¿Seguro que querés eliminar esta imagen?')">Eliminar</a>
</h3>
<img src="<?php echo $img['archivo']; ?>" alt="<?php echo htmlspecialchars($img['titulo']); ?>">
<p><?php echo nl2br(htmlspecialchars($img['descripcion'])); ?></p>
<p>❤️ <?php echo $img['total_likes']; ?> likes</p>

<div class="comentarios">
<strong>Comentarios:</strong>
<?php
$stmt=$conn->prepare("SELECT comentarios.*, usuarios.usuario FROM comentarios INNER JOIN usuarios ON comentarios.usuario_id=usuarios.id WHERE imagen_id=? ORDER BY fecha ASC");
$stmt->bind_param("i",$img['id']);
$stmt->execute();
$res_coment=$stmt->get_result();
while($c=$res_coment->fetch_assoc()):
?>
<div class="comentario">
<strong><?php echo htmlspecialchars($c['usuario']); ?>:</strong>
<?php echo nl2br(htmlspecialchars($c['comentario'])); ?>
<small>(<?php echo $c['fecha']; ?>)</small>
<a href="?delete_com=<?php echo $c['id']; ?>" class="admin-btn" onclick="return confirm('¿Eliminar comentario?')">Eliminar</a>
</div>
<?php endwhile; ?>
</div>
</div>
<?php endwhile; ?>
</div>
</body>
</html>
