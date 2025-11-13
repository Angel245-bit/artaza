<?php
session_start();

// Verificar si está logueado y es admin
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require_once 'conexion.php';
$mensaje = "";

// AGREGAR USUARIO
if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $usuario = $_POST['usuario'];
    $clave = password_hash($_POST['clave'], PASSWORD_DEFAULT);
    $rol = $_POST['rol'];

    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, apellido, email, usuario, clave, rol) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $nombre, $apellido, $email, $usuario, $clave, $rol);

    if ($stmt->execute()) $mensaje = "Usuario agregado correctamente.";
    else $mensaje = "Error: " . $stmt->error;
}

// ELIMINAR USUARIO
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: abm_usuarios.php");
    exit();
}

// OBTENER TODOS LOS USUARIOS
$result = $conn->query("SELECT id, nombre, apellido, email, usuario, rol FROM usuarios");

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>ABM Usuarios - Admin Épico</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body { font-family:'Poppins',sans-serif; margin:0; padding:0; background:#111 url('textura-color-verde-oscuro-grunge_469558-36318.jpg') no-repeat center center fixed; background-size:cover; color:#fff; }
body::before { content:""; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:-1; }
header { display:flex; justify-content:space-between; align-items:center; padding:20px; background:rgba(0,0,0,0.85); border-bottom:3px solid #FFD700; }
header h1 { font-family:'Orbitron',sans-serif; color:#FFD700; text-shadow:0 0 10px #FFD700,0 0 20px #FFA500; }
header a { color:#FFD700; text-decoration:none; font-weight:bold; padding:8px 20px; border:2px solid #FFD700; border-radius:10px; transition:0.4s; }
header a:hover { background:#FFD700; color:#111; transform:scale(1.1); box-shadow:0 0 20px #FFD700,0 0 40px #FFA500; }

.main-container { max-width:1200px; margin:40px auto; padding:20px; }
.card { background: rgba(255,215,0,0.85); color:#111; padding:25px; border-radius:15px; margin-bottom:20px; box-shadow:0 8px 20px rgba(0,0,0,0.8); transition:0.3s; }
.card:hover { transform: translateY(-5px) scale(1.02); box-shadow:0 15px 30px rgba(0,0,0,0.9),0 0 15px #FFD700; }

input, select, button { padding:10px; border-radius:5px; border:none; font-weight:bold; }
input, select { width:100%; margin-bottom:10px; }
button { background:#FFD700; color:#111; cursor:pointer; transition:0.3s; }
button:hover { background:#eab308; }

table { width:100%; border-collapse: collapse; margin-top:20px; background: rgba(0,0,0,0.7); border-radius:10px; overflow:hidden; }
th, td { padding:12px; text-align:left; color:#FFD700; }
th { background:#333; font-family:'Orbitron',sans-serif; }
tr:hover { background: rgba(255,215,0,0.2); }

.mensaje { color:#FFD700; font-weight:bold; margin-bottom:15px; }
</style>
</head>
<body>
<header>
<h1>ABM Usuarios - Admin</h1>
<a href="admin_dashboard.php">⬅️ Dashboard</a>
<a href="logout.php" onclick="return confirm('¿Cerrar sesión?')">Cerrar sesión</a>
</header>

<div class="main-container">
<?php if($mensaje) echo "<p class='mensaje'>$mensaje</p>"; ?>

<div class="card">
<h2>Agregar Usuario</h2>
<form method="POST">
<input type="text" name="nombre" placeholder="Nombre" required>
<input type="text" name="apellido" placeholder="Apellido" required>
<input type="email" name="email" placeholder="Correo" required>
<input type="text" name="usuario" placeholder="Usuario" required>
<input type="password" name="clave" placeholder="Contraseña" required>
<select name="rol" required>
<option value="user">Usuario</option>
<option value="admin">Admin</option>
</select>
<button type="submit" name="agregar">Agregar Usuario</button>
</form>
</div>

<div class="card">
<h2>Lista de Usuarios</h2>
<table>
<tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>Email</th><th>Usuario</th><th>Rol</th><th>Acciones</th></tr>
<?php while($fila = $result->fetch_assoc()): ?>
<tr>
<td><?php echo $fila['id']; ?></td>
<td><?php echo htmlspecialchars($fila['nombre']); ?></td>
<td><?php echo htmlspecialchars($fila['apellido']); ?></td>
<td><?php echo htmlspecialchars($fila['email']); ?></td>
<td><?php echo htmlspecialchars($fila['usuario']); ?></td>
<td><?php echo $fila['rol']; ?></td>
<td><a href="abm_usuarios.php?eliminar=<?php echo $fila['id']; ?>" onclick="return confirm('¿Eliminar usuario?')">Eliminar</a></td>
</tr>
<?php endwhile; ?>
</table>
</div>

</div>
</body>
</html>
