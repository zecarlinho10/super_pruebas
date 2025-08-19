<?
/** CONSUTLA 002
	* Estadiscas por medio de recepcion Entrada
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
	 if(!empty($depeUs)){

	     $condicionDep = "AND b.depe_codi = $depeUs";
	     $condicionE   = "AND b.USUA_CODI = $codUs $condicionDep ";
	 }
	 //Se incluye nuevo parametro de filtro para series subseries
	 $condSerie = "";
	 if(!empty($whereSerie))
	 {
	   $condSerie .= $whereSerie;

	 }

	 $condSubSerie = "";
	 if(!empty($whereSubSerie))
	 {
	   $condSerie .= $whereSubSerie;

	 }


switch($db->driver)
{	case 'mssql':
	case 'postgres':
    {
        $condicionE = "	AND r.depe_codi=h.depe_codi";
			$queryE = "SELECT c.mrec_desc AS MEDIO_RECEPCION, COUNT(1) AS Radicados, max(c.MREC_CODI) AS HID_MREC_CODI
                    FROM RADICADO r
                    LEFT OUTER JOIN MEDIO_RECEPCION c
                        on r.mrec_codi=c.mrec_codi
					, USUARIO b, hist_eventos h
                    $condSerie
					WHERE
                        cast(r.radi_nume_radi as varchar) like '%2'
                        AND r.depe_codi=h.depe_codi
                        AND r.radi_usua_radi = h.usua_codi
                        AND b.usua_doc=h.usua_doc
                        AND r.radi_nume_radi = h.radi_nume_radi
						AND r.mrec_codi=c.mrec_codi and h.sgd_ttr_codigo=2
                        AND b.usua_esta = '1'
						$condicionE
						AND ".$db->conn->SQLDate('Y/m/d', 'r.radi_fech_radi')." BETWEEN '$fecha_ini' AND '$fecha_fin'
						$whereTipoRadicado
					GROUP BY c.mrec_desc
					ORDER BY c.mrec_desc";

 			/** CONSULTA PARA VER DETALLES */

            $queryEDetalle = "SELECT r.RADI_NUME_RADI	AS NUMERO_DE_RADICADO,
						".$db->conn->SQLDate('Y/m/d h:i:s','r.radi_fech_radi')."  	AS FECHA_RADICADO
						,c.MREC_DESC 	AS MEDIO_RECEPCION
						,r.RA_ASUN 	AS ASUNTO
						,b.usua_nomb 	AS USUARIO_RADICADOR
						,r.RADI_PATH 	AS HID_RADI_PATH
						,r.radi_nume_folio as NO_FOLIOS

                    FROM RADICADO r
                    LEFT OUTER JOIN MEDIO_RECEPCION c
                        on r.mrec_codi=c.mrec_codi
                    LEFT OUTER JOIN SGD_RDF_RETDOCF td ON r.RADI_NUME_RADI = td.RADI_NUME_RADI
                    LEFT OUTER JOIN SGD_MRD_MATRIRD md ON td.SGD_MRD_CODIGO = md.SGD_MRD_CODIGO

								$condSerie, USUARIO b, hist_eventos h
					WHERE
                        cast(r.radi_nume_radi as varchar) like '%2' and
						r.mrec_codi=c.mrec_codi AND r.depe_codi=h.depe_codi  AND r.radi_usua_radi=h.usua_codi and b.usua_doc=h.usua_doc  and r.radi_nume_radi=h.radi_nume_radi
						AND r.mrec_codi=c.mrec_codi  and h.sgd_ttr_codigo=2
						$condicionE
						AND ".$db->conn->SQLDate('Y/m/d', 'r.radi_fech_radi')." BETWEEN '$fecha_ini'  AND '$fecha_fin'
						$whereTipoRadicado";

					$orderE = "	ORDER BY $orno $ascdesc";

		 	/** CONSULTA PARA VER TODOS LOS DETALLES
	 		*/
                        $condiMedio = " AND c.mrec_codi = $mrecCodi ";
			$queryETodosDetalle = $queryEDetalle . $orderE;
			$queryEDetalle .= $condiMedio . $orderE;
		}break;
	//case 'oracle':
	//case 'ocipo':
	case 'oci8':
	case 'oci805':
		{	if ( $dependencia_busq != 99999)
			{	$condicionE = "	AND r.depe_codi =$dependencia_busq AND b.depe_codi = $dependencia_busq";	}
			$queryE = "SELECT c.mrec_desc MEDIO_RECEPCION, COUNT(1) Radicados, max(c.MREC_CODI) HID_MREC_CODI
					FROM RADICADO r
					$condSerie , MEDIO_RECEPCION c, USUARIO b
					WHERE
						r.radi_usua_radi=b.usua_CODI
						AND r.mrec_codi=c.mrec_codi and  b.depe_codi = r.radi_depe_radi
						$condicionE
						AND TO_CHAR(r.radi_fech_radi,'yyyy/mm/dd') BETWEEN '$fecha_ini'  AND '$fecha_fin'
						$whereTipoRadicado
						$whereUsuario
					GROUP BY c.mrec_desc
					ORDER BY $orno $ascdesc";
 			/** CONSULTA PARA VER DETALLES
	 		*/
  			$condicionDep = " AND b.depe_codi = {$_GET['dependencia_busq']} ";

			$queryEDetalle =
			"
			SELECT r.RADI_NUME_RADI as NUMERO_DE_RADICADO
			  ,TO_CHAR(r.radi_fech_radi,'yyyy/mm/dd hh:mi:ss') FECHA_RADICADO
			    ,c.MREC_DESC MEDIO_RECEPCION
				  ,r.RA_ASUN ASUNTO
				    ,b.usua_nomb USUARIO_RADICADOR
					  ,r.RADI_PATH HID_RADI_PATH,R.SGD_SPUB_CODIGO,B.CODI_NIVEL as  USUA_NIVEL
					  FROM RADICADO r
					  inner join usuario b on b.usua_CODI = r.radi_usua_radi and b.depe_codi = r.radi_depe_radi
					  inner join MEDIO_RECEPCION c on c.mrec_codi =r.mrec_codi
						$condSerie
			";
		/*	"SELECT distinct r.RADI_NUME_RADI RADICADO
						,TO_CHAR(r.radi_fech_radi,'yyyy/mm/dd hh:mi:ss') FECHA_RADICADO
						,c.MREC_DESC MEDIO_RECEPCION
						,r.RA_ASUN ASUNTO
						,b.usua_nomb USUARIO
						,r.RADI_PATH HID_RADI_PATH{$seguridad}
					FROM RADICADO r, USUARIO b, MEDIO_RECEPCION c
					WHERE
						r.radi_usua_radi=b.usua_CODI
						AND r.mrec_codi=c.mrec_codi
						";*/
//					echo "<pre>$queryEDetalle</pre>";	exit;
		 if($_GET['mrecCodi']) 	$queryEDetalle .= "	AND c.mrec_codi={$_GET['mrecCodi']}";
					$queryEDetalle .=	$condicionE ."
						AND TO_CHAR(r.radi_fech_radi,'yyyy/mm/dd') BETWEEN '$fecha_ini'  AND '$fecha_fin'
						$whereTipoRadicado";

					$orderE = "	ORDER BY $orno $ascdesc";

		 	/** CONSULTA PARA VER TODOS LOS DETALLES
	 		*/

			$queryETodosDetalle = $queryEDetalle . $orderE;
			$queryEDetalle .=  $orderE;
		}break;
}
//echo "<hr>".$queryE;
//echo "<hr>".$queryEDetalle;
//echo "<hr>".$queryEDetalle;


if(isset($_GET['genDetalle'])&& $_GET['denDetalle']=1)
	$titulos=array("#","1#NUMERO DE RADICADO","2#FECHA RADICADO","3#ASUNTO","4#NO FOLIOS","5#MEDIO DE RECEPCION","6#USUARIO RADICADOR");
else
	$titulos=array("#","1#MEDIO","2#RADICADOS");


function pintarEstadistica($fila,$indice,$numColumna)
{
	global $ruta_raiz,$_GET,$_GET,$krd,$usua_doc;
	$salida="";
	switch ($numColumna)
	{
		case  0:
			$salida=$indice;
			break;
		case 1:
			$salida=$fila['MEDIO_RECEPCION'];
			break;
		case 2:
			$datosEnvioDetalle="tipoEstadistica=".$_GET['tipoEstadistica']."&amp;genDetalle=1&amp;dependencia_busq=".$_GET['dependencia_busq'].
			"&amp;fecha_ini=".$_GET['fecha_ini']."&amp;fecha_fin=".$_GET['fecha_fin']."&amp;codus=".$_GET['codus']."&amp;tipoRadicado=".$_GET['tipoRadicado'].
      "&amp;codserie=".$_GET['codserie']."&amp;tsub=".$_GET['tsub'].
			"&amp;tipoDocumento=".$_GET['tipoDocumento']."&amp;mrecCodi=".$fila['HID_MREC_CODI']."&amp;mrecCodi=".$fila['HID_MREC_CODI'];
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

        	$numRadicado=$fila['NUMERO_DE_RADICADO'];
			switch ($numColumna){
					case 0:
						$salida=$indice;
						break;
					case 1:
                                              if(!is_null($fila['HID_RADI_PATH']) && $fila['HID_RADI_PATH'] != '')
                                                   {
                                                     $radi = $fila['NUMERO_DE_RADICADO'];

                                                     $resulVali = $verLinkArchivo->valPermisoRadi($radi);

                                                     $valImg = $resulVali['verImg'];
                                                     if($valImg == "SI")
                                                        $salida="<center><a class=\"vinculos\" href=\"#2\" onclick=\"funlinkArchivo('$radi','$ruta_raiz');\">".$fila['NUMERO_DE_RADICADO']."</a></center>";
                                                      else
		                                          $salida="<center><a class=vinculos href=javascript:noPermiso()>".$fila['NUMERO_DE_RADICADO']."</a></center>";
                                                      } else
                                                      $salida="<center class=\"leidos\">{$numRadicado}</center>";
						break;
					case 2:
                                                $radi = $fila['NUMERO_DE_RADICADO'];

                                                $resulVali = $verLinkArchivo->valPermisoRadi($radi);

                                                $valImg = $resulVali['verImg'];
						if($valImg == "SI")
		   				   $salida="<a class=\"vinculos\" href=\"{$ruta_raiz}verradicado.php?verrad=".$fila['NUMERO_DE_RADICADO']."&amp;".session_name()."=".session_id()."&amp;krd=".$_GET['krd']."&amp;carpeta=8&amp;nomcarpeta=Busquedas&amp;tipo_carp=0 \" >".$fila['FECHA_RADICADO']."</a>";
		   				else
                                                  $salida="<a class=vinculos href=javascript:noPermiso()>".$fila['FECHA_RADICADO']."</a>";
						break;

					case 3:
						$salida="<center class=\"leidos\">".$fila['ASUNTO']."</center>";
						break;
					case 4:
						$salida="<center class=\"leidos\">".$fila['NO_FOLIOS']."</center>";
						break;
					case 5:
						$salida="<center class=\"leidos\">".$fila['MEDIO_RECEPCION']."</center>";
						break;
					case 6:
						$salida="<center class=\"leidos\">".$fila['USUARIO_RADICADOR']."</center>";
						break;
			}
			return $salida;
		}
