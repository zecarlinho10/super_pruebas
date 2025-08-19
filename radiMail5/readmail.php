<?php
include_once "../seguridad_sql.php";
//foreach ($_GET as $key => $value)  { $_GET[$key] = StringClean($value); }
//foreach ($_POST as $key => $value) { $_POST[$key] = StringClean($value); }


#ini_set('max_execution_time',600);
ini_set('memory_limit','512M');
//error_reporting(E_ALL);
//ini_set('display_errors', 1);
require_once('ReadMail.class.php');
require_once('RadicarMail.class.php');
$ejecucion=(isset($_GET['manual']) && $_GET['manual']==1)?1:0;
//ini_set('display_errors', 1);
//Instanciamos clase radicar mail
$radiMailObj = new RadicarMail($ejecucion);

//Obtenemos listado de correos configurados para realizar proceso de radicacion
$radiMailObj->getListMailRadica();
///***************************Aqui va la parte que 
function sendMailNotification($mail, $codigo,$password,$radi_nume_radi,$mailSource){
                        $mailDestino=$mail;
                        $asuntoMailRadicado="Radicado N° $radi_nume_radi Supertransporte";
                        $codTx=$codigo;
                        echo "****EL CODIGO VA POR AQUI JEJEJE*****";
                        $passwordRadicador=$password;
                        $correoRadicador=$mailSource; 
                        echo "************************";
                        $radicadosSelText=$radi_nume_radi;
                        $db = new ConnectionHandler("..");
                        include("../include/mail/GENERAL.mailInformar.php");
}
function checkId($uid,$number,$connection){
    $num=($number>1)?$number-1:$number; 
    $uid_last=imap_uid($connection, $num);
    $val=($uid==$uid_last && $number>1)?false:true;
    return $val;

}
function load_Attachments($radiMailObj, $attachments, $mail, $radi_nume_radi){
    //$radiMailObj->update_annex=false;                  
    $annex = $radiMailObj->createAttachments($radi_nume_radi,$attachments,$mail);
    //Imprimimos mensaje de exito de los anexos creados correctamente
    
                      if (count($annex['sucess'])>0)
    {
        echo "-Para el radicado {$radi_nume_radi} se crearon correctamente los anexos ".implode(',',$annex['sucess'])."\n";
            $state_errors=false;
                       }

    //Imprimimos mensaje de error de los anexos que no se pudieron crear
    if (count($annex['fail'])>0)
    {
        echo "-Fallo para el radicado {$radi_nume_radi} al crear los anexos ".implode(',',$annex['fail'])." \n";
            $state_errors=true;	
    }
   return $state_errors;
}
function saveBody($readMailObj, $radiMailObj){

                                  $bodyHtml=$readMailObj->loadMiMeBody();
//echo "CUERPO PREVIO MODIFICADO";
                                   $body_tmp=$readMailObj->getBody();
                                   var_dump(strlen($body_tmp));
                                  
                                 //Actualiza el cuerpo del correo como anexo//
                                 $state_html=false;                              
				   if(strlen($body_tmp)>0){
					   $state_html=true;
                                 }                              
return [$state_html, $body_tmp];

}

function updateBody($subject,$date,$fromMail,$from,$attachments,$radiMailObj, $radi_nume_radi,$body){
    $body_tmp=$body;
    $state_html=$radiMailObj->convertBodytoPDF($body_tmp,$subject,$radi_nume_radi, $date, $fromMail, $attachments, $from);
    
return $state_html;
}

function updateData($radiMailObj,$radi_nume_radi,$state,$readMailObj){
   if(intval($state)==1 && count($readMailObj->mail->attachments)>0){
      $radiMailObj->update_annex=true; 
      $annex = $radiMailObj->createAttachments($radi_nume_radi,$readMailObj->mail->attachments,"");
      if (count($annex['sucess'])>0)
      {
          echo "-Para el radicado {$radi_nume_radi} se crearon correctamente los anexos ".implode(',',$annex['sucess'])."\n";
             // $state=;
    }

      //Imprimimos mensaje de error de los anexos que no se pudieron crear
      if (count($annex['fail'])>0)
      {
          echo "-Fallo para el radicado {$radi_nume_radi} al crear los anexos ".implode(',',$annex['fail'])." \n";
             // $state_errors=true;	
      }
 
    }else{

         $state=2;
    }
   if(count($annex['sucess'])>0){

      $state=2;
   };
  return intval($state);
}



//----------------------------//
//Iteramos
foreach($radiMailObj->mailList as $mailObj)
{
    if(!$mailObj->mail_dest_alt){
        continue;
    }
	//Instanciamos clase
	$readMailObj = new ReadMail();

	//Asignamos datos de conexion
	$readMailObj->host           = trim($mailObj->mail_host);
	$readMailObj->username       = $mailObj->mail_user;
	$readMailObj->password       = $mailObj->mail_pass;
	
       	
	$pos = strpos($readMailObj->host, '}');
	$pos++;
	$readMailObj->hostAddres=(substr($readMailObj->host,0,$pos))?substr($readMailObj->host,0,$pos):'{imap-mail.outlook.com:993/ssl/novalidate-cert}';
    
//	echo $readMailObj->hostAddres;
	$readMailObj->connectMail();
        echo $readMailObj->connectMail();	
        if($readMailObj->validate != 1){
		$time = time();
        echo date("d-m-Y (H:i:s)", $time);
	    echo " Error al abrir correo ".$mailObj->mail_user."\n";
		continue;
             		
	}
	//echo $readMailObj->hostAddres;
	//Cargamos id del ultimo correo recibido
	$readMailObj->loadNumberLastMail();

        //echo $readMailObj->lastNumberMail;	
	
    $contador=0;
    echo $readMailObj->lastNumberMail;	
	if($readMailObj->lastNumberMail>0){
        //Verificamos existencia de buzon RADICADOS para crearlo
        if(!$readMailObj->existenciaCarpeta()){
            $readMailObj->creaCarpeta();//Creamos buzon RADICADOS
        }
    }
   $flagRemove=array(); 
   $countEvent=0;
   $countBase=0;
   for($numberMail=1;$numberMail<=$readMailObj->lastNumberMail && $countBase<=20;$numberMail++)
    {
    	$chequeoMails = imap_mailboxmsginfo($readMailObj->getImap());
	echo $cheoqueoMails;
           $countEvent++;
           $countBase++;
           $nroCorreosInicial = $chequeoMails->Nmsgs;
		if($nroCorreosInicial<0){
			break;
		}
		//Definimos badera de si se debe radicar en false
		$flagRadicar = false;

                echo $readMailObj->mail->fromMail;
		//Asignamos correo a obtener informacion
		$readMailObj->mail->number = $numberMail;
 	        if(!$readMailObj->loadMail()){
		    $time = time();
		    echo date("d-m-Y (H:i:s)", $time);
		    echo " Error al contenido de correo en ".$mailObj->mail_user."\n";
		    break;
		}
               
              $penultimoRemitente=$radiMailObj->buscarCorreo($readMailObj->mail->body2,0);
		if(trim($penultimoRemitente)==''){
		    $penultimoRemitente=$radiMailObj->buscarCorreo($readMailObj->mail->body,1);
		    //metodo 3
		    if(trim($penultimoRemitente)==''){
		        $penultimoRemitente=$radiMailObj->buscarCorreo($readMailObj->mail->body,0);
		    }
		}
                echo $penultimoRemitente;
		$subject_words = (count($mailObj->mail_subject_filter)!=0)?explode(' ',$readMailObj->mail->subject):array();
	        if (count($mailObj->mail_subject_filter)==0) $flagRadicar = true;

         	//echo $readMailObj->mail->subject;
               // ec$subject_words);
                foreach ($subject_words as $sw)
		{
			//Validamos si alguna de las palabras del filtro se encuentra en el asunto si es asi,
			//rompemos bucle de palabras del asunto y encendemos bandera para realizar radicacion del mensaje en iteracion
			if(in_array($sw, $mailObj->mail_subject_filter))
			{
				$flagRadicar = true;
				break;
			}
		}

		try{

			if(!imap_check($readMailObj->getImap())){
			   
				break;
			
			}	
               ///Validamos remitente y ausnto
               $asunto=$readMailObj->mail->subject;
               //$asunto=trim($asunto);
               $origin=$readMailObj->mail->fromMail;
              // var_dump(imap_savebody($readMailObj->getImap(), "tmp.eml", 1));
              // die();   
              $state_body=saveBody($readMailObj, $radiMailObj);
        echo "****************CUERPO************";
      
        echo "********EL TAMAÑO DEL BODY ES****************";
         var_dump(strlen($state_body[1]));
        echo "************************";


               $radCheck=$radiMailObj->validRadicado($origin,$asunto,$readMailObj); 
             var_dump($radCheck[0]);
             if($radCheck[0]!="" && strlen($radCheck[0])==14){
                    $flag_rad=false;
                    //$flag_state=updateData($radiMailObj, $radCheck[0],$radCheck[1],$readMailObj);
                    $radiMailObj->update_annex=false;
                  
                   
                                     
                   $radiMailObj->array_mail[]=["state" => true, 
                                               "id" => $readMailObj->mail->number, 
                                               "uid" => $uid, "fromMail" => $readMailObj->mail->fromMail, 
                                               "subject" => $asunto, "radicado" => $radCheck[0], 
                                               "attachments" => $readMailObj->mail->attachments, 
                                               "html" => $state_body[1], 
                                               "eml" => $radCheck[2], 
                                               "type" => "update"];                                   

                  // if(imap_delete($readMailObj->getImap(),$readMailObj->mail->number)){
           //  }
                    
              }else if($radCheck[0]=="" && $radCheck[1]=="1"){
                   $flag_rad=false;
              }else{
                    $flag_rad=true;     

              }
              //Aqui se validad el tipo de anexo
            // $flag_anex_valid=$radiMailObj->validFile($readMailObj->mail->attachments);
	     //
         echo "*****************AQUI VA EL EML OPTENIDO*************";
         var_dump(strlen($radCheck[2])); 

        echo "************************************"; 
         $uid=imap_uid($readMailObj->getImap(),$readMailObj->mail->number);
         $state_uid=checkId($uid,$readMailObj->mail->number,$readMailObj->getImap());
           // $uid=imap_uid($readMailObj->mail->number) 
            //$flagRadicar=false;
             if($flagRadicar && $flag_rad && $state_body[0] && $state_uid && strlen($radCheck[2])>0){
                        $correoRadicador=$readMailObj->username;
                    var_dump($correoRadicador);                     
                    $destinatario = $radiMailObj->getInfoDestinatario($readMailObj,$penultimoRemitente);
                    $asu=$readMailObj->mail->subject;
                    
 
                          
                    $radi_usua_actu = $radiMailObj->getDestinatario($mailObj->mail_id);//$mailObj->mail;                                                      

//exit;                 
                      $db->conn->debug=true;
                                                                               
                        $data_radicado = $radiMailObj->radicarDocumento($destinatario,$asu,$radi_usua_actu,$readMailObj->mail->body,$readMailObj->mail->fromMail,$readMailObj->mail->ccaddress,$correoRadicador);
$codTx=43;       
                   // $data_radicado = $radiMailObj->radicarDocumento($destinatario,$asu,$radi_usua_actu,$readMailObj->mail->body,$readMailObj->mail->fromMail,$readMailObj->mail->ccaddress,$correoRadicador);
                       if(count($data_radicado)==2 && $data_radicado[1]=="invalid"){
			     
			      $radiMailObj->array_mail[]=["state" => false, "id" => $readMailObj->mail->number, "uid" => $uid, "fromMail" => $readMailObj->mail->fromMail, "subject" => $asu, "radicado" => "", "attachments" => $readMailObj->mail->attachments, "html" => $state_body[1], "eml" => $radCheck[2]];    
                         
}else{
                 
                      $radi_nume_radi=$data_radicado[0];
    var_dump($readMailObj->mail->number);
    $radiMailObj->array_mail[]=["state" => true, "id" => $readMailObj->mail->number, 
    "uid" => $uid, 
    "fromMail" => $readMailObj->mail->fromMail, 
    "subject" => $asu, 
    "radicado" => $radi_nume_radi, 
    "attachments" => $readMailObj->mail->attachments, 
    "html" => $state_body[1], 
    "eml" => $radCheck[2], 
    "state_eml" => "",
    "ccadress" =>$readMailObj->mail->ccaddress,
    "from" => $readMail->mail->from,
    "radi_usua_actu" => $radi_usua_actu,
    "correoRadicador" => $correoRadicador,
    "destinatario" => $destinatario,
    "radi_usua_nomb" => $data_radicado[3],
    "date" => $readMailObj->mail->date,
    "asu_radi" => $data_radicado[2]];   
    
                  $path_eml=$path_eml=$radiMailObj->createEMLFile($readMailObj->getImap(),$readMailObj->mail->number,$radi_nume_radi,$radCheck[2],2);
                  if($path_eml!="" && $path_eml!=null){
                     $radiMailObj->array_mail[]["state_eml"]="1";
                     $radiMailObj->saveRelationEmailRad($radi_nume_radi,$readMailObj->mail->number,$mailObj->mail_id,$radi_usua_actu,"1",$readMailObj->mail->fromMail,$asu,1,$path_eml);
                    
                  }

                      
                }
    }                 
    }catch(Exception $e){
        continue;

    }
    usleep(4500);
  }                               
 //AQ                   
 
//var_dump($radiMailObj->array_mail);



 for($i=0;$i<count($radiMailObj->array_mail);$i++){

    //Etapa de guardar el body html
           if($radiMailObj->array_mail[$i]["state"]==true){
                    $subject=$radiMailObj->array_mail[$i]["subject"];
                    $attachments=$radiMailObj->array_mail[$i]["attachments"];
                    $body=$radiMailObj->array_mail[$i]["html"];
                    $fromMail=$radiMailObj->array_mail[$i]["fromMail"];
                    $from=$radiMailObj->array_mail[$i]["from"];
                    $radi_nume_radi=$radiMailObj->array_mail[$i]["radicado"];
                    $radi_usua_nomb=$radiMailObj->array_mail[$i]["radi_usua_nomb"];
                    $date=$radiMailObj->array_mail[$i]["date"];
                    $ccadress=$radiMailObj->array_mail[$i]["ccadress"];
                    $asu_radi=$radiMailObj->array_mail[$i]["asu_radi"];
                    $correoRadicador=$radiMailObj->array_mail[$i]["correoRadicador"];
                    //Cargo el cuerpo del correo en la persistencia//
                   echo "*************ACTUALIZACION DEL CUERPO DEL CORREO******************";
                    var_dump(strlen($body));
                    $state_Body=updateBody($subject,$date,$fromMail,$from,$attachments,$radiMailObj, $radi_nume_radi,$body);
                     //Posteriormente se cargan los attachments//
                    echo "*******************************************";
		    
                    $radiMailObj->update_annex=false;
		    

		    if(isset($radiMailObj->array_mail[$i]["type"])){

                         if($radiMailObj->array_mail[$i]["type"]=="update"){

                            $radiMailObj->update_annex=true;
                         }

		    }                    
		    $state_errors=load_Attachments($radiMailObj, $attachments, "", $radi_nume_radi);
                    $state_errors|=!$state_Body;
                    //Cargo la imagen principal
                    $state_image=$radiMailObj->createImageRadi($radi_nume_radi,"",$asu_radi,$correoRadicador,$fromMail);
                    $state_errors|=!$state_image;
                    //Actualiza la transaccion
                    if(!$state_errors){
                                                    
                        $var_alt=$radiMailObj->saveRelationEmailRad($radi_nume_radi,"","","","2",$fromMail,$asu_radi,2,"");
                   }
                   $correoCopiado=false;
                   $intentosCopia=0;
                   echo "************************************";
                   var_dump($radiMailObj->array_mail[$i]["id"]);
                   echo "************************************";
                   $target=(!$state_errors)?'RADICADOS':'correoerrorRADICADOS';
                   do {

                    if(imap_mail_move($readMailObj->getImap(),"{$radiMailObj->array_mail[$i]['id']}",$target)){
                                                
                                            $correoCopiado=true;
                                             imap_delete($readMailObj->getImap(), $radiMailObj->array_mail[$i]["id"]);
                                            echo "BORRANDO RADICADOS";                            
                    }
                    $intentosCopia++;
                                        
                 } while ($correoCopiado == false && $intentosCopia < 3);
            
                    


           }

        }


             $buzon = $readMailObj->getImap();
             if(imap_expunge($buzon)){
                        echo "BUENAS PRUEBAS MANO";

              }
		     $password=$readMailObj->password;
             imap_close($buzon);
             for($i=0;$i<count($radiMailObj->array_mail);$i++){
		if($radiMailObj->array_mail[$i]["state"]==true){     
                    $fromMail=$radiMailObj->array_mail[$i]["fromMail"];
		    $correoRadicador=$radiMailObj->array_mail[$i]["correoRadicador"];
                    sendMailNotification($fromMail, 43,$password,$radiMailObj->array_mail[$i]["radicado"],$correoRadicador);
                }
             }
             unset($radiMailObj->array_mail);
//Etapa de envio de acuses de recibo

    
}
die();	
?> 
