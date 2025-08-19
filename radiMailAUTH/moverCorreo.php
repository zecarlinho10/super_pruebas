<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');


use Microsoft\Graph\Graph;
use Microsoft\Graph\Model;
use Microsoft\Graph\Exception\ClientException;

/*
$graph = new Graph();
$myAccessToken = getAccessToken();
$graph->setAccessToken($myAccessToken);
*/

echo "<br>messageId:" . $messageId;

// ID de la carpeta de destino
$destinationFolderId = 'AAMkADhmOTM2MmVkLTkzMzEtNGJjMi1hZTFhLTBiNGJmYTdhNjc5MQAuAAAAAADuyxZdVLAPQaQEJMcLlgyDAQDeVplGZ0tHS5tshNIyIlx7AAAFDP4RAAA=';

// Crear el objeto JSON con los datos de la solicitud
$requestBody = new \stdClass();
$requestBody->destinationId = $destinationFolderId;

// Enviar la solicitud HTTP POST
$response = $graph->createRequest('POST', "/users/d5ee96dc-d696-4f3e-9fd5-8a2f2c910b91/messages/$messageId/move")
    ->attachBody($requestBody)
    ->execute();

// Verificar que el correo electrónico ha sido movido a la carpeta de destino
if ($response->getStatus() === 200) {
    echo 'El correo electrónico ha sido movido exitosamente.';
} else {
    echo 'Ha ocurrido un error al intentar mover el correo electrónico.';
}

?>