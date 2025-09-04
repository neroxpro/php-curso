<?php
  //Validamos si puede recibir o no certificado
  /*$calif=$_POST["calif"];
  if($calif<7){
    exit("Usted no cuenta con la calificación necesaria para obtener el certificado.");
  }*/
  //Obtenemos datos para el certificado
  //$file=fopen("Certificado.txt","r");
  //$line=fgets($file);
  if( !headers_sent() && '' == session_id() ) {
    session_start();
  }
  date_default_timezone_set('America/Mexico_City');
  $nombre = $_SESSION["nombre_completo"];
  $nombre = str_replace('_',' ', $nombre);
  $tiempo = $_GET["tiempo"];

  $nombre=str_replace("_"," ",$nombre);
  $nombre=strtoupper($nombre);

  $aux = explode(':',$tiempo);
  $horas = $aux[0];
  $minutos = $aux[1];
  $segundos = $aux[2];


  $fecha=date('d/m/y');

  $tiempo=$horas. " horas con ".$minutos. " minutos y " . $segundos . " segundos.";

  require('FPDF/fpdf.php');

  $pdf=new FPDF('L','cm');
  $pdf->AddPAge();
  $pdf->Image('Images/bgCertificado.png',0,0,29.7,21);
  $pdf->Image('Images/Favicon.png',12.9,2.2,4,4);
  $pdf->SetFont('Arial','I','16');
  $pdf->Cell(0,12,'Certification++ le otorga el siguiente certificado a',0,1,'C');
  $pdf->Ln(-4);
  $pdf->SetFont('Arial','BU','16');
  $pdf->Cell(0,0,utf8_decode($nombre),0,1,'C');
  $pdf->Ln(2);
  $pdf->SetFont('Arial','I','16');
  $pdf->Cell(0,0,utf8_decode('por haber aprobado satisfactoriamente el exámen de certifiación de C++ en un tiempo de'),0,1,'C');
  $pdf->Ln(1);
  $pdf->Cell(0,0,$tiempo,0,1,'C');;
  $pdf->Ln(5);
  $pdf->Image('Images/firmaCertificado.png',7,14,5,3);
  $pdf->Cell(24,0,utf8_decode('Aguascalientes, Ags a '.$fecha),0,1,'R');
  $pdf->Ln(0.5);
  $pdf->SetFont('Arial','U',16);
  $pdf->Cell(11,0,utf8_decode('                                    '),0,1,'R');
  $pdf->Ln(0.7);
  $pdf->SetFont('Arial','I',10);
  $pdf->Cell(10.5,0,utf8_decode('Lionel Andrés Messi Cuccittini'),0,1,'R');
  $pdf->Output('Certificado.pdf','I');
?>