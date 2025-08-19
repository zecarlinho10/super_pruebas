<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

include_once "../seguridad_sql.php";
foreach ($_GET as $key => $value)  { $_GET[$key] = StringClean($value); }
foreach ($_POST as $key => $value) { $_POST[$key] = StringClean($value); }

$seconds=180;
//ini_set('max_execution_time',300);
ini_set('memory_limit','512M');
set_time_limit(180);
//error_reporting(E_ALL);
//ini_set('display_errors', 1);
require_once('ReadMail.class.php');
require_once('RadicarMail.class.php');
$ejecucion=(isset($_GET['manual']) && $_GET['manual']==1)?1:0;
//ini_set('display_errors', 1);
//Instanciamos clase radicar mail
$radiMailObj = new RadicarMail($ejecucion);

//Obtenemos listado de correos configurados para realizar proceso de radicacion
//$radiMailObj->getListMailRadica();
///***************************Aqui va la parte que 
function sendMailNotification($mail, $codigo,$password){
                        $mailDestino=$mail;
                        $asuntoMailRadicado="Radicado N° $radi_nume_radi Supertransporte";
                        $codTx=$codigo;
                        $passwordRadicador=$password;
                        $radicadosSelText=$radi_nume_radi;
                        include("../include/mail/GENERAL.mailInformar.php");
}

function updateHTML($body_tmp,$readMailObj,$radi_nume_radi,$radiMailObj){

    // SE REEMPLAZA fromMail POR EL NUEVO ATRIBUTO TodoDestinos (variable que trae los destinos CC)
      //$state_html=$radiMailObj->convertBodytoPDF($body_tmp,$readMailObj->mail->subject, $radi_nume_radi, $readMailObj->mail->date,$readMailObj->mail->fromMail, $readMailObj->mail->attachments, $readMailObj->mail->from);
    $state_html=$radiMailObj->convertBodytoPDF($body_tmp,$readMailObj->mail->subject, $radi_nume_radi, $readMailObj->mail->date,$readMailObj->TodoDestinos, $readMailObj->mail->attachments, $readMailObj->mail->from);

       return $state_html;
}


function updateData($radiMailObj,$radi_nume_radi,$state,$readMailObj){
    if(intval($state)==1 && count($readMailObj->mail->attachments)>0){
        $radiMailObj->update_annex=true; 
        $annex = $radiMailObj->createAttachments($radi_nume_radi,$readMailObj->mail->attachments,"");
        if (count($annex['sucess'])>0){
            echo "<br>-Para el radicado {$radi_nume_radi} se crearon correctamente los anexos ".implode(',',$annex['sucess'])."\n";
                 // $state=;
        }

        //Imprimimos mensaje de error de los anexos que no se pudieron crear
        if (count($annex['fail'])>0){
            echo "<br>-Fallo para el radicado {$radi_nume_radi} al crear los anexos ".implode(',',$annex['fail'])." \n";
            // $state_errors=true; 
        }
 
    }else{
        $state=2;
    }
    if(count($annex['sucess'])>0){
        $state=2;
    }
    return intval($state);
}

//----------------------------//

include_once "./leeCorreosAUTH.php";

 $readMailObj = new ReadMail();

    //Asignamos datos de conexion
    $readMailObj->host           = trim($mailObj->mail_host);
    $readMailObj->username       = $mailObj->mail_user;
    $readMailObj->password       = $mailObj->mail_pass;

        try{
            $asunto=$subject;
            echo "<br>***********Aqui va el asunto************";  
            echo "<br>" . $asunto;
            echo "<br>*******************";
            $origin=$remitente;
            echo "<br>********Aqui va la verificacion de repitencia*************";
            var_dump(strlen($eml_str));
            echo "<br>";

                $correoRadicador=$readMailObj->username;
                echo "<br>";                  
                ///$destinatario = $radiMailObj->getInfoDestinatario($readMailObj,$penultimoRemitente);
                $destinatario = $radiMailObj->getInfoDestinatario($remitente,$remitente);
                echo "<br>: remitente:" . $remitente;
                ///$asu=$readMailObj->mail->subject;
                $asu=$asunto;
                ///$radi_usua_actu = $radiMailObj->getDestinatario($mailObj->mail_id);//$mailObj->mail;                                                      
                $radi_usua_actu = $radiMailObj->getDestinatario(1);
                //exit;                 
                ///$data_radicado = $radiMailObj->radicarDocumento($destinatario,$asu,$radi_usua_actu,$readMailObj->mail->body,$readMailObj->mail->fromMail,$readMailObj->mail->ccaddress,$correoRadicador);
                $data_radicado = $radiMailObj->radicarDocumento($destinatario,$asu,$radi_usua_actu,$body,$remitente,$cc,$correoRadicador);
                $codTx=43;            
                echo "<br>****HIZO UN RADICADO***:";// . var_dump($data_radicado); 


                echo "<br>";
                if(count($data_radicado)==2 && $data_radicado[1]=="invalid"){    
         
                }else{
                    $radi_nume_radi=$data_radicado[0];
                    //$mailDestino=$readMailObj->mail->fromMail;
                    echo "<br>todos los destinos:" . $readMailObj->TodoDestinos;
                    $mailDestino=$readMailObj->TodoDestinos;
                    $asuntoMailRadicado="Radicado N° $radi_nume_radi Supertransporte";
                    $cuerpo = "Acuse de recibo

Asunto: Radicado N°".$radi_nume_radi."  Supertransporte

En atención a su solicitud nos permitimos informar que este documento ha sido radicado el día de hoy bajo el N°: ".$radi_nume_radi." con código de verificacion:".$radiMailObj->getDigitoVerificion($radi_nume_radi)."  Y debidamente direccionado para su respectivo trámite.

Para hacerle seguimiento a su solicitud o saber el estado de esta, se puede comunicar al teléfono 018000915615 opción 4 o a través de la página web https://orfeo.supertransporte.gov.co/consultaWeb/. Este correo ha sido generado por un canal exclusivo de radicación; por favor NO responda al mismo ya que no podrá ser gestionado.

 

Grupo Gestion Documental
SUPERTRANSPORTE


Aviso de Privacidad
Los datos recepcionados por la SUPERINTENDENCIA DE TRANSPORTE serán utilizados para adelantar los trámites y servicios propios de la entidad, conforme a lo previsto en el Decreto 2409 de 2018. Su información personal siempre será tratada de manera adecuada, respetando la confidencialidad necesaria en cumplimiento a lo dispuesto en la Ley 1581 de 2012 - Régimen de Protección de Datos Personales y demás normas concordantes.

La información contenida en este mensaje, y sus anexos, tiene carácter confidencial y esta dirigida únicamente al destinatario de la misma y solo podrá ser usada por este. Si el lector de este mensaje no es el destinatario del mismo, se le notifica que cualquier copia o distribución de este se encuentra totalmente prohibida. Si usted ha recibido este mensaje por error, por favor notifique inmediatamente al remitente por este mismo medio y borre el mensaje de su sistema. Las opiniones que contenga este mensaje son exclusivas de su autor y no necesariamente representan la opinión oficial de la Superintendencia de Transporte. The information contained in this message and in any electronic files annexed thereto is confidential, and is intended for the use of the individual or entity to which it is addressed. If the reader of this message is not the intended recipient, you are hereby notified that retention, dissemination, distribution or copying of this e-mail is strictly prohibited. If you received this e-mail in error, please notify the sender immediately and destroy the original. Any opinions contained in this message are exclusive of its author and not necessarily represent the official position of superintendence of Transportation.";



                    $passwordRadicador=$readMailObj->password;
                    $radicadosSelText=$radi_nume_radi;                                    
                    echo "<br>****envia correo***"; 
                    //  sendMailNotification($readMailObj->mail->fromMail, $codTx,$readMailObj->password);
                    // Procedemos a crear el archivo eml del correo

                    echo "<br>Destinos: " . var_dump($conCopia);
                    include("./enviar/notificaAUTH.php");
                    //enviaNotificacion($asuntoMailRadicado,$cuerpo,$remitente);

                    $time = time();
                    echo "<br>" . date("d-m-Y (H:i:s)", $time);
                    //$path_eml=$radiMailObj->createEMLFile($readMailObj->getImap(),$readMailObj->mail->number,$radi_nume_radi,$radCheck[2]);
                    $path_eml=$radiMailObj->createEMLFile($content,$readMailObj->mail->number,$radi_nume_radi);
                    echo "<br>***********ACTUALIZANDO PERSISTENCIA EML*************"; 
                    usleep(45000);
                       
                    if (!strstr($radi_nume_radi,'Error') && $radi_nume_radi != ''  && $radi_nume_radi != 0){
                        //Grabamos relacion radicado mail creado

                        echo "<br>parametros relacion:" . $radi_nume_radi . "---" . $readMailObj->mail->number. "---1---" . $radi_usua_actu. "---1---" . $remitente. "---" . $asu. "---1---" . $path_eml;
                        if ($radiMailObj->saveRelationEmailRad($radi_nume_radi,$readMailObj->mail->number,1,$radi_usua_actu,"1",$remitente,$asu,1,$path_eml)){
                            //Imprimimos notificacion
                            echo "ENTRA.....";
                            $time = time();
                            echo "<br>" . date("d-m-Y (H:i:s)", $time);
                            
                            $countEvent++;
                            echo $readMailObj->lastNumberMail;
                            //Finalizamos movimientos de correos
                            //$db->conn->debug=true;                    
                            $state_errors=false;
                            $state_body=updateHTML($body,$readMailObj, $radi_nume_radi,$radiMailObj);
                            ///echo "<br>cuenta anexos" . count($readMailObj->mail->attachments);      
                            echo "<br>cuenta anexos:" . count($archivos);     
                            echo "<br>extension:" . $archivos[0]["extension"] . "<br>";
                            //Creamos los anexos del correo         
                            $radiMailObj->update_annex=false;   

                            ///$annex = $radiMailObj->createAttachments($radi_nume_radi,$readMailObj->mail->attachments,$mailObj->mail);
                            //echo "<br>archivos:" . var_dump($archivos);
                            echo "<br>cuena anexos funcion:" . $annex = $radiMailObj->createAttachmentsAUTH($radi_nume_radi,$archivos);
                            include("./moverCorreo.php");
                            //Imprimimos mensaje de exito de los anexos creados correctamente
                    
                            $radiMailObj->dateMail=$readMailObj->mail->date;   
                            ///$radiMailObj->createImageRadi($data_radicado[0],$data_radicado[1],$data_radicado[2],$readMailObj->mail->from,$data_radicado[4],$data_radicado[5]);

                            echo "<br>createImageRadi:" . $radi_nume_radi . "---" . $body . "---" . $subject . "---" . $remitente . "---" . $body;
                            $radiMailObj->createImageRadi($radi_nume_radi,$body,$subject,"CLASIFICADOR",$remitente, count($archivos)); 
                            echo "<br>lo crea...";
                                
                        }
                    }
                }
//////////////////////////////////
            ///}                 
        }catch(Exception $e){
            ///continue;
            echo $e;
        }
    //}                               

    echo "<br>";
    unset($countBase);
    unset($countEvent); 
    //unset($db);
    unset($radiMailObj);
    unset($body_html);
    unset($radCheck);
    $time = time();
    echo "<br>date:" . date("d-m-Y (H:i:s)", $time);
  
    
    unset($readMailObj);   
   // break;
//}
echo "<br>*****SALIDAD DE LA ITERACION*********";
ini_set('memory_limit','1M');
exit(); 

?>
