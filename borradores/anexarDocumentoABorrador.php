<?php
session_start();
$ruta_raiz = "..";
$krdOld = $krd;    
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
define('ADODB_ASSOC_CASE', 1);
$krd         = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$ane    = $_SESSION["ane"];
if($_GET["arreglo"])            $arreglo            = $_GET["arreglo"];
$documentos    = $_SESSION["documentos"];
$archivo    = $_SESSION["archivo"];
error_reporting(7);

$entrada = 0;
$modificaciones = 0;
$salida = 0;
if(!$fecha_busq) $fecha_busq=date("Y-m-d");
$tituloVentana = "Adjuntar Archivo";
$documentos = explode(",", $arreglo);
$archivo = "$documentos[0]";  

?>
<html>
<head>
<title>Anexar archivo</title>
<?php include_once "../htmlheader.inc.php"; ?>
<link rel="stylesheet" href="../estilos/orfeo.css">
<script language="JavaScript" src="<?=$ruta_raiz?>/js/formchek.js"></script>
<script language="javascript">

function valMaxChars(maxchars)  {
  document.formulario.ane.focus();
 	if(document.formulario.ane.value.length > maxchars)  {
    alert('Demasiados caracteres en el texto, solo se permiten '+ maxchars);
 		setSel(maxchars,document.formulario.ane.value.length);
   	return false;
 	}
 	else	return true;
}

function validarAsunto()  {
	document.formulario.ane.value = trim(document.formulario.ane.value);
	asunto=trim(document.formulario.ane.value);
	if(asunto=="") {
		alert ("Escribir la Descripción del anexo es OBLIGATORIO");
		return false;
	}
	numCaracteres = document.formulario.ane.value.length;
	if(numCaracteres>=6)  {
		if (!valMaxChars(450)) return false;
	}else  {
		alert("Atencion: El numero de Caracteres minimo en la descripcion es de 6. (Digito&oacuote;:"+numCaracteres+")");
		return false;
	}
  return true;
}

function validarGenerico()  {
	archivo=document.getElementById('userfile').value;
	if (archivo=="")  {
    <?php
	  if($tipo==0 and !$codigo)  {
      echo "alert('Por favor escoja un archivo'); return false;";
    }
    else  {
      echo "return true;";
    }
	  ?>
  }
  return true;
}

function actualizar()  {
  if(!validarGenerico())
  	return false;
  if(!validarAsunto())
  	return false;	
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
	$encabezado = "&krd=$krd&dep_sel=$dep_sel"; 
	$variables = "&krd=$krd&".session_name()."=".trim(session_id()) . "&archivo=$archivo&tipo=$tipo&ane=$ane";

?>

<form enctype="multipart/form-data" method="post" name="formulario" id="formulario" action='grabarAnexo.php?<?=$variables?>'>
  <TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
    <div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">
      <header><h2>ANEXAR DOCUMENTO AL BORRADOR NRO <?= $archivo?></h2></header>
    </div>
	
    <tr>
			<td width="25%" align="right"> 
        <b>* Descripcion del Anexo : </b>
			</td>
			<td width="75%" class="listado5">
        <input name="ane" id="ane" type="text" size="100" maxlength="500"   class="tex_area" value="<?=$ane?>">
			</td>
    </tr>
		<tr align="center"  >
			<td  align="right">
        <b>* Seleccionar Archivo : </b>
			</td>
			<td  align="left">
        <input name="userfile1" type="file" class="tex_area" id="userfile" align="left" >
			</td>
		</tr>
		
		<tr align="center"  >
				<td colspan="2" >
          <input name="CARGAR" type="button" class="btn btn-success"  onClick="actualizar();" value="GRABAR <?=$codigo?>">
        
          <a href='../cuerpoBorrador.php?<?=session_name()."=".session_id()."&$encabezado"?>'>
          <input name="CANCELAR" type="button" class="btn btn-primary" onClick="window.close();" value="CANCELAR"></a>
        </td>
    </tr>
  </table>
</form>
</body>
</html>

