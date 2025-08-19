<?php

class Etapa{

var $descripcion;
var $codigo;
var $db;
var $ruta_raiz;

function Etapa($db,$ruta_raiz=null, $codigo=null, $descripcion=null){
	$this->db=$db;
	$this->descripcion=$descripcion;
	$this->ruta_raiz=$ruta_raiz;
	$this->codigo=$codigo;
}
function getUserStage($processCode,$stageCode,$depeId=null,$role=null,$td=null){
	$sql="SELECT * FROM sgd_asignacion_etapa WHERE prc_codigo=$processCode AND etapa=$stageCode ";
	$where="";
	if(!is_null($depeId))
		$where.=" AND depe_id= $depe ";
	if(!is_null($td))
		$where.=" AND tpr_codigo= $td ";
	if(!is_null($role))
		$where.=" AND autg_id= $role ";
	$rs=$this->db->conn->GetArray($sql.$where);
	$dps=array();
	$usrs=array();
	$rls=array();
	$tds=array();
	foreach($rs as $item){
		if(!is_null($item['DEPE_ID']))	
			in_array($item['DEPE_ID'],$dps)?:array_push($dps,$item['DEPE_ID']);
		if(!is_null($item['USUA_ID']))	
			in_array($item['USUA_ID'],$usrs)?:array_push($usrs,array("id" => $item['USUA_ID'],"dependencia" => $item['DEPE_ID']));

		if(!is_null($item['AUTG_ID']))	
			in_array($item['AUTG_ID'],$rls)?:array_push($rls,array("id" => $item['AUTG_ID'], "dependencia" => $item['DEPE_ID']));

		if(!is_null($item['TPR_CODIGO']))	
			in_array($item['TPR_CODIGO'],$tds)?:array_push($tds,array('codigo'=>$item['TPR_CODIGO'],'depe_id'=>$item['DEPE_ID'],'usua_id' => $item['USUA_ID']));
	}
// Si vienen reglas por rol
// tiene prioridad	
	if(count($rls)>0){

		$dps=array();
		$usrs=array();
		$tds=array();
		include($this->ruta_raiz."/include/tx/roles.php"); 	
		$roles = new Roles($this->db);
		for($i=0; $i<count($rls) ; $i++){
			$rol=$rls[$i];
			if($roles->buscarUsuariosGrupo($rol['id'],$rol['dependencia'])){

				$sqlrd = "SELECT count(r.radi_nume_radi) rads, u.id, d.id did, random() 
					from usuario u inner join dependencia d on (d.depe_codi=u.depe_codi )
						left join radicado r on (r.radi_usua_actu=u.usua_codi and r.radi_depe_actu=u.depe_codi)
					where 
					   u.id in (";
					$prim=true;
					foreach($roles->users as $us){
						if(!$prim)
							$sqlrd.=",".$us;
						else
							$sqlrd.=$us;
						$prim=false;
					} 
					$sqlrd.=") group by 2,3 order by 1,4";
//	$this->db->conn->debug=true;
		//echo "$sqlrd";
					$rsrd=$this->db->query($sqlrd);
					//$rsrd=$this->db->getArray($sqlrd);
	//$this->db->conn->debug=false;
					if($rsrd->fields){
						$rls[$i]["usuario"]=$rsrd->fields["ID"];
						//in_array($rsrd->fields['ID'],$usrs)?:
						array_push($usrs,array("id" => $rsrd->fields['ID'],"dependencia" => $rsrd->fields['DID']));
						in_array($rsrd->fields['DID'],$dps)?:array_push($dps, $rsrd->fields['DID']);
					//	return arra
					}
			}	
		}
	}
	return array("roles"=>$rls,"dependencias" => $dps,"usuarios"=>$usrs,"tds"=>$tds);
}

}
