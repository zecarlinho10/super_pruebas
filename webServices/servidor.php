<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
/**********************************************************************************
Diseno de un Web Service que permita la interconexion de aplicaciones con Orfeo
**********************************************************************************/

//header('Access-Control-Allow-Origin: *');
//header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
//header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE,PATCH, OPTIONS');
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: *,X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method, SOAPAction");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Access-Control-Allow-Credentials:true");
header("Allow: GET, POST, OPTIONS, PUT, DELETE");
$method = $_SERVER['REQUEST_METHOD'];

/**
 * @author German Mahecha
 * @author William Duarte (modificacion del archivo original y adicion de funcionalidad)
 * @author Donaldo Jinete Forero
 * @author JAIRO LOSADA, YENY BETANCUR     Adaptacion php7.
 */

//Llamado a la clase nusoap

$ruta_raiz = "..";
define('RUTA_RAIZ', '../');

require_once $ruta_raiz . "/include/nusoap/nusoap.php";
include_once $ruta_raiz . "/config.php";
include_once $ruta_raiz . "/include/db/ConnectionHandler.php";
//require_once $ruta_raiz."/include/fpdf/fpdf.php";

//Asignacion del namespace
$ns = "webServices/nusoap";
$ns = "urn:nusoap";

//Creacion del objeto soap_server
$server = new soap_server();

$server->configureWSDL('Sistema de Gestion Documental Orfeo-Internas', $ns);

$server->wsdl->addComplexType(
    'response',
    'complexType',
    'array',
    'all',
    '',
    array(
         'status' => array('name' => 'status','type' => 'xsd:int'),
         'result' => array('name' => 'result','type' => 'xsd:string'))
);
/*********************************************************************************
Se registran los servicios que se van a ofrecer, el metodo register tiene los sigientes parametros
**********************************************************************************/

//Servicio de autenticacion que se realiza por los headers..

$server->register(
    'autenticar',                    //nombre del servicio
    array('session_key' => 'xsd:string'),                 //numero de radicado),//entradas
    array('return' => 'xsd:string'),                   // salidas
    $ns,                                           //Elemento namespace para el metodo
    $ns . '#autenticar',                         //Soapaction para el metodo
    'rpc',                                       //Estilo
    'encoded',
    'Autenticacion'
);




/******************************************************************************
 Servicios  que se ofrecen
******************************************************************************/



function autenticar()
{
    if (isset($_SERVER['PHP_AUTH_USER']) && isset($_SERVER['PHP_AUTH_PW'])) {
        $usuario = $_SERVER['PHP_AUTH_USER'];
        $contrasena = $_SERVER['PHP_AUTH_PW'];

        // Aquí validas usuario y contraseña
        if ($usuario === 'DYNAMICS' && $contrasena === 'TU_CONTRASENA') {
            // Autenticación exitosa
            return "Ok";
        } else {
            // Autenticación fallida
            header('HTTP/1.1 401 Unauthorized');
            echo 'Credenciales incorrectas';
            return "Paila";
            exit;
        }
    } else {
        // No se enviaron credenciales
        return "No pasaron las variables";
        header('WWW-Authenticate: Basic realm="Mi Servicio"');
        header('HTTP/1.0 401 Unauthorized');
        echo 'Autenticación requerida';
        exit;
    }
/*
    session_start();
    //return session_id();
    global $ruta_raiz,$keyWS;
  //global $server;
    global $server;
    $valid = false;
    $requestHeaders = $server->requestHeader;
    if ($_SERVER["PHP_AUTH_USER"] && $_SERVER["PHP_AUTH_PW"]) {
        $usuario  = $_SERVER["PHP_AUTH_USER"];
        $password = $_SERVER["PHP_AUTH_PW"];
        return "Usuario:" . $usuario . " - password:" . $password;
        $db = new ConnectionHandler($ruta_raiz);
        include_once("../include/tx/roles.php");
        $roles = new Roles($db);
        $resAutentica = $roles->retornarUsuarios($usuario, $password);

        if ($resAutentica == 1) {
            session_start();
            return session_id();
        } else {
            return 0;
        }
    } else {
        return 0;
    }

    if (!isset($_SESSION['user'])) {
            $valid = verifyUser();
        if ($valid) {
                $_SESSION['user'] = $_SERVER['PHP_AUTH_USER'];
        }
    }

    if ($valid || isset($_SESSION['user'])) {                                 //user verified or previously veirified.
            $server->responseHeaders = '<SessionToken>' . session_id() . '</SessionToken>';
            $radi["radi_nume_radi"] = "Oks .... " . $_SESSION['user'];
    } else {
            return new soap_fault(401, '', 'User is not verified!');
    }
  //return $salida;
    return $radi;
*/
}



@$server->service(file_get_contents("php://input"));
