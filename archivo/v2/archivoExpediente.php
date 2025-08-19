<?
session_start();

$ruta_raiz = "../..";

if (!$_SESSION['dependencia']) header ("Location: $ruta_raiz/cerrar_session.php");


$action = $_GET["action"];
$numDocument = $_GET["numDocument"];
$typeDoc = $_GET["typeDoc"];
$numExpediente = $_GET["numExpediente"];

include_once "$ruta_raiz/include/db/ConnectionHandler.php";
include_once "$ruta_raiz/class_control/ManejoErrores.php";

// Forms
include_once "./Forms/FolderForm.php";
include_once "./Forms/FolderDocumentForm.php";

// Controllers
include_once "./Controllers/ArchivoExpedienteController.php";
include_once "./Controllers/UnitConservationController.php";
include_once "./Controllers/FolderController.php";

// Models
include_once "./Models/Folder.php";
include_once "./Models/UnitConservation.php";

$db = new ConnectionHandler("$ruta_raiz");
$errorOrigen = basename( $_SERVER['SCRIPT_NAME'] ).' | '.basename( __FILE__ );
$error = new ManejoErrores($db, $errorOrigen, $ruta_raiz);

include_once "$ruta_raiz/include/counterPages.php";
include_once "$ruta_raiz/include/countTotalFolios.php";


$archivoExpedienteController = new ArchivoExpedienteController($db, $ruta_raiz);
$unitConservationController = new UnitConservationController($db);
$folderController = new FolderController($db, $ruta_raiz);


switch ($action) {
    case 'getDocuments':
        $docs = $archivoExpedienteController->getDocumentsOfExpedient($numExpediente, true);
        echo $docs;
        return; break;

    case 'getUnitConversations':
        $unitsConservation = $unitConservationController->getAll(true);
        echo $unitsConservation;
        return; break;

    case 'getDataCurrentFolder':
        $numExpedient = $_GET["numExpedient"];
        $data = $folderController->getDataLastFolder($numExpedient, true);
        echo $data;
        return; break;

    case 'createFolderFirstTime':
        $data = json_decode(file_get_contents('php://input'), true);
        $idExpedient = $_GET["numExpedient"];
        $code = $data["code"];
        $unitConservationId = $data["unitConservationId"];
        
        $folder = new Folder(null, $code, $idExpedient, null, null, $unitConservationId, null);
        $folderForm = new FolderForm($folder, $db);

        if ($folderForm->isValid()){
            http_response_code(200);
            $idFolder = $folderController->createFolder($folder);
            $dataResponse = $folderController->getFolder($idFolder);
            echo json_encode($dataResponse);

        } else {
            http_response_code(400);
            $erros = $folderForm->getErrorsInHTML();
            $mensajeError = $error->errorFormateado("Err-Arch-001", $erros);
            echo $mensajeError;
        }

        return; break;

    case 'createFolderAndIncludeDocs':
        $data = json_decode(file_get_contents('php://input'), true);
        $idExpedient = $_GET["numExpedient"];
        $code = $data["code"];
        $unitConservationId = $data["unitConservationId"];
        $documents = $data["documents"];

        $folder = new Folder(null, $code, $idExpedient, null, null, $unitConservationId, null);
        $folderForm = new FolderForm($folder, $db);

        if ($folderForm->isValid()){
            http_response_code(200);

            // Crear carpeta nueva
            $idFolder = $folderController->createFolder($folder);

            // Validar documentos que se van a incluir en la carpeta
            $folderDocumentForm = new FolderDocumentForm($db, $ruta_raiz);
            $folderDocumentForm->validateIncludeDocumentsIntoFolder($idFolder, $documents);

            if ($folderDocumentForm->isValid()){
                $folderController->includeDocs($idFolder, $folderDocumentForm->getAllowedDocuments());
            }

            $dataResponse = [
                "currentFolder" => $folderController->getFolder($idFolder),
                "documentsSuccess" => $folderDocumentForm->getAllowedDocuments(),
                "documentsFail" => $folderDocumentForm->getNotAllowedDocuments()
            ];

            echo json_encode($dataResponse);

        } else {
            http_response_code(400);
            $erros = $folderForm->getErrorsInHTML();
            $mensajeError = $error->errorFormateado("Err-Arch-001", $erros);
            echo $mensajeError;
        }

        return; break;

    case 'includeDocs':
        $data = json_decode(file_get_contents('php://input'), true);
        $idCarpeta = $_GET["idFolder"];

        $folderDocumentForm = new FolderDocumentForm($db, $ruta_raiz);
        $folderDocumentForm->validateIncludeDocumentsIntoFolder($idCarpeta, $data);

        if ($folderDocumentForm->isValid()){
            http_response_code(200);
            $folderController->includeDocs($idCarpeta, $folderDocumentForm->getAllowedDocuments());

            $dataResponse = [
                "currentFolder" => $folderController->getFolder($idCarpeta),
                "documentsSuccess" => $folderDocumentForm->getAllowedDocuments(),
                "documentsFail" => $folderDocumentForm->getNotAllowedDocuments()
            ];
            echo json_encode($dataResponse);

        } else {
            http_response_code(400);
        }

        return; break;

    default:
        # code...
        break;
}

$documents = $archivoExpedienteController->getDocumentsOfExpedient($numExpediente);


include_once "./Views/archivoExpedienteView.php";