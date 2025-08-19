<?php  
/**
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
* Modelo encuestas
*/
class Choice extends AbstractModel
{
	#Se instancia el nombre de la tabla a usar
	protected $table = "CHOICES";

  #Aqui de bajo, los metodos que no corresponden al modelo abstracto


	public function getChoice($projectId=-1){

		$sql = "SELECT DISTINCT LIST_NAME,DESCRIPTION FROM CHOICES WHERE GENERIC = 't' OR PROJECT_ID = ".$projectId." ORDER BY LIST_NAME";
		$arrayValue = self::getArrayKeyValue($sql);

		if (is_array($arrayValue)){
			return $arrayValue;
		}else{
			return null;
		}
	}

	public function getChoiceTable(){

		$sql = "SELECT DISTINCT NAME_TABLE, NAME_DESCRIPTION FROM CHOICES_TABLE ORDER BY NAME_TABLE";
		$arrayValue = self::getArrayKeyValue($sql);

		if (is_array($arrayValue)){
			return $arrayValue;
		}else{
			return null;
		}
	}

	
	
}
?>
