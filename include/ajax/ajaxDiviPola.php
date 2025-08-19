<?php
/**
 * Busca un dato de localizacion Pais, Departamento Y Municipio.
 * @
 * @var uidDir  Busca por identificador unico de Tabla
 * @var nombre  Busca por Nombre
 *
 */
    //variables enviadas desde js/ajaxSessionRads.js
$vSearch    = $_REQUEST["vSearch"];  // Dato buscado   muni, pais, dpto
$idMuni     = $_REQUEST["idMuni"];
$idPais     = $_REQUEST["idPais"];
$idDpto     = $_REQUEST["idDpto"];
$data       = $_REQUEST["data"];
session_start();
$ruta_raiz = "../..";
include_once $ruta_raiz."/include/tx/sanitize.php";
include_once    ("$ruta_raiz/include/db/ConnectionHandler.php");
$db   = new ConnectionHandler("$ruta_raiz");
//$db->conn->debug = true;
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
//$db->setCharset('utf8');

include $ruta_raiz . "/include/tx/divipola.php";

$diviPola = new Divipola($db);
if($vSearch){

  switch ($vSearch) {
    case 'muni':
      // Busqueda de municipios.. para lo cual debe llegar el departamento.
      $ret = $diviPola->buscarMunicipios($idPais, $idDpto);
      break;
    case 'paisWeb':
      // Busqueda de municipios.. para lo cual debe llegar el departamento.
      $ret = $diviPola->buscarPaisWeb($idPais);
      break;
    default:
      // code...
      break;
  }
  // $variableUsuario,$key,$tipoBusqueda="correo",$tipoTercero=0

}else{
  $ret["0"] = "0| No se recibe información, de variable buscada.";


}
echo utf8_decode(json_encode($ret));
?>
