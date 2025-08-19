<?php
$ruta_raiz = "../../..";
include_once ("$ruta_raiz/include/db/ConnectionHandler.php");
$db = new ConnectionHandler($ruta_raiz);
$id = (isset($_GET['id']) && !empty($_GET['id'])) ? $_GET['id'] : 0;
if(!$id && $_POST["id"]) $id=$_POST["id"];

$accion = $_REQUEST["accion"];
$nombUsuario = $_REQUEST["nombUsuario"];
$identifica = $_REQUEST["identificacion"];
$depen = $_REQUEST["dependencia"];
if($nombUsuario) $nombUsuario = str_replace(" ","%",$nombUsuario);

if($accion==0){
  if ($identifica) {
    $isql = "SELECT concat(u.sgd_ciu_nombre, u.sgd_ciu_apell1) AS USUA_NOMB, u.sgd_ciu_codigo as CODIGO, u.sgd_ciu_direccion as DIRECCION
        ,u.muni_codi, u.dpto_codi, muni_nomb as MUNI_NOMB, dpto_nomb as DPTO_NOMB
        FROM sgd_ciu_ciudadano u, municipio m, departamento d
        WHERE sgd_ciu_cedula ilike '%$identifica%' AND U.MUNI_CODI = M.MUNI_CODI AND U.DPTO_CODI = m.DPTO_CODI AND U.DPTO_CODI = D.DPTO_CODI
        ORDER BY u.sgd_ciu_nombre DESC";
  }else {
    $isql = "SELECT concat(u.sgd_ciu_nombre, u.sgd_ciu_apell1) AS USUA_NOMB, u.sgd_ciu_codigo as CODIGO, u.sgd_ciu_direccion as DIRECCION
        ,u.muni_codi, u.dpto_codi, muni_nomb as MUNI_NOMB, dpto_nomb as DPTO_NOMB
        FROM sgd_ciu_ciudadano u, municipio m, departamento d
        WHERE concat(u.sgd_ciu_nombre, u.sgd_ciu_apell1) ilike '%$nombUsuario%' AND U.MUNI_CODI = M.MUNI_CODI AND U.DPTO_CODI = m.DPTO_CODI AND U.DPTO_CODI = D.DPTO_CODI
        ORDER BY u.sgd_ciu_nombre DESC";
  }
        
} 
if($accion==2){
  if ($identifica) {
      $isql = "SELECT sgd_oem_oempresa AS USUA_NOMB, u.sgd_oem_codigo AS CODIGO, u.sgd_oem_direccion as DIRECCION
        ,u.muni_codi, u.dpto_codi, muni_nomb as MUNI_NOMB, dpto_nomb as DPTO_NOMB
        FROM sgd_oem_oempresas u, municipio m, departamento d
        WHERE sgd_oem_nit ilike '%$identifica%' AND U.MUNI_CODI = M.MUNI_CODI AND U.DPTO_CODI = m.DPTO_CODI AND U.DPTO_CODI = D.DPTO_CODI
        ORDER BY u.sgd_oem_oempresa DESC";
  }else{
    $isql = "SELECT sgd_oem_oempresa AS USUA_NOMB, u.sgd_oem_codigo AS CODIGO, u.sgd_oem_direccion as DIRECCION
        ,u.muni_codi, u.dpto_codi, muni_nomb as MUNI_NOMB, dpto_nomb as DPTO_NOMB
        FROM sgd_oem_oempresas u, municipio m, departamento d
        WHERE sgd_oem_oempresa ilike '%$nombUsuario%' AND U.MUNI_CODI = M.MUNI_CODI AND U.DPTO_CODI = m.DPTO_CODI AND U.DPTO_CODI = D.DPTO_CODI
        ORDER BY u.sgd_oem_oempresa DESC";
  }
}

if($accion==6){
  if ($identifica) {
      $isql = "SELECT usua_nomb AS USUA_NOMB, u.usua_doc AS CODIGO, u.depe_codi as DIRECCION
        ,p.muni_codi, p.dpto_codi, muni_nomb as MUNI_NOMB, dpto_nomb as DPTO_NOMB
        FROM USUARIO u, municipio m, departamento d, dependencia p
        WHERE usua_doc ilike '%$identifica%' AND p.MUNI_CODI = M.MUNI_CODI AND p.DPTO_CODI = m.DPTO_CODI AND p.DPTO_CODI = d.DPTO_CODI and u.depe_codi = p.depe_codi
        ORDER BY u.usua_nomb DESC";
  }else {
    $isql = "SELECT usua_nomb AS USUA_NOMB, u.usua_doc AS CODIGO, u.depe_codi as DIRECCION
        ,p.muni_codi, p.dpto_codi, muni_nomb as MUNI_NOMB, dpto_nomb as DPTO_NOMB
        FROM USUARIO u, municipio m, departamento d, dependencia p
        WHERE usua_nomb ilike '%$nombUsuario%' AND p.MUNI_CODI = M.MUNI_CODI AND p.DPTO_CODI = m.DPTO_CODI AND p.DPTO_CODI = d.DPTO_CODI and u.depe_codi = p.depe_codi
        ORDER BY u.usua_nomb DESC";
  }
}

if($accion==7){ //Grupos filtro dependencia
  if ($identifica) {
      $isql = "SELECT usua_nomb AS USUA_NOMB, u.usua_doc AS CODIGO, u.depe_codi as DIRECCION
        ,p.muni_codi, p.dpto_codi, muni_nomb as MUNI_NOMB, dpto_nomb as DPTO_NOMB
        FROM USUARIO u, municipio m, departamento d, dependencia p
        WHERE usua_doc ilike '%$identifica%' AND u.depe_codi=$depen AND p.MUNI_CODI = M.MUNI_CODI AND p.DPTO_CODI = m.DPTO_CODI AND p.DPTO_CODI = d.DPTO_CODI and u.depe_codi = p.depe_codi
        ORDER BY u.usua_nomb DESC";
  }else {
    $isql = "SELECT usua_nomb AS USUA_NOMB, u.usua_doc AS CODIGO, u.depe_codi as DIRECCION
        ,p.muni_codi, p.dpto_codi, muni_nomb as MUNI_NOMB, dpto_nomb as DPTO_NOMB
        FROM USUARIO u, municipio m, departamento d, dependencia p
        WHERE usua_nomb ilike '%$nombUsuario%' AND u.depe_codi=$depen AND p.MUNI_CODI = M.MUNI_CODI AND p.DPTO_CODI = m.DPTO_CODI AND p.DPTO_CODI = d.DPTO_CODI and u.depe_codi = p.depe_codi
        ORDER BY u.usua_nomb DESC";
  }
}

$rs = $db->conn->query($isql);
	if ($rs && !$rs->EOF) {
    $i=0;
    do {
      $usuaNomb =  utf8_encode($rs->fields["USUA_NOMB"]);
      $usuaLogin =  utf8_encode($rs->fields["DIRECCION"]);
      $municipio =  utf8_encode($rs->fields["MUNI_NOMB"]);
      $departamento =  utf8_encode($rs->fields["DPTO_NOMB"]);
      $usCodigo =  $rs->fields["USUA_CODI"];
      $depeCodi =  $rs->fields["DEPE_CODI"];
      $usuaDoc =  $rs->fields["CODIGO"];
  
      $usuarios[$i]["nombre"]    = $usuaNomb;
      $usuarios[$i]["direccion"]     = $usuaLogin;
      $usuarios[$i]["municipio"] = $municipio;
      $usuarios[$i]["departamento"] = $departamento;
      $usuarios[$i]["sgd_ciu_codigo"]  = $usuaDoc;  
      $i++;
      $rs->MoveNext();
    }while(!$rs->EOF);
  }
  header('Content-type: application/json');
 echo json_encode($usuarios);
?>
