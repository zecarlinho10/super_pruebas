<?php
session_start();
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$ruta_raiz = "..";     
$krd         = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
error_reporting(0);
//if(!isset($_SESSION['dependencia']))	include "$ruta_raiz/rec_session.php";


?>
<html>
<head>
<title>Lista de Revisiones</title>
<?php include_once "../htmlheader.inc.php"; ?>
<link rel="stylesheet" href="../estilos/orfeo.css">
<script language="JavaScript" src="<?=$ruta_raiz?>/js/formchek.js"></script>
<script>
function verDetalle(documento,cedula){
	nombreventana="verDetalle";
	url="<?=$ruta_raiz?>/borradores/verDetalleRev.php?arreglo=" + documento + "&cedula=" + cedula + "&<?="&krd=$krd&".session_name()."=".trim(session_id()) ?>";
	window.open(url,nombreventana,'left=250, top=300, height=350,width=550,scrollbars=yes,resizable=yes');
	return; 
}
function verTodosDetalle(documento){
	nombreventana="verDetalle";
	url="<?=$ruta_raiz?>/borradores/verDetalleRev.php?arreglo=" + documento + "&todosDet=" + 1 + "&<?="&krd=$krd&".session_name()."=".trim(session_id()) ?>";
	window.open(url,nombreventana,'left=250, top=300, height=350,width=550,scrollbars=yes,resizable=yes');
	return; 
}

</script>
</head>

<body>
<?php
	include_once "$ruta_raiz/include/db/ConnectionHandler.php";
    $db = new ConnectionHandler("$ruta_raiz");
    if (!defined('ADODB_FETCH_ASSOC'))define('ADODB_FETCH_ASSOC',2);
    $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
//    $db->conn->debug = true;
	$encabezado = "&estado=$estado&arreglo=$arreglo";
?>
 <TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
 
<FORM name=formulario2 action='./verRevisados.php?krd=<?=$krd?>&<?=session_name()."=".trim(session_id()).$encabezado?>' method=post>
  <TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
    <div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">
      <header><h2>Borrador Nro. <?= $arreglo?></h2></header>
    </div>
    
    <?php	
    $isql = "SELECT b.borr_asun_borr,b.BORR_OBSE from sgd_borr_borrador b WHERE BORR_NUME_BORR =".$_GET['arreglo'];  
    $rs=$db->conn->query($isql);	
    $asunto =  trim($rs->fields["BORR_ASUN_BORR"]);
    ?>
    <tr valign="top">
			<td width="28%"  align="right" ><b>ASUNTO </b></td>
			<td width="72%"  align="left" ><?=$asunto?> </td>			
    </tr>
  </table>	
  
  <TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
    <thead>
      <tr valign="top">
        <th   align="left" >#</th>
        <th  align="left" >USUARIO</th>
        <th   align="left" >DEPENDENCIA USUARIO</th>
        <th   align="left" >ESTADO REVISION</th>
        <th  align="left" >DETALLE</th>
      </tr>
    </thead>
    <?php

    $isql = "SELECT u.usua_nomb, d.depe_nomb, f.estado_vobo, u.usua_doc
      from sgd_borr_borrador b, usuario u, dependencia d, SGD_FIRM_FIRMANTES f
      WHERE cast(b.BORR_NUME_BORR as char(15)) = '".$_GET['arreglo'] . "'
        AND cast(b.BORR_NUME_BORR as char(15)) = f.anex_codigo
        AND f.TIPO_SOLICITUD IN(1,3)
        AND u.usua_doc = f.usua_doc AND u.depe_codi = d.depe_codi
      "; 
    $rs=$db->conn->query($isql);
    $num = 0;
    ?>
    <tbody>
      <?php
      while(!$rs->EOF) {	
        $num = $num + 1;
        $usuarioR =  trim($rs->fields["USUA_NOMB"]);
        $depUsuario =  trim($rs->fields["DEPE_NOMB"]);
            $usuDoc =  trim($rs->fields["USUA_DOC"]);
        switch ($rs->fields["ESTADO_VOBO"]) {
        case 0:
          $estadoRev = "PENDIENTE" ;
          break;
        case 1:
          $estadoRev = "APROBADO" ;
          break;
        case 2:
          $estadoRev = "RECHAZADO" ;
          break;
        }
        ?>
        
        <tr valign="top">
          <td class='<?=$linea ?>' width="4%"> <span class='vinculos'><?=$num?> </span> </td>
          <td class='<?=$linea ?>' width="15%"> <span class='vinculos'><?=$usuarioR?> </span> </td>
          <td class='<?=$linea ?>' width="12%"> <span class='vinculos'><?=$depUsuario?> </span> </td>			
          <td class='<?=$linea ?>' width="12%"> <span class='vinculos'><?=$estadoRev?> </span> </td>	
          <?php		
          $detalle = "<a  href='javascript:verDetalle($arreglo,$usuDoc)' > Ver detalle</a>"; 
          ?> <td align="center" width="20%"> <?=$detalle ?> </td>
        </tr>
        <?php	 $rs->MoveNext();	
      }
      ?>
    
      <tr valign="top">
        <?php		
        $detalle = "<a  href='javascript:verTodosDetalle($arreglo)' > Ver todas las revisiones</a>"; 
        ?> <td align="center" colspan="5" width="20%"> <?=$detalle ?> </td>
      </tr>

      <tr align="center"  >
          <td colspan="5" >
          <p >
          <input name="Cerrar" type="button" class="btn btn-primary"  onClick="window.close();" value="Cerrar">
          </p>
        </td>
      </tr>
    </tbody>
  </table>
</form> 
</table>
</body>
</html>

