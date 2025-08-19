<?php
session_start();
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$digitosDependencia  = $_SESSION["digitosDependencia"];
define('ADODB_ASSOC_CASE', 1);
$lonRadicado =$_SESSION["lonRadicado"];
$krd         = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
   if (isset($_POST['sololect']))
   $sololec = 1;
   else
   $sololec = 0;

if (!$ruta_raiz) $ruta_raiz= "..";

include_once "$ruta_raiz/include/db/ConnectionHandler.php";
$db = new ConnectionHandler("$ruta_raiz");

 // $db->conn->debug = true;
?>
<html>
<head>
<title>Respuesta Cargar Borrador</title>
<?php include_once "../htmlheader.inc.php"; ?>

</head>
<body>
<?php
if (strlen($radpadre) == $lonRadicado ) {
	$isql = "SELECT r.radi_nume_radi, r.ra_asun, d.SGD_DIR_NOMREMDES
		from radicado r, SGD_DIR_DRECCIONES d
		WHERE r.radi_nume_radi = $radpadre
		AND r.radi_nume_radi = d.radi_nume_radi
		AND d.SGD_DIR_TIPO= 1";
	$rsEnvio = $db->query($isql);
	if (!$rsEnvio->EOF) {
		$radicado = $rsEnvio->fields["RADI_NUME_RADI"];
		if (strlen($radicado) == $lonRadicado ) {
			//echo "encontrado";
		}else {
      $radPadreNoExiste = true;
			//echo "<font color=red>Radicado padre " . $radpadre . " no existe, verifique la informaci�n. No se carga borrador.</font>";
			//return;
		}
	}else {
    $radPadreNoExiste = true;
		//echo "<font color=red>Radicado padre " . $radpadre . " no existe, verifique la informaci�n. No se carga borrador.</font>";
		//return;
	}
}

  if(!$radPadreNoExiste) {
		$archivCargado = $_FILES['userfile1']['name'];
		$extVal = strtolower(end(explode(".", $archivCargado)));
		if($extVal!="docx") {
			echo "S�lo se permite cargar como borrador archivos en docx";
			return;
		}

    if (!$ruta_raiz) $ruta_raiz= "..";

    include_once "$ruta_raiz/include/db/ConnectionHandler.php";
    if (!$db)	$db = new ConnectionHandler($ruta_raiz);
    $sqlFechaHoy=$db->conn->DBTimeStamp(time());
    $ano = substr(Date("d/m/Y h:m:s"),6,4);
    $iniConsec = 4 + $digitosDependencia + 1;
    $isql = "SELECT MAX(cast(substr(cast(BORR_NUME_BORR as char($lonRadicado )),$iniConsec,7) as integer)) AS NUMERO
      FROM SGD_BORR_BORRADOR WHERE substr(cast(BORR_NUME_BORR as char($lonRadicado )),1,4) = '$ano' ";
    $rs=$db->conn->query($isql);
    $numero=str_pad($rs->fields["NUMERO"] + 1,7,"0",STR_PAD_LEFT) ;
    $depcodigo = str_pad($dependencia,$digitosDependencia, "0", STR_PAD_LEFT);
    $documento = $ano . $depcodigo . $numero;
    $archivo = "$documento." . $extVal;
    $archivoconversion = $archivo;
    $pathBorr = "/" . $ano . "/" . $dependencia . "/docs/" . $archivo ;

    if(!$radpadre) $radpadre = 'null';
    $fechaHoy = $db->conn->OffsetDate(0,$db->conn->sysTimeStamp);
    $isql = "insert into SGD_BORR_BORRADOR
      (BORR_NUME_BORR,BORR_FECH_BORR,BORR_DESC_ANEX,BORR_PATH_BORR,BORR_USUA_ACTU,BORR_DEPE_ACTU,BORR_ASUN_BORR,BORR_DEPE_CREA,BORR_USUA_CREA,ANEX_RADI_NUME, BORR_SOLO_LECT, BORR_TIPO_RAD)
			values ($documento ,$fechaHoy    ,'$ane'            ,'$pathBorr' , null         ,   null       ,'$descr'              ,$dependencia              ,     $codusuario  ,$radpadre , $sololec, $tpradic) ";
    // echo "se intro: <br>";
    // var_dump($isql);
    $bien=$db->conn->query($isql);
    //
    // echo "<br><br>bien <br><br>";
    // var_dump($bien);

    $directorio="../bodega/".substr(trim($archivo),0,4)."/".intval(substr(trim($archivo),4,$digitosDependencia))."/docs/";
    $bien2=move_uploaded_file($_FILES['userfile1']['tmp_name'],$directorio.trim(strtolower($archivoconversion)));
    if ($bien2)	//Si intent? anexar archivo y Subio correctamente
    {	$resp1="OK";
      $db->conn->CommitTrans();
    }
    else
    {	$resp1="ERROR";
      $db->conn->RollbackTrans();
    }

    ?>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <link rel="stylesheet" href="../estilos/orfeo.css">

    <FORM name=formCarga action='../cuerpoBorrador.php?krd=<?=$krd?>&<?=session_name()."=".trim(session_id()).$encabezado?>' method=post>
			<TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">

        <tr class="tablas">
          <TD align="right" >
          <?php
            if ($resp1=="OK") {
              ?>
              <center>
                <p>El archivo se carg&oacute; correctamente. </p>
                <br></br>
                <p> <input class="btn btn-primary" type=submit name=Continuar id=Continuar Value=Continuar> </p>
              </center>
              <?php
            }  else {
              ?>
                <center>
                  <p>El archivo no se carg&oacute;. </p>
                  <p>Revise que el archivo no tenga problemas y vuelva a intentar anexar. </p>
                    <br></br>
                  <p> <input class="btn btn-primary" type=submit name=Continuar id=Continuar Value=Continuar>
                        </p>
                </center>
              <?php
            }
          ?>
          </td>
        </tr>
      </table>
		</FORM>
  <?php
  }else {
  ?>
  	<FORM name=formCarga action='anexarBorrador.php?krd=<?=$krd?>&<?=session_name()."=".trim(session_id()).$encabezado?>' method=post>
			<table width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
        <tr class="tablas">
          <TD align="right" >
          <center>
          <div class="alert alert-danger" role="alert">
            Radicado padre <?=$radpadre?> no existe, verifique la informaci&oacute;n. No se carga borrador.
          </div>
          <p> <input class="btn btn-primary" type=submit name=Continuar id=Continuar Value=Continuar> </p>
          </center>

        </td> </tr>
      </table>
		</FORM>
  <?php
  }
  ?>
</body>
</html>
