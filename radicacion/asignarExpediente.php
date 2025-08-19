<?php
error_reporting(E_ERROR);
ini_set('display_errors', '1');

/**
* @author Erick Fonseca   <erickfonsecasemante@gmail.com>
* @license  GNU AFFERO GENERAL PUBLIC LICENSE
* @copyright

OrfeoGpl Models are the data definition of OrfeoGpl Information System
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
  define('MEMORANDO', 3);
  define('SIIM2_RECEPCION', 10);
//VARIABLE INCREMENTAL PARA CONTROLAR LOS CAMPOS DE LOS USUARIOS
unset($_SESSION['INCREMENTAL1']);
$_SESSION['INCREMENTAL1']=0;

$ruta_raiz = "..";
if (!$_SESSION['dependencia'])
      header ("Location: $ruta_raiz/cerrar_session.php");

foreach ($_GET  as $key => $valor) ${$key} = $valor;
foreach ($_POST as $key => $valor) ${$key} = $valor;

/**  Fin variables de session de Radicacion de Mail. **/
include_once("$ruta_raiz/include/db/ConnectionHandler.php");
include_once("$ruta_raiz/include/tx/usuario.php");
include_once("$ruta_raiz/config.php");

$db              = new ConnectionHandler("$ruta_raiz");

//$db->conn->debug = true;
$usuario         = new Usuario($db);
// Verificar que el radicado que viene exista
$rsv = $db->conn->query("select radi_nume_radi from radicado where radi_nume_radi=".$numrad);
if(!$rsv->fields){
	header('Location: '.$ruta_raiz.'/radicacion/edtradicado.php?error=No existe el radicado');
}
$ddate           = date('d');
$mdate           = date('m');
$adate           = date('Y');
$numrad           = trim($numrad);
$hora            = date('H:i:s');
$fechaf          = $date.$mdate.$adate.$hora;
$dependencia     = $_SESSION["dependencia"];
$ADODB_COUNTRECS = true;
$fecha_gen_doc   = date("d-m-Y");
$coddepe         = $dependencia;
$codTipoProc     = '';
$codusua = $_SESSION["codusuario"];
//valor necesario para crear enlaces de los distintos elementos
//como el sticker
$idsession       = session_id(); //valor necesario para crear enlaces
$_TIPO_INFORMADO = 1;
$_enable_1       = false;
$_enable_2       = true;
$_name_2         = "Entidades";
$_name_6         = "Usuario";
$_show_type_doc  = true;
if(!$ent && $nurad)  $ent = substr($nurad , -1);
//DETERMINA SI EL PROCESO ESTA PARAMETRIZADO EN LA TABLA
$sql = "select field_fk campo from sgd_exa_expeasociacion where id_proceso = $proceso";
$rs = $db->conn->query($sql);
if(!$rs->EOF){
	$campoBusqueda = $rs->fields["CAMPO"];
}else{
?>
	<script>
		window.close();	
	</script>
<?
}
$jsonMeta = json_decode($metadatos,true);
$campo = $jsonMeta[strtoupper($campoBusqueda)];

//SE DETERMINA SI EXISTEN EXPEDIENTES CON ESE CAMPO DE BUSQUEDA
$sql = "select sgd_exp_numero numero,sgd_sexp_parexp1 nombre from sgd_sexp_secexpedientes where sgd_sexp_parexp1 ilike '%CONTRATO $campo%'";
$rsExpe = $db->conn->GetArray($sql);

if(!$rsExpe){
	$error = 1;
}else{
	$error = 0;
}
//CARGAR INFORMACION SI SE TRAE DE UN ANEXO O COPIA DE DATOS
//Filtro por el tipo de usuario
//CARGAR INFORMACION SI SE ENVIA NUMERO DE RADICADO PARA MODIFICAR
?>

<html>
<head>
  <?php include_once("$ruta_raiz/htmlheader.inc.php") ?>
<link rel="stylesheet" href="../tooltips/jquery-ui.css">
<script src="../include/bootbox.min.js"></script>
<script src="../include/bootbox.locales.min.js"></script>
<script src="../js/jquery.maskMoney.js"></script>
<script src="../js/gethtmlform.js">  </script>
<script src="../js/asignacionEtapaRadicacion.js">  </script>
 <!-- Al colocar esto hace confilcto <script src="../tooltips/jquery-1.10.2.js"></script>-->
<link href="../estilos/font-awesome.css" rel="stylesheet">
<script src="../tooltips/jquery-ui.js"></script>
<link rel="stylesheet" href="../tooltips/tool.css">
<script src="../tooltips/tool.js"></script>
<script>
	//FUNCION QUE CIERRA LA VENTANA
	function cerrar(){
		window.close();	
	}	

	//FUNCION QUE SE ENCARGA DE REALIZAR LA INCLUSION EN LOS EXPEDIENTES
	function incluir(){
		var datos = "radicado=<?=$numrad;?>";
		var expedientes = new Array();
		$('input[type=checkbox]:checked').each(function(){
			expedientes.push(this.value);
		});
		if(expedientes.length == 0){
			alert('Debe seleccionar almenos un expediente.');
			return false
		}
		datos += "&expediente="+expedientes;
		$.post("./ajax_incluirAutomatico.php",datos,function(data){
			document.getElementById('response').innerHTML = data;
		});
	}
</script>
</head>
<body>
	<?
	if($error == 1){
	?>
		<div id="crearExpe">
			<table width="100%">
			<tbody>
				<tr>
					<td colspan="2" align="center" width="100%"><strong>No se ha encontrado un expediente asociado a este tipo de radicación.<br>Por favor seleccione una opcion</strong></td>
				</tr>
				<tr>
					<td align="right" width="50%"><input type="button" value="Cerrar" class="btn btn-sm btn-primary" onclick="cerrar();"></td>
					<td align="left" width="50%"><input type="button" Value="Crear Expediente" class="btn btn-sm btn-primary"></td>
				<tr>
			</tbody>
			</table>		
		</div>
	<?}else{
		foreach($rsExpe as $k => $v){
			$trExpe .= "	<tr>
						<td>{$v['NUMERO']}</td>
						<td>{$v['NOMBRE']}</td>
						<td><input type='checkbox' id='asignar' name='checks[]' value='{$v['NUMERO']}'></td>
					</tr>";
		}	
	?>
		<table width="100%">
		<tbody>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td align="center" width="100%"><strong>Se han encontrado los siguientes expedientes relacionados a ese proceso<br>seleccione en cuales desea incluir el radicado <?=$numrad?></strong></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
		</tbody>
		</table>
		<div id="asignarExpe" class="well col-lg-12 smart-form">
			<table width="100%" class="table table-bordered">
			<thead>
				<tr align="center">
					<th align="center">Numero de Expediete</th>
					<th align="center">Titulo Expediente</th>
					<th align="center">Incluir</th>
				</tr>
			</thead>
			<tbody>
				<?=$trExpe;?>
			</tbody>
			</table>
		</div>
		<div name="response" id="response">
		</div>	
		<table width="100%">
		<tbody>
			<tr>
				<td colspan="2">&nbsp;</td>
			</tr>
			<tr>
				<td align="right" width="50%"><input type="button" value="Cerrar" class="btn btn-sm btn-primary" onclick="cerrar();"></td>
				<td align="left" width="50%"><input type="button" value="Incluir" class="btn btn-sm btn-primary" onclick="incluir();"></td>
			</tr>
			<tr>
				<td colspan="2">&nbsp;</td>
			</tr>
		</tbody>
		</table>
	<?}?>
</body>
</html>
