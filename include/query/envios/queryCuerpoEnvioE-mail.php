<?
if ($dep_sel == '9999')
$dependencia_busq2= '';

//MODIFICADO POR SKINA PARA POSTGRES
switch($db->driver)
{
    case 'mssql':
        $isql = 'select
            a.anex_estado CHU_ESTADO
        ,a.sgd_deve_codigo HID_DEVE_CODIGO
        ,a.sgd_deve_fech AS "HID_SGD_DEVE_FECH"
        ,convert(varchar(15),a.radi_nume_salida) AS "IMG_Radicado Salida"
        ,'.$radiPath.' as "HID_RADI_PATH"
        ,'.$db->conn->substr.'(convert(char(1),a.sgd_dir_tipo),2,3) AS "Copia"
        ,convert(varchar(15),a.anex_radi_nume) AS "Radicado Padre"
        ,c.radi_fech_radi AS "Fecha Radicado"
        ,a.anex_desc AS "Descripcion"
        ,a.sgd_fech_impres AS "Fecha Impresion"
        ,a.anex_creador AS "Generado Por"
        ,a.anex_codigo
        ,a.sgd_deve_codigo HID_DEVE_CODIGO1
        ,a.anex_estado HID_ANEX_ESTADO1
        ,a.anex_nomb_archivo AS "HID_ANEX_NOMB_ARCHIVO"
        ,a.anex_tamano AS "HID_ANEX_TAMANO"
        ,a.ANEX_RADI_FECH AS "HID_ANEX_RADI_FECH"
        ,' . "'WWW'" . ' AS "HID_WWW"
        ,' . "'9999'" . ' AS "HID_9999"
        ,a.anex_tipo AS "HID_ANEX_TIPO"
        ,a.anex_radi_nume AS "HID_ANEX_RADI_NUME"
        ,a.sgd_dir_tipo AS "HID_SGD_DIR_TIPO"
        ,a.sgd_deve_codigo AS "HID_SGD_DEVE_CODIGO"
        FROM anexos a,usuario b, radicado c
        WHERE  ANEX_ESTADO>=' .$estado_sal. ' '.
        $dependencia_busq2 . '
        and a.ANEX_ESTADO <= ' . $estado_sal_max . '
        and a.radi_nume_salida=c.radi_nume_radi
        and c.radi_firma=1
        and a.anex_creador=b.usua_login
        and a.anex_borrado= ' . "'N'" . '
        and a.sgd_dir_tipo != 7
        and ((a.SGD_DEVE_CODIGO <=0
        and a.SGD_DEVE_CODIGO <=99)
        OR a.SGD_DEVE_CODIGO IS NULL)
        AND
        ((c.SGD_EANU_CODIGO <> 2
        AND c.SGD_EANU_CODIGO <> 1)
        or c.SGD_EANU_CODIGO IS NULL)
        order by '.$order .' ' .$orderTipo;
    break;
    default:
       /* $isql = 'select	a.anex_estado as "CHU_ESTADO"
            		,a.sgd_deve_codigo as "HID_DEVE_CODIGO"
		        ,a.sgd_deve_fech as "HID_SGD_DEVE_FECH"
		        ,a.radi_nume_salida AS "IMG_Radicado Salida"
	                ,'.$radiPath.' as "HID_RADI_PATH"
			,CASE WHEN cast(dir.sgd_dir_tipo as varchar)=\'1\' THEN \'\' ELSE cast((dir.sgd_dir_tipo-1) as varchar) END  AS "Copia"
			,a.anex_radi_nume AS "Radicado Padre"
			,dir.sgd_dir_codigo as "HID_CODIGO_DIR"
	                ,c.radi_fech_radi AS "Fecha Radicado"
	                ,dir.sgd_dir_nomremdes||'."'/'".'||dir.sgd_dir_nombre||'."'<br>'".'||dir.sgd_dir_direccion AS "Descripcion"
	                ,a.sgd_fech_impres AS "Fecha Impresion"
	                ,a.anex_creador AS "Generado Por"
	                ,a.anex_codigo as  "HID_ANEX_CODIGO"
	                ,dir.sgd_dir_mail AS "E-mail"
	                ,medio.mrec_desc AS "Medio Envio"
	                ,a.sgd_deve_codigo as "HID_DEVE_CODIGO1"
	                ,a.anex_estado as "HID_ANEX_ESTADO1"
	                ,a.anex_nomb_archivo AS "HID_ANEX_NOMB_ARCHIVO"
        	        ,a.anex_tamano AS "HID_ANEX_TAMANO"
	                ,a.ANEX_RADI_FECH AS "HID_ANEX_RADI_FECH"
	                ,' . "'WWW'" . ' AS "HID_WWW"
	                ,' . "'9999'" . ' AS "HID_9999"
	                ,a.anex_tipo AS "HID_ANEX_TIPO"
	                ,a.anex_radi_nume AS "HID_ANEX_RADI_NUME"
	                ,a.sgd_dir_tipo AS "HID_SGD_DIR_TIPO"
	                ,a.sgd_deve_codigo AS "HID_SGD_DEVE_CODIGO"
            	from 	anexos a
			inner join usuario b
				on (a.anex_creador=b.usua_login)
			inner join radicado c
				on (a.radi_nume_salida=c.radi_nume_radi)
			inner join sgd_dir_drecciones dir
				on (a.radi_nume_salida=dir.radi_nume_radi
				and a.sgd_dir_tipo = dir.sgd_dir_tipo)
			inner join medio_recepcion medio
				on (medio.mrec_codi = dir.medio_envio)
		where	-- split_part(c.radi_path,'."'.'".',2) ilike ('."'%pdf%'".') and 
			';
        if($busqRadicados!=''){
        $isql = "$isql cast(a.radi_nume_salida as text) in ('$busqRadicados') ";
        }
	$isql = $isql.' 
		'.$dependencia_busq2 . '
            	and dir.medio_envio in (4,10)
            	and a.anex_borrado= ' . "'N'" . '
            	and ((a.SGD_DEVE_CODIGO <=0 and a.SGD_DEVE_CODIGO <=99) OR a.SGD_DEVE_CODIGO IS NULL)
            	AND ((c.SGD_EANU_CODIGO != 2 AND c.SGD_EANU_CODIGO != 1) or c.SGD_EANU_CODIGO IS NULL)
		order by '.$order .' ' .$orderTipo;
	*/
    $isql = '	select	a.radi_nume_salida AS "IMG_Radicado Salida"
			,CASE WHEN cast(dir.sgd_dir_tipo as varchar)=\'1\' THEN \'\' ELSE cast((dir.sgd_dir_tipo-1) as varchar) END  AS "Copia"
			,a.anex_radi_nume AS "Radicado Padre"
			,dir.sgd_dir_codigo as "HID_CODIGO_DIR"
	                ,c.radi_fech_radi AS "Fecha Radicado"
	                ,dir.sgd_dir_nomremdes||'."'/'".'||dir.sgd_dir_nombre||'."'<br>'".'||dir.sgd_dir_direccion AS "Descripcion"
	                ,dir.sgd_fech_marca AS "Fecha Impresion"
	                ,a.anex_creador AS "Generado Por"
	                ,a.anex_codigo as  "HID_ANEX_CODIGO"
	                ,dir.sgd_dir_mail AS "E-mail"
	                ,medio.mrec_desc AS "Medio Envio"
            	from 	anexos a
			inner join usuario b
				on (a.anex_creador=b.usua_login)
			inner join radicado c
				on (a.radi_nume_salida=c.radi_nume_radi)
			inner join sgd_dir_drecciones dir
				on (a.radi_nume_salida=dir.radi_nume_radi)
			inner join medio_recepcion medio
				on (medio.mrec_codi = dir.medio_envio)
		where	split_part(c.radi_path,'."'.'".',2) ilike ('."'%pdf%'".') and 
			';
        if($busqRadicados!=''){
        $isql = "$isql cast(a.radi_nume_salida as text) in ('$busqRadicados') and";
        }
	$isql = $isql.' 
            	dir.medio_envio in (4,17)
		'.$dependencia_busq2 . '
            	and a.anex_borrado= ' . "'N'" . '
            	and ((a.SGD_DEVE_CODIGO <=0 and a.SGD_DEVE_CODIGO <=99) OR a.SGD_DEVE_CODIGO IS NULL)
		AND ((c.SGD_EANU_CODIGO != 2 AND c.SGD_EANU_CODIGO != 1) or c.SGD_EANU_CODIGO IS NULL)
	--	and dir.enviado = 1
	--	and not exists (select radi_nume_sal from sgd_renv_regenvio renv where renv.radi_nume_sal = a.radi_nume_salida and renv.tipo_envio = 2 and renv.sgd_dir_codigo = dir.sgd_dir_codigo)
	--	AND  dir.medio_envio = 4
		 AND  (dir.medio_envio = 4 AND a.ANEX_ESTADO <= '.$estado_sal_max.' AND (SELECT count(*) from sgd_renv_regenvio renv WHERE renv.radi_nume_sal=c.radi_nume_radi AND renv.sgd_dir_codigo=dir.sgd_dir_codigo) = 0
                                OR
                                dir.medio_envio = 17 AND (SELECT count(*) from sgd_renv_regenvio renv WHERE renv.SGD_RENV_DIR like \'%email%\' AND renv.radi_nume_sal=c.radi_nume_radi AND renv.sgd_dir_codigo=dir.sgd_dir_codigo) = 0)
            order by '.$order .' ' .$orderTipo;
        break;
    }
?>
