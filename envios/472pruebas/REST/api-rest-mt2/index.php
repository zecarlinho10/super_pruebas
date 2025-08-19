<?php

session_start();
ob_start();

error_reporting(E_ALL);
ini_set('display_errors', '1');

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

//if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//if(validarToken() || validarAuth()){
if(validarToken()){
    //if ($_SERVER['CONTENT_TYPE'] === 'application/json') {
    require($ruta_raiz.'/config.php');
    $db = new ConnectionHandler("$ruta_raiz");
    $db->conn->SetFetchMode(ADODB_FETCH_NUM);
    $db->conn->SetFetchMode(2);
    //$db->conn->debug=true; 
        $jsonData = file_get_contents('php://input');
        
        $data = json_decode($jsonData, true);
        
        //if (isset($data['idmensaje'], $data['estado'], $data['descripcion'])) {
        if (isset($data['idmensaje']) {

            $idmensaje = $data['idmensaje'];
            $estado = $data['estado'];
            $descripcion = $data['descripcion'];

            //INICIO LOG
            $nombreArchivo = $ruta_raiz.'/bodega/tmp/472/miarchivo1.txt';

        //$authorizationHeader = $_SERVER['HTTP_AUTHORIZATION'];

            $contenido = "\nNUEVO REGISTRO.\n" . date('Y-m-d H:i:s')."\n" .
             //"_SERVER[HTTP_AUTHORIZATION]: " . $_SERVER['HTTP_AUTHORIZATION'] . "\n" . 
             //"headers[Authorization]: " . $headers['Authorization'] . "\n" . 
             //$_SERVER['PHP_AUTH_USER']. "\n" . 
             //$_SERVER["PHP_AUTH_PW"]. "\n" . 
             //$_GET['url']. "\n" . 
             $_SERVER['REQUEST_METHOD']. "\n" . 
             $data['idmensaje']. "\n" .
             $data['estado']. "\n" .
             $data['descripcion']. "\n";
             $retornar="";
             // Intentar escribir en el archivo
            if (file_put_contents($nombreArchivo, $contenido, FILE_APPEND | LOCK_EX) !== false) {
                $retornar.= "Contenido agregado correctamente al archivo '$nombreArchivo'.";
            } else {
                $retornar.= "Hubo un error al agregar contenido al archivo.";
            }

             //FIN DE LOG
            $isql = "select radi_nume_sal as RADICADO from sgd_renv_regenvio where sgd_renv_planilla = '$idmensaje'";
            $radicado=0;
            $data=$db->conn->Execute($isql);
            if($data!=null && !$data->EOF){
                while($data!=null && !$data->EOF){
                    $radicado=$data->fields["RADICADO"];  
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
                        $radicado=0;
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

                        $isql1 = "insert into anexos (sgd_rem_destino, anex_radi_nume, anex_codigo, anex_tipo
                                 ,anex_tamano, anex_solo_lect, anex_creador, anex_desc, anex_numero, anex_nomb_archivo
                                 ,anex_borrado, anex_salida, sgd_dir_tipo, anex_depe_creador, sgd_tpr_codigo
                                 ,anex_fech_anex, SGD_EXP_NUMERO, MREC_CODI)
                                values ($radicado_rem_p,$radicado,'$anex_codigo',7,$tamano,'N','ADMINWEB','$descripcion',$auxnumero
                                        ,'$archivoconversion','N','0',$radicado_rem_p,$dep,0,$sqlFechaHoy,'','0')";
                        $bien = $db->conn->query($isql1);
                        //Si actualizo BD correctamente
                        if ($bien){
                            

                            $retornar .= "registro exitoso en BD";   

                            //$bien = $db->conn->query($isql);
                        }
                        else{
                            //echo "Error al ingresar registro en BD";
                            $retornar .= "Error al ingresar registro en BD";
                        }

                    $nombreArchivo = $ruta_raiz.'/bodega/tmp/472/ok.txt';
                    $contenido = "\n" . date('Y-m-d H:i:s') . "   " . $idmensaje;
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

           
        } else {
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
    /*    
    } else {
        // Si el tipo de contenido no es JSON, devolver una respuesta con error 400
        $response = [
            "ok" => false,
            "msg" => "[400] Tipo de contenido no válido. Se requiere application/json!",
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
    }*/
} else {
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

        /*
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
        */
        }
        else {
            return false; //return false;
        }
    } 
    else {
        return false; //return false;
    }
}
