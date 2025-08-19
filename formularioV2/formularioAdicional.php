<link rel="stylesheet" href="<?=$ruta_raiz?>/dist/css/1.12.1.jquery-ui.css">
<script src="<?=$ruta_raiz?>/dist/js/jquery.validate.js"></script>
<script src="<?=$ruta_raiz?>/dist/js/jquery-ui.1.12.1.js"></script>


<div class='form-group'>
  <div id="formAdicional" class="alert col-md-12">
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
  <li class="next btnNext"><input type='button' class='btn-clear' value='Siguiente &rarr;'></li>
</ul>
<script>
$("#CHIP").popover({title: 'El CHIP',placement:"top", content: "Es el Código Homologado de Identificación Predial, lo encuentra en el Certificado Catastral del predio emitido por la Unidad Administrativa Especial de Catastro Distrital"});
</script>

<script>
        // Función que se ejecuta al cambiar la selección del select
        function mostrarMensajePQR() {
            var tipoPQR = document.getElementById('TIPO_DE_PQR');
            var selectedOptionPQR = tipoPQR.options[tipoPQR.selectedIndex].value;
                        
            if (selectedOptionPQR === 'PETICION') {
                alert('Seleccionaste la opción 1 en TIPO_DE_PQR');
            } else if (selectedOptionPQR === 'QUEJA') {
                alert('Seleccionaste la opción 2 en TIPO_DE_PQR');
            } else if (selectedOptionPQR === 'RECLAMO') {
                alert('Seleccionaste la opción 2 en TIPO_DE_PQR');
            } else if (selectedOptionPQR === 'DENUNCIA') {
                alert('Seleccionaste la opción 2 en TIPO_DE_PQR');
            } else if (selectedOptionPQR === 'SOLICITUD') {
                alert('Seleccionaste la opción 2 en TIPO_DE_PQR');
            } else if (selectedOptionPQR === 'FELICITACION') {
                alert('Seleccionaste la opción 2 en TIPO_DE_PQR');
            }         

        }

        function mostrarMensajeSolicitud() {
            var tipoSolicitud = document.getElementById('TIPO_DE_SOLICITUD');            
            var selectedOptionSolicitud = tipoSolicitud.options[tipoSolicitud.selectedIndex].value;            
               
            if (selectedOptionSolicitud === 'SOLICITUD') {
                alert('Seleccionaste la opción A en TIPO_DE_SOLICITUD');
            } else if (selectedOptionSolicitud === 'ORIENTACIÓN') {
                alert('Seleccionaste la opción B en TIPO_DE_SOLICITUD');
            } else if (selectedOptionSolicitud === 'EXAMINAR') {
                alert('Seleccionaste la opción B en TIPO_DE_SOLICITUD');
            } else if (selectedOptionSolicitud === 'PRESTACIÓN') {
                alert('Seleccionaste la opción B en TIPO_DE_SOLICITUD');
            } else if (selectedOptionSolicitud === 'SERVICIOS') {
                alert('Seleccionaste la opción B en TIPO_DE_SOLICITUD');
            } else if (selectedOptionSolicitud === 'RESOLUCIÓN') {
                alert('Seleccionaste la opción B en TIPO_DE_SOLICITUD');
            } else if (selectedOptionSolicitud === 'RECONOCIMIENTO') {
                alert('Seleccionaste la opción B en TIPO_DE_SOLICITUD');
            } else if (selectedOptionSolicitud === 'INTERVENCIÓN') {
                alert('Seleccionaste la opción B en TIPO_DE_SOLICITUD');
            } else if (selectedOptionSolicitud === 'INTERPONER') {
                alert('Seleccionaste la opción B en TIPO_DE_SOLICITUD');
            } else if (selectedOptionSolicitud === 'DENUNCIA') {
                alert('Seleccionaste la opción B en TIPO_DE_SOLICITUD');
            } else if (selectedOptionSolicitud === 'FELICITACIÓN') {
                alert('Seleccionaste la opción B en TIPO_DE_SOLICITUD');
            } else if (selectedOptionSolicitud === 'RECLAMO') {
                alert('Seleccionaste la opción B en TIPO_DE_SOLICITUD');
            }
        }
        
        // Función de inicialización que agrega la escucha de eventos al select
        function init() {
            var tipoPQR = document.getElementById('TIPO_DE_PQR');
            var tipoSolicitud = document.getElementById('TIPO_DE_SOLICITUD');
            
            tipoPQR.addEventListener('change', mostrarMensajePQR);
            tipoSolicitud.addEventListener('change', mostrarMensajeSolicitud);
        }
        
        // Llamada a la función de inicialización cuando se carga la página
        window.addEventListener('load', init);
</script>

<script language="javascript" type="text/javascript">



$(document).ready(
  function() {
    $("#AIR_ULTRA").change(
      //var  = document.getElementById('AIR_ULTRA');
      function() {
        var x=document.getElementById('AIR_ULTRA').value;
        if(x=='NO'){
          document.getElementById('AEROLINEA').style.display = 'none';
          //document.getElementById('RESERVA').style.display = 'none';
          document.getElementById('CAMPO_RELACION').style.display = 'none';
          document.getElementById('FAEROLINEA').style.display = 'none';
          //document.getElementById('FRESERVA').style.display = 'none';
          document.getElementById('FRESERVA').required = false;
          document.getElementById('FCAMPO_RELACION').style.display = 'none';
        }
        else{
          document.getElementById('AEROLINEA').style.display = 'block';
          //document.getElementById('RESERVA').style.display = 'block';
          document.getElementById('CAMPO_RELACION').style.display = 'block';
          document.getElementById('FAEROLINEA').style.display = 'block';
          //document.getElementById('FRESERVA').style.display = 'block';
          document.getElementById('FRESERVA').required = true;
          document.getElementById('FCAMPO_RELACION').style.display = 'block';
        }
        
      });
  }
);

</script>