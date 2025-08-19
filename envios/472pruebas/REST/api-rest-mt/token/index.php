<?php
function base64UrlEncode($data) {
    $urlSafeData = strtr(base64_encode($data), '+/', '-_');
    return rtrim($urlSafeData, '=');
}

$header = array(
    "alg" => "HS256",
    "typ" => "JWT"
);

$payload = array(
    "iss" => "https://tudominio.com",
    "sub" => "usuario123",
    "iat" => time(),
    "exp" => time() + 3600 // Caduca en 1 hora
);

$headerEncoded = base64UrlEncode(json_encode($header));
$payloadEncoded = base64UrlEncode(json_encode($payload));

$signature = hash_hmac('sha256', $headerEncoded . "." . $payloadEncoded, 'tu_clave_secreta', true);
$signatureEncoded = base64UrlEncode($signature);

$token = $headerEncoded . "." . $payloadEncoded . "." . $signatureEncoded;
$respuesta = array(
 "token" => $token
);
echo json_encode($respuesta);

?>
