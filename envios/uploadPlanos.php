<?php
session_start();

foreach ($_GET  as $key => $val){ ${$key} = $val;}
foreach ($_POST as $key => $val){ ${$key} = $val;}

$ruta_raiz = "..";

if(!isset($_SESSION['dependencia']))	include "$ruta_raiz/rec_session.php";

include_once "$ruta_raiz/include/db/ConnectionHandler.php";
include_once("$ruta_raiz/include/combos.php");

if (!$db)	$db = new ConnectionHandler($ruta_raiz);
//if (!defined('ADODB_FETCH_ASSOC'))	define('ADODB_FETCH_ASSOC',2);
$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;

/**
 * Retorna la cantidad de bytes de una expresion como 7M, 4G u 8K.
 *
 * @param char $var
 * @return numeric
 */
function return_bytes($val)
{	$val = trim($val);
	$ultimo = strtolower($val{strlen($val)-1});
	switch($ultimo)
	{	// El modificador 'G' se encuentra disponible desde PHP 5.1.0
		case 'g':	$val *= 1024;
		case 'm':	$val *= 1024;
		case 'k':	$val *= 1024;
	}
	return $val;
}
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
</head>
<body bgcolor="#FFFFFF" topmargin="0">
<script language="JavaScript" type="text/JavaScript">

/**
* Valida que el formulario desplegado se encuentre adecuadamente diligenciado
*/
function validar() {
	archDocto = document.formAdjuntarArchivos.archivoPlantilla.value;
	if ( (archDocto.substring(archDocto.length-1-3,archDocto.length)).indexOf(".csv") == -1){
		alert ("El archivo de datos debe ser .csv");
		return false;
	}

	if (document.formAdjuntarArchivos.archivoPlantilla.value.length<1){
		alert ("Debe ingresar el archivo CSV con los datos");
		return false;
	}

	return true;
}

function enviar() {

	if (!validar())
		return;

	document.formAdjuntarArchivos.accion.value="PRUEBA";
	document.formAdjuntarArchivos.submit();
}

</script>

<?
if(!$tipo) $tipo = 3;

//Tipo de estructura del Plano
?>
	<div class="container-fluid" id="background-head">
		<article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <div class="panel panel-primary">
<?php
include "seleccionar_estructura.php";

$params="dependencia=$dependencia&codiEst=$codiEst&usua_nomb=$usua_nomb&depe_nomb=$depe_nomb&usua_doc=$usua_doc&tipo=$tipo&codusuario=$codusuario";
?>
	<form action="adjuntar_PlanoEnvio.php?<?=$params?>" method="post" enctype="multipart/form-data" name="formAdjuntarArchivos">
				<input type=hidden name=<?=session_name()?>  value='<?=session_id()?>'>
				<input type=hidden name=codiEst value='<?=$codiEst?>'>
					<div class="panel-heading panel-primary bg-primary">SELECCI&Oacute;N ARCHIVO PLANO</div>
					<div class="form-group">
						<input type="hidden" name="MAX_FILE_SIZE" value="<?php echo return_bytes(ini_get('upload_max_filesize')); ?>">
						<input name="accion" type="hidden" id="accion">
  				</div>
					<div class="form-group">
						<label for="inputArchivoP" class="col-sm-2 control-label">ARCHIVO</label>
					<input name="archivoPlantilla" type="file" value='<?=$archivoPlantilla?>' class="tex_area"  id=archivoPlantilla accept="text/csv">
				</div>
				<div class="panel-footer">
				<div class="form-group">
						<input name="enviaPrueba" type="button"  class="btn-primary btn-md center-block" id="envia22"  onClick="enviar();" value="CARGAR">
						<div class="alert alert-warning">
					     <strong>Esta operaci&oacute;n permite registrar la informaci&oacute;n suministrada por la empresa de Correo.</strong>
					  </div>
					</div>
			</div>
	</form>
</article>
</div>
</body>
</html>
