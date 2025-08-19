<?php
	$ruta_raiz = "..";
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$krd            = $_SESSION["krd"];
$dependencia    = $_SESSION["dependencia"];
$usua_doc       = $_SESSION["usua_doc"];
$codusuario     = $_SESSION["codusuario"];	
$archivo1 = "./REVISION Y VISTO BUENO DE BORRADORES PASOS.docx" ."?time=".time();
$archivo2 = "./Vista Previa en Pdf Del Borrador Combinado.docx" ."?time=".time();
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Ayuda Borradores</title>
</head>

<body>


  <table width="100%" align="center" border="0" cellpadding="0" cellspacing="5" class="borde_tab" bgcolor="#FFFFCC">
  <tr bordercolor="#FFFFFF" >
    <td colspan="4" class="titulos4"><div align="center"><strong>AYUDA MODULO BORRADORES</strong></div></td>
  </tr>
<!--<p><font size="3"> Utilice borradores s&oacute;lo para documentos que NO son respuesta a un radicado preexistente en Orfeo.</font></p> -->
	 <tr>  <td  align="left" colspan="4" class="DataTD">
	     <p><font size="3">Un n&uacute;mero de borrador NO es equivalente a la radicaci&oacute;n y NO es de car&aacute;cter oficial. Para hacer oficial un borrador se debe radicar. </font></p>
	     <p><font size="3">Utilizar siempre las plantillas que se encuentran en el m&oacute;dulo opciones - plantillas. </font></p>
	     <p><font size="3">Una vez se crea un borrador, y se graban los vistos buenos y firmantes, cada uno de ellos puede verlo en su m&oacute;dulo borradores sin necesidad de acciones adicionales. </font></p>
	   <p><font size="3">Cuando el borrador se radica, se elimina autom&aacute;ticamente de la lista de borradores. Se puede revisar con qu&eacute; n&uacute;mero qued&oacute; radicado haciendo click en el v&iacute;nculo Ver borrados en el m&oacute;dulo borrador del usuario creador.</font></p>
	   <p>Unicamente el creador del borrador lo puede eliminar sin radicar. </p>
	   <p>Para borrar varios borradores a la vez marcar en el cuadro de selecci&oacute;n y oprimir el bot&oacute;n borrar.</p>
	   <p>No borrar los borradores antes de haberlos radicado.</p>
	   <p>Leer las posibilidades del m&oacute;dulo aqu&iacute; <a href='./REVISION Y VISTO BUENO DE BORRADORES.pptx' target='mainFrame'  onClick="enviarVerB();">Posibilidades.</a></p>
	   <p>Res&uacute;men de pasos para revisar y radicar un borrador : <a href='<?=$archivo1?>' target='mainFrame'  onClick="enviarVerB();">Pasos.</a> </p>
	   <p>1. Crear un nuevo borrador.<br>
	     2. Grabar destinos, vistos buenos y firmantes.<br>
	     3. Revisar, aprobar y/o rechazar.<br>
	     4. Modificar documento.<br>
	     5. Validar revisiones.<br>
	     6. Radicar.<br>
       7. Firmar digitalmente. </p>
   	   <p>Combinaci&oacute;n de campos de las plantillas y vista previa en pdf : <a href='<?=$archivo2?>' target='mainFrame'  ">Manual vista previa</a> </p>
	   </td>
	 </tr>
	 
</table>

</body>
</html>
		