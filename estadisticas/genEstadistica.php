<?php
/**
 * @author Jairo Losada   <jlosada@gmail.com>
 * @author Cesar Gonzalez <aurigadl@gmail.com>
 * @license  GNU AFFERO GENERAL PUBLIC LICENSE
 * @copyright

 SIIM2 Models are the data definition of SIIM2 Information System
 Copyright (C) 2013 Infometrika Ltda.

 This program is free software: you can redistribute it and/or modify
 it under the terms of the GNU Affero General Public License as published by
 the Free Software Foundation, either version 3 of the License, or
 any later version.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 GNU Affero General Public License for more details.

 You should have received a copy of the GNU Affero General Public License
 along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */
session_start();

$ruta_raiz = "..";

if (!$_SESSION['dependencia']) header ("Location: $ruta_raiz/cerrar_session.php");

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
?>

<html>
<head>
<title>..:: <?=$_SESSION["entidad_largo"]?> ::..</title>
<?php
// include $ruta_raiz."/config.php";
include_once "$ruta_raiz/htmlheader.inc.php";

?>
</head>
<?php $krd         = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$usua_doc    = $_SESSION["usua_doc"];
$codusuario  = $_SESSION["codusuario"];
$nomcarpeta = $_GET["carpeta"];
$tipo_carpt = $_GET["tipo_carpt"];

if($_GET["orderNo"]) $orderNo=$_GET["orderNo"];
if($_GET["orderTipo"]) $orderTipo=$_GET["orderTipo"];
if($_GET["dependencia_busq"]) $dependencia_busq=$_GET["dependencia_busq"];
if($_GET["fecha_ini"])    $fecha_ini=$_GET["fecha_ini"];
if($_GET["fecha_fin"])    $fecha_fin=$_GET["fecha_fin"];
if($_GET["codus"])        $codus=$_GET["codus"];
if($_GET["tipoRadicado"]) $tipoRadicado=$_GET["tipoRadicado"];
if($_GET["tipoEstadistica"]) $tipoEstadistica=$_GET["tipoEstadistica"];
if($_GET["codUs"])        $codUs=$_GET["codUs"];
if($_GET["fecSel"])       $fecSel=$_GET["fecSel"];
if($_GET["genDetalle"])   $genDetalle=$_GET["genDetalle"];
if($_GET["generarOrfeo"]) $generarOrfeo=$_GET["generarOrfeo"];
if($_GET["dependencia_busqOri"]) $dependencia_busqOri=$_GET["dependencia_busqOri"];
//Se incluyen los filtros series y subseries
if($_GET["codserie"])     $codserie=$_GET["codserie"];
if($_GET["tsub"])         $tsub=$_GET["tsub"];

if(!$tipoEstadistica) $tipoEstadistica = $_SESSION["tipoEstadistica"];

if(!$db){
	if($genDetalle){
		?>
			<body>
			<CENTER>
			<?php }


	?>
		<?php

		include_once "$ruta_raiz/include/db/ConnectionHandler.php";
	require_once("$ruta_raiz/class_control/Mensaje.php");
	include("$ruta_raiz/class_control/usuario.php");

	$db = new ConnectionHandler($ruta_raiz);
	$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
  //$db->conn->debug = true;
	$objUsuario = new Usuario($db);
  include "$ruta_raiz/envios/paEncabeza.php";
	$datosaenviar = "fechaf=$fechaf&genDetalle=$genDetalle&tipoEstadistica=$tipoEstadistica&codus=$codus&dependencia_busq=$dependencia_busq&dependencia_busqOri=$dependencia_busqOri&ruta_raiz=$ruta_raiz&fecha_ini=$fecha_ini&fecha_fin=$fecha_fin&tipoRadicado=$tipoRadicado&codserie=$codserie&tsub=$tsub&tipoDocumento=$tipoDocumento&codUs=$codUs&fecSel=$fecSel&condiRep=$condiRep&ano_secuencia=$ano_secuencia";

}
$datosaenviar = "fechaf=$fechaf&genDetalle=$genDetalle&tipoEstadistica=".$_GET['tipoEstadistica']."&codus=$codus&dependencia_busq=$dependencia_busq&dependencia_busqOri=$dependencia_busqOri&ruta_raiz=$ruta_raiz&fecha_ini=$fecha_ini&fecha_fin=$fecha_fin&codserie=$codserie&tsub=$tsub&tipoRadicado=$tipoRadicado&tipoDocumento=$tipoDocumento&codUs=$codUs&fecSel=$fecSel&condiRep=$condiRep&ano_secuencia=$ano_secuencia";

$seguridad =",R.SGD_SPUB_CODIGO,B.CODI_NIVEL as  USUA_NIVEL";
$whereTipoRadicado = "";
$whereSerie = "";
$whereSubSerie = "";
switch($db->driver){
	case 'oracle':
	case 'postgres':
		if($tipoRadicado)
		{
			$whereTipoRadicado=" AND r.SGD_TRAD_CODIGO = $tipoRadicado";
		}
		if($tipoRadicado and ($tipoEstadistica==1 or $tipoEstadistica==2 or $tipoEstadistica==6 or $tipoEstadistica==35))
		{
			$whereTipoRadicado=" AND r.SGD_TRAD_CODIGO = $tipoRadicado";
		}
		if($codserie > 0)
		{
			$whereSerie =" AND md.sgd_srd_id = $codserie";
		}
		if($tsub > 0)
		{
			$whereSubSerie =" AND md.sgd_sbrd_id = $tsub";
		}
		break;
	default:
		if($tipoRadicado)
		{
			$whereTipoRadicado=" AND r.SGD_TRAD_CODIGO = $tipoRadicado";
		}
		if($tipoRadicado and ($tipoEstadistica==1 or $tipoEstadistica==6 or $tipoEstadistica==35))
		{
			$whereTipoRadicado=" AND r.SGD_TRAD_CODIGO = $tipoRadicado";
		}
}

if($_GET["codus"]){
	$whereTipoRadicado.=" AND b.USUA_CODI = $codus ";
}elseif(!$codus and $usua_perm_estadistica<1){
	//$whereTipoRadicado.=" AND b.USUA_CODI = $codusuario ";
}

if($tipoDocumento and ($tipoDocumento!='9999' and $tipoDocumento!='9998' and $tipoDocumento!='9997')){
	$whereTipoRadicado.=" AND t.SGD_TPR_CODIGO = $tipoDocumento ";
}elseif ($tipoDocumento=="9997") {
	$whereTipoRadicado.=" AND t.SGD_TPR_CODIGO = 0 ";
}

include_once($ruta_raiz."/include/query/busqueda/busquedaPiloto1.php");

$whereDependencia = " AND DEPE_CODI=$dependencia_busq";

if($dependencia_busq == "99999"){
	$whereDependencia = "";
}

switch($tipoEstadistica){
	case "1";
	if($dependencia_busq != "99999") {
		$whereDependencia = "AND r.DEPE_CODI=$dependencia_busq";
	}else{
		$whereDependencia = "";
	}
	include "$ruta_raiz/include/query/estadisticas/consulta001.php";
	$titulo="Radicacion- Consulta de Radicacion por Usuarios";
	$generar = "ok";
	break;
	case "2";
	include "$ruta_raiz/include/query/estadisticas/consulta002.php";
	$titulo="Radicacion- Estadisticas por medio de Recepcion-envios";
	$generar = "ok";
	break;
	case "3";
	include "$ruta_raiz/include/query/estadisticas/consulta003.php";
	$titulo="Radicacion- Estadisticas de Medio Envio Final de Documentos";
	$generar = "ok";
	break;
	case "4";
	include "$ruta_raiz/include/query/estadisticas/consulta004.php";
	$titulo="Radicacion- Estadisticas Digitalizacion de Documentos";
	$generar = "ok";
	break;
	case "5";
	include "$ruta_raiz/include/query/estadisticas/consulta005.php";
	$titulo="Radicados de Entrada Recibidos del area de Correspondencia";
	$generar = "ok";
	break;
	case "6";
	include "$ruta_raiz/include/query/estadisticas/consulta006.php";
	$titulo="Radicados Actuales en la Dependencia";
	$generar = "ok";
	break;
	case "7";
	include "$ruta_raiz/include/query/estadisticas/consulta007.php";
	$titulo="";
	$generar = "ok";
	break;
	case "8";
	include "$ruta_raiz/include/query/estadisticas/consulta008.php";
	$titulo="";
	$generar = "ok";
	break;
	case "9";
	include "$ruta_raiz/include/query/estadisticas/consulta009.php";
	$titulo="";
	$generar = "ok";
	break;
	case "10";
	include "$ruta_raiz/include/query/estadisticas/consulta010.php";
	$titulo="";
	$generar = "ok";
	break;
	case "11";
	include "$ruta_raiz/include/query/estadisticas/consulta011.php";
	$titulo="Estadisticas de Digitalizacion";
	$generar = "ok";
	break;

	case "17":
	include "$ruta_raiz/include/query/estadisticas/consulta017.php";
	$titulo="Estadisticas Estado Expediente";
	$generar = "ok";
	break;

	case "26":
	include "$ruta_raiz/include/query/estadisticas/consulta026.php";
	$titulo="Estadisticas Estado Expediente";
	$generar = "ok";
	break;

	case "29":
	include "$ruta_raiz/include/query/estadisticas/consulta029.php";
	$titulo="Estadisticas Estado Expediente";
	$generar = "ok";
	break;

	case "40";
	include "$ruta_raiz/include/query/estadisticas/consulta040.php";
	$titulo="Estadisticas de Digitalizacion";
	$generar = "ok";
	break; 

	case "32":
	include "$ruta_raiz/include/query/estadisticas/consulta013.php";
	$titulo="Estadisticas Expedientes Por Dependencia";
	$generar = "ok";
	break;

	case "35";
	include "$ruta_raiz/include/query/estadisticas/consulta035.php";
	$titulo="Modificaciones de radicados en la Dependencia";
	$generar = "ok";
	break;

	case "36";
	include "$ruta_raiz/include/query/estadisticas/consulta036.php";
	$titulo="Reporte de los Radicados anulados";
	$generar = "ok";
	break;

	case "37";
	include "$ruta_raiz/include/query/estadisticas/consulta037.php";
	$titulo="Reporte de Envio de Documentos";
	$generar = "ok";
	break;

	case "38";
	if($dependencia_busq != "99999") {
		$whereDependencia = "AND r.DEPE_CODI=$dependencia_busq";
	}else{
		$whereDependencia = "";
	}
	include "$ruta_raiz/include/query/estadisticas/consulta038.php";
	$titulo="Radicacion- Consulta de Radicacion por Usuarios Tramitados";
	$generar = "ok";
	break;

	case "39";
	if($dependencia_busq != "99999") {
		$whereDependencia = "AND r.DEPE_CODI=$dependencia_busq";
	}else{
		$whereDependencia = "";
	}
	include "$ruta_raiz/include/query/estadisticas/consulta039.php";
	$titulo="Radicacion- Consulta de Radicacion por PQR";
	$generar = "ok";
	break;

	case "41";
	include "$ruta_raiz/include/query/estadisticas/consulta041.php";
	$titulo="Radicacion- Consulta de Radicacion por Usuarios Tramitados";
	$generar = "ok";
	break;

  default;
   include "$ruta_raiz/include/query/estadisticas/consulta041.php";
   $titulo="Radicacion- Consulta de Radicacion por Usuarios Tramitados o";
   $generar = "ok";
  break;

}

if($tipoReporte==1){
	include "$ruta_raiz/include/query/archivo/queryReportePorRadicados.php";
	$generar = "ok";
}

if($generar == "ok") {
	if($genDetalle==1) $queryE = $queryEDetalle;
	if($genTodosDetalle==1) $queryE = $queryETodosDetalle;
	if($tipoEstadistica==6) {
		if (empty($genDetalle) && empty($genTodosDetalle) && empty($codUs)) {
			$rsE = $db->conn->query($queryE);
			include ("tablaHtml.php");
			$queryE=$queryETodosDetalle;
			Exportar($ruta_raiz,$queryE,$titulo);
			$tmp=1;
		}
		else{
			$rsE = $db->conn->query($queryE);
			include ("tablaHtml.php");
			Exportar($ruta_raiz,$queryE,$titulo);
		}		
	}
	else{
		$rsE = $db->conn->query($queryE);
		include ("tablaHtml.php");
		Exportar($ruta_raiz,$queryE,$titulo);
	}
}

function Exportar($ruta_raiz,$queryE,$titulo){ ?>
	<table align="center" class="table table-bordered table-striped"><tr>
		<td align="center">
		<?
		$xsql = serialize ( $queryE ); // SERIALIZO EL QUERY CON EL QUE SE QUIERE GENERAR EL REPORTE
	$_SESSION ['xheader'] = "<center><b>$titulo</b></center><br><br>"; // ENCABEZADO DEL REPORTE
	$_SESSION ['xsql'] = $xsql; // SUBO A SESION EL QUERY// CREO LOS LINKS PARA LOS REPORTES
	echo "<b><a href='$ruta_raiz/adodb/adodb-doc.inc.php' target='_blank'><img src='$ruta_raiz/adodb/compfile.png' width='40' heigth='40' border='0'></a></b> - "; //
	echo "<a href='$ruta_raiz/adodb/adodb-xls.inc.php' target='_blank'><img src='$ruta_raiz/adodb/spreadsheet.png' width='40' heigth='40' border='0'></a>";
	?>
		</td>
		</tr>
		</table><?php
}
?>
