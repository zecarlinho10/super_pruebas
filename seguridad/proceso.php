<?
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
	$ruta_raiz = ".."; 	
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
	//$encabezadol = "$PHP_SELF?".session_name()."=".session_id()."&dependencia=$dependencia&krd=$krd&nurad=$nurad&coddepe=$coddepe&codusua=$codusua&depende=$depende&ent=$ent&proceso=$proceso";	
	$encabezadol = "$PHP_SELF?".session_name()."=".session_id()."&opcionExp=$opcionExp&numeroExpediente=$numeroExpediente&dependencia=$dependencia&krd=$krd&nurad=$nurad&coddepe=$coddepe&codusua=$codusua&depende=$depende&ent=$ent&tdoc=$tdoc&codiTRDModi=$codiTRDModi&codiTRDEli=$codiTRDEli&codserie=$codserie&tsub=$tsub&ind_ProcAnex=$ind_ProcAnex&proceso=$proceso";
$dependencia=$_SESSION['dependencia'];
$codusuario=$_SESSION['codusuario'];
//$db->conn->debug=true;
	
?>
<html>
<head>
<title>Proceso Radicado</title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />   
<link rel='stylesheet' href='../estilos/bootstrap.min.css'> 
<script>
function regresar(){   	
	document.TipoDocu.submit();
}
</script><style type="text/css">
<!--
.style1 {font-size: 14px}
-->
</style>
</head>
<body>

<form method="post" action="proceso.php?krd=<?=$krd?>&numRad=<?=$numRad?>" name="TipoDocu">
<div style="align: center; box-shadow: 10px 10px 5px grey; width: 50%" class="container">  

<table style="background-color: #e6ecff; text-align:center;" class="table table-bordered table-striped"> 
	<tr>
		<td colspan="2"><p style="color: #cf4c4c; text-shadow: 2px 2px 8px #000000;"><b>PROCESO DEL RADICADO No. <?=$numRad?></b></p></td>
	</tr>
	<tr>
		<td>Proceso</td>
		<td>
			<select name="proceso" class="select">
				<option value=0>Seleccione un Proceso</option>
				<option value=1>PQR</option>
				<option value=2>IUIT</option>
				<option value=3>NO PQR</option>
			</select>
		</td>
	</tr>
	<tr>
		<td>
			<center><input type="submit" class="btn btn-success" name="grbNivel" value="Cambiar proceso">
		</td>
		<td>
			<input name="Cerrar" type="button" class="btn btn-danger" id="envia22" onClick="opener.regresar();window.close();"value="Cerrar">
		</td>
	</tr>
</table>
</form>
<p>
<?
if($grbNivel and $numRad)
{	
	$sql = "select 1 from sgd_rad_metadatos where radi_nume_radi = '".$numRad."'";
	if($db->conn->Execute($sql)){
		$sql = "update sgd_rad_metadatos
            set rad_meta_proceso = " . $proceso 
            . " where radi_nume_radi = '".$numRad."'";	
	}
	else{
		$sql = "insert into sgd_rad_metadatos (rad_meta_proceso, radi_nume_radi) values (".$proceso.",".$numRad.")";
	}
	
    
    $db->conn->Execute($sql);

    $sql = "update radicado
            set carp_codi = 0 , carp_per = 0
            where radi_nume_radi = '".$numRad."'";
    
    if($db->conn->Execute($sql))
	{
		echo "<span class=leidos>El proceso se actualiz&oacute; correctamente.";
		include_once "$ruta_raiz/include/tx/Historico.php";
		$codiRegH = "";
		$Historico = new Historico($db);		  
  		$codiRegE[0] = $numRad;
  		$observa = " Se modifican los datos del proceso";
		//echo "$codiRegE, $dependencia, $codusuario, $dependencia, $codusuario, $observa, 54"; 
		$radiModi = $Historico->insertarHistorico($codiRegE, $dependencia, $codusuario, $dependencia, $codusuario, $observa, 54); 
	}else 
	{
		echo "<span class=titulosError> !No se pudo actualizar el proceso!";
	}
/*
    $Historico->insertarHistorico(
            array( $radicado),
                $dependencia,
                $codusuario,
                $dependencia,
                $codusuario,
                " Se modifican los datos del proceso $name en la etapa $etapa",
                21
        );

*/	
}
?>
<?=$mensaje_err?>
</p>
</span>
</body>
</html>
