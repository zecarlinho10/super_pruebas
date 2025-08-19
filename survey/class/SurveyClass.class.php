<?php 
/**
*@author Cesar Buelvas
*@mail cejebuto@gmail.com
*@date 01/02/2017
*/
class SurveyClass extends Form
{
	private $idSurvey;
	private $arrayRecursosCss;
	private $arrayRecursosJs;

	function __construct($id)
	{
		$this->idSurvey = $id;
		
	}
	/**
	* Procedimiento que construye un html en estado publico
	**/
	function complementMobile($formularioHtml){
		$db = new AbstractModel();
		#$db->tprint($formularioHtml); exit;


		#key funciona como origen y value como destino
		$arrayRecursosCss = [
		"public/assets/css/bootstrap-3.3.6/bootstrap.min.css",
		"public/assets/css/font-awesome-4.5.0/font-awesome.min.css",
		"public/assets/css/highlight.css",
		"public/assets/css/base.css",
		"public/assets/css/custom.css"
		];

		$arrayRecursosJs = [
		"public/assets/js/jquery/1.11.3/jquery.min.js",
		"public/assets/js/bootstrap/3.3.6/js/bootstrap.min.js",
		"public/assets/js/highlight.pack.js",
		"public/assets/js/base.js"
		];

		#Establecemos los recursos , indispensables para copiar a carpeta de destino
		$this->arrayRecursosCss = $arrayRecursosCss;
		$this->arrayRecursosJs = $arrayRecursosJs;

		#Iniciamos la variable que guardara el html
		$html = "";
		#Cabecera
		$html .= '
<html>
<head>
<title>Estudio</title>';
	foreach ($arrayRecursosCss as $value) {
		$value = basename($value);
		$html .= '<link href="assets/'.$value.'" rel="stylesheet">'."\n";
	}
$html .='
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
</head>
<body>
	<div class="container-fluid">';
	#Cuerpo o formulario
	$html .= $formularioHtml;

	#footer
	$html .= '
</div>
</body>
';
	foreach ($arrayRecursosJs as $value) {
		$value = basename($value);
		$html .= '<script src="assets/'.$value.'"></script>'."\n";
	}
$html .= '	
</html>';

return $html;

#echo '<textarea name="codigo" rows="200" cols="200" >'.$html.'</textarea> ';
#exit;

	}
	/**
	* Procedimiento que exporta un archivo HTML
	**/
	public function exportZIP($formularioHtml,$idSurvey=0){


		#Como se manejan archivos se depuran con todos los errores y advertencias
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);

		#Asignamos un identificador unico al nombre
		if ($idSurvey==0){
			$id = "N_".date("YmdHis");
		}else{
			$id = $idSurvey."_".date("YmdHis");
		}

		#Establecesmo el nombre del zip
		$nameZip = $id.".zip";

		
		// Estructura de la carpeta deseada
		$structureAssets = "survey/exporthtml/".$id."/assets/";
		$structure = dirname($structureAssets);

			
		// Para crear una structure anidada se debe especificar
		// el parámetro $recursive en mkdir().
		if(!mkdir($structureAssets, 0777, true)) {
			echo "<b style='color:red'>No se pudo crear el directorio : $structureAssets</b>";
		    die();
		}

		$fileHtml= $structure."/index.html";

		#Si no existe el fichero, lo intenta crear
        if (!file_exists($fileHtml)) {
		    $file = fopen($fileHtml, "a+");
		    if(!$file){
		    	echo "<b style='color:red'>No se pudo crear el fichero</b>";
		    	die();
		    }
		}

		#Se crea el archivo html
		$html = $formularioHtml;
		if(!file_put_contents($fileHtml, $html)){
			echo "<b style='color:red'>Error</b>";
			die();
		}

		#Copiamos todos los archivos necesarios CSS, si estos existen
		if (is_array($this->arrayRecursosCss)){
			foreach ($this->arrayRecursosCss as $origen ) {
				$this->copyFile($origen, $structureAssets);
			}
		}

		#Copiamos todos los archivos necesarios JS, si estos existen
		if (is_array($this->arrayRecursosJs)){
			foreach ($this->arrayRecursosJs as $origen ) {
				$this->copyFile($origen, $structureAssets);
			}
		}


		//creamos una instancia de ZipArchive
		$zip = new ZipArchive();
		$dirDownload = "";
		#Se abre el directorio /survey/exporthtml, quitandole una ruta a structure, de esta forma
		#construir el zip en este directorio
		if ($zip->open(dirname($structure)."/".$nameZip, ZIPARCHIVE::CREATE) === true) {
		  self::addZip($structure, $zip);
		  $zip->close();

		  $dirDownload = dirname($structure)."/".$nameZip;

		  //Hasta aqui el archivo zip ya esta creado
		  //Verifico si el archivo ha sido creado
		  if (!file_exists($dirDownload)) {
		    die("<b style='color:red'> Error, archivo zip no ha sido creado!! </b>");
		  }

		}

		#Eliminamos la carpeta del servidor
		if (!self::deleteDirectory($structure)){
			die("<b style='color:red'> No se pudo eliminar el directorio </b>");
		};

		#Descargamos el archivo
		self::downloadFile($dirDownload);

		if (!self::deleteDirectory($dirDownload)){
			die("<b style='color:red'> No se pudo eliminar el zip </b>");
		};

	}

	/**
	* Eliminar directodios
	*/
	function deleteDirectory($dir) {
    if (!file_exists($dir)) {
        return true;
    }

    if (!is_dir($dir)) {
        return unlink($dir);
    }

    foreach (scandir($dir) as $item) {
        if ($item == '.' || $item == '..') {
            continue;
        }

        if (!self::deleteDirectory($dir . "/" . $item)) {
            return false;
        }

    }
    return rmdir($dir);
	}

	/**
	*Forzamos la descarga del archivo con jquery, no permite por headers
	*/
	function downloadFile($dirDownload){
		if ($dirDownload != ""){
			$dirDownload = "<iframe style='display:none;' src='".$dirDownload."'></iframe>";
			echo '<div id = "a"></div>';
			echo '<script language="javascript">$("#a").append("'.$dirDownload.'");
			$(document).ready(function () {
				window.setTimeout(function(){
                 		window.close();
                  }, 600);
			});
			</script>';
		}else{
			die("<b style='color:red'> Favor Espeficique una ruta </b>");
		}
	}

	function copyFile($origen, $destino, $patron = "*.*")
	{
		#Como se manejan archivos se depuran con todos los errores y advertencias
		ini_set('display_errors', 1);
		ini_set('display_startup_errors', 1);
		error_reporting(E_ALL);

	   if (!file_exists($origen))
	   {
	      die("El archivo $origen no existe");
	   }

	   if (!is_dir($destino))
	   {
	      $exito = mkdir($destino, 0777, true);
	      if (!$exito)
	      {
	         die("<b style='color:red'> El directorio $destino no existe y no se pudo crear.</b>");
	      }
	   }

	   #Obtenemos el nombre del archivo
	   $filename = basename($origen);
	   if (!copy($origen, $destino . $filename)) {
	    	die($filename . "no se pudo copiar en "  . $destino);
	    }
	   return true;
	}

	/* primero creamos la función que hace la magia
	 * esta funcion recorre carpetas y subcarpetas
	 * añadiendo todo archivo que encuentre a su paso
	 * recibe el directorio y el zip a utilizar 
	 */
	function addZip($dir, $zip) {
	  $dir .= "/";
	  //verificamos si $dir es un directorio
	  if (is_dir($dir)) {
	    //abrimos el directorio y lo asignamos a $da
	    if ($da = opendir($dir)) {
	      //leemos del directorio hasta que termine
	      while (($archivo = readdir($da)) !== false) {
	      	$fileOrDirectory = $dir.$archivo;
	      	#echo "<br> >". $fileOrDirectory;
		        /*Si es un directorio imprimimos la ruta
		         * y llamamos recursivamente esta función
		         * para que verifique dentro del nuevo directorio
		         * por mas directorios o archivos
		         */
		        if (is_dir($fileOrDirectory) && $archivo != "." && $archivo != "..") {
		          # echo "<strong> <br> Añadiendo directorio: $dir$archivo</strong><br/>";
		          self::addZip($fileOrDirectory,$zip);

		          /*si encuentra un archivo imprimimos la ruta donde se encuentra
		           * y agregamos el archivo al zip junto con su ruta 
		           */
		        } elseif (is_file($fileOrDirectory) && $archivo != "." && $archivo != "..") {
		          #echo " <br> Agregando archivo: $dir$archivo <br/>";
		        	
		        	#Seleccionamos el nombre que queremos
		        	$array = explode("/",$fileOrDirectory);
		        	unset($array[0],$array[1],$array[2]);
		        	$nameDirectory =implode("/",$array);

		          $zip->addFile($fileOrDirectory, $nameDirectory);
		        }
	      }
	      //cerramos el directorio abierto en el momento
	      closedir($da);
	    }else{ 
	    	die("No se pudo abrir"); 
	    }
	  }else{
	  	die("No es un directorio valido : $dir");	
	  }
	}


} 
?>