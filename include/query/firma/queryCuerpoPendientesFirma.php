<?php

$idToChar =  $db->conn->numToString("fr.SGD_FIRRAD_ID"); 

switch ($db->driver) { 
	case 'oci8':
	case 'oracle':
	
		$query= ' 
				 select  1 as "HID_1",
				 to_char(r.RADI_NUME_RADI) as "IDT_Numero Radicado",
				 r.ra_asun as "Asunto",
				 uf.USUA_NOMB as "Firmante",
				  us.USUA_NOMB as "Solicitado Por",
				  fr.SGD_FIRRAD_FECHSOLIC as "Desde", 
				 r.radi_fech_radi as "HID_2",
				  r.RADI_PATH as "HID_RADI_PATH",
				   to_char (r.RADI_NUME_RADI) AS "CHK_SOL_FIRMA"  
		         from usuario uf, usuario us,SGD_FIRRAD_FIRMARADS fr, radicado r
		         where  fr.radi_nume_radi not in (select radi_nume_radi from sgd_anu_anulados)
		         and fr.USUA_DOC = uf.USUA_DOC and
		         fr.SGD_FIRRAD_DOCSOLIC = us.USUA_DOC and
		         r.RADI_NUME_RADI = fr.RADI_NUME_RADI  
		         and fr.USUA_DOC = '."'$usua_doc'  
				 and SGD_FIRRAD_FIRMA is null 
				 AND TO_CHAR(r.radi_fech_radi, 'yyyymmdd') >= '$dt_Antier'
		         ".
		         $whereFiltro . " ORDER BY " . $orderNo . " ";
	break;
	case 'mssql': 
		$query= ' 
				 select  1 as "HID_1",
				  uf.USUA_NOMB as "Fimante",
				  us.USUA_NOMB as "Solicitado Por",
				  fr.SGD_FIRRAD_FECHSOLIC as "Desde", 
				  convert(char(14),fr.SGD_FIRRAD_ID) AS "CHK_SOL_FIRMA"  
		         from usuario uf, usuario us,SGD_FIRRAD_FIRMARADS fr
		         where  
		         fr.USUA_DOC = uf.USUA_DOC and
		         fr.SGD_FIRRAD_DOCSOLIC = us.USUA_DOC '.
		         $filtroSelect;
		break;

		case 'postgres':
    $diasPlazo = "AND TO_CHAR(r.radi_fech_radi, 'yyyymmdd') >= '$dt_Antier' ";
    $diasPlazo = " ";
    $sqlFecha = $db->conn->SQLDate("Y-m-d H:i A","fr.SGD_FIRRAD_FECHSOLIC");
		$query= ' 
				 select  1 as "HID_1",
				 r.radi_fech_radi as "HID_2",
        r.RADI_PATH as "HID_RADI_PATH",
				 cast(r.RADI_NUME_RADI as char(20)) as "IDT_Numero Radicado",
				 r.ra_asun as "Asunto",
				 uf.USUA_NOMB as "Firmante",
				  us.USUA_NOMB as "Solicitado Por",' .
				  $sqlFecha . ' as "Desde", 
				   cast (r.RADI_NUME_RADI as char(20)) AS "CHK_SOL_FIRMA"  
		         from usuario uf, usuario us,SGD_FIRRAD_FIRMARADS fr, radicado r
		         where  fr.radi_nume_radi not in (select radi_nume_radi from sgd_anu_anulados)
		         and trim(fr.USUA_DOC) = trim(uf.USUA_DOC) and
		         trim(fr.SGD_FIRRAD_DOCSOLIC) = trim(us.USUA_DOC) and
		         r.RADI_NUME_RADI = fr.RADI_NUME_RADI  
		         and trim(fr.USUA_DOC) = '."'$usua_doc'  
				 and SGD_FIRRAD_FIRMA is null " . $diasPlazo .
		         $whereFiltro . " ORDER BY " . $orderNo . " " . $orderTipo;
	break;
		}
?>
