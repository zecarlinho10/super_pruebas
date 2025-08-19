<?php
session_start();
$ruta_raiz = '..';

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


// $borrador = $_POST["borrador"];


// $clave = $_POST["clave"];

require_once("$ruta_raiz/include/db/ConnectionHandler.php");

$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

$sqlFechaHoy = $db->conn->DBTimeStamp(time());



if (isset($_POST["dependencia"])) {


    $codeDpet = $_POST["dependencia"];
    $query = "SELECT usua_codi, usua_login FROM usuario WHERE depe_codi=" . $codeDpet;
    $result_db = $db->conn->GetArray($query);
    echo json_encode($result_db);
}
