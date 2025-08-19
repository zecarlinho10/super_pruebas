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


// $borrador = $_POST["borrador"];


// $clave = $_POST["clave"];

require_once("$ruta_raiz/include/db/ConnectionHandler.php");

$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

$sqlFechaHoy=$db->conn->DBTimeStamp(time());

// echo $lista_borrador;
// echo $clave;
if($clave=='') {

    
    $res = "false";
}else{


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
        
        // echo $isql;
        
        $rsu=$db->query($isql);

        
        if (!$rsu->EOF) {

            // echo "entra";
            $usuf_archivofirma = $rsu->fields["USUF_ARCHIVOFIRMA"] ;
            $encryptado = $usuf_archivofirma;
            $key = $clave;
            // echo "HECHO";
            $desencriptado = decrypt($encryptado,$key);
            $firmados = array();
            $no_firmados = array();
           
            if($desencriptado) {

                    $array = explode(",", $lista_borrador);
                    // var_dump($array);

                    // echo count($array);
                    for ($i=0; $i < count($array); $i++) {
                        if ($array[$i]!='') {


                            // var_dump($array[$i]);
                            $borrador=$array[$i];

                            $sql_ID = " SELECT sgd_firrad_id  as id from sgd_firrad_firmarads sff 
                            where borr_nume_borr = $borrador
                            and usua_doc = '$usua_doc'
                            and sgd_firrad_firma is null
                            ";
                            // echo $sql_ID;

	                        $rsID=$db->query($sql_ID);

                            $id_usuario = $rsID->fields["ID"];

                            // var_dump($id_usuario);

                            if ($id_usuario) {
                            
                                $sql_vobo= "SELECT count(*) as vobo from sgd_firm_firmantes sff2 
                                where anex_codigo = '$borrador'
                                and (tipo_solicitud=1 or tipo_solicitud=3)
                                and estado_vobo = 0";

                                $rsVOBO=$db->query($sql_vobo);
                                $vobo=$rsVOBO->fields["VOBO"];


                                $sql_digital = "SELECT sum(case when firma_digital =1 then 0 else 1 end )   
                                from sgd_firrad_firmarads sff where 
                                borr_nume_borr = $borrador ";

                                $rs_digital=$db->query($sql_digital);
                                $digital=$rs_digital->fields["SUM"];


                                if($vobo=='0' and $digital!='0'){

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
                                            WHERE F.BORR_NUME_BORR = $borrador 
                                            AND F.usua_nomb_compl is null";


                                    $rsC=$db->query($isql);
                                    $firmasFaltan =	$rsC->fields['FIRMASFALTAN'];
                                    $nroFirma = $totalFirmas - $firmasFaltan + 1;

                                                    
                                    /* Registrar en la tabla de control del firmas mecanicas SGD_FIRRAD_FIRMARADS la firma actual*/
                                    $fechaFirma = $db->conn->OffsetDate(0,$db->conn->sysTimeStamp);
                                    $isql = "SELECT SGD_FIRRAD_ID
                                            FROM SGD_FIRRAD_FIRMARADS F
                                            WHERE F.BORR_NUME_BORR = $borrador 
                                            AND F.usua_nomb_compl is null 
                                            and trim(usua_doc) = '$usua_doc'";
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
                        
                                    /* Registra en la tabla SGD_BORR_REVISION la firma electronica*/
                                        
                                    $isqlI = "INSERT INTO sgd_borr_revision (borr_nume_borr,  usua_codi, estado, observacion, fecha,usua_doc )
                                    VALUES($borrador,".$_SESSION['codusuario'].", 'FIRMA ELECTRONICA','$usua_nomb', $sqlFechaHoy,".$usua_doc." )";
                                    $resSqli = $db->conn->query($isqlI);
                            
                                    // echo "$isqlI";
                                    
                                    //echo "<br>el hecho: $isql<br>";

                                    $radicadoP = $borrador;
                                    include("$ruta_raiz/include/pyCombinador/combinaFirmas.php");
                        
                                    // $res .= "$borrador firmado Exitosamente<br>";
                                    // echo "<br>$res";
                                    // $rr= $array($borrador, 'Firmado');

                                    $arr = array('borrador' => $borrador, 'estado' => 'Firmado');
                                    array_push($firmados, $arr);
                                }else{
                                    $arr = array('borrador' => $borrador, 'estado' => 'No se pudo firmar.');
                                
                                    array_push($firmados, $arr);
                                }
                           
                            }else {
                                $arr = array('borrador' => $borrador, 'estado' => 'No se pudo firmar');
                                // $rr= $array($borrador, 'No se pudo Firmar');
                                array_push($firmados, $arr);
                            }

                        }
                        
                        $mensaje= "Resultado Firmas <br>";

                        
                    }

            }else {
                // $res = array("borrador"=>$borrador, "mensaje"=>'' );
                $mensaje = "La Clave De Firma No Coincide Con La Grabada En Su Perfil";
                    
            }
        }else {
        
            // $res = array("borrador"=>$borrador, "mensaje"=>'' );
            $mensaje = "Error Firmando Electrónicamente";
        }



}

// else{
//     $res = array("borrador"=>$borrador, "mensaje"=>'Error Firmando Electrónicamente', );
// }




// $age = array("Peter"=>35, "Ben"=>37, "Joe"=>43);
$res = array("borradores"=>$firmados, "mensaje"=>$mensaje );
echo json_encode($res);
// echo $lista_borrador;

?>