<?php

session_start();
$ruta_raiz = "..";
if (!$_SESSION['dependencia'])
	header ("Location: $ruta_raiz/cerrar_session.php");
$krd         = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$usua_doc    = $_SESSION["usua_doc"];
$codusuario  = $_SESSION["codusuario"];
$tip3Nombre  = $_SESSION["tip3Nombre"];
$tip3desc    = $_SESSION["tip3desc"];
$tip3img     = $_SESSION["tip3img"];

include_once $ruta_raiz . "/include/tx/Envio.php";
include $ruta_raiz."/include/tx/Tx.php";
include_once "$ruta_raiz/include/db/ConnectionHandler.php";
$db = new ConnectionHandler($ruta_raiz);
$envio = new Envio($db);
$tx = new Tx($db);

$checkValue=$_POST['checkValue'];
$radicados = is_array($checkValue)? array_keys($checkValue) : explode(",", $radicados);
if(!empty($radicados)){
    foreach($radicados as $rad) {
      $rads .= "'".trim($rad)."',";
    }
$rads = substr($rads,0,strlen($rads)-1);
  $radicados = str_replace( "''","'",$rads);
    $whereFiltro = " dir.radi_nume_radi||'_'||dir.id  in($radicados)";
}
$RADI_NUME_SALIDA = "a.RADI_NUME_SALIDA";
$radi_nume_deri = "b.RADI_NUME_DERI";
$isql = "SELECT dir.SGD_DIR_TIPO, ".
	$RADI_NUME_SALIDA." as RADI_NUME_SALIDA
	, ".$radi_nume_deri." AS RADI_NUME_DERI
	, b.RA_ASUN
	, dir.DPTO_CODI,  dir.MUNI_CODI
	, dir.DPTO_CODI,  dir.MUNI_CODI, dir.SGD_DIR_DIRECCION
	, dir.sgd_dir_nomremdes, dir.ID_PAIS,  dir.ID_CONT, dir.sgd_dir_codigo
	, dir.sgd_dir_mail
	, dir.sgd_dir_telefono, b.ra_asun
		FROM ANEXOS a 
	INNER JOIN RADICADO b ON a.radi_nume_salida=b.radi_nume_radi
	INNER JOIN sgd_dir_drecciones dir ON dir.radi_nume_radi=a.radi_nume_salida
		WHERE  ".$whereFiltro ;
$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
 $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
$rsEnviar        = $db->query($isql);
//echo "<pre>$isql</pre>";


?>
<html>
<head>
  <title>Sistema de informaci&oacute;n <?=$entidad_largo?></title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap core CSS -->
  <?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>
<body>
<hr>
<table style="width: 90%;margin-left: 5%;" class='table table-bordered'>
	<!--DWLayoutTable-->
	<tr  >
		<th valign="top" >Radicado</th>
		<th valign="top" >Destinatario</th>
		<th valign="top" >Correo</th>
	</tr>



<?php
while (!$rsEnviar->EOF){
//$db->conn->debug=true;
	$verrad_sal     = $rsEnviar->fields["RADI_NUME_SALIDA"];
	$verrad         = $rsEnviar->fields["RADI_NUME_SALIDA"];
	$verrad_padre   = $rsEnviar->fields["RADI_NUME_DERI"];
	$sgd_dir_tipo   = $rsEnviar->fields["SGD_DIR_TIPO"];
	$rem_destino    = $rsEnviar->fields["SGD_DIR_TIPO"];
	$anex_radi_nume = $rsEnviar->fields["RADI_NUME_SALIDA"];
	$dirRemDestino =  $rsEnviar->fields["SGD_DIR_NOMREMDES"];
	$dirDireccion = $rsEnviar->fields["SGD_DIR_DIRECCION"];
	$dirCodigo = $rsEnviar->fields["SGD_DIR_CODIGO"];
	$dirDptoCodi = $rsEnviar->fields["DPTO_CODI"];
	$dirMuniCodi = $rsEnviar->fields["MUNI_CODI"];
	$dirMail = $rsEnviar->fields["SGD_DIR_MAIL"];
	$dirTelefono = $rsEnviar->fields["SGD_DIR_TELEFONO"];
	$dirIdPais = $rsEnviar->fields["ID_PAIS"];
	$dirIdCont = $rsEnviar->fields["ID_CONT"];
	$raAsun = $rsEnviar->fields["RA_ASUN"];
	$nombre_us = $dirRemDestino;
	$direccion_us = $dirDireccion;
	$campos["P_RAD_E"]=$verrad_sal;
	$estQueryAdd =1;
	$pCodDep = $dirDptoCodi;
	$pCodMun = $dirMuniCodi;
	$pNombre = $dirRemDestino;
      if ($pCodDepAnt == "")   $pCodDepAnt = $pCodDep;
      if ($pCodMunAnt == "")   $pCodMunAnt = $pCodMun;

	//if(!$rem_destino) $rem_destino =1;
	if (!trim($rem_destino))
		$isql_w = " sgd_dir_tipo is null ";
	else	$isql_w = " sgd_dir_tipo='$rem_destino' ";
	$isql = "update ANEXOS set ANEX_ESTADO=4, ANEX_FECH_ENVIO= "
			.$db->conn->OffsetDate(0,$db->conn->sysTimeStamp)."
			where RADI_NUME_SALIDA =$verrad_sal
				and  $isql_w";
	$rsUpdate = $db->query($isql);

	$sql_sgd_renv_codigo = "select SGD_RENV_CODIGO FROM SGD_RENV_REGENVIO ORDER BY SGD_RENV_CODIGO DESC ";
	$rsRegenvio = $db->conn->SelectLimit($sql_sgd_renv_codigo,10);
	$nextval = $rsRegenvio->fields["SGD_RENV_CODIGO"];
	$nextval++;
	$codigoEnvio = $nextval; 
	$radi_nume_grupo =  $verrad_sal ;
	$isql = "update RADICADO set SGD_EANU_CODIGO=9  where RADI_NUME_RADI =$verrad_sal";
	$rsUpdate = $db->query($isql);
	$isql = "update SGD_DIR_DRECCIONES set SGD_dir_enviado=1 where RADI_NUME_RADI =$verrad_sal and sgd_dir_tipo=$rem_destino";
$rsUpdate = $db->query($isql);

      include "../jh_class/funciones_sgd.php";
      $a = new LOCALIZACION($pCodDep,$pCodMun,$db);
      $a->pais = $dirIdPais;
      $a->continente = $dirIdCont;
      $departamento_us = $a->departamento;
      $destino         = $a->municipio;
      $pais_us         = $a->GET_NOMBRE_PAIS($dirIdPais,$db);
      $dir_codigo      = $dirDocumento;


	$record_insertRegenvio["USUA_DOC"]=$usua_doc;
	$record_insertRegenvio["SGD_RENV_CODIGO"]=$codigoEnvio;
	$record_insertRegenvio["SGD_FENV_CODIGO"]=9;
	$record_insertRegenvio["SGD_RENV_FECH"]="now()";
	$record_insertRegenvio["RADI_NUME_SAL"]=$verrad_sal;
	$record_insertRegenvio["SGD_RENV_DESTINO"]=$dirMail;
	$record_insertRegenvio["SGD_RENV_MAIL"]=$dirMail;
	$record_insertRegenvio["SGD_RENV_CERTIFICADO"]=0;
	$record_insertRegenvio["SGD_RENV_ESTADO"]=1;
	$record_insertRegenvio["SGD_RENV_NOMBRE"]=$nombre_us;
	$record_insertRegenvio["SGD_DIR_CODIGO"]=$dirCodigo;
	$record_insertRegenvio["DEPE_CODI"]=$dependencia;
	$record_insertRegenvio["SGD_DIR_TIPO"]=$sgd_dir_tipo;
	$record_insertRegenvio["RADI_NUME_GRUPO"]=$verrad_sal;
	$record_insertRegenvio["SGD_RENV_PLANILLA"]=0;
	$record_insertRegenvio["SGD_RENV_DIR"]="email: $dirMail";
	$record_insertRegenvio["SGD_RENV_DEPTO"]=$departamento_us;
	$record_insertRegenvio["SGD_RENV_MPIO"]=$destino;
	$record_insertRegenvio["SGD_RENV_PAIS"]=$pais_us;
	$record_insertRegenvio["SGD_RENV_OBSERVA"]=$_POST['observa'];
	$record_insertRegenvio["SGD_RENV_CANTIDAD"]=1;
	$record_insertRegenvio["TIPO_ENVIO"]=2;
	$keys=array_keys($record_insertRegenvio);
	$keys=implode(',',$keys);
	$values="'".implode("','",$record_insertRegenvio)."'";
	$values=str_replace("'(SYSDATE+0)'","(SYSDATE+0)",$values);
	$sql_insertRegenvio="insert into SGD_RENV_REGENVIO ($keys) values ($values)";
	$rs_insertRegenvio = $db->conn->Execute(utf8_encode($sql_insertRegenvio));
	echo '<tr>';
	echo '<td valign="top" >'.$verrad_sal.'</td>';
	echo '<td valign="top" >'.$nombre_us.'</td>';
	echo '<td valign="top" >'.$dirMail.'</td>';
	echo '</tr>';
      $rsEnviar->MoveNext();
}
?>
</table>
</body>
</html>
