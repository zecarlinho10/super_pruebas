<?php

if ($dep_sel == '9999')
$dependencia_busq2= '';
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
			,dir.radi_nume_radi||'."'_'".'||dir.id AS "CHK_RADI_NUME_SALIDA"
            	from 	anexos a
			inner join usuario b
				on (a.anex_creador=b.usua_login)
			inner join radicado c
				on (a.radi_nume_salida=c.radi_nume_radi)
			inner join sgd_dir_drecciones dir
				on (a.radi_nume_salida=dir.radi_nume_radi)
			inner join medio_recepcion medio
				on (medio.mrec_codi = dir.medio_envio)
		where	split_part(c.radi_path,'."'.'".',2) ilike ('."'%pdf%'".') 			and';
        if($busqRadicados!=''){
        $isql = "$isql cast(a.radi_nume_salida as text) in ('$busqRadicados') and";
        }
	$isql = $isql.' 
            	dir.medio_envio in (4,17)
		'.$dependencia_busq2 . '
            	and a.anex_borrado= ' . "'N'" . '
            	and ((a.SGD_DEVE_CODIGO <=0 and a.SGD_DEVE_CODIGO <=99) OR a.SGD_DEVE_CODIGO IS NULL)
		AND ((c.SGD_EANU_CODIGO != 2 AND c.SGD_EANU_CODIGO != 1) or c.SGD_EANU_CODIGO IS NULL)
		 AND  (dir.medio_envio = 4 AND a.ANEX_ESTADO <= '.$estado_sal_max.' AND (SELECT count(*) from sgd_renv_regenvio renv WHERE renv.radi_nume_sal=c.radi_nume_radi AND renv.sgd_dir_codigo=dir.sgd_dir_codigo) = 0
                         OR
                                dir.medio_envio = 17 AND (SELECT count(*) from sgd_renv_regenvio renv WHERE renv.SGD_RENV_DIR like \'%email%\' AND renv.radi_nume_sal=c.radi_nume_radi AND renv.sgd_dir_codigo=dir.sgd_dir_codigo) = 0)
            order by '.$order .' ' .$orderTipo;
?>
