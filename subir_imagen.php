<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario']['id'];

if (isset($_FILES['imagen'])) {
    $titulo = $_POST['titulo'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';

    $carpeta = "imagenes_subidas/";
    if (!is_dir($carpeta)) mkdir($carpeta, 0777, true);

    $nombreArchivo = $carpeta . time() . "_" . basename($_FILES['imagen']['name']);
    $tipoArchivo = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
    $permitidos = ['jpg','jpeg','png','gif','webp'];

    if(in_array($tipoArchivo, $permitidos)){
        if(move_uploaded_file($_FILES['imagen']['tmp_name'], $nombreArchivo)){
            $stmt = $conn->prepare("INSERT INTO imagenes (usuario_id, titulo, descripcion, archivo) VALUES (?,?,?,?)");
            $stmt->bind_param("isss", $usuario_id, $titulo, $descripcion, $nombreArchivo);
            $stmt->execute();
        } else { echo "Error al subir la imagen."; exit; }
    } else { echo "Formato no permitido."; exit; }
}

header("Location: galeria.php");
exit();
?>
