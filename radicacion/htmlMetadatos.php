<?php
$isql = "SELECT * FROM sgd_rad_metadatos
inner join sgd_prc_proceso
on sgd_prc_proceso.sgd_prc_codigo = sgd_rad_metadatos.rad_meta_proceso
where rad_meta_etapa=1 and radi_nume_radi=$nurad";
//echo $isql;
//$db->conn->debug = true;
$rs = $db->conn->query($isql);

$htmlMetadatos = "";
while (!$rs->EOF) {
        $info = json_decode($rs->fields['RAD_META_DATOS']);
	$proceso_metadatos = $rs->fields['SGD_PRC_CODIGO'];

    $htmlMetadatos .="
        <h4>Datos del proceso de ".$rs->fields['SGD_PRC_DESCRIP']."  </h4>
        <table >
        <tr>";
    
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
        if ($iCol >= 2) {
            $iCol = 0;
            
            $htmlMetadatos .="</tr>
                <tr>
                ";
        }
        if(ucwords($field)=="DESCRIPCION_DE_HECHOS"){
            $htmlDescHechos = "<table><tr><td ><small><b>".ucwords($field)."</b></small></td>
            <td><small>$value</small></td></tr></table>";
            $fieldDescHechos =  ucwords($field);   
        }else{
        $htmlMetadatos .= "<td ><small><b>".ucwords($field)."</b></small></td>
            <td><small>$value</small></td>";
        }
        $iCol++;
    }
    $htmlMetadatos .= "</tr>
    </table>$htmlDescHechos";
    $rs->MoveNext();
}