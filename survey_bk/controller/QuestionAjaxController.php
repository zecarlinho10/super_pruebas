<?php 
/**
*PARA METRIZACION DE PAGINACION
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/

/**
* Este archivo recibe el AJAX de todas las preguntas, en
* esta parte es recomendable hacer validaciones  
*/
require_once "../../survey/class_ajax/QuestionAjax.class.php";

//Incluyo opción para Paginar
try {

	    #Bloque para parametrizar la paginación por defecto.
	    if(!$_POST['idpk']){return 'No llego el id de la pregunta';}
	    if(!$_POST['idProyecto']){return 'No llego el id del proyecto';}
	    if(!$_POST['ocultar']){$_POST['ocultar']=false;}


		#PROCESO QUE SE INCLUYE EN LA CONSULTA PARA PAGINAR.
	    $idpk     = intval($_POST['idpk']);              //Page
	    $idProyecto = intval($_POST['idProyecto']);         //Limit
	    $ocultar    = $_POST['ocultar'];
	    
	//Incluyo opción para Paginar  
	try {

		$qA = new QuestionAjax(); 

		#Obtenemos la respuesta del paginador 
		$sql_response = $qA->updateViewQuestion($idpk,$idProyecto,$ocultar); 
		
		//Respondemos la data. 
		echo json_encode($sql_response);

	} catch (Exception $e) {
		echo json_encode("Error ".$e->getMessage());
	} 


} catch (Exception $e) {
	echo json_encode("Error ".$e->getMessage());
} 
  
   
?>