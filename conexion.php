<?php
$host = "localhost"; // o tu host
$db = "historic_chess";
$user = "root"; // usuario de tu MySQL
$pass = "";     // contraseña

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
