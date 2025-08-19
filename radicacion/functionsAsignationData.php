<?php
function getRolById($db,$rol){
	$sqlD="SELECT nombre from autg_grupos where id=".$rol['id'];
	$rsR=$db->conn->query($sqlD);
	if($rsR->fields)
		$rol['nombre']=$rsR->fields['NOMBRE'];
	return $rol;
}
function getDepeById($db,$depeId){
	$sqlD="SELECT depe_codi,depe_nomb from dependencia where id=$depeId";
	$rsD=$db->conn->query($sqlD);
	if($rsD->fields)
		return array('codigo'=>$rsD->fields['DEPE_CODI'],'nombre'=>$rsD->fields['DEPE_NOMB'],'id'=>$depeId);
	return 0;
}
function getUserById($db,$usuaId){
	$sqlU="SELECT depe_codi,usua_codi, usua_nomb from usuario where id=$usuaId";
	$rsU=$db->conn->query($sqlU);
	if($rsU->fields)
		return array('id'=>$usuaId,'nombre'=>$rsU->fields['USUA_NOMB'],'dependencia'=>$rsU->fields['DEPE_CODI'],'codigo'=>$rsU->fields['USUA_CODI']);
}
function getTdById($db,$td){
	$sqlTd="SELECT sgd_tpr_name from  sgd_tpr_tpdcumento where sgd_tpr_codigo=".$td['codigo'];
	$rsTd=$db->conn->query($sqlTd);
	if($rsTd->fields)
		$td['nombre']=$rsTd->fields['SGD_TPR_NAME'];
		return $td;
}
?>
