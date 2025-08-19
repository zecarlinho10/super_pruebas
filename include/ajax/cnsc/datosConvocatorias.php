<?php
session_start();
 // http://192.168.52.15:8080/evaluacion/integracionORFEO/resultadosConsolidados/166760972

 // http://192.168.52.15:8080/empleos/integracionBNLE?search_empleoOpec_simo_Id=223 webservice a banco
 
 
 // http://192.168.100.4:8180/BNLElegiblesListas/webresources/co.gov.cnsc.modelo.entidades.bnle.bnlelegible/idPublicacionLista/65840
 
 if(!$_SESSION["dependencia"]) include "../../../cerrar_session.php";
 
 $idOpec = $_REQUEST["idOpec"];
 $versionLista = $_REQUEST["versionLista"];
 header('Content-Type: application/json');
 
 if($idOpec){
 
//  ping sanha.cnsc.net 192.168.0.39
    $urlBNLE = "http://192.168.0.39:8380/BNLElegiblesListas/webresources/co.gov.cnsc.modelo.entidades.bnle.bnlelegible/idPublicacionLista/".$idOpec;
    $urlBNLE = "http://bari:8180/BNLElegiblesListas/webresources/co.gov.cnsc.modelo.entidades.bnle.bnlelegible/idPublicacionLista/".$idOpec;
    $urlBNLE = "http://192.168.100.4:8180/BNLElegiblesListas/webresources/co.gov.cnsc.modelo.entidades.bnle.bnlelegible/idPublicacionLista/".$idOpec;
    $jsonx = file_get_contents($urlBNLE);
    $objx = json_decode($jsonx);
    //var_dump($obj);
    $idPublicacionBnle = $objx[0];
    $urlGetDatoOpec = "http://192.168.52.15:8080/empleos/integracionBNLE?search_empleoOpec_simo_Id=".$idOpec;
    $urlGetDatoOpec = "http://192.168.52.15:8080/empleos/integracionBNLE?search_empleoOpec_simo_Id=".$idOpec;
    $urlGetDatoOpec = "http://tucano6:8080/empleos/integracionBNLE?search_empleoOpec_simo_Id=".$idOpec;
    $urlGetDatoOpec = "http://192.168.100.35:8080/empleos/integracionBNLE?search_empleoOpec_simo_Id=".$idOpec;
    $json = file_get_contents($urlGetDatoOpec);
    
    $objDatosConvocatoria = json_decode($json);
    $obj = $objDatosConvocatoria[0];
    $obj->idPublicacionBnle = $idPublicacionBnle;
    
    
 }
 
 if($versionLista){
 // http://192.168.52.15:8080/evaluacion/integracionORFEO/resultadosConsolidados/166763908
 // Piapoco1    192.168.52.152800:26c:1e:100::35
 // Piapoco5      192.168.52.25
    $urlGetLista = "http://192.168.52.25:8080/evaluacion/integracionBNLE/inscripcion/resultadosconsolidados/".$versionLista;
    $urlGetLista = "http://192.168.52.15:8080/evaluacion/integracionORFEO/resultadosConsolidados/".$versionLista;
    $urlGetLista = "http://tucano6:8080/evaluacion/integracionORFEO/resultadosConsolidados/".$versionLista;
    $urlGetLista = "http://192.168.100.35:8080/evaluacion/integracionORFEO/resultadosConsolidados/".$versionLista;  // tucano6 192.168.100.35
    $json = file_get_contents($urlGetLista);
    
    
    $obj = json_decode($json);
    //var_dump($obj);
 
 }
 
 //Link en el cual consulto la Opec
 //http://192.168.0.39:8380/BNLElegiblesListas/webresources/co.gov.cnsc.modelo.entidades.bnle.bnlelegible/idPublicacionLista/".$idOpec;
 //Link consulta de datos de Empleo
// http://192.168.52.25:8080/empleos/integracionBNLE?search_empleoOpec_simo_Id=".$idOpec;
// Link Consulta de Lista.  Piapoco5(192.168.52.25) o que es el piapoco1(192.168.52.15)
// http://192.168.52.25:8080/evaluacion/integracionORFEO/resultadosConsolidados/".$versionLista;
 
 
 echo json_encode( $obj);
 ?>
 
 
