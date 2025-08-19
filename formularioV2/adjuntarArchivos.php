<?php
/*
 *
 * @ Multiple File upload script.
 *
 * @ Can do any number of file uploads
 * @ Just set the variables below and away you go
 *
 * @ Author: Kevin Waterson
 * @ Modified: Sebastian Ortiz V. 2012
 * @copywrite 2008 PHPRO.ORG
 *
 */

/*** an array to hold messages ***/

class Uploader {

	public $messages = array();
	public $log_activo = false;
	public $FILES = array();
	public $subidos = array();
	public $sha1sums = array();
	public $sizes = array();
	public $nombreOrfeo = array();
	public $upload_dir= "../bodega/tmp/";
	public $bodega_dir= "../bodega/";
	public $listadoImprimible = "";
	public $tieneArchivos = false;

  public function __construct($FilesList){
	include_once "../config.php";
	
	$this->log_activo = $log_upload_ventanilla_unica;
	//var_dump($FileList);
    $this->FILES = $FileList;
  }

	public function Uploader($FilesList){
		$this->FILES = $FileList;
	}

	public function adjuntarYaSubidos(){
		$iAnexo=0;

		$archivos = $this->subidos["userfile"];
		if(isset($_SESSION["fileAnexos"])){
		foreach ($archivos as $archivosSubidos) {

			if(is_file($archivosSubidos["name_tmp"])){

			  $iAnexo++;
			  $error=0;
			}else{
				$error=1;
			}
		}

		}
	if($iAnexo<=0){
			$this->tieneArchivos = false;
			return false;
		}else{
			$this->tieneArchivos = true;
			$this->listadoAdjuntosConHashesYaSubidos();
			return true;
		}
	}
	//Deprecated Ya no se usa por que se suben con FineUploader
	public function adjuntarArchivos(){
		$error = 0;
		//error_reporting(E_ALL);
		/*** the upload directory ***/

		/*** the maximum filesize from php.ini ***/
		$ini_max = str_replace('M', '', ini_get('upload_max_filesize'));
		$upload_max = $ini_max * 1024 * 1024;
		$max_file_size  = 5242880;
		/* Added to support a maximun upload size adding all individual file sizes */
		$uploaded_size = 0;
		/*** check if a file has been submitted ***/
		if(isset($this->subidos['userfile'][0]['name_tmp']) && $this->subidos['userfile'][0]['name_tmp']=="")
		{

		  	return true;
		}
    if(isset($this->FILES['userfile'][0]['name_tmp']))
		{
			/** loop through the array of files ***/
			for($i=0; $i <= count($this->subidos['userfile'])-1;$i++)
			{
				// check if there is a file in the array
				if($this->FILES['userfile'][$i]['size'] + $uploaded_size > $upload_max)
				{
					$this->messages[] = "Los archivos superan el m&aacute;ximo permitido $upload_max php.ini limit (20M)<HR>";
					$error += 1;
				}
				// check the file is less than the maximum file size
				elseif($this->FILES['userfile'][$i]['size'] > $max_file_size)
				{
					$this->messages[] = "El archivo supera el m&aacute;ximo permitido $max_file_size limit (5M)<HR>";
					$error += 1;
				}	else{
					// Copiar los archivos a un directorio temporal mientras se obtiene un numero de radicado para asociarlos.
					if(@copy($this->FILES['userfile'][$i]['name_tmp'],$this->upload_dir.'/'.basename($this->FILES['userfile'][$i]['name_tmp'])))
					{
						/*** give praise and thanks to the php gods ***/
						$this->messages[] = $this->FILES['userfile'][$i]['name'].' uploaded';
						$uploaded_size += $this->FILES['userfile'][$i]['size'];
						$this->calcularSHA1SumAnexos(basename($this->FILES['userfile'][$i]['name_tmp']));
					}
					else
					{
						/*** an error message ***/
						$this->messages[] = 'Uploading '.$this->FILES['userfile'][$i]['name'].' Failed';
						$error += 1;
					}
				}
			}
			if($error > 0){
				return false;
			}else{
				$this->tieneArchivos = true;
				$this->listadoAdjuntosConHashes();
				return true;
			}
		}
	}

	public function calcularSHA1SumAnexos($fileName){
		$this->sha1sums[] = sha1_file($fileName);
		$this->sizes[] = intval(filesize($fileName)/1024);
	}

	public function listadoAdjuntosConHashes(){
		if(!$this->tieneArchivos)
		{

			$this->listadoImprimible = "No se adjunta ningún archivo\n";
			return;
		}
		$this->listadoImprimible = "Se adjuntan los siguientes archivos:\n";
		for($i=0; $i <= (count($this->FILES['userfile']))-1;$i++)
		{
			if(strlen($this->FILES['userfile'][$i]['name_tmp']) == 0){
				// continue;
			}
			$this->listadoImprimible .= ($i+1).". " . $this->FILES['userfile'][$i]['name'] ." (sha1sum: " . $this->sha1sums[$i].")\n";
		}


	}
	public function listadoAdjuntosConHashesYaSubidos(){
		if(isset($this->subidos["userfile"]) and sizeof($this->subidos["userfile"])==0)
		{

			$this->listadoImprimible = "No se adjunta ningún archivo\n";
			return;
		}
		$this->listadoImprimible = "Se adjuntan los siguientes archivos:\n";

		for($i=0; $i <= (count($this->subidos["userfile"])-1);$i++)
		{
    	$this->calcularSHA1SumAnexos($this->subidos["userfile"][$i]["name_tmp"]);
			$this->listadoImprimible .= ($i+1).". " . $this->subidos["userfile"][$i]["name"] ." \tsha1sum: " . $this->sha1sums[$i]."\n";
		}

	}
	public function moverArchivoCarpetaBodega($numrad){
		if(!$this->tieneArchivos)
		{
			return;
		}
		//Si todo fue bien entonces mover los archivos de la carpeta temporal a  bodega.
		for($i=0; $i <= (count($this->FILES['userfile'])-1);$i++)
		{
			if(strlen($this->FILES['userfile'][$i]['name_tmp']) == 0){
				continue;
			}
			$extension = end(explode('.',$this->FILES['userfile']['name'][$i]));
			//Bug fix si el archivo no tiene extensión.
			$extension = $extension?'.'.$extension:'';
			$this->nombreOrfeo[$i] = $numrad.'_'.substr('00000'. ($i) , -5).$extension;
			if(@rename($this->upload_dir.'/'.basename($this->FILES['userfile']['name_tmp'][$i]),$this->bodega_dir.'/'.$this->nombreOrfeo[$i])){
				if ($this->log_activo == true) {				
					$fp = fopen($this->upload_dir."/log_anexos_ventanilla_unica.log", "w+");
					fwrite($fp, "\n----------------------------------------");
					fwrite($fp, "\n Exito Función moverArchivoCarpetaBodega");
					fwrite($fp, "\nRadicado: ".$numrad);
					fwrite($fp, "\nUpload Dir: ".$this->upload_dir);
					fwrite($fp, "\nBodega Dir: ".$this->bodega_dir);
					fwrite($fp, "\nTmp Nombre: ".$this->FILES['userfile']['name_tmp'][$i]);
					fwrite($fp, "\nNombre Orfeo: ".$this->nombreOrfeo[$i]);
					fwrite($fp, "\nExtension: ".$extension);
					fwrite($fp, "\n----------------------------------------");
					fclose($fp);
				}
				echo "Archivo movido exitoso (".$this->nombreOrfeo[$i].")";
			}else {
				if ($this->log_activo == true) {				
					$fp = fopen($this->upload_dir."/log_anexos_ventanilla_unica.log", "w+");
					fwrite($fp, "\n----------------------------------------");
					fwrite($fp, "\n Error Función moverArchivoCarpetaBodega");
					fwrite($fp, "\nRadicado: ".$numrad);
					fwrite($fp, "\nUpload Dir: ".$this->upload_dir);
					fwrite($fp, "\nBodega Dir: ".$this->bodega_dir);
					fwrite($fp, "\nTmp Nombre: ".$this->FILES['userfile']['name_tmp'][$i]);
					fwrite($fp, "\nNombre Orfeo: ".$this->nombreOrfeo[$i]);
					fwrite($fp, "\nExtension: ".$extension);
					fwrite($fp, "\n----------------------------------------");
					fclose($fp);
				}
				echo "Error moviendo a destino final (".$this->nombreOrfeo[$i].")";
			}
		}
	}
	public function moverArchivoCarpetaBodegaYaSubidos($numrad){
		if(!$this->tieneArchivos)
		{
			return;
		}
		//Si todo fue bien entonces mover los archivos de la carpeta temporal a  bodega.
		for($i=0; $i <= (count($this->subidos["userfile"])-1);$i++)
		{
			if(strlen($this->subidos["userfile"][$i]["name_tmp"]) == 0){
			  //	continue;
			}
			$extension = end(explode('.',$this->subidos["userfile"][$i]["name"]));
			//Bug fix si el archivo no tiene extensión.
			$extension = $extension?'.'.$extension:'';
			$this->nombreOrfeo[$i] = $numrad.'_'.substr('00000'. ($i+1) , -5).$extension;

			if(@rename	($this->subidos["userfile"][$i]["name_tmp"], $this->bodega_dir.'/'.$this->nombreOrfeo[$i]) ){
				//echo "<br>Archivo movido exitoso";
				if ($this->log_activo == true) {
					$fp = fopen($this->upload_dir."/log_anexos_ventanilla_unica.log", "w+");
					fwrite($fp, "\n----------------------------------------");
					fwrite($fp, "\n Exito Función moverArchivoCarpetaBodegaYaSubidos");
					fwrite($fp, "\nRadicado: ".$numrad);
					fwrite($fp, "\nUpload Dir: ".$this->upload_dir);
					fwrite($fp, "\nBodega Dir: ".$this->bodega_dir);
					fwrite($fp, "\nTmp Nombre: ".$this->subidos["userfile"][$i]["name_tmp"]);
					fwrite($fp, "\nNombre Orfeo: ".$this->nombreOrfeo[$i]);
					fwrite($fp, "\nExtension: ".$extension);
					fwrite($fp, "\n----------------------------------------");
					fclose($fp);
				}
			}	else {
				if ($this->log_activo == true) {
					$fp = fopen($this->upload_dir."/log_anexos_ventanilla_unica.log", "w+");
					fwrite($fp, "\n----------------------------------------");
					fwrite($fp, "\n Error Función moverArchivoCarpetaBodegaYaSubidos");
					fwrite($fp, "\nRadicado: ".$numrad);
					fwrite($fp, "\nUpload Dir: ".$this->upload_dir);
					fwrite($fp, "\nBodega Dir: ".$this->bodega_dir);
					fwrite($fp, "\nTmp Nombre: ".$this->subidos["userfile"][$i]["name_tmp"]);
					fwrite($fp, "\nNombre Orfeo: ".$this->nombreOrfeo[$i]);
					fwrite($fp, "\nExtension: ".$extension);
					fwrite($fp, "\n----------------------------------------");
					fclose($fp);
				}
				//echo "";
				//echo "<br>Error moviendo a destino final" . $this->bodega_dir.'/'.$this->nombreOrfeo[$i];
			}
		}
	}
}
?>
