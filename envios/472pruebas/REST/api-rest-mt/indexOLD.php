<?php
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header('Content-Type: application/json');
header('Access-Control-Allow-Credentials: true');

/** Enciende el reporteador de errores */
ini_set('display_errors', 1);
error_reporting(E_ALL);

function base64UrlDecode($base64Url) 
{
    $base64 = strtr($base64Url, '-_', '+/');
    return base64_decode($base64);
}

$jsonData = file_get_contents('php://input');
$data = json_decode($jsonData, true);
// Verificar si se proporciona el campo 'idmensaje' en los datos JSON
//    if (isset($data['idmensaje'])) {

$nombreArchivo = '../../../../bodega/tmp/472/miarchivo1.txt';

//$authorizationHeader = $_SERVER['HTTP_AUTHORIZATION'];

$contenido = "\nNUEVO REGISTRO.\n" . date('Y-m-d H:i:s')."\n" .
             "_SERVER[HTTP_AUTHORIZATION]: " . $_SERVER['HTTP_AUTHORIZATION'] . "\n" . 
             "headers[Authorization]: " . $headers['Authorization'] . "\n" . 
             $_SERVER['PHP_AUTH_USER']. "\n" . 
             $_SERVER["PHP_AUTH_PW"]. "\n" . 
             $_GET['url']. "\n" . 
             $_SERVER['REQUEST_METHOD']. "\n" . 
             $data['idmensaje']. "\n" .
             $data['estado']. "\n" .
             $data['descripcion']. "\n";

// Intentar escribir en el archivo
if (file_put_contents($nombreArchivo, $contenido, FILE_APPEND | LOCK_EX) !== false) {
    echo "Contenido agregado correctamente al archivo '$nombreArchivo'.";
} else {
    echo "Hubo un error al agregar contenido al archivo.";
}

if(validarToken() || validarAuth())
{
    /** Verifica si existe una URL via petición GET */
    if (isset($_GET['url'])) {
        /// Asigna el valor de la URL de la petición
        $url = $_GET['url'];
        $response = '';

        /** Se lee el metodo solicitado [GET, POST, PUT, DELETE] */
        switch ($_SERVER['REQUEST_METHOD']) {
            case 'GET':{
                require_once 'models/soap.php';
                getBasse();
            }
            case 'POST':{
                /// Obtiene el valor de DATA, en donde estan los campos y valores a usar
                //$data = $_POST['data'];
                $data = json_decode(file_get_contents("php://input"), true);
                /// Convierte lo obtenido en DATA a un JSON y verifica que no tenga errores, si tiene errores responde 400
                switch ($url) {

                    case 'consulta':{
                        /// Solicita el controlador correspondiente y el metodo
                        require_once 'controllers/bas_documento_controller.php';
                        $controller = new bas_documentoController();
                        $response = $controller->consulta($data);                                  
                        /// Responde con un codigo 200 en caso de que la peticion sea correcta                        
                        set_http_response_code(200);
                        break;
                    }
                    case 'generar':{
                        /// Solicita el controlador correspondiente y el metodo
                        require_once 'controllers/bas_documento_controller.php';
                        $controller = new bas_documentoController();
                        $response = $controller->generar($data);                                  
                        /// Responde con un codigo 200 en caso de que la peticion sea correcta
                        set_http_response_code(200);
                        break;
                    }

                    default:{
                        break;
                    }
                }
                break;
            }

            default:{
                break;
            }
        }
           echo json_encode($response);
    }
}
else{
    set_http_response_code(401);
}
    

function validarAuth(){
    if (!isset($_SERVER['PHP_AUTH_USER'])) {
        return true;
    } 
    else {
        if(isset($_SERVER['PHP_AUTH_USER'])=='root' && ($_SERVER["PHP_AUTH_PW"]=='1234'))
        {
            return true;
        }
        else{
            return false;
        }   
    }
}


function validarToken()
{
    $headers = apache_request_headers();
    $authorizationHeader = isset($_SERVER['HTTP_AUTHORIZATION']) ? $_SERVER['HTTP_AUTHORIZATION'] : $headers['Authorization'];

    return true;
    if (strpos($authorizationHeader, 'Bearer ') === 0) {
        $token = substr($authorizationHeader, 7); // Elimina el prefijo "Bearer "
        
        $tokenParts = explode(".", $token);

        if (count($tokenParts) === 3) {
            $header = json_decode(base64UrlDecode($tokenParts[0]), true);
            $payload = json_decode(base64UrlDecode($tokenParts[1]), true);
            $signature = base64UrlDecode($tokenParts[2]);

            $key = 'tu_clave_secreta'; // Reemplaza con tu clave secreta

            // Verificar la firma
            $expectedSignature = hash_hmac('sha256', $tokenParts[0] . "." . $tokenParts[1], $key, true);

            if (timingSafeCompare($signature, $expectedSignature)) {
                // Verificar la fecha de expiración
                if ($payload['exp'] >= time()) {
                   return true;
                } else {
                    return true; //return false;
                }
            } 
            else {
                return true; //return false;
            }
        } else {
            return true; //return false;
        }
    } 
    else {
        return true; //return false;
    }
}



function timingSafeCompare($a, $b) {
    if (strlen($a) !== strlen($b)) {
        return false;
    }

    $result = 0;

    for ($i = 0; $i < strlen($a); $i++) {
        $result |= ord($a[$i]) ^ ord($b[$i]);
    }

    return $result === 0;
}


function set_http_response_code($code) {
    $text = '';
    switch ($code) {
        case 100: $text = 'Continue'; break;
        case 101: $text = 'Switching Protocols'; break;
        case 200: $text = 'OK'; break;
        case 201: $text = 'Created'; break;
        case 202: $text = 'Accepted'; break;
        case 203: $text = 'Non-Authoritative Information'; break;
        case 204: $text = 'No Content'; break;
        case 205: $text = 'Reset Content'; break;
        case 206: $text = 'Partial Content'; break;
        case 300: $text = 'Multiple Choices'; break;
        case 301: $text = 'Moved Permanently'; break;
        case 302: $text = 'Found'; break;
        case 303: $text = 'See Other'; break;
        case 304: $text = 'Not Modified'; break;
        case 305: $text = 'Use Proxy'; break;
        case 307: $text = 'Temporary Redirect'; break;
        case 400: $text = 'Bad Request'; break;
        case 401: $text = 'Unauthorized'; break;
        case 402: $text = 'Payment Required'; break;
        case 403: $text = 'Forbidden'; break;
        case 404: $text = 'Not Found'; break;
        case 405: $text = 'Method Not Allowed'; break;
        case 406: $text = 'Not Acceptable'; break;
        case 407: $text = 'Proxy Authentication Required'; break;
        case 408: $text = 'Request Time-out'; break;
        case 409: $text = 'Conflict'; break;
        case 410: $text = 'Gone'; break;
        case 411: $text = 'Length Required'; break;
        case 412: $text = 'Precondition Failed'; break;
        case 413: $text = 'Request Entity Too Large'; break;
        case 414: $text = 'Request-URI Too Large'; break;
        case 415: $text = 'Unsupported Media Type'; break;
        case 416: $text = 'Requested range not satisfiable'; break;
        case 417: $text = 'Expectation Failed'; break;
        case 500: $text = 'Internal Server Error'; break;
        case 501: $text = 'Not Implemented'; break;
        case 502: $text = 'Bad Gateway'; break;
        case 503: $text = 'Service Unavailable'; break;
        case 504: $text = 'Gateway Time-out'; break;
        case 505: $text = 'HTTP Version not supported'; break;
        default:
            exit('Unknown http status code "' . htmlentities($code) . '"');
            break;
    }

    $protocol = (isset($_SERVER['SERVER_PROTOCOL']) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.0');
    header($protocol . ' ' . $code . ' ' . $text);
}
