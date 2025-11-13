<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}
require_once 'conexion.php';
$mensaje = "";

// AGREGAR PARTIDA
if (isset($_POST['agregar'])) {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $video_url = $_POST['video_url'];

    $stmt = $conn->prepare("INSERT INTO partidas (titulo, descripcion, video_url) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $titulo, $descripcion, $video_url);
    if ($stmt->execute()) $mensaje = "Partida agregada correctamente.";
    else $mensaje = "Error: " . $stmt->error;
}

// ELIMINAR PARTIDA
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $stmt = $conn->prepare("DELETE FROM partidas WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: abm_partidas.php");
    exit();
}

// OBTENER TODAS LAS PARTIDAS
$result = $conn->query("SELECT * FROM partidas");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>ABM Partidas - Historic.Chess</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body { font-family:'Poppins',sans-serif; margin:0; padding:0; background:#0a0f0a url('textura-color-verde-oscuro-grunge_469558-36318.jpg') no-repeat center center fixed; background-size:cover; color:#fff;}
body::before { content:""; position:fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.75); z-index:-1;}
header { display:flex; justify-content:space-between; align-items:center; padding:20px; background: rgba(0,0,0,0.85); box-shadow:0 5px 25px rgba(0,0,0,0.8); border-bottom:3px solid #FFD700;}
header h1 { font-family:'Orbitron', sans-serif; font-size:2em; color:#FFD700; text-shadow:0 0 10px #FFD700,0 0 20px #FFA500;}
header a { color:#FFD700; text-decoration:none; font-weight:bold; padding:10px 20px; border:2px solid #FFD700; border-radius:10px; transition:all 0.4s ease;}
header a:hover { background:#FFD700; color:#111; transform:scale(1.05); box-shadow:0 0 20px #FFD700,0 0 40px #FFA500;}
.main-container { max-width:1200px; margin:50px auto; padding:20px; text-align:center;}
.card { background: rgba(30,30,30,0.95); padding:25px; border-radius:20px; margin-bottom:30px; box-shadow:0 10px 25px rgba(0,0,0,0.8);}
input, textarea, button { padding:10px; border-radius:10px; border:none; width:90%; margin-bottom:10px;}
button { background:#FFD700; color:#111; font-weight:bold; cursor:pointer; transition:all 0.3s;}
button:hover { background:#FFA500; transform:scale(1.05);}
table { width:100%; border-collapse:collapse; margin-top:30px;}
th, td { padding:10px; border:1px solid #FFD700; text-align:left;}
th { background:#333;}
a.action { color:#FFD700; font-weight:bold; text-decoration:none;}
a.action:hover { color:#FFA500;}
</style>
</head>
<body>
<header>
<h1>ABM Partidas - Admin</h1>
<div>
<a href="admin_dashboard.php">⬅️ Dashboard</a>
<a href="logout.php" onclick="return confirm('¿Cerrar sesión?')">Cerrar sesión</a>
</div>
</header>

<div class="main-container">
<?php if($mensaje) echo "<p style='color:#FFD700;'>$mensaje</p>"; ?>

<div class="card">
<h2>Agregar Partida</h2>
<form method="POST">
<input type="text" name="titulo" placeholder="Título de la partida" required>
<textarea name="descripcion" placeholder="Descripción" rows="3"></textarea>
<input type="text" name="video_url" placeholder="URL del video (YouTube)" required>
<button type="submit" name="agregar">Agregar Partida</button>
</form>
</div>

<div class="card">
<h2>Lista de Partidas</h2>
<table>
<tr><th>ID</th><th>Título</th><th>Descripción</th><th>Video</th><th>Acciones</th></tr>
<?php while($fila = $result->fetch_assoc()): ?>
<tr>
<td><?php echo $fila['id']; ?></td>
<td><?php echo htmlspecialchars($fila['titulo']); ?></td>
<td><?php echo htmlspecialchars($fila['descripcion']); ?></td>
<td><a href="<?php echo htmlspecialchars($fila['video_url']); ?>" target="_blank">Ver Video</a></td>
<td><a href="abm_partidas.php?eliminar=<?php echo $fila['id']; ?>" class="action" onclick="return confirm('¿Eliminar partida?')">Eliminar</a></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</div>
</body>
</html>
