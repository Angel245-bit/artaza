<?php
include 'conexion.php';

if(isset($_POST['registrar'])) {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $usuario = $_POST['usuario'];
    $clave = password_hash($_POST['clave'], PASSWORD_DEFAULT);
    $rol = 'user';

    $sql = "INSERT INTO usuarios (nombre, apellido, email, usuario, clave, rol)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $nombre, $apellido, $email, $usuario, $clave, $rol);

    if($stmt->execute()) {
        // Redirigir a login.html y pasar el nombre de usuario
        header("Location: login.php?usuario=$usuario");
        exit();
    } else {
        if(str_contains($conn->error, 'Duplicate')) {
            echo "<script>alert('El usuario o email ya están registrados.');
                  window.location='registro.php';</script>";
        } else {
            echo "Error al registrar: " . $conn->error;
        }
    }
}
$conn->close();
?>
