<?php

if(!empty($empresa_envio)){
    $condicion = "AND sgd_fenv_codigo = $empresa_envio";
}else{
    $condicion = '';
}

$fecha_ini_time  = substr($fecha_ini_time, 0, 10);
$fecha_fin_time  = substr($fecha_fin_time, 0, 10);

switch($db->driver) {

        case 'postgres':

            $queryE = "select * from (select
                         h.radi_nume_radi as RADICADO,
                        h.hist_fech::date as HID_FECHA,
                        TO_CHAR( h.hist_fech::date, 'MM/DD/YYYY') as FECHA,
                        dir.sgd_dir_direccion as DIRECCION,
                        s.sgd_renv_nombre as NOMBRE,
                        s.sgd_renv_mpio as CIUDAD,
                        s.sgd_renv_depto as DEPARTAMENTO,
                        CASE
                            WHEN s.sgd_renv_peso is null then '200'
                            WHEN s.sgd_renv_peso = '' then '200'
                            WHEN cast(s.sgd_renv_peso as integer) < 200 then '200'
                            WHEN LENGTH(s.sgd_renv_peso) > 3 then '200'
                            ELSE s.sgd_renv_peso
                        END as PESO

                    from hist_eventos h
                         inner join radicado r on
                             h.sgd_ttr_codigo = 92
                         and h.radi_nume_radi = r.radi_nume_radi
                         and (
                              (r.SGD_EANU_CODIGO != 2
                               and r.SGD_EANU_CODIGO != 1)
                               or r.SGD_EANU_CODIGO IS NULL
                              )

                         left outer join sgd_renv_regenvio s on
                         s.radi_nume_sal = h.radi_nume_radi


                         left outer join sgd_dir_drecciones dir on
                             h.radi_nume_radi = dir.radi_nume_radi
                         and (dir.sgd_dir_enviado=0 or dir.sgd_dir_enviado is null)

                         left outer join departamento d on
                             dir.dpto_codi = d.dpto_codi
                         and dir.id_pais   = d.id_pais

                    where
                        h.hist_fech::date between '$fecha_ini_time'::date
                        and '$fecha_fin_time'::date

                    group by RADICADO,HID_FECHA,FECHA,DIRECCION,NOMBRE,CIUDAD,DEPARTAMENTO,PESO  order by 2 ) as data ";

                $queryEDetalle = $queryE;

                break;
}

$titulos=array("#","1#NOMBRE","2#DIRECCION","3#CIUDAD","4#DEPARTAMENTO","5#RADICADO","6#PESO","7#FECHA YYYY-MM-DD");


function pintarEstadistica($fila,$indice,$numColumna) {

	global $ruta_raiz,$_POST,$_GET,$krd,$usua_doc;
	$salida="";
	switch ($numColumna)
	{
		case  0:
			$salida=$indice;
			break;
		case 1:
			$salida=$fila['NOMBRE'];
			break;
		case 2:
			$salida=$fila['DIRECCION'];
			break;
		case 3:
			$salida=$fila['CIUDAD'];
			break;
		case 4:
			$salida=$fila['DEPARTAMENTO'];
			break;
		case 5:
			$salida=$fila['RADICADO'];
			break;
		case 6:
			$salida=$fila['PESO'];
			break;
		case 7:
			$salida=$fila['FECHA'];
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
		$salida="<center class=\"leidos\">".$fila['DEPE_SOLICITA']."</center>";
	        break;
	case 3:
		$salida="<center class=\"leidos\">".$fila['USUA_SOLICITA']."</center>";
		break;
	case 4:
		$salida="<center class=\"leidos\">".$fila['ANULADO']."</center>";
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
