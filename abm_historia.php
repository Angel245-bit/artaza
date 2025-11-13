<?php
session_start();

// Verificar si está logueado y es admin
if(!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require_once 'conexion.php';
$mensaje = "";

// AGREGAR HISTORIA
if(isset($_POST['agregar'])){
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $imagen = $_POST['imagen']; // URL o path de la imagen
    $enlace = $_POST['enlace']; // enlace relacionado

    $stmt = $conn->prepare("INSERT INTO historia (titulo, contenido, imagen, enlace) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $titulo, $contenido, $imagen, $enlace);
    if($stmt->execute()){
        $mensaje = "Historia agregada correctamente.";
    } else {
        $mensaje = "Error: ".$stmt->error;
    }
}

// MODIFICAR HISTORIA
if(isset($_POST['modificar'])){
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $imagen = $_POST['imagen'];
    $enlace = $_POST['enlace'];

    $stmt = $conn->prepare("UPDATE historia SET titulo=?, contenido=?, imagen=?, enlace=? WHERE id=?");
    $stmt->bind_param("ssssi", $titulo, $contenido, $imagen, $enlace, $id);
    if($stmt->execute()){
        $mensaje = "Historia modificada correctamente.";
    } else {
        $mensaje = "Error: ".$stmt->error;
    }
}

// ELIMINAR HISTORIA
if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    $stmt = $conn->prepare("DELETE FROM historia WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: abm_historia.php");
    exit();
}

// OBTENER TODAS LAS HISTORIAS
$result = $conn->query("SELECT * FROM historia ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>ABM Historia - Admin</title>
<link rel="stylesheet" href="estilos.css">
<style>
body { font-family:'Poppins', sans-serif; background:#111; color:#fff; margin:0; padding:0; }
header { display:flex; justify-content:space-between; align-items:center; padding:20px; background:#222; color:#FFD700; }
header a { color:#FFD700; text-decoration:none; font-weight:bold; padding:5px 12px; border:1px solid #FFD700; border-radius:6px; transition:all 0.3s; }
header a:hover { background:#FFD700; color:#111; }

.main-container { max-width:1200px; margin:40px auto; padding:20px; }

form { display:flex; flex-direction:column; gap:10px; margin-bottom:30px; }
input, textarea { padding:10px; border-radius:6px; border:1px solid #ccc; width:100%; }
button { padding:12px; border:none; border-radius:6px; background:#FFD700; color:#000; font-weight:bold; cursor:pointer; transition:all 0.3s; }
button:hover { background:#e6c200; }

table { width:100%; border-collapse:collapse; margin-top:20px; }
table, th, td { border:1px solid #FFD700; }
th, td { padding:10px; text-align:left; vertical-align:top; }
th { background:#333; }
a { color:#FFD700; text-decoration:none; }
a:hover { text-decoration:underline; }

textarea { resize: vertical; }
</style>
</head>
<body>

<header>
    <h1>ABM Historia - Admin</h1>
    <a href="admin_dashboard.php">⬅️ Volver al Dashboard</a>
    <a href="logout.php" onclick="return confirm('¿Seguro que querés cerrar sesión?')">Cerrar sesión</a>
</header>

<div class="main-container">

<?php if($mensaje) echo "<p style='color:#FFD700;'>$mensaje</p>"; ?>

<h2>Agregar Nueva Historia</h2>
<form method="POST">
    <input type="text" name="titulo" placeholder="Título de la historia" required>
    <textarea name="contenido" placeholder="Contenido de la historia" rows="5" required></textarea>
    <input type="text" name="imagen" placeholder="URL o path de la imagen">
    <input type="text" name="enlace" placeholder="Enlace relacionado">
    <button type="submit" name="agregar">Agregar Historia</button>
</form>

<h2>Lista de Historias</h2>
<table>
<tr>
    <th>ID</th>
    <th>Título</th>
    <th>Contenido</th>
    <th>Imagen</th>
    <th>Enlace</th>
    <th>Acciones</th>
</tr>
<?php while($fila = $result->fetch_assoc()): ?>
<tr>
    <form method="POST">
        <td><?php echo $fila['id']; ?><input type="hidden" name="id" value="<?php echo $fila['id']; ?>"></td>
        <td><input type="text" name="titulo" value="<?php echo htmlspecialchars($fila['titulo']); ?>"></td>
        <td><textarea name="contenido" rows="3"><?php echo htmlspecialchars($fila['contenido']); ?></textarea></td>
        <td><input type="text" name="imagen" value="<?php echo htmlspecialchars($fila['imagen']); ?>"></td>
        <td><input type="text" name="enlace" value="<?php echo htmlspecialchars($fila['enlace']); ?>"></td>
        <td>
            <button type="submit" name="modificar">Modificar</button>
            <a href="abm_historia.php?eliminar=<?php echo $fila['id']; ?>" onclick="return confirm('¿Eliminar historia?')">Eliminar</a>
        </td>
    </form>
</tr>
<?php endwhile; ?>
</table>

</div>
</body>
</html>
