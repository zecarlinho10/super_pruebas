<?php
session_start();
//error_reporting(E_ALL);
// echo 'tx session_id(): '.session_id();
ob_start();
//ini_set('display_errors', '7');

/**
 * Modulo de Formularios Web para atencion a Ciudadanos.
 * @autor Jairo Losada Correlibre.org
 * @author Correlibre.org
 * @fecha 2019/08
 * @Fundacion CorreLibre.org
 * @licencia GNU/GPL V3
 *
 * Se tiene que modificar el post_max_size, max_file_uploads, upload_max_filesize
 */
foreach ($_GET as $key => $valor)   ${$key} = $valor;//iconv("ISO-8859-1","UTF-8",$valor);
foreach ($_POST as $key => $valor)   ${$key} = $valor; //iconv("ISO-8859-1","UTF-8",$valor);
$pais_formulario = $pais;
define('ADODB_ASSOC_CASE', 1);

$ruta_raiz = "..";
$ADODB_COUNTRECS = false;
$_SESSION["USUARIO_PQRS"]="USUARIO_PQRS";

require_once("$ruta_raiz/include/db/ConnectionHandler.php");
require_once 'funciones.php';
include_once './adjuntarArchivos.php';
include ($ruta_raiz."/include/PHPMailer_v5.1/class.phpmailer.php");
require ($ruta_raiz."/conf/configPHPMailer.php");
include "$ruta_raiz/config.php";
include "$ruta_raiz/include/tx/sanitize.php";

$codUsuaRadica = 6320;
$depeCodiRadi  = 534;
$docUsuaRadica = 9999999;
$jsonDataAdi = NULL;
$db   = new ConnectionHandler($ruta_raiz);
$mail = new PHPMailer();
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
// $db->conn->debug = true;

include("$ruta_raiz/include/tx/Radicacion.php");
include("$ruta_raiz/include/tx/Metadatos.php");
$metaDatosAdi = new Metadatos($db);

// session_start();
$errorFormulario = 0;

if ($dataInfo["captcha_valido"] != "formVentanilla") {
//	echo "<script>mensajeError('<li>El captcha es incorrecto</li>');</script>";
//	exit;
}

if(isset($_SESSION["fileAnexos"])){
  $fileAnexos = $_SESSION["fileAnexos"];
}
$i=0;

//
// // $depeRadicaFormularioWeb
 if(!$usuaRadicaFormularioWeb) $usuaRadicaFormularioWeb =  1;
//
 //if(!$_SESSION['depeCodiAsigna']){
 	$_SESSION['depeCodiAsigna']=$depeRadicaFormularioWeb ;
 	$_SESSION['usuaCodiAsigna']=$usuaRadicaFormularioWeb;
 //}
if(!$_SESSION['usuaCodiAsigna']){
	$_SESSION['usuaCodiAsigna']=1;
}
$depeCodiAsigna = $_SESSION['depeCodiAsigna'];
$usuaCodiAsigna = $_SESSION['usuaCodiAsigna'];

// print_r($_SESSION);
// echo "_SESSION['depeCodiAsigna']: ". $_SESSION['depeCodiAsigna'];
// echo "\n_SESSION['usuaCodiAsigna']: ". $_SESSION['usuaCodiAsigna'];
// Si no hay usuario que asigne en tabla
if(!$_SESSION['usuaCodiAsigna']) $_SESSION['usuaCodiAsigna']=$usuaRecibeWeb;

// Si no hay dependencia que asigne en tabla
if(!$_SESSION['depeCodiAsigna']) $_SESSION['depeCodiAsigna']=$depeRadicaFormularioWeb;


// echo "\ndepeCodiAsigna: ". $depeCodiAsigna;
// echo "\nusuaCodiAsigna: ". $usuaCodiAsigna;
// echo "\n_SESSION['depeCodiAsigna']: ". $_SESSION['depeCodiAsigna'];
// echo "\n_SESSION['usuaCodiAsigna']: ". $_SESSION['usuaCodiAsigna'];
// print_r($_SESSION);
// Si no se ha definido un area de asigancion de de radicados, tomará la misma dependencia.
if(!$depeAsignaFormularioWeb) $depeAsignaFormularioWeb = $depeRadicaFormularioWeb;
// Si no existe un usuario definido para recibir, el sistema tomara el usuario con codigo 1 o Jefe.
if(!$usuaAsignaFormularioWeb) $usuaAsignaFormularioWeb = $usuaRadicaFormularioWeb;

//variables de sesion para link de archivo
// $_SESSION['dependencia'] = $depeRadicaFormularioWeb;
// $_SESSION['digitosDependencia'] = $digitosDependencia;

if(!$dataInfo['nombre_remitente']) $dataInfo['nombre_remitente']="No Registra";
if(!$dataInfo['idDpto'])  $dataInfo['idDpto']=0;
if(!$dataInfo['idMuni'])   $dataInfo['idMuni']=0;
if(!$dataInfo['direccion']) $dataInfo['direccion']="No registra";
if(!$dataInfo['telefono'])  $dataInfo['telefono']="";
if(!$dataInfo['telefono_movil'])  $dataInfo['telefono_movil']="";

if(isset($fileAnexos)){
  foreach($fileAnexos as $key  => $arrAnexo){
   $_FILES["userfile"][$i]["name"] = $arrAnexo["name"];
   $_FILES["userfile"][$i]["name_tmp"] = $arrAnexo["nameTmp"];
   $_FILES["userfile"][$i]["size"] = $arrAnexo["size"];
   $ext = end(explode(".", $arrAnexo["name"]));
   $_FILES["userfile"][$i]["ext"] = $ext;
   $i++;
}
}

if($errorFormulario==0){
	$uploader = new Uploader($_FILES);
	$uploader->FILES = $_FILES;
  $adjuntosSubidos = json_decode($adjuntosSubidos);
  $adjuntosSubidos = $_FILES;
	$uploader->subidos = $adjuntosSubidos;
	$uploader->adjuntarYaSubidos();
}
if($errorFormulario==0){
	if($dataInfo["anonimo"]==1){
		//Esto es anónimo
    if(!$dataInfo["idCont"]) $dataInfo["idCont"] = 1;
		/** $dataInfo['nombre_remitente']="Anónimo";
		$dataInfo['apellidos_remitente']="N.N";
		$dataInfo['numIdentificacion']=0;
		$dataInfo['nit'] = 0;
		$dataInfo['idDpto']=$idDpto;
		$dataInfo['idMuni']=$idMuni;
		$dataInfo['direccion_remitente']="No registra";
		$dataInfo['telefono_remitente']="No registra";
		$dataInfo['email']=$email==''?"":$email; **/
		//Puede ser anonima.
		if(!$dataInfo['nombre_remitente']) $dataInfo['nombre_remitente']="Anónimo";
		if(!$dataInfo['idDpto'])  $dataInfo['idDpto']=0;
		if(!$dataInfo['idMuni'])   $dataInfo['idMuni']=0;
		if(!$dataInfo['direccion']) $dataInfo['direccion']="No registra";
		if(!$dataInfo['telefono'])  $dataInfo['telefono']="";
		if(!$dataInfo['telefono_movil'])  $dataInfo['telefono_movil']="";

		if(!$dataInfo['email']) $dataInfo['email']= "";

	} else if ($dataInfo["anonimo"] == 0){
		//No es anónimo
		//$dataInfo['nombre_remitente']=$nombre_remitente;
		//$dataInfo['apellidos_remitente']=$apellidos_remitente;
		if($dataInfo['tipoDocumento'] == 0){
			//No selecciono tipo de documento
			//$dataInfo['numIdentificacion'] = 0;
			//$dataInfo['nit'] = 0;
		}else if($dataInfo['tipoDocumento']==5){
			//Tipo de documento NIT
			//$dataInfo['numIdentificacion'] = 0 ;
			//$dataInfo['nit'] = $numid!=""?$numid:0;
		} else{
			//Tipo de documento diferente de NIT
			//$dataInfo['numIdentificacion']=$dataInfo['$numid'];
			//$dataInfo['nit'] = 0;
		}

		if($dpto!=0 && ($muni<1 || $muni >999)){
			$muni=1;
		}


		//$dataInfo['email']=$email==''?"No registra":$email;
	}

	if($pqrsFacebook=="1"){
		//Medio de recepción Facebook
		$dataInfo['mrec_codi']=10;
	}else{
		//Medio de recepción Internet
		$dataInfo['mrec_codi']=4;
	}

	$dataInfo['tipo']=$tipoSolicitud;
	$_SESSION['campo_asunto']=$dataInfo["campo_asunto"];
	$_SESSION['desc']=textoPDF($dataInfo["campo_comentario"]);
	//TODO Imprimir el grupo de poblacional haciendo la consulta a sgd_tma_temas
	//$_SESSION['desc'].= textoPDF("Manifiesto que pertenezco al grupo pblacional: " );
	$_SESSION['desc'].= textoPDF("\n\n".$uploader->listadoImprimible);

	//Todos se responden a través del correo electrónico
//	if($mediorespuesta==0){
//		$_SESSION['desc'].=textoPDF("\nPor favor responder a través de mi correo electrónico: ".$dataInfo['email']);
//	}else if($mediorespuesta==1){
//		$_SESSION['desc'].=textoPDF("\nPor favor responder a través de mi dirección de correspondencia: ".$dataInfo['direccion_remitente']);
//	}
	//TODO Revisar que hacer con todas estas otras cosas.
	//radicado.eesp_codi
	$_SESSION['codigo_orfeo']="0";
	$dataInfo['sigla']=$_GET['sigla'];
	if(!$dataInfo['sigla']) $dataInfo['sigla'] = "0";
	$dataInfo['usuario']=1;
	if(!$dataInfo['dependencia']) $dataInfo['dependencia']=900;
	$dependenciaRad = $dataInfo['dependencia'];
	$_SESSION['radicado']=$_GET['radicado'];
	$_SESSION['documento_destino']=$_GET['documento_destino'];

	$numero_completado = "000000".$db->conn->GenID("SECR_TP2_".$secRadicaFormularioWeb);
	$numero=substr($numero_completado , -6 );
	$num_dir="*N-D*";
	$dependenciaCompletada = "00000".$depeRadicaFormularioWeb;

	$depeRadicaFormularioWeb;  // Es radicado en la Dependencia 900
	$usuaRecibeWeb ; // Usuario que Recibe los Documentos Web
	$secRadicaFormularioWeb ;

	$numeroRadicado = date('Y').substr($dependenciaCompletada,-1*$digitosDependencia).$numero."2";
	$ins_dir=array();
        $countPerson=0;
	foreach($dataPersons as $key => $dataPerson){
		$tipo_tercero=1+$countPerson;
		if($tipo_tercero==1){
                  $nomRemitenteP=$dataPerson['nombre_remitente'];
                  $apeRemitenteP=$dataPerson['apellidos_remitente'];
                  $dirRemitenteP=$dataPerson['direccion'];
                  $niRemitenteP=$dataPerson['numIdentificacion'];
                  $celRemitenteP=$dataPerson['telefono_movil'];
                  $telRemitenteP=$dataPerson['telefono'];
                  $emailRemitenteP=$dataPerson['email'] ;
		}
		if($dataPerson['tipoDocumento'] > 0 && $dataPerson['tipoDocumento'] != 5 ){
			//inserta ciudadano
		$sql ="SELECT sgd_ciu_codigo from sgd_ciu_ciudadano 
		        WHERE tdid_codi = ".$dataPerson['tipoDocumento']." and sgd_ciu_cedula = '".$dataPerson['numIdentificacion']."'";

	    $rs = $db->conn->query($sql);
	    $num_ciu = $rs->fields["SGD_CIU_CODIGO"];

	    if (!isset($num_ciu)) {
			$num_ciu=$db->conn->GenID('SEC_CIU_CIUDADANO');
	    }
		$tipdoc= $dataPerson['tipoDocumento'];
	    $recordCiu['tdid_codi'] = $dataPerson['tipoDocumento'];
	    $recordCiu['sgd_ciu_codigo'] = $num_ciu;
	    $recordCiu['sgd_ciu_direccion'] = $dataPerson['direccion'];
	    $recordCiu['sgd_ciu_nombre'] = $dataPerson['nombre_remitente'];
	    $recordCiu['sgd_ciu_telefono'] = $dataPerson['telefono_movil']." - ".$dataPerson['telefono'];
	    $apells = explode(" ", $dataPerson['apellidos_remitente']);
	    $recordCiu['sgd_ciu_apell1'] = $apells[0];
	    $recordCiu['sgd_ciu_apell2'] = $apells[1];
	    $recordCiu['sgd_ciu_email'] = $dataPerson['email'];
	    $recordCiu['muni_codi'] = $dataPerson['idMuni'];
	    $recordCiu['dpto_codi'] = $dataPerson['idDpto'];
	    $recordCiu['sgd_ciu_cedula'] = $dataPerson['numIdentificacion'];
	    $recordCiu['id_pais'] = $dataPerson['idPais'];
	    $recordCiu['id_cont'] = $dataPerson['idCont'];

	    $rsCiu = $db->conn->replace("sgd_ciu_ciudadano", $recordCiu,"sgd_ciu_codigo", true);
 	    // $rs_ins_ciu=$db->conn->Execute($ins_ciu);
			//inserta en sec_dir_drecciones
		$ins_dir[]="insert into sgd_dir_drecciones(sgd_dir_codigo,sgd_dir_tipo,sgd_oem_codigo,sgd_ciu_codigo,radi_nume_radi,sgd_esp_codi,muni_codi,dpto_codi,sgd_dir_direccion,sgd_dir_telefono,sgd_sec_codigo,sgd_dir_nombre,sgd_dir_apellido,sgd_dir_nomremdes,sgd_trd_codigo, sgd_dir_tdoc, sgd_dir_doc, sgd_dir_mail,sgd_dir_tipo_sol)
		values(".$num_dir.",$tipo_tercero,0,".$num_ciu.",$numeroRadicado,0,".$dataPerson['idMuni'].",".$dataPerson['idDpto'].",'".$dataPerson['direccion']."','".$dataPerson['telefono_movil']."-".$dataPerson['telefono']."',0,'".mb_strtoupper($dataPerson['nombre_remitente'],"utf-8")."','".mb_strtoupper($dataPerson['apellidos_remitente'],"utf-8")."','".mb_strtoupper($dataPerson['nombre_remitente'],"utf-8")." ".mb_strtoupper($dataPerson['apellidos_remitente'],"utf-8")."',1,'".$dataPerson['tipoDocumento']."','".$dataPerson['numIdentificacion']."','".$dataPerson['email']."',".$dataPerson['tipoRem'].")";

		}else if($dataPerson['tipoDocumento'] == 5){
			//TODO preguntar como tratar la llave foranea que hay en OGOTAsgc_dir_direcciones hacia ciu_ciudadano si se trata de una empresa
			$num_oem=$db->conn->GenID('SEC_OEM_EMPRESAS');
			//insertar empresa en sgc_oem_empresas
			$tipdoc= $dataPerson['tipoDocumento']-1;
			$ins_empresa="insert into sgd_oem_oempresas values($num_oem,$tipdoc,'".mb_strtoupper($dataPerson['nombre_remitente'],"utf-8")." ".mb_strtoupper($dataPerson['apellidos_remitente'],"utf-8")."', '','".$dataPerson['tipoDocumento']."','',".$dataPerson['idMuni'].",".$dataPerson['idDpto'].",'".mb_strtoupper($dataPerson['direccion'],"utf-8")."','".$dataPerson['telefono_movil']."-".$dataPerson['telefono']."')";
			$rs_ins_oem=$db->conn->Execute($ins_empresa);
			//inserta en sec_dir_drecciones
			$ins_dir[]="insert into sgd_dir_drecciones(sgd_dir_codigo,sgd_dir_tipo,sgd_oem_codigo,sgd_ciu_codigo,radi_nume_radi,sgd_esp_codi,muni_codi,dpto_codi,sgd_dir_direccion,sgd_dir_telefono,sgd_sec_codigo,sgd_dir_nombre,sgd_dir_apellido, sgd_dir_nomremdes,sgd_trd_codigo, sgd_dir_tdoc, sgd_dir_doc, sgd_dir_mail,sgd_dir_tipo_sol)
		values(".$num_dir.",$tipo_tercero,".$num_oem.",0,$numeroRadicado,0,".$dataPerson['idMuni'].",".$dataPerson['idDpto'].",'".$dataPerson['direccion']."','".$dataPerson['telefono_movil']."-".$dataPerson['telefono']."',0,'".mb_strtoupper($dataPerson['nombre_remitente'],"utf-8")."','".mb_strtoupper($dataPerson['apellidos_remitente'],"utf-8")."','".mb_strtoupper($dataPerson['nombre_remitente'],"utf-8")." ".mb_strtoupper($dataPerson['apellidos_remitente'],"utf-8")."',1,'".$dataPerson['tipoDocumento']."','".$dataPerson['numIdentificacion']."','".$dataPerson['email']."',".$dataPerson['tipoRem'].")";
		}
		else {
			//Anonimo
	    $sql ="select sgd_ciu_codigo from sgd_ciu_ciudadano where tdid_codi = ".$dataPerson['tipoDocumento']." and sgd_ciu_cedula = '".$dataPerson['numIdentificacion']."'";
	    $rs = $db->conn->query($sql);
	    $num_ciu = $rs->fields["SGD_CIU_CODIGO"];

	    if (!isset($num_ciu)) {
			$num_ciu=$db->conn->GenID('SEC_CIU_CIUDADANO');
	    }
		$tipdoc= $dataPerson['tipoDocumento'];
	    $recordCiu['tdid_codi'] = $dataPerson['tipoDocumento'];
	    $recordCiu['sgd_ciu_codigo'] = $num_ciu;
	    $recordCiu['sgd_ciu_direccion'] = $dataPerson['direccion'];
	    $recordCiu['sgd_ciu_nombre'] = $dataPerson['nombre_remitente'];
	    $recordCiu['sgd_ciu_telefono'] = $dataPerson['telefono_movil']." - ".$dataPerson['telefono'];

		$apells = explode(" ", $dataPerson['apellidos_remitente']);

		$recordCiu['sgd_ciu_apell1'] = $apells[0];
		$recordCiu['sgd_ciu_apell2'] = $apells[1];

	    $recordCiu['sgd_ciu_email'] = $dataPerson['email'];
	    $recordCiu['muni_codi'] = $dataPerson['idMuni'];
	    $recordCiu['dpto_codi'] = $dataPerson['idDpto'];
	    $recordCiu['sgd_ciu_cedula'] = $dataPerson['numIdentificacion'];
	    $recordCiu['id_pais'] = $dataPerson['idPais'];
	    $recordCiu['id_cont'] = $dataPerson['idCont'];

	    $rsCiu = $db->conn->replace("sgd_ciu_ciudadano", $recordCiu,"sgd_ciu_codigo", true);
			//inserta en sec_dir_drecciones
			$ins_dir[]="insert into sgd_dir_drecciones(sgd_dir_codigo,sgd_dir_tipo,sgd_oem_codigo,sgd_ciu_codigo,radi_nume_radi,
	    sgd_esp_codi,muni_codi,dpto_codi,sgd_dir_direccion,sgd_dir_telefono,sgd_sec_codigo,sgd_dir_nombre,sgd_dir_apellido,sgd_dir_nomremdes,
	    sgd_trd_codigo,sgd_dir_doc,sgd_dir_mail, id_cont, id_pais,sgd_dir_tipo_sol)
		values(".$num_dir.",$tipo_tercero,0,".$num_ciu.",$numeroRadicado,0,".$dataPerson['idMuni'].",".$dataPerson['idDpto'].",
	  '".$dataPerson['direccion']."','".$dataPerson['telefono_movil']."-".$dataPerson['telefono']."',0,'".strtoupper($dataPerson['nombre_remitente'])
	  ." ".strtoupper($dataPerson['apellidos_remitente'])."','"
	  .strtoupper($dataPerson['nombre_remitente'])."','".strtoupper($dataPerson['apellidos_remitente'])."',3,'"
	  .$dataPerson['numIdentificacion']."','".$dataPerson['email']."',".$dataPerson['idCont'].",".$dataPerson['idPais'].",".$dataPerson['tipoRem'].")";

		}
		$countPerson++;
	}

	$_SESSION['codigoverificacion'] = substr(sha1(microtime()), 0 , 5);
	$descripcionAnexos = $uploader->tieneArchivos?count($uploader->subidos):0;
	$descripcionAnexos .=  " Anexos";
    $carpetaCodigo = "14";  // Pqrs
	//inserta en radicado
	$ins_rad="insert into radicado (radi_nume_radi,radi_fech_radi,tdoc_codi,mrec_codi,eesp_codi,radi_fech_ofic,radi_pais,muni_codi,carp_codi
	,dpto_codi,radi_nume_hoja,radi_nume_folio,radi_desc_anex,";
	if($_SESSION['radicado']!=NULL)
	{
		$ins_rad.=" radi_nume_deri,";
	}
	$ins_rad.="radi_path,radi_usua_actu,radi_depe_actu,ra_asun,radi_depe_radi,radi_usua_radi,codi_nivel,flag_nivel,
  carp_per,radi_leido,radi_tipo_deri,sgd_fld_codigo,sgd_apli_codi,sgd_ttr_codigo,sgd_spub_codigo,sgd_tma_codigo
  ,sgd_rad_codigoverificacion,depe_codi,sgd_trad_codigo, codigo_medio, codigo_tipo_poblacion, meta_datos)
values ($numeroRadicado, now(),0,3,".$_SESSION['codigo_orfeo'].",
to_date('".date('d')."/".date('m')."/".date('Y')."','dd/mm/yyyy')
,'COLOMBIA'
,".$dataInfo['idMuni']."
,$carpetaCodigo,".$dataInfo['idDpto']."
,1,1
,'". $descripcionAnexos ."', ";

	if($_SESSION['radicado']!=NULL){
		$ins_rad.=$_SESSION['radicado'].", ";
	}
if($dataFrm[id_encuesta]='13'){
        $tipoSolicitudC='PQRS';
}else if($dataFrm[id_encuesta]=='3'){
        $tipoSolicitudC='RECONOCIMIENTO A EDIFICACIONES EXISTENTES';
}

$asuntoF = preg_replace('/[^A-Za-z0-9\s]/', '', preg_replace('/\s+/', ' ', trim(str_replace(array("\r", "\n"), '', $dataInfo["campo_asunto"]))));
$asuntoF = substr($asuntoF, 0, 400);

  $metaDatos["Contenido"] = $dataInfo["DESCRIPCION"];
	$metaDatos["Tipo solicitud"] = $tipoSolicitudC;
	$anoRad = date("Y");
	$rutaPdf ="/$anoRad/".intval($depeRadicaFormularioWeb)."/$numeroRadicado".".pdf";
	$ins_rad.="'/$anoRad/".intval($depeRadicaFormularioWeb)."/$numeroRadicado".".pdf'
	,".$usuaCodiAsigna."
	,".$depeCodiAsigna."
	,'".$asuntoF."'
	,".$depeRadicaFormularioWeb.",$codUsuaRadica,5,1,0,0,1,0,0,0,0,0,'".$_SESSION['codigoverificacion']."',$depeCodiRadi,2, ".$dataInfo['medioRespuesta'].", '".json_encode($dataInfo['tipoPoblacion'],JSON_UNESCAPED_UNICODE)."', '".json_encode($metaDatos,JSON_UNESCAPED_UNICODE)."')";
  // ^dependencia que genera,   ^Usuario que se asigna la radicacion.
  	//$db->conn->debug = true;

  if($rs_ins_rad=$db->conn->Execute($ins_rad)){
	  foreach($ins_dir as $id){
        
		$numDir=$db->conn->GenID('SEC_DIR_DRECCIONES');
		$id=str_replace($num_dir,$numDir,$id);
		$rs_ins_dir=$db->conn->Execute($id);
	  }
	}else{
		die;
	}

	//Inserta historico
	$ins_his="insert into hist_eventos (depe_codi,hist_fech,usua_codi,radi_nume_radi,hist_obse,usua_codi_dest,usua_doc,sgd_ttr_codigo,hist_doc_dest,depe_codi_dest)
values($depeCodiRadi,now(),$codUsuaRadica,$numeroRadicado,'RADICACION PAGINA WEB',".$usuaCodiAsigna.",".$docUsuaRadica.",2,'".$_SESSION['documento_destino']."',".$depeCodiAsigna.")";
	$rs_ins_his=$db->conn->Execute($ins_his);
  //echo "$depeAsignaFormularioWeb, $usuaAsignaFormularioWeb<br>";
	//num radicado completo
	$_SESSION['radcom']=$numeroRadicado;


	$uploader->bodega_dir .= date('Y') . "/" . $depeRadicaFormularioWeb . "/docs/";
	$uploader->moverArchivoCarpetaBodegaYaSubidos($numeroRadicado);


	//trae usualogin

  $sql_login="select usua_login
              from usuario where usua_codi=".$usuaAsignaFormularioWeb."
              and depe_codi=".$depeAsignaFormularioWeb;
  $rs_login=$db->conn->Execute($sql_login);
  if(!$loginUsuarioRadicadorFormWeb){
	 $loginUsuarioRadicadorFormWeb = $rs_login->fields["USUA_LOGIN"];
	 $_SESSION["krd"] = $rs_login->fields["USUA_LOGIN"];
  }



  // inserta los metadatos
  // $db->conn->debug = true;
  // var_dump($_POST);
  if(isset($dataFrm[id_encuesta]) && $dataFrm[id_encuesta] != 0 ){
    $idForm = 1;
    $idForm = $dataFrm[id_encuesta];
    $etapaProceso = $metaDatosAdi->getEtapaProcesoByForm($idForm);
    $fields = $metaDatosAdi->getFields($etapaProceso["PROCESO"],$etapaProceso["ETAPA"]);

    if($fields != false){
      $jsonDataAdi = $metaDatosAdi->postToJson($_POST["dataFrm"],$fields);
      if(!is_null($jsonDataAdi) && !is_null($numeroRadicado)){
        $respuesta= $metaDatosAdi->agregarMetadatos($etapaProceso["PROCESO"],$jsonDataAdi,$etapaProceso["ETAPA"],$numeroRadicado,null,$depeCodiRadi,$codUsuaRadica);
        if ($respuesta['return']){
          // echo $respuesta['msg'];
        } else {
          $metaDatosAdi->modificarMetadatos($etapaProceso["PROCESO"],$jsonDataAdi,$etapaProceso["ETAPA"],$numeroRadicado,null,$depeCodiRadi,$codUsuaRadica);
        }
      }
    }
  }
  // $db->conn->debug = false;
  // finaliza de insertar metadatos


	//insertar anexos
	$fechaval=valida_fecha($db);
	$_SESSION['cantidad_adjuntos'] = 0;
if(isset($_SESSION["fileAnexos"])){
	if (count($uploader->subidos["userfile"])){
    $uploader->adjuntarArchivos();
		for($i=0; $i <= count($uploader->subidos["userfile"]);$i++)
		{

			if(strlen($uploader->subidos["userfile"][$i]["name_tmp"]) == 0){
				continue;

			}

      		$arrArchivo = explode(".",$uploader->subidos["userfile"][$i]["name"]);
			$_SESSION['cantidad_adjuntos'] = count($uploader->subidos["userfile"]);
			$extension = strtolower(end($arrArchivo));
			$sql_tipoAnex = "select anex_tipo_codi from anexos_tipo where anex_tipo_ext = '".$extension ."'";
			$rs_tipoAnexo = $db->conn->Execute($sql_tipoAnex);
			$tipoCodigo = 24;
			$descAnexoNombre  = trim($arrFileAnexos[$i+1]["fileNombreArchivo"]);
			$anexoTprCodigo   = $arrFileAnexos[$i+1]["fileTprCodigo"];
			if(intval($anexoTprCodigo)) $sgdTprCodigo = intval($anexoTprCodigo);
                else $sgdTprCodigo = "0"; 
			if(!$rs_tipoAnexo->EOF){
				$tipoCodigo = $rs_tipoAnexo->fields["ANEX_TIPO_CODI"];
			}else {
				$sql_tipoAnex = "select anex_tipo_codi from anexos_tipo where anex_tipo_ext = '*'";
				$rs_tipoAnexo = $db->conn->Execute($sql_tipoAnex);
				if(!$rs_tipoAnexo->EOF){
					$tipoCodigo = $rs_tipoAnexo->fields["ANEX_TIPO_CODI"];
				}
			}
	  $fileName = $uploader->subidos["userfile"][$i]["name"] ." | $descAnexoNombre";
      $nombArchivo = $numeroRadicado."_".sprintf("%05d",($i+1)).".".$uploader->subidos["userfile"][$i]["ext"];
	  $ins_anex="insert into anexos(anex_radi_nume,anex_codigo,anex_tipo,anex_tamano,anex_solo_lect,anex_creador,anex_desc,anex_numero,anex_nomb_archivo,anex_borrado,anex_origen,anex_salida,anex_estado,sgd_rem_destino,sgd_dir_tipo,anex_depe_creador,anex_fech_anex,anex_hash)
        values(".$numeroRadicado.",".$numeroRadicado.sprintf("%05d",($i+1)).",".$tipoCodigo.",".$uploader->subidos["userfile"][$i]["size"].",'S','".$loginUsuarioRadicadorFormWeb
        ."','Archivo: $fileName',1,'".$nombArchivo."','N',0,0,0,1,1,"
        .$depeRadicaFormularioWeb.",now(),'".$uploader->sha1sums[$i]."')";
        //$db->conn->debug = true;
			$rs_ins_anex = $db->conn->Execute($ins_anex);
		//$db->conn->debug = false;
		
		$arrAnexos[] = "$descAnexoNombre : $fileName ($sgdTprCodigo)";
    }
	}else{

  }
}  // Fin de Cargeue de anexos si los hay.

require('barcode.php');
include_once "$ruta_raiz/config.php";
$_SESSION['depeRadicaFormularioWeb']=$depeRadicaFormularioWeb;
$depeNomb = "";
$muniNomb = "";
$deptNomb = "";
$paisNomb = "";
$sql_depeNomb = "select depe_nomb from dependencia where depe_codi = ". $depeRadicaFormularioWeb;
				$rs_depeNomb = $db->conn->Execute($sql_depeNomb);
				if(!$rs_depeNomb->EOF){
					$depeNomb = substr($rs_depeNomb->fields["DEPE_NOMB"],0,40);
				}

$sql_muniNomb = "select muni_nomb from municipio where muni_codi = ". $dataInfo['idMuni'] . " and dpto_codi = " . $dataInfo['idDpto'] ;
				$rs_muniNomb = $db->conn->Execute($sql_muniNomb);
				if(!$rs_muniNomb->EOF){
					$muniNomb = $rs_muniNomb->fields["MUNI_NOMB"];
				}else {
					$muniNomb = "";
				}

$sql_dptoNomb = "select dpto_nomb from departamento where dpto_codi = ". $dataInfo['idDpto'] . " and id_pais = ". $dataInfo['idPais'] . "";
				$rs_dptoNomb = $db->conn->Execute($sql_dptoNomb);
				if(!$rs_dptoNomb->EOF){
					$deptNomb = $rs_dptoNomb->fields["DPTO_NOMB"];
				}else{
					$deptNomb = "";
				}

$sql_paisNomb = "select nombre_pais from sgd_def_paises where id_pais = ". $dataInfo['idPais'] ;
    $rs_paisNomb = $db->conn->Execute($sql_paisNomb);
    if(!$rs_paisNomb->EOF){
            $paisNomb = $rs_paisNomb->fields["NOMBRE_PAIS"];
    }else{
            $paisNomb = "No Registra";
  }

if(!trim($dataInfo['nombre_remitente']))  $dataInfo['nombre_remitente'] = "No se Proporciona Remitente.";


$pdf=new PDF_Code39();
$pdf->AddPage();

$pdf->Code39(110,25,$_SESSION['radcom'],1,8);
$pdf->Text(130,37,textoPDF("Radicado N°. ".$_SESSION['radcom']));
$logoEntidad = "logo_".$entidad.".png";
$pdf->Image($ruta_raiz."/img/$logoEntidad",12,20,75,20);
//$pdf->SetFont('Arial','',16);
//$pdf->Text(110,40,textoPDF(textoPDF($entidad_largo)));
$pdf->Text(110,41,textoPDF(date('d')." - ".date('m')." - ".date('Y')." ".date('h:i:s')) . "     Anexos: ". $_SESSION['cantidad_adjuntos'] );
$pdf->SetFont('Arial','',8);
$pdf->Text(110,45,textoPDF("Destino: ". $depeRadicaFormularioWeb . " " . substr($depeNomb, 0,10) ." - Rem/D: ". substr($nomRemitenteP,0,10)." ".substr($apeRemitenteP,0,10)));
$pdf->SetFont('Arial','',7);
$pdf->Text(110,48,textoPDF("Consulte el estado de su trámite en nuestra página web."));
$pdf->Text(110,51,textoPDF("". $httpWebOficial));
$pdf->Text(135,54,textoPDF("Código de verificación: " . $_SESSION['codigoverificacion']));
//$pdf->Text(110,51,textoPDF(strtoupper($dataInfo['nombre_remitente'])." ".strtoupper($dataInfo['apellidos_remitente'])));
//$pdf->Text(110,55,$dataInfo['numIdentificacion']!='0'?$dataInfo['numIdentificacion']:$dataInfo['nit']);
$muniHeaderPdf = ucwords(mb_strtolower($muniNomb,"utf-8")). ", ". ucwords(mb_strtolower($deptNomb,"utf-8"));
$pdf->Text(12,67,textoPDF($muniHeaderPdf.", ".date('d')." de ".ucwords(mb_strtolower(nombremes(date('m')), "utf-8"))." de ".date('Y')));
$pdf->Text(12,81,textoPDF("Señores"));
$pdf->SetFont('','B');
$pdf->Text(12,85,textoPDF($entidad_largo));
$pdf->SetFont('','');
$pdf->Text(12,89,textoPDF($entidad_dir.""));
$pdf->Text(12,93,textoPDF('Teléfono: '.$entidad_tel));
//$pdf->Text(12,97,textoPDF('soluciones@cajaviviendapopular.gov.co'));
$pdf->Text(12,97,textoPDF("Bogotá DC"));
$pdf->SetFont('','B');
if($dataFrm[id_encuesta]=='2'){
	$tipoSolicitudC='APOYO TÉCNICO';
}else if($dataFrm[id_encuesta]=='3'){
        $tipoSolicitudC='RECONOCIMIENTO A EDIFICACIONES EXISTENTES';
}
$pdf->Text(12,109,textoPDF(' Asunto: Solicitud de '.$tipoSolicitudC.' – Radicado '. $_SESSION['radcom']));
$pdf->SetFont('','');
$pdf->Text(12,117,textoPDF("Respetados señores,"));
$pdf->SetXY(12,125);
$pdf->MultiCell(0,4,textoPDF("Mediante la presente me permito elevar ante la entidad solicitud de ".$tipoSolicitudC." en el marco de lo previsto por la Ley 1848 de 2017 reglamentada por el Decreto Nacional 1333 de 2020."),0,'L');
$pdf->Text(13,137,textoPDF("Conforme lo anterior me permito remitir la siguiente información:"));
	
//, de la Localidad de _________________________ identificado con CHIP ___________, y con folio de matrícula inmobiliaría No. ___________.",0,'L');
//$pdf->Text(12,99,textoPDF("Asunto : ".mb_strtoupper($dataInfo['campo_asunto'],"utf-8")));
//$pdf->SetXY(11,180);
//$pdf->MultiCell(0,4,textoPDF($_SESSION['desc'],0));
//$pdf->MultiCell(0,4,$_SESSION['desc'],0);
//$pdf->Text(12,190,"Tema:" . utf8_decode(str_replace("----- Seleccione ----","",str_replace("undefined","",$dataFrm["Temas"]))));

if(!is_null($jsonDataAdi)){
	//include "$ruta_raiz/survey/model/Fields.model.php";
	//$fieldsObj = new Fields();
	
	$jsonTmp= castIdByDescriptionJson($jsonDataAdi,$db);
	
    $jsonTmp =  mb_convert_encoding( $jsonTmp , "UTF-8",mb_detect_encoding($jsonTmp, "UTF-8, ISO-8859-1, ISO-8859-15", true) );
	$pdf->SetXY(12,144);
	//$pdf->MultiCell(0,4,textoPDF("\n" . str_replace('{',"",str_replace('}',"",str_replace(',',",\n",str_replace('"','',$jsonTmp))))),0,'L');
	//$pdf->MultiCell(0,4,"Datos adicionales:\n" . str_replace('{'," ",str_replace('}',"",str_replace(',',",\n",$jsonDataAdi))),0,'L');
	$metaDatosHtml = "<table>";
	$i=0;
	
	$arrMetaDatos = json_decode($jsonDataAdi);
	//var_dump($arrMetaDatos);
	$pdfYpos = 140;
	$jsonTmp = json_decode($jsonTmp);
	foreach($jsonTmp as $key => $val){
		if($key=="Descripción de los hechos"){
			$keyAsunto = $key;
			$valAsunto = $val;
		}else{
		if($i==0) $metaDatosHtml .= "<tr>";
		$metaDatosHtml .= "<td><b>$key</b></td><td>".$val."</td>";
		if($i>=1) $metaDatosHtml .= "</tr>";
		$i++;
		if($i>=2) $i=0;
		$pdf->SetXY(12,$pdfYpos);
		$pdf->SetFont('','B');
		$pdf->MultiCell(0,4,textoPDF("$key:"));
		$pdf->SetXY(70,$pdfYpos);
		$pdf->SetFont('','');
		$pdf->MultiCell(0,4,textoPDF("$val"));	
		$pdfYpos += 3; 
		}
		
	}
        $pdfYpos+=2;
	$pdf->SetXY(12,$pdfYpos);
	$pdf->SetFont('','B');
	$pdf->MultiCell(0,4,textoPDF("$keyAsunto:"));
	$pdf->SetXY(12,$pdfYpos+3);
	$pdf->SetFont('','');
        $valAsunto=substr($valAsunto,0,2000);
	$pdf->MultiCell(0,4,textoPDF("$valAsunto"));	
		
	$lineasAsunto = strlen($valAsunto)/160;
	$espacioAsunto = $lineasAsunto*3;
	$metaDatosHtml .= "</table>";
	//$pdf->WriteHTML($metaDatosHtml);

}

if(strlen($valAsunto)>500){
       $offset_adjuntos=10;
    
}else{

      $offset_adjuntos=5;
}

$pdfYpos += 15+$espacioAsunto; 
$pdf->ln($offset_adjuntos);
$pdfYpos+=$offset_adjuntos;
$pdf->SetXY(12,$pdfYpos);
$pdf->SetFont('','B');
$pdf->MultiCell(0,4,textoPDF("Adjuntos enviados:"));
//echo "$metaDatosHtml";
$pdfYpos += 6;
$pdf->SetFont('','');
foreach($arrAnexos as $key => $val){
	$pdf->SetXY(12,$pdfYpos);
	$pdf->MultiCell(0,4,textoPDF("$val"));	
	$pdfYpos += 3;

}
if(count($arrAnexos)>1){
$pdfYpos += 10;
}else{
  $pdfYpos+=20;
}
//$pdf->ln(15);
$pdf->Text(12,$pdfYpos,"Cordialmente,");
$pdf->SetFont('','B');
$pdfYpos += 5;
$pdf->Text(12,$pdfYpos,textoPDF(($nomRemitenteP)." ".$apeRemitenteP));
$pdf->SetFont('','');
$tipoDoc="";
if($dataInfo['tipoDocumento']=='1') $tipoDoc = "C.C.";
if($dataInfo['tipoDocumento']=='2') $tipoDoc = "Nit";
$textoFinal = "$tipoDoc ". $niRemitenteP;
$pdfYpos += 3;
$pdf->Text(12,$pdfYpos,textoPDF($textoFinal));
$pdfYpos += 3;
$pdf->Text(12,$pdfYpos,textoPDF($dataInfo['direccion'] . " " . $muniNomb . ", ". $deptNomb . "."));
$pdfYpos += 3;
$pdf->Text(12,$pdfYpos,textoPDF($paisNomb));
$pdfYpos += 3;
$pdf->Text(12,$pdfYpos,textoPDF("Tel. " . $celRemitenteP."-".$telRemitenteP));
$pdfYpos += 3;
$pdf->Text(12,$pdfYpos,textoPDF($emailRemitenteP));

$qrImageRad = "$ruta_raiz/bodega/tmp/filaQr".$numeroRadicado.".png";
//shell_exec("qrencode '".$httpWebConsulta."?idRadicado=$numeroRadicado&idToken=".$_SESSION['codigoverificacion']."' -o ".$qrImageRad);
//$pdf->Text(155,280,textoPDF("Verifique su solicitud, escaneando el QR"));
//$pdf->Image($qrImageRad,160,236,40,40);

//guarda documento en un SERVIDOR
 // $pdf->Output("$ruta_raiz/bodega/tmp/".$_SESSION['radcom'].".pdf",'F');
$pdf->Output("$ruta_raiz/bodega/$rutaPdf",'F');

//Realizar el conteo de hojas del radicado final//
if($conteoPaginas = getNumPagesPdf("$ruta_raiz/bodega/$rutaPdf")){
}else{
	$conteoPaginas = 1;
}
  $sqlu = "UPDATE radicado SET RADI_NUME_FOLIO = $conteoPaginas where radi_nume_radi=" . $_SESSION['radcom'];
  $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
  $db->conn->Execute($sqlu);


echo "<font color=''>";
    $usMailSelect  = $correoSalienteFormWeb;
    $mail->IsSMTP(); // telling the class to use SMTP
    $mail->AddReplyTo($usMailSelect);
    $mail->SetFrom($usMailSelect,"Respuesta Solicitud $entidad .");
    $mail->Host       = $servidorSmtp;
    $mail->Port       = $puertoSmtp;
    $mail->SMTPDebug  = "0";  // 1 = errors and messages // 2 = messages only
    $mail->SMTPSecure = $SMTPSecure;
    $mail->SMTPAuth   = true;
    $mail->AuthType   = "PLAIN";
    $mail->SMTPOptions = array( 'ssl'=> array('verify_peer' => false, 'verify_peer_name'=>false, 'allow_self_signed' => true)); //remove this part once you get the SSL Certificate working

    $mail->Username   = $correoSalienteFormWeb;   // SMTP account username
    $mail->Password   = $passwordCorreoSalienteFormWeb; // SMTP account password
    $mail->Subject    = "Radicado " .$numeroRadicado . ", ".$entidad;
    $mail->AltBody    = "Para ver el mensaje, por favor use un visor de E-mail compatible!";
    $url=true;
    $mail->AddAttachment("$ruta_raiz/bodega/$rutaPdf");
    if($dataInfo['email']) {
	    $mail->AddAddress($dataInfo['email']);
    }
    // $mail->AddAddress("agarciab@cnsc.gov.co");

    //$mail->AddAddress("jlosada@gmail.com");
    //echo "<hr> servidor : $servidorSmtp , Puerto: $puertoSmtp ,  Username   = $correoSalienteFormWeb , Password   = $passwordCorreoSalienteFormWeb <hr> ";
    $asu .= "<hr><small>$entidad, </small>";
    $mail->MsgHTML("Se adjunta el archivo radicado");

    // $_SESSION["idFormulario"] = "";
}
// destruir la sesión, al termianr el radicado.
session_destroy();
?>

<table width="80%" border="0" align="center" cellpadding="0"
	cellspacing="0" bgcolor="#FFFFFF">
	<tr>
		<td align="center">
		</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>

	<?php if($errorFormulario==0){?>
	<tr>
	<td align="center"><br><br>
	Su solicitud ha sido registrada de forma exitosa con el radicado No. <b><?=$numeroRadicado?></b> y código de verificación <b><?=$_SESSION['codigoverificacion'] ?></b>.
	Por favor tenga en cuenta estos datos para que realice la consulta del estado a su solicitud a través de la página web <?=$httpWebOficial?>.
	</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td align="center">Presione el enlace <strong>Descargar Documento Enviado</strong> si desea almacenarlo y visualizarlo en PDF.<br><br>
		Para finalizar la solicitud pulse <strong>Cerrar</strong>.</td>
	</tr>
	<tr>
		<td align="center">&nbsp;</td>
	</tr>
	<tr>
		<td align="center">
      <br><br>
      <?php
        include_once "$ruta_raiz/tx/verLinkArchivo.php";

        $verLinkArch = new verLinkArchivo($db);
        $resulVal = $verLinkArch->valPermisoRadi($numeroRadicado);
        $verImg = $resulVal['verImg'];
        $radicado_path = $resulVal['pathImagen'];
		echo "<a  \"vinculos\" href=\"#\" onclick=\"funlinkArchivo($numeroRadicado,'$ruta_raiz');\"> Descargar Documento Enviado.</a><br><br>";
		//header("Content-disposition: attachment; filename=nombre_del_archivo.extension");
		
      ?>

			<input type="button" name="Cerrar" value="Cerrar"
			   onclick="window.location='<?=$httpWebOficial?>'" />
	</tr>
	<tr>
		<td align="center">&nbsp;</td>

	<?php
  //var_dump($_POST["dataFrm"]);
  if($_POST["dataFrm"]){
     $jsonData = $_POST["dataFrm"];
     $idTema = $jsonData["idTema"];
     //echo "\n\n **** $idTema **** \n\n";
     $record["json_data"] = "'".json_encode($jsonData)."'";
     $record["sgd_caad_id"] = $jsonData["tema_".$idTema];
     $record["radi_nume_radi"] = $numeroRadicado;
     //$db->conn->debug = true;
     //echo "pass";
     $rs = $db->conn->replace("sgd_crad_clasificacionrad",$record,'id');

     //echo "Se grabo Log $rs .";
  }
?>
	<SCRIPT>
	// Muestra las imagenes de los radicados
	function funlinkArchivo(numrad, rutaRaiz){
	    var nombreventana = "linkVistArch";
	    var url           = rutaRaiz + "/linkArchivo.php?numrad="+numrad+"&consult=PQRS&codigoVerifica=<?=$_SESSION['codigoverificacion']?>";
	    var ventana       = window.open(url,nombreventana,'scrollbars=1,height=50,width=250');
	    //setTimeout(nombreventana.close, 70);
	    return;
	}
	</SCRIPT>
<?php
	// Enviar salida a usuario y continuar con el elvio del correo electrónico.
	echo str_pad(' ',4096)."\n";
	ob_end_flush();
	while ($dataInfo['email']!="" && (!$exito) && ($intentos < 1)) {
		$exito = $mail->Send();
		$intentos=$intentos+1;
		//sleep(7);
	}
	if($dataInfo['email']!="" && $exito){
		echo "<tr><td>Correo enviado correctamente a: ".$dataInfo['email']."</td></tr>";
  }

  echo "<hr>".$_SESSION['depeCodiAsigna'];
  echo "- ".$_SESSION['usuaCodiAsigna'];

  // Finalmente, destruir la sesión.
          //session_destroy();
          //session_start();
      } else if($errorFormulario==2){
        ?>
		<tr>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>

		<tr>
			<td><font color=red><b>Ocurrió un error en al subida de archivo</b></font></td>
			<tr>
			<td>
			<?php echo implode($uploader->messages);?>
			</td>
			</tr>
		</tr>
		<td>
		<form name=back action="javascript:history.go(-1)()" method=post><input
			type=submit value="Atr&aacute;s"></form>
		</td>
		<?php } ?>
</table>
<?php

  function castIdByDescriptionJson($fields,$db){
	  $fs=json_decode($fields);
	  $arr=array();
	  foreach($fs as $k => $v){
		  $sql="SELECT field_description from fields where field_id='$k'";
		      $rs = $db->conn->Execute($sql);
		      if(!$rs->EOF){
			      $arr[$rs->fields["FIELD_DESCRIPTION"]]=$v;
		      }else{
			      $arr[$k]=$v;
		      }
	  }
	  return json_encode($arr);
  }
?>
