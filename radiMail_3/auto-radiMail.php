<?php
#error_reporting(E_ALL);
#ini_set('display_errors',true);
$ruta_raiz="../";
require("$ruta_raiz/config.php");
include_once    ("$ruta_raiz/include/db/ConnectionHandler.php");
$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
require("imapFunctions.php");
$sql_dataMail="select usua_email_1,pass_email from usuario where usua_login='ADMON'";
$rs=$db->conn->getArray($sql_dataMail);
$usua_email=$rs[0]["USUA_EMAIL_1"];
$passwd_mail=$rs[0]["PASS_EMAIL"];

echo "$usua_email ---> $passwd_mail";
$hostname="{imap.gmail.com:993/imap/ssl}INBOX";
$inbox = imap_open($hostname,$usua_email,$passwd_mail) or die("error de conexion con servidor de correos");
$emails = imap_search($inbox,'ALL');
$emailCount=count($emails);
//$db = pg_connect("host=localhost port=5432 dbname=$servicio user=$usuario password=$contrasena");
$sql="select msgno from radimail order by msgno desc limit 10";
$rs=$db->conn->getArray($sql);
$msgno=array_column($rs,'MSGNO');
$current_mail=current($msgno);
if($current_mail){
	$to=$current_mail;
}else{
	$to=$emailCount-15;
}
echo ">>>>$emailCount";
$to=0;
//for ($i=$emailCount;$i>$to;$i--){
if ($to<$emailCount){
  echo "$to \n";
	for ($i=$to;$i<=$emailCount;$i++){
		$overview = imap_fetch_overview($inbox,$i,0);
		$head = imap_header($inbox,$i);
		echo $mail[$i]['msgno'] = $i;
		echo "\n";
		$uid=$mail[$i]['uid'] = imap_uid($inbox,$i);
		$sql="select * from radimail where uniqueid='$uid'";
		$result = $db->conn->Execute($sql);
		$result = pg_fetch_row($result);
		//if(is_array($result)) break;
		$subject=$asunto=$mail[$i]['mailAsunto'] = imap_utf8(trim($overview[0]->subject));
		echo "$subject  \n\n";
		$date=$fecha=$mail[$i]['mailFecha'] = $date=$head->date;
		$desde=$mail[$i]['mailFrom'] = imap_utf8(trim($overview[0]->from));
		$name=imap_utf8($head->from[0]->personal);
		$email=$head->from[0]->mailbox."@".$head->from[0]->host;
		$date=$head->date;
		$para=$mail[$i]['mailToF'] = imap_utf8(trim($overview[0]->to));
		$head = imap_header($inbox,$i);
		$structure =  imap_fetchstructure($inbox,$i);
		$section = getSection($structure);
		$charset = getCharset($section,$structure);
		$partNum="";
		$attachments = getAttachments($inbox, $i, $structure, $partNum);
		$sql="insert into radimail (msgno,asunto,desde,para,fecha,uniqueid) values ('$i','$asunto','$desde','$para','$date','$uid')";
		"\n";
		$result = $db->conn->Execute($sql);
		$k=0;

		### Almacenamiento de imagen principal en DB
		$sql_adjuntos="insert into radimail_adjunto (radimail_id,name,filename) values ('$uid','$uid-0','$uid.html')";
		$result = $db->conn->Execute($sql_adjuntos);

		### Descarga imagen principal
		$body = getBody($inbox,$i,$section,$charset); 
		if (base64_decode($body, true) === false)
			$body=$body;
		else
			$body=base64_decode($body);
		foreach ($attachments as $attachment) {
			unset($listaAdjuntos);
			$listaAdjuntos.= "<a href='downloadAttachment.php?func=$func&folder=$folder&uid=$uid&part=".$attachment["partNum"]."&enc=".$attachment["enc"]."'>".imap_utf8($attachment["name"])."</a><br>";
		}
		ob_start();
		$buttonFiled='<button class="btn btn-primary btn-sm replythis"><i class="fa fa-reply"></i> Radicar</button>';
		$links="<!--Remplazame-->";
		include "mensaje.php";
		$data = ob_get_clean();
		$data = str_replace("../","",$data);
		$fp = fopen('../bodega/tmp/radimail/'.$uid.'-0.html', 'w');
		fwrite($fp, $data);
		fclose($fp);

		foreach ($attachments as $attachment) {
			++$k;
			unset($name);
			unset($partNum);
			unset($enc);
			unset($type);
			unset($sql_adjuntos);
			$filename=mb_decode_mimeheader($attachment["name"]);
			$type=$attachment["type"];
		/*if($uid=="9321" or $uid=="9196" or $uid=="9201"){
			var_dump($attachment);
		echo "\n";
		}*/
			if (strpos($filename,".")){
				$ext=strtolower(end(explode(".",$filename)));
			}else{
				$ext=strtolower(end(explode("/",$type)));
			}
			if (count($attachment)==1){
				//var_dump($attachment);
				$_attachment=$attachment;
				foreach(current($_attachment) as $at){
					$attachment[]=$at;
				}
				//var_dump($attachment);
				//die;
			}else{
				$name=$uid."-".$k;
				$partNum=$attachment["partNum"];
				$enc=$attachment["enc"];
				$type=$attachment["type"];

				### Almacenamiento de adjuntos en DB
				$sql_adjuntos="insert into radimail_adjunto (radimail_id,name,filename,partnum,enc,type) values ('$uid','$name','$filename','$partNum','$enc','$type')";
				$result = $db->conn->Execute($sql_adjuntos);

				### Descarga de adjuntos
				downloadAttachment($inbox, $uid, $attachment["partNum"], $attachment["enc"], $path, false, false, $name.".".$ext);
			}
			$adj.=" - $name.$ext";
		}
		echo "$uid";
		echo "$adj\n";
		unset($adj);
		unset($listaAdjuntos);
		echo "\n";
	}
}
$options=getopt('',array('clean'));
if (isset($options["clean"])){
	$sql="select msgno, uniqueid from radimail order by msgno asc limit (select count(*) from radimail)-15";
	$rs=$db->conn->getArray($sql);
	$rs=array_column($rs,'UNIQUEID');
	foreach ($rs as $key){
		//$db->conn->debug=true;
		$sql="delete from radimail_adjunto where radimail_id in ($key)";
		$db->conn->Execute($sql);
		$sql="delete from radimail where uniqueid in ($key)";
		$db->conn->Execute($sql);
		array_map("unlink", glob("../bodega/tmp/radimail/$key*"));
	}
	//var_dump($rs);
echo "Borrando: ";
echo $uniqueids=implode(',',$rs);
}
//var_dump(pg_fetch_all($result));
//var_dump($mail);

?>

