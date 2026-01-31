<?php
require_once "config.php";
require_once __DIR__ . "/dompdf/autoload.inc.php";

use Dompdf\Dompdf;
use Dompdf\Options;

// Traer todos los graduados
$result = $mysqli->query("SELECT * FROM graduados ORDER BY estudiante ASC");

$graduados = [];
if ($result) {
    while ($fila = $result->fetch_assoc()) {
        $graduados[] = $fila;
    }
    $result->free();
}

$fecha = date("d/m/Y H:i");

// Cargar logo en base64
$logoBase64 = "";
$logoPath = __DIR__ . "/logo-istg.png";
if (file_exists($logoPath)) {
    $logoData = file_get_contents($logoPath);
    $logoBase64 = "data:image/png;base64," . base64_encode($logoData);
}

$options = new Options();
$options->set("isRemoteEnabled", true);
$dompdf = new Dompdf($options);

$html = '
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <style>
    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 11px;
    }
    .header {
      width: 100%;
      border-bottom: 1px solid #ccc;
      padding-bottom: 5px;
      margin-bottom: 10px;
    }
    .header-left {
      float: left;
      width: 80px;
      text-align: left;
    }
    .header-right {
      margin-left: 90px;
      text-align: left;
    }
    .titulo-inst {
      font-size: 16px;
      font-weight: bold;
    }
    .sub-inst {
      font-size: 11px;
      color: #555;
    }
    .titulo-report {
      font-size: 14px;
      margin-top: 4px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 4px 6px;
    }
    th {
      background-color: #f0f0f0;
      font-weight: bold;
    }
    .footer {
      margin-top: 15px;
      font-size: 9px;
      text-align: right;
      color: #777;
      clear: both;
    }
  </style>
</head>
<body>
  <div class="header">
    <div class="header-left">';
if ($logoBase64 !== "") {
    $html .= '<img src="' . $logoBase64 . '" style="height:50px; max-width:150px; object-fit:contain;" />';
}
$html .= '
    </div>
    <div class="header-right">
      <div class="titulo-inst">Instituto Superior Tecnologico Guayaquil</div>
      <div class="sub-inst">Tecnologo Superior en Marketing</div>
      <div class="titulo-report">Reporte de Graduados</div>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th style="width:15%;">Cedula</th>
        <th style="width:30%;">Estudiante</th>
        <th style="width:25%;">Carrera</th>
        <th style="width:10%;">Nota (0-10)</th>
        <th style="width:20%;">Periodo</th>
      </tr>
    </thead>
    <tbody>';

if (empty($graduados)) {
    $html .= '
      <tr>
        <td colspan="5" style="text-align:center;">No hay registros de graduados.</td>
      </tr>';
} else {
    foreach ($graduados as $g) {
        $html .= '
      <tr>
        <td>' . htmlspecialchars($g["cedula"]) . '</td>
        <td>' . htmlspecialchars($g["estudiante"]) . '</td>
        <td>' . htmlspecialchars($g["carrera"]) . '</td>
        <td>' . number_format($g["nota_final"], 2) . '</td>
        <td>' . htmlspecialchars($g["periodo"]) . '</td>
      </tr>';
    }
}

$html .= '
    </tbody>
  </table>

  <div class="footer">
    Reporte generado el ' . $fecha . '.
  </div>
</body>
</html>
';

$dompdf->loadHtml($html);
$dompdf->setPaper("A4", "portrait");
$dompdf->render();

$dompdf->stream("reporte_graduados.pdf", ["Attachment" => true]);
exit;;
?>