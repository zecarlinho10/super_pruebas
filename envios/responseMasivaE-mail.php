<?php
session_start();
//ini_set("display_errors",1);
//error_reporting(E_ALL);
$ruta_raiz = "..";
if (!$_SESSION['dependencia'])
	header ("Location: $ruta_raiz/cerrar_session.php");
	$krd=$_SESSION["krd"];
//foreach ($_POST as $key => $valor)   ${$key} = $valor;
//foreach ($_GET as $key => $valor)   ${$key} = $valor;
$radicado=$_POST['radicado'];
$dirid=$_POST['dirid'];
$dirtipo=$_POST['dirtipo'];
$usua_doc    = $_SESSION["usua_doc"];
$dependencia = $_SESSION["dependencia"];

include_once "$ruta_raiz/include/db/ConnectionHandler.php";
$db = new ConnectionHandler("$ruta_raiz");	 
//$db->conn->debug=true;
define('ADODB_ASSOC_CASE', 1);

$db->conn->StartTrans();#Iniciando transacciones inteligentes de ADODB.

$isql = <<<EOF
SELECT 
	1 as "radDestino", 
	b.RADI_NUME_RADI as "radSalida", 
	b.RADI_NUME_RADI as "radPadre", 
	b.RA_ASUN as "radAsunto"
FROM 
	radicado b
WHERE 
	b.radi_nume_radi = $radicado
EOF;
$rs=$db->conn->GetAll($isql);
//var_dump($rs);
$radSalida = $rs[0]["RADSALIDA"];
$radPadre = $rs[0]["RADPADRE"];
$radDestino = $rs[0]["RADDESTINO"];
$asu=$radAsun = $rs[0]["RADASUNTO"];
include "$ruta_raiz/clasesComunes/datosDest.php";
$dat = new DATOSDEST($db,$radicado,$espcodi,$dirtipo,$radDestino);
$pCodDep = $dat->codep_us;
$pCodMun = $dat->muni_us;
$pNombre = $dat->nombre_us;
$pPriApe = $dat->prim_apel_us;
$pSegApe = $dat->seg_apel_us;
$nombre_us    = substr($pNombre . " " . $pPriApe . " " . $pSegApe,0 ,33);
$direccion_us = $dat->direccion_us;
include "$ruta_raiz/jh_class/funciones_sgd.php";
$a = new LOCALIZACION($pCodDep,$pCodMun,$db);
$departamento_us = $a->departamento;
$destino = $a->municipio;
$pais_us = $a->GET_NOMBRE_PAIS($dat->idpais,$db);
$dir_codigo = $dat->documento_us;
//$sql_selectAnexos="select * from anexos where anex_codigo='$codigo' and sgd_dir_tipo <>7";
/*$rs_selectAnexos=$db->conn->Execute($sql_selectAnexos);

$record_updateAnexos["ANEX_ESTADO"] = 4;
$record_updateAnexos["ANEX_FECH_ENVIO"] = "now()";
$sql_updateAnexos = $db->conn->GetUpdateSQL($rs_selectAnexos,$record_updateAnexos);

$rs_updateAnexos = $db->conn->Execute($sql_updateAnexos);
 */
$sql_codigoEnvio = "select SGD_RENV_CODIGO FROM SGD_RENV_REGENVIO ORDER BY SGD_RENV_CODIGO DESC ";
$rs_codigoEnvio = $db->conn->SelectLimit($sql_codigoEnvio,1);

$codigoEnvio = $rs_codigoEnvio->fields["SGD_RENV_CODIGO"]+1;
$sql_updateRadicado = "update RADICADO  set SGD_EANU_CODIGO=9 where RADI_NUME_RADI =$radicado";
$rs_updateRadicado = $db->conn->Execute($sql_updateRadicado);


$sql_mailDestino="select SGD_DIR_MAIL  from  sgd_dir_drecciones where radi_nume_radi='$radicado' and sgd_dir_tipo='$radDestino'";
$sql_mailDestino="update sgd_dir_drecciones set sgd_dir_enviado=1 where radi_nume_radi='$radicado' and id='$dirid' returning SGD_DIR_MAIL";
$rs_mailDestino=$db->conn->Execute($sql_mailDestino);
$email=$rs_mailDestino->fields["SGD_DIR_MAIL"];

$sqlUpRenv="UPDATE sgd_renv_regenvio SET sgd_renv_planilla=0, SGD_RENV_MAIL='email: $email', SGD_RENV_FECH=now(),RADI_NUME_SAL=$radicado, SGD_FENV_CODIGO=6, SGD_RENV_DESTINO='$email',SGD_DIR_CODIGO='$dir_codigo', SGD_RENV_CANTIDAD=1, sgd_renv_tipo=2, usua_doc='".$_SESSION['usua_doc']."'  where radi_nume_sal=$radicado ";

$rs_insertRegenvio = $db->conn->Execute(utf8_encode($sqlUpRenv));



if (!$db->conn->HasFailedTrans()){#Verificando errores en consultas de DB
	$envioDigital=true;
	$radicadosSelText=$radSalida;

	ob_start();
	$mailDestino=$email;

	include ("$ruta_raiz/include/mail/mailInformar.php");
	$buffer = ob_get_flush();
	ob_end_clean(); 

	if ($success===true){
		$request = array(
			"success" => true,
			"message" => "Enviado correctamente"
		);
	}else{
		$db->conn->FailTrans();#Invoca el Rollback de ADODB.
		$request = array(
			"success" => false,
			"message" => "Error al enviar correo electronico",
			"debug" => $buffer
		);
	}
}
else{
	$request = array(
		"success" => false,
		"message" => "Error al ejecutar la consulta"
	);
}

//$db->conn->CompleteTrans();#Fin de transacciones inteligentes de ADODB.
$db->conn->CommitTrans();#Fin de transacciones inteligentes de ADODB.

print json_encode($request);	
?>
