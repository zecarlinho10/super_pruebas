<?php
  // Inicializar la sesión.
  // Si está usando session_name("algo"), ¡no lo olvide ahora!
  session_start();
  if(!$_SESSION['dependencia']){

  // Destruir todas las variables de sesión.
  $_SESSION = array();

  // Si se desea destruir la sesión completamente, borre también la cookie de sesión.
  // Nota: ¡Esto destruirá la fsesión, y no la información de la sesión!
  if (ini_get("session.use_cookies")) {
      $params = session_get_cookie_params();
      setcookie(session_name(), '', time() - 42000,
          $params["path"], $params["domain"],
          $params["secure"], $params["httponly"]
      );
  }

  // Finalmente, destruir la sesión.
  session_destroy();
  }
  session_start();
  define('ADODB_ASSOC_CASE', 1);

  $ruta_raiz = ".."; 
  require_once("$ruta_raiz/include/db/ConnectionHandler.php");
  $db = new ConnectionHandler($ruta_raiz);
  $db->conn->SetFetchMode(ADODB_FETCH_ASSOC);

  //$db->conn->debug = true;
  /**
   * Modulo de Formularios Web para atencion a Ciudadanos.
   * @autor JAIRO LOSADA
   * @fecha 2017/12
   *
   */
  foreach ($_GET as $key => $valor)   ${$key} = $valor;
  foreach ($_POST as $key => $valor)   ${$key} = $valor;
  if($tema_1){
    $isql = "SELECT p.id, p.name, p.description, p.name_show, p.name_dev, p.samples, p.style, p.where_sql, p.proyecto
    , p.activo, p.style_color, p.proceso, p.etapa, p.servicioexterno_id, p.usua_codi_asigna, p.depe_codi_asigna
    , p.sgd_mrd_codigo, p.sgd_tpr_codigo, u.usua_doc
    FROM projects p 
       LEFT OUTER JOIN usuario u
       ON (p.USUA_CODI_ASIGNA = u.usua_codi and p.DEPE_CODI_ASIGNA=u.depe_codi)
    where p.id=$tema_1";
    $rs = $db->conn->query($isql);
    if(!$rs->EOF){
      $usuaCodiAsigna = $rs->fields["USUA_CODI_ASIGNA"];
      $depeCodiAsigna = $rs->fields["DEPE_CODI_ASIGNA"];
      $mrdCodigo   = $rs->fields["SGD_MRD_CODIGO"];
      $tprCodigo   = $rs->fields["SGD_TPR_CODIGO"];
      $prjDesc     = $rs->fields["DESCRIPTION"];

      if($depeCodiAsigna)  $_SESSION["depeCodiAsigna"] = $rs->fields["DEPE_CODI_ASIGNA"];
      if($usuaCodiAsigna)  $_SESSION["usuaCodiAsigna"] = $rs->fields["USUA_CODI_ASIGNA"];
      if($usuaDocAsigna)   $_SESSION["usuaDocAsigna"]  = $rs->fields["USUA_DOC"];

    }
     
    $formularioDinamico=$tema_1;
  }
  //echo "$usuaCodiAsigna - $depeCodiAsigna";
  if($tema_1==13){
  $tema_1 = "13";
  $tema_1_desc = $prjDesc;
  //$fixed_title = "Peticiones Quejas, Reclamos y Sugerencias";
  $estilosFormulario ='formulario_apoyo.css';
  //$imagenFormulario ='../img/logo_SUPERTRANSPORTE.png';
  //$imagenFrmSubtitulo = "frmSubTitulo_tema_10.png";
  //$textoAyuda = "La Superintendencia de Transporte, dispone de mecanismos que garantizan la protección, almacenamiento y buen uso de sus datos personales, por eso y de acuerdo con la Ley 1581 de 2012  usted puede ejercer su derecho a conocerlos.  Al crear su solicitud, por cualquier medio o canal, usted acepta que la Superintendencia de Transporte está autorizada por usted de almacenar y usar sus datos personales. ";
  }elseif($tema_1==11){
    $tema_1 = "11";
    $fixed_title ="CURADURÍA<br>PÚBLICA SOCIAL";
    $tema_1_desc = "RECONOCIMIENTO A EDIFICACIONES EXISTENTES";
    $estilosFormulario ='formulario_reconocimiento.css';
    $imagenFormulario ='./assets/images/imagenes cps-24.png';
    $imagenFrmSubtitulo = "frmSubTitulo_tema_11.png";
    $textoAyuda ="Acto administrativo que expedirá la Caja de la Vivienda Popular a viviendas cuyo avaluó catastral sea inferior a 150 salarios mínimos, 
      en barrios legalizados urbanísticamente como una declaración formal de la existencia de una edificación.<br/><br/>
             El reconocimiento legalizará la construcción a partir del uso establecido en el acto de legalización urbanística, y
       definirá las obras para actualizar las viviendas a las condiciones de sismo resistencia o a las normas que se determinen mediante otros métodos constructivos";  

  }

  
 

  $ADODB_COUNTRECS = false;

  include "$ruta_raiz/config.php";
  $_SESSION["digitosDependencia"]     = $digitosDependencia;
  $_SESSION["digitosSerie"]           = $digitosSerie;
  $_SESSION["digitosSubSerie"]        = $digitosSubSerie;
  $_SESSION["digitosConsExpe"]        = $digitosConsExpe;
  $_SESSION["lonRadicado"]            = $lonRadicado;
  $_SESSION["depeRadicaFormularioWeb"]=$depeRadicaFormularioWeb;  // Es radicado en la Dependencia 900
  $_SESSION["usuaRecibeWeb"]=$usuaRecibeWeb; // Usuario que Recibe los Documentos Web
  $_SESSION["secRadicaFormularioWeb"]=$secRadicaFormularioWeb; // Osea que usa la Secuencia sec_tp2_900
  $_SESSION["idFormulario"] = sha1(microtime(true).mt_rand(10000,90000));

  // $db->conn->debug = true;
  $ruta_raiz = ".."; 
  require_once("$ruta_raiz/include/db/ConnectionHandler.php");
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
  $tabNum = 1;


  // Si hay un radicado padre con su código de verificación y es calido se precargan los datos de terceros.
  if (isset($_GET['radicadopadre']) && isset($_GET['codigo']) ){
    $radicadopadre = $_GET['radicadopadre'];
    $codigo = $_GET['codigo'];

    include("$ruta_raiz/include/tx/Radicacion.php");
    include("$ruta_raiz/include/tx/Metadatos.php");
    $radAnt = new Radicacion($db);
    $metaAnt = new Metadatos($db);

    include "$ruta_raiz/include/tx/ConsultaRad.php";
    $ConsultaRad = new ConsultaRad($db);
    $radVerif = $ConsultaRad->idRadicadoConCodigoVerificacion($radicadopadre, $codigo);

    if(substr($radicadopadre,-1)=='2' && $radVerif == $radicadopadre){
      $dataRadAnt = $radAnt->getDatosRad($radicadopadre);
      //echo("<br><br>dataRadAnt: ");
      //var_dump($dataRadAnt);

      //$dataRadAntJSON = json_encode($dataRadAnt['terceros']);
      //echo ("<br><br>dataRadAntJSON: $dataRadAntJSON");

      //$sql = "select json_data
      //        from sgd_crad_clasificacionrad
      //        where radi_nume_radi = '$radicadopadre'";
      //$rs = $db->conn->query($sql);
      //$jsonData = json_decode($rs->fields['JSON_DATA'], true);

      //echo("<br><br>jsonData: ");
      //var_dump($jsonData);

      $metaAnteriores = $metaAnt->getMetadatosByForm(2,$radicadopadre);

      //echo("<br><br>metaAnteriores: ");
      //var_dump($metaAnteriores);
    }
  }

$allowedTypes='';
$rsTypes=$db->conn->query("Select anex_tipo_ext from anexos_tipo where pqr_web=true");
while(!$rsTypes->EOF){
  $allowedTypes.= '.'.$rsTypes->fields['ANEX_TIPO_EXT'].",";
  $rsTypes->MoveNext();
}
$allowedTypes=substr($allowedTypes,0,-1);
?>

<!DOCTYPE html>
<html>
<head>
  <title>..:: <?=$entidad?> Curaduria Social ::..</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="https://cdn.rawgit.com/enyo/dropzone/master/dist/dropzone.css">
  <script src="https://cdn.rawgit.com/enyo/dropzone/master/dist/dropzone.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/1000hz-bootstrap-validator/0.11.5/validator.min.js"></script>
  <script type="text/javascript" src="js/bootbox.min.js"></script>
  <script type="text/javascript" src="js/bootbox.locales.min.js"></script>
  <link rel="stylesheet" href="./assets/css/formulario_base.css">
  <link rel="stylesheet" href="./assets/css/<?=$estilosFormulario;?>">

  <style>
      body {
          margin: 0;
          padding: 0;
          /*overflow: hidden;*/
        }
    
        .iframe-container {
          position: relative;
          width: 100%;
          padding-bottom: 56.25%; /* Proporción 16:9 */
          height: 0;
        }

        iframe {
          position: absolute;
          top: 0;
          left: 0;
          width: 100%;
          height: 100%;
          border: 0; /* Quita el borde del iframe */
        }
  </style>
</head>

<body>
<div class="container">
  <!-- Trigger the modal with a button -->

  <!-- Modal -->
  <div class="modal fade" id="modalTerminos" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title"><b>Política de Términos, Datos Personales y Condiciones de Uso</b></h4>
        </div>
        <div class="modal-body">
          <p>En los términos de la Ley 1581 de 2012, manifiesto expresamente que autorizo, de manera libre, previa y
voluntaria, a la <?=$entidad_largo?> a dar el tratamiento de los datos suministrados por mí a través de
este formulario, de conformidad con lo establecido en la POLÍTICA DE DATOS PERSONALES de la <?=$entidad_largo?>. Vigente a partir del 18 de febrero de 2020..</p>
  </div>

       <div class="modal-header">
          <h4 class="modal-title"><b>Autorización de notificación electrónica.</b></h4>
        </div>
        <div class="modal-body">
    <p>En los términos del artículo 56 de la Ley 1437 de 2011 por medio de la aceptación del presente 
             documento autorizo a la <?=$entidad_largo?> para realizar la notificación electrónica de
             todos las comunicaciones y Actos Administrativos proferidos al correo suministrado en el presente formato.</p>
        </div>

        <div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">Acepto</button>
          <button type="button" class="btn btn-default" onclick="window.location='<?=$httpWebOficial?>'">No Acepto</button>
        </div>
      </div>
      
    </div>
  </div>
  
</div>
    <div >
       <div class="row">
          <div class='col-sm-12 col-md-4  hidden-xs hidden-sm'>
            <!--          <div class='helper_data my-fixed-item'>-->
            <div class='fixed col-sm-12 col-md-4  '>
              <div >
                  <h2><?=$fixed_title?></h2>
                <h4>
                  <p>
                <?=$textoAyuda?>
                      <br><br><br><br>
                </p></h4>
                  
                <div class="iframe-container">
                    <iframe src="https://www.youtube-nocookie.com/embed/IrNdM_VlvGk?controls=0" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                </div>
              </div>
            </div>
         </div>
  <div class='col-sm-12 col-md-8  body-data'>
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
        <?php if(!$pestanaPost)  $datossTab1 = 'active' ; else $datossTab1="";  ?>
        <li class="<?=$datossTab1?>" >
          <a href="#tab1" data-toggle="tab" ><span class="green">&nbsp;1&nbsp;</span><br>Datos personales<br>&nbsp;</a>
  </li>
  
   <!--
        <?php if($pestanaPost) { $datossTab2 = 'active'; $tabNum='2' ;} else $datossTab2="";  ?>
        <li id="frmPestanas" class="<?=$datossTab2?>" >
          <a href="#tab2" data-toggle="tab" ><span class="green">2</span> Tipo Solicitud</a>
  </li>
   -->
   
        <?php
          if($formularioDinamico){
        ?>
        <li>
          <a href="#tab2" data-toggle="tab" ><span class="green">&nbsp;2&nbsp;</span><br> Información<br> adicional</a>
        </li>
        <li>
<a href="#tab3" data-toggle="tab" ><span class="green">&nbsp;3&nbsp;</span><br>Documentos<br> anexos a la solicitud</a>
        </li>
      <?php }else{ ?>
        <li>
          <a href="#tab4" data-toggle="tab"   ><span class="green">4</span></a>
        </li>
      <?php } ?>
      </ul>

  <div>
  </div>
      <div class="tab-content" id="logFin">
  <div class="tab-pane <?=$datossTab1 ?>" id="tab1">
  
          <?php
            include "formularioWeb.php";
      
      //si se tienen terceros de un radicado padre
            if (isset($dataRadAnt)){
          ?>
            <script>
              var tercerosRadAnt = <?php echo json_encode($dataRadAnt['terceros']); ?>;

        // Realiza lo mismo que la función agregarFila() de formularioWeb.php
              tercerosRadAnt.forEach(function(persona) {
                let tels = persona.dirTELEFONO.split(" ");
                //let apells = persona.dirAPELLIDOS.split(" ");

                $('#countUsers').val(parseInt($('#countUsers').val())+1);
                var idUs=$('#countUsers').val();
                tipoRem = persona.dirTipoSol;
    var idTema = <?php echo json_encode($dataRadAnt['metaDatosRadicado']); ?>.Tema;
    if(tipoRem==1) tipoRemText = "Solicitante y titular";
                if(tipoRem==1) tipoRemText = "Solicitante";
                if(tipoRem==3){ tipoRemText = "Apoderado"; $solicitante =0;}

                identificacion = persona.dirDOCUMENTO;
                nombres = persona.dirNOMBRES + " " + persona.dirAPELLIDOS;
                direccion = persona.dirDIRECCION;
                email = persona.dirMAIL;
                telefono = (tels[1] ? tels[1]:"") + " " + (tels[0] ? tels[0]:"");                
    
    var htmlTags = '<tr id="person'+idUs+'">'+
                '<td><span class="tipoRem hidden">'+ tipoRem +'</span>'+ tipoRemText + '</td>'+
                '<td><span class="numIdentificacion">' + identificacion + '</span></td>'+
                '<td><span class="nombre_remitente">' + persona.dirNOMBRES + '</span> <span class="apellidos_remitente">'+ persona.dirAPELLIDOS + '</span></td>'+
    '<td><span class="direccion">' + direccion + '</span></td>'+
                '<td><span class="email">' + email + '</span></td>'+
                '<td><span class="telefono">' + (tels[1] ? tels[1]:"") + '</span>' +
                    '<span class="telefono_movil">'+ (tels[0] ? tels[0]:"") +'</span>' +
                '</td>'+
                '<td><img src="../img/icono_borrar.png" width="20" onclick="borrarPersona('+idUs+','+tipoRem+')" style="cursor:pointer;" ></td>'+
                '<td class="hidden">'+
                  '<span class="tipoDocumento">' + persona.dirTDOC + '</span>' +
                  '<span class="mediorespuesta">'+$("#campo_mediorespuesta").val()+'</span>'+
                  '<span class="idPais">'+ persona.dirIdPais +'</span>'+
                  '<span class="idDpto">'+ persona.dirDptoCodi +'</span>'+
                  '<span class="idMuni">'+ persona.dirMuniCodi +'</span>'+
                  '<span class="idCont">1</span>'+
                '</td>'+
                '</tr>';

                $('#tablaUsuarios tbody').append(htmlTags);
                $('#infPersona').hide();

                if(tipoRem==1) {$soli=true; $solicitante++;}
                if(tipoRem==2) {$soli=true;  $solicitante++;}
                if(tipoRem==3 && $soli==true){$solicitante++;}
                console.log("Añadido");
                console.log($solicitante);
                $("#agregarP").show();
              }); 
            </script>
          <?php
            }
          ?>
          <!-- <diNumero identificacion -->
        </div>

        <div class="tab-pane <?=$datossTab2 ?>" id="tab22">
          <?php
            include "formularioTemas.php";
            echo $htmlTemas;
          ?>
          <!-- <a class="btn btn-primary btnPrevious" >Previous</a> -->
          <ul class="pager">
            <!-- <li class="previous disabled"><a href="#">&larr; Anterior</a></li> -->
            <li class="next btnNext "><input type='button' class='btn-clear' onclick="cambiarTab()" value='Siguiente &rarr;'></li>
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

        <div class="tab-pane" id="tab33">
          <?php
            include "formularioAsunto.php";
          ?>
        </div>
        <?php
          // echo $linkWeb;
          if($formularioDinamico){
        ?>

        <div class="tab-pane" id="tab2">
    <fieldset class='tarjeta'>
           <h3><span>&nbsp;2&nbsp;</span>Información solicitante</h3>
          <?php
            include "formularioAdicional.php";
            
            //si se tienen metadatos de un radicado padre
            if (isset($metaAnteriores)){
              echo "
                <script>
                  var datAdicional =".json_encode($metaAnteriores).";
                  Object.entries(datAdicional).forEach(data => {
                    const [key, value] = data;
                    document.getElementById(key).value = value;
                  });
                </script>
              ";
            }
           ?>
          </fieldset>
        </div>
        <div class="tab-pane" id="tab3" >
        <?php }else{ ?>
        <div class="tab-pane" id="tab4">
        <?php } ?>
    <fieldset class='tarjeta'>
           <h3><span>&nbsp;3&nbsp;</span>Documentos anexos a la solicitud</h3>
          <div class='form-group' id="foli111">
            <div class="col-md-12">
              <?php
                include "formularioFiles.php";
              ?>
              <!--  <form action="<?=$ruta_raiz?>/uploadFiles/uploadFile.php" class="dropzone dz-clickable" id="uploadFiles"> -->
              <div class="dropzone dz-clickable" id="uploadFiles">
                <div class="dz-message d-flex flex-column">
<button class='btnUploadGeneral'></button>
                  Click para adjuntar archivos adicionales a enviar.
                </div>
              </div>
              <!--  </form> -->
            </div>
          </div>
          </fieldset>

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
              <button type="button" id="envSolicitud" class="btn-clear">Enviar Solicitud</button>
            </center>
          </div>
        </div>
      </div>
    </form>

    <script src="https://www.google.com/recaptcha/api.js?render=<?=$reCAPTCHA_site_key?>"></script>

    <script>
      let upload_max_filesize = '<?=$tamano_archivo?>'.slice(0, -1);
      let reCAPTCHA_site_key = <?php echo json_encode($reCAPTCHA_site_key); ?>;
  let allowedTypes='<?=$allowedTypes?>';
    </script>

    <script src="./funciones.js"></script>
  </div>
  </div>

      <script>
     $('#modalTerminos').modal({
           backdrop: 'static',
     keyboard: false,
    opacity: 0,
    }); 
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

    function cambiarImagen(tab){
  console.log("Hola"+tab);    
  if(tab == 1){
      document.getElementById("imagenTab").src="<?=$ruta_raiz?>/img/FormTIC_ILUS1.svg";
  }
  else if(tab == 2){  
      document.getElementById("imagenTab").src="<?=$ruta_raiz?>/img/FormTIC_ILUS2.svg"; 
  }               
  else if(tab == 3){
        document.getElementById("imagenTab").src="<?=$ruta_raiz?>/img/FormTIC_ILUS3.svg";                                                                      
  }
        else if(tab == 4){
         document.getElementById("imagenTab").src="<?=$ruta_raiz?>/img/FormTIC_ILUS3.svg";                                                                  
        }
    }

    function validarFormulario(tab) {
      //console.log(tab);
      
      if (!tab || tab == "") {
        tab = $('#pestanas  > li.active > a').attr("href");
      }
      console.log(tab);
      errorMsg = "";errField=false;

      <?php
        $idAdjuntos="tab4";
        if($formularioDinamico){
          $idAdjuntos="tab5";
        }
        for($i=0;$i<=($iFile-1);$i++){
      ?>

/*      if(!$("#file-name-<?=$i?>-final").html() && (tab=="#<?=$idAdjuntos?>" || tab=="enviado" ) ){
         errorMsg = errorMsg + ' <br>Debe Ajuntar Archivo :'+ $('#file-name-<?=$i?>-final').attr('caadNameFile'); errField = true;
      }*/

      <?php
        }
      ?>

      var isIE11 = !!window.MSInputMethodContext;
      idPais = $("#selectPais").val();idDpto = $("#selectDpto").val();
      idMuni = $("#selectMuni").val(); idCont = $("#idCont").val();
      numIdentificacion = $("#campo_numid").val();  tipoDocumento = $("#tipoDocumento").val();
      nombre_remitente = $("#nombre_remitente").val();apellidos_remitente = $("#apellidos_remitente").val() + " " + $("#apellido2_remitente").val();
      direccion = $("#campo_direccion").val();telefono = $("#campo_telefono").val();
      telefono_movil = $("#campo_telefono_movil").val();
      //campo_asunto = $("#campo_asunto").val();
      campo_asunto = $("#DESCRIPCION_DE_HECHOS").val();
      campo_comentario = $("#campo_comentario").val();

      //if(!isIE11)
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

  //if (!$("#form-pqrs").valid() && tab=='#tab2'){


  if(tab=="#tab1" || tab=="enviado" || tab=="#tab2" || tab=="tab3"){
    


    var countU = parseInt($("#countUsers").val());
    var solicitante =false;
          var titular =false;
    var dataPersons={};
    var fields;
    for(var i=1;i<=countU;i++){
      try{
        switch($("#person"+i+" .tipoRem").html()){
        case "1":
          solicitante=true;
          titular=true;
          break;
        case "2":
          solicitante=true;
          break;
        case "3":
          titular=true;
          break;

        }
        fields=$("#person"+i+" span");
        dataPersons['person'+i]={};
        for(var j=0;j<fields.length;j++){
          dataPersons['person'+i][fields[j].className.split(' ')[0]] = fields[j].textContent;

        }
      } catch (error) {
        //alert (error);
      }
    }
    //alert (fields.length);
        //console.log(dataPersons);
    //if(solicitante && titular && anonimo==10){
    if(fields.length<1){
                  errorMsg = errorMsg + "<li>Debe tener al menos un solicitante o un apoderado</li>";
                  errField = true
    }
    if (fields.length <1 && (tab=='#tab2' || tab=="tab3")){
      errorMsg = errorMsg + "<li>Información del solicitante</li>";
      errField = true;
    }
  }
          if (anonimo==0) {
              if (tipoDocumento==0 && tab=="persona") {
                  errorMsg = errorMsg + "<li>Tipo de identificación</li>";
                  errField = true
                           }
              if (!nombre_remitente && tipoDocumento != 5 && tab=="persona") {
                  errorMsg = errorMsg + "<li>Nombres</li>";
                  errField = true
                           }
              if (!nombre_remitente && tipoDocumento == 5 && tab=="persona") {
                  errorMsg = errorMsg + "<li>Razón Social</li>";
                  errField = true
                           }
              if (!apellidos_remitente && tipoDocumento != 5 && tab=="persona") {
                  errorMsg = errorMsg + "<li>Apellidos</li>";
                  errField = true
                           }
              if ((!numIdentificacion || numIdentificacion.length > 12 || numIdentificacion.length < 1) && tab=="persona") {
                  errorMsg = errorMsg + "<li>Número identificación</li>";
                  errField = true
                           }

              if ($("#campo_mediorespuesta").val()==2 && !direccion && tab=="persona") {
                  errorMsg = errorMsg + "<li>Si selecciono envio a dirección, debe proporcionarla</li>";
                  errField = true
                           } else if ($("#campo_mediorespuesta").val()==1 && (!email || !email_verifica || (email_verifica != email)) && tab=="persona") {
                  errorMsg = errorMsg + "<li>Debe diligenciar el correo electrónico y la confirmación, deben ser el mismo</li>";
                  errField = true
                           } else if ($("#campo_mediorespuesta").val()==0 && tab=="persona") {
                  errorMsg = errorMsg + "<li>Debe seleccionar un medio de respuesta</li>";
                  errField = true
                           }
          } else {
              if ($("#campo_mediorespuesta").val()==2 && !direccion && tab=="persona") {
                  errorMsg = errorMsg + "<li>Si selecciono envio a dirección, debe proporcionarla</li>";
                  errField = true
                           } else if ($("#campo_mediorespuesta").val()==1 && (!email || !email_verifica || (email_verifica != email)) && tab=="persona") {
                  errorMsg = errorMsg + "<li>Debe diligenciar el correo electrónico y la confirmación, deben ser el mismo</li>";
                  errField = true
                           } else if ($("#campo_mediorespuesta").val()==0 && tab=="persona") {
                  errorMsg = errorMsg + "<li>Debe seleccionar un medio de respuesta</li>";
                  errField = true
                           }
          }

           if (errField==true) {
               mensajeError(errorMsg);
               return false;
           } else if (tab=="enviado") {
         $("#envSolicitud").hide();
        bootbox.confirm({
          title: "<b>Confimación</b>",
          message: "¿Está seguro de enviar la solicitud?",
          size: 'small',
          buttons: {
            confirm: {
              label: 'Si',
              className: 'btn-default'
            },
            cancel: {
              label: 'No',
              className: 'btn-default'
            }
          },
          callback: function (result) {           
            if(result==true){
              enviarFormulario(dataInfo,dataPersons);
            }else{
              $("#envSolicitud").show();
            }
          }
        });        
           } else {
               $("#alertError").hide();
               return true;
           }
    }
  
  function enviarFormulario(dataInfo,dataPersons){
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
             data: { dataInfo:dataInfo, dataFrm:dataFrm, dataPersons:dataPersons },
             dataType: "html"
             });
       request.done(function( msg ) {
         $( "#logFin" ).html( msg );
           $("#alertError").hide();
       });
       request.fail(function( jqXHR, textStatus ) {
         alert( "Request failed: " + textStatus );
       }); 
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

  <!-- <div>
    <?=print_r($_SESSION);?>
    <br>
    <?php echo 'ini session_id(): '.session_id();?>
    <br>
    datos de sesion: <br>
    depeCodiAsigna: <?= $_SESSION['depeCodiAsigna']?><br>
    usuaCodiAsigna: <?= $_SESSION['usuaCodiAsigna']?>
  </div> -->
</body>
</html>
