<?php
  if($temaCambiado){
    $ultimoIdTema = $temaCambiado;
    $_POST["tema_".($temaCambiado+1)]="";$_POST["tema_".($temaCambiado+2)]="";$_POST["tema_".($temaCambiado+3)]="";$_POST["tema_".($temaCambiado+4)]="";
    $_POST["tema_".($temaCambiado+5)]="";
     $idTema = $temaCambiado;
  }

  $iSql = "SELECT  sgd_cadd_descript,id, sgd_cadd_id_parent, sgd_cadd_comentarios,
       sgd_cadd_termino, sgd_cadd_tipotermino, depe_codi_asigna, usua_doc_asigna,
       autg_id_asigna, sgd_cadd_vistaweb
  FROM sgd_cadd_clasificacionadicional
  WHERE sgd_cadd_id_parent=0 and id<>0 and sgd_cadd_vistaweb = true
   order by sgd_cadd_order, sgd_cadd_descript, id
  ";
  // order by  array_position(ARRAY[7, 6, 14, 3, 16], id), sgd_cadd_descript
  //";
  //$db->conn->debug = true;
  $rs = $db->conn->Execute($iSql);

  $selectHtml = $rs->GetMenu2("tema_1", $tema_1, "0:----- Seleccione ----",false,false
                              ,"id='tema_1' class='form-control field select maximun' onChange='cambioTema(1);' required style=\"width: 80%;\"");

  if($rs->fields["DEPE_CODI_ASIGNA"]) $_SESSION["depeCodiAsigna"] = $rs->fields["DEPE_CODI_ASIGNA"];
  if($rs->fields["USUA_DOC_ASIGNA"]) $_SESSION["usuaCodiAsigna"] = $rs->fields["USUA_DOC_ASIGNA"];

  $idTema = 1;

  $ultimoIdTema = $tema_1;

  $htmlTemas = "
 <div class='form-group'>
  <div class='col-md-12'>
    <label class='control-label' id='title_tipoPoblacion'
      for='tipoPoblacion'>
    </label>
      $selectHtml
    </div>
  </div> ";

if($tema_1) $arrTemas[1]=$tema_1;
if($idTema>=2){
  $arrTemas = jsonDecode($jsonArrTemas);
}
if(!$idTema) $idTema=1;
$i=1;
while($i <= $idTema){
  $i++;
  $iAnt = $i-1;
   $iSql = "SELECT  sgd_cadd_descript,id, sgd_cadd_id_parent, sgd_cadd_comentarios,
        sgd_cadd_termino, sgd_cadd_tipotermino, depe_codi_asigna, usua_doc_asigna,
        autg_id_asigna, sgd_cadd_vistaweb, sgd_cadd_linkweb, sgd_cadd_ayudahtml,
        project_id
   FROM sgd_cadd_clasificacionadicional
   WHERE id=".$_POST["tema_".$iAnt]."
   order by sgd_cadd_order, sgd_cadd_descript, id";
   //$db->conn->debug = true;
   $rs = $db->conn->Execute($iSql);
   $descripcionSel             = $rs->fields["SGD_CADD_DESCRIPT"];
   $descripcionComentarios     = $rs->fields["SGD_CADD_COMENTARIOS"];
   if($rs->fields["DEPE_CODI_ASIGNA"]) $_SESSION["depeCodiAsigna"] = $rs->fields["DEPE_CODI_ASIGNA"];
   if($rs->fields["USUA_DOC_ASIGNA"]) $_SESSION["usuaCodiAsigna"] = $rs->fields["USUA_DOC_ASIGNA"];
   $linkWeb="";
   $ayudaHtml="";
   if($rs->fields["SGD_CADD_LINKWEB"]){
     $linkWeb = $rs->fields["SGD_CADD_LINKWEB"];
   }
   if($rs->fields["SGD_CADD_AYUDAHTML"]){
     $ayudaHtml = $rs->fields["SGD_CADD_AYUDAHTML"];
   }
   if($rs->fields['PROJECT_ID']){
       $formularioDinamico=$rs->fields['PROJECT_ID'];
   }
   $divHelp = '<hr><div class="alert alert-info" >
     <strong>'.$descripcionSel.'</strong>
           '.$descripcionComentarios.'
       </div>';

   $iSql = "SELECT  sgd_cadd_descript,id, sgd_cadd_id_parent, sgd_cadd_comentarios,
        sgd_cadd_termino, sgd_cadd_tipotermino, depe_codi_asigna, usua_doc_asigna,
        autg_id_asigna, sgd_cadd_vistaweb, sgd_cadd_linkweb, sgd_cadd_ayudahtml
   FROM sgd_cadd_clasificacionadicional
   WHERE sgd_cadd_id_parent=".$_POST["tema_".$iAnt]." and id<>0
    order by sgd_cadd_order, sgd_cadd_descript, id";
   //$db->conn->debug = true;
   $rs = $db->conn->Execute($iSql);
   $htmlTemas .= $divHelp;
   $varTema = $_POST["tema_".$iAnt];
   if($varTema){
       if(!$rs->EOF){
           $selectHtml = $rs->GetMenu2("tema_$i", $_POST["tema_".$i], "0:----- Seleccione ----",false,false
                                       ,"id='tema_$i' class='form-control field select maximun' required style=\"width: 80%;\" onChange='cambioTema($i);'");
           if($_POST["tema_".$i] || $i==$idTema) $idTema++;
           $ultimoIdTema = $_POST["tema_".$iAnt];
           $htmlTemas .="
    <a name='tema_$i'></a>
   <div class='form-group'>
    <div class='col-md-12'>
     <label class='control-label' id='title_tipoPoblacion'
       for='tipoPoblacion'>
     </label>
       $selectHtml
     </div>
   </div>
   ";
           $ultimoIdTema = $_POST["tema_".$idTema];
       }
   }
}

$jsonArrTemas = json_encode($arrTemas);
?>
