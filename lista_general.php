<?php

/**
* @author Jairo Losada   <jlosada@gmail.com>
* @author Cesar Gonzalez <aurigadl@gmail.com>
* @license  GNU AFFERO GENERAL PUBLIC LICENSE
* @copyright

OrfeoGpl versión Argo 1.0 Models are the data definition of SIIM2 Information System
Copyright (C) 2013 Infometrika Ltda.
Copyright (C) 2018 Fundación Correlibre.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU Affero General Public License as published by
the Free Software Foundation, either version 3 of the License, or
any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU Affero General Public License for more details.

You should have received a copy of the GNU Affero General Public License
along with this program.  If not, see <http://www.gnu.org/licenses/>.
*/

session_start();

    $ruta_raiz = ".";
if (!$_SESSION['dependencia']) {
    header("Location: $ruta_raiz/cerrar_session.php");
}

  require_once("$ruta_raiz/include/db/ConnectionHandler.php");
  require_once("$ruta_raiz/include/tx/Metadatos.php");
  require_once("$ruta_raiz/config.php");


$lkGenerico = "&usuario=$krd&nsesion=" . trim(session_id()) . "&nro=$verradicado" . "$datos_envio";

    $sqlremitente = "select SGD_DIR_NOMBRE, SGD_DIR_NOMREMDES from SGD_DIR_DRECCIONES t where t.radi_nume_radi = '$numrad'";
    $rsRemitente = $db->conn->Execute($sqlremitente);
    $SGD_DIR_NOMBRE = $rsRemitente->fields['SGD_DIR_NOMREMDES'];
    $isqlDepR = "SELECT RADI_DEPE_ACTU,RADI_USUA_ACTU, RADI_DATO_001, RADI_DATO_002 from radicado	WHERE RADI_NUME_RADI = '$numrad'";
    $rsDepR = $db->conn->Execute($isqlDepR);
    $coddepe = $rsDepR->fields['RADI_DEPE_ACTU'];
    $codusua = $rsDepR->fields['RADI_USUA_ACTU'];
    $radi_dato_001 = $rsDepR->fields['RADI_DATO_001'];
    $radi_dato_002 = $rsDepR->fields['RADI_DATO_002'];
    $ind_ProcAnex = "N";
?>

<SCRIPT>
function regresar() {   //window.history.go(0);
    window.location.reload();
  //window.location.href='<a href="#" ></a>'
}
function anexoRapido(n_radicado){
    window.location.href = window.location+'&recargartab=true#tabs-c';
}
function CambiarE(est,numeroExpediente) {
        window.open("<?=$ruta_raiz?>/archivo/cambiar.php?<?=session_name()?>=<?=session_id()?>&numRad=<?=$verrad?>&expediente="+ numeroExpediente +"&est="+ est +"&","Cambio Estado Expediente","height=100,width=100,scrollbars=yes");
}

function modFlujo(numeroExpediente,texp,codigoFldExp)
{

window.open("<?=$ruta_raiz?>/flujo/modFlujoExp.php?<?=session_name()?>=<?=session_id()?>&codigoFldExp="+codigoFldExp+"&numRad=<?=$verrad?>&texp="+texp+"&ind_ProcAnex=<?=$ind_ProcAnex?>&codusua=<?=$codusua?>","TexpE<?=$fechaH?>","height=250,width=750,scrollbars=yes");
}

function verVinculoDocto(){
    window.open("./vinculacion/mod_vinculacion.php?verrad=<?=$verrad?>&codusuario=<?=$codusuario?>&dependencia=<?=$dependencia?>","Vinculacion_Documento","height=500,width=750,scrollbars=yes");
}
function update_cExp(){
    $.post("<?=$ruta_raiz?>/include/tx/comiteExpertos.php",{numRad: <?=$numrad?>});
}
function cambiarFechaVencimiento(){

window.open("<?=$ruta_raiz?>/tx/cambiarFechaVencimiento.php?<?=session_name()?>=<?=session_id()?>&radi_fech_vcmto=<?=$radi_fech_vcmto?>&numRad=<?=$verrad?>&codusua=<?=$codusua?>","TexpE<?=$fechaH?>","height=250,width=750,scrollbars=yes");


}

</script>
<BODY>
<table class="table bordered">
<tr  >
<td class="tdprincipal"><small><b>Asunto</b></small></td><td><small><?=$ra_asun ?></small></td>
<td class="tdprincipal"><small><b>Fecha </b></small></td><td><small><?=$radi_fech_radi ?>&nbsp;&nbsp;</small></td>

<td class="tdprincipal"><small><b>Fecha Vencimiento</b></small></td><td><small> <?=$radi_fech_vcmto ?> &nbsp;&nbsp;</small>
 <?php
    if ($verradPermisos == "Full" && $codusuario == 1) {
        ?>
<input type=button name=CambiarFechaV value='...'  class='btn btn-primary btn-xs btn-rd'  onClick='cambiarFechaVencimiento();'>
    <?php } ?>
</td>


</tr>
<tr  cellspace=0 cellpad=0>
<td class="tdprincipal"><small><b>  Folios</b></small></td><td><small><?=$radi_nume_folio?></small></td><td class="tdprincipal"><small><b>   Anexos</b></small></td><td><small> <?=$radi_nume_anexo?></small></td>
<?php
if ($_SESSION["permPrioritario"] >= 1) {
    ?>
<td class="tdprincipal"><small>Prioritario</small></td>
<td class='listado2' >
     <?=$prioritario == 't' ? 'Sí' : 'No'?>
    <input type=button name=mostrar_causal value='...' class='btn btn-primary btn-xs btn-rd' onClick="window.open('<?=$ruta_raiz?>/prioridad.php?numRad=<?=$verrad?>&nivelRad=<?=$prioritario == 't' ? 1 : 0?>','Cambio nivel de prioridad', 'height=220, width=300,left=350,top=300')">
</td>
<?php } else {?>
    <td   align="right" height="25" class="titulos2">&nbsp;</td>
    <td class='listado2'>&nbsp;</td>
<?php }?>
</tr>
<tr>
<td class="tdprincipal"><small><b>
Descripci&oacute;n Anexos</b></small></td><td><small> <?=$radi_desc_anex ?></small></td><td class="tdprincipal"><small><b> Anexo/Asociado</b></small></td><td><small>
    <?PHP
    if ($radi_tipo_deri != 1 and $radi_nume_deri) {
        echo $radi_nume_deri;
             /*
          * Modificacion acceso a documentos
          * @author Liliana Gomez Velasquez
          * @since 10 noviembre 2009
         */
         $resulVali = $verLinkArchivo->valPermisoRadi($radi_nume_deri);
        $verImg = $resulVali['verImg'];
        if ($verImg == "SI") {
               echo "<br>(<a class='vinculos' href='$ruta_raiz/verradicado.php?verrad=$radi_nume_deri &session_name()=session_id()' target='VERRAD$radi_nume_deri_" . date("Ymdhi") . "'>Ver Datos</a>)";
        } else {
             echo "<br>(<a class='vinculos' href='javascript:noPermiso()'> Ver Datos</a>)";
        }
    }
    if (($verradPermisos == "Full" and $coddepe != '999') or $datoVer == "985") {
        ?>
        <input type=button name=mostrar_anexo value='...'  class="btn btn-primary btn-xs btn-rd" onClick="verVinculoDocto();">
        <?php
    }
    ?>
</small></td  ><td class="tdprincipal"><small><b>Referencia / Oficio</b></small></td><td><small><?=$cuentai ?></small></td>
</tr>

    <?php
        $muniCodiFac = "";
        $dptoCodiFac = "";
    if ($sector_grb == 6 and $cuentai and $espcodi) {
        if ($muni_us2 and $codep_us2) {
            $muniCodiFac = $muni_us2;
            $dptoCodiFac = $codep_us2;
        } else {
            if ($muni_us1 and $codep_us1) {
                $muniCodiFac = $muni_us1;
                $dptoCodiFac = $codep_us1;
            }
        }
        ?>
        <a href="./consultaSUI/facturacionSUI.php?cuentai=<?=$cuentai?>&muniCodi=<?=$muniCodiFac?>&deptoCodi=<?=$dptoCodiFac?>&espCodi=<?=$espcodi?>" target="FacSUI<?=$cuentai?>"><span class="vinculos">Ver Facturacion</span></a>
        <?php
    }
    ?>
<tr><td class="tdprincipal"><small><b>Imagen</b></small></td><td><small>    <span class='vinculos'><?=$imagenv ?></span> </small></td>

<?php

$isql = "SELECT * FROM sgd_rad_metadatos
inner join sgd_prc_proceso
on sgd_prc_proceso.sgd_prc_codigo = sgd_rad_metadatos.rad_meta_proceso
where rad_meta_etapa=2 and radi_nume_radi=$numrad";

$rsAnexos = $db->query($isql);
//si la entidad no es electricaribe no se deja el campo: Estado Actual ya que este
//campo se usa cuando hay flujos documentales pero en este caso no se utiliza, por lo que  es mejor ocultarlo.
if ($entidad != "ELECTRICARIBE") {
    ?>
<td class="tdprincipal"><small><b>Estado Actual</b></small></td>
<td>
  <small>
        <span ><?=$descFldExp?></span>&nbsp;&nbsp;&nbsp;
        <?php
        if ($verradPermisos == "Full" or $datoVer == "985") {
            ?>
  <input type=button name=mostrar_causal value='...' class="btn btn-primary btn-xs btn-rd" onClick="modFlujo('<?=$numExpediente?>',<?=$texp?>,<?=$codigoFldExp?>)">
            <?php
        }
        ?>
    </small>
  </td>
<?php  }?>

  <td class="tdprincipal">
   <small><b>Nivel de Seguridad</b></small>
    </td>
    <td>
    <small>
    <?php
    if ($nivelRad == 0) {
        echo "P&uacute;blico";
    } elseif ($nivelRad == 2) {
        echo "Restringido a Acceso CCD y propietario";
    } elseif ($nivelRad == 3) {
        echo "Reservado";
    } elseif ($nivelRad == 1) {
        echo "Confidencial: Solo propietario.";
    }
    if (($verradPermisos == "Full" and $coddepe != '999') or $datoVer == "985") {
        $varEnvio = "&numRad=$verrad&nivelRad=$nivelRad";
        ?>
        <input type=button name=mostrar_causal value="..." class="btn btn-primary btn-xs btn-rd" onClick="window.open('<?=$ruta_raiz?>/seguridad/radicado.php?<?=$varEnvio?>','Cambio Nivel de Seguridad Radicado', 'height=270, width=600,left=350,top=300')" >
        <?php
    }
    ?>
 </small>
 </td>
        <td class='tdprincipal'><small><b>Código de Verificación </b></small></td>
        <td><small><?=$sgd_rad_codigoverificacion;?><small></td>
</TR>
    <TR>
    <td class="tdprincipal"><small><b>Clasificaci&oacute;n Documental</b></small></td><td><div class="centrar">
  <table class="table2">
  <td>
  <small>
    <?php
    if (!$codserie) {
        $codserie = "0";
    }
    if (!$tsub) {
        $tsub = "0";
    }
    if (trim($val_tpdoc_grbTRD) == "///") {
        $val_tpdoc_grbTRD = "";
    }
    ?>
        <?=$serie_nombre ?><font color=black><br></font><?=$subserie_nombre ?><font color=black><br></font><?=$tpdoc_nombreTRD ?>

    </td>
    <?php
    if (($verradPermisos == "Full" and $coddepe != '999') or $datoVer == "985" or $dependencia == '999') {
        ?>
    <td>
          <input type=button name=mosrtar_tipo_doc2 title="Asigne una TRD a su documento." value='...' class="btn btn-primary btn-xs btn-rd" onClick="ver_tipodocuTRD(<?=$codserie?>,<?=$tsub?>);">
      </td>


        </small>
      </table>
    </div>
      </td>
        <?php
        $termino = $db->conn->Execute("select SGD_TPR_TERMINO from sgd_tpr_tpdcumento tp, radicado r where tp.SGD_TPR_CODIGO=r.TDOC_CODI and r.radi_nume_radi=$verrad");
        $termino = $termino->fields["SGD_TPR_TERMINO"]?>
        <td class="tdprincipal"><small><b>Término </b></small></td><td><small><?=$termino?></small></td>
        <?php
        if ($verradPermisos == "Full"  or $datoVer == "985") { ?>
              <!--<input type=button name="mostrar_causal" value="..." class="btn btn-primary btn-xs" onClick="window.open(<?=$datosEnviar?>,'Tipificacion_Documento','height=300,width=750,scrollbars=no')">-->
            <?php
        }
    }
    if ($verradPermisos == "Full" and $coddepe != '999') {
        $isql = "SELECT RAD_META_PROCESO FROM sgd_rad_metadatos
                 WHERE radi_nume_radi=$numrad";
        $rs = $db->query($isql);

        $procesoMetadato="";
        $metadato="NO PQR";

        while (!$rs->EOF) {
            $procesoMetadato=$rs->fields['RAD_META_PROCESO'];
            break;
        }
        if($procesoMetadato==1){
            $metadato="PQR";
        }
        else if($procesoMetadato==2){
            $metadato="IUIT";
        }

        $varEnvio = "&numRad=$verrad&nivelRad=$nivelRad";
        ?>
         <td class="tdprincipal"><small><b>Proceso </b></small></td><td><small><?=$metadato?></small></td>
        <td>
        <input type=button name=mostrar_causal title="Cambien el tipo de solicitud." value="..." class="btn btn-primary btn-xs btn-rd" onClick="window.open('<?=$ruta_raiz?>/seguridad/proceso.php?<?=$varEnvio?>','Cambio Nivel de Seguridad Radicado', 'height=270, width=600,left=350,top=300')" >
        </td>
        <?php
    }
    ?>
   
</small>
</td><td></td><td></td></tr>
</table></table>

<!---__________________ pedazo para mostrar datos de facturacion          _________________        -->
    <!---__________________antiguos puestos en el campo metadatos en radicado _________________        -->

<?php
if (!empty($radMetaDatos)) {
    ?>
<table class="table bordered">
<tr  >

    <?php
    $iCol = 0;
  //var_dump($radMetaDatos);
    foreach ($radMetaDatos as $field => $value) {
        if ($iCol >= 4) {
            $iCol = 0;
            ?>
    </tr><tr>
            <?php
        }
        ?>
     <td class="tdprincipal"><small><b><?=ucwords($field)?></b></small></td><td><small><?=$value ?></small></td>
        <?php
        $iCol++;
    }
    ?>

</tr>
</table>
    <?php
}

?>
<!---__________________ pedazo para mostrar datos de facturacion          _________________        -->
<!---__________________ puestos en la tabla de projects filtrando         _________________        -->
<!---__________________ el radicado                                        _________________        -->

<?php

$isql = "SELECT * FROM sgd_rad_metadatos
inner join sgd_prc_proceso
on sgd_prc_proceso.sgd_prc_codigo = sgd_rad_metadatos.rad_meta_proceso
where rad_meta_etapa=1 and radi_nume_radi=$numrad";

$rs = $db->query($isql);

while (!$rs->EOF) {
        $info = json_decode($rs->fields['RAD_META_DATOS']);
	$proceso_metadatos = $rs->fields['SGD_PRC_CODIGO'];

    ?>
        <h2>Datos del proceso de <?=$rs->fields['SGD_PRC_DESCRIP']?> (<?=$tpdoc_nombreTRD ?>) </h2>
        <table class="table bordered">
        <tr>
    <?php
        $iCol = 0;
        //var_dump($radMetaDatos);
    foreach ($info as $field => $value) {
	    $isql="select distinct field_description,list_label,list_value 
		    from  fields f left join choices c on upper(f.field_choicename)=upper(c.list_name) 
		    left join projects p on c.project_id=p.id and p.id=f.project_id 
		    where p.proceso=$proceso_metadatos and p.etapa=1 and list_value='$value' and field_id='$field';";
       $rsf=$db->query($isql);
       if(!$rsf->EOF){
            $field=$rsf->fields['FIELD_DESCRIPTION'];
            $value=is_null($rsf->fields['LIST_LABEL'])?$value:$rsf->fields['LIST_LABEL'];
 	}
        if ($iCol >= 4) {
            $iCol = 0;
            ?>
                </tr>
                <tr>
            <?php
        }
        ?>
            <td class="tdprincipal"><small><b><?=ucwords($field)?></b></small></td>
            <td><small><?=$value ?></small></td>
        <?php
        $iCol++;
    }
    ?>

    </tr>
    </table>

    <?php
    $rs->MoveNext();
}
function pintarMetaHijos($rs)
{
    //var_dump($rs);
    while (is_object($rs) && !$rs->EOF) {
        $info = json_decode($rs->fields['RAD_META']);
        echo "<h3> Datos del radicado " . $rs->fields['RADI_NUME'] . " (" . $rs->fields['TD_DESCRIP'] . ") </h3>";
        echo '<table class="table bordered">';
        echo "<tr>";
        $iCol = 0;
        foreach ($info as $field => $value) {
            if ($iCol >= 4) {
                $iCol = 0;
                echo "</tr>";
                echo "<tr>";
            }
            echo "<td class='tdprincipal'><small><b>" . ucwords($field) . "</b></small></td>";
            echo "<td><small>" . $value . "</small></td>";
            $iCol++;
        }
        echo "</tr></table>";
        $rs->MoveNext();
    }
}
// ----------Se buscan los radicados de hijos para cada radicado
$sqlBaseRadHijos = "select jsonb_object_agg(rad_meta_datos::jsonb) rad_meta, m.radi_nume_radi radi_nume, min(sgd_tpr_name) td_descrip  from sgd_rad_metadatos m left outer join (select radi_nume_radi,tdoc_codi from radicado) r on m.radi_nume_radi=r.radi_nume_radi left outer join sgd_tpr_tpdcumento t on r.tdoc_codi = t.sgd_tpr_codigo  where m.radi_nume_radi in (select radi_nume_radi from radicado r where r.radi_nume_deri=$verrad ) group by m.radi_nume_radi; ";

?>

<!---__________________ pedazo para mostrar boton de llenar datos anexos de facturacion _________________        -->
<?php

    $sqlprocess = "  select id from projects where proceso = ( select rad_meta_proceso from sgd_rad_metadatos where radi_nume_radi=" . $verrad . " and rad_meta_etapa=1) and etapa =2";

    //$db->conn->debug = true;
    $rs = $db->query($sqlprocess);
if (!$rs->EOF) {
    $idForm = $rs->fields['ID'];
  //      $_SESSION['RADI_NUME_RADI_FORM']=$verrad;
}

if (!empty($idForm)) {
    if (($verradPermisos == "Full" and $coddepe != '999') or $datoVer == "985" or $dependencia == '999') {
        ?>

   <button class="btn btn-primary" onClick="MyWindow=window.open('survey/index.php?mod=survey&controlador=Survey&accion=view&id=<?php echo $idForm; ?>&radinume=<?php echo $verrad; ?>','MyWindow', 'height=300', 'width=400'); return false;" type="button" data-toggle="collapse" data-target="#collapseExample" aria-controls="collapseExample">
    Llenar campos especiales del proceso
   </button>
 <br><br>

        <?php
    }
}
?>
<!---__________________ pedazo para mostrar datos anexos de facturacion _________________        -->
<?php




while (!$rsAnexos->EOF) {
        $info = json_decode($rsAnexos->fields['RAD_META_DATOS']);

    ?>
    <h1><?=$rsAnexos->fields['SGD_PRC_DESCRIP']?> - Anexos</h1>
    <table class="table bordered">
    <tr>
      <?php
        $iCol = 0;
        //var_dump($radMetaDatos);
	foreach ($info as $field => $value) {
		$isql="select distinct field_description,list_label,list_value 
	               from  fields f left join choices c on upper(f.field_choicename)=upper(c.list_name) 
	               left join projects p on c.project_id=p.id and p.id=f.project_id 
	               where p.proceso=$proceso_metadatos and p.etapa=2 and list_value='$value' and field_id='$field';";
		       $rsf=$db->query($isql);
		       if(!$rsf->EOF){
	                   $field=$rsf->fields['FIELD_DESCRIPTION'];
	                  $value=is_null($rsf->fields['LIST_LABEL'])?$value:$rsf->fields['LIST_LABEL'];
			}

            if ($iCol >= 4) {
                $iCol = 0;
                ?>
          </tr>
          <tr>
                <?php
            }
            ?>
    <td class="tdprincipal"><small><b><?=ucwords($field)?></b></small></td>
    <td><small><?=$value ?></small></td>
            <?php
            $iCol++;
        }
        ?>

    </tr>
    </table>

    <?php
    $rsAnexos->MoveNext();
}
$metaHijosAnex = $db->query($sqlBaseRadHijos);

pintarMetaHijos($metaHijosAnex);

?>
</form>

<!--    espaciooooooooooooooooooooooooooooooooooooooooooooo         -->



  <table width="80%" class="table table-bordered ">
    <tr>
      <th  class='alert-info pr2'>Nombre </th>
      <th  class='alert-info pr2'>Persona </th>
      <th  class='alert-info pr2'>Direccion</th>
      <th  class='alert-info pr2'>Ciudad / Departamento</th>
      <th  class='alert-info pr2'>Mail</th>
      <th  class='alert-info pr2'>Telefono</th>
    </tr>

<?php

  $isql = "select a.* from sgd_dir_drecciones a where a.RADI_NUME_RADI=$verrad";

  //$db->conn->debug = true;

  $rs = $db->query($isql);

  //$db->conn->debug = false;

  include_once "$ruta_raiz/jh_class/funciones_sgd.php";
  $iReg = 1;
  $metaDatosRAD;
while (!$rs->EOF) {
    $nombres     = $rs->fields["SGD_DIR_NOMREMDES"];
    $nombre      = $rs->fields["SGD_DIR_NOMBRE"];
    $dirD        = $rs->fields["SGD_DIR_DIRECCION"];
    $dirMail     = $rs->fields["SGD_DIR_MAIL"];
    $dirTelefono = $rs->fields["SGD_DIR_TELEFONO"];
    $dptoCodigo  = $rs->fields["DPTO_CODI"];
    $muniCodigo  = $rs->fields["MUNI_CODI"];
    $idPais      = $rs->fields["ID_PAIS"];
    $dirMetaDatos = json_decode($rs->fields["META_DATOS"]);

    $a = new LOCALIZACION($idPais . "-" . $dptoCodigo, $muniCodigo, $db);
    $dpto_nombre  = $a->departamento;
    $muni_nombre    = $a->municipio;
    ?>
    <tr class="alert alert-secondary">
    <td ><span data-toggle="collapse" data-target="#collapseExample<?=$iReg?>">+</span>
    <?=$nombre  ?></td>
    <td><?=$nombres ?></small></td>
    <td><?=$dirD ?></td>
    <TD><?=$muni_nombre?>/<?=$dpto_nombre?></TD>
          <td><?=$dirMail ?></small></td>
    <td><?=$dirE?></td>
    <td><?=$dirT?></td>
    </tr>
    <?php
    if (!empty($dirMetaDatos)) {
        ?>
      <tr id="#collapseExample<?=$iReg?>">
      <td></td>
      <td colspan="50" >
      <div >
        <?php
        foreach ($dirMetaDatos as $field => $value) {
            echo "<b>" . ucwords($field) . " :</b> $value ";
        }
        ?>
        </div>
        </td>
        </tr>


    <?php } ?>


    <?php
      $iReg++;
      $rs->MoveNext();
}
?>
    <tr>
      <td> <?=$nombret_us3 ?> -- <?=$cc_documento_us3?></small></td>
      <td> <?=$direccion_us3 ?></small></td>
      <td> <?=$dpto_nombre_us3 . "/" . $muni_nombre_us3 ?></small></td>
      <td><?=$email["x3"] ?> </small></td>
      <td><?=$telefono["x3"] ?> </small></td>
    </tr>

  </table>


<table width="150" class="table table-bordered ">
<?php
if (trim($radi_dato_001)) {
    ?>
    <tr>
     <th  class='alert-info'>Apoderado </th><td><?=$radi_dato_001?></td>
    </tr>
    <?php
}
if (trim($radi_dato_002)) {
    ?>
    <tr>
     <th  class='alert-info'>Demandante</th><td><?=$radi_dato_002?></td>
    </tr>
    <?php
}
?>
</table>
