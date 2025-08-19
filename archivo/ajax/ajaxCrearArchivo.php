<?php
session_start();

$ruta_raiz = '../..';

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

include("$ruta_raiz/include/tx/Archivo.php");

include_once ("$ruta_raiz/include/db/ConnectionHandler.php");
$db = new ConnectionHandler($ruta_raiz);

// if(!$codigo && $_POST["codigo"]) $codigo=$_POST["codigo"];
$archivo = new Archivo($db);

$archivoGen = $archivo->crearArchivo($nom_archivo, $tipo_archivo, $ult_nivel, $usua_codi, $depe_codi, $cantidades, $longitudes, $tipo_gestion);
// $archivoGen = 182;
echo json_encode($archivoGen);

?>
