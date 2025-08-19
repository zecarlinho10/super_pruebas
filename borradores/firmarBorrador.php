<?php
session_start();
/*
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
/*
/**
 * Programa que firma mecanica un borrador
 * Desarrollado por Lucia Ojeda A. 28 de Agosto de 2019
 *
 */
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
//die(var_dump($_SESSION));
$krd            = $_SESSION["krd"];
$dependencia    = $_SESSION["dependencia"];
$usua_doc       = trim($_SESSION["usua_doc"]);
$codusuario     = $_SESSION["codusuario"];
$usua_nomb_compl = $_SESSION["usua_nomb_compl"];
$usua_nomb      = $_SESSION["usua_nomb"];
$digitosDependencia  = $_SESSION["digitosDependencia"];
//if (!$ruta_raiz)
$ruta_raiz = "..";

require_once("$ruta_raiz/include/db/ConnectionHandler.php");
?>
<html>
<head>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="../estilos_totales.css">
</head>
<body>
<?php

  $db = new ConnectionHandler($ruta_raiz);
  $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
  //$db->conn->debug = true;
  $nombrefirmante = trim($usua_nomb);
  if(!$clavefm) {
    ?>
    <script>
      alert("Debe Digitar Su Clave De Firma Mecanica");
    </script>
    <?php
  }else {
    /**
    * function to decrypt
    * @param string $data
    * @param string $key
    */
    function decrypt($data,$key)
    {
        list($encrypted_data, $iv) = explode('::', base64_decode($data), 2);
        return openssl_decrypt($encrypted_data, 'aes-256-cbc', $key, 0, $iv);
    }


    		/*buscar firma*/
	  $isql = "select * from usuf_firma where usua_login='$krd'";
    $rsu=$db->query($isql);
    if (!$rsu->EOF) {
      $usuf_archivofirma = $rsu->fields["USUF_ARCHIVOFIRMA"] ;
      $encryptado = $usuf_archivofirma;
      $key = $clavefm;

    $desencriptado = decrypt($encryptado,$key);
    if($desencriptado) {
        $anex_nomb_archivo = $radicadoP . ".docx";
        $isql = "SELECT COUNT(SGD_FIRRAD_ID) AS TOTALFIRMAS
                FROM SGD_FIRRAD_FIRMARADS F
                WHERE F.BORR_NUME_BORR = $radicadoP";
        $rsC=$db->query($isql);
        $totalFirmas =	$rsC->fields['TOTALFIRMAS'];
        /* Contar firmas que hacen falta */
        $isql = "SELECT COUNT(SGD_FIRRAD_ID) AS FIRMASFALTAN
                FROM SGD_FIRRAD_FIRMARADS F
                WHERE F.BORR_NUME_BORR = $radicadoP AND F.usua_nomb_compl is null";
        $rsC=$db->query($isql);
        $firmasFaltan =	$rsC->fields['FIRMASFALTAN'];
        $nroFirma = $totalFirmas - $firmasFaltan + 1;

        /* Registrar en la tabla de control del firmas mecanicas SGD_FIRRAD_FIRMARADS la firma actual*/
        $fechaFirma = $db->conn->OffsetDate(0,$db->conn->sysTimeStamp);
        $isql = "SELECT SGD_FIRRAD_ID
                FROM SGD_FIRRAD_FIRMARADS F
                WHERE F.BORR_NUME_BORR = $radicadoP AND F.usua_nomb_compl is null and trim(usua_doc) = '$usua_doc'";
        $rsF=$db->query($isql);
        while($rsF && !$rsF->EOF) {
					$firradId =	$rsF->fields['SGD_FIRRAD_ID'];
					$isql = "UPDATE SGD_FIRRAD_FIRMARADS set SGD_FIRRAD_FIRMA = '1', USUA_NOMB_COMPL = '$nombrefirmante', SGD_FIRRAD_FECHA =  $fechaFirma WHERE SGD_FIRRAD_ID = $firradId ";
					$rs=$db->query($isql);
					$rsF->MoveNext();
        }
        
        //echo "<br>el hecho: $isql<br>";
        include("$ruta_raiz/include/pyCombinador/combinaFirmas.php");
    }else {
      ?> <script>
        alert("La Clave De Firma No Coincide Con La Grabada En Su Perfil.");
      </script> <?php
    }
  }else {
    ?> <script>
        alert("No se encontró firma para el usuario firmante.");
      </script> <?php
  }
}
?>
    <script>
    window.opener.document.form2.submit();
    window.close();
    </script>
</body>
</html>
