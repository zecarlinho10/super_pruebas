<link rel="stylesheet" href="<?=$ruta_raiz?>/dist/css/1.12.1.jquery-ui.css">
<script src="<?=$ruta_raiz?>/dist/js/jquery.validate.js"></script>
<script src="<?=$ruta_raiz?>/dist/js/jquery-ui.1.12.1.js"></script>

<div class='form-group'>
  <div id="formAdicional" class="alert alert-info col-md-12">
    <?php
    include "$ruta_raiz/survey/SurveyStatic.php";
    $survey = new SurveyStatic();
    $htmlSurvey = $survey->getForm($formularioDinamico,false);
    echo $htmlSurvey;
    ?>
  </div>
</div>
<script src="<?=$ruta_raiz?>/survey/js/SaveForm.validate.js"></script>
<script src="<?=$ruta_raiz?>/survey/js/SaveForm.complementAutocomplete.js"></script>
<script src="<?=$ruta_raiz?>/survey/js/SaveForm.js"></script>

<ul class="pager">
  <!-- <li class="previous disabled"><a href="#">&larr; Anterior</a></li> -->
  <li class="next btnNext"><a href="#" >Siguiente &rarr;</a></li>
</ul>
