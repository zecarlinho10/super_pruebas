<?php
/**
*Clase que contiene la creacion de un ajax con las preguntas de un formulario
*@author Osmar Castillo
*@date 07/07/2019
*/
class FormAjax{

    function __construct($style =""){
    }
  	/**
	*Seteamos el ID del proyecto
	*/
	public function setIdProyect($idProyect){
		$this->idProyect = $idProyect;
	}
	/**
	*Obtenemos el ID del proyecto
	*/
	public function getIdProyect(){
		return $this->idProyect;
	}
    /**
	*FormAjax::getHtml
	*Construye un Json apartir de un array para todas las preguntas
	*@author Osmar Castillo
	*@param $arrayPreguntas, array de preguntas
	*@return ObjetoJson
	*/
	public function getJsonForm($arrayPreguntas){
		
        foreach ($arrayPreguntas as $key => $pregunta) {
			
			
			if (is_array($pregunta)) {
				$fieldId = $pregunta["FIELD_ID"];
				$ordenCampo = (int)$pregunta["FIELD_ORDER"];
				$objectJson[$ordenCampo] = self::getJsonQuestion($pregunta); 
			}else{
				
				$objectJson["error".$key] = "No es una preguna valida / No es Array > ".$key;
			}
		}
		//var_dump($objectJson);
        return $objectJson;
    }
  	/**
	*Form::getJsonQuestion
	*Construye un Json apartir de un array para una sola pregunta
	*@author Osmar Castillo
	*@return ObjetoJson
	*/
	public function getJsonQuestion ($pregunta){
        self::setIdProyect($pregunta["PROJECT_ID"]);

        if ($pregunta["COD_FIELD_TYPE"] == "") {
			return array("error" => "El tipo de campo no es valido: ".$field_id);
		}
      	$field_nested_condition=(string)$pregunta["FIELD_NESTED_CONDITION"];
        $tipoCampo = strtolower((string)$pregunta["COD_FIELD_TYPE"]);
		//echo ">>> $tipoCampo \n";
		$complement = "";
    switch ($tipoCampo) {
		case 'note':
			return  $pregunta;
			break;
		case 'text':
			return  $pregunta;
			break;

		case 'textarea':
			return $pregunta;
			break;

		case 'select_one':
			$showOption = true;
			if ($field_nested_condition!="") {	$complement .= " nested='".$field_nested_condition."' "; $showOption = false;}
			$field_choicename = (string)$pregunta["FIELD_CHOICENAME"];
			$field_choice_type_id=(string)$pregunta["CHOICE_TYPE_ID"];
			//echo "->".$field_choicename." ".$field_choice_type_id; exit;
			$sql = self::getSqlChoice($field_choicename,$field_choice_type_id);
			if($sql == ''){
				return array("error"=>"No existe SQL par el campo: $field_choicename");
			}

			#Instanciamos un metodo abstracto para realizar consultas
			$db = new AbstractModel();

			/*Envio una consulta SQL solo con 2 selectores, key y Value, para construir el array Obtengo un Array tipo Key->Value para construir el array para el select*/
			//echo "->".$sql; exit;
			$arrayOption = $db->getArrayKeyValue($sql);
			$arrayOption = self::clearOptions($arrayOption);
			$field_objecttype = self::clearSpace($field_objecttype);
			if ($field_objecttype != ""){ $field_objecttype = $field_objecttype." select_one";}


			#creamos el objeto tipo selector
			$pregunta["OPTIONS"] =$arrayOption;
			return $pregunta;
		break;

		case 'select_multiple':
			$showOption = true;
			if ($field_nested_condition!="") {	$complement .= " nested='".$field_nested_condition."' "; $showOption = true;}
			$field_choicename = (string)$pregunta["FIELD_CHOICENAME"];
			$field_choice_type_id=(string)$pregunta["CHOICE_TYPE_ID"];
			$sql = self::getSqlChoice($field_choicename,$field_choice_type_id);
			if($sql == ''){
				return array("error"=>"No existe SQL par el campo: $field_choicename");
			}
			#Instanciamos un metodo abstracto para realizar consultas
			$db = new AbstractModel();
			$arrayOption = $db->getArrayKeyValue($sql);
			$arrayOption = self::clearOptions($arrayOption);
			$field_objecttype = self::clearSpace($field_objecttype);
			if ($field_objecttype != ""){ $field_objecttype = $field_objecttype." select_multiple";}

			#creamos el objeto tipo selector
			$pregunta["OPTIONS"] =$arrayOption;
			return $pregunta;
		break;
		case 'date':
			return  $pregunta;
			break;

		case 'time':
			return $pregunta;
		break;
      	case 'money':
			return  $pregunta;
		break;
		default:
			return array("error"=>"No existe constructor disponible para este tipo de campo :: $tipoCampo");
		break;
		}
    }
    	/**
    *Construimos la consulta SQL, correspondiente al selector
    */
    function getSqlChoice($choice_name,$field_choice_type_id = ""){

    	   /* 1;"GENERICO"
            2;"PROYECTO"
            3;"TABLA"
            4;"CSV"
            5;"POST"
            6;"GET"
            7;"JSON"
            8;"SOAP"
            9;"REST" */

    	if ($field_choice_type_id=="") {
    		echo "No se puede procesar el choice, se necesita un tipo de id"; exit;
    	}

    	#Tipo Choice , generico
		$choice_type_id = '1';

		#Fields
		$fields = new AbstractModel();
		$where = ["choice_type_id"=>$field_choice_type_id];
		$choice_type_id = $fields->getOne('choice_type_id',$where,null,'fields');

    	#Por cada tipo de selector, traemos un SQL diferente
    	switch ($choice_type_id) {

    		#Tipo Choice , generico
    		case '1':
    			$choice = new AbstractModel();
				$choice_name = strtolower($choice_name);

    			$where = ["LIST_NAME"=>$choice_name];
    			$aux = $choice->getOne('generic',$where,null,'choices');

    			if($aux == 't'){
    				#$sql = "SELECT LIST_VALUE,LIST_LABEL FROM CHOICES  WHERE LIST_NAME = '".$choice_name."' AND GENERIC = TRUE";
    				$sql = "SELECT LIST_VALUE,(LIST_LABEL || '|' || IMAGE) AS LIST_LABEL  FROM CHOICES  WHERE LIST_NAME = '".$choice_name."' AND GENERIC = TRUE";
    			}else{
    				#$sql = "SELECT LIST_VALUE,LIST_LABEL FROM CHOICES  WHERE LIST_NAME = '".$choice_name."' AND PROJECT_ID = ".$this->getIdProyect();
    				$sql = "SELECT LIST_VALUE,(LIST_LABEL || '|' || IMAGE) AS LIST_LABEL  FROM CHOICES  WHERE LIST_NAME = '".$choice_name."' AND PROJECT_ID = ".$this->getIdProyect();
    			}

    			break;

    		case '2':

    			$choice_name = strtolower($choice_name);

    			$sql = "SELECT LIST_VALUE,(LIST_LABEL || '|' || IMAGE) AS LIST_LABEL  FROM CHOICES  WHERE LIST_NAME = '".$choice_name."' AND PROJECT_ID = ".$this->getIdProyect();

    			break;

    		#Tipo table
    		case '3':

    		#COMPROBAR QUE EXISTA LA TABLA

    		#Obtener el tipo selector
    		    $choice_table = new AbstractModel();
				$choice_table_name = strtolower($choice_name);

    			$where = ["NAME_TABLE"=>$choice_table_name];
    			$select = ["KEY_TABLE","VALUE_TABLE"];
    			$aux = $choice_table->getAll($select,$where,null,'choices_table');

    			#Se debe comprobar si tiene comas, para realizar un  split , por coma, por Pie , por barra por underscrol por espacio en blanco
    			$_value = $aux[0]['value_table'];
    			$_key  = $aux[0]['key_table'];

    			#$_key = '( ID_DEPARTAMENTO || '.$_key.' ) as key';

    			if($_value == "N" or $_key == "N" or $_value == "" or $_key == ""){
    				echo "No se puede construir para esta tabla Key : ".$_key." | Value : ".$_value." | Table :  ".$choice_name;
    				die();
    			}

    			#LOS DOS VALORES DELAS TABLAS, PUEDE SER 1 Y 2, INDICAR EL FILTRO
    			$sql = "SELECT ".$_key.",".$_value."  FROM ".$choice_name;
    			#$sql = "SELECT id,(nombre || ' ' || indicativo) AS Nombre_Completo FROM ".$choice_name;
    			break;


    		default:
    			$sql = NULL;
    			echo "El tipo de choice_type_id no esta permitido, para el campo no esta permitido, por consiguiente esto es un fatal error : ".$choice_type_id;
    			die();
    			break;
    	}

    	return $sql;
    }
    /**
	*Para la libreria, manejo de string
	*/
	function clearSpace($string){
		$string = str_replace(' ', '', $string);
		return $string;
	}
    /**
     *Para volver al valor original los labels del select
     */
    function clearOptions($arrayOptions){
        $arrayAnswer = array();
        foreach($arrayOptions as $key => $value){
            $auxValue = explode('|',$value);
            $value = $auxValue[0];
            if(isset($auxValue[1]) && $auxValue[1]!=""){
                $value = array('value'=>$value,'image'=>$image);
            }
            $arrayAnswer[$key]=$value;
        }
        return $arrayAnswer;
    }
}
?>
