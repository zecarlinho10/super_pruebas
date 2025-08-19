<?php  /**
*
*@author Cesar Buelvas Torres
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/
include "Form.class.php";
include "model/Fields.model.php";
class FormSurvey extends Form
{

	function __construct()
	{
		#Seteamos los estilos de boostrap
		self::setStyle();
	}

	function getForm($id = ""){

		#Inicializo el formulario con la opcion guardar
		$accion = 'save';
		#Opciones si el formulario que llega es para editar
	    if ($id != 0 ){
	    	#Obtenemos si este formulario posee una pregunta no permitimos la edicion del campo id
	    	$fields = new Fields();
	    	$where = ["project_id"=>$id];
	    	$count = $fields->rowCount($where);
	    	if($count>0){$id_disabled='disabled';}else{$id_disabled='';}

	    	//Creamos una instancia de nuestro "modelo"
        	$survey = new Survey();

	    	$campos = ["id","name_dev","name_show","description","name",'style','samples','style_color','proceso','etapa','depe_codi_asigna'];
            $where = ["id"=>$id ];

            //Le pedimos al modelo todas las encuestas que cumplan los criterios
            $datos = $survey->getAll($campos,$where);
            $datos = $datos[0];

            #Modifico el formularioopcion editar
            $accion = 'update';

        }

		#construimos el HTML y coloco el encabezado
		$html = '';
		$html .= '<form action="index.php?mod=Survey&controlador=Survey&accion='.$accion.'" method="post" >';

		#Construyo Campo
		$value = (isset($datos['name_dev'])) ? $datos['name_dev'] : '';
		$field = self::createInput("text", "name_dev", "name_dev", "Nombre unico para el sistema",$value,null,'required'." ".$id_disabled);
		$html .= self::getHtmlDivQuestion($field,"name_dev","Identificador *");

		#Construyo Campo
		$value = (isset($datos['name'])) ? $datos['name'] : '';
		$field = self::createInput("text", "name", "name", "Nombre",$value);
		$html .= self::getHtmlDivQuestion($field,"name","Nombre");


		#Construyo Campo
		$value = (isset($datos['description'])) ? $datos['description'] : '';
		$field = self::createInput("text", "description", "description", "Descripcion",$value);
        $html .= self::getHtmlDivQuestion($field,"description","Descripcion");


    //     #Construyo Campo
		// $value = (isset($datos['style_color'])) ? $datos['style_color'] : '168cfb';
		// $field = self::createInput("text", "style_color", "style_color", "Estilo Color en Hexadecimal",$value,'pick-a-color form-control');
		// $html .= self::getHtmlDivQuestion($field,"style_color","Estilo Color en Hexadecimal");

        #Construyo Campo
        $value = ($datos['activo']>=0) ? $datos['activo'] : '2';
        $arrayOption = ["1"=>"Activo", "0"=>"Inactivo"];
        $field = self::createSelect("select ", "activo", "Estado", null ,$arrayOption,$value,null,null,null,null,null,false);
        $html .= self::getHtmlDivQuestion($field,"activo","Estado : ");

				#Construyo Campo
				$value = ($datos['proceso']>=0) ? $datos['proceso'] : '';
				$arrayOption = ["1"=>"aun esta", "0"=>"sin funcionar1"];
#				$field = self::createSelect("select ", "proceso", "sin funcionar", null ,$arrayOption,$value,null,null,null,null,null,false);
                $sqlTmp="select * from sgd_prc_proceso";
                $field = self::createSelect("select","proceso",null,null,null,$value,null,null,$sqlTmp,'sgd_prc_codigo','sgd_prc_codigo');
				$html .= self::getHtmlDivQuestion($field,"proceso","Proceso : ");

				#Construyo Campo
				$value = ($datos['etapa']>=0) ? $datos['etapa'] : '';
				$arrayOption = ["1"=>"Radicacion", "2"=>"Informacion General", "3"=>"Expediente"];
				$field = self::createSelect("select ", "etapa", "Radicacion", null ,$arrayOption,$value,null,null,null,null,null,false);
				$html .= self::getHtmlDivQuestion($field,"etapa","Etapa : ");


        // #Construyo Campo
        // if($datos['style']!=''){$datos['style'] = strtolower(str_replace(" ","@",$datos['style']));}
        // $value = ($datos['style']!='') ?  $datos['style'] : 'panel panel-primary';
        // $arrayOption = ["panel@panel-primary"=>"Azul Real", "panel@panel-success"=>"Verde","panel@panel-info"=>"Azul","panel@panel-warning"=>"Amarillo","panel@panel-danger"=>"Rojo"];
        // $field = self::createSelect("select ", "style", "Color Panel", null ,$arrayOption,$value,null,null,null,null,null,false);
        // $html .= self::getHtmlDivQuestion($field,"style","Color Panel : ");
				//

		# OPCIONAL PARA LOS SELECTORES CONSTRUYO UN NUEVO CAMPO
		// $disabled = "";
		// if ($datos['type_display_form'] == 'local'){
		// $check['local'] = 'checked';	$check['online'] = '';	}else{ $check['online'] = 'checked'; $check['local'] = ''; }
		// if ($datos['type_display_form'] == 'local'){
		// $active['local'] = 'active';	$active['online'] = '';	}else{ $active['online'] = 'active'; $active['local'] = ''; }
		//
		//
		// $field = 	'<br><div id ="div_type_display_form" class="btn-group" data-toggle="buttons" >
		// 			  <label class="btn btn-primary  '.$active['online'].'" id="btn_online" '.$disabled.' >
		// 			    <input type="radio" value="online" name="type_display_form" '.$check['online'].' > En linea
		// 			  </label>
		// 			  <label  id="btn_local" class="btn btn-primary  '.$active['local'].'" disabled = "disabled" >
		// 			    <input type="radio" value="local" name="type_display_form" '.$check['local'].'  > Local storage
		// 			  </label>
		// 			</div>';
		// $html .= self::getHtmlDivQuestion($field,"type_display_form","Forma para ejecutar el formulario: ");
		//
    //     #Construyo Campo
		#$value = (isset($datos['samples'])) ? $datos['samples'] : '';
		#$field = self::createInput("text", "samples","samples", "Numero de muestras totales: ",$value,null,'maxlength="6" onkeypress="return JustNumber(event)"');
		#$html .= self::getHtmlDivQuestion($field,"samples","Numero de muestras totales para este proyecto");

		#Limiete de caracteres que se obtendran // form-control relevante
		#$checked = ($datos['is_geopos']=='t') ? 'checked' : '';
		#$field = self::createInput("checkbox", "is_geopos", "is_geopos",null,true,'form-control relevante',$checked);
		#$html .= self::getHtmlDivQuestion($field,"is_geopos","<i class='fa fa-location-arrow' aria-hidden='true'></i> Geolocalización : ","form-group col-lg-6",null,false,'<br>');


		#Limiete de caracteres que se obtendran // form-control relevante
		#$checked = ($datos['is_geopos_require']=='t') ? 'checked' : '';
		#$field = self::createInput("checkbox", "is_geopos_require", "is_geopos_require",null,true,'form-control relevante',$checked);
		#$html .= self::getHtmlDivQuestion($field,"is_geopos_require","Geolocalización requerida : ","form-group col-lg-6",null,true,'<br>');


		#Construyo Campo
		#$value = (isset($datos['name_show'])) ? $datos['name_show'] : '';
		#$field = self::createInput("text", "name_show", "name_show", "Nombre a Mostrar",$value,null,'required');
		#$html .= self::getHtmlDivQuestion($field,"name_show","Nombre *");

		#Construyo Campo
		#$value = (isset($datos['style'])) ? $datos['style'] : 'bootstrap';
		#$field = self::createInput("text", "style", "style", "Estilo CSS",$value);
		#$html .= self::getHtmlDivQuestion($field,"style","Estilo CSS");


		#Construyo Campo Ocultos
		$html .= self::createInput("hidden", "activo", "activo", null, "1");

		#Opciones si el formulario que llega es para editar
	    if ($id != 0 ){
	    	$value = (isset($datos['id'])) ? $datos['id'] : '';
			$html .= self::createInput("hidden", "id", "id", null, $value);
        }

		#Construyo Botones
		if ($id != 0 ){
			$field = self::createInput("submit","btn-editar","btn-editar",null, "Actualizar", "btn btn-primary");
			$html .= self::getHtmlDivQuestion($field,"btn-editar");
		}else{
			$field = self::createInput("submit","btn-guardar","btn-guardar",null, 'Guardar', "btn btn-primary");
			$html .= self::getHtmlDivQuestion($field,"btn-guardar");
		}

		$html .= "</form>";

		return $html;
	}


}
?>
