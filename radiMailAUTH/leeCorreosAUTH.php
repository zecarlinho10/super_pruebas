<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . "/lib/vendor/autoload.php";
require_once __DIR__ . "/lib/config.php";


use Microsoft\Graph\Graph;
use Microsoft\Graph\Model;
use Microsoft\Graph\Exception\ClientException;

$graph = new Graph();
$myAccessToken = getAccessToken();
$graph->setAccessToken($myAccessToken);

$orderBy = 'sentDateTime asc';

$messages = $graph->createRequest('GET','/users/d5ee96dc-d696-4f3e-9fd5-8a2f2c910b91/mailfolders/inbox/messages?$orderby=' . urlencode($orderBy))->setReturnType(Model\Message::class)->execute();

$archivos = array();
$conCopia = array();
foreach ($messages as $message){

	$subject = $message->getSubject();
	$body = $message->getBody()->getContent();
	// Obtener el remitente del mensaje
	$from = $message->getFrom();

	$messageId = $message->getId();
	$mensajeActual = $message;
	echo "<br>messageId:" . $messageId;

// Obtener la dirección de correo electrónico del remitente
	$remitente = $from->getEmailAddress()->getAddress();
	$toRecipients = $message->getToRecipients();
	$ccRecipients = $message->getCcRecipients();
	$bccRecipients = $message->getBccRecipients();
	
	echo "<br> remitente: " .  $remitente;

	foreach ($messages as $message){
	    $message1 = $graph->createRequest('GET', '/users/d5ee96dc-d696-4f3e-9fd5-8a2f2c910b91/messages/' . $message->getId(). '/attachments')
	                ->setReturnType(Model\Attachment::class)
	                ->execute();

	    $c=0;
	    foreach ($message1 as $attachment) {
	        echo "<br>entra";
	        $contenido = $graph->createRequest('GET', '/users/d5ee96dc-d696-4f3e-9fd5-8a2f2c910b91/messages/' . $message->getId() . '/attachments/' . $attachment->getId() . '/$value')->execute();

	        $contentString = $contenido->getRawBody();

		    // Verificar si el contenido del anexo se ha descargado correctamente
	        if ($contentString) {
	            $archivos[$c]["contenido"]=$contentString;
    			$archivos[$c]["extension"]=pathinfo($attachment->getName(), PATHINFO_EXTENSION);
	        } else {
	            echo 'Error al descargar el anexo.';
	        }
	    }
	}
	$conCopia[0]=$remitente;
	$cc=1;
	//echo "toRecipients: "; var_dump($toRecipients);
	foreach ($toRecipients as $recipient) {
	    //echo "<br>   recipient:"; var_dump($recipient);
	    foreach ($recipient as $correo) {
		    if(strtolower($correo["address"]) <> "ventanillaunicaderadicacion@supertransporte.gov.co" && strtolower($correo["address"]) <> "vur@supertransporte.gov.co"){
                    $conCopia[$cc]=$correo["address"];
		    		$cc=$cc+1;
            }
		}
	}

	foreach ($ccRecipients as $recipient) {
	    //echo "<br>   recipient:"; var_dump($recipient);
	    foreach ($recipient as $correo) {
		    if(strtolower($correo["address"]) <> "ventanillaunicaderadicacion@supertransporte.gov.co" && strtolower($correo["address"]) <> "vur@supertransporte.gov.co"){
                    $conCopia[$cc]=$correo["address"];
		    		$cc=$cc+1;
            }	    
		}
	}

	foreach ($bccRecipients as $recipient) {
	    foreach ($recipient as $correo) {
		    if(strtolower($correo["address"]) <> "ventanillaunicaderadicacion@supertransporte.gov.co" && strtolower($correo["address"]) <> "vur@supertransporte.gov.co"){
                    $conCopia[$cc]=$correo["address"];
		    		$cc=$cc+1;
            }
		}
	}

	$content = "From: " . $remitente . "\n";
	$content .= "To: " . "ventanillaunicaderadicacion@supertransporte.gov.co" . "\n";
	$content .= "Subject: " . $subject . "\n";
	$content .= $body;

	break;
}

function getAccessToken()
{
 $tenantId = TENANT_ID;
 $guzzle = new \GuzzleHttp\Client();
 $url = 'https://login.microsoftonline.com/' . $tenantId .'/oauth2/v2.0/token';
 $token = json_decode($guzzle->post($url,[
	 'form_params' => [
		 'client_id' => CLIENT_ID,
		 'client_secret' => CLIENT_SECRET,
		 'scope' => 'https://graph.microsoft.com/.default',
		 'grant_type' => 'client_credentials',
		],
	])->getBody()->getContents());
 $accessToken = $token->access_token;
 
 return $accessToken;

}



