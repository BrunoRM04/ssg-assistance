<?php
include 'conexion.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    die("No se recibieron datos.");
}

$stmt = $conn->prepare("INSERT INTO snapshots 
    (contactabilidad, penetracion_bruta, penetracion_neta, total_gestiones, gestiones_efectivas, gestiones_exitosas, filtro_fecha_inicio, filtro_fecha_fin, filtro_campaign, filtro_broker) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param(
    "dddiiissii",
    $data['contactabilidad'],
    $data['penetracion_bruta'],
    $data['penetracion_neta'],
    $data['total_gestiones'],
    $data['gestiones_efectivas'],
    $data['gestiones_exitosas'],
    $data['filtro_fecha_inicio'],
    $data['filtro_fecha_fin'],
    $data['filtro_campaign'],
    $data['filtro_broker']
);
// AQUI BIND_PARAM DEFINE EL TIPO DE DATO DE CADA CAMPO: 
// d = DECIMAL/DOUBLE, i = INTEGER, s = STRING (RECORDATORIO PARA MI)

if ($stmt->execute()) {
    echo json_encode(["status" => "ok", "message" => "Snapshot guardado con éxito"]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}

$stmt->close();
$conn->close();

// LO QUE INTENTE LOGRAR CON ESTE ARCHIVO (CONSIDERO QUE CON ÉXITO) ES RECIBIR LAS MÉTRICAS DE CONSULTAS Y LOS FILTROS DESDE LA PARTE DEL FRONTEND, DESPUÉS, LAS GUARDA EN LA TABLA DE SNAPSHOTS Y LE DA UNA RESPUESTA AL JSON