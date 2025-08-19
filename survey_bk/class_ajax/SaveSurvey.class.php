<?php
/**
* Clase que permite Guardar en el Formulario de una pregunta del formulario
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/
#require_once "../../survey/class/SaveSurvey.class.php";
require_once "../libs/Config.php";
require_once "../libs/AjaxAdodb.php";
require_once "../model/AbstractModel.php";

class SaveSurvey extends AbstractModel
{
	private $mensajePos = '';

	function save($camposVariables){



		if($_POST['id_encuesta']==0 or $_POST['id_encuesta']==''){
			die("El id de la encuesta no llegó al controlador");
		}

		$cc = $_POST['P4'];
		$md5Str = substr(md5(date('dmyhis')),0,5);
		if(!empty($_FILES)){
        foreach($_FILES as $key => $file) {
           // echo "<br>".$file['name'].", ". $file['type'].", ".$file['tmp_name'].", ".$file['size'];

           $pathFinal = "../../public/tmpImgs/".$_POST['id_encuesta']."_".$cc."_".$key."_".$md5Str."_".$file['name'];
            if (move_uploaded_file($file['tmp_name'], $pathFinal)) {
                // echo "El fichero es válido y se subió con éxito.  $pathFinal \n";
                $_POST[$key] = $pathFinal;
            } else {
                echo "¡Error no se pudo subir el archivo ".['name']." !\n";
            }

        }

       }

		#Validamos Geolocalización o Geoposición // Tambien en el controlador
		// $where = ["id"=>$_POST['id_encuesta']];
		// $is_geopos = self::getOne('is_geopos',$where,null,'projects');
		// $is_geopos_require = self::getOne('is_geopos_require',$where,null,'projects');
		//
		//
		// #Si tiene geolocalización
		// if ($is_geopos=='t') {
		// 	if ($is_geopos_require=='t') {
		// 		if(self::validateGeopost($_POST['_geolocation'])==false){
		// 			die('Geolocalización requerida : <br> '.$this->mensajePos);
		// 		}
		// 	}
		// }else{
		// 	#Si no tiene geolocalización, directamente omitimos el campo
		// 	unset($_POST['_geolocation']);
		// }

		#self::tprint($_POST); exit;

		#Obtenemos el Nombre de la tabla a alterar
		$select = ["name_table"];
		$where = ["id_proyecto"=>$_POST['id_encuesta']];
		$name_table = self::getAll($select,$where,null,'tbl_table_survey');
		$name_table = $name_table[0]['name_table'];

		#Obtenemos la ip de los usuarios
		$ip_usuario = self::getRealIP();
		$_POST['_ip_user'] = $ip_usuario;

		if ($name_table != "" and $name_table != "N"){
			#Eliminamos los valores que no deseamos del post
			unset($_POST['id_encuesta']);


			#Recorremos los post y verificamos que alguno no sea un array, en ese caso se descompone mediante espacios
			foreach ($_POST as $key => $value) {
				if (is_array($value)) {
					$newValue = "";
					#Convertimos este array en espacios en blanco
					foreach ($value as $key2 => $value2) {
						#echo "->".$value2;
						$newValue .= $value2." ";
					}
					$newValue = trim($newValue);
					#Asignamos el nuevo valor, ya no en forma de array
					$_POST[$key]=$newValue;
				}
			}
			// self::tprint($_POST); exit;
			#Insertamos en la tabla, el campo que tenemos
			if(!self::insert($_POST,$name_table)){
				return "No se puede insertar en la tabla ".$name_table;
			}
		}else{
			return "No se encontro nombre de la tabla - Imposible alterar";
		}
		return true;
	}

	/**
	* Procedimiento que me permite obtener la ipreal del usuario
	*/
	function getRealIP() {
		if (!empty($_SERVER['HTTP_CLIENT_IP']))
			return $_SERVER['HTTP_CLIENT_IP'];

		if (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))
			return $_SERVER['HTTP_X_FORWARDED_FOR'];

		return $_SERVER['REMOTE_ADDR'];
	}

	/* Si el geoposicionamiento esta activo y ademas es requerido */
	function validateGeopost($geolocation){

		switch ($geolocation) {
		case '':
			$this->mensajePos = 'No se obtuvo ninguna localización. <br> Favor recargar la pagina';
			return false;
			break;
		case 'No se ha permitido el acceso a la posición del usuario.':
			$this->mensajePos = 'No se ha permitido el acceso a la posición del usuario.';
			return false;
			break;
		case 'No se ha podido acceder a la información de su posición.':
			$this->mensajePos = 'No se ha podido acceder a la información de su posición.';
			return false;
			break;
		case 'El servicio ha tardado demasiado tiempo en responder.':
			$this->mensajePos = 'El servicio ha tardado demasiado tiempo en responder.';
			return false;
			break;
		case 'Error desconocido.':
			$this->mensajePos = 'Error desconocido.';
			return false;
			break;
		case 'Su navegador no soporta la API de geolocalización.':
			$this->mensajePos = 'Su navegador no soporta la API de geolocalización.';
			return false;
			break;
		default:
			$this->mensajePos = '';
			return true;
			break;
		}

	}

}
