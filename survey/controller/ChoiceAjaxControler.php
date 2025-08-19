<?php 
/**
*PARA METRIZACION DE PAGINACION
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 13/03/2017
*/

/**
* Este archivo recibe el AJAX de todas las preguntas, en
* esta parte es recomendable hacer validaciones  
*/
require_once "../../survey/class_ajax/GenericAjax.class.php";

//Incluyo opción para Paginar
try {

	#Gestiono las Variables Imagenes
	if (isset($_FILES)){
		//var_dump($_FILES);exit;
		foreach ($_FILES as $key => $value) {
			#var_dump($key); exit;
				if ($value['error']==0) {
				$extencion = end(explode(".", $value['name']));
				#Cambiamos el Nombre
				$_FILES[$key]['name'] = $key.'.'.$extencion; 

				#Subimos Al Servidor 
				$directorio="../img/choices"; 
				$archivo=$_FILES[$key]['tmp_name']; 
				$nombrearchivo=$_FILES[$key]['name']; 
				
				move_uploaded_file($archivo, $directorio."/".$nombrearchivo);
			}
		}
	}

	#Gestiono las Variables
	if (isset($_POST)){

	$list_name = strtolower( str_replace(" ","_", $_POST['nameSelector']) );
	$description = $_POST['descriptSelector'];

            //Si no llega, le colocamos false
            if(!isset($_POST['genericSelector'])){
                $generic ='f';
                $project_id = $_POST['idProyecto'];
            }else{
               $generic = 't';
               $project_id = 0;
            }
   #Dejo sin asignar las variables conocidas
   unset($_POST['nameSelector']);
   unset($_POST['descriptSelector']);
   unset($_POST['genericSelector']);
   unset($_POST['idProyecto']);

   $sql = 'INSERT INTO CHOICES (list_name,description,generic,project_id,image,list_value,list_label) VALUES ';

   /*REORDENAMOS VALORESS*/
   foreach ($_POST as $key => $value) {
		$porc = explode("t", $key);

		$idImage = "Ft".$porc[1];
		if (isset($_FILES[$idImage])) {
			if ($_FILES[$idImage]['error']==0) {
				$valores[$porc[1]]['image'] = $_FILES[$idImage]['name'];
			}else{
				$valores[$porc[1]]['image'] = '';
			}
		}

		$valores[$porc[1]][$porc[0]] = $value; 
    }

    #Armamos el Resto del SQL;
    $sqlValue = '';
    foreach ($valores as $key => $value) {

	$sqlValue .= "('".strtolower($list_name)."','".$description."','".$generic."',".$project_id.","; 

    	foreach ($value as $key2 => $value2) {
    		$sqlValue .= "'".$value2."',";
    	}
    	$sqlValue = trim($sqlValue, ',');
    	$sqlValue .= "),"; 
    }
    $sqlValue = trim($sqlValue, ',');

	//Fucionamos
    $sql = $sql.$sqlValue.";";

	}


	//Incluyo opción para Paginar  
	try {

		$gA = new GenericAjax(); 

        $where = ['list_name'=>$list_name];
        $exitsProject = $gA->getOne('id',$where);

        if ($exitsProject > 0){
        	$sql_response[0]=false;
        	$sql_response[1]='Ya existe un selector con este id';

        }else{

	        #Obtenemos la respuesta del paginador 
			$rs = $gA->execute($sql);

			
			if ($rs) {
				$sql_response[0]=true;
			}else{
				$sql_response[0]=false;
				$sql_response[1]='Insercion Fallida';
			}
			
			//Respondemos la data. 
			echo json_encode($sql_response);

        }


	} catch (Exception $e) {
		echo json_encode("Error ".$e->getMessage());
	} 


} catch (Exception $e) {
	echo json_encode("Error ".$e->getMessage());
} 

   
?>