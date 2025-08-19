<?php

// Comprobar que la solicitud sea de tipo POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Comprobar que el tipo de contenido sea application/json
    if ($_SERVER['CONTENT_TYPE'] === 'application/json') {
        // Obtener los datos JSON de la solicitud
        $jsonData = file_get_contents('php://input');
        $data = json_decode($jsonData, true);

        // Verificar si se proporciona el campo 'idmensaje' en los datos JSON
        if (isset($data['idmensaje'])) {
            // Obtener los datos necesarios
            $idmensaje = $data['idmensaje'];
            $estado = $data['estado'];
            $descripcion = $data['descripcion'];

            // Crear la respuesta exitosa
            $response = [
                "ok" => true,
                "msg" => "[200] Se creó Correctamente!",
                "history" => [
                    "idmensaje" => $idmensaje,
                    "estado" => $estado,
                    "descripcion" => $descripcion,
                    "fecha_evento" => date("Y-m-d H:i")
                ]
            ];

            // Incluir la lógica para obtener el token (reemplaza con tu propia lógica)
            include_once "./obtenerTokenPruebas.php";
            $binaryData = base64_decode($hash);
            $fileName = $idmensaje . '.pdf';
            $filePath = '../../bodega/tmp/' . $fileName;
            file_put_contents($filePath, $binaryData);

            // Establecer el encabezado de respuesta JSON
            header('Content-Type: application/json');
            // Devolver la respuesta en formato JSON
            echo json_encode($response);
        } else {
            // Si faltan campos requeridos, devolver una respuesta con error 400
            respondWithBadRequest("[400] Faltan campos requeridos en la solicitud!");
        }
    } else {
        // Si el tipo de contenido no es JSON, devolver una respuesta con error 400
        respondWithBadRequest("[400] Tipo de contenido no válido. Se requiere application/json!");
    }
} else {
    // Si el método de solicitud no es POST, devolver una respuesta con error 405
    respondWithMethodNotAllowed("[405] Método no permitido. Se requiere POST!");
}

// Función para responder con un error 400
function respondWithBadRequest($message) {
    $response = [
        "ok" => false,
        "msg" => $message,
        "history" => [
            "fecha_evento" => date("Y-m-d H:i")
        ]
    ];

    header('HTTP/1.1 400 Bad Request');
    echo json_encode($response);
    exit();
}

// Función para responder con un error 405
function respondWithMethodNotAllowed($message) {
    $response = [
        "ok" => false,
        "msg" => $message,
        "history" => [
            "fecha_evento" => date("Y-m-d H:i")
        ]
    ];

    header('HTTP/1.1 405 Method Not Allowed');
    echo json_encode($response);
    exit();
}
