<?php
require_once __DIR__ . "/dompdf/autoload.inc.php";

use Dompdf\Dompdf;

$dompdf = new Dompdf();
$dompdf->loadHtml("<h1>DOMPDF OK ✔</h1>");
$dompdf->render();
$dompdf->stream("test.pdf");
exit;
?>