<?php
// AQUI INCLUYO EL ARCHIVO DE CONEXION PARA TENER ACCESO A LA BASE DE DATOS
include '../conexion.php';

$where = "WHERE 1=1";

if (isset($_GET['campaign']) && $_GET['campaign'] != "") {
    $campaign = intval($_GET['campaign']);
// AQUI ASEGURO DE QUE LA CAMPAÑA SEA UN NUMERO ENTERO PARA EVITAR INYECCION
    $where .= " AND g.id_campaign = $campaign";
}

if (isset($_GET['broker']) && $_GET['broker'] != "") {
    $broker = intval($_GET['broker']);
    $where .= " AND g.id_broker = $broker";
}

if (isset($_GET['fecha_inicio']) && isset($_GET['fecha_fin']) && $_GET['fecha_inicio'] != "" && $_GET['fecha_fin'] != "") {
    $fi = $conn->real_escape_string($_GET['fecha_inicio']);
    $ff = $conn->real_escape_string($_GET['fecha_fin']);
// VALIDO Y LIMPIO LAS FECHAS PARA EVITAR SQL INJECTION
    $where .= " AND g.timestamp BETWEEN '$fi' AND '$ff'";
}

$sql_total = "SELECT COUNT(*) as total FROM gestiones g $where";
$total = $conn->query($sql_total)->fetch_assoc()['total'];
// ACÁ LO QUE HAGO ES PARA OBTENGO EL TOTAL DE GESTIONES

$sql_efectivas = "SELECT COUNT(*) as efectivas 
                  FROM gestiones g 
                  $where 
                  AND g.id_resultado IN (1,2,8,10,14,15,16)";
// ACÁ CONSIDERO COMO "EFECTIVAS" LOS RESULTADOS DEFINIDOS EN ESA LISTA
$efectivas = $conn->query($sql_efectivas)->fetch_assoc()['efectivas'];

$sql_exitosas = "SELECT COUNT(*) as exitosas 
                 FROM gestiones g 
                 $where 
                 AND g.id_resultado = 1";
// "EXITOSAS" SON SOLO LAS QUE TIENEN id_resultado = 1
$exitosas = $conn->query($sql_exitosas)->fetch_assoc()['exitosas'];

$contactabilidad = $total > 0 ? round(($efectivas / $total) * 100, 2) : 0;
$penetracion_bruta = $total > 0 ? round(($exitosas / $total) * 100, 2) : 0;
$penetracion_neta = $efectivas > 0 ? round(($exitosas / $efectivas) * 100, 2) : 0;

echo json_encode([
    "contactabilidad" => $contactabilidad,
    "penetracion_bruta" => $penetracion_bruta,
    "penetracion_neta" => $penetracion_neta,
    "total_gestiones" => $total,
    "gestiones_efectivas" => $efectivas,
    "gestiones_exitosas" => $exitosas
]);
