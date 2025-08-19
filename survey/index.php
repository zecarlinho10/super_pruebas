<?php
session_start();
$ruta_raiz = "..";
if(!$_SESSION['dependencia'])
    header("Location: $ruta_raiz/cerrar_session.php");
//Incluimos el FrontController
require 'controller/FrontController.php';
//Lo iniciamos con su método estático main.

FrontController::main();

?>
