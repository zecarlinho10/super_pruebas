<?php
$ruta_raiz = "..";

include "$ruta_raiz/include/phpImap/Mailbox.php";
include "$ruta_raiz/include/phpImap/IncomingMailHeader.php";
include "$ruta_raiz/include/phpImap/IncomingMail.php";
include "$ruta_raiz/include/phpImap/IncomingMailAttachment.php";
include "$ruta_raiz/config.php";

include "$ruta_raiz/include/tx/ClientMail.php";

include_once    ("$ruta_raiz/include/db/ConnectionHandler.php");

$clientMail = new ClientMail($db);

$clientMail->textMail = ' Prueba de imagen 1
  <img src="https://cnscgov-my.sharepoint.com/personal/admin_cnscgov_onmicrosoft_com/_layouts/15/guestaccess.aspx?docid=1751ee5fd1df64044afb4f530733b5bba&amp;authkey=Afp_k_A6Itl8_00xB4JPcGw" >;
  
  
  <img src="logo.jhlc">

';
$clientMail->saveLinkImgMail($ruta_raiz);
?>
