<?php
session_start();
$ruta_raiz = "..";

error_reporting(0);
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$dependencia = $_SESSION["dependencia"];
$codusuario = $_SESSION["codusuario"];
$tpNumRad = $_SESSION["tpNumRad"];
$tpDescRad   = $_SESSION["tpDescRad"];
$lonRadicado =$_SESSION["lonRadicado"];
//$is_edit = trim($_GET['tpradic']);
$is_edit = 1;
if(strlen($nombreAnexo)>=10){
require_once("$ruta_raiz/include/db/ConnectionHandler.php");
$db = new ConnectionHandler($ruta_raiz);
$db->conn->debug = true;
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);    
$nombreAnexo = $_POST["nombreAnexo"];

$sql_ANEXO= "SELECT borr_nume_borr, anex_desc, anex_nomb_archivo 
          from anexos_borrador ab 
          WHERE ANEX_NOMB_ARCHIVO='$nombreAnexo'";
$rs_ANEXO=$db->conn->query($sql_ANEXO);          

$isql = "DELETE FROM  ANEXOS_BORRADOR  
           WHERE ANEX_NOMB_ARCHIVO='$nombreAnexo'";


$rs=$db->conn->query($isql);
$coddepe = ltrim(substr(trim($archivo),4,$digitosDependencia),"0");
$rutaBodega = "../bodega/".substr($nombreAnexo,0,4)."/".$coddepe."/docs/".$nombreAnexo;
if($rs){
    unlink($rutaBodega);

    $borr_nume_borr = $rs_ANEXO->fields["BORR_NUME_BORR"];
    $anex_desc = $rs_ANEXO->fields["ANEX_DESC"];
    $anex_nomb = $rs_ANEXO->fields["ANEX_NOMB_ARCHIVO"];

    $fecha_actual= date("Y-m-d H:i:s"); 

    // $isqlI = "INSERT INTO sgd_borr_revision (borr_nume_borr,  usua_codi, estado, observacion, fecha,usua_doc )
    // VALUES($borr_nume_borr,".$_SESSION['codusuario'].", 'BORRA - ANEXO','$anex_desc', '$fecha_actual',".$_SESSION["usua_doc"]." )";
    // $resSqli = $db->conn->query($isqlI);

}else{

    echo "NO se borró archivo $nombreAnexo";
}
}else{
  echo "No es nombre de archivo válido, $nombreAnexo";

}
?>
</body>
</html>
