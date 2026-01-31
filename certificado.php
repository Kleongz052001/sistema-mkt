<?php
require_once "config.php";
require_once __DIR__ . "/dompdf/autoload.inc.php";

use Dompdf\Dompdf;
use Dompdf\Options;

$cedula = $_GET["cedula"] ?? "";

if ($cedula === "") {
    die("No se especifica la cedula.");
}

// Buscar graduado por cÃ©dula
$stmt = $mysqli->prepare("
    SELECT cedula, estudiante, carrera, nota_final, periodo
    FROM graduados
    WHERE cedula = ?
    LIMIT 1
");
$stmt->bind_param("s", $cedula);
$stmt->execute();
$res = $stmt->get_result();

if (!($row = $res->fetch_assoc())) {
    $stmt->close();
    die("No se encontrÃ³ un graduado con esa cedula.");
}
$stmt->close();

$nombre  = $row["estudiante"];
$carrera = $row["carrera"];
$nota    = (float)$row["nota_final"];
$periodo = $row["periodo"];
$fecha   = date("d/m/Y");

// Codigo de verificacion simple
$codigoVerificacion = strtoupper(substr(md5($row["cedula"] . $periodo), 0, 10));

// Cargar logo
$logoBase64 = "";
$logoPath = __DIR__ . "/logo-istg.png";
if (file_exists($logoPath)) {
    $logoData = file_get_contents($logoPath);
    $logoBase64 = "data:image/png;base64," . base64_encode($logoData);
}

// Configurar Dompdf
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
      font-size: 12px;
      color: #222;
      margin: 0;
    }
    .certificado {
      border: 3px solid #0d3b66;
      margin: 18px;
      padding: 26px 32px;
      min-height: calc(100vh - 36px);
      position: relative;
      box-sizing: border-box;
    }
    .watermark {
      position: absolute;
      top: 45%;
      left: 50%;
      transform: translate(-50%, -50%);
      font-size: 70px;
      color: rgba(13, 59, 102, 0.08);
      font-weight: 700;
      letter-spacing: 4px;
      white-space: nowrap;
    }
    .header {
      display: table;
      width: 100%;
      margin-bottom: 10px;
    }
    .header-logo {
      display: table-cell;
      width: 90px;
      vertical-align: middle;
      text-align: left;
    }
    .header-texto {
      display: table-cell;
      vertical-align: middle;
      text-align: center;
    }
    .titulo-inst {
      font-size: 18px;
      font-weight: 700;
      letter-spacing: 0.5px;
    }
    .sub-inst {
      font-size: 11px;
      color: #555;
    }
    .titulo-cert {
      text-align: center;
      font-size: 20px;
      font-weight: 700;
      text-transform: uppercase;
      margin: 18px 0 8px 0;
      color: #0d3b66;
    }
    .linea-separador {
      height: 2px;
      background: #0d3b66;
      margin: 8px 0 18px 0;
    }
    .texto {
      text-align: justify;
      line-height: 1.6;
      margin: 0 6px 12px 6px;
    }
    .resaltado {
      font-weight: 700;
      color: #0d3b66;
    }
    .info-box {
      border: 1px solid #d9e2ec;
      padding: 12px;
      margin: 12px 0;
      background: #f8fafc;
    }
    .info-row {
      margin-bottom: 6px;
    }
    .firma {
      margin-top: 30px;
      text-align: center;
      font-size: 11px;
    }
    .linea-firma {
      margin-top: 35px;
      border-top: 1px solid #000;
      width: 240px;
      margin-left: auto;
      margin-right: auto;
      padding-top: 4px;
    }
    .datos-finales {
      margin-top: 20px;
      font-size: 9.5px;
      text-align: left;
      color: #555;
    }
    .folio {
      text-align: right;
      font-size: 10px;
      color: #777;
      margin-top: 6px;
    }
  </style>
</head>
<body>
  <div class="certificado">
    <div class="watermark">ISTG</div>
    <div class="header">
      <div class="header-logo">';
if ($logoBase64 !== "") {
    $html .= '
        <img src="' . $logoBase64 . '" style="height:50px; max-width:150px; object-fit:contain;" />';
}
$html .= '
      </div>
      <div class="header-texto">
        <div class="titulo-inst">INSTITUTO SUPERIOR TECNOLOGICO GUAYAQUIL</div>
        <div class="sub-inst">Tecnologo Superior en Marketing</div>
      </div>
    </div>

    <div class="titulo-cert">Certificado de Graduacion</div>
    <div class="linea-separador"></div>

    <p class="texto">
      La Direccion Academica certifica que el(la) estudiante
      <span class="resaltado">' . htmlspecialchars($nombre) . '</span>,
      con numero de cedula
      <span class="resaltado">' . htmlspecialchars($row["cedula"]) . '</span>,
      ha culminado satisfactoriamente sus estudios en la carrera
      <span class="resaltado">' . htmlspecialchars($carrera) . '</span>.
    </p>

    <div class="info-box">
      <div class="info-row"><strong>Periodo academico:</strong> ' . htmlspecialchars($periodo) . '</div>
      <div class="info-row"><strong>Nota final:</strong> ' . number_format($nota, 2) . ' / 10</div>
      <div class="info-row"><strong>Fecha de emision:</strong> ' . $fecha . '</div>
    </div>

    <p class="texto">
      Este certificado se emite a solicitud del interesado(a) para los fines que estime convenientes.
    </p>

    <div class="firma">
      <div class="linea-firma">Direccion Academica</div>
      <div>Instituto Superior Tecnologico Guayaquil</div>
    </div>

    <div class="datos-finales">
      Codigo de verificacion: ' . $codigoVerificacion . '<br>
      Para validar este certificado, consulte el sistema de graduados del ISTG.
    </div>
    <div class="folio">Documento generado digitalmente</div>
  </div>
</body>
</html>
';

$dompdf->loadHtml($html);
$dompdf->setPaper("A4", "portrait");
$dompdf->render();

$nombreArchivo = "certificado_" . preg_replace("/\s+/", "_", strtolower($nombre)) . ".pdf";
$dompdf->stream($nombreArchivo, ["Attachment" => true]);
exit;
?>