<?

error_reporting(E_ALL);
ini_set('display_errors', '1');  

require_once './vendor/autoload.php'; 

define('CLIENT_ID','48f2e123-19d0-4bb2-bb7c-8dedb976d778');
define('TENANT_ID','02f338c2-5dfa-4ce9-9ed1-2e6f5524cc75');

use Office365\GraphServiceClient;
//use Office365\Auth\MessagesRequestBuilderGetRequestConfiguration;
use Office365\Outlook\Message;
use Office365\Outlook\ItemBody;
use Office365\Outlook\BodyType;
use Office365\Outlook\EmailAddress;
use Office365\Runtime\Auth\AADTokenProvider;
use Office365\Runtime\Auth\UserCredentials;

use Office365\Outlook\Events\EventMessageRequest;
use Office365\Outlook\Events\OpenShiftChangeRequest;

/*
use Office365\Outlook\Location;
use Office365\Outlook\MailboxSettings;
use Office365\Outlook\MailFolder;
use Office365\Outlook\MailSearchFolder;
use Office365\Outlook\Messages;
use Office365\Outlook\OpenShiftChangeRequest;
use Office365\Outlook\OpenShiftItem;
use Office365\Outlook\OpenShift;
use Office365\Outlook\OutlookCategory;
use Office365\Outlook\OutlookGeoCoordinates;
use Office365\Outlook\OutlookItem;
use Office365\Outlook\OutlookUser;
use Office365\Outlook\PatternedRecurrence;
use Office365\Outlook\PhysicalAddress;
use Office365\Outlook\Post;
use Office365\Outlook\ProfilePhoto;
use Office365\Outlook\Recipient;
use Office365\Outlook\RecurrencePattern;
use Office365\Outlook\RecurrenceRange;
use Office365\Outlook\ReferenceAttachment;
use Office365\Outlook\Reminder;
use Office365\Outlook\ResponseStatus;
use Office365\Outlook\SizeRange;
use Office365\Outlook\StandardTimeZoneOffset;
use Office365\Outlook\TimeConstraint;
use Office365\Outlook\TimeRange;
use Office365\Outlook\TimeZoneBase;
use Office365\Outlook\TimeZoneInformation;
use Office365\Outlook\WorkingHours;

*/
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
