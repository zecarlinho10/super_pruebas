<?
$coltp3Esp = '"'.$tip3Nombre[3][2].'"';	
switch($db->driver)
	{
	case 'mssql':
	$isql = 'select
			convert(char(20), b.RADI_NUME_RADI) as "IDT_Numero Radicado"
			,b.RADI_PATH as "HID_RADI_PATH"
			,'.$sqlFecha.' as "DAT_Fecha Radicado"
			,convert(char(20), b.RADI_NUME_RADI) as "HID_RADI_NUME_RADI"
			,UPPER(b.RA_ASUN)  as "Asunto"'.
			$colAgendado.
			',d.NOMBRE_DE_LA_EMPRESA "'.$tip3Nombre[3][2].'"
			,c.SGD_TPR_NAME as "Tipo Documento" 
			,b.RADI_USU_ANTE "Enviado Por"
			,CAST (((radi_fech_radi+(c.sgd_tpr_termino * 7/5))-GETDATE()) AS NUMERIC) as "Dias RestanteS"
			,convert(char(20),b.RADI_NUME_RADI) "CHK_CHKANULAR"
			,b.RADI_LEIDO "HID_RADI_LEIDO"
			,b.RADI_NUME_HOJA "HID_RADI_NUME_HOJA"
			,b.CARP_PER "HID_CARP_PER"
			,b.CARP_CODI "HID_CARP_CODI"
			,b.SGD_EANU_CODIGO "HID_EANU_CODIGO"
			,b.RADI_NUME_DERI "HID_RADI_NUME_DERI"
			,b.RADI_TIPO_DERI "HID_RADI_TIPO_DERI"
		 from
		 radicado b
	left outer join SGD_TPR_TPDCUMENTO c
	on b.tdoc_codi=c.sgd_tpr_codigo
	left outer join BODEGA_EMPRESAS d
	on b.eesp_codi=d.identificador_empresa
    where 
		b.radi_nume_radi is not null
		and b.radi_depe_actu='.$dependencia.
		$whereUsuario.$whereFiltro.'
		'.$whereCarpeta.'
		'.$sqlAgendado.'
	  order by '.$order .' ' .$orderTipo;	
	break;
	case 'oracle':
	case 'oci8':
	case 'oci805':
	case 'ocipo':
	$isql = 'select
				to_char(b.RADI_NUME_RADI) as "IDT_Numero Radicado"
				,b.RADI_PATH as "HID_RADI_PATH"
				,'.$sqlFecha.' as "DAT_Fecha Radicado"
				,to_char(b.RADI_NUME_RADI) as "HID_RADI_NUME_RADI"
				,UPPER(b.RA_ASUN)  as "Asunto"'.
				$colAgendado.
				',d.NOMBRE_DE_LA_EMPRESA "'.$tip3Nombre[3][2].'"
				,c.SGD_TPR_NAME as "Tipo Documento" 
				,round(((radi_fech_radi+(c.sgd_tpr_termino * 7/5))-sysdate)) as "Dias Restantes"
				,b.RADI_USU_ANTE "Enviado Por"
				,to_char(b.RADI_NUME_RADI) "CHK_CHKANULAR"
				,b.RADI_LEIDO "HID_RADI_LEIDO"
				,b.RADI_NUME_HOJA "HID_RADI_NUME_HOJA"
				,b.CARP_PER "HID_CARP_PER"
				,b.CARP_CODI "HID_CARP_CODI"
				,b.SGD_EANU_CODIGO "HID_EANU_CODIGO"
				,b.RADI_NUME_DERI "HID_RADI_NUME_DERI"
				,b.RADI_TIPO_DERI "HID_RADI_TIPO_DERI"
		 from
		 radicado b,
		 SGD_TPR_TPDCUMENTO c,
		 BODEGA_EMPRESAS d
	 where 
		b.radi_nume_radi is not null
		and b.radi_depe_actu='.$dependencia.
		$whereUsuario.$whereFiltro.
		'and b.tdoc_codi=c.sgd_tpr_codigo (+)
		and b.eesp_codi=d.identificador_empresa (+)
		'.$whereCarpeta.'
		'.$sqlAgendado.'
	  order by '.$order .' ' .$orderTipo;	
	break;
	case 'postgres':
	   $whereFiltro = str_replace("b.radi_nume_radi","cast(b.radi_nume_radi as varchar(20))",$whereFiltro);

		$redondeo="date_part('days', radi_fech_radi-".$db->conn->sysTimeStamp.")+floor(c.sgd_tpr_termino * 7/5)+(select count(1) from sgd_noh_nohabiles where NOH_FECHA between radi_fech_radi and ".$db->conn->sysTimeStamp.")";
        if($dependencia==4240){
          $whereCuentaI = ", b.RADI_CUENTAI ";
	}else{
          $whereCuentaI = "";
        }

//$db->conn->debug=true;
	$isql = 'select distinct b.RADI_NUME_RaDI as "IDT_Numero Radicado"
--		,d.sgd_dir_tipo
		,b.RADI_PATH as "HID_RADI_PATH"
				,'.$sqlFecha.' as "DAT_Fecha Radicado"
				, b.RADI_NUME_RADI as "HID_RADI_NUME_RADI"
				'.$whereCuentaI.'
				,b.RA_ASUN  as "Asunto"'.
				$colAgendado.
				',dr.SGD_DIR_NOMREMDES  as "Remitente"
				,c.SGD_TPR_NAME as "Tipo Documento" 
, to_char(b.fech_vcmto::date, \'TMDay,DD TMMonth\') as "Fecha Vencimiento"           
--,- extract(days from date_trunc('."'".'days'."'".',NOW())-date_trunc('."'".'days'."'".',fech_vcmto)) "Dias Restantes"
				,sexp.sgd_sexp_parexp1 "NOMBRE EXPEDIENTE"
				,exp.sgd_exp_numero  "No EXPEDIENTE"
				,b.RADI_USU_ANTE as "Enviado Por"
--				,to_char(b.fecha_tx,\'YYYY-MM-DD HH24:MI AM\') as "Reasignado"       --REASIGNADO
--				,b.RADI_NUME_RADI as "CHK_CHKANULAR"
				,b.RADI_LEIDO as "HID_RADI_LEIDO"
				,b.RADI_NUME_HOJA as "HID_RADI_NUME_HOJA"
				,b.CARP_PER as "HID_CARP_PER"
				,b.CARP_CODI as "HID_CARP_CODI"
				,b.SGD_EANU_CODIGO as "HID_EANU_CODIGO"
				,b.RADI_NUME_DERI as "HID_RADI_NUME_DERI"
				,b.RADI_TIPO_DERI as "HID_RADI_TIPO_DERI"
,(select a.anex_estado  from anexos a  where substr (cast (a.radi_nume_salida as varchar(15)),14,1)=\'1\' and  a.ANEX_RADI_NUME=b.radi_nume_RADI and sgd_dir_tipo<>7  and a.anex_estado>=2 order by a.anex_estado limit 1) as "HID_ANEX_ESTADO" 
from radicado b 

left outer join SGD_TPR_TPDCUMENTO c on b.tdoc_codi=c.sgd_tpr_codigo
left outer join (select radi_nume_radi, max(sgd_dir_tipo) sgd_dir_tipo from  SGD_DIR_DRECCIONES group by 1) d on b.radi_nume_radi=d.radi_nume_radi and d.sgd_dir_tipo<>7
left outer join SGD_DIR_DRECCIONES dr on b.radi_nume_radi=dr.radi_nume_radi  and d.sgd_dir_tipo=dr.sgd_dir_tipo
LEFT outer JOIN SGD_EXP_EXPEDIENTE exp ON b.radi_nume_radi =exp.radi_nume_radi  and exp.sgd_exp_estado=0
left outer join sgd_sexp_secexpedientes sexp on exp.sgd_exp_numero = sexp.sgd_exp_numero
--and sexp.sgd_sexp_parexp1 is not null
--left outer join usuario u  on sexp.usua_doc_responsable=u.usua_doc


--left outer join (select min(anex_estado) anex_estado, anex_radi_nume from ANEXOS  where anex_estado>=3 group by anex_radi_nume) an on b.radi_nume_radi=an.anex_radi_nume   
    where 
		b.radi_nume_radi is not null
--		and d.sgd_dir_tipo<>7
		and b.prioritario=true
		and b.radi_depe_actu='.$dependencia.
		$whereUsuario.$whereFiltro.'
		'.$sqlAgendado.'
	  order by '.$order .' ' .$orderTipo;
        $isqlPrioritario = 'select count(*) numerop
                 from
        radicado b
        left outer join SGD_TPR_TPDCUMENTO c
        on b.tdoc_codi=c.sgd_tpr_codigo
        left outer join SGD_DIR_DRECCIONES d
        on b.radi_nume_radi=d.radi_nume_radi
    where
                b.radi_nume_radi is not null
				and b.prioritario=true
        --        and d.sgd_dir_tipo=1
                and b.radi_depe_actu='.$dependencia.
		' and b.radi_usua_actu='.$codusuario. 
                $whereUsuario.$whereFiltro;
	break;	
	}
?>
