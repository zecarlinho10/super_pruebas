<?php
session_start();
foreach ($_GET as $key => $valor) {
    ${$key} = $valor;
}
foreach ($_POST as $key => $valor) {
    ${$key} = $valor;
}
$ruta_raiz = "..";
$krd         = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
error_reporting(0);
//if(!isset($_SESSION['dependencia']))  include "$ruta_raiz/rec_session.php";
if (!$fecha_busq) {
    $fecha_busq = date("Y-m-d");
}
?>
<html>
<head>
<title>Grabar Observaciones</title>
<?php include_once "../htmlheader.inc.php"; ?>
<link rel="stylesheet" href="../estilos/orfeo.css">
<script language="JavaScript" src="<?=$ruta_raiz?>/js/formchek.js"></script>
</head>
<body>
<?php
    //include "$ruta_raiz/config.php";
    include_once "$ruta_raiz/include/db/ConnectionHandler.php";
    $db = new ConnectionHandler("$ruta_raiz");
if (!defined('ADODB_FETCH_ASSOC')) {
    define('ADODB_FETCH_ASSOC', 2);
}
    $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
//    $db->conn->debug = true;
    $encabezado = "&descr=$descr&estado=$estado&arreglo=$arreglo";
?>

<FORM name=formulario2 action='./grabarObservacion.php?krd=<?=$krd?>&<?=session_name() . "=" . trim(session_id()) . $encabezado?>' method=post>
  <TABLE width="100%" align="center" cellspacing="0" cellpadding="0" class="table table-bordered table-hover dataTable no-footer smart-form">
    <input type=hidden name=observacion value=$observacion>
    <?php
    if ($estado == "APROBADO") {
        $colorEstado = "green";
        $valorBoton = "GRABAR APROBADO";
        $claseBoton = "btn btn-success";
    } elseif ($estado == "RECHAZADO") {
        $colorEstado = "red";
        $valorBoton = "GRABAR RECHAZADO";
        $claseBoton = "btn btn-danger";
    }
    ?>

    <tr bordercolor="#FFFFFF">
      <td colspan="2" class="titulos4">
        <center>
        <B><span class=etexto><font color="<?=$colorEstado?>"><?= $estado?></font> Borrador Nro. <?= $arreglo?></span></B>
        </center>
      </td>
    </tr>
    <?php
      $isql = "SELECT b.borr_asun_borr,b.BORR_OBSE from sgd_borr_borrador b WHERE BORR_NUME_BORR =" . $_GET['arreglo'];
      $rs = $db->conn->query($isql);
      $asunto =  trim($rs->fields["BORR_ASUN_BORR"]);
      $descr =  trim($rs->fields["BORR_OBSE"]);
    ?>
    <tr valign="top">
            <td width="30%"  align="right" ><b>ASUNTO : </b></td>
            <td width="70%"  align="left" ><?= $asunto?> </td>
    </tr>
    <tr valign="top">
            <td  align="left" width="35%"><b>OBSERVACIONES : </b></td>
            <td  valign="top"  width="65%"height="66" >
        <?php
        $encabezado = "&descr=$descr&estado=$estado&arreglo=$arreglo";
        if ($GRABAR) {
            $isqlU = "UPDATE sgd_borr_borrador SET borr_estado = '" . $estado . "'
            ,borr_obse = '" . $observacion . "' WHERE BORR_NUME_BORR = $arreglo";
            $rsU = $db->conn->query($isqlU);

          //vobo electronico

            $isqlvb = "INSERT INTO radicado_vobo VALUES($arreglo," . $_SESSION['codusuario'] . "," . $_SESSION['dependencia'] . ",current_date,'VB')";
          //echo $isqlvb;
            $db->conn->query($isqlvb);

          //Revisiones borradores
            if ($estado == "APROBADO") {
                $decision = 1;
            } else {
                $decision = 2;
            }
            $isqlR = "SELECT HREV_ID FROM SGD_HREV_HISTREVISIONES ORDER BY HREV_ID DESC";
            $rs = $db->conn->query($isqlR);
            if ($rs) {
                $secuenHrev =  $rs->fields["HREV_ID"] + 1;
            } else {
                $secuenHrev = 1;
            }
            $observacion = substr(trim($observacion), 0, 300);
            $isqlR = "INSERT INTO SGD_HREV_HISTREVISIONES VALUES($secuenHrev,$arreglo," . $_SESSION['usua_doc'] . "," . $decision . ",'" . $observacion . "',current_timestamp)";
            $db->conn->query($isqlR);
            $isqlU = "UPDATE SGD_FIRM_FIRMANTES SET ESTADO_VOBO = $decision
          WHERE ANEX_CODIGO = '$arreglo' AND USUA_DOC = '" . $_SESSION['usua_doc'] . "'";
            $db->conn->query($isqlU);
            ?>
          <script>
              window.opener.document.form2.submit();
                      window.close();
          </script>
            <?php
        }
        ?>
        <textarea name="observacion" cols="70" rows="5" class="tex_area" id="observacion" value="<?=$descr?>"></textarea>
            </td>
    </tr>

            <tr align="center"  >
                <td colspan="2" >
                <p >
                <label>
                <input name="GRABAR" type="submit" class="<?=$claseBoton?>" value="<?=$valorBoton?>" >
                </label>
                <input name="CANCELAR" type="button" class="btn btn-primary"  onClick="window.close();" value="CANCELAR">
                </p>
            </td>
            </tr>
</table>
</form>
</body>
</html>
