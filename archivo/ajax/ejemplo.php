<?php
session_start();


// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$ruta_raiz = '../..';

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

$krd            = $_SESSION["krd"];
$dependencia    = $_SESSION["dependencia"];
$usua_doc       = trim($_SESSION["usua_doc"]);
$codusuario     = $_SESSION["codusuario"];
$usua_nomb_compl = $_SESSION["usua_nomb_compl"];
$usua_nomb      = $_SESSION["usua_nomb"];
$digitosDependencia  = $_SESSION["digitosDependencia"];
$nombrefirmante = trim($usua_nomb);

require_once("$ruta_raiz/include/db/ConnectionHandler.php");
include("$ruta_raiz/include/tx/Archivo.php");

$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
$sqlFechaHoy=$db->conn->DBTimeStamp(time());


$archivo = new Archivo($db);
$pr = $archivo->getPrueba("hola");

echo $pr;


?>