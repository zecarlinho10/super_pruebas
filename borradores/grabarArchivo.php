<?php
session_start();
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$digitosDependencia  = $_SESSION["digitosDependencia"];
define('ADODB_ASSOC_CASE', 1);
$ruta_raiz = ".."; 
$krd         = $_SESSION["krd"];  
//if(!isset($_SESSION['dependencia']))	include "$ruta_raiz/rec_session.php";
$dependencia = $_SESSION["dependencia"];
$usua_doc    = $_SESSION["usua_doc"];   
$ruta_raiz = "..";  

  include_once "$ruta_raiz/include/db/ConnectionHandler.php";
  $db = new ConnectionHandler("$ruta_raiz");
  if (!defined('ADODB_FETCH_ASSOC'))define('ADODB_FETCH_ASSOC',2);
  $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC; 
//  $db->conn->debug = true;    

?>
<html>
<head>
<title>Modificacion de Borrador</title>
<?php include_once "../htmlheader.inc.php"; ?>

</head>
<body>
<?php
if (strlen($radpadre) == 15) {
	$isql = "SELECT r.radi_nume_radi, r.ra_asun, d.SGD_DIR_NOMREMDES
		from radicado r, SGD_DIR_DRECCIONES d
		WHERE r.radi_nume_radi = $radpadre
		AND r.radi_nume_radi = d.radi_nume_radi
		AND d.SGD_DIR_TIPO= 1";
	$rsEnvio = $db->query($isql);
	if (!$rsEnvio->EOF) {	
		$radicado = $rsEnvio->fields["RADI_NUME_RADI"];
		if (strlen($radicado) == 15) {
		}else {
      $radPadreNoExiste = true;
		}
	}else {
    $radPadreNoExiste = true;
	}
}

  if($sololect) $sololec = 1;    else $sololec = 0;
//   if (isset($_POST['sololect'])) {    
    
  if(!$radPadreNoExiste) {
    if(!$radpadre)  $radpadre = 'null';
    $nborrador = explode(".", $archivo);
 	if($creador==$krd){
    $isql = "UPDATE SGD_BORR_BORRADOR SET BORR_DESC_ANEX = '$ane', BORR_ASUN_BORR = '$descr', BORR_SOLO_LECT = $sololec 
      ,ANEX_RADI_NUME = $radpadre
    WHERE BORR_NUME_BORR = $nborrador[0]";
  }else{
    $isql = "UPDATE SGD_BORR_BORRADOR SET BORR_DESC_ANEX = '$ane', BORR_ASUN_BORR = '$descr' 
        ,ANEX_RADI_NUME = $radpadre
      WHERE BORR_NUME_BORR = $nborrador[0]";
  }
    $resultado= $db->query($isql);
    if($_FILES['userfile1']['tmp_name']) {
      $archivoconversion = $archivo;
      $coddepe=ltrim(substr(trim($archivo),4,$digitosDependencia),"0");
      $directorio="../bodega/".substr(trim($archivo),0,4)."/".$coddepe."/docs/";
      $bien2=move_uploaded_file($_FILES['userfile1']['tmp_name'],$directorio.trim(strtolower($archivoconversion)));
      if ($bien2)	{  //Si intent? anexar archivo y Subio correctamente
        $resp1="OK"; 
      }else  {	
        $resp1="ERROR";
      }
      ?>
      <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
      <link rel="stylesheet" href="../estilos/orfeo.css">

      <FORM name=formCarga action='../cuerpoBorrador.php?krd=<?=$krd?>&<?=session_name()."=".trim(session_id()).$encabezado?>' method=post>
        <TABLE width="42%" align="center" cellspacing="0" cellpadding="0" border="1" >
        <tr class="tablas"> <TD align="right" class="titulos5">
        <?php		
        if ($resp1=="OK") {
        ?>
          <center>
            <p>El archivo <?php echo "$archivo";?> se carg&oacute; correctamente. </p>
            <p> <input class="botones" type=button name=Cerrar id=Cerrar Value=Cerrar onClick="window.opener.document.form2.submit();window.close();"> </p>
          </center>
        <?php
          $isql = "UPDATE SGD_FIRM_FIRMANTES SET ESTADO_VOBO = 0
          WHERE ANEX_CODIGO = '$nborrador[0]'";
            $db->query($isql);
          $isqlR="SELECT HREV_ID FROM SGD_HREV_HISTREVISIONES ORDER BY HREV_ID DESC";
          $rs=$db->conn->query($isqlR);
          if($rs) $secuenHrev =  $rs->fields["HREV_ID"] + 1; else $secuenHrev = 1;
          $isqlR="INSERT INTO SGD_HREV_HISTREVISIONES VALUES($secuenHrev,'$nborrador[0]','".$_SESSION['usua_doc']."',3,'',current_timestamp)";
          $db->conn->query($isqlR);
        }  else {
        ?>
          <center>
            <p>El archivo no se carg&oacute;. </p>
            <p>Revise que el archivo no tenga problemas y vuelva a intentar anexar. 
                <input class="botones" type=button name=Cerrar id=Cerrar Value=Cerrar onClick="window.opener.document.form2.submit();window.close();">
                  </p>
          </center>
        <?php
        }
        ?>
        </td> </tr>
        </table>
      </FORM>
      
      <?php
      if($resultado) echo "<br>Campos Grabados</br>";
    else echo "<br>No se grabaron cambios</br>";
      } else 	{ ?>
      <script>
      window.opener.document.form2.submit();
      //window.close();
      </script>
      	<table width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
        <tr class="tablas"> 
          <TD align="center" >
<?php
          if($resultado) echo "<br>Campos Grabados</br>";
    else echo "<br>No se grabaron cambios</br>";
?>
      <p> <input class="btn btn-primary" type=button name=Continuar id=Continuar Value=Continuar onClick="window.close();"> </p>
         </td> 
        </tr>
      </table>
      <?php }
  }else {
    ?>
  	<FORM name=formCarga action='grabarArchivo.php?krd=<?=$krd?>&<?=session_name()."=".trim(session_id()).$encabezado?>' method=post>
			<table width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
        <tr class="tablas"> 
          <TD align="right" >
          <center>
          <div class="alert alert-danger" role="alert">
            Radicado padre <?=$radpadre?> no existe, verifique la informaci&oacute;n. No se modifica borrador.
          </div>
          <p> <input class="btn btn-primary" type=button name=Continuar id=Continuar Value=Continuar onClick="window.close();"> </p>
          </center>
          </td> 
        </tr>
      </table>
		</FORM>
  <?php
  }
?>
</body>
</html>
	
