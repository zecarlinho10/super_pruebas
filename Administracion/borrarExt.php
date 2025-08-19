<?php
$ruta_raiz="..";
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
include_once("$ruta_raiz/include/db/ConnectionHandler.php");
$entidad_corto="ARGOGPL-MINAS";
$dirLogo=$ruta_raiz.'/img/'.$entidad_corto.'.jpg';
$dirLogo=file_exists($dirLogo)?$dirLogo:$ruta_raiz.'/img/default.jpg';
$db = new ConnectionHandler("$ruta_raiz");
//$db->conn->debug=true;

if(isset($_GET['funcion']) && !empty($_GET['funcion'])) {
	$funcion = $_GET['funcion'];
	$index = $_GET['id'];
	switch($funcion) {
		case 'borrar': 
			//echo "borra".$index;
			$sql = "DELETE FROM anexos_tipo WHERE ANEX_TIPO_CODI = $index";
			$db->conn->Execute($sql);	
		break;
		case 'modificar':
			$sql="SELECT anex_tipo_codi, anex_tipo_ext, anex_tipo_desc, pqr_web, radi_mail, ventanilla, entidad FROM anexos_tipo WHERE anex_tipo_codi = $index";
				
	                $rspos=$db->conn->query($sql);

			if(!$rspos->EOF){
				$registro["cod"]=$rspos->fields["ANEX_TIPO_CODI"];
				$registro["ext"]=$rspos->fields["ANEX_TIPO_EXT"];
				$registro["des"]=$rspos->fields["ANEX_TIPO_DESC"];
				$registro["pqr"]=$rspos->fields["PQR_WEB"];
				$registro["mai"]=$rspos->fields["RADI_MAIL"];
				$registro["ven"]=$rspos->fields["VENTANILLA"];
				$registro["ent"]=$rspos->fields["ENTIDAD"];

				echo json_encode($registro);
			}else{
				echo "...";				
			}
		break;
	}

}

