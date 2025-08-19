<?php /**
* Esto es un controlador para todos los campos
* Todos los modelos ya estan carcados
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/

include "model/Fields.model.php";
include "model/Survey.model.php";
include "class/FormSurveyQuestion.class.php";
include "class/BuildTable.class.php";

class FieldSurveyController
{

	function __construct()
	{
		//Creamos una instancia de nuestro mini motor de plantillas
        $this->view = new View();
	}

	#listSurvey
	    function toList(){
        //Creamos una instancia de nuestro "modelo"
        $fields = new Fields();

        if(isset($_GET['id'])){

            #Comprobamos si existe el proyecto
            $survey = new Survey();
            $where = ['id'=>$_GET['id']];
            $exitsProject = $survey->getOne('id',$where);

            if ($exitsProject > 0){

            	#Obtener el nombre del proyecto :
    			//Creamos una instancia de nuestro "modelo"
                $survey = new Survey();

                #Indicamos que campos deseamos, en que orden, con que alias y bajo que condiciones
                $campos = ["name"];
                $where = ["id"=>$_GET['id']];

                //Le pedimos al modelo todas las encuestas que cumplan los criterios
                $nombreEncuesta = $survey->getAll($campos,$where);
                $nombreEncuesta = $nombreEncuesta[0]['name'];

                #Indicamos que campos deseamos, en que orden, con que alias y bajo que condiciones
                $campos = ["idpk","field_id","field_description as descripcion","field_type","field_choicename","field_view_web","field_order","field_menu","type_plot"];

                $where = ["project_id"=>(int)$_GET['id'],"estado"=>"1"];

                //Le pedimos al modelo todas las encuestas que cumplan los criterios
                $formularios = $fields->getAll($campos,$where);
                $tituloformularios = $fields->getTitulos();

            }else{
                $formularios = "<div class = 'alert alert-danger' > <b> Fatal ERROR </b> <br>El proyecto que intenta acceder NO EXISTE</div>";
            }

        }else{
            $formularios ="No llegó el id para mostrar el estudio";
        }

        #var_dump($formularios); exit;

        $respuesta['titulo'] = "Preguntas del estudio : ".$nombreEncuesta;
        $respuesta['formularios'] = $formularios;
        $respuesta['tituloformularios'] = $tituloformularios;

        #funcion RENDER para SMARTY
        //Finalmente presentamos nuestra plantilla
        $this->view->render("SurveyViewList", $respuesta);

    }
    /**
    * Procedimiento que construye un formulario para editar
    */
    //function editFormYesPagination(){
    function editForm(){

        if(isset($_GET['id']) and isset($_GET['idProyecto'])){

            #Comprobamos si existe el proyecto
            $survey = new Survey();
            $where = ['id'=>$_GET['idProyecto']];
            $exitsProject = $survey->getOne('id',$where);

            if ($exitsProject > 0){

                #Indicamos que campos deseamos, en que orden, con que alias y bajo que condiciones
                $campos = ["name"];
                $where = ["id"=>$_GET['idProyecto']];

                //Le pedimos al modelo todas las encuestas que cumplan los criterios
                $nombreEncuesta = $survey->getAll($campos,$where);
                $nombreEncuesta = $nombreEncuesta[0]['name'];

                ######################################################

                #Construimos el Formulario
                $frmSur = new FormSurveyQuestion();
                $theForm = $frmSur->getForm($_GET['idProyecto'],$_GET['id']);

                #Obtenemos el listado
    	        $fields = new Fields();

                #Indicamos que campos deseamos, en que orden, con que alias y bajo que condiciones
                $campos = ["idpk as id","field_id as Identificador","field_description as descripcion","field_choicename as selector","field_view_web as visible","field_order as orden"];
                $where = ["project_id"=>(int)$_GET['idProyecto'],"estado"=>"1"];

                //Le pedimos al modelo todas las encuestas que cumplan los criterios
                $preguntas = $fields->getAll($campos,$where,"field_order asc");
                $encabezadopreguntas = $fields->getTitulos();

            }else{
                $theForm = "<div class = 'alert alert-danger' > <b> Fatal ERROR </b> <br>El proyecto que intenta acceder NO EXISTE</div>";
                $preguntas = "El proyecto No existe";
            }


        }else{
            $theForm ="No llegó el id para editar el estudio";
        }

        #var_dump($formulario); exit;

        #$distAfter= ["survey/js/Suervey.list.administrator.js"];
        $distBefore = ["js/Suervey.field.crud.js",
        "js/FormSurveyQuestion.validate.js",
        "js/tablepagination/FormField.question.pagination.js"];

        $respuesta['titulo'] = "Modificar la Pregunta : ".$_GET['id'];
        $respuesta['theForm'] = $theForm;
        $respuesta['preguntas'] = json_encode($preguntas);
        $respuesta['encabezadopreguntas'] = json_encode($encabezadopreguntas);
        $respuesta['distBefore'] = $distBefore;
        $respuesta['nombreEncuesta'] = $nombreEncuesta;
        $respuesta['project_id'] = (int)$_GET['idProyecto'];


        //Finalmente presentamos nuestra plantilla
        $this->view->render("FormField", $respuesta);
    }


    /*
    *Metodo de construye y despliega un formulario para crear una nueva pregunta de la encuesta
    */
    //function newFormYesPagination(){
    function newForm(){

        if(isset($_GET['idProyecto'])){

            require_once "model/Survey.model.php";
            #Comprobamos si existe el proyecto
            $survey = new Survey();
            $where = ['id'=>$_GET['idProyecto']];
            $exitsProject = $survey->getOne('id',$where);

            if ($exitsProject > 0){

                #Indicamos que campos deseamos, en que orden, con que alias y bajo que condiciones
                $campos = ["name"];
                $where = ["id"=>$_GET['idProyecto']];

                //Le pedimos al modelo todas las encuestas que cumplan los criterios
                $nombreEncuesta = $survey->getAll($campos,$where);
                $nombreEncuesta = $nombreEncuesta[0]['name'];

                ######################################################

                #Obtenemos el Formulario
                require_once "class/FormSurveyQuestion.class.php";
                $frmSur = new FormSurveyQuestion();
                $theForm = $frmSur->getForm($_GET['idProyecto']);

                #Obtenemos el listado
                $fields = new Fields();

                #Indicamos que campos deseamos, en que orden, con que alias y bajo que condiciones
                $campos = ["idpk as id","field_id as Identificador","field_description as descripcion","field_choicename as selector","field_view_web as visible","field_order as orden"];
                $where = ["project_id"=>(int)$_GET['idProyecto'],"estado"=>"1"];

                //Le pedimos al modelo todas las encuestas que cumplan los criterios
                $preguntas = $fields->getAll($campos,$where,"field_order asc");
                $encabezadopreguntas = $fields->getTitulos();

            }else{
                $theForm = "<div class = 'alert alert-danger' > <b> Fatal ERROR </b> <br>El proyecto que intenta acceder NO EXISTE</div>";
                $preguntas = "El proyecto No existe";
            }

        }else{
            $theForm = "No se pudo obtener el idProyecto";
        }

        //$survey->tprint($encabezadopreguntas); exit;
        #$distAfter= ["survey/js/Suervey.list.administrator.js"]; //distBefore

        $distBefore = ["js/Suervey.field.crud.js",
        "js/FormSurveyQuestion.validate.js",
        "js/tablepagination/FormField.question.pagination.js"];

        $respuesta['titulo'] = "Nueva Pregunta";
        $respuesta['theForm'] = $theForm;
        $respuesta['preguntas'] = json_encode($preguntas);
        $respuesta['encabezadopreguntas'] = json_encode($encabezadopreguntas);
        $respuesta['distBefore'] = $distBefore;
        $respuesta['nombreEncuesta'] = $nombreEncuesta;
        $respuesta['project_id'] = (int)$_GET['idProyecto'];

        $this->view->render("FormField", $respuesta);
    }


   /**
    /*Procedimiento EXEC, que ejecuta insert sobre el formulario
    */
    function save(){
    	#En esta funcion se debe verificar que accion se debe realizar.
    	#Puede ser crear tabla, con el solo campo, ó modificar tabla existente
        //Creamos una instancia de nuestro "modelo"
        $fields = new Fields();
        $sanar = new classSanitize();

        $validacion = 0;
        if(isset($_POST)){
            $limite = $_POST['limite'];
        	$idProyecto = $_POST['project_id'];
            #Eliminamos los atributos que no queremos que llegen a insertarse
            unset($_POST['btn-guardar']);
            unset($_POST['limite']);

            //Si no llega, le colocamos false
            if(!isset($_POST['is_searchable'])){
                $_POST['is_searchable'] = 'f';
            }else{
                $_POST['is_searchable'] = 't';
            }

            //Si no llega, le colocamos false
            if(!isset($_POST['is_required'])){
                $_POST['is_required'] = 'f';
            }else{
                $_POST['is_required'] = 't';
            }

            //Si no llega, le colocamos false
            if(!isset($_POST['is_numeric'])){
                $_POST['is_numeric'] = 'f';
            }else{
                $_POST['is_numeric'] = 't';
            }

            ##### choice_type_id
            $_POST['choice_type_id'] = self::newChoiceType($_POST['field_choicename']);
            $_POST['field_choicename'] = self::newChoiceName($_POST['field_choicename']);

            $_Datos = array();
            #Recorremos y validamos
            foreach ($_POST as $key => $value) {
            	#Mayusculas
                #$fields->tprint($_POST); exit;
            	#$_Datos[$key] = strtoupper($_POST[$key]);
                $_Datos[$key] = $sanar->noSql($_POST[$key]);

                #Validamos
                if($_Datos['field_id']==""){
                    $class = "alert alert-warning";
                    $msg ="No Se puede guardar, es necesario field_id ";
                    $validacion = 1;
                    break;
                }
		
		$_Datos['field_id'] = strtolower(str_replace(" ","_",$_Datos['field_id']));


                #Validamos
                if($_Datos['field_id']!=""){
                    $_Datos['field_id'] = strtoupper($_Datos['field_id']);
                }

                #Validamos
                if($_Datos['field_type']!=""){
                    $_Datos['field_type'] = strtoupper($_Datos['field_type']);
                }

                #Validamos
                if($_Datos['field_appearence']!=""){
                    $_Datos['field_appearence'] = strtolower($_Datos['field_appearence']);
                }
            }

            #Obtenemos el tipo de datos
            $auxField = self::getFieldType($_Datos['field_type']);
            $_Datos['field_type'] = $auxField['field_type'];
            $_Datos['field_objecttype'] = $auxField['field_objecttype'];


            #Realizo validaciones extra
            if(!isset($_Datos['field_appearence']) and ($_Datos['field_type'] == 3 or $_Datos['field_type'] == 4 ) ){
                $_Datos['field_appearence'] = 'horizontal';
            }

            #Creamos el Array de la llave unica
            $arrayConsulta = [
            'project_id'=>$idProyecto,
            'field_id'=>$_Datos['field_id']
            ];

            #Verificamos si existe en la tabla
            if ($fields->ifexistkeyArray($arrayConsulta)){
            	$class = "alert alert-danger";
            	$msg ="No Se puede crear, ya existe un campo con el mismo id : ".$_Datos['field_id'];
            	$validacion = 1;
            }

            #Si no existe un error de validacion del post , se procede con la insercion, o creacion de la tabla
            if($validacion == 0){

				#Se establece el campo que se debe crear
		    	$array_campo = [$_Datos['field_id']=>"character varying(2000)"];
		    	#$gestionTable = self::GestionarTabla($idProyecto, $array_campo); Se comenta para que no cree las tablas de resultados, pues todo se guardara en meta_datos
                $gestionTable = true;

				if ($gestionTable === true){
					#Se guarda el campo en la tabla de campos
	                $save = $fields->insert($_Datos);
	                if($save === true){
	                    $class = "alert alert-success";
	                    $msg ="Guardado con Exito";
                        #header('Location: index.php?mod=Survey&controlador=FieldSurvey&accion=newForm&idProyecto='.$idProyecto);
	                }else{
	                    $class = "alert alert-danger";
	                    $msg =$save;
                        $redirect = true;
	                    #$href_back = "index.php?mod=survey&controlador=FieldSurvey&accion=tolist&id=".$idProyecto;
	                }
				}else{
					#Si no se crea la tabla, se retorna los mensajes
					$class = "alert alert-danger";
					$msg =$gestionTable;
				}

            }#Fin de valicadion

        }else{
            $class = "alert alert-danger";
            $msg ="No llegó ningun dato para agregar el estudio";
            #$href_back = "index.php?mod=survey&controlador=FieldSurvey&accion=tolist&id=".$idProyecto;
        }

        $respuesta['titulo'] = "Mensaje";
        $respuesta['class'] = $class;
        $respuesta['msg'] = $msg;
        $respuesta['redirect'] = $redirect;
        $respuesta['href_back'] = "index.php?mod=Survey&controlador=FieldSurvey&accion=newForm&idProyecto=".$idProyecto;


        //Finalmente presentamos nuestra plantilla
        $this->view->render("CrudMessage", $respuesta);
    }




   		/**
    	/*Procedimiento EXEC, que ejecuta update sobre el formulario
        * Nosotros "editamos"  o "actualizamos", cuando ya existe una tabla, y solo por el metodo editar
    	*/
        function update (){
        //Creamos una instancia de nuestro "modelo"
        $fields = new Fields();
        $sanar = new classSanitize();

        if(isset($_POST)){

        	$neddUpdate = false;
        	$validacion = 0;
        	$idProyecto = $_POST['project_id'];
        	$field_id_pk = $_POST['field_id_pk'];
            $idpk = $_POST['idpk'];

            #Construimos el array que colocará condicional, no se permite ir nulo
            $arrayWhere = [
            "idpk"=>$_POST['idpk']
            ];

            #Eliminamos los atributos que no queremos que llegen a insertarse
            unset($_POST['btn-editar']);
            unset($_POST['id']);
            unset($_POST['idpk']);
            unset($_POST['field_id_pk']);
            unset($_POST['limite']);

            //Si no llega, le colocamos false
            if(!isset($_POST['is_searchable'])){
                $_POST['is_searchable'] = 'f';
            }else{
                $_POST['is_searchable'] = 't';
            }

            //Si no llega, le colocamos false
            if(!isset($_POST['is_required'])){
                $_POST['is_required'] = 'f';
            }else{
                $_POST['is_required'] = 't';
            }

            //Si no llega, le colocamos false
            if(!isset($_POST['is_numeric'])){
                $_POST['is_numeric'] = 'f';
            }else{
                $_POST['is_numeric'] = 't';
            }

            ##### choice_type_id
            $_POST['choice_type_id'] = self::newChoiceType($_POST['field_choicename']);
            $_POST['field_choicename'] = self::newChoiceName($_POST['field_choicename']);

            #Agregamos mas validaciones en caso que sean necesarias / Se agregan las que estan vacias o invisibles
            if(!isset($_POST['field_choicename'])){$_POST['field_choicename']="";}

            foreach ($_POST as $key => $value) {
	        	#Mayusculas
	        	#$_Datos[$key] = strtoupper($_POST[$key]);
                $_Datos[$key] = $sanar->noSql($_POST[$key]);

	            #Validamos
	            if($_Datos['field_id']==""){
	                $class = "alert alert-warning";
	                $msg ="No Se puede actualizar, es necesario field_id ";
	                $validacion = 1;
	                break;
	            }

                #Validamos
                if($_Datos['field_id']!=""){
                    $_Datos['field_id'] = strtoupper($_Datos['field_id']);
                }

                #Validamos
                if($_Datos['field_type']!=""){
                    $_Datos['field_type'] = strtoupper($_Datos['field_type']);
                }

                #Validamos
                if($_Datos['field_appearence']!=""){
                    $_Datos['field_appearence'] = strtolower($_Datos['field_appearence']);
                }
            }

            #$fields->tprint($_Datos); exit;

            #Obtenemos el tipo de datos
            $auxField = self::getFieldType($_Datos['field_type']);
            $_Datos['field_type'] = $auxField['field_type'];
            $_Datos['field_objecttype'] = $auxField['field_objecttype'];

            #Realizo validaciones extra
            if(!isset($_Datos['field_appearence']) and ($_Datos['field_type'] == 3 or $_Datos['field_type'] == 4 ) ){
                $_Datos['field_appearence'] = 'horizontal';
            }


            #Comprobamos que no sean diferentes
            if($_Datos['field_id']!=$field_id_pk){
            	#Creamos el Array de la llave unica
	            $arrayConsulta = [
	            'project_id'=>$idProyecto,
	            'field_id'=>$_Datos['field_id']
	            ];

	            #Verificamos si existe en la tabla
	            if ($fields->ifexistkeyArray($arrayConsulta)){
	            	$class = "alert alert-danger";
	            	$msg ="No Se puede editar, ya existe un campo con el mismo id : ".$_Datos['field_id'];
	            	$validacion = 1;
	            }
            }else{
            	$neddUpdate = true;
            }

            #Si no existe un error de validacion del post , se procede con la insercion, o creacion de la tabla
            if($validacion == 0 and $neddUpdate == false){

				#Se establece el campo que se debe crear
		    	$array_campo = [$_Datos['field_id']=>"character varying(2000)"];

                //$gestionTable = self::GestionarTabla($idProyecto, $array_campo, $idpk);

                if ($gestionTable === true){
                    $neddUpdate = true;
				}else{
                    #Si no se crea la tabla, se retorna los mensajes
                    $class = "alert alert-danger";
                    $msg=$gestionTable;
								}
							$neddUpdate = true;

            }#Fin de valicadion

            #Si se debe actualizar, se actualiza
            if($neddUpdate){
                #Envio los arrays para actualizar
	            $update = $fields->update('fields',$_Datos,$arrayWhere);
							//var_dump($update);
	            if($update){
	                $class = "alert alert-success";
	                $msg ="Modificado con exito";
                    $redirect = true;
                    #header('Location: index.php?mod=Survey&controlador=FieldSurvey&accion=newForm&idProyecto='.$idProyecto);
	            }else{
	                $class = "alert alert-warning";
	                $msg = $update;
	            }
            }

        }else{
            $class = "alert alert-danger";
            $msg ="No llegó datos para editar";
        }

        $respuesta['titulo'] = "Mensaje:";
        $respuesta['class'] = $class;
        $respuesta['msg'] = $msg;
        $respuesta['redirect'] = $redirect;
        $respuesta['href_back'] = "index.php?mod=Survey&controlador=FieldSurvey&accion=newForm&idProyecto=".$idProyecto;

        //Finalmente presentamos nuestra plantilla
        $this->view->render("CrudMessage", $respuesta);
    }

    /*
    function alertUpdate(){

            $field_id_pk = $_POST['field_id_pk'];

            #Comprobamos que no sean diferentes
            if($_POST['field_id']!=$field_id_pk){
                #Creamos el Array de la llave unica
                $arrayConsulta = [
                'project_id'=>$idProyecto,
                'field_id'=>$_POST['field_id']
                ];

                #Verificamos si existe en la tabla
                if ($fields->ifexistkeyArray($arrayConsulta)){
                    $class = "alert alert-danger";
                    $msg ="No Se puede editar, ya existe un campo con el mismo id : ".$_POST['field_id'];
                    $validacion = 1;
                }
            }else{
                $neddUpdate = true;
            }

        }
    */

      /**
    /*Procedimiento EXEC, que ejecuta update sobre el formulario
    */
    function delete(){
        //Creamos una instancia de nuestro "modelo"
        $fields = new Fields();

        if(isset($_GET['id'])){

            #Construimos el array que queremos actualizar
            $arraySet = [
            "estado"=>"0"
            ];
						$id=$_GET['id'];
						//echo $id;

            #Construimos el array que colocará condicional, no se permite ir nulo
            $arrayWhere = [
            "idpk"=>$_GET['id']
            ];



            #Envio los arrays para actualizar
           

						
						$delete = $fields->deleteQuestion($id);
						if($delete->EOF){
							$class = "alert alert-success";
							$msg ="Eliminado con exito";
							$redirect = true;

						}else {
							$class = "alert alert-warning";
              $msg = $delete;

						}
            //if($delete===true){
                #$class = "alert alert-success";
                #$msg ="Eliminado con exito";
              //  $redirect = true;
            //}else{
              //  $class = "alert alert-warning";
              //  $msg = $delete;
        //    }
        }else{
            $class = "alert alert-danger";
            $msg ="No llegó el id para editar el estudio";
        }

        $respuesta['titulo'] = "Mensaje:";
        $respuesta['class'] = $class;
        $respuesta['msg'] = $msg;
        $respuesta['redirect'] = $redirect;
        $respuesta['href_back'] = "index.php?mod=Survey&controlador=FieldSurvey&accion=newForm&idProyecto=".$_GET['idProyecto'];

        var_dump($respuesta);
        //Finalmente presentamos nuestra plantilla
        $this->view->render("CrudMessage", $respuesta);

    }

    function GestionarTabla($project_id, $array_campo, $field_id_pk = 0){

        #Instanciamos el objeto Build
        $build = new BuildTable();
        #Creamos una instancia del Modelo Campo
        $fields = new Fields();
        #Creamos una instancia de los projectos
        $survey = new Survey();
        #Se obtiene el nombre del proyecto, este es indispensable para el nombre de la tabla
        $where = ["id"=>$project_id];
        $name_project = $survey->getOne("name_dev",$where);
        $name_project = str_replace("", "_", $name_project);



        if($name_project == ""){
        	return "No se pudo obtener el nombre del proyecto";
        }

    	$accion = "";
    	#Se comprueba que exista una tabla para este proyecto ; Si existe, se procede a ALTERAR LA TABLA
    	if ($fields->ifexistKey('project_id',$project_id)){
    		   	if ($build->ifexistKey('id_proyecto',$project_id)){
                    if ($field_id_pk > 0){
                        $accion = "ALTERAR";
                        $option = "MOD_COLUMN";
                    }else{
                        $accion = "ALTERAR";
                        $option = "ADD";
                    }
    			}else{
    				$accion = "CREAR";
    			}
    	}else{
 			$accion = "CREAR";
    	}

    	switch ($accion) {
    		case 'CREAR':
		   		#Si no existe, se procede a CREAR LA TABLA - de 1 SOLO CAMPO
	    		#Se establece el nombre de la nueva Tabla
	    		#$name_table = 'srv_'.$project_id."_".date("YmdHis");
    			$name_table = $name_project;
                 //echo "->".$name_table; exit;
    			$where = ["name_table"=>$name_table];
        		$auxiliarControl = $build->getOne("id",$where);


        		if($auxiliarControl>0){
        			return "Ya existe una tabla con el mismo nombre, no se puede crear la tabla en el sistema";
                    /* $today_aux = date("YmdHis");
                    $where = array();
                    $name_table .= "_".$today_aux;
                    $where = ["name_table"=>$name_table];
                    $auxiliarControl = $build->getOne("id",$where);

                    if($auxiliarControl>0){
                        return "IMPOSIBLE CREAR, COMUNIQUESE CON EL ADMINISTRADOR DEL SISTEMA";
                    }*/
        		}

                //echo "---".$name_table;
                //exit;

	    		if ($msg = $build->createTable($name_table,$array_campo)){
	    			#Se creo la tabla correctamente

	    			#Ahora, relacionamos la tabla que acabamos de crear con la tabla de relaciones
	    			if ($msg =  $build->setRelacion($project_id,$name_table)) {
	    				return true;
	    			}else{
	    				#No se pudo establecer relacion, Eliminar Tabla ?
	    				return  "NO SE PUEDO ESTABLACER UNA RELACION ->".$msg;
	    			}

	    		}else{
	    			return "NO SE PUDO CREAR LA TABLA ".$name_table." >".$msg;
	    		}

    		break;
			case 'ALTERAR':

                if ($option == "MOD_COLUMN"){

                    #Obtenemos el Nombre de la tabla a alterar
                    $where = ["id_proyecto"=>$project_id];
                    $name_table = $build->getOne("name_table",$where);

                    #Obtenemos el Nuevo Nombre
                    foreach ($array_campo as $key => $value) {
                        $newName = $key;
                    }

                    #Obtenemos el nombre antiguo
                    $where = ["idpk"=>$field_id_pk];
                    $oldName = $fields->getOne('field_id',$where);

                    if ($name_table != "" or $oldName == "" or $newName == "" ){
                        #Alteramos la tabla, con el campo nuevo
                        $alter = $build->modifyColumn($oldName,$newName,$name_table);
                        if ($alter === true ){
                            return true;
                        }else{
                            return "NO SE PUDO CREAR LA TABLA :".$name_table." ->".$alter;
                        }

                    }else{
                        return "No se encontro nombre de la tabla - Imposible alterar".">". $oldName." / ".$newName." / ".$name_table;
                    }

                }else{

                    #Obtenemos el Nombre de la tabla a alterar
                    $where = ["id_proyecto"=>$project_id];
                    $name_table = $build->getOne("name_table",$where);

                    if ($name_table != ""){
                        #Alteramos la tabla, con el campo nuevo
                        if ($msg = $build->alterTable($name_table,$array_campo,$option)){
                            return true;
                        }else{
                            return "NO SE PUDO CREAR LA TABLA :".$name_table." ->".$msg;
                        }

                    }else{
                        return "No se encontro nombre de la tabla - Imposible alterar";
                    }

                }
			break;

    		default:
    			return "NO SE DETERMINO LA ACCION - NO SE REALIZARON CAMBIOS EN LA BASE DE DATOS ";
    			break;
    	}

	}

	function listResponse(){

		$fields = new Fields();

        if(isset($_GET['id'])){
	        #Obtenemos el Nombre de la tabla a alterar
			$select = ["name_table"];
			$where = ["id_proyecto"=>$_GET['id']];
			$name_table = $fields->getAll($select,$where,null,'tbl_table_survey');
			$name_table = $name_table[0]['name_table'];

			if ($name_table != "" and $name_table != "N"){
				$columNameSurvey = $fields->getColumn($name_table);

				foreach ($columNameSurvey as $key) {
					$auxColumn[] = $key['column_name'];
				}
				$fields->setColumnName($auxColumn);
                #$respuestas = $fields->getAll(null,null,null,$name_table);
	        	$titulorespuestas = array_reverse($fields->getFields());
                $sql_initial = $fields->encr($fields->getStringSQL(null,null,null,$name_table),'Kerpq12');
                $num_values = count($titulorespuestas)-1;
 			}else{
                $class = "alert alert-danger";
                $msg ="No se encontro nombre de la tabla - Imposible alterar";
			}
        }else{
            $class = "alert alert-danger";
            $msg ="No llegó el id para editar el estudio";
        }
            //Creamos una instancia de nuestro "modelo"
            $survey = new Survey();

            #Indicamos que campos deseamos, en que orden, con que alias y bajo que condiciones
            $campos = ["name"];
            $where = ["id"=>$_GET['id']];

            //Le pedimos al modelo todas las encuestas que cumplan los criterios
            $nombreEncuesta = $survey->getAll($campos,$where);
            $nombreEncuesta = $nombreEncuesta[0]['name'];


        #Cargamos las funciones JavaScript que se necesitan
        $dist = ["survey/js/tableJson/Answers.table.js",
        "survey/js/Paginator.controller.js"];

        $respuesta['titulo'] = "Respuestas para el estudio : ".$nombreEncuesta;
        $respuesta['titulorespuestas'] = $titulorespuestas;
        $respuesta['href_back'] = "index.php?mod=Survey&controlador=Survey&accion=tolist";
        $respuesta['dist'] = $dist;
        $respuesta['sql_initial'] = $sql_initial;
        $respuesta['num_values'] = $num_values;

        #$fields->tprint($respuesta); exit;

        //Finalmente presentamos nuestra plantilla
        $this->view->render("ListResponse", $respuesta);
        #$this->view->render("ListResponse.notpagination", $respuesta);


	}

    /* Listar las respuestas sin paginacion */
    function listResponseNotPagination(){

        $fields = new Fields();

        if(isset($_GET['id'])){
            #Obtenemos el Nombre de la tabla a alterar
            $select = ["name_table"];
            $where = ["id_proyecto"=>$_GET['id']];
            $name_table = $fields->getAll($select,$where,null,'tbl_table_survey');
            $name_table = $name_table[0]['name_table'];

            if ($name_table != "" and $name_table != "N"){
                $columNameSurvey = $fields->getColumn($name_table);

                foreach ($columNameSurvey as $key) {
                    $auxColumn[] = $key['column_name'];
                }

                $fields->setColumnName($auxColumn);
                $respuestas = $fields->getAll(null,null,null,$name_table);
                $titulorespuestas = array_reverse($fields->getFields());

            }else{
                return "No se encontro nombre de la tabla - Imposible alterar";
            }
        }else{
            $class = "alert alert-danger";
            $msg ="No llegó el id para editar el estudio";
        }

            //Creamos una instancia de nuestro "modelo"
            $survey = new Survey();

            #Indicamos que campos deseamos, en que orden, con que alias y bajo que condiciones
            $campos = ["name"];
            $where = ["id"=>$_GET['id']];

            //Le pedimos al modelo todas las encuestas que cumplan los criterios
            $nombreEncuesta = $survey->getAll($campos,$where);
            $nombreEncuesta = $nombreEncuesta[0]['name'];


        #Cargamos las funciones JavaScript que se necesitan
        $dist = ["survey/js/Paginator.controller.js"];

        $respuesta['titulo'] = "Respuestas para el estudio : ".$nombreEncuesta;
        $respuesta['respuestas'] = $respuestas;
        $respuesta['titulorespuestas'] = $titulorespuestas;
        $respuesta['href_back'] = "index.php?mod=Survey&controlador=Survey&accion=tolist";
        $respuesta['dist'] = $dist;

        //Finalmente presentamos nuestra plantilla
        #$this->view->render("ListResponse", $respuesta);
        $this->view->render("ListResponse.notpagination", $respuesta);


    }
	/*
	* Roteador : Verifica que campos guardar, lo obtiene desde la vista, y lo pasa al modelo
	**/
	function getFieldType($tipodeField){
		/* #tipodeField
		1 - Nota / note
		2 - Caja de Texto / fieldtext
		3 - Selector simple / select_one
		4 - Selector Multiple / select_multiple
		5 - Radio button / radio
		6 - Checklist / check
		7 - Area de texto / textarea
		*/
		## DEBERIA SER ##
		/*
		1;"note"
		2;"text"
		3;"select_one"
		4;"select_multiple"
		5;"geopoint"
		6;"begin group"
		7;"end group"
		8;"get phone number"
		9;"get subscriber id"
		10;"get end time"
		11;"get today"
		12;"get sim id"
		13;"get start time"
		14;"get device id"
		15;"integer"
		16;"decimal"
		17;"image"
		18;"textarea"
    19;"aveas"
    20;"file"
		*/
		/* FIELD_OBJECTTYPE
		select_one
		select_multiple
		check
		radio*/

        $tipodeField = strtoupper($tipodeField);
		switch ($tipodeField) {

			case 'NOTE':
				$field_objecttype = '';
				$field_type = '1';
				break;
			case 'FIELDTEXT':
				$field_objecttype = '';
				$field_type = '2';
				break;
			case 'SELECT_ONE':
				# 3 - Selector simple
				$field_objecttype = 'select';
				$field_type = '3';
				break;
			case 'SELECT_MULTIPLE':
				# 4 - Selector Multiple
				$field_objecttype = 'select';
				$field_type = '4';
				break;
			case 'RADIO':
				# 5 - Radio button
				$field_objecttype = 'radio';
				$field_type = '3';
				break;
			case 'CHECK':
				# 6 - Checklist
				$field_objecttype = 'check';
				$field_type = '4';
				break;
			case 'TEXTAREA':
				$field_objecttype = '';
				$field_type = '18';
				break;
      case 'AVEAS':
          $field_objecttype = '';
          $field_type = '19';
          break;
      case 'FILE':
        $field_objecttype = 'file';
        $field_type = '20';
        break;
			default:
				$field_objecttype = $tipodeField;
				$field_type = '99';
				break;
		}

		    $auxField['field_type'] = $field_type;
            $auxField['field_objecttype'] = $field_objecttype;

            return $auxField;
		}

        /**
        * obtener el nuevo nombre del choice name
        */
        public function newChoiceName($field_choicename){

            #Decidimos que tipo de select es , si es por tabla, o por la tabla choice
            $choice_name = strtolower($field_choicename);
            $posicionCoincidencia = strrpos((string)$choice_name, '::');

            #si el valor es numerico, construimos una tabla
            if (is_numeric($posicionCoincidencia)){
                $auxTable = explode('::',$choice_name);
                $choice_name = $auxTable[1];
            }

            return $choice_name;
        }

        /**
        * obtener el nuevo nombre del choice name
        */
        public function newChoiceType($field_choicename){

            /* 1;"GENERICO"
            2;"PROYECTO"
            3;"TABLA"
            4;"CSV"
            5;"POST"
            6;"GET"
            7;"JSON"
            8;"SOAP"
            9;"REST" */

            #Decidimos que tipo de select es , si es por tabla, o por la tabla choice
            $choice_name = strtolower($field_choicename);
            $posicionCoincidencia = strrpos((string)$choice_name, '::');

            #si el valor es numerico, construimos una tabla
            if (is_numeric($posicionCoincidencia)){
                $auxTable = explode('::',$choice_name);
                $choice_cod = $auxTable[0];
            }else{
                return 1;
            }

            switch ($choice_cod) {
                case '':
                    return 1;
                    break;
                case 'custom':
                    return 2;
                    break;
                case 'table':
                    return 3;
                    break;
                default:
                    return 1;
                    break;
            }

        }

            /**
    * Procedimiento que construye un formulario para editar
    */
    function editFormNotPagination(){
    //function editForm(){

        if(isset($_GET['id']) and isset($_GET['idProyecto'])){

            #Comprobamos si existe el proyecto
            $survey = new Survey();
            $where = ['id'=>$_GET['idProyecto']];
            $exitsProject = $survey->getOne('id',$where);

            if ($exitsProject > 0){

                #Construimos el Formulario
                $frmSur = new FormSurveyQuestion();
                $theForm = $frmSur->getForm($_GET['idProyecto'],$_GET['id']);

                #Obtenemos el listado
                $fields = new Fields();

                #Indicamos que campos deseamos, en que orden, con que alias y bajo que condiciones
                $campos = ["idpk as id","field_id as Identificador","field_description as descripcion","field_choicename as selector","field_view_web as visible","field_order as orden"];
                $where = ["project_id"=>(int)$_GET['idProyecto'],"estado"=>"1"];

                //Le pedimos al modelo todas las encuestas que cumplan los criterios
                $formularios = $fields->getAll($campos,$where,"field_order asc");
                $tituloformularios = $fields->getTitulos();

            }else{
                $theForm = "<div class = 'alert alert-danger' > <b> Fatal ERROR </b> <br>El proyecto que intenta acceder NO EXISTE</div>";
                $formularios = "El proyecto No existe";
            }


        }else{
            $theForm ="No llegó el id para editar el estudio";
        }

        #var_dump($formulario); exit;

        #$distAfter= ["survey/js/Suervey.list.administrator.js"];
        $distBefore = ["survey/js/Suervey.field.crud.js",
        "survey/js/FormSurveyQuestion.validate.js"];

        $respuesta['titulo'] = "Modificar la Pregunta : ".$_GET['id'];
        $respuesta['theForm'] = $theForm;
        $respuesta['formularios'] = $formularios;
        $respuesta['tituloformularios'] = $tituloformularios;
        $respuesta['distBefore'] = $distBefore;
        #$respuesta['distAfter'] = $distAfter;
        $respuesta['project_id'] = (int)$_GET['idProyecto'];


        //Finalmente presentamos nuestra plantilla
        $this->view->render("FormField.notpagination", $respuesta);
    }


    /*
    *Metodo de construye y despliega un formulario para crear una nueva pregunta de la encuesta
    */
    function newFormNotPagination(){
    //function newForm(){

        if(isset($_GET['idProyecto'])){

            #Comprobamos si existe el proyecto
            $survey = new Survey();
            $where = ['id'=>$_GET['idProyecto']];
            $exitsProject = $survey->getOne('id',$where);

            if ($exitsProject > 0){

                #Obtenemos el Formulario
                $frmSur = new FormSurveyQuestion();
                $theForm = $frmSur->getForm($_GET['idProyecto']);

                #Obtenemos el listado
                $fields = new Fields();

                #Indicamos que campos deseamos, en que orden, con que alias y bajo que condiciones
                $campos = ["idpk as id","field_id as Identificador","field_description as descripcion","field_choicename as selector","field_view_web as visible","field_order as orden"];
                $where = ["project_id"=>(int)$_GET['idProyecto'],"estado"=>"1"];

                //Le pedimos al modelo todas las encuestas que cumplan los criterios
                $formularios = $fields->getAll($campos,$where,"field_order asc");
                $tituloformularios = $fields->getTitulos();

            }else{
                $theForm = "<div class = 'alert alert-danger' > <b> Fatal ERROR </b> <br>El proyecto que intenta acceder NO EXISTE</div>";
                $formularios = "El proyecto No existe";
            }

        }else{
            $theForm = "No se pudo obtener el idProyecto";
        }


        #$distAfter= ["survey/js/Suervey.list.administrator.js"]; //distBefore
        $distBefore = ["survey/js/Suervey.field.crud.js",
        "survey/js/FormSurveyQuestion.validate.js"];


        $respuesta['titulo'] = "Nueva Pregunta";
        $respuesta['theForm'] = $theForm;
        $respuesta['formularios'] = $formularios;
        $respuesta['tituloformularios'] = $tituloformularios;
        $respuesta['distBefore'] = $distBefore;
        #$respuesta['distAfter'] = $distAfter;
        $respuesta['project_id'] = (int)$_GET['idProyecto'];

        $this->view->render("FormField.notpagination", $respuesta);
    }


}
