<?php
session_start();
error_reporting(E_ALL);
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

$codUsuaRadica = 6;
$depeCodiRadi = 999;
$jsonDataAdi =NULL;
$db   = new ConnectionHandler($ruta_raiz);
$mail = new PHPMailer();
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
//$db->conn->debug = true;
include("$ruta_raiz/include/tx/Radicacion.php");
include("$ruta_raiz/include/tx/Metadatos.php");
$metaDatosAdi = new Metadatos($db);

// $db->conn->debug = true;
session_start();
$errorFormulario = 0;

if ($dataInfo["captcha_valido"] != "formVentanilla") {
	echo "<script>mensajeError('<li>El captcha es incorrecto</li>');</script>";
	exit;
}

if(isset($_SESSION["fileAnexos"])){
  $fileAnexos = $_SESSION["fileAnexos"];
}
$i=0;


// $depeRadicaFormularioWeb
if(!$usuaRadicaFormularioWeb) $usuaRadicaFormularioWeb =  1;

if(!$_SESSION['depeCodiAsigna']){
	$_SESSION['depeCodiAsigna']=$depeRadicaFormularioWeb ;
	$_SESSION['usuaCodiAsigna']=$usuaRadicaFormularioWeb;
}
   if(!$_SESSION['usuaCodiAsigna']){
      $_SESSION['usuaCodiAsigna']=1;
   }
$depeCodiAsigna = $_SESSION['depeCodiAsigna'];
$usuaCodiAsigna = $_SESSION['usuaCodiAsigna'];
// Si no se ha definido un area de asigancion de de radicados, tomará la misma dependencia.
if(!$depeAsignaFormularioWeb) $depeAsignaFormularioWeb = $depeRadicaFormularioWeb;
// Si no existe un usuario definido para recibir, el sistema tomara el usuario con codigo 1 o Jefe.
if(!$usuaAsignaFormularioWeb) $usuaAsignaFormularioWeb = 1;

//variables de sesion para link de archivo
$_SESSION['dependencia'] = $depeRadicaFormularioWeb;
$_SESSION['digitosDependencia'] = $digitosDependencia;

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
	$num_dir=$db->conn->GenID('SEC_DIR_DRECCIONES');
	$dependenciaCompletada = "00000".$depeRadicaFormularioWeb;

	$depeRadicaFormularioWeb;  // Es radicado en la Dependencia 900
	$usuaRecibeWeb ; // Usuario que Recibe los Documentos Web
	$secRadicaFormularioWeb ;

	$numeroRadicado = date('Y').substr($dependenciaCompletada,-1*$digitosDependencia).$numero."2";

	if($dataInfo['tipoDocumento'] > 0 && $dataInfo['tipoDocumento'] != 5 ){
		//inserta ciudadano
		$num_ciu=$db->conn->GenID('SEC_CIU_CIUDADANO');
		$tipdoc= $dataInfo['tipoDocumento'];
    $recordCiu['tdid_codi'] = $dataInfo['tipoDocumento'];
    $recordCiu['sgd_ciu_codigo'] = $num_ciu;
    $recordCiu['sgd_ciu_direccion'] = $dataInfo['direccion'];
    $recordCiu['sgd_ciu_nombre'] = $dataInfo['nombre_remitente'];
    $recordCiu['sgd_ciu_telefono'] = $dataInfo['telefono_movil']." - ".$dataInfo['telefono'];
    $recordCiu['sgd_ciu_apell1'] = $dataInfo['apellidos_remitente'];
    $recordCiu['sgd_ciu_email'] = $dataInfo['email'];
    $recordCiu['muni_codi'] = $dataInfo['idMuni'];
    $recordCiu['dpto_codi'] = $dataInfo['idDpto'];
    $recordCiu['sgd_ciu_cedula'] = $dataInfo['numIdentificacion'];
    $recordCiu['id_pais'] = $dataInfo['idPais'];
    $recordCiu['id_cont'] = $dataInfo['idCont'];

    $rsCiu = $db->conn->replace("sgd_ciu_ciudadano", $recordCiu,"sgd_ciu_codigo", true);

    // $rs_ins_ciu=$db->conn->Execute($ins_ciu);
		//inserta en sec_dir_drecciones
		$ins_dir="insert into sgd_dir_drecciones(sgd_dir_codigo,sgd_dir_tipo,sgd_oem_codigo,sgd_ciu_codigo,radi_nume_radi,sgd_esp_codi,muni_codi,dpto_codi,sgd_dir_direccion,sgd_dir_telefono,sgd_sec_codigo,sgd_dir_nombre,sgd_dir_apellido,sgd_dir_nomremdes,sgd_trd_codigo,sgd_dir_doc,sgd_dir_mail)
	values(".$num_dir.",1,0,".$num_ciu.",$numeroRadicado,0,".$dataInfo['idMuni'].",".$dataInfo['idDpto'].",'".$dataInfo['direccion']."','".$dataInfo['telefono_movil']."-".$dataInfo['telefono']."',0,'".mb_strtoupper($dataInfo['nombre_remitente'],"utf-8")."','".mb_strtoupper($dataInfo['apellidos_remitente'],"utf-8")."','".mb_strtoupper($dataInfo['nombre_remitente'],"utf-8")." ".mb_strtoupper($dataInfo['apellidos_remitente'],"utf-8")."',1,'".$dataInfo['numIdentificacion']."','".$dataInfo['email']."')";

	}else if($dataInfo['tipoDocumento'] == 5){
		//TODO preguntar como tratar la llave foranea que hay en OGOTAsgc_dir_direcciones hacia ciu_ciudadano si se trata de una empresa
		$num_oem=$db->conn->GenID('SEC_OEM_EMPRESAS');
		//insertar empresa en sgc_oem_empresas
		$tipdoc= $dataInfo['tipoDocumento']-1;
		$ins_empresa="insert into sgd_oem_oempresas values($num_oem,$tipdoc,'".mb_strtoupper($dataInfo['nombre_remitente'],"utf-8")." ".mb_strtoupper($dataInfo['apellidos_remitente'],"utf-8")."', '','".$dataInfo['nit']."','',".$dataInfo['idMuni'].",".$dataInfo['idDpto'].",'".mb_strtoupper($dataInfo['direccion'],"utf-8")."','".$dataInfo['telefono_movil']."-".$dataInfo['telefono']."')";
		$rs_ins_oem=$db->conn->Execute($ins_empresa);
		//inserta en sec_dir_drecciones
		$ins_dir="insert into sgd_dir_drecciones(sgd_dir_codigo,sgd_dir_tipo,sgd_oem_codigo,sgd_ciu_codigo,radi_nume_radi,sgd_esp_codi,muni_codi,dpto_codi,sgd_dir_direccion,sgd_dir_telefono,sgd_sec_codigo,sgd_dir_nombre,sgd_dir_apellido, sgd_dir_nomremdes,sgd_trd_codigo,sgd_dir_doc,sgd_dir_mail)
	values(".$num_dir.",1,".$num_oem.",0,$numeroRadicado,0,".$dataInfo['idMuni'].",".$dataInfo['idDpto'].",'".$dataInfo['direccion']."','".$dataInfo['telefono_movil']."-".$dataInfo['telefono']."',0,'".mb_strtoupper($dataInfo['nombre_remitente'],"utf-8")."','".mb_strtoupper($dataInfo['apellidos_remitente'],"utf-8")."','".mb_strtoupper($dataInfo['nombre_remitente'],"utf-8")." ".mb_strtoupper($dataInfo['apellidos_remitente'],"utf-8")."',1,'".$dataInfo['nit']."','".$dataInfo['email']."')";
	}
	else {
		//Anonimo
		$num_ciu=$db->conn->GenID('SEC_CIU_CIUDADANO');
		$tipdoc= $dataInfo['tipoDocumento'];
    $num_ciu=$db->conn->GenID('SEC_CIU_CIUDADANO');
		$tipdoc= $dataInfo['tipoDocumento'];
    $recordCiu['tdid_codi'] = $dataInfo['tipoDocumento'];
    $recordCiu['sgd_ciu_codigo'] = $num_ciu;
    $recordCiu['sgd_ciu_direccion'] = $dataInfo['direccion'];
    $recordCiu['sgd_ciu_nombre'] = $dataInfo['nombre_remitente'];
    $recordCiu['sgd_ciu_telefono'] = $dataInfo['telefono_movil']." - ".$dataInfo['telefono'];
    $recordCiu['sgd_ciu_apell1'] = $dataInfo['apellidos_remitente'];
    $recordCiu['sgd_ciu_email'] = $dataInfo['email'];
    $recordCiu['muni_codi'] = $dataInfo['idMuni'];
    $recordCiu['dpto_codi'] = $dataInfo['idDpto'];
    $recordCiu['sgd_ciu_cedula'] = $dataInfo['numIdentificacion'];
    $recordCiu['id_pais'] = $dataInfo['idPais'];
    $recordCiu['id_cont'] = $dataInfo['idCont'];

    $rsCiu = $db->conn->replace("sgd_ciu_ciudadano", $recordCiu,"sgd_ciu_codigo", true);
		//inserta en sec_dir_drecciones
		$ins_dir="insert into sgd_dir_drecciones(sgd_dir_codigo,sgd_dir_tipo,sgd_oem_codigo,sgd_ciu_codigo,radi_nume_radi,
    sgd_esp_codi,muni_codi,dpto_codi,sgd_dir_direccion,sgd_dir_telefono,sgd_sec_codigo,sgd_dir_nombre,sgd_dir_apellido,sgd_dir_nomremdes,
    sgd_trd_codigo,sgd_dir_doc,sgd_dir_mail, id_cont, id_pais)
	values(".$num_dir.",1,0,".$num_ciu.",$numeroRadicado,0,".$dataInfo['idMuni'].",".$dataInfo['idDpto'].",
  '".$dataInfo['direccion']."','".$dataInfo['telefono_movil']."-".$dataInfo['telefono']."',0,'".strtoupper($dataInfo['nombre_remitente'])
  ." ".strtoupper($dataInfo['apellidos_remitente'])."','"
  .strtoupper($dataInfo['nombre_remitente'])."','".strtoupper($dataInfo['apellidos_remitente'])."',3,'"
  .$dataInfo['numIdentificacion']."','".$dataInfo['email']."',".$dataInfo['idCont'].",".$dataInfo['idPais'].")";

	}

	$_SESSION['codigoverificacion'] = substr(sha1(microtime()), 0 , 5);
	$descripcionAnexos = $uploader->tieneArchivos?count($uploader->subidos):0;
	$descripcionAnexos .=  " Anexos";

	//inserta en radicado
	$ins_rad="insert into radicado (radi_nume_radi,radi_fech_radi,tdoc_codi,mrec_codi,eesp_codi,radi_fech_ofic,radi_pais,muni_codi,carp_codi
	,dpto_codi,radi_nume_hoja,radi_nume_folio,radi_desc_anex,";
	if($_SESSION['radicado']!=NULL)
	{
		$ins_rad.=" radi_nume_deri,";
	}
	$ins_rad.="radi_path,radi_usua_actu,radi_depe_actu,ra_asun,radi_depe_radi,radi_usua_radi,codi_nivel,flag_nivel,
  carp_per,radi_leido,radi_tipo_deri,sgd_fld_codigo,sgd_apli_codi,sgd_ttr_codigo,sgd_spub_codigo,sgd_tma_codigo
  ,sgd_rad_codigoverificacion,depe_codi,sgd_trad_codigo, codigo_medio, codigo_tipo_poblacion, meta_datos,radi_cuentai)
values ($numeroRadicado, now(),0,3,".$_SESSION['codigo_orfeo'].",
to_date('".date('d')."/".date('m')."/".date('Y')."','dd/mm/yyyy')
,'COLOMBIA'
,".$dataInfo['idMuni']."
,0,".$dataInfo['idDpto']."
,1,0
,'". $descripcionAnexos ."', ";

	if($_SESSION['radicado']!=NULL){
		$ins_rad.=$_SESSION['radicado'].", ";
	}
  $metaDatos["Contenido"] = $dataInfo["campo_comentario"];
	$metaDatos["Tema"] = $dataFrm["Temas"];
	$anoRad = date("Y");
	$rutaPdf ="/$anoRad/".intval($depeRadicaFormularioWeb)."/$numeroRadicado".".pdf";
	$ins_rad.="'/$anoRad/".intval($depeRadicaFormularioWeb)."/$numeroRadicado".".pdf'
	,".$usuaCodiAsigna."
	,".$depeCodiAsigna."
	,'".$dataInfo["campo_asunto"]."'
	,".$depeRadicaFormularioWeb.",6,5,1,0,0,1,0,0,0,0,0,'".$_SESSION['codigoverificacion']."',999,2, "."1".", '".json_encode($dataInfo['tipoPoblacion'],JSON_UNESCAPED_UNICODE)."', '".json_encode($metaDatos,JSON_UNESCAPED_UNICODE)."','".$dataInfo["num_aceptacion"]."')";
	// ^dependencia que genera,   ^Usuario que se asigna la radicacion.
	//$db->conn->debug = true;
	if($rs_ins_rad=$db->conn->Execute($ins_rad)){
		$rs_ins_dir=$db->conn->Execute($ins_dir);
	}else{
		die;
	}
	//Inserta historico
	$ins_his="insert into hist_eventos (depe_codi,hist_fech,usua_codi,radi_nume_radi,hist_obse,usua_codi_dest,usua_doc,sgd_ttr_codigo,hist_doc_dest,depe_codi_dest)
values(999,now(),6,$numeroRadicado,'RADICACION PAGINA WEB',".$usuaCodiAsigna.",'22222222',2,'".$_SESSION['documento_destino']."',".$depeCodiAsigna.")";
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
			if(!$rs_tipoAnexo->EOF){
				$tipoCodigo = $rs_tipoAnexo->fields["ANEX_TIPO_CODI"];
			}else {
				$sql_tipoAnex = "select anex_tipo_codi from anexos_tipo where anex_tipo_ext = '*'";
				$rs_tipoAnexo = $db->conn->Execute($sql_tipoAnex);
				if(!$rs_tipoAnexo->EOF){
					$tipoCodigo = $rs_tipoAnexo->fields["ANEX_TIPO_CODI"];
				}
			}
      $nombArchivo = $numeroRadicado."_".sprintf("%05d",($i+1)).".".$uploader->subidos["userfile"][$i]["ext"];
			$ins_anex="insert into anexos(anex_radi_nume,anex_codigo,anex_tipo,anex_tamano,anex_solo_lect,anex_creador,anex_desc,anex_numero,anex_nomb_archivo,anex_borrado,anex_origen,anex_salida,anex_estado,sgd_rem_destino,sgd_dir_tipo,anex_depe_creador,anex_fech_anex,anex_hash)
        values(".$numeroRadicado.",".$numeroRadicado.sprintf("%05d",($i+1)).",".$tipoCodigo.",".$uploader->subidos["userfile"][$i]["size"].",'S','".$loginUsuarioRadicadorFormWeb
        ."','Archivo: ".$uploader->subidos["userfile"][$i]["name"]."',1,'".$nombArchivo."','N',0,0,0,1,1,"
        .$depeRadicaFormularioWeb.",now(),'".$uploader->sha1sums[$i]."')";
        //$db->conn->debug = true;
			$rs_ins_anex = $db->conn->Execute($ins_anex);
        //$db->conn->debug = false;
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
#$pdf->Image('images/logo_entidad_radicacion_web.gif',20,20,75);
//$pdf->SetFont('Arial','',16);
//$pdf->Text(110,40,textoPDF(textoPDF($entidad_largo)));
$pdf->Text(110,41,textoPDF(date('d')." - ".date('m')." - ".date('Y')." ".date('h:i:s')) . "     Anexos: ". $_SESSION['cantidad_adjuntos'] );
$pdf->SetFont('Arial','',8);
$pdf->Text(110,45,textoPDF("Destino: ". $depeRadicaFormularioWeb . " " . substr($depeNomb, 0,10) ." - Rem/D: ". substr($dataInfo['nombre_remitente'],0,10)." ".substr($dataInfo['apellidos_remitente'],0,10)));
$pdf->SetFont('Arial','',7);
$pdf->Text(110,48,textoPDF("Consulte el estado de su trámite en nuestra página web.". $httpWebOficial));
$pdf->Text(135,51,textoPDF("Código de verificación: " . $_SESSION['codigoverificacion']));
//$pdf->Text(110,51,textoPDF(strtoupper($dataInfo['nombre_remitente'])." ".strtoupper($dataInfo['apellidos_remitente'])));
//$pdf->Text(110,55,$dataInfo['numIdentificacion']!='0'?$dataInfo['numIdentificacion']:$dataInfo['nit']);
$muniHeaderPdf = ucwords(mb_strtolower($muniNomb,"utf-8")). ", ". ucwords(mb_strtolower($deptNomb,"utf-8"));
$pdf->Text(12,67,textoPDF($muniHeaderPdf.", ".date('d')." de ".ucwords(mb_strtolower(nombremes(date('m')), "utf-8"))." de ".date('Y')));
$pdf->Text(12,81,textoPDF("Señores"));
$pdf->SetFont('','B');
$pdf->Text(12,85,textoPDF($entidad_largo));
$pdf->SetFont('','');
$pdf->Text(12,89,textoPDF("Ciudad"));
$pdf->Text(12,99,textoPDF("Asunto : ".mb_strtoupper($dataInfo['campo_asunto'],"utf-8")));
$pdf->SetXY(11,105);
//$pdf->MultiCell(0,4,textoPDF($_SESSION['desc'],0));
$pdf->MultiCell(0,4,$_SESSION['desc'],0);
$pdf->Text(12,190,"Tema:" . utf8_decode(str_replace("----- Seleccione ----","",str_replace("undefined","",$dataFrm["Temas"]))));
if(!is_null($jsonDataAdi)){
	$pdf->SetXY(12,200);
	$pdf->MultiCell(0,4,"Datos adicionales:\n" . str_replace('{'," ",str_replace('}',"",str_replace(',',",\n",$jsonDataAdi))),0,'L');
}
$pdf->Text(12,236,"Atentamente,");
$pdf->SetFont('','B');
$pdf->Text(12,246,textoPDF(($dataInfo['nombre_remitente'])." ".$dataInfo['apellidos_remitente']));
$pdf->SetFont('','');
$tipoDoc="";
if($dataInfo['tipoDocumento']=='1') $tipoDoc = "C.C.";
if($dataInfo['tipoDocumento']=='2') $tipoDoc = "Nit";
$textoFinal = "$tipoDoc ". $dataInfo['numIdentificacion'];
$pdf->Text(12,250,textoPDF($textoFinal));
$pdf->Text(12,254,textoPDF($dataInfo['direccion'] . " " . $muniNomb . ", ". $deptNomb . "."));
$pdf->Text(12,258,textoPDF($paisNomb));
$pdf->Text(12,262,textoPDF("Tel. " . $dataInfo['telefono_movil']."-".$dataInfo['telefono']));
$pdf->Text(12,266,textoPDF($dataInfo['email']));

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
  $sqlu = "UPDATE radicado SET radi_nume_hoja= $conteoPaginas where radi_nume_radi=" . $_SESSION['radcom'];
  $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
  $db->conn->Execute($sqlu);


echo "<font color=''>'";
    $usMailSelect  = $correoSalienteFormWeb;
    $mail->IsSMTP(); // telling the class to use SMTP
    $mail->AddReplyTo($usMailSelect);
    $mail->SetFrom($usMailSelect,"Respuesta Solicitud $entidad .");
    $mail->Host       = $servidorSmtp;
    $mail->Port       = $puertoSmtp;
    $mail->SMTPDebug  = "1";  // 1 = errors and messages // 2 = messages only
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
      ?>

			<input type="button" name="Cerrar" value="Cerrar"
			   onclick="window.location='<?=$httpWebOficial?>'" />
	</tr>
	<tr>
		<td align="center">&nbsp;</td>
	</tr>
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
	    var url           = rutaRaiz + "/linkArchivo.php?numrad="+numrad;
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
		<?php }?>
</table>
