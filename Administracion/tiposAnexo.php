<?php
include_once("$ruta_raiz/include/db/ConnectionHandler.php");
$entidad_corto="ARGOGPL-MINAS";
$dirLogo=$ruta_raiz.'/img/'.$entidad_corto.'.jpg';
$dirLogo=file_exists($dirLogo)?$dirLogo:$ruta_raiz.'/img/default.jpg';
$db = new ConnectionHandler("$ruta_raiz");
//$db->conn->debug=true;

	$sql="SELECT anex_tipo_codi, anex_tipo_ext, anex_tipo_desc, pqr_web, radi_mail, ventanilla, entidad FROM anexos_tipo ORDER BY anex_tipo_codi";
	$rspos=$db->conn->query($sql);
	//$tiposAnexo[];
	$nreg=0;
	while(!$rspos->EOF){
		$registro{$nreg}[]=$rspos->fields["ANEX_TIPO_CODI"];
		$registro{$nreg} []=$rspos->fields["ANEX_TIPO_EXT"];
		$registro{$nreg}[]=$rspos->fields["ANEX_TIPO_DESC"];
		$registro{$nreg}[]=$rspos->fields["PQR_WEB"];
		$registro{$nreg}[]=$rspos->fields["RADI_MAIL"];
		$registro{$nreg}[]=$rspos->fields["VENTANILLA"];
		$registro{$nreg}[]=$rspos->fields["ENTIDAD"];

		$tiposAnexo[]=$registro{$nreg};
		$nreg=$nreg+1;
		$rspos->MoveNext();
	}
?>
