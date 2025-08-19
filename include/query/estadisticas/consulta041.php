<?php

$coltp3Esp = '"'.$tip3Nombre[3][2].'"';

if(!$orno) $orno=2;

$tmp_substr = $db->conn->substr;

$ln=$_SESSION["digitosDependencia"];

if($dependencia_busq != "99999") {
    $condicionF = " AND b.depe_codi = $dependencia_busq ";

    if(!empty($codus)){
        $condicionF .= " AND b.usua_codi = $codus ";
    }

} else {
    $condicionF = '' ;
}

if(empty($usActivos)){
    $condicionF .= " AND b.usua_esta = '1' ";
}

if(!empty($tipoRadicado)) {
    $condicionG = " and cast(h.radi_nume_radi as varchar) like '%$tipoRadicado' ";
} else {
    $condicionG = '' ;
}


if(!empty($doc_usa)){
    $condicionE = " AND h.usua_doc = '$doc_usa' ";
}

//Se incluye nuevo parametro de filtro para series subseries
$condSerie = "";
$condSubSerie = "";

if(!empty($whereSerie)) {

    $condSerie .= "
            JOIN SGD_RDF_RETDOCF td ON r.RADI_NUME_RADI = td.RADI_NUME_RADI
            JOIN SGD_MRD_MATRIRD md ON td.SGD_MRD_CODIGO = md.SGD_MRD_CODIGO
            $whereSerie
        ";

    if(!empty($whereSubSerie)) {
      $condSerie .= $whereSubSerie;
    }

} else {

    $condSerie .= "
            LEFT OUTER JOIN SGD_RDF_RETDOCF td ON r.RADI_NUME_RADI = td.RADI_NUME_RADI
            LEFT OUTER JOIN SGD_MRD_MATRIRD md ON td.SGD_MRD_CODIGO = md.SGD_MRD_CODIGO
            $whereSerie
        ";

}

if(!empty($tipoDocumento) and $tipoDocumento != 9999){
    $tdocCodi = "and r.tdoc_codi = $tipoDocumento ";
}else{
    $tdocCodi = " ";
}

switch($db->driver){

	case 'postgres': {

       $queryE = "
                        SELECT
                                b.USUA_NOMB as USUARIO_RADICADOR,
                                count(distinct ( r.radi_nume_radi ) ) as RADICADOS,
                                b.usua_doc as HID_USUA_DOC
                        FROM
                                hist_eventos h

                                INNER JOIN RADICADO r on h.radi_nume_radi = r.radi_nume_radi
                                and h.sgd_ttr_codigo in (2,30)
                                $condicionG

                                JOIN USUARIO b on h.usua_doc = b.usua_doc
                                $condicionF

                                $condSerie


                                WHERE
                                        ".$db->conn->SQLDate('Y/m/d', 'r.radi_fech_radi')."
                                        BETWEEN '$fecha_ini' AND '$fecha_fin'
                                        $tdocCodi
                                        GROUP BY
                                b.USUA_NOMB, b.USUA_DOC ORDER BY USUARIO_RADICADOR";
      /** CONSULTA PARA VER DETALLES */

      $queryEDetalle = "SELECT DISTINCT $radi_nume_radi as RADICADO
                        ,r.RADI_FECH_RADI as FECHA_RADICADO
                        ,t.SGD_TPR_NAME as TIPO_DOCUMENTO
                        ,r.RA_ASUN as ASUNTO
                        ,b.usua_nomb as USUARIO_RADICADOR
                        ,r.RADI_PATH as PATH
                        , dir.SGD_DIR_NOMREMDES as DESTINATARIO
                        ,df.DEPE_NOMB as DEPENDENCIA_RADICADOR
                        ,da.DEPE_NOMB as DEPENDENCIA_ACTUAL
                        ,ua.usua_nomb AS USUARIO_ACTUAL
                        ,r.RADI_NUME_FOLIO as NUMERO_FOLIOS
                       ,CASE
                                WHEN r.sgd_eanu_codigo = 1
                                        THEN 'Solicitado'
                                WHEN r.sgd_eanu_codigo = 2
                                        THEN 'Anulado'
                                WHEN r.sgd_eanu_codigo = 3
                                    THEN 'En solicitud de revivir'
                                WHEN r.sgd_eanu_codigo = 9
                                        THEN 'Imposible de anular'
                                ELSE 'Sin solicitud de Anulación'
                                END ANULADO
                        ,sr.sgd_srd_descrip AS SERIE
                        ,sb.sgd_sbrd_descrip AS SUBSERIE
                        ,an.anex_estado as ESTADO_ANEXO

                   FROM dependencia df,dependencia da,USUARIO ua,

                        HIST_EVENTOS h

                        INNER JOIN RADICADO r
                            on h.radi_nume_radi = r.radi_nume_radi
                            and h.sgd_ttr_codigo in (2,30)
                            $condicionE
                            $condicionG

                        LEFT OUTER JOIN USUARIO b on h.usua_doc = b.usua_doc

                        LEFT OUTER JOIN SGD_TPR_TPDCUMENTO t ON r.tdoc_codi = t.SGD_TPR_CODIGO

                        LEFT OUTER JOIN ANEXOS an ON r.radi_nume_radi = an.anex_radi_nume
			and an.anex_numero = 1
                        LEFT OUTER JOIN SGD_ANU_ANULADOS x ON x.radi_nume_radi = r.radi_nume_radi
                        LEFT OUTER JOIN SGD_DIR_DRECCIONES dir ON r.radi_nume_radi = dir.radi_nume_radi
                        and dir.sgd_dir_tipo = '1'

                        $condSerie

                        LEFT OUTER JOIN sgd_srd_seriesrd sr ON sr.id = md.sgd_srd_id
                        LEFT OUTER JOIN sgd_sbrd_subserierd sb
				            ON sb.id = md.sgd_sbrd_id
				             and sb.sgd_srd_id = md.sgd_srd_id

                        WHERE
                        r.radi_depe_actu=da.depe_codi AND
                        r.radi_depe_actu=ua.depe_codi AND
                        r.radi_usua_actu=ua.usua_codi AND
                        r.RADI_DEPE_RADI=df.DEPE_CODI AND
                        ".$db->conn->SQLDate('Y/m/d', 'r.radi_fech_radi')."
                        BETWEEN '$fecha_ini' AND '$fecha_fin'
                        $tdocCodi ";

                $orderE = " group by 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15 ORDER BY $orno $ascdesc";

                $queryETodosDetalle = $queryEDetalle . $condicionDep . $orderE;
                $queryEDetalle .= $orderE;
//echo "<script>console.log('Console: " . $queryETodosDetalle . "' );</script>";
	} break;
}

if($genDetalle==1){
	$titulos=array("#","1#RADICADO","2#FECHA RADICADO","3#TIPO DOCUMENTO","4#ASUNTO","5#USUARIO RADICADOR","6#DESTINATARIO","7#DEPENDENCIA RADICADOR","8#DEPENDENCIA ACTUAL","9#USUARIO ACTUAL","10#NUMERO FOLIOS", "11#ANULADO", "12#SERIE", "13#SUB-SERIE", "14#ESTADO ANEXO");
}
else
	$titulos=array("#","1#Usuario","2#Radicados");

function pintarEstadistica($fila,$indice,$numColumna)
{

	global $ruta_raiz,$_POST,$_GET,$krd,$usua_doc;
	$salida="";
	switch ($numColumna)
	{
	case  0:
		$salida=$indice;
		break;
	case 1:
		$salida=$fila['USUARIO_RADICADOR'];
		break;
	case 2:
	$datosEnvioDetalle="tipoEstadistica=".$_GET['tipoEstadistica']."&amp;genDetalle=1&amp;dependencia_busq=".$_GET['dependencia_busq'].
  "&amp;usua_doc=$usua_doc&amp;fecha_ini=".$_GET['fecha_ini']."&amp;fecha_fin=".$_GET['fecha_fin']."&amp;tipoRadicado=".$_GET['tipoRadicado'].
  "&amp;codserie=".$_GET['codserie']."&amp;tsub=".$_GET['tsub'].
  "&amp;tipoDocumento=".$_GET['tipoDocumento']."&amp;doc_usa=".$fila['HID_USUA_DOC']."&amp;codus=".$fila['HID_COD_USUARIO']."&amp;depeUs=".$fila['HID_DEPE_USUA'];
	$datosEnvioDetalle=(isset($_GET['usActivos']))?$datosEnvioDetalle."&amp;usActivos=".$_GET['usActivos']:$datosEnvioDetalle;
	$salida="<a href=\"genEstadistica.php?{$datosEnvioDetalle}&amp;krd={$krd}\"  target=\"detallesSec\" >".$fila['RADICADOS']."</a>";
	break;
	default: $salida=false;
	break;
}
	return $salida;
}

function pintarEstadisticaDetalle($fila,$indice,$numColumna) {
	global $ruta_raiz,$encabezado,$krd, $db;
        include_once "$ruta_raiz/js/funtionImage.php";
        include_once "$ruta_raiz/tx/verLinkArchivo.php";
        $verLinkArchivo = new verLinkArchivo($db);
        $numRadicado=$fila['RADICADO'];

	switch ($numColumna) {
	case 0:
		$salida=$indice;
		break;
	case 1:
		if(!is_null($fila['RADICADO']) && $fila['RADICADO'] != ''){
            $radi = $fila['RADICADO'];
            $resulVali = $verLinkArchivo->valPermisoRadi($radi);
            $valImg = $resulVali['verImg'];
            if($valImg == "SI")
               $salida="<center><a class=\"vinculos\" href=\"#2\" onclick=\"funlinkArchivo('$radi','$ruta_raiz');\">".$fila['RADICADO']."</a></center>";
            else
		        $salida="<center><a class=vinculos href=javascript:noPermiso()>".$fila['RADICADO']."</a></center>";
        } 
        else
           $salida="<center class=\"leidos\">{$numRadicado}</center>";
	    break;
	case 2:
		 $radi = $fila['RADICADO'];
                 $resulVali = $verLinkArchivo->valPermisoRadi($radi);
                 $valImg = $resulVali['verImg'];
		 if($valImg == "SI")
		   $salida="<a class=\"vinculos\" href=\"{$ruta_raiz}verradicado.php?verrad=".$fila['RADICADO']."&amp;".session_name()."=".session_id()."&amp;krd=".$_GET['krd']."&amp;carpeta=8&amp;nomcarpeta=Busquedas&amp;tipo_carp=0 \" >".$fila['FECHA_RADICADO']."</a>";
		 else
                   $salida="<a class=vinculos href=javascript:noPermiso()>".$fila['FECHA_RADICADO']."</a>";
	        break;
	case 3:
		$salida="<center class=\"leidos\">".$fila['TIPO_DOCUMENTO']."</center>";
		break;
	case 4:
		$salida="<center class=\"leidos\">".$fila['ASUNTO']."</center>";
		break;
	case 5:
		$salida="<center class=\"leidos\">".$fila['USUARIO_RADICADOR']."</center>";
		break;
	case 6:
		$salida="<center class=\"leidos\">".$fila['DESTINATARIO']."</center>";
		break;
	case 7:
		$salida="<center class=\"leidos\">".$fila['DEPENDENCIA_RADICADOR']."</center>";
		break;
	case 8:
		$salida="<center class=\"leidos\">".$fila['DEPENDENCIA_ACTUAL']."</center>";
		break;
	case 9:
		$salida="<center class=\"leidos\">".$fila['USUARIO_ACTUAL']."</center>";
		break;
	case 10:
		$salida="<center class=\"leidos\">".$fila['NUMERO_FOLIOS']."</center>";
		break;
	case 11:
		$salida="<center class=\"leidos\">".$fila['ANULADO']."</center>";
		break;
	case 12:
		$salida="<center class=\"leidos\">".$fila['SERIE']."</center>";
		break;
	case 13:
		$salida="<center class=\"leidos\">".$fila['SUBSERIE']."</center>";
		break;
    case 14:
        $salida="<center class=\"leidos\">".$fila['ESTADO_ANEXO']."</center>";
        break;
    }

	return $salida;
}
?>
