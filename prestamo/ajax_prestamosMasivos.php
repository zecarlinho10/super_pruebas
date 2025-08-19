<?


$ruta_raiz = "../";
session_start();
require_once($ruta_raiz."include/db/ConnectionHandler.php");
include ("common.php");
require_once($ruta_raiz."include/tx/Prestamo.php");
/*ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);*/
$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
$prestamo = new Prestamo($db);



$krd = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$digitosDependencia = $_SESSION["digitosDependencia"];
$mensaje ="";



$radicadosArray = json_decode($_POST['datos']);
$mensaje = "Prestamo masivo realizado corectamente para los radicados: "; 

foreach ($radicadosArray as $item){
  $mensaje .= $prestamo->prestar($item[0], $item[1], $item[2], $item[3],$krd,$dependencia,$digitosDependencia); 
}
  $data = $mensaje;
  header('Content-Type: application/json');
  echo json_encode($data);


?>
