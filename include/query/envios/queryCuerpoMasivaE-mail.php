<?
$isql='select 
	    c.radi_path as "HID_RADI_PATH"
            ,c.radi_nume_radi AS "IMG_Radicado"
            ,c.radi_nume_radi AS "HID_RADICADO"
            ,c.radi_fech_radi AS "Fecha Radicado"
            ,dir.sgd_dir_nomremdes||'."'/'".'||dir.sgd_dir_nombre||'."'<br>'".'||dir.sgd_dir_direccion AS "Descripcion"
            ,renv.radi_nume_grupo AS "Grupo"
	,u.usua_nomb AS "Generado Por"
            ,dir.sgd_dir_mail AS "E-mail"
            ,dir.id AS "HID_DIR_ID"
            ,dir.sgd_dir_tipo AS "HID_SGD_DIR_TIPO"
	FROM radicado c 
		INNER JOIN sgd_renv_regenvio AS renv ON (c.radi_nume_radi=renv.radi_nume_sal AND renv.sgd_renv_planilla = \'00\' AND renv.sgd_renv_tipo = 1)
		INNER JOIN sgd_dir_drecciones AS dir ON (c.radi_nume_radi = dir.radi_nume_radi)
		--INNER JOIN usuario AS u ON (renv.usua_doc=u.usua_doc::numeric)
		INNER JOIN usuario AS u ON (renv.usua_doc=to_number(u.usua_doc,'9999999999'))
	WHERE 
            ((c.SGD_EANU_CODIGO != 2
            AND c.SGD_EANU_CODIGO != 1) 
	    or c.SGD_EANU_CODIGO IS NULL)
	    And LENGTH(dir.sgd_dir_mail) > 4
		AND c.radi_fech_radi > (now() - interval \'5 month\')
		AND c.sgd_trad_codigo in (1,4) ';

        if($busqRadicados!=''){
		//var_dump($busqRadicados);
		$brs=explode(',',$busqRadicados);
		$busqRadicados="";
		foreach($brs as $br){
			$busqRadicados.="'$br',";
		}
		$busqRadicados=substr($busqRadicados,0,-1);

        $isql .= "AND c.radi_nume_radi::varchar(17) in ($busqRadicados) ";
        }   
            $isql.=$dependencia_busq.  
           'order by '.$order .' ' .$orderTipo;

	

