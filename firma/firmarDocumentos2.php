<?php
session_start();
/**
 * Programa que firma mecanica los documentos correspondientes a los radicados seleccionados
 * Desarrollado por Lucia Ojeda A. 1 de Agosto de 2019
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
if (!$ruta_raiz) $ruta_raiz = "..";
require_once("$ruta_raiz/include/db/ConnectionHandler.php");

?>
<html>
<head>
<title>Registro de Firma Mecanica</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="../estilos_totales.css">
<?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>
</head>
<body>
<?php
  $db = new ConnectionHandler($ruta_raiz);
  $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
  $nombrefirmante = $usua_nomb;
      function regresarAPendientes() {
      ?> <table border=0 width=100% class="table table-bordered table-hover dataTable no-footer smart-form">
      <tr>
        <td align=center>
          <a href='cuerpoPendientesFirma.php?<?=session_name()."=".session_id()."$phpsession&orderTipo=desc&orderNo=3&carpeta=8&nomcarpeta=Documentos Para Firma Mecanica &orderTipo=desc&adodb_next_page=1"?>'>
            <input name="CONTINUAR" type="button" class="btn btn-primary" value="CONTINUAR"></a>
        </td>
      </tr>
      </table>
      <?php
    }
  if(!$clavefm) {
    ?>
    <script>
      alert("Debe Digitar Su Clave De Firma Mecanica");
    </script>
    <?php 
    regresarAPendientes();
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
    }else {
         ?> <script>
        alert("No existe registro de su firma mecanica. Vaya a su perfil y cargue el archivo de imagen para su firma mecanica.");
      </script> 
     <?php
     regresarAPendientes();
     return;
    }
    
    
    $desencriptado = decrypt($encryptado,$key);
    if($desencriptado) {
      $imgFirma  = "$ruta_raiz/bodega/datos/firmas/$encryptado"; 
      if (!file_exists($imgFirma)) {
        $msgFirma = "No se encontro el archivo de firma de " . $nombrefirmante;
        echo '<script language="javascript">alert("'.$msgFirma.'");</script>';
        regresarAPendientes();
        return;
      } 
      $num = count($checkValue);  
      //var_dump($checkValue); 
      //Iterador 
      $iR=0;
      while ($iR < $num) { 
        $record_id = key($checkValue); 
        $radicadoP = $record_id;   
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
        //****** Aquí Inicia proceso de conversion a pdf 27 de Agosto de 2019******//
        if($totalFirmas == $nroFirma) {
          $nombrearchivo=$anex_nomb_archivo;
          $rad_salida = trim($radicadoP);
          $dano = substr($rad_salida,0,4);
          $depCrea = ltrim(substr($rad_salida, 4, $digitosDependencia),"0");
          $dirBod = "../bodega/";
          include("../include/convierteWordAPdf.php");
          $isqlH = "update RADICADO set RADI_NUME_HOJA = 1
                    where RADI_NUME_RADI = $rad_salida";
          $rsH = $db->query($isqlH);
        }
        next($checkValue); 
        $iR++;
      }
    }else {
      ?> <script>
        alert("La Clave De Firma No Coincide Con La Grabada En Su Perfil.");
      </script> <?php
      regresarAPendientes();
    }
}
?>

</body>
</html>
