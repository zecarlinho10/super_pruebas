<?php
	#Obtener el id de la encuesta
	$ruta_raiz = "../";

	if(!$estudioE) if(isset($_GET['estudioE'])  ){ $estudioE = $_GET['estudioE'];}else{echo "No existe formulario para mostrar";}


	require_once $ruta_raiz.'/survey/controller/PublicSurveyController.php';


	$psc = new PublicSurveyController();
  #Obtenemos el titulo


  $titulo = $psc->getTitle($estudioE);
  #Obtenemos el formulario


  $formulario = $psc->showForm($estudioE);

  #Obtenemos el script de georeferenciacion
  $script_geopos =  $psc->getGeoreff($estudioE);

?>


    <div class="row">
        <!-- <div class="col-xs-12 col-md-2">
          <img src="../img/logoDNP.png" height="50" style="margin-top: 10px;">
        </div> -->




        <div class="col-xs-12 col-md-6">

          <h1  align="center"> <?php echo $titulo; ?> </h1>
        </div>
        <!-- <div class="col-xs-4 col-md-4">
          <img src="../img/logoDNP2.png" height="50" style="margin-top: 10px;">
        </div> -->

  <div class="panel-body">
   <!-- <div class="container-fluid">-->
      <?php echo $formulario; ?>
    <!--</div>-->
  </div>
</div>

<input type="hidden" id="ACCESOPUBLICO" value="true">


  <script src="../dist/js/jquery.validate.js"></script> <!-- Validate -->
  <script src="../dist/js/icheck.js"></script><!-- Checks y Radios -->
  <script src="../js/jquery.mockjax.js" type="text/javascript" ></script>
  <script src="../js/jquery.autocomplete.js" type="text/javascript" ></script>
  <script src="../survey/js/SaveForm.validate.js"></script>
  <script src="../survey/js/SaveForm.complementAutocomplete.js"></script>
  <?php if ($script_geopos=='t') { ?>
   <script src="../survey/js/SaveForm.geolocation.js"></script>
  <?php } ?>
  <script src="../survey/js/SaveForm.js"></script>
  <script src="../dist/js/jquery-ui.1.12.1.js"></script> <!-- Jquery-UI -->
   <script src="../dist/js/radiobutton.js"></script>
