<?php

	/**
	  * CONSULTA DE UPLOAD FILE 
	  * @author Erick Fonseca 2020
	  * @version 3.5.1
	  * 
	  * @param $query String Almacena Consulta que se enviara
	  * @param $sqlFecha String  Almacena fecha en  formato Y-m-d que devuelve ADODB para la base de datos escogida
	  */
	$sqlFecha = $db->conn->SQLDate("Y-m-d H:i A","SGD_SEXP_FECH");
	switch($db->driver)
	{
	case 'mssql':
		$query = "SELECT 
			convert(char(15), RADI_NUME_RADI) as IDT_Numero_Radicado,
			RADI_PATH as HID_RADI_PATH,		
			$sqlFecha as DAT_Fecha_Expediente,
			RADI_NUME_DERI RADICADO_PADRE,
			convert(char(14), RADI_NUME_RADI) as HID_RADI_NUME_RADI,
			RA_ASUN ASUNTO,
			convert(varchar(15), radi_nume_radi) CHR_DATO
			FROM RADICADO
			 WHERE
			 $busq_radicados_tmp
			 ORDER BY RADI_FECH_RADI DESC";
		$query2 = "SELECT 
			convert(char(15), RADI_NUME_RADI) as IDT_Numero_Radicado,
			RADI_PATH as HID_RADI_PATH,		
			$sqlFecha as DAT_Fecha_Radicado,
			RADI_NUME_DERI RADICADO_PADRE,
			convert(char(14), RADI_NUME_RADI) as HID_RADI_NUME_RADI,
			RA_ASUN ASUNTO
			FROM RADICADO
			 WHERE
			 	 $busq_radicados_tmp
			 ";
	break;
//	Modificado skina para postgres
	default:	
		$query = 'SELECT 
			sgd_exp_numero as "IDT_Numero_Expediente",
			'.$sqlFecha.' as "DAT_Fecha_Expediente",
			SGD_EXP_NUMERO as "HID_SGD_EXP_NUMERO",
			SGD_SEXP_PAREXP1 as "ASUNTO",
			SGD_EXP_NUMERO as "CHR_DATO"
			FROM SGD_SEXP_SECEXPEDIENTES
			 WHERE
			 '.$busq_radicados_tmp.'
			 ORDER BY SGD_SEXP_FECH DESC';
		$query2 = 'SELECT 
			sgd_exp_numero as "IDT_Numero_Expediente",
			'.$sqlFecha.' as "DAT_Fecha_Expediente",
			SGD_EXP_NUMERO as "HID_SGD_EXP_NUMERO",
			SGD_SEXP_PAREXP1 as "ASUNTO",
			SGD_EXP_NUMERO as "CHR_DATO"
			FROM SGD_SEXP_SECEXPEDIENTES
			 WHERE
			 '.$busq_radicados_tmp.'
			 ORDER BY SGD_SEXP_FECH DESC';
	}
?>
