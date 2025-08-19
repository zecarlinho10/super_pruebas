<?php
$coltp3Esp = '"'.$tip3Nombre[3][2].'"';
        #LLAMO UNA FUNCIÓN CONNECCIÓN HANDLER LLAMADA LIMIT LA CUAL ME DEVUELVE LA ESTRUCTURA CORRECTA
$db->limit(2000);
$limitMsql = $db->limitMsql;
$limitOci8 = $db->limitOci8;
$limitPsql = $db->limitPsql;
switch($db->driver)
	{
	
	default:
	   $whereFiltro = str_replace("b.radi_nume_radi","cast(b.radi_nume_radi as varchar(20))",$whereFiltro);
        if($db->driver=="oci8") {
          $fechaT = "((radi_fech_radi-".$db->conn->sysTimeStamp.")+(c.sgd_tpr_termino))";
	  $diasHabiles = " fech_vcmto -5 "; // ".$db->conn->sysdate ." ";
	}else{
	  $fechaT = "(date_part('days', radi_fech_radi-".$db->conn->sysTimeStamp."))+floor(c.sgd_tpr_termino * 7/5)";
	  $diasHabiles = '- extract(days from date_trunc('."'".'days'."'".', NOW()) - date_trunc('."'".'days'."'".',fech_vcmto))';
	}
	$redondeo="$fechaT+(select count(1) from sgd_noh_nohabiles where NOH_FECHA between radi_fech_radi and ".$db->conn->sysTimeStamp.")";
	//$redondeo="date_part('days', radi_fech_radi-".$db->conn->sysTimeStamp.")+floor(c.sgd_tpr_termino * 7/5)+(select count(1) from sgd_noh_nohabiles where NOH_FECHA between radi_fech_radi and ".$db->conn->sysTimeStamp.")";
	
	//Codigo para la busueda del php por varios radicados
	if ($_POST['radicado_a_buscar']){$radicados_in = 'b.radi_nume_radi in('.$radicados_a_buscar.') and ';$limitOci8 = '';}
	if ( $_SESSION["entidad"]=='INFOMETRIKA' ) { $selectDocumentoUsuario = ',d.SGD_DIR_DOC "DOCUMENTO_USUARIO"'; }else{ $selectDocumentoUsuario=''; }
	//$selectDocumentoUsuario = ',d.SGD_DIR_DOC "DOCUMENTO_USUARIO"';


	$isql = 'SELECT * FROM (
		    SELECT DISTINCT
		        b.RADI_NUME_RADI AS "IDT_Numero RADICADO",
		        b.RADI_PATH AS "HID_RADI_PATH",
		        TO_CHAR(b.RADI_FECH_RADI, \'YYYY-MM-DD HH24:MI AM\') AS "DAT_FECHA RADICADO",
		        TO_CHAR(b.RADI_FECH_RADI, \'YYYY-MM-DD HH24:MI AM\') AS "HID_RADI_FECH_RADI",
		        b.RADI_NUME_RADI AS "HID_RADI_NUME_RADI",
		        b.RA_ASUN AS "ASUNTO",
		        b.RADI_CUENTAI AS "REFERENCIA",
		        d.SGD_DIR_NOMREMDES AS "REMITENTE",
		        c.SGD_TPR_NAME AS "TIPO DOCUMENTO",
		        -EXTRACT(DAYS FROM NOW() - date_trunc(\'days\', b.fech_vcmto)) AS "DIAS RESTANTES",
		        b.fech_vcmto AS "FECHA_VCMTO",
		        usua_ante.USUA_NOMB AS "ENVIADO POR",
		        mr.MREC_DESC AS "MEDIO RECEPCION",
		        b.RADI_NUME_RADI AS "CHK_CHKANULAR",
		        b.RADI_LEIDO AS "HID_RADI_LEIDO",
		        b.RADI_NUME_HOJA AS "HID_RADI_NUME_HOJA",
		        b.CARP_PER AS "HID_CARP_PER",
		        b.CARP_CODI AS "HID_CARP_CODI",
		        b.SGD_EANU_CODIGO AS "HID_EANU_CODIGO",
		        b.RADI_NUME_DERI AS "HID_RADI_NUME_DERI",
		        b.RADI_TIPO_DERI AS "HID_RADI_TIPO_DERI",
		        a.ANEX_ESTADO AS "ANEX_ESTADO" '.$selectDocumentoUsuario.',
		        exp.sgd_exp_numero
		    FROM radicado b
		    LEFT join sgd_exp_expediente exp ON b.radi_nume_radi = exp.radi_nume_radi
		    LEFT JOIN SGD_TPR_TPDCUMENTO c ON b.tdoc_codi = c.sgd_tpr_codigo
		    LEFT JOIN ANEXOS a ON b.radi_nume_radi = a.RADI_NUME_SALIDA
		    LEFT JOIN SGD_DIR_DRECCIONES d ON (b.radi_nume_radi = d.radi_nume_radi AND d.sgd_dir_tipo = 1)
		    LEFT JOIN USUARIO usua_ante ON usua_ante.USUA_LOGIN = b.RADI_USU_ANTE
		    LEFT JOIN MEDIO_RECEPCION mr ON b.MREC_CODI = mr.MREC_CODI';

	$isql = $isql . ' where '.$radicados_in.'
		b.radi_depe_actu='.$dependencia.
		$whereUsuario.$whereFiltro.'
		'.$whereCarpeta.'
		'.$sqlAgendado.'
		'.$limitOci8 .'
		'.$whereTdocu. ' ' . $limitPsql . ') subquery
	  order by '.$order .' ' .$orderTipo
	   ;

	   //$isql="hola mundo";
	   break;	
	}

?>
