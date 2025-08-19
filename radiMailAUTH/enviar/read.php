<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');  

// Datos de autenticación
$tenant_id = "48f2e123-19d0-4bb2-bb7c-8dedb976d778";
$client_id = "02f338c2-5dfa-4ce9-9ed1-2e6f5524cc75";
//$client_secret = "02f338c2-5dfa-4ce9-9ed1-2e6f5524cc75";
$client_secret = "HOk8Q~-B-aHeGs5uqFmzcAsYIHrMUhzCdwxWEc2j";
$username = "bentanillaunicaderadicacion@supertransporte.gov.co";
$password = "Pru3b452023*";

require_once './vendor/autoload.php'; 

// URL del punto de conexión de Graph API
$graph_url = "https://graph.microsoft.com/v1.0/me/messages";

// Parámetros de la solicitud
$params = array(
    '$select' => 'id,subject,from,receivedDateTime',
    '$orderby' => 'receivedDateTime DESC',
    '$top' => 10
);

// Crea un token de acceso utilizando los datos de autenticación
$token_url = "https://login.microsoftonline.com/$tenant_id/oauth2/token";
$token_data = array(
    'grant_type' => 'password',
    'client_id' => $client_id,
    'client_secret' => $client_secret,
    'username' => $username,
    'password' => $password,
    'scope' => 'https://graph.microsoft.com/.default'
);
$token_options = array(
    'http' => array(
        'method' => 'POST',
        'header' => 'Content-Type: application/x-www-form-urlencoded',
        'content' => http_build_query($token_data)
    )
);
$token_context = stream_context_create($token_options);
$token_response = file_get_contents($token_url, false, $token_context);
$token_data = json_decode($token_response, true);
$access_token = $token_data['access_token'];

// Crea una solicitud HTTP utilizando el token de acceso
$request_options = array(
    'http' => array(
        'method' => 'GET',
        'header' => "Authorization: Bearer $access_token\r\n",
        'ignore_errors' => true
    )
);
$request_context = stream_context_create($request_options);
$request_url = $graph_url . '?' . http_build_query($params);
$request_response = file_get_contents($request_url, false, $request_context);
$request_data = json_decode($request_response, true);

// Si la solicitud falla, muestra un error
if (!$request_data) {
    die("No se pudo leer los correos electrónicos: " . print_r($http_response_header, true));
}

// Si hay correos electrónicos, muestra los detalles de cada uno
foreach ($request_data['value'] as $email) {
    $email_from = $email['from']['emailAddress']['name'];
    $email_subject = $email['subject'];
    $email_date = date("d F Y, H:i:s", strtotime($email['receivedDateTime']));
    
    echo "De: $email_from<br>";
    echo "Asunto: $email_subject<br>";
    echo "Fecha: $email_date<br><br>";
}

?>