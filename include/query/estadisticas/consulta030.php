<?php
switch($db->driver)
{

	case 'postgres':
	{
		//Si es 99999 significa que escogio todas las dependencias
		$whereDate=" r.radi_fech_radi BETWEEN '$fecha_ini' AND '$fecha_fin 23:59:59' ";
	//	$filtrado = " GROUP BY PRODUCTO, SUBSERIE, N_RADICADO, NIT, NOMBRE, COD_SAP, PEDIDO, ORD_COMPRA, ACEPTACION, IMPORTE, MONEDA, ESTADO, FIRMA ";

		//$whereDate="r.radi_fech_radi >= '$fecha_ini'  AND r.radi_fech_radi <= '$fecha_fin' ";
        $whereDependencia = " S.SGD_SRD_CODIGO = 48 AND r.radi_depe_actu!=900 AND r.depe_codi!=900";
		$queryE =
		       
		"SELECT 
		r.radi_nume_radi as RAD,
		date_trunc('second',r.radi_fech_radi) as FECH_RAD,
		d.sgd_dir_nomremdes as NOM_REMITENTE,
		d.sgd_dir_doc as ID_REMITENTE,
		u.usua_nomb as USUA_ACTUAL,
		dp.depe_nomb as DEP_ACTUAL,
		date_trunc('second',h.hist_fech) as FECH_FIN_TRAMITE,
		c.rad_meta_datos->>'MOTIVO_RECLAMACION' as MOTIVO_RECLAMACION,
		m.rad_meta_datos->>'MOTIVO_DE_RECLAMACION2' as TIPIF_INTERNA,
		m.rad_meta_datos->>'SUBTIPIFICACION' as SUBTIPIFICACION, 
		rp.radi_nume_radi as RADICADO_RESPUESTA,
		c.rad_meta_datos->>'RADICADO_DEFENSOR' as RAD_DEFENSOR
		from radicado r 
		left join sgd_rad_metadatos c on r.radi_nume_radi=c.radi_nume_radi and c.rad_meta_etapa=1
		left join sgd_rad_metadatos m on r.radi_nume_radi=m.radi_nume_radi and m.rad_meta_etapa=2
		left join usuario u on r.radi_usua_actu=u.usua_codi and r.radi_depe_actu=u.depe_codi
		left join dependencia dp on r.radi_depe_actu=dp.depe_codi
		left join sgd_dir_drecciones d on r.radi_nume_radi=d.radi_nume_radi
left join hist_eventos h on r.radi_nume_radi=h.radi_nume_radi and h.sgd_ttr_codigo=13
left join (select distinct on (r.radi_nume_deri) r.radi_nume_radi, r.radi_nume_guia as guia, mr.mrec_desc as recepcion, date_trunc('second',r.radi_fech_radi) as fecha, u.usua_nomb as usuario, r.radi_nume_deri from radicado r left join medio_recepcion mr on r.mrec_codi=mr.mrec_codi left outer join (select usua_codi,depe_codi,usua_nomb from usuario) u on u.usua_codi=r.radi_usua_radi and u.depe_codi =r.radi_depe_radi where r.radi_nume_deri<>0) as rp on r.radi_nume_radi=rp.radi_nume_deri
WHERE m.rad_meta_proceso=3 or c.rad_meta_proceso=3
                AND
		$whereDate 
		ORDER BY FECH_RAD, RAD";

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
                   "2#Fecha radicacion",
                   "3#Remitente",
                   "4#Identificacion",
                   "5#Usuario Actual",
                   "6#Dependencia Actual",
		   "7#Fecha de finaliza trámite",
                   "8#Motivo de reclamación",
                   "9#Motivo de reclamación – Tipificación",
                   "10#Subtipificación",
		   "11#No radicado respuesta",
		   "12#Radicado Defensor",

		);
}
else
{
    $titulos=array("#",
                   "1#N_Radicado",
                   "2#Fecha radicacion",
                   "3#Remitente",
                   "4#Identificacion",
                   "5#Usuario Actual",
                   "6#Dependencia Actual",
		   "7#Fecha de finaliza trámite",
                   "8#Motivo de reclamación",
                   "9#Motivo de reclamación – Tipificación",
                   "10#Subtipificación",
		   "11#No radicado respuesta",
		   "12#Radicado Defensor",
		);
}


function pintarEstadistica($fila,$indice,$numColumna)
{
	//var_dump($fila);
global $ruta_raiz,$encabezado,$krd, $db;
include_once "$ruta_raiz/js/funtionImage.php";
include_once "$ruta_raiz/tx/verLinkArchivo.php";
$linkImagen = "$ruta_raiz/bodega/$radiPath";
$verLinkArchivo = new verLinkArchivo($db);
$radiPath = $fila["HID_RADI_PATH"];
$numRadicado=$fila['RAD'];
  	switch ($numColumna)
 	{
  	   case  0:
      		$datosEnvioDetalle="tipoEstadistica=".$_GET['tipoEstadistica']."&amp;genDetalle=1&amp;usua_doc=$usua_doc&amp;fecha_ini=".$_GET['fecha_ini']."&amp;fecha_fin=".$_GET['fecha_fin'];
    		$salida=$indice;
    		break;
  case 1:

    if(!is_null($fila['RAD']) && $fila['RAD'] != '')
      {
        $radi = $fila['RAD'];
	$resulVali = $verLinkArchivo->valPermisoRadi($radi);
	$valImg = $resulVali['verImg'];
	if($valImg == "SI" && !is_null($resulVali["pathImagen"])){
		$salida="<center><a href='javascript:void(0)' onclick=\"funlinkArchivo('$radi','$ruta_raiz');\">".$fila['RAD']."</a></center>";}
        else{
	  $salida="<center><p>$radi</p></center>";}
      } else{
	      $salida="<center>$numRadicado</center>";}
    break;
  case 2:
    $radi = $fila['RAD'];
    $resulVali = $verLinkArchivo->valPermisoRadi($radi);
    $valImg = $resulVali['verImg'];
    if($valImg == "SI")
    $salida="<a class=\"vinculos\" href=\"{$ruta_raiz}verradicado.php?verrad=".$fila['RAD']."&amp;".session_name()."=".session_id()."&amp;krd=".$_GET['krd']."&amp;carpeta=8&amp;nomcarpeta=Busquedas&amp;tipo_carp=0 \" >".$fila['FECH_RAD']."</a>";
    else
    $salida="<a class=vinculos href=javascript:noPermiso()>".$fila['FECH_RAD']."</a>";
    break;
  case 3:
    $salida=$fila['NOM_REMITENTE'];
    break;
  case 4:
    $salida=$fila['ID_REMITENTE'];
    break;
  case 5:
    $salida=$fila['USUA_ACTUAL'];
    break;
  case 6:
    $salida=$fila['DEP_ACTUAL'];
    break;
  case 7:
    $salida=$fila['FECH_FIN_TRAMITE'];
    break;
  case 8:
    $salida=$fila['MOTIVO_RECLAMACION'];
    break;
  case 9:
    $salida=$fila['TIPIF_INTERNA'];
    break;
  case 10:
    $salida=$fila['SUBTIPIFICACION'];
    break;
  case 11:
    $salida=$fila['RADICADO_RESPUESTA'];
    break;
  case 12:
    $salida=$fila['RAD_DEFENSOR'];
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
  $linkImagen = "$ruta_raiz/bodega/$radiPath";
  $verLinkArchivo = new verLinkArchivo($db);
  $numRadicado=$fila['RAD'];
  $radiPath = $fila["HID_RADI_PATH"];
  switch ($numColumna)
  {
    case  0:
      $datosEnvioDetalle="tipoEstadistica=".$_GET['tipoEstadistica']."&amp;genDetalle=1&amp;usua_doc=$usua_doc&amp;fecha_ini=".$_GET['fecha_ini']."&amp;fecha_fin=".$_GET['fecha_fin'];
    $salida=$indice;
    break;
    case 1:	    												
	if(!is_null($fila['RAD']) && $fila['RAD'] != '')
	{
	    $radi = $fila['RAD'];
	    $resulVali = $verLinkArchivo->valPermisoRadi($radi);
	    $valImg = $resulVali['verImg'];
	    if($valImg == "SI" && !is_null($resulVali["pathImagen"]))
	    {
		    $salida="<center><a href='javascript:void(0)' onclick=\"funlinkArchivo('$radi','$ruta_raiz');\">".$fila['RAD']."</a></center>";}
	    else{
	     $salida="<center><p>$radi</p></center>";}
	  } else{
		  $salida="<center>$numRadicado</center>";}
    break;
  case 2:
     $radi = $fila['RAD'];
     $resulVali = $verLinkArchivo->valPermisoRadi($radi);
     $valImg = $resulVali['verImg'];
     if($valImg == "SI")
       $salida="<a class=\"vinculos\" href=\"{$ruta_raiz}verradicado.php?verrad=".$fila['RAD']."&amp;".session_name()."=".session_id()."&amp;krd=".$_GET['krd']."&amp;carpeta=8&amp;nomcarpeta=Busquedas&amp;tipo_carp=0 \" >".$fila['FECH_RAD
']."</a>";
     else
       $salida="<a class=vinculos href=javascript:noPermiso()>".$fila['FECH_RAD']."</a>";
    break;
  case 3:
    $salida=$fila['NOM_REMITENTE'];
    break;
  case 4:
    $salida=$fila['ID_REMITENTE'];
    break;
  case 5:
    $salida=$fila['USUA_ACTUAL'];
    break;
  case 6:
    $salida=$fila['DEP_ACTUAL'];
    break;
  case 7:
    $salida=$fila['FECH_FIN_TRAMITE'];
    break;
  case 8:
    $salida=$fila['MOTIVO_RECLAMACION'];
    break;
  case 9:
    $salida=$fila['TIPIF_INTERNA'];
    break;
  case 10:
    $salida=$fila['SUBTIPIFICACION'];
    break;
  case 11:
    $salida=$fila['RADICADO_RESPUESTA'];
    break;
  case 12:
    $salida=$fila['RAD_DEFENSOR'];
    break;
  default: $salida=false;
  break;
}
  return $salida;
}

?>
