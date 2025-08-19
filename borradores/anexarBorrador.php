<?php
session_start();
$ruta_raiz = "..";

error_reporting(0);
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$dependencia = $_SESSION["dependencia"];
$codusuario = $_SESSION["codusuario"];
$tpNumRad = $_SESSION["tpNumRad"];
$tpDescRad   = $_SESSION["tpDescRad"];
$lonRadicado =$_SESSION["lonRadicado"];
//$is_edit = trim($_GET['tpradic']);
$is_edit = 1;

$entrada = 0;
$modificaciones = 0;
$salida = 0;
if(!$fecha_busq) $fecha_busq=date("Y-m-d");
$tituloVentana = "Adjuntar Archivo";
$descr = "";
if ($VERIFPADRE) {
	if (strlen(trim($radpadre)) == $lonRadicado) {
		$isql = "SELECT r.radi_nume_radi, r.ra_asun, d.SGD_DIR_NOMREMDES
			from radicado r, SGD_DIR_DRECCIONES d
			WHERE r.radi_nume_radi = $radpadre
			AND r.radi_nume_radi = d.radi_nume_radi
			AND r.SGD_DIR_TIPO= 1";
		$rsEnvio = $db->query($isql);
		if (!$rsEnvio->EOF) {
			$radicado = $rsEnvio->fields["RADI_NUME_RADI"];
			if (strlen($radicado) == $lonRadicado) {
				echo "encontrado";
			}else {
				echo "Radicado padre " . $radpadre . " no existe, verifique la informaci�n.";
				return;
			}
		}else {
			echo "Radicado padre " . $radpadre . " no existe, verifique la informaci�n.";
			return;
		}
	}else {
		?>  <script>
		alert("Debe digitar los <?$lonRadicado?> d�gitos del radicado padre.");
		</script>
		<?php
		echo "<font color=red>Debe digitar los $lonRadicado d�gitos del radicado padre.</font>";
	}
}

?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Nuevo Borrador</title>
<?php include_once "../htmlheader.inc.php"; ?>
<link rel="stylesheet" href="../estilos/orfeo.css">
<script language="JavaScript" src="<?=$ruta_raiz?>/js/formchek.js"></script>
<script language="javascript">

	function recuperar_borrador()  {
		let archivo=document.getElementById('borr_recuperar').value;

		console.log(archivo);

		$.ajax({
                    type: "GET",
                    url: "../borradores/recuperarBorrador.php?radicado="+archivo,
                    dataType: "json",
                    
                    success: function(data){
						
						if (data!=null) {
							console.log(data);
							document.getElementById("recuperado").style.display = 'block';
							document.getElementById("recuperado_error").style.display = 'none';
							
						}else{
							console.log("error");
							document.getElementById("recuperado").style.display = 'none';
							document.getElementById("recuperado_error").style.display = 'block';
							
						}
						
                    }
                });

		return true;
	}

	function validarGenerico()  {
		archivo=document.getElementById('userfile').value;
		if (archivo=="")
		{
		  <?php
			if($tipo==0 and !$codigo){echo "alert('Por favor escoja un archivo'); return false;";}
			else{echo "return true;";}
		  ?>
	   }
		return true;
	}

	function validarTipoRadicado()
	{
		if(document.formulario.tpradic.value == "null") {
			alert ("Seleccionar el tipo de radicacion es OBLIGATORIO");
			return false;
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
			alert("Atencion: El número de Caracteres m�nimo en el asunto es de 6. (Digit�:"+numCaracteres+")");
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
					if(numCaracteres== <?php echo $lonRadicado;?>) { 
            return true;
					/*	ultimo = substr(radP,-1);
						if(ultimo != '2' && ultimo != '3' && ultimo != '5' && ultimo != '6') {
							alert("Atenci\u00F3n!: \n En el campo Radicado padre, debe digitar un n�mero de entrada, memorando o resoluci�n �nicamente");
						}
						else {
							return true;
						} */
					}else {
						alert("Atención!: Favor verificar la longitud del radicado padre");
					}
			}
		}else{
			return true;
		}
	}

	function actualizar(){
	  if(!validarGenerico())
		return;
	  if(!validarTipoRadicado())
		return;
	  if(!validarAsunto())
		return;
	  if(!solonumeros())
		return;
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
	$db->conn->debug = false;
	$encabezado = "&krd=$krd&dep_sel=$dep_sel&descr=$descr";
	$variables = "&krd=$krd&".session_name()."=".trim(session_id())."&descr=$descr"."&dependencia=$dependencia"."&codusuario=$codusuario";

if (!$lectura) $lectura = 0;

?>

	<form enctype="multipart/form-data" method="post" name="formulario" id="formulario" action='cargarArchivo.php?<?=$variables?>'>
		<table border=1 width=60% align="center" class="table table-bordered table-hover dataTable no-footer smart-form">

	<div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">
	<header><center><h2>NUEVO BORRADOR</h2></center></header>
	</div>
			<tr>
      <?php
      $comboRadOps="";
      $comboRad="<select onchange='valTpRadiF()' name='tpradic' class='tex_area' >";
      $comboRadSelecc = "<option selected value='null'>- Tipos de Radicacion -</option>";
      $sel = $sel1 = $sel2 = $sel3 ="";
/*
		$valueTp = 1;
		$valueDesc = "Salida";
		$comboRadOps =$comboRadOps . "<option value='".$valueTp."' $sel1>".$valueDesc."</option>";
		$valueTp = 3;
		$valueDesc = "Memorando";
		$comboRadOps =$comboRadOps . "<option value='".$valueTp."' $sel3>".$valueDesc."</option>";
		$valueTp = 5;
		$valueDesc = "Resolucion";
		$comboRadOps =$comboRadOps . "<option value='".$valueTp."' $sel5>".$valueDesc."</option>";
		$valueTp = 6;
		$valueDesc = "Auto";
		$comboRadOps =$comboRadOps . "<option value='".$valueTp."' $sel6>".$valueDesc."</option>";
*/
		  foreach ($tpNumRad as $key => $valueTp){
        if($valueTp != 9 and $valueTp != 2){
          $valueDesc = $tpDescRad[$key];
          $comboRadOps =$comboRadOps . "<option value='".$valueTp."' $sel>".$valueDesc."</option>";
        }
      }
      $comboRad = $comboRad.$comboRadSelecc.$comboRadOps."</select>";
      ?>
      <td  width="15%" align="right" ><b>
      * Tipo de Radicacion :</b>
      </td>
      <td class="titulos5"><?=$comboRad?> </td>
		</tr>

		<tr>
			<td   width="15%" align="right" ><b> * Asunto : </b></td>
			<td  valign="top" colspan="2" height="66" class="listado2"  >
				<textarea name="descr" cols="90" class="tex_area" maxlength="500" rows="2" ><?php echo htmlspecialchars(stripcslashes($descr)); ?></textarea>
      </td>
    </tr>

		<tr>
			<td  width="25%" align="right">
			<b>Descripcion de  Anexos : </b>
			</td>
			<td width="75%" class="listado5"><font color="" face="Arial, Helvetica, sans-serif">
			<input name="ane" id="ane" type="text" size="70" maxlength="100" class="tex_area" value="<?php echo htmlspecialchars(stripcslashes($ane));?>">
			</font>
	</tr>

	<tr>
		<td  class="titulos5" width="25%" align="right">
		<b>Radicado padre :</b>
		</td>
		<td width="75%" class="listado5"><font color="" face="Arial, Helvetica, sans-serif">
			<input name="radpadre" id="radpadre" type="text" size="17" maxlength="<?$lonRadicado?>" class="tex_area" value="<?php echo htmlspecialchars(stripcslashes($radpadre));?>">
		</font></td>
	</tr>
		<tr >
				<td class="titulos5" align="right">
                   <b>Archivo de s&oacute;lo lectura : </b></td>
					<td  class="titulos5" width="25%" align="left"> <input type="checkbox" name="sololect" >
		<font color="" face="Arial, Helvetica, sans-serif" class="etextomenu">Marque &eacute;sta casilla para evitar que otro usuario modifique su archivo. S&oacute;lo usted podr&aacute; modificarlo.</font>
		</td>
    </tr>

		<tr align="center"  >
			<td  align="right">
                   <b>* Seleccionar Archivo : </b>
			</td>
			<td  align="left">
                   <b> </b>
				<input name="userfile1" type="file" class="tex_area" id="userfile" align="left" >
			</td>
		</tr>
		<tr>
			<td colspan="2" align=center>
				<label>
				<input name="CARGAR" type="button" class="btn btn-success" onClick="actualizar();" value="CARGAR <?=$codigo?>">
        </label>
				<a href='../cuerpoBorrador.php?<?=session_name()."=".session_id()."&$encabezado"?>'>
				<input name="CANCELAR" type="button" class="btn btn-primary" onClick="../cuerpoBorrador.php" value="CANCELAR"></a>
			</td>
    </tr>
  </table>

</form>
<table><tr><td>
Se&ntilde;or usuario:
<p>
<b>Descargue las plantillas actualizadas del sistema, </b>
en el men&uacute Opciones - Plantillas. </p>


<p>Para poder <strong>Firmar</strong>, es necesario que 
<span style="color: #ff0000;"><strong>NO BORRE</strong></span>
la Tabla de Firmantes puesta al final de la plantilla.</p>

<p>
Para aprovechar la ventaja de los <b>campos de combinaci&oacuten, no los modifique,
no los borre, no le escriba cosas al lado,</b> el campo toma los datos ya grabados en sistema
y los reemplaza en el pdf final que ser&aacute firmado digitalmente. </p>
</td></tr></table>


<?php 

// var_dump($_SESSION["PERM_RECUPERAR_BORRADOR"]);
$permiso_borrar = $_SESSION["PERM_RECUPERAR_BORRADOR"];




if($permiso_borrar == "1"){



?>
<div align="center" name="recuperado" type="text" class="tex_area"  style="display:none;" id="recuperado">
	Recuperado
</div>
<div align="center" name="recuperado_error" type="text" class="tex_area"  style="display:none;" id="recuperado_error">
	Error Activando el borrador
</div>

<div id="tr_anexos"  align="center">
	<b> Recuperar Borrador: </b>
	<input name="borr_recuperar" type="text" class="tex_area" id="borr_recuperar" align="left" >
	<button type="button" class="btn btn-success" onClick="recuperar_borrador()">RECUPERAR</button>   
	 
	 <!-- <label id="recuperado"></label> -->
	 
	 
</div>

	
<?php
}
?>


</body>
</html>
