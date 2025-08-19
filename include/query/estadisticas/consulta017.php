<?php
/** RADICADOS DE ENTRADA RECIBIDOSç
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
if($_GET["tipoDocumentos"]) $tipoDocumentos=$_GET["tipoDocumentos"];

$whereTipoDocumento = "";
if(!empty($tipoDocumentos) and $tipoDocumentos!='9999' and $tipoDocumentos!='9998' and $tipoDocumentos!='9997')
	{
		$whereTipoDocumento.=" AND t.SGD_TPR_CODIGO in ( ". $tipoDocumentos . ")";
	}elseif ($tipoDocumentos=="9997")
	{
		$whereTipoDocumento.=" AND t.SGD_TPR_CODIGO = 0 ";
	}
$whereTipoRadicado  = str_replace("A.","r.",$whereTipoRadicado);
$whereTipoRadicado  = str_replace("a.","r.",$whereTipoRadicado);
switch($db->driver)
{
  case 'postgres':
    { if ( $dependencia_busq != 99999)
      { $condicionE = " AND h.DEPE_CODI_DEST=$dependencia_busq AND b.DEPE_CODI=$dependencia_busq ";
			  $condicionE = " AND b.DEPE_CODI=$dependencia_busq ";
			 }

    $queryE = "
          SELECT MIN(b.USUA_NOMB) USUARIO
          , count(distinct r.RADI_NUME_RADI) RADICADOS
          , MIN(b.USUA_CODI) HID_COD_USUARIO
          , MIN(b.depe_codi) HID_DEPE_USUA
        FROM RADICADO r $condSerie,
				USUARIO b, HIST_EVENTOS h, SGD_TPR_TPDCUMENTO t
        WHERE
          h.HIST_DOC_DEST=b.usua_doc
          AND r.tdoc_codi=t.sgd_tpr_codigo
          $condicionE
          AND h.RADI_NUME_RADI=r.RADI_NUME_RADI
	  AND (r.sgd_trad_codigo = 2 OR (r.sgd_trad_codigo = 1 AND r.radi_nume_deri=0))
          AND h.SGD_TTR_CODIGO in(2,9,12,16)
          AND TO_CHAR(r.radi_fech_radi,'yyyy/mm/dd') BETWEEN '$fecha_ini'  AND '$fecha_fin'
        $whereTipoRadicado
        ";

      if($codEsp) $queryE .= " AND r.EESP_CODI = $codEsp ";
      $queryE .= " GROUP BY b.USUA_LOGIN  ORDER BY $orno $ascdesc ";

      /** CONSULTA PARA VER DETALLES */

    $condicionUS = " AND b.USUA_CODI=$codUs
                     AND b.depe_codi = $depeUs ";
    $orderE = " ORDER BY $orno $ascdesc";
    /** CONSULTA PARA VER TODOS LOS DETALLES
    */

	  $condSerie=str_replace('r.','rp.',$condSerie);
	  //$condSerie=str_replace('td.','t.',$condSerie);
      $queryEDetalle = "
        SELECT DISTINCT
          rp.RADI_NUME_RADI RADICADO
          , b.USUA_NOMB USUARIO
          , rp.RA_ASUN ASUNTO
          , rp.radi_cuentai as REFERENCIA
          , TO_CHAR(rp.RADI_FECH_RADI, 'DD/MM/YYYY') FECHA_RADICACION
          , rh.RADI_NUME_RADI RADICADO_SALIDA
          , dep.depe_nomb as DEPENDENCIA_CREACION
          , TO_CHAR(rh.RADI_FECH_RADI, 'DD/MM/YYYY') FECHA_CREACION_SALIDA
          , TO_CHAR(renv.sgd_renv_fech, 'DD/MM/YYYY') as FECHA_ENVIO
          , t.SGD_TPR_DESCRIP as  TIPO_DOCUMENTO
          , t.SGD_TPR_TERMINO as TERMINO
	  , d1.sgd_dir_nombre DESTINATARIO
	  , m1.muni_nomb as MUNICIPIO_1
      	  , usua_crea.usua_nomb SALIDA_CREADOR
          , rp.RADI_PATH HID_RADI_PATH
      	  , U2.USUA_NOMB as USUARIO_ACTUAL
	  , depa.depe_nomb as DEPENDENCIA_ACTUAL
        FROM
          HIST_EVENTOS h
	  LEFT OUTER JOIN radicado rp on h.RADI_NUME_RADI=rp.RADI_NUME_RADI
          	AND h.SGD_TTR_CODIGO in(2,9,12,16)
          LEFT OUTER JOIN USUARIO b on h.HIST_DOC_DEST=b.usua_doc
          LEFT JOIN  sgd_dir_drecciones d1  ON d1.radi_nume_radi=rp.radi_nume_radi
          LEFT OUTER JOIN dependencia depa on rp.radi_depe_actu= depa.depe_codi
	  LEFT JOIN radicado rh on rp.radi_nume_radi = rh.radi_nume_deri
          LEFT OUTER JOIN usuario usua_crea on rh.radi_depe_radi=usua_crea.depe_codi and rh.radi_usua_radi=usua_crea.usua_codi
          LEFT OUTER JOIN dependencia dep on rh.radi_depe_radi=dep.depe_codi
          LEFT OUTER JOIN sgd_renv_regenvio renv on rh.radi_nume_radi=renv.radi_nume_sal
	  LEFT OUTER JOIN  USUARio u2 on rp.radi_depe_actu=u2.depe_codi and rp.radi_usua_actu=u2.usua_codi
	  $condSerie
            , SGD_TPR_TPDCUMENTO t
            , MUNICIPIO m1
	WHERE
              rp.tdoc_codi=t.sgd_tpr_codigo
          AND d1.sgd_dir_tipo=1
	  AND (rp.sgd_trad_codigo = 2 OR (rp.sgd_trad_codigo = 1 AND rp.radi_nume_deri=0))
          AND d1.muni_codi=m1.muni_codi AND d1.dpto_codi=m1.dpto_codi
          AND TO_CHAR(rp.radi_fech_radi,'yyyy/mm/dd') BETWEEN '$fecha_ini'  AND '$fecha_fin'
            $condicionE
     $whereTipoRadicado $whereTipoDocumento";
    if($codEsp) $queryEDetalle .= " AND rp.EESP_CODI = $codEsp ";
    $queryETodosDetalle = $queryEDetalle . $orderE;
    $queryEDetalle .= $condicionUS . $orderE;

    }break;
}

if(isset($_GET['genDetalle'])&& $_GET['denDetalle']=1)
  $titulos=array("#","1#RADICADO","2#USUARIO","3#ASUNTO","4#REFERENCIA","5#FECHA RADICACION","6#RADICADO_SALIDA","7#DEPENDENCIA_CREACION","8#FECHA_CREACION_SALIDA","9#FECHA ENVIO","10#TIPO DOCUMENTO","11#TERMINO","12#DESTINATARIO","13#MUNICIPIO_1","14#SALIDA_CREADOR","15#USUARIO_ACTUAL","16#DEPENDENCIA_ACTUAL");
else
  $titulos=array("#","1#Usuario","2#Radicados");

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
      $datosEnvioDetalle="tipoEstadistica=".$_GET['tipoEstadistica']."&amp;genDetalle=1&amp;usua_doc=".urlencode($fila['HID_USUA_DOC']).
			"&amp;dependencia_busq=".$_GET['dependencia_busq']."&amp;fecha_ini=".$_GET['fecha_ini']."&amp;fecha_fin=".$_GET['fecha_fin'].
			"&amp;codserie=".$_GET['codserie']."&amp;tsub=".$_GET['tsub'].
			"&amp;tipoRadicado=".$_GET['tipoRadicado']."&amp;tipoDocumentos=".$_GET['tipoDocumento']."&amp;codUs=".$fila['HID_COD_USUARIO']."&amp;depeUs=".$fila['HID_DEPE_USUA'];
      $datosEnvioDetalle=(isset($_GET['usActivos']))?$datosEnvioDetalle."&codExp=$codExp&amp;usActivos=".$_GET['usActivos']:$datosEnvioDetalle;
      $salida="<a href=\"genEstadistica.php?{$datosEnvioDetalle}&codEsp=".$_GET["codEsp"]."&amp;krd={$krd}\"  target=\"detallesSec\" >".$fila['RADICADOS']."</a>";
      break;
    case 3:
      $salida=$fila['TRAMITADOS'];
      break;
    default: $salida=false;
  }
return $salida;
}
function pintarEstadisticaDetalle($fila,$indice,$numColumna){
      global $ruta_raiz,$encabezado,$krd,$db;
      //$verImg=($fila['SGD_SPUB_CODIGO']==1)?($fila['USUARIO']!=$_SESSION['usua_nomb']?false:true):($fila['USUA_NIVEL']>$_SESSION['nivelus']?false:true);
        include_once "$ruta_raiz/js/funtionImage.php";
        //include_once "$ruta_raiz/tx/verLinkArchivo.php";
        //$verLinkArchivo = new verLinkArchivo($db);
	$numRadicado=$fila['RADICADO'];
      switch ($numColumna){
          case 0:
            $salida=$indice;
            break;
          case 1:
            if($fila['HID_RADI_PATH'])
                  {
                    $radi = $fila['RADICADO'];
                    //$resulVali = $verLinkArchivo->valPermisoRadi($radi);
                   // $valImg = $resulVali['verImg'];
                   // if($valImg == "SI")
                      $salida="<center><a class=\"vinculos\" href=\"#2\" onclick=\"funlinkArchivo('$radi','$ruta_raiz');\">".$fila['RADICADO']."</a></center>";
                    //else
		      // $salida="<center><a class=vinculos href=javascript:noPermiso()>".$fila['RADICADO']."</a></center>";
                    } else
                      $salida="<center class=\"leidos\">{$numRadicado}</center>";
            break;
            case 2:
              $salida="<center class=\"leidos\">".$fila['USUARIO']."</center>";
              break;
            case 3:
              $salida="<center class=\"leidos\">".$fila['ASUNTO']."</center>";
              break;

            case 4:
              $salida="<center class=\"leidos\">".$fila['REFERENCIA']."</center>";
              break;
            case 5:
		$radi = $fila['RADICADO'];
                //$resulVali = $verLinkArchivo->valPermisoRadi($radi);
                //$valImg = $resulVali['verImg'];
		//if($valImg == "SI")
		   $salida="<a class=\"vinculos\" href=\"{$ruta_raiz}verradicado.php?verrad=".$fila['RADICADO']."&amp;".session_name()."=".session_id()."&amp;krd=".$_GET['krd']."&amp;carpeta=8&amp;nomcarpeta=Busquedas&amp;tipo_carp=0 \" >".$fila['FECHA_RADICACION']."</a>";
		 //else
                   // $salida="<a class=vinculos href=javascript:noPermiso()>".$fila['FECHA_RADICACION']."</a>";
            break;
          case 6:
            $salida="<center class=\"leidos\">".$fila['RADICADO_SALIDA']."</center>";
            break;
          case 7:
            $salida="<center class=\"leidos\">".$fila['DEPENDENCIA_CREACION']."</center>";
            break;
          case 8:
            $salida="<center class=\"leidos\">".$fila['FECHA_CREACION_SALIDA']."</center>";
            break;
          case 9:
            $salida="<center class=\"leidos\">".$fila['FECHA_ENVIO']."</center>";
            break;
          case 10:
            $salida="<center class=\"leidos\">".$fila['TIPO_DOCUMENTO']."</center>";
            break;
          case 11:
            $salida="<center class=\"leidos\">".$fila['TERMINO']."</center>";
            break;
          case 12:
            $salida="<center class=\"leidos\">".$fila['DESTINATARIO']."</center>";
            break;
          case 13:
            $salida="<center class=\"leidos\">".$fila['MUNICIPIO_1']."</center>";
            break;
          case 14:
            $salida="<center class=\"leidos\">".$fila['SALIDA_CREADOR']."</center>";
            break;
          case 15:
            $salida="<center class=\"leidos\">".$fila['USUARIO_ACTUAL']."</center>";
            break;
          case 16:
            $salida="<center class=\"leidos\">".$fila['DEPENDENCIA_ACTUAL']."</center>";
            break;
      }
      return $salida;
    }
									//$db->conn->debug = true;
//echo $queryEDetalle;
?>
