<?PHP
$entidad = $_SESSION["entidad"];
//ini_set("display_errors",1);
//error_reporting(E_ALL);
//error_reporting(7);
if(!$ruta_raiz) $ruta_raiz = "..";
require_once($ruta_raiz."/include/PHPMailer_v5.1/class.phpmailer.php");
//require_once($ruta_raiz."/include/PHPMailer/class.phpmailer.php");
if($codTx!=6 && empty($mailDestino) && $codTx!=10){
$query = "select u.USUA_EMAIL
                from usuario u
                where u.USUA_CODI ='$usuaCodiMail' and  u.depe_codi='$depeCodiMail'";
//$db->conn->debug = true;
$rs=$db->conn->query($query);
$mailDestino = $rs->fields["USUA_EMAIL"];
//echo "$mailDestino";
}
//$rs=$db->conn->query($queryPath);
if(substr($radicadosSelText, -2)==', ')
	$radicadosSelText=substr($radicadosSelText,0, -2);
if($radicadosSelText){
$queryPath = "select RADI_NUME_RADI, RADI_PATH, RA_ASUN
                from RADICADO
                where RADI_NUME_RADI IN ($radicadosSelText)";
$rsPath = $db->conn->query($queryPath);
$servidorOrfeoBodega = $_SESSION['httpOrfeoRemoto'].'linkArchivo.php?numrad=';
    $linkImagenesTmp = "";
    if($rsPath){
      while(!$rsPath->EOF){
      $radicado = $rsPath->fields["RADI_NUME_RADI"];
      $radicadoPath = $rsPath->fields["RADI_PATH"];
      $radicadoAsun = $rsPath->fields['RA_ASUN'];
      if(trim($radicadoPath)){
        $linkImagenesTmp .= "<a href='".$servidorOrfeoBodega."$radicado'>Imagen Radicado $radicado </a><br>";
      }else{
//        $linkImagenesTmp .= "<a href='".$servidorOrfeoBodega."$radicadoPath'>Imagen Radicado $radicado </a><br>";
        $linkImagenesTmp .= "Radicado $radicado sin documetno Asociado<br>";
      }
      $rsPath->MoveNext();
      }
    }
}
$rutaRaiz = $ruta_raiz;
include $rutaRaiz."/config.php";
include $rutaRaiz."/conf/configPHPMailer.php";
$db = new ConnectionHandler("$ruta_raiz");

//include("class.smtp.php"); // optional, gets called from within class.phpmailer.php if not already loaded
  if($codTx==6) {
    // echo "<br><br> Envio de Correo por Respuesta Rapida. <br><br>";
    $linkImagenes = $linkImagenesTmp;
    $admPHPMailer    = $correoSalienteRR;
    $userPHPMailer   = $correoSalienteRR;
    $passwdPHPMailer =$passwordCorreoSalienteRR;
    $mensaje = file_get_contents($rutaRaiz."/conf/MailRespuestaRapida2.html");
    $asuntoMail =  $asuntoMailRespuestaRapida;
    $mailDestino = trim($mails);
  }

  if($codTx==8) {
    $linkImagenes = $linkImagenesTmp;
    $mensaje = file_get_contents($rutaRaiz."/conf/MailInformado.html");
    $asuntoMail =  $asuntoMailInformado;
  }
  if($codTx==9){
    $linkImagenes = $linkImagenesTmp;
    $mensaje = file_get_contents($rutaRaiz."/conf/MailReasignado.html");
    $asuntoMail =  $asuntoMailReasignado;

  }
  if($codTx==43){
    $mensaje = file_get_contents($rutaRaiz."/conf/MailNotificaTipoDoc3.html");
    $asuntoMail =  $asuntoMailRadicado;
    $admPHPMailer    = $correoRadicador;
    $userPHPMailer   = $correoRadicador;
    $passwdPHPMailer =$passwordRadicador;
    $hostPHPMailer =$servidorSmtp;
    $portPHPMailer =$puertoSmtp;
    
    $asuntoMailRadicado="Radicado N° $radi_nume_radi Supertransporte";
    $observa="En atención a su solicitud nos permitimos informar que este documento ha sido radicado el día de hoy bajo el N°:".$radicadosSelText." Y debidamente direccionado para su respectivo trámite.";
    $asuntoMail=$asuntoMailRadicado;
}
  if($codTx==2){
       $mensaje=file_get_contents($rutaRaiz."/conf/MailRadicado.html");
       $asuntoMail=$asuntoMailRadicado;


  }
  if($codTx==10){
    $admPHPMailer    = $correoSalienteAlertas;
    $userPHPMailer   = $correoSalienteAlertas;
    $passwdPHPMailer =$passwordCorreoSalienteAlertas;
    $mensaje = file_get_contents($rutaRaiz."/conf/MailAlertaTipoRadicado.html");
    $asuntoMail =  $asuntoMailAlertaTprad;
  }
   if($codTx==53){
    //$userPHPMailer   = $correoSalienteAlertas;
    //$passwdPHPMailer =$passwordCorreoSalienteAlertas;
    $mensaje = file_get_contents($rutaRaiz."/conf/MailEnvioDevuelto.html");
    $asuntoMail =  "Radicado enviado devuelto";
    $mailDestino=$_emailUser;
  }

  if(isset($envioDigital)) {
     $linkImagenes = $linkImagenesTmp;
     $mensaje = file_get_contents($ruta_raiz."/conf/envioDigital.html");
     $asuntoMailRadicado = "NO. $radicadosSelText SUPERTRANSPORTE";
   }
$mail = new PHPMailer(true); // the true param means it will throw exceptions on errors, which we need to catch

$mail->IsSMTP(); // telling the class to use SMTP

try {
$mail->Host       = $hostPHPMailer; // SMTP server
$mail->Port       = $portPHPMailer; // set the SMTP port for the GMAIL server
$mail->SMTPDebug  = $debugPHPMailer;                     // enables SMTP debug information (for testing) 2 debuger
$mail->SMTPAuth   = true;
//$mail->SMTPSecure = "tls";          // enable SMTP authentication
$mail->SMTPSecure = $SMTPSecure;

$mail->Username   = $userPHPMailer; // SMTP account username
$mail->Password   = $passwdPHPMailer;        // SMTP account password
//  $mail->AddReplyTo('name@yourdomain.com', 'First Last');
//$mail->AddReplyTo('sgdorfeo@correlibre.org', 'sgdorfeo');
if(!isset($envioDigital)){
    $mail->Timeout=10;
}
  $emails = explode(";", $mailDestino);
  
  foreach($emails as $key => $emailDestino) {
    //if($emailDestino) echo "<br>**** $emailDestino ****<br>";
    if($emailDestino) $mail->AddAddress(trim($emailDestino), $emailDestino);

  }

  //$mail->AddAddress($emails[1], $emails[1]);
  //if($emailDestino) $mail->AddAddress($emailDestino, "$emailDestino");
  $mail->CharSet = 'UTF-8';
  $mail->SetFrom($admPHPMailer, $admPHPMailer);
  $asunto_mail=preg_replace('/[^A-Za-z0-9]/',' ',$asuntoMailRadicado);
  $mail->Subject = $asunto_mail;
  $mail->AltBody = 'Para ver correctamente el mensaje, por favor use un visor de mail compatible con HTML!'; // optional - MsgHTML will create an alternate automatically
  $mensaje      = str_replace("*RAD_S*", $radicadosSelText, $mensaje);
  $mensaje      = str_replace("*RAD_ASUN*", $radicadoAsun, $mensaje);
  $mensaje      = str_replace("*USUARIO*", $krd, $mensaje);
  $linkImagenes = str_replace("*SERVIDOR_IMAGEN*",$servidorOrfeoBodega,$linkImagenes);
  $mensaje      = str_replace("*IMAGEN*", $linkImagenes, $mensaje);
  $mensaje      = str_replace("*ASUNTO*", $asuntoMailRadicado, $mensaje);
  $mensaje      = str_replace("*ENTIDAD*", $entidad, $mensaje);
  $mensaje      = str_replace("*ENTIDAD_LARGO*", $entidad_largo, $mensaje);
  $mensaje      = str_replace("*DEPENDENCIA_NOMBRE*", $_SESSION["depe_nomb"], $mensaje);
  $mensaje      = str_replace("*RADICADO_PADRE*", $radPadre, $mensaje);
  $nom_r        = $nombre_us1 ." ". $prim_apel_us1." ". $seg_apel_us1. " - ". $otro_us1;
  $mensaje = str_replace("*NOM_R*", $nom_r, $mensaje);
  $mensaje = str_replace("*NOM_US_R*", $nombre_us, $mensaje);
  $mensaje = str_replace("*RADICADO_PADRE*", $radicadopadre, $mensaje);

  $mensaje = str_replace("*MENSAJE*", $observa, $mensaje);
  $mail->MsgHTML($mensaje);
  if($emailRespaldo && $codTx!=43) $mail->AddBCC($emailRespaldo, "Respaldo RRTA ($emailRespaldo)");
  if(isset($envioDigital) && isset($emailRespaldoCertificado) && $codTx!=43) $mail->AddCC($emailRespaldoCertificado, "Respaldo RRTA ($emailRespaldoCertificado)");

  // Envio de adjuntos en respuesta Rapida.
  if($codTx==6 ){

   $ext = array_pop(explode(".",$pathRadicado));

   $mail->AddAttachment($pathRadicado , 'Respuesta N.'.$nurad.".".$ext);

   //var_dump($adjuntosAnex);

   if(!empty($adjuntosAnex) ){
     foreach($adjuntosAnex as $key => $anexCodigo){
      if($path_anex[$anexCodigo]){
       $pathAnexo = $ruta_raiz."/bodega/".$path_anex[$anexCodigo];
       $pathAnexo = $ruta_raiz.$path_anex[$anexCodigo];
       $mail->AddAttachment($pathAnexo , "Anexo_".substr($pathAnexo,-9,10));      // attachment
      }
    }
   }
  }

  if (isset($envioDigital)){
        $mail->AddAttachment($ABSOL_PATH."/bodega/$radicadoPath");      // attachment
		$sql="select ANEX_CODIGO, ANEX_NOMB_ARCHIVO, ANEX_NUMERO , ANEX_DEPE_CREADOR dependencia from anexos where anex_Radi_nume='$radicadosSelText'
			--and anex_estado<=1
			and anex_borrado!='S'";
		$sql_isSalida="
			select anex_codigo from anexos
			where
			anex_radi_nume=radi_nume_salida
			and anex_radi_nume ='$radicado'";
    //		$rs_isSalida=$db->conn->query($sql_isSalida);
    		$rs_isSalida = $db->conn->query($sql_isSalida);
	  //	var_dump($rs_isSalida->fields);
		if ($rs_isSalida->fields){
			$isSalida=true;
		}else{
			$isSalida=false;
		}

		$db->conn->SetFetchMode(2);
        	$rs=$db->conn->GetAll($sql);
		ob_start();
		echo "-> foreach\n";
		echo "data: foreach\n";
		var_dump($rs);
		$tmpcount=1;
        foreach($rs as $ll){
			echo "-> i-foreach\n";
			echo "data: i-foreach\n";
			var_dump($ll);
            $anexNomb=$ll["ANEX_NOMB_ARCHIVO"];
            $anexNumero=$ll["ANEX_NUMERO"];
            $depe=$ll["DEPENDENCIA"];
	//if(is_null($depe))
	     $depe=substr($radicado,4,$digitosDependencia);
	    if(substr($depe,0,1)=='0')
		$depe=substr($depe,1);
		/*
			if ($isSalida and $anexNumero==1){
				echo "-> if_isSalida\n";
					$anexNomb="";
				echo "<- if_isSalida\n";
			}
		*/
		if(!($tmpcount==1 && (substr($anexNomb,-4)=='docx' || substr($anexNnomb,-3)=='doc'))){
            $anexNumero=$ll["ANEX_NUMERO"];

			if (trim($anexNomb)!=""){
				echo "-> if_anexNomb\n";
		        $anexCodigo=$ll["ANEX_CODIGO"];
	            $ano=substr($anexCodigo,0,4);
	        //    $depe=substr($anexCodigo,4,4);
		    $anexPath="$ano/$depe/docs/$anexNomb";
		    echo "---  $radicadoPath  --  $anexNomb  ---";
	            if (!strpos($radicadoPath,$anexNomb)){
			echo "-> if_strpos\n";
			
	            	$mail->AddAttachment($ABSOL_PATH."bodega/$anexPath");      // attachment
					echo "<- if_strpos\n";
				}
				echo "<- if_anex_nomb\n";
			}
			echo "<- i-foreach\n";
		}
		 $tmpcount++;
        }
		echo "<- foreach\n";
		#debug
		$debug=ob_get_clean();
		//echo $debug;
		//die;
    }


 //var_dump($mail);
  if($mail->Send()){
   echo "<br><b> - Enviado correctamente a:</b>  $mailDestino</br>\n";
   $envioOk = "ok";
   $success=true;
  }else{
   $envioOk = "Error";
   echo "<font color=red><b> No se envio Correo a:</b> $mailDestino</font><br>";

  }
} catch (phpmailerException $e) {
  echo $e->errorMessage() . " " .$mailDestino; //Pretty error messages from PHPMailer
} catch (Exception $e) {
  echo $e->getMessage() . " " .$mailDestino; //Boring error messages from anything else!
}
?>