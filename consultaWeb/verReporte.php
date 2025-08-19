<?php

error_reporting(E_ERROR);
ini_set('display_errors','1');
foreach ($_GET as $key => $valor)
    ${$key} = $valor;

  foreach ($_POST as $key => $valor)
    ${$key} = $valor;

  /** GENERAR REPORTE DE CONSULTA WEB
    *@autor ERICK FONSECA - ELECTRICARIBE - COLOMBIA
    *@version 1
    *@fecha 22/05/2020
    *@licencia GPL
    */
  $ruta_raiz = "..";
  $dependencia = 900;
  $codusuario = 300;
  $ent = substr($verrad,-1);
  $iTpRad = 10;
  include "$ruta_raiz/ver_datosrad.php";
  include "$ruta_raiz/config.php";
  include "sessionWeb.php";
  /** encriptacion de pagina para inactivar en una Hora
    */

  $llave = date("YmdH") . "$verrad";
  $password =md5($llave);
  $fechah=date("YmdHis");

$html= "
<html>
<head>
</head>
<body>
	<div>
    		<div>
      			<article>
        			<table width='100%' align='center' border='1'>
          				<tr>
            					<td ALIGN=CENTER >INFORMACION DEL DOCUMENTO CON NUMERO DE RADICADO $verrad</td>
          				</tr>
       	 			</table>
                    		<table width='100%' border='1' cellspacing='5' cellpadding='0'>
                      			<tr>
                        			<td width='40%' class='titulos2'>TIPO DOCUMENTO</td>
                        			<td class='listado2'>";

$isql = "select	SGD_TPR_NAME
         from 	SGD_TPR_TPDCUMENTO
         where 	sgd_tpr_codigo = '$tdoc'";
$rs=$db->query($isql);
if  (!$rs->EOF){
	$tpdoc_nombre = $rs->fields["SGD_TPR_NAME"];
}

$html .= "              			$tpdoc_nombre</td>
                      			</tr>
                      			<tr>
                        			<td width=40% class=titulos2>FECHA RADICADO</td>
                        			<td class=listado2>$radi_fech_radi</td>
                      			</tr>
                      			<tr>
                        			<td width='40%' class='titulos2'>ASUNTO</td>
                        			<td class='listado2'>$ra_asun</td>
                      			</tr>
                      			<tr>
                        			<td width='40%'>{$tip3Nombre[1][$ent]}</td>
                        			<td class='listado2'>$nombret_us1</td>
                      			</tr>
                      			<tr>
                        			<td width='40%' class='titulos2'>DIRECCI&Oacute;N </td>
                        			<td class='listado2'>$direccion_us1</td>
                      			</tr>
                      			<tr>
                        			<td width='40%' class='titulos2'>MUN/DPTO</td>
                        			<td class='listado2'>$muni_nombre_us1/$dpto_nombre_us1</td>
                      			</tr>
                      			<tr>
                        			<td width='40%' class='titulos2'>{$tip3Nombre[2][$ent]}</td>
                        			<td class='listado2'>$nombret_us2</td>
                      			</tr>
                      			<tr>
                        			<td width='40%' class='titulos2'>DIRECCI&Oacute;N</td>
                        			<td class='listado2'>$direccion_us2</td>
                      			</tr>
                      			<tr>
                        			<td width='40%' class='titulos2'>MUN/DPTO</td>
                        			<td class='listado2'>$muni_nombre_us2/$dpto_nombre_us2</td>
                      			</tr>
                      			<tr>
                        			<td width='40%' class='titulos2'>{$tip3Nombre[3][$ent]}</td>
                        			<td class='listado2'>$nombret_us3</td>
                      			</tr>
                      			<tr>
                        			<td width='40%' class='titulos2'>DIRECCI&Oacute;N</td>
                        			<td class='listado2'>$direccion_us3</td>
                      			</tr>
                      			<tr>
                        			<td width='40%' class='titulos2'>MUN/DPTO</td>
                        			<td class='listado2'>$muni_nombre_us3/$dpto_nombre_us3</td>
                      			</tr>
                      			<tr>
                        			<td width='40%' class='titulos2'>REF/OFICIO/CUENTA INT</td>
                        			<td class='listado2'>$cuentai-</td>
                      			</tr>
                    		</table>
                    		<table class='table table-bordered smart-form' width='100%' border='1' cellspacing='5' cellpadding='0'>
                      			<tr>
                        			<td width='40%' class='titulo3'>ESTADO ACTUAL</td>";

if(!$flujo_nombre and $radi_depe_actu==999) {
	$flujo_nombre = "Finalizado";
} else {
	if(!$flujo_nombre)
        	$flujo_nombre = "En Tramite";
}
$html .= "              			<td class='listado2'>";
                          
$isql = "select	a.SGD_FLD_CODIGO,
                a.SGD_FLD_DESC ,
                b.SGD_TPR_TERMINO ,
                a.SGD_FLD_IMAGEN ,
                a.SGD_FLD_GRUPOWEB
     	from	SGD_FLD_FLUJODOC a,
                SGD_TPR_TPDCUMENTO B
       	where	a.sgd_tpr_codigo = b.SGD_TPR_CODIGO
                and a.sgd_tpr_codigo = '$tdoc'
                and a.sgd_fld_codigo = a.sgd_fld_grupoweb
        order by	a.SGD_FLD_CODIGO";
$rs=$db->query($isql);
$iFld = 0;
if(!$rs->EOF) {
	$flujo = $rs->fields["SGD_TPR_TERMINO"];
                              //$flujo_nombre = $rs->fields["SGD_FLD_DESC"];
}
$html .= "					$flujo_nombre</td>
                      			</tr>
                    		</table>";

$isql = "
              select RADI_NUME_SALIDA
              from anexos a
              where a.anex_radi_nume = '$verrad'
            ";
          $rs = $db->query($isql);
          $radicado_d= "";

          while(!$rs->EOF) {
            $valor = $rs->fields["RADI_NUME_SALIDA"];
            if(trim($valor)) {
              $radicado_d .= "'".trim($valor) ."', ";
            }
            $rs->MoveNext();
          }
          $radicado_d .= "$verrad";
$isql = "select	r.RA_ASUN,
                r.RADI_FECH_RADI,
                r.RADI_NUME_RADI,
                r.RADI_PATH
         from	radicado r
         where	r.radi_nume_deri in($radicado_d)
                and (cast(r.radi_nume_radi as varchar(20)) like '%5'
                or cast(r.radi_nume_radi as varchar(20)) like '%1'
                or cast( r.radi_nume_radi as varchar(20)) like '%2')
                and r.radi_tipo_deri = 0";
$rs = $db->query($isql);
$i=1;
if(!$rs->EOF){
       
	$html .= " 		<table class='table table-bordered smart-form' width='100%' border='1' align='center'>
          				<tr align='center'>
            					<td height='25' class='titulo1' align='center'>DOCUMENTOS ANEXOS</td>
          				</tr>
        			</table>
        			<table width='100%' align='center' border='1'>
          				<tr class='titulo1' align='center'>
            					<td>Tipo</td>
            					<td>RADICADO</td>
            					<td>FECHA</td>
            					<td>Asunto</td>
          				</tr>";

	while(!$rs->EOF) {
        	$radEnviado = $rs->fields["RADI_NUME_RADI"];
              	switch(substr($radEnviado,-1)) {
                	case 1;
                  		$tipoDocumentoAnexo = "Salida";
                  	break;
                	case 2;
                  		$tipoDocumentoAnexo = "Entrada";
                 	break;
                	case 5:
                  		$tipoDocumentoAnexo = "Resolucion";
                  	break;
              	}
              	$verImagen = "";
              	$radEnviado = $rs->fields["RADI_NUME_RADI"];
              	$radFecha = $rs->fields["RADI_FECH_RADI"];
              	$radiPath = trim($rs->fields["RADI_PATH"]);
              	$ra_asun = $rs->fields["RA_ASUN"];
              	$pathImagen = "";
              	if($radDev) {
               		$imgRadDev = "<p><strong>Documento Devuelto por empresa de Mensajeria</strong></P>";
              	} else {
                	$imgRadDev = "";
              	}

		$html .= "		<tr class='listado2'>
            					<td>$tipoDocumentoAnexo</td>
            					<td>
              						$imgRadDev
              						$radEnviado
            					</td>
            					<td>{$rs->fields["RADI_FECH_RADI"]}</td>
            					<td>{$rs->fields["RA_ASUN"]}</td>
          				</tr>";

                $rs->MoveNext();
	}
	$html .="		</table>";
}
         
$isql = "select	a.SGD_RENV_FECH,
                a.DEPE_CODI,
                a.USUA_DOC,
                a.RADI_NUME_SAL,
                a.SGD_RENV_NOMBRE,
                a.SGD_RENV_DIR,
                a.SGD_RENV_MPIO,
                a.SGD_RENV_DEPTO,
                a.SGD_RENV_PLANILLA,
                b.DEPE_NOMB,
                c.SGD_FENV_DESCRIP,
                a.SGD_RENV_OBSERVA,
                a.SGD_DEVE_CODIGO,
                r.RADI_PATH
     	from	sgd_renv_regenvio a,
                dependencia b,
                sgd_fenv_frmenvio c,
                radicado r
     	where   a.radi_nume_sal in($radicado_d)
                and a.depe_codi = b.depe_codi
                and a.sgd_fenv_codigo = c.sgd_fenv_codigo
                and a.radi_nume_sal = r.radi_nume_radi
       	order by	a.SGD_RENV_FECH desc";
$rs = $db->query($isql);
$i=1;
if(!$rs->EOF) {

	$html .= "		<table class='table table-bordered smart-form' width='100%' border='1'>
                  			<tr>
                    				<td height='25' class='titulo1' align='center'>DATOS DE ENVIOS REALIZADOS</td>
                  			</tr>
                		</table>
                		<table class='table table-bordered smart-form' width='99%' border='1' align='center'>
                  			<tr class='titulo1' align='center'>
                    				<td width=10% height='24'>RADICADO</td>
                    				<td width=15% height='24'>FECHA</td>
                   	 			<td width=15% height='24'>Destinatario</td>
                    				<td width=15% height='24'>DIRECCION</td>
                    				<td width=15% height='24'>DEPARTAMENTO </td>
                    				<td width=15% height='24'>MUNICIPIO</td>
                    				<td width=15% height='24'>TIPO DE ENVIO</td>
                    				<td width=5% height='24'>No. PLANILLA</td>
                    				<td width=15% height='24'>OBSERVACIONES</td>
                  			</tr>";
                 
	while(!$rs->EOF) {
        	$radDev = $rs->fields["SGD_DEVE_CODIGO"];
                $radEnviado = $rs->fields["RADI_NUME_SAL"];
                $radiPath = $rs->fields["RADI_PATH"];
                $pathImagen = "";
         	if($radDev) {
                	$imgRadDev = "<p><strong>Documento Devuelto por empresa de Mensajeria</strong></p>";
                } else {
                	$imgRadDev = "";
                }
 
                $html .= " 		<tr class='listado2'>
                    				<td>
                      					$imgRadDev
                      					$radEnviado
                    				</td>
                    				<td>{$rs->fields["SGD_RENV_FECH"]}</td>
                    				<td>{$rs->fields["SGD_RENV_NOMBRE"]}</td>
                    				<td>{$rs->fields["SGD_RENV_DIR"]}</td>
                    				<td>{$rs->fields["SGD_RENV_DEPTO"]}</td>
                   	 			<td>{$rs->fields["SGD_RENV_MPIO"]}</td>
                    				<td>{$rs->fields["SGD_FENV_DESCRIP"]}</td>
                    				<td>{$rs->fields["SGD_RENV_PLANILLA"]}</td>
                    				<td>{$rs->fields["SGD_RENV_OBSERVA"]}</td>
                  			</tr>";
              
                $rs->MoveNext();
	}
$html .= "			</table>";
}
$html .= "
      			</article>
    		</div>
  	</div>
	</body>
</html>";

include_once("mpdf60/mpdf.php");
$mpdf = new mPDF('es-ES','letter-L');
$mpdf->WriteHTML($html);
$noArchivo = "/reporte$verrad.pdf";
$noArchivo = "../bodega/pdfs".$noArchivo;
$mpdf->Output($noArchivo,'F');
/*
define(FPDF_FONTPATH,'../fpdf/font/');	
require("../fpdf/html2pdf.php");
$pdf = new PDF('L','mm','A4');
$pdf->AddPage();
$pdf->AliasNbPages();
$pdf->SetFont('Arial','',8);
$pdf->WriteHTML($html);
$noArchivo = "/pruebareporte.pdf";
$noArchivo = "../bodega".$noArchivo;
//save and redirect
if($pdf->Output($noArchivo)){}
 */
	?>
	<center><span class="leidos">Imprimir Reporte <a href='<?=$noArchivo?>'>Aqui</a></center>
	<?
echo "$html";
//exit;
