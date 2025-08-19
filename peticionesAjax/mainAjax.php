<?php

session_start();
$ruta_raiz=(!isset($ruta_raiz))?"../..":$ruta_raiz;
if (!$_SESSION['dependencia'])
    header ("Location: $ruta_raiz/cerrar_session.php");

// ini_set("display_errors",1);
// error_reporting(E_ALL);

    require_once $ruta_raiz.'/seguridad_sql.php';
    
    foreach ($_GET as $key => $value)  { $_GET[$key] = StringClean($value); }
    foreach ($_POST as $key => $value) { $_POST[$key] = StringClean($value); }
    
    foreach ($_GET as $key => $value)   ${$key} = $value;
    foreach ($_POST as $key => $value)   ${$key} = $value;


define('ADODB_ASSOC_CASE', 1);

include_once    ("$ruta_raiz/include/db/ConnectionHandler.php");

if (!isset($db)) $db = new ConnectionHandler($ruta_raiz);
