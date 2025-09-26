<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "proteus_crm";

// DEFINO LOS DATOS DE CONEXION A LA BASE (HOST, USUARIO, PASSWORD Y NOMBRE DE BD - NO HAY NADA)

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
