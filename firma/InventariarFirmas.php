<?php
/**
 * Programa invoca el applet que firma los documentos correspondientes a los radicados seleccionados
 * @author      Sixto Angel Pinzï¿½n
 * @version     1.0
 */

?>
<html>
<head>
<title>Inventario de Firmas</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="../estilos_totales.css">
</head>
<body>
<?php
session_start();
$ruta_raiz = "..";
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$krd            = $_SESSION["krd"];
$dependencia    = $_SESSION["dependencia"];
$usua_doc       = $_SESSION["usua_doc"];
$codusuario     = $_SESSION["codusuario"];
$usua_nomb_compl = $_SESSION["usua_nomb_compl"];

include_once "$ruta_raiz/class_control/Radicado.php";

if (!$dependencia || !$usua_doc )   
	include "../rec_session.php";
$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
$objRadicado = new Radicado($db);
//	echo "Procesando inventario de firmas, Espere...";
//Almacena la cantidad de radicados para inventariar
$array = explode(",", $radicados);
//$num = count($checkValue);
$num = count($array);
//Iterador 
$i=0;
//Almacena la cadena de radicados que ha de ser enviada al applet
//$radicados = "";
//Almacena la cadena de paths de los radicados que se han de firmar
while ($i < $num) { 
	//Almacena temporalmente la solicitud de firma
//	$record_id = key($checkValue); 
	$cantidadFirmas = 0;
	$nombrefirmantes = "";
	$record_id = $array[$i];   
	$objRadicado->radicado_codigo($record_id);
	$path = $objRadicado->getRadi_path();
	$pathFinal = $path;
//	echo "<br> linea 60 firmarDocumentos.php --> $pathFinal";
//	$radicado = strtolower(end(explode("/", $pathFinal)));	
	$radicado = $record_id;
		$rutaDelPDF = "../bodega" . $pathFinal ;
		$rutaDelXML = "../bodega" . $pathFinal . ".signed";   
		$comandoFirma = "java -jar ../signatureFiles/agent.jar -generarXML " . $rutaDelPDF;	
		$salida = shell_exec($comandoFirma);
		$fp1=fopen("$rutaDelXML",'r');
		$lineaDoc=fgets($fp1); 
		$xml = simplexml_load_string($lineaDoc);
		foreach ($xml->{'signer'} as $firma) {
				$cantidadFirmas = $cantidadFirmas + 1 ;
				$nombrefirmante = $firma->signerName;
				$nombrefirmantes .= $nombrefirmante . ", ";
				$fechfirma = $firma->signDate;
				$numFechaFirma = strtotime($fechfirma);
				$fechyHoraFirma = date("m/d/Y H:i:s",$numFechaFirma);
				//$usuadoc =	$rs->fields['USUA_DOC'];
				$isql = "SELECT SGD_FIRRAD_ID 
						FROM SGD_FIRRAD_FIRMARADS F, USUARIO U 
						WHERE F.RADI_NUME_RADI = $radicado AND F.usua_nomb_compl is null 
						AND U.USUA_NOMB_COMPL = '$nombrefirmante'
						AND F.USUA_DOC = U.USUA_DOC";
				$rsF=$db->query($isql);    
				while($rsF && !$rsF->EOF) {
						$firradId =	$rsF->fields['SGD_FIRRAD_ID'];
						$isql = "UPDATE SGD_FIRRAD_FIRMARADS set SGD_FIRRAD_FIRMA = '01', USUA_NOMB_COMPL = '$nombrefirmante', SGD_FIRRAD_FECHA =  to_date('$fechyHoraFirma','mm/dd/YYYY HH24:MI:SS') WHERE SGD_FIRRAD_ID = $firradId ";			
						$rs=$db->query($isql);			
						$rsF->MoveNext();
				}
				//echo "<br> $nombrefirmante </br>";
		}
		if ($codigo != 3) {
			echo "<br>Inventario de firmas del radicado : " . "<b>$radicado</b>" . ", Cantidad de firmas: " . "<b>$cantidadFirmas</b>";
			echo "<br>Firmantes : $nombrefirmantes ";		
		}

//	next($checkValue); 
	$i++;
}
		if ($codigo != 3) {
			echo "<p><center><b>Terminó el inventario de firmas de TODOS los radicados solicitados</b></center></p>";
		}
	if ($codigo == 2) {
?>

<BR> <center>
<input name="acepta" type="button"  class="botones" id="acepta"   value="Aceptar" onclick="opener.recargar();window.close();">
</center>
	<?php
	}
	?>
<!--
<APPLET  
CODEBASE="<?=$ruta_raiz?>/firma"
CODE=ap.Firma.class
archive=prueba.jar 
width=400 height=400>
<param 	name="radicados" value="<?=$radicados?>" />
<param 	name="usua_doc" value="<?=$usua_doc?>" />
<param 	name="paths" value="<?=$paths?>" />
<param 	name="servidor" value="<?=$servFirma?>" />
<param 	name="servweb" value="<?=$servWebOrfeo."/bodega/"?>" />
<param 	name="usuario" value="<?="java:".$usuario?>" />

</APPLET>
-->

</body>
</html>
