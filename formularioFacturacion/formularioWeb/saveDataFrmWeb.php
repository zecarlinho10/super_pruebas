<?php
// Inicializar la sesión.
// Si está usando session_name("algo"), ¡no lo olvide ahora!
session_start();

/**
 * Modulo de Grabación de data Log del formulario web.
 * @autor JAIRO LOSADA
 * @fecha 2019/10
 *
 */
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

define('ADODB_ASSOC_CASE', 1);

$ruta_raiz = "..";
$ADODB_COUNTRECS = false;
require_once("$ruta_raiz/include/db/ConnectionHandler.php");
include "../config.php";
$_SESSION["depeRadicaFormularioWeb"]=$depeRadicaFormularioWeb;  // Es radicado en la Dependencia 900
$_SESSION["usuaRecibeWeb"]=$usuaRecibeWeb; // Usuario que Recibe los Documentos Web
$_SESSION["secRadicaFormularioWeb"]=$secRadicaFormularioWeb; // Osea que usa la Secuencia sec_tp2_900
$_SESSION["idFormulario"] = sha1(microtime(true).mt_rand(10000,90000));
$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

if($dataa){
   $jsonData = json_decode($dataa,true);
   $idTema = $jsonData["idTema"];
   $record["json_data"] = "'[".json_encode($jsonData)."]'";
   $record["sgd_caad_id"] = $jsonData["tema_".$idTema];
   $record["radi_nume_radi"] = "0";
   //$db->conn->debug = true;
   //echo "pass";
   $rs = $db->conn->replace("sgd_crad_clasificacionrad",$record,'id');
   echo $rs;
}
?>
