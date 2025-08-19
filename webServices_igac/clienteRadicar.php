<?php 
error_reporting(E_ERROR | E_WARNING | E_PARSE | E_NOTICE);

require_once('../include/nusoap-0.9.5/lib/nusoap.php');

$wsdl="http://localhost/orfeo47c/webServices/servidorAutentica.php?wsdl"; 
$client=new nusoap_client($wsdl, array('soap_version'=>SOAP_1_2));  

$client->setCredentials("admon1","xxxxxx","basic");

echo "<br>Autentico <br>";

$arregloDatos = array();
$arregloDatos[0] = "";                 
$arregloDatos[1] = "";                 
$arregloDatos[2] = "admon1";
$arregloDatos[3] = "79802120";
$arregloDatos[4] = "JairoP";
$arregloDatos[5] = "LosadaP";
$arregloDatos[6] = "CardonaP";
$arregloDatos[7] = "";
$arregloDatos[8] = "Cra 13 no 54 67 dd";
$arregloDatos[9] = "jlosada@correlibre.org";
$arregloDatos[10] = "0";
$arregloDatos[11] = "1";
$arregloDatos[12] = "170";
$arregloDatos[13] = "11";
$arregloDatos[14] = "1";
$arregloDatos[15] = "Asunto..Probando la radicacion Ws";
$arregloDatos[16] = "1";
$arregloDatos[17] = "5";
$arregloDatos[18] = "900";
$arregloDatos[19] = "1";
$arregloDatos[20] = "666666";
$arregloDatos[21] = "147852369987";
$arregloDatos[22] = "1";
$arregloDatos[23] = "0";
$arregloDatos[24] = "1";
$arregloDatos[25] = "0";
$arregloDatos[26] = "0";
$arregloDatos[27] = "";
$a = $client->call('radicarDocumento',$arregloDatos);

//$a = $client->call('consultaServicios', array($arregloDatos));
echo "Probando Salida";
echo "<pre>";
var_dump($a);
echo "</pre>";



?>



