<?php

$coltp3Esp = '"'.$tip3Nombre[3][2].'"';

if(!$orno) $orno=2;

$tmp_substr = $db->conn->substr;

$ln=$_SESSION["digitosDependencia"];


if($dependencia_busq != "99999") {

    $condicionE = " AND r.radi_depe_actu =$dependencia_busq ";

    if(!empty($codus)){
        $condicionE  .= " AND r.radi_usua_actu = $codus ";
    }

} else {
    $condicionE = '' ;
}

if(!empty($codus) && !empty($depeUs)){
    $condicionE = " AND r.radi_depe_actu =$depeUs ";
    $condicionE  .= " AND r.radi_usua_actu = $codus ";
}

if(!empty($tipoRadicado)){
}

//Se incluye nuevo parametro de filtro para series subseries
$condSerie = "";
$condSubSerie = "";

if(!empty($whereSerie)) {

    $condSerie .= "
            JOIN SGD_RDF_RETDOCF td ON r.RADI_NUME_RADI = td.RADI_NUME_RADI
            JOIN SGD_MRD_MATRIRD md ON td.SGD_MRD_CODIGO = md.SGD_MRD_CODIGO
            $whereSerie
        ";

    if(!empty($whereSubSerie)) {
      $condSerie .= $whereSubSerie;
    }

} else {

    $condSerie .= "
            LEFT OUTER JOIN SGD_RDF_RETDOCF td ON r.RADI_NUME_RADI = td.RADI_NUME_RADI
            LEFT OUTER JOIN SGD_MRD_MATRIRD md ON td.SGD_MRD_CODIGO = md.SGD_MRD_CODIGO
            $whereSerie
        ";

}

switch($db->driver){

	case 'postgres': {

        $queryE = "
                        SELECT
                                b.depe_codi ||' - '|| b.USUA_NOMB as USUARIO_RADICADOR,
                                count(1) as RADICADOS,
                                b.usua_codi as HID_COD_USUARIO,
                                b.depe_codi as HID_DEPE_USUA
                        FROM
                                RADICADO r

                                INNER JOIN SGD_RAD_METADATOS h on
                                        h.RAD_META_PROCESO = 1
                                    and h.rad_meta_etapa   = 1
                                    and h.radi_nume_radi   = r.radi_nume_radi

                                INNER JOIN USUARIO b on r.radi_usua_actu = b.usua_codi
                                        and b.depe_codi = r.radi_depe_actu

                                $condSerie

                                WHERE
                                        ".$db->conn->SQLDate('Y/m/d', 'r.radi_fech_radi')."
                                        BETWEEN '$fecha_ini' AND '$fecha_fin'
                                        $condicionE
                                        GROUP BY
                                                b.usua_codi,
                                                b.depe_codi,
                                                b.USUA_NOMB ORDER BY $orno $ascdesc";

                /** CONSULTA PARA VER DETALLES */
                $queryEDetalle = "SELECT $radi_nume_radi as RADICADO
                        ,r.RADI_FECH_RADI as FECHA_RADICADO
                        ,t.SGD_TPR_NAME as TIPO_DE_DOCUMENTO
                        ,r.RA_ASUN as ASUNTO
                        ,b.usua_nomb as USUARIO_RADICADOR
                        ,r.RADI_PATH as HID_RADI_PATH
                        , dir.SGD_DIR_NOMREMDES as DESTINATARIO
                        ,df.DEPE_NOMB as DEPENDENCIA_RADICADOR
                        ,depa.DEPE_NOMB as DEPENDENCIA_ACTUAL
                        ,ua.usua_nomb AS USUARIO_ACTUAL
                        ,sb.sgd_sbrd_descrip AS SUBSERIE
                        ,sr.sgd_srd_descrip AS SERIE
                        ,dir.sgd_dir_nomremdes AS SOLICITANTE
                        ,h.RAD_META_DATOS ->> 'TIPO_DE_SOLICITUD' AS TIPO_SOLICITUD
                        ,r.RADI_NUME_FOLIO AS NUMERO_FOLIOS
                        ,c.mrec_desc as MEDIO_RECEPCION


                        ,h.RAD_META_DATOS ->> 'TIPO_DE_VIGILADO'    as    TIPO_DE_VIGILADO
                        ,h.RAD_META_DATOS ->> 'ESTADO_CIVIL'        as    ESTADO_CIVIL
                        ,h.RAD_META_DATOS ->> 'PROTECCION_CONSTITUCIONAL' as PROTECCION_CONSTITUCIONAL
                        ,h.RAD_META_DATOS ->> 'TIPO_DE_SOLICITANTE' as  TIPO_DE_SOLICITANTE
                        ,h.RAD_META_DATOS ->> 'GRUPO_ETNICO'        as  GRUPO_ETNICO
                        ,h.RAD_META_DATOS ->> 'NIVEL_EDUCATIVO'     as  NIVEL_EDUCATIVO
                        ,h.RAD_META_DATOS ->> 'TIPO_DE_SOLICITUD'   as  TIPO_DE_SOLICITUD
                        ,h.RAD_META_DATOS ->> 'DESCRIPCION_DE_HECHOS' as  DESCRIPCION_DE_HECHOS
                        ,h.RAD_META_DATOS ->> 'RAZON_SOCIAL'        as  RAZON_SOCIAL
                        ,h.RAD_META_DATOS ->> 'TIPO_DE_PQR'         as  TIPO_DE_PQR
                        ,h.RAD_META_DATOS ->> 'MEDIO_DE_RESPUESTA_' as  MEDIO_DE_RESPUESTA_
                        ,h.RAD_META_DATOS ->> 'PERSONA_RELACIONADA' as  PERSONA_RELACIONADA
                        ,h.RAD_META_DATOS ->> 'GENERO_DEL_PETICIONARIO' as  GENERO_DEL_PETICIONARIO
                        ,h.RAD_META_DATOS ->> 'FECHA_DE_LOS_HECHOS' as  FECHA_DE_LOS_HECHOS

                        , an.RADI_NUME_SALIDA as RADICADO_SALIDA
                        , an.ANEX_DESC as DESCRIPCION_RADICADO_SALIDA
                        , dep.depe_nomb as DEPE_CREADOR
                        , an.ANEX_RADI_FECH
                        , TO_CHAR(an.ANEX_FECH_ENVIO, 'DD/MM/YYYY') ANEX_FECH_ENVIO
                        , (".$db->sysdate()."::date - r.RADI_FECH_RADI::date) DIAS_RADICADO
                        , u5.usua_nomb USUA_ANTE
                        ,( select
                            (CASE
                                        WHEN anex_estado = 2
                                          THEN 'Radicado'
                                        WHEN anex_estado = 3
                                          THEN 'Marcardo por Enviar'
                                        WHEN anex_estado = 4
                                          THEN 'Enviado'
                                        ELSE ''
                                    END) AS estado_anexo
                            FROM
                                    ANEXOS
                            WHERE
                                    radi_nume_salida = rh.radi_nume_radi
                            order by anex_estado desc limit 1
                        ) as ESTADO_ANEXO
                        ,d5.depe_nomb AS DEPENDENCIA_ANTERIOR
                        ,( select
                                RAD_META_DATOS ->> 'CARACTERIZACIÓN_PQR' as CARACTERIZACION
                           FROM
                                SGD_RAD_METADATOS
                           WHERE
                                RAD_META_PROCESO = 1
                            and rad_meta_etapa   = 2
                            and radi_nume_radi   = r.radi_nume_radi
                        ) as CARACTERIZACION

                        ,( select
                                RAD_META_DATOS ->> 'TIPO_DE_RESPUESTA'   as TIPO_DE_RESPUESTA
                           FROM
                                SGD_RAD_METADATOS
                           WHERE
                                RAD_META_PROCESO = 1
                            and rad_meta_etapa   = 2
                            and radi_nume_radi   = r.radi_nume_radi
                        ) as  TIPO_DE_RESPUESTA

                        FROM dependencia df
                            ,USUARIO ua
                            ,RADICADO r

                            INNER JOIN SGD_RAD_METADATOS h on
                                        h.RAD_META_PROCESO = 1
                                    and h.rad_meta_etapa   = 1
                                    and h.radi_nume_radi   = r.radi_nume_radi

                            INNER JOIN USUARIO b on r.radi_usua_radi = b.usua_codi
                                        and b.depe_codi = r.radi_depe_radi

                        LEFT OUTER JOIN SGD_TPR_TPDCUMENTO t ON r.tdoc_codi=t.SGD_TPR_CODIGO
                        LEFT OUTER JOIN SGD_DIR_DRECCIONES dir ON r.radi_nume_radi = dir.radi_nume_radi
                        and dir.sgd_dir_tipo = '1'
			
			LEFT OUTER JOIN radicado rh ON rh.radi_nume_deri = r.radi_nume_radi
                        LEFT OUTER JOIN anexos an
                                  ON (RH.RADI_NUME_RADI=an.RADI_NUME_SALIDA and an.anex_estado>=2)

                        left outer join dependencia depa on r.radi_depe_actu= depa.depe_codi
                        left outer join dependencia dep on an.anex_depe_creador=dep.depe_codi

                        $condSerie

                        LEFT OUTER JOIN sgd_srd_seriesrd sr ON sr.id = md.sgd_srd_id
                        LEFT OUTER JOIN sgd_sbrd_subserierd sb
				            ON sb.id = md.sgd_sbrd_id
				             and sb.sgd_srd_id = md.sgd_srd_id

                        LEFT OUTER JOIN usuario u5 on r.radi_usu_ante = u5.usua_login
                        LEFT OUTER JOIN dependencia d5 on d5.depe_codi = u5.depe_codi

					   inner join MEDIO_RECEPCION c on c.mrec_codi =r.mrec_codi

                        WHERE
                        r.tdoc_codi=t.sgd_tpr_codigo  AND
                        r.radi_depe_actu=ua.depe_codi AND
                        r.radi_usua_actu=ua.usua_codi AND
                        r.RADI_DEPE_RADI=df.DEPE_CODI AND
                        ".$db->conn->SQLDate('Y/m/d', 'r.radi_fech_radi')."
                            BETWEEN '$fecha_ini' AND '$fecha_fin'
                         $condicionE ";

                $queryETodosDetalle = $queryEDetalle . $condicionDep;

	}break;
}

if($genDetalle==1){
    $titulos=array("#"
   ,"1#RADICADO"
   ,"2#FECHA RADICADO"
   ,"3#TIPO DOCUMENTO"
   ,"4#ASUNTO"
   ,"5#USUARIO RADICADOR"
   ,"6#DESTINATARIO"
   ,"7#DEPENDENCIA RADICADOR"
   ,"8#DEPENDENCIA ACTUAL"
   ,"9#USUARIO ACTUAL"
   ,"10#NUM FOLIOS"
   ,"11#SERIE"
   ,"12#SUB-SERIE"
   ,"13#TIPO SOLICITUD"
   ,"14#SOLICITANTE"
   ,"15#MEDIO RECEPCION"
   ,"16#TIPO VIGILADO"
   ,"17#ESTADO CIVIL"
   ,"18#PROTECCION CONSTITUCIONAL"
   ,"19#TIPO DE SOLICITANTE"
   ,"20#GRUPO ETNICO"
   ,"21#NIVEL EDUCATIVO"
   ,"22#TIPO DE SOLICITUD"
   ,"23#DESCRIPCION_DE HECHOS"
   ,"24#RAZON SOCIAL"
   ,"25#TIPO DE PQR"
   ,"26#MEDIO DE RESPUESTA"
   ,"27#PERSONA RELACIONADA"
   ,"28#GENERO DEL PETICIONARIO"
   ,"29#FECHA DE LOS HECHOS"
   ,"30#RADICADO DE SALIDA"
   ,"31#DESCRIPCION RADICADO SALIDA"
   ,"32#DEPE CREADOR"
   ,"33#ANEX RADI_FECH"
   ,"34#ANEX FECH_ENVIO"
   ,"35#DIAS RADICADO"
   ,"36#USUARIO ANTERIOR"
   ,"37#ESTADO ANEXO"
   ,"38#CARACTERIZACION"
   ,"39#TIPO DE RESPUESTA"
   ,"40#DEPENDENCIA_ANTERIOR"
    );
}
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
		$salida=$fila['USUARIO_RADICADOR'];
		break;
	case 2:
	$datosEnvioDetalle="tipoEstadistica=".$_GET['tipoEstadistica']."&amp;genDetalle=1&amp;dependencia_busq=".$_GET['dependencia_busq'].
  "&amp;usua_doc=$usua_doc&amp;fecha_ini=".$_GET['fecha_ini']."&amp;fecha_fin=".$_GET['fecha_fin']."&amp;tipoRadicado=".$_GET['tipoRadicado'].
  "&amp;codserie=".$_GET['codserie']."&amp;tsub=".$_GET['tsub'].
  "&amp;tipoDocumento=".$_GET['tipoDocumento']."&amp;codus=".$fila['HID_COD_USUARIO']."&amp;depeUs=".$fila['HID_DEPE_USUA'];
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
		 $radi = $fila['RADICADO'];
                 $resulVali = $verLinkArchivo->valPermisoRadi($radi);
                 $valImg = $resulVali['verImg'];
		 if($valImg == "SI")
		   $salida="<a class=\"vinculos\" href=\"{$ruta_raiz}verradicado.php?verrad=".$fila['RADICADO']."&amp;".session_name()."=".session_id()."&amp;krd=".$_GET['krd']."&amp;carpeta=8&amp;nomcarpeta=Busquedas&amp;tipo_carp=0 \" >".$fila['FECHA_RADICADO']."</a>";
		 else
                   $salida="<a class=vinculos href=javascript:noPermiso()>".$fila['FECHA_RADICADO']."</a>";
	        break;
	case 3:
		$salida="<center class=\"leidos\">".$fila['TIPO_DE_DOCUMENTO']."</center>";
		break;
	case 4:
		$salida="<center class=\"leidos\">".$fila['ASUNTO']."</center>";
		break;
	case 5:
		$salida="<center class=\"leidos\">".$fila['USUARIO_RADICADOR']."</center>";
		break;
	case 6:
		$salida="<center class=\"leidos\">".$fila['DESTINATARIO']."</center>";
		break;
	case 7:
		$salida="<center class=\"leidos\">".$fila['DEPENDENCIA_RADICADOR']."</center>";
		break;
	case 8:
		$salida="<center class=\"leidos\">".$fila['DEPENDENCIA_ACTUAL']."</center>";
		break;
	case 9:
		$salida="<center class=\"leidos\">".$fila['USUARIO_ACTUAL']."</center>";
		break;
	case 10:
		$salida="<center class=\"leidos\">".$fila['NUMERO_FOLIOS']."</center>";
		break;
	case 11:
		$salida="<center class=\"leidos\">".$fila['SERIE']."</center>";
		break;
	case 12:
		$salida="<center class=\"leidos\">".$fila['SUBSERIE']."</center>";
		break;
	case 13:
		$salida="<center class=\"leidos\">".$fila['TIPO_SOLICITUD']."</center>";
		break;
	case 14:
		$salida="<center class=\"leidos\">".$fila['SOLICITANTE']."</center>";
		break;
	case 15:
		$salida="<center class=\"leidos\">".$fila['MEDIO_RECEPCION']."</center>";
		break;
	case 16:
		$salida="<center class=\"leidos\">".$fila['TIPO_DE_VIGILADO']."</center>";
		break;
	case 17:
		$salida="<center class=\"leidos\">".$fila['ESTADO_CIVIL']."</center>";
		break;
	case 18:
		$salida="<center class=\"leidos\">".$fila['PROTECCION_CONSTITUCIONAL']."</center>";
		break;
	case 19:
		$salida="<center class=\"leidos\">".$fila['TIPO_DE_SOLICITANTE']."</center>";
		break;
	case 20:
		$salida="<center class=\"leidos\">".$fila['GRUPO_ETNICO']."</center>";
		break;
	case 21:
		$salida="<center class=\"leidos\">".$fila['NIVEL_EDUCATIVO']."</center>";
		break;
	case 22:
		$salida="<center class=\"leidos\">".$fila['TIPO_DE_SOLICITUD']."</center>";
		break;
	case 23:
		$salida="<center class=\"leidos\">".$fila['DESCRIPCION_DE_HECHOS']."</center>";
		break;
	case 24:
		$salida="<center class=\"leidos\">".$fila['RAZON_SOCIAL']."</center>";
		break;
	case 25:
		$salida="<center class=\"leidos\">".$fila['TIPO_DE_PQR']."</center>";
		break;
	case 26:
		$salida="<center class=\"leidos\">".$fila['MEDIO_DE_RESPUESTA_']."</center>";
		break;
	case 27:
		$salida="<center class=\"leidos\">".$fila['PERSONA_RELACIONADA']."</center>";
		break;
	case 28:
		$salida="<center class=\"leidos\">".$fila['GENERO_DEL_PETICIONARIO']."</center>";
		break;
	case 29:
		$salida="<center class=\"leidos\">".$fila['FECHA_DE_LOS_HECHOS']."</center>";
		break;
	case 30:
		$salida="<center class=\"leidos\">".$fila['RADICADO_SALIDA']."</center>";
		break;
	case 31:
		$salida="<center class=\"leidos\">".$fila['DESCRIPCION_RADICADO_SALIDA']."</center>";
		break;
	case 32:
		$salida="<center class=\"leidos\">".$fila['DEPE_CREADOR']."</center>";
		break;
	case 33:
		$salida="<center class=\"leidos\">".$fila['ANEX_RADI_FECH']."</center>";
		break;
	case 34:
		$salida="<center class=\"leidos\">".$fila['ANEX_FECH_ENVIO']."</center>";
		break;
	case 35:
		$salida="<center class=\"leidos\">".$fila['DIAS_RADICADO']."</center>";
		break;
	case 36:
		$salida="<center class=\"leidos\">".$fila['USUA_ANTE']."</center>";
		break;
	case 37:
		$salida="<center class=\"leidos\">".$fila['ESTADO_ANEXO']."</center>";
		break;
	case 38:
		$salida="<center class=\"leidos\">".$fila['CARACTERIZACION']."</center>";
		break;
	case 39:
		$salida="<center class=\"leidos\">".$fila['TIPO_DE_RESPUESTA']."</center>";
		break;
	case 40:
		$salida="<center class=\"leidos\">".$fila['DEPENDENCIA_ANTERIOR']."</center>";
		break;
	}

	return $salida;
}
?>
