<?php
session_start();
require_once "conexion.php";

$error = "";

if (isset($_POST['login'])) {
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario=?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {
        $fila = $resultado->fetch_assoc();
        if (password_verify($clave, $fila['clave'])) {
            $_SESSION['usuario'] = [
                'id' => $fila['id'],
                'nombre' => $fila['nombre'],
                'apellido' => $fila['apellido'],
                'email' => $fila['email'],
                'usuario' => $fila['usuario'],
                'rol' => $fila['rol']
            ];

            if ($fila['rol'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: principal.php");
            }
            exit();
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "Usuario no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Historic.Chess</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Cinzel', serif;
    background: url('textura-color-verde-oscuro-grunge_469558-36318.jpg') no-repeat center center fixed;
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    color: #fff;
}
.login-container {
    background: rgba(0,0,0,0.85);
    padding: 40px;
    border-radius: 15px;
    border: 2px solid #facc15;
    text-align: center;
    box-shadow: 0 0 25px rgba(250,204,21,0.5);
}
.login-container h1 {
    color: #facc15;
    margin-bottom: 25px;
    text-shadow: 0 0 10px #facc15;
}
input[type="text"], input[type="password"] {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 10px;
    border: none;
    outline: none;
}
button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(90deg, #facc15, #eab308);
    border: none;
    border-radius: 10px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 10px;
    transition: 0.3s;
}
button:hover {
    background: linear-gradient(90deg, #3b82f6, #2563eb);
    color: white;
    transform: scale(1.05);
}
.error {
    background: #ff0000b0;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
}
a {
    color: #facc15;
    text-decoration: none;
    display: inline-block;
    margin-top: 15px;
}
a:hover {
    color: #3b82f6;
}
</style>
</head>
<body>
<div class="login-container">
    <h1>Historic.Chess - Login</h1>
    <?php if($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="password" name="clave" placeholder="Contraseña" required>
        <button type="submit" name="login">Iniciar Sesión</button>
    </form>
    <a href="registro.html">¿No tienes cuenta? Regístrate</a>
</div>
</body>
</html>
