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
<title>Detalle de Revision</title>
<?php include_once "../htmlheader.inc.php"; ?>
<link rel="stylesheet" href="../estilos/orfeo.css">
<script language="JavaScript" src="<?=$ruta_raiz?>/js/formchek.js"></script>
</head>

<body>
<?php
    //include "$ruta_raiz/config.php";
	include_once "$ruta_raiz/include/db/ConnectionHandler.php";
    $db = new ConnectionHandler("$ruta_raiz");
    if (!defined('ADODB_FETCH_ASSOC'))define('ADODB_FETCH_ASSOC',2);
    $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
    // $db->conn->debug = true;
	$encabezado = "&arreglo=$arreglo";

?>
  <FORM name=formulario2 action='./verDetalleRev.php?krd=<?=$krd?>&<?=session_name()."=".trim(session_id()).$encabezado?>' method=post>
    <div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">
      <header><h2>Borrador Nro. <?= $arreglo?></h2></header>
    </div>
 
    <TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
      <?php		
      $isql = "SELECT b.borr_asun_borr,b.BORR_OBSE from sgd_borr_borrador b WHERE BORR_NUME_BORR =".$_GET['arreglo'];
      $rs=$db->conn->query($isql);	
      $asunto =  trim($rs->fields["BORR_ASUN_BORR"]);
      $sqlFecha = $db->conn->SQLDate("Y-m-d H:i A","rv.fech_revision");
      if($todosDet==1){
        $isql = "SELECT u.usua_nomb, d.depe_nomb, rv.estado_vobo, rv.observacion, " . $sqlFecha . " AS FECH_REVISION 
          from sgd_borr_borrador b, usuario u, dependencia d, SGD_HREV_HISTREVISIONES rv
          WHERE cast(b.BORR_NUME_BORR as char(15)) = '".$_GET['arreglo'] . "'
          AND cast(b.BORR_NUME_BORR as char(15)) = rv.anex_codigo
          AND u.usua_doc = rv.usua_doc AND u.depe_codi = d.depe_codi
          ORDER BY fech_revision desc
          "; 
      }else {
        $isql = "SELECT u.usua_nomb, d.depe_nomb, rv.estado_vobo, rv.observacion, " . $sqlFecha . " AS FECH_REVISION  
          from sgd_borr_borrador b, usuario u, dependencia d, SGD_HREV_HISTREVISIONES rv
          WHERE b.BORR_NUME_BORR =".$_GET['arreglo'] . "
          AND cast(b.BORR_NUME_BORR as char(15)) = rv.anex_codigo
          AND rv.usua_doc = '$cedula'
          AND u.usua_doc = rv.usua_doc AND u.depe_codi = d.depe_codi
          ORDER BY fech_revision desc
          "; 
      }
      $rs=$db->conn->query($isql);
      $usuarioR =  trim($rs->fields["USUA_NOMB"]);
      ?>
      <tr valign="top">
        <td width="28%"  align="right"  ><b>ASUNTO : </b></td>
        <td width="72%"  align="left"   ><?=$asunto?> </td>			
			</tr>
      <?php 
      if(!$todosDet){ ?>
      <tr valign="top">
        <td align="right" ><b>USUARIO : </b></td>
        <td width="72%"  align="left" ><?=$usuarioR?> </td>			
      </tr>
      <?php 
      }  ?>
    </table>	
    <TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
      <thead>
        <tr valign="top">
          <th align="left" >#</th>
          <?php if($todosDet==1){ ?>
          <th align="left" >USUARIO</th>
          <?php } ?>
          <th align="left" >ESTADO REVISION</th>
          <th align="left" >OBSERVACION</th>
          <th align="left" >FECHA REVISION</th>
        </tr>
      </thead>
      <tbody>
      <?php
        $num = 0;
        while(!$rs->EOF) {	
          $num = $num + 1;
          $usuarioR =  trim($rs->fields["USUA_NOMB"]);
          $depUsuario =  trim($rs->fields["DEPE_NOMB"]);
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
          case 3:
            $estadoRev = "MODIFICO ARCHIVO" ;
            break;	
          default:
            $estadoRev = "ESTADO NO DEFINIDO" ;
          }
          $observacion =  trim($rs->fields["OBSERVACION"]);
          $fecRev =  trim($rs->fields["FECH_REVISION"]);
          ?>
          <tr valign="top">
            <td width="4%"> <span class='vinculos'><?=$num?> </span> </td>
            <?php if($todosDet==1){ ?>			
              <td width="72%"  align="left"><?=$usuarioR?> </td>	
            <?php } ?>
            <td width="12%"> <span class='vinculos'><?=$estadoRev?> </span> </td>			
            <td width="12%"> <span class='vinculos'><?=$observacion?> </span> </td>			
            <td width="12%"> <span class='vinculos'><?=$fecRev?> </span> </td>												
          </tr>
          <?php	 $rs->MoveNext();	
        } 
        ?> 
        <tr align="center"  >
          <td colspan="6" >
            <input name="Cerrar" type="button" class="btn btn-primary" onClick="window.close();" value="Cerrar">
          </td>
        </tr>
      <tbody>
    </table>
  </form> 
</body>
</html>

