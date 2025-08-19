<?php
/**
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
* Modelo encuestas
*/
require_once ("AbstractModel.php");
class Survey extends AbstractModel
{
	#Se instancia el nombre de la tabla a usar
	protected $table = "PROJECTS";

  #Aqui de bajo, los metodos que no corresponden al modelo abstracto

	#esta funcion devuelve false si no hay ningun survey en la tabla de projects
	# se hace para evitar que creen surveys en procesos y etapas ya hechas
	public function existSurveyByProcesoEtapa($etapa,$proceso){

		 $sqlSearch= "SELECT id FROM projects
									WHERE proceso=$proceso
									AND etapa= $etapa";
									$this->db->conn->debug = true;
		$rsSearch = $this->db->conn->query($sqlSearch);
		if($rsSearch->EOF){
			return false;
		}else {
			return true;
		}




	}

}


?>
