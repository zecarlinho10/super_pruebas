<?php 
error_reporting(E_ERROR | E_WARNING | E_PARSE | E_NOTICE);

//require_once('../include/nusoap/nusoap.php');
require_once('../include/nusoap-0.9.5/lib/nusoap.php');

$wsdl="http://localhost/orfeo47c/webServices/servidorAutentica.php?wsdl"; 
$client=new nusoap_client($wsdl, array('soap_version'=>SOAP_1_2));  


$client->setCredentials("admon1","ADMON1ADMON1a","basic");

$arregloDatos = array();
$arregloDatos[0] = 20189000002681 ;                  // Destino Valores:
$arregloDatos[1] = "";          
$a = $client->call('getInfoRadicado',$arregloDatos);


echo "Probando Salida <br>\n<hr>";
var_dump($a);

?>



