<?php
define('ADODB_ASSOC_CASE', 1);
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
 (at your option) any later version.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 GNU Affero General Public License for more details.

 You should have received a copy of the GNU Affero General Public License
 along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */
session_start();

$ruta_raiz = "..";
if (!$_SESSION['dependencia'])
header ("Location: $ruta_raiz/cerrar_session.php");

$krd = $_SESSION["krd"];
if(isset($_GET['submitBtn']) && $_GET['submitBtn'] == "Limpiar"){
	foreach($_GET as $key => $valor){
		if($key != 'fechah' && $key != 'c'){
			unset($_GET[$key]);
		}
	}
}

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

if(isset($_GET["carpeta"])) $nomcarpeta             = $_GET["carpeta"];
if(isset($_GET["tipo_carpt"])) $tipo_carpt           = $_GET["tipo_carpt"];
if(isset($_GET["orderNo"])) $orderNo                 = $_GET["orderNo"];
if(isset($_GET["orderTipo"])) $orderTipo             = $_GET["orderTipo"];

if(isset($_GET["tipoEstadistica"])){
    $tipoEstadistica = $_GET["tipoEstadistica"];
}else if(!isset($tipoEstadistica) && isset($_POST["tipoEstadistica"])) $tipoEstadistica   = $_POST["tipoEstadistica"];

if(empty($tipoEstadistica)){
    $tipoEstadistica = 41;
}

if(isset($_GET["genDetalle"])) $genDetalle             = $_GET["genDetalle"];
if(isset($_GET["dependencia_busq"])) $dependencia_busq = $_GET["dependencia_busq"];
if(isset($_GET["fecha_ini"])) $fecha_ini               = $_GET["fecha_ini"];
if(isset($_GET["fecha_fin"])) $fecha_fin               = $_GET["fecha_fin"];
if(isset($_GET["codus"])) $codus                       = $_GET["codus"];
if(isset($_GET["tipoRadicado"])) $tipoRadicado         = $_GET["tipoRadicado"];
if(isset($_GET["codserie"]))     $codserie             = $_GET["codserie"];
if(isset($_GET["tsub"]))         $tsub                 = $_GET["tsub"];
if(isset($_GET["tipoRadicado"])) $tipoRadicado         = $_GET["tipoRadicado"];

if(isset($_GET["codUs"])) $codUs                       = $_GET["codUs"];
if(isset($_GET["fecSel"])) $fecSel                     = $_GET["fecSel"];
if(isset($_GET["genDetalle"])) $genDetalle             = $_GET["genDetalle"];
if(isset($_GET["generarOrfeo"])) $generarOrfeo         = $_GET["generarOrfeo"];
if(isset($_GET["dependencia_busqOri"])) $dependencia_busqOri = $_GET["dependencia_busqOri"];

$dependencia           = $_SESSION["dependencia"];
$usua_doc              = $_SESSION["usua_doc"];
$codusuario            = $_SESSION["codusuario"];
$tip3Nombre            = $_SESSION["tip3Nombre"];
$tip3desc              = $_SESSION["tip3desc"];
$tip3img               = $_SESSION["tip3img"];
$usua_perm_estadistica = $_SESSION["usua_perm_estadistica"];


if(!isset($tipoEstadistica)) $tipoEstadistica   = 1;
if(!isset($dependencia_busq)) $dependencia_busq = $dependencia;
if(!isset($dependencia_busqOri)) $dependencia_busqOri = $dependencia;


?>
	<script>
function list(datos)
{
	window.location.assign("<?=$ruta_raiz;?>/estadisticas/listado.php?"+datos);
}
</script>
<?

/** DEFINICION DE VARIABLES ESTADISTICA
 *	var $tituloE String array  Almacena el titulo de la Estadistica Actual
 * var $subtituloE String array  Contiene el subtitulo de la estadistica
 * var $helpE String Almacena array Almacena la descripcion de la Estadistica.
 */
$tituloE[41] = "RADICACI&Oacute;N - CONSULTA DE RADICADOS HECHOS POR EL USUARIO";
$tituloE[2] = "RADICACI&Oacute;N - ESTAD&Iacute;STICAS POR MEDIO DE RECEPCI&Oacute;N";
$tituloE[3] = "RADICACI&Oacute;N - ESTAD&Iacute;STICAS DE MEDIO ENVIENVI&Oacute; FINAL DE DOCUMENTOS";
$tituloE[5] = "RADICADOS DE ENTRADA RECIBIDOS DEL &Aacute;REA DE CORRESPONDENCIA";
$tituloE[6] = "RADICADOS ACTUALES EN LA DEPENDENCIA"; //$tituloE[7] = "CONTROL ENTREGA DE CORRESPONDENCIA RECIBIDA";
$tituloE[11] = "ESTAD&Iacute;STICA DE DIGITALIZACI&Oacute;N";
//$tituloE[17] = "ESTAD&Iacute;STICA POR RADICADOS Y SUS RESPUESTAS ";
$tituloE[40] = "RADICACI&Oacute;N - ESTAD&Iacute;STICAS DE DOCUMENTOS SIN DIGITALIZACI&Oacute;N"; //// **************
$tituloE[26] = "RADICADOS POR TIPO";
$tituloE[32] = "REPORTE DE EXPEDIENTES POR DEPENDENCIA";
$tituloE[35] = "REPORTE DE MODIFICACI&Oacute;N DE RADICADOS";
$tituloE[36] = "REPORTE DE RADICADOS ANULADOS";
$tituloE[39] = "RADICACI&Oacute;N - CONSULTA DE RADICADOS GENERADOS POR PQR";
$tituloE[37] = "REPORTE ENVI&Oacute; DE DOCUMENTOS";


//corrregido fecha inicial que se mostraba mal en enero rperilla -- movido para evitar warnings oacastillol

$ano_ini = date("Y");
$mes_ini = substr("00".(date("m")-1),-2);
if ($mes_ini=="00") {
	$ano_ini=$ano_ini-1; $mes_ini="12";
}
$dia_ini = date("d");

if(!isset($fecha_ini)) $fecha_ini = "$ano_ini/$mes_ini/$dia_ini";
$fecha_busq = date("Y/m/d") ;
if(!isset($fecha_fin)) $fecha_fin = $fecha_busq;

$subtituloE[1] = "ORFEO - Generada el: " . date("Y/m/d H:i:s"). "\n Parametros de Fecha: Entre $fecha_ini y $fecha_fin";
$subtituloE[2] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n Parametros de Fecha: Entre $fecha_ini y $fecha_fin";
$subtituloE[3] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n Parametros de Fecha: Entre $fecha_ini y $fecha_fin";
$subtituloE[4] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n Parametros de Fecha: Entre $fecha_ini y $fecha_fin";
$subtituloE[5] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n Parametros de Fecha: Entre $fecha_ini y $fecha_fin";
$subtituloE[6] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n Parametros de Fecha: Entre $fecha_ini y $fecha_fin";
$subtituloE[8] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n Parametros de Fecha: Entre $fecha_ini y $fecha_fin";
$subtituloE[17] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n Parametros de Fecha: Entre $fecha_ini y $fecha_fin";
$subtituloE[18] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n Parametros de Fecha: Entre $fecha_ini y $fecha_fin";
$subtituloE[19] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n Parametros de Fecha: Entre $fecha_ini y $fecha_fin";
$subtituloE[20] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n Parametros de Fecha: Entre $fecha_ini y $fecha_fin";
//$subtituloE[21] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n Parametros de Fecha: Entre $fecha_ini y $fecha_fin";
//$subtituloE[22] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n Parametros de Fecha: Entre $fecha_ini y $fecha_fin";
$subtituloE[23] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n ";
$subtituloE[24] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n ";
$subtituloE[25] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n ";
$subtituloE[26] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n ";
$subtituloE[27] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n Parametros de Fecha: Entre $fecha_ini y $fecha_fin";
$subtituloE[28] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n Parametros de Fecha: Entre $fecha_ini y $fecha_fin";
$subtituloE[30] = "ORFEO - Fecha: " . date("Y/m/d H:i:s"). "\n Parametros de Fecha: Entre $fecha_ini y $fecha_fin";

$helpE[1] = "Este reporte genera la cantidad de radicados por usuario. Se puede discriminar por tipo de radicaci&oacute;n. " ;
$helpE[2] = "Este reporte genera la cantidad de radicados de acuerdo al medio de recepci&oacute;n, realizado al momento de la radicaci&oacute;n. " ;
$helpE[3] = "Este reporte genera la cantidad de radicados enviados a su destino final por el &aacute;rea.  " ;
$helpE[4] = "Este reporte genera la cantidad de radicados digitalizados por usuario y el total de hojas digitalizadas. Se puede seleccionar el tipo de radicaci&oacute;n." ;
$helpE[5] = "Este reporte genera la cantidad de documentos de entrada radicados del &aacute;rea de correspondencia a una dependencia. " ;
$helpE[6] = "Esta estad&iacute;stica trae la cantidad de radicados \n generados por usuario, se puede discriminar por tipo de Radicaci&oacute;n. " ;
//$helpE[7]="Este reporte trae la cantidad de radicados \n generados por correspondencia. ";
$helpE[8] = "Este reporte genera la cantidad de radicados de entrada cuyo vencimiento est&aacute; dentro de las fechas seleccionadas. " ;
$helpE[9] = "Este reporte muestra el proceso que han tenido los radicados tipo 2 que ingresaron durante las fechas seleccionadas. ";
$helpE[10] = "Este reporte muestra cuantos radicados de entrada han sido asignados a cada dependencia. ";
$helpE[11] = "Muestra la cantidad de radicados digitalizados por usuario y el total de hojas digitalizadas. Se puede seleccionar el tipo de radicaci&oacute;n y la fecha de digitalizaci&oacute;n." ;
$helpE[12] = "Muestra los radicados que ten&iacute;an asignados un tipo documental(TRD) y han sido modificados";
$helpE[13] = "Muestra todos los expedientes agrupados por dependencia que con el n&uacute;mero de radicados totales";
$helpE[14] = "Muestra el total de radicados que tiene un usuario y
el detalle del radicado con respecto al Remitente(Detalle),
   Predio(Detalle), ESP(Detalle) ";
$helpE[17] = "Este reporte genera la cantidad de documentos que han llegado al &aacute;rea o usuarios sin importar su origen.<br>El reporte muestra los radicados que han pasado por los usuarios y me deja ver sus respectivas respuestas y tiempos que demoro para cada paso." ;
//$helpE[18] = "Este reporte refleja el Tramite que se les ha dado a los Radicados HASTA EL D&Iacute;A INMEDIATAMENTE ANTERIOR Puede filtrarse por la fecha de REASIGNACI&Oacute;N y la dependencia ORIGEN y DESTINO" ;
$helpE[19] = "Este reporte genera la cantidad de documentos para PQR.  Genera todos los radicados de las consultas con sus respuestas, calculo de dias en respuesta.  Siempre y cuando cada radicado tenga un anexo. " ;
$helpE[20] = "Este reporte genera los radicados con  cuatro (4) vistos buenos filtrados por tipo de radicado" ;
$helpE[23] = "Muestra la cantidad de radicados en bandeja de usuarios jefes" ;
$helpE[24] = "Muestra la cantidad de radicados en bandeja totales o por dependencias" ;
$helpE[25] = "Muestra la cantidad de radicados y/o documentos que transitan por una dependencia. <br> En esta consulta se observaran los radicados que llegan a cada usuario de cadad area en los eventos de radicaci&oacute;n, reasignaci&oacute;n, devolucion y envio para visto bueno." ;
$helpE[26] = "Muestra los radicados por tipo que se generaron en determinado periodo";
$helpE[27] = "Muestra los radicados con la informaci&oacute;n de los procesos de facturaci&oacute;n";
$helpE[28] = "Muestra los radicados con la informaci&oacute;n de los procesos de facturaci&oacute;n";
$helpE[29] = "Muestra los expedientes seg&uacute;n el estado escogido en la consulta";
$helpE[30] = "Muestra los radicados con la informaci&oacute;n de los procesos de defensor del consumidor";
$helpE[40] = "Muestra la cantidad de radicados y/o documentos que no tienen imagen asociada";

?>

<html>
<head>
<title>principal</title>

<?php
include_once("$ruta_raiz/htmlheader.inc.php");
include_once("../js/funtionImage.php");
?>

<link rel="stylesheet" type="text/css" href="../js/spiffyCal/spiffyCal_v2_1.css">
<script>

function adicionarOp (forma,combo,desc,val,posicion){
	o = new Array;
	o[0]=new Option(desc,val );
	eval(forma.elements[combo].options[posicion]=o[0]);
}

function noPermiso(){
	alert ("No tiene permiso para acceder");
}

</script>
<script language="JavaScript" src="../js/spiffyCal/spiffyCal_v2_1.js"></script>

<script language="javascript">
<!--
<?

?>

//--></script>
</head>
<?php
$ruta_raiz = "..";
include_once "$ruta_raiz/include/db/ConnectionHandler.php";
include("$ruta_raiz/class_control/usuario.php");
$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

$objUsuario = new Usuario($db);
?>

<body bgcolor="#ffffff"  topmargin="0">
<div id="spiffycalendar" class="text"></div>
<form name="formulario" id="formulario" method="GET" action='./vistaFormConsulta.php?<?=session_name()."=".trim(session_id())."&fechah=$fechah"?>'>

<div class="col-sm-12">
<!-- widget grid -->
<h2></h2>
<section id="widget-grid">
<!-- row -->
<div class="row">
<!-- NEW WIDGET START -->
<article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
<!-- Widget ID (each widget will need unique ID)-->
<div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">

<header>
<h2> Estad&iacute;sticas</h2>
</header>
<!-- widget content -->
<div class="widget-body">
<div class="table-responsive">
<table class="table table-bordered table-striped smart-form">
<tr>
<td colspan="2" >
POR RADICADOS -
<a href='vistaFormProc.php?<?=session_name()."=".trim(session_id())."&fechah=$fechah"?>'>POR PROCESOS</a>
</td>
</tr>
<tr>
<td colspan="2" ><span class="cal-TextBox"><?=$helpE[$tipoEstadistica]?></span></td>
</tr>
<tr>
<td width="30%" >Tipo de Consulta / Estad&iacute;stica</td>
<td class="listado2" align="left">
<label class="select">
<select name=tipoEstadistica  class="select" onChange="formulario.submit();">
<?php
$count = 1;
foreach($tituloE as $key=>$value){
	?> <?php if($tipoEstadistica==$key) $selectE = " selected "; else $selectE = ""; ?>
		<option value=<?=$key?> <?=$selectE?>> <?=$count++?> - <?=$tituloE[$key]?></option>
		<?}?>
        <?php if (isset($tipoEstadistica) and $tipoEstadistica!=26
        and $tipoEstadistica!=3 and $tipoEstadistica!=27 and $tipoEstadistica!=2
        and $tipoEstadistica!=30  and $tipoEstadistica!=37 ){?>
			<TR>
				<TD width="125" height="21"  class='titulos2'>Dependencia</td>
				<td colspan="3"  class="listado5">
				<label class="select">
				<?
				$coddepe=$_GET['dependencia_busq'];
			include_once "$ruta_raiz/include/query/envios/queryPaencabeza.php";
			$sqlConcat = $db->conn->Concat($db->conn->substr."($conversion,1,5) ", "'-'",$db->conn->substr."(depe_nomb,1,125) ");
			if ($usua_perm_estadistica>1){
				$sql = "select $sqlConcat ,depe_codi from dependencia
					order by depe_codi";
				$rsDep = $db->conn->Execute($sql);
				print $rsDep->GetMenu2("dependencia_busq",$coddepe,'99999:-- Todas las Dependencias --', false,""," onChange='formulario.submit();' class='select'");
			}else{
				$sql = "select $sqlConcat ,depe_codi from dependencia where DEPE_CODI=$dependencia
					order by depe_codi";
				$rsDep = $db->conn->Execute($sql);
				print $rsDep->GetMenu2("dependencia_busq","$coddepe",false, false,""," onChange='formulario.submit();' class='select'");

			}

            if(    $tipoEstadistica!=7
                && $tipoEstadistica!=19
                && $tipoEstadistica!=2
                && $tipoEstadistica!=3
                && $tipoEstadistica!=5
                && $tipoEstadistica!=6
                && $tipoEstadistica!=39
                && $tipoEstadistica!=40
                && $tipoEstadistica!=11
                && $tipoEstadistica!=23
                && $tipoEstadistica!=24
                && $tipoEstadistica!=25
                && $tipoEstadistica!=26
                && $tipoEstadistica!=28
                && $tipoEstadistica!=35
                && $tipoEstadistica!=36){
				?>
					</label>
					</td>
					</tr>
					<TR>
					<TD width="125" height="21"  class='titulos2'> Serie </td>
					<td colspan="3"  class="listado5">
					<label class="select">
					<?php
					include "$ruta_raiz/trd/actu_matritrd.php";
				if(!isset($codserie)) $codserie = 0;
				$fechah=date("dmy h_i_s");// . " ". time("h_m_s");

				$fecha_hoy = date("d-m-y");
				$sqlFechaHoy="'".$fecha_hoy."'";
				$check=1;
				$fechaf=date("dmy_hms");// . "_" . time("hms");
				$num_car = 4;
				$nomb_varc = "id";
				$nomb_varde = "sgd_srd_name";
				include "$ruta_raiz/include/query/trd/queryCodiDetalle.php";
				$sqlConcat=str_replace('id','s.sgd_srd_codigo',$sqlConcat);

				if($coddepe=='99999' || is_null($coddepe))
					$querySerie = "select distinct ($sqlConcat) as detalle, id
						from sgd_srd_seriesrd s
						order by detalle
						";
				else
					$querySerie = "select distinct($sqlConcat) as detalle, s.id,s.sgd_srd_codigo, UPPER(s.sgd_srd_name) as name
						       from sgd_mrd_matrird m, sgd_srd_seriesrd s
						       where (cast(m.depe_codi as varchar(100)) = '$coddepe' or cast(m.depe_codi_aplica as varchar(100)) like '%$coddepe%' or cast(m.depe_codi as varchar(100))='$coddepe')
							and s.sgd_srd_codigo = m.sgd_srd_codigo
							and CAST(m.sgd_mrd_esta AS numeric(1) ) = 1
							and ".$db->sysdate()." between s.sgd_srd_fechini and s.sgd_srd_fechfin";
				$rsD=$db->conn->query($querySerie);
				$comentarioDev = "Muestra las Series Docuementales";
				include "$ruta_raiz/include/tx/ComentarioTx.php";
				print $rsD->GetMenu2("codserie", $codserie, "0:-- Seleccione --", false,"","onChange='submit()' class='select'" );
				?>
					</label>
					<TR>
					<TD width="125" height="21"  class='titulos2'> Subserie </td>
					<td colspan="3"  class="listado5">
					<label class="select">
					<?
					$nomb_varc = "id";
				$nomb_varde = "sgd_sbrd_name";
				include "$ruta_raiz/include/query/trd/queryCodiDetalle.php";
				//Modificado skina 11-02-09
				//$sqlFechaHoy=$db->conn->SQLDate('Y-m-d',$fecha_hoy);
				$fecha_hoy = date("Y-m-d");
				$sqlFechaHoy="'".$fecha_hoy."'";
				$sqlConcat=str_replace('id','sgd_sbrd_codigo',$sqlConcat);
				$querySub = "select distinct ($sqlConcat) as detalle, id
					from sgd_sbrd_subserierd
					where sgd_srd_id = '$codserie'
					and $sqlFechaHoy between $sgd_sbrd_fechini and $sgd_sbrd_fechfin
					order by detalle
					";

				$rsSub=$db->conn->query($querySub);
				include "$ruta_raiz/include/tx/ComentarioTx.php";
				print $rsSub->GetMenu2("tsub", $tsub, "0:-- Seleccione --", false,"","onChange='submit()' class='select'" );

			}                                                                                  ?>
			</label>
				</td>
				</tr>

				<?php
		}
if ($tipoEstadistica==18){?>
	<tr>
		<td width="30%" > Dependencia Origen </td>
		<td class="listado2">
		<label class="select">
		<select name=dependencia_busqOri  class="select"  onChange="formulario.submit();">
		<?php
		$encabezado = '&genDetalle=' . $genDetalle .
		'&tipoEstadistica=' . $tipoEstadistica .
		'&codus=' . $codus .
		'&dependencia_busq=' . $dependencia_busq .
		'&dependencia_busqOri=' . $dependencia_busqOri .
		'&ruta_raiz=' . $ruta_raiz .
		'&fecha_ini=' . $fecha_ini .
		'&fecha_fin=' . $fecha_fin .
		'&tipoRadicado=' . $tipoRadicado .
		'&tipoDocumento=' . $tipoDocumento .
		'&codUs=' . $codUs .
		'&fecSel=' . $fecSel .
		'&codserie=' . $codserie .
		'&tsub=' . $tsub .
		'&';
	if($usua_perm_estadistica>1)  {
		if($dependencia_busqOri==99999)  {
			$datossOri= " selected ";
		}
		?>
			<option value="99999" <?=$datossOri?>>-- Todas las Dependencias --</option>
			<?php
	}
	$whereDepSelectOri=" DEPE_CODI = $dependencia ";
	if ($usua_perm_estadistica==1){
		$whereDepSelectOri="( $whereDepSelectOri or depe_codi_padre = $dependencia )";
	}
	if ($usua_perm_estadistica==2) {
		$isqlusOri = "select a.DEPE_CODI,a.DEPE_NOMB,a.DEPE_CODI_PADRE from DEPENDENCIA a ORDER BY a.DEPE_NOMB";
	}else {
		$isqlusOri = "select a.DEPE_CODI,a.DEPE_NOMB,a.DEPE_CODI_PADRE from DEPENDENCIA a
			where $whereDepSelectOri ";
	}
	$rsO=$db->query($isqlusOri);

	do{
		$codigoOri = $rsO->fields["DEPE_CODI"];
		$vecDeps[]=$codigoOri;
		$depnombreOri = $rsO->fields["DEPE_NOMB"];
		$datossOri="";
		if($dependencia_busqOri==$codigoOri){
			$datossOri = " selected ";
		}
		echo "<option value=$codigoOri  $datossOri>$depnombreOri</option>";
		$rsO->MoveNext();
	}while(!$rsO->EOF);
	?>
		</select>
		</label>
		</td>
		</tr>
		<?}
		// Variable para controlar el la vista de opcion a los usuarios segun el tipo de estadistica
		$mostrar_estadisticas = array(1,4,5,6,11,12,17,18,19,38,39,41);
		$mostrar_usuario = in_array($tipoEstadistica, $mostrar_estadisticas);

		if($mostrar_usuario) {
			?>
				<tr id="cUsuario">
				<td width="30%" >Usuario
				<br />
				<? if($tipoEstadistica!=17){
					$datoss = isset($usActivos) && ($usActivos) ?" checked ":"";	?>
				<label class="checkbox">
				<input name="usActivos" type="checkbox" class="select" <?=$datoss?> onChange="formulario.submit();">
				<i></i>Incluir Usuarios Inactivos
				</label>
				<? } if($tipoEstadistica==18 or $tipoEstadistica==19 ) { ?>
					<?	$datoss = isset($conSinRep) && ($conSinRep)? " checked " : '';	?>
						<label class="checkbox">
						<input name="conSinRep" type="checkbox" class="select" <?=$datoss?> onChange="formulario.submit();">
						<i></i> Limitar a una respuesta
						</label>
						<?  } ?>
						</td>
						<td class="listado2">
						<label class="select">
						<select name="codus"  class="select"  onChange="formulario.submit();">
						<?php 	if(($tipoEstadistica==5) AND ($usua_perm_estadistica > 0)) {	?>
							<option value=0> -- NO AGRUPAR POR USUARIOS --</option>
								<?php }
			if (($usua_perm_estadistica > 0) AND ($tipoEstadistica!=5)){	?>
				<option value=0> -- Agrupar Por Todos Los Usuarios --</option>
					<?php }

			$whereDep = ($dependencia_busq != 99999) ? "  u.DEPE_CODI = " . $dependencia_busq : '';

			$whereUsSelect = (!isset($_GET['usActivos']) )? " u.USUA_ESTA = '1' ":"";
			$whereUsSelect=($usua_perm_estadistica < 1)?
				(($whereUsSelect!="")?$whereUsSelect." AND u.USUA_LOGIN='$krd' ":" u.USUA_LOGIN='$krd' "):$whereUsSelect;	  if($dependencia_busq != 99999)  {

					$whereUsSelect=($whereUsSelect=="")? $whereDep:$whereUsSelect." and  ".$whereDep;
					$isqlus = "select u.USUA_NOMB,u.USUA_CODI,u.USUA_ESTA from USUARIO u
						where  $whereUsSelect
						order by u.USUA_NOMB";
					//if($codusuario!=1) $isqlus .= " and a.usua_codi=$codusuario ";
					echo "<hr>".$isqlus;
					$rs1=$db->conn->query($isqlus);
					while(!$rs1->EOF)  {
						$codigo = $rs1->fields["USUA_CODI"];
						$vecDeps[]=$codigo;
						$usNombre = $rs1->fields["USUA_NOMB"];
						$datoss=($codus==$codigo)?$datoss= " selected ":"";
						echo "<option value=$codigo  $datoss>$usNombre</option>";
						$rs1->MoveNext();
					}
				}
			?>
				</select>
				</label>
				&nbsp;</td>
				</tr>
				<?
		}
$condiRep =  (!isset($_GET['conSinRep']) )? "NO":"SI";

if($tipoEstadistica==38 or $tipoEstadistica==1 or
		$tipoEstadistica==4 or $tipoEstadistica==6 or $tipoEstadistica==23 or $tipoEstadistica==24 or $tipoEstadistica==11 or
		$tipoEstadistica==12  or $tipoEstadistica==18 or $tipoEstadistica==20 or $tipoEstadistica==40
		or $tipoEstadistica==26 or $tipoEstadistica==36 or $tipoEstadistica==41)
{
	?>
		<tr>
		<td width="30%" height="40" > Tipo de Radicado </td>
		<td class="listado2">
		<label class="select">
		<?php
		$rs = $db->conn->Execute('select SGD_TRAD_DESCR, SGD_TRAD_CODIGO  from SGD_TRAD_TIPORAD where  SGD_TRAD_CODIGO != 6 order by 2');
	$nmenu = "tipoRadicado";
	$valor = "";
	$default_str=$tipoRadicado;
	$itemBlanco = " -- Agrupar por Todos los Tipos de Radicado -- ";
	print $rs->GetMenu2($nmenu, $default_str, $blank1stItem = "$valor:$itemBlanco",false,0,'class=select');
	?>&nbsp;
	</label>
		</td>
		</tr>
		<?
}
if($tipoEstadistica==41 or $tipoEstadistica==38 or $tipoEstadistica==39 or $tipoEstadistica==1 or $tipoEstadistica==6 or $tipoEstadistica==35 or $tipoEstadistica==10 or
		$tipoEstadistica==12 or $tipoEstadistica == 14 or $tipoEstadistica==17  or $tipoEstadistica==18 ) {
	?>
		<tr>
		<td width="30%" height="40" > Agrupar por Tipo de Documento </td>
		<td class="listado2">
		<label class="select">
		<select name=tipoDocumento  class="select" >
		<?
		$isqlTD = "SELECT SGD_TPR_NAME, SGD_TPR_CODIGO
		from SGD_TPR_TPDCUMENTO
		WHERE SGD_TPR_CODIGO<>0
		order by  SGD_TPR_NAME";
	//if($codusuario!=1) $isqlus .= " and a.usua_codi=$codusuario ";
	//echo "--->".$isqlus;
	$rs1=$db->query($isqlTD);
	$datoss = "";

	if($tipoDocumento!='9998'){
		$datoss= " selected ";
		$selecUs = " b.USUA_NOMB USUARIO, ";
		$groupUs = " b.USUA_NOMB, ";
	}

	$datoss = "";

	if($tipoDocumento=='9999'){
		$datoss= " selected ";
	}
	?>
		<option value='9999'  <?=$datoss?>>-- No Agrupar Por Tipo de Documento</option>
		<?   $datoss = "";


	if($tipoDocumento=='9997'){
		$datoss= " selected ";
	}
	if($tipoEstadistica==6 or $tipoEstadistica==35)
	{
		if($tipoDocumento=='9998'){
			$datoss= " selected ";
		}

		?>
			<option value='9998'  <?=$datoss?>>-- Agrupar Por Tipo de Documento</option>
			<?
	}
	?>

		<option value='9997'  <?=$datoss?>>-- Tipos Documentales No Definidos</option>
		<?
		do{
			$codigo = $rs1->fields["SGD_TPR_CODIGO"];
			$vecDeps[]=$codigo;
			$selNombre = $rs1->fields["SGD_TPR_NAME"];
			$datoss="";
			if($tipoDocumento==$codigo){
				$datoss= " selected ";
			}
			echo "<option value=$codigo  $datoss>$selNombre</option>";
			$rs1->MoveNext();
		}while(!$rs1->EOF);
	?>
		</select>
		</label>
		</td>
		</tr>
		<?
}


if(in_array($tipoEstadistica, array(1,2,3,4,5,7,8,9,10,11,12,14,17,19,20,21,22,26,27,28,30,31,32,35,36,38,40,41,39))){ ?>
	<tr>
		<td width="30%" > Desde fecha (aaaa/mm/dd) </td>
		<td class="listado2">
		<label class="input"> <i class="icon-append fa fa-calendar"></i>
		<input type="text" name="fecha_ini" id="startdate1" placeholder="Fecha de busqueda final" value="<?=$fecha_ini?>">
		</label>
		</td>
		</tr>
		<tr>
		<td width="30%" > Hasta  fecha (aaaa/mm/dd) </td>
		<td class="listado2">
		<label class="input"> <i class="icon-append fa fa-calendar"></i>
		<input type="text" name="fecha_fin" id="finishdate1" placeholder="Fecha de busqueda final" value="<?=$fecha_fin?>">
		</label>
		</tr>
		<?
}

if(in_array($tipoEstadistica, array(37))){

	include_once("$ruta_raiz/include/query/envios/queryEnvia.php");

	$rsEnv = $db->conn->query($sql);
	$selectE = $rsEnv->GetMenu2("empresa_envio",
			$empresa_envio,"0:&lt;&lt; Seleccione  &gt;&gt;",
			false,
			0,
			" id='empresa_envio' class='select''");

?>
	<tr>
		<td width="30%" > Desde fecha (aaaa/mm/dd hh:mm) </td>
		<td class="listado2">
			<label class="input"> <i class="icon-append fa fa-calendar"></i>
			<input type="text" name="fecha_ini_time" id="startdate_time_1" placeholder="Fecha de busqueda inicial" value="<?=$fecha_ini_time?>">
			</label>
		</td>
	</tr>

	<tr>
		<td width="30%" > Hasta  fecha (aaaa/mm/dd hh:mm) </td>
		<td class="listado2">
		<label class="input"> <i class="icon-append fa fa-calendar"></i>
		<input type="text" name="fecha_fin_time" id="finishdate_time_1" placeholder="Fecha de busqueda final" value="<?=$fecha_fin_time?>">
		</label>
	</tr>

<? }

if( $tipoEstadistica==18){
	?>
		<tr>
		<td width="30%" > Reasignado Desde fecha (aaaa/mm/dd) </td>
		<td class="listado2">
		<label class="input"> <i class="icon-append fa fa-calendar"></i>
		<input type="text" name="fecha_ini2" id="startdate2" placeholder="Fecha de busqueda inicial" value="<?=$fecha_ini?>">
		</label>
		</td>
		</tr>
		<tr>
		<td width="30%" > Reasignado Hasta fecha (aaaa/mm/dd) </td>
		<td class="listado2">
		<label class="input"> <i class="icon-append fa fa-calendar"></i>
		<input type="text" name="fecha_fin2" id="finishdate2" placeholder="Fecha de busqueda final" value="<?=$fecha_fin?>">
		</label>
		</td>
		</tr>
		<?
}
if($tipoEstadistica==7)
{

	if(!$hi)$hi='12';
	if(!$mi)$mi='00';
	if(!$ti)$ti="AM";
	if(!$hf)$hf=date('h');
	if(!$mf)$mf=date('i');
	if(!$tf)
	{
		$tf=date('A');
	}

	?>

		<tr>
		<td >Radicado de Entrada Inicial:</td>
		<td class="listado2"><input type="text" name="radin" value="<?=$radin;?>" size="40" /></td>
		</tr>
		<tr>
		<td >Radicado de Entrada Final:</td>
		<td class="listado2"><input type="text" name="radfin" value="<?=$radfin;?>" size="40" /></td>
		</tr>

		<?
}
if($tipoEstadistica==29){
	?>

		<tr>
		<td >Estado Del Expediente</td>
		<td class="listado2"><label class="select">
		<select name="selEstadoExp" id="selEstadoExp" class="select">
		<option value="0">--Seleccione un Estado--</option>
		<option value="1">Cerrado</option>
		<option value="2">Abierto</option>
		</select></label>
		</td>
		</tr>
		<?
}
?>
<tr>
<td colspan="2" >
<center>
<input name="submitBtn" type="submit" class="btn btn-primary btn-sm" value="Limpiar">
<input type="submit" class="btn btn-primary btn-sm" value="Generar" name="generarOrfeo">
</center>
</td>
</tr>
</table>
</div>
</div>
</div>
</article>
</div>
</section>
</div>
</form>
<script type="text/javascript">
$(document).ready(function() {

$('#startdate_time_1').datetimepicker();

$('#finishdate_time_1').datetimepicker();

		$('#startdate1').datepicker({
dateFormat : 'yy/mm/dd',
onSelect : function(selectedDate) {
$('#startdate1').datepicker('option', 'maxDate', selectedDate);
}
});

		$('#finishdate1').datepicker({
dateFormat : 'yy/mm/dd',
onSelect : function(selectedDate) {
$('#finishdate1').datepicker('option', 'minDate', selectedDate);
}
});

		$('#startdate2').datepicker({
dateFormat : 'yy/mm/dd',
onSelect : function(selectedDate) {
$('#startdate2').datepicker('option', 'maxDate', selectedDate);
}
});

$('#finishdate2').datepicker({
dateFormat : 'yy/mm/dd',
onSelect : function(selectedDate) {
$('#finishdate2').datepicker('option', 'minDate', selectedDate);
}
});
});
</script>
<?php
$datosaenviar = "fechaf=$fechaf&tipoEstadistica=$tipoEstadistica&codus=$codus&dependencia_busq=$dependencia_busq&dependencia_busqOri=$dependencia_busqOri&ruta_raiz=$ruta_raiz&fecha_ini=$fecha_ini&fecha_fin=$fecha_fin&tipoRadicado=$tipoRadicado&tipoDocumento=$tipoDocumento&codserie=$codserie&tsub=$tsub";
if($generarOrfeo && $tipoEstadistica==7)
{
	$datosaenviar="fechaf=$fechaf&tipoEstadistica=$tipoEstadistica&codus=$codus&krd=$krd&dependencia_busq=$dependencia_busq&radini=$radin&radfini=$radfin&numrep=$numrep&generarOrfeo=$generarOrfeo&incReasignados=".$_POST['incReasignados']."&incUsuario=".$_POST['incUsuario']."&hi=".$_POST['hi']."&hf=".$_POST['hf']."&mi=".$_POST['mi']."&mf=".$_POST['mf']."&ti=".$_POST['ti']."&tf=".$_POST['tf']."&fecha_ini=".$_GET['fecha_ini']."&fecha_fin=".$_GET['fecha_fin'];
	?>
		<script>
		list('<?=$datosaenviar;?>');
	</script>
		<?php
}

//
if (isset($generarOrfeo) && $tipoEstadistica == 12) {
	global $orderby;
	$orderby = 'ORDER BY NOMBRE';
	$whereDep = ($dependencia_busq != 99999) ? "AND h.DEPE_CODI = " . $dependencia_busq : '';
	//modificado idrd para postgres
	$isqlus = "SELECT u.USUA_NOMB NOMBRE, u.USUA_DOC, d.DEPE_CODI,
		COUNT(r.RADI_NUME_RADI) as TOTAL_MODIFICADOS
			FROM USUARIO u, RADICADO r, HIST_EVENTOS h, DEPENDENCIA d, SGD_TPR_TPDCUMENTO s
			WHERE u.USUA_DOC = h.USUA_DOC
			AND h.SGD_TTR_CODIGO = 32
			AND h.HIST_OBSE LIKE '*Modificado TRD*%'
			AND h.DEPE_CODI = d.DEPE_CODI
			$whereDep
			AND s.SGD_TPR_CODIGO = r.TDOC_CODI
			AND r.RADI_NUME_RADI = h.RADI_NUME_RADI
			AND TO_CHAR(r.RADI_FECH_RADI,'yyyy/mm/dd') BETWEEN '$fecha_ini'  AND '$fecha_fin'
			GROUP BY u.USUA_NOMB, u.USUA_DOC, d.DEPE_CODI $orderby";
	$rs1 = $db->query($isqlus);
	while(!$rs1->EOF)  {
		$usuadoc[] = $rs1->fields["USUA_DOC"];
		$dependencias[] = $rs1->fields["DEPE_CODI"];
		$rs1->MoveNext();
	}
}
if($generarOrfeo) {
	$db->conn->debug =false; //true;
	include "genEstadistica.php";
}
?>
