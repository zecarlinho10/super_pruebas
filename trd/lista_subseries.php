<?php
  session_start();
  /*
   * Lista Subseries documentales
   * @autor Jairo Losada
   * @fecha 2009/06 Modificacion Variables Globales.
   */
  foreach ($_GET as $key => $valor)   ${$key} = $valor;
  foreach ($_POST as $key => $valor)   ${$key} = $valor;
  $krd = $_SESSION["krd"];
  $dependencia = $_SESSION["dependencia"];
  $usua_doc = $_SESSION["usua_doc"];
  $codusuario = $_SESSION["codusuario"];
  if (!$ruta_raiz) $ruta_raiz= "..";
  $sqlFechaDocto = $db->conn->SQLDate("Y-m-D H:i:s A","mf.sgd_rdf_fech");
  $sqlSubstNombS = $db->conn->substr."(SGD_SBRD_NAME, 0, 40)";
  $sqlSubstDescS = $db->conn->substr."(SGD_SBRD_DESCRIP, 0, 40)";
  $sqlFechaD = $db->conn->SQLDate("Y-m-d H:i A","SGD_SBRD_FECHINI");
  $sqlFechaH = $db->conn->SQLDate("Y-m-d H:i A","SGD_SBRD_FECHFIN");
  $isqlC = 'select
            SGD_SBRD_CODIGO AS "CODIGO",
            '.$sqlSubstNombS.' AS "SUBSERIE",
            '.$sqlSubstDescS.' AS "DESCRIPCION",
            '.$sqlFechaD.' as "DESDE",
            '.$sqlFechaH.' as "HASTA"
            from SGD_SBRD_SUBSERIERD
            where
              SGD_SRD_CODIGO = '.$codserie.
              $whereBusqueda .'
            order by  '. $sqlSubstNombS;
  error_reporting(7);
?>

<br><br>
<table class=borde_tab width='100%' cellspacing="5">
  <tr>
    <td class=titulos2><center>SUBSERIES DOCUMENTALES</center></td>
  </tr>
</table>
<br>

<table><tr><td></td></tr></table>
<br>

<table width="850" class="table table-bordered table-hover dataTable smart-form" cellspacing="5">
  <tr class=tpar>
    <td class=titulos3 align=center>CODIGO</td>
    <td class=titulos3 align=center>NOMBRE</td>
    <td class=titulos3 align=center>DESCRIPCION</td>
    <td class=titulos3 align=center>DESDE</td>
    <td class=titulos3 align=center>HASTA</td>
  </tr>

  <?php
    $rsC=$db->query($isqlC);
    while(!$rsC->EOF){
      $tsub      = $rsC->fields["CODIGO"];
      $nsubserie = $rsC->fields["SUBSERIE"];
      $dsubserie = $rsC->fields["DESCRIPCION"];
      $fini      = $rsC->fields["DESDE"];
      $ffin      = $rsC->fields["HASTA"];
  ?>

  <tr class=paginacion>
    <td align=center> <?=$tsub?> </td>
    <td align=left> <?=$nsubserie?> </td>
    <td align=left> <?=$dsubserie?> </td>
    <td align=center> <?=$fini?> </td>
    <td align=center> <?=$ffin?> </td>
  </tr>

  <?
      $rsC->MoveNext();
    }
  ?>
</table>
