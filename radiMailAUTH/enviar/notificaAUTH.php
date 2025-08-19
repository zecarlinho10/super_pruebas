<?

//error_reporting(E_ALL);
//ini_set('display_errors', '1');  

require_once __DIR__ . '/vendor/autoload.php'; 


use Office365\GraphServiceClient;
use Office365\Outlook\Message;
use Office365\Outlook\ItemBody;
use Office365\Outlook\BodyType;
use Office365\Outlook\EmailAddress;
use Office365\Runtime\Auth\AADTokenProvider;
use Office365\Runtime\Auth\UserCredentials;

function acquireToken()
{
	//$username = 'vur@supertransporte.gov.co';
    //$password = 'V3nt4nill4R4d2022*';
    $username = 'rao@supertransporte.gov.co';
    $password = 'Bogot42024**';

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
$message->setSubject($asuntoMailRadicado);
$message->setBody(new ItemBody(BodyType::Text,$cuerpo));
$emailAdress = array();
$cEm=0;
foreach ($conCopia as $mail) {
    $emailAdress[$cEm]=new EmailAddress(null,$mail);
    $cEm=$cEm+1;
    echo "<br>:email destino:" . $mail;
    if($cEm>=5) break;
}

$message->setToRecipients($emailAdress);

$client->getMe()->sendEmail($message,true)->executeQuery();

?>
