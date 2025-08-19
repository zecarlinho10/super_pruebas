<?php

//ini_set("display_errors",1); 
//error_reporting(E_ALL);


session_start();

$ruta_raiz   = "..";
if (!$_SESSION['dependencia'])
  header ("Location: $ruta_raiz/cerrar_session.php");

foreach ($_GET as $key => $valor)   ${$key} = $valor;
foreach ($_POST as $key => $valor)   ${$key} = $valor;


$krd         = $_SESSION["krd"];
$dependencia = $_SESSION["dependencia"];
$usua_doc    = $_SESSION["usua_doc"];
$codusuario  = $_SESSION["codusuario"];
$tpNumRad    = $_SESSION["tpNumRad"];
$tpPerRad    = $_SESSION["tpPerRad"];
$tpDescRad   = $_SESSION["tpDescRad"];
$tip3Nombre  = $_SESSION["tip3Nombre"];
$tip3img     = $_SESSION["tip3img"];
$tpDepeRad   = $_SESSION["tpDepeRad"];

?>
<html>
  <head>
  <title>Buscar Radicado</title>
  <?php include_once "$ruta_raiz/htmlheader.inc.php"; ?>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script >
      function solonumeros(){
        
        var jh =  document.getElementById('nurad').value;
        console.log("entra a solo numeros, envía:" + jh );
        //console.log("Valor de nurad:", jh);

        //jh =  document.getElementById('nurad').value;
        if(jh){
          var1 =  parseInt(jh);
          if(var1 != jh){
            alert("Atencion: El numero de Radicado debe ser de solo Numeros.");
            return false;
          }else{
            numCaracteres = document.getElementById('nurad').value.length;
            <?php
               $ln=$_SESSION["lonRadicado"];
            ?>
            if(numCaracteres>=6) {
                //document.FrmBuscar.submit();
                return true;
            }else {
                alert("Atencion: El numero de Caracteres del radicado es de <?php echo $lnr; ?>. (Digito :"+numCaracteres+")");
            	return false;
            }
          }
        }else{
        //  document.FrmBuscar.submit();
        }
      }
  </script>

  <script>
  $(document).ready(function(){
      $("#Buscar1").click(function(event){
        console.log("Evento clic en #Buscar1 activado");

        //alert(x=solonumeros());
        x=solonumeros();
        console.log("solo numeros:" + x );
        if(x==true){

          var nurad = $("#nurad").val();
          //alert (nurad);
          //return false;
          // Enviar una solicitud AJAX al script PHP
          var parametros = {
                "nurad" : nurad
          };

          $.ajax({
              data:  parametros,
              url: './validaPrivacidad.php', // Ruta al script PHP en el servidor
              type: 'POST', // Método de solicitud
              beforeSend: function () {
                $("#resultado").html("Procesando, espere por favor...");
              },
              success: function(response) {
                //console.log(response);
                //alert(response);
                if(response=='true'){
                  alert('Documento privado');
                  //$("#resultado").html(response); // Mostrar la respuesta en un div
                  $("#resultado").html('Documento privado'); // Mostrar la respuesta en un div
                }
                else{
                  // Evitar que el formulario se envíe automáticamente
                  event.preventDefault();
                  // Tu lógica para validar el formulario y preparar los datos
                  // Envía el formulario
                  $('#FrmBuscar').submit();
                }
                
              },
              error: function(xhr, status, error) {
                  console.error(xhr.responseText); // Manejar errores si ocurren
              }
          });

          //document.FrmBuscar.submit();
        }
        else{
          alert('error');
        }
        //event.preventDefault();
        //return false;
    });
  });
  </script>

</head>

<body onLoad='document.getElementById("nurad").focus();'>
  <form action='NEW.php?<?=session_name()."=".session_id()."&krd=$krd"?>&Submit3=ModificarDocumentos' id="FrmBuscar"  name="FrmBuscar" class=celdaGris method="POST">
    <div class="col-sm-12">
      <!-- widget grid -->
      <h2></h2>
      <section id="widget-grid">
        <!-- row -->
        <div class="row">
          <!-- NEW WIDGET START -->
          <article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
            <!-- Widget ID (each widget will need unique ID)-->
            <div class="jarviswidget jarviswidget-color-darken" id="wid-id-1" data-widget-editbutton="false">
              <header>
                <h2>
                  Modificacion de radicados<br>
                  <small><?=$tituloCrear ?></small>
                </h2>
              </header>
              <!-- widget div-->
              <div>
                <!-- widget content -->
                <div class="widget-body no-padding">
                  <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                      <tr class='titulos2'>
                        <td width="25%" height="49">Numero de Radicado</td>
                        <td width="55%" class=listado2>
                          <input type='text' name=nurad class=tex_area id=nurad>
                          <input type=hidden name=modificarRad Value="ModificarR" id=modificarRad>
                          <input type=hidden name=Buscar Value="Buscar Radicado">
                          <input type=button name=Buscar1 id="Buscar1" Value="Buscar Radicado" class="botones_largo">
                        </td>
                      </tr>
                    </table>
                  </div>
                  <div id="resultado"></div>
				<? if($_REQUEST["error"]) {
          echo "<div class='alert alert-danger'>
                  <strong>Error:  </strong>".$_REQUEST["error"]."
                </div>";
				 } ?>
              </div>
            </div>
          </div>
        </article>
      </div>
    </section>
  </div>
</form>
</center>
</body>
</html>
