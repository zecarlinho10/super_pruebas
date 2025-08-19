<?php

//Incluimos el FrontController
$directorio="$ruta_raiz/survey2/";
require $directorio.'libs/Adodb.php';
require $directorio.'model/AbstractModel.php';
require $directorio.'class/Form.class.php';

class SurveyStatic extends AbstractModel{
  protected $table = "FIELDS";

  /**
  *Fields::getForm
  *Obtiene en formato HTML los formularios, estos dependen de la clase Fields
  *@author Cesar Buelvas
  */
  public function getForm($id,$btnEnviar=true){

    #Comprobamos que el proyecto tiene encuestas asociadas
    if (!$this->ifexistKey("project_id",$id)){
       return "Esta encuesta no tiene pregunas asignadas";
    }


    #Obtenemos las preguntas a construir
    $arrayPreguntas = $this->getQuestion($id);

    // $this->tprint($arrayPreguntas); exit;
    #Con el array de las preguntas, se comienza a construir las preguntas
    $form = new Form();
    return "
      <div>
        <label class='control-label' id='lbl_air_ultra'
          for='campo_air_ultra'>¿La siguiente PQRS está relacionada con la suspensión de operación de VIVA y /o ULTRA?  <font color='#FF0000'>*</font>
        </label>
      </div>
      <select name='air_ultra' id='air_ultra' data-error='Debe seleccionar un tipo de solicitud.'
        class='form-control field select maximun'   tabindex='3' onchange='checkAir_ultra()' required>
        <option value='1'>Si</option>
        <option value='0'>No</option>
      </select>
      <div id='viajes'>
        <div>
          <label class='control-label' id='lbl_air_ultra'
            for='campo_aerolinea'>Indique la aerolínea:  <font color='#FF0000'>*</font>
          </label>
        </div>
        <select name='aerolinea' id='aerolinea' data-error='Debe seleccionar una aerolinea.'
          class='form-control field select maximun'   tabindex='3' required>
          <option value='1'>Viva Air</option>
          <option value='2'>Ultra Air</option>
        </select>
        <div>
          <label class='control-label' id='lbl_reserva'
            for='reserva'>Indique el número de reserva: <font color='#FF0000'>*</font>
          </label>
        </div>
        <div>
          <input id='reserva' name='reserva' type='text'
                 class='form-control' size='10' maxlength='10' tabindex='4'  required/>
        </div>
        <div>
          <label class='control-label' id='lbl_relacion'
            for='campo_relacion'>Su PQRS esta relacionada con:  <font color='#FF0000'>*</font>
          </label>
        </div>
        <select name='relacion' id='relacion' data-error='Debe seleccionar una relacion.'
          class='form-control field select maximun'   tabindex='3' required>
          <option value='1'>No le informaron acerca de las novedades del vuelo</option>
          <option value='2'>No puede hacer uso del váucher</option>
          <option value='3'>No puede radicar su PQRS en los canales de atención de la aerolínea</option>
          <option value='4'>No ha recibido el reembolso del tiquete</option>
          <option value='5'>Se encuentra en el exterior y no ha recibido asistencia de la aerolínea</option>
          <option value='6'>Otro</option>
        </select>
        <span class='glyphicon form-control-feedback' aria-hidden='true'></span>
        <div class='help-block with-errors' ></div>
      </div>" .  $form->getHtmlForm($arrayPreguntas,$id,"",$btnEnviar);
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
         $rs->MoveNext();
        }
        return $arrayPreguntas;
    }

}

?>
