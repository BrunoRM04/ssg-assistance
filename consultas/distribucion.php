<?php
// AQUI INCLUYO EL ARCHIVO DE CONEXION PARA TENER ACCESO A LA BASE DE DATOS
include '../conexion.php';

$where = "WHERE 1=1";

if (!empty($_GET['campaign'])) {
    $campaign = intval($_GET['campaign']);
    $where .= " AND g.id_campaign = $campaign";
}

if (!empty($_GET['broker'])) {
    $broker = intval($_GET['broker']);
    $where .= " AND g.id_broker = $broker";
}

if (!empty($_GET['fecha_inicio']) && !empty($_GET['fecha_fin'])) {
    $fi = $conn->real_escape_string($_GET['fecha_inicio']);
    $ff = $conn->real_escape_string($_GET['fecha_fin']);
    $where .= " AND g.timestamp BETWEEN '$fi' AND '$ff'";
}

// AQUI HAGO LA CONSULTA: CUENTO CUANTAS GESTIONES HAY POR CADA RESULTADO
$sql = "SELECT r.nombre as resultado, COUNT(*) as total
        FROM gestiones g
        JOIN gestiones_resultado r ON g.id_resultado = r.id
        $where
        GROUP BY g.id_resultado";

// GUARDO EL RESULTADO
$res = $conn->query($sql);

$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

// EN ESTA PARTE LO QUE HAGO ES DEVOLVER LOS DATOS EN FORMATO JSON PARA QUE PUEDAN SER USADOS EN EL FRONTEND
echo json_encode($data);
