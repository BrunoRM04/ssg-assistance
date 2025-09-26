<?php
include 'conexion.php';

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM snapshots WHERE id = $id LIMIT 1");
$s = $result->fetch_assoc();

header("Content-type: application/pdf");
header("Content-Disposition: attachment; filename=snapshot_$id.pdf");
// CONFIGURO LOS HEADERS PARA QUE EL NAVEGADOR DESCARGUE UN ARCHIVO PDF CON EL NOMBRE "snapshot_ID.pdf"


echo "%PDF-1.4
1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj
2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj
3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 6 0 R >> >> >> endobj
4 0 obj << /Length 5 0 R >> stream
BT
/F1 18 Tf
50 800 Td (Reporte Snapshot - SSG Assistance) Tj
/F1 12 Tf
0 -30 Td (Fecha guardado: {$s['fecha_guardado']}) Tj
0 -20 Td (Contactabilidad: {$s['contactabilidad']} %) Tj
0 -20 Td (Penetracion Bruta: {$s['penetracion_bruta']} %) Tj
0 -20 Td (Penetracion Neta: {$s['penetracion_neta']} %) Tj
0 -20 Td (Total gestiones: {$s['total_gestiones']}) Tj
0 -20 Td (Gestiones efectivas: {$s['gestiones_efectivas']}) Tj
0 -20 Td (Gestiones exitosas: {$s['gestiones_exitosas']}) Tj
0 -20 Td (Filtro Fecha Inicio: {$s['filtro_fecha_inicio']}) Tj
0 -20 Td (Filtro Fecha Fin: {$s['filtro_fecha_fin']}) Tj
0 -20 Td (Filtro Campania: {$s['filtro_campaign']}) Tj
0 -20 Td (Filtro Broker: {$s['filtro_broker']}) Tj
ET
endstream
5 0 obj 700 endobj
6 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj
xref
0 7
0000000000 65535 f 
0000000010 00000 n 
0000000060 00000 n 
0000000117 00000 n 
0000000317 00000 n 
0000001030 00000 n 
0000001055 00000 n 
trailer << /Size 7 /Root 1 0 R >>
startxref
1110
%%EOF";
// AQUI ARMO EL PDF DE MANERA MANUAL USANDO EL FORMATO BASICO DEL ESTANDAR PDF
// QUIZÁS INNCECESARIO, PERO CON PHP ES LA FORMA MÁS RÁPIDA DE REALIZAR UNA ESPECIE DE PDF, SINO, TENÍA QUE UTILIZAR ALGUNA LIBRERIA (EJ, DOMPDF O FPDF)