<?php
session_start();
if (!$_SESSION['dependencia']) header ("Location: ../../cerrar_session.php");
/*error_reporting(E_ALL);
ini_set('display_errors', 1);*/
//Esto carga los datos para realizar la conexion a db
include_once '../mainAjax.php';

$return = 0;
if(count($codigosMatrizHabilitar)>0){
    //Seccion para habilitar 
    $codigosMatrizActivar=implode(',',$codigosMatrizHabilitar);
    $sqlHabilitaCRM= "UPDATE sgd_mrd_matrird SET sgd_habilitado_crm=1 WHERE SGD_MRD_CODIGO IN ({$codigosMatrizActivar})";
    
    if($db->conn->Execute($sqlHabilitaCRM)){
        $return = 1;
    }else{
        echo '0';
        die();
    }
}
    if(count($codigosMatrizDeshabilitar)>0){
    //seccion para deshabilitar
    $codigosMatrizDesactivar=implode(',',$codigosMatrizDeshabilitar);
    $sqlDeshabilitaCRM= "UPDATE sgd_mrd_matrird SET sgd_habilitado_crm=0 WHERE SGD_MRD_CODIGO IN ({$codigosMatrizDesactivar})";
    
    if($db->conn->Execute($sqlDeshabilitaCRM)){
        $return = 1;
    }else{
        echo '0';
        die();
    }
    echo '1';
}
