<?php
/**
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
* Modelo Campos
*/
require_once ("AbstractModel.php");

require_once ("class_ajax/FormAjax.class.php");
class Fields extends AbstractModel
{
	#Se instancia el nombre de la tabla a usar
	protected $table = "FIELDS";

  /**
  *Fields::getForm
  *Obtiene en formato HTML los formularios, estos dependen de la clase Fields
  *@author Cesar Buelvas
  */ 
  public function getForm($id){
    #Comprobamos que el proyecto tiene encuestas asociadas
    if (!$this->ifexistKey("project_id",$id)){

       return "Esta encuesta no tiene preguntas asignadas";
    }


    #Obtenemos las preguntas a construir
    $arrayPreguntas = $this->getQuestion($id);
     //  return $arrayPreguntas;
    // $this->tprint($arrayPreguntas); exit;
    #Con el array de las preguntas, se comienza a construir las preguntas
    $form = new Form();
    return $form->getHtmlForm($arrayPreguntas,$id,"");

  }
  /**
  *Fields::getFormJson
  *Obtiene en formato JSON las preguntas del formulario
  *@author Osmar Castillo
  */
  public function getFormJson($id){


    #Comprobamos que el proyecto tiene encuestas asociadas
    if (!$this->ifexistKey("project_id",$id)){
        return array("error"=>"Esta encuesta no tiene pregunas asignadas");
    }


    #Obtenemos las preguntas a construir
    $arrayPreguntas = $this->getQuestion($id);

    // $this->tprint($arrayPreguntas); exit;
    #Con el array de las preguntas, se comienza a construir las preguntas
    $form = new FormAjax();
    //var_dump($arrayPreguntas);
    return $form->getJsonForm($arrayPreguntas,$id,"");

  }
/**
  *Fields::getQuestion
  *Obtiene un array de todos los datos para construir las preguntas
  *@author Cesar Buelvas
  *@param $idSurvey : id de la encuesta
  *@return Array
  */
  private function getQuestion($idSurvey){

$sql = "SELECT
            F.IDPK,
            F.FIELD_ID,
            F.FIELD_DESCRIPTION,
            FT.COD_FIELD_TYPE,
            F.FIELD_CHOICENAME,
            F.FIELD_CHOICEFILTER,
            F.FIELD_VIEW_WEB,
            F.FIELD_ORDER,
            F.FIELD_OBJECTTYPE,
            F.FIELD_MENU,
            F.TYPE_PLOT,
            F.FIELD_APPEARENCE,
            F.FIELD_NESTED_CONDITION,
            F.IS_REQUIRED,
            F.IS_NUMERIC,
            F.FIELD_LIMIT,
						F.FIELD_PATTERN,
            F.CHOICE_TYPE_ID,
            F.FIELD_CONDITION_VIEW,
            F.IS_SEARCHABLE
            FROM
            FIELDS F LEFT JOIN
            FIELD_TYPE FT ON
            FT.ID_FIELD_TYPE = CAST (F.FIELD_TYPE AS INT)
            WHERE
            F.PROJECT_ID =".(int)$idSurvey." AND ESTADO = 1 ORDER BY FIELD_ORDER ASC";

      $rs = $this->execute($sql);

      while(!$rs->EOF){
        $id = $rs->fields["IDPK"];
        $arrayPreguntas[$id]['FIELD_ID'] = $rs->fields["FIELD_ID"];
        $arrayPreguntas[$id]['FIELD_DESCRIPTION'] = $rs->fields["FIELD_DESCRIPTION"];
        $arrayPreguntas[$id]['COD_FIELD_TYPE'] = $rs->fields["COD_FIELD_TYPE"];
        $arrayPreguntas[$id]['FIELD_CHOICENAME'] = $rs->fields["FIELD_CHOICENAME"];
        $arrayPreguntas[$id]['FIELD_CHOICEFILTER'] = $rs->fields["FIELD_CHOICEFILTER"];
        $arrayPreguntas[$id]['FIELD_VIEW_WEB'] = $rs->fields["FIELD_VIEW_WEB"];
        $arrayPreguntas[$id]['FIELD_ORDER'] = $rs->fields["FIELD_ORDER"];
        $arrayPreguntas[$id]['FIELD_OBJECTTYPE'] = $rs->fields["FIELD_OBJECTTYPE"];
        $arrayPreguntas[$id]['FIELD_MENU'] = $rs->fields["FIELD_MENU"];
        $arrayPreguntas[$id]['TYPE_PLOT'] = $rs->fields["TYPE_PLOT"];
        $arrayPreguntas[$id]['FIELD_APPEARENCE'] = $rs->fields["FIELD_APPEARENCE"];
        $arrayPreguntas[$id]['FIELD_NESTED_CONDITION'] = $rs->fields["FIELD_NESTED_CONDITION"];
        $arrayPreguntas[$id]['IS_REQUIRED'] = $rs->fields["IS_REQUIRED"];
        $arrayPreguntas[$id]['IS_NUMERIC'] = $rs->fields["IS_NUMERIC"];
        $arrayPreguntas[$id]['FIELD_LIMIT'] = $rs->fields["FIELD_LIMIT"];
				$arrayPreguntas[$id]['FIELD_PATTERN'] = $rs->fields["FIELD_PATTERN"];
        $arrayPreguntas[$id]['CHOICE_TYPE_ID'] = $rs->fields["CHOICE_TYPE_ID"];
        $arrayPreguntas[$id]['FIELD_CONDITION_VIEW'] = $rs->fields["FIELD_CONDITION_VIEW"];
        $arrayPreguntas[$id]['IS_SEARCHABLE'] = $rs->fields["IS_SEARCHABLE"];
        $arrayPreguntas[$id]['PROJECT_ID'] = (int)$idSurvey;
        //echo "<br>\n*>>>> ".$rs->fields["FIELD_DESCRIPTION"];
        //echo "<br>\n*>>>> ".$rs->fields["COD_FIELD_TYPE"];
       $rs->MoveNext();
      }
      return $arrayPreguntas;
  }

  /**
  *
  */
  function getNewOrden($idProyecto = ""){

    if ($idProyecto == "") {
      return 0;
    }

    $sql = "SELECT MAX(FIELD_ORDER) AS MAXIMO FROM FIELDS WHERE PROJECT_ID = ".$idProyecto;
    $rs = $this->execute($sql);

    while(!$rs->EOF){
        $maximo = $rs->fields["MAXIMO"];
      $rs->MoveNext();
    }

    if($maximo == ""){
      return 0;
    }else{
      return $maximo;
    }

  }

  /*
  * Retornamos el tipo de campo, usado para editar
  */
  public function getNewFieldType($field_type,$field_objecttype){

    switch ($field_type){
      case '1':
        return 'note';
        break;

      case '2':
        return 'text';
        break;

      case '3':
        # Select One
        if ($field_objecttype == 'radio' ) {
          return 'radio';
        }
        return 'select_one';
        break;

      case '4':
        # Select Multiple
        if ($field_objecttype == 'check' ) {
          return 'check';
        }
        return 'select_multiple';
        break;

      case '18':
        return 'textarea';
        break;

      case '19':
        return 'aveas';
        break;
      case '20':
        return 'file';
        break;
      case '21':
        return 'date';
        break;
      case '22':
        return 'time';
        break;
      default:
        return $field_type;
        break;
    }


  }

	public function deleteQuestion($id){

		$sqlDelete= "DELETE FROM $this->table
								WHERE idpk=$id  ";
		$rsDelete = $this->db->conn->query($sqlDelete);
		//var_dump($rsDelete);
		return $rsDelete;


	}



}



?>
