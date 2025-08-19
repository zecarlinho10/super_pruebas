<?php
  session_start();
if (!$_SESSION['dependencia']) {
    header("Location: $ruta_raiz/cerrar_session.php");
}
foreach ($_GET as $key => $valor) {
    ${$key} = $valor;
}
foreach ($_POST as $key => $valor) {
    ${$key} = $valor;
}
  $krd = $_SESSION["krd"];
  $dependencia = $_SESSION["dependencia"];
  $usua_doc = $_SESSION["usua_doc"];
  $codusuario = $_SESSION["codusuario"];
  $entidad = $_SESSION["entidad"];
  $indiTRD = $_SESSION["indiTRD"];
  $ruta_raiz = "..";
  include_once("$ruta_raiz/include/db/ConnectionHandler.php");
  $db = new ConnectionHandler("$ruta_raiz");
  //$db->conn->debug = true;
if (!defined('ADODB_FETCH_ASSOC')) {
    define('ADODB_FETCH_ASSOC', 2);
}
  $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
  $encabezadol = $_SERVER['PHP_SELF'] . "?terminot=$terminot&codusua=$codusua&depende=$depende&ent=$ent";
  include("$ruta_raiz/busqueda/common.php");

  // Genera dinamicamente los tipos de radicado
  $sql = "SELECT SGD_TRAD_CODIGO, SGD_TRAD_DESCR FROM SGD_TRAD_TIPORAD ORDER BY SGD_TRAD_CODIGO";
  $ADODB_COUNTRECS = true;
  $rs_trad = $db->query($sql);

if ($rs_trad->RecordCount() >= 0) {
    $i = 0;
    $cad = "perm_tp";
    $tipos = "<table width='100%'><tr><td height='26' class='listado2' width='100%'>";
    $cmp = "SGD_TPR_TP";
    while ($arr = $rs_trad->FetchRow()) {
        $tipos .= "&nbsp;" . $arr['SGD_TRAD_DESCR'] . "<input type='checkbox' name='" . $cad . $arr['SGD_TRAD_CODIGO'] . "' id='" . $cad . $arr['SGD_TRAD_CODIGO'] . "' value=1 >" . "&nbsp"; //"&nbsp;".$arr['SGD_TRAD_DESCR']."&nbsp;&nbsp;";
        $ins_cmp .= $cmp . $arr['SGD_TRAD_CODIGO'] . ",";
        (isset($_POST[$cad . $arr['SGD_TRAD_CODIGO']])) ? $ins_vlr .= "1," : $ins_vlr .= "0,";
        (isset($_POST[$cad . $arr['SGD_TRAD_CODIGO']])) ? $vlr = "1" : $vlr = "0";

        $matriz[$i] = strtoupper($arr['SGD_TRAD_DESCR']);
        $matriz1[$i] = $cmp . $arr['SGD_TRAD_CODIGO'];
        $matriz2[$i] = $vlr;
        $i += 1;
    }
    $ins_cmp = substr($ins_cmp, 0, strlen($ins_cmp) - 1);
    $ins_vlr = substr($ins_vlr, 0, strlen($ins_vlr) - 1);
    $tipos .= "</td></tr></table>";
} else {
    $tipos .= "<tr><td align='center'> NO SE HAN GESTIONADO TIPOS DE RADICADOS</td></tr></table>";
}
  $ADODB_COUNTRECS = false;
?>

<html>
<head>
  <title></title>
  <?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>
  <!--<link rel="stylesheet" href="../estilos/orfeo.css">-->

  <script type="text/javascript">
    function regresar(){
      document.adm_tipodoc.submit();
    }
  </script>
</head>

<body bgcolor="#FFFFFF">
<div id="spiffycalendar" class="text"></div>
<br>
<table class=borde_tab width='100%' cellspacing="1">
  <tr>
    <td class=titulos2><center>TIPOS DOCUMENTALES</center></td>
  </tr>
</table>
<br>

<table><tr><td></td></tr></table>

<form method="post" action="<?=$encabezadol?>" name="adm_tipodoc">
  <table cellspacing="5" cellpadding="5" align="center">
    <?php
    if ($_POST['actua_tdoc']) {
        ?>
    <tr>
      <td height="21" class='titulos2'>C&oacute;digo<br> </td>
      <td valign="top" align="left" class='listado2'>
        <input type=text name=codtdocI value='<?=$codtdocI?>' class='tex_area' size=11 maxlength="7" >
      </td>
      <td height="21">
        <input type=submit name=modi_tdoc Value='Grabar Modificacion' class=botones_largo >
      </td>
    </tr>
        <?php
    }
    ?>

    <tr>
      <td height="26" class='titulos2'>Nombre</td>
      <td valign="top" align="left" class='listado2'>
        <input type=text name=nombtipod value='<?=$nombtipod?>' class='tex_area' size=57 maxlength="75" >
      </td>
    </tr>
    <tr>
      <td height="26" class='titulos2'>Descripci&oacute;n</td>
      <td valign="top" align="left" class='listado2'>
        <!-- <input type=text name=detatipod value='<?=$detatipod?>' class='tex_area' size=50 maxlength="75" > -->
        <textarea name="detatipod" cols="57" class="tex_area" rows="2" maxlength="500" ><?=$detatipod?></textarea>
      </td>
    </tr>
    <tr>
      <td height="26" class='titulos2'>
        T&eacute;rmino tr&aacute;mite<br>(d&iacute;as)
      </td>
      <td valign="top" align="left" class='listado2'>
        <input type=text name=terminot value='<?=$terminot?>' class='tex_area' size=2 maxlength="2" >
      </td>
    </tr>
    <tr>
      <td height="26" class='titulos2'>
        Soporte/Formato
      </td>
      <td valign="top" align="left" class='listado2'>
    <select name="selFormato" id="selFormato" >
        <option value="0">--Seleccione un Formato--</option>
        <option value="1">Análogo</option>
        <option value="2">Digital</option>
        <option value="3">Análogo/Digital</option>
    </select>
      </td>
    </tr>

    <tr>
      <td colspan="2" class="titulos5" colspan="2">
        <br><b>Seleccione el tipo de documento</b>
      </td>
    </tr>
    <tr>
      <td align="left" colspan="2" class="titulos5">
        <?php
          echo $tipos;
        ?>
        <input type='checkbox' name='tpRadica' id='tpRadica'
        <?php
        if ($tpRadica) {
            echo " checked ";
            $tpRadica = '1';
        } else {
            $tpRadica = '0';
        }
        ?>>
        Este Tipo se Puede Seleccionar Desde el Formulario de Radicacion sin TRD (Temporal...)
      </td>
    </tr>
    <tr>
      <td height="26" colspan="5" valign="top" class='titulos2' align="center">
        <input type=submit name=buscar_dcto Value='Buscar' class="btn btn-primary">
        <input type=submit name=insertar_tdoc Value='Insertar' class="btn btn-success">
        <input type=submit name=actua_tdoc Value='Modificar' class="btn btn-info">
        <input type="reset" name=aceptar id=envia22 value='Cancelar' class="btn btn-danger">
      </td>
    </tr>
  </table>

  <?PHP
    $whereBusqueda = "";
    if ($buscar_dcto && $nombtipod != '') {
        $nombtipod = strtoupper($nombtipod);
        $whereBusqueda = " where upper(sgd_tpr_name) like '%$nombtipod%'";
    }

    // Insertar Datos Tpo Documental
    if ($terminot == '') {
        $terminot = 0;
    }
    if ($_POST['insertar_tdoc'] && $nombtipod != '') {
        $nombtipod = strtoupper($nombtipod);
        $isqlB = "select * from sgd_tpr_tpdcumento where upper(rtrim(sgd_tpr_name)) = '$nombtipod' ";
      # Selecciona el registro a actualizar
        $rs = $db->query($isqlB); # Executa la busqueda y obtiene el registro a actualizar.
        $radiNumero = $rs->fields["SGD_TPR_CODIGO"];
        if ($radiNumero != '') {
            $mensaje_err = "<HR><center><B><FONT COLOR=RED>El Tipo Documento < $radiNumero $nombtipod > YA EXISTE. <BR>  VERIFIQUE LA INFORMACION E INTENTE DE NUEVO</FONT></B></center><HR>";
        } else {
            $isql = "select max(sgd_tpr_codigo) as NUME from sgd_tpr_tpdcumento where sgd_tpr_codigo < 9000";
            $rs = $db->query($isql); # Executa la busqueda y obtiene el Codigo del documento.
            $radiNumero = $rs->fields["NUME"];
            $radiNumero = $radiNumero + 1;

            if ($indiTRD == "SI") {
                $nombtipod = strtolower(trim($nombtipod));
            }

            $query = "insert into SGD_TPR_TPDCUMENTO(SGD_TPR_CODIGO, SGD_TPR_NAME, SGD_TPR_DESCRIP, SGD_TPR_TERMINO," . $ins_cmp . ", SGD_TPR_RADICA, SGD_TPR_ESTADO,SGD_TPR_FORMATO)" .
               "VALUES ('$radiNumero', '$nombtipod', '$detatipod', '$terminot', " . $ins_vlr . ", " . $tpRadica . ", 1,$selFormato)";

            $rsIN = $db->conn->query($query);
            if ($rsIN) {
                $mensaje_err = "<HR><center><B><FONT COLOR=RED>Tipo Documental Creado<FONT></B></center><HR>";
            } else {
                $mensaje_err = "<HR><center><B><FONT COLOR=RED>Error al crear Tipo Documental</FONT></B></center><HR>";
            }
            $terminot = '' ;
            $nombtipod = '';
            $detatipod = '';
            ?>

  <script type="text/javascript" language="javascript">
    document.adm_tipodoc.nombtipod.value ='';
    document.adm_tipodoc.detatipod.value ='';
    document.adm_tipodoc.terminot.value ='';
  </script>

            <?php
        }
    }

    // Modificacion Datos Tipo Documental
    $nombtipod = strtoupper($nombtipod);
    if ($_POST['modi_tdoc'] && ($nombtipod != '') && ($codtdocI != 0)) {
        $isqlB = "select * from sgd_tpr_tpdcumento where upper(rtrim(sgd_tpr_name)) = upper(rtrim('$nombtipod')) and sgd_tpr_codigo != $codtdocI";
        # Selecciona el registro a actualizar
        $rs = $db->query($isqlB); # Executa la busqueda y obtiene el registro a actualizar.
        $radiNumero = $rs->fields["SGD_TPR_CODIGO"];
        if ($radiNumero != '') {
            $mensaje_err = "<HR><center><B><FONT COLOR=RED>El Tipo Documento < $nombtipod > YA EXISTE PARA EL C&Oacute;DIGO < $radiNumero > <BR>  VERIFIQUE LA INFORMACION E INTENTE DE NUEVO</FONT></B></center><HR>";
        } else {
            $conteo = count($matriz);
            for ($j = 0; $j < $conteo; $j++) {
                $cadena .= $matriz1[$j] . "=" . $matriz2[$j] . ",";
            }
            if ($indiTRD == "SI") {
                $nombtipod = strtolower(trim($nombtipod));
            }
            $nombtipod = strtoupper($nombtipod);
            $query = "	update  SGD_TPR_TPDCUMENTO
                                        set SGD_TPR_NAME ='$nombtipod',
                                        SGD_TPR_DESCRIP ='$detatipod',
                                        $cadena
                                        SGD_TPR_TERMINO = '$terminot',
                                        SGD_TERMINO_REAL = '$terminot',
                                        SGD_TPR_ESTADO = 1,
                                        sgd_tpr_radica=$tpRadica,
                                        sgd_tpr_formato=$selFormato
                                        where  sgd_tpr_codigo = $codtdocI ";
            $rsIN = $db->conn->query($query);
            $terminot = '' ;
            $nombtipod = '';
            $detatipod = '';
            $cadena = '';
            $mensaje_err = "<HR><center><B><FONT COLOR=RED>SE MODIFIC&Oacute; EL TIPO DOCUMENTAL</FONT></B></center><HR>";
            ?>

    <script type="text/javascript" language="javascript">
      document.adm_tipodoc.nombtipod.value ='';
      document.adm_tipodoc.detatipod.value ='';
      document.adm_tipodoc.terminot.value ='';
    </script>

            <?php
        }
    }

    echo $mensaje_err;
    include_once "$ruta_raiz/trd/lista_tiposdocu.php";
    ?>
</form>

<p>
  <?=$mensaje_err?>
</p>
</body>
</html>
