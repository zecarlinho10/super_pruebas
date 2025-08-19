<?php
$ruta_raiz = "..";
require_once("$ruta_raiz/include/db/ConnectionHandler.php");
include "$ruta_raiz/config.php";

$db   = new ConnectionHandler($ruta_raiz);

//COMPROBAMOS SI EXISTE UNA COINCIDENCIA IGUAL
$isql = "SELECT
  codigo_tipo_poblacion as codigo,
  nombre_tipo_poblacion as nombre
  FROM
  sgd_tipo_poblacion where 
   tipo_poblacion_form_web=true
   and estado_tipo_poblacion=true";

$rs = $db->query($isql);

$result = array();
while(!$rs->EOF) {
    $result[] = $rs->fields;
    $dato = $dato + 1;
    $rs->MoveNext();
}
//SI NO EXISTE UNA COINCIDENCIA SE BUSCA CON LIKE

echo json_encode($result);

?>