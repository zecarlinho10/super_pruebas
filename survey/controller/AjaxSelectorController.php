<?php 

/**
* Este archivo recibe el AJAX de todas las preguntas, en
* esta parte es recomendable hacer validaciones 
*/
require_once "../../survey/class_ajax/AjaxSelectorController.class.php";

$aSC = new AjaxSelectorController();

	$sqlE = $_POST['sql'];
	$value = $_POST['valor'];
	$whereFinal = $_POST['whereFinal'];

	#Se Envia a Guardar
	$retorno = $aSC->getValueFilterSelect($sqlE,$value,$whereFinal);

	echo json_encode($retorno);

