<?php
$ruta_raiz="..";
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
include_once("$ruta_raiz/include/db/ConnectionHandler.php");
$db = new ConnectionHandler("$ruta_raiz");
//$db->conn->debug=true;

//var_dump($_POST);
	if(isset($_POST["submit"]) ) {

		$opcion = $_POST["opcion"];		
		$codigo = $_POST["codigo"];	
		$tipo = $_POST["tipo"];
		$descripcion = $_POST["des"];
		$op = $_POST["op"];
		$pqr = $_POST["pqr"];
		$rmail = $_POST["radimail"];
		$vent = $_POST["ventanilla"];
		$enti = $_POST["entidad"];
		
		if($opcion == "new"){
		
    			$sql = "INSERT INTO anexos_tipo (anex_tipo_codi, anex_tipo_ext, anex_tipo_desc, anex_tipo_mime, pqr_web, radi_mail, ventanilla, entidad) VALUES ('$codigo','$tipo','$descripcion','$op','$pqr','$rmail','$vent','$enti')";
		}elseif($opcion == "editar"){
//			echo "editando";	
			$sql = "UPDATE anexos_tipo SET anex_tipo_ext='$tipo',anex_tipo_desc= '$descripcion', pqr_web='$pqr', radi_mail='$rmail', ventanilla='$vent', entidad='$enti' WHERE anex_tipo_codi = '$codigo'";		
		}
      	//	echo $sql."<br>";
      		$db->conn->Execute($sql);		
//		header('Refresh: '.$ActualizarDespues);
								          	}


