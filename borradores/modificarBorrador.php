<?php
session_start();
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
define('ADODB_ASSOC_CASE', 1);
$krd         = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$lonRadicado =$_SESSION["lonRadicado"];
$usua_doc = $_SESSION["usua_doc"];
$ruta_raiz = "..";
error_reporting(0);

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
<title>Modificar Borrador</title>
<?php include_once "../htmlheader.inc.php"; ?>
<link rel="stylesheet" href="../estilos/orfeo.css">
<script language="JavaScript" src="<?=$ruta_raiz?>/js/formchek.js"></script>
<script language="javascript">

function tipoArchivo(){
	archivo_up = document.getElementById('userfile').value;
	if (!archivo_up=="") {
		var extension = archivo_up.split('.');
		var vextens = extension[1] = extension[1].toUpperCase();
		if(vextens!='DOCX')
		{
			alert("Atenci\363n. Si el archivo no es DOCX no podr\341 realizar combinaci\363n de correspondencia. \n\n otros archivos no facilitan su acceso");
			return false;
		}
	}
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
		alert("Atenci\u00F3n: El n\u00FAmero de Caracteres m\u00EDnimo en el asunto es de 6. (Digit\u00F3:"+numCaracteres+")");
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
			alert("Atenci\u00F3n! \n\n El n\u00FAmero de radicado padre debe contener s\u00F3lo n\u00FAmeros.");
			return false;
		}else{
				numCaracteres = document.getElementById('radpadre').value.length;
				if(numCaracteres==<?php echo $lonRadicado;?>) { 
					ultimo = radP.substr(radP.length - 1);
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
  if(!validarAsunto())
  	return;
  if(!solonumeros())
   	return;
 // if(!tipoArchivo())
//   	return;
  document.formulario.submit();
}

</script>
</head>
<body>
<?php
	include_once "$ruta_raiz/include/db/ConnectionHandler.php";  
    $db = new ConnectionHandler("$ruta_raiz");
    if (!defined('ADODB_FETCH_ASSOC'))define('ADODB_FETCH_ASSOC',2);
    $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
//	$db->conn->debug = true;    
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
	if(!$sololect) if ($sololectura==1) $sololect = "on";
	$ModificarArchivo = false;
	$modificarSoloLect = false;
	if($creador == $krd and $TodoVobo == "NO") {
		$ModificarArchivo = true; 
		$modificarSoloLect = true;
	}
	if($creador != $krd and $TodoVobo == "NO" and $sololectura == 0) $ModificarArchivo = true;

	$encabezado = "&krd=$krd&dep_sel=$dep_sel"; 
	$variables = "&krd=$krd&".session_name()."=".trim(session_id()) . "&archivo=$archivo&sololectura=$sololectura&ModificarArchivo=$ModificarArchivo" ;

?>

<form enctype="multipart/form-data" method="post" name="formulario" id="formulario" action='grabarArchivo.php?<?=$variables?>'>
  
  <TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
	<input type=hidden name=creador value=<?=$creador?>>
		<div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">
      <header><h2>MODIFICACION DOCUMENTO BORRADOR NRO <?=$arreglo?></h2></header>
    </div>
	
		<tr valign="top">
			<td width="15%" align="right" >
        <b> * Asunto : </b>
      </td>
      <td  valign="top" colspan="2" height="66" >
        <textarea name="descr" cols="90" class="tex_area" rows="2" ><?php echo htmlspecialchars(stripcslashes($descr)); ?></textarea>
      </td>
		</tr>

    <tr>
			<td   width="25%" align="right"> 
        <b>Descripcion de Anexos : </b>
			</td>
			<td width="75%" >
        <input name="ane" id="ane" type="text" size="70" maxlength="100" class="tex_area" value="<?php echo htmlspecialchars(stripcslashes($ane));?>">
			</td>
	</tr>
	<tr>
		<td   width="25%" align="right"> 
		<b>Radicado padre : </b>
		</td>
		<td width="75%" class="listado5"><font color="" face="Arial, Helvetica, sans-serif">
			<input name="radpadre" id="radpadre" type="text" size="17" maxlength="15" class="tex_area" value="<?php echo htmlspecialchars(stripcslashes($radpadre));?>">
		</font></td>
	</tr>
	
	<?php 
	if(!$modificarSoloLect) {$inEsta = "disabled readonly";}
	else {$inEsta = "";}
	if($modificarSoloLect) { ?>
		<tr align="left">
			<td >
			<input <?=$inEsta?> type="checkbox" name="sololect" <?php if ($sololectura == 1) echo 'checked' ?>><b>Archivo de s&oacute;lo lectura : </b></td>
			<td   width="25%" align="left"> 
			<font color="" face="Arial, Helvetica, sans-serif" class="etextomenu">Marque esta casilla para evitar que VoBos y firmantes modifiquen su archivo.  </font>
			</td>
		</tr>
	<?php }  ?>
	
		<p >
		<?php 
		// if($ModificarArchivo) {
			if(true) { ?>
		
				<tr align="center"  >
			<td  align="right">
        <b>Seleccionar Archivo : </b>
			</td>
			<td  align="left">
        <input name="userfile1" type="file" class="tex_area" id="userfile" align="left" >
			</td>
		</tr>
		<?php 
		}else {
		}
		?>
		
	<tr align="center"  >
		<td colspan="2" >
		<label>
		<input name="CARGAR" type="button" class="btn btn-success" onClick="actualizar();" value="ACTUALIZAR <?=$codigo?>">
		</label> 
		<a href='../cuerpoBorrador.php?<?=session_name()."=".session_id()."&$encabezado"?>'>
		<input name="CANCELAR" type="button" class="btn btn-primary" onClick="window.close();" value="CANCELAR"></a>
		</p>
		</td>
	</tr>
</table>
</form>
</body>
</html>

