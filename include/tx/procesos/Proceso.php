<?php

class Proceso{

var $descripcion;
var $codigo;
var $fechaInicio;
var $fechaFin;
var $db;
function Proceso( $db, $codigo=null, $descripcion=null, $fechai=null,$fechaf=null){
	$this->db=$db;
	$this->descripcion=$descripcion;
	$this->codigo=$codigo;
	$this->fechaInicio=$fechai;
	$this->fechaFin=$fechaf;
}
function getProcessIdByProject($projectId=null){
	if(!is_null($projectId) && $projectId !=0){
		$sql="SELECT prc.sgd_prc_codigo COD FROM projects pj INNER JOIN sgd_prc_proceso prc ON pj.proceso=sgd_prc_codigo";
		$sql.= " where pj.id=?";
		$sql=$this->db->conn->prepare($sql);
		$rs=$this->db->conn->Execute($sql,array($projectId));
		if($rs->fields)
			return $rs->fields["COD"];
	}
	return 0;
}
}
?>
