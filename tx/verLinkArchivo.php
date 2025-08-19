<?php
/**
 * verLinkArchivo es la clase encargada de
 * validar los permisos de acceso a un documento (imagen informacion)
 * @author Liliana Gomez Velasquez
 * @version     1.0
 * @fecha  09 sep 2009
 */
class verLinkArchivo{

	/*
	 * Variable que se corresponde con su par
	 * @db Objeto conexion
	 * @access public
	 */
	var $db;
	/*
	 * Vector que almacena el resultado de la validacion
	 * @var string
	 * @access public
	 */
	var $vecRads;
	/*
	 * Vector que almacena el resultado de la validacion
	 * de un Anexo
	 * @var string
	 * @access public
	 */
	var $vecRadsA;
	/*
	 * Atributo que almacena el login sesionado
	 * @var string
	 * @access public
	 */
	var $krd;
	/*
	 * Variable que almacena la dependencia sesionada
	 * @var string
	 * @access public
	 */
	var $depe_codi;

	/*
	 * Constructor encargado de obtener la conexion
	 * @param	$db	ConnectionHandler es el objeto conexion
	 * @return   void
	 */
	function __construct($db){
		/*
		 * Constructor de la clase
		 * @db variable en la cual se recibe el cursor sobre el cual se esta trabajando.
		 */
		$this->db = $db;
	}
	function verLinkArchivo($db){
		/*
		 * Constructor de la clase
		 * @db variable en la cual se recibe el cursor sobre el cual se esta trabajando.
		 *
		 */
		$this->db = $db;
	}

	/**
	 * Valida permiso root en usuario actual
	 * @return   Booleano resultado de la operacion de validacion
	 */
	function is_a_root_user(){
		$sql="
			select r.* from autr_restric_grupo r
			left join autm_membresias m on (r.autg_id=m.autg_id )
			left join usuario u on (m.autu_id=u.id)
			where r.autp_id=61
			and u.usua_login='".$this->krd."';
";
		$rs=$this->db->conn->GetArray($sql);
		if(!empty($rs)){
			return true;
		}else{
			return false;
		}
	}
	/**
	 * Valida si el documento solicitado esta en gestion
	 * @rad radicado solicitado
	 * @return   Booleano resultado de la operacion de validacion
	 */
	function is_in_management($rad){
		$sql="
			select radi_depe_actu from radicado
			where radi_nume_radi='$rad' and radi_depe_actu!='999'
";
		$rs=$this->db->conn->GetArray($sql);
		if(!empty($rs)){
			return true;
		}else{
			return false;
		}
	}
	/**
	 * Valida si el documento solicitado esta archivado
	 * @rad radicado solicitado
	 * @return   Booleano resultado de la operacion de validacion
	 */
	function is_archived($rad){
		$sql="
			select radi_depe_actu from radicado
			where radi_nume_radi='$rad' and radi_depe_actu='999'
";
		$rs=$this->db->conn->GetArray($sql);
		if(!empty($rs)){
			return true;
		}else{
			return false;
		}
	}
	/**
	 * Valida si el usuario actual es propietario del radicado solicitado
	 * @rad radicado solicitado
	 * @return   Booleano resultado de la operacion de validacion
	 */
	function is_owner($rad){
		$sql="
			select usua_login from usuario u
			left join radicado r on (r.radi_usua_actu=u.usua_codi and r.radi_depe_actu=u.depe_codi)
			where radi_nume_radi='$rad'
			and usua_login='".$this->krd."';
";
		$rs=$this->db->conn->GetArray($sql);
		if(!empty($rs)){
			return true;
		}else{
			return false;
		}
	}
	/**
	 * Valida si el usuario actual a sido informado del radicado solicitado
	 * @rad radicado solicitado
	 * @return   Booleano resultado de la operacion de validacion
	 */
	function is_informed($rad){
		$sql="
			select usua_login from usuario u
			left join informados i on (i.usua_codi=u.usua_codi and i.depe_codi=u.depe_codi)
			where radi_nume_radi='$rad'
			and usua_login='".$this->krd."';
";
		$rs=$this->db->conn->GetArray($sql);
		if(!empty($rs)){
			return true;
		}else{
			return false;
		}
	}
	/**
	 * Valida si el usuario actual a fue el responsable anterior del radicado solicitado
	 * @rad radicado solicitado
	 * @return   Booleano resultado de la operacion de validacion
	 */
	function is_previous_owner($rad){
		$sql="
			select radi_usu_ante,radi_nume_Radi from radicado where
			radi_usu_ante='".$this->krd."'
			and radi_nume_radi='$rad';
";
		$rs=$this->db->conn->GetArray($sql);
		if(!empty($rs)){
			return true;
		}else{
			return false;
		}
	}
	/**
	 * Valida si el usuario actual tiene permisos sobre la serie del radicado solicitado
	 * @rad radicado solicitado
	 * @return   Booleano resultado de la operacion de validacion
	 */
	function is_trd_avalible($numradi){
		$sql="
		select distinct m.depe_codi, a.sgd_srd_codigo from (
		select m.sgd_srd_codigo from sgd_rdf_retdocf rd
		left join sgd_mrd_matrird m on (m.sgd_mrd_codigo=rd.sgd_mrd_codigo)
		where rd.radi_nume_radi='$numradi' order by rd.sgd_rdf_fech, rd.radi_nume_radi desc
		) as a
		left join sgd_mrd_matrird m on (m.sgd_srd_codigo=a.sgd_srd_codigo)
";
		$rs=$this->db->conn->GetArray($sql);
		$sgd_srd_codigo=$rs[0]["SGD_SRD_CODIGO"];
		$depe_aplica=array_column($rs,"DEPE_CODI");
		$depe_aplica=implode(",",$depe_aplica);

		if(strstr($depe_aplica,$this->depe_codi)){
			return true;
		}else{
			$sql="select usua_perm_td from usuario where usua_login='".$this->krd."'";
			$rs=$this->db->conn->GetArray($sql);
			$usua_perm_td=$rs[0]["USUA_PERM_TD"];
			if(strstr($usua_perm_td,$sgd_srd_codigo)){
				return true;
			}
			return false;
		}
	}
	/**
	 * Valida si el usuario actual es responsable del expediente al que
	 * pertenece el radicado consultado.
	 * @rad radicado solicitado
	 * @return   Booleano resultado de la operacion de validacion
	 */
	function is_owner_of_exp($rad){
		$sql="
		select
			usua_doc_responsable
		from
			radicado r,
			sgd_sexp_secexpedientes sexp,
			sgd_exp_expediente exp
		where
			r.radi_nume_radi='$rad'
			and r.radi_nume_radi = exp.radi_nume_radi
			and exp.sgd_exp_numero = sexp.sgd_exp_numero
			and exp.sgd_exp_estado<>2
";
		$rs=$this->db->conn->GetArray($sql);
		if(!empty($rs)){
			$rs=array_column($rs,"USUA_DOC_RESPONSABLE");
			$rs="'".implode("','",$rs)."'";
			$sql="select usua_login from usuario where usua_doc in ($rs) and usua_login='".$this->krd."'";
			$rs=$this->db->conn->GetArray($sql);
			if(!empty($rs)){
				return true;
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	/**
	 * Valida si el radicado solicitado es publico
	 * @rad radicado solicitado
	 * @return   Booleano resultado de la operacion de validacion
	 */
	function is_public($rad){
		$sql="
			select
				sgd_spub_codigo
			from
				radicado
			where radi_nume_Radi='$rad'
";
		$rs=$this->db->conn->GetArray($sql);
		if(!empty($rs)){
			if ($rs[0]["SGD_SPUB_CODIGO"]==0){
				return true;
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	/**
	 * Valida si el radicado solicitado es privado
	 * @rad radicado solicitado
	 * @return   Booleano resultado de la operacion de validacion
	 */
	function is_private($rad){
		$sql="
			select
				sgd_spub_codigo
			from
				radicado
			where radi_nume_Radi='$rad'
";
		$rs=$this->db->conn->GetArray($sql);
		if(!empty($rs)){
			if ($rs[0]["SGD_SPUB_CODIGO"]==2){
				return true;
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	/**
	 * Valida si el radicado solicitado es confidencial
	 * @rad radicado solicitado
	 * @return   Booleano resultado de la operacion de validacion
	 */
	function is_confidential($rad){
		$sql="
			select
				sgd_spub_codigo
			from
				radicado
			where radi_nume_Radi='$rad'
";
		$rs=$this->db->conn->GetArray($sql);
		if(!empty($rs)){
			if ($rs[0]["SGD_SPUB_CODIGO"]==1){
				return true;
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	/**
	 * Valida si el radicado solicitado es reservada
	 * @rad radicado solicitado
	 * @return   Booleano resultado de la operacion de validacion
	 */
	function is_reserved($rad){
		$sql="
			select
				sgd_spub_codigo
			from
				radicado
			where radi_nume_Radi='$rad'
";
		$rs=$this->db->conn->GetArray($sql);
		if(!empty($rs)){
			if ($rs[0]["SGD_SPUB_CODIGO"]==3){
				return true;
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	/**
	 * Valida si el usuario sesionado tiene un nivel mayor que el radicado solicitado.
	 * @rad radicado solicitado
	 * @return   Booleano resultado de la operacion de validacion
	 */
	function is_user_has_higher_level($rad){
	/*	$sql="
			select max(p.crud) crud
			from usuario u
			left join autm_membresias m on (u.id=m.autu_id)
			left join autr_restric_grupo r on (m.autg_id=r.autg_id)
			left join autp_permisos p on (r.autp_id=p.id)
			where u.usua_login='".$this->krd."'
			and p.nombre='CODI_NIVEL';
";*/
		$sql="SELECT codi_nivel FROM usuario WHERE usua_login='".$this->krd."'";
		$rs=$this->db->conn->GetArray($sql);
		if(!empty($rs)){
			$user_codi_nivel=$rs[0]["CODI_NIVEL"];
			$sql="
				select codi_nivel from radicado where radi_nume_Radi='$rad'
";
			$rs=$this->db->conn->GetArray($sql);
			if(!empty($rs)){
				$rad_codi_nivel=$rs[0]["CODI_NIVEL"];
				if ($user_codi_nivel>=$rad_codi_nivel){
					return true;
				}else{
					return false;
				}
			}else{
				return false;
			}
		}else{
			return false;
		}
	}

	/**
	 * Retorna un booleano para la visualizacion de documentos
	 * resultado de la validacion
	 * @matrix  Estructura de permisos
	 * @numrad  Numero del Radicado a validar
	 * @return  bool resultado de la operacion de validacion
	 */
	function getPerm($matrix,$numradi){
		foreach ($matrix as $key => $value){
			if (is_array($value)){
				if (call_user_func_array("verLinkArchivo::$key",array($numradi))){
					if($this->getPerm($value,$numradi)){
						return true;
					}else{
						return false;
					}
				}
			}else{
				if(call_user_func_array("verLinkArchivo::$value",array($numradi))){
					return true;
				}
			}
		}
	}
	function makeMatrix(){
		define('ADODB_ASSOC_CASE', 1);
		$this->db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
		$sql="
		select p.name,a.hierarchy
		from sgd_acl_profiles p
		left join sgd_acl a on (p.id=a.profile_id) order by a.hierarchy asc ;
";
		$rs=$this->db->conn->GetArray($sql);
		foreach($rs as $key){
			$name=$key["NAME"];
			$hierarchy=$key["HIERARCHY"];
			$_hierarchy=explode(".",$hierarchy);
			$tmp[$hierarchy]=$name;
			$hierarchical_class=count($_hierarchy);
			if (!$lower_hierarchical_class){
				foreach($rs as $_key){
					$_hierarchy_=$_key["HIERARCHY"];
					$__hierarchy_=explode(".",$_hierarchy_);
					$_hierarchical_class=count($__hierarchy_);
					if ($lower_hierarchical_class<$_hierarchical_class){
						$lower_hierarchical_class=$_hierarchical_class;
					}
				}
			}
			if($hierarchical_class==$lower_hierarchical_class){
				$matrix[$tmp[$_hierarchy[0]]][$tmp[$_hierarchy[0].".".$_hierarchy[1]]][]=$name;
			}
		}
		return $matrix;
	}

	/**
	 * Retorna el valor correspondiente al
	 * resultado de la validacion
	 * @numrad  Numero del Radicado a validar
	 * @return   array  $vecRads resultado de la operacion de validacion
	 */
	function valPermisoRadi($numradi,$verificacion=null){
		
		if(!$verificacion){
			
			$this->krd=$_SESSION["krd"];
			$this->depe_codi=$_SESSION["dependencia"];
			//$methods=get_class_methods('verLinkArchivo');
			$matrix=$this->makeMatrix();
        	/*	echo "<pre>";
			var_dump($matrix);
			echo "</pre>";*/
			if($this->getPerm($matrix,$numradi)){
				$verImg="SI";
			}else{
				$verImg="NO";
			}
			$isql = "select r.RADI_PATH, r.SGD_SPUB_CODIGO, r.CODI_NIVEL, u.USUA_NOMB,u.USUA_DOC,
				r.RADI_USU_ANTE, r.RADI_DEPE_ACTU, r.RADI_DEPE_RADI
				from RADICADO r left outer join  USUARIO u
				on ( r.RADI_USUA_ACTU= u.USUA_CODI
				and r.RADI_DEPE_ACTU= u.DEPE_CODI)
				where r.RADI_NUME_RADI='$numradi'
				";

				//$this->db->conn->debug = true;
				
			$rs=$this->db->conn->query($isql);
			$pathImagen = $rs->fields['RADI_PATH'];
			$consultaExpediente="SELECT SGD_EXP_NUMERO  FROM SGD_EXP_EXPEDIENTE
						WHERE radi_nume_radi= $numradi AND sgd_exp_fech=(SELECT MIN(SGD_EXP_FECH) minFech
						from sgd_exp_expediente where radi_nume_radi= $numradi  and sgd_exp_estado<>2)
						and sgd_exp_estado<>2";
			$rsE=$this->db->conn->query($consultaExpediente);
			if (!$rsE->EOF){
				$fldsSGD_EXP_SUBEXPEDIENTE=$rsE->fields["SGD_EXP_NUMERO"];}
			else{
				$fldsSGD_EXP_SUBEXPEDIENTE= "";}
			if(!$verImg){
				$verImg="NO";
			}

			if($rs->fields['RADI_DEPE_ACTU'] == 501 and $_SESSION['dependencia'] <> 501) 
				$verImg="NO";
			
			$consultaAnexo="SELECT ANEX_ESTADO FROM ANEXOS WHERE RADI_NUME_SALIDA = '$numradi'";
			$rsA=$this->db->conn->query($consultaAnexo);
			$estado_anex=0;
			if (!$rsA->EOF){
				$estado_anex=$rsA->fields["ANEX_ESTADO"];
			}

			if($estado_anex>=3 and $_SESSION['dependencia'] == 534) 
				$verImg="SI"; 

			//jefe archivo
			if($_SESSION['codusuario']==1 and $_SESSION['dependencia'] == 534) {
				$verImg="SI";
			}


			$vecRadsD['verImg'] = $verImg;
			$vecRadsD['pathImagen']= "";
			$vecRadsD['numExpe']= "";
			if ($vecRadsD['verImg'] == "SI" || $this->valPrestamoDigital($numradi) || ($rs->fields['RADI_DEPE_RADI']==$this->depe_codi and $this->depe_codi == 501)){ //se agrega validación para enviar estos datos si el mermiso es afirmativo
				$vecRadsD['verImg'] = "SI";
				$vecRadsD['pathImagen']= $pathImagen;
				$vecRadsD['numExpe']= $fldsSGD_EXP_SUBEXPEDIENTE;
			}
			return $vecRadsD;
		}else{
			echo "Verificando Codigo $verificacion";
			$isql = "select r.RADI_PATH, r.SGD_SPUB_CODIGO, r.CODI_NIVEL, u.USUA_NOMB,u.USUA_DOC,
				r.RADI_USU_ANTE, r.RADI_DEPE_ACTU
				from RADICADO r left outer join USUARIO u on(
					r.RADI_USUA_ACTU= u.USUA_CODI
					and r.RADI_DEPE_ACTU= u.DEPE_CODI
				)
				where r.RADI_NUME_RADI='$numradi'
				";
			$rs=$this->db->conn->query($isql);
			$pathImagen = $rs->fields['RADI_PATH'];
			$consultaExpediente="SELECT SGD_EXP_NUMERO  FROM SGD_EXP_EXPEDIENTE
						WHERE radi_nume_radi= $numradi AND sgd_exp_fech=(SELECT MIN(SGD_EXP_FECH) minFech
						from sgd_exp_expediente where radi_nume_radi= $numradi  and sgd_exp_estado<>2)
						and sgd_exp_estado<>2";
			$rsE=$this->db->conn->query($consultaExpediente);
			if (!$rsE->EOF){
				$fldsSGD_EXP_SUBEXPEDIENTE=$rsE->fields["SGD_EXP_NUMERO"];}
			else{
				$fldsSGD_EXP_SUBEXPEDIENTE= "";}
			if(!$verImg){
				$verImg="NO";
			}
			$sql = "select sgd_rad_codigoverificacion codigo from radicado where radi_nume_radi = $numradi";
			$rs = $this->db->conn->query($sql);
			$codigoVerificacion = $rs->fields["CODIGO"];
			if($codigoVerificacion){
				if($verificacion != $codigoVerificacion){
					$verImg = "NO";
				}else{
					$verImg = "SI";
				}
			}
			$vecRadsD['verImg'] = $verImg;
			$vecRadsD['pathImagen']= $pathImagen;
			$vecRadsD['numExpe']= $fldsSGD_EXP_SUBEXPEDIENTE;
			return $vecRadsD;
		}
	}
		/**
	 * Valida si el usuario consultante tiene permisos de prestamo digital
	 * @numrad  Numero del Radicado a validar
	 * return  boolean
	 */
	function valPrestamoDigital($numAnex){
		$sSQL="SELECT
			P.PRES_ID as PRESTAMO_ID,
			P.PRES_OBSER_SOLICITANTE as OBSERVACIONES,
			P.USUA_LOGIN_ACTU as SOLICITANTE,
			P.PRES_FECH_VENC as FECHA_FIN
			from
				PRESTAMO P, SGD_PARAMETRO S
			where
				P.RADI_NUME_RADI=$numAnex and
				P.PRES_ESTADO = 2 and
				S.PARAM_NOMB = 'PRESTAMO_REQUERIMIENTO' and
				S.PARAM_CODI = 5";
		$rs = $this->db->query($sSQL);
		$hoy = date('Y-m-d');
		if (!$rs->EOF && 
			$_SESSION["krd"] == $rs->fields["SOLICITANTE"] && 
			$hoy < date("Y-m-d", strtotime($rs->fields["FECHA_FIN"]))
			){
			return True;
		}else{
			return  False;
		}
	}
	
	/**
	 * Retorna el valor correspondiente al
	 * resultado de la validacion
	 * @numrad  Numero del Anexo a validar
	 * @return   array  $vecRadsA resultado de la operacion de validacion
	 */
	function valPermisoAnex($numAnex){

    /// Busca el Documento del usuario Origen
  /*  if (!$rsAnex->EOF){
        //$this->db->conn->debug = true;
        $pathImagen = trim($rsAnex->fields["ANEX_NOMB_ARCHIVO"]);
        $numeradi = trim($rsAnex->fields["RADI_NUME_SALIDA"]);
        $radiNumePadre = trim($rsAnex->fields["ANEX_RADI_NUME"]);
        $rsValPermisosPadre = $this->valPermisoRadi($radiNumePadre);

        $verImg = $rsValPermisosPadre["verImg"];
    }else{
        $verImg = "NO SE ENCONTRO INFORMACION DEL RADICADO";
    }
    $vecRadsA['verImg']     = $verImg;
    $vecRadsA['pathImagen'] = $pathImagen;
	======= */
		/// Busca el Documento del usuario Origen
		$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
		$this->db->conn->SetFetchMode(ADODB_FETCH_ASSOC);
		$verImg     = "SI";
		$pathImagen = "";
		$isqlAnex   = "select ANEX_NOMB_ARCHIVO
			from ANEXOS
			where ANEX_CODIGO = '$numAnex'";
		$rsAnex=$this->db->conn->query($isqlAnex);
		if (!$rsAnex->EOF){
			$pathImagen = trim($rsAnex->fields["ANEX_NOMB_ARCHIVO"]);
			$numeradi = trim($rsAnex->fields["RADI_NUME_SALIDA"]);
		}else{
			$verImg = "NO SE ENCONTRO INFORMACION DEL RADICADO";
		}
		$vecRadsA['verImg']     = $verImg;
		$vecRadsA['pathImagen'] = $pathImagen;

		return $vecRadsA;
	}
}

?>
