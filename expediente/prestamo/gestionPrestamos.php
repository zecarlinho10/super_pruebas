<?
session_start();
$ruta_raiz = "../..";
if (!$_SESSION['dependencia']) header ("Location: $ruta_raiz/cerrar_session.php");

include_once "$ruta_raiz/include/db/ConnectionHandler.php";
include_once "$ruta_raiz/include/tx/Prestamo.php";

$db = new ConnectionHandler("$ruta_raiz");
$prestamo = new Prestamo($db);
$action = $_GET["action"];


switch ($action) {
    case 'getExpedientsSolicitados':
        
        return; break;
    
    case 'cancelRequest':
        $numExpediente = $_GET["numExpediente"];
        $usualogin = $_SESSION["krd"];
        $prestamo->cancelarSolicitudExpediente($numExpediente, $usualogin);
        return; break;
    
    default:
        # code...
        break;
}

$sql = "SELECT p.sgd_exp_numero as sgd_num_expediente, p.usua_login_actu as usua_login, p.depe_codi as dependencia, p.pres_fech_pedi as sgd_fecha_solicitud, 
p.pres_obser_solicitante as observaciones, 'SOLICITADO' as estado 
from prestamo p where p.pres_estado = '1' and p.sgd_exp_numero notnull and p.pres_requerimiento = '4'";

$expedients = $db->conn->GetArray($sql);

include_once "./Views/gestionPrestamosView.php";