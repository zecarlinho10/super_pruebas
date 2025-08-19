<?php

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
error_reporting(E_ALL);
ini_set('display_errors','1');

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

//Servicio de transferir archivo

/**  Servicio qeuda funcionando solo internamente.  ara cambiar una imagen se usara cambiarImagenRad.
$server->register('UploadFile',                                      //nombre del servicio
    array('bytes' => 'xsd:base64Binary', 'filename' => 'xsd:string', 'key'  => 'xsd:string'),//entradas
    array('return' => 'xsd:string'),                                 // salidas
    $ns,                                                             //Elemento namespace para el metodo
    $ns . '#UploadFile',                                             //Soapaction para el metodo
    'rpc',                                                           //Estilo
    'encoded',
    'Upload a File'
);
*/
$server->register(
    'crearAnexo',                                 //nombre del servicio
    array('radiNume' => 'xsd:string',                                   //numero de radicado
     'file' => 'xsd:base64Binary',                                      //archivo en base 64
     'filename' => 'xsd:string',                                        //nombre original del archivo
     'usua_login' => 'xsd:string',                                         //correo electronico
     'descripcion' => 'xsd:string',                                       //descripcion del anexo
     'key'  => 'xsd:string',                                                //Clave del servicio
     ),                                                             //fin parametros del servicio
    array('anexo' => 'tns:response'),                                   //retorno del servicio
    $ns                                                             //Elemento namespace para el metod
);

$server->register(
    'documentoAnexo',                                 //nombre del servicio
    array(	'idUsuario' => 'xsd:string',
    		'fechaAnexo' => 'xsd:string',
		'tipoAnexo' => 'xsd:string',
	    	'idRadicado' => 'xsd:string',                                   //numero de radicado
     		'archivo' => 'xsd:base64Binary',                                      //archivo en base 64
     		'nombreArchivo' => 'xsd:string',                                        //nombre original del archivo
     		'tipoArchivo' => 'xsd:string',                                        //nombre original del archivo
     ),                                                             //fin parametros del servicio
    array('anexo' => 'tns:response'),                                   //retorno del servicio
    $ns                                                             //Elemento namespace para el metod
);

$server->register(
    'insertarTRD',                  //nombre del servicio
    array('codigoSerie' => 'xsd:string',                  //numero de radicado                    //archivo en base 64
     'codigoSubserie' => 'xsd:string',                    //nombre original del archivo
     'tipoDocumental' => 'xsd:string',                         //correo electronico
     'radicado' => 'xsd:string',                    //descripcion del anexo
     'usuario' => 'xsd:string',
     'key'  => 'xsd:string',                        //Clave del servicio
     ),                               //fin parametros del servicio
    array('return' => 'xsd:string'),                  //retorno del servicio
    $ns                                         //Elemento namespace para el metod
);

$server->register(
    'consultarEstadoRad',                  //nombre del servicio
    array('radicado' => 'xsd:string',                    //Numero del radicado
          'key'  => 'xsd:string',                        //Clave del servicio
     ),                               //fin parametros del servicio
    array('return' => 'xsd:string'),                  //retorno del servicio
    $ns                                         //Elemento namespace para el metod
);

//Servicio para crear un expediente
$server->register(
    'crearExpediente',                    //nombre del servicio
    array('nurad' => 'xsd:string',                          //numero de radicado
     'usuaDocResponsable' => 'xsd:string',          //Documento usuario que crea y sera el responsable del expediente
     'anoExp' => 'xsd:string',                                  //ano del expediente
     'fechaExp' => 'xsd:string',                                //fecha expediente
     'codiSRD' => 'xsd:string',                                       //Serie del Expediendte
     'codiSBRD' => 'xsd:string',                                  //Subserie del expediente
     'key'  => 'xsd:string',                                        //Clave del servicio
     'parametro1' => 'xsd:string',                // Parametro del expediente 1
     'parametro2' => 'xsd:string',                // Parametro del expediente 2
     'parametro3' => 'xsd:string',                // Parametro del expediente 3
     'parametro4' => 'xsd:string',                // Parametro del expediente 4
     'parametro5' => 'xsd:string',                // Parametro del expediente 5
     ),                                                             //entradas
    array('return' => 'xsd:string'),                                // salidas
    $ns                                                             //Elemento namespace para el metod
);

//Servicio que permite obtener el proximo numero de expediente a crear, segun año, dependencia, serie y subserie
$server->register(
    'proximoExpediente',           //nombre del servicio
    array('anoExp' => 'xsd:string',             //ano del expediente
     'codiSRD' => 'xsd:string',                   //Serie del Expediendte
     'codiSBRD' => 'xsd:string',                  //Subserie del expediente
     'dependencia' => 'xsd:string',               //Dependencia
     'key'  => 'xsd:string',                    //Clave del servicio
     ),                                    //entradas
    array('return' => 'xsd:string'),       // salidas
    $ns                                         //Elemento namespace para el metod
);

//Servicio que entrega todos los usuarios de Orfeo
/*$server->register('darUsuario',
    array('key'=> 'xsd:string'), //Clave del servicio
    array('return'=>'tns:Matriz'),
    $ns
);*/

// Servicio que realiza una radicacion en Orfeo
$server->register(
    'radicarDocumento',
    array(
        'file' => 'xsd:base64Binary',                                       //archivo en base 64
        'fileName' => 'xsd:string',
        'usuario_login' => 'xsd:string',
        'dest_cc_documento' => 'xsd:string',
        'dest_nombre' => 'xsd:string',
        'dest_prim_apel' => 'xsd:string',
        'dest_seg_apel' => 'xsd:string',
        'dest_telefono' => 'xsd:string',
        'dest_direccion' => 'xsd:string',
        'dest_mail' => 'xsd:string',
        'dest_dignatario' => 'xsd:string',
        'dest_idcont' => 'xsd:string',
        'dest_idpais' => 'xsd:string',
        'dest_codep' => 'xsd:string',
        'dest_muni' => 'xsd:string',
        'asu' => 'xsd:string',
        'med' => 'xsd:string',
        'ane' => 'xsd:string',
        'coddepe' => 'xsd:string',
        'tpRadicado' => 'xsd:string',
        'cuentai' => 'xsd:string',
        'usuaDocActu' => 'xsd:string',
        'tip_rem' => 'xsd:string',
        'tipoDocumental' => 'xsd:string',
        'tipoIdentificacion' => 'xsd:string',
        'carp_codi' => 'xsd:string',
        'carp_per' => 'xsd:string',
        'radicadopadre' => 'xsd:string',
        'key'   => 'xsd:string',
        'formulario' => 'xsd:string',
        'camposAdicionales' => 'xsd:string',
    ),
    array(
        'return' => 'tns:response'
    ),
    $ns,
    $ns . "#radicarDocumento",
    "rpc",
    "encoded",
    "Radicacion de documentos"
);

// Servicio que realiza el documento inicial en cosmos
$server->register(
    'documentoInicial',
    array(
        'idCliente' => 'xsd:string',
        'nombreCliente' => 'xsd:string',
        'tipoEntidad' => 'xsd:string',
        'ciudadCliente' => 'xsd:string',
        'direccionCliente' => 'xsd:string',
        'emailCliente' => 'xsd:string',
        'observacion' => 'xsd:string',
        'tipoDocumento' => 'xsd:string',
        'fechaOrigen' => 'xsd:string',
        'idAsunto' => 'xsd:string',
        'idUsuario' => 'xsd:string',
        'descipcionSolicitud' => 'xsd:string',
        'archivo' => 'xsd:base64Binary',                                       //archivo en base 64
        'nombreArchivo' => 'xsd:string',
        'tipoArchivo' => 'xsd:string',
    ),
    array('radicado' => 'tns:response'),
    $ns
);

$server->register(
    'solicitarRadicado',
    array(
        'remitente' => 'xsd:string',
        'dirigidoA' => 'xsd:string',
        'fechaOrigen' => 'xsd:string',
        'tipoRadicado' => 'xsd:string',
        'idRadicado' => 'xsd:string',
        'codigoAsunto' => 'xsd:string',
        'tipoDocumento' => 'xsd:string',
        'nombreAsunto' => 'xsd:string',
        'tiempoRespuesta' => 'xsd:string',
    ),
    array(
        'return' => 'tns:response'
    ),
    $ns,
    $ns . "#solicitarRadicado",
    "rpc",
    "encoded",
    "Radicacion de documentos"
);

$server->register(
    'incluirExpediente',
    array(
        'numRadicado' => 'xsd:string',
        'numExpediente' => 'xsd:string',
        'usuaLogin' => 'xsd:string',
        'observa' => 'xsd:string',
        'key'   => 'xsd:string'
    ),
    array(
        'return' => 'xsd:string'
    ),
    $ns,
    $ns . "#incluirExpediente",
    'rpc',
    'encoded',
    'Anexar un radicado a un expediente'
);

$server->register(
    'cambiarImagenRad',
    array(
        'numRadicado' => 'xsd:string',
        'ext' => 'xsd:string',
        'file' => 'xsd:base64Binary',
        'key'   => 'xsd:string'
    ),
    array(
        'return' => 'xsd:string'
    ),
    $ns,
    $ns . "#cambiarImagenRad",
    'rpc',
    'encoded',
    'Cambiar imagen a un radicado'
);

$server->register(
    'documentoFinal',
    array(
        'cliente' => 'xsd:string',
        'idUsuario' => 'xsd:string',
        'numeroRadicado' => 'xsd:string',
        'tipoDocumento' => 'xsd:string',
        'archivo' => 'xsd:base64Binary',
        'nombreArchivo'   => 'xsd:string'
    ),
    array(
        'return' => 'tns:response'
    ),
    $ns,
    $ns . "#documentoFinal",
    'rpc',
    'encoded',
    'documento final de un radicado'
);

$server->register(
    'getInfoUsuario',
    array(
        'usuaLoginMail' => 'xsd:string',
        'key' => 'xsd:string',
        'variableBusqueda' => 'xsd:string',
        'depeCodi' => 'xsd:string'
    ),
    array(
        'usua_login' => 'xsd:string',
        'usua_doc' => 'xsd:string',
        'usua_depe' => 'xsd:string',
        'usua_nivel' => 'xsd:string',
        'usua_codi' => 'xsd:string',
        'usua_nomb' => 'xsd:string',
        'usua_email' => 'xsd:string',
        'usua_otra_depe' => 'xsd:string',
        'return' => 'xsd:string'
    ),
    $ns,
    $ns . '#getInfoUsuario',
    'rpc',
    'encoded',
    'Obtener informacion de un usuario a partir del correo electronico, variable busqueda (correo, login, documento)'
);


$server->register(
    'getInfoDependencia',
    array(
    'depeNomb' => 'xsd:string',
    'depeCodi' => 'xsd:string',
    'key' => 'xsd:string'
    ),
    array(
    'depe_nomb' => 'xsd:string',
    'depe_codi' => 'xsd:string',
    'return' => 'xsd:string'
    ),
    $ns,
    $ns . '#getInfoDependencia',
    'rpc',
    'encoded',
    'Obtener informacion de una dependencia a partir del nombre o codigo'
);

$server->register(
    'getInfoRadicado',
    array(
        'numRadicado' => 'xsd:string',
        'key'   => 'xsd:string'
    ),
    array(
        'radi_nume_radi' => 'xsd:string',
        'radi_fech_radi' => 'xsd:string',
        'ra_asun' => 'xsd:string',
        'tdoc_codi' => 'xsd:string',
        'radi_path' => 'xsd:string',
        'radi_usua_actu' => 'xsd:string',
        'radi_depe_actu' => 'xsd:string',
        'radi_usu_ante' => 'xsd:string',
    'radi_depe_radi' => 'xsd:string',
        'radi_usua_radi' => 'xsd:string',
        'codi_nivel' => 'xsd:string',
        'depe_codi' => 'xsd:string',
        'sgd_dir_codigo' => 'xsd:string',
        'sgd_dir_tipo' => 'xsd:string',
        'sgd_oem_codigo' => 'xsd:string',
        'sgd_ciu_codigo' => 'xsd:string',
        'muni_codi' => 'xsd:string',
        'id_pais' => 'xsd:string',
        'sgd_dir_direccion' => 'xsd:string',
        'sgd_dir_telefono' => 'xsd:string',
        'sgd_dir_mail' => 'xsd:string',
        'sgd_dir_nombre' => 'xsd:string',
        'sgd_dir_nomremdes' => 'xsd:string',
        'sgd_dir_doc' => 'xsd:string',
        'return' => 'xsd:string'



    ),
    $ns,
    $ns . '#getInfoRadicado',
    'rpc',
    'encoded',
    'Obtener informacion de un radicado'
);

/**********************************************************************************
Se registran los tipos complejos y/o estructuras de datos
***********************************************************************************/

$server->wsdl->addComplexType(
    'Estructura',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'RADI_NUME_RADI' => array('name' => 'RADI_NUME_RADI', 'type' => 'xsd:string'),
        'RADI_FECH_RADI' => array('name' => 'RADI_FECH_RADI', 'type' => 'xsd:string'),
        'TDOC_CODI' => array('name' => 'TDOC_CODI', 'type' => 'xsd:string'),
        'RADI_PATH' => array('name' => 'RADI_PATH', 'type' => 'xsd:string'),
        'RADI_USUA_ACTU' => array('name' => 'RADI_USUA_ACTU', 'type' => 'xsd:string'),
        'RADI_DEPE_ACTU' => array('name' => 'RADI_DEPE_ACTU', 'type' => 'xsd:string'),
        'RADI_USU_ANTE' => array('name' => 'RADI_USU_ANTE', 'type' => 'xsd:string'),
        'RADI_DEPE_RADI' => array('name' => 'RADI_DEPE_RADI', 'type' => 'xsd:string'),
        'RA_ASUN' => array('name' => 'RA_ASUN', 'type' => 'xsd:string'),
        'RADI_USUA_RADI' => array('name' => 'RADI_USUA_RADI', 'type' => 'xsd:string'),
        'CODI_NIVEL' => array('name' => 'CODI_NIVEL', 'type' => 'xsd:string'),
        'DEPE_CODI' => array('name' => 'DEPE_CODI', 'type' => 'xsd:string'),
        'SGD_DIR_CODIGO' => array('name' => 'SGD_DIR_CODIGO', 'type' => 'xsd:string'),
        'SGD_DIR_TIPO' => array('name' => 'SGD_DIR_TIPO', 'type' => 'xsd:string'),
        'SGD_OEM_CODIGO' => array('name' => 'SGD_OEM_CODIGO', 'type' => 'xsd:string'),
        'SGD_CIU_CODIGO' => array('name' => 'SGD_CIU_CODIGO', 'type' => 'xsd:string'),
        'MUNI_CODI' => array('name' => 'MUNI_CODI', 'type' => 'xsd:string'),
        'DPTO_CODI' => array('name' => 'DPTO_CODI', 'type' => 'xsd:string'),
        'ID_PAIS' => array('name' => 'ID_PAIS', 'type' => 'xsd:string'),
        'SGD_DIR_DIRECCION' => array('name' => 'SGD_DIR_DIRECCION', 'type' => 'xsd:string'),
        'SGD_DIR_TELEFONO' => array('name' => 'SGD_DIR_TELEFONO', 'type' => 'xsd:string'),
        'SGD_DIR_MAIL' => array('name' => 'SGD_DIR_MAIL', 'type' => 'xsd:string'),
        'SGD_DIR_NOMBRE' => array('name' => 'SGD_DIR_NOMBRE', 'type' => 'xsd:string'),
        'SGD_DIR_NOMREMDES' => array('name' => 'SGD_DIR_NOMREMDES', 'type' => 'xsd:string'),
        'SGD_DIR_DOC' => array('name' => 'SGD_DIR_DOC', 'type' => 'xsd:string'))
);

//Adicionando un tipo complejo MATRIZ
$server->wsdl->addComplexType(
    'Matriz',
    'complexType',
    'array',
    '',
    'SOAP-ENC:Array',
    array(),
    array(
    array('ref' => 'SOAP-ENC:arrayType','wsdl:arrayType' => 'tns:Vector[]')
    ),
    'tns:Vector'
);

//Adicionando un tipo complejo VECTOR

$server->wsdl->addComplexType(
    'Vector',
    'complexType',
    'array',
    '',
    'SOAP-ENC:Array',
    array(),
    array(
    array('ref' => 'SOAP-ENC:arrayType','wsdl:arrayType' => 'xsd:string[]')
    ),
    'xsd:string'
);

/******************************************************************************
 Servicios  que se ofrecen
******************************************************************************/

/**
*
 * Esta funcion pretende almacenar todos los usuarios de orfeo, con la informacion
 *
 * de correo, cedula, dependencia y codigo del usuario
 *
 * @author German A. Mahecha
 *
 * @return Matriz con todos los usuarios de Orfeo
 *
 */



/*function darUsuario($key){

    global $ruta_raiz, $keyWS;

    //Validamos que la key recibida sea valida
    if ($key == $keyWS)
    {
        $db = new ConnectionHandler($ruta_raiz);
        $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

        $sql = "select DEPE_CODI, USUA_CODI, USUA_DOC, USUA_EMAIL  from usuario";

        $rs = $db->getResult($sql);
        $i =0;
        while (!$rs->EOF){

//               $usuario[$i]['email'] = $rs->fields['USUA_EMAIL'];
//
//               $usuario[$i]['codusuario']  = $rs->fields['USUA_CODI'];
//
//               $usuario[$i]['dependencia'] = $rs->fields['DEPE_CODI'];
//
//               $usuario[$i]['documento'] =  $rs->fields['USUA_DOC'];
//
//               $i=$i+1;
//
//               $rs->MoveNext();
//                                $usu.=$usuario[$i]['email'].'||'.$usuario[$i]['codusuario'].'||'.$usuario[$i]['dependencia'].'||'.$usuario[$i]['documento'].'<<<';
                                  $usuario['email'] = $rs->fields['USUA_EMAIL'];
             $usuario['codusuario']  = $rs->fields['USUA_CODI'];
             $usuario['dependencia'] = $rs->fields['DEPE_CODI'];
             $usuario['documento'] =  $rs->fields['USUA_DOC'];
                         $usu.=$usuario['email'].'||'.$usuario['codusuario'].'||'.$usuario['dependencia'].'||'.$usuario['documento']."<<<";
        }
        $usu=substr($usu,0,strlen($usu)-3);
    return $usu;

    }
    else
    {
        return 'Error, Llave de consulta no valida';
    }
}*/



function autenticar()
{
    global $ruta_raiz,$keyWS;
  //global $server;
    global $server;
    $valid = false;
    $requestHeaders = $server->requestHeader;
    /*get session id from request header and open existing sid*/
    if ($_SERVER["PHP_AUTH_USER"] && $_SERVER["PHP_AUTH_PW"]) {
        $usuario  = $_SERVER["PHP_AUTH_USER"];
        $password = $_SERVER["PHP_AUTH_PW"];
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


    /*if the user is not verified before, need to verify it*/
    if (!isset($_SESSION['user'])) {
            $valid = verifyUser();
        if ($valid) {
                $_SESSION['user'] = $_SERVER['PHP_AUTH_USER'];
        }
    }

    if ($valid || isset($_SESSION['user'])) {                                 //user verified or previously veirified.
            $server->responseHeaders = '<SessionToken>' . session_id() . '</SessionToken>';
            /***
              some code goes here
            ***/
            $radi["radi_nume_radi"] = "Oks .... " . $_SESSION['user'];
    } else {
            return new soap_fault(401, '', 'User is not verified!');
    }
  //return $salida;
    return $radi;
}


/**
 *
 * UploadFile es una funcion que permite almacenar cualquier tipo de archivo en el lado del servidor
 *
 * @param $bytes
 *
 * @param $filename es el nombre del archivo con que queremos almacenar en el servidor
 *
 * @author German A. Mahecha
 *
 * @return Retorna un String indicando si la operacion fue satisfactoria o no
 *
 */

function UploadFile($bytes, $filename)
{

    $var = explode(".", $filename);
    $path = getPath($filename);

    $fp = fopen("$path", "w") or die("Fallo creando Fila. UploadFile ($path)");
            // decodificamos el archivo

            //$bytes=base64_decode($bytes);
            $bytes = $bytes;
            $salida = true;
    if (is_array($bytes)) {
        foreach ($bytes as $k => $v) {
                    $salida = ($salida && fwrite($fp, $bytes));
        }
    } else {
            $salida = fwrite($fp, $bytes);
    }
            fclose($fp);
    /*}catch (Exception $e){
            return "error";
    }*/
    if ($salida) {
        return "exito";
    } else {
        "error";
    }
}

function validarIP()
{
    $conexion = 0;
    $val = $_SERVER["REMOTE_ADDR"];
    if ($val == "192.168.7.74" or $val == "192.168.7.85" or  $val == "127.0.0.1" or "192.168.7.55") {
    //if ($val =="192.168.7.74" ) {
        $conexion = 1;
    } else {
        $conexion = 0;
    }
    return $conexion;
}





function insertarTRD($codigoSerie, $codigoSubserie, $tipoDocumental, $radicado, $usuario, $key = "")
{
    global $ruta_raiz,$keyWS;
    $keyWS =  autenticar();
    if ($keyWS) {
        if ($codigoSerie and $codigoSubserie and $tipoDocumental and $radicado and $usuario) {
            $ruta_raiz = "..";

            $db = new ConnectionHandler($ruta_raiz);

            if ($usuario) {
                $infoUsuarioActual = getInfoUsuario($usuario, $key, 'login');
                if ($infoUsuarioActual["usua_codi"]) {
                    $codigoUsuario = $infoUsuarioActual["usua_codi"];
                    $codigoDependencia = $infoUsuarioActual["usua_depe"];
                } else {
                    return "-1| El usuario $usuario no existe";
                }
            }

            $sql = "SELECT DEPE_CODI, SGD_MRD_CODIGO FROM sgd_mrd_matrird
            WHERE (DEPE_CODI=$codigoDependencia or depe_codi_aplica like '%$codigoDependencia%') and  sgd_srd_codigo = $codigoSerie
            and sgd_sbrd_codigo= $codigoSubserie and sgd_tpr_codigo = $tipoDocumental";
          # Busca el usuairo para luego traer sus datos.
          //$this->db->conn->debug = true;

            $rs = $db->conn->query($sql);
            $band = 0;
            while (!$rs->EOF) {
                $depeCodiMatriz = $rs->fields["DEPE_CODI"];
                if ($depeCodiMatriz == $codigoDependencia and $band == 0) {
                    $codigoMatriz = $rs->fields["SGD_MRD_CODIGO"];
                    $band = 1;
                } elseif ($band == 0) {
                    $codigoMatriz = $rs->fields["SGD_MRD_CODIGO"];
                    $depeCodiMatriz = $rs->fields["DEPE_CODI"];
                }

                $rs->MoveNext();
            }

            if ($codigoMatriz) {
                include_once("../include/tx/TipoDocumental.php");
                $db = new ConnectionHandler($ruta_raiz);
                $tDocumental = new TipoDocumental($db);
                $retTDoc = $tDocumental->insertarTRD($codiTRDS, $codigoMatriz, $radicado, $codigoDependencia, $codigoUsuario, $tipoDocumental);



                if (is_numeric($retTDoc)) {
                    include_once('../include/tx/Historico.php');
                    $db = new ConnectionHandler($ruta_raiz);
                    $histo = new Historico($db) ;
                    $histDescripcionn = "TRD insertada desde servicio web";

                    $codTx = 32;
                    $radicados[] = $radicado;
                    //echo $usuario["usua_depe"]."dependencia del usuario q anexa".$usuario["usua_codi"]."Codigo del usuarop". "-----". $histDescripcion  ;
                    $histo->insertarHistorico($radicados, $codigoDependencia, $codigoUsuario, "NULL", "NULL", $histDescripcionn, $codTx);

                    return "0|Se realizo la tipificacion";
                } else {
                    $retTDoc = strip_tags($retTDoc . "' ' ; ");

                    return "-1|No se realizo la tipificacion ($retTDoc)";
                }
            } else {
                return '-1|Tipificación no valida';
            }
        } else {
            return "-1|Porfavor complete los datos.";
        }
    } else {
        return '-1|Error, Permisos Insuficientes (insertar TRD)';
    }
}



function consultarEstadoRad($radicado, $key = "")
{
    global $ruta_raiz,$keyWS;
    $keyWS =  autenticar();
    if ($keyWS) {
          $ruta_raiz = "..";

          $db = new ConnectionHandler($ruta_raiz);

          $sql = "select ANEX_ESTADO from anexos where radi_nume_salida= $radicado ";

          $rs = $db->conn->query($sql);

          $anexEstado = $rs->fields["ANEX_ESTADO"];

        if ($anexEstado) {
            return "0|" . $anexEstado;
        } else {
            return "-1|El radicado no tiene imagen";
        }
    } else {
        return '-1|Error, Permisos Insuficientes';
    }
}



/**
 *
 * Esta funcion permite obtener el path donde se debe almacenar el archivo
 *
 * @param $filename, el nombre del archivo
 *
 * @author German A. Mahecha
 *
 * @return Retorna el path
 *
 */
function getPath($filename)
{
    global $ruta_raiz;
    include(RUTA_RAIZ . "config.php");

    $var = explode(".", $filename);
    $path = $ruta_raiz . "/bodega/";
    $path .= substr($var[0], 0, 4);
    $path .= "/" . intval(substr($var[0], 4, $digitosDependencia));
    //Verificamos si se trata de una imagen o un anexo, si lleva guion bajo el nombre del
    //archivo indica que es un anexo y por lo tanto se almacena dentro de el directorio docs
    //si no lo almacenamos en la carpeta con codigo de la dependencia
    if (strstr($filename, '_')) {
        $path .= "/docs/" . $filename;
    } else {
        $path .= "/" . $filename;
    }

    return  $path;
}



/**
 *
 * Esta funcion permite crear un expediente a partir de un radicado
 *
 * @param $nurad, este parametro es el numero de radicado
 *
 * @param $usuario, este parametro es el usuario que crea el expediente, es el usuario de correo
 *
 * @author German A. Mahecha
 *
 * @return El numero de expediente para asignarlo en aplicativo de contribuciones AI
 *
 */

function crearExpediente($nurad, $usuaDocResponsable, $anoExp, $fechaExp, $codiSRD, $codiSBRD, $key, $parametro1 = "", $parametro2 = "", $parametro3 = "", $parametro4 = "", $parametro5 = "")
{
    $digCheck = 'E';
    include_once("../include/tx/Expediente.php");
    global $ruta_raiz,$keyWS;
    $keyWS =  autenticar();
    if ($keyWS) {
        $db = new ConnectionHandler($ruta_raiz);
        $expediente = new Expediente($db);
        $iSqlSerie = "select sgd_mrd_codigo from sgd_mrd_matrird where sgd_srd_codigo = " . $codiSRD . " and sgd_sbrd_codigo= " . $codiSBRD;
    // return $iSqlSerie."dfasdfas";
        $rsSerie = $db->query($iSqlSerie);
        if (!$rsSerie->fields['SGD_MRD_CODIGO']) {
            return '-1|No existe esa combinacion de serie y subserie registradas en la matriz, por favor verifique los datos';
        }

        if ($codiSRD and $codiSBRD and $nurad) {
           //Aqui busco la informacion necesaria del usuario para la creacion de expedientes

       /*  $infoUsuario = getInfoUsuario($usuaDocResponsable,"","documento");
         $codusuario  = $infoUsuario["usua_codi"];
         $dependencia  = $infoUsuario["usua_depe"];
           $usua_doc =  $infoUsuario["usua_doc"];
           $usuaDocExp = $usua_doc;*/

            if ($usuaDocResponsable) {
                $infoUsuario = getInfoUsuario($usuaDocResponsable, $key, 'login');
                if ($infoUsuario["return"] != -1) {
                       $codusuario  = $infoUsuario["usua_codi"];
                       $dependencia  = $infoUsuario["usua_depe"];
                       $usua_doc =  $infoUsuario["usua_doc"];
                       $usuaDocExp = $usua_doc;
                } else {
                     return "-1|El usuario $usuaDocResponsable no existe";
                }
            }

            $trdExp = substr("00" . $codiSRD, -2) . substr("00" . $codiSBRD, -2);
            $secExp = $expediente->secExpediente($dependencia, $codiSRD, $codiSBRD, $anoExp);
            $consecutivoExp = substr("00000" . $secExp, -5);
            $numeroExpediente = $anoExp . $dependencia . $trdExp . $consecutivoExp . $digCheck;
            if ($parametro1) {
                $arrParametros[1] = $parametro1;
            } else {
                $arrParametros[1] = "";
            }
            if ($parametro2) {
                $arrParametros[2] = $parametro2;
            } else {
                $arrParametros[2] = "";
            }
            if ($parametro3) {
                $arrParametros[3] = $parametro3;
            } else {
                $arrParametros[3] = "";
            }
            if ($parametro4) {
                $arrParametros[4] = $parametro4;
            } else {
                $arrParametros[4] = "";
            }
            if ($parametro5) {
                $arrParametros[5] = $parametro5;
            } else {
                $arrParametros[5] = "";
            }

            $numeroExpedienteE = $expediente->crearExpediente($numeroExpediente, $nurad, $dependencia, $codusuario, $usua_doc, $usuaDocExp, $codiSRD, $codiSBRD, 'false', $fechaExp, $codiProc, $arrParametros);



            if ($numeroExpedienteE != 0) {
                $insercionExp = $expediente->insertar_expediente($numeroExpediente, $nurad, $dependencia, $codusuario, $usua_doc);
            }



            $retorno = $numeroExpedienteE;
            if (count($expediente->err) >= 1) {
                foreach ($expediente->err as $value) {
                    $retorno .= "||" . $value;
                }
            }

            return "0|" . $retorno;
        } else {
            return "-1|Por favor complete los datos";
        }
    } else {
        return '-1|Error, Permisos Insuficientes';
    }
}

function proximoExpediente($anoExp, $codiSRD, $codiSBRD, $dependencia, $key)
{
    $digCheck = 'E';
    include_once("../include/tx/Expediente.php");
    global $ruta_raiz,$keyWS;
  //Validamos que la key recibida sea valida
    if ($key == $keyWS) {
        $ip = validarIP();
        if ($ip == 1) {
            $db = new ConnectionHandler($ruta_raiz);
            $expediente = new Expediente($db);
            if ($codiSRD and $codiSBRD and $anoExp and $dependencia) {
                $trdExp = substr("00" . $codiSRD, -2) . substr("00" . $codiSBRD, -2);
                $secExp = $expediente->secExpediente($dependencia, $codiSRD, $codiSBRD, $anoExp);
                $consecutivoExp = substr("00000" . $secExp, -5);
                $numeroExpediente = $anoExp . $dependencia . $trdExp . $consecutivoExp . $digCheck;

                return "0|" . $numeroExpediente;
            } else {
                return "-1|Por favor complete los datos";
            }
        } else {
            return "-1|IP no valida";
        }
    } else {
        return '-1|Error, llave de consulta no valida (proximoExepediente)';
    }
}

function getUsuarioCorreo($correo, $key)
{

    global $ruta_raiz,$keyWS;

    //Validamos que la key recibida sea valida
    if ($key == $keyWS) {
        $consulta = "SELECT USUA_LOGIN,DEPE_CODI,USUA_EMAIL,CODI_NIVEL,USUA_CODI,USUA_DOC
                           FROM USUARIO WHERE USUA_EMAIL='$correo' AND USUA_ESTA=1";
        $salida = array();
        if (verificarCorreo($correo)) {
            $consulta = "SELECT USUA_LOGIN,DEPE_CODI,USUA_EMAIL,CODI_NIVEL,USUA_CODI,USUA_DOC
                           FROM USUARIO WHERE USUA_EMAIL='" . trim($correo) . "' AND USUA_ESTA=1";
            $db = new ConnectionHandler($ruta_raiz);
            $rs = $db->query($consulta);

            if (!$rs->EOF) {
                $salida['email'] = $rs->fields['USUA_EMAIL'];
                $salida['codusuario']  = $rs->fields['USUA_CODI'];
                $salida['dependencia'] = $rs->fields['DEPE_CODI'];
                $salida['documento'] =  $rs->fields['USUA_DOC'];
                $salida['nivel'] = $rs->fields['CODI_NIVEL'];
                $salida['login'] = $rs->fields['USUA_LOGIN'];
                $salida['error'] = "0|Usuario encontrado.";
            } else {
                $salida['error'] = "-1|El ususario no existe o se encuentra deshabilitado";
            }
        } else {
            $salida["error"] = "-1|$correo no corresponde a un email valido";
        }
    } else {
        $salida["error"] = "-1|Llave de consulta no valida (getUsuarioCorreo)";
    }

    return $salida;
}

/**
 *
 * funcion que verifica que un correo electronico cumpla con
 *
 * un patron estandar
 *
 *
 *
 * @param strig $correo correo a verificar
 *
 * @return boolean
 *
 */

function verificarCorreo($correo)
{
     $expresion = preg_match("(^\w+([\.-] ?\w+)*@\w+([\.-]?\w+)*(\.\w+)+)", $correo);
     return $expresion;
}

/**
 *
 * funcion encargada regenerar un archivo enviado en base64
 *
 *
 *
 * @param string $ruta ruta donde se almacenara el archivo
 *
 * @param base64 $archivo archivo codificado en base64
 *
 * @param string $nombre nombre del archivo
 *
 * @return boolean retorna si se pudo decodificar el archivo
 *
 */

function subirArchivo($ruta, $archivo, $nombre)
{
    global $ruta_raiz,$keyWS;
    $keyWS =  autenticar();
    if ($keyWS) {
      //direccion donde se quiere guardar los archivos
        $fp = @fopen("{$ruta}{$nombre}", "w");
  //    $bytes=base64_decode($archivo);
        $bytes = $archivo;
        $salida = true;
        if (is_array($bytes)) {
            foreach ($bytes as $k => $v) {
                    $salida = ($salida && fwrite($fp, $bytes));
            }
        } else {
            $salida = fwrite($fp, $bytes);
        }
        fclose($fp);
      /*}catch (Exception $e){
            return "error";
      }*/
        return $salida;
    } else {
        return "-1|Error, Permisos Insuficientes";
    }
}
/**
 *
 * @param string $correo mail del usuario en orfeo
 * @return array resultado de la consulta;
 */
function getUsuarioCorreo2($correo)
{
    global $ruta_raiz;
    //$salida="pailas papa";
/*  $consulta="SELECT USUA_LOGIN,DEPE_CODI,USUA_EMAIL,CODI_NIVEL,USUA_CODI,USUA_DOC
               FROM USUARIO WHERE USUA_EMAIL='$correo' AND USUA_ESTA=1";*/
    $salida = array();
    if (verificarCorreo($correo)) {
        $consulta = "SELECT USUA_LOGIN,DEPE_CODI,USUA_EMAIL,CODI_NIVEL,USUA_CODI,USUA_DOC
                   FROM USUARIO WHERE UPPER(USUA_EMAIL)=UPPER('" . trim($correo) . "') AND USUA_ESTA=1";
        $db = new ConnectionHandler($ruta_raiz);
        $rs = $db->query($consulta);
     //$rs->_numOfRows > 0
        if (!$rs->EOF) {
            $salida['email'] = $rs->fields['USUA_EMAIL'];
            $salida['codusuario']  = $rs->fields['USUA_CODI'];
            $salida['dependencia'] = $rs->fields['DEPE_CODI'];
            $salida['documento'] =  $rs->fields['USUA_DOC'];
            $salida['nivel'] = $rs->fields['CODI_NIVEL'];
            $salida['login'] = $rs->fields['USUA_LOGIN'];
                 $sal = $salida['email'] . '||' . $salida['codusuario'] . '||' . $salida['dependencia'] . '||' . $salida['documento'] . '||' . $salida['nivel'] . '||' . $salida['login'];
        } else {
            $salida['error'] = "El ususario no existe o se encuentra deshabilitado: " . $consulta;
            $sal = "El ususario no existe o se encuentra deshabilitado: " . $consulta;
        }
    } else {
        $salida["error"] = "el mail no corresponde a un email valido";
                $sal = "el mail no corresponde a un email valido";
    }

    return $sal;
}
/**
 *
 * funcion que crea un Anexo, y ademas decodifica el anexo enviasdo en base 64
 *
 *
 *
 * @param string $radiNume numero del radicado al cual se adiciona el anexo
 *
 * @param base64 $file archivo codificado en base64
 *
 * @param string $filename nombre original del anexo, con extension
 *
 * @param string $correo correo electronico del usuario que adiciona el anexo
 *
 * @param string $descripcion descripcion del anexo
 *
 * @return string mensaje de error en caso de fallo o el numero del anexo en caso de exito
 *
 */

function crearAnexo($radiNume, $file, $filename, $usua_login, $descripcion, $key, $soloLectura = 'n', $anexEstado = '0', $generaRadicado = '0', $radiSalida = 'NULL')
{

    global $ruta_raiz,$keyWS;
    $keyWS =  autenticar();
    if ($keyWS) {
        include(RUTA_RAIZ . "config.php");
        include_once(RUTA_RAIZ . 'include/tx/Historico.php');
    //Validamos que la key recibida sea valida

        $db = new ConnectionHandler($ruta_raiz);
//      $db->conn->debug=true;
        $sqlRad = "select radi_nume_radi from radicado where radi_nume_radi=$radiNume";
        $res = $db->conn->query($sqlRad);

        $rad = $res->fields["RADI_NUME_RADI"];

        if ($rad) {
            //$db->conn->debug= true;
            //$usuario=getInfoUsuario($correo,$key,'correo');

            if ($usua_login) {
                $usuario = getInfoUsuario($usua_login, $key, 'login');
                if ($usuario["return"] != -1) {
                    $codigoUsuario = $usuario["usua_codi"];
                    $codigoDependencia = $usuario["usua_depe"];
                } else {
                       return array ("response" => array("status" => "-1", "result" => "El usuario $usua_login no existe"));
                }
            }

            //var_dump($usuario);
            $error = (isset($usuario['error'])) ? true : false;
            $ruta = RUTA_RAIZ . "bodega/" . substr($radiNume, 0, 4) . "/" . intval(substr($radiNume, 4, $digitosDependencia)) . "/docs/";
            $numAnexos = numeroAnexos($radiNume, $db) + 1;
            $maxAnexos = maxRadicados($radiNume, $db) + 1;
            $extension = substr($filename, strrpos($filename, ".") + 1);
            //echo $extension;
            if (!$extension) {
                return array ("response" => array("status" => "-1", "result" => "Verifique la extensión del archivo"));
            }
            $numAnexo = ($numAnexos > $maxAnexos) ? $numAnexos : $maxAnexos;
            $nombreAnexo = $radiNume . substr("00000" . $numAnexo, -5);
            $subirArchivo = subirArchivo($ruta, $file, $nombreAnexo . "." . $extension);
            $tamanoAnexo = $subirArchivo / 1024; //tamano en kilobytes

            $error = ($error && !$subirArchivo) ? true : false;
            $fechaAnexado = $db->conn->OffsetDate(0, $db->conn->sysTimeStamp);

            $tipoAnexo = tipoAnexo($extension, $db);

            if (!$error) {
            //echo "aca entre";
                $tipoAnexo = ($tipoAnexo) ? $tipoAnexo : "NULL";
                $consulta = "INSERT INTO ANEXOS (ANEX_CODIGO,ANEX_RADI_NUME,ANEX_TIPO,ANEX_TAMANO,ANEX_SOLO_LECT,ANEX_CREADOR,
                                    ANEX_DESC,ANEX_NUMERO,ANEX_NOMB_ARCHIVO,ANEX_ESTADO,SGD_REM_DESTINO,ANEX_FECH_ANEX, ANEX_BORRADO, ANEX_SALIDA, RADI_NUME_SALIDA)
                                    VALUES('$nombreAnexo',$radiNume,$tipoAnexo,$tamanoAnexo,'$soloLectura','" . $usuario['usua_login'] . "','$descripcion'
                                    ,$numAnexo,'$nombreAnexo.$extension',$anexEstado,1,$fechaAnexado, 'N', $generaRadicado, $radiSalida)";
    //echo "<<<$consulta>>>".$fechaAnexado  ;
                $error = $db->query($consulta);

                $consultaVerificacion = "SELECT ANEX_CODIGO FROM ANEXOS WHERE ANEX_CODIGO = '$nombreAnexo'";
                //echo "<<<<$consultaVerificacion>>>>>";
                $rs = $db->query($consultaVerificacion);
                $cod = $rs->fields['ANEX_CODIGO'];

                if ($cod) {
                    $histo = new Historico($db) ;
                    $histDescripcion = "Anexo creado desde servicio web " . $descripcion;
                    $radicado[] = $radiNume;
    //        echo $usuario["usua_depe"]."dependencia del usuario q anexa".$usuario["usua_codi"]."Codigo del usuarop". "-----". $histDescripcion  ;
                    $histo->insertarHistorico($radicado, $usuario["usua_depe"], $usuario["usua_codi"], "NULL", "NULL", $histDescripcion, 91);
                }
            }
            return $cod ? array ("response" => array("status" => "0", "result" => "$nombreAnexo")) : array ("response" => array("status" => "-1", "result" => 'Error en la adicion verifique: ' . $nombreAnexoi));
        } else {
            return array ("response" => array("status" => "-1", "result" => "El radicado $radiNume no existe"));
        }
    } else {
        return array ("response" => array("status" => "-1", "result" => "Error, Permisos Insuficientes."));
    }
}

/**
 *
 * funcion que calculcula el numero de anexos que tiene un radicado
 *
 *
 *
 * @param int  $radiNume radicado al cual se realiza se adiciona el anexo
 *
 * @param ConectionHandler $db
 *
 * @return int numero de anexos del radicado
 *
 */

function numeroAnexos($radiNume, $db)
{
    $consulta = "SELECT COUNT(1) AS NUM_ANEX FROM ANEXOS WHERE ANEX_RADI_NUME={$radiNume}";
    $salida = 0;
    $rs=& $db->query($consulta);
    if ($rs && !$rs->EOF) {
        $salida = $rs->fields['NUM_ANEX'];
    }
        return  $salida;
}
/**
 *
 * funcioncion que rescata el maxido del anexo de los radicados
 *
 *
 *
 * @param int $radiNume numero del radicado
 *
 * @param ConnectionHandler $db conexion con la db
 *
 * @return int maximo
 *
 */

function maxRadicados($radiNume, $db)
{
        $consulta = "SELECT max(ANEX_NUMERO) AS NUM_ANEX FROM ANEXOS WHERE ANEX_RADI_NUME={$radiNume}";
    $rs=& $db->query($consulta);
    if ($rs && !$rs->EOF) {
        $salida = $rs->fields['NUM_ANEX'];
    }
        return  $salida;
}
/**
 *
 * funcion que consulta el tipo de anexo que se esta generando
 *
 *
 *
 *
 *
 * @param sting $extension extencion del archivo
 *
 * @param ConnectionHandler $db conexion con la DB
 *
 * @return int
 *
 */

function tipoAnexo($extension, $db)
{

    $consulta = "SELECT ANEX_TIPO_CODI FROM ANEXOS_TIPO WHERE ANEX_TIPO_EXT='" . strtolower($extension) . "'";
    $salida = null;

    $rs=& $db->query($consulta);

    if ($rs && !$rs->EOF) {
        $salida = $rs->fields['ANEX_TIPO_CODI'];
    }
    return $salida;
}


function verificaSolAnulacion($radiNume, $usuaLogin)
{

    global $ruta_raiz;

    $db = new ConnectionHandler($ruta_raiz);


    $consultaPermiso = "SELECT SGD_PANU_CODI FROM USUARIO WHERE USUA_LOGIN = '$usuaLogin'";

    $rs = $db->query($consultaPermiso);
    $permisoAnulacion = $rs->fields[ 'SGD_PANU_CODI' ];

    if ($permisoAnulacion == 0) {
        return false;
    }

    $consultaYaAnulado =    "SELECT r.RADI_NUME_RADI FROM radicado r, SGD_TPR_TPDCUMENTO c where r.radi_nume_radi is not null
    and substr(r.radi_nume_radi, 5, 3)=905 and substr(r.radi_nume_radi, 14, 1) not in ( 2 )
    and r.tdoc_codi=c.sgd_tpr_codigo and r.sgd_eanu_codigo is null and
    ( r.SGD_EANU_CODIGO = 9 or r.SGD_EANU_CODIGO = 2 or r.SGD_EANU_CODIGO IS NULL )";

    /*

    $consultaYaAnulado2 = 'SELECT  to_char(b.RADI_NUME_RADI)

    "IMG_Numero Radicado" , b.RADI_PATH "HID_RADI_PATH" , to_char(b.RADI_NUME_DERI) "Radicado Padre" ,

    b.RADI_FECH_RADI "HOR_RAD_FECH_RADI" , b.RADI_FECH_RADI "Fecha Radicado" , b.RA_ASUN "Descripcion" ,

    c.SGD_TPR_NAME "Tipo Documento" , b.RADI_NUME_RADI "CHK_CHKANULAR" from radicado b, SGD_TPR_TPDCUMENTO c

    where b.radi_nume_radi is not null and substr(b.radi_nume_radi, 5, 3)=905 and

    substr(b.radi_nume_radi, 14, 1) in (1, 3, 5, 6) and b.tdoc_codi=c.sgd_tpr_codigo and

    sgd_eanu_codigo is null and  ( b.SGD_EANU_CODIGO = 9 or b.SGD_EANU_CODIGO = 2 or b.SGD_EANU_CODIGO IS NULL )

    order by 4 ';*/

    $rs = $db->query($consultaYaAnulado);
    $numRadicado = $rs->fields['RADI_NUME_RADI'];
    if (!$numRadicado) {
        return  false;
    }
    return true;
}

/**
* Funcion que verifica si el destinatario existe, si no envia el codigo de un usuario anonimo
*
**/
function getAddresseeId($identification = '', $tipo_emp_us1 = 0)
{
    global $ruta_raiz;
    $db = new ConnectionHandler($ruta_raiz);
    $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
    //Definimos codigo de sgd ciu anonimo
    $sgd_cod_anonimo = 99999999;
    $sgd_cod = 0;

    //Validamos consulta a realizar
    if ($tipo_emp_us1 == 0) {
            $sgd_ciu_codigo = $documento_us1;
        $consulta = "SELECT SGD_CIU_CODIGO FROM SGD_CIU_CIUDADANO WHERE SGD_CIU_CEDULA ='" . $identification . "'";
        $rs = $db->query($consulta);
        if ($rs && !$rs->EOF) {
            $sgd_cod = $rs->fields['SGD_CIU_CODIGO'];
        }
    }

    //Validamos consulta empresas
    if ($tipo_emp_us1 == 1) {
            $sgd_ciu_codigo = $documento_us1;
        $consulta = "SELECT SGD_CIU_CODIGO FROM SGD_CIU_CIUDADANO WHERE SGD_CIU_CEDULA ='" . $identification . "'";
        $rs = $db->query($consulta);
        if ($rs && !$rs->EOF) {
            $sgd_cod = $rs->fields['SGD_CIU_CODIGO'];
        }
    }

    //Validamos si no se asigno ningun codigo colocamos por defecto el de un usuario anonimo
    //if ($sgd_cod==0) $sgd_cod = $sgd_cod_anonimo;
    //Retornamos
    return $sgd_cod;
}



/**
 *
 * Esta funcion permite radicar un documento en Orfeo
 *
 * @param $usuEmail, este parametro es el correo electronico del usuario
 *
 * @param $file, Archivo asociado al radicado codificado en Base64
 *
 * @param $filename, Nombre del archivo que se radica
 *
 * @param $correo, Correo del usuario
 *
 * @param $destinos, arreglo de destinatarios destinatarios,predio,esp
 *
 * @param $asu, Asunto del radicado
 *
 * @param $med, Medio de radicacion
 *
 * @param $ane, descripcion de anexos
 *
 * @param $coddepe, codigo de la dependencia
 *
 * @param $tpRadicado, tipo de radicado
 *
 * @param $cuentai, cuenta interna del radicado
 *
 * @param $radi_usua_actu,
 *
 * @param $tip_rem
 *
 * @param $tdoc
 *
 * @param $tip_doc
 *orfeoMtv/
 * @param $carp_codi
 *
 * @param $carp_per
 *
 * @author Donaldo Jinete Forero
 *
 * @return El numero del radicado o un mensaje de error en caso de fallo
 *
 */







//                       (0    ,1        ,2      ,3                 ,4           ,5              ,6             ,7             ,8              ,9         ,10        ,11            ,13               ,14        ,15        ,16  ,17  ,18  ,19      ,20         ,21      ,21          ,22      ,23             ,24                 ,25        ,26       ,27  )
function radicarDocumento($file, $filename, $correo, $dest_cc_documento, $dest_nombre, $dest_prim_apel, $dest_seg_apel, $dest_telefono, $dest_direccion, $dest_mail, $dest_dignatario, $dest_idcont = 1, $dest_idpais = 170, $dest_codep, $dest_muni, $asu, $med, $ane, $coddepe, $tpRadicado, $cuentai, $usuaDocActu, $tip_rem, $tipoDocumental, $tipoIdentificacion, $carp_codi, $carp_per, $radicadopadre = null , $key, $formulario, $camposAdicionales)
{
    global $ruta_raiz,$keyWS;
    $keyWS =  autenticar();
    if ($keyWS) {
        //$ip=validarIP();
        //Conversiones de datos para compatibilidad con aplicaciones internas
        $destinatario = array(
          'cc_documento' => $dest_cc_documento,
          'documento' => $dest_cc_documento,
          'tipo_emp' => 0,
          'nombre' => $dest_nombre,
          'prim_apel' => $dest_prim_apel,
          'seg_apel' => $dest_seg_apel,
          'telefono' => $dest_telefono,
          'direccion' => $dest_direccion,
          'mail' => $dest_mail,
          'otro' => $dest_otro,
          'idcont' => $dest_idcont,
          'idpais' => $dest_idpais,
          'codep' => $dest_codep,
          'muni' => $dest_muni
        );
        if ($correo) {
            $infoUsuario = getInfoUsuario($correo, $key, 'login');
            if ($infoUsuario != -1) {
                $radi_usua_radi = $infoUsuario["usua_codi"];
                $coddepe = $infoUsuario["usua_depe"];
            } else {
                return array ("response" => array("status" => "-1", "result" => "No se encontro usuario ($correo) y/o no existe. (correo)"));
            }
        }

        if ($usuaDocActu) {
            $infoUsuarioActual = getInfoUsuario($usuaDocActu, $key, 'documento');
            if ($infoUsuarioActual["return"] != -1) {
                $radi_usua_actu = 1373; //Se pone el usuario de PAGARCIA para que recepcione las comunicaciones  $infoUsuarioActual["usua_codi"];
                $depedest = 2400;//$infoUsuarioActual["usua_depe"];
		$usuaSel = 1373;//Se pone el usuario de PAGARCIA para que recepcione las comunicaciones  $infoUsuarioActual["id"];
            } else {
                return array ("response" => array("status" => "-1", "result" => "El usuario ($usuaDocActu) no existe (usuaDocActu)"));
            }
        } else {
            return array ("response" => array("status" => "-1", "result" => "El parametro usuaDocActu que corresponde al documento del usuario que recibe la comunicación es obligatorio."));
        }

    // Fin

        global $ruta_raiz;

        include(RUTA_RAIZ . "config.php");
        include(RUTA_RAIZ . "include/tx/Tx.php") ;
        include(RUTA_RAIZ . "include/tx/Radicacion.php") ;
        include(RUTA_RAIZ . "class_control/Municipio.php") ;
        include(RUTA_RAIZ . "include/tx/Metadatos.php");

        $db = new ConnectionHandler($ruta_raiz) ;
//    $db->conn->debug=true;
        $hist = new Historico($db) ;
        $tmp_mun = new Municipio($db) ;
        $rad = new Radicacion($db) ;
        $metadatos = new Metadatos($db);
        $tmp_mun->municipio_codigo($destinatario["codep"], $destinatario["muni"]) ;
        $rad->radiTipoDeri = $tpRadicado ;
        $rad->radiCuentai = trim($cuentai);
        $rad->eespCodi =  $esp["documento"] ;
        $rad->mrecCodi =  $med;
        $rad->radiFechOfic =  date("Y-m-d");
        if (!$radicadopadre) {
            $radicadopadre = null;
        }
        $rad->radiNumeDeri = trim($radicadopadre) ;
        $rad->radiPais =  $tmp_mun->get_pais_codi() ;
        $rad->descAnex = $ane ;
        $rad->raAsun = $asu ;
        $rad->radiDepeActu = $depedest ;
        $rad->radiDepeRadi = $coddepe ;
        $rad->radiUsuaActu = $radi_usua_actu ;
	$rad->radiUsuaSel = $usuaSel;
        $rad->trteCodi =  $tip_rem ;
        $rad->tdocCodi = $tipoDocumental ;
    //echo "+++++++++++++++ $tipoDocumento +++++++++++++++++";
        $rad->tdidCodi = "'" . $tipoIdentificacion . "'";
        $rad->carpCodi = $carp_codi ;
        $rad->carPer = $carp_per ;
        $rad->radiPath = 'null';
        $codTx = 2 ;
        $flag = 1 ;
        $rad->usuaCodi = $radi_usua_radi ;
        $rad->dependencia = trim($coddepe) ;
        $rad->noDigitosRad = $digitosConsecutivo;
        $rad->noDigitosDep = $digitosDependencia;
	$noRad = $rad->newRadicado($tpRadicado) ;
        $nurad = trim($noRad) ;
        $sql_ret = $rad->updateRadicado($nurad, "/" . date("Y") . "/" . $coddepe . "/" . $noRad . ".pdf");

        if ($noRad == "-1" || !$noRad) {
            return array ("response" => array("status" => "-1", "result" => "Error no genero un Numero de Secuencia o Inserto el radicado (radicarDocumento)"));
        }
        $radicadosSel[0] = $noRad;
        $hist->insertarHistorico($radicadosSel, $coddepe, $radi_usua_radi, $depedest, $radi_usua_actu, "Radicacion desde servicio web ", $codTx);
        $sgd_dir_us2 = 2;
        $conexion = $db;
    /*
            Preparacion de variables para llamar el codigo del
            archivo grb_direcciones.php
    */
        include "../include/tx/usuario.php";

        $dirUs = new Usuario($db);
        $datosUsuario["id_table"] = 0;
        $datosUsuario["id_sgd_dir_dre"] = 0;
        $datosUsuario["email"] = $dest_mail;
        $datosUsuario["nombre"] = $dest_nombre;
        $datosUsuario["apellido"] = $dest_prim_apel . " " . $dest_seg_apel;
        $datosUsuario["dignatario"] = $dest_otro;
        $datosUsuario["direccion"] = $dest_direccion;
        $datosUsuario["telef"] = $dest_telefono;
        if ($dest_cc_documento) {
            $datosUsuario["cedula"] = $dest_cc_documento;
        }
        $datosUsuario["muni_tmp"] = $dest_muni;
        $datosUsuario["dpto_tmp"] = $dest_codep;
        $datosUsuario["pais_tmp"] = $dest_idpais;
        $datosUsuario["cont_tmp"] = $dest_idcont;
        $datosUsuario["sgdTrd"] = $tip_rem;
        $datosUsuario["tdid_codi"] = $tipoIdentificacion;  // Tipo de identificacion (Ej. 0 Cedula, 1 tarjeta Identidad,  4 Nit, )
        $datosUsuario["sgdDirTipo"] = 1;
   // return ">>>$radi_usua_actu > $nurad > $coddepe";
        $guardarDir = $dirUs->guardarUsuarioRadicado($datosUsuario, $nurad);
        if (!$guardarDir) {
            return  array ("response" => array("status" => "-1", "result" => "$nurad|No se pudo guardar remitente. Radicado Creado (radicarDocumento)"));
        }
    // $correo=$correo."@cnsc.gov.co";
        $anexo = crearAnexo($nurad, $file, $filename, $correo, $ane, $key, 's', '2', '1', $nurad);
        if (!$anexo) {
            return array ("response" => array("status" => "-1", "result" => "Error, Permisos Insuficientes (radicarDocumento)"));
        }
        //*********************** FIN INSERTAR DIRECCIONES **********************
        $retval .= $noRad;
        if ($filename != '') {
            $ext = explode('.', $filename);
            cambiarImagenRad($retval, $ext[1], $file, $key);
        }
        //**********************INSERTAR METADATOS *********************
        if (isset($formulario) && $formulario != 0) {
            $etapaProceso = $metadatos->getEtapaProcesoByForm($formulario);
            $fields = $metadatos->getFields($etapaProceso["PROCESO"], $etapaProceso["ETAPA"]);
            if ($fields != false) {
                $jsonData = $metadatos->soapToJson($camposAdicionales, $fields);
                if (!is_null($jsonData) && !is_null($retval)) {
                    $respuesta = $metadatos->agregarMetadatos($etapaProceso["PROCESO"], $jsonData, $etapaProceso["ETAPA"], $retval, null, $coddepe, $radi_usua_radi);
                }
            }
        }

        return array ("response" => array("status" => "0", "result" => "$retval"));
    } else {
        return  array ("response" => array("status" => "-1", "result" => "Error, Permisos Insuficientes (radicarDocumento)y"));
    }
}

function incluirExpediente($numRadicado, $numExpediente, $usuaLoginMail, $observa, $key)
{
    global $ruta_raiz,$keyWS;
    //Validamos que la key recibida sea valida
    if ($key == $keyWS) {
        $ip = validarIP();
        if ($ip == 1) {
            if ($numRadicado and $numExpediente and $usuaLoginMail) {
              //Validamos que el expediente exista
                if (!existeExpediente($numExpediente)) {
                    return '-1|El expediente ' . $numExpediente . ' no existe';
                }
                $db = new ConnectionHandler($ruta_raiz);
                include_once(RUTA_RAIZ . 'include/tx/Historico.php');
                $estado = estadoRadicadoExpediente($numRadicado, $numExpediente);
              //$usua=getInfoUsuario($usuaLoginMail,$key);
                if ($usuaLoginMail) {
                    $infoUsuarioActual = getInfoUsuario($usuaLoginMail, $key, 'login');
                    if ($infoUsuarioActual["usua_codi"] != "") {
                        $codigoUsuario = $infoUsuarioActual["usua_codi"];
                        $codigoDependencia = $infoUsuarioActual["usua_depe"];
                        $docUsuario = $infoUsuarioActual["usua_doc"];
                    } else {
                        return "-1| El usuario $usuario no existe (incluirExpediente)";
                    }
                }

                $tipoTx = 53;
                $Historico = new Historico($db);
                $fecha = $db->conn->OffsetDate(0, $db->conn->sysTimeStamp);
                try {
                    switch ($estado) {
                        case 0:
                            throw new Exception("El documento con numero de radicado  {$numRadicado} ya fue anexado al expediente {$numExpediente}");
                        case 1:
                            throw new Exception("El documento con numero de radicado {$numRadicado} ya fue anexado al expediente {$numExpediente} y archivado fisicamente");
                        case 2:
                            $consulta = "UPDATE SGD_EXP_EXPEDIENTE SET SGD_EXP_ESTADO=0,SGD_EXP_FECH={$fecha},USUA_CODI=" . $codigoUsuario . ",USUA_DOC='" . $docUsuario . "'
                                ,DEPE_CODI='" . $codigoDependencia . "' WHERE RADI_NUME_RADI={$numRadicado}
                                                AND SGD_EXP_NUMERO='{$numExpediente}'";
                            break;
                        default:
                            $consulta = "INSERT INTO SGD_EXP_EXPEDIENTE (SGD_EXP_NUMERO,RADI_NUME_RADI,SGD_EXP_FECH,SGD_EXP_ESTADO,USUA_CODI,USUA_DOC,DEPE_CODI)
                                          VALUES ('{$numExpediente}',{$numRadicado},{$fecha},0," . $codigoUsuario . ",'" . $docUsuario . "','" . $codigoDependencia . "')";
                            break;
                    }
                } catch (Exception $e) {
                    return $e->getMessage();
                }
                if ($db->query($consulta)) {
                        $radicados = array($numRadicado);
                        $radicados = $Historico->insertarHistoricoExp($numExpediente, $radicados, $codigoDependencia, $codigoUsuario, $observa, $tipoTx, 0);
                        return "0|" . $numRadicado;
                } else {
                    throw new Exception("-1|Error y no se realizo la operacion");
                }
            } else {
                return "-1|Por favor complete los datos.";
            }
        } else {
            return "-1|IP no valida";
        }
    } else {
          throw new Exception("-1|Error, llave de consulta no valida (incluirExpediente)");
    }
}


function cambiarImagenRad($numRadicado, $ext, $file, $key)
{

    global $ruta_raiz,$keyWS;
    $keyWS =  autenticar();
    include(RUTA_RAIZ . "config.php");
    if ($keyWS) {
        $db = new ConnectionHandler($ruta_raiz);
        $sql = "SELECT RAPI_DEPE_RADI,RADI_FECH_OFIC FROM RADICADO WHERE RADI_NUME_RADI='{$numRadicado}'";
        $rs = $db->query($sql);
        if (!$rs->EOF) {
            $year = substr($numRadicado, 0, 4);
            $depe = intval(substr($numRadicado, 4, $digitosDependencia));
            $path = "/{$year}/{$depe}/{$numRadicado}.{$ext}";

            $update = "UPDATE RADICADO SET RADI_PATH='{$path}' where RADI_NUME_RADI='{$numRadicado}'";

            $raiz = shell_exec("pwd");
            if (UploadFile($file, "$numRadicado.$ext", $key) == 'exito') {
                $db->query($update);
                return "OK";
            } else {
                throw new Exception("-1|ERROR no se puede copiar el archivo (cambiarImagenRad)");
            }
        } else {
                throw new Exception("-1|ERROR El radicado no existe (cambiarImagenRad)");
        }
    } else {
        throw new Exception("-1|Permisos Insuficientes (cambiarImagenRad)");
    }
}

function estadoRadicadoExpediente($numRadicado, $numExpediente)
{
    global $ruta_raiz;
    $db = new ConnectionHandler($ruta_raiz);
    $salida = -1;
    $consulta = "SELECT SGD_EXP_ESTADO FROM SGD_EXP_EXPEDIENTE WHERE RADI_NUME_RADI={$numRadicado} AND SGD_EXP_NUMERO='{$numExpediente}'";
    $resultado = $db->query($consulta);
    if ($resultado && !$resultado->EOF) {
        $salida = $resultado->fields['SGD_EXP_ESTADO'];
    }

    return $salida;
}


/** getInfoUsuario
  * Busca informacion de un usuario del sistema dependiendo del tipo de busqueda, que puede ser correo o documento o login.
    */
function getInfoUsuario($variableUsuario, $key = '', $tipoBusqueda = "correo", $depeUsuario = false)
{
    global $ruta_raiz,$keyWS;
    $keyWS =  autenticar();

    if ($keyWS) {
        $db = new ConnectionHandler($ruta_raiz);
        $upperMail = strtoupper($variableUsuario);
        $lowerMail = strtolower($variableUsuario);

        if ($tipoBusqueda == "") {
            $tipoBusqueda = "correo";
        }

        if ($depeUsuario) {
                $whereDepe = "and depe_codi=$depeUsuario";
        } else {
            $whereDepe = "";
        }
        if (trim(strtolower($tipoBusqueda)) == "correo") {
            $whereTipoBusqueda = "USUA_EMAIL='{$variableUsuario}' OR USUA_EMAIL='{$upperMail}' OR USUA_EMAIL='{$lowerMail}'";
        } elseif (trim(strtolower($tipoBusqueda)) == "documento") {
            $whereTipoBusqueda = "USUA_DOC='{$variableUsuario}' ";
        } elseif (trim(strtolower($tipoBusqueda)) == "login") {
            $whereTipoBusqueda = "USUA_LOGIN='{$variableUsuario}' OR USUA_LOGIN ='{$upperMail}' OR USUA_LOGIN ='{$lowerMail}'";
        }


        $sql = "SELECT USUA_LOGIN,USUA_DOC,DEPE_CODI,CODI_NIVEL,USUA_CODI,USUA_NOMB,USUA_EMAIL FROM USUARIO
                        WHERE ( $whereTipoBusqueda) $whereDepe";
//        echo "ACASSSASSASASASAASSAS<<<".$sql;

        $rs = $db->query($sql);
        if ($rs && !$rs->EOF) {
            $salida['usua_login'] = $rs->fields["USUA_LOGIN"];
            $salida['usua_doc']   = $rs->fields["USUA_DOC"];
            $salida['usua_depe']  = $rs->fields["DEPE_CODI"];
            $salida['usua_nivel'] = $rs->fields["CODI_NIVEL"];
            $salida['usua_codi']  = $rs->fields["USUA_CODI"];
            $salida['usua_nomb']  = $rs->fields["USUA_NOMB"];
            $salida['usua_email'] = $rs->fields["USUA_EMAIL"];
            $salida['return'] = "0|Usuario encontrado (getInfoUsuario)";
            $rs->MoveNext();
            while (!$rs->EOF) {
                $salida['usua_otra_depe']  .= $rs->fields["DEPE_CODI"] . " | ";
                $rs->MoveNext();
            }
            return $salida;
        } else {
          //throw new Exception("El usuario $variableUsuario no existe $sql");
            $salida['return'] = "-1|Usuario no encontrado (getInfoUsuario)";
            return $salida;
        }
    } else {
     //throw new Exception("Error, llave de consulta no valida");
        $salida['return'] = "-1|-1|Permisos Insuficientes. (getInfoUsuario)";
        return $salida;
    }
}


function getInfoDependencia($depeNomb = "", $depeCodi = "", $key)
{

    global $ruta_raiz,$keyWS;
    $sinTilde = array("a", "e", "i", "o", "u", "A", "E", "I", "O", "U");
    $conTilde = array("á", "é", "í", "ó", "ú", "Á", "É", "Í", "Ó", "Ú");
  //Validamos que la key recibida sea valida
    if ($key == $keyWS) {
        $ip = validarIP();
        if ($ip == 1) {
            if ($depeNomb != "" or $depeCodi != "") {
                $db = new ConnectionHandler($ruta_raiz);

                if ($depeCodi) {
                    $whereDepe = "depe_codi=$depeCodi";
                }
                if ($depeNomb) {
                    $depeNomb = utf8_encode($depeNomb);

                    $depeNomb = str_replace($conTilde, "%", $depeNomb);

                    $upperDepe = strtoupper($depeNomb);
                    $lowerDepe = strtolower($depeNomb);
                    if ($whereDepe) {
                        $whereDepe .= " and ";
                    }
                    $nombreDependenciaMayus = "%" . str_replace(" ", "%", $upperDepe) . "%";
                    $nombreDependenciaMin = "%" . str_replace(" ", "%", $lowerDepe) . "%";

                    $whereDepe .= "DEPE_NOMB LIKE '{$nombreDependenciaMayus}' OR DEPE_NOMB LIKE '{$nombreDependenciaMin}' OR DEPE_NOMB LIKE '{$depeNomb}'";
                  //$whereDepe.= "TO_ASCII(DEPE_NOMB) LIKE '{$nombreDependenciaMayus}' OR TO_ASCII(DEPE_NOMB) LIKE '{$nombreDependenciaMin}' OR TO_ASCII(DEPE_NOMB) LIKE '{$depeNomb}'";
                }

                $sql = "SELECT DEPE_CODI,DEPE_NOMB FROM DEPENDENCIA
                        WHERE  $whereDepe";
                     // echo $sql."Consulta";
                $rs = $db->query($sql);
                if ($rs && !$rs->EOF) {
                    //$depe=str_replace($conTildes, $sinTilde, $rs->fields["DEPE_NOMB"]);
                    $depe = utf8_decode($rs->fields["DEPE_NOMB"]);
                    $salidaDepe['depe_nomb'] = $depe;
                    $salidaDepe['depe_codi']   = $rs->fields["DEPE_CODI"];
                    $salidaDepe['return']   = "0|Dependencia Encontrada";
                } else {
                    $salidaDepe['return'] = "-1|La dependencia $depeCodi $depeNomb no existe";
                }
                return $salidaDepe;
            } else {
                $salidaDepe['return'] = "-1|Por favor ingrese como miniautenticar();mo un parametro de busqueda";
                return $salidaDepe;
            }
        } else {
            $salidaDepe['return'] = "-1|IP no valida.";
            return $salidaDepe;
        }
    } else {
        //throw new Exception("Error, llave de consulta no valida");
        $salidaDepe['return'] = "-1|Error, llave de consulta no valida (getInfoDependencia)";
    }
}


//Funcion que valida si existe un expediente
function existeExpediente($numExpediente = '')
{
    global $ruta_raiz;
    $db = new ConnectionHandler($ruta_raiz);
    if ($numExpediente == '') {
        return false;
    }
    $query = "SELECT COUNT(SGD_EXP_NUMERO) as qty FROM SGD_SEXP_SECEXPEDIENTES WHERE SGD_EXP_NUMERO = '$numExpediente'";
    $rs = $db->query($query);

    if ($rs && $rs->fields['QTY'] > 0) {
        return true;
    } else {
        return false;
    }
}


function getInfoRadicado($numRadicado, $key)
{
    global $ruta_raiz,$keyWS;
    $keyWS =  autenticar();
    if ($keyWS) {
        $db = new ConnectionHandler($ruta_raiz);
        $sql = "SELECT * FROM RADICADO WHERE RADI_NUME_RADI = '$numRadicado'";
        $rs = $db->query($sql);
        $radi   = array();
        if ($rs->fields["RADI_NUME_RADI"]) {
            $radi['radi_nume_radi'] = $rs->fields['RADI_NUME_RADI'];
            $radi['radi_fech_radi'] = $rs->fields['RADI_FECH_RADI'];
            $radi['ra_asun']        = $rs->fields['RA_ASUN'];
            $radi['tdoc_codi']      = $rs->fields['TDOC_CODI'];
            $radi['radi_path']      = $rs->fields['RADI_PATH'];
            $radi['radi_usua_actu'] = $rs->fields['RADI_DEPE_ACTU'];
            $radi['radi_depe_actu'] = $rs->fields['RADI_DEPE_ACTU'];
            $radi['radi_usu_ante']  = $rs->fields['RADI_USU_ANTE'];
            $radi['radi_depe_radi'] = $rs->fields['RADI_DEPE_RADI'];
            $radi['radi_usua_radi'] = $rs->fields['RADI_USUA_RADI'];
            $radi['codi_nivel']     = $rs->fields['CODI_NIVEL'];
            $radi['depe_codi']      = $rs->fields['DEPE_CODI'];
            $radi['return']         = "0|Radicado encontrado";
                        $rad = $radi['radi_nume_radi'] . '||' . $radi['radi_fech_radi'] . '||' . $radi['ra_asun'] . '||' . $radi['tdoc_codi'] . '||' . $radi['radi_path'] . '||' .
                                $radi['radi_usua_actu'] . '||' . $radi['radi_depe_actu'] . '||' . $radi['radi_usu_ante'] . '||' . $radi['radi_depe_radi'] . '||' . $radi['radi_usua_radi']
                                . '||' . $radi['codi_nivel'] . '||' . $radi['depe_codi'];
      //obtenemos informacion del destinatario
            $sqlc = "SELECT * FROM SGD_DIR_DRECCIONES WHERE RADI_NUME_RADI = '$numRadicado'";
            $rsc = $db->query($sqlc);
            if ($rsc) {
                $radi['sgd_dir_codigo']    = $rsc->fields['SGD_DIR_CODIGO'];
                $radi['sgd_dir_tipo']      = $rsc->fields['SGD_DIR_TIPO'];
                $radi['sgd_oem_codigo']    = $rsc->fields['SGD_OEM_CODIGO'];
                $radi['sgd_ciu_codigo']    = $rsc->fields['SGD_CIU_CODIGO'];
                $radi['muni_codi']         = $rsc->fields['DPTO_CODI'];
                $radi['id_pais']           = $rsc->fields['ID_PAIS'];
                $radi['sgd_dir_direccion'] = $rsc->fields['SGD_DIR_DIRECCION'];
                $radi['sgd_dir_telefono']  = $rsc->fields['SGD_DIR_TELEFONO'];
                $radi['sgd_dir_mail']      = $rsc->fields['SGD_DIR_MAIL'];
                $radi['sgd_dir_nombre']    = $rsc->fields['SGD_DIR_NOMBRE'];
                $radi['sgd_dir_nomremdes'] = $rsc->fields['SGD_DIR_NOMREMDES'];
                $radi['sgd_dir_doc']       = $rsc->fields['SGD_DIR_DOC'];
                                $rad .= '||' . $radi['sgd_dir_codigo'] . '||' . $radi['sgd_dir_tipo'] . '||' . $radi['sgd_oem_codigo'] . '||' . $radi['sgd_ciu_codigo'] . '||' . $radi['muni_codi']
                                        . '||' . $radi['id_pais'] . '||' . $radi['sgd_dir_direccion'] . '||' . $radi['sgd_dir_telefono'] . '||' . $radi['sgd_dir_mail'] . '||' . $radi['sgd_dir_nombre']
                                        . '||' . $radi['sgd_dir_nomremdes'] . '||' . $radi['sgd_dir_doc'];
            }
            return $radi;
        } else {
            $radi['return']       = "-1|El radicado $numRadicado no existe.";
            return $radi;
        }
    } else {
        $radi['return']       = "-1|Insuficientes Permisos para acceder.";
        //return array('error'=>'La clave de consulta del servicio web no coincide.');
        return $radi;
    }
}
//$HTTP_RAW_POST_DATA = isset($HTTP_RAW_POST_DATA) ? $HTTP_RAW_POST_DATA : '';
//@$server->service($HTTP_RAW_POST_DATA);

function documentoInicial($idCliente,$nombreCliente,$tipoEntidad,$ciudadCliente,$direccionCliente,$emailCliente,$observacion,$tipoDocumento,$fechaOrigen,$idAsunto,$idUsuario,$descripcionSolicitud,$archivo,$nombreArchivo,$tipoArchivo){
	global $ruta_raiz,$keyWS;
	$keyWS =  autenticar();
	if ($keyWS) {
		$db = new ConnectionHandler($ruta_raiz);
		$asunto ="";
		if($idAsunto == '123456789'){
			$asunto = "ASUNTO WS PERSONA NATURAL";
		}
		if($idAsunto == '987654321'){
			$asunto = "ASUNTO WS GRANDE CLIENTE";
		}
		if($idAsunto == '5'){
			$asunto = "TITULO VALOR";
		}

		$dest_muni = substr($ciudadCliente,-3);
		$dest_codep = substr($ciudadCliente,0,2);	
		$sql = "Select usua_doc documento, depe_codi dependencia from usuario where upper(usua_login) = upper('$idUsuario')";	
		$rs = $db->query($sql);
		$docUsuario = $rs->fields['DOCUMENTO'];
		$depeUsuario = $rs->fields['DEPENDENCIA'];
		$nombreCliente = utf8_encode($nombreCliente);
		$nombreArchivo = utf8_encode($nombreArchivo);
		$direccionCliente = utf8_encode($direccionCliente);
		$asunto = utf8_encode($asunto);
		$emailCliente = utf8_encode($emailCliente);
		$rad = radicarDocumento($archivo, $nombreArchivo, $idUsuario, $idCliente, $nombreCliente, "", "", null, $direccionCliente, $emailCliente, "", $dest_idcont = 1, $dest_idpais = 170, $dest_codep, $dest_muni, $asunto, 7, "", $depeUsuario, 2, "", "$docUsuario", 1, 899, 1, 0, 0, null, "", "", "");
		if($rad["response"]["status"] == 0){
			$numrad = $rad["response"]["result"];
			$error = $rad["response"]["status"];
			$sql = "select sgd_rad_codigoverificacion codigo, radi_fech_radi fech from radicado where radi_nume_radi = $numrad";
			$rs = $db->query($sql);
			$verificacion = $rs->fields['CODIGO'];
			$fechRad = $rs->fields['FECH'];
			$server = $_SERVER["HTTP_HOST"];
			$rutaAmbiente = explode("/",$_SERVER["REQUEST_URI"]);
			$ambiente = $rutaAmbiente[1];
			$url = "$server/linkArchivo.php?numrad=$numrad".'/'."$verificacion";
			$response = array(	"Parametro respuesta" => $observacion,
						"Ruta"	=>	$url,
						"NoRadicado" => $numrad,
						"NombreArchivo" => $nombreArchivo,
						"EstadoTransaccion" => true,
						"FechaEjecucion" => $fechRad,
						"CodigoError" => $error,
						"MensajeError" => $mensajeError);
			return array("response" => $response);
		}else{
			return array ("response" => array("status" => "-1", "result" => "Error, No fue posible generar el numero de radicado $rad"));
		}
	}else{
		return array ("response" => array("status" => "-1", "result" => "Error, Permisos Insuficientes (documentoInicial)"));
	}
}

function documentoAnexo($idUsuario,$fechAnexo,$tipoAnexo,$idRadicado,$archivo,$nombreArchivo,$tipoArchivo){
	global $ruta_raiz,$keyWS;
	$nombreArchivo = utf8_encode($nombreArchivo);
	$anexo = crearAnexo($idRadicado, $archivo, $nombreArchivo, $idUsuario, "Anexo Cosmos", "", $soloLectura = 'n', $anexEstado = '0', $generaRadicado = '0', $radiSalida = 'NULL');
	if($anexo["response"]["status"] == 0){
		$db = new ConnectionHandler($ruta_raiz);
			$anexo = $anexo["response"]["result"];
			$error = $anexo["response"]["status"];
			$sql = "select sgd_rad_codigoverificacion codigo from radicado where radi_nume_radi = $idRadicado";
			$rs = $db->query($sql);
			$verificacion = $rs->fields['CODIGO'];
			$sqlAnex = "Select anex_nomb_archivo anexpath, anex_fech_anex fech from anexos where anex_codigo = '$anexo'";
			$rsAnex = $db->query($sqlAnex);
			$rutaAnex = $rsAnex->fields["ANEXPATH"];
			$fechaRad = $rsAnex->fields["FECH"];
			$server = $_SERVER["HTTP_HOST"];
			$rutaAmbiente = explode("/",$_SERVER["REQUEST_URI"]);
			$ambiente = $rutaAmbiente[1];
			$url = "$server/linkArchivo.php?numrad=$anexo/$verificacion";
		$response = array(	"Ruta" => $url,
					"NoAnexo" => $anexo,
					"EstadoTransaccion" => true,
					"FechaEjecucion" => $fechaRad,
					"CodigoError" => $error,
					"MensajeError" => $mensajeError);
			return array("response" => $response);
	}else{
		return $anexo;
	}
	
}

function solicitarRadicado($remitente, $dirigidoA, $fechaOrigen, $tipoRadicado, $idRadicado, $codigoAsunto, $tipoDocumento, $nombreAsunto, $tiempoRespuesta){
	global $ruta_raiz,$keyWS;
	$db = new ConnectionHandler($ruta_raiz);
        if(strlen($idRadicado)<16){
           $idRadicadof=substr($idRadicado,0,4).'2400'. str_pad(substr($idRadicado,4),7, "0", STR_PAD_LEFT).'2';
        }else{
	  $idRadicadof=$idRadicado;
        }
	$sql = "select 	sgd_dir_nomremdes nombre,
			muni_codi municipio,
			dpto_codi departamento,
			sgd_dir_direccion direccion,
			sgd_dir_telefono telefono,
			sgd_dir_mail email,
			sgd_dir_doc documento
		from	sgd_dir_drecciones
		where	radi_nume_radi = $idRadicadof";
	$rs = $db->query($sql);
	$nombre = $rs->fields["NOMBRE"];
	$departamento = $rs->fields["DEPARTAMENTO"];
	$municipio = $rs->fields["MUNICIPIO"];
	$direccion = $rs->fields["DIRECCION"];
	$telefono = $rs->fields["TELEFONO"];
	$mail = $rs->fields["EMAIL"];
	$documento = $rs->fields["DOCUMENTO"];
	$sql = "Select usua_doc documento, depe_codi dependencia from usuario where upper(usua_login) = upper('$remitente')";	
	$rs = $db->query($sql);
	$docUsuario = $rs->fields['DOCUMENTO'];
	$depeUsuario = $rs->fields['DEPENDENCIA'];
	$nombreAsunto = utf8_encode($nombreAsunto);
	$radicado = radicarDocumento("", "", $remitente, $documento, $nombre, null, null, $telefono, $direccion, $mail, null, 1, 170, $departamento, $municipio, $nombreAsunto, 7, null, $depeUsuario, 1, null, $docUsuario, 1, 899, 1, 0, 0, $idRadicado, null, null, null);
	if($radicado["response"]["status"] == 0){
		$numrad = $radicado["response"]["result"];
		$error = $radicado["response"]["status"];
		$sql = "select sgd_rad_codigoverificacion codigo, radi_fech_radi fech from radicado where radi_nume_radi = $numrad";
		$rs = $db->query($sql);
		$verificacion = $rs->fields['CODIGO'];
		$fechRad = $rs->fields['FECH'];
		$server = $_SERVER["HTTP_HOST"];
		$rutaAmbiente = explode("/",$_SERVER["REQUEST_URI"]);
		$ambiente = $rutaAmbiente[1];
		$url = "$server/linkArchivo.php?numrad=$numrad/$verificacion";
		$response = array(	"NoRadicado" => $numrad,
					"Ruta"	=>	$url,
					"EstadoTransaccion" => true,
					"FechaEjecucion" => $fechRad,
					"CodigoError" => $error,
					"MensajeError" => $mensajeError);
		return array("response" => $response);
	}else{
		return $radicado;
	}
}

function documentoFinal($cliente,$idUsuario,$numeroRadicado,$tipoDocumento,$archivo,$nombreArchivo){
	global $ruta_raiz,$keyWS;
	$extArchivo = explode(".",$nombreArchivo);
	$ext = $extArchivo[1];
	$imagen = cambiarImagenRad($numeroRadicado, $ext, $archivo, null);
	if ($imagen == "OK"){
		$db = new ConnectionHandler($ruta_raiz);
		$sql = "select sgd_rad_codigoverificacion codigo, radi_fech_radi fech from radicado where radi_nume_radi = $numeroRadicado";
		$rs = $db->query($sql);
		$verificacion = $rs->fields['CODIGO'];
		$fechRad = $rs->fields['FECH'];
		$server = $_SERVER["HTTP_HOST"];
		$rutaAmbiente = explode("/",$_SERVER["REQUEST_URI"]);
		$ambiente = $rutaAmbiente[1];
		$url = "$server/linkArchivo.php?numrad=$numeroRadicado&verificacion=$verificacion";
		$response = array(	"Ruta"	=>	$url,
					"NombreArchivo" =>  $nombreArchivo,
					"EstadoTransaccion" => true,
					"FechaEjecucion" => date('d-m-Y H:i:s'),
					"CodigoError" => 0,
					"MensajeError" => $imagen);
		return array("response" => $response);
	}else{
		return array ("response" => array("status" => "-1", "result" => "Error, No se ha podido actualiar la imagen de radicado"));
	}
}

@$server->service(file_get_contents("php://input"));
