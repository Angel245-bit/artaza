<?php
session_start();
require_once "conexion.php";

// Verificar que esté logueado
if(!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION['usuario'];

// Procesar actualización del usuario
if(isset($_POST['editar'])) {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $usuarioNombre = $_POST['usuario'];

    $sql = "UPDATE usuarios SET nombre=?, apellido=?, email=?, usuario=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $nombre, $apellido, $email, $usuarioNombre, $usuario['id']);
    if($stmt->execute()){
        $_SESSION['usuario']['nombre'] = $nombre;
        $_SESSION['usuario']['apellido'] = $apellido;
        $_SESSION['usuario']['email'] = $email;
        $_SESSION['usuario']['usuario'] = $usuarioNombre;
        $mensaje = "Datos actualizados correctamente";
    } else {
        $mensaje = "Error al actualizar: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mi Cuenta - Historic.Chess</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Cinzel', serif; background: radial-gradient(circle,#0a0a0a,#000); color:#fff; text-align:center; margin:0; padding:0; }
.container { margin-top:50px; background: rgba(26,26,26,0.95); display:inline-block; padding:30px; border-radius:15px; border:2px solid #facc15; }
h1 { color:#facc15; margin-bottom:20px; }
input[type=text], input[type=email] { padding:8px; border-radius:5px; border:none; width:200px; margin:5px; }
button { background:linear-gradient(90deg,#facc15,#eab308); color:black; border:none; padding:7px 15px; border-radius:8px; cursor:pointer; margin:5px; }
button:hover { background:linear-gradient(90deg,#3b82f6,#2563eb); color:white; }
.avatar-container { position: relative; display: inline-block; margin-bottom: 20px; }
.avatar { width:120px; height:120px; border-radius:50%; border:3px solid #facc15; object-fit:cover; }
.edit-icon { position:absolute; bottom:5px; right:5px; background-color:#facc15; color:black; border-radius:50%; padding:5px; cursor:pointer; }
.edit-icon:hover { background-color:#3b82f6; color:white; }
input[type="file"] { display:none; }
.mensaje { color:#0f0; margin:10px; }
</style>
</head>
<body>
<div class="container">
<h1>Mi Cuenta ♟️</h1>

<!-- Avatar editable -->
<div class="avatar-container">
    <img id="avatar" class="avatar" src="default-avatar.png" alt="Avatar">
    <label for="avatarInput" class="edit-icon" title="Cambiar avatar">✏️</label>
    <input type="file" id="avatarInput" accept="image/*">
</div>

<?php if(isset($mensaje)) echo "<p class='mensaje'>$mensaje</p>"; ?>

<!-- Formulario para editar datos -->
<form method="POST">
    <p>Nombre: <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required></p>
    <p>Apellido: <input type="text" name="apellido" value="<?php echo htmlspecialchars($usuario['apellido']); ?>" required></p>
    <p>Email: <input type="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required></p>
    <p>Usuario: <input type="text" name="usuario" value="<?php echo htmlspecialchars($usuario['usuario']); ?>" required></p>
    <button type="submit" name="editar">Guardar cambios</button>
</form>

<br>
<a href="principal.php"><button>Volver al inicio</button></a>
<a href="logout.php"><button>Cerrar sesión</button></a>
</div>

<script>
// Avatar editable con localStorage
const avatar = document.getElementById('avatar');
const avatarGuardado = localStorage.getItem('avatarUsuario');
if(avatarGuardado) avatar.src = avatarGuardado;

document.getElementById('avatarInput').addEventListener('change', function(e){
    const file = e.target.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = function(ev){
            avatar.src = ev.target.result;
            localStorage.setItem('avatarUsuario', ev.target.result);
        };
        reader.readAsDataURL(file);
    }
});
</script>
</body>
</html>
