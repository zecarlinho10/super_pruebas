<?php
session_start();

$ruta_raiz = '../..';

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

include("$ruta_raiz/include/tx/Archivo.php");
include_once ("$ruta_raiz/include/db/ConnectionHandler.php");
$db = new ConnectionHandler($ruta_raiz);

if(!$codigo && $_POST["codigo"]) $codigo=$_POST["codigo"];
$archivo = new Archivo($db);
$mensaje = $archivo->modificarArchivo($codigo,$newCodPadre,$newNombre,$newRef1,$newRef2,$newLongitud,$tipoArchivo);
// $tipoArchivo[0]["MENSAJE"] = $mensaje;
echo json_encode($mensaje);

?>