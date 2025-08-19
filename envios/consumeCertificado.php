<?php
//error_reporting(E_ALL);
//ini_set('display_errors', '1');
ini_set('soap.wsdl_cache_enabled', '0');
//ini_set('soap.wsdl_cache_ttl', '0')



#### CREDENCIALES PRUEBAS
//$wsdl = "https://test.correocertificado4-72.com.co/webService.php?wsdl";
//$usuario = "supertransporte@supertransporte.gov.co";
//$password = "d7c678ad8d7b8f0c2955004047714e724856aeff"; //Acá va la contraseña en hash1

$wsdl = "https://supertransporte.correocertificado4-72.com.co/webService.php?WSDL";
$usuario = "enviosgestiondocumental@supertransporte.gov.co";
$password = "742b9bbb1e22aa7d892d426e8b68a93d7c721323"; //Acá va la contraseña en hash1

$options = array(
    "uri" => $wsdl,
    "style" => SOAP_RPC,
    "use" => SOAP_ENCODED,
    "soap_version" => SOAP_1_2,
    "cache_wsdl" => WSDL_CACHE_NONE,
    "connection_timeout" => 60,
    "trace" => true,
    "encoding" => "UTF-8",
    "exceptions" => false,
);

$request_data = array(
    'RegistrarMensajeRequest' => array(
        "idUsuario" => $usuario,
        "Asunto" => 'NO '.$radSalida.' SUPERTRANSPORTE',
        "Texto" => 
"Señor (a)(es) <br>
" . $nombre . "<br>" . "
Referencia: ".$asu."<br><br>
Cordial saludo, <br><br>
De manera atenta se remite en documento adjunto comunicación No. " . $radSalida . " para su conocimiento, trámite y/o gestión.
<br><br>
Atentamente;
<br><br>
Grupo de Gestión Documental
<br>
Dirección Administrativa
<br>
Superintendencia de Transporte",
        "NombreDestinatario" => $nombre,
        "CorreoDestinatario" => $mail,
        "Adjunto" => $base64,
        "NombreArchivo" => $nombrearchivo,
        "Alertas" => 'false',
        "Recordatorio" => ''
    )
);

//return ;

//Enviamos el Request
$soap = new SoapClient($wsdl, $options);

$soap->__setSoapHeaders(soapClientWSSecurityHeader($usuario, $password));
//echo "<br><br>##### SOAP <br><pre>"; print_r($soap); echo "</pre><br> FIN SOAP #####<br>";

$object = $soap->__soapCall('RegistrarMensaje', $request_data);
//echo "<br>ENCABEZADO:<br><pre>" . htmlentities($soap->__getLastRequestHeaders()) . "<br><br>";
//echo "<br>REQUEST:<br><pre>" . htmlentities($soap->__getLastRequest()) . "<br><br>";

//echo "<br><br>######Resultado: <br><pre>"; print_r($object); echo "</pre>";

$respuesta = json_decode(json_encode($object), true);
//echo "<br><br>"; var_dump($client);
$mensaje = explode("=",$respuesta['hash']);
//echo"<br>#################<pre>"; var_dump($mensaje); echo"<br>#################<br></pre>";
$idMensaje = substr($mensaje[1], 0,5);
$observacion = $mensaje[2];

if($observacion == 'Ha ocurrido un error almacenando el mensaje. Mensaje repetido'){
    $idMensaje = '-14';
}
elseif($observacion == 'La contraseña no coincide con el nombre de usuario.'){
    $idMensaje = '-1';
}
else{
    $idMensaje = substr($mensaje[1], 0,5);
}


//var_dump($mensaje);

//echo "<br><br>### idMensaje: ".$idMensaje ." <br>Observacion: ". $observacion;


if($idMensaje > 100){
    //echo "<br><br>Si se pudo";
}
else{
    //echo "<br><br>Noooo";   
}


function soapClientWSSecurityHeader($user, $password)
{
    // Creating date using yyyy-mm-ddThh:mm:ssZ format
    $tm_created = gmdate('Y-m-d\TH:i:s\Z');
    $tm_expires = gmdate('Y-m-d\TH:i:s\Z', gmdate('U') + 180); //only necessary if using the timestamp element

    // Generating and encoding a random number
    $simple_nonce = mt_rand();
    $encoded_nonce = base64_encode($simple_nonce);

    // Compiling WSS string
    $passdigest = base64_encode(sha1($simple_nonce . $tm_created . $password, true));

    // Initializing namespaces
    $ns_wsse = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd';
    $ns_wsu = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd';
    $password_type = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordDigest';
    $encoding_type = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-soap-message-security-1.0#Base64Binary';

    // Creating WSS identification header using SimpleXML
    $root = new SimpleXMLElement('<root/>');

    $security = $root->addChild('wsse:Security', null, $ns_wsse);

    $usernameToken = $security->addChild('wsse:UsernameToken', null, $ns_wsse);
    
    $usernameToken->addChild('wsse:Username', $user, $ns_wsse);
    
    $usernameToken->addChild('wsse:Password', $passdigest, $ns_wsse)->addAttribute('Type', $password_type);
    $usernameToken->addChild('wsse:Nonce', $encoded_nonce, $ns_wsse)->addAttribute('EncodingType', $encoding_type);
    $usernameToken->addChild('wsu:Created', $tm_created);
    

    $usernameToken->addChild('wsse:Password', $passdigest, $ns_wsse)->addAttribute('Type', $password_type);
    $usernameToken->addChild('wsse:Nonce', $encoded_nonce, $ns_wsse)->addAttribute('EncodingType', $encoding_type);
    $usernameToken->addChild('wsu:Created', $tm_created);
    ### FIN - ADICIONADO POR KRLOX


    // Recovering XML value from that object
    $root->registerXPathNamespace('wsse', $ns_wsse);
    $full = $root->xpath('/root/wsse:Security');
    $auth = $full[0]->asXML();
            
    return new SoapHeader($ns_wsse, 'Security', new SoapVar($auth, XSD_ANYXML), true);
}

?>