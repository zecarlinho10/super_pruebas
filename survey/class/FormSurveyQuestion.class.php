<?php  /**
*
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/

include "model/Choice.model.php";
include "Form.class.php";

class FormSurveyQuestion extends Form
{

	function __construct()
	{
		#Seteamos los estilos de boostrap
		self::setStyle();
	}

	function getForm($idProyecto= "",$idPregunta = ""){


		#Inicializo el formulario con la opcion guardar
		$accion = 'save';
        require_once "model/Choice.model.php";
    	//Creamos una instancia de nuestro "modelo"
    	$choice = new Choice();
        require_once "model/Fields.model.php";
		//Creamos una instancia de nuestro "modelo"
		$fields = new Fields();

		#Opciones si el formulario que llega es para editar
	    if ($idPregunta != 0 ){

  			#$campos = ["idpk","field_id","field_description","field_type","field_objecttype","field_choicename","field_appearence","field_view_web","field_order","field_menu","type_plot"];

            $where = ["idpk"=>(int)$idPregunta];
            //Le pedimos al modelo todas las encuestas que cumplan los criterios
            #$datos = $fields->getAll($campos,$where);
            $datos = $fields->getAll(null,$where);
            $datos = $datos[0];

            #Obtenemos el valor que se debe colocar en el selector personalizado
            $new_field_type = $fields->getNewFieldType($datos['field_type'],$datos['field_objecttype']);


            #Modifico el formularioopcion editar
            $accion = 'update';

        }else{

        	#Obtener el orden mayor
        	$newOrder = $fields->getNewOrden($idProyecto);
        	$datos['field_order'] = $newOrder + 1;

        	#Colocamos como default, que el campo sea requerido
        	$datos['is_required'] = 't';
        }

        #echo "newFileType: ".$new_field_type;
        ##$choice->tprint($datos); exit;

		#construimos el HTML y coloco el encabezado
		$html = '';
		$html .= '<form id = "formQuestion" action="index.php?mod=Survey&controlador=FieldSurvey&accion='.$accion.'" method="post" >';

		#CONSTRUYO UN NUEVO CAMPO
		$value = (isset($datos['field_id'])) ? $datos['field_id'] : '';
		$field = self::createInput("text", "field_id", "field_id", "P1, note_1 ....",$value);
		$html .= self::getHtmlDivQuestion($field,"field_id","Id del campo *");

		#CONSTRUYO UN NUEVO CAMPO
		$value = (isset($datos['field_description'])) ? $datos['field_description'] : '';
		$field = self::createInput("text", "field_description", "field_description", "Descripci&oacute;n del campo",$value);
		$html .= self::getHtmlDivQuestion($field,"field_description","Descripci&oacute;n del campo *");

		#CONSTRUYO UN NUEVO CAMPO que pregunta por el tipo de datos
		$html .= "<hr>";
		$value = (isset($new_field_type)) ? $new_field_type : '';
		$arrayOption = ["note"=>"Nota",/*"aveas"=>"Nota Proteccion de datos",*/"fieldtext"=>"Campo de texto","textarea"=>"Area de texto","select_one"=>"Lista Desplegable","select_multiple"=>"Lista Desplegable Multiple","radio"=>"Lista de Botones Radio","check"=>"Lista Chequeo","file" =>"Archivo"];
		$field = self::createSelect("select ", "field_type", null, null ,$arrayOption,$value,null,null,null,null,null,true);
		$html .= self::getHtmlDivQuestion($field,"field_type","Tipo de campo *","form-group col-lg-9",null,false);

		#Limiete de caracteres que se obtendran // form-control relevante
		$checked = ($datos['is_required']=='t') ? 'checked' : '';
		$field = self::createInput("checkbox", "is_required", "is_required",null,true,'form-control relevante',$checked);
		$html .= self::getHtmlDivQuestion($field,"is_required","Es requerido : ","form-group col-lg-3",'style="margin-top: 22px;"');


		#CONSTRUYO UN NUEVO CAMPO que lista que tipo de datos en caso que seleccionen un selector
		$style = ($idPregunta == 0 or $datos['field_choicename']=="") ? 'display:none' : '';
		#div_field_choicename
		$html .='<div id = "div_field_choicename" style="'.$style.'">';
		$valueDefect_fcn = (isset($datos['field_choicename'])) ? $datos['field_choicename'] : '';
		$valueDefect_fcn = strtolower($valueDefect_fcn); # Se convierte en minusculas para ser consultado y setear el valor default
		#echo "-->".$valueDefect_fcn; exit;
		if($valueDefect_fcn==""){$disabled="disabled";}else{$disabled="";}
		$field = '<select id = "select_lista" name = "field_choicename" class="form-control" '.$disabled.' >';

		$field .=   '<option value="">-- Seleccione --</option>';

		$field .= '<optgroup label="Listas Predefinidas">';

					  #Obtengo todos los datos generico del listado choice
					  $arrayChoice = $choice->getChoice($idProyecto);
					  #$choice->tprint($arrayChoice); exit;

					  if ($arrayChoice == NULL){
		$field .=   '<option value="table::myvalue" disabled >No existen datos</option>';
					  }else{
						foreach ($arrayChoice as $key => $value) {
			        	#Seleccionamos la que esta por defecto
			        	if (strtolower($key) == $valueDefect_fcn and $valueDefect_fcn != null) {	$selected = "selected";	}
				$field .= "<option value=".$key." ".$selected." >".$value."</option>";
						$selected = "";}
					 }
		$field .=  '</optgroup>
					  <optgroup label="Tablas en el sistema">';

					 #Obtengo todos los datos generico del listado choice
					  $arrayChoiceTable = $choice->getChoiceTable();

					  #echo "--->".$valueDefect_fcn; exit;
					  if ($arrayChoiceTable == NULL){
		$field .=   '<option value="myvalue" disabled >No existen datos</option>';
					  }else{
						foreach ($arrayChoiceTable as $key => $value) {
			        	#Seleccionamos la que esta por defecto
			        	if ($key == $valueDefect_fcn and $valueDefect_fcn != null) {	$selected = "selected";	}
				$field .= "<option value=table::".$key." ".$selected." >".$value."</option>";
						$selected = "";}
					 }
		$field .=  '</optgroup>

					</select>';
		$html .= self::getHtmlDivQuestion($field,"field_choicename","Que desea listar *","form-group col-lg-8",null,false);

		#Configuracion Choice
		$field = '<a id = "config_choice" class="form-control btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i></a>';
		//$field = self::createInput("button", "config_choice", "config_choice",null,'CF','form-control btn btn-primary');
		$html .= self::getHtmlDivQuestion($field,"config_choice","","form-group col-lg-1",'style="margin-top: 22px;"',false);

		#Limiete de caracteres que se obtendran // form-control relevante
		$checked = ($datos['is_searchable']=='t') ? 'checked' : '';
		$field = self::createInput("checkbox", "is_searchable", "is_searchable",null,true,'form-control relevante',$checked);
		$html .= self::getHtmlDivQuestion($field,"is_searchable","Copiar : ","form-group col-lg-3",'style="margin-top: 22px;"',true);


		#CONSTRUYO UN NUEVO CAMPO
		$value = (isset($datos['field_nested_condition'])) ? $datos['field_nested_condition'] : '';
		$field = self::createInput("text", "field_nested_condition", "field_nested_condition", "Condicion anidada",$value);
		$html .= self::getHtmlDivQuestion($field,"field_nested_condition","Condicion anidada");

		# OPCIONAL PARA LOS SELECTORES CONSTRUYO UN NUEVO CAMPO
		if ($datos['field_appearence'] == ''){$disabled = "disabled";}else{$disabled = "";}
		if ($datos['field_appearence'] == 'vertical'){
		$check['vertical'] = 'checked';	$check['horizontal'] = '';	}else{ $check['horizontal'] = 'checked'; $check['vertical'] = ''; }
		if ($datos['field_appearence'] == 'vertical'){
		$active['vertical'] = 'active';	$active['horizontal'] = '';	}else{ $active['horizontal'] = 'active'; $active['vertical'] = ''; }

		# OPCIONAL PARA LOS SELECTORES CONSTRUYO UN NUEVO CAMPO que lista que tipo de datos en caso que seleccionen un selector
		$style = ($new_field_type == 'radio' or $new_field_type == 'check') ? '' : 'display:none';

		$html .= 	'<div id ="div_field_appearence" class="btn-group" data-toggle="buttons" style="'.$style.'">
					  <label class="btn btn-primary  '.$active['horizontal'].'" id="btn_horizontal" '.$disabled.' >
					    <input type="radio" value="horizontal" name="field_appearence" '.$check['horizontal'].' > Horizontal
					  </label>
					  <label  id="btn_vertical" class="btn btn-primary  '.$active['vertical'].'" '.$disabled.' >
					    <input type="radio" value="vertical" name="field_appearence" '.$check['vertical'].'  > Vertical
					  </label>
					</div>';
		$html .= "<hr>";

		#div_field_choicename
		$html .='</div>';

		#$style = 'display:none';
		$style = ($new_field_type == 'fieldtext' or $new_field_type == 'textarea') ? '' : 'display:none';
		$html .='<div id="div_input_area" style="'.$style.'">';

			#Limite de caracteres que se obtendran
			$value = (isset($datos['field_limit'])) ? $datos['field_limit'] : '20';
			$field = self::createInput("text", "field_limit", "field_limit","",$value,null,'maxlength="3" onkeypress="return JustNumber(event)"');
			$html .= self::getHtmlDivQuestion($field,"field_limit","L&iacute;mite de caracteres","form-group col-lg-4",null,false);

			#Limite de caracteres que se obtendran
			$checked = ($datos['is_numeric']=='t') ? 'checked' : '';
			$field = self::createInput("checkbox", "is_numeric", "is_numeric",null,true,'form-control relevante',$checked);
			$html .= self::getHtmlDivQuestion($field,"is_numeric","Es num&eacute;rico : ","form-group col-lg-3");

			#patron de validacion
			$value = (isset($datos['field_pattern'])) ? $datos['field_pattern'] : '';
			$field = self::createInput("text", "field_pattern", "field_pattern","",$value,null,'');
			$html .= self::getHtmlDivQuestion($field,"field_pattern","Patron de validacion","form-group col-lg-7",null,false);

			$html .= "<hr>";

		$html .='</div>';

		#CONSTRUYO UN NUEVO CAMPO
		$value = ($datos['field_view_web']>=0) ? $datos['field_view_web'] : '2';
		$arrayOption = ["1"=>"Activo", "0"=>"Inactivo"];
		$field = self::createSelect("select ", "field_view_web", "Se puede ver desde la web", null ,$arrayOption,$value,null,null,null,null,null,false);
		$html .= self::getHtmlDivQuestion($field,"field_view_web","Se puede ver desde la web","form-group col-lg-6",null,false);

		#CONSTRUYO UN NUEVO CAMPO
		$value = (isset($datos['field_order'])) ? $datos['field_order'] : '0';
		$field = self::createInput("text", "field_order", "field_order", "Orden",$value,null,'onkeypress="return JustNumber(event)"');
		$html .= self::getHtmlDivQuestion($field,"field_order","Orden en el formulario","form-group col-lg-6");


		#CONSTRUYO UN NUEVO CAMPO
		#$value = (isset($datos['field_condition_view'])) ? $datos['field_condition_view'] : '';
		#$field = self::createInput("text", "field_condition_view", "field_condition_view", "Condicion Vista",$value);
		#$html .= self::getHtmlDivQuestion($field,"field_condition_view","Condicion Vista");


		#CONSTRUYO UN NUEVO CAMPO MENU
		$value = (isset($datos['field_menu'])) ? $datos['field_menu'] : '';
		$field = self::createInput("text", "field_menu", "field_menu", "Nombre Menu",$value);
		$html .= self::getHtmlDivQuestion($field,"field_menu","Si desea ver esta pregunta en el men&uacute;, coloque un nombre ");

        #CONSTRUYO UN NUEVO CAMPO TIPO PLOT
        $value = (isset($datos['type_plot'])) ? strtolower($datos['type_plot']) : 'horizontalBar';
        $arrayOption = ["pie"=>"Pie","horizontalBar"=>"Barra Horizontal","bar"=>"Barra (bar)","mapa"=>"Geoposicionamiento",                     "timeLine"=>"Linea de Tiempo"];
        $field = self::createSelect("select ", "type_plot", null, null ,$arrayOption,$value,null,null,null,null,null,true);
		$html .= self::getHtmlDivQuestion($field,"type_plot","Tipo de trama");


		#CONSTRUYO UN NUEVO CAMPO Ocultos
		$html .= self::createInput("hidden", "project_id", "project_id", null, $idProyecto);


		#Opciones si el formulario que llega es para editar
	    if ($idPregunta != 0 ){
	    	$value = (isset($datos['idpk'])) ? $datos['idpk'] : '';
			$html .= self::createInput("hidden", "idpk", "idpk", null, $value);
			$value = (isset($datos['field_id'])) ? $datos['field_id'] : '';
			$html .= self::createInput("hidden", "field_id_pk", "field_id_pk", null, $value);
        }


		#Construyo Botones
		if ($idPregunta != 0 ){
			$field = self::createInput("submit","btn-editar","btn-editar",null, "Actualizar", "btn btn-primary");
			$html .= self::getHtmlDivQuestion($field,"btn-editar");
		}else{
			$field = self::createInput("submit","btn-guardar","btn-guardar",null, "Guardar", "btn btn-primary");
			$html .= self::getHtmlDivQuestion($field,"btn-guardar");
		}

		$html .= "</form>";

		return $html;
	}


}
?>
