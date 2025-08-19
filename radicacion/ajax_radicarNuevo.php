<?php
/**
* @author Jairo Losada   <jlosada@gmail.com>
* @author Cesar Gonzalez <aurigadl@gmail.com>
* @license  GNU AFFERO GENERAL PUBLIC LICENSE
* @copyright

Orfeo - Argo Models are the data definition of Information System
Copyright (C) 2013 Infometrika Ltda - Correlibre.org.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU Affero General Public License as published by
the Free Software Foundation, either version 3 of the License, or
any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU Affero General Public License for more details.

You should have received a copy of the GNU Affero General Public License
along with this program.  If not, see <http://www.gnu.org/licenses/>.
*/
  session_start();
  $ruta_raiz = "..";
  include "$ruta_raiz/include/tx/sanitize.php";
  include "$ruta_raiz/config.php";
//ini_set('display_errors', '1');
//ini_set('display_startup_errors', '1');
//error_reporting(-1);

  $sendEmail = true; //Enviar correo electronico

  if (!$_SESSION['dependencia'])
      header ("Location: $ruta_raiz/cerrar_session.php");

  header('Content-Type: application/json');
  include_once("$ruta_raiz/include/db/ConnectionHandler.php");
  $db     = new ConnectionHandler("$ruta_raiz");
// $db->conn->debug  = true;
  $ADODB_COUNTRECS  = true;
  $ADODB_FORCE_TYPE = ADODB_FORCE_NULL;

  include("$ruta_raiz/include/tx/Tx.php");
  include("$ruta_raiz/include/tx/Radicacion.php");
  include("$ruta_raiz/include/tx/usuario.php");
  include("$ruta_raiz/class_control/Municipio.php");
  include("$ruta_raiz/include/tx/Metadatos.php");
  include("$ruta_raiz/include/tx/conexionServicioExterno.php");

  $hist      = new Historico($db);
  $classusua = new Usuario($db);
  $Tx        = new Tx($db);
  $metadatos = new Metadatos($db);
  $servicioExterno = new servicioExterno($db);

  $dependencia   = $_SESSION["dependencia"];
  $codusuario    = $_SESSION["codusuario"];
  $usua_doc      = $_SESSION["usua_doc"];
  $tpDepeRad     = $_SESSION["tpDepeRad"];
  $adate=date('Y');
  $tpRadicado    = empty($_POST['datorad'])? 0 : $_POST['datorad'];
  $tpRadicado    = trim($tpRadicado ,";");

  //$tpRadicado    = empty($_POST['radicado_tipo'])? 0 : $_POST['radicado_tipo'];
  $cuentai       = "'".$_POST['cuentai']."'";
  $guia          = $_POST['guia'];
  $fecha_gen_doc = $_POST['fecha_gen_doc'];
  $usuarios      = $_POST['usuario'];
  $usuarioSel    = $_POST['usuarioSel'];
  //$asu           = iconv('ISO-8859-1','UTF-8//TRANSLIT',$_POST['asu']);
  //$asu           = utf8_encode($_POST['asu']);
  $asu           = $_POST['asu'];
  $med           = $_POST['med'];
  $nivelSeguridad= $_POST['nivelSeguridad'];

  $nofolios      = $_POST['nofolios'];
  if(!trim($nofolios)) $rad->nofolios = "'0'";

  $noanexos      = $_POST['noanexos'];

  $otro_us       = $_POST['otro_us'];

  $ane           = $_POST['ane'];

  if ($_POST['coddepe']==0){
	$coddepe = $_SESSION["dependencia"];
  }else{
  	$coddepe       = $_POST['coddepe'];
  }
  $tdoc          = $_POST['tdoc'];
  $tipoProceso   = $_POST['tipoProceso'];

  $ent           = $_POST['ent'];
  $radicadopadre = $_POST['radicadopadre'];
  if(!$radicadopadre){  $radicadopadre = null; }


  //Enviados solo si es para modificar
  $modificar     = $_POST['modificar'];
  $nurad         = $_POST['nurad'];
  $radi_dato_001 = $_POST['radi_dato_001'];
  $radi_dato_002 = $_POST['radi_dato_002'];

  $confidencial = $_POST['nivelSeguridad'];




  /**************************************************/
  /*********** RADICAR DOCUMENTO  *******************/
  /**************************************************/
  $rad = new Radicacion($db);

  //Si el radicado que se esta realizando es un memorando
  //este debe quedar guardado en la bandeja del usuario que
  //realiza el radicado por esta razon guardamos el radicado
  //con el codigo del usuario que realiza la accion.
  if($ent == 2){
    $carp_codi         = 0;
    $rad->radiDepeActu = $coddepe;
	if($usuarioSel){
	  include "$ruta_raiz/radicacion/functionsAsignationData.php";
		$ussel = getUserById($db,$usuarioSel);
    	$rad->radiUsuaSel = true;
    	$rad->radiUsuaActu = $ussel['codigo'];
	}else
		$rad->radiUsuaActu = 1;
  }else{
    $carp_codi         = $ent;
    $rad->radiUsuaActu = $codusuario;
    $rad->radiDepeActu = $dependencia;
  }
  if(isset($_POST["numProceso"]) && $_POST["numProceso"] != 0 ){

      $idForm = $_POST["numProceso"];
      //$proceso = $_POST["tipoProceso"];
      $etapaProceso = $metadatos->getEtapaProcesoByForm($idForm);
      $carpeta_codigo = $metadatos->getCarpetaByProcess($etapaProceso["PROCESO"]);
      if($carpeta_codigo!==false){
	      $carp_codi=$carpeta_codigo;
      }
  }

	/* Exclusivo SuperTransporte, quien recibe cuando biene el proceso IUIT con permiso */
  if(isset($_POST["numProceso"]) && $_POST["numProceso"] == '11' && $coddepe=='870' && $ent==2){
    $rad->radiUsuaActu = $rad->getUsuaEnrutadorIUIT();
    $rad->radiUsuaSel = true;
  }

  $rad->radiTipoDeri = $tpRadicado;
  $rad->radiCuentai  = trim($cuentai);
  $rad->guia         = trim(substr($guia,0 ,20));
  $rad->eespCodi     = $documento_us3;
  $rad->mrecCodi     = $med;// "dd/mm/aaaa"
  $rad->radiFechOfic =       substr($fecha_gen_doc,6 ,4)
                       ."-". substr($fecha_gen_doc,3 ,2)
                       ."-". substr($fecha_gen_doc,0 ,2);

  if(!$radicadopadre){
    $radicadopadre = null;
  }

  if(!$ent){
    $radicadopadre = null;
  }

  $rad->radiNumeDeri = trim($radicadopadre);
  $rad->descAnex     = substr($ane, 0, 999);
  $rad->radiDepeRadi = "'$dependencia'"; //DEpendencia que radica debe ser igual a la del usuario que hace el radicado, es decir el de la session
  $rad->trteCodi     = $tip_rem;
//  $rad->tdocCodi     = $tdoc;
  $rad->nofolios     = $nofolios;
  $rad->noanexos     = $noanexos;
  $rad->nivelRad     = $nivelSeguridad;
  $rad->tipoProceso  = $tipoProceso;
  $rad->carpCodi     = $carp_codi;
  $rad->carPer       = $carp_per;
  $rad->trteCodi     = $tip_rem;
  $rad->raAsun       = substr(htmlspecialchars(stripcslashes($asu)),0,349);
  $rad->radi_dato_001 = $radi_dato_001;
  $rad->radi_dato_002 = $radi_dato_002;
  //if($metaDatos) $rad->metaDatos    = $metaDatos;
  $rad->spub = $confidencial;

  if(strlen(trim($aplintegra)) == 0){
    $aplintegra = "0";
  }

  $rad->sgd_apli_codi = $aplintegra;

  if($nurad){


  if ($modificar==true){

  $rad->tdocCodi = "noactualizar";
   }else{
    $rad->tdocCodi     = $tdoc;
   }
    if(!$rad->updateRadicado($nurad)){
      $data[] = array( "error"   => 'No se actualiz&oacute; el radicado');
    }
  }else{
    $rad->tdocCodi     = $tdoc;
    $nurad = $rad->newRadicado($ent, $tpDepeRad[$ent]);

    if($nurad=="-2"){
      $data[] = array( "error"   => "La secuencia de la resolucion no coincide. Comuniquese con el administrador.");
      echo json_encode($data);
      die();
    }
    
/**********************************Incluye un radicado interno automaticamente a una TRD*******************************************************/
/**************************************************Desarrollado para la CRA *******************************************************************/
    if($ent==3 && $db->entidad=="CRA")
    {
    		$db->conn->Execute( "UPDATE RADICADO
    							SET TDOC_CODI=384, SGD_SPUB_CODIGO=1
    							WHERE RADI_NUME_RADI='$nurad'");

    		$isqlTRD = "select SGD_MRD_CODIGO
    					from SGD_MRD_MATRIRD
    					where DEPE_CODI = '$dependencia'
    				 	   and SGD_SRD_CODIGO = 91
    				       and SGD_SBRD_CODIGO = 01
    					   and SGD_TPR_CODIGO = 993";

    			$rsTRD = $db->conn->Execute($isqlTRD);
    			$codiTRD = $rsTRD->fields['SGD_MRD_CODIGO'];

    		$db->conn->Execute( "insert into  sgd_rdf_retdocf (SGD_MRD_CODIGO,RADI_NUME_RADI,DEPE_CODI,USUA_CODI,USUA_DOC,SGD_RDF_FECH) values (".$codiTRD.", ".$nurad.", ".$coddepe.",".$codusuario.", ".$usua_doc.",SYSDATE)");

    	if ($dependencia==410||$dependencia==420 ||$dependencia==430){
    			$sqletq = "select SGD_EXP_NUMERO
    					from SGD_SEXP_SECEXPEDIENTES
    					where SGD_SEXP_ANO = '$adate'
    				 	   and DEPE_CODI =401
    				           and SGD_SRD_CODIGO = 91
    					   and SGD_SBRD_CODIGO = 01";
    			//$db->conn->debug = true;
    		$rsetq = $db->conn->Execute($sqletq);
    		$rexp = $rsetq->fields['SGD_EXP_NUMERO'];
    		$db->conn->Execute( "insert into  SGD_EXP_EXPEDIENTE(SGD_EXP_NUMERO,RADI_NUME_RADI,SGD_EXP_FECH,SGD_EXP_FECH_MOD,DEPE_CODI,USUA_CODI,USUA_DOC,SGD_EXP_ESTADO) values ('$rexp', ".$nurad.", SYSDATE, NULL, ".$coddepe.",".$codusuario.", ".$usua_doc.",0)");
    	}else {
    				$sqletq = "select SGD_EXP_NUMERO
    					from SGD_SEXP_SECEXPEDIENTES
    					where SGD_SEXP_ANO = '$adate'
    				 	   and DEPE_CODI = '$dependencia'
    				           and SGD_SRD_CODIGO = 91
    					   and SGD_SBRD_CODIGO = 01";
    			//$db->conn->debug = true;
    		$rsetq = $db->conn->Execute($sqletq);
    		$rexp = $rsetq->fields['SGD_EXP_NUMERO'];
    		$db->conn->Execute( "insert into  SGD_EXP_EXPEDIENTE(SGD_EXP_NUMERO,RADI_NUME_RADI,SGD_EXP_FECH,SGD_EXP_FECH_MOD,DEPE_CODI,USUA_CODI,USUA_DOC,SGD_EXP_ESTADO) values ('$rexp', ".$nurad.", SYSDATE, NULL, ".$coddepe.",".$codusuario.", ".$usua_doc.",0)");
    			}
    	}
/**********************************************************************************************************************************************/
  }

  if ($nurad=="-1"){
    $data[] = array( "error"   => 'No se genero un numero de radicado');
  }else{
    $data[] = array( "answer"  => $nurad);
/*******************************************************************************************************************************************************/
    //El siguiente if trata de meter en metadatos los datos guardados en el radicado como formularios
    $jsonData='init';

    if(isset($_POST["numProceso"]) && $_POST["numProceso"] != 0 ){

      $idForm = $_POST["numProceso"];
      //$proceso = $_POST["tipoProceso"];
      $etapaProceso = $metadatos->getEtapaProcesoByForm($idForm);
      $servicioProceso = $metadatos->getServicioByForm($idForm);
      $fields = $metadatos->getFields($etapaProceso["PROCESO"],$etapaProceso["ETAPA"]);
      if($fields != false){
        $jsonData = $metadatos->postToJson($_POST,$fields);
	if(!is_null($jsonData) && !is_null($nurad)){
		$respuesta= $metadatos->agregarMetadatos($etapaProceso["PROCESO"],$jsonData,$etapaProceso["ETAPA"],$nurad,null,$dependencia,$codusuario);
	//	$data[]=array("metadatos" =>$jsonData);
          if ($respuesta['return']){
            echo $respuesta['msg'];
          }else {
              echo $metadatos->modificarMetadatos($etapaProceso["PROCESO"],$jsonData,$etapaProceso["ETAPA"],$nurad,null,$dependencia,$codusuario)['msg'];

          }
        }
      }
    }
  /****************************************************************************************************************************/
  /************La siguiente funcion es para guardar el registro de radicado-proceso en la tabla sgd_radp_proceso****************/
    //  $resInsertProceso= $rad->agregarProceso($nurad, $etapaProceso["PROCESO"] );
  /****************************************************************************************************************************/


  }

  $radicadosSel[0] = $nurad;

  if (isset($_POST['modificar'])){$_tipo_tx = 21;}else{$_tipo_tx = 2;}
 //Se ajusta para que en el historico refleje el codigo del enrutador
 if($_tipo_tx == 2 && $ent == 2)
 {
   $codusuarioD = $rad->getUsuaEnrutador($coddepe);
 	if($usuarioSel){
          $ussel = getUserById($db,$usuarioSel);
          $codusuarioD = $ussel['codigo'];
	}
 }
 else {
   $codusuarioD = $codusuario;
 }


  $obser = '';

  if(isset($_POST['modificar'])){
    $obser = $rad->logUpdateChang;
  }

  $hist->insertarHistorico( $radicadosSel,
                            $dependencia ,
                            $codusuario,
                            $coddepe,
                            $codusuarioD,
                            $obser,
                            $_tipo_tx);

    //$camposFormulario =  $Metadatos->getFields($tipoProceso,1);
    //nurad es el numero del radicado



    //$metaDatosForm = json_encode($jsonFact);
  //  $responseMeta= $Metadatos->agregarMetadatos($tipoProceso,$metaDatosForm,1,$nurad);

    //Borramos todos los usuarios existentes en sgd_dir_drecciones y los
    //grabamos nuevamente con los datos suministrados.
    $select = "delete from sgd_dir_drecciones where radi_nume_radi = $nurad";
    $db->conn->query($select);

    /**********************************************************************
     *********** GRABAR DIRECCIONES ***************************************
     **********************************************************************
     * Existen tres tipos distintos de datos de direccion
     *
     * Descripcion
     * (0_0_XX_XX2)
     * primer campo : consecutivo de los usuarios asignados a un radicado
     *                si es nuevo puede ser 0, o si es el primer registro
     *                de los usuarios asignados al radicado.
     *
     * segundo campo: tipo de usuario {usuario: 0, empresa :2, funcionario: 6}
     *
     * tercer campo: codigo con el cual esta grabado en la tabla SGD_DIR_DRECCIONES
     *
     * Cuarto campo; el codigo de identificacion del usuario de la tabla origen.
     *               esta tabla puede ser la de SGD_OEM_CODIGO, SGD_CIU_CODIGO
     *               o USUARIOS
     *
     *
     * 1) Un usuario nuevo (0_0_XX_XX2)(0_0_XX_XX3)....
     *    El usuario nuevo se puede identificar cuando en los datos
     *    de usuario se muestra el siguiente string (0_0_XX_XX2) el
     *    cual denota que no existe un codigo de almacenamiento unido a un
     *    radicado que son las dos primeras equis, las siguietnes son el
     *    codigo que le corresponde al usuario almacenado en la base de datos
     *    ya sea un usuario, funcionario o entidad y esta representado por
     *    las ultimas equis. Como se pueden crear mas de un usuario nuevo se
     *    genera un cosecutivo que es el ultimo digito
     *    ejemplo: (0_0_XX_XX2) las dos xx significan que no esta asociado
     *              a ningun radicado, las ultimas muestran que es un
     *              usuario nuevo y el 2 que es el segundo registro generado

     * 2) Un usuario existente en el sistema, NO asociado a un radicado (0_0_XX_12)
     *    (0_0_XX_16)...
     *
     *
     * 3) Un usuario existen (0_0_123_17) (0_0_327_123)
     *    Al momento de genear un radicado podemos traer usuario del sistema y a su ves
     *    cambiar la informacion que hace parte de este.
     */

    //Datos de usuarios
    $iU =0;
    foreach ($usuarios as $clave => $valor) {
			$iU++;

        list($consecutivo, $sgdTrd, $id_sgd_dir_dre , $id_table) = explode('_', $valor);

//OBTENEMOS EL CONTINENTE DINAMICAMENTE
$_id_pais = $_POST[$valor."_".pais_codigo];
$query_ = "select p.id_cont from sgd_def_paises p  where id_pais = $_id_pais";
$rs = $db->conn->query($query_);
while(!$rs->EOF){
 $id_continente    = $rs->fields["ID_CONT"];
 $rs->MoveNext();
 }

	$usuarios[$clave] = array(
			"cedula"         => $_POST[$valor."_".cedula],
			"nombre"         => $_POST[$valor."_".nombre],
			"apellido"       => $_POST[$valor."_".apellido],
			"dignatario"     => $_POST[$valor."_".dignatario],
			"cargo"          => $_POST[$valor."_".cargo],
			"telef"          => $_POST[$valor."_".telefono],
			"direccion"      => $_POST[$valor."_".direccion],
			"email"          => $_POST[$valor."_".email],
			"muni"           => $_POST[$valor."_".muni],
			"muni_tmp"       => $_POST[$valor."_".muni_codigo],
			"dep"            => $_POST[$valor."_".dep],
			"dpto_tmp"       => $_POST[$valor."_".dep_codigo],
			"pais"           => $_POST[$valor."_".pais],
			"pais_tmp"       => $_POST[$valor."_".pais_codigo],
			"cont_tmp"       => $id_continente,
			"tdid_codi"      => $_POST[$valor."_".tdid_codi],
			"meta_datos"     => html_entity_decode($_POST[$valor."_meta_datos"]),
			"sgdTrd"         => $sgdTrd,
			"id_sgd_dir_dre" => $id_sgd_dir_dre,
			"id_table"       => $id_table,
			"sgdDirTipo"     => $iU,
	);

		if($ent == 2){
			$query = "select u.USUA_EMAIL
											from usuario u
											where u.USUA_CODI = 1 and  u.depe_codi='$coddepe'";
			$rsM=$db->conn->query($query);
			$mailDestino_frm = $rsM->fields["USUA_EMAIL"];
		}
		//$db->conn->debug = true;
        $respons = $classusua->guardarUsuarioRadicado($usuarios[$clave], $nurad);
//$db->conn->debug = false;
		if($respons!=1){
			$data[] = array( "error"   => 'No se Agregó correctamente el destinatario, compruebe datos');
	 }



				//ENVIAR UN CORREO ELECTRONICO AL DESTINATARIO AL MOMENTO DE RADICAR.
				if($sendEmail){
				$codTx=51;
				$_emailUser  = $_POST[$valor."_".email]; //Email del usuario
				$radicadosSelText = $nurad;
				if ($_emailUser == ""){$_emailUser="no-reply@upme.gov.co";}

					$entidad = $_SESSION['entidad'];
					$nombre_fichero = $_SESSION['entidad'].".mailInformar.php";
					$ruta_fichero = $ruta_raiz.'/include/mail/'.$nombre_fichero;
						if (file_exists($ruta_fichero)) {
							//  require("$ruta_raiz/include/mail/$entidad.mailInformar.php");
						} else {
							//   require("$ruta_raiz/include/mail/GENERAL.mailInformar.php");
						}
						ob_end_clean();
	}//FIN enviar email

    }
    
		if(!array_key_exists('error', $data)  && $servicioProceso['SERVICIO'] >0){
		   $jsonData = json_decode($jsonData, true);
		   $sql ="select d.sgd_dir_doc,d.sgd_dir_direccion,d.sgd_dir_telefono,d.sgd_dir_nomremdes,d.sgd_dir_nombre,muni_nomb,dpto_nomb,tdid_desc,r.sgd_rad_codigoverificacion from sgd_dir_drecciones d join municipio m on d.muni_codi=m.muni_codi and d.dpto_codi=m.dpto_codi and d.id_pais=m.id_pais and d.id_cont=m.id_cont join departamento dp on dp.dpto_codi=m.dpto_codi and dp.id_pais=m.id_pais and d.id_cont=dp.id_cont join tipo_doc_identificacion ti on d.sgd_dir_tdoc=ti.tdid_codi left join radicado r on r.radi_nume_radi=d.radi_nume_radi   where d.radi_nume_radi ='$nurad' and sgd_dir_tipo=1";
		   $resultsql = $db->conn->query($sql);
		   if($resultsql->fields['TDID_DESC']=='Nit'){
                      $nombres = $resultsql->fields['SGD_DIR_NOMBRE'];
		   }else{
                      $nombres = $resultsql->fields['SGD_DIR_NOMREMDES'];
		   }

		   $jsonCosmos=array('cedula_usuario_primer_paso'=>$resultsql->fields['SGD_DIR_DOC'],
			             'desc_solicitud'=> $asu,
				     'departamento'=>$resultsql->fields['DPTO_NOMB'],
				     'direccion'=>$resultsql->fields['SGD_DIR_DIRECCION'],
				     'idEntidadSolicitante'=>$resultsql->fields['SGD_DIR_DOC'],
				     'municipio'=>$resultsql->fields['MUNI_NOMB'],
				     'nombre_apellido'=>$nombres,
				     'telefono'=>$resultsql->fields['SGD_DIR_TELEFONO'],
				     'verificacion'=>$resultsql->fields['SGD_RAD_CODIGOVERIFICACION'],
			             'tipEntidadSolicitante'=>'1',
		                     'fec_radicacion'=>$rad->radiFechOfic,
                                     'id_asunto'=>$jsonData['ASUNTO_COSMOS'],
                                     'observaciones'=>'Observaciones del caso',
                                     'tip_documento'=>$resultsql->fields['TDID_DESC']);		
		   $respuesta=$servicioExterno->initCosmos($cosmos_ws,$nurad,$jsonCosmos);
                   if($respuesta['status']){
			   $jsonData['NO_CASO']=$respuesta['msg'];
			   $jsonFinal = json_encode($jsonData);
		           $metadatos->modificarMetadatos($etapaProceso["PROCESO"],$jsonFinal,$etapaProceso["ETAPA"],$nurad,null,$dependencia,$codusuario);
		   }else{
			   $data[] = array( "error"   => 'No se genero el caso en Cosmos. '.$respuesta['msg']);
		   }
		}

    echo json_encode($data);
