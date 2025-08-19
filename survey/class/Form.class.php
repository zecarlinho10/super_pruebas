<?php
/**
*Clase que contiene todo lo concerniente a la creacion de formularios
*@author Cesar Buelvas Torres
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/
class Form
{
	#clase del formulario
	protected $class_form;
	#clase para el tipo nota
	protected $class_note;
	#clase para el tipo inputd
	protected $class_input;
	#clase para el encapsulado de cada pregunta en el formulario
	protected $class_field_form;
		#clase para el encapsulado de cada pregunta en el formulario

	protected $class_field_textarea_form;
		
	#clase para especificar estilos en los selectores

	protected $class_select;
	#identificador del proyecto
	protected $idProyect;

	function __construct($style ="")
	{
		#Construimos la clase sobre estilos, si no llega ningun estilo, se usa bootstrap
		$this->setStyle($style);
	}

	/*Indicamos que clases queremos usar para el formulario*/
	function setStyle($style=""){
		switch ($style) {
			case 'bootstrap':
				$this->class_form = "form";
				$this->class_note = "alert alert-info";
				$this->class_input['text']="form-control";
				$this->class_input['textarea']="form-control";
				$this->class_input['select']="form-control";
				$this->class_input['radio']="radio-inline";
				$this->class_input["checkbox"] = "checkbox";
				$this->class_select = "selectpicker";
				$this->class_field_form="form-group col-md-6";
				$this->class_field_textarea_form="form-group col-md-12";
				$this->class_select = "selectpicker";				

				break;

			default:
				$this->setStyle("bootstrap");
				break;
		}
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
	*Form::getHtml
	*Construye un HTML apartir de un array para todas las preguntas
	*@author Cesar Buelvas
	*@param $arrayPreguntas, array de preguntas
	*@return ObjetoHTML
	*/
	public function getHtmlForm($arrayPreguntas,$idQuestion,$style="",$enviar=true){
		#Comprobamos si existe un parametro de estilo
		if ($style != "") {
			self::setStyle($style);
		}

		#Recorremos el array de las preguntas a las cuales queremos construir el HTML
		foreach ($arrayPreguntas as $key => $pregunta) {

			if (is_array($pregunta)) {
				//echo "* $pregunta > ".self::getHtmlQuestion($pregunta);
				$objectHTML[] = self::getHtmlQuestion($pregunta);
			}else{
				$objectHTML[] = "No es una preguna valida / No es Array > ".$key;
			}
		}
		// return json_encode($objectHTML);
		/*Una vez tengamos todas las preguntas en sus respectivos campos HTML,
		  Procedemos a encapsuoarla en un formulario*/
		$vistaHTML = '<form class="form" id = "FormSurvey" data-toggle="validator" role="form" method="post" enctype="multipart/form-data" action="../radicacion/metadatos.php">'."\n";
		
		foreach ($objectHTML as $key => $value) {
			if($value){
				#$vistaHTML .="<div>".$value."</div> \n";
				$vistaHTML .=$value."\n";

			}
			//return $vistaHTML;
		}
		$vistaHTML .= "<hr>";
		#$vistaHTML .= self::createInput("button","btn-enviar","btn-enviar",null, "Enviar", "btn btn-primary" ,"onclick='alert(".'"KEEP"'.")'");
		
		if($enviar)
		   $vistaHTML .= self::createInput("button","btn-enviar","btn-enviar",null, "Enviar", "btn btn-primary" ,"onclick='saveForm();'");
		$vistaHTML .= self::createInput("hidden", "id_encuesta", "id_encuesta", null, $idQuestion);
		$vistaHTML .= self::createInput("hidden", "_geolocation", "_geolocation");
		$vistaHTML .='</form>';
		return $vistaHTML;
	}

	/**
	*Form::getHtmlQuestion
	*Construye un HTML apartir de un array para una sola pregunta
	*@author Cesar Buelvas
	*@param $arrayPreguntas, array de preguntas
	*@return ObjetoHTML
	*/
	public function getHtmlQuestion ($pregunta){
		#echo "<pre>"; print_r($pregunta);exit;
		#Obtenemos el codigo del proyecto
		self::setIdProyect($pregunta["PROJECT_ID"]);

		$field_description = (string)$pregunta["FIELD_DESCRIPTION"];
		$field_id = (string)$pregunta["FIELD_ID"];
		$field_choicename = (string)$pregunta["FIELD_CHOICENAME"];
		$field_objecttype= (string)$pregunta["FIELD_OBJECTTYPE"];
		$field_menu =(string)$pregunta["FIELD_MENU"];
		$field_plot =(string)$pregunta["TYPE_PLOT"];
		$field_appearence=(string)$pregunta["FIELD_APPEARENCE"];
		$field_nested_condition=(string)$pregunta["FIELD_NESTED_CONDITION"];
		$field_condition_view=(string)$pregunta["FIELD_CONDITION_VIEW"];
		$field_is_require=(string)$pregunta["IS_REQUIRED"];
		$field_is_numeric=(string)$pregunta["IS_NUMERIC"];
		$field_limit=(string)$pregunta["FIELD_LIMIT"];
		$field_pattern=(string)$pregunta["FIELD_PATTERN"];
		$field_choice_type_id=(string)$pregunta["CHOICE_TYPE_ID"];
		$field_is_searchable=(string)$pregunta["IS_SEARCHABLE"];


		if ($pregunta["COD_FIELD_TYPE"] == "") {
			return "El tipo de campo no es valido: ".$field_id;
		}

		#if ($pregunta["FIELD_PATTERN"] == "") {
		#	return "El tipo de campo no es valido: m ".$field_pattern;
		#}


		if ($pregunta["FIELD_VIEW_WEB"] != 1){
			//echo "Campo No era web\n";
			 return "";
		}

		#Obtenemos el tipo la pregunta
		$tipoCampo = strtolower((string)$pregunta["COD_FIELD_TYPE"]);
		$complement = "";
     
		switch ($tipoCampo) {
		case 'note':
				return self::createNote($field_description,$field_id);
			break;
		case 'aveas':
			$mensajeAveas = "Dando cumplimiento a lo dispuesto en la Ley 1581 de 2012, \"Por el cual se dictan disposiciones generales para la protección de datos personales\" y de conformidad con lo señalado en el Decreto 1377 de 2013, con el diligenciamiento de este formulario manifiesto que he sido informado por InfometriKa de lo mencionado en el siguiente link
			<br><br>
			Adicionalmente enviar la finalidad de la recolección al correo <a target='_blank' href='info@infometrika.com'>info@infometrika.com</a>  con el fin de ingresarlas en el portal del DNP. Finalidad de la recolección es Cuando una dependencia del DNP requiera recolectar datos personales para crear una base de datos, debe identificar claramente el ¿Por qué? necesita esa información. Es necesario que la finalidad esté relacionada con las funciones atribuidas a la entidad y debe ser incluida en el formato de autorización";
			return self::createNote($mensajeAveas,$field_id,'alert alert-success');
		break;
		case 'text':
			if ($field_limit!="") {	$complement .= " maxlength='".$field_limit."' ";}
			if ($field_is_numeric=='t') { $complement .= " onkeypress='return JustNumber(event)' ";	}
			#echo $field_pattern;
			if ($field_pattern!="") {	$complement .= " pattern='".$field_pattern."' ";}
			if ($field_is_require=='t') { $complement .= " required ";	}
			if ($field_nested_condition!="") {	$complement .= " nested='".$field_nested_condition."' ";}

			$input =  self::createInput("text",$field_id,$field_id, $field_description,null,null,$complement);
			return self::getHtmlDivQuestion($input,$field_id, $field_description,null,null,true,'<br>');
		break;
		case 'textarea':
			if ($field_limit!="") {	$complement .= " maxlength='".$field_limit."' ";}
			if ($field_is_numeric=='t') { $complement .= " onkeypress='return JustNumber(event)' ";	}
			if ($field_is_require=='t') { $complement .= " required ";	}

			$input = self::createInput("textarea",$field_id,$field_id, $field_description,null,null,$complement);
			return self::getHtmlDivQuestion($input,$field_id, $field_description,null,null,true,'<br>');
		break;
		case 'select_one':

			$showOption = true;
			if ($field_nested_condition!="") {	$complement .= " nested='".$field_nested_condition."' "; $showOption = false;}

			//echo "->".$field_choicename." ".$field_choice_type_id; exit;
			$sql = self::getSqlChoice($field_choicename,$field_choice_type_id);
			if($sql == ''){
				return self::createNote(">No existe SQL par el campo: $field_choicename",NULL,"alert alert-success");
			}

			#Instanciamos un metodo abstracto para realizar consultas
			$db = new AbstractModel();
			$sqlE = $db->encr($sql,'Par3nC');

			if ($field_is_searchable=='t') { $complement .= " search = 'live' sql='".$sqlE."' "; $showOption = false;  }# $showOption = false;

			/*Envio una consulta SQL solo con 2 selectores, key y Value, para construir el array Obtengo un Array tipo Key->Value para construir el array para el select*/
			//echo "->".$sql; exit;
			$arrayOption = $db->getArrayKeyValue($sql);
			$field_objecttype = self::clearSpace($field_objecttype);
			if ($field_objecttype != ""){ $field_objecttype = $field_objecttype." select_one";}

			if ($field_is_require=='t') { $complement .= " required ";	}

			#creamos el objeto tipo selector
			$select = self::createSelect($field_objecttype,$field_id,$field_description,$field_appearence,$arrayOption,null,null,$complement,null,null,null,true,null,$showOption);
			return self::getHtmlDivQuestion($select,$field_id, $field_description,null,null,true,'<br>');
		break;

		case 'select_multiple':

			$showOption = true;
			if ($field_nested_condition!="") {	$complement .= " nested='".$field_nested_condition."' "; $showOption = true;}

			$sql = self::getSqlChoice($field_choicename,$field_choice_type_id);
			if($sql == ''){
				return self::createNote("No existe SQL par el campo: $field_choicename",NULL,"alert alert-success");
			}
			#Instanciamos un metodo abstracto para realizar consultas
			$db = new AbstractModel();
			$arrayOption = $db->getArrayKeyValue($sql);
			$field_objecttype = self::clearSpace($field_objecttype);
			if ($field_objecttype != ""){ $field_objecttype = $field_objecttype." select_multiple";}

			if ($field_is_require=='t') { $complement .= " required ";	}

			#creamos el objeto tipo selector
			$select = self::createSelect($field_objecttype,$field_id,$field_description,$field_appearence,$arrayOption,'','',$complement,'','','',false,null,$showOption);
			return self::getHtmlDivQuestion($select,$field_id, $field_description,null,null,true,'<br>');
		break;
		case 'file':
			$input = self::createInput("file",$field_id,$field_id, $field_description,null,null,$complement);
			return self::getHtmlDivQuestion($input,$field_id, $field_description,null,null,true,'<br>');
			// return self::objectFile($field_id);
		break;
		case 'money':

			if ($field_limit!="") {	$complement .= " maxlength='".$field_limit."' ";}
			#echo $field_pattern;
			if ($field_pattern!="") {	$complement .= " pattern='".$field_pattern."' ";}
			if ($field_is_require=='t') { $complement .= " required ";	}
			if ($field_nested_condition!="") {	$complement .= " nested='".$field_nested_condition."' ";}


			$input =  self::createInput("money",$field_id,$field_id, $field_description,null,null,$complement);
			return self::getHtmlDivQuestion($input,$field_id, $field_description,null,null,true,'<br>');
		break;
			case 'date':

			if ($field_limit!="") {	$complement .= " maxlength='".$field_limit."' ";}
			#echo $field_pattern;
			if ($field_pattern!="") {	$complement .= " pattern='".$field_pattern."' ";}
			if ($field_is_require=='t') { $complement .= " required ";	}
			if ($field_nested_condition!="") {	$complement .= " nested='".$field_nested_condition."' ";}
			$complement .= " class='required_form hasDatepicker' ";
			$input =  self::createInput("text",$field_id,$field_id, $field_description,null,null,$complement);
			return self::getHtmlDivQuestion($input,$field_id, $field_description,null,null,true,'<br>');
		break;
		case 'time':
			if ($field_limit!="") {	$complement .= " maxlength='".$field_limit."' ";}
			#echo $field_pattern;
			if ($field_pattern!="") {	$complement .= " pattern='".$field_pattern."' ";}
			if ($field_is_require=='t') { $complement .= " required ";	}
			if ($field_nested_condition!="") {	$complement .= " nested='".$field_nested_condition."' ";}
			$complement .= " class='required_form datetimepicker-default' ";
			$input =  self::createInput("text",$field_id,$field_id, $field_description,null,null,$complement);
			return self::getHtmlDivQuestion($input,$field_id, $field_description,null,null,true,'<br>');
		break;						
		default:
			return self::createNote("$tipoCampo< No existe constructor disponible para este tipo de campo : $tipoCampo",NULL,"alert alert-warning");
		break;
		}

	}

	/**
	*Devolvemos un objeto HMLT tipo NOTA
	*@author Cesar Buelvas
	*/
	function createNote($field_description,$field_id,$class ="", $complement=""){

		if($class != ""){
			$class = "class='".$class."'";
		}else if( !empty($this->class_note) ){
			$class = "class='".$this->class_note."'";
        }
        return "<div ".$class." ".$complement.">".$field_description."</div>";
	}

	/**
    * Construye objeto tipo select
    * @param $field_objecttype , tipo radio, o select , para el caso del select normal
    * @param $id propiedad
    * @param $value  valor que por defecto, seleccionar el objeto con este valor
    * @param $clase  propiedad class
    * @param $style  propiedad style
    * @param $complemento codigo adicional a ingresar al objeto
    * @param $sql sentencia sql a ejecutar o array() con los campos a seleccionar
    * @param $campoKey nombre o indice del campo a señalar con value en el objeto
    * @param $campoValue nombre o indice del campo a mostrar en el objeto
    * @param $firstNull true o false, se utiliza para saber si existe un campo vacio en la primera opcion
    * @param $complementOpt complemento para los option
    * @return html
    */
    function createSelect($field_objecttype, $id, $description, $field_appearence ="", $arrayOption ="" , $valueDefect = "", $class = "", $complement = false, $sql = false, $campoKey = false, $campoValue = false, $firstNull = true , $complementOpt = false, $showOption = true){

    	$fqt = self::valideFQT($field_objecttype);

    	if(is_array($fqt)){
    		$field_objecttype = $fqt [0];
    		$field_type = $fqt [1];
    	}else{
    		return $fqt;
    	}

    	#Si por parametros llega una consulta, se toma como prioridad
    	if ($sql != "" and $arrayOption == null and $campoKey != "" and $campoValue != ""){
          	$db = new AbstractModel();
    		$arrayOption = $db->getArrayKeyValue($sql,$campoKey,$campoValue);


    		#$arrayOption = $db->getArrayKeyValue($sql,$campoKey,$campoValue.",image");
    	}

    	/* $field_objecttype PERMITIDO
    	select_one : select , radio
    	select_multiple : select , cehck */

    	switch ($field_objecttype) {
    		case 'select':
    			$html = self::objectSelect($field_type,$arrayOption,$id,$valueDefect,$class,$complement,$firstNull,$complementOpt,$showOption);
    			break;
    		case 'radio':
    			$html = self::objectRadio($field_appearence,$arrayOption,$id,$valueDefect,$class,$complement,$firstNull,$complementOpt);

    			break;
    		case 'check':
				$html = self::objectCheck($field_appearence,$arrayOption,$id,$valueDefect,$class,$complement,$firstNull,$complementOpt);
    			break;
    		default:
    			$html = "<div class='alert alert-danger'>No existe un questiontype valido  : $field_objecttype </div>";
    			break;
    	}
    	return $html;
    }

	/**
	*Devolvemos un objeto HMLT tipo input
	*@param type o tipo de dato
	*@param id , el cual se usara para el nombre el id del objeto
	*@param description , en este caso funciona como label o etiqueta al a pregunta
	*@param value , si llegase a existir algun valor por defecto para el input
	*@param class, en el caso que se requiera una clase diferente a la default
	*@param complement, para complementar el codigo html
	*@author Cesar Buelvas
	*/
    function createInput($type, $id, $name, $description = "", $value = "", $class = "",$complement = ""){
	//$placeholder = $description;
	#Comprobamos la clase a usar
	if($class != ""){
		$class = "class='".$class."'";
	}else{
		$class = "class='".$this->class_input[$type]."'";
	}
	switch($type){
		case 'text':
			$input ="<input type='text' name='".$name."' id='".$id."' placeholder='".$placeholder."' value='".$value."' ".$class." ".$complement." />";
		break;			
		case 'textarea':
			$input ="<textarea ".$complement." rows='5' name='".$name."' id='".$id."' ".$class.">".$value."</textarea>";
		break;
		case 'file':
			$input ="<input type='".$type."' name='".$name."' id='".$id."' placeholder='".$placeholder."' value='".$value."' ".$class." ".$complement." />";
		break;
		case 'money':
			$input ="<script> $(function() {\$('#".$id."').maskMoney({prefix:'\$ ', allowNegative: true, thousands:'.', decimal:',', affixesStay: false});})</script>";
			$input .="<input type='".$type."' name='".$name."' id='".$id."' ".$complement." />";
		break;
		case 'date':
			$input ="<input type='text' name='".$name."' id='".$id."' placeholder='".$placeholder."' value='".$value."' ".$class." ".$complement." />";
		break;
		case 'time':
			$input ="<input type='text' name='".$name."' id='".$id."' placeholder='".$placeholder."' value='".$value."' ".$class." ".$complement." />";
		break;		
		default:
			$input ="<input type='".$type."' name='".$name."' id='".$id."' placeholder='".$placeholder."' value='".$value."' ".$class." ".$complement." />";
		break;
	}
    return $input;
    }
	# public function create_fieldset

    /**
    *Construimos un div para la preguna por HTML
    */
    function getHtmlDivQuestion($input,$id,$description="", $class="", $complement="",$clear = true,$between=''){

    	#Comprobamos la clase a usar
    	if($class != ""){
			$class = "class='".$class."'";
		}else{
			if(strpos($input,"textarea")){
				$class = "class='".$this->class_field_textarea_form;
				$complement .= "style='width: 100%;'";
			}else{
		   	  $class = "class='".$this->class_field_form;
		    }
		}

    	$html = "<div id='F".$id."' ".$class." ".$complement.">";
	    	$html .="<label for='".$id."'>".$description."</label>";
	    	$html .=$between;
	    	$html .=$input;
		$html .="</div>";
		if($clear == true)
		$html .= "<div class='clearfix'></div>";

  		return $html;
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

		/*
		*Creamos el objeto Selector
		*/
		function objectSelect($field_type,$arrayOption,$id,$valueDefect,$class,$complement,$firstNull,$complementOpt,$showOption=true){


			#Decidimos el estilo del selector
			if($field_type == "select_one"){
				$multiple = "";
				$name = $id;
			}else if ($field_type == "select_multiple"){
				$multiple = "multiple";
				$name = $id."[]";
			}else {
				return "<div class='alert alert-danger'>Parametros no aceptados para field_type: $field_type </div>";
			}

	    	#Comprobamos la clase a usar
	    	if($class != ""){
				# $class = "class=' selectpicker show-tick ".$class."'"; #Selector live
				$class = "class='".$class."'";
			}else{
				$class = " class = '".$this->class_select." ".$this->class_input["select"]."'";
	        }

	        #$complement .= 'data-live-search="true"'; $Selector Live
	        //$name = $id."[]";

			$select = "";
		    $select.="<select ".$multiple." name='".$name."' id='".$id."' ".$class." ".$complement." >";

			if( $firstNull )
	            $select.="<option value=''> -- Seleccione -- </option>";
	        	#$showOption=true;
		        if($showOption==true){

			        foreach ($arrayOption as $key => $value) {

			        	#Decidimos que tipo de select es , si es por tabla, o por la tabla choice
				    	$posicionCoincidencia = strrpos((string)$value, '|');

				    	$image = "";
				    	#si el valor es numerico, construimos una tabla
				    	if (is_numeric($posicionCoincidencia)){
				    		$auxValue = explode('|',$value);
				    		$value = $auxValue[0];
				    		$image = $auxValue[1];
				    	}
			        	#Seleccionamos la que esta por defecto
			        	#echo "key: ".$key." / valorDefecto :".$valueDefect. "<br>";

			        	if ($key == $valueDefect and $valueDefect != null) {
			        		$selected = "selected";
			        	}

			        	/*
			        	#compruebo si tiene una imagen
			        	if($image != ""){
			        		#Obtengo la imagen
			        		$select .= "<option style='background-image:url(/ikReport/survey/img/choices/".$image."); background-repeat: no-repeat; background-size: 80px 60px;' ".$complementOpt." value=".$key." ".$selected." ></option>";
			        	}else{
			        		#Obtengo el value
							$select .= "<option ".$complementOpt." value=".$key." ".$selected." >".$value."</option>";
			        	} */

			        	$select .= "<option ".$complementOpt." value=".$key." ".$selected." >".$value."</option>";
						$selected = "";
					}

				}
				$select.="</select>";

        	return $select;
		}


	function objectRadio($field_appearence,$arrayOption,$id,$valueDefect,$class,$complement,$firstNull,$complementOpt){
		    #echo $valueDefect; exit;

			#Comprobamos Si es por acceso interno u otro
			if(isset($_GET['id'])){$auxImage='';}else{$auxImage='../';}

			#Por el momento se clona el requerimiento
			$complementOpt = $complement;

			if($field_appearence==""){
				$field_appearence = "horizontal";
			}

			if($field_appearence=="horizontal"){
				$auxApp = "";
			}else{
				$auxApp = "<br>";
			}

	        $radio = "";
			$radio .= "<br>";
			#print_r($arrayOption); exit;
	        foreach ($arrayOption as $key => $value) {

				#Decidimos que tipo de select es , si es por tabla, o por la tabla choice
		    	$posicionCoincidencia = strrpos((string)$value, '|');

		    	$image = "";
		    	#si el valor es numerico, construimos una tabla
		    	if (is_numeric($posicionCoincidencia)){
		    		$auxValue = explode('|',$value);
		    		$value = $auxValue[0];
		    		$image = $auxValue[1];
		    	}

		    	#compruebo si tiene una imagen
	        	if($image != ""){
	        		$classImagen = " cc-selector ";
	        	}

        		 #Comprobamos la clase a usar
	        	$classFinal = "";
		    	if($class != ""){
					$classFinal = "class='".$class.$classImagen."'";
				}else{
					$classFinal = " class = '".$this->class_input["radio"].$classImagen."'";
		        }

	        	$radioValue = $id."_".$key."_".strtolower($value);
	        	$radio .="<label ".$classFinal." >";

	        	#compruebo si tiene una imagen
	        	if($image != ""){
	        		#Complemento la imagen
	        		$complementImagen = $complementOpt =' '.'imagen="'.$auxImage.'survey/img/choices/'.$image.'"';
	        		#Obtengo la imagen
	        		#$radio .= self::createInput('radio', $radioValue, $id,'',$key,'','style="visibility: hidden; }"');
	        		$radio .= self::createInput('radio', $radioValue, $id,'',$key,null,$complementImagen);
	        		$radio .= '<label class="images-cc '.$radioValue.'" for="'.$radioValue.'"></label>';
	        		#$radio .= '<img style = "max-height:100px;" src="'.$auxImage.'survey/img/choices/'.$image.'" >';

	        	}else{
	        		#Obtengo el value
	        		$radio .= self::createInput('radio', $radioValue, $id,'',$key,null,$complementOpt);
	        		$radio .= " ".$value;
	        	}

				$radio .="</label>";
				$radio .= $auxApp;
			}

			return $radio;
	}


		function objectCheck($field_appearence,$arrayOption,$id,$valueDefect,$class,$complement,$firstNull,$complementOpt){

			#Comprobamos Si es por acceso interno u otro
			if(isset($_GET['id'])){$auxImage='';}else{$auxImage='../';}

			#Por el momento se clona el requerimiento
			$complementOpt = $complement;


			if($field_appearence==""){
				$field_appearence = "horizontal";
			}

			if($field_appearence=="horizontal"){
				if ($class == "") {
					$class = "class='checkbox-inline'";
				}
			}elseif ($field_appearence=="vertical") {
				if ($class == "") {
					$class = "class='checkbox' style = 'margin-left:25px'";
				}
			}

	    	#Comprobamos la clase a usar
	    	if($class == ""){
				$class = " class = '".$this->class_input["checkbox"]."'";
	        }

	        #checked
	        $checkbox = "";
			$checkbox .= "<br>";
	        foreach ($arrayOption as $key => $value) {

	        	#Decidimos que tipo de select es , si es por tabla, o por la tabla choice
		    	$posicionCoincidencia = strrpos((string)$value, '|');

		    	$image = "";
		    	#si el valor es numerico, construimos una tabla
		    	if (is_numeric($posicionCoincidencia)){
		    		$auxValue = explode('|',$value);
		    		$value = $auxValue[0];
		    		$image = $auxValue[1];
		    	}

	        	$checkValue = $id."_".$key."_".strtolower($value);
	        	$checkbox .="<label ".$class." style='cursor:pointer;' >";

	        	$name = $id."[]";

       	       	#compruebo si tiene una imagen
	        	if($image != ""){
	        		#Obtengo la imagen
	        		$checkbox .= self::createInput('checkbox', $checkValue,$name,'',$key,null,$complementOpt);
	        		$checkbox .= '<img style = "max-height:100px;"  src="'.$auxImage.'survey/img/choices/'.$image.'" >';
	        	}else{
	        		#Obtengo el value
	        		$checkbox .= self::createInput('checkbox', $checkValue,$name,'',$key,null,$complementOpt);
	        		$checkbox .= " ".$value;
	        	}
				$checkbox .="</label>";
			}

			return $checkbox;
	}

  /*
  * Creación objeto File
  */

  function objectFile ($fieldName){
    return '<input type="file" name="'.$fieldName.'" id="'.$fieldName.'">';
  }

	/**
	*Para la libreria, manejo de string
	*/
	function clearSpace($string){
		$string = str_replace(' ', '', $string);
		return $string;
	}

	function valideFQT($field_objecttype){
		#valido que no llege vacio
    	if($field_objecttype == ""){
    		$field_objecttype = 'select select_one';
    	}

    	#se separa en un array y se valida que esten todas las partes
    	$AuxFQT = explode(" ", $field_objecttype);
    	if($AuxFQT[1]==""){$AuxFQT[1] = "select_one";}

    	#se valida que llegen solo dos partes del codigo
    	if (count($AuxFQT) > 2 ){
    		return "<div class='alert alert-danger'>Parametros no aceptados para field_objecttype </div>";
    	}

    	return $AuxFQT;
	}
}

?>
