<link href='https://fonts.googleapis.com/css?family=Titillium+Web:400' rel='stylesheet' type='text/css'>
<?php
  /**
   * Modulo de Formularios Web para atencion a Ciudadanos.
   * @autor Jairo Losada Correlibre.org
   * @author Correlibre.org
   * @fecha 2019/08
   * @Fundacion CorreLibre.org
   * @licencia GNU/GPL V3
   *
   * Se tiene que modificar el post_max_size, max_file_uploads, upload_max_filesize
   */
  $iSql = "SELECT id, sgd_cadd_id, sgd_cadd_nombrearchivo, sgd_cadd_descripcion,
                  sgd_cadd_tipossoportados, sgd_cadd_ayuda
          FROM sgd_cadf_caddarchivos
          WHERE SGD_CADD_ID=$ultimoIdTema";
  //$db->conn->debug = true;
  $rs = $db->conn->Execute($iSql);
  if($rs){
    $iFile=0;
    while(!$rs->EOF){
      $fileNombreArchivo = $rs->fields["SGD_CADD_NOMBREARCHIVO"];
      $fileId            = $rs->fields["SGD_CADD_ID"];
      $fileDescripcion   = $rs->fields["SGD_CADD_DESCRIPCION"];
      $fileTiposSoportados = $rs->fields["SGD_CADD_TIPOSSOPORTADOS"];
      $fileAyuda         = $rs->fields["SGD_CADD_AYUDA"];

  $ruta_raiz = "..";

  if (!function_exists(return_bytes)){
    // Retorna la cantidad de bytes de una expresion como 7M, 4G u 8K.
    function return_bytes($val){
      $val = trim($val);
      $ultimo = strtolower($val{strlen($val)-1});
      switch($ultimo){
        // El modificador 'G' se encuentra disponible desde PHP 5.1.0
        case 'g': $val *= 1024;
        case 'm': $val *= 1024;
        case 'k': $val *= 1024;
      }
      return $val;
    }
  }
  $post_max_size = ini_get('post_max_size');
  $tamano_archivo = ini_get('upload_max_filesize');
  $tamano_archivo_bytes = return_bytes(ini_get('upload_max_filesize'));

?>

<style type="text/css">
  #container-<?=$iFile?> {
  	width: 80%;
  	margin: 20px auto;
  }

  #upload-choose-container-<?=$iFile?> {

  }

  #upload-file-<?=$iFile?> {
  	display: none;
  }

  button {
  	background-color: white;
  	color: #336699;
  	border: 2px solid #336699;
  	font-family: inherit;
  	outline: none;
  	min-width: 10px;
  	padding: 5px 10px;
  	font-size: inherit;
  	border-radius: 2px;
  	cursor: pointer;
  }

  #choose-upload-button-<?=$iFile?> {
  	margin: 0 auto;
  }

  #upload-file-final-container-<?=$iFile?> {
  	display: none;
  	text-align: left;
  }

  #file-name-<?=$iFile?> {
  	color: #336699;
  	//display: inline-block;
  	vertical-align: middle;
  }

  #upload-button-<?=$iFile?> {
  	display: inline-block;
  	vertical-align: middle;
  	margin: 0 10px;
  }

  #cancel-button-<?=$iFile?> {
  	display: inline-block;
  	vertical-align: middle;
  	color: #777777;
  	border: 1px solid #777777;
  }

  #upload-progress-<?=$iFile?> {
  	margin: 2px 0 0 0;
  	text-align: left;
  	display: none;
  }

  #error-message-<?=$iFile?> {
  	display: none;
  	text-align: left;
  	color: #c0392b;
  	margin: 10px 0 0 0;
  }
</style>

<div id="container-<?=$iFile?>" class="file_container" >
	<div id="upload-container-<?=$iFile?>">
		<div id="upload-choose-container-<?=$iFile?>">
			<input type="file" id="upload-file-<?=$iFile?>" accept="<?=$fileTiposSoportados?>" />
			<button id="choose-upload-button-<?=$iFile?>" class='btnUpload'><!--Adjuntar: <?=$fileNombreArchivo?>--></button>
                        <strong><?=$fileNombreArchivo?></strong>
                       <?=$fileDescripcion?>, <?=$fileAyuda?>
		</div>
		<div id="upload-file-final-container-<?=$iFile?>">
			<button id="upload-button-<?=$iFile?>">Subir Documento</button><button id="cancel-button-<?=$iFile?>">Cancelar</button>
      <div><font color="red">Archivo Pendiente por Cargar: </font><span id="file-name-<?=$iFile?>"></span></div>
      <br>Archivo(<?=$iFile+1?>):<span id="file-name-uploaded-<?=$iFile?>"></span>
    </div>
		<div id="error-message-<?=$iFile?>"></div>
	</div>

  <div id="upload-progress-<?=$iFile?>">
    <span id="upload-percentage-<?=$iFile?>"></span> % Enviado
  </div>
  <div>
    <font color="blue">
      <span id="file-name-<?=$iFile?>-final" caadNameFile="<?=trim($fileNombreArchivo)?>"></span>
    </font>
  </div>
</div>

<script>
  // Show the file browse dialog
  document.querySelector('#choose-upload-button-<?=$iFile?>').addEventListener('click', function() {
  	document.querySelector('#upload-file-<?=$iFile?>').click();
  });

  // When a new file is selected
  document.querySelector('#upload-file-<?=$iFile?>').addEventListener('change', function() {
  	var file = this.files[0],
  		excel_mime_types = [ 'application/pdf' ];

  	document.querySelector('#error-message-<?=$iFile?>').style.display = 'none';
    let archivo = file.name;
    let extension = archivo.substring(archivo.lastIndexOf('.'),archivo.length).toLowerCase();
    let tiposValidos = '<?=$fileTiposSoportados?>'.toLowerCase().split(',').map(item => item.trim());

  	// Validate MIME type
    // if(excel_mime_types.indexOf(file.type) == -1) {
  //	if(!tiposValidos.includes(extension)) {
  //		document.querySelector('#error-message-<?=$iFile?>').style.display = 'block';
  //		document.querySelector('#error-message-<?=$iFile?>').innerText = 'Error : Unicamente son aceptados documentos: ' + tiposValidos.join(',  ') +', usted adjunto un: '+ extension;
  //		return;
  //	}

  	// Max Mb allowed
  	if(file.size > <?=$tamano_archivo_bytes?>) {
  		document.querySelector('#error-message-<?=$iFile?>').style.display = 'block';
  		document.querySelector('#error-message-<?=$iFile?>').innerText = 'Error : Ha excedido <?=$tamano_archivo?>B';
  		return;
  	}

  	document.querySelector('#upload-choose-container-<?=$iFile?>').style.display = 'none';
  	document.querySelector('#upload-file-final-container-<?=$iFile?>').style.display = 'block';
  	document.querySelector('#file-name-<?=$iFile?>').innerText = file.name;
  });

  // Cancel button event
  document.querySelector('#cancel-button-<?=$iFile?>').addEventListener('click', function() {
  	document.querySelector('#error-message-<?=$iFile?>').style.display = 'none';
  	document.querySelector('#upload-choose-container-<?=$iFile?>').style.display = 'block';
  	document.querySelector('#upload-file-final-container-<?=$iFile?>').style.display = 'none';

  	//document.querySelector('#upload-file-<?=$iFile?>').setAttribute('value', file.name);
  });

  // Upload via AJAX
  document.querySelector('#upload-button-<?=$iFile?>').addEventListener('click', function() {
  	var data = new FormData(),
  		request;

      data.append('file', document.querySelector('#upload-file-<?=$iFile?>').files[0]);

      var request = new XMLHttpRequest();
      request.addEventListener('load', function(e) {
      	//document.querySelector('#upload-progress-<?=$iFile?>').style.display = 'none';

      	if(request.response.error == 1) {
      		document.querySelector('#error-message-<?=$iFile?>').innerText = "Archivo Enviado"+request.response.message;
      		document.querySelector('#error-message-<?=$iFile?>').style.display = 'block';
      	}
      	else if(request.response.error == 0)
      {
      		document.querySelector('#cancel-button-<?=$iFile?>').click();
          document.querySelector('#file-name-<?=$iFile?>-final').innerText = "Archivo Enviado: "+request.response.fileName+"";
          document.querySelector('#choose-upload-button-<?=$iFile?>').style.display = 'none';
      		//alert('Archivo Cargado Correctamente');
      	}
      });
      request.upload.addEventListener('progress', function(e) {
      	var percent_complete = (e.loaded / e.total)*100;

      	document.querySelector('#upload-percentage-<?=$iFile?>').innerText = percent_complete;
      	document.querySelector('#upload-progress-<?=$iFile?>').style.display = 'block';
      });
      request.responseType = 'json';
      request.open('post', '<?=$ruta_raiz?>/uploadFiles/uploadFile.php');
      request.send(data);
  });
</script>

<?php
  $rs->MoveNext();
  $iFile++;
  }

  }
?>
