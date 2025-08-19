<?php

//ini_set("display_errors",1); 
//error_reporting(E_ALL);

session_start();

$ruta_raiz = "../";
if (! $_SESSION['dependencia'] || $_GET['close']) {
    header("Location: $ruta_raiz/login.php");
    echo "<script>parent.frames.location.reload();top.location.reload();</script>";
}


if (!$_SESSION['dependencia']) header ("Location: $ruta_raiz/cerrar_session.php");
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

if (!defined('ADODB_ASSOC_CASE')) define('ADODB_ASSOC_CASE', 1);
include "$ruta_raiz/config.php";
include_once( "$ruta_raiz/include/db/ConnectionHandler.php" );
$db = new ConnectionHandler( "$ruta_raiz" );

$radicado = $_POST['nurad'];

$sql = "
SELECT (
    SELECT COUNT(sgd_spub_codigo)
    FROM radicado
    WHERE radi_nume_radi = '$radicado' AND sgd_spub_codigo <> 0
) +
(
    SELECT COUNT(r2.sgd_spub_codigo)
    FROM radicado r2
    WHERE radi_nume_radi IN (
        SELECT r1.radi_nume_deri
        FROM radicado r1
        WHERE r1.radi_nume_radi = '$radicado'
    ) AND r2.sgd_spub_codigo <> 0
) AS TOTAL";

$total=0;
$rs=$db->query($sql);

//echo $sql;
while(!empty($rs) && !$rs->EOF){ 
	$total= $rs->fields['TOTAL'];
	$rs->MoveNext();
}

if($total>0)
	$respuesta = 'true';
else  $respuesta = 'false';

echo $respuesta;
?>
