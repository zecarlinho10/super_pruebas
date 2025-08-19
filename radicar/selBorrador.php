<?php
session_start();

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

$krd = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$depe_codi_territorial = $_SESSION['depe_codi_territorial'];
$digitosDependencia  = $_SESSION["digitosDependencia"];
$usua_doc = $_SESSION["usua_doc"];
$codusuario = $_SESSION["codusuario"];
$tpNumRad = $_SESSION["tpNumRad"];
$tpPerRad = $_SESSION["tpPerRad"];
$tpDescRad = $_SESSION["tpDescRad"];
$tpDepeRad = $_SESSION["tpDepeRad"];

//$krdOld = $krd; 
//if(!$krd) $krd=$krdOsld;
$ruta_raiz = "..";
//if(!isset($_SESSION['dependencia'])) include "../rec_session.php";
//require_once("../radicar/$ruta_raiz/include/db/ConnectionHandler.php");
	include_once "$ruta_raiz/include/db/ConnectionHandler.php";
	$db = new ConnectionHandler($ruta_raiz);	 
	$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

error_reporting(7);
$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
//$db->conn->debug = true;
?>
<html>
<head>
<title>Radicacion Borradores</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="../estilos/orfeo.css" type="text/css">
<script >

function valMaxChars(maxchars)
{	document.FrmBuscar.observa.focus();
 	if(document.FrmBuscar.observa.value.length > maxchars)
 	{	/*  alert('Demasiados caracteres en el texto ! Por favor borre '+
    	(document.realizarTx.observa.value.length - maxchars)+ ' caracteres pues solo se permiten '+ maxchars);*/
 		alert('Demasiados caracteres en el texto, solo se permiten '+ maxchars);
 		setSel(maxchars,document.FrmBuscar.observa.value.length);
   	return false;
 	}
 	else	return true;
}

function okTx()
{
	numCaracteres = document.FrmBuscar.observa.value.length;
	if(numCaracteres>=15)
	{	//alert(document.realizarTx.usCodSelect.options.selected);
		if (valMaxChars(550))
			document.FrmBuscar.submit();
	}else
	{
		alert("Atención: El número mínimo de Caracteres en la Observacion es de 15. (Digitó :"+numCaracteres+")");
	}
}
</script>

</head>

<body>

<?php
if (!$Buscar) $verrad = "";
else {
  $longCorrecta = 4 + $digitosDependencia + 7;
	$verrad = $_POST["verrad"];
	$longNumero = strlen($verrad);

	if ($longNumero == $longCorrecta) {
		$isql = "SELECT BORR_RADICADO, BORR_BORRADO FROM SGD_BORR_BORRADOR WHERE BORR_NUME_BORR = $verrad ";
		$rs=$db->conn->query($isql);
		if (!$rs->EOF) {
				$radNum = $rs->fields["BORR_RADICADO"];
				if ($rs->fields["BORR_RADICADO"] != null) {
					echo "<center><b><span class='titulosError'> No puede radicar porque ya esta radicado con el numero $radNum</span></b></center>";
					return;
				}else
					if ($rs->fields["BORR_BORRADO"] == 1) {
						echo "<center><b><span class='titulosError'> No puede radicar porque esta borrado</span></b></center>";
						return;
					}

		}else {
				echo "<center><b><span class='titulosError'> No existe ese numero de borrador </span></b></center>";
				return;
		}
		$hdatos = session_name()."=".session_id()."&leido=$leido&nomcarpeta=$nomcarpeta&tipo_carp=$tipo_carp&carpeta=$carpeta&krd=$krd&verrad=$verrad&datoVer=$datoVer&fechah=fechah&menu_ver_tmp=";
		$ruta_raiz="..";
		?>			<script>
		    window.open("../nuevo_archivo_borra.php?&krd=<?=$krd?>&codusuario=<?=$codusuario?>&ordRad=SI&arreglo=<?=$verrad?>","Observaciones","height=500,width=750,scrollbars=yes,top=400,left=400");
			</script>   
		<?php
	}else {
			echo "<center><b><span class='titulosError'> Debe digitar los $longCorrecta d&iacute;gitos del n&uacute;mero de borrador </span></b></center>";
			return;
	}
}

?>
	<table border=0 width=100% class="borde_tab" cellspacing="5">
	<tr align="center" class="titulos5">
	<td height="15" class="titulos5">RADICACION DE BORRADORES </td>
</tr></Table>
<center></P>

  <form  action='selBorrador.php?<?=session_name()."=".session_id()."&krd=$krd&carpeta=8&nomcarpeta='Busquedas'&tipo_carp=0"?>' method="post" name="FrmBuscar" class=celdaGris  >
    <table width="80%" class='borde_tab' cellspacing='5'>
  <tr class='titulos2'> 
        <td width="25%" height="49">Numero Completo de Borrador</td>
        <td width="55%" class=listado2>
		<input type='text' name=verrad class=tex_area id=verrad value="<?=$verrad?>"  >
		<input type=hidden name=modificarRad Value="ModificarR" id=modificarRad> 
        <input type=submit name=Buscar Value="Buscar" class=botones_largo  > 
	 </td>
  </tr>
</table>
</form>
</center>
</body>
</html>
