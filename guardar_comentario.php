<?php
session_start();
require 'conexion.php';

if(!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

if(isset($_POST['cv_id'], $_POST['comentario'])) {
    $cv_id = $_POST['cv_id'];
    $usuario_id = $_SESSION['usuario']['id'];
    $comentario = $_POST['comentario'];

    $stmt = $conn->prepare("INSERT INTO comentarios (cv_id, usuario_id, comentario) VALUES (?,?,?)");
    $stmt->bind_param("iis", $cv_id, $usuario_id, $comentario);
    $stmt->execute();
}

header("Location: ver_cvs.php");
exit();
?>
