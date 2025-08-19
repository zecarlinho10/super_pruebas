<?php
session_start();

$ruta_raiz = '../..';

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

include("$ruta_raiz/include/tx/Archivo.php");
include_once ("$ruta_raiz/include/db/ConnectionHandler.php");
$db = new ConnectionHandler($ruta_raiz);

if(!$codigo && $_POST["idArchivo"]) $idArchivo=$_POST["idArchivo"];
$archivo = new Archivo($db);
$archivoGen = $archivo->getCustodio($idArchivo);
echo json_encode($archivoGen);

?>