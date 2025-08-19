<?php
session_start();
$ruta_raiz = "..";
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$archOrig = $nombreArchivo;
$nombreArchivo = "tmp/vp_" . $nombreArchivo;
include "../combina/convierte.php";
?>
<table align="left" width="100%">
<!--
<tr>
<td>
<iframe name=miframeflotante src="../combina/convierte.php?&nombreArchivo=<?=$nombreArchivo?>" width=10 height=10 frameborder="0" 
scrolling=yes marginwidth=2 marginheight=4 align=left>Tu navegador no soporta frames!!</iframe> 
</td>
</tr>
-->
<tr>
<td>
<?php 
$comandoLin = "rm $ruta_raiz/bodega/tmp/$archInsumo"; 
shell_exec($comandoLin);
$comandoLin = "rm $ruta_raiz/bodega/tmp/$archOrig";  
shell_exec($comandoLin);
$comandoLin = "rm $ruta_raiz/bodega/$nombreArchivo";  
shell_exec($comandoLin);
$archFinal = "tmp/vp_" . str_replace('.docx', '.pdf', $archOrig);
$enlaceRad =  "../bodega/$archFinal";
		/*
		switch ($ent) {
			case 1:$claseRad = "SALIDA"; break;
			case 3:$claseRad = "MEMORANDO"; break;
			case 5:$claseRad = "RESOLUCION"; break;
		}  */
		
    include_once "$ruta_raiz/include/db/ConnectionHandler.php";
    if (!$db)	$db = new ConnectionHandler($ruta_raiz);
    $tpradic = $ent;
    $isql = "SELECT SGD_TRAD_DESCR FROM SGD_TRAD_TIPORAD WHERE sgd_trad_codigo = $tpradic";
      $rsT=$db->query($isql);
      $claseRad = $rsT->fields["SGD_TRAD_DESCR"];
		
		?>
		<center><img src='../iconos/ojoAzul.jpg' width='60' height='35'>
						<p>
						<font face='Arial' size='5' ><b>
						<?=$claseRad?>
						</b></font></p>
						<font face='Arial' size='3' ><b><u>
			<?php
			echo "<A href='$enlaceRad'>Click Aqu&iacute; Abrir Pdf Borrador Combinado No. $numBorrador </A>";
			?>
		</u></b></font>
		</center>
</td>
</tr>
</table>
