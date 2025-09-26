<?php
include 'conexion.php';

$sql = "SELECT 
            s.id, 
            s.fecha_guardado, 
            s.contactabilidad, 
            s.penetracion_bruta, 
            s.penetracion_neta,
            s.filtro_broker,
            u.nombre AS broker_nombre,
            u.apellido AS broker_apellido
        FROM snapshots s
        LEFT JOIN users u ON s.filtro_broker = u.id
        ORDER BY s.fecha_guardado DESC";
// AQUI LO QUE HAGO ES ARMAR LA CONSULTA PARA TRAER LOS SNAPSHOTS
// HAGO UN LEFT JOIN (COMBINAR LOS DATOS DE TABLAS) CON USERS PARA OBTENER NOMBRE Y APELLIDO DEL BROKER
// UNA FORMA TAMBIÉN HAGO DE ORDENAR DE MAS RECIENTE A MAS ANTIGUO

$result = $conn->query($sql);

$snapshots = [];
while ($row = $result->fetch_assoc()) {
    $snapshots[] = $row;
}

echo json_encode($snapshots);
// DEVUELVO EL ARRAY DE SNAPSHOTS EN FORMATO JSON PARA EL FRONTEND
$conn->close();

// EL INTENTO DE ESTE ARCHIVO ES LISTAR LOS SNAPSHOTS QUE GUARDÉ Y DEVOLVER EL RESULTADO EN JSON - DESDE FORNTEND A LA TABLA
