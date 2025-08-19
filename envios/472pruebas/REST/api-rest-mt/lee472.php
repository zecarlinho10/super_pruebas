<?
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;

$app = AppFactory::create();

$app->post('/estado', function (Request $request, Response $response) {
    $operacion = null;
    try {
        // Obtener el puerto de la petición
        $parts_url = parse_url($request->getUri());
        $port = $parts_url['port'];
        $history_response = $request->getParsedBody();
        // Validar la estructura de la petición desde Anddes
        if (Validate::validateRequest($request->getParsedBody())) {
            $history_response[FieldsName::ESTADO] = 1;
            // Obtener el id de la organización por el puerto de la petición
            $organizacion_id = OrganizacionModel::obtener_organizacion_id_por_puerto($port);
            if ($organizacion_id == null) {
                $response_data = [
                    "ok" => false,
                    "msg" => "[500] Se ha presentado un error inesperado!",
                    "history" => $history_response
                ];
                return $response->withJson($response_data, 500);
            }
            $idmensaje = $request->getParsedBody()['idmensaje'];
            // Validar si existe el correo en la tabla operacion
            $operacion = OperacionModel::obtener_email_por_idmensaje_y_organizacion_id($idmensaje, $organizacion_id);
            // Si no se encuentra el email se responde un mensaje de error 400
            if ($operacion == null) {
                $response_data = [
                    "ok" => false,
                    "msg" => "[400] No existe el Email que estás buscando!",
                    "history" => $history_response
                ];
                return $response->withJson($response_data, 400);
            }
            // TODO: llamar a la función que realiza el llamado a Anddes, los datos del email están en $operacion
            // Si existe el email se responde un mensaje con código 200
            $response_data = [
                "ok" => true,
                "msg" => "[200] Se creó correctamente!",
                "history" => $history_response
            ];
            return $response->withJson($response_data, 200);
        } else {
            // Si no se cumple con la estructura desde Anddes se retorna error 500
            $history_response[FieldsName::ESTADO] = 1;
            $response_data = [
                "ok" => false,
                "msg" => "[500] Se ha presentado un error inesperado!",
                "history" => $history_response
            ];
            return $response->withJson($response_data, 500);
        }
    } catch (Exception $ex) {
        return $response->withJson(['message' => $ex->getMessage()], 500);
    }
});

$app->run();
?>