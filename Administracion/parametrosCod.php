<?php
//$ruta_raiz="..";
include_once("$ruta_raiz/include/db/ConnectionHandler.php");
$db = new ConnectionHandler("$ruta_raiz");
//$db->conn->debug=true;
$params;
	$sql="SELECT parametro, posicion FROM para_cod_rad ORDER BY posicion";
	$rspos=$db->conn->query($sql);
	while(!$rspos->EOF){
			$params[]=$rspos->fields["PARAMETRO"];
			$params[]="-";	
		$rspos->MoveNext();
	}
	$nP=(count($params)-1);
    array_splice($params,$nP,1);

  
?>
