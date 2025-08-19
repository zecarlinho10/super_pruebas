<?php

function get_path($radi_nume_radi, $ruta_raiz){

    $ln = $_SESSION["digitosDependencia"];
    $radicado = strval($radi_nume_radi);
    $path = "$ruta_raiz/bodega/".substr($radicado,0,4)."/".ltrim(substr($radicado,4,intval($ln)),"0")."/".$radicado;
    if (file_exists($path.".pdf")){
        return $path.".pdf";
    }
    elseif(file_exists($path.".html")) {
        return $path.".html";
    }
    else{
        return false;
    }

}

/* 
 
Función que calcula el total de folios de un radicado mas sus anexos
input--> Numero del radicado
output --> Cantidad de folios del radicado y sus anexos
*/

function get_total_folios($radi_nume_radi, $ruta_raiz){
    $ln = $_SESSION["digitosDependencia"];
    $folios_radicado = get_num_folios(get_path($radi_nume_radi, $ruta_raiz));

    include_once "$ruta_raiz/include/db/ConnectionHandler.php";
    $db = new ConnectionHandler("$ruta_raiz");


    $sql = "SELECT 
                a.anex_codigo AS DOCU
                ,a.anex_nomb_archivo AS NOMBRE   
            FROM  
                anexos a LEFT JOIN anexos_tipo AT ON a.anex_tipo=at.anex_tipo_codi
                LEFT JOIN radicado rsal ON (a.radi_nume_salida=rsal.radi_nume_radi)
                LEFT JOIN sgd_tpr_tpdcumento tpr ON (a.sgd_tpr_codigo=tpr.sgd_tpr_codigo)
                ,usuario u
            WHERE 
                anex_radi_nume=$radi_nume_radi
            AND a.anex_codigo LIKE '$radi_nume_radi%'
            AND a.anex_creador=u.usua_login AND a.anex_borrado='N'";

    $rs = $db->conn->GetArray($sql);

    foreach($rs as $val){
        $prueba = "$ruta_raiz/bodega/".(substr(trim($val["DOCU"]),0,4))."/".intval(substr(trim($val["DOCU"]),4,$ln))."/docs/".trim($val["NOMBRE"]);
        $folios_radicado = $folios_radicado + get_num_folios($prueba);
    }

    return $folios_radicado;
}

?>
