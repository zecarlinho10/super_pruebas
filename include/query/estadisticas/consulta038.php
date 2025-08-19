<?php

$coltp3Esp = '"'.$tip3Nombre[3][2].'"';

if(!$orno) $orno=2;

$tmp_substr = $db->conn->substr;

$ln=$_SESSION["digitosDependencia"];


if($dependencia_busq != "99999") {

    $condicionE = " AND hi.depe_codi=$dependencia_busq ";

    if(!empty($codus)){
        $condicionE  .= " AND hi.usua_codi = $codus ";
    }

} else {
    $condicionE = '' ;
}

if(!empty($codus) && !empty($depeUs)){
    $condicionE = " AND hi.depe_codi=$depeUs ";
    $condicionE  .= " AND hi.usua_codi = $codus ";
}

if(!empty($tipoRadicado)){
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

switch($db->driver){

	case 'postgres': {

        $queryE = "
                        SELECT
                             b.depe_codi ||' - '|| b.USUA_NOMB as USUARIO_RADICADOR,
                                count(1) as RADICADOS,
                                b.usua_codi as HID_COD_USUARIO,
                                b.depe_codi as HID_DEPE_USUA
                        FROM
                                RADICADO r
                                LEFT OUTER JOIN (
                                    SELECT
                                        hi.radi_nume_radi,
                                        hi.depe_codi,
                                        hi.usua_codi
                                    FROM
                                        hist_eventos hi
                                    WHERE
                                        hi.sgd_ttr_codigo in (2,30)
                                        $condicionE 
                                ) h on h.radi_nume_radi = r.radi_nume_radi

                                INNER JOIN USUARIO b on h.usua_codi = b.usua_codi
                                        and b.depe_codi = h.depe_codi

                                $condSerie

                                WHERE
                                        ".$db->conn->SQLDate('Y/m/d', 'r.radi_fech_radi')."
                                        BETWEEN '$fecha_ini' AND '$fecha_fin'
                                        GROUP BY 
                                                b.usua_codi,
                                                b.depe_codi,
                                                b.USUA_NOMB ORDER BY $orno $ascdesc";

                /** CONSULTA PARA VER DETALLES */
       $queryEDetalle = "SELECT DISTINCT $radi_nume_radi as RADICADO
                        ,r.RADI_FECH_RADI as FECHA_RADICADO
                        ,t.SGD_TPR_NAME as TIPO_DE_DOCUMENTO
                        ,r.RA_ASUN as ASUNTO
                        ,r.RADI_DESC_ANEX 
                        ,b.usua_nomb as USUARIO_RADICADOR
                        ,r.RADI_PATH as HID_RADI_PATH {$seguridad}
                        , dir.SGD_DIR_NOMREMDES as DESTINATARIO 
                        ,df.DEPE_NOMB as DEPENDENCIA_RADICADOR
                        ,da.DEPE_NOMB as DEPE_NOMB_ACTUAL
                        ,ua.usua_nomb AS USUA_NOMB_ACTUAL
                        ,CASE 
                                WHEN r.sgd_eanu_codigo = 1 
                                        THEN 'Solicitado'
                                WHEN r.sgd_eanu_codigo = 2 
                                        THEN 'Anulado'
                                ELSE ''
                                END ANULADO
                        ,r.RADI_NUME_FOLIO
                        ,sb.sgd_sbrd_descrip AS SUBSERIE
                        ,sr.sgd_srd_descrip AS SERIE
                        FROM dependencia df,dependencia da,USUARIO ua,
                                RADICADO r
                                LEFT OUTER JOIN (
                                    SELECT
                                        hi.radi_nume_radi,
                                        hi.depe_codi,
                                        hi.usua_codi
                                    FROM
                                        hist_eventos hi
                                    WHERE
                                        hi.sgd_ttr_codigo in (2,30)
                                        $condicionE
                                ) h on h.radi_nume_radi = r.radi_nume_radi
                                INNER JOIN USUARIO b on h.usua_codi = b.usua_codi
                                        and b.depe_codi = h.depe_codi
                        LEFT OUTER JOIN SGD_TPR_TPDCUMENTO t ON r.tdoc_codi=t.SGD_TPR_CODIGO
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
            ".$db->conn->SQLDate('Y/m/d', 'r.radi_fech_radi')." BETWEEN '$fecha_ini' AND '$fecha_fin' ";
                $orderE = "     ORDER BY $orno $ascdesc";

                $queryETodosDetalle = $queryEDetalle . $condicionDep . $orderE;
                $queryEDetalle .= $orderE;

	}break;
}

if($genDetalle==1){
	$titulos=array("#","1#RADICADO","2#FECHA RADICADO","3#TIPO DOCUMENTO","4#ASUNTO","5#USUARIO RADICADOR","6#DESTINATARIO","7#DEPENDENCIA RADICADOR","8#DEPENDENCIA ACTUAL","9#USUARIO ACTUAL","10#NUM FOLIOS", "11#ANULADO", "12#SERIE", "13#SUB-SERIE");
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
  "&amp;tipoDocumento=".$_GET['tipoDocumento']."&amp;codus=".$fila['HID_COD_USUARIO']."&amp;depeUs=".$fila['HID_DEPE_USUA'];
	$datosEnvioDetalle=(isset($_GET['usActivos']))?$datosEnvioDetalle."&amp;usActivos=".$_GET['usActivos']:$datosEnvioDetalle;
	$salida="<a href=\"genEstadistica.php?{$datosEnvioDetalle}&amp;krd={$krd}\"  target=\"detallesSec\" >".$fila['RADICADOS']."</a>";
	break;
	default: $salida=false;
	break;
}
	return $salida;
}

function pintarEstadisticaDetalle($fila,$indice,$numColumna)
{
	global $ruta_raiz,$encabezado,$krd, $db;
        include_once "$ruta_raiz/js/funtionImage.php";
        include_once "$ruta_raiz/tx/verLinkArchivo.php";
        $verLinkArchivo = new verLinkArchivo($db);
        $numRadicado=$fila['RADICADO'];

	switch ($numColumna)
	{
	case 0:
		$salida=$indice;
		break;
	case 1:
		 if(!is_null($fila['HID_RADI_PATH']) && $fila['HID_RADI_PATH'] != '')
                  {
                    $radi = $fila['RADICADO'];
                    $resulVali = $verLinkArchivo->valPermisoRadi($radi);
                    $valImg = $resulVali['verImg'];
                     if($valImg == "SI")
                       $salida="<center><a class=\"vinculos\" href=\"#2\" onclick=\"funlinkArchivo('$radi','$ruta_raiz');\">".$fila['RADICADO']."</a></center>";
                     else
		        $salida="<center><a class=vinculos href=javascript:noPermiso()>".$fila['RADICADO']."</a></center>";
                   } else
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
		$salida="<center class=\"leidos\">".$fila['TIPO_DE_DOCUMENTO']."</center>";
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
		$salida="<center class=\"leidos\">".$fila['DEPE_NOMB_ACTUAL']."</center>";
		break;
	case 9:
		$salida="<center class=\"leidos\">".$fila['USUA_NOMB_ACTUAL']."</center>";
		break;
	case 10:
		$salida="<center class=\"leidos\">".$fila['RADI_NUME_FOLIO']."</center>";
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
	}

	return $salida;
}
?>
