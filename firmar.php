<?php
session_start();
/**
 * Programa que firma mecanica los documentos correspondientes a los radicados seleccionados
 * Desarrollado por Lucia Ojeda A. 26 de Agosto de 2019
 * 
 */
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;
$krd            = $_SESSION["krd"];
$dependencia    = $_SESSION["dependencia"];
$usua_doc       = trim($_SESSION["usua_doc"]);
$codusuario     = $_SESSION["codusuario"];
$usua_nomb_compl = $_SESSION["usua_nomb_compl"];
$usua_nomb      = $_SESSION["usua_nomb"];
$digitosDependencia  = $_SESSION["digitosDependencia"];
//if (!$ruta_raiz)
$ruta_raiz = "../../..";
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
        $isql = "SELECT ANEX_NOMB_ARCHIVO FROM ANEXOS WHERE RADI_NUME_SALIDA = $radicadoP";	
        $rsA=$db->query($isql); 
        $anex_nomb_archivo =	trim($rsA->fields['ANEX_NOMB_ARCHIVO']);
        $isql = "SELECT COUNT(SGD_FIRRAD_ID) AS TOTALFIRMAS
                FROM SGD_FIRRAD_FIRMARADS F
                WHERE F.RADI_NUME_RADI = $radicadoP";
        $rsC=$db->query($isql); 
        $totalFirmas =	$rsC->fields['TOTALFIRMAS'];
        /* Contar firmas que hacen falta */
        $isql = "SELECT COUNT(SGD_FIRRAD_ID) AS FIRMASFALTAN
                FROM SGD_FIRRAD_FIRMARADS F
                WHERE F.RADI_NUME_RADI = $radicadoP AND F.usua_nomb_compl is null";
        $rsC=$db->query($isql);    
        $firmasFaltan =	$rsC->fields['FIRMASFALTAN'];
        $nroFirma = $totalFirmas - $firmasFaltan + 1;
        include("$ruta_raiz/include/pyCombinador/combinaFirmas.php");
        /* Registrar en la tabla de control del firmas mecanicas SGD_FIRRAD_FIRMARADS la firma actual*/		
        $fechaFirma = $db->conn->OffsetDate(0,$db->conn->sysTimeStamp);
        $isql = "SELECT SGD_FIRRAD_ID 
                FROM SGD_FIRRAD_FIRMARADS F
                WHERE F.RADI_NUME_RADI = $radicadoP AND F.usua_nomb_compl is null and trim(usua_doc) = '$usua_doc'";
        $rsF=$db->query($isql);    
        while($rsF && !$rsF->EOF) {
					$firradId =	$rsF->fields['SGD_FIRRAD_ID'];
					$isql = "UPDATE SGD_FIRRAD_FIRMARADS set SGD_FIRRAD_FIRMA = '01', USUA_NOMB_COMPL = '$nombrefirmante', SGD_FIRRAD_FECHA =  $fechaFirma WHERE SGD_FIRRAD_ID = $firradId ";			
					$rs=$db->query($isql);			
					$rsF->MoveNext();
        }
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

</body>
</html>
