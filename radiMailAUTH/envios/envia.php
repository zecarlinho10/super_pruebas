<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . "/config.php";

use Microsoft\Graph\Graph;
use Microsoft\Graph\OAuth2\AuthenticationContext;
use Microsoft\Graph\OAuth2\TokenRequest;
use Microsoft\Graph\Model\EmailAddress;
use Microsoft\Graph\Model\Message;
use Microsoft\Graph\Model\Recipient;

// Configura las credenciales de autenticación
$clientId = CLIENT_ID;
$clientSecret = CLIENT_SECRET;
$tenantId = TENANT_ID;
$redirectUri = 'https://outlook.office365.com/.default';

// Crea un objeto AuthenticationContext para autenticar con la API de Microsoft Graph
$authContext = new AuthenticationContext($clientId, $tenantId);

// Crea un objeto TokenRequest para solicitar un token de acceso
$tokenRequest = new TokenRequest($clientId, $clientSecret, $redirectUri, 'https://graph.microsoft.com/.default');

// Obtiene un token de acceso válido utilizando las credenciales de tu aplicación
$accessToken = $authContext->acquireTokenForClient('https://graph.microsoft.com/.default')->getToken();

// Crea un objeto Graph utilizando el token de acceso
$graph = new Graph();
$graph->setAccessToken($accessToken);

// Crea un objeto EmailAddress para el remitente
$from = new EmailAddress();
$from->setAddress('vur@supertransporte.gov.co');
$from->setName('VUR');

// Crea un objeto EmailAddress para el destinatario
$to = new EmailAddress();
$to->setAddress('carlinhoricaurte@hotmail.com');

// Crea un objeto Recipient para el destinatario
$recipient = new Recipient();
$recipient->setEmailAddress($to);

// Crea un objeto Message con los detalles del correo electrónico
$message = new Message();
$message->setSubject('ASUNTO_DEL_CORREO');
$message->setBody([
    'contentType' => 'HTML',
    'content' => 'CUERPO_DEL_CORREO'
]);
$message->setToRecipients([$recipient]);
$message->setFrom($from);

// Envía el correo electrónico utilizando el objeto Graph
$result = $graph->createRequest("POST", "/me/sendMail")
    ->attachBody($message)
    ->execute();

// Imprime la respuesta del servidor
print_r($result);