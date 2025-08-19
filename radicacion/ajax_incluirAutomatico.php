<?php
/**
 * @author Erick Fonseca   <erickfonsecasemante@gmail.com>
 * @license  GNU AFFERO GENERAL PUBLIC LICENSE
 * @copyright

OrfeoGpl / Argo Models are the data definition of OrfeoGpl Information System
Copyright (C) 2013 Infometrika Ltda.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU Affero General Public License as published by
the Free Software Foundation, either version 3 of the License, or
any later version.any later version.


This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU Affero General Public License for more details.

You should have received a copy of the GNU Affero General Public License
along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */
session_start();
$ruta_raiz = "..";

// if (!$_SESSION['dependencia'])   header ("Location: $ruta_raiz/cerrar_session.php");

include_once("$ruta_raiz/include/db/ConnectionHandler.php");
include_once("$ruta_raiz/include/tx/usuario.php");
$db     = new ConnectionHandler("$ruta_raiz");
//$db->conn->debug = true;
$expedientes = explode(',',$_POST['expediente']);
$depe_codi = $_SESSION['dependencia'];
$usua_codi = $_SESSION['codusuario'];
$usua_doc = $_SESSION['usua_doc'];
$radicado = $_POST['radicado'];
$isql ="";
foreach($expedientes as $k => $v){
	$isql = "insert into sgd_exp_expediente (sgd_exp_numero,radi_nume_radi,sgd_exp_fech, depe_codi, usua_codi, usua_doc, sgd_exp_estado) values ('$v',$radicado,now(),'$depe_codi','$usua_codi','$usua_doc','0');insert into sgd_hfld_histflujodoc(sgd_exp_numero, sgd_fexp_codigo,radi_nume_radi,depe_codi,usua_codi,usua_doc,sgd_ttr_codigo,sgd_hfld_observa,sgd_hfld_fech) values ('$v','1',$radicado,'$depe_codi','$usua_codi','$usua_doc','53','INCLUIR RADICADO EN EL EXPEDIENTE',now());";
	$rs = $db->conn->query($isql);
	if($rs->EOF){
		$mensaje .= "<br><strong>Radicado incluido satisctoriamente en el expediente $v.</strong></br>";
	}else{
		$mensaje .= "<br><strong>El radicado no pudo ser incluido en el expediente $v.</strong></br>";
	}
}
echo $mensaje;
?>
