<?php
session_start();
$ruta      = '../bodega';
$ruta_raiz =   "../";  
include ("$ruta_raiz/config.php");
if (!$_SESSION['dependencia'])
	die ("<center>Sesion terminada, vuelve a iniciar sesion <a href='../cerrar_session.php'>aqui.<a></center>");
if (isset($_GET['force'])){
	exec('php auto-radiMail.php');
	//include("auto-radiMail.php");
}    
foreach ($_GET  as $key => $val){ ${$key} = $val;}
foreach ($_POST as $key => $val){ ${$key} = $val;}
if($_SESSION['usua_email_1'])     $usua_email	= $_SESSION['usua_email_1'];
if($_SESSION['passwd_mail'])	$passwd_mail	= $_SESSION["passwd_mail"];

include_once "../include/db/ConnectionHandler.php";
$db = new ConnectionHandler("$ruta_raiz");
$isql="select * from radimail where id_direcciones>=2 order by fecha desc limit 1000 ";
$emails = $db->conn->GetArray($isql);
$emailCount=count($emails);

include_once "$ruta_raiz/radiMail_3/include/class/RadiMail.php";

$radiMail = new RadiMail($db);
$radiMail->flagDirecciones();
?>
PreProcesados : <?=$radiMail->mailsAuto?> <br>
No Pre... : <?=$radiMail->mailsNoAuto?>