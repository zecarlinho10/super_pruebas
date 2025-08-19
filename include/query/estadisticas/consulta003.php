<?php
/** CONSUTLA 001
  *Estadisticas por medio de envio -Salida *******
  *se tienen en cuenta los registros enviados por la dep xx contando la masiva ----
	* * @autor JAIRO H LOSADA - SSPD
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
$seguridad=",B.CODI_NIVEL USUA_NIVEL,R.SGD_SPUB_CODIGO";
$whereTipoRadicado  = str_replace("r.","a.",$whereTipoRadicado);
$whereTipoRadicado  = str_replace("R.","a.",$whereTipoRadicado);

//Se incluye nuevo parametro de filtro para series subseries
$condSerie = "";
if(!empty($whereSerie))
{
	$condSerie = "INNER JOIN SGD_RDF_RETDOCF td ON a.RADI_NUME_RADI = td.RADI_NUME_RADI
	INNER JOIN SGD_MRD_MATRIRD md ON td.SGD_MRD_CODIGO = md.SGD_MRD_CODIGO ".$whereSerie;

}

$condSubSerie = "";
if(!empty($whereSubSerie))
{
	$condSerie .= $whereSubSerie;

}

switch($db->driver)
{
	case 'oracle':
	case 'oci8':
	case 'oci805':
	case 'ocipo':
		{
			if ($whereDependencia && $dependencia_busq != 99999) {
				$wdepend = " AND b.depe_codi = $dependencia_busq ";
			}

			$queryE =
			"SELECT
			b.USUA_DOC HID_COD_USUARIO
			, HID_DEPE_USUA
			,b.USUARIO
			,b.sgd_fenv_codigo CODIGO_ENVIO
			,c.sgd_fenv_descrip MEDIO_ENVIO
			,b.tot_reg TOTAL_ENVIADOS
			,b.sgd_fenv_codigo HID_CODIGO_ENVIO
		   FROM
            (SELECT COUNT(1) tot_reg,
                    c.sgd_fenv_codigo ,
                    b.USUA_NOMB USUARIO,
                    b.depe_codi HID_DEPE_USUA,
                    b.usua_doc USUA_DOC
                FROM SGD_RENV_REGENVIO c
                    LEFT OUTER JOIN USUARIO b on substr(c.usua_doc,1,15) = b.usua_doc
                    , radicado a
				$condSerie
				WHERE
					TO_CHAR(c.SGD_RENV_FECH,'yyyy/mm/dd') BETWEEN '$fecha_ini'  AND '$fecha_fin'
					AND a.radi_nume_radi = c.radi_nume_sal
					$wdepend
					$whereTipoRadicado
				GROUP BY b.USUA_NOMB, c.sgd_fenv_codigo) b, SGD_FENV_FRMENVIO c
                WHERE b.sgd_fenv_codigo=c.sgd_fenv_codigo
                ORDER BY $orno $ascdesc";

			/** CONSULTA PARA VER DETALLES */

			$condicionDep = " AND b.depe_codi = $depeUs ";
			$condicionE = " AND c.sgd_fenv_codigo = $fenvCodi AND b.USUA_doc = '".trim($codUs)."' ";

			$queryEDetalle = "SELECT  c.RADI_NUME_SAL RADICADO
				,d.sgd_fenv_descrip ENVIO_POR
				,b.USUA_NOMB ENVIADO_POR
				,c.sgd_renv_fech FECHA_ENVIO
				,c.sgd_renv_planilla PLANILLA
				,c.sgd_fenv_codigo HID_CODIGO_ENVIO
                FROM SGD_RENV_REGENVIO c
                    LEFT OUTER JOIN USUARIO b on substr(c.usua_doc,1,15) = b.usua_doc
                    , radicado a
				    , SGD_FENV_FRMENVIO d
				$condSerie
				WHERE
				    c.sgd_fenv_codigo=d.sgd_fenv_codigo
					AND TO_CHAR(c.SGD_RENV_FECH,'yyyy/mm/dd') BETWEEN '$fecha_ini'  AND '$fecha_fin'
					AND a.radi_nume_radi = c.radi_nume_sal
                    AND d.c.sgd_fenv_codigo = $fenvCodi
					$wdepend
					$whereTipoRadicado ";

			$orderE = "	ORDER BY $orno $ascdesc ";

 			/** CONSULTA PARA VER TODOS LOS DETALLES
	 		*/
			$queryETodosDetalle = $queryEDetalle . $orderE;
			$queryEDetalle .= $condicionE . $condicionDep . $orderE;

		}break;
	default:
		{	// Este default trabaja con Mssql 2K, 2K5.
			$queryE = " SELECT
                            c.sgd_fenv_descrip AS MEDIO_ENVIO,
                            b.tot_reg AS TOTAL_ENVIADOS,
                            b.sgd_fenv_codigo AS HID_CODIGO_ENVIO
                        FROM  (SELECT
                                    COUNT(c.SGD_RENV_CANTIDAD) AS tot_reg,
                                    RIGHT(c.SGD_FENV_CODIGO::varchar,1) as SGD_FENV_CODIGO
                                FROM
                                    SGD_RENV_REGENVIO c,
                                    RADICADO a
								$condSerie
								WHERE ".$db->conn->SQLDate('Y/m/d', 'a.radi_fech_radi')." BETWEEN '$fecha_ini'  AND '$fecha_fin' AND
									$whereTipoRadicado
									a.radi_nume_radi = c.radi_nume_sal
								GROUP BY 2
							  ) b, SGD_FENV_FRMENVIO c
						WHERE b.sgd_fenv_codigo::numeric=c.sgd_fenv_codigo
						ORDER BY MEDIO_ENVIO";

			/** CONSULTA PARA VER DETALLES   */
			$condicionE = " AND d.sgd_fenv_codigo = $fenvCodi";
            $queryEDetalle = "SELECT
                                cast(c.RADI_NUME_SAL as varchar(20)) AS RADICADO,
                                d.sgd_fenv_descrip AS ENVIO_POR,
                                b.USUA_NOMB as ENVIADO_POR,
                                c.sgd_renv_fech AS FECHA_ENVIO,
                                c.sgd_renv_planilla AS PLANILLA,
                                a.radi_nume_guia as NO_GUIA,
                                c.sgd_fenv_codigo AS HID_CODIGO_ENVIO,
                                x.DEPE_NOMB as DEPENDENCIA_ORIGEN
					       FROM SGD_RENV_REGENVIO c
								 , SGD_FENV_FRMENVIO d, USUARIO b, radicado a, dependencia x
					       WHERE RIGHT(c.SGD_FENV_CODIGO::varchar,1)::numeric=d.sgd_fenv_codigo AND
                            a.radi_depe_radi = x.depe_codi AND
					       ".$db->conn->SQLDate('Y/m/d', 'a.radi_fech_radi')." BETWEEN '$fecha_ini'  AND '$fecha_fin' AND
                            a.radi_nume_radi = c.radi_nume_sal
                            and cast(c.usua_doc as varchar(15)) =  b.USUA_doc";

			$orderE = "	ORDER BY $orno $ascdesc ";

	 		/** CONSULTA PARA VER TODOS LOS DETALLES */
			$queryETodosDetalle = $queryEDetalle . $orderE;
			$queryEDetalle .= $condicionE . $condicionDep . $orderE;
		}break;
}

if(isset($_GET['genDetalle'])&& $_GET['denDetalle']=1)
	$titulos=array("#","1#RADICADO","2#ENVIO POR","3#FECHA ENVIO","4#PLANILLA", "5#No. GUIA","6#DEPENDENCIA ORIGEN","6#ENVIADO POR");
else
	$titulos=array("#","1#MEDIO DE ENVIO","2#TOTAL ENVIADOS");

function pintarEstadistica($fila,$indice,$numColumna){
                global $ruta_raiz,$_GET,$_GET,$krd,$usua_doc;
                $salida="";
                switch ($numColumna){
                        case  0:
                                $salida=$indice;
                                break;
			 case 1:
                                $salida=$fila['MEDIO_ENVIO'];
                        break;
			 case 2:
                   $datosEnvioDetalle="tipoEstadistica=".$_GET['tipoEstadistica']."&amp;genDetalle=1&amp;fenvCodi=".$fila['HID_CODIGO_ENVIO'].
  							 	 "&amp;fecha_ini=".$_GET['fecha_ini']."&amp;fecha_fin=".$_GET['fecha_fin'];

                  $salida="<a href=\"genEstadistica.php?{$datosEnvioDetalle}&amp;krd={$krd}\"  target=\"detallesSec\" >".$fila['TOTAL_ENVIADOS']."</a>";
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

                                        case 2: $salida=$fila['ENVIO_POR'];
                                                break;

                                        case 3:
                                                $salida="<center class=\"leidos\">".$fila['FECHA_ENVIO']."</center>";
                                                break;

                                        case 4:
                                                $salida="<center class=\"leidos\">".$fila['PLANILLA']."</center>";
                                                break;

                                        case 5:
                                                $salida="<center class=\"leidos\">".$fila['NO_GUIA']."</center>";
                                                break;
                                        case 6:
                                                $salida="<center class=\"leidos\">".$fila['DEPENDENCIA_ORIGEN']."</center>";
                                                break;
                                        case 7:
                                                $salida="<center class=\"leidos\">".$fila['ENVIADO_POR']."</center>";
                                                break;
                        }
                        return $salida;

}
?>
