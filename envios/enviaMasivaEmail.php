<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

session_start();
$ruta_raiz = "..";
if (!$_SESSION['dependencia'])
	header ("Location: $ruta_raiz/cerrar_session.php");
$krd         = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$usua_doc    = $_SESSION["usua_doc"];
$codusuario  = $_SESSION["codusuario"];

include_once $ruta_raiz . "/include/tx/Envio.php";
include $ruta_raiz."/include/tx/Tx.php";
include_once "$ruta_raiz/include/db/ConnectionHandler.php";
$db = new ConnectionHandler($ruta_raiz);
$envio = new Envio($db);
$tx = new Tx($db);

$db = new ConnectionHandler("$ruta_raiz");
//$db->conn->debug=true;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <title>Envio masivos</title>
    <!-- Aquí puedes incluir cualquier otro contenido necesario, como CSS o scripts adicionales -->
</head>
<body>
<!-- El resto de tu contenido HTML aquí -->
    <script>
        // Definición de la función JavaScript
        function miFuncion(param1, param2) {
            // Hacer algo con los parámetros, por ejemplo, mostrar una alerta
            alert("Parámetro 1: " + param1 + ", Parámetro 2: " + param2);
        }
    </script>
    <script type="text/javascript">
		//document.getElementById('Enviar').style.display = 'none';
		function digitalSending(codigo,codigoDir){

			$.ajax({
			url:   'responseEnvioMasivasE-mail.php',
			//url:   './472/consumeCertificado.php',
			//url:   'prueba.php',
				type:  'post',
				data: {
				"codigo":codigo,
				"codigoDir":codigoDir
			},
			dataType: 'json',
			beforeSend: function () {
				
			},
				success:  function (response) {
					console.log(response.message);
			    	alert(response['message']);
				}
			});
		}
	</script>

	<?
		foreach ($_POST['checkValue'] as $key => $value) {
			$partes = explode("_", $key);
			if(count($partes) > 1) {
			    $radicado = $partes[0]; 
			    $sql="select sgd_dir_codigo as HID_CODIGO_DIR
					  from sgd_dir_drecciones 
					  where radi_nume_radi = '$radicado'";
				//$db->conn->debug=true;
				$rs = $db->query($sql);
				while(!$rs->EOF){
					$codigoDir = $rs->fields["HID_CODIGO_DIR"];
					echo "<script>digitalSending('$radicado', '$codigoDir');</script>";
					$rs->MoveNext();
				}
				echo "<br>RADICADO:" . $radicado . " - codigoDir:" . $codigoDir;
			} else {
			    echo "La cadena no tiene el formato esperado.";
			}
		}


	?>

</body>
</html>

