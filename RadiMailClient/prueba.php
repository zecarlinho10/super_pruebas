<?php
$ruta_raiz = "..";
session_start();
include "$ruta_raiz/include/phpImap/Mailbox.php";
include "$ruta_raiz/include/phpImap/IncomingMailHeader.php";
include "$ruta_raiz/include/phpImap/IncomingMail.php";
include "$ruta_raiz/include/phpImap/IncomingMailAttachment.php";
include "$ruta_raiz/config.php";

include "$ruta_raiz/include/tx/ClientMail.php";

include_once    ("$ruta_raiz/include/db/ConnectionHandler.php");
$db = new ConnectionHandler($ruta_raiz);
$db->conn->debug = true;
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);


echo "Content Path ::::: ".$_SESSION["CONTENT_PATH"];
// 4. argument is the directory into which attachments are to be saved:

$mailbox = $servidor_mail;
$userMail = $correoRadAuto;
$password = $passwordRadAuto;
//$encryption = Imap::ENCRYPT_SSL; // TLS OR NULL accepted
$port = $puerto_mail;

$pathTmpMail = $CONTENT_PATH."/tmp/radimail";
$servidorMail = "{"."$mailbox:$port/$protocolo_mail/$imapSecure"."}"."$carpetaMail";
$mailbox = new PhpImap\Mailbox($servidorMail, $userMail, $password, $pathTmpMail, "UTF-8");

// Read all messaged into an array:
$mailsIds = $mailbox->searchMailbox('ALL');
//$mailsIds = $mailbox->searchMailbox('FROM "eva@funcionpublica.gov.co"');
if(!$mailsIds) {//
	 die('Mailbox is empty');
}else {
  //print_r($mailsIds);
}

// Get the first message and save its attachment(s) to disk:

//echo $mailsIds[7934];$
$idMail = array_pop($mailsIds);

//$idMail=7934;
//$idMail=8076;
echo "uid Mail: $idMail";
$mail = $mailbox->getMail($idMail);

$cabecera=get_object_vars($mail->headers);

$clientMail = new ClientMail($db);

//var_dump(  $cabecera);$cabecera
$clientMail->objMail = $mail;
$clientMail->getVarHeader();
$textoCorreo = $mail->textHtml;
if (!$textoCorreo) $textoCorreo = $mail->textPlain;

//echo "<BR>**** INICIO ***** <BR>".$textoCorreo."<BR>**** FIN ***** <BR>";
$clientMail->textMail = $textoCorreo;

$clientMail->SavelinkImgMail($ruta_raiz,$idMail);
echo "<hr> Resultado Save : ".$clientMail->saveDbMail($idMail, $userMail);




foreach($mail->getAttachments() as $key => $adjunto){
 // cid:ii_15fdb58e613afa84
 $adjuntos .= print_r($adjunto);
 $varAdjunto = get_object_vars($adjunto);
 $textoCorreo = str_replace("cid:".$varAdjunto["contentId"], "/".array_pop(explode("/",$varAdjunto["filePath"])), $textoCorreo );
}
echo "Texto de Correo:";
echo $clientMail->textHtml;
echo "\n\n <br><br>Attachments:\n";
echo $adjuntos;
?>
