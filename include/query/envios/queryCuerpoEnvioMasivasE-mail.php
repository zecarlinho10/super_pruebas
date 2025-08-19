<?
if ($dep_sel == '9999')
$dependencia_busq2= '';

//MODIFICADO POR SKINA PARA POSTGRES
switch($db->driver)
{
    default:
    $isql = 'select c.radi_nume_radi as "IMG_Radicado Salida" ,
			CASE WHEN cast(dir.sgd_dir_tipo as varchar)=\'1\' THEN \'\' ELSE cast((dir.sgd_dir_tipo-1) as varchar) END  AS "Copia",
			c.radi_nume_deri as "Radicado Padre" ,
            dir.sgd_dir_codigo as "HID_CODIGO_DIR" ,
            c.radi_fech_radi as "Fecha Radicado" ,
	        dir.sgd_dir_nomremdes||'."'/'".'||dir.sgd_dir_nombre||'."'<br>'".'||dir.sgd_dir_direccion AS "Descripcion"
	        ,dir.sgd_fech_marca AS "Fecha Impresion",
	        b.usua_login as "Generado Por" ,
            c.radi_nume_radi as "HID_ANEX_CODIGO" ,
            dir.sgd_dir_mail as "E-mail" ,
            CASE 
            WHEN c.radi_path ilike \'%.pdf\'
            THEN dir.radi_nume_radi||\'_\'||dir.sgd_dir_tipo 
            ELSE \'errorpdf\'
        END AS "CHK_RADI_NUME_SALIDA"
        from radicado c
            left join sgd_renv_regenvio e ON (e.radi_nume_sal = c.radi_nume_radi and e.sgd_renv_planilla <> \'00\')
            inner join usuario b on (c.radi_usua_actu=b.usua_codi and c.radi_depe_actu=b.depe_codi)
            inner join sgd_dir_drecciones dir on (c.radi_nume_radi = dir.radi_nume_radi)
		where e.radi_nume_sal IS null and text(c.radi_nume_radi) like \'%1\' and 
			';
        if($busqRadicados!=''){
        $isql = "$isql cast(c.radi_nume_radi as text) like ('%$busqRadicados%') ";
        }
	$isql = $isql.$dependencia_busq2 . ' 
		AND ((c.SGD_EANU_CODIGO != 2 AND c.SGD_EANU_CODIGO != 1) or c.SGD_EANU_CODIGO IS NULL)
            order by c.radi_fech_radi desc';
        break;
    }
?>
