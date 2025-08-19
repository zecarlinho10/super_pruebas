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
	include_once ("$ruta_raiz/class_control/TipoDocumental.php");
	include_once "$ruta_raiz/include/tx/Expediente.php";
	$trd = new TipoDocumental($db);
	$encabezadol = "$PHP_SELF?".session_name()."=".session_id()."&opcionExp=$opcionExp&numeroExpediente=$numeroExpediente&dependencia=$dependencia&krd=$krd&nurad=$nurad&coddepe=$coddepe&codusua=$codusua&depende=$depende&ent=$ent&tdoc=$tdoc&codiTRDModi=$codiTRDModi&codiTRDEli=$codiTRDEli&codserie=$codserie&tsub=$tsub&ind_ProcAnex=$ind_ProcAnex";	
$dependencia=$_SESSION['dependencia'];
$codusuario=$_SESSION['codusuario'];
//$db->conn->debug=true;
	
?>
<html>
<head>
<title>Tipificar Expediente</title>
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

<form method="post" action="radicado.php?krd=<?=$krd?>&numRad=<?=$numRad?>" name="TipoDocu">
<div style="align: center; box-shadow: 10px 10px 5px grey; width: 50%" class="container">  

<?
  /*
  * Adicion nuevo Registro
  */
  //if ($tdoc !=0 && $tsub !=0 && $codserie !=0 && $varInser == "Aceptar"  )
  if ($Actualizar && $tsub !=0 && $codserie !=0 )
  {
  	if(!$digCheck)
	{
		$digCheck = "E";
	}
  	$codiSRD = $codserie;
	$codiSBRD = $tsub;
	$trdExp = substr("00".$codiSRD,-2) . substr("00".$codiSBRD,-2);
	$expediente = new Expediente($db);
	if(!$expManual)
	{
		$secExp = $expediente->secExpediente($dependencia,$codiSRD,$codiSBRD,$anoExp);
	}else
	{
		$secExp = $consecutivoExp;
	}
	$consecutivoExp = substr("00000".$secExp,-5);
	$numeroExpediente = $anoExp . $dependencia . $trdExp . $consecutivoExp . $digCheck;


	/**  Procedimiento que Crea el Numero de  Expediente
	  *  @param $numeroExpediente String  Numero Tentativo del expediente, Hya que recordar que en la creacion busca la ultima secuencia creada.
	  *  @param $nurad  Numeric Numero de radicado que se insertara en un expediente.
	  */
		$numeroExpedienteE = $expediente->crearExpediente( $numeroExpediente,$nurad,$dependencia,$codusuario,$usua_doc,$usuaDocExp,$codiSRD,$codiSBRD,'false',$fechaExp );
		if($numeroExpedienteE==0)
		{
			echo "<CENTER><table class=borde_tab><tr><td class=titulosError>EL EXPEDIENTE QUE INTENTO CREAR YA EXISTE.</td></tr></table>";
		}else
		{
			/**  Procedimiento que Inserta el Radicado en el Expediente
			  *  @param $insercionExp Numeric  Devuelve 1 si inserto el expediente correctamente 0 si Fallo.
				*
			  */
			$insercionExp = $expediente->insertar_expediente( $numeroExpediente,$nurad,$dependencia,$codusuario,$usua_doc);
		}
			$codiTRDS = $codiTRD;
			$i++;
    $TRD = $codiTRD;
			$observa = "*TRD*".$codserie."/".$codiSBRD." (Creacion de Expediente.)";
			include_once "$ruta_raiz/include/tx/Historico.php";
			$radicados[] = $nurad;
			$tipoTx = 51;
			$Historico = new Historico($db);
			$Historico->insertarHistoricoExp($numeroExpediente,$radicados, $dependencia,$codusuario, $observa, $tipoTx,0);
  }
	?>
<table style="background-color: #e6ecff; text-align:center;" class="table table-bordered table-striped"> 
	<tr>
		<td colspan="2"><p style="color: #cf4c4c; text-shadow: 2px 2px 8px #000000;"><b>NIVEL DE SEGURIDAD DEL RADICADO No. <?=$numRad?></b></p></td>
	</tr>
	<tr>
		<td>Nivel</td>
		<td>
			<select name=nivelRad class=select>
			<?
			if($nivelRad==0)  $datoss = " selected "; else $datoss = ""; 
			?>
			<option value=0 <?=$datoss?>>P&uacute;blico</option>
			<?
			/*if($nivelRad==2)  $datoss = " selected "; else $datoss = ""; 
			?>
			<option value=2 <?=$datoss?>>Restringido a Acceso CCD y propietario</option>
			<?
			 */if($nivelRad==1)  $datoss = " selected "; else $datoss = ""; 
			?>
			<option value=1 <?=$datoss?>>Confidencial: Solo propietario.</option>
			<option value=3 <?=$datoss?>>Reservado</option>
			</select>
		</td>
	</tr>
	<tr>
		<td colspan=2><center>Si selecciona Confidencial, El acceso al documento y a su informaci&oacute;n se restringe seg&uacute;n reglas del negocio.</center></td>
	</tr>
	<tr>
		<td>
			<center><input type="submit" class="btn btn-success" name=grbNivel value="Grabar Nivel">
		</td>
		<td>
			<input name="Cerrar" type="button" class="btn btn-danger" id="envia22" onClick="opener.regresar();window.close();"value="Cerrar"></center>
		</td>
	</tr>
	<tr>
		<td class="titulos5" colspan="2" ><center>&nbsp;<?=$descTipoExpediente?> - <?=$expDesc?></center></td>
	</tr>
</table>
</form>
<p>
<?
if($grbNivel and $numRad)
{
		$query = "UPDATE RADICADO SET SGD_SPUB_CODIGO=$nivelRad where radi_nume_radi=$numRad";
	if($nivelRad==0){
		$observa = "Radicado Publico";
	}
	elseif ($nivelRad == 1) 
	{
		$observa = "Privado solo jefe y Ususarios Actuales de Radicados.";
	}
	elseif ($nivelRad == 2) 
	{
		$observa = "Privado dependencia (Solo usuarios Dependencias).";
	}
	elseif ($nivelRad == 3) 
	{
		$observa = "Reservado";
	}

	if($db->conn->Execute($query))
	{
		echo "<span class=leidos>El nivel de seguridad se actualiz&oacute; correctamente.";
		include_once "$ruta_raiz/include/tx/Historico.php";
		$codiRegH = "";
		$Historico = new Historico($db);		  
  		$codiRegE[0] = $numRad;
		//echo "$codiRegE, $dependencia, $codusuario, $dependencia, $codusuario, $observa, 54"; 
		$radiModi = $Historico->insertarHistorico($codiRegE, $dependencia, $codusuario, $dependencia, $codusuario, $observa, 54); 
	}else 
	{
		echo "<span class=titulosError> !No se pudo actualizar el nivel de seguridad!";
	}
}
?>
<?=$mensaje_err?>
</p>
</span>
</body>
</html>
