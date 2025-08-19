<?php
session_start();

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
define('ADODB_ASSOC_CASE', 1);
$krd         = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$digitosDependencia  = $_SESSION["digitosDependencia"];
$ruta_raiz = "..";
$lonRadicado =$_SESSION["lonRadicado"];

include_once "$ruta_raiz/include/db/ConnectionHandler.php";
if (!$db)	$db = new ConnectionHandler($ruta_raiz);
//$db->conn->debug = true;
?>
<html>
<head>
<title>Respuesta Grabar Anexo</title>
<?php include_once "../htmlheader.inc.php"; ?>
</head>
<body>
<?php

$archivCargado = $_FILES['userfile1']['name'];
$extVal = strtolower(end(explode(".", $archivCargado)));

if (strlen($archivCargado) > 0 && strlen($ane)>5) {
		$seleccion = TRUE;
		$borrador = substr(trim($archivo),0,$lonRadicado);
		$isql = "SELECT anex_numero from ANEXOS_BORRADOR WHERE BORR_NUME_BORR = $borrador ORDER BY 1 DESC";
		$rs=$db->conn->query($isql);
		if (!$rs->EOF) $anexnumero= $rs->fields["ANEX_NUMERO"] ; else  $anexnumero=0;
		$anexnumero= $anexnumero+1;
		$codigo= $borrador . str_pad($anexnumero,4,"0",STR_PAD_LEFT) ;

		$isql = "select ANEX_TIPO_CODI,	ANEX_TIPO_EXT
				from anexos_tipo  where ANEX_TIPO_EXT = '$extVal'";
		$rs=$db->query($isql);
		if (!$rs->EOF) {$extension = $rs->fields["ANEX_TIPO_EXT"];
		$tipo = $rs->fields["ANEX_TIPO_CODI"];
		}

		$archivoconversion = $borrador . "_" . str_pad($anexnumero,4,"0",STR_PAD_LEFT) . "." . $extension;
		$coddepe = ltrim(substr(trim($archivo),4,$digitosDependencia),"0");
		$directorio="../bodega/".substr(trim($archivo),0,4)."/".$coddepe."/docs/";
		$bien2=move_uploaded_file($_FILES['userfile1']['tmp_name'],$directorio.trim(strtolower($archivoconversion)));
		if ($bien2)	//Si intent? anexar archivo y Subio correctamente
		{
			$resp1="OK";
      $isql = "INSERT INTO ANEXOS_BORRADOR (BORR_NUME_BORR, ANEX_CODIGO, ANEX_TIPO, ANEX_SOLO_LECT, ANEX_CREADOR,
			ANEX_DESC, ANEX_NUMERO, ANEX_NOMB_ARCHIVO, ANEX_BORRADO, ANEX_DEPE_CREADOR, ANEX_FECH_ANEX)
			VALUES ($borrador, '$codigo',$tipo,'S','$krd', '$ane', $anexnumero,'$archivoconversion','N',$dependencia,current_timestamp)";
      $rs=$db->conn->query($isql);
		}
		else
		{
			$resp1="ERROR";
		}
}
?>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="../estilos/orfeo.css">

	<FORM name=formCarga action='../cuerpoBorrador.php?krd=<?=$krd?>&<?=session_name()."=".trim(session_id()).$encabezado?>' method=post>
		<TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
	<tr class="tablas"> <TD align="right" class="titulos5">
<?php
	if ($resp1=="OK") {
	?>
		<center>
		  <p>El archivo <?php echo "$archivoconversion";?> se carg&oacute; correctamente. </p>
		  <br></br>
		  <p> <input class="btn btn-primary" type=button name=Cerrar id=Cerrar Value=Cerrar onClick="window.close();"> </p>
		</center>
	<?php
	}  elseif($seleccion){
	?>
		<center>
		  <p>El archivo no se carg&oacute;. </p>
		  <p>Revise que el archivo no tenga problemas y vuelva a intentar anexar. Pregunte al administrador del sistema el tamaño máximo que pueden tener los archivos. </p>
        <br></br>
        <p>  <input class="btn btn-primary" type=button name=Cerrar id=Cerrar Value=Cerrar onClick="window.close();">
		        </p>
		</center>
	<?php
	}else {
	?>
		<center>
			<p>No selecciono archivo o no escribio la descripcion</p>
		  <br></br>
		  <p>
           <input class="btn btn-primary" type=button name=Cerrar id=Cerrar Value=Cerrar onClick="window.close();">
		        </p>
		</center>
<?php
}
	?>
	</td> </tr>
 	</table>
	</FORM>
</body>
</html>
