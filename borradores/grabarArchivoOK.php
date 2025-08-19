<?php
session_start();
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$digitosDependencia  = $_SESSION["digitosDependencia"];
define('ADODB_ASSOC_CASE', 1);
$ruta_raiz = ".."; 
$krd         = $_SESSION["krd"];
//if(!isset($_SESSION['dependencia']))	include "$ruta_raiz/rec_session.php";
$dependencia = $_SESSION["dependencia"];
$ruta_raiz = "..";
echo "$creador";
//	include "../config.php"; 
	include_once "$ruta_raiz/include/db/ConnectionHandler.php";
    $db = new ConnectionHandler("$ruta_raiz");
    if (!defined('ADODB_FETCH_ASSOC'))define('ADODB_FETCH_ASSOC',2);
    $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	

if (strlen($radpadre) == 15) {
	$isql = "SELECT r.radi_nume_radi, r.ra_asun, d.SGD_DIR_NOMREMDES
		from radicado r, SGD_DIR_DRECCIONES d
		WHERE r.radi_nume_radi = $radpadre
		AND r.radi_nume_radi = d.radi_nume_radi
		AND d.SGD_DIR_TIPO= 1";
	$rsEnvio = $db->query($isql);
	if (!$rsEnvio->EOF) {	
		$radicado = $rsEnvio->fields["RADI_NUME_RADI"];
		if (strlen($radicado) == 15) {
			//echo "encontrado";
		}else {
			echo "<font color=red>Radicado padre " . $radpadre . " no existe, verifique la información. No se modifica borrador.</font>";
			return;
		}
	}else {
		echo "<font color=red>Radicado padre " . $radpadre . " no existe, verifique la información. No se modifica borrador.</font>";
		return;
	}
}


   if (isset($_POST['sololect'])) 
   $sololec = 1;
   else
   $sololec = 0;
   
if(!$radpadre)  $radpadre = 'null';
	$nborrador = explode(".", $archivo);
	if($creador==$krd){
    $isql = "UPDATE SGD_BORR_BORRADOR SET BORR_DESC_ANEX = '$ane', BORR_ASUN_BORR = '$descr', BORR_SOLO_LECT = $sololec 
      ,ANEX_RADI_NUME = $radpadre
    WHERE BORR_NUME_BORR = $nborrador[0]";
  }else{
    $isql = "UPDATE SGD_BORR_BORRADOR SET BORR_DESC_ANEX = '$ane', BORR_ASUN_BORR = '$descr' 
        ,ANEX_RADI_NUME = $radpadre
      WHERE BORR_NUME_BORR = $nborrador[0]";
  }
  $resultado= $db->query($isql);
	if($resultado) echo "Campos Grabados";
	else echo "No se grabaron cambios";

if($_FILES['userfile1']['tmp_name']) {
	$archivoconversion = $archivo;  
  $coddepe=ltrim(substr(trim($archivo),4,$digitosDependencia),"0");
  $directorio="../bodega/".substr(trim($archivo),0,4)."/".$coddepe."/docs/";
//	$directorio="../bodega/".substr(trim($archivo),0,4)."/".substr(trim($archivo),4,3)."/docs/";
	//	$bien2=move_uploaded_file($userfile1,$directorio.trim(strtolower($archivoconversion)));
	$bien2=move_uploaded_file($_FILES['userfile1']['tmp_name'],$directorio.trim(strtolower($archivoconversion)));
	if ($bien2)	//Si intent? anexar archivo y Subio correctamente
	{	$resp1="OK"; 

	}
	else
	{	$resp1="ERROR";

	}
	//			echo "$resp1";
	?>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<link rel="stylesheet" href="../estilos/orfeo.css">

	<FORM name=formCarga action='../cuerpoBorrador.php?krd=<?=$krd?>&<?=session_name()."=".trim(session_id()).$encabezado?>' method=post>
	<TABLE width="42%" align="center" cellspacing="0" cellpadding="0" border="1" >
	<tr class="tablas"> <TD align="right" class="titulos5">
	<?php		
	if ($resp1=="OK") {
	?>
		<center>
		  <p>El archivo <?php echo "$archivo";?> se carg&oacute; correctamente. </p>
		  <p> <input class="botones" type=button name=Cerrar id=Cerrar Value=Cerrar onClick="window.opener.document.form1.submit();window.close();"> </p>
		</center>
	<?php
		$isql = "UPDATE SGD_FIRM_FIRMANTES SET ESTADO_VOBO = 0
		WHERE ANEX_CODIGO = $nborrador[0]";
	    $db->query($isql);
		$isqlR="SELECT HREV_ID FROM SGD_HREV_HISTREVISIONES ORDER BY HREV_ID DESC";
		$rs=$db->conn->query($isqlR);
		if($rs) $secuenHrev =  $rs->fields["HREV_ID"] + 1; else $secuenHrev = 1;
		$isqlR="INSERT INTO SGD_HREV_HISTREVISIONES VALUES($secuenHrev,$nborrador[0],".$_SESSION['usua_doc'].",3,'',SYSDATE)";
		$db->conn->query($isqlR);
		include "./correoSolRevPorModif.php";
	}  else {
	?>
		<center>
		  <p>El archivo no se carg&oacute;. </p>
		  <p>Revise que el archivo no tenga problemas y vuelva a intentar anexar. 
           <input class="botones" type=button name=Cerrar id=Cerrar Value=Cerrar onClick="window.opener.document.form1.submit();window.close();">
		        </p>
		</center>
	<?php
	}
	?>
	</td> </tr>
 	</table>
	</FORM>
	<?php
} else 	{ ?>
	<script>
	window.opener.document.form1.submit();window.close();
	</script>
	<?php }
	
