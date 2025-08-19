<?php 
/**
* Clase que permite Guardar en el Formulario de una pregunta del formulario
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/
#require_once "../../survey/class/SaveSurvey.class.php"; 
require_once "../libs/Config.php";
require_once "../libs/AjaxAdodb.php";
require_once "../model/AbstractModel.php";
require_once "../class/Form.class.php";

class ComplementAjaxSurvey extends AbstractModel
{	 
	
	function refresSelect(){

	    $id_encuesta = $_POST['id_encuesta'];
	    $idObject = $_POST['idObject'];
	    $whereFinal = $_POST['whereFinal'];

		$select = ["FIELD_CHOICENAME","CHOICE_TYPE_ID"];
		$where = ["project_id"=>$id_encuesta,"field_id"=>$idObject ];
		$tipoSelect = self::getAll($select,$where,null,'FIELDS',false,true);

		if (!is_array($tipoSelect)) {
			$respuesta[0] = false;
			$respuesta[1] = "ERROR";
			return $respuesta;
		}
			    
	    //self::tprint($tipoSelect); 

	    $field_choicename = $tipoSelect[0]['field_choicename'];
	    $choice_type_id = $tipoSelect[0]['choice_type_id'];

		//echo "->".$field_choicename." / ".$choice_type_id; exit;

		$form = new Form();
		$sql = $form->getSqlChoice($field_choicename,$choice_type_id);

		//Complementamos con el where 
		if ($whereFinal != ""){
			$sql .= " 	WHERE ".$whereFinal;
		}
		//echo ">".$sql; exit;

		$arrayOption = self::getArrayKeyValue($sql);

		#Convertirlo en json
		#$arrayOption = json_encode($arrayOption);

		$respuesta[0] = true;
		$respuesta[1] = $arrayOption;
		//self::tprint($arrayOption); exit; 

		return $respuesta;

	}
}