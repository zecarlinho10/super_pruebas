<?
//ini_set('display_errors',1);
/**
  * Agregado a Orfeo 3.8.0
  * @autor Carlos Barrero   carlosabc81@gmail.com SuperSolidaria
  * @fecha 2009/05
  * @licencia GNU/GPL V2
  */


foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
	error_reporting(7); 
	$krdold = $krd;
 	session_start(); 
	if ($_SESSION['permPrioritario']<1){
		die("No tiene permisos para ingresar a este módulo");
	}
	$ruta_raiz = "./"; 	
	if(!$krd) $krd = $krdold;
	//include "$ruta_raiz/rec_session.php";	
 	error_reporting(7);

	if (!$nurad) $nurad= $rad;
	if($nurad)
	{
		$ent = substr($nurad,-1);
	}
    include_once("$ruta_raiz/include/db/ConnectionHandler.php");
	$db = new ConnectionHandler("$ruta_raiz");
	include_once "$ruta_raiz/include/tx/Historico.php";
	
?>
<html>
<head>
<title>Prioridad</title>
<link href="./estilos/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="./estilos/cogeinsas.css" rel="stylesheet" type="text/css">
<script>
function regresar(){   	
	document.TipoDocu.submit();
}
</script>
</head>
<body bgcolor="#FFFFFF">
<?

?>

<br>
<form method="post" action="prioridad.php?krd=<?=$krd?>&numRad=<?=$numRad?>" name="TipoDocu">
<table border=0 width=70% align="center" class="borde_tab" cellspacing="0">
	<tr align="center" class="titulos2 tdprincipal">
		<td height="15" class="titulos2">NIVEL DE PRIORIDAD DEL RADICADO No. <?=$numRad?></td>
		</tr>
</table> 
<table><tr><td></td></tr></table>
<table width="80%" border="0" cellspacing="1" cellpadding="0" align="center" class="borde_tab">
<tr height="55">
<td width="50%" class="titulos5" style="text-align: center;" >Prioritario</td>
<td width="50%" class=listado5 style="text-align: center;" >
<select name=nivelRad class=select>
<option value=0 <?=$nivelRad==0?'selected':''?>>No</option>
<option value=1 <?=$nivelRad==1?'selected':''?>>Si</option>
</select>
</td>
</tr>
</center><tr height="35">
<td class=listado5  align="center">
<center><input type="submit" class="btn btn-success" name=grbNivel value="Grabar Nivel">
</td>
<td class=listado5  align="center">
<input name="Cerrar" type="button" class="btn btn-danger" id="envia22" onClick="opener.regresar();window.close();"value="Cerrar"></center>
</td>
</tr>
</table>
<br>
<br>
</form>
</span>
<p>
<?
if($grbNivel and $numRad)
{
	//$db->conn->debug=true;
	$nivelRad=$nivelRad==1?'true':'false';
	$query = "UPDATE RADICADO SET prioritario=$nivelRad where radi_nume_radi=$numRad";
	$observa = $nivelRad=='true'?"Se asigna como prioritario":"Se quita prioridad";
	if($db->conn->Execute($query))
	{
		echo "<span class=leidos>El nivel de prioridad se actualiz&oacute; correctamente.";
		include_once "$ruta_raiz/include/tx/Historico.php";
		$Historico = new Historico($db);		  
  		$codiRegE = $numRad;
		$codusuario=$_SESSION["codusuario"];
		$dependencia=$_SESSION["dependencia"];
		$radiModi = $Historico->insertarHistorico(array($codiRegE), $dependencia, $codusuario, $dependencia, $codusuario, $observa, 88); 
	}else 
	{
		echo "<span class=titulosError> !No se pudo actualizar el nivel de prioridad!";
	}
}
?>
<?=$mensaje_err?>
</p>
</span>
</body>
</html>
