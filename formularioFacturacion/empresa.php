<?php
/**
 * @author Osmar Castillo <oacastillol@gmail.com>
 * @license  GNU AFFERO GENERAL PUBLIC LICENSE
 * @copyright

OrfeoGpl / Argo Models are the data definition of OrfeoGpl Information System
Copyright (C) 2013 Infometrika Ltda.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU Affero General Public License as published by
the Free Software Foundation, either version 3 of the License, or
any later version.any later version.


This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU Affero General Public License for more details.

You should have received a copy of the GNU Affero General Public License
along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */
//session_start();
$ruta_raiz = "..";

// if (!$_SESSION['dependencia'])   header ("Location: $ruta_raiz/cerrar_session.php");
/*
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
*/
header('Content-Type: application/json');

include_once("$ruta_raiz/include/db/ConnectionHandler.php");
include_once("$ruta_raiz/include/tx/usuario.php");
require_once("$ruta_raiz/config.php");
$db     = new ConnectionHandler("$ruta_raiz");
//$db->conn->debug=true;
/*
try {
  $privateKey = $reCAPTCHA_server_key;
	$tokenResponse = $_GET["valid"];
  
  $requestCaptcha = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$privateKey&response=$tokenResponse");
  echo $requestCaptcha;
} catch (Exception $e) {
  echo $e;
  }*/

function filterAnswer($result)
{
    $answer = array();
    $answer['code'] = $result['CODIGO'];
    $answer['name'] = $result['NOMBRE'];
    $answer['lastname'] = $result['APELLIDO'];
    $answer['email'] = $result['EMAIL'];
    $answer['phone'] = $result['TELEF'];
    $answer['address'] = $result['DIRECCION'];
    $answer['country'] = $result['PAIS_CODIGO'];
    $answer['department'] = $result['DEP_CODIGO'];
    $answer['city'] = $result['MUNI_CODIGO'];
    return $answer;
}
if($_GET['tipo_documento'] and $_GET['documento'] and $_GET['valid']){
    $usuario= new Usuario($db);
    try{
        $tdoc = intval($_GET['tipo_documento'])-1;
        $document = intval($_GET['documento']);
        $search['tdoc'] = 0;
        $search['docu'] = $document;
        $search['name'] = '';
        $search['tele'] = '';
        $search['mail'] = '';
        // var_dump($search);
        //Filtro por el tipo de usuario
        if($tdoc>=0){
            $result = $usuario->buscarPorParametros( $search );
        }
        if($result){
            $posibles = $usuario->result;
            $respuesta = array();
            //var_dump($posibles);
            // var_dump(strlen($document));
            foreach($posibles as $value){
                if($value['TDID_CODI']=="$tdoc" and $value['TIPO']=="0"){
                    //var_dump($value);
                    if($value['CEDULA']=="$document" or preg_replace('/[^0-9]+/', '', $value['CEDULA'])=="$document"){
                        echo json_encode(filterAnswer($value));
                        return;
                    }else{
                        $length = strlen(preg_replace('/[^0-9]+/', '', $value['CEDULA']));
                        if(!isset($respuesta[$length])){
                            $respuesta[$length] = array($value);
                        }else{
                            $respuesta[$length][] = $value;
                        }

                    }
                }
            }
            //var_dump($respuesta);
            $smallestLen = 5;
            $answer = array('error'=>'No se encuentra');
            for($inicial = strlen( intval($_GET['documento'])); $inicial < (strlen( intval($_GET['documento']))+2);$inicial++){
                if(isset($respuesta[$inicial])){
                    if(count($respuesta[$inicial])==1){
                        echo json_encode(filterAnswer($respuesta[$inicial][0]));
                        return;
                    }else{
                        foreach($respuesta[$inicial] as $item){
                            if(strlen($item['CEDULA'])- strlen( intval($_GET['documento'])) < $smallestLen){
                                $smallestLen = strlen($item['CEDULA'])- strlen( intval($_GET['documento']));
                                $answer = filterAnswer($item);
                            }
                        }
                    }
                }
            }
            echo json_encode($answer);
            return;
        }else{
            echo json_encode(array('error'=>'No se encuentra'));
            return;
        }
    }catch(Exception $e){
        echo json_encode(array());
        return;
    }
}
?>
