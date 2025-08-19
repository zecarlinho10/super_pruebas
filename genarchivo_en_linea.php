<?php
/*Carlos Barrero radicadion en linea ANI*/
	session_start();
	foreach ($_GET as $key => $valor)   ${$key} = $valor;
	foreach ($_POST as $key => $valor)   ${$key} = $valor;

$dependencia    = $_SESSION["dependencia"];
$digitosDependencia  = $_SESSION["digitosDependencia"];

	
	error_reporting(0);
	$ruta_raiz=".";
	$ano=date(Y);

//	include("$ruta_raiz/config.php");
	include_once("$ruta_raiz/include/db/ConnectionHandler.php");
	$db=new ConnectionHandler("$ruta_raiz");
	$sqlFechaHoy=$db->conn->OffsetDate(0,$db->conn->sysTimeStamp);
	//$db->conn->debug=true;
	$sqlDep="select RADI_DEPE_RADI from radicado where radi_nume_radi='$numrad'";
	$rsDep=$db->query($sqlDep);
	$deper=$rsDep->fields['RADI_DEPE_RADI'];
	$deper=str_pad($deper,4,"0",STR_PAD_LEFT);
	$depe= ltrim(substr($numrad,4,$digitosDependencia),"0");
	$tipo=substr(trim($numrad),13,1);

	$rad=$newrad;
	include_once "$ruta_raiz/radicacion/definitivo_path_enlinea.php";
	
	/*
	$sqlsecrad="SELECT depe_rad_tp3 secu FROM dependencia WHERE depe_codi=".$_SESSION['dependencia'];
	$secrad=$db->conn->Execute($sqlsecrad);
	
	$sqlSec="SELECT SECR_TP3_".$secrad->fields['SECU'].".NEXTVAL as SECU FROM DUAL";
	$rsSec=$db->conn->Execute($sqlSec);
	
	$newrad=date('Y').$_SESSION['dependencia'].str_pad($rsSec->fields['SECU'],6,"0",STR_PAD_LEFT)."3";

*/
	//datos radicado
	/* $sql_contenido="SELECT * FROM radicado_en_linea WHERE radi_nume_radi='".$_GET['numrad']."'";
	$rs_contenido=$db->conn->Execute($sql_contenido);
	
	$sql_contenidob="SELECT * FROM sgd_borr_borrador WHERE borr_nume_borr='".$_GET['numrad']."'";
	$rs_contenidob=$db->conn->Execute($sql_contenidob);
	
	//confirma la radicación
	
	$isqlr="INSERT INTO radicado (RADI_NUME_RADI,RADI_FECH_RADI,TDOC_CODI,RADI_DESC_ANEX,RADI_PATH,RA_ASUN,RADI_DEPE_RADI,RADI_USUA_RADI,CARP_CODI,RADI_NUME_HOJA)
			SELECT '".$newrad."',SYSDATE,'0',borr_desc_anex,borr_path_borr,borr_asun_borr,borr_depe_crea,borr_usua_crea,'3','1'
			FROM sgd_borr_borrador
			WHERE borr_nume_borr=".$_GET['numrad'];
	$db->conn->Execute($isqlr);
	
	//confirma la direccion
	
	$isqld="
	INSERT INTO sgd_dir_drecciones(sgd_dir_codigo,sgd_dir_tipo,radi_nume_radi,muni_codi,dpto_codi,sgd_dir_direccion,sgd_doc_fun,sgd_dir_nomremdes,id_pais,id_cont)
	SELECT sec_dir_direcciones.nextval,'1',".$newrad.",'1','11',sgd_dir_direccion,sgd_doc_fun,sgd_dir_nomremdes,'170','1' FROM sgd_dirb_drecciborr WHERE radi_nume_radi=".$_GET['numrad'];
	$db->conn->Execute($isqld);
	
	//actualiza destinatario
	
	$sqlusudes="
	SELECT u.usua_codi,u.depe_codi,u.usua_nomb,d.depe_nomb
	FROM usuario u,sgd_dir_drecciones s,dependencia d
	WHERE s.sgd_doc_fun=u.usua_doc
	AND u.depe_codi=d.depe_codi
	AND s.radi_nume_radi=".$newrad;
	
	$rs_usudes=$db->conn->Execute($sqlusudes);
	
	$rutapdf='/'.substr($newrad,0,4).'/'.substr($newrad,4,3).'/docs/'.$newrad.'.pdf';
	$db->conn->Execute("UPDATE radicado set radi_path='".$rutapdf."',radi_depe_actu=".$rs_usudes->fields['DEPE_CODI'].",radi_usua_actu=".$rs_usudes->fields['USUA_CODI']." WHERE  radi_nume_radi=".$newrad);
	*/
	//datos proyectó
	/*
	$sql_proyecto='select usua_nomb from usuario where depe_codi='.$rs_contenidob->fields['BORR_DEPE_CREA'].' and usua_codi='.$rs_contenidob->fields['BORR_USUA_CREA'];
	$rs_proyecto=$db->conn->Execute($sql_proyecto);
	*/
	//datos jefe
/*
	$sqljefe='select usua_nomb from usuario where depe_codi='.$_SESSION['dependencia'].' and usua_codi=1';
	$rsjefe=$db->conn->Execute($sqljefe);
	*/
	$rsjefe = "firmante";

//inserta transaccion en el historico

$sql_ins2="Insert into HIST_EVENTOS (DEPE_CODI,HIST_FECH,USUA_CODI,RADI_NUME_RADI,HIST_OBSE,USUA_CODI_DEST,USUA_DOC,USUA_DOC_OLD,SGD_TTR_CODIGO,HIST_USUA_AUTOR,HIST_DOC_DEST,DEPE_CODI_DEST) values ('".$_SESSION['dependencia']."',SYSDATE,'".$_SESSION['codusuario']."','".$newrad."','(1 Pagina)() FIRMADO MECANICO',null,'".$_SESSION['usua_doc']."',null,'23',null,null,null)";

$db->conn->Execute($sql_ins2);

?>
<html>
<head>
	<link rel="stylesheet" href="estilos_totales.css">
</head>
<body>
	<center>
	<br><br>
	<span class='etextomenu'>Ha sido Radicado el Documento con el N&uacute;mero<br><strong><?=$newrad?></strong><br><br>

	
	</span>
	
<iframe src="radicacion/radicado_pdf.php?radicado=<?=$newrad?>&editor1=<?=urlencode(str_replace("</em></p>
","",str_replace("<p><em>","",$rs_contenido->fields['CONTENIDO'])))?>&asunto=<?=utf8_encode($rs_contenidob->fields['BORR_ASUN_BORR'])?>&anexos=<?=$rs_contenidob->fields['BORR_DESC_ANEX']?>&destino=<?= $rs_usudes->fields['USUA_NOMB']?>:<?= $rs_usudes->fields['DEPE_NOMB']?>&radicadob=<?=$_GET['numrad']?>&proyecto=<?=$rs_proyecto->fields['USUA_NOMB']?>&de=<?=$rsjefe->fields['USUA_NOMB']?>" height="600" width="800"></iframe>	
</center>

<?php
/*
$usql_borrador="UPDATE sgd_borr_borrador set borr_borrado=1 WHERE borr_nume_borr=".$_GET['numrad'];
$db->conn->Execute($usql_borrador); */
?>

</body>
</html>
