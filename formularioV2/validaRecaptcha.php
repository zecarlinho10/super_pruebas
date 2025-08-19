<?php
$ruta_raiz = "..";
include "$ruta_raiz/config.php";

try {
  $privateKey = $reCAPTCHA_server_key;
	$tokenResponse = $_POST["grecaptcharesponse"];
  
  $requestCaptcha = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$privateKey&response=$tokenResponse");
  echo $requestCaptcha;
  
} catch (Exception $e) {
  echo $e;
}
?>
