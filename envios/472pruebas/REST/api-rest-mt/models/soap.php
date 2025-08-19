<?php
stream_context_set_option(stream_context_create(), 'ssl', 'protocol_version', 'TLSv1.2');
// Datos de autenticación del servicio SOAP
$wsdl = "https://supertransporte.correocertificado4-72.com.co/webService.php?wsdl";
$usuario = "XXXXXXXXXXXXXXXXXXXXXXXXXXX";
//$password = "XXXXXXXXXXXXXXXXXXXXXXXXX"; //PASSWORD SIN CIFRAR
$password = "XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX"; // PASSWORD EN SHA1

// Opciones de autenticación para el servicio SOAP
$options = array(
    "style" => SOAP_RPC,
    "use" => SOAP_ENCODED,
    "soap_version" => SOAP_1_2,
    "cache_wsdl" => WSDL_CACHE_NONE,
    "connection_timeout" => 60,
    "trace" => true,
    "encoding" => "UTF-8",
    "exceptions" => false
    
);
try {
    // Crear instancia de SoapClient
    //Enviamos el Request
    $soap = new SoapClient($wsdl, $options);
    $soap->__setSoapHeaders(soapClientWSSecurityHeader($usuario, $password));
    $user = new SoapVar('cecampos@mintransporte.gov.co',XSD_STRING);
    $password = new SoapVar(62103,XSD_INT);
    $token = new SoapVar(true,XSD_BOOLEAN);
    $request_data = array('ObtenerTokenRequest'=>array(
        "idUsuario"=>'XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX',
        "idMensaje"=>62103,
        "generarPDF"=>true
    ));
    // Llamar a un método del servicio SOAP (por ejemplo, "ObtenerInformacion")
    $object = $soap->__soapCall('ObtenerToken', $request_data);

    // Procesar el resultado
    $respuesta = json_decode(json_encode($object), true);
    

    $mensaje = explode("=",$respuesta['hash']);
    $Token = $mensaje[3] ;
	$nombre_archivo = 'CERTIFICADO-472.pdf';
	$ruta_guardado = '/bodega/resCertificados/';

	// Decodificar el base64 a datos binarios (bytes) del archivo PDF
	$pdf_data = base64_decode($Token);

	// Guardar el archivo en la carpeta especificada
	$archivo_guardado = file_put_contents($ruta_guardado . $nombre_archivo, "data:application/pdf;base64,".$pdf_data);

	if ($archivo_guardado !== false) {
		echo "Archivo guardado exitosamente.";
	} else {
		echo "Error al guardar el archivo.";
	}
	echo $Token;
} catch (SoapFault $e) {
    // Manejo de errores
    print_r(json_encode($e));
    echo "Error: " . $e->getMessage();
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
    



    // Recovering XML value from that object
    $root->registerXPathNamespace('wsse', $ns_wsse);
    $full = $root->xpath('/root/wsse:Security');
    $auth = $full[0]->asXML();
            
    return new SoapHeader($ns_wsse, 'Security', new SoapVar($auth, XSD_ANYXML), true);
}
?>
