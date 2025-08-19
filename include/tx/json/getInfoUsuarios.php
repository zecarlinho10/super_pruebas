<?php
$ruta_raiz = "../../..";
include_once ("$ruta_raiz/include/db/ConnectionHandler.php");
$db = new ConnectionHandler($ruta_raiz);
$id = (isset($_GET['id']) && !empty($_GET['id'])) ? $_GET['id'] : 0;
if(!$id && $_POST["id"]) $id=$_POST["id"];

$accion = $_REQUEST["accion"];
$nombUsuario = $_REQUEST["nombUsuario"];
if($nombUsuario) $nombUsuario = str_replace(" ","%",$nombUsuario);

if($accion=="likeXusuario"){
	 $isql = "SELECT u.USUA_NOMB, u.USUA_LOGIN, u.SGD_ROL_CODIGO, u.USUA_CODI, u.depe_codi, u.usua_doc
        FROM USUARIO u
        WHERE u.usua_nomb ilike '%$nombUsuario%' 
        ORDER BY u.usua_NOMB DESC";
	
        
}else{
  
	$isql = "SELECT u.USUA_NOMB, u.USUA_LOGIN, u.SGD_ROL_CODIGO, u.USUA_CODI, u.depe_codi
        FROM USUARIO u
        WHERE u.DEPE_CODI=$id 
        ORDER BY u.usua_NOMB DESC";

}
	$rs = $db->conn->query($isql);
	if ($rs && !$rs->EOF) {
  $i=0;
  do {
    $usuaNomb =  utf8_encode($rs->fields["USUA_NOMB"]);
    $usuaLogin =  utf8_encode($rs->fields["USUA_LOGIN"]);
    $rolCodigo =  $rs->fields["SGD_ROL_CODIGO"];
    $usCodigo =  $rs->fields["USUA_CODI"];
    $depeCodi =  $rs->fields["DEPE_CODI"];
    $usuaDoc =  $rs->fields["USUA_DOC"];
    //$nombre_dcau =  utf8_encode($rs->fields[2]);
    if($accion!="likeXusuario"){
       $usuarios[$i] = $usuaNomb.'-'.$usuaLogin.'-'.$rolCodigo.'-'.$usCodigo;
      }else{
        $usuarios[$i]["nombre"]    = $usuaNomb;
        $usuarios[$i]["login"]     = $usuaLogin;
        $usuarios[$i]["rolCodigo"] = $rolCodigo;
        $usuarios[$i]["depe_codi"] = $depeCodi;
        $usuarios[$i]["usua_doc"]  = $usuaDoc;
    }
    $i++;
    $rs->MoveNext();
  }while(!$rs->EOF);
  //}
  }
  header('Content-type: application/json');
 echo json_encode($usuarios);
?>
