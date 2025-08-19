function getHtmlDivQuestion(input,id,description="", _class="", complement="",clear = true){

      //#Comprobamos la clase a usar
      if(_class != ""){
      _class = "class='"+_class+"'";
      }else{
        _class = "class='"+"col col-4"+"'";
          }

        html = "<section class='col col-6' "+complement+" >";
          html =	html+ "<label class='label' for='"+id+"'>"+description+"</label>";
        //  html =	html+ between;
      html =	html+ "<label class='input'>"+input+"  </label>";
      html =	html+ "</section>";
      //  if(clear == true)
      //    html = 	html+ "<div class='clearfix'></div>";

      return html;
    }


//devuelve el texto del input
function createInput(type, id, name, description = "", value = " ", _class = "", complement = ""){


  //#Comprobamos la clase a usar
  if( _class != ""){

    _class = "class='"+_class+"'";
  }else{
    _class = "class='"+class_input[type]+"'";
  }
  switch(type){
    case 'textarea':
		
		  
		  input ="<textarea "+complement+" rows='5' name='"+name+"' id='"+id+"' "+"></textarea>";
		
      break;
    case 'file':
        input ="<input type='"+type+"' name='"+name+"' id='"+id+"' "+complement+" />";
        break;
    case 'money':
        input ="<script> $(function() {$('#"+id+"').maskMoney({prefix:'$ ', allowNegative: true, thousands:'.', decimal:',', affixesStay: false});})</script>";
        input +="<input type='"+type+"' name='"+name+"' id='"+id+"' "+complement+" />";
        break;
    case 'date':
		_class = "class='hasDatepicker required_form'";
		input ="<i class='icon-append fa fa-calendar'></i>";
		input +="<input type='text' name='"+name+"' id='"+id+"' "+complement+" />\n";
		input +="<script> $('#"+id+"').datepicker({\n";
		input +="	dateFormat : 'dd-mm-yy',\n";
		input +="	onSelect : function(selectedDate) {\n";
		input +="	$('#date').datepicker('option', 'maxDate', selectedDate);\n";
		input +="	}\n";
		input +="});</script>";
	break;
	case 'time':
		_class = "class='required_form'";
		input ="<i class='icon-append fa fa fa-clock-o'></i>";
		input +="<input type='text' name='"+name+"' id='"+id+"' "+complement+" />\n";
		input +="<script> $('#"+id+"').datetimepicker({";
		input +="  format: 'LT'";
		input +="});</script>";
	break;					
    default:

		   input ="<input type='"+type+"' name='"+name+"' id='"+id+"' "+complement+"  />";

        break;
  }
  return input;
}


		/*
		*Creamos el objeto Selector
		*/

  function objectSelect(field_type,arrayOption,id,valueDefect, _class,complement,firstNull,complementOpt,showOption=true){


			//#Decidimos el estilo del selector aqui abajo habia un select_one y lo cambie por select
			if(field_type == "select"){
				multiple = "";
        // console.log("id"+ id);
				name = id;
			}else if (field_type == "select_multiple"){
				multiple = "multiple";
				name = id+"[]";
			}else {
				return "<div class='alert alert-danger'>Parametros no aceptados para field_type: field_type </div>";
			}

	    //	#Comprobamos la clase a usar
	    	if(_class != ""){
				//# $class = "class=' selectpicker show-tick ".$class."'"; #Selector live
				    _class = "class='"+_class+"'";
			   }else{
				    _class = " class = form-control  ";
	       }

	        //#$complement .= 'data-live-search="true"'; $Selector Live
	        //$name = $id."[]";

			var select = "";
		  select= select+"<select "+multiple+" name='"+name+"' id='"+id+"' "+_class+" "+complement+" >";

			if( firstNull ){select=select+"<option value=''> -- Seleccione -- </option>";}

	        	var showOption=true;
		        if(showOption==true){

			        //foreach (arrayOption as key => $value) {
              for (var propiedad in arrayOption) {
                if (arrayOption.hasOwnProperty(propiedad)) {
                  select += "<option value='"+propiedad+"' >"+arrayOption[propiedad]+"</option>";
  						    selected = "";
                  // console.log("En la propiedad '" + propiedad + "' hay este valor: " + arrayOption[propiedad]);
                }


            //  forEach (item in arrayOption ) {

			        //	#Decidimos que tipo de select es , si es por tabla, o por la tabla choice
				    	//$posicionCoincidencia = strrpos((string)$value, '|');

				    	//$image = "";
				    	//#si el valor es numerico, construimos una tabla
				    	//if (is_numeric($posicionCoincidencia)){
				    		//$auxValue = explode('|',$value);
				    		//$value = $auxValue[0];
				    		//$image = $auxValue[1];
				    	//}
			        	//#Seleccionamos la que esta por defecto
			        	//#echo "key: ".$key." / valorDefecto :".$valueDefect. "<br>";

			        	//if ($key == $valueDefect and $valueDefect != null) {
			        	//	selected = "selected";
			        	//}

			        	/*
			        	#compruebo si tiene una imagen
			        	if($image != ""){
			        		#Obtengo la imagen
			        		$select .= "<option style='background-image:url(/ikReport/survey/img/choices/".$image."); background-repeat: no-repeat; background-size: 80px 60px;' ".$complementOpt." value=".$key." ".$selected." ></option>";
			        	}else{
			        		#Obtengo el value
							$select .= "<option ".$complementOpt." value=".$key." ".$selected." >".$value."</option>";
			        	} */

			        	//select += "<option "+complementOpt+" value=''"+" "+" >"+item+"</option>";
						//selected = "";
					}

				}
				select+="</select>";

        return select;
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
function createSelect(field_objecttype, id, description, field_appearence ="", arrayOption ="" , valueDefect = "", _class = "", complement = false, sql = false, campoKey = false, campoValue = false, firstNull = true , complementOpt = false, showOption = true){

    	//$fqt = self::valideFQT($field_objecttype);
      //
    	// if(is_array($fqt)){
    	// 	$field_objecttype = $fqt [0];
    	// 	$field_type = $fqt [1];
    	// }else{
    	// 	return $fqt;
    	// }
      field_objecttype="select";
    	//#Si por parametros llega una consulta, se toma como prioridad
    		/*if ($sql != "" and $arrayOption == null and $campoKey != "" and $campoValue != ""){
          	$db = new AbstractModel();
    		$arrayOption = $db->getArrayKeyValue($sql,$campoKey,$campoValue);


    		#$arrayOption = $db->getArrayKeyValue($sql,$campoKey,$campoValue.",image");
    	}

     $field_objecttype PERMITIDO
    	select_one : select , radio
    	select_multiple : select , cehck */
      // console.log("dasdsa: "+field_objecttype);
    	switch (field_objecttype) {
    		case 'select':
    			html = objectSelect(field_objecttype,arrayOption,id,valueDefect,_class,complement,firstNull,complementOpt,showOption);
    			break;
    		case 'radio':
    			html = objectRadio($field_appearence,$arrayOption,$id,$valueDefect,$class,$complement,$firstNull,$complementOpt);

    			break;
    		case 'check':
				html = objectCheck($field_appearence,$arrayOption,$id,$valueDefect,$class,$complement,$firstNull,$complementOpt);
    			break;
    		default:
    			html = "<div class='alert alert-danger'>No existe un questiontype valido  : $field_objecttype </div>";
    			break;
    	}
    	return html;
    }

function createNote(field_description,field_id,_class){

	if(_class != ""){
		_class = " class='"+_class+"'";
	}
	return "<div "+_class+" "+complement+">"+field_description+"</div>";
}


//devuelve la respuesta de getHtmlDivQuestion
function getHtmlQuestion(pregunta){
  var field_description = pregunta["FIELD_DESCRIPTION"];
  var field_id = pregunta["FIELD_ID"];
  var field_choicename = pregunta["FIELD_CHOICENAME"];
  var field_objecttype= pregunta["FIELD_OBJECTTYPE"];
  var field_menu =pregunta["FIELD_MENU"];
  var field_plot =pregunta["TYPE_PLOT"];
  var field_appearence=pregunta["FIELD_APPEARENCE"];
  var field_nested_condition=pregunta["FIELD_NESTED_CONDITION"];
  var field_condition_view=pregunta["FIELD_CONDITION_VIEW"];
  var field_is_require=pregunta["IS_REQUIRED"];
  var field_is_numeric=pregunta["IS_NUMERIC"];
  var field_limit=pregunta["FIELD_LIMIT"];
  var field_pattern=pregunta["FIELD_PATTERN"];
  var field_pattern=pregunta["FIELD_CHOICEFILTER"];
  var field_choice_type_id=pregunta["CHOICE_TYPE_ID"];
  var field_is_searchable=pregunta["IS_SEARCHABLE"];
  var options =pregunta["OPTIONS"];

  if (pregunta["COD_FIELD_TYPE"] == "") {
    return "El tipo de campo no es valido: "+field_id;
  }

  var tipoCampo = pregunta["COD_FIELD_TYPE"];

   //console.log("tipoCampo: "+tipoCampo);
    complement = "";
    clase ="";
    switch (tipoCampo) {
    case 'note':
        return createNote(field_description,field_id);
	break;

    case 'textfield':
	case 'text':
	if (field_limit!="") {	complement = complement +" maxlength='"+field_limit+"' ";}
	if (field_is_numeric=='t') { complement = complement +" onkeypress='return JustNumber(event)' ";	}
	//#echo field_pattern;
	if (field_pattern!="") {	complement = complement +" pattern='"+field_pattern+"' ";}
	if (field_is_require=='t') { complement = complement +"  class='required_form' required ";	}
	input = createInput("text",field_id,field_id, field_description,null,null,complement);
	return getHtmlDivQuestion(input,field_id, field_description,null,null,true);
	break;
	case 'date':
		if (field_limit!="") {	complement = complement +" maxlength='"+field_limit+"' ";}
		if (field_is_numeric=='t') { complement = complement +" onkeypress='return JustNumber(event)' ";	}
		//#echo field_pattern;
		if (field_pattern!="") {	complement = complement +" pattern='"+field_pattern+"' ";}
		if (field_is_require=='t') { complement = complement +"  class='required_form' required ";	}
		input = createInput("date",field_id,field_id, field_description,null,null,complement);
		return getHtmlDivQuestion(input,field_id, field_description,null,null,true);
	break;	
	case 'time':
		if (field_limit!="") {	complement = complement +" maxlength='"+field_limit+"' ";}
		if (field_is_numeric=='t') { complement = complement +" onkeypress='return JustNumber(event)' ";	}
		//#echo field_pattern;
		if (field_pattern!="") {	complement = complement +" pattern='"+field_pattern+"' ";}
		if (field_is_require=='t') { complement = complement +"  class='required_form' required ";	}
		input = createInput("time",field_id,field_id, field_description,null,null,complement);
		return getHtmlDivQuestion(input,field_id, field_description,null,null,true);
	break;	
    case 'textarea':

		if (field_limit!="") {	complement = 	complement + " maxlength='"+field_limit+"' ";}
		if (field_is_numeric=='t') { complement = complement + " onkeypress='return JustNumber(event)' ";	}
		if (field_is_require=='t') { complement = complement + " class='required_form' required";	}
		complement = complement + " style='width: 100%;' ";
		input = createInput("textarea",field_id,field_id, field_description,null,null,complement);
		return getHtmlDivQuestion(input,field_id, field_description,null,null,true);
	break;

    case 'select_one':

		//var showOption = true;
		if (field_nested_condition!="") {	complement = complement + " nested='"+field_nested_condition+"' "; showOption = false;}

		//echo "->".$field_choicename." ".$field_choice_type_id; exit;
		//var sql = getSqlChoice(field_choicename,field_choice_type_id);
		if(options == ''){
			//createNote("No existe SQL para el campo: field_choicename",NULL,"alert alert-success");
		}

		//#Instanciamos un metodo abstracto para realizar consultas
		//db = new AbstractModel();
		//  $sqlE = $db->encr($sql,'Par3nC');

		//if (field_is_searchable=='t') { complement = complement + " search = 'live' sql='"+ sqlE+ "' "; showOption = false;  }

		/*Envio una consulta SQL solo con 2 selectores, key y Value, para construir el array Obtengo un Array tipo Key->Value para construir el array para el select*/
		//echo "->".$sql; exit;
		//arrayOption = db->getArrayKeyValue(sql);
		var arrayOption = options;
		field_objecttype = field_objecttype.replace(' ','');
		if (field_objecttype != ""){ field_objecttype = field_objecttype+" select_one";}

		if (field_is_require=='t') {
			complement = complement + " required";
			clase='form-control required_form';
		}

		//#creamos el objeto tipo selector
		select = createSelect(field_objecttype,field_id,field_description,field_appearence,arrayOption,null,clase,complement,null,null,null,true,null,true);
		return getHtmlDivQuestion(select,field_id, field_description,null,null,true);
	break;

    case 'select_multiple':

		showOption = true;
		if (field_nested_condition!="") {	complement = 	complement+ " nested='"+field_nested_condition+"' "; showOption = true;}

		//sql = getSqlChoice(field_choicename,field_choice_type_id);
		if(options == ''){
			return createNote("No existe SQL par el campo: $field_choicename",0,"alert alert-success");
		}
		//#Instanciamos un metodo abstracto para realizar consultas
		//$db = new AbstractModel();
		arrayOption = options; //$db->getArrayKeyValue($sql);
		field_objecttype = field_objecttype.replace(" ",'');// clearSpace(field_objecttype);
		if (field_objecttype != ""){ field_objecttype = field_objecttype+" select_multiple";}

		if (field_is_require=='t') {
			complement =  complement + " class='form-control required_form' required";
			clase='form-control required_form';
		}

		//#creamos el objeto tipo selector
		select =createSelect(field_objecttype,field_id,field_description,field_appearence,arrayOption,'',clase,complement,'','','',false,null,showOption);
		return getHtmlDivQuestion(select,field_id, field_description,null,null,true);
	break;
    case 'file':
		input = createInput("file",field_id,field_id, field_description,null,null,complement);
		return getHtmlDivQuestion(input,field_id, field_description,null,null,true);
		// return self::objectFile($field_id);
	break;

    case 'money':

	if (field_limit!="") {	complement = complement +" maxlength='"+field_limit+"' ";}
        //#echo field_pattern;
	if (field_pattern!="") {	complement = complement +" pattern='"+field_pattern+"' ";}
	if (field_is_require=='t') { complement = complement +" class='required_form' required";	}

	input = createInput("money",field_id,field_id, field_description,null,null,complement);
	return getHtmlDivQuestion(input,field_id, field_description,null,null,true);
	break;

    default:
	return createNote("No existe constructor disponible para este tipo de campo",0,"alert alert-warning");
	break;
    }
}



function borrar(){
  var div = document.getElementById('divFact');
  while (div.firstChild) {
      div.removeChild(div.firstChild);
  }
}

function pintar(jsonData2){

  $.each(jsonData2, function(i,item){


      //console.log(getHtmlQuestion(item));
      // console.log(i+" - "+jsonData2[i].FIELD_ID);
      //console.log("preguntaArr: " +preguntaArr);
      //preguntasArray.push(jsonData2[i]);

      $("#divFact").append(getHtmlQuestion(item));
      //console.log("lo pinto");

  })
}

function repintar(pila){
  for (const prop in pila) {
    // console.log( "llenar: "+prop + "=" + pila[prop]);

    if(document.getElementById(prop)){
      document.getElementById(prop).value = pila[prop];
    }

  }


}

function construirFormulario(selectValue, pila) {


  $.ajax({
      type: "POST",
      url: '../survey/index.php?mod=survey&controlador=Survey&accion=viewjson&id='+selectValue,

      success: function(response)
      {
          borrar();
          var jsonData = "<br><h1>"+(response['nombreEncuesta']) +" </h1><br>";

          var jsonData2 = (response['preguntas']) ;
          //console.log("jsonData2: " + jsonData2);

          $("#divFact").append( jsonData );

          if (response['idFormulario']!=0){
            pintar(jsonData2);
            repintar(pila);

            // console.log("preguntasArray:>" +response['depeCodiAsigna']);
			
		//	$("#tdoc").val(response['sgdTprCodigo']);
		//	$("#coddepe").val(response['depeCodiAsigna']);
          }



     }
 });
 //console.log("termino Ajax");
  switch (selectValue) {
    case "0":
      $("#divFact").hide();
      break;
    default:
      $("#divFact").show();
      break;
    }

}
