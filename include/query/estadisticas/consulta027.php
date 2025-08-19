<?php

switch($db->driver)
{

	case 'postgres':
	{
		//Si es 99999 significa que escogio todas las dependencias
		$whereDate=" r.radi_fech_radi BETWEEN '$fecha_ini'  AND '$fecha_fin 23:59:59' ";
	//	$filtrado = " GROUP BY PRODUCTO, SUBSERIE, N_RADICADO, NIT, NOMBRE, COD_SAP, PEDIDO, ORD_COMPRA, ACEPTACION, IMPORTE, MONEDA, ESTADO, FIRMA ";

		//$whereDate="r.radi_fech_radi >= '$fecha_ini'  AND r.radi_fech_radi <= '$fecha_fin' ";
        $whereDependencia = " S.SGD_SRD_CODIGO = 48 AND r.radi_depe_actu!=900 AND r.depe_codi!=900";
    $queryE = "SELECT r.radi_nume_radi as RADICADO,
		d.sgd_dir_nomremdes as RAZON_SOCIAL,
		d.sgd_dir_doc as NIT,
    me.metadatos->>'NUM_FACTURA' as NUM_FACTURA,
    sb.sgd_sbrd_descrip as PRODUCTO,
    t.sgd_tpr_descrip as SUBPRODUCTO,
    date_trunc('second',r.radi_fech_radi) as FECHA,
		'Electricaribe' as SOCIEDAD,
    'Barranquilla' as OFICINA,
		mr.mrec_desc as MEDIO_RECEPCION,
    me.metadatos->>'CODIGO_SAP' as COD_SAP,
    me.metadatos->>'NUM_ORDEN_COMPRA' as ORD_COMPRA,
    me.metadatos->>'NUM_ACEPTACION' as ACEPTACION,
    me.metadatos->>'NUM_IMPORTE' as IMPORTE,
    me.metadatos->>'TIPO_MONEDA' as MONEDA,
		me.metadatos->>'NUM_PEDIDO' as PEDIDO,
    me.metadatos->>'ESTADO' as ESTADO ,
		u.usua_nomb as USUARIO_ACTUAL,
		h.usua_nomb as FINALIZA_TRAMITE,
    me.metadatos->>'FIRMA_ACEPTACION' as FIRMA,
		date_trunc('second',h.hist_fech) AS FECHA_FIN,
   r.radi_nume_deri as ASOCIADO,
    me.metadatos->>'MOTIVO' as descripcion_anulacion

	FROM radicado r
	left outer join sgd_rdf_retdocf rdf on r.radi_nume_radi=rdf.radi_nume_radi
    left outer join sgd_mrd_matrird mrd on rdf.sgd_mrd_codigo=mrd.sgd_mrd_codigo
	left outer join sgd_tpr_tpdcumento t on mrd.sgd_tpr_codigo = t.sgd_tpr_codigo
	left outer join sgd_srd_seriesrd s on mrd.sgd_srd_codigo =s.sgd_srd_codigo
	left outer join sgd_sbrd_subserierd sb on mrd.sgd_srd_codigo=sb.sgd_srd_codigo and mrd.sgd_sbrd_codigo = sb.sgd_sbrd_codigo
	left outer join sgd_dir_drecciones d on r.radi_nume_radi = d.radi_nume_radi
	left outer join (  select radi_nume_radi,jsonb_object_agg(rad_meta_datos::jsonb) as metadatos from sgd_rad_metadatos group by radi_nume_radi) as me on r.radi_nume_radi = me.radi_nume_radi
    left outer join (select distinct on (radi_nume_radi) usua_nomb,radi_nume_radi, hist_fech from hist_eventos h left outer join  usuario u on u.usua_doc=h.usua_doc where sgd_ttr_codigo=13 ) as h on h.radi_nume_radi=r.radi_nume_radi
    left outer join (select usua_codi,depe_codi,usua_nomb from usuario) u  on u.usua_codi= r.radi_usua_actu and u.depe_codi = r.radi_depe_actu
    left outer join medio_recepcion mr on r.mrec_codi=mr.mrec_codi
		WHERE

		$whereDate AND
			$whereDependencia
			$filtrado
		ORDER BY FECHA, RADICADO, SUBPRODUCTO, PRODUCTO";

				//$queryE= $queryE . $condicionE;

		/** CONSULTA PARA VER DETALLES	*/


	$queryEDetalle = $queryE;
    $queryETodosDetalle = $queryE;
    }break;

}

if(isset($_GET['genDetalle'])&& $_GET['denDetalle']=1)
{
    $titulos=array("#",
                   "1#N_Radicado",
                   "2#Razón social",
                   "3#NIT.",
                   "4#Numero de documentos",
                   "5#Producto",
                   "6#Subproducto",
                   "7#Fecha radicacion",
                   "8#Sociedad",
                   "9#Oficina",
                   "10#Medio recepción",
                   "11#Código SAP",
                   "12#Orden de compra",
                   "13#Aceptación de servicio",
                   "14#Importe",
                   "15#Moneda",
                   "16#Pedido",
                   "17#Estado",
                   "18#Usuario Actual",
                   "19#Finaliza tramite",
                   "20#firma",
	           "21#Fecha Fin",
		   "22#Asociado",
		   "23#Motivo"
		);
}
else
{
   $titulos=array("#",
                   "1#N_Radicado",
                   "2#Razón social",
                   "3#NIT.",
                   "4#Numero de documentos",
                   "5#Producto",
                   "6#Subproducto",
                   "7#Fecha radicacion",
                   "8#Sociedad",
                   "9#Oficina",
                   "10#Medio recepción",
                   "11#Código SAP",
                   "12#Orden de compra",
                   "13#Aceptación de servicio",
                   "14#Importe",
                   "15#Moneda",
                   "16#Pedido",
                   "17#Estado",
                   "18#Usuario Actual",
                   "19#Finaliza tramite",
                   "20#firma",
		   "21#Fecha Fin",
		   "22#Asociado",
		   "23#Motivo"
		 );
}
		function pintarEstadistica($fila,$indice,$numColumna)
{
	//var_dump($fila);
  global $ruta_raiz,$encabezado,$krd, $db;
        include_once "$ruta_raiz/js/funtionImage.php";
        include_once "$ruta_raiz/tx/verLinkArchivo.php";
        $verLinkArchivo = new verLinkArchivo($db);
        $numRadicado=$fila['RADICADO'];
  switch ($numColumna)
  {
  case  0:
      $datosEnvioDetalle="tipoEstadistica=".$_GET['tipoEstadistica']."&amp;genDetalle=1&amp;usua_doc=$usua_doc&amp;fecha_ini=".$_GET['fecha_ini']."&amp;fecha_fin=".$_GET['fecha_fin'];
    $salida=$indice;
    break;
  case 1:
    $salida=$fila['RADICADO'];
    break;
  case 2:
    $salida=$fila['RAZON_SOCIAL'];
    break;
  case 3:
    $salida=$fila['NIT'];
    break;
  case 4:
    $salida=$fila['NUM_FACTURA'];
    break;
  case 5:
    $salida=$fila['PRODUCTO'];
    break;
  case 6:
    $salida=$fila['SUBPRODUCTO'];
    break;
  case 7:
      $radi = $fila['RADICADO'];
     $resulVali = $verLinkArchivo->valPermisoRadi($radi);
     $valImg = $resulVali['verImg'];
     if($valImg == "SI")
       $salida="<a class=\"vinculos\" href=\"{$ruta_raiz}verradicado.php?verrad=".$fila['RADICADO']."&amp;".session_name()."=".session_id()."&amp;krd=".$_GET['krd']."&amp;carpeta=8&amp;nomcarpeta=Busquedas&amp;tipo_carp=0 \" >".$fila['FECHA']."</a>";
     else
       $salida="<a class=vinculos href=javascript:noPermiso()>".$fila['FECHA']."</a>";
          break;
  case 8:
    $salida=$fila['SOCIEDAD'];
    break;
  case 9:
    $salida=$fila['OFICINA'];
    break;
  case 10:
    $salida=$fila['MEDIO_RECEPCION'];
    break;
  case 11:
    $salida=$fila['COD_SAP'];
    break;
  case 12:
    $salida=$fila['ORD_COMPRA'];
    break;
  case 13:
    $salida=$fila['ACEPTACION'];
    break;
  case 14:
	$salida=$fila['IMPORTE'];
	break;
  case 15:
	$salida=$fila['MONEDA'];
	break;
  case 16:
    $salida=$fila['PEDIDO'];
	break;
  case 17:
	$salida=$fila['ESTADO'];
	break;
  case 18:
	$salida=$fila['USUARIO_ACTUAL'];
	break;
  case 19:
	$salida=$fila['FINALIZA_TRAMITE'];
	break;
  case 20:
	$salida=$fila['FIRMA'];
	break;
  case 21:
	$salida=$fila['FECHA_FIN'];
	break;
  case 22:
	$salida=$fila['ASOCIADO'];
	break;
  case 23:
	$salida=$fila['DESCRIPCION_ANULACION'];
	break;
  default: $salida=false;
  break;
}
  return $salida;
}

function pintarEstadisticaDetalle($fila,$indice,$numColumna)
{
	//var_dump($fila);
  global $ruta_raiz,$encabezado,$krd, $db;
        include_once "$ruta_raiz/js/funtionImage.php";
        include_once "$ruta_raiz/tx/verLinkArchivo.php";
        $verLinkArchivo = new verLinkArchivo($db);
        $numRadicado=$fila['RADICADO'];
  switch ($numColumna)
  {
  case  0:
      $datosEnvioDetalle="tipoEstadistica=".$_GET['tipoEstadistica']."&amp;genDetalle=1&amp;usua_doc=$usua_doc&amp;fecha_ini=".$_GET['fecha_ini']."&amp;fecha_fin=".$_GET['fecha_fin'];
    $salida=$indice;
    break;
  case 1:
    $salida=$fila['RADICADO'];
    break;
  case 2:
    $salida=$fila['RAZON_SOCIAL'];
    break;
  case 3:
    $salida=$fila['NIT'];
    break;
  case 4:
    $salida=$fila['NUM_FACTURA'];
    break;
  case 5:
    $salida=$fila['PRODUCTO'];
    break;
  case 6:
    $salida=$fila['SUBPRODUCTO'];
    break;
  case 7:
      $radi = $fila['RADICADO'];
     $resulVali = $verLinkArchivo->valPermisoRadi($radi);
     $valImg = $resulVali['verImg'];
     if($valImg == "SI")
       $salida="<a class=\"vinculos\" href=\"{$ruta_raiz}verradicado.php?verrad=".$fila['RADICADO']."&amp;".session_name()."=".session_id()."&amp;krd=".$_GET['krd']."&amp;carpeta=8&amp;nomcarpeta=Busquedas&amp;tipo_carp=0 \" >".$fila['FECHA']."</a>";
     else
       $salida="<a class=vinculos href=javascript:noPermiso()>".$fila['FECHA']."</a>";
          break;
  case 8:
    $salida=$fila['SOCIEDAD'];
    break;
  case 9:
    $salida=$fila['OFICINA'];
    break;
  case 10:
    $salida=$fila['MEDIO_RECEPCION'];
    break;
  case 11:
    $salida=$fila['COD_SAP'];
    break;
  case 12:
    $salida=$fila['ORD_COMPRA'];
    break;
  case 13:
    $salida=$fila['ACEPTACION'];
    break;
  case 14:
	$salida=$fila['IMPORTE'];
	break;
  case 15:
	$salida=$fila['MONEDA'];
	break;
  case 16:
    $salida=$fila['PEDIDO'];
	break;
  case 17:
	$salida=$fila['ESTADO'];
	break;
  case 18:
	$salida=$fila['USUARIO_ACTUAL'];
	break;
  case 19:
	$salida=$fila['FINALIZA_TRAMITE'];
	break;
  case 20:
	$salida=$fila['FIRMA'];
	break;
  case 21:
	$salida=$fila['FECHA_FIN'];
	break;
  case 22:
	if($fila['ASOCIADO']!=0)
	$salida=$fila['ASOCIADO'];
	break;
  case 23:
	$salida=$fila['DESCRIPCION_ANULACION'];
	break;
  default: $salida=false;
  break;
}
  return $salida;
}

?>
