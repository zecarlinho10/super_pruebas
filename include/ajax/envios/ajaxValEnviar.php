<?
/**
 * Busca un dato de una remitente y/o destinatario segun parametro de entrada en la tabla sgd_dir_drecciones.
 * @
 * @var uidDir  Busca por identificador unico de Tabla
 * @var nombre  Busca por Nombre
 *
 */
    //variables enviadas desde js/ajaxSessionRads.js
$radicadoEnviar = $_POST["radicadoEnviar"];
$action = $_POST["action"];
$radicado = $_POST["radicado"];
$medio = $_POST["medio"];
session_start();
$ruta_raiz = "../../..";
include_once $ruta_raiz."/include/tx/sanitize.php";
if (!$_SESSION['dependencia'] || $_GET['close'] ){
  die( "Debe Reiniciar Session o enviar Token de autorización....");
}

include_once    ("$ruta_raiz/include/db/ConnectionHandler.php");
$db   = new ConnectionHandler("$ruta_raiz");
//$db->conn->debug = true;
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
include $ruta_raiz . "/include/tx/Envio.php";
$numero = explode("_",$radicado);
if($action == 'evaluar'){
	if($medio == '4'){
		$sql = "select sgd_dir_mail dato from sgd_dir_drecciones where radi_nume_radi = {$numero[0]} and sgd_dir_tipo = {$numero[1]}";
	}else{
		$sql = "select sgd_dir_direccion dato from sgd_dir_drecciones where radi_nume_radi = {$numero[0]} and sgd_dir_tipo = {$numero[1]}";
	}
	$rs = $db->conn->getArray($sql);
	if($rs[0]["DATO"] == ""){
		echo "no";
	}else{
		echo "si";
	}
}else{
	$arrRadicados[] = $radicadoEnviar;
	$envio = new Envio($db);
	echo json_encode($envio->getRestriccionEnvio($arrRadicados));
}
?>
