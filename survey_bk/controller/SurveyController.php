<?php
/**
* Se crea controlador para encuestas
* Todos los modelos ya estan carcados
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/
include "interface/SimpleControllerCRUD.interface.php";
include "model/Survey.model.php";
include "class/FormSurvey.class.php";
include "class/BuildTable.class.php";
class SurveyController implements SimpleControllerCRUD
{
    function __construct()
    {
        //Creamos una instancia de nuestro mini motor de plantillas
        $this->view = new View();
    }
     /**
    *toList::Mostramos la lista de las encuestas
    *@author Cesar Buelvas
    */
      function toList()
    {
        //Creamos una instancia de nuestro "modelo"
        $survey = new Survey();
        #Indicamos que campos deseamos, en que orden, con que alias y bajo que condiciones
        $campos = ["id","name_dev as Identificador","name as Nombre","description as Descripcion", "proceso","etapa"];
        $where = ["activo"=>"1"];
        $order = "id desc";

        //Le pedimos al modelo todas las encuestas que cumplan los criterios
        $tituloencuesta = $survey->getAliasFields($campos);

        $where = ['activo'=>'1'];
        $campos = array_reverse($campos);
        $sql_initial = $survey->encr($survey->getStringSQL($campos,$where,null,'projects'),'Kerpq12');
        $num_values = count($tituloencuesta)-1;

        #Cargamos las funciones JavaScript que se necesitan
        $dist = ["../js/jquery.min.js","../Administracion/usuario/loadingoverlay.js","../survey/js/tableJson/Survey.table.js",
        "../survey/js/Paginator.controller.js"];

        //Pasamos a la vista toda la información que se desea representar
        $respuesta['titulo'] = "Listado de formularios";
        //$respuesta['encuestas'] = $encuestas;
        $respuesta['tituloencuesta'] = $tituloencuesta;
        $respuesta['dist'] = $dist;
        $respuesta['sql_initial'] = $sql_initial;
        $respuesta['num_values'] = $num_values;

        #funcion RENDER para SMARTY
        //Finalmente presentamos nuestra plantilla
        $this->view->render("SurveyList", $respuesta);
    }

    /**
    *toList::Mostramos la lista de las encuestas
    *@author Cesar Buelvas
    */
      function toListNotPagination()
    {
        //Creamos una instancia de nuestro "modelo"
        $survey = new Survey();

        #Indicamos que campos deseamos, en que orden, con que alias y bajo que condiciones
        $campos = ["id","name_dev as identificador","name as Nombre","description as descripcion"];
        $where = ["activo"=>"1"];
        $order = "id desc";

        //Le pedimos al modelo todas las encuestas que cumplan los criterios
        $encuestas = $survey->getAll($campos,$where,$order);
        $tituloencuesta = $survey->getTitulos();

        #$encuestas = $survey->getAll();
        #$tituloencuesta = $survey->getFields();
        #$tituloencuesta = $campos;

        //Pasamos a la vista toda la información que se desea representar
        $respuesta['titulo'] = "Listado de formularios";
        $respuesta['encuestas'] = $encuestas;
        $respuesta['tituloencuesta'] = $tituloencuesta;

        #funcion RENDER para SMARTY
        //Finalmente presentamos nuestra plantilla
        //$this->view->render("SurveyList", $respuesta);
        $this->view->render("SurveyList.notpagination", $respuesta);

    }
        /**
    * Metodo que construye el formulario dependietdo de las preguntas
    */
    function view(){
       //Creamos una instancia de nuestro "modelo"
    
        $fields = new Fields();

        if(isset($_GET['id'])){

            if(isset($_GET['radinume'])){
                $_SESSION['RADI_NUME_RADI_FORM']=(int)$_GET['radinume'];
            }
            #Obtenemos el formulario correspondiente dependiendo el ID que llege.
            $formulario =$fields->getForm((int)$_GET['id']);
            //var_dump($formulario);
            //Creamos una instancia de nuestro "modelo"
            $survey = new Survey();

            #Indicamos que campos deseamos, en que orden, con que alias y bajo que condiciones
            $campos = ["name"];
            $where = ["id"=>$_GET['id']];

            //Le pedimos al modelo todas las encuestas que cumplan los criterios
            $datosEncuesta = $survey->getAll($campos,$where);
            $nombreEncuesta = $datosEncuesta[0]['name'];

            #Validamos Geolocalización o Geoposición // Tambien en el controlador
            //$is_geopos = $datosEncuesta[0]['is_geopos'];

            #Si tiene geolocalización
            // if ($is_geopos=='t') {
            //     $script_geopos = 'survey/js/SaveForm.geolocation.js';
            // }else{
            //     $script_geopos = '';
            // }

        }else{
            $formulario ="No llegó el id para mostrar el estudio";
        }


        #Cargamos las funciones JavaScript que se necesitan
        $dist = ["js/SaveForm.validate.js",
        "js/SaveForm.complementAutocomplete.js",
        #$script_geopos,
        "js/SaveForm.js",
        "../dist/js/radiobutton.js" ];

        /* <script src="../dist/js/radiobutton.js"></script> */
        /* "survey/js/SaveForm.complementAutocomplete.js", */

        $respuesta['titulo'] = "Diligenciar formulario : ";
        $respuesta['formulario'] = $formulario;
        $respuesta['nombreEncuesta'] = $nombreEncuesta;
        $respuesta['dist'] = $dist;
        $respuesta['idProyecto'] = $_GET['id'];
        //var_dump($respuesta);
        //Finalmente presentamos nuestra plantilla
        $this->view->render("SurveyView", $respuesta);
    }
    /**
    * Metodo que construye un json con las preguntas del formulario
    */
    function viewJson(){
       //Creamos una instancia de nuestro "modelo"
        $fields = new Fields();

        if(isset($_GET['id'])){
            #Obtenemos el formulario correspondiente dependiendo el ID que llege.
            $formulario =$fields->getFormJson((int)$_GET['id']);

            //Creamos una instancia de nuestro "modelo"
            $survey = new Survey();

            #Indicamos que campos deseamos, en que orden, con que alias y bajo que condiciones
            $campos = ["name","depe_codi_asigna","usua_codi_asigna","sgd_mrd_codigo","sgd_tpr_codigo"];
            $where = ["id"=>$_GET['id']];

            //Le pedimos al modelo todas las encuestas que cumplan los criterios
            $datosEncuesta = $survey->getAll($campos,$where);
            $nombreEncuesta = $datosEncuesta[0]['name'];
            $depeCodiAsigna = $datosEncuesta[0]['depe_codi_asigna'];
            $usuaCodiAsigna = $datosEncuesta[0]['usua_codi_asigna'];
            $sgdMrdCodigo = $datosEncuesta[0]['sgd_mrd_codigo'];
            $sgdTprCodigo = $datosEncuesta[0]['sgd_tpr_codigo'];

            #Validamos Geolocalización o Geoposición // Tambien en el controlador
            //$is_geopos = $datosEncuesta[0]['is_geopos'];

            #Si tiene geolocalización
            // if ($is_geopos=='t') {
            //     $script_geopos = 'survey/js/SaveForm.geolocation.js';
            // }else{
            //     $script_geopos = '';
            // }

        }else{
            $formulario ="No llegó el id para mostrar el estudio";
        }


        #Cargamos las funciones JavaScript que se necesitan
        $dist = ["js/SaveForm.validate.js",
        "js/SaveForm.complementAutocomplete.js",
        #$script_geopos,
        "js/SaveForm.js",
        "../dist/js/radiobutton.js" ];

        /* <script src="../dist/js/radiobutton.js"></script> */
        /* "survey/js/SaveForm.complementAutocomplete.js", */
        $formularioAns = array();
        $formularioAns['idFormulario'] = $_GET['id'];
        $formularioAns['nombreEncuesta'] = $nombreEncuesta;
        $formularioAns['depeCodiAsigna'] = $depeCodiAsigna;
        $formularioAns['usuaCodiAsigna'] = $usuaCodiAsigna;
        $formularioAns['sgd_mrd_codigo'] = $sgdMrdCodigo;
        $formularioAns['sgd_tpr_codigo'] = $sgdTprCodigo;

        $formularioAns["preguntas"]=$formulario;
        $respuesta['formulario'] = $formularioAns;


        //Finalmente presentamos nuestra plantilla
        header('Content-Type: application/json');
        $this->view->render("SurveyViewJson", $respuesta);
        //echo json_encode($respuesta);
    }
    /**
    * Metodo que carga el formulario para editar un estudio
    */
     function editForm(){

        if(isset($_GET['id'])){

            #Construimos el Formulario
            $frmSur = new FormSurvey();

            $formulario = $frmSur->getForm($_GET['id']);

        }else{
            $formulario ="No llegó el id para editar el estudio";
        }

        #Obtenemos el Controlador
        $dist = ["../survey/js/Survey.crud.js"];

        #var_dump($formulario); exit;

        $respuesta['titulo'] = "Modificar informacion de estudio";
        $respuesta['formulario'] = $formulario;
        $respuesta['dist'] = $dist;

        //Finalmente presentamos nuestra plantilla
        $this->view->render("Form", $respuesta);
    }

    /*
    *Metodo de construye y despliega un formulario para crear una nueva encuesta
    */
    function newForm(){

        $frmSur = new FormSurvey();
        $formulario = $frmSur->getForm();

        #Obtenemos el Controlador
        $dist = ["../survey/js/Survey.crud.js"];

        $respuesta['titulo'] = "Nuevo formulario ";
        $respuesta['formulario'] = $formulario;
        $respuesta['dist'] = $dist;
        $this->view->render("Form", $respuesta);
    }


    /**
    * Procedimiento que permite exportar en un html el estudio o la encuesta completo
    */
    function exportHtml(){
        //Creamos una instancia de nuestro "modelo"
        $fields = new Fields();

        if(isset($_GET['id'])){

            #Obtenemos el formulario correspondiente dependiendo el ID que llege.
            $formularioHtml = $fields->getForm((int)$_GET['id']);

            if ($formularioHtml != ""){
                #Construimos un objeto de la clase Survey
                $SurClas = new SurveyClass((int)$_GET['id']);
                $formularioHtml = $SurClas->complementMobile($formularioHtml);
                $SurClas->exportZIP($formularioHtml,(int)$_GET['id']);
                $msg = "Exportado";
                exit;
            }
            $msg ="No se pudo construir el formulario";

        }else{
            $msg ="No llegó el id para editar el estudio";
        }
        echo $msg;
        #Se debe guardar la ruta ????
    }

    /**
    /*Procedimiento EXEC, que ejecuta insert sobre el formulario
    */
    function save(){

        //Creamos una instancia de nuestro "modelo"
        $survey = new Survey();

        $validacion = 0;

        if(isset($_POST)){

            #Eliminamos los atributos que no queremos que llegen a insertarse
            unset($_POST['btn-guardar']);

            foreach ($_POST as $key => $value) {
                #Validamos
                if($_POST['name_dev']==""){
                    $class = "alert alert-warning";
                    $msg ="No Se puede guardar, es necesario Name Developer ";
                    $href_back = "index.php?mod=Survey&controlador=Survey&accion=newForm";
                    $validacion = 1;
                    break;
                }
            }

            #Validar que name_dev no tenga espacios en blanco
            $_POST['name_dev'] = strtolower(str_replace(" ","_",$_POST['name_dev']));

            #Validar que el estilo cree espacioes en blanco
            $_POST['style'] = strtolower(str_replace("@"," ",$_POST['style']));


            // //Si no llega, le colocamos false
            // if(!isset($_POST['is_geopos'])){
            //     $_POST['is_geopos'] = 'f';
            // }else{
            //     $_POST['is_geopos'] = 't';
            // }
            //
            // //Si no llega, le colocamos false
            // if(!isset($_POST['is_geopos_require'])){
            //     $_POST['is_geopos_require'] = 'f';
            // }else{
            //     $_POST['is_geopos_require'] = 't';
            // }

            #Obtenemos si existe un nombre del proyecto
            $where = ["name_dev"=>$_POST['name_dev']];
            $etapa = $_POST['etapa'];
            $proceso = $_POST['proceso'];

            $name_dev = $survey->getOne("name_dev",$where);
            $exist= $survey->existSurveyByProcesoEtapa($etapa,$proceso);


            #Exeptuamos samples
            if($_POST['samples']==''){ $_POST['samples'] = 0; }

            if($validacion == 0){

                if ($name_dev === "" && !$exist ){

                    $save = $survey->insert($_POST);

                    if($save===true){

                        $class = "alert alert-success";
                        $msg ="Guardado con Exito";
                        $href_back = "index.php?mod=Survey&controlador=Survey&accion=tolist";

                    }else{
                        $class = "alert alert-danger";
                        $msg =$save;
                        $href_back = "index.php?mod=Survey&controlador=Survey&accion=newForm";
                    }

                }else{
                    $class = "alert alert-danger";
                    $msg ="No se puede crear el proyecto, ya existe un proyecto con el mismo name_dev >".$name_dev. " ó ya existe un survey para el proceso y etapa correspondiente";
                    $href_back = "index.php?mod=Survey&controlador=Survey&accion=newForm";
                }
            }

        }else{
            $class = "alert alert-danger";
            $msg ="No llegó ningun dato para agregar el estudio";
            $href_back = "index.php?mod=Survey&controlador=Survey&accion=newForm";
        }

        $respuesta['titulo'] = "Mensaje:";
        $respuesta['class'] = $class;
        $respuesta['msg'] = $msg;
        $respuesta['href_back'] = $href_back;
        //Finalmente presentamos nuestra plantilla
        $this->view->render("CrudMessage", $respuesta);
    }

    /**
    /*Procedimiento EXEC, que borra logicamente el formulario
    */
    function delete(){

        //Creamos una instancia de nuestro "modelo"
        $survey = new Survey();

        if(isset($_GET['id'])){

            #Construimos el array que queremos actualizar
            $arraySet = [
            "activo"=>"0"
            ];

            #Construimos el array que colocará condicional, no se permite ir nulo
            $arrayWhere = [
            "id"=>$_GET['id']
            ];
            #Envio los arrays para actualizar
            $delete = $survey->update('projects',$arraySet,$arrayWhere);

            if($delete){
                $class = "alert alert-success";
                $msg ="Eliminado con exito";
            }else{
                $class = "alert alert-warning";
                $msg = $delete;
            }
        }else{
            $class = "alert alert-danger";
            $msg ="No llegó el id para editar el estudio";
        }

        $respuesta['titulo'] = "Mensaje:";
        $respuesta['class'] = $class;
        $respuesta['msg'] = $msg;
        $respuesta['href_back'] = "index.php?mod=Survey&controlador=Survey&accion=tolist";

        //Finalmente presentamos nuestra plantilla
        $this->view->render("CrudMessage", $respuesta);

    }

    /**
    /*Procedimiento EXEC, que ejecuta update en el formulario
    */
    function update (){

        //Creamos una instancia de nuestro "modelo"
        $survey = new Survey();
        #$survey->tprint($_POST); exit;

        if(isset($_POST)){

            #Construimos el array que colocará condicional, no se permite ir nulo
            $arrayWhere = [
            "id"=>$_POST['id']
            ];

            #Eliminamos los atributos que no queremos que llegen a insertarse
            unset($_POST['btn-editar']);
            unset($_POST['id']);
            unset($_POST['samples']);

            #Exeptuamos samples
            //if($_POST['samples']==''){ $_POST['samples'] = 0; }

            if(isset($_POST['name_dev'])){
            #Validar que name_dev no tenga espacios en blanco
            $_POST['name_dev'] = strtolower(str_replace(" ","_",$_POST['name_dev']));
            }

            if(isset($_POST['style'])){
            #Validar que el estilo cree espacioes en blanco
            $_POST['style'] = strtolower(str_replace("@"," ",$_POST['style']));
            }


            // //Si no llega, le colocamos false
            // if(!isset($_POST['is_geopos'])){
            //     $_POST['is_geopos'] = 'f';
            // }else{
            //     $_POST['is_geopos'] = 't';
            // }
            //
            // //Si no llega, le colocamos false
            // if(!isset($_POST['is_geopos_require'])){
            //     $_POST['is_geopos_require'] = 'f';
            // }else{
            //     $_POST['is_geopos_require'] = 't';
            // }

            #Envio los arrays para actualizar
            $update = $survey->update('projects',$_POST,$arrayWhere);

            if($update){
                $class = "alert alert-success";
                $msg ="Editado con exito";
            }else{
                $class = "alert alert-warning";
                $msg = $update;
            }

        }else{
            $class = "alert alert-danger";
            $msg ="No llegó datos para editar";
        }

        $respuesta['titulo'] = "Mensaje:";
        $respuesta['class'] = $class;
        $respuesta['msg'] = $msg;
        $respuesta['href_back'] = "index.php?mod=Survey&controlador=Survey&accion=tolist";

        //Finalmente presentamos nuestra plantilla
        $this->view->render("CrudMessage", $respuesta);
    }

        /* Procedimiento Fornt Builder de Jquery*/
    function builder(){

        require 'survey/config.php';

        $dist =  'survey/assets/formBuilder/'.$config->get('formBuilderVersion').'dist';


        $respuesta['titulo'] = "Crear Formulario";
        $respuesta['dist'] = $dist;

        //Finalmente presentamos nuestra plantilla
        $this->view->render("FormBuilder", $respuesta);
    }

    /*  Procedimiento para clonar un proyecto  */
    function tclone(){

        //Instancia de las preguntas
        $survey = new Survey();

        //Instancia del proyecto
        $fields = new Fields();

        #Instanciamos el objeto Build
        $build = new BuildTable();

        //$survey->tprint($_GET); exit;

        if(isset($_GET['id'])){

            #Indicamos que campos deseamos, en que orden, con que alias y bajo que condiciones
            $where = ["id"=>$_GET['id']];

            //Obtengo la pregunta
            $datosFormulario = $survey->getAll(null,$where);
            $datosFormulario = $datosFormulario[0];

            $today_aux = date("YmdHis");
            $nameFormulario = $datosFormulario['name_dev'] = $datosFormulario['name_dev']."_".$today_aux;
            $name_table  = 'r_'.$nameFormulario;

            #Eliminamos los atributos que no queremos que llegen a insertarse
            unset($datosFormulario['id']);
            #$survey->tprint($datosFormulario);

            #Creamos o insertamos la nueva encuesta duplicada
            $save = $survey->insert($datosFormulario);
            //$save = true;

            if($save===true){

                $where = ["project_id"=>$_GET['id']];
                $preguntasFormulario = $fields->getAll(null,$where);
                //$survey->tprint($preguntasFormulario);  exit;

                #Obtenemos el nuevo ID
                $where = ["name_dev"=>$nameFormulario];
                $newID = $survey->getOne("id",$where);

                $array_campo = array();

                foreach ($preguntasFormulario as $key => $value) {
                    unset($value['idpk']);
                    unset($value['id']);
                    unset($value['field_date2']);
                    unset($value['fileld_date2']);
                    unset($value['poll_date']);
                    unset($value['field_save']);
                    unset($value['us_id']);

                    //Obtengo el nuevo ID
                    $value['project_id'] = $newID;

                    #Se establece los campos que se debe crear
                    $array_campo [$value['field_id']] ="character varying(2000)";

                    #Creamos o insertamos la nueva encuesta duplicada
                    $save = $fields->insert($value);
                }

                if ($msg = $build->createTable($name_table,$array_campo)){
                    #Se creo la tabla correctamente

                    #Ahora, relacionamos la tabla que acabamos de crear con la tabla de relaciones
                    if ($msg =  $build->setRelacion($newID,$name_table)) {
                        $class = "alert alert-success";
                        $msg =  "Encuesta duplicada con exito";
                    }else{
                        #No se pudo establecer relacion, Eliminar Tabla ?
                        $class = "alert alert-danger";
                        $msg =  "NO SE PUEDO ESTABLACER UNA RELACION ->".$msg;
                    }

                }else{
                    $class = "alert alert-danger";
                    $msg = "NO SE PUDO CREAR LA TABLA ".$name_table." >".$msg;
                }

            }else{
                $class = "alert alert-danger";
                $msg ="No se pudo duplicar";
            }

        }else{
            $class = "alert alert-danger";
            $msg ="No llegó el id para mostrar el estudio";
        }

        $href_back = "index.php?mod=Survey&controlador=Survey&accion=tolist";

        $respuesta['titulo'] = "Mensaje:";
        $respuesta['class'] = $class;
        $respuesta['msg'] = $msg;
        $respuesta['href_back'] = $href_back;

        //Finalmente presentamos nuestra plantilla
        $this->view->render("CrudMessage", $respuesta);

    }


}

?>
