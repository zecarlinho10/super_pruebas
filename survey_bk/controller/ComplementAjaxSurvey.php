<?php 
/**
* Este archivo recibe el AJAX de todas las preguntas, en
* esta parte es recomendable hacer validaciones  
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/
require_once "../../survey/class_ajax/ComplementAjaxSurvey.class.php";

$ca = new ComplementAjaxSurvey();

	
	$option = $_POST['option'];
	unset($_POST['option']);

	switch ($option) {
		case 'refresSelect':
			//echo 'refresSelect';
			#Se Envia a Guardar
			echo json_encode( $ca->refresSelect() );
			break;
		
		default:
			echo ' NINGUNA OPCION VALIDA ';
			break;
	}
	