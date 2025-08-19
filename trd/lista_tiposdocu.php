<?php
  session_start();
  /*
   * Lista Subseries documentales
   * @autor Jairo Losada
   * @fecha 2009/06 Modificacion Variables Globales.
   */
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
if (!$ruta_raiz) {
    $ruta_raiz = "..";
}
  $sqlFechaDocto = $db->conn->SQLDate("Y-m-D H:i:s A", "mf.sgd_rdf_fech");
  $sqlSubstNombS = $db->conn->substr . "(SGD_TPR_NAME, 0, 75)";
  $sqlSubstDescS = $db->conn->substr . "(SGD_TPR_DESCRIP, 0, 75)";

  $sql = "SELECT SGD_TRAD_CODIGO, SGD_TRAD_DESCR
          FROM SGD_TRAD_TIPORAD
          ORDER BY SGD_TRAD_CODIGO";
  $ADODB_COUNTRECS = true;
  $rs_trad = $db->query($sql);

if ($rs_trad->RecordCount() >= 0) {
    $til = "SGD_TPR_TP";
    $isqlC = 'select
              SGD_TPR_CODIGO AS "CODIGO"
              , ' . $sqlSubstNombS . ' AS "TIPOD"
              , ' . $sqlSubstDescS . ' AS "DESCD"
              ,SGD_TPR_TERMINO As "TERMINO"
              ,SGD_TPR_ESTADO as "ESTADO"
              ,SGD_TPR_FORMATO "FORMATO"
              ,SGD_TPR_RADICA,';
    $i = 0;
    while ($arr = $rs_trad->FetchRow()) {
        $cod .= $til . $arr['SGD_TRAD_CODIGO'] . " As " . '"' . $arr['SGD_TRAD_DESCR'] . '"' . ",";

        $titu .= "<td class=titulos3 align=center>";
        $titu .= strtoupper($arr['SGD_TRAD_DESCR']);
        $titu .= "</td>";

        $matriz[$i] = strtoupper($arr['SGD_TRAD_DESCR']);
        $i = $i + 1;
    }
    $cod = substr($cod, 0, strlen($cod) - 1);
    $isqlC .= $cod . ' from SGD_TPR_TPDCUMENTO ' . $whereBusqueda . ' order by  ' . $sqlSubstDescS;
    $rsC = $db->query($isqlC);
    while (!$rsC->EOF) {
        if ($rsC->fields["FORMATO"] == 1) {
            $formato = "Análogo";
        } elseif ($rsC->fields["FORMATO"] == 2) {
            $formato = "Digital";
        } elseif ($rsC->fields["FORMATO"] == 3) {
            $formato = "Análogo/Digital";
        } else {
            $formato = "Sin Formato";
        }
        $val .= "<tr class=paginacion>";
        $val .= "<td align='center'>" . $rsC->fields["CODIGO"] . "</td>";
        $val .= "<td align='left'>" . $rsC->fields["TIPOD"] . "</td>";
        $val .= "<td align='left'>" . $rsC->fields["DESCD"] . "</td>";
        $val .= "<td align='center'>" . $rsC->fields["TERMINO"] . "</td>";
        $conteo = count($matriz);

        for ($j = 0; $j < $conteo; $j++) {
            $tiene = $rsC->fields[$matriz[$j]] == 1 ? 'Si' : 'No';
            $val .= "<td align='center'>" . $tiene . "</td>";
          // $val .= "<td>".$rsC->fields[$matriz[$j]]."</td>";
        }

        $val .= '<td align="center">' . $rsC->fields["ESTADO"] . '</td>';
        $val .= "<td align='center'>" . $formato . "</td>";
        $val .= '<td align="center">' . $rsC->fields["SGD_TPR_RADICA"] . '</td></tr>';
        $rsC->MoveNext();
    }
}

  // else $tipos .= "<tr><td align='center'> NO SE HAN GESTIONADO TIPOS DE RADICADOS</td></tr>";
  $ADODB_COUNTRECS = false;
  error_reporting(7);
?>

<table class="table" width='100%' cellspacing="5">
  <tr>
    <br>
      <td class=titulos2><center>TIPOS DOCUMENTALES</center></td>
    <br>
  </tr>
</table>
<br>

<table><tr><td></td></tr></table>
<br>

<table width="850" class="table table-bordered table-hover dataTable smart-form" cellspacing="5">
  <tr class=tpar>
    <td class=titulos3 align='center'>CODIGO</td>
    <td class=titulos3 align='center'>NOMBRE</td>
    <td class=titulos3 align='center'>DESCRIPCION</td>
    <td class=titulos3 align='center'>TERMINO</td>
    <?php
      echo $titu;
    ?>
    <td class=titulos3 align='center'>ESTADO</td>
    <td class=titulos3 align='center'>FORMATO</td>
    <td class=titulos3 align='center'>Form Radica</td>
  </tr>
  <?php
    echo $val;
    ?>
</table>
