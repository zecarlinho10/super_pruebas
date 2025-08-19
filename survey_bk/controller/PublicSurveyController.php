<?php
/*
* Se crea controlador para encuestas
* Todos los modelos ya estan carcados
*/
echo $ruta_raiz;
require_once $ruta_raiz.'/survey/libs/PublicAdodb.php';

require_once $ruta_raiz.'/survey/model/AbstractModel.php';
require_once $ruta_raiz.'/survey/model/Fields.model.php';
require_once $ruta_raiz.'/survey/model/Survey.model.php';
require_once $ruta_raiz.'/survey/class/Form.class.php';

class PublicSurveyController
{
    #public $idSurvey;
    public $passwordEncript;
      function __construct()
    {

        //Creamos una instancia de nuestro mini motor de plantillas
        #$this->idSurvey = $idSurvey;
        $this->passwordEncript = 'Ae56*ft2';

    }

    // public function getGeoreff($idSurveyE){
    //
    //     //Creamos una instancia de nuestro "modelo"
    //     $survey = new Survey();
    //
    //     if(isset($idSurveyE)){
    //
    //         #Desencriptar numero
    //         $idSurvey = self::desencriptar($idSurveyE);
    //
    //         #Indicamos que campos deseamos, en que orden, con que alias y bajo que condiciones
    //       //  $campos = ['is_geopos'];
    //         $where = ["id"=>$idSurvey];
    //
    //         //Le pedimos al modelo todas las encuestas que cumplan los criterios
    //         $datosEncuesta = $survey->getAll($campos,$where);
    //
    //         #Validamos Geolocalización o Geoposición // Tambien en el controlador
    //       //  $is_geopos = $datosEncuesta[0]['is_geopos'];
    //
    //         #echo "@>".$is_geopos; exit;
    //
    //
    //         #Si tiene geolocalización
    //         if ($is_geopos=='t') {
    //             $script_geopos = 't';
    //         }else{
    //             $script_geopos = 'f';
    //         }
    //
    //     }else{
    //         return $formulario ="No llegó el id para mostrar el estudio";
    //     }
    //     return $script_geopos;
    // }

    public function showForm($idSurveyE){
        //Creamos una instancia de nuestro "modelo"

        $fields = new Fields();
        if(isset($idSurveyE)){

            #Desencriptar numero
            $idSurvey = self::desencriptar($idSurveyE);

            #$idSurvey = $idSurveyE;
            # Se va quemar el idSurvey que es del formulario de la opcion anidada a radicacion (Facturacon ECA)
//$idSurvey=116;
            #Obtenemos el formulario correspondiente dependiendo el ID que llege.
            $formulario =$fields->getForm((int)$idSurvey);


        }else{
            $formulario ="No llegó el id para mostrar el estudio";
        }
        return $formulario;
    }

    public function getTitle($idSurveyE){
     //Creamos una instancia de nuestro "modelo"

        $fields = new Fields();
        //echo $fields;
        if(isset($idSurveyE)){
            #Desencriptar numero
            $idSurvey = self::desencriptar($this->idSurvey);
            #$idSurvey = $idSurveyE;
            # Se va quemar el idSurvey que es del formulario de la opcion anidada a radicacion (Facturacon ECA)
    $idSurvey=116;
            $where = ["id"=>(int)$idSurvey];
            #Obtenemos el Titulo correspondiente dependiendo el ID que llege.


            $Titulo =$fields->getOne('name',$where,'','projects');
        }else{
            $Titulo ="# Error #";
        }
        return $Titulo;
    }

   public function desencriptar($idSurveyE){
        //Creamos una instancia de nuestro "modelo"
        $fields = new Fields();
        $idSurveyE = base64_decode($idSurveyE);
        $idSurveyArray = $fields->dscr($idSurveyE,$this->passwordEncript);
        $idSurvey = explode( ':', $idSurveyArray );
        return $idSurvey[1];
    }


   public function encriptar($idSurvey){

        //Creamos una instancia de nuestro "modelo"
        $fields = new Fields();
        $idSurveyE =  $fields->encr('Identificador:'.$idSurvey.':Encripted',$this->passwordEncript);
        return base64_encode($idSurveyE);
    }

}

?>
