<?php
include_once "$ruta_raiz/include/tx/Historico.php";




class Prestamo {


    function __construct($db){
        $this->db=$db;
        $this->db->conn->debug=false;
        $this->hist = new Historico($db);
    }

    function prestar($numExpediente, $requiere, $observacion, $radicado,$krd,$dependencia,$digitosDependencia){ 
        $fldradicado = $radicado;
        $fldPRES_REQUERIMIENTO =  $requiere;
        $fldPRES_OBSER_SOLICITANTE =  $observacion;
        
        //Si selecciono Expedeinte se asignará el valor al campo en la tabla prestamos
       if ($fldPRES_REQUERIMIENTO == 4) {
         $fldexpedienteI=$numExpediente;
          } else {
         $fldexpedienteI='';
          }  
        $fldPRES_FECH_PEDI = $this->db->conn->OffsetDate(0,$this->db->conn->sysTimeStamp);
        $fldPRES_DEPE_ARCH= intval(substr($fldradicado,4,$digitosDependencia)); 
        $query="SELECT UBIC_DEPE_ARCH FROM UBICACION_FISICA WHERE UBIC_DEPE_RADI=".$fldPRES_DEPE_ARCH;
      
        $rs = $this->db->conn->query($query);
          if(!$rs->EOF){
                 $fldPRES_DEPE_ARCH = $rs->fields['UBIC_DEPE_ARCH'];
          }
          
      $sec=$this->db->conn->nextId('SEC_PRESTAMO');// Genera PRES_ID
      
      $sSQL = "insert into PRESTAMO(
                    PRES_ID,
                    RADI_NUME_RADI,
                    USUA_LOGIN_ACTU,
                    DEPE_CODI,
                    PRES_FECH_PEDI,
                    PRES_DEPE_ARCH,
                    PRES_ESTADO,
                    PRES_REQUERIMIENTO,
                    PRES_OBSER_SOLICITANTE,
                    SGD_EXP_NUMERO)
                 values (".
                    tosql($sec,"Number")."," .
                    tosql($fldradicado,"Text")."," .
                    tosql($krd,"Text")."," .
                    tosql($dependencia,"Number")."," .
                    $fldPRES_FECH_PEDI."," .
                    tosql($dependencia,"Number").",
                    1," .
                    tosql($fldPRES_REQUERIMIENTO,"Number").",".
                    tosql($fldPRES_OBSER_SOLICITANTE,"Text")."," .
                    tosql($fldexpedienteI,"Text").
                ")";
        // Execute SQL statement
        $rs = $this->db->conn->query($sSQL);
        if($rs->EOF){
          $codTx="66";
          $arrRadicados[] = $fldradicado;
          $this->hist->insertarHistorico($arrRadicados,  $dependencia , $_SESSION["codusuario"], 0 , 0, "Solicitud Prestamo", $codTx);//Se actualiza regitro de prestamo
          $mensaje .= $fldradicado.", ";   
         }else{
           $mensaje = "El prestamo masivo fallo.";
          
         }
         return $mensaje;
      }


    /** 
     * Hace la solicitud de uno o varios expedientes para prestamo
     * @param numeroExpedientes -> Array con los expedientes se van a solicitar.
     * @param observacion -> La observacion que se le va dar al prestamo
     * @param usualogin -> Usuario que solicita el prestamo.
     * @param dependencia -> Dependencia que solicita el prestamo
    */

    function solicitarExpedientes(array $numeroExpedientes, $observacion, $usualogin, $dependencia){
        $fldPRES_FECH_PEDI = date('Y-m-d H:i:s');
        $fldPRES_REQUERIMIENTO = 4;
        $estado = 1;
        
        foreach ($numeroExpedientes as $numExpedient) {
            $proximoId = $this->db->conn->nextId('SEC_PRESTAMO');
            $radicado = str_replace('E', '', $numExpedient);
            $sql = "INSERT into prestamo(
                    PRES_ID,
                    RADI_NUME_RADI,
                    USUA_LOGIN_ACTU,
                    DEPE_CODI,
                    PRES_FECH_PEDI,
                    PRES_DEPE_ARCH,
                    PRES_ESTADO,
                    PRES_REQUERIMIENTO,
                    PRES_OBSER_SOLICITANTE,
                    SGD_EXP_NUMERO)
                VALUES ('$proximoId', '$radicado', '$usualogin', '$dependencia', '$fldPRES_FECH_PEDI', '$dependencia', '$estado', '$fldPRES_REQUERIMIENTO', '$observacion', '$numExpedient')";

            $result = $this->db->conn->Execute($sql);
            if ($result){
                $this->hist->insertarHistoricoExp(
                    $numExpedient, array(""), 
                    $_SESSION['dependencia'], 
                    $_SESSION["codusuario"], 
                    "Solicitud prestamo de expediente: $observacion", "66", 0
                );
            }
        }

        return $sql;
    }

    function prestarExpediente($numExpediente){
        $sql = "UPDATE SGD_SEXP_SECEXPEDIENTES SET SGD_SEXP_PRESTAMO = '1' WHERE SGD_EXP_NUMERO = '$numExpediente'";

        $resultUpdate = $this->db->conn->Execute($sql);
        if ($resultUpdate){
            $this->hist->insertarHistoricoExp(
                $numExpediente, array(""),
                $_SESSION["dependencia"],
                $_SESSION["codusuario"],
                "Prestamo de expediente", "67", 0
            );
        }
    }

    function devolverExpediente($numExpediente){
        $sql = "UPDATE SGD_SEXP_SECEXPEDIENTES SET SGD_SEXP_PRESTAMO = '0' WHERE SGD_EXP_NUMERO = '$numExpediente'";

        $resultUpdate = $this->db->conn->Execute($sql);
        if ($resultUpdate){
            $this->hist->insertarHistoricoExp(
                $numExpediente, array(""),
                $_SESSION["dependencia"],
                $_SESSION["codusuario"],
                "Devolución de expediente", "68", 0
            );
        }
    }

    // Cancelar exclusivamente prestamos de expedientes
    function cancelarSolicitudExpediente($numExpediente, $login){
        $fldPRES_FECH = $this->db->conn->OffsetDate(0, $this->db->conn->sysTimeStamp);
        $setFecha     = "PRES_FECH_CANC=".$fldPRES_FECH.", USUA_LOGIN_CANC='".$login."'";

        $sSQL = "UPDATE
                    PRESTAMO SET ".$setFecha.",
                    PRES_ESTADO = 4
                  WHERE sgd_exp_numero = '$numExpediente' and pres_estado = '1'";

        $rs = $this->db->conn->query($sSQL);

        $sSqlChan = "UPDATE
                      SGD_SEXP_SECEXPEDIENTES
                      SET SGD_SEXP_PRESTAMO = '0'
                    WHERE
                      SGD_EXP_NUMERO = '$numExpediente'";

        $rs = $this->db->conn->query($sSqlChan);

        return $sSQL;
    }
   
   function validarPrestamoExpediente($numExpediente){
	$rs=$this->db->conn->query("SELECT pres_estado FROM prestamo WHERE SGD_EXP_NUMERO = '$numExpediente' and (pres_estado = '1' or pres_estado = '2')");
	$error='';
	if($rs->fields){
		switch ($rs->fields['PRES_ESTADO']){
			case '1':
				$error=' ya se encuentra solicitado.';
			break;
			case '2':
				$error=' ya se encuentra prestado.';
			break;
		}
	}
	//$rsp=$this->db->conn->query("SELECT sgd_cerrado FROM sgd_exp_expediente WHERE SGD_EXP_NUMERO = '$numExpediente' and (pres_estado = '1' or pres_estado = '2')");
	if($error!='')
		$error="El expediente $numExpediente".$error;
	return $error;
   }
} 


?>
