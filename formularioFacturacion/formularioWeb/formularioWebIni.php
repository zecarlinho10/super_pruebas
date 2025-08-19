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
  include "$ruta_raiz/config.php";
  $_SESSION["depeRadicaFormularioWeb"]=$depeRadicaFormularioWeb;  // Es radicado en la Dependencia 900
  $_SESSION["usuaRecibeWeb"]=$usuaRecibeWeb; // Usuario que Recibe los Documentos Web
  $_SESSION["secRadicaFormularioWeb"]=$secRadicaFormularioWeb; // Osea que usa la Secuencia sec_tp2_900
  $_SESSION["idFormulario"] = sha1(microtime(true).mt_rand(10000,90000));
  $db = new ConnectionHandler($ruta_raiz);
  $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

  include('./funciones.php');

  if(!$_POST["mediorespuesta"]) $medioR = 1; else $medioR=$_POST["mediorespuesta"];

  //include('./formulario_sql.php');
  //include('./captcha/simple-php-captcha.php');
  //include('');
  //$_SESSION['captcha_formulario'] = captcha();

  //TamaNo mAximo del todos los archivos en bytes 10MB = 10(MB)*1024(KB)*1024(B) =  10485760 bytes
  $max_file_size  = 10485760;

  if(!isset($isFacebook)){
  	$isFacebook = 0;
  }

  $tamano_archivo = ini_get('upload_max_filesize');
?>

<!DOCTYPE html>
<html>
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
      background-image: linear-gradient(#<?=$colorFondo?>, white 23%);
      background-color: #FFFFFF;
      background-repeat: no-repeat;
      background-attachment: scroll;
      background-size: auto 700px;
    }

    input[type="number"]::-webkit-outer-spin-button, input[type="number"]::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    input[type="number"] {
      -moz-appearance: textfield;
    }

    img.logo {
      width: 300px;
      margin: 1em;
      padding: 1em;
    }
  </style>
</head>

<body>
	<div class="container">
    <center>
      <img class="logo" src="<?=$ruta_raiz?>/img/logo_<?=$entidad?>.png">
    </center>

    <h3>Apreciado Ciudadano.</h3>

    <p>
      <?= $entidad?>, con el fin de brindar un mejor servicio y facilitar la interacción con los ciudadanos,
      implementó el Aplicativo Ventanilla Única, el mismo funciona como un formulario guía para que tanto ciudadanos
      como entidades puedan elevar sus Peticiones, Quejas, Reclamos, Sugerencias y demás; adjuntando los documentos
      requeridos para dar tramite a las mismas.
      <br><br>
  	</p>

    <div class="alert alert-danger alert-dismissible" id="alertError" style="display:none;">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>No se puede enviar solicitud, faltan estos campos:</strong><br>

      <div>
        <ol id="mensaje_validacion"></ol>
      </div>
    </div>

    <form id="form-pqrs" class="form"  data-toggle="validator" name="formPqrs" method="POST" enctype="multipart/form-data" action="#">
      <input type="hidden" name="pestanaPost" value="tabTema" >
      <?php
        include "formularioTemas.php";
      ?>

      <ul class="nav nav-tabs" id="pestanas">
        <?php if(!$pestanaPost)  $datossTab1 = 'active'; else $datossTab1="";  ?>
        <li class="<?=$datossTab1?>" >
          <a href="#tab1" data-toggle="tab"><span class="green">1</span> Datos Personales</a>
        </li>
        <?php if($pestanaPost)  $datossTab2 = 'active'; else $datossTab2="";  ?>
        <li id="frmPestanas" class="<?=$datossTab2?>" >
          <a href="#tab2" data-toggle="tab" ><span class="green">2</span> Tipo Solicitud</a>
        </li>
        <?php
        // echo $linkWeb;
          if($linkWeb || $ayudaHtml){
        ?>
        <li>
          <a href="#tabAuto" data-toggle="tab" > <span class="green">:)</span> Auto Ayuda </a>
        </li>
        <?php } ?>
        <li>
          <a href="#tab3" data-toggle="tab"><span class="green">3</span> Asunto</a>
        </li>
        <?php
          if($formularioDinamico){
        ?>
        <li>
          <a href="#tab4" data-toggle="tab" > <span class="green">3.1</span> Datos adicionales </a>
        </li>
        <li>
          <a href="#tab5" data-toggle="tab"><span class="green">4</span> Adjuntar Archivos y Finalizar</a>
        </li>
      <?php }else{ ?>
        <li>
          <a href="#tab4" data-toggle="tab"><span class="green">4</span> Adjuntar Archivos y Finalizar</a>
        </li>
      <?php } ?>
      </ul>

      <div class="tab-content" id="logFin">
        <div class="tab-pane <?=$datossTab1 ?>" id="tab1">
          <?php
            include "formularioWeb.php";
          ?>
          <!-- <diNumero identificacion -->
        </div>

        <div class="tab-pane <?=$datossTab2 ?>" id="tab2">
          <?php
            include "formularioTemas.php";
            echo $htmlTemas;
          ?>
          <!-- <a class="btn btn-primary btnPrevious" >Previous</a> -->
          <ul class="pager">
            <!-- <li class="previous disabled"><a href="#">&larr; Anterior</a></li> -->
            <li class="next btnNext"><a href="#">Siguiente &rarr;</a></li>
          </ul>
        </div>

        <?php
          // echo $linkWeb;
          if($linkWeb || $ayudaHtml){
        ?>

        <div class="tab-pane" id="tabAuto">
          <div class="panel panel-success">
            <div class="panel-heading center">
              <div class="alert alert-primary" role="alert">
              <center><b><font color="black">CONTENIDO AUTO AYUDA</font></b></center>
              </div>
              <!-- </div> -->
              <!-- <div class="panel-body" id="idAyuda"> -->

              <?php
                if ($linkWeb) {
                  echo "<iframe src='$linkWeb' width='100%' height='400px' class='panel-success' frameborder='0'> </iframe>";
                }
                if ($ayudaHtml) {
                  echo nl2br($ayudaHtml);
                }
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

        <input type="hidden" name="temaCambiado" id="temaCambiado" value="">
        <input type="hidden" name="jsonArrTemas"  value='<?=$jsonArrTemas?>'>
        <input type="hidden" name="idTema"  value="<?=$idTema?>">

        <div class="tab-pane" id="tab3">
          <?php
            include "formularioAsunto.php";
          ?>
        </div>
        <?php
          // echo $linkWeb;
          if($formularioDinamico){
        ?>

        <div class="tab-pane" id="tab4">
          <?php
            include "formularioAdicional.php";
          ?>
        </div>
        <div class="tab-pane" id="tab5">
        <?php }else{ ?>
        <div class="tab-pane" id="tab4">
        <?php } ?>
          <div class='form-grooup' id="foli111">
            <div class="col-md-12">
              <label class="control-label" id="lbl_comentario"
                for="campo_comentario">
              </label>
              <?php
                include "formularioFiles.php";
              ?>
              <!--  <form action="<?=$ruta_raiz?>/uploadFiles/uploadFile.php" class="dropzone dz-clickable" id="uploadFiles"> -->
              <div class="dropzone dz-clickable" id="uploadFiles">
                <div class="dz-message d-flex flex-column">
                  <i class="glyphicon glyphicon-cloud-upload"></i>
                  Click para adjuntar archivos adicionales a enviar.
                </div>
              </div>
              <!--  </form> -->
            </div>
          </div>

          <div class="col-md-12 text-center">
            <input type="checkbox" value="si" name="tratamiento_datos_personales" required id="tratamiento_datos_personales" data-error="Debe aceptar la politica de privacidad. Minimo 20 caracteres.">
            <label class="control-label" id="lbl_tratamiento_datos_personales"
              for="tratamiento_datos_personales">He leido y acepto la <a href="./archivos/POLITICA_DE_TRATAMIENTO_DE_PROTECCION_DE_DATOS_PERSONALES.pdf" target="_blank">politica de privacidad</a>
            </label>
            <span class="glyphicon form-control-feedback" aria-hidden="true"></span>

            <div class="help-block with-errors" ></div>
          </div>

          <div id="log" class="col-md-12">
            <div>
              <div class="alert alert-success" role="alert">
                <center>
                  Puede verificar y/o modificar los datos, devolviendose en las pestañas.
                  <br>
                  Cuando este seguro presione <strong>"Enviar Solicitud."</strong>
                </center>
              </div>
              <br>
            </div>
            <center>
              <button type="button" id="envSolicitud" class="btn btn-primary">Enviar Solicitud</button>
            </center>
          </div>
        </div>
      </div>
    </form>

    <script src="https://www.google.com/recaptcha/api.js?render=<?=$reCAPTCHA_site_key?>"></script>

    <script>
      let upload_max_filesize = '<?=$tamano_archivo?>'.slice(0, -1);
      let reCAPTCHA_site_key = <?php echo json_encode($reCAPTCHA_site_key); ?>;
    </script>

    <script src="./funciones.js"></script>
  </div>

  <script>
    $("#autoAyudaSi").click(function() {
      alert("En la <?=$entidad?> estamos a su servicio, cualquier inquietud adicional no dude en contactarnos.");
      var obj = {};
    	var elements = document.getElementById("form-pqrs").querySelectorAll( "input, select, textarea" );

      for ( var i = 0; i < elements.length; ++i ) {
    		var element = elements[i];
    		var name = element.name;
    		var value = element.value;
    		if ( name ) {
          // alert("name"+name+":"+value);
    			obj[ name ] = value;
    		}
    	}
      //alert(JSON.stringify(obj));
      $.ajax({
        type: "POST",
        url: "saveDataFrmWeb.php",
        dataType: "json",
        data: { dataa: JSON.stringify(obj) },
        success: function(data){
  	      window.location.assign("<?=$httpWebOficial?>");
        }
      });
    });

    $("#autoAyudaNo").click(function() {
      $('.nav-tabs > .active').next('li').find('a').trigger('click');
    });

    $("#envSolicitud").click(function() {
      validarFormulario("enviado");
      $('#form-pqrs').validator('update');
    });

    function validarFormulario(tab) {
      if (!tab || tab == "") {
        tab = $('#pestanas  > li.active > a').attr("href");
      }
      errorMsg = "";errField=false;

      <?php
        $idAdjuntos="tab4";
        if($formularioDinamico){
          $idAdjuntos="tab5";
        }
        for($i=0;$i<=($iFile-1);$i++){
      ?>

      if(!$("#file-name-<?=$i?>-final").html() && (tab=="#<?=$idAdjuntos?>" || tab=="enviado" ) ){
         errorMsg = errorMsg + ' \nDebe Ajuntar Archivo :'+ $('#file-name-<?=$i?>-final').attr('caadNameFile'); errField = true;
      }

      <?php
        }
      ?>

      var isIE11 = !!window.MSInputMethodContext;
      idPais = $("#selectPais").val();idDpto = $("#selectDpto").val();
      idMuni = $("#selectMuni").val(); idCont = $("#idCont").val();
      numIdentificacion = $("#campo_numid").val();  tipoDocumento = $("#tipoDocumento").val();
      nombre_remitente = $("#nombre_remitente").val();apellidos_remitente = $("#apellidos_remitente").val();
      direccion = $("#campo_direccion").val();telefono = $("#campo_telefono").val();
      telefono_movil = $("#campo_telefono_movil").val();
      campo_asunto = $("#campo_asunto").val();
      campo_comentario = $("#campo_comentario").val();

      //if(!isIE11){
      //tipoPoblacion = $("#tipoPoblacion option:selected").toArray().map(item => item.value+":"+item.text);
        //tipoPoblacion = $("#tipoPoblacion option:selected").toArray().map({item.value+":"+item.text});
      //tipoPoblacion =   $("#tipoPoblacion option:selected");
      var tipoPoblacionSel = [];

      $.each($("#tipoPoblacion option:selected"), function(){
        tipoPoblacionSel[$(this).val()] = $(this).text();
      });

      tipoPoblacion = tipoPoblacionSel;
      email = $("#campo_email").val();
      email_verifica = $("#campo_email_verifica").val();
      anonimo = $("#chkAnonimo").val();
      medioRespuesta = $("#campo_mediorespuesta").val();
      grecaptcharesponse = $("#g-recaptcha-response").val();
      captcha_valido = $("#captcha_valido").val();
      recaptcha_challenge_field = $("#recaptcha_challenge_field").val();
      acepta_terminos = $("#tratamiento_datos_personales");
      tema_principal = $("#tema_1").val();
      valoresTemas = "";

      dataInfo = {
        id : '<?=session_id()?>',
        idPais:idPais,idCont:idCont,
        idDpto:idDpto,idMuni:idMuni,email:email,
        nombre_remitente:nombre_remitente,apellidos_remitente:apellidos_remitente,
        tipoDocumento:tipoDocumento,numIdentificacion:numIdentificacion,
        direccion:direccion,telefono:telefono,tipoPoblacion:tipoPoblacion, medioRespuesta:medioRespuesta,
        campo_asunto:campo_asunto , campo_comentario:campo_comentario, telefono_movil:telefono_movil,
        grecaptcharesponse:grecaptcharesponse,
        recaptcha_challenge_field:recaptcha_challenge_field,
        captcha_valido:captcha_valido
      };

      if (campo_asunto.length < 20 && (tab=="#tab3" || tab=="enviado")) {
        errorMsg = errorMsg + "<li>Asunto</li>";
        errField = true
      }
      if (!acepta_terminos.is(':checked') && (tab=="#<?=$idAdjuntos?>" || tab=="enviado" )) {
        errorMsg = errorMsg + "<li>Debe aceptar la politica de privacidad</li>";
        errField = true
      }
      if ((tema_principal==" " || !tema_principal || tema_principal==0) && (tab=="#tab2" || tab=="enviado" )) {
        errorMsg = errorMsg + "<li>Debe seleccionar un tipo o tema de solicitud</li>";
        errField = true
      }
      if (campo_comentario.length < 50 && (tab=="#tab3" || tab=="enviado")) {
        errorMsg = errorMsg + "<li>Comentario</li>";
        errField = true
      }

      <?php
        // echo $linkWeb;
        if($formularioDinamico){
      ?>
        if (!$("#form-pqrs").valid()){
          errorMsg = errorMsg + "<li>Campos adicionales</li>";
          errField = true;
        }
      <?php } ?>

          if (anonimo==0) {
              if (tipoDocumento==0 && (tab=="#tab1" || tab=="enviado" )) {
                  errorMsg = errorMsg + "<li>Tipo de identificación</li>";
                  errField = true
                           }
              if (!nombre_remitente && tipoDocumento != 5 && (tab=="#tab1" || tab=="enviado" )) {
                  errorMsg = errorMsg + "<li>Nombres</li>";
                  errField = true
                           }
              if (!nombre_remitente && tipoDocumento == 5 && (tab=="#tab1" || tab=="enviado" )) {
                  errorMsg = errorMsg + "<li>Razón Social</li>";
                  errField = true
                           }
              if (!apellidos_remitente && tipoDocumento != 5 && (tab=="#tab1" || tab=="enviado" )) {
                  errorMsg = errorMsg + "<li>Apellidos</li>";
                  errField = true
                           }
              if ((!numIdentificacion || numIdentificacion.length > 10 || numIdentificacion.length < 1) && (tab=="#tab1" || tab=="enviado" )) {
                  errorMsg = errorMsg + "<li>Número identificación</li>";
                  errField = true
                           }

              if ($("#campo_mediorespuesta").val()==2 && !direccion && (tab=="#tab1" || tab=="enviado" )) {
                  errorMsg = errorMsg + "<li>Si selecciono envio a dirección, debe proporcionarla</li>";
                  errField = true
                           } else if ($("#campo_mediorespuesta").val()==1 && (!email || !email_verifica || (email_verifica != email)) && (tab=="#tab1" || tab=="enviado" )) {
                  errorMsg = errorMsg + "<li>Debe diligenciar el correo electrónico y la confirmación, deben ser el mismo</li>";
                  errField = true
                           } else if ($("#campo_mediorespuesta").val()==0 && (tab=="#tab1" || tab=="enviado" )) {
                  errorMsg = errorMsg + "<li>Debe seleccionar un medio de respuesta</li>";
                  errField = true
                           }
          } else {
              if ($("#campo_mediorespuesta").val()==2 && !direccion && (tab=="#tab1" || tab=="enviado" )) {
                  errorMsg = errorMsg + "<li>Si selecciono envio a dirección, debe proporcionarla</li>";
                  errField = true
                           } else if ($("#campo_mediorespuesta").val()==1 && (!email || !email_verifica || (email_verifica != email)) && (tab=="#tab1" || tab=="enviado" )) {
                  errorMsg = errorMsg + "<li>Debe diligenciar el correo electrónico y la confirmación, deben ser el mismo</li>";
                  errField = true
                           } else if ($("#campo_mediorespuesta").val()==0 && (tab=="#tab1" || tab=="enviado" )) {
                  errorMsg = errorMsg + "<li>Debe seleccionar un medio de respuesta</li>";
                  errField = true
                           }
          }

           if (errField==true) {
               mensajeError(errorMsg);
               return false;
           } else if (tab=="enviado") {
               $( "#envSolicitud" ).hide();
               $( "#log" ).html( "<center><img src='<?=$ruta_raiz?>/img/loading_16x16.gif' width='32px'></center>");
               var dataFrm = {};
               var elements = document.getElementById("form-pqrs").querySelectorAll( "input, select, textarea" );
               dataFrm["Temas"] = "- ";

               for ( var i = 0; i < elements.length; ++i ) {
                   var element = elements[i];
                   var name = element.name;
                   var value = element.value;

                   if ( name ) {
                       // alert("name"+name+":"+value);
                       dataFrm[ name ] = value;
                       if (name.startsWith("tema_")) {
                           dataFrm["Temas"] += $("#"+element.name+" option:selected").text() + " / ";
                       }
                   }
               }

               var request = $.ajax({
                       url: "formulariotx.php",
                           method: "POST",
                           data: { dataInfo:dataInfo, dataFrm:dataFrm },
                           dataType: "html"
                           });
               request.done(function( msg ) {
                   $( "#logFin" ).html( msg );
                       $("#alertError").hide();
               });
               request.fail(function( jqXHR, textStatus ) {
                   alert( "Request failed: " + textStatus );
               });
           } else {
               $("#alertError").hide();
               return true;
           }
    }

    function showAnonimo() {
      esAnonimo = $("#chkAnonimo").val();
      if (esAnonimo==1) {
        // alert('Si usted opta por presentar su comunicación en forma anónima, no será posible que reciba de manera directa respuesta por parte de <?=$entidad?>.
        //$("#div_infPersonal").hide();
        $('.div_infPersonal').hide();
        $('.div_infPersonal').prop("disabled", true);
        $('.div_infAnonimo').show();
        cargarMediosRespuesta(esAnonimo, <?=$medioR?>);
      } else {
        $('.div_infPersonal').show();
        $('.div_infPersonal').prop("disabled", false);
        $('.div_infAnonimo').hide();
        cargarMediosRespuesta(esAnonimo, <?=$medioR?>);
      }
    }

    $(function($, undefined) {
      cargarMediosRespuesta(false, <?=$medioR?>);
      showAnonimo();
      cargarTipoPoblacion(<?php echo json_encode($_POST["tipoPoblacion"]);?>);
    });

    location.href='#tema_<?=($i-1)?>'
  </script>
</body>
</html>
