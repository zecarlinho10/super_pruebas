<?php
/** RADICADOS DE ENTRADA RECIBIDOS DEL AREA DE CORRESPONDENCIA
	*
    *
	* @autor JAIRO H LOSADA - SSPD
	* @version ORFEO 3.1
	*
	*/
$coltp3Esp = '"'.$tip3Nombre[3][2].'"';
if(!$orno) $orno=1;
 /**
   * $db-driver Variable que trae el driver seleccionado en la conexion
   * @var string
   * @access public
   */
 /**
   * $fecha_ini Variable que trae la fecha de Inicio Seleccionada  viene en formato Y-m-d
   * @var string
   * @access public
   */
/**
   * $fecha_fin Variable que trae la fecha de Fin Seleccionada
   * @var string
   * @access public
   */
/**
   * $mrecCodi Variable que trae el medio de recepcion por el cual va a sacar el detalle de la Consulta.
   * @var string
   * @access public
   */


if($_GET["tipoDocumentos"]) $tipoDocumentos=$_GET["tipoDocumentos"];
if(!$_GET["tipoDocumentos"] && $_GET["tipoDocumento"] ) $tipoDocumentos=$_GET["tipoDocumento"];

$whereTipoDocumento = "";
//Se incluye nuevo parametro de filtro para series subseries
$condSerie = "";
if(!empty($whereSerie)) {
 $condSerie = "INNER JOIN SGD_RDF_RETDOCF td ON r.RADI_NUME_RADI = td.RADI_NUME_RADI
 INNER JOIN SGD_MRD_MATRIRD md ON td.SGD_MRD_CODIGO = md.SGD_MRD_CODIGO ".$whereSerie;
}



if(!empty($depeUs)) {
	$condicionE2  = " AND xx.DEPE_CODI  = $depeUs ";
}

if(!empty($codUs)) {
   	$condicionE2 .= " AND xx.USUA_CODI = $codUs";
}

$condSubSerie = "";
if(!empty($whereSubSerie))
{
 $condSerie .= $whereSubSerie;

}

switch($db->driver)
{
	case 'postgres':
        if ( $dependencia_busq != 99999){
             $condicionE = " AND r.RADI_DEPE_ACTU=$dependencia_busq ";
		}

		if($tipoDocumentos=='9999') {
			$queryE = "
            select  
                    USUARIO,
                    DEPENDENCIA,
		    count(data.radicados) as RADICADOS,
                    HID_DEPE_USUA,
                    HID_COD_USUARIO
            from (
                    SELECT
                        DISTINCT r.radi_nume_radi as RADICADOS,
                        b.USUA_NOMB as USUARIO,
                        b.DEPE_CODI as HID_DEPE_USUA,
                        d.depe_nomb as DEPENDENCIA,
                        b.USUA_CODI as HID_COD_USUARIO
                    FROM
                        RADICADO r
                        $condSerie 
                        INNER JOIN HIST_EVENTOS x ON x.radi_nume_radi = r.radi_nume_radi
                                        and x.sgd_ttr_codigo in ( 21, 23)
                        INNER JOIN USUARIO b ON x.usua_doc=b.usua_doc
                        INNER JOIN DEPENDENCIA d on x.depe_codi=d.DEPE_CODI
                    WHERE
                        cast(r.radi_nume_radi as varchar) like '%2'
                        AND ".$db->conn->SQLDate('Y/m/d', 'r.radi_fech_radi')." BETWEEN '$fecha_ini' AND '$fecha_fin'
                        $condicionE
            ) as data

            group by
                USUARIO,
                HID_DEPE_USUA,
                DEPENDENCIA,
                HID_COD_USUARIO
			ORDER BY $orno $ascdesc";

		} else {

            $queryE = "select  
                    USUARIO,
                    DEPENDENCIA,
		    count(data.radicados) as RADICADOS,
                    HID_DEPE_USUA,
                    HID_COD_USUARIO
                from (

                    SELECT
                        DISTINCT r.radi_nume_radi as RADICADOS,
                        b.USUA_NOMB as USUARIO,
                        b.DEPE_CODI as HID_DEPE_USUA,
                        d.depe_nomb as DEPENDENCIA,
                        b.USUA_CODI as HID_COD_USUARIO

                        t.sgd_tpr_descrip 	as TIPO_DOCUMENTO,
                        SGD_TPR_CODIGO	as HID_TPR_CODIGO

                       FROM RADICADO r

                        INNER JOIN HIST_EVENTOS x ON x.radi_nume_radi = r.radi_nume_radi
                                        and x.sgd_ttr_codigo in ( 21, 23)
                        INNER JOIN USUARIO b ON x.usua_doc=b.usua_doc
                        INNER JOIN DEPENDENCIA d on x.depe_codi=d.DEPE_CODI
                        LEFT OUTER JOIN SGD_TPR_TPDCUMENTO t ON r.tdoc_codi=t.SGD_TPR_CODIGO
                        $condSerie
                       WHERE 
                        cast(r.radi_nume_radi as varchar) like '%2'
                        AND ".$db->conn->SQLDate('Y/m/d', 'x.hist_fech')." BETWEEN '$fecha_ini' AND '$fecha_fin'
                        $condicionE

                ) as data

                group by
                    USUARIO,
                    HID_DEPE_USUA,
                    DEPENDENCIA,
                    HID_COD_USUARIO
                ORDER BY $orno $ascdesc";
		}

		if(!empty($tipoDocumentos) and $tipoDocumentos!='9999' and $tipoDocumentos!='9998' and $tipoDocumentos!='9997'){
		       $condicionE2 .= " AND t.SGD_TPR_CODIGO in ( ". $tipoDocumentos . ")";
		}elseif ($tipoDocumentos=="9998"){
		      $condicionE2 .= " AND t.SGD_TPR_CODIGO = $tipoDOCumento ";
		}

        $redondeo="date_part('days', r.radi_fech_radi-".$db->conn->sysTimeStamp.")+floor(t.sgd_tpr_termino * 7/5)+(select count(1) from sgd_noh_nohabiles where NOH_FECHA between r.radi_fech_radi and ".$db->conn->sysTimeStamp.")";

	$queryEDetalle = "SELECT DISTINCT
				$radi_nume_radi	as RADICADO
				, ".$db->conn->SQLDate('Y/m/d H:i:s','r.radi_fech_radi')." as FECHA_RADICACION
				, t.SGD_TPR_DESCRIP	  as TIPO_DE_DOCUMENTO
				, b.USUA_NOMB 		  as USUARIO_ACTUAL
				, d.depe_nomb		  as DEPENDENCIA
				, r.RA_ASUN 		  as ASUNTO
				, dir.SGD_DIR_NOMREMDES 	as REMITENTE
				, r.radi_usu_ante     as USUARIO_ANTERIOR
				, (select depe_nomb from dependencia d, usuario u where u.usua_login = r.radi_usu_ante and u.depe_codi = d.depe_codi) as DEPENDENCIA_ANTERIOR
				, (select usua_nomb from usuario where usua_codi = r.radi_usua_radi and r.radi_depe_radi=depe_codi) as USUARIO_RADICADOR

                , xx.usua_nomb as USUARIO_HISTORICO
                , substring(cast(x.hist_fech as varchar) ,1,10) as FECHA_HISTORICO
                , x.hist_obse as OBSERVACION_HISTORICO

				,r.RADI_PATH 				as HID_RADI_PATH

			FROM RADICADO r
				INNER JOIN USUARIO b ON r.RADI_USUA_ACTU=b.USUA_CODI
							    AND r.RADI_DEPE_ACTU=b.DEPE_CODI
				INNER JOIN DEPENDENCIA d on r.RADI_DEPE_ACTU=d.DEPE_CODI
				INNER JOIN HIST_EVENTOS x ON x.radi_nume_radi = r.radi_nume_radi
								and x.sgd_ttr_codigo in ( 21, 23)
				LEFT OUTER JOIN USUARIO xx ON xx.usua_doc = x.usua_doc
				LEFT OUTER JOIN SGD_TPR_TPDCUMENTO t ON r.tdoc_codi = t.SGD_TPR_CODIGO
				LEFT OUTER JOIN SGD_DIR_DRECCIONES dir ON r.radi_nume_radi = dir.radi_nume_radi
				$condSerie
			WHERE
				cast(r.radi_nume_radi as varchar) like '%2'
					AND ".$db->conn->SQLDate('Y/m/d', 'r.radi_fech_radi')." BETWEEN '$fecha_ini' AND '$fecha_fin'
				$condicionE2 ";

			$orderE = " ORDER BY $orno $ascdesc";
                        $queryETodosDetalle = $queryEDetalle . $orderE;
                        $queryEDetalle .= $orderE;

		break;
}

if(isset($_GET['genDetalle'])&& $_GET['denDetalle']=1)
{
	$titulos=array("#","1#RADICADO","2#FECHA RADICACION","3#TIPO DE DOCUMENTO","4#USUARIO ACTUAL","5#Dependencia","6#ASUNTO","7#REMITENTE","8#USUARIO ANTERIOR", "9#DEPENDENCIA ANTERIOR", "10#USUARIO RADICADOR", "11#USUARIO HISTORICO", "12#FECHA HISTORICO", "13#OBSERVACIÓN HISTORICO");
}
else
{

	if($tipoDocumentos=='9999') $titulos=array("#","1#Usuario","4#Dependencia","2#Radicados");
	if($tipoDocumentos=='9998' or $tipoDocumentos=='9997') $titulos=array("#","1#Usuario","4#Dependencia","3#TIPO DE DOCUMENTO","2#Radicados");
}

function pintarEstadistica($fila,$indice,$numColumna)
{
 global $ruta_raiz,$_POST,$_GET,$krd;
 $salida="";
 switch ($numColumna)
 {
	case  0:
	 $salida=$indice;
	 break;
	case 1:
	 $salida=$fila['USUARIO'];
	break;
	case 2:
	$salida=$fila['DEPENDENCIA'];
	break;
	case 3:
	if(isset($fila['TIPO_DOCUMENTO']))
	{
	$salida=$fila['TIPO_DOCUMENTO'];
	}else
	{
	 $dependecia=isset($fila['HID_DEPE_USUA'])?$fila['HID_DEPE_USUA']:$_GET['dependencia_busq'];
	 $datosEnvioDetalle="tipoEstadistica=".$_GET['tipoEstadistica']."&amp;genDetalle=1&amp;usua_doc=".urlencode($fila['HID_USUA_DOC']).
	 "&amp;depeUs=".$fila['HID_DEPE_USUA']."&amp;dependencia_busq=".$dependecia."&amp;fecha_ini=".$_GET['fecha_ini'].
   "&amp;codserie=".$_GET['codserie']."&amp;tsub=".$_GET['tsub'].
	 "&amp;fecha_fin=".$_GET['fecha_fin']."&amp;tipoRadicado=".$_GET['tipoRadicado']."&amp;tipoDocumentos=".$GLOBALS['tipoDocumentos']."&amp;codUs=".$fila['HID_COD_USUARIO']."&amp;tipoDOCumento=".$fila['HID_TPR_CODIGO'];
	 $datosEnvioDetalle=(isset($_GET['usActivos']))?$datosEnvioDetalle."&amp;usActivos=".$_GET['usActivos']:$datosEnvioDetalle;
	 $salida="<a href=\"genEstadistica.php?{$datosEnvioDetalle}&amp;krd={$krd} \"  target=\"detallesSec\" >".$fila['RADICADOS']."</a>";
	}
	break;
	case 4:
	 $dependecia=isset($fila['HID_DEPE_USUA'])?$fila['HID_DEPE_USUA']:$_GET['dependencia_busq'];
	 $datosEnvioDetalle="tipoEstadistica=".$_GET['tipoEstadistica']."&amp;genDetalle=1&amp;usua_doc=".urlencode($fila['HID_USUA_DOC']).
	 "&amp;codserie=".$_GET['codserie']."&amp;tsub=".$_GET['tsub'].
	 "&amp;depeUs=".$fila['HID_DEPE_USUA']."&amp;dependencia_busq=".$dependecia."&amp;fecha_ini=".$_GET['fecha_ini'].
	 "&amp;fecha_fin=".$_GET['fecha_fin']."&amp;tipoRadicado=".$_GET['tipoRadicado']."&amp;tipoDocumentos=".$GLOBALS['tipoDocumentos']."&amp;codUs=".$fila['HID_COD_USUARIO']."&amp;tipoDOCumento=".$fila['HID_TPR_CODIGO'];
	$datosEnvioDetalle=(isset($_GET['usActivos']))?$datosEnvioDetalle."&amp;usActivos=".$_GET['usActivos']:$datosEnvioDetalle;
	$salida="<a href=\"genEstadistica.php?{$datosEnvioDetalle}&amp;krd={$krd}\"  target=\"detallesSec\" >".$fila['RADICADOS']."</a>";
	break;
	}
	return $salida;
}

function pintarEstadisticaDetalle($fila,$indice,$numColumna){
    global $ruta_raiz,$encabezado,$krd,$db;
    include_once "$ruta_raiz/js/funtionImage.php";
    include_once "$ruta_raiz/tx/verLinkArchivo.php";
    $verLinkArchivo = new verLinkArchivo($db);

    if($indice != 0){

        $_SESSION['esta_14_radicadoPrevio'] = $fila['RADICADO'];
        $_SESSION['esta_14_indicePrevio']   = $indice;
    }

    $_SESSION['esta_14_radicadoPrevio'] = $fila['RADICADO'];
    $_SESSION['esta_14_indicePrevio']   = $indice;

    $numRadicado=$fila['RADICADO'];

    switch ($numColumna){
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
            $salida="<a class=\"vinculos\" href=\"{$ruta_raiz}verradicado.php?verrad=".$fila['RADICADO']."&amp;".session_name()."=".session_id()."&amp;krd=".$_GET['krd']."&amp;carpeta=8&amp;nomcarpeta=Busquedas&amp;tipo_carp=0 \" >".$fila['FECHA_RADICACION']."</a>";
        else
            $salida="<a class=vinculos href=javascript:noPermiso()>".$fila['FECHA_RADICACION']."</a>";
        break;
    case 3:
        $salida="<span class=\"leidos\">".htmlentities($fila['TIPO_DE_DOCUMENTO'])."</span>";
        break;
    case 4:
        $salida="<span class=\"leidos\">".$fila['USUARIO_ACTUAL']."</span>";
        break;
    case 5:
        $salida="<span class=\"leidos\">".$fila['DEPENDENCIA']."</span>";
        break;
    case 6:
        $salida="<span class=\"leidos\">".$fila['ASUNTO']."</span>";
        break;
    case 7:
        $salida="<span class=\"leidos\">".$fila['REMITENTE']."</span>";
        break;
    case 8:
        $salida="<span class=\"leidos\">".$fila['USUARIO_ANTERIOR']."</span>";
        break;
    case 9:
        $salida="<span class=\"leidos\">".$fila['DEPENDENCIA_ANTERIOR']."</span>";
        break;
    case 10:
        $salida="<span class=\"leidos\">".$fila['USUARIO_RADICADOR']."</span>";
        break;
    case 11:
        $salida="<span class=\"leidos\">".$fila['USUARIO_HISTORICO']."</span>";
        break;
    case 12:
        $salida="<span class=\"leidos\">".$fila['FECHA_HISTORICO']."</span>";
        break;
    case 13:
        $salida="<span class=\"leidos\">".$fila['OBSERVACION_HISTORICO']."</span>";
        break;
    }
    return $salida;
}
?>
