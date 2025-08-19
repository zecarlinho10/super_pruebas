<?php
session_start();
if (!$_SESSION['dependencia']) header ("Location: ../../cerrar_session.php");

include_once "../../seguridad_sql.php";
foreach ($_GET as $key => $value)  { $_GET[$key] = StringClean($value); }
foreach ($_POST as $key => $value) { $_POST[$key] = StringClean($value); }

/*error_reporting(E_ALL);
ini_set('display_errors', 1);*/
//Esto carga los datos para realizar la conexion a db
define('ADODB_ASSOC_CASE', 1);
$ruta_raiz='../../..';
include_once    ("$ruta_raiz/include/db/ConnectionHandler.php");

if (!isset($db)) $db = new ConnectionHandler($ruta_raiz);
//$db->conn->debug=true;
$sql='SELECT * FROM sgd_tpr_tpdcumento WHERE sgd_tpr_codigo='.$_POST['cod_doc'];
$rs=$db->conn->Execute($sql);

$datosTDoc=$rs->fields;
foreach ($datosTDoc as $key => $value) {
	$datosTDoc[$key]=utf8_encode($value);
}
echo json_encode($datosTDoc);
die();
