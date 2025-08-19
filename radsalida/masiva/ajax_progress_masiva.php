<?php
session_start();

$ruta_raiz = "../..";
if (!$_SESSION['dependencia']) {
    header("Location: $ruta_raiz/cerrar_session.php");
}
include_once "$ruta_raiz/include/tx/sanitize.php";
require_once("$ruta_raiz/include/db/ConnectionHandler.php");
$db = new ConnectionHandler($ruta_raiz);
if(isset($_GET['session'])){
   $idSession=$_GET['session'];
   $sql = "select progress from  background_processes where idsession='$idSession'";
   $rs = $db->query($sql);
   if($rs->EOF){
	$progress = 0;
   }else{
        $progress = $rs->fields['PROGRESS'];
   }
   $answer= array('progress'=>$progress);
  header('Content-Type: application/json');

   echo json_encode($answer);



}


?>
