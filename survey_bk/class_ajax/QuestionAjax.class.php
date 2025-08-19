<?php 
/**
* Clase que permite Guardar en el Formulario de una pregunta del formulario
*/
#require_once "../../survey/class/SaveSurvey.class.php";  
require_once "../libs/Config.php";
require_once "../libs/AjaxAdodb.php";
require_once "../model/AbstractModel.php";

class QuestionAjax extends AbstractModel
{	 
	
	function updateViewQuestion($idpk,$idProyecto,$ocultar){

		$select = ["FIELD_CHOICENAME","CHOICE_TYPE_ID"];
		$where = ["project_id"=>$id_encuesta,"field_id"=>$idObject ];
		$tipoSelect = self::getAll($select,$where,null,'FIELDS',false,true); 

		#echo "Ocultar =".$ocultar; exit;

		if ($ocultar == 'true') {
			$arraySet = ["field_view_web"=>0];
			//$respuesta[1] = '<td style="cursor: pointer;" ><i onclick="hideOrShow(this,'.$idpk.','.$idProyecto.',false);" class="fa fa-eye-slash" aria-hidden="true"></i></td>';
			$respuesta[1] = '<i onclick="hideOrShow(this,'.$idpk.','.$idProyecto.',false);" class="fa fa-eye-slash" aria-hidden="true"></i>';
		}else{
			$arraySet = ["field_view_web"=>1];
			//$respuesta[1] = '<td style="cursor: pointer;" ><i onclick="hideOrShow(this,'.$idpk.','.$idProyecto.',true);" class="fa fa-eye" aria-hidden="true"></i></td>';
			$respuesta[1] = '<i onclick="hideOrShow(this,'.$idpk.','.$idProyecto.',true);" class="fa fa-eye" aria-hidden="true"></i>';
		}

		$arrayWhere = ["idpk"=>$idpk,"project_id"=>$idProyecto];
		
		#$update = self::update($arraySet,$arrayWhere,'fields');
		#self::tprint($update); exit;

		if (!self::update($arraySet,$arrayWhere,'fields')) {
			$respuesta[0] = false;
			$respuesta[2] = "No se pudo actualizar";
			return $respuesta;
		}

		$respuesta[0] = true;
		$respuesta[2] = "Actualizado !";
		return $respuesta;
	}
}