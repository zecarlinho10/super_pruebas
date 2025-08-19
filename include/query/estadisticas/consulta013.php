<?php
/** CONSULTA 011
	* Estadiscas de Numero de Radicados digitalizados y Hojas Digitalizadas.
	* @autor JAIRO H LOSADA - SSPD
	* @version ORFEO 3.1
	*
	*/

$codserie = $_GET['codserie'];

if($codserie != 0){
    $filtroSerie = " AND sr.id = $codserie ";

    $tsub = $_GET['tsub'];
    if($tsub != 0){
        $filtroSerie .= " AND sb.id = $tsub ";
    }
}else{
    $filtroSerie = ' ';
}

if($_GET['dependencia_busq']!='99999'){
    $filtrodep = " AND substr(SE.SGD_EXP_NUMERO,5,3) = '$dependencia_busq' ";
}else{
    $filtrodep = " ";
}

$coltp3Esp = '"'.$tip3Nombre[3][2].'"';
$ascdesc = $_GET['adodb_tipo_orden'];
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

      $queryE="SELECT
		D.DEPE_CODI as HID_DEPE_CODI,
        D.DEPE_NOMB as DEPENDENCIA,
        COUNT(1) as NUMERO_DE_EXPEDIENTES
        FROM
            SGD_SEXP_SECEXPEDIENTES SE

            LEFT OUTER JOIN DEPENDENCIA D
		        ON D.DEPE_CODI=SE.DEPE_CODI

            LEFT OUTER JOIN sgd_sbrd_subserierd sb
                ON sb.sgd_sbrd_codigo = SE.sgd_sbrd_id
                and sb.sgd_srd_codigo  = SE.sgd_srd_id

            LEFT OUTER JOIN sgd_srd_seriesrd sr ON sr.sgd_srd_codigo = SE.sgd_srd_id

        where ".$db->conn->SQLDate('Y/m/d', 'SE.SGD_SEXP_FECH')."
			BETWEEN '$fecha_ini' AND '$fecha_fin'
            $filtrodep
            $filtroSerie
		GROUP BY
			D.DEPE_CODI,
			D.DEPE_NOMB";

     $queryEDetalle = "SELECT
                 SE.SGD_EXP_NUMERO as EXPEDIENTE
                ,SE.SGD_SEXP_PAREXP1 as NOMBRE
                ,d.DEPE_NOMB as DEPENDENCIA
                ,SE.SGD_SEXP_FECH as FECHA_EXPEDIENTE
                ,B.USUA_NOMB as RESPONSABLE
                ,sr.sgd_srd_codigo  || '-' || sr.sgd_srd_descrip AS SERIE
                ,sb.sgd_sbrd_codigo || '-' || sb.sgd_sbrd_descrip AS SUBSERIE
       		 FROM
                SGD_SEXP_SECEXPEDIENTES SE
                LEFT OUTER JOIN  USUARIO B ON B.USUA_DOC=SE.USUA_DOC
                LEFT OUTER JOIN  SGD_EXP_EXPEDIENTE S ON S.SGD_EXP_NUMERO = SE.SGD_EXP_NUMERO
                LEFT OUTER JOIN  DEPENDENCIA d ON SE.DEPE_CODI = d.depe_codi
                LEFT OUTER JOIN sgd_sbrd_subserierd sb
                    ON sb.sgd_sbrd_codigo = SE.sgd_sbrd_id
                    and sb.sgd_srd_codigo  = SE.sgd_srd_id
                LEFT OUTER JOIN sgd_srd_seriesrd sr ON sr.sgd_srd_codigo = SE.sgd_srd_id
			WHERE
                ".$db->conn->SQLDate('Y/m/d', 'SE.SGD_SEXP_FECH')."
			    BETWEEN '$fecha_ini' AND '$fecha_fin'
                $filtrodep
                $filtroSerie
            GROUP BY
                EXPEDIENTE,
                NOMBRE,
                DEPENDENCIA,
                FECHA_EXPEDIENTE,
                RESPONSABLE,
                SERIE,
                SUBSERIE";



$orderE             = "	ORDER BY $orno $ascdesc";

$queryETodosDetalle = $queryEDetalle . $orderE;
$queryE .=  $orderE;

if(isset($_GET['genDetalle'])&& $_GET['genDetalle']==1){
	$titulos=array("#","1#EXPEDIENTE", "2#NOMBRE" , "3#DEPENDENCIA", "4#FECHA EXPEDIENTE", "5#RESPONSABLE", "6#SERIE",  "7#SUBSERIE");
} else {
	$titulos=array("#","2#DEPENDENCIA","2#NUMERO DE EXPEDIENTES");
}

function pintarEstadistica($fila,$indice,$numColumna) {
	global $ruta_raiz,$_POST,$_GET;
	$numColumna=isset($fila['DEPENDENCIA'])&&($numColumna==1)?3:$numColumna;
	$salida="";
	switch ($numColumna)
	{	case  0:
			$salida=$indice;
			break;
		case 1:
			$salida=$fila['USUA_NOMB'];
			break;
		case 2:
			$genDetalle=(isset($fila['USUA_NOMB']))?1:0;
			$dependecia=isset($fila['HID_DEPE_CODI'])?$fila['HID_DEPE_CODI']:$_POST['dependencia_busq'];
			$datosEnvioDetalle="tipoEstadistica=".$_REQUEST['tipoEstadistica']."&amp;genDetalle=1&amp;usua_doc=".urlencode($fila['USUA_DOC'])."&amp;dependencia_busq=".$dependecia."&amp;fecha_ini=".$_GET['fecha_ini']."&amp;fecha_fin=".$_GET['fecha_fin']."&amp;tipoRadicado=".$_POST['tipoRadicado']."&amp;tipoDocumento=".$_POST['tipoDocumento']."&amp;codUs=".$fila['HID_COD_USUARIO']."&amp;depeUs=".$fila['HID_DEPE_USUA']."&amp;tsub=".$_GET['tsub']."&amp;codserie=".$_GET['codserie'];
			$datosEnvioDetalle=(isset($_POST['usActivos']))?$datosEnvioDetalle."&amp;usActivos=".$_POST['usActivos']:$datosEnvioDetalle;
			$salida="<a href=\"genEstadistica.php?{$datosEnvioDetalle}&amp;krd={$krd}\" target=\"detallesSec\" >".$fila['NUMERO_DE_EXPEDIENTES']."</a>";
			break;
		case 3:
			$salida=$fila['DEPENDENCIA'];
			break;
		default: $salida=false;
	}

	return $salida;

}

function pintarEstadisticaDetalle($fila,$indice,$numColumna)
{
	global $ruta_raiz,$encabezado,$krd;
	$verImg=($fila['SGD_SPUB_CODIGO']==1)?($fila['USUARIO']!=$_SESSION['usua_nomb']?false:true):($fila['USUA_NIVEL']>$_SESSION['nivelus']?false:true);
	$verImg=$verImg&&($fila['SGD_EXP_PRIVADO']!=1);
	$numRadicado=$fila['RADI_NUME_RADI'];
	switch ($numColumna)
	{
		case 0:
			$salida=$indice;
			break;
		case 1:
			$salida=$salida="<center class=\"leidos\">".$fila['EXPEDIENTE']."</center>";
			break;
		case 2:
			$salida=$salida="<center class=\"leidos\">".$fila['NOMBRE']."</center>";
			break;
		case 3:
			$salida=$salida="<center class=\"leidos\">".$fila['DEPENDENCIA']."</center>";
			break;
		case 4:
			$salida="<center class=\"leidos\">".$fila['FECHA_EXPEDIENTE']."</center>";
			break;
		case 5:
			$salida="<center class=\"leidos\">".$fila['RESPONSABLE']."</center>";
			break;
		case 6:
			$salida="<center class=\"leidos\">".$fila['SERIE']."</center>";
			break;
		case 7:
			$salida="<center class=\"leidos\">".$fila['SUBSERIE']."</center>";
			break;
	}
	return $salida;
}
?>
