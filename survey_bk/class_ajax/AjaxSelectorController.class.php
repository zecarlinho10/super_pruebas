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

class AjaxSelectorController extends AbstractModel
{	 
	
	function getValueFilterSelect($sqlE,$value,$whereFinal=""){

		#Reemplazar espacios en blanc
		$value =  str_replace(" ","%",$value);

		$sql = self::dscr($sqlE,'Par3nC');

		$sql = str_replace("(LIST_LABEL || '|' || IMAGE) AS LIST_LABEL", "LIST_LABEL", $sql);

		#Obtenemos si tiene algun where
		$porciones = explode("WHERE", $sql);
		$sql = $porciones[0]; // porción2
		$whereInicial = $porciones[1]; // porción2

		#Obtenemos el segundo parametro para completar el where (Se debe castear a text)
		$porciones = explode(" ", $sql);
		$atributos = $porciones[1]; // porción2

		$porciones = explode(",", $atributos);
		$atributo = $porciones[1]; // porción2

		if($whereFinal!=""){
			$whereFinal = ' and '.$whereFinal;
		}

		if ($whereInicial!="") {
			$whereFinal = ' and '.$whereInicial;
		}

		$sql = $sql." where upper(".$atributo.") like '%".strtoupper($value)."%' ".$whereFinal." limit 40";
		#echo "->".$sql; exit;

		#Si el resultado es menor a 20, No permitir mas ajax ? 

		$arrayOption = self::getArrayKeyValue($sql);
		//self::tprint($arrayOption);

		if (!is_array($arrayOption)) {
			$respuesta[0] = false;
			$respuesta[1] = "ERROR";
			return $respuesta;
		}

		$respuesta[0] = true;
		$respuesta[1] = $arrayOption;
		//self::tprint($arrayOption); 

		return $respuesta;
		
	}
}