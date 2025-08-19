<?php
include ("$ruta_raiz/config.php");
switch ($server_name){
	case "gmail":
		/****Configuración para Gmail, (autenticación SSL)****/
		$hostname = '{'."$servidor_mail:$puerto_mail/$protocolo_mail/ssl".'}';
	break;
	case "exchange":
		/***Configuración para Exchange sin autenticación SSL**/
		$hostname = '{'."$servidor_mail:$puerto_mail/novalidate-cert".'}';
		$usua_email = current(explode ("@",$usua_email));
	break;
}


?>
