<?php
/** CONSUTLA 001
  * Estadiscas por usuario
  * @autor JAIRO H LOSADA Correlibre.org
  * @version ORFEO 3.1
  *
  * Arreglo por LIliana Gomez 2012
  */

$coltp3Esp = '"'.$tip3Nombre[3][2].'"';
if(!$orno) $orno=2;
$tmp_substr = $db->conn->substr;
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

$ln=$_SESSION["digitosDependencia"];

if(!empty($dependencia_busq) && $dependencia_busq != 99999){
    $condicionDep = "AND b.depe_codi = $dependencia_busq";
}else{
    $condicionDep = '';
}

//Se incluye nuevo parametro de filtro para series subseries
$condSerie = "";
if(!empty($whereSerie))
{
  $condSerie = "INNER JOIN SGD_RDF_RETDOCF td ON r.RADI_NUME_RADI = td.RADI_NUME_RADI
  INNER JOIN SGD_MRD_MATRIRD md ON td.SGD_MRD_CODIGO = md.SGD_MRD_CODIGO ".$whereSerie;

}

$ascdesc=$adodb_tipo_orden;
$condSubSerie = "";
if(!empty($whereSubSerie))
{
  $condSerie .= $whereSubSerie;

}

switch($db->driver)
{
	case 'mssql':
	case 'postgresql':
	case 'postgres':
		$queryE = "SELECT 
			   b.depe_codi as HID_DEPE_USUA,
		           count(distinct r.radi_nume_radi) as RADICADOS,
			   b.depe_nomb as DEPENDENCIA
			FROM
			RADICADO r
			LEFT OUTER JOIN SGD_ANU_ANULADOS  x ON r.radi_nume_radi = x.radi_nume_radi
			LEFT OUTER JOIN DEPENDENCIA b ON b.depe_codi = x.depe_codi
			WHERE
			r.sgd_eanu_codigo in (1,2) and
			".$db->conn->SQLDate('Y/m/d', 'r.radi_fech_radi')." BETWEEN '$fecha_ini' AND '$fecha_fin'
			$condicionDep $whereActivos $whereTipoRadicado
			GROUP BY b.depe_nomb, b.depe_codi ORDER BY DEPENDENCIA $ascdesc";

		$queryEDetalle = "SELECT
				DISTINCT r.radi_nume_radi as RADICADO,
				b.depe_nomb as DEPENDENCIA_SOLICITA,
				u.usua_nomb as USUARIO_SOLICITA,
				b.depe_codi as HID_DEPE_USUA,

				CASE
				WHEN r.sgd_eanu_codigo = 1
					THEN 'Solicitado'
				WHEN r.sgd_eanu_codigo = 2
					THEN 'Anulado'
				WHEN r.sgd_eanu_codigo = 3
					THEN 'Rechazado'
				ELSE ''
				END ESTADO,

				x.sgd_anu_sol_fech as FECHA_SOLICITADO,
				x.sgd_anu_desc as DESC_ANULACION,
				r.radi_path as HID_RADI_PATH

			FROM
				RADICADO r
				LEFT OUTER JOIN SGD_ANU_ANULADOS  x ON r.radi_nume_radi = x.radi_nume_radi
				LEFT OUTER JOIN DEPENDENCIA b ON b.depe_codi = x.depe_codi
				LEFT OUTER JOIN USUARIO u ON x.usua_codi = u.usua_codi
						    and x.depe_codi = u.depe_codi
			WHERE
				r.sgd_eanu_codigo in (1,2) and
            			".$db->conn->SQLDate('Y/m/d', 'r.radi_fech_radi')." BETWEEN '$fecha_ini' AND '$fecha_fin'
            			$whereTipoRadicado $condicionDep ";
		$orderE = "	ORDER BY RADICADO $ascdesc";

		$queryETodosDetalle = $queryEDetalle . $condicionDep . $orderE;
		$queryEDetalle .= $condicionE . $orderE;

    break;

}

if($genDetalle==1){
	$titulos=array("#","1#RADICADO","2#DEPENDENCIA_SOLICITA","3#USUARIO_SOLICITA","4#ESTADO","5#FECHA_SOLICITADO","6#DESC_ANULACION");
}
else
	$titulos=array("#","1#Dependencia","2#Radicados");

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
		$salida=$fila['DEPENDENCIA'];
		break;
	case 2:

	$datosEnvioDetalle="tipoEstadistica=".$_GET['tipoEstadistica']."&amp;genDetalle=1&amp;dependencia_busq=".
		$fila['HID_DEPE_USUA']. "&amp;usua_doc=$usua_doc&amp;fecha_ini=".$_GET['fecha_ini']."&amp;fecha_fin=".$_GET['fecha_fin']."&amp;tipoRadicado=".$_GET['tipoRadicado'].
  "&amp;codserie=".$_GET['codserie']."&amp;tsub=".$_GET['tsub'].
  "&amp;tipoDocumento=".$_GET['tipoDocumento'];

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
		$salida="<center class=\"leidos\">".$fila['DEPENDENCIA_SOLICITA']."</center>";
	        break;
	case 3:
		$salida="<center class=\"leidos\">".$fila['USUARIO_SOLICITA']."</center>";
		break;
	case 4:
		$salida="<center class=\"leidos\">".$fila['ESTADO']."</center>";
		break;
	case 5:
		$salida="<center class=\"leidos\">".$fila['FECHA_SOLICITADO']."</center>";
		break;
	case 6:
		$salida="<center class=\"leidos\">".$fila['DESC_ANULACION']."</center>";
		break;
	}
	return $salida;
}
?>
