<?php
/** RADICADOS DE ENTRADA RECIBIDOS DEL AREA DE CORRESPONDENCIA
	*
	* @autor JAIRO H LOSADA - SSPD
	* @version ORFEO 3.1
	*
	*/
$coltp3Esp = '"'.$tip3Nombre[3][2].'"';
if(!$orno) $orno=2;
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

	 //Se incluye nuevo parametro de filtro para series subseries
	 $condSerie = "";
	 if(!empty($whereSerie))
	 {
	 	$condSerie = "INNER JOIN SGD_RDF_RETDOCF td ON r.RADI_NUME_RADI = td.RADI_NUME_RADI
	 	INNER JOIN SGD_MRD_MATRIRD md ON td.SGD_MRD_CODIGO = md.SGD_MRD_CODIGO ".$whereSerie;

	 }

	 $condSubSerie = "";
	 if(!empty($whereSubSerie))
	 {
	 	$condSerie .= $whereSubSerie;

	 }
switch($db->driver)
{
	case 'postgres':
		{	if ( $dependencia_busq != 99999)
			{	$condicionE = "	AND h.DEPE_CODI_DEST=$dependencia_busq";	}

		$queryE = "
	    		SELECT b.USUA_NOMB AS USUARIO
					, count($radi_nume_radi) AS RADICADOS
					, b.USUA_CODI AS HID_COD_USUARIO
					, b.depe_codi AS HID_DEPE_USUA
				FROM RADICADO r
                    $condSerie
                    , HIST_EVENTOS h
                      join USUARIO b
					on h.HIST_DOC_DEST=b.usua_doc
					$condicionE
				WHERE
                        h.depe_codi = 534
					AND h.RADI_NUME_RADI=r.RADI_NUME_RADI
					AND h.SGD_TTR_CODIGO in (2,9)
					AND ".$db->conn->SQLDate('Y/m/d', 'r.radi_fech_radi')." BETWEEN '$fecha_ini' AND '$fecha_fin'
					AND cast(r.radi_nume_radi as varchar) like '%2'
				$whereTipoRadicado
				GROUP BY b.USUA_NOMB, b.USUA_CODI ,b.DEPE_CODI
				ORDER BY b.USUA_NOMB $ascdesc";

 		/** CONSULTA PARA VER DETALLES */
        $queryEDetalle = "
                SELECT

                    DISTINCT $radi_nume_radi AS RADICADO
                    , u2.USUA_NOMB AS USUARIO_RADICADOR
                    , r.RA_ASUN    AS ASUNTO
                    , r.RADI_NUME_FOLIO as NUMERO_FOLIOS
                    , u3.USUA_NOMB AS USUARIO_ACTUAL
                    , d2.DEPE_NOMB AS DEPENDENCIA_ACTUAL
                    , d1.DEPE_NOMB AS DEPENDENCIA_ANTERIOR
                    , u1.USUA_NOMB AS USUARIO_ANTERIOR
                    , ".$db->conn->SQLDate('Y/m/d H:i:s','h.HIST_FECH')." AS FECHA_DIGITALIZACION                 

                    , ".$db->conn->SQLDate('Y/m/d H:i:s','r.radi_fech_radi')." AS FECHA_RADICACION
                    , r.RADI_PATH AS HID_RADI_PATH
                FROM
                    RADICADO r

                    left outer join usuario u1 on
                        r.radi_usu_ante = u1.usua_login
                    left outer join dependencia d1 on
                        u1.depe_codi = d1.depe_codi

                    left outer join usuario u2 on
                        r.radi_depe_radi = u2.depe_codi
                    and r.radi_usua_radi = u2.usua_codi

                    left outer join usuario u3 on
                        r.radi_depe_actu = u3.depe_codi
                    and r.radi_usua_actu = u3.usua_codi
                    inner join dependencia d2 on
                        u3.depe_codi = d2.depe_codi
                      $condSerie
                    , dependencia x
                    , HIST_EVENTOS h
                      join USUARIO b
					on h.HIST_DOC_DEST=b.usua_doc
                    AND h.depe_codi = 534
					and h.HIST_DOC_DEST=b.usua_doc
					$condicionE
				WHERE
					    h.RADI_NUME_RADI=r.RADI_NUME_RADI
                    and b.depe_codi = x.depe_codi
					AND h.SGD_TTR_CODIGO in (2,9)
					AND cast(r.radi_nume_radi as varchar) like '%2'
					AND ".$db->conn->SQLDate('Y/m/d','r.radi_fech_radi')." BETWEEN '$fecha_ini'  AND '$fecha_fin'
				$whereTipoRadicado ";

                           $orderE = " ORDER BY u2.USUA_NOMB $ascdesc";
                          $condicionUS = " AND b.USUA_CODI=$codUs
                                         AND b.depe_codi = $depeUs ";

                /** CONSULTA PARA VER TODOS LOS DETALLES */

                       $queryETodosDetalle = $queryEDetalle . $orderE;

        	   $queryEDetalle .= $condicionUS . " group by 1,2,3,4,5,6,7,8,9,10,11 ". $orderE;

		 //return;
		}break;
	case 'oracle':
	case 'oci8':
	case 'oci805':
	case 'ocipo':
		{	if ( $dependencia_busq != 99999)
			{	$condicionE = "	AND h.DEPE_CODI_DEST=$dependencia_busq ";	}
			$queryE = "
	    		SELECT b.USUA_NOMB USUARIO
					, count(r.RADI_NUME_RADI) RADICADOS
					, MIN(b.USUA_CODI) HID_COD_USUARIO
					, MIN(b.depe_codi) HID_DEPE_USUA
				FROM RADICADO r
				$condSerie
				, USUARIO b, HIST_EVENTOS h
				WHERE
					h.HIST_DOC_DEST=b.usua_doc
					$condicionE
					AND h.RADI_NUME_RADI=r.RADI_NUME_RADI
					AND h.SGD_TTR_CODIGO=2
					AND TO_CHAR(r.radi_fech_radi,'yyyy/mm/dd') BETWEEN '$fecha_ini'  AND '$fecha_fin'
					AND r.SGD_TRAD_CODIGO =  2
				$whereTipoRadicado
				GROUP BY b.USUA_NOMB
				ORDER BY $orno $ascdesc";
 			/** CONSULTA PARA VER DETALLES
	 		*/
			$queryEDetalle = "SELECT
					r.RADI_NUME_RADI RADICADO
					, b.USUA_NOMB USUARIO_ACTUAL
					, r.RA_ASUN ASUNTO
					, TO_CHAR(r.RADI_FECH_RADI, 'DD/MM/YYYY HH24:MM:SS') FECHA_RADICACION
					, TO_CHAR(h.HIST_FECH, 'DD/MM/YYYY HH24:MM:SS') FECHA_DIGITALIZACION
					,r.RADI_PATH HID_RADI_PATH{$seguridad}
				FROM RADICADO r
				$condSerie
				, USUARIO b, HIST_EVENTOS h
				WHERE
					h.HIST_DOC_DEST=b.usua_doc
					$condicionE
					AND h.RADI_NUME_RADI=r.RADI_NUME_RADI
					AND h.SGD_TTR_CODIGO=2
					AND r.SGD_TRAD_CODIGO =  2
					AND TO_CHAR(r.radi_fech_radi,'yyyy/mm/dd') BETWEEN '$fecha_ini'  AND '$fecha_fin'
				$whereTipoRadicado
				";
                          $orderE = " ORDER BY $orno $ascdesc";
                          $condicionUS = " AND b.USUA_CODI=$codUs
                                         AND b.depe_codi = $depeUs ";
                        /** CONSULTA PARA VER TODOS LOS DETALLES
                         */
                       $queryETodosDetalle = $queryEDetalle . $orderE;
                       $queryEDetalle .= $condicionUS . $orderE;

		}break;
}

if(isset($_GET['genDetalle'])&& $_GET['denDetalle']=1)
    $titulos=array("#","1#RADICADO","2#USUARIO ACTUAL","3#ASUNTO","4#FECHA RADICACION","5#FECHA DIGITALIZACION",
                "6#DEPENDENCIA ACTUAL", "7#DEPENDENCIA ANTERIOR", "8#USUARIO ANTERIOR", "9#NUMERO DE FOLIOS", "10#USUARIO RADICADOR");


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
			$salida=$fila['USUARIO'];
			break;
		case 2:
			$datosEnvioDetalle="tipoEstadistica=".$_GET['tipoEstadistica']."&amp;genDetalle=1&amp;dependencia_busq=".$_GET['dependencia_busq'].
			"&amp;usua_doc=$usua_doc&amp;fecha_ini=".$_GET['fecha_ini']."&amp;fecha_fin=".$_GET['fecha_fin']."&amp;tipoRadicado=".$_GET['tipoRadicado'].
			"&amp;codserie=".$_GET['codserie']."&amp;tsub=".$_GET['tsub'].
			"&amp;tipoDocumentos=".$GLOBALS['tipoDocumentos']."&amp;codUs=".$fila['HID_COD_USUARIO']."&amp;depeUs=".$fila['HID_DEPE_USUA'];
			$datosEnvioDetalle=(isset($_GET['usActivos']))?$datosEnvioDetalle."&amp;usActivos=".$_GET['usActivos']:$datosEnvioDetalle;
			$salida="<a href=\"genEstadistica.php?{$datosEnvioDetalle}&amp;krd={$krd}\"  target=\"detallesSec\" >".$fila['RADICADOS']."</a>";
			break;
		default: $salida=false;
	}
return $salida;
}

function pintarEstadisticaDetalle($fila,$indice,$numColumna){
	global $ruta_raiz,$encabezado,$krd,$db;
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
		$salida="<center class=\"leidos\">".$fila['USUARIO_ACTUAL']."</center>";
		break;
	case 3:
		$salida="<center class=\"leidos\">".$fila['ASUNTO']."</center>";
		break;
	case 4:
		$radi = $fila['RADICADO'];
                $resulVali = $verLinkArchivo->valPermisoRadi($radi);
                $valImg = $resulVali['verImg'];
		if($valImg == "SI")
		   $salida="<a class=\"vinculos\" href=\"{$ruta_raiz}verradicado.php?verrad=".$fila['RADICADO']."&amp;".session_name()."=".session_id()."&amp;krd=".$_GET['krd']."&amp;carpeta=8&amp;nomcarpeta=Busquedas&amp;tipo_carp=0 \" >".$fila['FECHA_RADICACION']."</a>";
		 else
                    $salida="<a class=vinculos href=javascript:noPermiso()>".$fila['FECHA_RADICACION']."</a>";
 		break;
	case 5:
		$salida="<center class=\"leidos\">".$fila['FECHA_DIGITALIZACION']."</center>";
		break;
	case 6:
		$salida="<center class=\"leidos\">".$fila['DEPENDENCIA_ACTUAL']."</center>";
		break;
	case 7:
		$salida="<center class=\"leidos\">".$fila['DEPENDENCIA_ANTERIOR']."</center>";
		break;
	case 8:
		$salida="<center class=\"leidos\">".$fila['USUARIO_ANTERIOR']."</center>";
		break;
	case 9:
		$salida="<center class=\"leidos\">".$fila['NUMERO_FOLIOS']."</center>";
		break;
	case 10:
		$salida="<center class=\"leidos\">".$fila['USUARIO_RADICADOR']."</center>";
		break;
	}
	return $salida;
	}
?>
