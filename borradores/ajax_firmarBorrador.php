<?php
session_start();
$ruta_raiz = '..';

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

$krd            = $_SESSION["krd"];
$dependencia    = $_SESSION["dependencia"];
$usua_doc       = trim($_SESSION["usua_doc"]);
$codusuario     = $_SESSION["codusuario"];
$usua_nomb_compl = $_SESSION["usua_nomb_compl"];
$usua_nomb      = $_SESSION["usua_nomb"];
$digitosDependencia  = $_SESSION["digitosDependencia"];
$nombrefirmante = trim($usua_nomb);


$borrador = $_POST["borrador"];
$radicadoP = $borrador;

// $clave = $_POST["clave"];

require_once("$ruta_raiz/include/db/ConnectionHandler.php");

$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

$sqlFechaHoy=$db->conn->DBTimeStamp(time());


if($clave=='' and $sinClave==false) {

    
    $res = "false";
}else{
    // $res = "$clave";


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
        $key = $clave;
  
        $desencriptado = decrypt($encryptado,$key);

        // var_dump($desencriptado);
        if($desencriptado or $sinClave=='true') {

            $anex_nomb_archivo = $borrador . ".docx";
            $isql = "SELECT COUNT(SGD_FIRRAD_ID) AS TOTALFIRMAS
                    FROM SGD_FIRRAD_FIRMARADS F
                    WHERE F.BORR_NUME_BORR = $borrador";
    
                    // echo "sel: $isql";
            $rsC=$db->query($isql);
            $totalFirmas =	$rsC->fields['TOTALFIRMAS'];

            /* Contar firmas que hacen falta */
            $isql = "SELECT COUNT(SGD_FIRRAD_ID) AS FIRMASFALTAN
                  FROM SGD_FIRRAD_FIRMARADS F
                  WHERE F.BORR_NUME_BORR = $borrador AND F.usua_nomb_compl is null";


            $rsC=$db->query($isql);
            $firmasFaltan =	$rsC->fields['FIRMASFALTAN'];
            $nroFirma = $totalFirmas - $firmasFaltan + 1;
          
            /* Registrar en la tabla de control del firmas mecanicas SGD_FIRRAD_FIRMARADS la firma actual*/
            $fechaFirma = $db->conn->OffsetDate(0,$db->conn->sysTimeStamp);
            $isql = "SELECT SGD_FIRRAD_ID
                    FROM SGD_FIRRAD_FIRMARADS F
                    WHERE F.BORR_NUME_BORR = $borrador AND F.usua_nomb_compl is null and trim(usua_doc) = '$usua_doc'";
            $rsF=$db->query($isql);

            while($rsF && !$rsF->EOF) {
                        $firradId =	$rsF->fields['SGD_FIRRAD_ID'];
                        $isql = "UPDATE SGD_FIRRAD_FIRMARADS set 
                        SGD_FIRRAD_FIRMA = '1', 
                        USUA_NOMB_COMPL = '$nombrefirmante', 
                        SGD_FIRRAD_FECHA =  $fechaFirma 
                        WHERE SGD_FIRRAD_ID = $firradId ";

                        $rs=$db->query($isql);
                        $rsF->MoveNext();
            }
  
            /* Registra en la tabla SGD_BORR_REVISION la firma digital*/
                
            $isqlI = "INSERT INTO sgd_borr_revision (borr_nume_borr,  usua_codi, estado, observacion, fecha,usua_doc )
            VALUES($borrador,".$_SESSION['codusuario'].", 'FIRMA ELECTRONICA','$usua_nomb', $sqlFechaHoy,".$usua_doc." )";
            $resSqli = $db->conn->query($isqlI);
    
            // echo "$isqlI";
            
            //echo "<br>el hecho: $isql<br>";
            include("$ruta_raiz/include/pyCombinador/combinaFirmas.php");
  
            $res = "$borrador firmado Exitosamente";
            $res = array("borrador"=>$borrador, "mensaje"=>'Firmado exitosamente.', );
  
  
        }else {
            $res = array("borrador"=>$borrador, "mensaje"=>'La Clave De Firma No Coincide Con La Grabada En Su Perfil' );
            
            
        }
    }else {
      
        $res = array("borrador"=>$borrador, "mensaje"=>'Error Firmando Electrónicamente', );
       
    }



}

// else{
//     $res = array("borrador"=>$borrador, "mensaje"=>'Error Firmando Electrónicamente', );
// }




// $age = array("Peter"=>35, "Ben"=>37, "Joe"=>43);

echo json_encode($res);

?>