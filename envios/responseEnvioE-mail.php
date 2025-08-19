<?php

session_start();
//ini_set("display_errors",1);
//error_reporting(E_ALL);
$ruta_raiz = "..";
$ABSOL_PATH = $ruta_raiz;
if (!$_SESSION['dependencia'])
	header ("Location: $ruta_raiz/cerrar_session.php");
	$krd=$_SESSION["krd"];
foreach ($_POST as $key => $valor)   ${$key} = $valor;
foreach ($_GET as $key => $valor)   ${$key} = $valor;
$usua_doc    = $_SESSION["usua_doc"];
$dependencia = $_SESSION["dependencia"];
$codusuario = $_SESSION["codusuario"];

include_once($ruta_raiz."/include/tx/Historico.php");
include_once "$ruta_raiz/include/db/ConnectionHandler.php";
$db = new ConnectionHandler("$ruta_raiz");
//$db->conn->debug=true;
define('ADODB_ASSOC_CASE', 1);

$hist      = new Historico($db);
$db->conn->StartTrans();#Iniciando transacciones inteligentes de ADODB.

$codigo=$_POST["codigo"];
$codigoDir=$_POST["codigoDir"];

$isql = "SELECT
	dir.SGD_DIR_TIPO,
	a.RADI_NUME_SALIDA,
	b.RADI_NUME_DERI,
	b.RA_ASUN,
	DIR.SGD_DIR_NOMREMDES,
	DIR.SGD_DIR_MAIL,
	a.ANEX_CODIGO
FROM ANEXOS a
INNER JOIN RADICADO b
	ON (B.RADI_NUME_RADI = A.RADI_NUME_SALIDA)
INNER JOIN SGD_DIR_DRECCIONES DIR
	ON (DIR.RADI_NUME_RADI = A.RADI_NUME_SALIDA)
WHERE	a.radi_nume_salida = ('$codigo')
	and dir.sgd_dir_codigo = $codigoDir
ORDER BY a.SGD_DIR_TIPO";

$rs=$db->conn->Execute($isql);

$radSalida = $rs->fields["RADI_NUME_SALIDA"];
$radPadre = $rs->fields["RADI_NUME_DERI"];
$radDestino = $rs->fields["SGD_DIR_TIPO"];
$asu=$radAsun = $rs->fields["RA_ASUN"];
$nombre=$rs->fields["SGD_DIR_NOMREMDES"];
$mail=htmlspecialchars(utf8_decode($rs->fields["SGD_DIR_MAIL"]));
$anexCodigo=$rs->fields["ANEX_CODIGO"];

// Verifica tamaño de anexos e imagen
$sql="select RADI_PATH, DEPE_CODI from radicado where radi_nume_radi=$radSalida";


$rs=$db->conn->Execute($sql);
$rdepe=$rs->fields['DEPE_CODI'];
$archivo1=$ruta_raiz."/bodega/".$rs->fields['RADI_PATH'];
$tamTotal=filesize($archivo1);

$archivos = array();

$sql="select ANEX_CODIGO, ANEX_NOMB_ARCHIVO, ANEX_NUMERO
        from anexos where anex_Radi_nume='$radSalida'
        and anex_borrado!='S'  AND not ( ANEX_SALIDA = 1 and UPPER(anex_nomb_archivo) like '%DOCX')";
        $rs=$db->conn->GetAll($sql);
        $cont=0;
        foreach($rs as $an){
        	if(substr($an['ANEX_NOMB_ARCHIVO'],-7)<>"01.docx"){
                $tamTotal += filesize($ruta_raiz."/bodega/".substr($radSalida,0,4)."/".$rdepe."/docs/".$an['ANEX_NOMB_ARCHIVO']);
                $archivos[] = $ruta_raiz."/bodega/".substr($radSalida,0,4)."/".$rdepe."/docs/".$an['ANEX_NOMB_ARCHIVO'];
            }
            $cont++;
        }


if($tamTotal > 20000000){
                $request = array(
                        "success" => false,
                        "message" => "Error: archivos con peso mayor a 20 MB."
                );
		//$db->conn->FailTrans();#Invoca el Rollback de ADODB.
		//$db->conn->StartTrans();#Iniciando transacciones inteligentes de ADODB.
		$obser="Fallo envío email, tamaño de imagen principal y/o anexos excede tamaño permitido por el servicio de correo electronico";
		$radicadosSel[0] = $radPadre;
		$radicadosSel[1] = $radSalida;
		$_tipo_tx=93;
		$hist->insertarHistorico( $radicadosSel,
					    $dependencia ,
					    $codusuario,
					    $dependencia,
					    $codusuario,
					    $obser,
					    $_tipo_tx);
		$db->conn->CompleteTrans();#Fin de transacciones inteligentes de ADODB.

        die(json_encode($request));
}

else{
  if (empty($archivos)) {
	  $contenido = file_get_contents($archivo1);
  	$base64 = base64_encode($contenido);
  	//$nombrearchivo = "respuesta.pdf";
  	$nombrearchivo = $radSalida . ".pdf";
	}
	else{
		$zip = new ZipArchive();
		$comprimido = 'archivos.zip';
		if ($zip->open($comprimido, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
		    // Array con los nombres de los archivos a comprimir
		    
		    // Agregar cada archivo al archivo comprimido
		    foreach ($archivos as $archivo) {
		        // Ruta relativa del archivo dentro del archivo comprimido
		        $rutaArchivoRelativa = basename($archivo);

		        // Agregar el archivo al archivo comprimido
		        $zip->addFile($archivo, $rutaArchivoRelativa);
		    }
		    $rutaArchivoRelativa = basename($archivo1);
		    $zip->addFile($archivo1, $rutaArchivoRelativa);
		    // Cerrar el archivo comprimido
		    $zip->close();

		    // Leer el contenido del archivo comprimido en una cadena
		    $contenidoArchivo = file_get_contents($comprimido);

		    // Convertir el contenido a Base64
		    $base64 = base64_encode($contenidoArchivo);
		    //$nombrearchivo = "archivos.zip";
		    $nombrearchivo = "_adjuntos_sealmail_";
		    // Mostrar el resultado
		    //echo $base64Archivo;

		    //echo 'La compresión se ha completado con éxito.';
		} else {
		    //echo 'No se pudo crear el archivo comprimido.';
		}
			
	}
  


  include_once  "consumeCertificado.php";
/*
$request = array(
	"success" => false,
	"message" => "Aquí llega6"
);
die(json_encode($request));
*/
  if($observacion == 'Ha ocurrido un error almacenando el mensaje. Mensaje repetido'){
    $idMensaje = '-14';
    $response = array(
      'success' => false,
      'message' => $observacion
    );
  }
  elseif($observacion == 'La contraseña no coincide con el nombre de usuario.'){
    $idMensaje = '-1';
    $response = array(
      'success' => false,
      'message' => $observacion
    );
  }
  else{
    $idMensaje = substr($mensaje[1], 0,6);
    
    $usqlAnex = "update anexos set anex_estado = 4, anex_fech_envio = now() where anex_codigo='$anexCodigo'";
    $rs_updateAnexos = $db->conn->Execute($usqlAnex);

    $hist->insertarHistorico( $radicadosSel,
					    $dependencia ,
					    $codusuario,
					    $dependencia,
					    $codusuario,
					    $obser,
					    $_tipo_tx);
    $db->conn->CompleteTrans();
    //ENVIO
    include "$ruta_raiz/clasesComunes/datosDest.php";
    $dat = new DATOSDEST($db,$radSalida,$espcodi,$radDestino,$radDestino);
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

    //$sql_selectAnexos="select * from anexos where anex_radi_nume='$codigo' and sgd_dir_tipo <>7";
    $sql_selectAnexos="	SELECT	a.anex_codigo codigo
			FROM 	ANEXOS a
			INNER JOIN RADICADO b
				ON (B.RADI_NUME_RADI = A.RADI_NUME_SALIDA)
			INNER JOIN SGD_DIR_DRECCIONES DIR
				ON (DIR.RADI_NUME_RADI = A.RADI_NUME_SALIDA)
			WHERE	a.radi_nume_salida = ('$codigo')
				and dir.sgd_dir_codigo = $codigoDir
			ORDER BY a.SGD_DIR_TIPO";
    $rs_selectAnexos=$db->conn->Execute($sql_selectAnexos);
    $record_updateAnexos="UPDATE ANEXOS
			SET ANEX_ESTADO = 4
			WHERE ANEX_CODIGO = '$anexCodigo'";
    
    $rs_updateAnexos = $db->conn->Execute($record_updateAnexos);
    $db->conn->CompleteTrans();

    $sql_codigoEnvio = "select SGD_RENV_CODIGO FROM SGD_RENV_REGENVIO ORDER BY SGD_RENV_CODIGO DESC ";
    $rs_codigoEnvio = $db->conn->SelectLimit($sql_codigoEnvio,1);
    $codigoEnvio = $rs_codigoEnvio->fields["SGD_RENV_CODIGO"]+1;
    $sql_updateRadicado = "update RADICADO  set SGD_EANU_CODIGO=9 where RADI_NUME_RADI =$radSalida";
    $rs_updateRadicado = $db->conn->Execute($sql_updateRadicado);
    $db->conn->CompleteTrans();

    $sql_mailDestino="select SGD_DIR_MAIL  from sgd_dir_drecciones where radi_nume_radi='$radSalida' and sgd_dir_tipo='$radDestino'";
    $rs_mailDestino=$db->conn->Execute($sql_mailDestino);


    $email=htmlspecialchars(utf8_decode($rs_mailDestino->fields["SGD_DIR_MAIL"]));

    $record_insertRegenvio["USUA_DOC"]=$usua_doc;
    $record_insertRegenvio["SGD_RENV_CODIGO"]=$codigoEnvio;
    $record_insertRegenvio["SGD_FENV_CODIGO"]=6;
    $record_insertRegenvio["SGD_RENV_FECH"]="now()";
    $record_insertRegenvio["RADI_NUME_SAL"]=$radSalida;
    $record_insertRegenvio["SGD_RENV_DESTINO"]=$email;
    $record_insertRegenvio["SGD_RENV_MAIL"]=$email;
    $record_insertRegenvio["SGD_RENV_CERTIFICADO"]=0;
    $record_insertRegenvio["SGD_RENV_ESTADO"]=1;
    $record_insertRegenvio["SGD_RENV_NOMBRE"]=$nombre_us;
    $record_insertRegenvio["SGD_DIR_CODIGO"]=$dir_codigo;
    $record_insertRegenvio["DEPE_CODI"]=$dependencia;
    $record_insertRegenvio["SGD_DIR_TIPO"]=$radDestino;
    $record_insertRegenvio["RADI_NUME_GRUPO"]=$radSalida;
    $record_insertRegenvio["SGD_RENV_PLANILLA"]=$idMensaje;
    $record_insertRegenvio["SGD_RENV_DIR"]="email: $email";
    $record_insertRegenvio["SGD_RENV_DEPTO"]=$departamento_us;
    $record_insertRegenvio["SGD_RENV_MPIO"]=$destino;
    $record_insertRegenvio["SGD_RENV_PAIS"]=$pais_us;
    $record_insertRegenvio["SGD_RENV_OBSERVA"]="Envío realizado a través del servicio de correo electrónico certificado.";
    $record_insertRegenvio["SGD_RENV_CANTIDAD"]=1;
    $record_insertRegenvio["TIPO_ENVIO"]=2;
    $keys=array_keys($record_insertRegenvio);
    $keys=implode(',',$keys);
    $values="'".implode("','",$record_insertRegenvio)."'";
    $values=str_replace("'(SYSDATE+0)'","(SYSDATE+0)",$values);
    $sql_insertRegenvio="insert into SGD_RENV_REGENVIO ($keys) values ($values)";
    $rs_insertRegenvio = $db->conn->Execute(utf8_encode($sql_insertRegenvio));
    //$rs_insertRegenvio = $db->conn->Execute($sql_insertRegenvio);
    $db->conn->CompleteTrans();

    $envioDigital=true;
  }

  $response = array(
      'success' => true,
      'message' => $observacion . ". Código:" . $idMensaje
      //'message' => $sql_insertRegenvio// . ". Código:" . $idMensaje
    );
  
  die(json_encode($response));
}
/*

$response = array(
    'isql' => $mail
);
echo json_encode($response);
*/

/*



include "$ruta_raiz/clasesComunes/datosDest.php";
$dat = new DATOSDEST($db,$radSalida,$espcodi,$radDestino,$radDestino);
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

//$sql_selectAnexos="select * from anexos where anex_radi_nume='$codigo' and sgd_dir_tipo <>7";
$sql_selectAnexos="	SELECT	a.anex_codigo codigo
			FROM 	ANEXOS a
			INNER JOIN RADICADO b
				ON (B.RADI_NUME_RADI = A.RADI_NUME_SALIDA)
			INNER JOIN SGD_DIR_DRECCIONES DIR
				ON (DIR.RADI_NUME_RADI = A.RADI_NUME_SALIDA)
			WHERE	a.radi_nume_salida = ('$codigo')
				and dir.sgd_dir_codigo = $codigoDir
			ORDER BY a.SGD_DIR_TIPO";
$rs_selectAnexos=$db->conn->Execute($sql_selectAnexos);
$record_updateAnexos["ANEX_ESTADO"] = 4;
$record_updateAnexos["ANEX_FECH_ENVIO"] = "now()";
$usqlAnex = "update anexos set anex_estado = 4, anex_fech_envio = now() where anex_codigo='{$rs_selectAnexos->fields["CODIGO"]}'";
//$rs_updateAnexos = $db->conn->Execute($usqlAnex);
//$sql_updateAnexos = $db->conn->GetUpdateSQL($rs_selectAnexos,$record_updateAnexos);



$sql_codigoEnvio = "select SGD_RENV_CODIGO FROM SGD_RENV_REGENVIO ORDER BY SGD_RENV_CODIGO DESC ";


$rs_codigoEnvio = $db->conn->SelectLimit($sql_codigoEnvio,1);

$codigoEnvio = $rs_codigoEnvio->fields["SGD_RENV_CODIGO"]+1;
$sql_updateRadicado = "update RADICADO  set SGD_EANU_CODIGO=9 where RADI_NUME_RADI =$radSalida";
$rs_updateRadicado = $db->conn->Execute($sql_updateRadicado);


$sql_mailDestino="select SGD_DIR_MAIL  from sgd_dir_drecciones where radi_nume_radi='$radSalida' and sgd_dir_tipo='$radDestino'";
$rs_mailDestino=$db->conn->Execute($sql_mailDestino);
$email=$rs_mailDestino->fields["SGD_DIR_MAIL"];

$record_insertRegenvio["USUA_DOC"]=$usua_doc;
$record_insertRegenvio["SGD_RENV_CODIGO"]=$codigoEnvio;
$record_insertRegenvio["SGD_FENV_CODIGO"]=106;
$record_insertRegenvio["SGD_RENV_FECH"]="now()";
$record_insertRegenvio["RADI_NUME_SAL"]=$radSalida;
$record_insertRegenvio["SGD_RENV_DESTINO"]=$email;
$record_insertRegenvio["SGD_RENV_MAIL"]=$email;
$record_insertRegenvio["SGD_RENV_CERTIFICADO"]=0;
$record_insertRegenvio["SGD_RENV_ESTADO"]=1;
$record_insertRegenvio["SGD_RENV_NOMBRE"]=$nombre_us;
$record_insertRegenvio["SGD_DIR_CODIGO"]=$dir_codigo;
$record_insertRegenvio["DEPE_CODI"]=$dependencia;
$record_insertRegenvio["SGD_DIR_TIPO"]=$radDestino;
$record_insertRegenvio["RADI_NUME_GRUPO"]=$radSalida;
$record_insertRegenvio["SGD_RENV_PLANILLA"]=0;
$record_insertRegenvio["SGD_RENV_DIR"]="email: $email";
$record_insertRegenvio["SGD_RENV_DEPTO"]=$departamento_us;
$record_insertRegenvio["SGD_RENV_MPIO"]=$destino;
$record_insertRegenvio["SGD_RENV_PAIS"]=$pais_us;
$record_insertRegenvio["SGD_RENV_OBSERVA"]="";
$record_insertRegenvio["SGD_RENV_CANTIDAD"]=1;
$record_insertRegenvio["TIPO_ENVIO"]=2;
$keys=array_keys($record_insertRegenvio);
$keys=implode(',',$keys);
$values="'".implode("','",$record_insertRegenvio)."'";
$values=str_replace("'(SYSDATE+0)'","(SYSDATE+0)",$values);
$sql_insertRegenvio="insert into SGD_RENV_REGENVIO ($keys) values ($values)";



	$envioDigital=true;
	$radicadosSelText=$radSalida;

	ob_start();
	$mailDestino=$email;

	include ("$ruta_raiz/include/mail/mailInformar.php");
	$buffer = ob_get_flush();
	ob_end_clean();

  if($success===true){
	//$rs_updateAnexos = $db->conn->Execute($sql_updateAnexos);
	$rs_updateAnexos = $db->conn->Execute($usqlAnex);
	$rs_insertRegenvio = $db->conn->Execute(utf8_encode($sql_insertRegenvio));

	if (!$db->conn->HasFailedTrans()){#Verificando errores en consultas de DB
		 $request = array(
	 		"success" => true,
	 		"message" => "Enviado y registrado correctamente"
	 	);
		$db->conn->commitTrans();#Fin de transacciones inteligentes de ADODB.
	}else{
		$db->conn->FailTrans();#Invoca el Rollback de ADODB.
		$request = array(
			"success" => false,
			"message" => "Error al realizar el registro de envio., Pero se ha enviado el correo. , !?#$!*! ",
		);
		$obser="Fallo envío automático de correo electrónico";
		$radicadosSel[0] = $radPadre;
		$radicadosSel[1] = $radSalida;
		$_tipo_tx=93;
		$db->conn->StartTrans();#Iniciando transacciones inteligentes de ADODB.
		$hist->insertarHistorico( $radicadosSel,
					    $dependencia ,
					    $codusuario,
					    $dependencia,
					    $codusuario,
					    $obser,
					    $_tipo_tx);
		$db->conn->CompleteTrans();#Fin de transacciones inteligentes de ADODB.
}
}else{
		$request = array(
			"success" => false,
			"message" => "Error al enviar correo electronico, No se realiza marcacion como enviado. ",
			"debug" => $buffer
		);
		$db->conn->FailTrans();#Invoca el Rollback de ADODB.
		$obser="Fallo envío de correo electrónico";
		$radicadosSel[0] = $radPadre;
		$radicadosSel[1] = $radSalida;
		$_tipo_tx=93;
		$db->conn->StartTrans();#Iniciando transacciones inteligentes de ADODB.
		$hist->insertarHistorico( $radicadosSel,
					    $dependencia ,
					    $codusuario,
					    $dependencia,
					    $codusuario,
					    $obser,
					    $_tipo_tx);
		$db->conn->CompleteTrans();#Fin de transacciones inteligentes de ADODB.
}


#$db->conn->CompleteTrans();#Fin de transacciones inteligentes de ADODB.

print json_encode($request);
*/
?>
