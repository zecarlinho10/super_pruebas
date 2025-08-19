<?php

// Verificar el método de solicitud
//echo "<br>" . $_SERVER['REQUEST_METHOD'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar el tipo de contenido de la solicitud
    //echo "<br>" . $_SERVER['CONTENT_TYPE'];
    if ($_SERVER['CONTENT_TYPE'] === 'application/json') {
        // Obtener los datos del cuerpo de la solicitud
        $jsonData = file_get_contents('php://input');
        
        // Decodificar los datos JSON en un arreglo asociativo
        //echo "<br>jsonData:";
        //var_dump($jsonData);
        $data = json_decode($jsonData, true);
        
        // Verificar si se recibieron los campos requeridos
        //echo "<br>idmensaje:" . $data['idmensaje'];
        //echo "<br>estado:" . $data['estado'];
        //echo "<br>descripcion:" . $data['descripcion'];
        if (isset($data['idmensaje'], $data['estado'], $data['descripcion'])) {
            // Obtener los valores de los campos
            $idmensaje = $data['idmensaje'];
            $estado = $data['estado'];
            $descripcion = $data['descripcion'];
            
            // Realizar el procesamiento de los datos y obtener el resultado
            
            // Aquí puedes realizar la lógica de tu web service y procesar los datos recibidos
            
            // Simulando una respuesta exitosa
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
            
            // Devolver la respuesta en formato JSON
            header('Content-Type: application/json');
            echo json_encode($response);
        } else {
            // Si faltan campos requeridos, devolver una respuesta con error 400
            $response = [
                "ok" => false,
                "msg" => "[400] Faltan campos requeridos en la solicitud!",
                "history" => [
                    "idmensaje" => $idmensaje,
                    "estado" => $estado,
                    "descripcion" => $descripcion,
                    "fecha_evento" => date("Y-m-d H:i")
                ]
            ];
            
            // Devolver la respuesta en formato JSON con código de error 400
            header('HTTP/1.1 400 Bad Request');
            echo json_encode($response);
        }
    } else {
        // Si el tipo de contenido no es JSON, devolver una respuesta con error 400
        $response = [
            "ok" => false,
            "msg" => "[400] Tipo de contenido no válido. Se requiere application/json!",
            "history" => [
                "idmensaje" => $idmensaje,
                "estado" => $estado,
                "descripcion" => $descripcion,
                "fecha_evento" => date("Y-m-d H:i")
            ]
        ];
        
        // Devolver la respuesta en formato JSON con código de error 400
        header('HTTP/1.1 400 Bad Request');
        echo json_encode($response);
    }
} else {
    // Si el método de solicitud no es POST, devolver una respuesta con error 405
    $response = [
        "ok" => false,
        "msg" => "[405] Método no permitido. Se requiere POST!",
        "history" => [
            "idmensaje" => $idmensaje,
            "estado" => $estado,
            "descripcion" => $descripcion,
            "fecha_evento" => date("Y-m-d H:i")
        ]
    ];
    
    // Devolver la respuesta en formato JSON con código de error 405
    header('HTTP/1.1 405 Method Not Allowed');
    echo json_encode($response);
}