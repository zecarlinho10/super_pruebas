<?php
/*error_reporting(E_ALL);
ini_set('display_errors', 1);*/
//Esto carga los datos para realizar la conexion a db
session_start();
if (!$_SESSION['dependencia']) header ("Location: ../../cerrar_session.php");

include_once '../mainAjax.php';

if(isset($dependencias) && isset($numRadicado)){
	$stringDepe = implode(",", $dependencias);

	$sqlUsuario="SELECT depe_codi, usua_login, usua_nomb  FROM usuario 
				WHERE usua_esta=1 AND 
				depe_codi IN ($stringDepe) AND 
				usua_login NOT IN (SELECT usua_login FROM sgd_matriz_nivelrad WHERE radi_nume_radi = $numRadicado) 
				ORDER BY depe_codi,usua_codi";
	$rsUsuarios = $db->conn->Execute($sqlUsuario);
    if($rsUsuarios->EOF){
 		die('<b>No se encontraron usuarios</b>');   	
    }else{
    	
    }
	$depe='0';
	$dataReturn = "<select name='usua[]' multiple='' size='8' class='custom-select'";
	$dataReturn.= "<optgroup label='".$rsUsuarios->fields['DEPE_CODI']."'>";
	while (!$rsUsuarios->EOF) {
			$auxDepe = $rsUsuarios->fields['DEPE_CODI'];
			$auxUsua = $rsUsuarios->fields['USUA_LOGIN'];
			$auxUsuaNomb = utf8_encode($rsUsuarios->fields['USUA_NOMB']);
		if($rsUsuarios->fields['DEPE_CODI'] != $depe){
			if($depe != $auxDepe && $depe!='0' )$dataReturn.= '</optgroup>';
			
			$aux = $rsUsuarios->fields['DEPE_CODI'];
			$depe= $rsUsuarios->fields['DEPE_CODI'];
			$dataReturn.= "<optgroup label='$depe'>";
		}
		$dataReturn.= "<option value='$auxUsua'>$auxUsuaNomb</option>";
		$rsUsuarios->MoveNext();
	}
	$dataReturn.='</select>';
 echo $dataReturn; 
 die();
}
