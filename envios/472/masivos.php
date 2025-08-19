<?php

//ini_set('display_errors', 1);
session_start();
//error_reporting(7);
//error_reporting(E_ALL);
foreach ($_GET as $key => $valor) ${$key} = $valor;
foreach ($_POST as $key => $valor) ${$key} = $valor;
$ruta_raiz = "../..";
//include "$ruta_raiz/include/tx/sanitize.php";
//require "consume472.php";

$krd = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$usua_doc = $_SESSION["usua_doc"];
$codusuario = $_SESSION["codusuario"];

//header('Content-Type: text/html; charset=ISO-8859-1');

include($ruta_raiz.'/config.php');
include_once "$ruta_raiz/include/tx/Historico.php";
include_once "$ruta_raiz/include/db/ConnectionHandler.php";

$db = new ConnectionHandler("$ruta_raiz");

//$db->conn->debug = true;

function getAdd_UID($Add_UID){
    $doc_uid = substr($Add_UID, 1, 8);
    return $doc_uid;
}


?>


<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>
        <script> 
            (function($) {
                $(document).ready(function(){
                    $("#listar_orden_tecnico").dataTable({
                        "bPaginate": true,
                        "bLengthChange": true,
                        "bFilter": true,
                        "bSort": false,
                        "bScrollCollapse": true,
                        "bInfo": false,
                        "bAutoWidth": true 
                    });
                });
            })(jQuery);             
        </script> 
        
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body >
    <div class="col-sm-12">
        <!-- widget grid -->
        <h2>
            Cargue masivo de certificados Mail 472<br>
        </h2>
        <section id="widget-grid">
            <!-- row -->
            <div class="row">
                <!-- NEW WIDGET START -->
                <article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <!-- Widget ID (each widget will need unique ID)-->
                    <div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">
                        
                        <div class="widget-body no-padding">
                        <div class="table-responsive">
                        <table width="100%" class='table table-bordered' cellspacing="5">
                            <TR>
                                <TD height="30" valign="middle" class='titulos5' align="center">Cargue masivo de certificados Mail 472
                                </td>
                            </tr>
                        </table>
                        <form name="new_product" class="smart-form" action='masivos.php?<?= session_name() . "=" . session_id() .  "&fecha_h=$fechah" ?>' method="post" enctype="multipart/form-data">
                        <center>

                            <table class="table table-bordered table-striped">
                                <!--DWLayoutTable-->
                                
                                <tr>
                                    <TD height="26" >Seleccione Archivo a cargar</TD>
                                    <TD valign="top" align="left" >
                                        <input type="file" name="uploadedFile" />
                                    </TD>
                                </tr>
                                <tr>
                                    <td height="26" colspan="2" valign="top" >
                                        <center>
                                            <INPUT TYPE='submit' name='cargar_certificados' Value='Cargar Certificados' class="btn btn-primary">
                                            </INPUT>
                                        </center>
                                    </td>
                                </tr>
                            </table>
                        </center>
                        </form>

                        <?
                        $cuerpo="";
                            if (isset($_POST['cargar_certificados']) && $_POST['cargar_certificados'] == 'Cargar Certificados'){
                              if (isset($_FILES['uploadedFile']) )
                              {

                                // get details of the uploaded file
                                $fileTmpPath = $_FILES['uploadedFile']['tmp_name'];
                                $fileName = $_FILES['uploadedFile']['name'];
                                $fileSize = $_FILES['uploadedFile']['size'];
                                $fileType = $_FILES['uploadedFile']['type'];
                                $fileNameCmps = explode(".", $fileName);
                                $fileExtension = strtolower(end($fileNameCmps));

                                
                                // sanitize file-name
                                //$newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                                $newFileName = "super.xlsx";

                                // check if file has one of the following extensions
                                
                                      // directory in which the uploaded file will be moved
                                      $uploadFileDir = './';
                                      $dest_path = $uploadFileDir . $newFileName;
                                      //echo "<br>".$dest_path."<br>";
                                      if(move_uploaded_file($fileTmpPath, $dest_path)) 
                                      {
                                        $message ='File is successfully uploaded.';
                                      }
                                      else 
                                      {
                                        $message = 'There was some error moving the file to upload directory. Please make sure the upload directory is writable by web server.';
                                      }
                                
                                require_once 'PHPExcel/Classes/PHPExcel.php';
                                //$archivo = "super.xlsx";
                                $archivo = $newFileName;
                                $inputFileType = PHPExcel_IOFactory::identify($archivo);
                                $objReader = PHPExcel_IOFactory::createReader($inputFileType);
                                $objPHPExcel = $objReader->load($archivo);
                                $sheet = $objPHPExcel->getSheet(0); 
                                $highestRow = $sheet->getHighestRow(); 
                                $highestColumn = $sheet->getHighestColumn();

                                ?>
                                <table class="table table-bordered">
                                      <thead>
                                        <tr>
                                          <th>#</th>
                                          <th>RADICADO</th>
                                          <th>ID CERTIFICADO ENVIO</th>
                                          <th>ACCION</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                <?php
                                $num=0;
                                $asuntoAnterior="";
                                $cRepetidos=0;
                                $historico = new Historico($db);
                                for ($row = 2; $row <= $highestRow; $row++){
                                    $num++;
                                    $filaA=preg_replace("/[^0-9]/", "", $sheet->getCell("A".$row)->getValue());
                                    $filaA=preg_replace("/[^0-9]/", "", $sheet->getCell("A".$row)->getValue());
                                    $radicado=$filaA;
                                    $filaB=$sheet->getCell("B".$row)->getValue();
                                    $filaC=preg_replace("/[^0-9]/", "", $sheet->getCell("C".$row)->getValue());
                                    $filaBmayuscula = trim(strtoupper($filaB));
                                    $isql1 = "update sgd_renv_regenvio
                                              set sgd_renv_planilla = '$filaC'
                                              where radi_nume_sal= '$filaA' and (
                                                (TRIM(UPPER(sgd_renv_mail)) =  '$filaBmayuscula' or TRIM(UPPER(sgd_renv_dir)) =  '$filaBmayuscula')
                                            )";
                                    $bien = $db->conn->query($isql1);
                                    if ($bien){
                                        //if($bien->EOF>0){ 
                                            $retornar = "sentencia sin errores en BD";   
                                            $arrayRad[0]=$radicado;
                                            $historico->insertarHistorico($arrayRad,$dependencia,$codusuario,$dependencia,$codusuario, "Se asocia ID " . $filaB . " de envío C.E.C al radicado.",114);
                                            $sql = "INSERT INTO auditoria_asocia_472 (usuario, radicado, id472, fecha)
                                                    VALUES('$krd', $radicado, '$filaC', now());";    
                                    }
                                    else{
                                        //echo "<br>Error al actualizar registro $num en BD";
                                        $retornar = "Error al actualizar registro $num en BD";
                                        //$retornar = $isql1;
                                    }

                                    $cuerpoTmp="<tr>
                                        <th scope='row'>".$num."</th>
                                            <td>".$filaA."</td>
                                            <td>".$filaC."</td>
                                            <td>".$retornar."</td>";
                                    $cuerpoTmp.="</td>
                                    </tr>";
                                    echo $cuerpoTmp;

                                    
                                }
                                $cuerpoTmp="</tbody>
                                    </table>";
                                echo $cuerpoTmp;
                              }
                              else
                              {
                                $message = 'There is some error in the file upload. Please check the following error.<br>';
                                $message .= 'Error:' . $_FILES['uploadedFile']['error'];
                              }
                             
                            }
                            ?>
                    </div>
                </article>
            </div>
        </section>
    </div>
    </body>
</html>

 