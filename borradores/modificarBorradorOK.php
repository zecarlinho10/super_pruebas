<?php
session_start();
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
define('ADODB_ASSOC_CASE', 1);
$krd         = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$lonRadicado =$_SESSION["lonRadicado"];
$ruta_raiz = "..";
$krdOld = $krd;
//session_start();
error_reporting(0);
$carpetaOld = $carpeta;
$tipoCarpOld = $tipo_carp;
if(!$tipoCarpOld) $tipoCarpOld= $tipo_carpt;
if(!$krd) $krd=$krdOld;
//if(!isset($_SESSION['dependencia']))	include "$ruta_raiz/rec_session.php";
$entrada = 0;
$modificaciones = 0;
$salida = 0;
if(!$fecha_busq) $fecha_busq=date("Y-m-d");
$tituloVentana = "Adjuntar Archivo";
$documentos = explode(",", $arreglo);  
$archivo = "$documentos[0]" . ".docx";  

?>
<html>
<head>
<title>Untitled Document</title>
<link rel="stylesheet" href="../estilos/orfeo.css">
<script language="JavaScript" src="<?=$ruta_raiz?>/js/formchek.js"></script>
<script language="javascript">
function escogio_archivo()
{
  var largo;
  var valor;
  archivo_up = document.getElementById('userfile').value;   //alert (archivo_up); 
  valor=0;
  largo = archivo_up.length - 3;
  extension = archivo_up.substr(archivo_up.length-3,3);
  
<?php

			$anexos_isql = $isql;
?>
document.getElementById('tipo_clase').value = valor;
if(document.getElementById('radicado_salida').checked==true &&  valor!=1 && valor!=14 && valor!=16)
{
    alert("Atenci\363n. Si el archivo no es DOCX, ODT o XML no podr\341 realizar combinaci\363n de correspondencia. \n\n otros archivos no facilitan su acceso");
}
}

function validarGenerico()
{
	archivo=document.getElementById('userfile').value;
	if (archivo=="")
	{
      <?php
	    if($tipo==0 and !$codigo){echo "alert('Por favor escoja un archivo'); return false;";}
	    else{echo "return true;";}
	  ?>
   }
 // alert('GENERICO SALE');

return true;
}
function validarAsunto()
{
	document.formulario.descr.value = trim(document.formulario.descr.value);
	asunto=trim(document.formulario.descr.value);
	if(asunto=="") {
		alert ("Escribir el asunto es OBLIGATORIO");
		return false;
	}
	numCaracteres = document.formulario.descr.value.length;
	if(numCaracteres>=6)
	{	
		if (!valMaxChars(450)) return false;
	}else
	{
		alert("Atención: El número de Caracteres mínimo en el asunto es de 6. (Digitó:"+numCaracteres+")");
		return false;
	}

return true;
}

function valMaxChars(maxchars)
{	document.formulario.descr.focus();
 	if(document.formulario.descr.value.length > maxchars)
 	{	alert('Demasiados caracteres en el texto, solo se permiten '+ maxchars);
 		setSel(maxchars,document.formulario.descr.value.length);
   	return false;
 	}
 	else	return true;
}

function solonumeros()
{	
	radP =  document.getElementById('radpadre').value;
	if(radP) {
		var1 =  parseInt(radP);
		if(var1 != radP) 		{
			alert("Atención!: El número de radicado padre debe contener sólo números.");
			return false;
		}else{
				numCaracteres = document.getElementById('radpadre').value.length;
				if(numCaracteres==<?php echo $lonRadicado;?>) { 
					ultimo = substr(radP,-1);
					if(ultimo != '2' && ultimo != '3' && ultimo != '5' && ultimo != '6') {
						alert("Atención!: \n En el campo Radicado padre, debe digitar un número de entrada, memo, resolución o auto");
					}
					else {
						return true;						
					}
				}else {
					alert("Atención!: Favor verificar la longitud del radicado padre");
				}
		}
	}else{
		return true;
	}
}

function actualizar(){
// alert('Etro act');
  //if(!validarGenerico())
//  	return;
  if(!validarAsunto())
  	return;
  if(!solonumeros())
   	return;
  document.formulario.submit();
// alert('Etro act fin');
}

</script>
</head>
<body>
<?php
    include "$ruta_raiz/config.php";
	include_once "$ruta_raiz/include/db/ConnectionHandler.php";
    $db = new ConnectionHandler("$ruta_raiz");
    if (!defined('ADODB_FETCH_ASSOC'))define('ADODB_FETCH_ASSOC',2);
    $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$nborrador = explode(".", $archivo);
	$isql = "select BORR_DESC_ANEX, BORR_ASUN_BORR, BORR_SOLO_LECT, BORR_DEPE_CREA, BORR_USUA_CREA
		,ANEX_RADI_NUME
		 from SGD_BORR_BORRADOR WHERE BORR_NUME_BORR = $nborrador[0]";
    $rsb=$db->query($isql);
	$descr = $rsb->fields["BORR_ASUN_BORR"];
	$ane = $rsb->fields["BORR_DESC_ANEX"];
	$sololectura = $rsb->fields["BORR_SOLO_LECT"];
	$depCrea = $rsb->fields["BORR_DEPE_CREA"];
	$usuCrea = $rsb->fields["BORR_USUA_CREA"];	
	$radpadre = $rsb->fields["ANEX_RADI_NUME"];	
	$ModificarArchivo = false;
	$modificarSoloLect = false;
	if($creador == $krd and $TodoVobo == "NO") {
		$ModificarArchivo = true; 
		$modificarSoloLect = true;
	}
	if($creador != $krd and $TodoVobo == "NO" and $sololectura == 0) $ModificarArchivo = true;
//	$db->conn->debug = true;
	$encabezado = "&krd=$krd&dep_sel=$dep_sel"; 
	$variables = "&krd=$krd&".session_name()."=".trim(session_id()) . "&archivo=$archivo&sololectura=$sololectura&ModificarArchivo=$ModificarArchivo" ;

?>

<form enctype="multipart/form-data" method="post" name="formulario" id="formulario" action='grabarArchivo.php?<?=$variables?>'>
<table width="60%"  border="1" align="center">
    <input type=hidden name=creador value=<?=$creador?>>
  	<tr bordercolor="#FFFFFF">
    <td colspan="2" class="titulos4">
	<center>
	<p><B><span class=etexto>MODIFICAR DOCUMENTO BORRADOR DE ORFEO</span></B> </p>
 </center>
	</td>
	</tr>

			<tr valign="top">
			<td  class="titulos5" width="15%" align="right" > <font color="" face="Arial, Helvetica, sans-serif" class="etextomenu">* Asunto
		</font></td>
			<td  valign="top" colspan="2" height="66" class="listado2"  >
				<textarea name="descr" cols="90" class="tex_area" rows="2" ><?php echo htmlspecialchars(stripcslashes($descr)); ?></textarea>
</td>
			</tr>
	
	<tr>
			<td  class="titulos5" width="25%" align="right"> <font color="" face="Arial, Helvetica, sans-serif" class="etextomenu">
			Descripcion de </font><font face="Arial, Helvetica, sans-serif" class="etextomenu">&nbsp;</font><font color="" face="Arial, Helvetica, sans-serif" class="etextomenu"> Anexos</font>
			</td>
			<td width="75%" class="listado5"><font color="" face="Arial, Helvetica, sans-serif">
			<input name="ane" id="ane" type="text" size="70" maxlength="100" class="tex_area" value="<?php echo htmlspecialchars(stripcslashes($ane));?>">
			</font>
	</tr>
	<tr>
		<td  class="titulos5" width="25%" align="right"> 
		<font color="" face="Arial, Helvetica, sans-serif" class="etextomenu">Radicado padre </font>
		</td>
		<td width="75%" class="listado5"><font color="" face="Arial, Helvetica, sans-serif">
			<input name="radpadre" id="radpadre" type="text" size="17" maxlength="15" class="tex_area" value="<?php echo htmlspecialchars(stripcslashes($radpadre));?>">
		</font></td>
	</tr>
	
	<?php if($modificarSoloLect) { ?>
		<tr align="left">
			<td class="titulos5">
			<input type="checkbox" name="sololect" <?php if ($sololectura == 1) echo 'checked' ?>>Solo lectura</td>
			<td  class="titulos5" width="25%" align="left"> 
			<font color="" face="Arial, Helvetica, sans-serif" class="etextomenu">Marque esta casilla para evitar que VoBos y firmantes modifiquen su archivo.  </font>
			</td>
		</tr>
	<?php }  ?>
	
	<tr align="center"  >
		<td colspan="2" >
		<p >
		<?php if($ModificarArchivo) { ?>
		<input name="userfile1" type="file" class="tex_area" onClick="escogio_archivo();" id="userfile" >
		<?php }  ?>
		<label>
		<input name="CARGAR" type="button" class="botones_largo" onClick="actualizar();" value="ACTUALIZAR <?=$codigo?>">
		</label> 
		<a href='../cuerpoBorrador.php?<?=session_name()."=".session_id()."&$encabezado"?>'>
		<input name="CANCELAR" type="button" class="botones" onClick="window.close();" value="CANCELAR"></a>
		</p>
		</td>
	</tr>
</table>
</form>
</body>
</html>

