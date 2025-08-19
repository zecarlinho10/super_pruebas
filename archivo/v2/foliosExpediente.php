<?php
session_start();
if (!$_SESSION['dependencia']) header ("Location: $ruta_raiz/cerrar_session.php");


$ruta_raiz = "../..";
$action = $_GET["action"];

include_once "$ruta_raiz/include/db/ConnectionHandler.php";
include_once "$ruta_raiz/class_control/ManejoErrores.php";

// Models
include_once "./Models/UnitConservation.php";

// Forms
include_once "./Forms/UnitConservationForm.php";

// Controllers
include_once "./Controllers/UnitConservationController.php";

$db = new ConnectionHandler("$ruta_raiz");
$unitConservationController = new UnitConservationController($db);

$errorOrigen = basename( $_SERVER['SCRIPT_NAME'] ).' | '.basename( __FILE__ );
$error = new ManejoErrores($db, $errorOrigen, $ruta_raiz);


switch ($action) {
    case 'createUnitConservation':

        $data = json_decode(file_get_contents('php://input'), true);
        $nameUnitConservation = $data["name"];
        $numberFolios = $data["numberFolios"];
        $numberFoldersTypeBoxes = $data["numberFoldersTypeBoxes"];
        
        $unitConservation = new UnitConservation(null, $nameUnitConservation, $numberFolios, $numberFoldersTypeBoxes);
        $formUnitConservation = new UnitConservationForm($unitConservation, $db);

        if ($formUnitConservation->isValid()){
            http_response_code(200);
            $unitConservationController->create($unitConservation);
            echo $unitConservationController->getAll(true);

        } else {
            http_response_code(400);
            $erros = $formUnitConservation->getErrorsInHTML();
            $mensajeError = $error->errorFormateado("Err-Arch-001", $erros);
            echo $mensajeError;
        }

        return; break;
    
    case 'getUnitConservations':
        echo $unitConservationController->getAll(true);
        return; break;

    default:
        # code...
        break;
}

$unitConservations = $unitConservationController->getAll();
$typeBoxes = $unitConservationController->getTypeBoxes();


// View
include_once "./Views/foliosExpedienteView.php";

?>