<?

$coltp3Esp = '"'.$tip3Nombre[3][2].'"';

if(!$orno) $orno=1;

if ( $dependencia_busq != 99999){
    $condicionE = " AND h.DEPE_CODI=$dependencia_busq ";
    $condicionEi = " AND hi.DEPE_CODI=$dependencia_busq ";
}
//Se incluye nuevo parametro de filtro para series subseries
$condSerie = "";

if(!empty($whereSerie)) {
 $condSerie = "LEFT OUTER JOIN SGD_RDF_RETDOCF td ON r.RADI_NUME_RADI = td.RADI_NUME_RADI
	       LEFT OUTER JOIN SGD_MRD_MATRIRD md ON td.SGD_MRD_CODIGO = md.SGD_MRD_CODIGO ".$whereSerie;
}

$whereTipoRadicado = ($tipoRadicado != '') ? "AND cast(r.RADI_NUME_RADI as varchar) LIKE '%" . $tipoRadicado . "'": '';

$condSubSerie = "";
if(!empty($whereSubSerie)) {
 $condSerie .= $whereSubSerie;
}

switch($db->driver) {
	case 'postgres':
		{
        $queryE = "
			    SELECT
					  MIN(d.DEPE_NOMB) AS DEPENDENCIA
                    , count(1) AS TOTAL_SIN_IMAGEN 
					, MIN(d.DEPE_CODI) AS HID_DEPENDENCIA
					FROM
					  RADICADO r
                      LEFT OUTER JOIN (
                            SELECT
                                hi.radi_nume_radi,
                                hi.depe_codi
                            FROM
                                hist_eventos hi
                            WHERE
                                hi.sgd_ttr_codigo in (2,30)
                                $condicionEi
                            ) h
                                  on h.radi_nume_radi = r.radi_nume_radi
                      INNER JOIN DEPENDENCIA d ON h.depe_codi = d.depe_codi
					  $condSerie
				WHERE
                ( trim(lower(r.radi_path)) not like '%.pdf' and
                    trim(lower(r.radi_path)) not like '%.tiff' and
                    trim(lower(r.radi_path)) not like '%.tif'  or
                    length(trim(lower(r.radi_path))) is null ) and
                   ( r.sgd_eanu_codigo is null or r.sgd_eanu_codigo = 9)
					$condicionE
                    AND radi_fech_radi::timestamp::date
                    BETWEEN '$fecha_ini' AND '$fecha_fin'
                    $whereTipoRadicado
               GROUP BY d.DEPE_NOMB,
                        d.DEPE_CODI

               ORDER BY $orno $ascdesc";

        $queryEDetalle = "SELECT
					r.RADI_NUME_RADI AS RADICADO
					, k.SGD_TPR_DESCRIP AS TIPO_DOCUMENTO
					, CAST(r.RADI_FECH_RADI AS VARCHAR) AS FECHA_RADICACION
					, mr.mrec_desc AS MEDIO_RECEPCION
					, CASE
                    WHEN SUBSTRING(REVERSE(cast(r.RADI_NUME_RADI as varchar)), 1,1) = '1' THEN 'Salida'
                    WHEN SUBSTRING(REVERSE(cast(r.RADI_NUME_RADI as varchar)), 1,1) = '2' THEN 'Entrada'
                    WHEN SUBSTRING(REVERSE(cast(r.RADI_NUME_RADI as varchar)), 1,1) = '3' THEN 'Memorando'
                    WHEN SUBSTRING(REVERSE(cast(r.RADI_NUME_RADI as varchar)), 1,1) = '4' THEN 'Circular'
                    WHEN SUBSTRING(REVERSE(cast(r.RADI_NUME_RADI as varchar)), 1,1) = '5' THEN 'Resoluciones'
                    END TIPO_RADICADO
					, r.ra_asun as ASUNTO
					, r.RADI_PATH AS HID_RADI_PATH
					, b2.usua_nomb as USUARIO_ACTUAL
					, d.depe_nomb as DEPENDENCIA_ACTUAL
					, u3.usua_nomb as USUARIO_RADICADOR

                    FROM

                        RADICADO r
                        LEFT OUTER JOIN (
                              SELECT
                                  hi.radi_nume_radi,
                                  hi.depe_codi
                              FROM
                                  hist_eventos hi
                              WHERE
                                  hi.sgd_ttr_codigo in (2,30)
                                  $condicionEi
                              ) h
                              on h.radi_nume_radi = r.radi_nume_radi
                        INNER JOIN DEPENDENCIA d ON r.radi_depe_actu = d.depe_codi

                        LEFT OUTER JOIN MEDIO_RECEPCION mr on
                                    r.MREC_CODI=mr.MREC_CODI
                        INNER JOIN  usuario b2 on
                        b2.usua_codi = r.radi_usua_actu
                        and b2.depe_codi = r.radi_depe_actu

                        LEFT OUTER JOIN  usuario u3 on
                            r.radi_usua_radi = u3.usua_codi
                        and r.radi_depe_radi = u3.depe_codi

                        INNER JOIN SGD_TPR_TPDCUMENTO k
                        ON r.tdoc_codi=k.sgd_tpr_codigo
					    $condSerie

                    WHERE

                ( trim(lower(r.radi_path)) not like '%.pdf' and
                    trim(lower(r.radi_path)) not like '%.tiff' and
                    trim(lower(r.radi_path)) not like '%.tif'  or
                    length(trim(lower(r.radi_path))) is null ) and
                   ( r.sgd_eanu_codigo is null or r.sgd_eanu_codigo = 9)

					$condicionE
					and "
					.$db->conn->SQLDate('Y/m/d', 'r.radi_fech_radi')." BETWEEN '$fecha_ini' AND '$fecha_fin'
                    $whereTipoRadicado ";
                     $orderE = " ORDER BY d.depe_nomb $ascdesc";
			$group = "
				GROUP BY
                                r.RADI_NUME_RADI,
                                b2.usua_nomb,
                                d.depe_nomb,
                                u3.usua_nomb,
                                mr.mrec_desc,
                                k.SGD_TPR_DESCRIP ";

                      $condicionUS = " AND h.depe_codi = $depeUs ";

                     $queryETodosDetalle = $queryEDetalle . $orderE;
                     $queryEDetalle .= $condicionUS. $group . $orderE;

		}break;
}

if(isset($_GET['genDetalle'])&& $_GET['denDetalle']=1)
	$titulos=array("#","1#RADICADO","2#TIPO DE DOCUMENTO","3#FECHA RADICACION","4#MEDIO DE RECEPCION","5#TIPO DE RADICADO", "6#ASUNTO", "7#USUARIO ACTUAL", "8#DEPENDENCIA ACTUAL", "9#USUARIO RADICADOR");

else
	$titulos=array("#","1#Dependencia","2#TOTAL SIN IMAGEN");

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
			$salida=$fila['DEPENDENCIA'];
			break;
		case 2:
			$datosEnvioDetalle="tipoEstadistica=".$_GET['tipoEstadistica']."&amp;genDetalle=1&amp;usua_doc=".urlencode($fila['HID_COD_USUARIO']).
			"&amp;dependencia_busq=".$_GET['dependencia_busq']."&amp;fecha_ini=".$_GET['fecha_ini']."&amp;fecha_fin=".$_GET['fecha_fin'].
			"&amp;codserie=".$_GET['codserie']."&amp;tsub=".$_GET['tsub'].
			"&amp;tipoRadicado=".$_GET['tipoRadicado']."&amp;tipoDocumento=".$_GET['tipoDocumento']."&amp;codUs=".$fila['HID_COD_USUARIO']."&amp;depeUs=".$fila['HID_DEPENDENCIA'];
			$datosEnvioDetalle=(isset($_GET['usActivos']))?$datosEnvioDetalle."&amp;usActivos=".$_GET['usActivos']:$datosEnvioDetalle;
			$salida="<a href=\"genEstadistica.php?{$datosEnvioDetalle}&amp;krd={$krd}\" target=\"detallesSec\" >".$fila['TOTAL_SIN_IMAGEN']."</a>";
			break;
		case 3:
			$salida=$fila['HOJAS_DIGITALIZADAS'];
			break;
		default: $salida=false;
	}
	return $salida;
}

function pintarEstadisticaDetalle($fila,$indice,$numColumna){
	global $ruta_raiz,$db,$encabezado,$krd;
	//$verImg=($fila['SGD_SPUB_CODIGO']==1)?($fila['USUARIO']!=$_SESSION['usua_nomb']?false:true):($fila['USUA_NIVEL']>$_SESSION['nivelus']?false:true);
        include_once "$ruta_raiz/js/funtionImage.php";
        include_once "$ruta_raiz/tx/verLinkArchivo.php";
        $verLinkArchivo = new verLinkArchivo($db);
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
		      $salida="<center class=\"leidos\">".$fila['TIPO_DOCUMENTO']."</center>";
		      break;

		case 3:
			$radi = $fila['RADICADO'];
                        $resulVali = $verLinkArchivo->valPermisoRadi($radi);
                        $valImg = $resulVali['verImg'];
			if($valImg == "SI")
		           $salida="<a class=\"vinculos\" href=\"{$ruta_raiz}verradicado.php?verrad=".$fila['RADICADO']."&amp;".session_name()."=".session_id()."&amp;krd=".$_GET['krd']."&amp;carpeta=8&amp;nomcarpeta=Busquedas&amp;tipo_carp=0 \" >".$fila['FECHA_RADICACION']."</a>";
		   	else
                            $salida="<a class=vinculos href=javascript:noPermiso()>".$fila['FECHA_RADICACION']."</a>";
			break;
		case 4:
		      $salida="<center class=\"leidos\">".$fila['MEDIO_RECEPCION']."</center>";
		      break;
		case 5:
		      $salida="<center class=\"leidos\">".$fila['TIPO_RADICADO']."</center>";
		      break;
		case 6:
		      $salida="<center class=\"leidos\">".$fila['ASUNTO']."</center>";
		      break;
		case 7:
		      $salida="<center class=\"leidos\">".$fila['USUARIO_ACTUAL']."</center>";
		      break;
		case 8:
		      $salida="<center class=\"leidos\">".$fila['DEPENDENCIA_ACTUAL']."</center>";
		      break;
		case 9:
		      $salida="<center class=\"leidos\">".$fila['USUARIO_RADICADOR']."</center>";
		      break;

	}
	return $salida;
}
?>
