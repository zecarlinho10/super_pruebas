<?php
$ruta_raiz = "..";
require_once("$ruta_raiz/include/db/ConnectionHandler.php");
include "$ruta_raiz/config.php";

$db   = new ConnectionHandler($ruta_raiz);

$esAnonimo = $_POST["anonimo"];

if ($esAnonimo != "") {
  if ($esAnonimo == 0) {
    $esAnonimo = "false";
    $query_where_anonimo = " where ( ";
  } elseif ($esAnonimo == 1) {
    $esAnonimo = "true";
    $query_where_anonimo = " where (medio_anonimo_web=$esAnonimo and ";
  }
} else {
  $query_where_anonimo = " where (medio_anonimo_web=false and ";
}
//COMPROBAMOS SI EXISTE UNA COINCIDENCIA IGUAL
$isql = "SELECT distinct
  codigo_medio as codigo,
  nombre_medio as nombre
  FROM
  sgd_medio_respuesta
  $query_where_anonimo 
   medio_form_web=true)
   and estado_medio=true
   order by 1 limit 2 ";
//echo $isql;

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
