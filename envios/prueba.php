<?php

$codigo=$_POST["codigo"];
$codigoDir=$_POST["codigoDir"];

$response = array(
    'codigo' => $codigo,
    'codigoDir' => $codigoDir,
    'message' => $codigo . " - " . $codigoDir
);
echo json_encode($response);

?>
