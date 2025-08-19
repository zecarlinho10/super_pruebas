<?php
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header('Content-Type: application/json');
header('Access-Control-Allow-Credentials: true');

/** Enciende el reporteador de errores */
//ini_set('display_errors', 1);
//error_reporting(E_ALL);

function base64UrlDecode($base64Url) 
{
    $base64 = strtr($base64Url, '-_', '+/');
    return base64_decode($base64);
}

$jsonData = file_get_contents('php://input');
$data = json_decode($jsonData, true);
// Verificar si se proporciona el campo 'idmensaje' en los datos JSON
//    if (isset($data['idmensaje'])) {
$ruta_raiz = "../../../..";

include_once("$ruta_raiz/seguridad_sql.php");
foreach ($_GET as $key => $value)  { $_GET[$key] = StringClean($value); }
foreach ($_POST as $key => $value) { $_POST[$key] = StringClean($value); };
$krd         = $_SESSION["krd"];
//include_once("$ruta_raiz/config.php");
include_once("$ruta_raiz/include/db/ConnectionHandler.php");


include_once("$ruta_raiz/class_control/anexo.php");
include_once("$ruta_raiz/class_control/anex_tipo.php");
include_once "$ruta_raiz/include/tx/Historico.php";


$nombreArchivo = '../../../../bodega/tmp/472/miarchivo1.txt';

//$authorizationHeader = $_SERVER['HTTP_AUTHORIZATION'];

$tmp1=$data['idmensaje'];
$tmp2=$data['descripcion'];
$tmp3=date('Y-m-d H:i:s');
$contenido = "\nNUEVO REGISTRO.\n" . date('Y-m-d H:i:s')."\n" .
             "_SERVER[HTTP_AUTHORIZATION]: " . $_SERVER['HTTP_AUTHORIZATION'] . "\n" . 
             "headers[Authorization]: " . $headers['Authorization'] . "\n" . 
             $_SERVER['PHP_AUTH_USER']. "\n" . 
             $_SERVER["PHP_AUTH_PW"]. "\n" . 
             $_GET['url']. "\n" . 
             $_SERVER['REQUEST_METHOD']. "\n" . 
             $data['idmensaje']. "\n" .
             $data['estado']. "\n" .
             $data['descripcion']. "\n" . 
             "insert into certificado_orfeo (idcertificado472, radicado, fecha, encontrado)
                            values ($tmp1,$tmp1,'$tmp3',1)";

// Intentar escribir en el archivo
if (file_put_contents($nombreArchivo, $contenido, FILE_APPEND | LOCK_EX) !== false) {
    echo "Contenido agregado correctamente al archivo '$nombreArchivo'.";
} else {
    echo "Hubo un error al agregar contenido al archivo.";
}

if(validarToken())
{
    require($ruta_raiz.'/config.php');
    $db = new ConnectionHandler("$ruta_raiz");
    $db->conn->SetFetchMode(ADODB_FETCH_NUM);
    $db->conn->SetFetchMode(2);

    $jsonData = file_get_contents('php://input');    
    $data = json_decode($jsonData, true);
    //if (isset($data['idmensaje'], $data['estado'], $data['descripcion'])) {
    if (isset($data['idmensaje'])) {

            $idmensaje = $data['idmensaje'];
            $estado = $data['estado'];
            $descripcion = $data['descripcion'];

            $isql = "select radi_nume_sal as RADICADO, sgd_renv_destino as DESTINO from sgd_renv_regenvio where sgd_renv_planilla = '$idmensaje'";
            $radicado=0;
            $destino="";
            $data=$db->conn->Execute($isql);
            if($data!=null && !$data->EOF){
                while($data!=null && !$data->EOF){
                    $radicado=$data->fields["RADICADO"];
                    $destino=$data->fields["DESTINO"];
                    $data->MoveNext();
                }
            }
            
                        
            if($radicado==0){
                $nombreArchivo = $ruta_raiz.'/bodega/tmp/472/errores.txt';
                $contenido = "\n" . date('Y-m-d H:i:s') . "   " . $idmensaje;
                if (file_put_contents($nombreArchivo, $contenido, FILE_APPEND | LOCK_EX) !== false) {
                    $retornar.= "Contenido agregado correctamente al archivo '$nombreArchivo'.";
                } else {
                    $retornar.= "Hubo un error al agregar contenido al archivo.";
                }

                $response = [
                    "ok" => false,
                    "msg" => "id no encontrado!",
                    "history" => [
                        "idmensaje" => $idmensaje,
                        "estado" => $estado,
                        "descripcion" => $descripcion,
                        "fecha_evento" => date("Y-m-d H:i")
                    ]
                ];
                //insert en nueva tabla
                    $fecha=date('Y-m-d H:i:s');
                    $sql = "insert into certificado_orfeo (idcertificado472, radicado, fecha, encontrado)
                            values ($idmensaje,null,'$fecha',0)";
                    $bien = $db->conn->query($sql);
                // Devolver la respuesta en formato JSON con código de error 405
                header('HTTP/1.1 405 Method Not Allowed');
                echo json_encode($response);
            }
            else{
                include_once "./obtenerTokenPruebas.php";
                if ($hash) {
                        $binaryData = base64_decode($hash);

                        /*
                        $fileName = uniqid() . '.pdf';
                        $fileName = $idmensaje . '.pdf';
                        $filePath = '../../bodega/tmp/472/' . $fileName;
                        
                        $vanError=false;
                          // Intentar escribir en el archivo
                        if (file_put_contents($filePath, $binaryData, FILE_APPEND | LOCK_EX) !== false) {
                            $retornar.=  "Contenido agregado correctamente al archivo '$fileName'.";
                        } else {
                            $retornar.=  "Hubo un error al agregar contenido al archivo. 'fileName'";
                            $vanError=true;
                        }
                        */
                        //header('Content-Type: application/json');

                        //CARGA ARCHIVO EN ORFEO
            
                        $sqlFechaHoy= $db->conn->OffsetDate(0,$db->conn->sysTimeStamp);
                        $anex       =  new Anexo($db);
                        $hist      = new Historico($db);
                        $anexTip    =  new Anex_tipo($db);
                        $radicado_rem_p=1;

                        $isql = "select radi_nume_sal as RADICADO from sgd_renv_regenvio where sgd_renv_planilla = '$idmensaje'";
                        
                        $data=$db->conn->Execute($isql);
                        while($data!=null && !$data->EOF){
                             $radicado=$data->fields["RADICADO"];  
                             $data->MoveNext();
                        }
                        //Si actualizo BD correctamente
                        
                        $auxnumero=$anex->obtenerMaximoNumeroAnexo($radicado);
                        do {
                            $auxnumero++;
                            $codigo = trim($radicado).trim(str_pad($auxnumero,5,"0",STR_PAD_LEFT));
                        }while ($anex->existeAnexo($codigo));
                        //$archivoconversion=trim("1").trim(trim($radicado)."_".trim($auxnumero).".pdf");
                        $archivoconversion=$codigo.".pdf";
                        
                        $anex_codigo=trim($codigo);
                        

                        $respUpdate="OK";
                        $resp1="OK";
                        $bien2 = false;
                        $anoR = substr($radicado,0,4);
                        $dep = intval(substr($radicado,4,3));
                        $ruta = "$ruta_raiz/bodega/".$anoR."/".$dep."/docs/".$archivoconversion;
                        $file = fopen($ruta ,"w");
                        fwrite($file, $binaryData);
                        fclose($file);
                        $tamano=filesize($ruta);

                        $retornar .= $descripcion . "... proceso exitoso";
                        $anex_desc = "Acta de envio y entrega de CEC. " . $descripcion . ": " . $destino;
                        
                        $isql1 = "insert into anexos (sgd_rem_destino, anex_radi_nume, anex_codigo, anex_tipo
                                 ,anex_tamano, anex_solo_lect, anex_creador, anex_desc, anex_numero, anex_nomb_archivo
                                 ,anex_borrado, anex_salida, sgd_dir_tipo, anex_depe_creador, sgd_tpr_codigo
                                 ,anex_fech_anex, SGD_EXP_NUMERO, MREC_CODI)
                                values ($radicado_rem_p,$radicado,'$anex_codigo',7,$tamano,'N','ADMINWEB','$anex_desc',$auxnumero
                                        ,'$archivoconversion','N','0',$radicado_rem_p,$dep,0,$sqlFechaHoy,'','0')";
                        $bien = $db->conn->query($isql1);
                        //Si actualizo BD correctamente
                        if ($bien){
                            $arrayRad[0]=$radicado;
                            $hist->insertarHistorico($arrayRad,850,1,850,1, $anex_desc,29);

                            $retornar .= "registro exitoso en BD";   

                            //$bien = $db->conn->query($isql);
                        }
                        else{
                            //echo "Error al ingresar registro en BD";
                            $retornar .= "Error al ingresar registro en BD";
                        }

                    


                    $nombreArchivo = $ruta_raiz.'/bodega/tmp/472/ok.txt';
                    $contenido = "\n" . date('Y-m-d H:i:s') . "   " . $idmensaje . "   " . $radicado;
                    if (file_put_contents($nombreArchivo, $contenido, FILE_APPEND | LOCK_EX) !== false) {
                        $retornar.= "Contenido agregado correctamente al archivo '$nombreArchivo'.";
                    } else {
                        $retornar.= "Hubo un error al agregar contenido al archivo.";
                    }
                     $response = [
                            "ok" => true,
                            "msg" => "[200] Se creó Correctamente!",
                            "history" => [
                                "idmensaje" => $idmensaje,
                                "estado" => $estado,
                                "descripcion" => $retornar,
                                "fecha_evento" => date("Y-m-d H:i")
                            ]
                        ];

                    //insert en nueva tabla
                    $fecha=date('Y-m-d H:i:s');
                    $sql = "insert into certificado_orfeo (idcertificado472, radicado, fecha, encontrado)
                            values ($idmensaje,$radicado,'$fecha',1)";
                    $bien = $db->conn->query($sql);
                        echo json_encode($response);
                        
                }
                else{
                    $nombreArchivo = $ruta_raiz.'/bodega/tmp/472/errores.txt';
                    $contenido = "\n" . date('Y-m-d H:i:s') . "   " . $idmensaje. "   NO DESCARGO IMAGEN PDF";
                    if (file_put_contents($nombreArchivo, $contenido, FILE_APPEND | LOCK_EX) !== false) {
                        $retornar.= "Contenido agregado correctamente al archivo '$nombreArchivo'.";
                    } else {
                        $retornar.= "Hubo un error al agregar contenido al archivo.";
                    }
                     $response = [
                            "ok" => true,
                            "msg" => "NO DESCARGO IMAGEN PDF!",
                            "history" => [
                                "idmensaje" => $idmensaje,
                                "estado" => $estado,
                                "descripcion" => $retornar,
                                "fecha_evento" => date("Y-m-d H:i")
                            ]
                        ];


                        echo json_encode($response);
                }
                
            }
    }else {
            // Si faltan campos requeridos, devolver una respuesta con error 400
            $response = [
                "ok" => false,
                "msg" => "[400] Faltan campos requeridos en la solicitud!",
                "history" => [
                    "idmensaje" => $idmensaje,
                    "estado" => $estado,
                    "descripcion" => $descripcion,
                    "fecha_evento" => date("Y-m-d H:i")
                ]
            ];
            
            // Devolver la respuesta en formato JSON con código de error 400
            header('HTTP/1.1 400 Bad Request');
            echo json_encode($response);
        }

}
else{
        // Si el método de solicitud no es POST, devolver una respuesta con error 405
    $response = [
        "ok" => false,
        "msg" => "tocken invalido!",
        "history" => [
            "idmensaje" => $idmensaje,
            "estado" => $estado,
            "descripcion" => $_SERVER['HTTP_AUTHORIZATION'],
            "fecha_evento" => date("Y-m-d H:i")
        ]
    ];
    
    // Devolver la respuesta en formato JSON con código de error 405
    header('HTTP/1.1 405 Method Not Allowed');
    echo json_encode($response);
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

    if (strpos($authorizationHeader, 'Bearer ') === 0) {
        $token = substr($authorizationHeader, 7); // Elimina el prefijo "Bearer "
        //echo $token;
       include_once("tocken.php");
        if ($token==getToken()) {
            return true;    
        }
        else {
            return false; //return false;
        }
    } 
    else {
        return false; //return false;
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
