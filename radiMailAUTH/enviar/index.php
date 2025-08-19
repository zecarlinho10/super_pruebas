<?

error_reporting(E_ALL);
ini_set('display_errors', '1');  

require_once './vendor/autoload.php'; 

define('CLIENT_ID','48f2e123-19d0-4bb2-bb7c-8dedb976d778');
define('TENANT_ID','02f338c2-5dfa-4ce9-9ed1-2e6f5524cc75');


use Office365\GraphServiceClient;
use Office365\Outlook\Message;
use Office365\Outlook\ItemBody;
use Office365\Outlook\BodyType;
use Office365\Outlook\EmailAddress;
use Office365\Runtime\Auth\AADTokenProvider;
use Office365\Runtime\Auth\UserCredentials;

function acquireToken()
{
	$username = 'bentanillaunicaderadicacion@supertransporte.gov.co';
	$password = 'Pru3b452023*';

    $resource = "https://graph.microsoft.com";

    //$provider = new AADTokenProvider($tenant);
    $provider = new AADTokenProvider(TENANT_ID);
    return $provider->acquireTokenForPassword($resource, CLIENT_ID,
        new UserCredentials($username, $password));
}

//var_dump(acquireToken());

$client = new GraphServiceClient("acquireToken");
/** @var Message $message */

$message = $client->getMe()->getMessages()->createType();
$message->setSubject("Mensaje de prueba");
$message->setBody(new ItemBody(BodyType::Text,"The new cafeteria is open."));
$message->setToRecipients([new EmailAddress(null,"carlosricaurte@supertransporte.gov.co")]);
$client->getMe()->sendEmail($message,true)->executeQuery();

?>
