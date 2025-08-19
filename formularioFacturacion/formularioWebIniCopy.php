<?php
// Inicializar la sesión.
// Si está usando session_name("algo"), ¡no lo olvide ahora!
session_start();

// Destruir todas las variables de sesión.
$_SESSION = array();

// Si se desea destruir la sesión completamente, borre también la cookie de sesión.
// Nota: ¡Esto destruirá la sesión, y no la información de la sesión!
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finalmente, destruir la sesión.
session_destroy();
session_start();
/**
 * Modulo de Formularios Web para atencion a Ciudadanos.
 * @autor JAIRO LOSADA
 * @fecha 2017/12
 *
 */
foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;

define('ADODB_ASSOC_CASE', 1);

$ruta_raiz = "..";
$ADODB_COUNTRECS = false;
require_once("$ruta_raiz/include/db/ConnectionHandler.php");
include "../config.php";
$_SESSION["depeRadicaFormularioWeb"]=$depeRadicaFormularioWeb;  // Es radicado en la Dependencia 900
$_SESSION["usuaRecibeWeb"]=$usuaRecibeWeb; // Usuario que Recibe los Documentos Web
$_SESSION["secRadicaFormularioWeb"]=$secRadicaFormularioWeb; // Osea que usa la Secuencia sec_tp2_900
$_SESSION["idFormulario"] = sha1(microtime(true).mt_rand(10000,90000));
$db = new ConnectionHandler($ruta_raiz);
$db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

include('./funciones.php');
//include('./formulario_sql.php');
//include('./captcha/simple-php-captcha.php');
//include('');
//$_SESSION['captcha_formulario'] = captcha();

//TamaNo mAximo del todos los archivos en bytes 10MB = 10(MB)*1024(KB)*1024(B) =  10485760 bytes
$max_file_size  = 10485760;

if(!isset($isFacebook)){
	$isFacebook = 0;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <title>..:: <?=$entidad?> Formulario Pqrs ::..</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="https://cdn.rawgit.com/enyo/dropzone/master/dist/dropzone.css">
	<script src="https://cdn.rawgit.com/enyo/dropzone/master/dist/dropzone.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/1000hz-bootstrap-validator/0.11.5/validator.min.js"></script>
<style>

.dropzone {
  border: 2px dashed #dedede;
  border-radius: 5px;
  background: #f5f5f5;
}

.dropzone i{
  font-size: 5rem;
}

.dropzone .dz-message {
  color: rgba(0,0,0,.54);
  font-weight: 80%;
  font-size: initial;
  text-transform: uppercase;
}
span.green {
  background: #5EA226;
  border-radius: 0.8em;
  -moz-border-radius: 0.8em;
  -webkit-border-radius: 0.8em;
  color: #ffffff;
  display: inline-block;
  font-weight: bold;
  line-height: 1.6em;
  margin-right: 15px;
  text-align: center;
  width: 1.6em;
}
  body {
 background-image: url("ddfondo_attciudadano.png");
 background-position: center;
 background-repeat: no-repeat;
 background-size: cover;
}
</style>

<body>
  <div class="alert alert-primary" role="alert">
    <h4 class="alert-heading"></h4>
  <h2></h2>
  <p> </p>
	<div class="container">
    <center><img src="../img/logo_<?=$entidad?>.png"  width="300"/></center>
  <h3>Apreciado ciudadano,</h3>
  <p>Al diligenciar el formulario, tenga en cuenta lo siguiente:
   En cualquier caso su requerimiento puede realizarse de manera anónima o identificada.
	</p>

<ul class="nav nav-tabs" id="pestanas">
    <li class="active" id="frmFestanas"><a href="#tab1" data-toggle="tab"><span class="green">1</span> Tema Solicitud</a></li>
    <li ><a href="#tabAuto" data-toggle="tab" ></a></li>
    <li ><a href="#tab2" data-toggle="tab" ><span class="green">2</span> Datos Personales</a></li>
    <li ><a href="#tab3" data-toggle="tab"><span class="green">3</span> Asunto</a></li>
    <li><a href="#tab4" data-toggle="tab"><span class="green">4</span> Adjuntar Archivos y Finalizar</a></li>
</ul>
<form id="form-pqrs" class="form"  data-toggle="validator" name="form-work" method="POST" enctype="multipart/form-data" action="#">
<div class="tab-content" id="logFin">
    <div class="tab-pane active" id="tab1">

      <?php
        include "formularioTemas.php";
      ?>


    </div>
    <?php
   // echo $linkWeb;
       if($linkWeb){
         ?>
    <div class="tab-pane" id="tabAuto">
      <div class="panel panel-success">
        <div class="panel-heading center">
          <center><b>CONTENIDO AUTO AYUDA</b></center>
        <!-- </div> -->
        <!-- <div class="panel-body" id="idAyuda"> -->
          <?php
               echo "<iframe src='$linkWeb' width='100%' height='400px' class='panel-success' frameborder='0'> </iframe>";

           ?>
        </div>
        <div class="panel-footer panel-success">Este contenido fue suficiente para resolver mi duda. ?
          <input type="button" value="Si" class="btn btn-primary" id="autoAyudaSi">
          <input type="button" value="No" class="btn btn-danger"  id="autoAyudaNo">
        </div>
      </div>
    </div>
    <?php
  }
     ?>
    <div class="tab-pane" id="tab2">
      <?php
        include "formularioWeb.php";
      ?>
        <!-- <a class="btn btn-primary btnPrevious" >Previous</a> -->
    </div>
    <div class="tab-pane" id="tab3">
      <?php
        include "formularioAsunto.php";
      ?>
    </div>
    <div class="tab-pane" id="tab4">
      <div class='form-grooup' id="foli111">
        <div class="col-md-12">
          <label class="control-label" id="lbl_comentario"
          for="campo_comentario">
          </label>
        <?php
        include "formularioFiles.php";

        ?>
        <!--  <form action="../uploadFiles/uploadFile.php" class="dropzone dz-clickable" id="uploadFiles"> -->
        <div class="dropzone dz-clickable" id="uploadFiles">
            <div class="dz-message d-flex flex-column">
              <i class="glyphicon glyphicon-cloud-upload"></i>

              Click para adjuntar archivos adicionales a enviar.

            </div>
        </div>
        <!--  </form> -->
        </div>

      </div>

         <div id="log" class="col-md-12">

           <div >
           <div class="alert alert-success" role="alert">
             <center>
             Puede verificar y/o modificar los datos, devolviendose en las sobre las pestañas.
             <br>
             Cuando este seguro presione <strong>"Enviar Solicitud."</strong></center>
           </div>
           <br>
         </div>

           <center><button type="button" id="envSolicitud" class="btn btn-primary">Enviar Solicitud</button></center>
         </div>
    </div>


</form>
</div>
</div>
</div>
<script>
$('#tipoDocumento').change(function(){
  if($("#tipoDocumento").val() == 5){
    $('#title_Nombre').html('Razón social <font color="#FF0000">*</font>');
    $('.div_apellidos').hide();
    $('#apellidos_remitente').prop("disabled", true);
  }
  else
  {
    $('#title_Nombre').html('Nombres <font color="#FF0000">*</font>');
    $('.div_apellidos').show();
    $('#apellidos_remitente').prop("disabled", false);
  }
});

$('#esExtranjero').click(function(){
  if($("select[name=inputname]").val() == 1){
    return true;
  }
  else
  {
    return false;
  }
});

$('.btnNext').click(function(){

   $('.nav-tabs > .active').next('li').find('a').trigger('click');
});

 $('.btnPrevious').click(function(){
 $('.nav-tabs > .active').prev('li').find('a').trigger('click');
});


$('#menu3').tab('show') // Select last tab
$("#autoAyudaSi").click(function() {
  alert("En la <?=$entdiad?> estamos a su servicio, cualquier inquietud adicional no dude en contactarnos.");
  window.location.assign("<?=$httpWebOficial?>");
});
$("#autoAyudaNo").click(function() {
  $('.nav-tabs > .active').next('li').find('a').trigger('click');
});
$("#envSolicitud").click(function() {

    idPais = $("#selectPais").val();idDpto = $("#selectDpto").val();
    idMuni = $("#selectMuni").val(); idCont = $("#idCont").val();
    numIdentificacion = $("#campo_numid").val();  tipoDocumento = $("#tipoDocumento").val();
    nombre_remitente = $("#nombre_remitente").val();apellidos_remitente = $("#apellidos_remitente").val();
    direccion = $("#campo_direccion").val();telefono = $("#campo_telefono").val();
    telefono_movil = $("#campo_telefono_movil").val();
    campo_asunto = $("#campo_asunto").val();campo_comentario = $("#campo_comentario").val();
    tipoPoblacion = $("#tipoPoblacion").val();email = $("#campo_email").val();
    dataInfo = {
      id : '<?=session_id()?>',
      idPais:idPais,idCont:idCont,
      idDpto:idDpto,idMuni:idMuni,email:email,
      nombre_remitente:nombre_remitente,apellidos_remitente:apellidos_remitente,
      tipoDocumento:tipoDocumento,numIdentificacion:numIdentificacion,
      direccion:direccion,telefono:telefono,tipoPoblacion:tipoPoblacion,
      campo_asunto:campo_asunto , campo_comentario:campo_comentario, telefono_movil:telefono_movil
    };
    $( "#envSolicitud" ).hide();
    $( "#log" ).html( "<center><img src='../img/loading_16x16.gif' width='32px'></center>");
		var request = $.ajax({
		  url: "formulariotx.php",
		  method: "POST",
		  data: { dataInfo },
		  dataType: "html"
		});

	request.done(function( msg ) {
	  $( "#logFin" ).html( msg );

	});

	request.fail(function( jqXHR, textStatus ) {
	  alert( "Request failed: " + textStatus );
	});
});

$('#nextItem').click('.bs.tab', function (e) {
  e.target // newly activated tab
  e.relatedTarget // previous active tab
})

  $("#uploadFiles").dropzone({
    url: "../uploadFiles/uploadFile.php", // If not using a form element
    acceptedFiles: ".png,.jpg,.gif,.bmp,.jpeg,.pdf,.tif,.docx,.xlsx,.doc,.xls,.odt,.ods,.odp,.ppt,pptx,",
    parallelUploads: 1,
    init: function() {
      var self = this;
       // config
       self.options.addRemoveLinks = true;
       self.options.dictRemoveFile = "Delete";
       //New file added
       self.on("addedfile", function (file) {
         console.log('Archivo Añadido ', file);
       });
       // Send file starts
       self.on("sending", function (file) {
         console.log('Cargando....', file);
         $('.meter').show();
       });

       // File upload Progress
       self.on("totaluploadprogress", function (progress) {
         console.log("progreso ", progress);
         $('.roller').width(progress + '%');
       });

       self.on("queuecomplete", function (progress) {
         $('.meter').delay(999).slideUp(999);
       });

       // On removing file
       self.on("removedfile", function (file) {
         console.log(file);
       });
      this.on("addedfile", function(file) {  });
     }
   });


</script>
<script>
// Example starter JavaScript for disabling form submissions if there are invalid fields
(function() {
  'use strict';
  window.addEventListener('load', function() {
    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    var forms = document.getElementsByClassName('needs-validation');
    // Loop over them and prevent submission
    var validation = Array.prototype.filter.call(forms, function(form) {
      form.addEventListener('submit', function(event) {
        if (form.checkValidity() === false) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
  }, false);
})();
</script>
</body>
</html>
