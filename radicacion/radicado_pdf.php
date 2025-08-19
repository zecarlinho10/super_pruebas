<?php
session_start();
$dependencia = $_SESSION["dependencia"];
$digitosDependencia  = $_SESSION["digitosDependencia"];

/*
error_reporting(E_ALL);
ini_set('display_errors', '1');
*/


	$patron[0] = '/0/';
	$patron[1] = '/1/';
	$patron[2] = '/2/';
	$patron[3] = '/3/';
	$patron[4] = '/4/';
	$patron[5] = '/5/';
	$patron[6] = '/6/';
	$patron[7] = '/7/';
	$patron[8] = '/8/';
	$patron[9] = '/9/';
	$patron[10] = '/(COOR)/';
	$patron[11] = '/(JEFE)/';
	$patron[12] = '/(VICE)/';
	$patron[13] = '/(SUBG)/';
	$patron[14] = '/(COOR E)/';
	$patron[15] = '/(SUBGER)/';
	$patron[16] = '/(GERENTE)/';
	$patron[17] = '/(PRESDTE)/';
	$patron[18] = '/(IC)/';
	$patron[19] = '/(VGC E)/';
	$patron[20] = '/(VICE E)/';
	$patron[21] = '/(PRESIDENTE)/';
	
	
	$cambio[0] = '';
	$cambio[1] = '';
	$cambio[2] = '';
	$cambio[3] = '';
	$cambio[4] = '';
	$cambio[5] = '';
	$cambio[6] = '';
	$cambio[7] = '';
	$cambio[8] = '';
	$cambio[9] = '';
	$cambio[10] = '';
	$cambio[11] = '';
	$cambio[12] = '';
	$cambio[13] = '';
	$cambio[14] = '';
	$cambio[15] = '';
	$cambio[16] = '';
	$cambio[17] = '';
	$cambio[18] = '';
	$cambio[19] = '';
	$cambio[20] = '';
	$cambio[21] = '';



$ruta_raiz="..";
require_once('../include/html2pdf/html2pdf.class.php');


$content='  <style type="text/css">
                .style1 {
                    font-family: Arial, Helvetica, sans-serif;
                    font-size: 11px;
                }
                .style2 {
                    font-family: Arial, Helvetica, sans-serif;
                    font-size: 16px;
					}
                .style3 {
                    font-family: Arial, Helvetica, sans-serif;
                    font-size: 11px;
					
                }
            </style>



            <page backtop="40mm" backbottom="40mm" backleft="20mm" backright="20mm">
            <page_header>
			
                <table align="center" border="0" cellspacing="0" width="100%">
                    <tr>';

                                //$encabezado="encabezado.PNG";
                                $pie="
									<table align='center' class='style1'>
									<tr>
										<td>
										<fieldset>
										Documento firmado mecanicamente.
										</fieldset>
										</td>
									</tr>	
									</table>
									<br>
								<table align=\"center\"  border=\"0\" class=\"style3\">
                                               <tr>
                                                    <td align='center'>Avenida Cra 30 Nro. 49-51<br>
PBX: 48888888 - 01 8000 4888888– www.igac.gov.co, Nit. 800000000-9
</td>
                                             
                                           </tr>
                                        </table>";
$para=explode(":",$_GET['dest']);    
      
$content.='<td align="center" valign="top"></td>
            <td>
                
                    <table class="style1" border="0" cellspacing="0" align="center">
     
						<tr>	
                            <td align="right">
                                Para contestar cite<br />
								Radicado IGAC No.: '.$_GET['radicado'].'<br>
								Fecha : '.date('Y-m-d').'<br>
                            </td>
                        </tr>
                    </table>
                
            </td>
        </tr>

        </table>
    </page_header>
    <page_footer>'.$pie.'</page_footer>
	';
	setlocale(LC_TIME,"es_ES");
//        if(isset($_GET['dest'])){
		
	  //  $para=explode(":",$_GET['dest']);
	  
$para=explode(":",$_GET['destino']);	  
	    $content.='
<table class="style2" align="center" cellspacing="0">
	<tr>
		<td><strong>RADICADO</strong></td>
	</tr>
</table>		
		
		<p style="style2"><br>Bogotá,D.C.<br><br><br><br>
					<table align="left">
				<tr>
					<td><strong>Para:</strong></td>
					<td>&nbsp;&nbsp;&nbsp;'.str_replace('()','',preg_replace($patron,$cambio,$para[0])).'</td>
				</tr>
				<tr>
					<td></td>
					<td>&nbsp;&nbsp;&nbsp;<strong>'.$para[1].'</strong></td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
				</tr>
				
				<tr>
					<td><strong>De:</strong></td>
					<td>&nbsp;&nbsp;&nbsp;'.str_replace('()','',preg_replace($patron,$cambio,strtoupper($_GET['de']))).'</td>
				</tr>
				<tr>
					<td></td>
					<td>&nbsp;&nbsp;&nbsp;<strong>'.$_SESSION['depe_nomb'].'</strong></td>
				</tr>
				
			</table>';
            $content.='<br><br>
			<strong>Asunto:</strong> '.utf8_encode($_GET['asunto']).'
			</p>';
     //   }


		
$content.='
<p align="justify"> 
	'.strip_tags(str_replace("'Arial, Helvetica, sans-serif',","",str_replace('<p align=\"','<!--',str_replace('\">','-->',str_replace('<p style=\"','<!--',str_replace('</p>','',str_replace('<p>','<br>',$_GET['editor1'])))))),'<br><i><table><tr><td><tbody><thead><ul><ol><li><strong><b><img>').'
</p>
<br><br>
Cordialmente,
<br><br>
<img src="../imagenes/firmas/'.$_SESSION['usua_doc'].'.png" width="150">
<br>
<strong>'.str_replace('()','',preg_replace($patron,$cambio,$_GET['de'])).'</strong>
<br>
<strong>'.$_SESSION['depe_nomb'].'</strong>
<br>
<br>
<br>
<div class="style3">
Anexo: '.$_GET['anexos'].'
<br>
Proyectó: '.$_GET['proyecto'].'
<br>
Nro Rad Padre: '.$_GET['padre'].'
<br>
Nro Borrador: '.$_GET['radicadob'].'
<br>
 
</div>'
;
$content.="</page>";


    try
    {
        $html2pdf = new HTML2PDF('P', 'A4', 'es');
        $html2pdf->pdf->SetDisplayMode('fullpage');

        $html2pdf->writeHTML($content);
 
 		$coddepe = ltrim(substr(trim($_GET['radicado']),4,$digitosDependencia),"0");
 		
 		$rutapdf='../bodega/'.substr(trim($_GET['radicado']),0,4).'/'.$coddepe.'/firmaMec/'.trim($_GET['radicado']).'.pdf';
		
 
        $html2pdf->Output($rutapdf,'F');
		$html2pdf->Output();
    }
    catch(HTML2PDF_exception $e) {
        echo $e;
        exit;
    }
?>


