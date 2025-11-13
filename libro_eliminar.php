<?php
session_start();
require 'conexion.php';

// Verificar login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Obtener id del libro
$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $conn->prepare("DELETE FROM libros WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $_SESSION['mensaje'] = "Libro eliminado correctamente.";
}

header('Location: libros.php');
exit;
