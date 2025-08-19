<?php

/**
* Este archivo recibe el AJAX de todas las preguntas, en
* esta parte es recomendable hacer validaciones
*/
require_once "../../survey/class_ajax/SaveSurvey.class.php";

$ss = new SaveSurvey();

#Se Envia a Guardar
if($ss->save($_POST)){
   header('Location: http://pikontrol.infometrika.net/public/enviado.html');
}else{

}
