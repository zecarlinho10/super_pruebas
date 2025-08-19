<?php
session_start();
if (!$_SESSION['dependencia']) header ("Location: ../../cerrar_session.php");

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
//Esto carga los datos para realizar la conexion a db
include_once '../mainAjax.php';
if(isset($nombreRol)){
	$existe = 0;
	$sqlComparar="SELECT nombre FROM autg_grupos WHERE nombre = '$nombreRol'";
	$rsExiste = $db->conn->Execute($sqlComparar);
	if($rsExiste->EOF){
		$existe = 1;
	}
	echo $existe;
	die();
}