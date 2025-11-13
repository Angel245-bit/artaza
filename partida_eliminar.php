<?php
session_start();
require 'conexion.php';

// Verificar login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Obtener id de la partida
$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $conn->prepare("DELETE FROM partidas WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $_SESSION['mensaje'] = "Partida eliminada correctamente.";
}

header('Location: partidas.php');
exit;
