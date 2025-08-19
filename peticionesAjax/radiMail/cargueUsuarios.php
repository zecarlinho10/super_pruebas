<?php
session_start();
if (!$_SESSION['dependencia']) header ("Location: ../../cerrar_session.php");

/*error_reporting(E_ALL);
ini_set('display_errors', 1);*/
//Esto carga los datos para realizar la conexion a db
include_once '../mainAjax.php';
//Imprimos las dependencias

$sqlDepes="select depe_codi, depe_nomb from dependencia where depe_estado='1'";
$rsDepes = $db->conn->Execute($sqlDepes);
if(isset($user_cod)){
    while (!$rsDepes->EOF) {
        $depeCodi = utf8_encode($rsDepes->fields['DEPE_CODI']);
        $depeNomb = utf8_encode($rsDepes->fields['DEPE_NOMB']);
        $depeReturn.= "<option value='{$depeCodi}'>{$depeCodi}-{$depeNomb}</option>";
        $rsDepes->MoveNext();
    }
    echo $depeReturn;
    die();
}


if(isset($dependencias)){
	$db->conn->debug=true;
        $stringDepe = implode(",", $dependencias);

	$sqlUsuario="SELECT depe_codi, usua_login, usua_nomb  FROM usuario 
				WHERE usua_esta='1' AND 
				depe_codi IN ($stringDepe) 
				ORDER BY depe_codi,usua_codi";
	$rsUsuarios = $db->conn->Execute($sqlUsuario);
    if($rsUsuarios->EOF){
 		die('<option value="0">No se encontraron usuarios</option>');   	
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
 echo $dataReturn; 
 die();

}
