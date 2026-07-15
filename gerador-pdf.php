<?php 

require "vendor/autoload.php";


// reference the Dompdf namespace
use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('chroot', 'C:/Users/Maria/Desktop/treinamentos');
$dompdf = new Dompdf($options);

// instantiate and use the dompdf class

ob_start();
require "conteudo-pdf.php";
$html = ob_get_clean();

$dompdf->loadHtml($html);

// (Optional) Setup the paper size and orientation
$dompdf->setPaper('A4');

// Render the HTML as PDF
$dompdf->render();

// Output the generated PDF to Browser
$dompdf->stream();