<?php
session_start();
//============================================================+
// File name   : example_050.php
// Begin       : 2009-04-09
// Last Update : 2013-05-14
//
// Description : Example 050 for TCPDF class
//               2D Barcodes
//
// Author: Nicola Asuni
//
// (c) Copyright:
//               Nicola Asuni
//               Tecnick.com LTD
//               www.tecnick.com
//               info@tecnick.com
//============================================================+

/**
 * Creates an example PDF TEST document using TCPDF
 * @package com.tecnick.tcpdf
 * @abstract TCPDF - Example: 2D barcodes.
 * @author Nicola Asuni
 * @since 2008-03-04
 */

//ini_set('display_errors', 1);

if(!$ruta_raiz) $ruta_raiz= "..";
include $ruta_raiz."/config.php";
// Include the main TCPDF library (search for installation path).
require_once($ruta_raiz.'/include/TCPDF/tcpdf.php');
include_once "$ruta_raiz/config.php";
include_once "$ruta_raiz/include/db/ConnectionHandler.php";


$db = new ConnectionHandler('..');
$nurad = $_GET["nurad"];
$krd = $_SESSION["krd"];

$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
include_once($ruta_raiz."/ver_datosrad.php");
//ob_clean();
//echo ">>>>".$raAsun;
// create new PDF document

include "htmlMetadatos.php";
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$depe="select d.depe_nomb,u.usua_nomb from dependencia d, usuario u where d.depe_codi=".$radi_depe_radi."and u.usua_codi=".$radi_usua_radi;
$depe.=" and d.depe_codi=u.depe_codi";
$r_nomb=$db->conn->Execute($depe);
while(!$r_nomb->EOF && $r_nomb!=null){
         $depe_nomb=$r_nomb->fields["DEPE_NOMB"];
         $usua_nomb=$r_nomb->fields["USUA_NOMB"];
         $r_nomb->MoveNext();
 }


// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor($entidad);
$pdf->SetTitle($entidad_largo);
$pdf->SetSubject("Documento No.".$nurad);
$pdf->SetKeywords('Asunto'.$radAsunto);

// set default header data
$pdf->SetHeaderData('../img/SUPERTRANSPORTE.banerPDF.png', PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

// set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
    require_once(dirname(__FILE__).'/lang/eng.php');
    $pdf->setLanguageArray($l);
}
$hash=$usua_nomb."-".$nurad."-".$depe_nomb."-".$radi_fech_radi;
$hash=sha1($hash);


// ---------------------------------------------------------

// set default font subsetting mode
$pdf->setFontSubsetting(true);

// Set font
$pdf->SetFont('helvetica', '', 10, '', true);

// Add a page
// This method has several options, check the source code documentation for more information.
$pdf->AddPage();

//echo $htmlMetadatos;

$fileRadicado = "/".substr($nurad,0,4)."/".substr($nurad,4,3)."/".$nurad.".pdf";


/*

 The $type parameter can be simple 'PDF417' or 'PDF417' followed by a
 number of comma-separated options:tail

 'PDF417,a,e,t,s,f,o0,o1,o2,o3,o4,o5,o6'

 Possible options are:

     a  = aspect ratio (width/height);
     e  = error correction level (0-8);

     Macro Control Block options:

     t  = total number of macro segments;
     s  = macro segment index (0-99998);
     f  = file ID;
     o0 = File Name (text);
     o1 = Segment Count (numeric);
     o2 = Time Stamp (numeric);
     o3 = Sender (text);
     o4 = Addressee (text);
     o5 = File Size (numeric);
     o6 = Checksum (numeric).

 Parameters t, s and f are required for a Macro Control Block, all other parametrs are optional.
 To use a comma character ',' on text options, replace it with the character 255: "\xff".

*/

$pdf->write2DBarcode('No:'.$nurad.",Fecha Rad:".$radi_fech_radi. ",".$ra_asu, 'PDF417', 78, 45, 50, 35, $style, 'N');
$pdf->Text(75, 75, 'Documento No.:'. $nurad);
$pdf->Text(78, 80, 'Fecha rad.'.substr($radi_fech_radi,0,16).'');

// Set some content to print
$html = "<br><h4><CENTER>REGISTRO DE PETICIONES, QUEJAS, RECLAMOS, SOLICITUDES Y DENUNCIAS</CENTER></h4>


<h5>INFORMACIÓN DEL SOLICITANTE: </h5>

<table border='1' cellspacing='6' cellpadding='4'>
<tr>
  <td width='60%' colspan=4><small><b>Nombres o Razón Social:</b></small></td><td><small>".$nomRemDes["x1"]." ".$apell["x1"]."</small></td>
  <td width='60%' colspan=4><small><b></b></small></td><td></td>
 </tr> 
<tr>
  <td><b><small>Tipo de Identificación:</small></b></td><td><small>$tipo_us1</small></td>
  <td><small><b>No. de Identificación:</b></small></td><td><small>".$dirDoc["x1"]."</small></td>
</tr>
<tr>
  <td><b><small>Dirección:</b></small></td><td><small>".$dirDireccion["x1"]."</small></td>
  <td><b><small>Ciudad, Pais, Dpto:</b></small></td><td><small>".$dirMuni["x1"]."/".$dirDpto["x1"]."</small></td>
</tr>
<tr>
  <td><small><b>E-mail:</b></small></td><td><small>".$dirEmail["x1"]."</small></td>
  <td><small><b>Teléfono:</b></small></td><td><small>".$dirTel["x1"]."</small></td>
</tr>
<tr>
  <td><small><b>Medio:</b></small></td><td><small>".$medio_recepcion."</small></td>
  <td><small><b></b></small></td><td></td>
</tr>
</TABLE>
<BR>
  $htmlMetadatos

<h5>Asunto:</h5><small><p>$ra_asun</p></small>	

<h4>Descripción de la PQRSD:</h5>
<br>
<h5>Listado de anexos:</h5>

No. de Anexos:	$radi_nume_anexo<br>
Descripción de Anexos:$radi_desc_anex<br>


<br>
<HR>
Generado por: $usua_nomb, $depe_nomb, ".$radi_fech_radi."<br>
<h5>$hash</h5>
";

// output the HTML content
$pdf->writeHTML($html, true, false, true, false, '');

// ---------------------------------------------------------
if(trim($radi_path)){
    $fileRadicado = "/tmp/rad$nurad.pdf";
    // Borra el Doc. $isql = "UPDATE RADICADO SET RADI_PATH='' WHERE radi_nume_radi=$nurad";
    //$db->conn->query($isql);
}else{
   $isql = "UPDATE RADICADO SET RADI_PATH='".$fileRadicado."' , RADI_NUME_FOLIO = 1 WHERE radi_nume_radi=$nurad";
   $db->conn->query($isql);
}
// Close and output PDF document
// This method has several options, check the source code documentation for more information.
//$fileRadicado = "/".substr($nurad,0,4)."/".substr($nurad,4,3)."/".$nurad.".pdf";
$pdf->Output($ABSOL_PATH."/bodega".$fileRadicado, 'FI');

//============================================================+
// END OF FILE
//============================================================+
