<?
/**
 * CONSULTA VERIFICACION PREVIA A LA RADICACION
 */
switch($db->driver)
{	case 'mssql':
	{	$tmp_EspCampo = "";
		$tmp_EspTabla = "";

		$query1 = " SELECT
	  	a.RADI_NUME_HOJA ,
		a.RADI_FECH_RADI ,
		convert(varchar(15), a.radi_nume_radi) as radi_nume_radi,
		a.RA_ASUN ,
		a.RADI_PATH ,
		a.RADI_USU_ANTE ,
		a.RADI_USUA_ACTU ,
		$tmp_EspCampo
		$sqlFecha AS FECHA ,
		b.sgd_tpr_name ,
		b.sgd_tpr_codigo ,
		b.sgd_tpr_termino,
		RADI_LEIDO ,
		RADI_TIPO_DERI ,
		convert(varchar(15), radi_nume_deri) as RADI_NUME_DERI ,
		d.SGD_DIR_TIPO,
		d.SGD_DIR_NOMBRE,
		d.SGD_DIR_NOMREMDES,
		a.radi_cuentai,
		g.SGD_EXP_NUMERO
		FROM RADICADO a
			LEFT OUTER JOIN SGD_EXP_EXPEDIENTE g
				ON a.radi_nume_radi  =g.radi_nume_radi,
				SGD_TPR_TPDCUMENTO b,
				$tmp_EspTabla
				SGD_DIR_DRECCIONES d, USUARIO u,
    dependencia depa, dependencia depb
		WHERE
		a.radi_nume_radi = convert(varchar(15), d.radi_nume_radi) AND
    a.radi_depe_actu = depa.depe_codi and
    a.radi_depe_radi = depb.depe_codi and
    u.usua_codi = a.radi_usua_actu and
    u.depe_codi = a.radi_depe_actu and
		a.tdoc_codi=b.sgd_tpr_codigo
		$whereTrd
		$where_ciu
		$where_general";
	}break;
	case 'oracle':
	case 'oci8':
	{$query1 = "
		SELECT
		a.RADI_NUME_HOJA ,
		a.RADI_FECH_RADI  ,
		a.radi_nume_radi ,
		a.RA_ASUN  ,
		a.RADI_PATH ,
		a.RADI_USU_ANTE ,
		a.RADI_USUA_ACTU ,
		'' AS R_RADI_NOMB ,
		$sqlFecha AS FECHA ,
		b.sgd_tpr_name ,
		b.sgd_tpr_codigo ,
		b.sgd_tpr_termino,
		RADI_LEIDO ,
		RADI_TIPO_DERI ,
		RADI_NUME_DERI ,
		d.SGD_DIR_NOMREMDES,
		d.SGD_DIR_TIPO,
		d.SGD_DIR_NOMBRE,
		a.radi_cuentai,
		g.SGD_EXP_NUMERO
		FROM RADICADO a,SGD_TPR_TPDCUMENTO b, SGD_DIR_DRECCIONES d, SGD_EXP_EXPEDIENTE g, USUARIO u,
    dependencia depa, dependencia depb
		WHERE
    a.radi_depe_actu = depa.depe_codi and
    a.radi_depe_radi = depb.depe_codi and
		a.radi_nume_radi =d.radi_nume_radi AND
		a.radi_nume_radi  =g.radi_nume_radi (+) AND
    u.usua_codi = a.radi_usua_actu and
    u.depe_codi = a.radi_depe_actu and
		a.tdoc_codi=b.sgd_tpr_codigo
		$whereTrd
		$where_ciu
		$where_general
		and rownum <= 200
		order by radi_fech_radi desc";
	}break;
	case 'postgres':
		$query1 = "	SELECT 	a.RADI_NUME_HOJA,
					a.RADI_FECH_RADI,
					a.radi_nume_radi,
					a.RA_ASUN,
					a.RADI_PATH,
					a.RADI_USU_ANTE,
					a.RADI_USUA_ACTU,
                                        a.RADI_NUME_GUIA,
					depa.DEPE_NOMB as DEPE_ACTUAL,
					depb.DEPE_NOMB as DEPE_RADICA,
					u.USUA_NOMB,
					'' AS R_RADI_NOMB,
					$sqlFecha AS FECHA,
					b.sgd_tpr_name,
					b.sgd_tpr_codigo,
					b.sgd_tpr_termino,
					RADI_LEIDO,
					RADI_TIPO_DERI,
					RADI_NUME_DERI,
					d.SGD_DIR_NOMREMDES,
					d.SGD_DIR_TIPO,
					d.SGD_DIR_NOMBRE,
					a.radi_cuentai,
					g.SGD_EXP_NUMERO
				FROM 	radicado a
                                left join sgd_rad_metadatos me
                                        on (a.radi_nume_radi=me.radi_nume_radi)
				left join sgd_tpr_tpdcumento b
					on (b.sgd_tpr_codigo = a.tdoc_codi)
				left join sgd_dir_drecciones d
					on (d.radi_nume_radi = a.radi_nume_radi
						and d.sgd_dir_tipo = 1)
				left join usuario u
					on (u.usua_codi = a.radi_usua_actu
						and u.depe_codi = a.radi_depe_actu)
				left join dependencia depa
					on (depa.depe_codi = a.radi_depe_actu)
				left join dependencia depb
					on (depb.depe_codi = a.radi_depe_radi)	
				LEFT JOIN SGD_EXP_EXPEDIENTE g 
					ON a.radi_nume_radi =g.radi_nume_radi
				WHERE a.radi_nume_radi is not null	
					$whereTrd
					$where_ciu
					$where_general
				order by radi_fech_radi desc
				limit 20";
		break;
}
?>
