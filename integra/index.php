<?php
session_start();
include_once "../include/tx/classSanitize.php";
require_once("controller/ConsultaController.php");
$consulta= new ConsultaController();
$sanitize = new classSanitize();



$consulta->setUsuarioSession($_SESSION["krd"]);


foreach ($_GET as $key => $valor)  {
    if (is_array($valor)){
        foreach ($valor as $key_ => $valor_) {
            $_GET[$key][$key_] = $sanitize->noSql($valor_);
        }
    }else{
        $_GET[$key] = $sanitize->noSql($valor);
    }
}
foreach ($_POST as $key => $valor) {
    if (is_array($valor)){
        foreach ($valor as $key_ => $valor_) {
            $_POST[$key][$key_] = $sanitize->noSql($valor_);
        }
    }else{
        $_POST[$key] = $sanitize->noSql($valor);
    }
}

if(!empty($_REQUEST["action"])){

    switch ($_REQUEST["action"]){
        
        case "search":
           echo json_encode($consulta->search($_POST));
        break;
        default:
            $consulta->index();
            break;
    }
}else{
    $consulta->index();
}

?>
