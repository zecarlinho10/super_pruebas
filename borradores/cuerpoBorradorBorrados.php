<?php
session_start();
error_reporting(0);
$krdOld = $krd;
$carpetaOld = $carpeta;
$tipoCarpOld = $tipo_carp;

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

$krd = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$depe_codi_territorial = $_SESSION['depe_codi_territorial'];
$usua_doc = $_SESSION["usua_doc"];
$codusuario = $_SESSION["codusuario"];
$tpNumRad = $_SESSION["tpNumRad"];
$tpPerRad = $_SESSION["tpPerRad"];
$tpDescRad = $_SESSION["tpDescRad"];
$tpDepeRad = $_SESSION["tpDepeRad"];

if(!$krd) $krd=$krdOsld;
$ruta_raiz = "..";
//if (!isset($_SESSION['dependencia']))	include "$ruta_raiz/rec_session.php";
require_once("$ruta_raiz/include/db/ConnectionHandler.php");
if(!$carpeta) $carpeta = $carpetaOld;
error_reporting(7);
$db = new ConnectionHandler($ruta_raiz);
//$db->conn->debug = true;
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

?>
<html>
<head>
<title>Borradores Borrados</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<?php include_once "../htmlheader.inc.php"; ?>
<link rel="stylesheet" href="../estilos/orfeo.css">
<style type="text/css">
<!--
.textoOpcion {  font-family: Arial, Helvetica, sans-serif; font-size: 8pt; color: #000000; text-decoration: underline}
-->
</style>
<!-- seleccionar todos los checkboxes-->
<script>

</script>
<?php
$imagen="flechadesc.gif";
?>
<SCRIPT>
<?php
	include "libjs.php";
?>
</SCRIPT>
</head>
<body bgcolor="#FFFFFF" topmargin="0" onLoad="setupDescriptions();window_onload();">

<?php
$krd=strtoupper($krd);
$check=1;
$encabezado="".session_name()."=".session_id()."&krd=$krd&carpeta=$carpeta&asunto=$asunto";
?>


		<?php
		$imagen="img_flecha_sort.gif";
		$row = array();
		echo "<input type=hidden name=sesion value=".md5($krd)."> ";
		echo "<input type=hidden name=krd value=$krd>";
		echo "<input type=hidden name=carpeta value=$carpeta>";
		?>


	<FORM name=form1 action='cuerpoBorradorBorrados.php?krd=<?=$krd?>&<?=session_name()."=".trim(session_id()).$encabezado?>&observacion=<?=$observacion?>&N=<?=$N?>&listado=<?=$listado?>&asunto=<?=$asunto?>' method=post>


    <TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
      <div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false" >
        <header><h2>LISTADO DE MIS ULTIMOS 200 BORRADORES BORRADOS</h2></header>
      </div>

     <div style="height: 34px; background-color: rgba(158, 158, 158, 0.3);" >
  <div class="jarviswidget jarviswidget-color-blue" id="wid-id-1" data-widget-editbutton="false" style="width: 600px; height: 34px; background-color: rgba(62, 69, 81, 0.7) ;">
	<header><h2>USUARIO : <?=$_SESSION['usua_nomb'] ?></h2></header>
	</div>
  </div>

       <div style="height: 34px; background-color: rgba(158, 158, 158, 0.3);" >
  <div class="jarviswidget jarviswidget-color-blue" id="wid-id-1" data-widget-editbutton="false" style="width: 600px; height: 34px; background-color: rgba(62, 69, 81, 0.7) ;">
	<header><h2>DEPENDENCIA : <?=$_SESSION['depe_nomb'] ?></h2></header>
	</div>
  </div>


      <input type=hidden name=observacion value=$observacion>
      <input type=hidden name=asunto value=$asunto>
      <input type=hidden name=estado value=$estado>
      <input type=hidden name=listado value=$listado>

      <tr>
        <td  colspan="2">
						<?php
						if(strlen($orderNo)==0)  {
							$orderNo='0';
							$order = 1;
						}
						else $order = $orderNo +1;
						if($orden_cambio==1)  {
              if(trim( strtoupper($orderTipo))!="DESC")
								$orderTipo="DESC";
							else
							   $orderTipo="ASC";
						}
						$sqlFecha = $db->conn->SQLDate("Y-m-d H:i A","b.borr_fech_borr");
            $isql = 'SELECT b.BORR_NUME_BORR as "NUMDOCU", b.BORR_PATH_BORR as "HID_RADI_PATH",
									 b.borr_asun_borr as asunto, ' . $sqlFecha . ' as fecha_creacion, u.usua_login as creador, b.borr_desc_anex as anexos, b.borr_estado as estado,
									 b.borr_obse as observacion, b.borr_num_destinos as destinos, cast(b.borr_nume_borr as char(15)) "CHK_CHKANULAR", borr_radicado
									 FROM sgd_borr_borrador b, usuario u
									 WHERE b.borr_depe_crea = u.depe_codi AND borr_usua_crea=' . $codusuario . ' AND borr_usua_crea=u.usua_codi
 									 AND borr_borrado = 1
									 AND borr_depe_crea=' . $dependencia . '
									 ORDER BY BORR_FECH_BORR desc';
              ?>
            <TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
            <thead>
            <tr  >
        <th  width='2%' align="center">#</th>
        <th  width='14%' align="center">Numero Borrador</th>
        <th  width='16%' align="center">Asunto</th>
        <th  width='7%' align="center">Fecha Creacion</th>
        <th  width='6%' align="center">Creador</th>
        <th  width='16%' align="center">Anexos</th>
        <th  width='6%' align="center">Destinos</th>
        <th  width='10%' align="center">Radicado</th>
      </tr>
      </thead>

    <?php
    $rsR=$db->query($isql);  ?>


    <tbody>
    <?php

    $i = 1;
    $N = 1;
    while(!$rsR->EOF AND $N <=200) {
      $documento = substr(trim($rsR->fields["NUMDOCU"]),0,15);
	  $documento = $rsR->fields["NUMDOCU"];
      $asunto =  trim($rsR->fields["ASUNTO"]);
      $fechaCreacion =  trim($rsR->fields["FECHA_CREACION"]);
      $creador =  trim($rsR->fields["CREADOR"]);
      $anexos =  trim($rsR->fields["ANEXOS"]);
      $estado =  trim($rsR->fields["ESTADO"]);
      $observacion = trim($rsR->fields["OBSERVACION"]);
      $destinos = trim($rsR->fields["DESTINOS"]);
      $radicado = trim($rsR->fields["BORR_RADICADO"]);
      $borr_path_borr = trim($rsR->fields["HID_RADI_PATH"]);
      $nombArchivo = strtolower(end(explode("/", $borr_path_borr)));
      if($i==1){
        $linea = "listado1";
        $i=2;
      }else{
        $linea ="listado2";
        $i=1;
      }
      $dirborrador="./bodega/".substr(trim($documento),0,4)."/".substr(trim($documento),4,3)."/docs/" . $nombArchivo;
      ?>

        <tr >
          <td  width="2%"> <span class='vinculos'><?=$N?> </span> </td>
          <td  width="13%"> <span class='vinculos'><?=$nombArchivo?> </span> </td>
          <td  width="17%"> <span class='vinculos'><?=$asunto?> </span> </td>
          <td  width="7%"> <span class='vinculos'><?=$fechaCreacion?> </span> </td>
          <td  width="6%"> <span class='vinculos'><?=$creador?> </span> </td>
          <td  width="16%"> <span class='vinculos'><?=$anexos?> </span> </td>
          <td  width="6%"> <span class='vinculos'><?=$destinos?> </span> </td>
          <td  width="9%"> <span class='vinculos'><?=$radicado?> </span> </td>
        </tr>

      <?php
      $radAnex = FALSE;
      $isqlAnexos = "SELECT ANEX_NOMB_ARCHIVO,ANEX_FECH_ANEX, ANEX_DESC FROM ANEXOS_BORRADOR
        WHERE BORR_NUME_BORR = $documento order by 2";
      $rsAnex=$db->query($isqlAnexos);
	    while(!$rsAnex->EOF) {
        $anexnomb = trim($rsAnex->fields["ANEX_NOMB_ARCHIVO"]);
        $anexdesc = trim($rsAnex->fields["ANEX_DESC"]);
        $anexFech = trim($rsAnex->fields["ANEX_FECH_ANEX"]);
        //if ($radAnex and $radAnex != $radicado) {
				$directorio="./bodega/".substr(trim($documento),0,4)."/".substr(trim($documento),4,3)."/docs/" . $anexnomb;
				?>
				<tr  >
          <td valign="baseline" >&nbsp;</td>
          <td valign="baseline"  >     	<img src="../iconos/docs_tree.gif"> <span class="listado1">
				 <?=$anexnomb?> </span> </td>
          <td valign="baseline" class="listado1" ><?=$anexdesc ?></td>
          <td valign="baseline" class="listado1"><?=$anexFech ?></td>
				</tr>
        <?php //}
	    	$rsAnex->MoveNext();
      }
    	$rsR->MoveNext();
      $N++;
    }  ?>
	 <tbody>
	</table>
			</td> </tr>
		</table>
	<?php
?>		</form>
</body>
</html>
