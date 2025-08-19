<?php
session_start();
$ruta_raiz = "../..";
if (!$_SESSION['dependencia']) header ("Location: $ruta_raiz/cerrar_session.php");

include_once "$ruta_raiz/include/tx/Prestamo.php";
include_once "$ruta_raiz/include/db/ConnectionHandler.php";

$db = new ConnectionHandler("$ruta_raiz");
$prestamo = new Prestamo($db);
$action = $_GET["action"];

switch ($action) {
    case 'getExpedients':

        $numExpedient = trim($_GET["numExpedient"]);
        $dependencia = $_GET["dependencia"];
        $user = $_GET["user"];
        $dateInitial = $_GET["dateInitial"];
        $dateFinal = $_GET["dateFinal"];
        $date = "";
	$error=$prestamo->validarPrestamoExpediente($numExpedient);
	if($error!=''){
		echo json_encode(array('error'=>$error));
		return; break;
	}

        if (!empty($dateInitial) and !empty($dateFinal)) {
            $date = " AND a.fecha_exp between '$dateInitial' AND '$dateFinal'";
        }

        $sql = "SELECT distinct 
        a.sgd_exp_numero expediente, 
        a.nombre nombre, 
        a.SESUB serie, 
        a.depe_nomb dependencia, 
        a.usua_login usuario, 
        a.sgd_cerrado estado,
        a.fecha_exp
        from (select s.sgd_exp_numero
            ,s.sgd_sexp_parexp1 as nombre
            ,concat(se.sgd_srd_name,' - ',su.sgd_sbrd_name) AS SESUB
            ,d.depe_nomb depe_nomb
            ,u.usua_login usua_login
            ,case when s.sgd_cerrado = 1 then 'Cerrado' else 'Abierto' end sgd_cerrado
            ,s.depe_codi depe_codi 
            ,s.sgd_sexp_fech as fecha_exp
        from SGD_SEXP_SECEXPEDIENTES S 
        LEFT OUTER JOIN sgd_exp_expediente E  ON (E.sgd_exp_numero = S.sgd_exp_numero and e.sgd_exp_estado <> 2),
        dependencia d,
        usuario u,
        sgd_srd_seriesrd se,
        sgd_sbrd_subserierd su
        WHERE 	
            s.sgd_srd_codigo = se.sgd_srd_codigo and
            s.sgd_sbrd_codigo = su.sgd_sbrd_codigo and
            s.sgd_srd_codigo  = su.sgd_srd_codigo and 
            s.sgd_exp_numero not in  
            (select p.sgd_exp_numero from prestamo p where p.pres_requerimiento = '4' and p.sgd_exp_numero notnull and (p.pres_estado = '1' or p.pres_estado = '2')) and
            s.depe_codi = d.depe_codi and s.usua_doc_responsable = u.usua_doc) a 
        WHERE  
            a.sgd_exp_numero ilike '%$numExpedient%' 
            and cast(a.depe_codi as text) ilike '%$dependencia%'
            and a.usua_login ilike '%$user%' $date";


        $result = $db->conn->GetArray($sql);
        echo json_encode($result);

        return; break;

    // Solicitar expedientes
    case 'solicitarExpedientes':
        $data = json_decode(file_get_contents('php://input'), true);
        $numExpedients = $data["numberExpedients"];
        $observaciones = $data["observaciones"];
        $usualogin = $_SESSION["krd"];
        $dependencia = $_SESSION["dependencia"];

        $prestamo->solicitarExpedientes($numExpedients, $observaciones, $usualogin, $dependencia);
        
        return; break;
    default:
        # code...
        break;
}

// All dependencias
$sqlDependencias = "SELECT depe_codi as codigo, depe_nomb as nombre FROM dependencia order by nombre";
$resultDependencias = $db->conn->GetArray($sqlDependencias);

// All users
$sqlUsers = "SELECT usua_login, usua_nomb FROM usuario ORDER BY usua_nomb";
$resultUsers = $db->conn->GetArray($sqlUsers);


include_once "./Views/prestarExpedientesView.php";
