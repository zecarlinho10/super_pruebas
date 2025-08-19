<?php

switch($db->driver)
{

	case 'postgres':
	{
//echo "<><>".$dependencia_busq;
		//Si es 99999 significa que escogio todas las dependencias
		$whereDate=" r.radi_fech_radi BETWEEN '$fecha_ini'  AND '$fecha_fin 23:59:59' ";
	//	$filtrado = " GROUP BY PRODUCTO, SUBSERIE, N_RADICADO, NIT, NOMBRE, COD_SAP, PEDIDO, ORD_COMPRA, ACEPTACION, IMPORTE, MONEDA, ESTADO, FIRMA ";

		//$whereDate="r.radi_fech_radi >= '$fecha_ini'  AND r.radi_fech_radi <= '$fecha_fin' ";
        $whereDependencia = "  r.radi_depe_actu!=900 AND r.depe_codi!=900";
	if(isset($dependencia_busq) && $dependencia_busq != 99999){
		$whereDependencia .=" and  r.depe_codi=$dependencia_busq";
	}
        $queryE = "select r.radi_nume_radi as radicado,
        ur.usua_nomb as usuario_radica,
        case when d.sgd_dir_tdoc =4 then d.sgd_dir_nomremdes else '' end as EMPRESA,
        case when d.sgd_dir_tdoc =0 then d.sgd_dir_nomremdes   else '' end as REMITENTE,
        r.ra_asun as asunto,
		d.sgd_dir_doc as documento,
        r.radi_nume_guia as guia,
        r.radi_nume_folio as folios,
        r.radi_cuentai as referencia,
        r.fech_vcmto::date as vencimiento,
		mr.mrec_desc as medio_recepcion,
        t.sgd_tpr_descrip as tipo_documental,
        date_trunc('second',r.radi_fech_radi) as fecha,
		u.usua_nomb as usuario_actual,
		h.usua_nomb as usuario_responsable,
		date_trunc('second',h.hist_fech) as fecha_fin,
        h.hist_obse as observacion_cierre,
        h.depe_nomb as dependencia_finaliza,
        i.depe_nomb as dependencia_inicial,
        modi.usua_nomb usuario_ult_mod,
        date_trunc('second',modi.hist_fech) as fecha_ult_mod,
        rp.radi_nume_radi as radicado_respuesta,
        rp.guia as guia_respuesta,
        rp.recepcion as recepcion_respuesta,
        rp.fecha as fecha_respuesta,
        date_trunc('second',dig.hist_fech) as fecha_digitaliza,
	r.radi_desc_anex as descripcion_anexo,
	r.radi_nume_anexo as anexos,
        depe_radi.depe_nomb,
	DATE_PART('day',date_trunc('second',h.hist_fech)-date_trunc('second',r.radi_fech_radi)) as dias_tramite,
 	fech_vmto.usua_nomb as usua_mod_fecha_vencimiento,
	date_trunc('second',enr.hist_fech) as fecha_enrutador
   from radicado r
        left outer join (select h.radi_nume_radi,ur.usua_nomb from hist_eventos h left outer join usuario ur on h.usua_doc = ur.usua_doc where h.sgd_ttr_codigo in (2,30)) as ur  on ur.radi_nume_radi=r.radi_nume_radi
	left outer join sgd_tpr_tpdcumento t on r.tdoc_codi = t.sgd_tpr_codigo
	left outer join sgd_dir_drecciones d on r.radi_nume_radi = d.radi_nume_radi and d.sgd_dir_tipo = 1
    left outer join (select usua_nomb,radi_nume_radi, hist_fech, hist_obse,d.depe_nomb from hist_eventos h left outer join  usuario u on u.usua_doc=h.usua_doc left outer join dependencia d on h.depe_codi = d.depe_codi  where sgd_ttr_codigo=13) as h on h.radi_nume_radi=r.radi_nume_radi
    left outer join (select distinct on (radi_nume_radi) radi_nume_radi, depe_nomb from hist_eventos h left outer join dependencia d on h.depe_codi_dest=d.depe_codi  where sgd_ttr_codigo in (2,30) order by radi_nume_radi, hist_fech) as i on i.radi_nume_radi=r.radi_nume_radi
    left outer join (select usua_codi,depe_codi,usua_nomb from usuario) u  on u.usua_codi= r.radi_usua_actu and u.depe_codi = r.radi_depe_actu
    left outer join medio_recepcion mr on r.mrec_codi=mr.mrec_codi
    left outer join (select distinct on (r.radi_nume_deri) r.radi_nume_radi, r.radi_nume_guia as guia, mr.mrec_desc as recepcion, date_trunc('second',r.radi_fech_radi) as fecha,u.usua_nomb as usuario, r.radi_nume_deri  from radicado r left outer join medio_recepcion mr on r.mrec_codi=mr.mrec_codi left outer join (select usua_codi,depe_codi,usua_nomb from usuario) u  on u.usua_codi= r.radi_usua_radi and u.depe_codi = r.radi_depe_radi where r.radi_nume_deri<>0) as rp on r.radi_nume_radi = rp.radi_nume_deri
    left outer join (select radi_nume_radi, depe_codi_dest, hist_fech from hist_eventos h where sgd_ttr_codigo in (22,23) order by radi_nume_radi, hist_fech) as dig on dig.radi_nume_radi=r.radi_nume_radi
   left outer join (select radi_nume_radi, u.usua_nomb as usua_nomb, hist_fech from hist_eventos h left outer join usuario u on u.usua_codi=h.usua_codi and u.depe_codi = h.depe_codi where sgd_ttr_codigo in (17,18,11,32) ) as modi on modi.radi_nume_radi = r.radi_nume_radi
   left outer join (select radi_nume_radi, u.usua_nomb as usua_nomb, hist_fech from hist_eventos h left outer join usuario u on u.usua_codi=h.usua_codi and u.depe_codi = h.depe_codi where sgd_ttr_codigo in (98) ) as fech_vmto on fech_vmto.radi_nume_radi = r.radi_nume_radi
   left outer join (select depe_nomb, depe_codi from dependencia) as depe_radi on depe_radi.depe_codi = r.radi_depe_actu
   left outer join ( select distinct on (radi_nume_radi) radi_nume_radi, hist_fech,depe_codi,depe_codi_dest, hist_obse from hist_eventos where depe_codi = depe_codi_dest  and sgd_ttr_codigo=9 order by radi_nume_radi, hist_fech ) as enr on enr.radi_nume_radi = r.radi_nume_radi
	where 
		$whereDate AND
			$whereDependencia
			$filtrado
		ORDER BY FECHA, RADICADO";

        //$queryE= $queryE . $condicionE;

		/** CONSULTA PARA VER DETALLES	*/
        $queryEDetalle = $queryE;
        $queryETodosDetalle = $queryE;
//echo $queryE;
    }break;

}

if(isset($_GET['genDetalle'])&& $_GET['genDetalle']==1)
{
    $titulos=array("#",
                   "1#N_Radicado",
                   "2#Usuario Radicador",
                   "3#Empresa remitente",
                   "4#Ciudadano remitente",
                   "5#Asunto",
                   "6#Documento remitente",
                   "7#Guia radicado",
                   "8#Número de folios",
                   "9#Número de referencia",
                   "10#Fecha de vencimiento",
                   "11#Medio de recepción",
                   "12#Tipo documental",
                   "13#Fecha de radicación",
                   "14#Usuario actual",
                   "15#Usuario responsable",
                   "16#Fecha finalización",
                   "17#Observación de cierre",
                   "18#Dependencia que Finaliza",
                   "19#Dependencia inicial",
                   "20#Fecha de digitalización",
                   "21#Usuario de ultima modificación",
                   "22#Fecha ultima modificación",
                   "23#Radicado de respuesta",
                   "24#Guía de respuesta",
                   "25#Recepción de respuesta",
                   "26#Fecha de respuesta",
		   "27#Modificación fecha de vencimiento",
		   "28#Dependencia Actual",
		   "29#Días desde radicación hasta archivo",
		   "30#Descripción anexos",
		   "31#Anexos",
		   "32#Fecha de reasignación"
		   
    );
}
else
{
    $titulos=array("#",
                   "1#N_Radicado",
                   "2#Usuario Radicador",
                   "3#Empresa remitente",
                   "4#Ciudadano remitente",
                   "5#Asunto",
                   "6#Documento remitente",
                   "7#Guia radicado",
                   "8#Número de folios",
                   "9#Número de referencia",
                   "10#Fecha de vencimiento",
                   "11#Medio de recepción",
                   "12#Tipo documental",
                   "13#Fecha de radicación",
                   "14#Usuario actual",
                   "15#Usuario responsable",
                   "16#Fecha finalización",
                   "17#Observación de cierre",
                   "18#Dependencia que Finaliza",
                   "19#Dependencia inicial",
                   "20#Fecha de digitalización",
                   "21#Usuario de ultima modificación",
                   "22#Fecha ultima modificación",
                   "23#Radicado de respuesta",
                   "24#Guía de respuesta",
                   "25#Recepción de respuesta",
                   "26#Fecha de respuesta",
                   "27#Modificación fecha de vencimiento",
		   "28#Dependencia Actual",
		   "29#Días desde radicación hasta archivo",
		   "30#Descripción anexos",
		   "31#Anexos",
		   "32#Fecha de reasignación"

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
      $salida = $fila['RADICADO'];    
      break;
  case 2:
      $salida=$fila['USUARIO_RADICA'];
      break;
  case 3:
      $salida=$fila['EMPRESA'];
      break;
  case 4:
      $salida=$fila['REMITENTE'];
      break;
  case 5:
      $salida=$fila['ASUNTO'];
      break;
  case 6:
      $salida=$fila['DOCUMENTO'];
      break;
  case 7:
      $salida=$fila['GUIA'];
      break;
  case 8:
      $salida=$fila['FOLIOS'];
      break;
  case 9:
      $salida=$fila['REFERENCIA'];
      break;
  case 10:
      $salida=$fila['VENCIMIENTO'];
      break;
  case 11:
      $salida=$fila['MEDIO_RECEPCION'];
      break;
  case 12:
      $salida=$fila['TIPO_DOCUMENTAL'];
      break;
  case 13:
      $radi = $fila['RADICADO'];
      $resulVali = $verLinkArchivo->valPermisoRadi($radi);
      $valImg = $resulVali['verImg'];
      if($valImg == "SI")
          $salida="<a class=\"vinculos\" href=\"{$ruta_raiz}verradicado.php?verrad=".$fila['RADICADO']."&amp;".session_name()."=".session_id()."&amp;krd=".$_GET['krd']."&amp;carpeta=8&amp;nomcarpeta=Busquedas&amp;tipo_carp=0 \" >".$fila['FECHA']."</a>";
      else
          $salida="<a class=vinculos href=javascript:noPermiso()>".$fila['FECHA']."</a>";
      break;
  case 14:
      $salida=$fila['USUARIO_ACTUAL'];
      break;
  case 15:
      $salida=$fila['USUARIO_RESPONSABLE'];
      break;
  case 16:
      $salida=$fila['FECHA_FIN'];
      break;
  case 17:
      $salida=$fila['OBSERVACION_CIERRE'];
      break;
  case 18:
      $salida=$fila['DEPENCENCIA_FINALIZA'];
      break;
  case 19:
      $salida=$fila['DEPENDENCIA_INICIAL'];
      break;
  case 20:
      $salida=$fila['FECHA_DIGITALIZA'];
      break;
  case 21:
      $salida=$fila['USUARIO_ULT_MOD'];
      break;
  case 22:
      $salida=$fila['FECHA_ULT_MOD'];
      break;
  case 23:
      $salida=$fila['RADICADO_RESPUESTA'];
      break;
  case 24:
      $salida=$fila['GUIA_RESPUESTA'];
      break;
  case 25:
      $salida=$fila['RECEPCION_RESPUESTA'];
      break;
  case 26:
      $salida=$fila['FECHA_RESPUESTA'];
      break;
  case 27:
      $salida=$fila['USUA_MOD_FECHA_VENCIMIENTO'];
      break;
  case 28:
      $salida=$fila['DEPE_NOMB'];
      break;
  case 29:
      $salida=$fila['DIAS_TRAMITE'];
      break;
  case 30:
      $salida=$fila['DESCRIPCION_ANEXO'];
      break;
  case 31:
      $salida=$fila['ANEXOS'];
      break;
  case 32:
      $salida=$fila['FECHA_ENRUTADOR'];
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
        switch ($numColumna){
        case  0:
            $datosEnvioDetalle="tipoEstadistica=".$_GET['tipoEstadistica']."&amp;genDetalle=1&amp;usua_doc=$usua_doc&amp;fecha_ini=".$_GET['fecha_ini']."&amp;fecha_fin=".$_GET['fecha_fin'];
            $salida=$indice;
            break;
        case 1:
            $salida = $fila['RADICADO'];    
            break;
        case 2:
            $salida=$fila['USUARIO_RADICA'];
            break;
        case 3:
              $salida=$fila['EMPRESA'];
              break;
        case 4:
            $salida=$fila['REMITENTE'];
                  break;
                  case 5:
                      $salida=$fila['ASUNTO'];
                      break;
        case 6:
            $salida=$fila['DOCUMENTO'];
            break;
        case 7:
            $salida=$fila['GUIA'];
            break;
        case 8:
            $salida=$fila['FOLIOS'];
            break;
        case 9:
            $salida=$fila['REFERENCIA'];
            break;
        case 10:
            $salida=$fila['VENCIMIENTO'];
            break;
        case 11:
            $salida=$fila['MEDIO_RECEPCION'];
            break;
        case 12:
            $salida=$fila['TIPO_DOCUMENTAL'];
            break;
        case 13:
            $radi = $fila['RADICADO'];
            $resulVali = $verLinkArchivo->valPermisoRadi($radi);
            $valImg = $resulVali['verImg'];
            if($valImg == "SI")
                $salida="<a class=\"vinculos\" href=\"{$ruta_raiz}verradicado.php?verrad=".$fila['RADICADO']."&amp;".session_name()."=".session_id()."&amp;krd=".$_GET['krd']."&amp;carpeta=8&amp;nomcarpeta=Busquedas&amp;tipo_carp=0 \" >".$fila['FECHA']."</a>";
            else
                $salida="<a class=vinculos href=javascript:noPermiso()>".$fila['FECHA']."</a>";
            break;
        case 14:
            $salida=$fila['USUARIO_ACTUAL'];
            break;
        case 15:
            $salida=$fila['USUARIO_RESPONSABLE'];
            break;
        case 16:
            $salida=$fila['FECHA_FIN'];
            break;
        case 17:
            $salida=$fila['OBSERVACION_CIERRE'];
            break;
        case 18:
            $salida=$fila['DEPENCENCIA_FINALIZA'];
            break;
        case 19:
            $salida=$fila['DEPENDENCIA_INICIAL'];
            break;
        case 20:
            $salida=$fila['FECHA_DIGITALIZA'];
            break;
        case 21:
            $salida=$fila['USUARIO_ULT_MOD'];
            break;
        case 22:
            $salida=$fila['FECHA_ULT_MOD'];
            break;
        case 23:
            $salida=$fila['RADICADO_RESPUESTA'];
            break;
        case 24:
            $salida=$fila['GUIA_RESPUESTA'];
            break;
        case 25:
            $salida=$fila['RECEPCION_RESPUESTA'];
            break;
        case 26:
            $salida=$fila['FECHA_RESPUESTA'];
            break;
  	case 27:
      	    $salida=$fila['USUA_MOD_FECHA_VENCIMIENTO'];
      	    break;
  case 28:
      $salida=$fila['DEPE_NOMB'];
      break;
  case 29:
      $salida=$fila['DIAS_TRAMITE'];
      break;
  case 30:
      $salida=$fila['DESCRIPCION_ANEXO'];
      break;
  case 31:
      $salida=$fila['ANEXOS'];
      break;
  case 32:
      $salida=$fila['FECHA_ENRUTADOR'];
      break;
        default: $salida=false;
            break;
        }
return $salida;
}

?>
