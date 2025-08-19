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

use Office365\Outlook\Events\EventMessageRequest;
use Office365\Outlook\Events\OpenShiftChangeRequest;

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

var_dump ($client = new GraphServiceClient("acquireToken"));

$requestConfiguration = new MessagesRequestBuilderGetRequestConfiguration();

$queryParameters = new MessagesRequestBuilderGetQueryParameters();
$queryParameters->select = ["sender","subject"];

$requestConfiguration->queryParameters = $queryParameters;


$requestResult = $client->me()->messages()->get($requestConfiguration);

var_dump($requestResult);

?>
