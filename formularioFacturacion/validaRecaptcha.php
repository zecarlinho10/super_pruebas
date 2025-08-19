<?php
$ruta_raiz = "..";
include "$ruta_raiz/config.php";
function file_get_contents_curl($url) {
	    $ch = curl_init();

	        curl_setopt($ch, CURLOPT_AUTOREFERER, TRUE);
	        curl_setopt($ch, CURLOPT_HEADER, 0);
		    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		    curl_setopt($ch, CURLOPT_URL, $url);
		        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);       

		        $data = curl_exec($ch);
			    curl_close($ch);

			    return $data;
}
try {
  $privateKey = $reCAPTCHA_server_key;
	$tokenResponse = $_POST["grecaptcharesponse"];
  
  $requestCaptcha = file_get_contents_curl("https://www.google.com/recaptcha/api/siteverify?secret=$privateKey&response=$tokenResponse");
  echo $requestCaptcha;
} catch (Exception $e) {
  echo $e;
}
?>
