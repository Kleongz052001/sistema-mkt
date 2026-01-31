<?php
$host = "localhost";
$user = "root";      
$pass = "";          
$db   = "sistema_notas_istg";

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_error) {
    die("Error de conexión a la base de datos: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");
?>