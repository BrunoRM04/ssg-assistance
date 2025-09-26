<?php
include 'conexion.php';

$id = intval($_GET['id']);
// AGARRO EL ID QUE VIENE POR GET Y LO CONVIERTO A ENTERO PARA EVITAR INYECCION SQL
$result = $conn->query("SELECT * FROM snapshots WHERE id = $id LIMIT 1");
$snapshot = $result->fetch_assoc();

echo json_encode($snapshot);
